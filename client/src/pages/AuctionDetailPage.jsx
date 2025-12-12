import { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import { CountdownTimer } from '../components/CountdownTimer'
import { BidHistory } from '../components/BidHistory'
import { BidForm } from '../components/BidForm'
import { StopAuctionButton } from '../components/StopAuctionButton'
import { Navbar } from '../components/Navbar'
import { Footer } from '../components/Footer'
import { useServerTime } from '../hooks/useServerTime'
import { useAuctionSocket } from '../hooks/useAuctionSocket'
import '../styles/AuctionDetail.css'

export default function AuctionDetailPage() {
    const { id } = useParams()
    const navigate = useNavigate()
    const auctionId = parseInt(id)

    const [auction, setAuction] = useState(null)
    const [bids, setBids] = useState([])
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [bidLoading, setBidLoading] = useState(false)
    const [currentUser, setCurrentUser] = useState(null)

    const { timeOffset, updateOffset } = useServerTime()
    const { connected, socket, userData, onNewBid, onAuctionEnded, onTimerUpdate } = useAuctionSocket()

    useEffect(() => {
        loadAuctionDetail()
    }, [auctionId])

    useEffect(() => {
        if (!userData?.userId) return

        const loadUserBalance = async () => {
            try {
                const balanceRes = await fetch('/api/balance', { credentials: 'include' })
                const balanceData = balanceRes.ok ? await balanceRes.json() : { balance: 0 }

                setCurrentUser({
                    user_id: userData.userId,
                    role: userData.role,
                    balance: balanceData.balance || 0
                })
            } catch {
                setCurrentUser({
                    user_id: userData.userId,
                    role: userData.role,
                    balance: 0
                })
            }
        }

        loadUserBalance()
    }, [userData?.userId])

    useEffect(() => {
        if (!socket?.connected || !auctionId) return

        socket.emit('join_room', { auction_id: auctionId })

        return () => {
            if (socket?.connected) {
                socket.emit('leave_room', { auction_id: auctionId })
            }
        }
    }, [socket, connected, auctionId])

    useEffect(() => {
        const cleanup = onNewBid(({ bid_id, bidder_id, bid_amount, bid_time, current_price, total_bidders }) => {
            setAuction(prev => prev ? { ...prev, current_price, total_bidders } : null)

            setBids(prev => [{
                bid_id,
                bidder_id,
                bid_amount,
                bid_time,
                bidder_name: 'Loading...'
            }, ...prev])
        })

        return cleanup
    }, [onNewBid])

    useEffect(() => {
        const cleanup = onTimerUpdate(({ auction_id, end_time }) => {
            if (auction_id === auctionId) {
                setAuction(prev => prev ? { ...prev, end_time } : null)
            }
        })

        return cleanup
    }, [onTimerUpdate, auctionId])

    useEffect(() => {
        const cleanup = onAuctionEnded(({ auction_id, winner_id, final_price }) => {
            if (auction_id === auctionId) {
                setAuction(prev => prev ? {
                    ...prev,
                    status: 'ended',
                    winner_id,
                    current_price: final_price !== null ? final_price : prev.current_price,
                    end_time: new Date().toISOString()
                } : null)
            }
        })

        return cleanup
    }, [onAuctionEnded, auctionId])

    const loadAuctionDetail = async () => {
        try {
            setLoading(true)
            setError(null)

            const auctionRes = await fetch(`/api/auctions/${auctionId}`, { credentials: 'include' })

            if (!auctionRes.ok) {
                throw new Error('Auction not found')
            }

            const auctionData = await auctionRes.json()

            if (auctionData.serverTime) {
                updateOffset(auctionData.serverTime)
            }

            setAuction(auctionData.auction)
            setBids(auctionData.bids || [])
        } catch (err) {
            setError(err.message)
        } finally {
            setLoading(false)
        }
    }

    const handlePlaceBid = async (bidAmount) => {
        if (!socket?.connected) {
            alert('Koneksi terputus. Silakan refresh halaman.')
            return
        }

        setBidLoading(true)

        socket.emit('place_bid', {
            auction_id: auctionId,
            bid_amount: bidAmount
        })

        socket.once('bid_error', ({ message }) => {
            alert(message)
            setBidLoading(false)
        })

        socket.once('new_bid', () => {
            setBidLoading(false)
        })
    }

    const handleStopAuction = () => {
        if (!socket?.connected) {
            setError('Koneksi terputus')
            return
        }

        socket.emit('stop_auction', { auction_id: parseInt(auctionId) })
    }

    if (loading) {
        return <div className="loading">Loading...</div>
    }

    if (error) {
        return (
            <div className="error-page">
                <h2>Error</h2>
                <p>{error}</p>
                <button onClick={() => navigate('/auctions')}>Kembali ke Daftar Lelang</button>
            </div>
        )
    }

    if (!auction) {
        return <div className="error-page">Auction not found</div>
    }

    const isBuyer = currentUser?.role === 'BUYER'
    const isSeller = currentUser?.role === 'SELLER'
    const isOwner = auction.seller_id === currentUser?.user_id
    const isActive = auction.status === 'active'
    const canBid = isBuyer && isActive && connected
    const canStop = isSeller && isOwner && isActive

    return (
        <>
            <Navbar userData={userData} />
            <div className="auction-detail-page">
                <div className="auction-header">
                    <button onClick={() => navigate('/auctions')} className="back-button">
                        ← Kembali
                    </button>
                    {connected && <span className="connection-status connected">Live</span>}
                </div>

                <div className="auction-content">
                    <div className="auction-info">
                        <div className="product-image">
                            <img
                                src={auction.product_image || '/placeholder.jpg'}
                                alt={auction.product_name}
                            />
                        </div>

                        <h1>{auction.product_name}</h1>
                        <p className="product-description">{auction.product_description}</p>

                        <div className="auction-details">
                            <div className="detail-row">
                                <span>Penjual:</span>
                                <strong>{auction.store_name}</strong>
                            </div>
                            <div className="detail-row">
                                <span>Harga Awal:</span>
                                <strong>Rp {auction.starting_price?.toLocaleString('id-ID') || 0}</strong>
                            </div>
                            <div className="detail-row">
                                <span>Harga Saat Ini:</span>
                                <strong className="current-price">
                                    Rp {auction.current_price?.toLocaleString('id-ID') || 0}
                                </strong>
                            </div>
                            <div className="detail-row">
                                <span>Increment:</span>
                                <strong>Rp {auction.min_increment?.toLocaleString('id-ID') || 0}</strong>
                            </div>
                            <div className="detail-row">
                                <span>Total Bidders:</span>
                                <strong>{auction.total_bidders || 0}</strong>
                            </div>
                            <div className="detail-row">
                                <span>Waktu Tersisa:</span>
                                <CountdownTimer
                                    endTime={auction.end_time}
                                    timeOffset={timeOffset}
                                />
                            </div>
                            <div className="detail-row">
                                <span>Status:</span>
                                <span className={`status ${auction.status}`}>
                                    {auction.status === 'active' ? 'Aktif' :
                                        auction.status === 'ended' ? 'Berakhir' :
                                            auction.status}
                                </span>
                            </div>
                        </div>

                        {auction.status === 'ended' && auction.winner_id && (
                            <div className="winner-announcement">
                                <h3>🎉 Lelang Berakhir</h3>
                                <p>
                                    {auction.winner_id === currentUser?.user_id
                                        ? 'Selamat! Anda memenangkan lelang ini!'
                                        : 'Lelang telah dimenangkan oleh bidder lain'}
                                </p>
                                <p className="final-price">
                                    Harga Final: Rp {auction.current_price?.toLocaleString('id-ID') || 0}
                                </p>
                            </div>
                        )}
                        {auction.status === 'ended' && !auction.winner_id && (
                            <div className="winner-announcement">
                                <h3>Lelang Dibatalkan</h3>
                                <p>Lelang ini telah dibatalkan tanpa pemenang.</p>
                            </div>
                        )}
                    </div>

                    <div className="auction-sidebar">
                        {canStop ? (
                            <StopAuctionButton
                                auctionId={parseInt(auctionId)}
                                hasBids={bids.length > 0}
                                onStop={handleStopAuction}
                                disabled={!connected}
                            />
                        ) : canBid ? (
                            <BidForm
                                currentPrice={auction.current_price}
                                minIncrement={auction.min_increment}
                                userBalance={currentUser?.balance || 0}
                                onPlaceBid={handlePlaceBid}
                                isLoading={bidLoading}
                            />
                        ) : (
                            <div className="bid-form-disabled">
                                {!isBuyer && !isSeller && <p>Hanya buyer yang dapat melakukan bid</p>}
                                {isSeller && !isOwner && <p>Ini bukan lelang Anda</p>}
                                {!isActive && <p>Lelang sudah berakhir</p>}
                                {!connected && <p>Koneksi terputus</p>}
                            </div>
                        )}

                        <BidHistory
                            bids={bids}
                            currentUserId={currentUser?.user_id}
                            totalBidders={auction?.total_bidders}
                        />
                    </div>
                </div>
            </div>
            <Footer />
        </>
    )
}

import { useState, useEffect } from 'react'
import { AuctionCard } from '../components/AuctionCard'
import { SearchBar } from '../components/SearchBar'
import { useDebounce } from '../hooks/useDebounce'
import { useServerTime } from '../hooks/useServerTime'
import { useAuctionSocket } from '../hooks/useAuctionSocket'
import { fetchAuctions } from '../api/auctionApi'
import '../styles/AuctionList.css'

export default function AuctionListPage() {
    const [activeTab, setActiveTab] = useState('active')
    const [auctions, setAuctions] = useState([])
    const [searchQuery, setSearchQuery] = useState('')
    const [cursor, setCursor] = useState(null)
    const [hasMore, setHasMore] = useState(true)
    const [loading, setLoading] = useState(false)
    const [error, setError] = useState(null)
    const [featureFlags, setFeatureFlags] = useState({
        realtime_enabled: true,
        search_enabled: true
    })

    const debouncedSearch = useDebounce(searchQuery, 300)
    const { timeOffset, updateOffset } = useServerTime()

    const socketHook = featureFlags.realtime_enabled
        ? useAuctionSocket()
        : { connected: false, onAuctionStarted: () => { }, onAuctionEnded: () => { }, onNewBid: () => { } }

    const { connected, onAuctionStarted, onAuctionEnded, onNewBid } = socketHook

    const loadAuctions = async (isLoadMore = false) => {
        try {
            setLoading(true)
            setError(null)

            const { auctions: newAuctions, nextCursor, hasMore: more, serverTime, featureFlags: flags } =
                await fetchAuctions(activeTab, isLoadMore ? cursor : null, debouncedSearch)

            if (serverTime) updateOffset(serverTime)

            if (flags) {
                setFeatureFlags(flags)
            }

            setAuctions(prev => isLoadMore ? [...prev, ...newAuctions] : newAuctions)
            setCursor(nextCursor)
            setHasMore(more)
        } catch (err) {
            if (err.message.includes('FEATURE_DISABLED')) {
                setError('Fitur lelang sedang dalam maintenance')
            } else {
                setError(err.message)
            }
        } finally {
            setLoading(false)
        }
    }

    useEffect(() => {
        setAuctions([])
        setCursor(null)
        loadAuctions()
    }, [activeTab, debouncedSearch])

    useEffect(() => {
        const syncInterval = setInterval(async () => {
            try {
                const { serverTime } = await fetchAuctions(activeTab, null, debouncedSearch)
                if (serverTime) {
                    updateOffset(serverTime)
                }
            } catch (err) {
                console.error('Auto-sync failed:', err)
            }
        }, 30000)

        return () => clearInterval(syncInterval)
    }, [activeTab, debouncedSearch, updateOffset])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onAuctionStarted((data) => {
            const { auction_id } = data

            if (activeTab === 'scheduled') {
                setAuctions(prev => prev.filter(a => a.auction_id !== auction_id))
            }
        })

        return cleanup
    }, [activeTab, onAuctionStarted, featureFlags.realtime_enabled])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onAuctionEnded((data) => {
            const { auction_id } = data

            if (activeTab === 'active') {
                setAuctions(prev => prev.filter(a => a.auction_id !== auction_id))
            }
        })

        return cleanup
    }, [activeTab, onAuctionEnded, featureFlags.realtime_enabled])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onNewBid((data) => {
            const { auction_id, current_price, total_bidders } = data

            if (activeTab === 'active') {
                setAuctions(prev => prev.map(auction =>
                    auction.auction_id === auction_id
                        ? { ...auction, current_price, total_bidders }
                        : auction
                ))
            }
        })

        return cleanup
    }, [activeTab, onNewBid, featureFlags.realtime_enabled])

    const handleLoadMore = () => {
        if (!loading && hasMore) {
            loadAuctions(true)
        }
    }

    return (
        <div className="auction-list-page">
            <div className="container">
                <div className="header-section">
                    <h1>Daftar Lelang</h1>
                    {featureFlags.realtime_enabled && connected && (
                        <span className="connection-status connected">
                             Live
                        </span>
                    )}
                </div>

                <div className="tabs">
                    <button
                        className={activeTab === 'active' ? 'active' : ''}
                        onClick={() => setActiveTab('active')}
                    >
                        Lelang Aktif
                    </button>
                    <button
                        className={activeTab === 'scheduled' ? 'active' : ''}
                        onClick={() => setActiveTab('scheduled')}
                    >
                        Lelang Akan Datang
                    </button>
                </div>

                {featureFlags.search_enabled && (
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="Cari produk atau toko..."
                    />
                )}

                {error && (
                    <div className="error-message">
                        {error}
                    </div>
                )}

                {loading && auctions.length === 0 ? (
                    <div className="loading-state">Memuat lelang...</div>
                ) : auctions.length === 0 ? (
                    <div className="empty-state">
                        Tidak ada lelang {activeTab === 'active' ? 'aktif' : 'yang akan datang'}
                        {debouncedSearch && featureFlags.search_enabled && ` untuk "${debouncedSearch}"`}
                    </div>
                ) : (
                    <>
                        <div className="auction-grid">
                            {auctions.map(auction => (
                                <AuctionCard
                                    key={auction.auction_id}
                                    auction={auction}
                                    timeOffset={timeOffset}
                                />
                            ))}
                        </div>

                        {hasMore && (
                            <div className="load-more-section">
                                <button
                                    onClick={handleLoadMore}
                                    disabled={loading}
                                    className="load-more-btn"
                                >
                                    {loading ? 'Memuat...' : 'Muat Lebih Banyak'}
                                </button>
                            </div>
                        )}
                    </>
                )}
            </div>
        </div>
    )
}

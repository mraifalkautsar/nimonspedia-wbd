import { useState, useEffect, useReducer } from 'react'
import { AuctionCard } from '../components/AuctionCard'
import { SearchBar } from '../components/SearchBar'
import { Navbar } from '../components/Navbar'
import { Footer } from '../components/Footer'
import { useDebounce } from '../hooks/useDebounce'
import { useServerTime } from '../hooks/useServerTime'
import { useAuctionSocket } from '../hooks/useAuctionSocket'
import { fetchAuctions } from '../api/auctionApi'
import { auctionReducer, AUCTION_ACTIONS } from '../reducers/auctionReducer'
import '../styles/AuctionList.css'

export default function AuctionListPage() {
    const [activeTab, setActiveTab] = useState('active')
    const [auctions, dispatch] = useReducer(auctionReducer, [])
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
        : { connected: false, socket: null, onAuctionStarted: () => { }, onAuctionEnded: () => { }, onAuctionListUpdate: () => { }, onTimerUpdate: () => { } }

    const { connected, socket, onAuctionStarted, onAuctionEnded, onAuctionListUpdate, onTimerUpdate } = socketHook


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

            dispatch({
                type: isLoadMore ? AUCTION_ACTIONS.APPEND_AUCTIONS : AUCTION_ACTIONS.SET_AUCTIONS,
                auctions: newAuctions
            })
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
        // setAuctions([])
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
        console.log('[AuctionList] Socket state:', { connected: socket?.connected, socket: !!socket });

        if (!socket?.connected) return

        console.log('[AuctionList] Joining auction_list_view room');
        socket.emit('join_auction_list')

        return () => {
            if (socket?.connected) {
                console.log('[AuctionList] Leaving auction_list_view room');
                socket.emit('leave_auction_list')
            }
        }
    }, [socket, connected])


    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onAuctionStarted(({ auction_id, auction }) => {
            if (activeTab === 'active' && auction) {
                if (!auctions.some(a => a.auction_id === auction_id)) {
                    dispatch({ type: AUCTION_ACTIONS.ADD_STARTED, auction });
                }
            } else if (activeTab === 'scheduled') {
                dispatch({ type: AUCTION_ACTIONS.REMOVE_ENDED, auction_id });
            }
        })

        return cleanup
    }, [activeTab, onAuctionStarted, featureFlags.realtime_enabled])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onAuctionEnded(({ auction_id }) => {
            if (activeTab !== 'active') return

            dispatch({ type: AUCTION_ACTIONS.REMOVE_ENDED, auction_id })
        })

        return cleanup
    }, [activeTab, onAuctionEnded, featureFlags.realtime_enabled])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onAuctionListUpdate(({ auction_id, current_price, total_bidders }) => {
            if (activeTab !== 'active') return

            dispatch({
                type: AUCTION_ACTIONS.UPDATE_BID,
                auction_id,
                current_price,
                total_bidders
            })
        })

        return cleanup
    }, [activeTab, onAuctionListUpdate, featureFlags.realtime_enabled])

    useEffect(() => {
        if (!featureFlags.realtime_enabled) return

        const cleanup = onTimerUpdate(({ auction_id, end_time }) => {
            if (activeTab !== 'active') return

            dispatch({
                type: AUCTION_ACTIONS.UPDATE_TIMER,
                auction_id,
                end_time
            })
        })

        return cleanup
    }, [activeTab, onTimerUpdate, featureFlags.realtime_enabled])


    const handleLoadMore = () => {
        if (!loading && hasMore) {
            loadAuctions(true)
        }
    }

    return (
        <>
            <Navbar userData={socketHook.userData} />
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
            <Footer />
        </>
    )
}

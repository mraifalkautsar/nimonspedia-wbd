import { useState } from 'react';

export function BidHistory({ bids, currentUserId, totalBidders }) {
    const BIDS_PER_PAGE = 10;
    const [displayCount, setDisplayCount] = useState(BIDS_PER_PAGE);

    if (!bids || bids.length === 0) {
        return (
            <div className="bid-history">
                <h3>Riwayat Bid</h3>
                <p className="no-bids">Belum ada bid</p>
            </div>
        )
    }

    const visibleBids = bids.slice(0, displayCount);
    const hasMore = displayCount < bids.length;

    const loadMore = () => {
        setDisplayCount(prev => Math.min(prev + BIDS_PER_PAGE, bids.length));
    };

    return (
        <div className="bid-history">
            <h3>Riwayat Bid ({totalBidders || bids.length} Bidders)</h3>
            <ul className="bid-list">
                {visibleBids.map((bid, index) => {
                    const isMyBid = bid.bidder_id === currentUserId
                    const isHighest = index === 0

                    return (
                        <li key={bid.bid_id} className={`bid-item ${isMyBid ? 'my-bid' : ''}`}>
                            <div className="bid-info">
                                <span className="bidder-name">{bid.bidder_name || 'User'}</span>
                                {isHighest && <span className="badge highest">Tertinggi</span>}
                                {isMyBid && <span className="badge mine">Anda</span>}
                            </div>
                            <div className="bid-details">
                                <span className="bid-amount">Rp {bid.bid_amount.toLocaleString('id-ID')}</span>
                                <span className="bid-time">{formatBidTime(bid.bid_time)}</span>
                            </div>
                        </li>
                    )
                })}
            </ul>

            {hasMore && (
                <button
                    onClick={loadMore}
                    className="load-more-btn"
                >
                    Muat Lebih Banyak ({bids.length - displayCount} lagi)
                </button>
            )}
        </div>
    )
}

function formatBidTime(timestamp) {
    const date = new Date(timestamp)
    const now = new Date()
    const diff = Math.floor((now - date) / 1000)

    if (diff < 60) return 'Baru saja'
    if (diff < 3600) return `${Math.floor(diff / 60)} menit lalu`
    if (diff < 86400) return `${Math.floor(diff / 3600)} jam lalu`

    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit'
    })
}

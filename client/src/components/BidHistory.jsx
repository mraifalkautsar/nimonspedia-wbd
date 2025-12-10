export function BidHistory({ bids, currentUserId }) {
    if (!bids || bids.length === 0) {
        return (
            <div className="bid-history">
                <h3>Riwayat Bid</h3>
                <p className="no-bids">Belum ada bid</p>
            </div>
        )
    }

    return (
        <div className="bid-history">
            <h3>Riwayat Bid ({bids.length})</h3>
            <ul className="bid-list">
                {bids.map((bid, index) => {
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

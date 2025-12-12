import { useNavigate } from 'react-router-dom'
import { CountdownTimer } from './CountdownTimer'

export function AuctionCard({ auction, timeOffset }) {
    const navigate = useNavigate()

    const handleClick = () => {
        navigate(`/auctions/${auction.auction_id}`)
    }

    const price = auction.current_price || auction.starting_price
    const isActive = auction.status === 'active'

    const now = Date.now() + (timeOffset || 0)
    const endTime = auction.end_time ? new Date(auction.end_time).getTime() : null
    const isExpired = endTime !== null && now >= endTime

    return (
        <div className="auction-card" onClick={handleClick}>
            <div className="card-image">
                <img
                    src={auction.main_image_path || '/placeholder.jpg'}
                    alt={auction.product_name}
                />
                {isActive && !isExpired && (
                    <div className="card-badge">Aktif</div>
                )}
            </div>

            <div className="card-content">
                <h3 className="product-name">{auction.product_name}</h3>
                <p className="store-name">{auction.store_name}</p>

                <div className="card-footer">
                    <div className="price-section">
                        <span className="price-label">
                            {isActive ? 'Bid Saat Ini' : 'Harga Mulai'}
                        </span>
                        <span className="price">
                            Rp {price?.toLocaleString('id-ID')}
                        </span>
                    </div>

                    <div className="meta-section">
                        {isActive ? (
                            <CountdownTimer
                                endTime={auction.end_time}
                                timeOffset={timeOffset}
                            />
                        ) : (
                            <span className="start-time">
                                Mulai: {new Date(auction.start_time).toLocaleString('id-ID')}
                            </span>
                        )}

                        {isActive && (
                            <span className="bidders-count">
                                {auction.total_bidders || 0} bidder{auction.total_bidders !== 1 ? 's' : ''}
                            </span>
                        )}
                    </div>
                </div>
            </div>
        </div>
    )
}

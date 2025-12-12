import { useState } from 'react'

export function BidForm({
    currentPrice,
    minIncrement,
    userBalance,
    onPlaceBid,
    disabled = false,
    isLoading = false
}) {
    const [bidAmount, setBidAmount] = useState('')
    const [error, setError] = useState('')

    const minBid = currentPrice + minIncrement

    const handleSubmit = (e) => {
        e.preventDefault()

        const amount = parseInt(bidAmount)

        if (!amount || amount < minBid) {
            setError(`Bid minimum: Rp ${minBid.toLocaleString('id-ID')}`)
            return
        }

        if ((amount - currentPrice) % minIncrement !== 0) {
            setError(`Kelipatan harus Rp ${minIncrement.toLocaleString('id-ID')}`)
            return
        }

        setError('')
        onPlaceBid(amount)
        setBidAmount('')
    }

    const quickBid = (multiplier) => {
        const amount = currentPrice + (minIncrement * multiplier)
        setBidAmount(amount.toString())
        setError('')
    }

    return (
        <div className="bid-form">
            <h3>Pasang Bid</h3>

            <div className="price-info">
                <div className="info-row">
                    <span>Harga Saat Ini:</span>
                    <strong>Rp {currentPrice.toLocaleString('id-ID')}</strong>
                </div>
                <div className="info-row">
                    <span>Bid Minimum:</span>
                    <strong>Rp {minBid.toLocaleString('id-ID')}</strong>
                </div>
                <div className="info-row">
                    <span>Saldo Anda:</span>
                    <strong>Rp {userBalance.toLocaleString('id-ID')}</strong>
                </div>
            </div>

            <form onSubmit={handleSubmit}>
                <div className="form-group">
                    <label htmlFor="bidAmount">Jumlah Bid</label>
                    <input
                        type="number"
                        id="bidAmount"
                        value={bidAmount}
                        onChange={(e) => setBidAmount(e.target.value)}
                        placeholder={`Min. ${minBid.toLocaleString('id-ID')}`}
                        disabled={disabled || isLoading}
                        min={minBid}
                        step={minIncrement}
                    />
                </div>

                {error && <p className="error-message">{error}</p>}

                <div className="quick-bid-buttons">
                    <button
                        type="button"
                        onClick={() => quickBid(1)}
                        disabled={disabled || isLoading}
                        className="quick-bid"
                    >
                        +{minIncrement.toLocaleString('id-ID')}
                    </button>
                    <button
                        type="button"
                        onClick={() => quickBid(2)}
                        disabled={disabled || isLoading}
                        className="quick-bid"
                    >
                        +{(minIncrement * 2).toLocaleString('id-ID')}
                    </button>
                    <button
                        type="button"
                        onClick={() => quickBid(5)}
                        disabled={disabled || isLoading}
                        className="quick-bid"
                    >
                        +{(minIncrement * 5).toLocaleString('id-ID')}
                    </button>
                </div>

                <button
                    type="submit"
                    disabled={disabled || isLoading || !bidAmount}
                    className="submit-bid"
                >
                    {isLoading ? 'Memproses...' : 'Pasang Bid'}
                </button>
            </form>
        </div>
    )
}

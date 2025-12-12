import { useState } from 'react';

export function StopAuctionButton({
    auctionId,
    hasBids,
    onStop,
    disabled = false
}) {
    const [showModal, setShowModal] = useState(false);
    const [loading, setLoading] = useState(false);

    if (hasBids) {
        return null;
    }

    const handleConfirm = async () => {
        if (loading) return;

        setLoading(true);
        try {
            await onStop();
            setShowModal(false);
        } catch (error) {
            console.error('Failed to cancel auction:', error);
        } finally {
            setLoading(false);
        }
    };

    return (
        <>
            <button
                onClick={() => setShowModal(true)}
                disabled={disabled || loading}
                className="stop-auction-btn"
            >
                Cancel Lelang
            </button>

            {showModal && (
                <div className="modal-overlay" onClick={() => setShowModal(false)}>
                    <div className="modal-content" onClick={(e) => e.stopPropagation()}>
                        <h3>Cancel Lelang?</h3>
                        <p>Lelang akan dibatalkan. Tindakan ini tidak dapat diurungkan.</p>
                        <div className="modal-actions">
                            <button 
                                onClick={() => setShowModal(false)} 
                                className="btn-cancel"
                                >
                                Batal
                            </button>
                            <button onClick={handleConfirm} disabled={loading} className="btn-confirm">
                                {loading ? 'Memproses...' : 'Ya, Cancel Lelang'}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </>
    );
}

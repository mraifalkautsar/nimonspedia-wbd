import { useState } from 'react';

export function StopAuctionButton({
    auctionId,
    hasBids,
    onStop,
    disabled = false
}) {
    const [showModal, setShowModal] = useState(false);
    const [loading, setLoading] = useState(false);

    const buttonText = hasBids ? 'Hentikan Lelang' : 'Cancel Lelang';
    const modalTitle = hasBids ? 'Hentikan Lelang?' : 'Cancel Lelang?';
    const modalMessage = hasBids
        ? 'Lelang akan dihentikan dan pemenang tertinggi akan menjadi pemenang.'
        : 'Lelang akan dibatalkan. Tindakan ini tidak dapat diurungkan.';

    const handleConfirm = async () => {
        if (loading) return;

        setLoading(true);
        try {
            await onStop();
            setShowModal(false);
        } catch (error) {
            console.error('Failed to stop auction:', error);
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
                {buttonText}
            </button>

            {showModal && (
                <div className="modal-overlay" onClick={() => setShowModal(false)}>
                    <div className="modal-content" onClick={(e) => e.stopPropagation()}>
                        <h3>{modalTitle}</h3>
                        <p>{modalMessage}</p>
                        <div className="modal-actions">
                            <button
                                onClick={() => setShowModal(false)}
                                className="btn-cancel"
                            >
                                Batal
                            </button>
                            <button
                                onClick={handleConfirm}
                                disabled={loading}
                                className="btn-confirm"
                            >
                                {loading ? 'Memproses...' : `Ya, ${buttonText}`}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </>
    );
}

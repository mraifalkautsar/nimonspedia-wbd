import React from 'react';
import '../../styles/invoice-detail-modal.css';

function formatRupiah(value) {
	const n = Number(value || 0);
	return 'Rp' + n.toLocaleString('id-ID');
}

function formatDateTime(dateStr) {
	if (!dateStr) return '-';
	const d = new Date(dateStr);
	const day = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
	const time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
	return `${day}, ${time}`;
}

export function InvoiceDetailModal({ isOpen, onClose, loading = false, data = null }) {
	if (!isOpen) return null;

	return (
		<div
			className="invdetail-backdrop"
			onMouseDown={(e) => {
				if (e.target === e.currentTarget) onClose?.();
			}}
		>
			<div className="invdetail">
				<button
					type="button"
					className="invdetail__close"
					onClick={onClose}
					aria-label="Tutup invoice detail"
				>
					×
				</button>

				<div className="invdetail__header">
					<div className="invdetail__title">Invoice</div>
					<div className="invdetail__subtitle">
						{loading ? 'Memuat...' : data ? (data.receipt_number || `#${data.order_id}`) : 'Tidak ada data'}
					</div>
				</div>

				{loading ? (
					<div className="invdetail__loading">Memuat detail transaksi...</div>
				) : !data ? (
					<div className="invdetail__empty">Detail transaksi tidak ditemukan</div>
				) : (
					<>
						<div className="invdetail__meta">
							<div className="invdetail__meta-row">
								<span className="invdetail__label">Toko</span>
								<span className="invdetail__value">{data.store_name || '-'}</span>
							</div>
							<div className="invdetail__meta-row">
								<span className="invdetail__label">Pembeli</span>
								<span className="invdetail__value">{data.buyer_name || data.buyer_id}</span>
							</div>
							<div className="invdetail__meta-row">
								<span className="invdetail__label">Status</span>
								<span className="invdetail__value">{data.status}</span>
							</div>
							<div className="invdetail__meta-row">
								<span className="invdetail__label">Tanggal</span>
								<span className="invdetail__value">{formatDateTime(data.created_at)}</span>
							</div>
							<div className="invdetail__meta-row">
								<span className="invdetail__label">Alamat</span>
								<span className="invdetail__value">{data.shipping_address || '-'}</span>
							</div>
							{data.reject_reason ? (
								<div className="invdetail__meta-row">
									<span className="invdetail__label">Alasan ditolak</span>
									<span className="invdetail__value">{data.reject_reason}</span>
								</div>
							) : null}
						</div>

						<div className="invdetail__items">
							<div className="invdetail__section-title">Item</div>

							{(data.items || []).map((it) => (
								<div key={it.order_item_id || `${it.product_id}-${it.subtotal}`} className="invdetail-item">
									<div className="invdetail-item__thumb">
										{it.image ? (
											<img
												src={it.image}
												alt={it.product_name}
												className="invdetail-item__thumb-img"
												onError={(e) => {
													e.target.style.display = 'none';
												}}
											/>
										) : (
											<div className="invdetail-item__thumb-fallback" />
										)}
									</div>

									<div className="invdetail-item__info">
										<div className="invdetail-item__name">{it.product_name}</div>
										<div className="invdetail-item__qty">
											Qty: {it.quantity} × {formatRupiah(it.price_at_order)}
										</div>
									</div>

									<div className="invdetail-item__subtotal">
										{formatRupiah(it.subtotal)}
									</div>
								</div>
							))}
						</div>

						<div className="invdetail__total">
							<span className="invdetail__total-label">Total</span>
							<span className="invdetail__total-value">{formatRupiah(data.total_price)}</span>
						</div>
					</>
				)}
			</div>
		</div>
	);
}

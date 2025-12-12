import React from 'react';
import '../../styles/invoice-message-card.css';

export function InvoiceMessageCard({ invoice, onOpenInvoice }) {
	if (!invoice) return null;

	const {
		receipt_number,
		title,
		total_price,
		created_at,
		status,
		thumb_url,
	} = invoice;

	return (
		<button
			type="button"
			className="invoice-card"
			onClick={() => onOpenInvoice?.(invoice)}
			aria-label="Buka invoice"
		>
			<div className="invoice-card__thumb">
				{thumb_url ? (
					<img
						src={thumb_url}
						alt=""
						className="invoice-card__thumb-img"
						onError={(e) => {
							e.target.style.display = 'none';
						}}
					/>
				) : (
					<div className="invoice-card__thumb-fallback" />
				)}
			</div>

			<div className="invoice-card__content">
				<div className="invoice-card__receipt">{receipt_number || '-'}</div>
				<div className="invoice-card__title" title={title || ''}>
					{title || 'Invoice'}
				</div>
				<div className="invoice-card__price">{formatRupiah(total_price)}</div>
			</div>

			<div className="invoice-card__right">
				<div className="invoice-card__date">{formatInvoiceDate(created_at)}</div>
				<div className={'invoice-card__badge invoice-card__badge--' + (status || 'default')}>
					<span className="invoice-card__badge-text">{formatOrderStatus(status)}</span>
				</div>
			</div>
		</button>
	);
}

function formatRupiah(n) {
	const val = Number(n || 0);
	return 'Rp' + val.toLocaleString('id-ID');
}

function formatInvoiceDate(iso) {
	if (!iso) return '-';
	try {
		const d = new Date(iso);
		const date = d.toLocaleDateString('id-ID', {
			day: '2-digit',
			month: 'short',
			year: 'numeric',
		});
		const time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.');
		return `${date}, ${time}`;
	} catch {
		return '-';
	}
}

function formatOrderStatus(status) {
	// status DB: waiting_approval, approved, rejected, on_delivery, received
	const s = String(status || '').toLowerCase();
	if (s === 'waiting_approval') return 'Menunggu';
	if (s === 'approved') return 'Disetujui';
	if (s === 'rejected') return 'Ditolak';
	if (s === 'on_delivery') return 'Dikirim';
	if (s === 'received') return 'Diterima';
	return status || 'Status';
}

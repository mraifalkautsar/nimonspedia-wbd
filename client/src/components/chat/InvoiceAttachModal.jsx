import React, { useEffect, useMemo, useState } from 'react';
import '../../styles/invoice-attach-modal.css';

function formatRupiah(value) {
	const n = Number(value || 0);
	return 'Rp' + n.toLocaleString('id-ID');
}

function formatDateTime(dateStr) {
	if (!dateStr) return '';
	const d = new Date(dateStr);
	const day = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
	const time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
	return `${day}, ${time}`;
}

function statusLabel(status) {
	return status || 'Status';
}

export function InvoiceAttachModal({
	isOpen,
	onClose,
	storeName = 'Nama Toko',
	invoices = [],
	loading = false,
	error = null,
	onAttach,
}) {
	const [selectedId, setSelectedId] = useState(null);

	useEffect(() => {
		if (!isOpen) {
			setSelectedId(null);
		}
	}, [isOpen]);

	const safeInvoices = useMemo(() => (Array.isArray(invoices) ? invoices : []), [invoices]);
	const selectedInvoice = safeInvoices.find((x) => Number(x.order_id) === Number(selectedId)) || null;

	if (!isOpen) return null;

	const renderEmptyState = () => {
		if (loading) {
			return <div className="invoice-modal__empty">Memuat transaksi...</div>;
		}

		if (error) {
			return (
				<div className="invoice-modal__empty" style={{ color: '#DC2626' }}>
					{error}
				</div>
			);
		}

		if (!safeInvoices.length) {
			return (
				<div className="invoice-modal__empty">
					Belum ada transaksi dengan {storeName}
				</div>
			);
		}

		return null;
	};

	return (
		<div
			className="invoice-modal-backdrop"
			onMouseDown={(e) => {
				if (e.target === e.currentTarget) onClose?.();
			}}
		>
			<div className="invoice-modal">
				<button
					type="button"
					className="invoice-modal__close-btn"
					onClick={onClose}
					aria-label="Tutup lampirkan transaksi"
				>
					<span className="invoice-modal__close-icon" />
				</button>

				<h2 className="invoice-modal__title">Lampirkan Daftar Transaksi</h2>

				<div className="invoice-modal__list">
					{renderEmptyState() ? (
						renderEmptyState()
					) : (
						safeInvoices.map((inv) => {
							const isSelected = Number(inv.order_id) === Number(selectedId);
							const firstItem = Array.isArray(inv.items) && inv.items.length ? inv.items[0] : null;
							const productName = firstItem?.product_name || 'Transaksi';
							const thumb = firstItem?.image || null;

							return (
								<button
									key={inv.order_id}
									type="button"
									className={'invoice-item' + (isSelected ? ' invoice-item--selected' : '')}
									onClick={() => setSelectedId(inv.order_id)}
								>
									<div className="invoice-item__thumb">
										{thumb ? (
											<img
												src={thumb}
												alt={productName}
												className="invoice-item__thumb-img"
												onError={(e) => {
													e.target.style.display = 'none';
												}}
											/>
										) : (
											<div className="invoice-item__thumb-fallback" />
										)}
									</div>

									<div className="invoice-item__meta">
										<div className="invoice-item__receipt">
											{String(inv.order_id).padStart(10, '0')}NomorReceipt
										</div>

										<div className="invoice-item__product" title={productName}>
											{productName.length > 18 ? productName.slice(0, 18) + '...' : productName}
										</div>

										<div className="invoice-item__price">
											{formatRupiah(inv.total_price)}
										</div>
									</div>

									<div className="invoice-item__right">
										<div className="invoice-item__datetime">
											{formatDateTime(inv.created_at)}
										</div>

										<div className="invoice-item__status">
											<span className="invoice-item__status-pill">
												{statusLabel(inv.status)}
											</span>
										</div>
									</div>
								</button>
							);
						})
					)}
				</div>

				<div className="invoice-modal__footer">
					<button
						type="button"
						className={
							'invoice-modal__attach-btn' +
							(selectedInvoice ? ' invoice-modal__attach-btn--primary' : ' invoice-modal__attach-btn--disabled')
						}
						disabled={!selectedInvoice}
						onClick={() => {
							if (!selectedInvoice) return;
							onAttach?.(selectedInvoice);
						}}
					>
						Lampirkan
					</button>
				</div>
			</div>
		</div>
	);
}
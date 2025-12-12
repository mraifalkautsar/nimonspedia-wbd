import React, { useMemo, useState, useEffect } from 'react';
import '../../styles/product-attach-modal.css';

export function ProductAttachModal({
	isOpen,
	onClose,
	storeName = 'Nama Toko',
	products = [],
	loading = false,
	onAttach,
}) {
	const [search, setSearch] = useState('');
	const [selectedId, setSelectedId] = useState(null);

	useEffect(() => {
		if (isOpen) {
			setSearch('');
			setSelectedId(null);
		}
	}, [isOpen]);

	const safeProducts = Array.isArray(products) ? products : [];
	const hasAnyProduct = safeProducts.length > 0;

	const filteredProducts = useMemo(() => {
		if (!search.trim()) return safeProducts;
		const lower = search.toLowerCase();
		return safeProducts.filter((p) =>
			(p?.name || '').toLowerCase().includes(lower)
		);
	}, [safeProducts, search]);

	const selectedProduct = useMemo(() => {
		return safeProducts.find((p) => Number(p.id) === Number(selectedId)) || null;
	}, [safeProducts, selectedId]);

	const handleAttach = () => {
		if (!selectedProduct || !onAttach) return;
		onAttach(selectedProduct);
	};

	const emptyNode = useMemo(() => {
		if (loading) {
			return (
				<div className="product-modal__empty">
					Memuat produk...
				</div>
			);
		}

		if (!hasAnyProduct) {
			return (
				<div className="product-modal__empty">
					Tidak ada produk pada toko ini
				</div>
			);
		}

		if (hasAnyProduct && filteredProducts.length === 0) {
			return (
				<div className="product-modal__empty">
					Nama produk tidak ditemukan, silakan cari dengan nama produk lain
				</div>
			);
		}

		return null;
	}, [loading, hasAnyProduct, filteredProducts.length]);

	if (!isOpen) return null;

	return (
		<div
			className="product-modal-backdrop"
			onClick={() => onClose?.()}
			role="presentation"
		>
			<div
				className="product-modal"
				onClick={(e) => e.stopPropagation()}
				role="dialog"
				aria-modal="true"
				aria-label="Pilih produk untuk dilampirkan"
			>
				<button
					type="button"
					className="product-modal__close-btn"
					onClick={() => onClose?.()}
					aria-label="Tutup pilih produk"
				>
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
						<path d="M18 6 6 18" />
						<path d="M6 6l12 12" />
					</svg>
				</button>

				<div className="product-modal__header">
					<h2 className="product-modal__title">
						Tambahkan Link Produk
					</h2>
					<p className="product-modal__store-name">
						{storeName}
					</p>
				</div>

				<div className="product-modal__search">
					<div className="product-modal__search-icon" aria-hidden="true">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
							<circle cx="11" cy="11" r="8" />
							<path d="m21 21-4.3-4.3" />
						</svg>
					</div>

					<input
						type="text"
						className="product-modal__search-input"
						placeholder="Masukkan nama produk ..."
						value={search}
						onChange={(e) => setSearch(e.target.value)}
						disabled={loading || !hasAnyProduct}
					/>
				</div>

				<div className="product-modal__list">
					{emptyNode ? (
						emptyNode
					) : (
						filteredProducts.map((p) => {
							const isSelected = Number(p.id) === Number(selectedId);

							return (
								<button
									key={p.id}
									type="button"
									className={
										'product-item' +
										(isSelected ? ' product-item--selected' : '')
									}
									onClick={() => setSelectedId(p.id)}
								>
									<div className="product-item__thumb-wrapper">
										{p.imageUrl ? (
											<img
												src={p.imageUrl}
												alt={p.name}
												className="product-item__thumb"
												onError={(e) => {
													e.target.style.display = 'none';
												}}
											/>
										) : (
											<div className="product-item__thumb-fallback" />
										)}
									</div>

									<div className="product-item__info">
										<div
											className="product-item__name"
											title={p.name}
										>
											{p.name}
										</div>
										<div className="product-item__price">
											{p.priceFormatted ?? p.price ?? 'Rp0'}
										</div>
									</div>
								</button>
							);
						})
					)}
				</div>

				<div className="product-modal__footer">
					<button
						type="button"
						className={
							'product-modal__attach-btn' +
							(selectedProduct
								? ' product-modal__attach-btn--primary'
								: ' product-modal__attach-btn--disabled')
						}
						onClick={handleAttach}
						disabled={!selectedProduct}
					>
						Lampirkan
					</button>
				</div>
			</div>
		</div>
	);
}

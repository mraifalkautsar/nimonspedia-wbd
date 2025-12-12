import React from 'react';
import '../../styles/product-attach-modal.css';

export function ProductMessageCard({ product }) {
	if (!product) return null;

	const handleClick = () => {
		const productUrl = product.url || product.productUrl || `/product/${product.id}`;
		if (productUrl) {
			window.location.href = productUrl;
		}
	};

	return (
		<button
			type="button"
			className="chat-product-card"
			onClick={handleClick}
		>
			<div className="chat-product-card__thumb-wrapper">
				{product.imageUrl ? (
					<img
						src={product.imageUrl}
						alt={product.name}
						className="chat-product-card__thumb"
						onError={(e) => {
							e.target.style.display = 'none';
						}}
					/>
				) : (
					<div className="chat-product-card__thumb-fallback" />
				)}
			</div>
			<div className="chat-product-card__info">
				<div
					className="chat-product-card__name"
					title={product.name}
				>
					{product.name}
				</div>
				<div className="chat-product-card__price">
					{product.priceFormatted ?? product.price ?? 'Rp0'}
				</div>
			</div>
		</button>
	);
}
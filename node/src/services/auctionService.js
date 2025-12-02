const { query, transaction } = require('../config/database');


//Auction Service - Database operations for auctions
class AuctionService {
    //Get auction by ID with product details 
    async getAuctionById(auctionId) {
        const result = await query(
            `SELECT a.*, p.product_name, p.description, p.main_image_path,
              s.store_name, s.store_id
       FROM auctions a
       JOIN products p ON a.product_id = p.product_id
       JOIN stores s ON p.store_id = s.store_id
       WHERE a.auction_id = $1`,
            [auctionId]
        );

        return result.rows[0] || null;
    }

    // Get recent bids for an auction
    async getCurrentBids(auctionId, limit = 10) {
        const result = await query(
            `SELECT ab.*, u.name as bidder_name
       FROM auction_bids ab
       JOIN users u ON ab.bidder_id = u.user_id
       WHERE ab.auction_id = $1
       ORDER BY ab.bid_time DESC
       LIMIT $2`,
            [auctionId, limit]
        );

        return result.rows;
    }

    /**
     * Place a bid (insert bid + update current_price)
     * Uses transaction to ensure atomicity
     */
    async placeBid(auctionId, bidderId, bidAmount) {
        return await transaction(async (client) => {
            // Insert bid
            const bidResult = await client.query(
                `INSERT INTO auction_bids (auction_id, bidder_id, bid_amount, bid_time)
         VALUES ($1, $2, $3, NOW())
         RETURNING *`,
                [auctionId, bidderId, bidAmount]
            );

            // Update current_price in auctions table
            await client.query(
                `UPDATE auctions 
         SET current_price = $1
         WHERE auction_id = $2`,
                [bidAmount, auctionId]
            );

            return bidResult.rows[0];
        });
    }

    /**
     * Validate bid
     * Returns { valid: boolean, error?: string }
     */
    async validateBid(auctionId, bidAmount) {
        const auction = await this.getAuctionById(auctionId);

        if (!auction) {
            return { valid: false, error: 'Auction not found' };
        }

        if (auction.status !== 'active') {
            return { valid: false, error: `Auction is ${auction.status}` };
        }

        const minBid = auction.current_price + auction.min_increment;
        if (bidAmount < minBid) {
            return {
                valid: false,
                error: `Bid must be at least ${minBid} (current: ${auction.current_price} + increment: ${auction.min_increment})`
            };
        }

        return { valid: true };
    }
}

module.exports = new AuctionService();

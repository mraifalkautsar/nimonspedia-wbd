const auctionService = require('../services/auctionService');

function startAuctionScheduler(io, timerManager) {
    console.log('Auction scheduler started (60s interval)');

    setInterval(async () => {
        try {
            const rows = await auctionService.startScheduledAuctions();

            if (rows.length === 0) return;

            console.log(`[Scheduler] ${rows.length} auction(s) started`);

            rows.forEach(auction => {
                const endTime = new Date(auction.end_time).getTime();
                const remaining = Math.ceil((endTime - Date.now()) / 1000);

                if (remaining > 0) {
                    timerManager.startTimer(auction.auction_id, remaining);
                }

                io.to('auction_list_view').emit('auction_started', {
                    auction_id: auction.auction_id,
                    auction: {
                        auction_id: auction.auction_id,
                        starting_price: parseInt(auction.starting_price),
                        current_price: parseInt(auction.current_price),
                        start_time: auction.start_time,
                        end_time: auction.end_time,
                        status: 'active'
                    }
                });
            });
        } catch (err) {
            console.error('[Scheduler] Failed to start auctions:', err.message);
        }
    }, 60000);
}

module.exports = startAuctionScheduler;

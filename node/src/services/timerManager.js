const auctionService = require('./auctionService');

class TimerManager {
    constructor(io) {
        this.timers = new Map();
        this.io = io;
    }

    startTimer(auctionId, duration = 15) {
        this.stopTimer(auctionId);

        const endTime = Date.now() + (duration * 1000);

        // Broadcast end_time once
        this.io.to(`auction_${auctionId}`).emit('timer_update', {
            auction_id: auctionId,
            end_time: endTime,
            server_time: Date.now()
        });

        console.log(`Timer started for auction ${auctionId}: ${duration}s`);

        const interval = setInterval(async () => {
            if (Date.now() >= endTime) {
                await this.handleTimerEnd(auctionId);
            }
        }, 1000);

        this.timers.set(auctionId, { endTime, interval });
    }

    resetTimer(auctionId) {
        console.log(`Timer reset for auction ${auctionId}`);
        this.startTimer(auctionId, 15);
    }

    getTimeRemaining(auctionId) {
        const timer = this.timers.get(auctionId);
        if (!timer) return 0;

        return Math.max(0, Math.ceil((timer.endTime - Date.now()) / 1000));
    }

    getEndTime(auctionId) {
        const timer = this.timers.get(auctionId);
        return timer ? timer.endTime : null;
    }

    stopTimer(auctionId) {
        const timer = this.timers.get(auctionId);
        if (!timer) return;

        clearInterval(timer.interval);
        this.timers.delete(auctionId);
        console.log(`Timer stopped for auction ${auctionId}`);
    }

    async handleTimerEnd(auctionId) {
        this.stopTimer(auctionId);

        try {
            // Race condition protection
            const auction = await auctionService.getAuctionById(auctionId);

            if (!auction) {
                console.log(`Auction ${auctionId} not found`);
                return;
            }

            if (auction.status !== 'active') {
                console.log(`Auction ${auctionId} already ${auction.status}`);
                return;
            }

            console.log(`Ending auction ${auctionId}...`);

            const { winner, orderId } = await auctionService.endAuction(auctionId);

            this.io.to(`auction_${auctionId}`).emit('auction_ended', {
                auction_id: auctionId,
                winner_id: winner?.bidder_id || null,
                final_price: winner?.bid_amount || null,
                order_id: orderId || null,
                ended_at: new Date().toISOString()
            });

            console.log(`Auction ${auctionId} ended. Winner: ${winner?.bidder_id || 'none'}, Order: ${orderId || 'none'}`);
        } catch (error) {
            console.error(`Error ending auction ${auctionId}:`, error);
        }
    }

    getActiveTimers() {
        return Array.from(this.timers.keys());
    }
}

module.exports = TimerManager;

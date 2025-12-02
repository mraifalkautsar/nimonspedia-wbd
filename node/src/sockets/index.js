const sessionAuth = require('./middleware/sessionAuth');
const auctionSocket = require('./auctionSocket');

/**
 * Initialize all socket event handlers
 * @param {Server} io - Socket.IO server instance
 */
function initializeSocketHandlers(io) {
    // Apply session authentication middleware
    io.use(sessionAuth);

    io.on('connection', (socket) => {
        const { userId, role } = socket.data;
        console.log(`User connected: ${userId} (${role}) - Socket: ${socket.id}`);

        // Register auction event handlers
        auctionSocket(io, socket);

        socket.on('disconnect', (reason) => {
            console.log(`User disconnected: ${userId} - Reason: ${reason}`);
        });

        socket.on('error', (error) => {
            console.error(`Socket error for user ${userId}:`, error);
        });
    });

    console.log('Socket event handlers registered');
}

module.exports = initializeSocketHandlers;

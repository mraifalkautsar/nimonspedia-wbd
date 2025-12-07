const chatService = require('../services/chatService');

/**
 * Chat Socket Event Handlers
 * Handles join_room, send_message, and typing events
 */
function chatSocket(io, socket) {
    const { userId, role } = socket.data;

    function getRoomName(store_id, buyer_id) {
        return `chat_${store_id}_${buyer_id}`;
    }

    socket.on('join_room', async (data) => {
        try {
            const { store_id, buyer_id } = data || {};

            if (!store_id || !buyer_id) {
                return socket.emit('chat_error', { message: 'store_id and buyer_id are required' });
            }

            const canJoin = await chatService.canUserJoinRoom(userId, role, store_id, buyer_id);
            if (!canJoin) {
                return socket.emit('chat_error', { message: 'You are not allowed to join this room' });
            }

            const room = await chatService.getOrCreateRoom(store_id, buyer_id);
            const messages = await chatService.getRecentMessages(store_id, buyer_id, 50);
            const roomName = getRoomName(store_id, buyer_id);
            socket.join(roomName);

            socket.emit('chat_state', {
                room,
                messages,
            });

            socket.to(roomName).emit('user_joined', {
                user_id: userId,
                store_id,
                buyer_id,
            });

            console.log(`User ${userId} joined chat room: ${roomName}`);
        } catch (error) {
            console.error('join_room error:', error);
            socket.emit('chat_error', { message: 'Failed to join chat room' });
        }
    });

    socket.on('send_message', async (data) => {
        try {
            const {
                store_id,
                buyer_id,
                message_type,
                content,
                product_id = null,
            } = data || {};

            if (!store_id || !buyer_id || !message_type || !content) {
                return socket.emit('chat_error', {
                    message: 'store_id, buyer_id, message_type, and content are required',
                });
            }

            const allowedTypes = ['text', 'image', 'item_preview'];
            if (!allowedTypes.includes(message_type)) {
                return socket.emit('chat_error', {
                    message: 'Invalid message_type',
                });
            }

            const canJoin = await chatService.canUserJoinRoom(userId, role, store_id, buyer_id);
            if (!canJoin) {
                return socket.emit('chat_error', { message: 'You are not allowed to send message in this room' });
            }

            const savedMessage = await chatService.createMessage({
                store_id,
                buyer_id,
                sender_id: userId,
                message_type,
                content,
                product_id,
            });

            const messagePayload = {
                message_id: savedMessage.message_id,
                store_id: savedMessage.store_id,
                buyer_id: savedMessage.buyer_id,
                sender_id: savedMessage.sender_id,
                message_type: savedMessage.message_type,
                content: savedMessage.content,
                product_id: savedMessage.product_id,
                is_read: savedMessage.is_read,
                created_at: savedMessage.created_at,
            };

            const roomName = getRoomName(store_id, buyer_id);

            socket.emit('message_sent', {
                success: true,
                message: messagePayload,
            });

            io.to(roomName).emit('message_new', messagePayload);

            console.log(
                `User ${userId} sent message in chat room ${roomName}: ${message_type} (${savedMessage.message_id})`
            );
        } catch (error) {
            console.error('send_message error:', error);
            socket.emit('chat_error', { message: 'Failed to send message' });
        }
    });

    socket.on('typing', (data) => {
        try {
            const { store_id, buyer_id, is_typing } = data || {};

            if (!store_id || !buyer_id) {
                return; // ignore silently
            }

            const roomName = getRoomName(store_id, buyer_id);

            socket.to(roomName).emit('typing', {
                store_id,
                buyer_id,
                user_id: userId,
                is_typing: !!is_typing,
            });
        } catch (error) {
            console.error('typing event error:', error);
        }
    });
}

module.exports = chatSocket;
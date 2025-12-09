// node/src/controllers/chatController.js
const chatService = require('../services/chatService');

/**
 * Helper ambil user dari request.
 * Untuk sekarang, biar sederhana kita baca dari header:
 *   x-user-id, x-user-role
 * (nanti bisa kamu sambungkan ke sistem auth beneran.)
 */
function getUserFromRequest(req) {
  const id = Number(req.headers['x-user-id']);
  const role = String(req.headers['x-user-role'] || '').toUpperCase();

  if (!id || !role) return null;
  return { id, role };
}

// GET /api/chat/rooms?role=BUYER|SELLER (optional)
exports.getRooms = async (req, res, next) => {
  try {
    const user = getUserFromRequest(req);
    if (!user) {
      return res.status(401).json({
        success: false,
        error: 'Unauthorized',
      });
    }

    const roleFilter = (req.query.role || user.role || '').toUpperCase();

    const rooms = await chatService.getRoomsForUser({
      userId: user.id,
      role: roleFilter,
    });

    res.json({
      success: true,
      data: rooms,
    });
  } catch (err) {
    next(err);
  }
};

// GET /api/chat/messages?store_id=..&buyer_id=..&limit=..&before=..
exports.getMessages = async (req, res, next) => {
  try {
    const user = getUserFromRequest(req);
    if (!user) {
      return res.status(401).json({
        success: false,
        error: 'Unauthorized',
      });
    }

    const storeId = Number(req.query.store_id);
    const buyerId = Number(req.query.buyer_id);
    const limit = Number(req.query.limit || 50);

    if (!storeId || !buyerId) {
      return res.status(400).json({
        success: false,
        error: 'store_id and buyer_id are required',
      });
    }

    const canJoin = await chatService.canUserJoinRoom(
      user.id,
      user.role,
      storeId,
      buyerId
    );

    if (!canJoin) {
      return res.status(403).json({
        success: false,
        error: 'Not allowed to view this room',
      });
    }

    const messages = await chatService.getRecentMessages(storeId, buyerId, limit);

    res.json({
      success: true,
      data: messages,
    });
  } catch (err) {
    next(err);
  }
};

// POST /api/chat/messages
exports.sendMessage = async (req, res, next) => {
  try {
    const user = getUserFromRequest(req);
    if (!user) {
      return res.status(401).json({
        success: false,
        error: 'Unauthorized',
      });
    }

    const {
      store_id,
      buyer_id,
      message_type,
      content,
      product_id = null,
    } = req.body || {};

    if (!store_id || !buyer_id || !message_type || !content) {
      return res.status(400).json({
        success: false,
        error: 'store_id, buyer_id, message_type, and content are required',
      });
    }

    const allowedTypes = ['text', 'image', 'item_preview'];
    if (!allowedTypes.includes(message_type)) {
      return res.status(400).json({
        success: false,
        error: 'Invalid message_type',
      });
    }

    const canJoin = await chatService.canUserJoinRoom(
      user.id,
      user.role,
      store_id,
      buyer_id
    );

    if (!canJoin) {
      return res.status(403).json({
        success: false,
        error: 'Not allowed to send message in this room',
      });
    }

    const message = await chatService.createMessage({
      store_id,
      buyer_id,
      sender_id: user.id,
      message_type,
      content,
      product_id,
    });

    res.status(201).json({
      success: true,
      data: message,
    });
  } catch (err) {
    next(err);
  }
};

// POST /api/chat/messages/read
exports.markAsRead = async (req, res, next) => {
  try {
    const user = getUserFromRequest(req);
    if (!user) {
      return res.status(401).json({
        success: false,
        error: 'Unauthorized',
      });
    }

    const { store_id, buyer_id } = req.body || {};
    if (!store_id || !buyer_id) {
      return res.status(400).json({
        success: false,
        error: 'store_id and buyer_id are required',
      });
    }

    const canJoin = await chatService.canUserJoinRoom(
      user.id,
      user.role,
      store_id,
      buyer_id
    );

    if (!canJoin) {
      return res.status(403).json({
        success: false,
        error: 'Not allowed to mark messages in this room',
      });
    }

    await chatService.markMessagesAsRead(store_id, buyer_id, user.id);

    res.json({
      success: true,
      data: {
        store_id,
        buyer_id,
      },
    });
  } catch (err) {
    next(err);
  }
};

const { query, transaction } = require('../config/database');

class ChatService {
  async canUserJoinRoom(userId, role, storeId, buyerId) {
    if (role === 'BUYER') {
      return userId === buyerId;
    }

    if (role === 'SELLER') {
      const storeResult = await query(
        `SELECT owner_id FROM stores WHERE store_id = $1`,
        [storeId]
      );

      if (storeResult.rowCount === 0) return false;

      return storeResult.rows[0].owner_id === userId;
    }

    return false;
  }

  async getRoom(storeId, buyerId) {
    const result = await query(
      `SELECT *
       FROM chat_rooms
       WHERE store_id = $1 AND buyer_id = $2`,
      [storeId, buyerId]
    );

    return result.rows[0] || null;
  }

  async getOrCreateRoom(storeId, buyerId) {
    return await transaction(async (client) => {
      const existing = await client.query(
        `SELECT *
         FROM chat_rooms
         WHERE store_id = $1 AND buyer_id = $2`,
        [storeId, buyerId]
      );

      if (existing.rows.length > 0) {
        return existing.rows[0];
      }

      const created = await client.query(
        `INSERT INTO chat_rooms (store_id, buyer_id, last_message_at)
         VALUES ($1, $2, NOW())
         RETURNING *`,
        [storeId, buyerId]
      );

      return created.rows[0];
    });
  }

  async getRecentMessages(storeId, buyerId, limit = 50) {
    const result = await query(
      `SELECT *
       FROM chat_messages
       WHERE store_id = $1 AND buyer_id = $2
       ORDER BY created_at DESC
       LIMIT $3`,
      [storeId, buyerId, limit]
    );
    return result.rows.reverse();
  }

  async createMessage({
    store_id,
    buyer_id,
    sender_id,
    message_type,
    content,
    product_id = null,
  }) {
    return await transaction(async (client) => {
      const msgResult = await client.query(
        `INSERT INTO chat_messages
         (store_id, buyer_id, sender_id, message_type, content, product_id, is_read, created_at)
         VALUES ($1, $2, $3, $4, $5, $6, false, NOW())
         RETURNING *`,
        [store_id, buyer_id, sender_id, message_type, content, product_id]
      );

      const message = msgResult.rows[0];

      await client.query(
        `UPDATE chat_rooms
         SET last_message_at = NOW(), updated_at = NOW()
         WHERE store_id = $1 AND buyer_id = $2`,
        [store_id, buyer_id]
      );

      return message;
    });
  }

  async markMessagesAsRead(storeId, buyerId, readerId) {
    await query(
      `UPDATE chat_messages
       SET is_read = true
       WHERE store_id = $1
         AND buyer_id = $2
         AND sender_id != $3
         AND is_read = false`,
      [storeId, buyerId, readerId]
    );
  }

  // List room untuk BUYER
  async getRoomsForBuyer(buyerId) {
    const result = await query(
      `
      SELECT
        cr.store_id,
        cr.buyer_id,
        cr.last_message_at,
        s.store_name,
        s.store_logo_path,
        (
          SELECT m.content
          FROM chat_messages m
          WHERE m.store_id = cr.store_id
            AND m.buyer_id = cr.buyer_id
          ORDER BY m.created_at DESC
          LIMIT 1
        ) AS last_message,
        (
          SELECT COUNT(*)
          FROM chat_messages m
          WHERE m.store_id = cr.store_id
            AND m.buyer_id = cr.buyer_id
            AND m.sender_id != $1
            AND m.is_read = false
        ) AS unread_count
      FROM chat_rooms cr
      JOIN stores s ON s.store_id = cr.store_id
      WHERE cr.buyer_id = $1
      ORDER BY cr.last_message_at DESC NULLS LAST
      `,
      [buyerId]
    );

    return result.rows;
  }

  // List room untuk SELLER (owner toko)
  async getRoomsForSeller(sellerId) {
    const result = await query(
      `
      SELECT
        cr.store_id,
        cr.buyer_id,
        cr.last_message_at,
        s.store_name,
        s.store_logo_path,
        (
          SELECT m.content
          FROM chat_messages m
          WHERE m.store_id = cr.store_id
            AND m.buyer_id = cr.buyer_id
          ORDER BY m.created_at DESC
          LIMIT 1
        ) AS last_message,
        (
          SELECT COUNT(*)
          FROM chat_messages m
          WHERE m.store_id = cr.store_id
            AND m.buyer_id = cr.buyer_id
            AND m.sender_id != $1
            AND m.is_read = false
        ) AS unread_count
      FROM chat_rooms cr
      JOIN stores s ON s.store_id = cr.store_id
      WHERE s.owner_id = $1
      ORDER BY cr.last_message_at DESC NULLS LAST
      `,
      [sellerId]
    );

    return result.rows;
  }

  // Ambil messages dengan optional pagination "before"
  async getMessages({ storeId, buyerId, limit = 50, before = null }) {
    const params = [storeId, buyerId];
    let beforeCondition = '';
    let limitIndex;

    if (before) {
      beforeCondition = 'AND created_at < $3';
      params.push(before);
      limitIndex = 4;
    } else {
      limitIndex = 3;
    }

    params.push(limit);

    const result = await query(
      `
      SELECT *
      FROM chat_messages
      WHERE store_id = $1
        AND buyer_id = $2
        ${beforeCondition}
      ORDER BY created_at DESC
      LIMIT $${limitIndex}
      `,
      params
    );

    // dikembalikan ascending
    return result.rows.reverse();
  }
}

module.exports = new ChatService();

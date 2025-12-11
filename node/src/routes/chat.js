const express = require('express');
const router = express.Router();
const chatController = require('../controllers/chatController');
const multer = require('multer');
const path = require('path');
const uploadDir = path.join(__dirname, '../../uploads/chat');
const fs = require('fs');
fs.mkdirSync(uploadDir, { recursive: true });

const upload = multer({ dest: uploadDir });

// GET /api/chat/rooms
router.get('/rooms', chatController.getRooms);

// GET /api/chat/messages
router.get('/messages', chatController.getMessages);

// POST /api/chat/messages
router.post('/messages', chatController.sendMessage);

// POST /api/chat/messages/read
router.post('/messages/read', chatController.markAsRead);

// NEW: daftar toko untuk buyer (dropdown + Chat Room)
router.get('/stores', chatController.listStoresForChat);

router.post('/rooms/ensure', chatController.ensureRoom);

router.post('/upload-image', upload.single('image'), chatController.uploadImage);

module.exports = router;
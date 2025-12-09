const express = require('express');
const router = express.Router();
const paymentController = require('../controllers/paymentController');
const { verifyToken } = require('../middleware/auth');

//  Webhook - NO AUTH (verified by Midtrans signature)
router.post('/notification', 
    paymentController.handleNotification.bind(paymentController)
);

//  Public endpoint - Health check
router.get('/health', 
    paymentController.healthCheck.bind(paymentController)
);

//  Protected endpoints - REQUIRE JWT
router.post('/topup', 
    verifyToken,
    paymentController.createTopup.bind(paymentController)
);

router.get('/my-topups', 
    verifyToken,
    paymentController.getUserTopups.bind(paymentController)
);

router.get('/status/:orderId', 
    verifyToken,
    paymentController.getPaymentStatus.bind(paymentController)
);

module.exports = router;
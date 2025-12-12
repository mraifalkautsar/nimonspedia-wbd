<?php
namespace Modules\Auction;

use Modules\Auction\Auction;
use Core\FeatureFlags;

class AuctionController
{
    public function list(): void
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        
        if (!FeatureFlags::isEnabled('auction_enabled')) {
            http_response_code(503);
            echo json_encode([
                'error' => 'Auction feature is temporarily disabled',
                'code' => 'FEATURE_DISABLED'
            ]);
            return;
        }
        
        $status = $_GET['status'] ?? 'active';
        $cursor = isset($_GET['cursor']) ? (int)$_GET['cursor'] : null;
        $search = $_GET['search'] ?? '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
        
        $maxLimit = 50;
        if ($limit > $maxLimit) {
            $limit = $maxLimit;
        }
        
        if (!in_array($status, ['active', 'scheduled'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid status']);
            return;
        }
        
        try {
            $auctionData = Auction::getList($status, $cursor, $search, $limit);
            
            echo json_encode([
                ...$auctionData,
                'server_time' => gmdate('Y-m-d\TH:i:s\Z'),
                'feature_flags' => [
                    'realtime_enabled' => true,
                    'search_enabled' => true
                ]
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to fetch auctions']);
        }
    }

    public function getAuctionDetail(int $id): void
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Credentials: true');
        
        if (!FeatureFlags::isEnabled('auction_enabled')) {
            http_response_code(503);
            echo json_encode([
                'error' => 'Auction feature is temporarily disabled',
                'code' => 'FEATURE_DISABLED'
            ]);
            return;
        }
        
        try {
            $auction = Auction::getDetail($id);
            
            if (!$auction) {
                http_response_code(404);
                echo json_encode(['error' => 'Auction not found']);
                return;
            }
            
            $bids = Auction::getBids($id);
            
            echo json_encode([
                'auction' => $auction,
                'bids' => $bids,
                'serverTime' => round(microtime(true) * 1000)
            ]);
            
        } catch (\Exception $e) {
            error_log("Auction detail error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'error' => 'Failed to fetch auction details',
                'debug' => $e->getMessage()
            ]);
        }
    }
}

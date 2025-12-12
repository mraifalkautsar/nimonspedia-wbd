<?php
namespace Modules\Auction;

use Core\Database;

class Auction
{
    public static function getList(string $status, ?int $cursor, string $search, int $limit = 12): array
    {
        $db = Database::getInstance();
        
        $searchPattern = "%{$search}%";
        
        $cursorCondition = '';
        $params = [
            ':status' => $status,
            ':search1' => $searchPattern,
            ':search2' => $searchPattern,
            ':limit' => $limit + 1
        ];
        
        if ($cursor !== null) {
            $cursorCondition = 'AND a.auction_id < :cursor';
            $params[':cursor'] = $cursor;
        }
        
        $query = "
            SELECT 
                a.auction_id,
                a.starting_price,
                a.current_price,
                a.start_time,
                a.end_time,
                a.status,
                p.product_name,
                p.main_image_path,
                s.store_name,
                COUNT(DISTINCT ab.bidder_id) as total_bidders
            FROM auctions a
            JOIN products p ON a.product_id = p.product_id
            JOIN stores s ON p.store_id = s.store_id
            LEFT JOIN auction_bids ab ON a.auction_id = ab.auction_id
            WHERE a.status = :status
              AND (p.product_name ILIKE :search1 OR s.store_name ILIKE :search2)
              {$cursorCondition}
            GROUP BY a.auction_id, p.product_name, p.main_image_path, s.store_name
            ORDER BY a.auction_id DESC
            LIMIT :limit
        ";
        
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        
        if (!$stmt) {
            throw new \Exception('Failed to fetch auctions');
        }
        
        $auctions = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $auctions[] = [
                'auction_id' => (int)$row['auction_id'],
                'starting_price' => (int)$row['starting_price'],
                'current_price' => $row['current_price'] ? (int)$row['current_price'] : null,
                'start_time' => gmdate('Y-m-d\TH:i:s\Z', strtotime($row['start_time'])),
                'end_time' => !empty($row['end_time']) ? gmdate('Y-m-d\TH:i:s\Z', strtotime($row['end_time'])) : null,
                'status' => $row['status'],
                'product_name' => $row['product_name'],
                'main_image_path' => $row['main_image_path'],
                'store_name' => $row['store_name'],
                'total_bidders' => (int)$row['total_bidders']
            ];
        }
        
        $hasMore = count($auctions) > $limit;
        if ($hasMore) {
            array_pop($auctions);
        }
        
        $nextCursor = $hasMore && !empty($auctions) 
            ? end($auctions)['auction_id'] 
            : null;
        
        return [
            'auctions' => $auctions,
            'next_cursor' => $nextCursor,
            'has_more' => $hasMore
        ];
    }

    public static function getDetail(int $auctionId): ?array
    {
        $db = Database::getInstance();
        
        $query = "
            SELECT 
                a.auction_id,
                a.starting_price,
                a.current_price,
                a.min_increment,
                a.quantity,
                a.start_time,
                a.end_time,
                a.status,
                a.winner_id,
                p.product_id,
                p.product_name,
                p.description,
                p.main_image_path,
                s.store_id,
                s.store_name,
                s.user_id as seller_id,
                COUNT(DISTINCT ab.bidder_id) as total_bidders
            FROM auctions a
            JOIN products p ON a.product_id = p.product_id
            JOIN stores s ON p.store_id = s.store_id
            LEFT JOIN auction_bids ab ON a.auction_id = ab.auction_id
            WHERE a.auction_id = :auction_id
            GROUP BY a.auction_id, p.product_id, p.product_name, p.description, 
                     p.main_image_path, s.store_id, s.store_name, s.user_id
        ";
        
        $stmt = $db->prepare($query);
        $stmt->execute([':auction_id' => $auctionId]);
        
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$row) {
            return null;
        }
        
        return [
            'auction_id' => (int)$row['auction_id'],
            'product_id' => (int)$row['product_id'],
            'product_name' => $row['product_name'],
            'product_description' => $row['description'],
            'product_image' => $row['main_image_path'],
            'store_id' => (int)$row['store_id'],
            'store_name' => $row['store_name'],
            'seller_id' => (int)$row['seller_id'],
            'starting_price' => (int)$row['starting_price'],
            'current_price' => (int)$row['current_price'],
            'min_increment' => (int)$row['min_increment'],
            'quantity' => (int)$row['quantity'],
            'start_time' => gmdate('Y-m-d\TH:i:s\Z', strtotime($row['start_time'])),
            'end_time' => !empty($row['end_time']) ? gmdate('Y-m-d\TH:i:s\Z', strtotime($row['end_time'])) : null,
            'status' => $row['status'],
            'winner_id' => $row['winner_id'] ? (int)$row['winner_id'] : null,
            'total_bidders' => (int)$row['total_bidders']
        ];
    }

    public static function getBids(int $auctionId): array
    {
        $db = Database::getInstance();
        
        $query = "
            SELECT 
                ab.bid_id,
                ab.bidder_id,
                ab.bid_amount,
                ab.bid_time,
                u.name as bidder_name
            FROM auction_bids ab
            JOIN users u ON ab.bidder_id = u.user_id
            WHERE ab.auction_id = :auction_id
            ORDER BY ab.bid_time DESC
            LIMIT 50
        ";
        
        $stmt = $db->prepare($query);
        $stmt->execute([':auction_id' => $auctionId]);
        
        $bids = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $bids[] = [
                'bid_id' => (int)$row['bid_id'],
                'bidder_id' => (int)$row['bidder_id'],
                'bidder_name' => $row['bidder_name'],
                'bid_amount' => (int)$row['bid_amount'],
                'bid_time' => gmdate('Y-m-d\TH:i:s\Z', strtotime($row['bid_time']))
            ];
        }
        
        return $bids;
    }
}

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
                'end_time' => gmdate('Y-m-d\TH:i:s\Z', strtotime($row['end_time'])),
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
}

<?php

namespace modules\Product;

class Synonyms
{
    public static array $dictionary = [
        'laptop' => ['macbook', 'notebook', 'ultrabook', 'asus', 'lenovo', 'acer', 'hp', 'dell', 'chromebook'],
        'phone' => ['iphone', 'samsung', 'galaxy', 'pixel', 'smartphone', 'mobile', 'redmi', 'xiaomi', 'oneplus'],
        'tv' => ['television', 'smart tv', 'led tv', 'oled', 'qled'],
        'headphone' => ['headset', 'earphone', 'earbuds', 'airpods', 'jbl', 'sony', 'bose'],
        'keyboard' => ['mechanical keyboard', 'gaming keyboard', 'logitech', 'corsair', 'razer'],
        'mouse' => ['gaming mouse', 'wireless mouse', 'logitech', 'razer', 'steelseries'],
        'camera' => ['dslr', 'mirrorless', 'canon', 'nikon', 'sony', 'fujifilm'],
        'book' => ['novel', 'fiction', 'non-fiction', 'biography', 'textbook'],
        'shirt' => ['t-shirt', 'polo', 'blouse', 'top'],
        'shoes' => ['sneakers', 'boots', 'sandals', 'heels', 'formal shoes', 'running shoes'],
    ];

    public static function getSynonyms(string $keyword): array
    {
        $lowerKeyword = strtolower($keyword);
        $synonyms = self::$dictionary[$lowerKeyword] ?? [];
        $synonyms[] = $lowerKeyword;
        return array_unique($synonyms);
    }
}

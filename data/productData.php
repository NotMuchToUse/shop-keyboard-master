<?php
$apiUrl = 'https://gearvn.com/collections/ban-phim-may-tinh/products.json?include=metafields[product]&page=1&limit=50';

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
]);

$response = curl_exec($curl);
curl_close($curl);

if (!$response) {
    $products = [];
    return;
}

$data = json_decode($response, true);

if (empty($data['products'])) {
    $products = [];
    return;
}

function formatPrice($price): string
{
    return number_format((int)$price, 0, ',', '.') . 'đ';
}

$products = [];

foreach ($data['products'] as $p) {
    $id = $p['id'];
    $title = $p['title'] ?? '';
    $desc = isset($p['body_html']) ? strip_tags($p['body_html']) : '';
    $tags = $p['tags'] ?? '';
    $priceRaw = $p['variants'][0]['price'] ?? 0;
    $image = $p['images'][0]['src'] ?? '';

    $products[] = [
        'id' => $id,
        'name' => $title,
        'desc' => $desc . ' ' . $tags,
        'price' => formatPrice($priceRaw),
        'image' => $image ?: 'https://via.placeholder.com/300x200?text=No+Image'
    ];
}
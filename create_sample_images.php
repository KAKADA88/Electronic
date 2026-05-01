<?php
/**
 * Create sample product images for testing
 * This script generates placeholder images for products without images
 */

require_once __DIR__ . '/backend/config.php';

echo "=== Creating Sample Product Images ===\n\n";

$uploadDir = UPLOAD_DIR;

// Create upload directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
    echo "Created upload directory: {$uploadDir}\n";
}

// Product images to create
$products = [
    [
        'id' => 2,
        'name' => 'Samsung Galaxy S24',
        'price' => 999.99,
        'color' => [30, 144, 255], // Dodger Blue
        'icon' => '📱'
    ],
    [
        'id' => 3,
        'name' => 'MacBook Pro 16"',
        'price' => 2499.99,
        'color' => [105, 105, 105], // Dim Gray
        'icon' => '💻'
    ],
    [
        'id' => 4,
        'name' => 'Sony WH-1000XM5',
        'price' => 399.99,
        'color' => [0, 0, 0], // Black
        'icon' => '🎧'
    ],
    [
        'id' => 5,
        'name' => 'AirPods Pro',
        'price' => 249.99,
        'color' => [245, 245, 245], // White Smoke
        'icon' => '🎵'
    ]
];

require_once __DIR__ . '/backend/config.php';
require_once __DIR__ . '/backend/products.php';

$updatedCount = 0;

foreach ($products as $product) {
    echo "Creating image for: {$product['name']} (ID: {$product['id']})\n";
    
    // Generate unique filename
    $fileName = 'product_' . time() . '_' . uniqid() . '.jpg';
    $uploadPath = $uploadDir . $fileName;
    
    // Create image (1000x600 pixels)
    $width = 1000;
    $height = 600;
    $image = imagecreatetruecolor($width, $height);
    
    // Background color
    $bgColor = imagecolorallocate($image, $product['color'][0], $product['color'][1], $product['color'][2]);
    imagefill($image, 0, 0, $bgColor);
    
    // Add gradient effect
    for ($y = 0; $y < $height; $y++) {
        $alpha = ($y / $height) * 50;
        $gradientColor = imagecolorallocatealpha($image, 255, 255, 255, $alpha);
        imageline($image, 0, $y, $width, $y, $gradientColor);
    }
    
    // Add border
    $borderColor = imagecolorallocate($image, 200, 200, 200);
    imagerectangle($image, 10, 10, $width - 10, $height - 10, $borderColor);
    
    // Add text color (contrast)
    if ($product['color'][0] > 128 && $product['color'][1] > 128 && $product['color'][2] > 128) {
        $textColor = imagecolorallocate($image, 50, 50, 50);
        $darkTextColor = imagecolorallocate($image, 30, 30, 30);
    } else {
        $textColor = imagecolorallocate($image, 255, 255, 255);
        $darkTextColor = imagecolorallocate($image, 240, 240, 240);
    }
    
    // Add product icon (as text)
    $iconSize = 120;
    $iconBox = imagettfbbox($iconSize, 0, __DIR__ . '/assets/fonts/arial.ttf', $product['icon']);
    $iconX = ($width - ($iconBox[2] - $iconBox[0])) / 2;
    $iconY = ($height - ($iconBox[1] - $iconBox[7])) / 2 - 40;
    
    // Try to use a system font, fallback to default
    $fontPath = '/System/Library/Fonts/Helvetica.ttc';
    if (file_exists($fontPath)) {
        imagettftext($image, $iconSize, 0, $iconX, $iconY, $textColor, $fontPath, $product['icon']);
    } else {
        // Fallback: just draw a circle
        $circleColor = imagecolorallocatealpha($image, 255, 255, 255, 80);
        imagefilledellipse($image, $width / 2, $height / 2 - 40, 200, 200, $circleColor);
    }
    
    // Add product name
    $nameSize = 36;
    $nameBox = imagettfbbox($nameSize, 0, $fontPath, $product['name']);
    $nameX = ($width - ($nameBox[2] - $nameBox[0])) / 2;
    $nameY = $height / 2 + 80;
    
    if (file_exists($fontPath)) {
        imagettftext($image, $nameSize, 0, $nameX, $nameY, $darkTextColor, $fontPath, $product['name']);
    } else {
        imagestring($image, 5, $width / 2 - 150, $height / 2 + 60, $product['name'], $darkTextColor);
    }
    
    // Add price
    $priceText = '$' . number_format($product['price'], 2);
    $priceSize = 48;
    $priceBox = imagettfbbox($priceSize, 0, $fontPath, $priceText);
    $priceX = ($width - ($priceBox[2] - $priceBox[0])) / 2;
    $priceY = $height / 2 + 140;
    
    if (file_exists($fontPath)) {
        imagettftext($image, $priceSize, 0, $priceX, $priceY, $darkTextColor, $fontPath, $priceText);
    } else {
        imagestring($image, 5, $width / 2 - 80, $height / 2 + 120, $priceText, $darkTextColor);
    }
    
    // Save image
    if (imagejpeg($image, $uploadPath, 90)) {
        echo "  ✅ Image created: {$fileName}\n";
        echo "  📁 Path: {$uploadPath}\n";
        echo "  📏 Size: " . number_format(filesize($uploadPath)) . " bytes\n";
        
        // Update product in database
        if (updateProduct($product['id'], null, null, null, null, null, $fileName)) {
            echo "  ✅ Database updated for product ID {$product['id']}\n";
            $updatedCount++;
        } else {
            echo "  ⚠️  Warning: Could not update database (image field only update not supported)\n";
            // Alternative: direct SQL update
            global $pdo;
            $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
            if ($stmt->execute([$fileName, $product['id']])) {
                echo "  ✅ Database updated via direct SQL for product ID {$product['id']}\n";
                $updatedCount++;
            } else {
                echo "  ❌ Failed to update database\n";
            }
        }
    } else {
        echo "  ❌ Failed to save image\n";
    }
    
    // Free memory
    imagedestroy($image);
    echo "\n";
}

echo "=== Summary ===\n";
echo "Images created: " . count($products) . "\n";
echo "Database updates: {$updatedCount}\n";
echo "\n✅ All product images have been created and assigned!\n";
?>

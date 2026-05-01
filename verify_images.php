<?php
/**
 * Image Display Verification Script
 * Tests if uploaded images are accessible and display correctly
 */

require_once __DIR__ . '/backend/config.php';
require_once __DIR__ . '/backend/products.php';

echo "=== Image Display Verification ===\n\n";

// Get all products
$result = getProducts(null, null, 1, 100);
$allProducts = $result['products'];

echo "Total products found: " . count($allProducts) . "\n\n";

$imagesWithIssues = [];
$imagesOk = [];

foreach ($allProducts as $product) {
    echo "Product ID: {$product['id']}\n";
    echo "Name: {$product['name']}\n";
    
    if (!empty($product['image'])) {
        $imagePath = UPLOAD_DIR . $product['image'];
        $imageUrl = SITE_URL . '/assets/images/uploads/' . $product['image'];
        
        echo "Image file: {$product['image']}\n";
        echo "Full path: {$imagePath}\n";
        echo "URL: {$imageUrl}\n";
        
        // Check if file exists
        if (file_exists($imagePath)) {
            $fileSize = filesize($imagePath);
            $filePerms = substr(sprintf('%o', fileperms($imagePath)), -4);
            
            echo "✅ File exists\n";
            echo "   Size: " . number_format($fileSize) . " bytes\n";
            echo "   Permissions: {$filePerms}\n";
            
            // Check if file is readable
            if (is_readable($imagePath)) {
                echo "✅ File is readable\n";
                $imagesOk[] = $product['id'];
            } else {
                echo "❌ File is NOT readable\n";
                $imagesWithIssues[] = ['id' => $product['id'], 'issue' => 'Not readable'];
            }
        } else {
            echo "❌ File does NOT exist\n";
            $imagesWithIssues[] = ['id' => $product['id'], 'issue' => 'File missing'];
        }
    } else {
        echo "ℹ️  No image assigned\n";
    }
    
    echo "\n" . str_repeat('-', 50) . "\n\n";
}

// Summary
echo "=== Summary ===\n";
echo "Products with images: " . count($imagesOk) . "\n";
echo "Products with issues: " . count($imagesWithIssues) . "\n";

if (!empty($imagesWithIssues)) {
    echo "\nIssues found:\n";
    foreach ($imagesWithIssues as $issue) {
        echo "- Product ID {$issue['id']}: {$issue['issue']}\n";
    }
}

// Test image accessibility via HTTP
echo "\n=== HTTP Accessibility Test ===\n";
$testProduct = getProduct(1);
if ($testProduct && !empty($testProduct['image'])) {
    $testImageUrl = SITE_URL . '/assets/images/uploads/' . $testProduct['image'];
    echo "Testing URL: {$testImageUrl}\n";
    
    // Use curl to test HTTP access
    $ch = curl_init($testImageUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        echo "✅ Image is accessible via HTTP (Status: {$httpCode})\n";
    } else {
        echo "❌ Image NOT accessible via HTTP (Status: {$httpCode})\n";
        echo "   This might indicate a web server configuration issue.\n";
    }
}

echo "\n=== Verification Complete ===\n";
?>

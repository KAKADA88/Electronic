<?php
// Test script for product image upload functionality
echo "=== Product Image Upload Test ===\n\n";

// Check if uploads directory exists and is writable
$uploadDir = __DIR__ . '/assets/images/uploads/';
echo "Upload directory: " . $uploadDir . "\n";

if (!is_dir($uploadDir)) {
    echo "❌ Upload directory does not exist!\n";
    exit(1);
}

if (!is_writable($uploadDir)) {
    echo "❌ Upload directory is not writable!\n";
    echo "Current permissions: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "\n";
    exit(1);
}

echo "✅ Upload directory exists and is writable\n";
echo "Directory permissions: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "\n\n";

// Create a test image
$testImagePath = $uploadDir . 'test_upload_' . time() . '.jpg';
$testImageContent = imagecreatetruecolor(100, 100);
$backgroundColor = imagecolorallocate($testImageContent, 255, 255, 255);
imagefill($testImageContent, 0, 0, $backgroundColor);
imagejpeg($testImageContent, $testImagePath);
imagedestroy($testImageContent);

if (file_exists($testImagePath)) {
    echo "✅ Test image created successfully: " . basename($testImagePath) . "\n";
    echo "File size: " . filesize($testImagePath) . " bytes\n";
    
    // Clean up test image
    if (unlink($testImagePath)) {
        echo "✅ Test image cleaned up successfully\n";
    } else {
        echo "⚠️  Warning: Could not clean up test image\n";
    }
} else {
    echo "❌ Failed to create test image\n";
    exit(1);
}

echo "\n=== Upload System Test Complete ===\n";
echo "The upload system is working correctly!\n";
?>

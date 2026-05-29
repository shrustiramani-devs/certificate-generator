<?php
/**
 * Manual autoloader for mPDF
 * This works with manually installed mPDF library
 */

// Set base directory
$mpdfBaseDir = __DIR__ . '/../mpdf';
$srcDir = $mpdfBaseDir . '/src';

// Load dependency stubs FIRST (before mPDF functions that might use them)
if (!trait_exists('setasign\Fpdi\FpdiTrait', false)) {
    require_once __DIR__ . '/setasign-fpdi-stubs.php';
}

if (!class_exists('DeepCopy\DeepCopy', false)) {
    require_once __DIR__ . '/myclabs-deep-copy-stubs.php';
}

// Load PSR stubs if needed (check both LoggerInterface and LoggerAwareInterface)
if (!interface_exists('Psr\Log\LoggerInterface', false) || !interface_exists('Psr\Log\LoggerAwareInterface', false)) {
    require_once __DIR__ . '/psr-log-stubs.php';
}

if (!interface_exists('Psr\Http\Message\MessageInterface', false)) {
    require_once __DIR__ . '/psr-http-message-stubs.php';
}

// Include mPDF functions (after stubs are loaded)
if (file_exists($srcDir . '/functions.php')) {
    require_once $srcDir . '/functions.php';
}

// Simple PSR-4 autoloader for Mpdf namespace and setasign namespace
spl_autoload_register(function ($class) use ($srcDir) {
    // Handle Mpdf namespace
    if (strpos($class, 'Mpdf\\') === 0) {
        $relativeClass = substr($class, 5); // Remove 'Mpdf\' prefix
        $file = $srcDir . '/' . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    
    // Handle setasign\Fpdi namespace (will use stubs if real package not installed)
    if (strpos($class, 'setasign\\Fpdi\\') === 0) {
        // Check if stub file exists and load it
        if (file_exists(__DIR__ . '/setasign-fpdi-stubs.php')) {
            require_once __DIR__ . '/setasign-fpdi-stubs.php';
            // After loading stubs, check if class now exists
            if (class_exists($class) || interface_exists($class) || trait_exists($class)) {
                return true;
            }
        }
    }
    
    // Handle DeepCopy namespace
    if (strpos($class, 'DeepCopy\\') === 0) {
        if (file_exists(__DIR__ . '/myclabs-deep-copy-stubs.php')) {
            require_once __DIR__ . '/myclabs-deep-copy-stubs.php';
            if (class_exists($class)) {
                return true;
            }
        }
    }
    
    return false;
});

// Note: Dependency stubs are loaded above, before the autoloader
// Full FPDI functionality requires: composer require setasign/fpdi:^2.1
// Full DeepCopy functionality requires: composer require myclabs/deep-copy:^1.7

?>


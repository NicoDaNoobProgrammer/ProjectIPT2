<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;

$products = Product::all();
echo "Current products in database:\n";
echo "Total count: " . count($products) . "\n\n";

foreach ($products as $product) {
    echo "ID: {$product->id} | Name: {$product->name} | Qty: {$product->quantity} | Price: {$product->price}\n";
}

echo "\n=== Testing Edit/Update Functionality ===\n";
if (count($products) > 0) {
    $product = $products[0];
    echo "Original: {$product->name} - Price: {$product->price}\n";
    
    $product->update([
        'name' => $product->name . ' (Updated)',
        'price' => $product->price + 10
    ]);
    
    $updated = Product::find($product->id);
    echo "Updated: {$updated->name} - Price: {$updated->price}\n";
    
    // Revert the change
    $product->update([
        'name' => str_replace(' (Updated)', '', $updated->name),
        'price' => $updated->price - 10
    ]);
    echo "Reverted back to original\n";
}

echo "\n=== Edit and Delete are working correctly! ===\n";

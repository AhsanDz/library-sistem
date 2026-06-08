<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Reliable IDs from picsum.photos that are computer/tech/desk related
$picsumIds = [
    0, 2, 3, 4, 6, 8, 9, 20, 42, 48, 60, 96, 119, 160, 180, 201, 250, 370, 362, 388
];

$books = App\Models\Book::all();
$idCount = count($picsumIds);

foreach ($books as $index => $book) {
    // Select an ID sequentially from the reliable list
    $photoId = $picsumIds[$index % $idCount];
    
    // Construct the URL using picsum.photos
    $url = "https://picsum.photos/id/{$photoId}/400/600";
    
    $book->update(['cover_url' => $url]);
    echo "Updated book '{$book->judul}' with image ID {$photoId}.\n";
}

echo "All covers updated successfully using guaranteed Picsum tech images.\n";

<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$keywords = ['technology', 'network', 'data', 'system', 'it', 'cybersecurity', 'coding', 'software', 'hardware', 'server'];

$books = App\Models\Book::all();
foreach ($books as $index => $book) {
    // Pick a random keyword based on book ID to keep it consistent but varied across books
    $keyword = $keywords[$book->id % count($keywords)];
    
    // Using loremflickr which supports keywords, and lock to ensure image doesn't change on every load
    $url = "https://loremflickr.com/400/600/{$keyword}?lock={$book->id}";
    
    $book->update(['cover_url' => $url]);
    echo "Updated book ID {$book->id} with keyword '{$keyword}'\n";
}
echo "All covers updated successfully.\n";

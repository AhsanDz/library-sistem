<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// List of hand-picked, guaranteed high-quality tech/IT images from Unsplash
$unsplashIds = [
    '1518770660439-4636190af475', // Circuit board
    '1550751827-4bd374c3f58b', // Cybersecurity lock/code
    '1451187580459-43490279c0fa', // Server room
    '1504639725590-34d0984388bd', // Coding on screen
    '1525547719571-a2d4ac8945e2', // Laptop and code
    '1488590528505-98d2b5aba04b', // Motherboard macro
    '1555949963-ff9fe0c870eb', // Software code blocks
    '1515630278258-407f6ceabea5', // Data/laptop analysis
    '1523961131990-521eeb436624', // Network cables
    '1614064641983-4ec46c6b4478', // Abstract data/network lines
    '1509059852496-f3822ae057bf', // Artificial Intelligence/Abstract tech
    '1537432376710-34f483c24b06', // Cloud computing / digital abstract
    '1519389953810-65ea7406a1d4', // Green code screen
    '1526374965328-7f61d4dc18c5', // Matrix digital rain
    '1551288049-bebda4e38f71', // Abstract digital data
    '1508921912186-1d1a45ebb3c1', // Keyboard close up
    '1542831371-29b0f74f9713', // Programming syntax
    '1498050108023-c5249f4df085', // Web development
    '1558494949-ef010cbdcc31', // IT servers and data
    '1573164713619-24f4efb730bf'  // Tech abstract blocks
];

$books = App\Models\Book::all();
$idCount = count($unsplashIds);

foreach ($books as $index => $book) {
    // Get a specific ID based on the book index to ensure consistency and spread
    $photoId = $unsplashIds[$index % $idCount];
    
    // Construct direct Unsplash URL with cropping for 400x600
    $url = "https://images.unsplash.com/photo-{$photoId}?w=400&h=600&fit=crop&q=80";
    
    $book->update(['cover_url' => $url]);
    echo "Updated book '{$book->judul}' with tech image.\n";
}

echo "All covers updated successfully using guaranteed tech images.\n";

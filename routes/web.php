<?php

use Illuminate\Support\Facades\Route;

$products = [
    1 => ['id' => 1, 'nom' => 'Gaming Laptop', 'description' => 'High performance laptop with RTX 4060.', 'prix' => 1200, 'image' => 'https://placehold.co/400x300/1f1f1f/8A2BE2?text=Laptop'],
    2 => ['id' => 2, 'nom' => 'Mechanical Keyboard', 'description' => 'Clicky blue switches with RGB lighting.', 'prix' => 85, 'image' => 'https://placehold.co/400x300/1f1f1f/8A2BE2?text=Keyboard'],
    3 => ['id' => 3, 'nom' => 'Wireless Mouse', 'description' => 'Ultra-lightweight esports mouse.', 'prix' => 50, 'image' => 'https://placehold.co/400x300/1f1f1f/8A2BE2?text=Mouse'],
    4 => ['id' => 4, 'nom' => 'Curved Monitor', 'description' => '27-inch 144Hz gaming monitor.', 'prix' => 250, 'image' => 'https://placehold.co/400x300/1f1f1f/8A2BE2?text=Monitor'],
];

Route::get('/', function () use ($products) {
    return view('index', ['products' => $products]);
});

Route::get('/produit/{id}', function ($id) use ($products) {
    if (!isset($products[$id])) {
        abort(404);
    }
    return view('show', ['produit' => $products[$id]]);
});
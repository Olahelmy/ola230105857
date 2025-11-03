<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/minitest', function () {
    $bill = (object)[
        'store' => 'SuperMart',
        'date' => date('Y-m-d'),
        'items' => [
            (object)['name' => 'Apples', 'qty' => 3, 'price' => 10],
            (object)['name' => 'Milk', 'qty' => 2, 'price' => 15],
            (object)['name' => 'Bread', 'qty' => 1, 'price' => 8],
        ]
    ];

    return view('minitest', compact('bill'));
});
Route::get('/transcript', function () {
    $student = (object)[
        'name' => 'Ola Emad',
        'id' => '230105857',
        'term' => 'Fall 2025',
        'courses' => [
            (object)['code' => 'CS101', 'title' => 'Introduction to Computing', 'grade' => 'A', 'credit' => 3],
            (object)['code' => 'MA102', 'title' => 'Calculus I', 'grade' => 'B+', 'credit' => 3],
            (object)['code' => 'PH103', 'title' => 'Physics', 'grade' => 'B', 'credit' => 2],
            (object)['code' => 'EN104', 'title' => 'English Writing', 'grade' => 'A-', 'credit' => 2],
        ]
    ];

    return view('transcript', compact('student'));
});
Route::get('/products', function () {
    $products = [
        (object)[
            'name' => 'Laptop Lenovo IdeaPad 3',
            'price' => 25000,
            'photo' => 'https://m.media-amazon.com/images/I/61DRwfGz8VL._AC_SL1500_.jpg',
            'description' => 'Lenovo laptop 8GB RAM, 512GB SSD, Intel i5 processor.'
        ],
        (object)[
            'name' => 'Samsung Galaxy A35',
            'price' => 17000,
            'photo' => 'https://m.media-amazon.com/images/I/71su8mA0n2L._AC_SL1500_.jpg',
            'description' => 'Samsung smartphone 8GB RAM, 256GB storage, 50MP Camera.'
        ],
        (object)[
            'name' => 'LG Smart TV 50"',
            'price' => 32000,
            'photo' => 'https://m.media-amazon.com/images/I/91taUwBLp0L._AC_SL1500_.jpg',
            'description' => '4K UHD LG Smart TV with WebOS and AI ThinQ.'
        ],
    ];

    return view('products', compact('products'));
});
Route::get('/calculator', function () {
    return view('calculator');
});
Route::get('/gpa', function () {
    return view('gpa');
});

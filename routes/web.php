<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('home');
});

Route::get('/users', function () {
    return 'hello users';
});

//optional pram
Route::get('/users/{id?}', function (?string $id) {
    return "Hello Laravel $id";
});

Route::get('/insert-users', function () {
    DB::table('users')->insert([
        'name' => "maek",
        'email' => 'maek@gmail.com',
        'password' => '123'
    ]);
    return 'insert success';
});
Route::get('/users-list', function () {
    $user = DB::table('users')->get();
    return view('users.index', ['users' => $user]);
});
Route::get('/user/{id}', function ($id) {
    $user = DB::table('users')->where('id', $id)->first();
    if (!empty($user)) {
        return $user;
    } else {
        return "user not found";
    }
});

Route::get('/category', function () {
    $category = DB::table('categories')->get();
    if (!empty($category)) {
        return view('products.category', compact('category'));
    }
    else{
        return "category not found";
    }
});
Route::get('/product', function () {
    $pro = DB::table('products')
        ->join('categories', 'products.cate_id', '=', 'categories.id')
        ->select('products.*', 'categories.cate_name')->get();
    if (!empty($pro)) {
        return view('products.product', compact('pro'));
    } else {
        return "product not found";
    }
});

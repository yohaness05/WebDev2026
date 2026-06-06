<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ArticleController;

Route::prefix('products')->controller(ProductController::class)->group(function () {

    Route::get('/', 'index')->name('products');
    Route::get('/create', 'create')->name('products.create');
    Route::get('/edit/{id}', 'edit')->name('products.edit');
    Route::post('/store', 'store')->name('products.store');
    Route::post('/update/{id}', 'update')->name('products.update');
    Route::get('/show/{id}', 'show')->name('products.show');

});

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/articles/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::post('/comments/{id}/delete', [ArticleController::class, 'deleteComment'])
    ->name('comments.delete');

Route::get('/comments/{id}/edit', [ArticleController::class, 'editComment'])
    ->name('comments.edit');

Route::post('/comments/{id}/update', [ArticleController::class, 'updateComment'])
    ->name('comments.update');

Route::get('/', function () {
    return redirect('/articles');
});

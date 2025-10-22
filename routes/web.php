<?php

use App\Livewire\Index;
use App\Livewire\LoginPage;
use App\Livewire\ProductDetails;
use Illuminate\Support\Facades\Route;

Route::get('/', Index::class);
Route::get('products/{id}', ProductDetails::class);
Route::get('login', LoginPage::class);
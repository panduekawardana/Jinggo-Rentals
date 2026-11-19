<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::livewire('/users', 'users');

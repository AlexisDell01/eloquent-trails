<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\UserSearch;

Route::get('/', UserSearch::class);
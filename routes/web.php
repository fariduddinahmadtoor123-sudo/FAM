<?php

use App\Filament\Pages\ControlRoom;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->to(ControlRoom::getUrl()));

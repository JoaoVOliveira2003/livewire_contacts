<?php

use App\Livewire\EditContact;
use App\Livewire\ConfirmDelete;
use App\Livewire\MainController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', MainController::class)->name('home');
Route::get('/contacts/{id}/delete',ConfirmDelete::class)->name('contacts.delete');
Route::get('/contacts/{id}/edit',EditContact::class)->name('contacts.edit');
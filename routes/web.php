<?php


use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/groups', 'groups')->name('groups');
Route::view('/members', 'members')->name('members');
Route::view('/agendas', 'agendas')->name('agendas');

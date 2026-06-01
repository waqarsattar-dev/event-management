<?php

use App\Http\Controllers\Api\AttendeeController;
use App\Http\Controllers\Api\EventsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('events', EventsController::class);
Route::resource('events.attendees', AttendeeController::class)
    ->scoped()->except(['update']);

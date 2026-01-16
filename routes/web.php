<?php 
 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\ResourceController; 
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\NotificationController; 
use App\Http\Controllers\MaintenanceController; 
use App\Http\Controllers\Admin\UserController; 
use Illuminate\Support\Facades\Auth; 
 
Route::get('/', function () { 
    return view('welcome'); 
}); 
 
// Add your other routes here 

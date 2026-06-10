<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\invoicesArchiveController;
use App\Http\Controllers\Api\invoicesController;
use App\Http\Controllers\Api\invoicesDetailsController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ReportCustomer;
use App\Http\Controllers\Api\sectionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::controller(AuthController::class)->group(function(){
Route::post('/Register','Register');
Route::post('/login','login');
Route::post('/logout','logout');
});

Route::middleware(['jwt.verify'])->group(function(){

Route::controller(sectionController::class)->group(function(){
Route::get('/sections','index');
Route::post('/sections','store');
Route::put('/sections/update/{id}','update');
Route::delete('/sections/destroy/{id}','destroy');
});

Route::controller(ProductController::class)->group(function(){
Route::get('/products','index');
Route::post('/products','store');
Route::put('/products/{id}','update');
Route::delete('/products/destroy/{id}','destroy');
});

Route::controller(invoicesController::class)->group(function(){
Route::get('/invoices','index');
Route::get('/invoices/{id}','show');
Route::post('/invoices','store');
Route::put('/invoices/{id}','update');
Route::put('/staus-update/{id}','change_status');
Route::post('/invoices/archive/{id}', 'archive');
Route::delete('/invoices/destroy/{id}','destroy');
Route::get('/print_invoices/{id}','Print_invoice');
});

Route::controller(invoicesDetailsController::class)->group(function(){
Route::get('/invoices/{invoice_number}/{file_name}','open_file');
});

Route::controller(invoicesArchiveController::class)->group(function(){
   Route::get('/archive', 'index');       
    Route::put('/restory_archive/{id}', 'update'); 
    Route::delete('/destroy_archive/{id}', 'destroy'); 
});

Route::controller(ReportController::class)->group(function(){
Route::post('/reports', 'search');
});

});



<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*Route::get('/', function () {
    return view('welcome');
});

Route::get('/',  function()  { 
    return  'welcome'; 
});*/

Route::get('r1', function() {
    return redirect('r2');
});

Route::get('r2', function() {
    return view('welcome');
});

Route::get('hello/{name}',function($name){
    return 'Hello, '.$name;
});

Route::get('hello/{name?}',  function($name  =  'Everybody'){
    return'Hello,'.$name;
})->name('hello.index');

Route::get('dashboard',function(){
    return'dashboard';
});

Route::group(['prefix'=>'admin'],function(){
    Route::get('dashboard',function(){
        return'admin  dashboard';
    });
});

Route::get('home', [HomeController::class, 'index'])->name('home.index');
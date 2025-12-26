<?php

use Illuminate\Support\Facades\Route;

Route::get('about',function (){
    return view('about');
});

// class-2
// use App\Http\Controllers\{
//     UserController
// };

// Route::get('/user',[UserController::class,'getUser']);
// Route::get('/about',[UserController::class,'about']);

// /// path variable passing
// Route::get('/coment/{com}',[UserController::class,'getUComment']);

// // calling the controller function containing view
// Route::get('/view/{name}',[UserController::class,'callView']);

// Route::get('/login',[UserController::class,'login']);

/// class-1
// Route::get('/', function () {
//     return view('welcome');
// });

// // or directly
// Route::view('/home','home');


// Route::get('/about/{name}',function($name){
//     echo $name;
//     return view('about', ["name"=>$name]);
// });

// route::redirect("/home",'/helome'); // Route will also work


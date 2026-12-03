<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Middleware\EnsureTokenIsValid;

Route::get('/hello laravel', function () {
    return ('home');
}) ->middleware(EnsureTokenIsValid::class);
// paramenter Rounte
// Route::get('/user/{id}',function($id){
//     return "hello $id" ;
// });

// Route::get('/user/{id?}',function(? string $id){
//     return "hello $id" ;
// });
//Insert data
Route::get('/insert-user',function(){
    DB::table('users')
    ->insert([
    'name' => 'vanny',
    'email' => 'vanny234@gmail.com',
    'password'=> '1234',
]);
return "Succss";
});
//Get all data
Route:: get('/getusers',function(){
    $users = DB::table('users')
    ->get();  
    return view('users.index',compact('users'));
    
});
//Get data by id
Route::get('idusers/{id}', function ($id) {
    $user = DB::table('users')->find($id);

    if ($user) {
        return $user;
    }

    return "user not found";
});

//Delete data
Route:: get('delete/{id}',function($id){
   $delete = DB::table('users')->where('id', $id)->delete();
    return $delete;
});
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('feras','FerCont@index');
Route::get('users/{id}','FerCont@show');
Route::resource('product','ProductController');
Route::get('school','SchoolController@index');
Route::get('product/soft/delete/{id}','ProductController@softDelete')->name('soft.delete');



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/profile','profileController@index')->name('Profile');
Route::put('/profile/update','profileController@update')->name('Profile.update');


Route::get('/posts','PosController@index')->name('posts');
Route::get('/posts/trashed','PosController@posttrashed')->name('posts.trashed');
Route::get('/posts/create','PosController@create')->name('post.create');
Route::post('/posts/store','PosController@store')->name('post.store');
Route::get('/posts/show{slug}','PosController@show')->name('post.show');
Route::get('/posts/edit/{id}','PosController@edit')->name('post.edit');
Route::post('/posts/update/{id}','PosController@update')->name('post.update');
Route::get('/posts/destroy/{id}','PosController@destroy')->name('post.destroy');
Route::get('/posts/restore/{id}','PosController@restore')->name('post.restore');




Route::get('/tags','TagController@index')->name('tags');

Route::get('/tag/create','TagController@create')->name('tag.create');
Route::post('/tag/store','TagController@store')->name('tag.store');

Route::get('/tag/edit/{id}','TagController@edit')->name('tag.edit');
Route::post('/tag/update/{id}','TagController@update')->name('tag.update');
Route::get('/tag/destroy/{id}','TagController@destroy')->name('tag.destroy');

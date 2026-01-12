<?php


use Illuminate\Support\Facades\Route;


Route::resource("users", 'UserController');

Route::get('positions/chart', 'PositionController@chart')
    ->name('positions.chart');

Route::get('positions/chart/data', 'PositionController@chartData')
    ->name('positions.chart.data');
Route::get("positions/export/excel", "PositionController@exportExcel")
    ->name("positions.export.excel");

Route::resource("positions", "PositionController");

Route::get('positions/print/pdf', 'PositionController@printPdf')
    ->name('positions.print.pdf');


//Route::get("/users", 'UserController@index')
//    ->name("users.index");
//
//Route::get("/users/create", "UserController@create")
//    ->name("users.create");
//
//Route::post("/users", "UserController@store")
//    ->name("users.store");
//
//Route::get("/users/{user}/edit", "UserController@edit")
//    ->name("users.edit");
//Route::put("/users/{user}", "UserController@update" )
//    ->name("users.update");
//
//Route::delete("/users/{user}", "UserController@destroy")
//    ->name("users.destroy");


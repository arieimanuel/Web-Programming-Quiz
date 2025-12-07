<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
});


Route::get('/Category/IM', function () {
    return view('Category.IM');
})->name('Category.IM');

Route::get('Home', function () {
    return view("Home");
})->name("Home");

Route::get("/Category/SE", function () {
    return view("Category.SE");
})->name("Category.SE");

Route::get("about", function () {
    return view("about");
})->name("about");

Route::get("writers", function () {
    return view("writers");
})->name("writers");

Route::get("/EduContent/PSDView", function () {
    return view("EduContent.PSDView");
})->name("EduContent.PSDView");

Route::get("/EduContent/HCIView", function () {
    return view("EduContent.HCIView");
})->name("EduContent.HCIView");

Route::get("/EduContent/AgileView", function () {
    return view("EduContent.AgileView");
})->name("EduContent.AgileView");

Route::get("/EduContent/CodeReView", function () {
    return view("EduContent.CodeReView");
})->name("EduContent.CodeReView");

Route::get("/EduContent/DITView", function () {
    return view("EduContent.DITView");
})->name("EduContent.DITView");

Route::get("/EduContent/UXView", function () {
    return view("EduContent.UXView");
})->name("EduContent.UXView");

Route::get("/EduContent/MLView", function () {
    return view("EduContent.MLView");
})->name("EduContent.MLView");

Route::get("/EduContent/DLView", function () {
    return view("EduContent.DLView");
})->name("EduContent.DLView");

Route::get("/EduContent/NLPView", function () {
    return view("EduContent.NLPView");
})->name("EduContent.NLPView");


Route::get("/Writers/Jason", function () {
    return view("Writers.Jason");
})->name("Writers.Jason");

Route::get("/Writers/Theo", function () {
    return view("Writers.Theo");
})->name("Writers.Theo");

Route::get("/Writers/Nixon", function () {
    return view("Writers.Nixon");
})->name("Writers.Nixon");

Route::fallback(function () {
    return response()->view('error404', [], 404);
});

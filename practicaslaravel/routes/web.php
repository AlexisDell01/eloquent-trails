<?php

use Illuminate\Support\Facades\Route;

//Dos valores por defecto minimo (Ruta y Controlador)
Route::view('/','landing.index')->name('index');  // El metodo view nos devuelve la ruta sin necesidad de utilizar un controlador
Route::view('/about','landing.about')->name('about');  // El metodo view nos devuelve la ruta sin necesidad de utilizar un controlador




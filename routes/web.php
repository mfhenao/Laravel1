<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
// 1) Inicio
Route::get('/', [MenuController::class, 'home'])->name('home');
// 2) Blog (listado)
Route::get('/blog', [MenuController::class, 'blog'])->name('blog.index');
// 3) Crear (ESTATICA primero)
Route::get('/blog/create', [MenuController::class, 'create'])->name('blog.create');
// 4) Categoria (parametro opcional con ?)
Route::get('/blog/category/{category?}', [MenuController::class,
'category'])
->name('blog.category');
// 5) Post detalle (DINAMICA despues)
Route::get('/blog/{post}', [MenuController::class, 'show'])->name('blog.show');

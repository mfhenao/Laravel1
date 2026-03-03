<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class MenuController extends Controller
{
public function home()
{
return view('menu.home');
}
public function blog()
{
// Simulacion de posts (luego lo conectas a BD)
$posts = [
['slug' => 'laravel', 'title' => 'Aprendiendo Laravel'],
['slug' => 'rutas', 'title' => 'Rutas: estaticas vs
dinamicas'],
['slug' => 'vistas', 'title' => 'De texto a vistas Blade'],
];
return view('menu.blog', compact('posts'));
}
public function create()
{
return view('menu.create');
}
public function show(string $post)
{
return view('menu.show', [
'slug' => $post,
'title' => "Mostrando post: {$post}",
]);
}
public function category(?string $category = null)
{
return view('menu.category', [
'category' => $category,
]);

}
}
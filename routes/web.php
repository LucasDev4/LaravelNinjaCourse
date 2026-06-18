<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/ninjas", function () {
    $ninjas = [
        ["name" => "Lucas", "skill" => 100, "id" => 1],
        ["name" => "Orrico", "skill" => 120, "id" => 2]
    ];
    return view("ninjas.index", ["ola" => "hello", "ninjas" => $ninjas]);
});

Route::get('/ninjas/create', function () {
    return view('ninjas.create');
});

Route::get("/ninjas/{id}", function ($id) {
    return view("ninjas.show", ["id" => $id]);
});


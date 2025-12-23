<?php

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('register', 'AuthController@register');
    $router->post('login', 'AuthController@login');
});

$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->post('/logout', 'AuthController@logout');
});

/*
|--------------------------------------------------------------------------
| MEALS ROUTES
|--------------------------------------------------------------------------
*/

$router->group(['prefix' => 'meals'], function () use ($router) {
    $router->get('/', 'MealController@index');
    $router->post('/', 'MealController@store');
     $router->post('/{id}', 'MealController@update');   // ✅ ADD
    $router->delete('/{id}', 'MealController@destroy');
});

$router->group(['prefix' => 'favorites'], function() use ($router){
    $router->post('/', 'UserMealController@addFavorite');
    $router->get('/', 'UserMealController@getFavorites');
});

$router->group(['prefix' => 'cart'], function() use ($router){
    $router->post('/', 'UserMealController@addCart');
    $router->get('/', 'UserMealController@getCart');
});

$router->options('/{any:.*}', function () {
    return response('', 204);
});

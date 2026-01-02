<?php

$router->get('/', function () use ($router) {
    return $router->app->version();
});

/*
|--------------------------------------------------------------------------
| AUTH (PUBLIC)
|--------------------------------------------------------------------------
*/
$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('register', 'AuthController@register'); // USER REGISTER
    $router->post('login', 'AuthController@login');       // ADMIN + USER
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (ROLE = admin)
|--------------------------------------------------------------------------
*/
// $router->group(['middleware' => 'auth:admin'], function () use ($router) {

//     $router->group(['prefix' => 'meals'], function () use ($router) {
//         $router->post('/', 'MealController@store');
//         $router->post('/{id}', 'MealController@update');
//         $router->delete('/{id}', 'MealController@destroy');
//     });
// });

$router->group(['prefix' => 'meals'], function () use ($router) {
        $router->post('/', 'MealController@store');
        $router->post('/{id}', 'MealController@update');
        $router->delete('/{id}', 'MealController@destroy');
    });

/*
|--------------------------------------------------------------------------
| USER ROUTES (ROLE = user)
|--------------------------------------------------------------------------
*/
// $router->group(['middleware' => 'auth:user'], function () use ($router) {

//     $router->get('/dashboard', function () {
//         return response()->json(['message' => 'Welcome User Dashboard']);
//     });

//     $router->group(['prefix' => 'cart'], function () use ($router) {
//         $router->post('/', 'UserMealController@addCart');
//         $router->get('/', 'UserMealController@getCart');
//     });

//     $router->group(['prefix' => 'favorites'], function () use ($router) {
//         $router->post('/', 'UserMealController@addFavorite');
//         $router->get('/', 'UserMealController@getFavorites');
//     });
// });

    $router->get('/dashboard', function () {
        return response()->json(['message' => 'Welcome User Dashboard']);
    });

    $router->group(['prefix' => 'cart'], function () use ($router) {
        $router->post('/', 'UserMealController@addCart');
        $router->get('/', 'UserMealController@getCart');
    });

    $router->group(['prefix' => 'favorites'], function () use ($router) {
        $router->post('/', 'UserMealController@addFavorite');
        $router->get('/', 'UserMealController@getFavorites');
    });


   $router->post('/orders', 'OrderController@store');
$router->get('/admin/orders', 'OrderController@index');

/*
|--------------------------------------------------------------------------
| PUBLIC MEALS (OPTIONAL – FOR ALL USERS)
|--------------------------------------------------------------------------
*/
$router->get('/meals', 'MealController@index');

/*
|--------------------------------------------------------------------------
| OPTIONS (CORS)
|--------------------------------------------------------------------------
*/
$router->options('/{any:.*}', function () {
    return response('', 204);
});

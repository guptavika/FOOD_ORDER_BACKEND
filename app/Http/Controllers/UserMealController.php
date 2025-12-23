<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Cart;

class UserMealController extends BaseController
{
    // ❤️ ADD TO FAVORITES
    public function addFavorite(Request $request)
    {
        // 🔽 🔽 🔽 VALIDATION YAHAN LAGAO 🔽 🔽 🔽
        $validator = app('validator')->make($request->all(), [
            'meal_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        // 🔼 🔼 🔼 VALIDATION END 🔼 🔼 🔼

        $user_id = 1; // abhi testing ke liye hardcoded
        $meal_id = $request->meal_id;

        $favorite = Favorite::firstOrCreate([
            'user_id' => $user_id,
            'meal_id' => $meal_id
        ]);

        return response()->json($favorite);
    }

    // 📥 GET FAVORITES
    public function getFavorites()
    {
        $user_id = 1;

        $favorites = Favorite::where('user_id', $user_id)
            ->with('meal')
            ->get();

        return response()->json($favorites->pluck('meal'));
    }

    // 🛒 ADD TO CART
    public function addCart(Request $request)
    {
        // 🔽 🔽 🔽 VALIDATION YAHAN LAGAO 🔽 🔽 🔽
        $validator = app('validator')->make($request->all(), [
            'meal_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        // 🔼 🔼 🔼 VALIDATION END 🔼 🔼 🔼

        $user_id = 1;
        $meal_id = $request->meal_id;

        $cart = Cart::firstOrCreate([
            'user_id' => $user_id,
            'meal_id' => $meal_id
        ]);

        return response()->json($cart);
    }

    // 📥 GET CART
    public function getCart()
    {
        $user_id = 1;

        $cart = Cart::where('user_id', $user_id)
            ->with('meal')
            ->get();

        return response()->json($cart->pluck('meal'));
    }
}

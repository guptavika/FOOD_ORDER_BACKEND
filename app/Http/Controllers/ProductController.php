<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index()
    {
        return Meal::all();
    }

    public function store(Request $request)
    {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        return Meal::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'image'=>$imageName
        ]);
    }

    public function delete($id)
    {
        Meal::destroy($id);
        return response()->json(['message'=>'Deleted']);
    }
}


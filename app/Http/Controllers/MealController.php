<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;

class MealController extends Controller
{
    // GET ALL MEALS
    public function index()
    {
        return response()->json(Meal::all());
    }

    // STORE NEW MEAL
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'description' => 'required|string',
            'type' => 'required|in:veg,nonveg,egg',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'required|numeric',
        ]);

        $meal = new Meal();
        $meal->title = $request->title;
        $meal->description = $request->description;
        $meal->type = $request->type;
        
        $meal->price = $request->price;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $uploadPath = base_path('public/uploads');
            if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);
            $image->move($uploadPath, $name);
            $meal->image = $name;
        }

        $meal->save();

        return response()->json([
            'message' => 'Meal added successfully',
            'meal' => $meal
        ], 201);
    }

    // UPDATE MEAL
    public function update(Request $request, $id)
    {
        $meal = Meal::findOrFail($id);

        $this->validate($request, [
            'title' => 'required|string',
            'description' => 'required|string',
            'type' => 'required|in:veg,nonveg,egg',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'required|numeric',
        ]);

        $meal->title = $request->title;
        $meal->description = $request->description;
        $meal->type = $request->type;
        $meal->price = $request->price;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $uploadPath = base_path('public/uploads');
            if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);

            // delete old image
            if ($meal->image && file_exists($uploadPath . '/' . $meal->image)) {
                unlink($uploadPath . '/' . $meal->image);
            }

            $image->move($uploadPath, $name);
            $meal->image = $name;
        }

        $meal->save();

        return response()->json([
            'message' => 'Meal updated successfully',
            'meal' => $meal
        ]);
    }

    // DELETE MEAL
    public function destroy($id)
    {
        $meal = Meal::findOrFail($id);

        if ($meal->image && file_exists(base_path('public/uploads/' . $meal->image))) {
            unlink(base_path('public/uploads/' . $meal->image));
        }

        $meal->delete();

        return response()->json([
            'message' => 'Meal deleted successfully'
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // ======================
    // AUTH
    // ======================

   public function signup(Request $req)
{
    $user = new User();
    $user->name = $req->name;
    $user->email = $req->email;
    $user->password = password_hash($req->password, PASSWORD_BCRYPT);
    $user->save();

    return response()->json([
        'message' => 'Signup successful',
        'user' => $user
    ]);
}


    public function login(Request $req)
    {
        $user = User::where('email', $req->email)->first();

        if ($user && password_verify($req->password, $user->password)) {
            return response()->json([
                'token' => base64_encode($user->id),
                'user'  => $user
            ]);
        }

        return response()->json(['message' => 'Invalid login'], 401);
    }

    // ======================
    // USER CRUD
    // ======================

    public function index()
    {
        return response()->json(User::all());
    }

    public function show($id)
    {
        return response()->json(User::find($id));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => password_hash($request->password, PASSWORD_BCRYPT)
        ]);

        return response()->json($user, 201);
    }

    public function update($id, Request $request)
    {
        $user = User::findOrFail($id);

        $user->update($request->only(['name','email']));

        return response()->json($user, 200);
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted Successfully'], 200);
    }
}

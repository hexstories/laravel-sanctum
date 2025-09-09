<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password"=> "required|min:6",
            "confirm_password" => "required|same:password"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => 0,
                "message" => "Validation errors",
                "data" => $validator->errors()->all()
            ], 422);
        }



         $user = User::create([
             "name" => $request->name,
             "email" => $request->email,
             "password" => bcrypt($request->password),
         ]);

        $response = [];
        $response["token"] = $user->createToken("MyApp")->plainTextToken;
        $response["name"] = $user->name;
        $response["email"] = $user->email;

        return response()->json([
            "status" => 1,
            "message" => "User registered successfully",
             "data" => $response
        ], 201);
    }

    public function login(Request $request){
        if (Auth::attempt([
            "email" => $request->email,
            "password"=>$request->password,
        ])) {
           $user = Auth::user();

            $response = [];
            $response["token"] = $user->createToken("MyApp")->plainTextToken;
            $response["name"] = $user->name;
            $response["email"] = $user->email;

            return response()->json([
                "status" => 1,
                "message" => "User registered successfully",
                "data" => $response
            ], 201);
        }

        return response()->json([
            "status" => 1,
            "message" => "Authentication error.",
            "data" => null
        ], 201);

    }
}

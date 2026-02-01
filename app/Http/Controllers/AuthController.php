<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) {
        $data = $request->all();
        $validator = Validator::make($data,[
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 0,'errors' => $validator->errors()], 422);
        }

        $user = User::create(['name' => $data['name'], 'email' =>$data['email'], 'password' => Hash::make($data['password'])]);
        if($user){
             return response()->json(['status' => 1, 'msg' => 'Registered successfully'], 201);
        }else{
            return response()->json(['status' => 0, 'msg' => 'Something Went Wrong!'], 403);
        }
    }


    public function login(Request $request) {
        $data = $request->all();
        $validator = Validator::make($data,[
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 0,'errors' => $validator->errors()], 422);
        }
        if (!$token = auth('api')->attempt($request->only('email', 'password'))) {
            return response()->json(['status' => 0,'msg' => 'Invalid credentials' ], 401);
        }
         return response()->json(['status' => 1,'token' => $token,'token_type' => 'Bearer','expires_in' => auth('api')->factory()->getTTL() * 60,'msg' => 'Login successfully']);
    }
}

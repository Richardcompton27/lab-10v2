<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    //register user
    public function register(Request $request){
        $incomingData = $request->validate([
            "name"=> ["required", "string", "max:255"],
            "email"=> ["required", "string"],
            "password"=> ["required", "string", "min:3"],

        ]);
        $incomingData["password"] = bcrypt($incomingData["password"]);
        $user = User::create($incomingData);
        //auth()->login($user);
        //print_r($incomingData);
        return redirect("/");
    }
    public function logout(Request $request){
        auth()->logout();
        return redirect("/");
    }
    public function login(Request $request){
        
        $credentials = $request->validate([
            "loginName"=> ["required", "string", "max:255"],
            
            "loginPassword"=> ["required", "string", "min:3"],

        ]);
        $loginData = [
        "name" => $credentials["loginName"],
        "password" => $credentials["loginPassword"]
        ];

        if (auth()->attempt($loginData)) {
            $request->session()->regenerate();
            return redirect("/page1");
        }
        //old way giving errors and possibly wrong data
        /*
        //auth()->login($user);
        if(auth() -> attempt([
            "name" => $credentials["loginName"],
            "password" => $credentials["loginPassword"],
        ])){
            $request->session()->regenerate();
            return redirect("/page1");
           
        };
        return redirect("/page1")->withErrors([
            "loginError" => "incorrect username or password"
        ]);
        return redirect("/page1");*/
        return redirect("/page1")->withErrors([
            "loginError" => "incorrect username or password"
        ]);
    }
}

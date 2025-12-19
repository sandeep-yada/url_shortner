<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        try{
            $data = $request->validate([
                'email'=>'required|email',
                'password'=>'required|min:5',
            ]);

            if(\Auth::attempt($data)){
                \Log::info(\Auth::user()->name);
                return redirect()->route('dashboard');
            }
        }catch(\Exception $e){
            \Log::info('error while login'.$e->getMessage());
        }
        return redirect('/');
    }

    public function logout()
    {
        try{
            \Auth::logout();
            \Log::info(\Auth::user());
        }catch(\Exception $e){
            \Log::info('error while logout'.$e->getMessage());
        }
        return redirect('/');
    }
}

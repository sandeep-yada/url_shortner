<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);
        
        try{    
            if(\Auth::attempt($data)){
                return redirect()->route('dashboard');
            }
        }catch(\Exception $e){
           return back()->withErrors(['error_message' => 'error while generating url '.$e->getMessage()]);
        }
        return back()->withErrors(['error_message' => 'please enter email correct email and password ']);
    }

    public function logout()
    {
        try{
            \Auth::logout();
        }catch(\Exception $e){
            \Log::info('error while logout'.$e->getMessage());
        }
        return redirect('/');
    }
}

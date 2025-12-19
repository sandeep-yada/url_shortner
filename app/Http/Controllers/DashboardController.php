<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        try{
            if(!\Auth::check())
            return redirect('/');

            \Log::info(\Auth::user()->name);


            if(\Auth::user()->roles=='supar_admin')
            return view('supar_admin_dashboard');

            if(\Auth::user()->roles=='admin')
            return view('admin_dashboard');

            if(\Auth::user()->roles=='member')
            return view('member_dashboard');

        }catch(\Exception $e){
            \Log::info('error while login'.$e->getMessage());
        }
        return redirect('/');
    }
}

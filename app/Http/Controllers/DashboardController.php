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


            if(\Auth::user()->roles=='super_admin'){
                $urlData = \App\Models\User::with('urls','company')->where('company_id','!=',null)->get()->toArray();
                return view('super_admin_dashboard',compact('urlData'));   
            }

            if(\Auth::user()->roles=='admin'){
               $companyId =  \Auth::user()->company_id;
               $urlData = \App\Models\User::with('urls','company')->where('company_id',$companyId)->get()->toArray();

               return view('admin_dashboard',compact('urlData'));
            }

            if(\Auth::user()->roles=='member'){
               $userId =  \Auth::user()->id;
               $urlData = \App\Models\User::with('urls','company')->where('id',$userId)->get()->toArray();

               return view('member_dashboard',compact('urlData'));
            }

        }catch(\Exception $e){
            \Log::info('error while getting data'.$e->getMessage());
        }
        return redirect('/');
    }
}

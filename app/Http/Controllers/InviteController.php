<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class InviteController extends Controller
{
    public function index()
    {
        if(\Auth::user()->roles=='admin'){
            $userId = \Auth::user()->id;
            $companyName = \App\Models\User::with('company')->where('id',$userId)->first();
            $companyName = $companyName->company->company_name;
            return view('invite',compact('companyName'));
        }
        return view('invite');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:3',
            'roles'=>'required',
        ]);
        try{
            $companyData = \App\Models\Company::firstOrCreate(['company_name'=>$data['company_name']]);
            
            $userData = \App\Models\User::create([
                'name'=> \Arr::first(explode('@',$data['email'])),
                'email'=>$data['email'],
                'password'=>bcrypt($data['password']),
                'roles'=>$data['roles'],
                'company_id'=>$companyData->id
            ]);

        }catch(\Exception $e){
            back()->withErrors(['error_message' => 'error while inviting  '.$e->getMessage()]);
        }
        return redirect()->route('dashboard');
    }


}

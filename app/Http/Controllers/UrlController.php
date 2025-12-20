<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function index()
    {
        return view('url_form');
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'long_url'=>'required|url',
        ]);

     try{
        
        \App\Models\ShortUrl::create([
            'long_url'=>$data['long_url'],
            'short_url'=> \Str::random(7),
            'user_id'=> \Auth::user()->id,
        ]);

        
        }catch(\Exception $e){
            return back()->withErrors(['error_message' => 'error while generating url '.$e->getMessage()]);
        }
        return redirect()->route('dashboard');
    }

    public function redirect(string $code)
    {
        $shortUrl = \App\Models\ShortUrl::where('short_url', $code)->first();
        if (empty($shortUrl)) {
            abort(404, 'Short URL not found');
        }
        return redirect()->away($shortUrl->long_url);
    }
}

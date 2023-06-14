<?php
 namespace App\Http\Controllers;

 use Illuminate\Http\Request;
 use App\Models\User;
 class Cont extends Controller
 {
     public function index(){
         return view('index');
     }
     public function show($id)
    {
        return view('user.profile', [
            'user' => User::findOrFail($id)
        ]);
    }
 }

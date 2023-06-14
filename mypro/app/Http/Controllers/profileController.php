<?php

namespace App\Http\Controllers;

use App\Models\profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class profileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user=Auth::user();
        $id=Auth::id();

       if($user->profile==null){
          $profile=profile::create([
            'province' => 'tripoli',
            'user_id' => $id,
            'gender' => 'Male',
            'bio' => 'hello ',
            'facebook' => 'http://www.facebook.com'

          ]);

        }
        return view('users.profile')->with('user',$user);
    }


    public function create()
    {

    }


    public function store(Request $request)
    {

    }

    public function show($id)
    {

    }



    public function edit($id)
    {

    }


    public function update(Request $request)
    {
       $this->validate($request,[
            'name' =>'required',
            'province' => 'required',
            'gender' => 'required',
            'bio' => 'required ',

        ]);
        $user =Auth::user();
        $user->name=$request->name;
        $user->profile->province=$request->province;
        $user->profile->gender=$request->gender;
        $user->profile->bio=$request->bio;

       $user->save();
        $user->profile->save();
        if ($request->has('password')){

            $user->password=$request->password;
            $user->save();
        }

        return redirect()->back();
    }



    public function destroy($id)
    {

    }
}

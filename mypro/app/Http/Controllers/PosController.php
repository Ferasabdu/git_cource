<?php

namespace App\Http\Controllers;

use App\Models\id;
use Illuminate\Http\Request;
use App\Models\Pos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tag;
use Illuminate\Support\slug;



class PosController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $post=Pos::all();
        return view('posts.index')->with('post',$post);
    }


    public function posttrashed(){

    $post=Pos::onlyTrashed()->get();
    return view('posts.trashed')->with('post',$post);
    }


    public function create()
    {
        $tags=Tag::all();
        if($tags->count()==0){
          return  redirect()->route('tag.create');
        }
        return view('posts.create')->with('tags',$tags);
    }



    public function store(Request $request)
    {
        $this->validate($request,[
            'title'=>'required',
            'content'=>'required',
            'photo'=>'required',
            'tags'=>'required'

        ]);

    /*  $photo=$request->photo;
        $newphoto=time().$photo->getClientOrginialName();
        $photo->move('uploads/posts'.$newphoto); */
        $post=Pos::create([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'content'=>$request->content,
            'photo'=>$request->content,
            'slug'=>Str::slug($request->title)
        ]);
        $post->tag()->attach($request->tags);

        //$post->save();
        return  redirect()->back();
    }



    public function show( $slug)
    {
        $post=Pos::where('slug',$slug)->first();
    return view('posts.show')->with('post',$post);
    }


    public function edit( $id)
    {
        //$id = Auth::user()->id;
        //$post=Pos::find($id);
        $tags=Tag::all();
        $post=Pos::where('id',$id)->where('user_id',Auth::id())->first();
        return view('posts.edit')->with('post',$post)->with('tags',$tags);

      /*  $id = $request->id;

        dd($id);

        $recipient = Pos::find($id);

       return view('posts.edit')
           ->with('post', $recipient);*/
    }


    public function update(Request $request,  $id)
    {
       // $id = Auth::user()->id;
        $post=Pos::find($id);

        $this->validate($request,[
            'title'=>'required',
            'content'=>'required',
        //  'photo'=>'required|image',

        ]);
       /* if($request->has('photo')){

            $photo=$request->photo;
            $newphoto=time().$photo.getClientOrginalName();
            $photo->move('uploads/posts'.$newphoto);
            $post->photo='uploads/posts'.$newphoto;
        }*/
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();
        $post->tag()->detach($request->tags);

        return redirect()->back();
    }


    public function destroy( $id)
    {
        $post=Pos::find($id);
        $post->delete();
        return redirect()->back();
    }
    public function restore( $id)
    {

        $post=Pos::withTrashed()->where('id',$id)->first();
        $post->restore();
        return redirect()->back();

    }
}

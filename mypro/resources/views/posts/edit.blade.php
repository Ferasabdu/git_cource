@extends('layouts.app')

@section('content')


<div class="container text-center">
    <div class="row">
      <div class="col">
        <div class="jumbotron">
            <h1 class="display-4">edit post</h1>

          </div>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <form action="{{ route('post.update',['id'=>$post->id])}}" method="POST" enctype="multipart/form-data" >
            @csrf
            <div class="form-group">
              <label for="exampleFormControlInput1">Title</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" name="title" value="{{$post->title}}">
            </div>

            <div class="form-group">
                @foreach ( $tags as $item )

                <input type="checkbox" id="exampleFormControlInput2" name="tags"
                @foreach ($post->tag as $item2)
                @if ($item->tag==$item2->tag)
                  checked

                @endif

                @endforeach
                >
                <label for="exampleFormControlInput2">{{$item->tag}}. </label>
                @endforeach
                  </div>

            <div class="form-group">
              <label for="exampleFormControlTextarea1">Content</label>
              <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="content">{{$post->content}}</textarea>
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea2">Photo</label>
                <input type="text" class="form-control" id="exampleFormControlTextarea2"  name="photo" value="{{$post->photo}}">
              </div>

              <div class="form-group">
                <button type="submit" class="btn btn-success"   >Save</button>
              </div>
          </form>
      </div>
    </div>
    </div>
  </div>
  @endsection

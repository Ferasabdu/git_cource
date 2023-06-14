@extends('layouts.app')

@section('content')


<div class="container text-center">
    <div class="row">
      <div class="col">
        <div class="jumbotron">
            <h1 class="display-4">Create post</h1>
            <a class="btn btn-success" href="{{route('posts')}}">All Posts</a>
          </div>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <form action="{{route('post.store')}}" method="POST" >
            @csrf
            <div class="form-group">
              <label for="exampleFormControlInput1">Title</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" name="title">
            </div>
            <div class="form-group">
                @foreach ( $tags as $item )

                <input type="checkbox" id="exampleFormControlInput2" name="tags"  >
                <label for="exampleFormControlInput2">{{$item->tag}} </label>
                @endforeach
                  </div>

            <div class="form-group">
              <label for="exampleFormControlTextarea1">Content</label>
              <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="content"></textarea>
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea2">Photo</label>
                <input type="text" class="form-control" id="exampleFormControlTextarea2"  name="photo">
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

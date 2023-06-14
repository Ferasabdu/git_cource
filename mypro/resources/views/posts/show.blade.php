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
        <div class="card" style="width: 18rem;">
            <img src="..." class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title">{{$post->title}}</h5>
              <p class="card-text">{{$post->content}}</p>
              <p class="card-text">Created At: {{$post->created_at}}</p>
              <p class="card-text">Updated At: {{$post->updated_at}}</p>
              <a href="{{route('posts')}}" class="btn btn-primary">All posts</a>
            </div>
          </div>
      </div>
    </div>
    </div>
  </div>
  @endsection


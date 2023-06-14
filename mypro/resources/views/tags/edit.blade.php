@extends('layouts.app')

@section('content')


<div class="container text-center">
    <div class="row">
      <div class="col">
        <div class="jumbotron">
            <h1 class="display-4">edit post</h1>
            <a class="btn btn-success" href="{{route('tags')}}">All Tags</a>

          </div>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <form action="{{ route('tag.update',['id'=>$tag->id])}}" method="POST" >
            @csrf
            <div class="form-group">
              <label for="exampleFormControlInput1">Tag</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" name="tag" value="{{$tag->tag}}">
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

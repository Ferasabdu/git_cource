@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col">
        <div class="jumbotron" >
            <h1 class="display-4">All posts</h1>
            <a class="btn btn-success" href="{{route('post.create')}}">Create Post</a>

          </div>
        </div>
    </div>
    <div class="row">

        @if ($post->count()>0)



      <div class="col">
        <table class="table table-dark">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">title</th>
                <th scope="col">User</th>
                <th scope="col">Photo</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($post as $item)

                <tr>
                    <th scope="row">{{$item->user->id}}</th>
                    <td>{{$item->title}}</td>
                    <td>{{$item->user->name}}</td>
                    <td>{{$item->photo}}</td>
                    <td  >
                        <a href="{{route('post.show',['slug'=>$item->slug])}}" >
                            <i class="fa fa-eye" ></i>
                        </a>
                        @if ($item->user_id==Auth::id())
                            &nbsp;&nbsp;


                            <a href="{{route('post.edit',['id'=>$item->id])}}" >
                                <i class="fas fa-edit" ></i>
                            </a>
                            <a href="{{route('post.destroy',['id'=>$item->id])}}" >
                                <i class="fas fa-trash-alt" ></i>
                            </a>


                        @endif


                    </td>

                </tr>

                @endforeach


            </tbody>
          </table>
      </div>
      @else
      <div class="col"><div class="alert alert-danger" role="alert">
        No Posts
      </div></div>
@endif
    </div>
  </div>


  @endsection

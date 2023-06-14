@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col">
        <div class="jumbotron" >
            <h1 class="display-4">All Tags</h1>
            <a class="btn btn-success" href="{{route('tag.create')}}">Create Tag</a>

          </div>
        </div>
    </div>
    <div class="row">

        @if ($tags->count()>0)



      <div class="col">
        <table class="table table-dark">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">tag</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($tags as $item)

                <tr>
                    <th scope="row">{{$item->id}}</th>
                    <td>{{$item->tag}}</td>
                    <td  >




                            <a href="{{route('tag.edit',['id'=>$item->id])}}" >
                                <i class="fas fa-edit" ></i>
                            </a>
                            <a href="{{route('tag.destroy',['id'=>$item->id])}}" >
                                <i class="fas fa-trash-alt" ></i>
                            </a>





                    </td>

                </tr>

                @endforeach


            </tbody>
          </table>
      </div>
      @else
      <div class="col"><div class="alert alert-danger" role="alert">
        No Tags
      </div></div>
@endif
    </div>
  </div>


  @endsection

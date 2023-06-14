@extends('product.layouts')
@section('content')

<div class="jumbotron container">
    <h1 class="display-4">Hello, world!</h1>
    <p class="lead">This is a simple hero unit, a simple jumbotron-style component for calling extra attention to featured content or information.</p>
    <hr class="my-4">
    <p>It uses utility classes for typography and spacing to space content out within the larger container.</p>
    <a class="btn btn-primary btn-lg" href="{{ route('product.create')}}" role="button">Create</a>
  </div>
  @if ($message=Session::get('success')))

  <div class="alert alert-primary" role="alert">
    {{$message}}
  </div>

  @endif

<div class="container">

    <table class="table">
        <thead class="thead-dark">
          <tr>
            <th scope="col">#</th>
            <th scope="col">name</th>
            <th scope="col">email</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

            @php
                $i=0;

            @endphp



            @foreach ($products as $key=> $item)

            <tr>
                <th scope="row">{{++$i}}</th>
                <td>{{ $item->name }}</td>
                 <td>{{ $item->email }}</td>
                <td>
                    <div class="container"> <div class="row">
                   <div class="col-sm"> <a href="{{ route('product.edit',$item->id)}}" class="btn btn-success">Update</a> </div>
                   <div  class="col-sm"> <a href="{{ route('product.show',$item->id)}}" class="btn btn-primary btn-lg">Show</a> </div>
                   <div>  <a href="{{ route('soft.delete',$item->id)}}" class="btn btn-danger">Soft Delete</a></div>
                   </div> </div>
                </td>
              </tr>
            @endforeach
        </tbody>
      </table>

</div>
@endsection

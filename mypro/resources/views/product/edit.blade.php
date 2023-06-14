@extends('product.layouts')
@section('content')
<div class="container" >
<form action="{{route('product.update',$product->id)}}" method ="POST">
    @csrf
    <div class="form-group">
        <label for="example">Name </label>
        <input type="text" name="name" class="form-control" id="example" value="{{$product->name}}">
      </div>
    <div class="form-group">
        <label for="exampleFormControlInput1">Email address</label>
        <input type="email" class="form-control" name="email" id="exampleFormControlInput1" value="{{$product->email}}">
      </div>
    <div class="form-group">
      <label for="exampleFormControlTextarea1">Details</label>
      <textarea class="form-control" id="exampleFormControlTextarea1" name="detail" rows="3" > {{$product->detail}}</textarea>
    </div>
 <div class="form-group"> <button type="submit" class="btn btn-success">Save</button> </div>
  </form>
</div>
@endsection

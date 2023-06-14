@extends('layouts.app')

@section('content')

@php
    $genserArr=['Male','Female']
@endphp
<div class="container">
<form method="POST" action="{{ route('Profile.update') }}">
   @csrf
   @method('PUT')

   <div class="form-group">
    <label for="exampleFormControlInput1">name</label>
    <input type="text" class="form-control" id="id_name" value="{{$user->name}}" name="name">
  </div>

   <div class="form-group">
    <label for="exampleFormControlInput1">province</label>
    <input type="text" class="form-control" id="exampleFormControlInput" value="{{$user->profile->province}}" name="province">
  </div>

    <div class="form-group">
      <label for="exampleFormControlInput1">facebook</label>
      <input type="text" class="form-control" id="exampleFormControlInput1" value="{{$user->profile->facebook}}">
    </div>

    <div class="form-group">
      <label for="exampleFormControlSelect2">Gender</label>
      <select  class="form-control" id="exampleFormControlSelect2" name="gender">
        @foreach ( $genserArr as $item)
        <option value="{{$item}}" {{($user->profile->gender==$item) ?'selected':''}} > {{$item}}</option>
        @endforeach



      </select>
    </div>
    <div class="form-group">
      <label for="exampleFormControlTextarea1">Bio</label>
      <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="bio"> {{$user->profile->bio}}</textarea>
    </div>

    <div class="form-group">
        <label for="exampleFormControlInput1">Passwoed</label>
        <input type="password" class="form-control" id="exampleFormControlInput2" name="password">
      </div>

      <div class="form-group">
        <label for="exampleFormControlInput1">confirm password</label>
        <input type="password" class="form-control" id="exampleFormControlInput3" name="c_password">
      </div>

    <div> <button class="btn btn-success" type="subnit">Save</button></div>
  </form>
</div>
@endsection

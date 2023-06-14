@extends('school.layout')
@section('content')




<div class="container" method="POST" >
    <table class="table table-striped table-hover table-condensed">
      <thead>
        <tr>
          <th><strong>No</strong></th>
          <th><strong>Nama Petani</strong></th>
          <th><strong>Alamat</strong></th>

        </tr>
      </thead>
      <tbody>
        @foreach($petani as $key => $data)
        @csrf
    <tr  >
      <th>{{$data->id}}</th>
      <th>{{$data->name}}</th>
      <th>{{$data->email}}</th>

    </tr>
@endforeach
      </tbody>
    </table>
  </div>

  @endsection

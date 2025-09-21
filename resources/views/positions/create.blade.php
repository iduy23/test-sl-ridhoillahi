@extends('layouts.app')

@section('title','Tambah Position')

@section('content')
  <h3>Tambah Position</h3>
  <form action="{{ route('positions.store') }}" method="post">
    @include('positions.form', ['position' => new App\Models\Position])
  </form>
@endsection

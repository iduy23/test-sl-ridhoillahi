@extends('layouts.app')

@section('title','Edit Position')

@section('content')
  <h3>Edit Position</h3>
  <form action="{{ route('positions.update', $position) }}" method="post">
    @csrf
    @method('PUT')
    @include('positions.form')
  </form>
@endsection

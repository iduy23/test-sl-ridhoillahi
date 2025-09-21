@extends('layouts.app')

@section('title','Edit Department')

@section('content')
  <h3>Edit Department</h3>
  <form action="{{ route('departments.update', $department) }}" method="post">
    @csrf
    @method('PUT')
    @include('departments.form')
  </form>
@endsection

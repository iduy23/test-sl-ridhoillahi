@extends('layouts.app')

@section('title','Tambah Department')

@section('content')
  <h3>Tambah Department</h3>
  <form action="{{ route('departments.store') }}" method="post">
    @include('departments.form', ['department' => new App\Models\Department])
  </form>
@endsection

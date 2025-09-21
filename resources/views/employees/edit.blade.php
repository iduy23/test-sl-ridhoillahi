@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
  <h3>Edit Pegawai</h3>
  <form action="{{ route('employees.update', $employee) }}" method="post">
    @csrf
    @method('PUT')
    @include('employees.form')
  </form>
@endsection

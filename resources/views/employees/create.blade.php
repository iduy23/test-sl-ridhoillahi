@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
  <h3>Tambah Pegawai</h3>
  <form action="{{ route('employees.store') }}" method="post">
    @csrf
    {{-- panggil partial form --}}
    @include('employees.form')
  </form>
@endsection

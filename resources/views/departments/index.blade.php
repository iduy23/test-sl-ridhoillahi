@extends('layouts.app')

@section('title','Departments')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Departments</h3>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">Tambah</a>
  </div>

  <form method="get" class="row g-2 mb-3">
    <div class="col-auto">
      <input name="q" class="form-control" placeholder="Cari nama" value="{{ $q }}">
    </div>
    <div class="col-auto">
      <button class="btn btn-secondary">Cari</button>
    </div>
  </form>

  <div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>Nama</th><th>Code</th><th>Deskripsi</th><th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($departments as $d)
          <tr>
            <td>{{ $d->name }}</td>
            <td>{{ $d->code }}</td>
            <td>{{ $d->description }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-warning" href="{{ route('departments.edit',$d) }}">Edit</a>
              <form action="{{ route('departments.destroy',$d) }}" method="post" class="d-inline"
                    onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">{{ $departments->links() }}</div>
@endsection

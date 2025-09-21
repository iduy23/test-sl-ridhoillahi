@extends('layouts.app')

@section('title','Positions')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Positions</h3>
    <a href="{{ route('positions.create') }}" class="btn btn-primary">Tambah</a>
  </div>

  <form method="get" class="row g-2 mb-3">
    <div class="col-auto">
      <input name="q" class="form-control" placeholder="Cari posisi/departemen" value="{{ $q }}">
    </div>
    <div class="col-auto"><button class="btn btn-secondary">Cari</button></div>
  </form>

  <div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>Posisi</th>
          <th>Level</th>
          <th>Departemen</th>
          <th>Deskripsi</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($positions as $p)
          <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->level }}</td>
            <td>{{ $p->department->name ?? '-' }}</td>
            <td>{{ $p->description }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-warning" href="{{ route('positions.edit',$p) }}">Edit</a>
              <form action="{{ route('positions.destroy',$p) }}" method="post" class="d-inline"
                    onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">{{ $positions->links() }}</div>
@endsection

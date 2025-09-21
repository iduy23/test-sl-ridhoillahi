@extends('layouts.app')

@section('title', 'Employees')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Employees</h3>
    <a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>
  </div>

  <form method="get" class="row g-2 mb-3">
    <div class="col-auto">
      <input name="q" class="form-control" placeholder="Cari kode/nama/email" value="{{ $q }}">
    </div>
    <div class="col-auto">
      <button class="btn btn-secondary">Cari</button>
    </div>
  </form>

  <div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>Kode</th><th>Nama</th><th>Departemen</th><th>Jabatan</th>
          <th>Email</th><th>Status</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($employees as $e)
          <tr>
            <td>{{ $e->employee_code }}</td>
            <td>{{ $e->name }}</td>
            <td>{{ $e->department->name ?? '-' }}</td>
            <td>{{ $e->position->name ?? '-' }}</td>
            <td>{{ $e->email }}</td>
            <td>
              <span class="badge {{ $e->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                {{ $e->status }}
              </span>
            </td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-warning" href="{{ route('employees.edit',$e) }}">Edit</a>
              <form action="{{ route('employees.destroy',$e) }}" method="post" class="d-inline"
                    onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $employees->links() }}
  </div>
@endsection

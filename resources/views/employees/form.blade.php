@csrf
<div class="row g-3">

  <div class="col-md-3">
    <label class="form-label">Kode Pegawai</label>
    <input type="text" name="employee_code" class="form-control"
           value="{{ old('employee_code', $employee->employee_code ?? '') }}" required>
    @error('employee_code') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-5">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $employee->name ?? '') }}" required>
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $employee->email ?? '') }}" required>
    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select">
      <option value="">-</option>
      <option value="M" @selected(old('gender', $employee->gender ?? '') === 'M')>Male</option>
      <option value="F" @selected(old('gender', $employee->gender ?? '') === 'F')>Female</option>
    </select>
    @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="date_of_birth" class="form-control"
           value="{{ old('date_of_birth', isset($employee->date_of_birth) ? $employee->date_of_birth->format('Y-m-d') : '') }}">
    @error('date_of_birth') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $employee->phone ?? '') }}">
    @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Tanggal Masuk</label>
    <input type="date" name="hire_date" class="form-control"
           value="{{ old('hire_date', isset($employee->hire_date) ? $employee->hire_date->format('Y-m-d') : '') }}">
    @error('hire_date') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Departemen</label>
    <select name="department_id" class="form-select" required>
      <option value="">Pilih...</option>
      @foreach($departments as $d)
        <option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id ?? '') == $d->id)>
          {{ $d->name }}
        </option>
      @endforeach
    </select>
    @error('department_id') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Jabatan</label>
    <select name="position_id" class="form-select" required>
      <option value="">Pilih...</option>
      @foreach($positions as $p)
        <option value="{{ $p->id }}" @selected(old('position_id', $employee->position_id ?? '') == $p->id)>
          {{ $p->name }}
        </option>
      @endforeach
    </select>
    @error('position_id') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
      <option value="active" @selected(old('status', $employee->status ?? 'active') === 'active')>Active</option>
      <option value="inactive" @selected(old('status', $employee->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
    @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-12">
    <label class="form-label">Alamat</label>
    <textarea name="address" class="form-control" rows="3">{{ old('address', $employee->address ?? '') }}</textarea>
    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mt-3">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
</div>

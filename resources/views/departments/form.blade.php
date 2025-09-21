@csrf
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Nama</label>
    <input name="name" class="form-control" value="{{ old('name', $department->name ?? '') }}" required>
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-4">
    <label class="form-label">Code</label>
    <input name="code" class="form-control" value="{{ old('code', $department->code ?? '') }}">
    @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>
  <div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $department->description ?? '') }}</textarea>
    @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mt-3">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('departments.index') }}" class="btn btn-secondary">Batal</a>
</div>

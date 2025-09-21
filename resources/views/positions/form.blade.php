@csrf
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Departemen</label>
    <select name="department_id" class="form-select" required>
      <option value="">Pilih...</option>
      @foreach($departments as $d)
        <option value="{{ $d->id }}" @selected(old('department_id', $position->department_id ?? '')==$d->id)>
          {{ $d->name }}
        </option>
      @endforeach
    </select>
    @error('department_id') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Nama Posisi</label>
    <input name="name" class="form-control" value="{{ old('name', $position->name ?? '') }}" required>
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Level</label>
    <input name="level" class="form-control" value="{{ old('level', $position->level ?? '') }}">
    @error('level') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $position->description ?? '') }}</textarea>
    @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mt-3">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('positions.index') }}" class="btn btn-secondary">Batal</a>
</div>

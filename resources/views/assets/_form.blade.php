
<form action="{{ $isEdit ? route('assets.update', $asset->id) : route('assets.store') }}"
      method="POST">

    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Nama Aset *</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $asset->name) }}"
                   placeholder="Contoh: Laptop Admin"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori *</label>
            <select name="category_id" class="form-select" required>
                <option value="">Pilih Kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $asset->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Merek</label>
            <input type="text" name="brand" class="form-control"
                   value="{{ old('brand', $asset->brand) }}"
                   placeholder="Contoh: Lenovo">
        </div>

        <div class="col-md-6">
            <label class="form-label">Model</label>
            <input type="text" name="model" class="form-control"
                   value="{{ old('model', $asset->model) }}"
                   placeholder="Contoh: ThinkPad E14">
        </div>

        <div class="col-md-6">
            <label class="form-label">Processor / CPU</label>
            <input type="text" name="cpu" class="form-control"
                   value="{{ old('cpu', $asset->cpu) }}"
                   placeholder="Contoh: Intel Core i5">
        </div>

        <div class="col-md-3">
            <label class="form-label">RAM</label>
            <input type="text" name="ram" class="form-control"
                   value="{{ old('ram', $asset->ram) }}"
                   placeholder="16 GB">
        </div>

        <div class="col-md-3">
            <label class="form-label">Storage</label>
            <input type="text" name="storage" class="form-control"
                   value="{{ old('storage', $asset->storage) }}"
                   placeholder="512 GB SSD">
        </div>

        <div class="col-md-6">
            <label class="form-label">Serial Number</label>
            <input type="text" name="serial_number" class="form-control"
                   value="{{ old('serial_number', $asset->serial_number) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Lokasi</label>
            <select name="location_id" class="form-select">
                <option value="">Pilih Lokasi</option>

                @foreach($locations as $location)
                    <option value="{{ $location->id }}"
                        @selected(old('location_id', $asset->location_id) == $location->id)>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Departemen</label>
            <select name="department_id" class="form-select">
                <option value="">Pilih Departemen</option>

                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        @selected(old('department_id', $asset->department_id) == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Pengguna Aset</label>
            <input type="text" name="assigned_to" class="form-control"
                   value="{{ old('assigned_to', $asset->assigned_to) }}"
                   placeholder="Nama pengguna">
        </div>

        <div class="col-md-6">
            <label class="form-label">Tanggal Pembelian</label>
            <input type="date" name="purchase_date" class="form-control"
                   value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Pembelian (Rp)</label>
            <input type="number" name="purchase_price" class="form-control"
                   min="0" step="0.01"
                   value="{{ old('purchase_price', $asset->purchase_price) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Status Aset *</label>
            <select name="status" class="form-select" required>
                @foreach(['Aktif', 'Rusak', 'Diperbaiki', 'Dihapuskan'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('status', $asset->status ?? 'Aktif') == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Keterangan</label>
            <textarea name="description" class="form-control" rows="4"
                      placeholder="Keterangan tambahan aset">{{ old('description', $asset->description) }}</textarea>
        </div>

    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('assets.index') }}"
           class="btn btn-outline-secondary">
            Batal
        </a>

        <button type="submit" class="btn btn-primary px-4">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aset' }}
        </button>

    </div>

</form>

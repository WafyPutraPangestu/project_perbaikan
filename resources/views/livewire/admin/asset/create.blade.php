<div class="container-app section-sm">
    <div class="page-header">
        <span class="page-header__eyebrow">Manajemen</span>
        <h1 class="page-header__title">Tambah Asset Baru</h1>
        <p class="page-header__description">Tambahkan perangkat baru ke dalam inventory perbaikan.</p>
    </div>

    <div class="card max-w-3xl">
        <form wire:submit="save" class="flex flex-col gap-5">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="form-group">
                    <label class="form-label">Serial Number <span class="text-danger">*</span></label>
                    <input type="text" wire:model="serial_number"
                        class="input @error('serial_number') error @enderror" placeholder="Contoh: SN-2026XYZ">
                    @error('serial_number')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Brand <span class="text-danger">*</span></label>
                    <select wire:model="brand_id" class="input select @error('brand_id') error @enderror">
                        <option value="">Pilih Brand</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="form-group">
                    <label class="form-label">Pemilik / Pengguna <span
                            class="form-label-optional">(Opsional)</span></label>
                    <select wire:model="user_id" class="input select @error('user_id') error @enderror">
                        <option value="">Tidak ada (Tersedia di Gudang)</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select wire:model="status" class="input select @error('status') error @enderror">
                        <option value="active">Active</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="inactive">Inactive / Rusak</option>
                    </select>
                    @error('status')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Spesifikasi <span class="form-label-optional">(Format JSON -
                        Opsional)</span></label>
                <textarea wire:model="specifications" class="input textarea font-mono text-sm @error('specifications') error @enderror"
                    placeholder='{\n  "processor": "Intel i5",\n  "ram": "8GB"\n}'></textarea>
                <span class="form-hint">Tuliskan spesifikasi detail dalam format JSON yang valid.</span>
                @error('specifications')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="divider"></div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.asset.index') }}" wire:navigate class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <span wire:loading.remove wire:target="save">Simpan Asset</span>
                    <span wire:loading wire:target="save" class="livewire-loading">Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</div>

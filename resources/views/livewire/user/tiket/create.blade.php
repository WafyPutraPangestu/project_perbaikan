<div class="container-app section-sm">
    <div class="page-header">
        <span class="page-header__eyebrow">Area Pengguna</span>
        <h1 class="page-header__title">Lapor Kerusakan</h1>
        <p class="page-header__description">Isi formulir di bawah ini untuk melaporkan masalah pada perangkat Anda.</p>
    </div>

    <div class="card max-w-3xl">
        @if ($assets->isEmpty())
            <div class="alert alert-warning mb-6">
                <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                    </path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <div>
                    <div class="alert-title">Perhatian!</div>
                    Anda tidak memiliki perangkat (asset) yang ditugaskan kepada Anda. Anda tidak dapat membuat tiket.
                    Hubungi Admin.
                </div>
            </div>
            <a href="{{ route('user.ticket.index') }}" wire:navigate class="btn btn-outline">Kembali</a>
        @else
            <form wire:submit="save" class="flex flex-col gap-5">

                <div class="form-group">
                    <label class="form-label">Pilih Perangkat (Asset) <span class="text-danger">*</span></label>
                    <select wire:model="asset_id" class="input select @error('asset_id') error @enderror">
                        <option value="">-- Pilih Perangkat Anda --</option>
                        @foreach ($assets as $asset)
                            <option value="{{ $asset->id }}">SN: {{ $asset->serial_number }} -
                                {{ $asset->brands->name ?? 'No Brand' }}</option>
                        @endforeach
                    </select>
                    @error('asset_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Subjek Masalah <span class="text-danger">*</span></label>
                    <input type="text" wire:model="subject" class="input @error('subject') error @enderror"
                        placeholder="Contoh: Layar bergaris, Keyboard mati, dsb.">
                    @error('subject')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Detail Kerusakan <span class="text-danger">*</span></label>
                    <textarea wire:model="description" class="input textarea @error('description') error @enderror"
                        placeholder="Jelaskan secara detail bagaimana dan kapan kerusakan terjadi..."></textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tingkat Prioritas <span class="text-danger">*</span></label>
                    <select wire:model="priority" class="input select @error('priority') error @enderror">
                        <option value="low">Rendah (Bisa ditunda)</option>
                        <option value="medium">Menengah (Mengganggu pekerjaan)</option>
                        <option value="high">Tinggi (Perangkat mati total / Urgent)</option>
                    </select>
                    <span class="form-hint">Pilih seberapa mendesak perbaikan ini bagi pekerjaan Anda.</span>
                    @error('priority')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="divider"></div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('user.ticket.index') }}" wire:navigate class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <span wire:loading.remove wire:target="save">Kirim Laporan</span>
                        <span wire:loading wire:target="save" class="livewire-loading">Mengirim...</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

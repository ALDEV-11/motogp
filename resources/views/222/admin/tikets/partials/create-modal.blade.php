<!-- Create Tiket Modal -->
<div class="modal fade" id="createTiketModal" tabindex="-1" aria-labelledby="createTiketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createTiketModalLabel">
                    <i class="bx bx-plus-circle me-2"></i>Tambah Tiket Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.tikets.store') }}" id="createTiketForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="event_id" class="form-label">Event <span class="text-danger">*</span></label>
                        <select class="form-select @error('event_id') is-invalid @enderror" id="event_id" name="event_id" required>
                            <option value="">-- Pilih Event --</option>
                            @foreach(\App\Models\Event::all() as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->nama_event }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jenis_tiket" class="form-label">Jenis Tiket <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('jenis_tiket') is-invalid @enderror" 
                            id="jenis_tiket" 
                            name="jenis_tiket" 
                            placeholder="Contoh: VIP, Regular, Economy"
                            value="{{ old('jenis_tiket') }}"
                            required>
                        @error('jenis_tiket')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('harga') is-invalid @enderror" 
                            id="harga" 
                            name="harga" 
                            min="1"
                            placeholder="Masukkan harga tiket"
                            value="{{ old('harga') }}"
                            required>
                        <small class="text-muted d-block mt-2">Format: angka (Rp)</small>
                        @error('harga')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kuota" class="form-label">Kuota <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('kuota') is-invalid @enderror" 
                            id="kuota" 
                            name="kuota" 
                            min="1"
                            placeholder="Masukkan jumlah tiket"
                            value="{{ old('kuota') }}"
                            required>
                        @error('kuota')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

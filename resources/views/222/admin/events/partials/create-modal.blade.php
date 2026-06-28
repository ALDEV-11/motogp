<!-- Create Event Modal -->
<div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createEventModalLabel">
                    <i class="bx bx-plus-circle me-2"></i>Tambah Event Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.events.store') }}" id="createEventForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_event" class="form-label">Nama Event <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_event') is-invalid @enderror" 
                            id="nama_event" 
                            name="nama_event" 
                            placeholder="Masukkan nama event"
                            value="{{ old('nama_event') }}"
                            required>
                        @error('nama_event')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="venue_id" class="form-label">Venue <span class="text-danger">*</span></label>
                        <select class="form-select @error('venue_id') is-invalid @enderror" id="venue_id" name="venue_id" required>
                            <option value="">-- Pilih Venue --</option>
                            @foreach($venues as $venue)
                                <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                    {{ $venue->nama_venue }}
                                </option>
                            @endforeach
                        </select>
                        @error('venue_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Event <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control @error('tanggal') is-invalid @enderror" 
                            id="tanggal" 
                            name="tanggal" 
                            value="{{ old('tanggal') }}"
                            required>
                        @error('tanggal')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control @error('deskripsi') is-invalid @enderror" 
                            id="deskripsi" 
                            name="deskripsi" 
                            rows="3"
                            placeholder="Masukkan deskripsi event"
                            required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar (Opsional)</label>
                        <input 
                            type="file" 
                            class="form-control @error('gambar') is-invalid @enderror" 
                            id="gambar" 
                            name="gambar" 
                            accept="image/*">
                        <small class="text-muted d-block mt-2">Format: JPEG, PNG, JPG, GIF | Ukuran maksimal: 2MB</small>
                        @error('gambar')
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

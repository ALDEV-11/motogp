<!-- Create Venue Modal -->
<div class="modal fade" id="createVenueModal" tabindex="-1" aria-labelledby="createVenueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createVenueModalLabel">
                    <i class="bx bx-plus-circle me-2"></i>Tambah Venue Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.venues.store') }}" id="createVenueForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_venue" class="form-label">Nama Venue <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_venue') is-invalid @enderror" 
                            id="nama_venue" 
                            name="nama_venue" 
                            placeholder="Masukkan nama venue"
                            value="{{ old('nama_venue') }}"
                            required>
                        @error('nama_venue')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control @error('alamat') is-invalid @enderror" 
                            id="alamat" 
                            name="alamat" 
                            rows="3"
                            placeholder="Masukkan alamat venue"
                            required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('kapasitas') is-invalid @enderror" 
                            id="kapasitas" 
                            name="kapasitas" 
                            min="1"
                            placeholder="Masukkan kapasitas venue"
                            value="{{ old('kapasitas') }}"
                            required>
                        @error('kapasitas')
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

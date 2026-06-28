<!-- Edit Venue Modal -->
@foreach($venues as $venue)
<div class="modal fade" id="editVenueModal{{ $venue->id }}" tabindex="-1" aria-labelledby="editVenueModalLabel{{ $venue->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editVenueModalLabel{{ $venue->id }}">
                    <i class="bx bx-edit-alt me-2"></i>Edit Venue
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.venues.update', $venue) }}" id="editVenueForm{{ $venue->id }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_venue_{{ $venue->id }}" class="form-label">Nama Venue <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_venue') is-invalid @enderror" 
                            id="edit_nama_venue_{{ $venue->id }}" 
                            name="nama_venue" 
                            placeholder="Masukkan nama venue"
                            value="{{ old('nama_venue', $venue->nama_venue) }}"
                            required>
                        @error('nama_venue')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_alamat_{{ $venue->id }}" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control @error('alamat') is-invalid @enderror" 
                            id="edit_alamat_{{ $venue->id }}" 
                            name="alamat" 
                            rows="3"
                            placeholder="Masukkan alamat venue"
                            required>{{ old('alamat', $venue->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_kapasitas_{{ $venue->id }}" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('kapasitas') is-invalid @enderror" 
                            id="edit_kapasitas_{{ $venue->id }}" 
                            name="kapasitas" 
                            min="1"
                            placeholder="Masukkan kapasitas venue"
                            value="{{ old('kapasitas', $venue->kapasitas) }}"
                            required>
                        @error('kapasitas')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Edit Event Modal -->
@foreach($events as $event)
<div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1" aria-labelledby="editEventModalLabel{{ $event->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEventModalLabel{{ $event->id }}">
                    <i class="bx bx-edit-alt me-2"></i>Edit Event
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.events.update', $event) }}" id="editEventForm{{ $event->id }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_event_{{ $event->id }}" class="form-label">Nama Event <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_event') is-invalid @enderror" 
                            id="edit_nama_event_{{ $event->id }}" 
                            name="nama_event" 
                            placeholder="Masukkan nama event"
                            value="{{ old('nama_event', $event->nama_event) }}"
                            required>
                        @error('nama_event')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_venue_id_{{ $event->id }}" class="form-label">Venue <span class="text-danger">*</span></label>
                        <select class="form-select @error('venue_id') is-invalid @enderror" id="edit_venue_id_{{ $event->id }}" name="venue_id" required>
                            <option value="">-- Pilih Venue --</option>
                            @foreach($venues as $venue)
                                <option value="{{ $venue->id }}" {{ old('venue_id', $event->venue_id) == $venue->id ? 'selected' : '' }}>
                                    {{ $venue->nama_venue }}
                                </option>
                            @endforeach
                        </select>
                        @error('venue_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_{{ $event->id }}" class="form-label">Tanggal Event <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control @error('tanggal') is-invalid @enderror" 
                            id="edit_tanggal_{{ $event->id }}" 
                            name="tanggal" 
                            value="{{ old('tanggal', $event->tanggal->format('Y-m-d')) }}"
                            required>
                        @error('tanggal')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_deskripsi_{{ $event->id }}" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control @error('deskripsi') is-invalid @enderror" 
                            id="edit_deskripsi_{{ $event->id }}" 
                            name="deskripsi" 
                            rows="3"
                            placeholder="Masukkan deskripsi event"
                            required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_gambar_{{ $event->id }}" class="form-label">Gambar (Opsional)</label>
                        @if($event->gambar)
                            <div class="mb-2">
                                <small class="text-muted">Gambar saat ini:</small><br>
                                <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_event }}" style="max-height: 100px;" class="mt-2">
                            </div>
                        @endif
                        <input 
                            type="file" 
                            class="form-control @error('gambar') is-invalid @enderror" 
                            id="edit_gambar_{{ $event->id }}" 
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
                        <i class="bx bx-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

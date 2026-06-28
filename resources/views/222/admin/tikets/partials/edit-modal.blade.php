<!-- Edit Tiket Modal -->
@foreach($tikets as $tiket)
<div class="modal fade" id="editTiketModal{{ $tiket->id }}" tabindex="-1" aria-labelledby="editTiketModalLabel{{ $tiket->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTiketModalLabel{{ $tiket->id }}">
                    <i class="bx bx-edit-alt me-2"></i>Edit Tiket
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.tikets.update', $tiket) }}" id="editTiketForm{{ $tiket->id }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_event_id_{{ $tiket->id }}" class="form-label">Event <span class="text-danger">*</span></label>
                        <select class="form-select @error('event_id') is-invalid @enderror" id="edit_event_id_{{ $tiket->id }}" name="event_id" required>
                            <option value="">-- Pilih Event --</option>
                            @php
                                $events = \App\Models\Event::all();
                            @endphp
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id', $tiket->event_id) == $event->id ? 'selected' : '' }}>
                                    {{ $event->nama_event }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_jenis_tiket_{{ $tiket->id }}" class="form-label">Jenis Tiket <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('jenis_tiket') is-invalid @enderror" 
                            id="edit_jenis_tiket_{{ $tiket->id }}" 
                            name="jenis_tiket" 
                            placeholder="Contoh: VIP, Regular, Economy"
                            value="{{ old('jenis_tiket', $tiket->jenis_tiket) }}"
                            required>
                        @error('jenis_tiket')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_harga_{{ $tiket->id }}" class="form-label">Harga <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('harga') is-invalid @enderror" 
                            id="edit_harga_{{ $tiket->id }}" 
                            name="harga" 
                            min="1"
                            placeholder="Masukkan harga tiket"
                            value="{{ old('harga', $tiket->harga) }}"
                            required>
                        <small class="text-muted d-block mt-2">Format: angka (Rp)</small>
                        @error('harga')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_kuota_{{ $tiket->id }}" class="form-label">Kuota <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('kuota') is-invalid @enderror" 
                            id="edit_kuota_{{ $tiket->id }}" 
                            name="kuota" 
                            min="1"
                            placeholder="Masukkan jumlah tiket"
                            value="{{ old('kuota', $tiket->kuota) }}"
                            required>
                        @error('kuota')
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

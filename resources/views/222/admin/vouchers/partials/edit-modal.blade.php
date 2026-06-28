<!-- Edit Voucher Modal -->
@foreach($vouchers as $voucher)
<div class="modal fade" id="editVoucherModal{{ $voucher->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-edit-alt me-2"></i>Edit Voucher
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_kode_voucher_{{ $voucher->id }}" class="form-label">Kode Voucher <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kode_voucher') is-invalid @enderror" id="edit_kode_voucher_{{ $voucher->id }}" name="kode_voucher" value="{{ old('kode_voucher', $voucher->kode_voucher) }}" required>
                        @error('kode_voucher')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_potongan_harga_{{ $voucher->id }}" class="form-label">Potongan Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('potongan_harga') is-invalid @enderror" id="edit_potongan_harga_{{ $voucher->id }}" name="potongan_harga" value="{{ old('potongan_harga', $voucher->potongan_harga) }}" min="0" required>
                        @error('potongan_harga')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_stok_{{ $voucher->id }}" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="edit_stok_{{ $voucher->id }}" name="stok" value="{{ old('stok', $voucher->stok) }}" min="0" required>
                        @error('stok')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_mulai_{{ $voucher->id }}" class="form-label">Berlaku Mulai (Opsional)</label>
                        <input type="datetime-local" class="form-control @error('tanggal_mulai') is-invalid @enderror" id="edit_tanggal_mulai_{{ $voucher->id }}" name="tanggal_mulai" value="{{ old('tanggal_mulai', $voucher->tanggal_mulai ? $voucher->tanggal_mulai->format('Y-m-d\TH:i') : '') }}">
                        @error('tanggal_mulai')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_berakhir_{{ $voucher->id }}" class="form-label">Berakhir Pada (Opsional)</label>
                        <input type="datetime-local" class="form-control @error('tanggal_berakhir') is-invalid @enderror" id="edit_tanggal_berakhir_{{ $voucher->id }}" name="tanggal_berakhir" value="{{ old('tanggal_berakhir', $voucher->tanggal_berakhir ? $voucher->tanggal_berakhir->format('Y-m-d\TH:i') : '') }}">
                        @error('tanggal_berakhir')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_is_aktif_{{ $voucher->id }}" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('is_aktif') is-invalid @enderror" id="edit_is_aktif_{{ $voucher->id }}" name="is_aktif" required>
                            <option value="1" {{ old('is_aktif', $voucher->is_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_aktif', $voucher->is_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('is_aktif')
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

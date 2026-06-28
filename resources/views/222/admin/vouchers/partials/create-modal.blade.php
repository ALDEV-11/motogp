<!-- Create Voucher Modal -->
<div class="modal fade" id="createVoucherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-plus-circle me-2"></i>Tambah Voucher Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.vouchers.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_voucher" class="form-label">Kode Voucher <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kode_voucher') is-invalid @enderror" id="kode_voucher" name="kode_voucher" value="{{ old('kode_voucher') }}" placeholder="Contoh: PROMO123" required>
                        @error('kode_voucher')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="potongan_harga" class="form-label">Potongan Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('potongan_harga') is-invalid @enderror" id="potongan_harga" name="potongan_harga" value="{{ old('potongan_harga') }}" min="0" required>
                        @error('potongan_harga')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok') }}" min="0" required>
                        @error('stok')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Berlaku Mulai (Opsional)</label>
                        <input type="datetime-local" class="form-control @error('tanggal_mulai') is-invalid @enderror" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}">
                        @error('tanggal_mulai')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_berakhir" class="form-label">Berakhir Pada (Opsional)</label>
                        <input type="datetime-local" class="form-control @error('tanggal_berakhir') is-invalid @enderror" id="tanggal_berakhir" name="tanggal_berakhir" value="{{ old('tanggal_berakhir') }}">
                        @error('tanggal_berakhir')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="is_aktif" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('is_aktif') is-invalid @enderror" id="is_aktif" name="is_aktif" required>
                            <option value="1" {{ old('is_aktif') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('is_aktif')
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

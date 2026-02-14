<div class="modal fade" id="showModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Tambah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-module">
                @csrf
                <input type="hidden" name="id" id="module_id">
                
                <div class="modal-body">
                    <div class="row g-3"> <div class="col-lg-12">
                            <label class="form-label">Judul Masalah <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Internet Mati di Ruang Rapat" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" id="kategori" class="form-select">
                                <option value="">Pilih Kategori...</option>
                                <option value="Hardware">Hardware (Perangkat Keras)</option>
                                <option value="Software">Software (Aplikasi/OS)</option>
                                <option value="Jaringan">Jaringan/Internet</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                            <select name="prioritas" id="prioritas" class="form-select" required>
                                <option value="rendah">Rendah</option>
                                <option value="sedang" selected>Sedang (Default)</option>
                                <option value="tinggi">Tinggi</option>
                                <option value="critical">Critical (Darurat)</option>
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Lokasi Kejadian</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control" placeholder="Contoh: Lantai 2, Meja Admin HR">
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail masalahnya..." required></textarea>
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Lampiran / Bukti Foto</label>
                            <input type="file" name="lampiran" id="lampiran" class="form-control" accept="image/*,.pdf">
                            <small class="text-muted">Format: JPG, PNG, PDF. Maks: 2MB.</small>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
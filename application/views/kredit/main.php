<!-- Test case 1-->
<div class="container-fluid">
	<!-- <?= $user['name']; ?> -->
    <div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-success">HALAMAN INPUT DATA</h6>
		</div>
        <div class="card-body">
            <div class="row">
                <div class="col-3">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link active" id="v-pills-rw-tab" data-toggle="pill" href="#v-pills-rw" role="tab" aria-controls="v-pills-rw" aria-selected="true">Riwayat Pinjaman</a>
                        <a class="nav-link" id="v-pills-character-tab" data-toggle="pill" href="#v-pills-character" role="tab" aria-controls="v-pills-character" aria-selected="false">Character</a>
                        <a class="nav-link" id="v-pills-capacity-tab" data-toggle="pill" href="#v-pills-capacity" role="tab" aria-controls="v-pills-capacity" aria-selected="false">Capacity</a>
                        <a class="nav-link" id="v-pills-capital-tab" data-toggle="pill" href="#v-pills-capital" role="tab" aria-controls="v-pills-capital" aria-selected="false">Capital</a>
						<a class="nav-link" id="v-pills-cashflowa-tab" data-toggle="pill" href="#v-pills-cashflowa" role="tab" aria-controls="v-pills-cashflowa" aria-selected="false">Cashflow Awal</a>
						<a class="nav-link" id="v-pills-cashflow-tab" data-toggle="pill" href="#v-pills-cashflow" role="tab" aria-controls="v-pills-cashflow" aria-selected="false">Cashflow Setelah</a>
						<a class="nav-link" id="v-pills-cashflowlain-tab" data-toggle="pill" href="#v-pills-cashflowlain" role="tab" aria-controls="v-pills-cashflowlain" aria-selected="false">Pengeluaran Lain</a>
                        <a class="nav-link" id="v-pills-condition-tab" data-toggle="pill" href="#v-pills-condition" role="tab" aria-controls="v-pills-condition" aria-selected="false">Condition</a>
                        <a class="nav-link" id="v-pills-collateralt-tab" data-toggle="pill" href="#v-pills-collateralt" role="tab" aria-controls="v-pills-collateralt" aria-selected="false">Collateral Tanah</a>
                        <a class="nav-link" id="v-pills-collateralk-tab" data-toggle="pill" href="#v-pills-collateralk" role="tab" aria-controls="v-pills-collateralk" aria-selected="false">Collateral Kendaraan</a>
                        <a class="nav-link" id="v-pills-usulan-tab" data-toggle="pill" href="#v-pills-usulan" role="tab" aria-controls="v-pills-usulan" aria-selected="false">Usulan</a>
                        <a class="nav-link" id="v-pills-upload-tab" data-toggle="pill" href="#v-pills-upload" role="tab" aria-controls="v-pills-upload" aria-selected="false">Upload Jaminan</a>
                        <a class="nav-link" id="v-pills-print-tab" data-toggle="pill" href="#v-pills-print" role="tab" aria-controls="v-pills-print" aria-selected="false">Cetak</a>
                        <a class="nav-link" id="v-pills-pengajuan-tab" data-toggle="pill" href="#v-pills-pengajuan" role="tab" aria-controls="v-pills-pengajuan" aria-selected="false">Pengajuan</a>
                    </div>
                </div>
                <div class="col-9">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-rw" role="tabpanel" aria-labelledby="v-pills-rw-tab">
							<br>
                            <form id="rp">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="plafond" class="form-label">Plafond (Rp.)*</label>
                                            <input type="text" class="form-control" id="plafond" name="plafond" placeholder="Cth : 12000000">
                                            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label for="status" class="form-label">Status*</label>
                                            <select class="form-control" aria-label="Default select example" id="status" name="status">
                                                <option value=""></option>
                                                <option value="Lunas">Lunas</option>
                                                <option value="Belum Lunas">Belum Lunas</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label for="saldo" class="form-label">Saldo (Rp.)*</label>
                                            <input type="text" class="form-control" id="saldo" name="saldo">
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label for="sejarah" class="form-label">Sejarah*</label>
                                            <select class="form-control" aria-label="Default select example" id="sejarah" name="sejarah">
                                                <option value=""></option>
                                                <option value="Baik">Baik</option>
                                                <option value="Tidak Baik">Tidak Baik</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="data" class="form-label">Data*</label>
                                            <select class="form-control" aria-label="Default select example" id="data" name="data">
                                                <option value=""></option>
                                                <option value="Terlampir">Terlampir</option>
                                                <option value="Tidak Terlampir">Tidak Terlampir</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_rp" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<p class="box">* Jika tidak ada riwayat pinjaman, maka silahkan dikosongi dan lanjut ke character</p>
							
							<div class="card card-body">
								<div id="reload">
									<table class="table table-sm" id="dataRw">
										<thead class="thead-dark">
											<tr>
												<th scope="col">Plafond</th>
												<th scope="col">Status</th>
												<th scope="col">Saldo</th>
												<th scope="col">Aksi</th>
											</tr>
										</thead>
										<tbody id="show_data">
										</tbody>
									</table>
								</div>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-character" role="tabpanel" aria-labelledby="v-pills-character-tab">
                            <form id="character">
                                <div class="modal-body">
                                    <div class="col-md-12 mb-4">
                                        <label for="info_pribadi" class="form-label">Informasi Pribadi*</label>
                                        <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                        <textarea class="form-control" id="info_pribadi" name="info_pribadi"></textarea>
                                    </div>
                                    <div class="col-md-12 mb-4">
                                        <label for="info_perilaku" class="form-label">Informasi Perilaku*</label>
                                        <textarea class="form-control" id="info_perilaku" name="info_perilaku"></textarea>
                                    </div>
                                    <div class="col-md-12 mb-5">
                                        <label for="info_keluarga" class="form-label">Informasi Keluarga*</label>
                                        <textarea class="form-control" id="info_keluarga" name="info_keluarga"></textarea>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <h5>Informasi Karakter</h5>
                                    </div>
                                     <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label for="nm1" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm1" name="nm1">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="al1" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al1" name="al1"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="hp1" class="form-label">Tlp./HP</label>
                                            <input type="text" class="form-control" id="hp1" name="hp1">
                                        </div>
                                    </div>

									<div class="mb-4">
                                        <label for="keterangan0" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan0" name="keterangan0"></textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label for="nm2" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm2" name="nm2">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="al2" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al2" name="al2"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="hp2" class="form-label">Tlp. /HP</label>
                                            <input type="text" class="form-control" id="hp2" name="hp2">
                                        </div>
                                    </div>

									<div class="mb-4">
                                        <label for="keterangan1" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan1" name="keterangan1"></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="nm3" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm3" name="nm3">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="al3" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al3" name="al3"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="hp3" class="form-label">Tlp. /HP</label>
                                            <input type="text" class="form-control" id="hp3" name="hp3">
                                        </div>
                                    </div>

									<div class="mb-4">
                                        <label for="keterangan2" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan2" name="keterangan2"></textarea>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_character" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<p class="box">* Untuk informasi karakter jika hanya 1 atau 2 saja, kolom yang lain dikosongi saja</p>
							<br>
							<div id="reload">
								<table class="table table-sm" id="dataChar">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Info Pribadi</th>
											<th scope="col">Info Perilaku</th>
											<th scope="col">Info Keluarga</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_char">
									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-capacity" role="tabpanel" aria-labelledby="v-pills-capacity-tab">
                            <form id="capacity" class="box">
    <div class="modal-body">
        <div class="row">
            <div class="col-md-4 mb-4">
                <label for="nama_usaha" class="form-label">Nama Bidang Usaha</label>
                <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                <input type="text" class="form-control" id="nama_usaha" name="nama_usaha">
            </div>
            <div class="col-md-4 mb-4">
                <label for="sektor" class="form-label">Sektor Usaha</label>
                <select class="form-control" aria-label="Default select example" id="sektor" name="sektor">
                    <option value="Industri">Industri</option>
                    <option value="Jasa">Jasa</option>
                    <option value="Kontraktor">Kontraktor</option>
                    <option value="Pegawai">Pegawai</option>
                    <option value="Perdagangan">Perdagangan</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Konsumtif">Konsumtif</option>
                </select>
            </div>
            <div class="col-md-4 mb-4">
                <label for="bidang" class="form-label">Bidang Usaha</label>
                <input type="text" class="form-control" id="bidang" name="bidang">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mb-4">
                <label for="alamat_usaha" class="form-label">Alamat Usaha / Kantor</label>
                <textarea class="form-control" id="alamat_usaha" name="alamat_usaha"></textarea>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <label for="status_usaha" class="form-label">Status Tempat Usaha / Kantor</label>
                <select class="form-control" aria-label="Default select example" id="status_usaha" name="status_usaha">
                    <option value="Milik Sendiri">Milik Sendiri</option>
                    <option value="Milik Keluarga/Ortu">Milik Keluarga/Ortu</option>
                    <option value="Instansi">Instansi</option>
                    <option value="Kontrak">Kontrak</option>
                    <option value="Kredit">Kredit</option>
                </select>
            </div>
            <div class="col-md-4 mb-4">
                <label for="tlp_usaha" class="form-label">No. Tlp Usaha / Kantor</label>
                <input type="text" class="form-control" id="tlp_usaha" name="tlp_usaha">
            </div>
            <div class="col-md-4 mb-4">
                <label for="tgl_mulai" class="form-label">Tanggal Mulai Usaha</label>
                <input type="date" class="form-control" id="tgl_mulai" name="tgl_mulai">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <label for="tgl_nasabah" class="form-label">Jadi Nasabah Sejak</label>
                <input type="date" class="form-control" id="tgl_nasabah" name="tgl_nasabah">
            </div>
            <div class="col-md-4 mb-4">
                <label for="akta" class="form-label">No. Akta</label>
                <input type="text" class="form-control" id="akta" name="akta">
            </div>
            <div class="col-md-4 mb-4">
                <label for="tgl_akta" class="form-label">Tanggal Akta</label>
                <input type="date" class="form-control" id="tgl_akta" name="tgl_akta">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <label for="npwp" class="form-label">NPWP</label>
                <input type="text" class="form-control" id="npwp" name="npwp">
            </div>
            <div class="col-md-4 mb-5">
                <label for="tgl_npwp" class="form-label">Tgl NPWP</label>
                <input type="date" class="form-control" id="tgl_npwp" name="tgl_npwp">
            </div>
        </div>

        
        <div class="col-md-4 mb-3">
            <h5>Alokasi Dana</h5>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="alokasi1" class="form-label">Penggunaan</label>
                <input type="text" class="form-control" id="alokasi1" name="alokasi1">
            </div>
            <div class="col-md-4 mb-3">
                <label for="dana1" class="form-label">Dana</label>
                <input type="number" class="form-control" id="dana1" name="dana1">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="text" class="form-control" id="alokasi2" name="alokasi2">
            </div>
            <div class="col-md-4 mb-3">
                <input type="number" class="form-control" id="dana2" name="dana2">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="text" class="form-control" id="alokasi3" name="alokasi3">
            </div>
            <div class="col-md-4 mb-5">
                <input type="number" class="form-control" id="dana3" name="dana3">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="usaha_skrg" class="form-label">Usaha Saat Ini</label>
                <textarea class="form-control" id="usaha_skrg" name="usaha_skrg"></textarea>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="usaha_realisasi" class="form-label">Usaha Setelah Realisasi</label>
                <textarea class="form-control" id="usaha_realisasi" name="usaha_realisasi"></textarea>
            </div>
        </div>
    </div>
    <hr>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Rincian SLIK</h5>
            <button type="button" id="add-slik-entry" class="btn btn-primary btn-sm">Tambah Rincian</button>
        </div>

        <div id="slik-entries-container">
            <div class="slik-entry row align-items-center mb-3 p-2 border rounded">
                <div class="col-md-1 text-center fw-bold entry-number">1</div>
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Bank</label>
                            <input type="text" name="slik[bank][]" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Plafond</label>
                            <input type="text" name="slik[plafond][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Saldo</label>
                            <input type="text" name="slik[saldo][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Bunga (%)</label>
                            <input type="text" name="slik[bunga][]" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Angsuran</label>
                            <input type="text" name="slik[angsuran][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="slik[keterangan][]" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="col-md-1 text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-slik-entry" disabled>Hapus</button>
                </div>
            </div>
        </div>

        <template id="slik-entry-template">
            <div class="slik-entry row align-items-center mb-3 p-2 border rounded">
                <div class="col-md-1 text-center fw-bold entry-number"></div>
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Bank</label>
                            <input type="text" name="slik[bank][]" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Plafond</label>
                            <input type="text" name="slik[plafond][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Saldo</label>
                            <input type="text" name="slik[saldo][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Bunga (%)</label>
                            <input type="text" name="slik[bunga][]" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Angsuran</label>
                            <input type="text" name="slik[angsuran][]" class="form-control form-control-sm input-currency">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="slik[keterangan][]" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="col-md-1 text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-slik-entry">Hapus</button>
                </div>
            </div>
        </template>
        <hr>
    <div class="modal-footer">
        <button type="button" id="btn_capacity" class="btn btn-success">Simpan</button>
    </div>
</form>
							<div id="reload">
								<table class="table table-sm" id="dataCapa">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Nama Usaha</th>
											<th scope="col">Sektor</th>
											<th scope="col">Tgl Mulai Usaha</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_capa">
									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-capital" role="tabpanel" aria-labelledby="v-pills-capital-tab">
                            <form id="capital" class="was-validated">
                                <div class="modal-body">
                                    <div class="col-md-12 mb-3">
                                        <h5>Aktiva Produktif</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label for="kas" class="col-sm-6 col-form-label">Kas</label>
                                        <div class="col-sm-6">
                                            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                            <input type="hidden" class="form-control" id="type" name="type" value="before">
                                            <input type="number" class="form-control" id="kas" name="kas" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tabungan" class="col-sm-6 col-form-label">Tabungan</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="tabungan" name="tabungan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="deposito" class="col-sm-6 col-form-label">Deposito</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="deposito" name="deposito" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="piutang" class="col-sm-6 col-form-label">Piutang</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="piutang" name="piutang" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="peralatan" class="col-sm-6 col-form-label">Peralatan</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="peralatan" name="peralatan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="barang" class="col-sm-6 col-form-label">Persediaan Barang Usaha 1</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="barang" name="barang" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="barang2" class="col-sm-6 col-form-label">Persediaan Barang Usaha 2</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="barang2" name="barang2" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="barang3" class="col-sm-6 col-form-label">Persediaan Barang Usaha 3</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="barang3" name="barang3" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="sewa" class="col-sm-6 col-form-label">Sewa Dibayar Dimuka</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="sewa" name="sewa" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="lahan" class="col-sm-6 col-form-label">Lahan Garap</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="lahan" name="lahan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="gedung" class="col-sm-6 col-form-label">Gedung / Ruko</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="gedung" name="gedung" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="operasional" class="col-sm-6 col-form-label">Kendaraan Operasional</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="operasional" name="operasional" required>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-5">
                                        <label for="lain" class="col-sm-6 col-form-label">Lain-lain</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="lain" name="lain" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <h5>Aktiva Lainnya</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tanah" class="col-sm-6 col-form-label">Tanah</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="tanah" name="tanah" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="bangunan" class="col-sm-6 col-form-label">Bangunan</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="bangunan" name="bangunan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="kendaraan" class="col-sm-6 col-form-label">Kendaraan</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="kendaraan" name="kendaraan" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inventaris" class="col-sm-6 col-form-label">Inventaris</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="inventaris" name="inventaris" required>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-5">
                                        <label for="lain2" class="col-sm-6 col-form-label">Lain-lain</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="lain2" name="lain2" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <h5>Hutang</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label for="hutang_jpk" class="col-sm-6 col-form-label">Hutang Jangka Pendek</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="hutang_jpk" name="hutang_jpk" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="hutang_jpg" class="col-sm-6 col-form-label">Hutang Jangka Panjang</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="hutang_jpg" name="hutang_jpg" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="hutang_lain" class="col-sm-6 col-form-label">Hutang Lain</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="hutang_lain" name="hutang_lain" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="hutang_dagang" class="col-sm-6 col-form-label">Hutang Dagang</label>
                                        <div class="col-sm-6">
                                            <input type="number" class="form-control" id="hutang_dagang" name="hutang_dagang" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_capital" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<p class="box">* Tidak boleh kosong, isi dengan 0</p>
							<div id="reload">
								<table class="table table-sm" id="dataCapi">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Kas</th>
											<th scope="col">Tanah</th>
											<th scope="col">Hutang Jangka Pendek</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_capi">
									</tbody>
								</table>
							</div>
                        </div>
						
						
						
                        <div class="tab-pane fade" id="v-pills-cashflowa" role="tabpanel" aria-labelledby="v-pills-cashflowa-tab">
                            <div class="modal-body">
                                <ul class="nav nav-tabs mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Pendapatan</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Pengeluaran</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                         <form id="cashflowawpend" class="box">
        <div class="modal-body">
            <div class="col-md-8 mb-4">
                <label for="kode_perkiraan" class="form-label">Pendapatan dari</label>
                <select class="form-control" aria-label="Default select example" id="kode_perkiraan" name="kode_perkiraan" onchange="return nama_p();">
                    <option value=""></option>
                    <option value="4.1.1">Pendapatan Usaha 1</option>
                    <option value="4.1.2">Pendapatan Usaha 2</option>
                    <option value="4.1.3">Pendapatan Usaha 3</option>
                    <option value="4.1.4">Pendapatan Lain / Gaji</option>
                </select>
            </div>
           <!-- DROPDOWN SEKTOR UTAMA - BARU -->
        <div class="col-md-8 mb-4">
            <label for="sektor_utama" class="form-label">Sektor Usaha Utama</label>
            <select class="form-control" id="sektor_utama" name="sektor">
                <option value="">Pilih Sektor Utama</option>
                <!-- Options akan diisi melalui AJAX -->
            </select>
        </div>
        
        <!-- DROPDOWN SUB SEKTOR - BARU -->
        <div class="col-md-8 mb-4">
            <label for="sub_sektor_usaha" class="form-label">Sub Sektor Usaha</label>
            <select class="form-control" id="sub_sektor_usaha" name="sub_sektor">
                <option value="">Pilih Sub Sektor</option>
                <!-- Options akan diisi melalui AJAX berdasarkan sektor utama -->
            </select>
        </div>

		<!-- DROPDOWN ASAL PENDAPATAN - BARU (untuk Gaji/Pendapatan Lain) -->
        <div class="col-md-8 mb-4" id="asal_pendapatan_container" style="display: none;">
            <label for="asal_pendapatan" class="form-label">Asal Pendapatan</label>
            <select class="form-control" id="asal_pendapatan" name="asal_pendapatan">
                <option value="">Pilih Asal Pendapatan</option>
                <!-- Options akan diisi melalui AJAX -->
            </select>
        </div>
        
        <!-- INFO MARGIN RANGE - BARU -->
        <!-- <div class="col-md-8 mb-4" id="margin_info_container" style="display: none;">
            <div class="alert alert-info">
                <strong>Informasi Margin:</strong>
                <div id="margin_info_content">
                    
                </div>
            </div>
        </div> -->
            <div class="col-md-8 mb-4">
                <label for="omset" class="form-label">Jumlah Pendapatan</label>
                <input type="number" class="form-control" id="omset" name="omset">
            </div>
            <div class="col-md-8 mb-4">
                <label for="kode_perkiraan2" class="form-label">Digunakan Untuk</label>
                <select class="form-control" aria-label="Default select example" id="kode_perkiraan2" name="kode_perkiraan2" onchange="return nama_p2();">
                    <option value=""></option>
                    <option value="1.1.1">Kas</option>
                    <option value="1.1.2">Tabungan</option>
                    <option value="1.1.3">Deposito</option>
                    <option value="1.1.4">Piutang</option>
                    <option value="1.1.5">Peralatan</option>
                    <option value="1.1.6">Persediaan Barang Usaha 1</option>
                    <option value="1.1.12">Persediaan Barang Usaha 2</option>
                    <option value="1.1.13">Persediaan Barang Usaha 3</option>
                    <option value="1.1.7">Sewa Dibayar Dimuka</option>
                    <option value="1.1.8">Lahan Garap</option>
                    <option value="1.1.9">Gedung / Ruko</option>
                    <option value="1.1.10">Kendaraan Operasional</option>
                    <option value="1.1.11">Lain - Lain</option>
                </select>
            </div>
            <div class="col-md-12 mb-4">
                <label for="keterangan" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keterangan" name="keterangan">
                <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                <input type="hidden" class="form-control" id="nama_perkiraan" name="nama_perkiraan">
                <input type="hidden" class="form-control" id="nama_perkiraan2" name="nama_perkiraan2">
                <input type="hidden" class="form-control" id="jenis" name="jenis" value="pendapatan">
            </div>
            </div>
        <div class="modal-footer">
            <button type="button" id="btn_cashawpend" class="btn btn-success">Simpan</button>
        </div>
    </form>
										<div id="reload">
											<table class="table table-sm" id="dataCashawpend">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashawpend">

												</tbody>
											</table>
										</div>
                                    </div>
                                  <!-- pengeluaran start -->
										<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
											 <form id="cashflowawpeng" class="box">
        <div class="modal-body">
            <div class="col-md-8 mb-4">
                <label for="kode_perkiraanp" class="form-label">Menggunakan uang dari</label>
                <select class="form-control" id="kode_perkiraanp" name="kode_perkiraanp" onchange="return perkiraan();">
                    <option value=""></option>
                    <option value="1.1.1">Kas</option>
                    <option value="1.1.2">Tabungan</option>
                    <option value="1.1.3">Deposito</option>
                    <option value="1.1.4">Piutang</option>
                    <option value="1.1.5">Peralatan</option>
                    <option value="1.1.6">Persediaan Barang Usaha 1</option>
                    <option value="1.1.12">Persediaan Barang Usaha 2</option>
                    <option value="1.1.13">Persediaan Barang Usaha 3</option>
                    <option value="1.1.7">Sewa Dibayar Dimuka</option>
                    <option value="1.1.8">Lahan Garap</option>
                    <option value="1.1.9">Gedung / Ruko</option>
                    <option value="1.1.10">Kendaraan Operasional</option>
                    <option value="1.1.11">Lain - Lain</option>
                </select>
            </div>
            <div class="col-md-8 mb-4">
                <label for="kode_perkiraanp2" class="form-label">Digunakan Untuk</label>
                <select class="form-control" id="kode_perkiraanp2" name="kode_perkiraanp2" onchange="return perkiraan2();">
                    <option value=""></option>
                    <?php
                    foreach ($perkiraan->result() as $row) {
                        echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12 mb-4">
                <label for="keteranganp" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keteranganp" name="keteranganp">
                <input type="hidden" name="id_lb" value="<?php echo $id_lb; ?>">
                <input type="hidden" id="nama_perkiraanp" name="nama_perkiraanp">
                <input type="hidden" id="nama_perkiraanp2" name="nama_perkiraanp2">
                <input type="hidden" id="jenisp" name="jenisp" value="pengeluaran">
            </div>
            <div class="col-md-8 mb-4">
                <label for="saldop" class="form-label">Sebesar</label>
                <input type="number" class="form-control" id="saldop" name="saldop">
            </div>
        </div>
		<div class="col-12 mb-4">
    <button type="button" class="btn btn-info" id="btn_cek_range_sebelum">
        <i class="fas fa-check-circle"></i> Cek Range Pengeluaran (Sebelum)
    </button>
</div>

<div class="modal fade" id="modalCekRangeSebelum" tabindex="-1" role="dialog" aria-labelledby="modalCekRangeSebelumLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCekRangeSebelumLabel">Ringkasan Status Pengeluaran (Sebelum)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="hasilCekRangeSebelum">
                    <p>Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
        <div class="modal-footer">
            <button type="button" id="btn_cashawpeng" class="btn btn-success">Simpan</button>
        </div>
    </form>
    
										<div id="reload">
											<table class="table table-sm" id="dataCashawpeng">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashawpeng">

												</tbody>
											</table>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-cashflow" role="tabpanel" aria-labelledby="v-pills-cashflow-tab">
                            <div class="modal-body">
                                <ul class="nav nav-tabs mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="pills-home_c-tab" data-toggle="pill" href="#pills-home_c" role="tab" aria-controls="pills-home_c" aria-selected="true">Pendapatan</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-profile_c-tab" data-toggle="pill" href="#pills-profile_c" role="tab" aria-controls="pills-profile_c" aria-selected="false">Pengeluaran</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-hutang-tab" data-toggle="pill" href="#pills-hutang" role="tab" aria-controls="pills-hutang" aria-selected="false">Hutang</a>
                                    </li>
                                </ul>
<!-- pengeluaran start -->


								<!-- cashflow setelah pendapatan-->
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home_c" role="tabpanel" aria-labelledby="pills-home_c-tab">
                                       <form id="cashflowsetpend" class="box">
    <div class="modal-body">
        <div class="col-md-8 mb-4">
            <label for="kode_perkiraan_cp" class="form-label">Pendapatan dari</label>
            <select class="form-control" id="kode_perkiraan_cp" name="kode_perkiraan_cp" onchange="return c_pendapatan();">
                <option value=""></option>
                <option value="4.1.1">Pendapatan Usaha 1</option>
                <option value="4.1.2">Pendapatan Usaha 2</option>
                <option value="4.1.3">Pendapatan Usaha 3</option>
                <option value="4.1.4">Pendapatan Lain / Gaji</option>
            </select>
        </div>
        
        <!-- DROPDOWN SEKTOR UTAMA - BARU -->
        <div class="col-md-8 mb-4">
            <label for="sektor_utama_cp" class="form-label">Sektor Usaha</label>
            <select class="form-control" id="sektor_utama_cp" name="sektor">
                <option value="">Pilih Sektor Utama</option>
                <!-- Options akan diisi melalui AJAX -->
            </select>
        </div>
        
        <!-- DROPDOWN SUB SEKTOR - BARU -->
        <div class="col-md-8 mb-4">
            <label for="sub_sektor_usaha_cp" class="form-label">Sub Sektor Usaha</label>
            <select class="form-control" id="sub_sektor_usaha_cp" name="sub_sektor">
                <option value="">Pilih Sub Sektor</option>
                <!-- Options akan diisi melalui AJAX berdasarkan sektor utama -->
            </select>
        </div>

		<!-- DROPDOWN ASAL PENDAPATAN - BARU (untuk Gaji/Pendapatan Lain) -->
        <div class="col-md-8 mb-4" id="asal_pendapatan_container_cp" style="display: none;">
            <label for="asal_pendapatan_cp" class="form-label">Asal Pendapatan</label>
            <select class="form-control" id="asal_pendapatan_cp" name="asal_pendapatan">
                <option value="">Pilih Asal Pendapatan</option>
                <!-- Options akan diisi melalui AJAX -->
            </select>
        </div>
        
        <!-- INFO MARGIN RANGE - BARU -->
        <!-- <div class="col-md-8 mb-4" id="margin_info_container_cp" style="display: none;">
            <div class="alert alert-info">
                <strong>Informasi Margin:</strong>
                <div id="margin_info_content_cp">
                    
                </div>
            </div>
        </div> -->
        
        <div class="col-md-8 mb-4">
            <label for="saldo_cp" class="form-label">Jumlah Pendapatan</label>
            <input type="number" class="form-control" id="saldo_cp" name="saldo">
        </div>
        
        <div class="col-md-8 mb-4">
            <label for="kode_perkiraan_cp2" class="form-label">Digunakan Untuk</label>
            <select class="form-control" id="kode_perkiraan_cp2" name="kode_perkiraan_cp2" onchange="return c_pendapatan2();">
                <option value=""></option>
                <option value="1.1.1">Kas</option>
                <option value="1.1.2">Tabungan</option>
                <option value="1.1.3">Deposito</option>
                <option value="1.1.4">Piutang</option>
                <option value="1.1.5">Peralatan</option>
                <option value="1.1.6">Persediaan Barang Usaha 1</option>
                <option value="1.1.12">Persediaan Barang Usaha 2</option>
                <option value="1.1.13">Persediaan Barang Usaha 3</option>
                <option value="1.1.7">Sewa Dibayar Dimuka</option>
                <option value="1.1.8">Lahan Garap</option>
                <option value="1.1.9">Gedung / Ruko</option>
                <option value="1.1.10">Kendaraan Operasional</option>
                <option value="1.1.11">Lain - Lain</option>
            </select>
        </div>
        
        <div class="col-md-12 mb-4">
            <label for="keterangan" class="form-label">Keterangan</label>
            <input type="text" class="form-control" id="keterangan" name="keterangan">
            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
            <input type="hidden" class="form-control" id="nama_perkiraan_cp" name="nama_perkiraan_cp">
            <input type="hidden" class="form-control" id="nama_perkiraan_cp2" name="nama_perkiraan_cp2">
            <input type="hidden" class="form-control" id="jenis" name="jenis" value="pendapatan">
            <!-- Hidden fields untuk menyimpan data margin -->
            <input type="hidden" id="margin_min_cp" name="margin_min_cp">
            <input type="hidden" id="margin_max_cp" name="margin_max_cp">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" id="btn_cashsetpend" class="btn btn-success">Simpan</button>
    </div>
</form>
										<div id="reload">
											<table class="table table-sm" id="dataCashsetpend">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashsetpend">

												</tbody>
											</table>
										</div>
                                    </div>
									
<!-- cashflow setelah end -->
									<!-- cashflow setelah end -->

                                    <div class="tab-pane fade" id="pills-profile_c" role="tabpanel" aria-labelledby="pills-profile_c-tab">
                                         <form id="cashflowsetpeng" class="box">
        <div class="modal-body">
            
            <div class="col-md-8 mb-4">
                <label for="kode_perkiraan_cpe" class="form-label">Menggunakan uang dari</label>
                <select class="form-control" id="kode_perkiraan_cpe" name="kode_perkiraan_cpe" onchange="return c_pengeluaran();">
                    <option value=""></option>
                    <option value="1.1.1">Kas</option>
                    <option value="1.1.2">Tabungan</option>
                    <option value="1.1.3">Deposito</option>
                    <option value="1.1.4">Piutang</option>
                    <option value="1.1.5">Peralatan</option>
                    <option value="1.1.6">Persediaan Barang Usaha 1</option>
                    <option value="1.1.12">Persediaan Barang Usaha 2</option>
                    <option value="1.1.13">Persediaan Barang Usaha 3</option>
                    <option value="1.1.7">Sewa Dibayar Dimuka</option>
                    <option value="1.1.8">Lahan Garap</option>
                    <option value="1.1.9">Gedung / Ruko</option>
                    <option value="1.1.10">Kendaraan Operasional</option>
                    <option value="1.1.11">Lain - Lain</option>
                    </select>
            </div>

            <div class="col-md-8 mb-4">
                <label for="kode_perkiraan_cpe2" class="form-label">Digunakan Untuk</label>
                <select class="form-control" id="kode_perkiraan_cpe2" name="kode_perkiraan_cpe2" onchange="return c_pengeluaran2();">
                    <option value=""></option>
                    <?php
                    // Loop ini akan mengisi dropdown dengan kategori biaya seperti:
                    // "Biaya Operasional Usaha 1", "Biaya Gaji Karyawan Usaha 1", dll.
                    foreach ($perkiraan->result() as $row) {
                        echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-12 mb-4">
                <label for="keteranganp_c" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keteranganp_c" name="keteranganp">
                <input type="hidden" class="form-control" name="id_lb" value="<?php echo $id_lb; ?>">
                <input type="hidden" class="form-control" id="nama_perkiraan_cpe" name="nama_perkiraan_cpe">
                <input type="hidden" class="form-control" id="nama_perkiraan_cpe2" name="nama_perkiraan_cpe2">
                <input type="hidden" class="form-control" name="jenisp" value="pengeluaran">
            </div>

            <div class="col-md-8 mb-4">
                <label for="saldo_setpeng" class="form-label">Sebesar</label>
                <input type="number" class="form-control" id="saldo_setpeng" name="saldop">
            </div>

			<div class="col-12 mb-3">
    <button type="button" class="btn btn-info" id="btn_cek_range">
        <i class="fas fa-check-circle"></i> Cek Range Pengeluaran
    </button>
</div>

<div class="modal fade" id="modalCekRange" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ringkasan Status Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Memuat data...</p>
                <div id="hasilCekRange">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

        </div>
        <div class="modal-footer">
            <button type="button" id="btn_cashsetpeng" class="btn btn-success">Simpan</button>
        </div>
    </form>
										<div id="reload">
											<table class="table table-sm" id="dataCashsetpeng">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashsetpeng">

												</tbody>
											</table>
										</div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-hutang" role="tabpanel" aria-labelledby="pills-hutang-tab">
                                        <form id="cashflowsethut" class="box">
                                            <div class="modal-body">
                                                <div class="col-md-8 mb-4">
                                                    <label for="dari" class="form-label">Akun asal</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_hutang" name="kode_perkiraan_hutang" onchange="return hutangp();">
                                                        <option value=""></option>
                                                        <option value="2.1.1">Hutang Jangka Pendek</option>
                                                        <option value="2.1.2">Hutang Jangka Panjang</option>
                                                        <option value="2.1.3">Hutang Dagang</option>
                                                        <option value="2.1.4">Hutang Lain</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label for="nopol" class="form-label">Akun untuk</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_hutang2" name="kode_perkiraan_hutang2" onchange="return hutangp2();">
                                                        <option value=""></option>
                                                        <option value="1.1.1">Kas</option>
                                                        <option value="1.1.2">Tabungan</option>
                                                        <option value="1.1.3">Deposito</option>
                                                        <option value="1.1.4">Piutang</option>
                                                        <option value="1.1.5">Peralatan</option>
                                                        <option value="1.1.6">Persediaan Barang Usaha 1</option>
                                                        <option value="1.1.12">Persediaan Barang Usaha 2</option>
                                                        <option value="1.1.13">Persediaan Barang Usaha 3</option>
                                                        <option value="1.1.7">Sewa Dibayar Dimuka</option>
                                                        <option value="1.1.8">Lahan Garap</option>
                                                        <option value="1.1.9">Gedung / Ruko</option>
                                                        <option value="1.1.10">Kendaraan Operasional</option>
                                                        <option value="1.1.11">Lain - Lain</option>
                                                        <option value="1.2.1">Tanah</option>
                                                        <option value="1.2.2">Bangunan</option>
                                                        <option value="1.2.3">Kendaraan Pribadi</option>
                                                        <option value="1.2.4">Inventaris</option>
                                                        <option value="1.2.5">Lain - lain</option>
                                                        <option value="2.1.1">Hutang Jangka Pendek</option>
                                                        <option value="2.1.2">Hutang Jangka Panjang</option>
                                                        <option value="2.1.3">Hutang Dagang</option>
                                                        <option value="2.1.4">Hutang Lain</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 mb-4">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <input type="text" class="form-control" id="keterangan_hutang" name="keterangan_hutang">
                                                    <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_hutang" name="nama_perkiraan_hutang">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_hutang2" name="nama_perkiraan_hutang2">
                                                    <input type="hidden" class="form-control" id="jenis_hutang" name="jenis_hutang" value="hutang">
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label class="form-label">Sebesar</label>
                                                    <input type="number" class="form-control" id="saldo_hutang" name="saldo_hutang">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btn_cashsethut" class="btn btn-success">Save changes</button>
                                            </div>
                                        </form>
										<div id="reload">
											<table class="table table-sm" id="dataCashsethut">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashsethut">

												</tbody>
											</table>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>	
                        <div class="tab-pane fade" id="v-pills-cashflowlain" role="tabpanel" aria-labelledby="v-pills-cashflowlain-tab">
                            <div class="modal-body">
								<p>*Diisi hanya untuk kredit musiman</p>
                                <ul class="nav nav-tabs mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="pills-pendlain-tab" data-toggle="pill" href="#pills-pendlain" role="tab" aria-controls="pills-pendlain" aria-selected="true">Pendapatan</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-penglain-tab" data-toggle="pill" href="#pills-penglain" role="tab" aria-controls="pills-penglain" aria-selected="false">Pengeluaran</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-pendlain" role="tabpanel" aria-labelledby="pills-pendlain-tab">
                                        <form id="cashflowpendlain" class="box">
                                            <div class="modal-body">
                                                <div class="col-md-8 mb-4">
                                                    <label for="dari" class="form-label">Pendapatan dari</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_pendlain" name="kode_perkiraan_pendlain" onchange="return c_pendapatanlain();">
                                                        <option value=""></option>
                                                        <option value="4.1.1">Pendapatan Usaha 1</option>
                                                        <option value="4.1.2">Pendapatan Usaha 2</option>
                                                        <option value="4.1.3">Pendapatan Usaha 3</option>
                                                        <option value="4.1.4">Pendapatan Lain / Gaji</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label for="nopol" class="form-label">Digunakan Untuk</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_pendlain2" name="kode_perkiraan_pendlain2" onchange="return c_pendapatanlain2();">
                                                        <option value=""></option>
                                                        <option value="1.1.1">Kas</option>
                                                        <option value="1.1.2">Tabungan</option>
                                                        <option value="1.1.3">Deposito</option>
                                                        <option value="1.1.4">Piutang</option>
                                                        <option value="1.1.5">Peralatan</option>
                                                        <option value="1.1.6">Persediaan Barang Usaha 1</option>
                                                        <option value="1.1.12">Persediaan Barang Usaha 2</option>
                                                        <option value="1.1.13">Persediaan Barang Usaha 3</option>
                                                        <option value="1.1.7">Sewa Dibayar Dimuka</option>
                                                        <option value="1.1.8">Lahan Garap</option>
                                                        <option value="1.1.9">Gedung / Ruko</option>
                                                        <option value="1.1.10">Kendaraan Operasional</option>
                                                        <option value="1.1.11">Lain - Lain</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 mb-4">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <input type="text" class="form-control" id="keterangan_pendapatanlain" name="keterangan_pendapatanlain">
                                                    <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_pendlain" name="nama_perkiraan_pendlain">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_pendlain2" name="nama_perkiraan_pendlain2">
                                                    <input type="hidden" class="form-control" id="jenis_pendapatanlain" name="jenis_pendapatanlain" value="pendapatan">
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label for="saldo" class="form-label">Sebesar</label>
                                                    <input type="number" class="form-control" id="saldo_pendapatanlain" name="saldo_pendapatanlain">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btn_cashpendlain" class="btn btn-success">Simpan</button>
                                            </div>
                                        </form>
										<div id="reload">
											<table class="table table-sm" id="dataCashpendlain">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashpendlain">

												</tbody>
											</table>
										</div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-penglain" role="tabpanel" aria-labelledby="pills-penglain-tab">
                                        <form id="cashflowpenglain" class="box">
                                            <div class="modal-body">
                                                <div class="col-md-8 mb-4">
                                                    <label for="dari" class="form-label">Menggunakan uang dari</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_penglain" name="kode_perkiraan_penglain" onchange="return c_pengeluaranlain();">
                                                        <option value=""></option>
                                                        <option value="1.1.1">Kas</option>
                                                        <option value="1.1.2">Tabungan</option>
                                                        <option value="1.1.3">Deposito</option>
                                                        <option value="1.1.4">Piutang</option>
                                                        <option value="1.1.5">Peralatan</option>
                                                        <option value="1.1.6">Persediaan Barang Usaha 1</option>
                                                        <option value="1.1.12">Persediaan Barang Usaha 2</option>
                                                        <option value="1.1.13">Persediaan Barang Usaha 3</option>
                                                        <option value="1.1.7">Sewa Dibayar Dimuka</option>
                                                        <option value="1.1.8">Lahan Garap</option>
                                                        <option value="1.1.9">Gedung / Ruko</option>
                                                        <option value="1.1.10">Kendaraan Operasional</option>
                                                        <option value="1.1.11">Lain - Lain</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label for="nopol" class="form-label">Digunakan Untuk</label>
                                                    <select class="form-control" aria-label="Default select example" id="kode_perkiraan_penglain2" name="kode_perkiraan_penglain2" onchange="return c_pengeluaranlain2();">
                                                        <option value=""></option>
                                                        <?php
                                                        foreach ($perkiraan->result() as $row) {
                                                            echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 mb-4">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <input type="text" class="form-control" id="keterangan_pengeluaranlain" name="keterangan_pengeluaranlain">
                                                    <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_penglain" name="nama_perkiraan_penglain">
                                                    <input type="hidden" class="form-control" id="nama_perkiraan_penglain2" name="nama_perkiraan_penglain2">
                                                    <input type="hidden" class="form-control" id="jenis_pengeluaranlain" name="jenis_pengeluaranlain" value="pengeluaran">
                                                </div>
                                                <div class="col-md-8 mb-4">
                                                    <label class="form-label">Sebesar</label>
                                                    <input type="number" class="form-control" id="saldo_pengeluaranlain" name="saldo_pengeluaranlain">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btn_cashpenglain" class="btn btn-success">Simpan</button>
                                            </div>
                                        </form>
										<div id="reload">
											<table class="table table-sm" id="dataCashpenglain">
												<thead class="thead-dark">
													<tr>
														<th scope="col">Keterangan</th>
														<th scope="col">Saldo</th>
														<th scope="col">Jenis</th>
														<th scope="col">Aksi</th>
													</tr>
												</thead>
												<tbody id="show_data_cashpenglain">

												</tbody>
											</table>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>	
                        <div class="tab-pane fade" id="v-pills-condition" role="tabpanel" aria-labelledby="v-pills-condition-tab">
                            <form id="condition" class="box">
                                <div class="modal-body">
                                    <div class="form-group row">
                                        <label for="kekuatan" class="col-sm-2 col-form-label">Kekuatan</label>
                                        <div class="col-sm-10">
                                            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                            <textarea class="form-control" id="kekuatan" name="kekuatan"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="kelemahan" class="col-sm-2 col-form-label">Kelemahan</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" id="kelemahan" name="kelemahan"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="peluang" class="col-sm-2 col-form-label">Peluang</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" id="peluang" name="peluang"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="ancaman" class="col-sm-2 col-form-label">Ancaman</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" id="ancaman" name="ancaman"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_condition" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<div id="reload">
								<table class="table table-sm" id="dataCon">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Kekuatan</th>
											<th scope="col">Kelemahan</th>
											<th scope="col">Peluang</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_con">

									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-collateralt" role="tabpanel" aria-labelledby="v-pills-collateralt-tab">
                            <form id="collateralt">
                                <!-- <div class="modal-header">
                                    <a href="http://127.0.0.1:8000/all/landprice/list" target="_blank" class="btn btn-success">Cek Harga Tanah</a>
                                </div> -->
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="jenis" class="form-label">Jenis</label>
                                            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                            <input type="text" class="form-control" id="jenis" name="jenis">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="nama" class="form-label">Nama Pemilik</label>
                                            <input type="text" class="form-control" id="nama" name="nama">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="no_shm" class="form-label">No. SHM</label>
                                            <input type="text" class="form-control" id="no_shm" name="no_shm">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="luas_t" class="form-label">Luas Tanah (M2)</label>
                                            <input type="number" class="form-control" id="luas_t" name="luas_t" required>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="luas_b" class="form-label">Luas Bangunan (M2)</label>
                                            <input type="number" class="form-control" id="luas_b" name="luas_b" required>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="harga_t2" class="form-label">Harga Tanah Pasar (Rp.)</label>
                                            <input type="number" class="form-control" id="harga_t2" name="harga_t2" required placeholder="Harga per Meter">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="harga_b2" class="form-label">Harga Bangunan Pasar (Rp.)</label>
                                            <input type="number" class="form-control" id="harga_b2" name="harga_b2" required placeholder="Harga per Meter">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="harga_t" class="form-label">Harga Tanah SPPT (Rp.)</label>
                                            <input type="number" class="form-control" id="harga_t" name="harga_t" required placeholder="Harga per Meter">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="harga_b" class="form-label">Harga Bangunan SPPT (Rp.)</label>
                                            <input type="number" class="form-control" id="harga_b" name="harga_b" required placeholder="Harga per Meter">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="tgl_ukur" class="form-label">Tgl Surat Ukur</label>
                                            <input type="date" class="form-control" id="tgl_ukur" name="tgl_ukur">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="no_ukur" class="form-label">No. Surat Ukur</label>
                                            <input type="text" class="form-control" id="no_ukur" name="no_ukur">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="milik" class="form-label">Hak Milik</label>
                                            <input type="text" class="form-control" id="milik" name="milik" placeholder="Contoh : Milik Sendiri">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="ht" class="form-label">Nilai HT (Rp.)</label>
                                            <input type="number" class="form-control" id="ht" name="ht" required>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="taksasi" class="form-label">Taksasi (%)</label>
                                            <input type="number" class="form-control" id="taksasi" name="taksasi" required placeholder="Contoh : 70">
                                        </div>
                                    </div>
                                    <div class="row">
										<div class="col-md-12 mb-4">
											<label for="alamat" class="form-label">Alamat Pemilik</label>
											<textarea class="form-control" id="alamat" name="alamat"></textarea>
										</div>
									</div>
                                    <div class="row">
										<div class="col-md-12 mb-4">
											<label for="lokasi" class="form-label">Lokasi Jaminan</label>
											<textarea class="form-control" id="lokasi" name="lokasi"></textarea>
										</div>
									</div>
                                    <div class="row">
										<div class="col-md-12 mb-4">
											<label for="fisik_jaminan" class="form-label">Keterangan</label>
											<textarea class="form-control" id="fisik_jaminan" name="fisik_jaminan" placeholder="Contoh : Sebidang tanah pertanian yang ......"></textarea>
										</div>
									</div>
                                    <div class="row">
										
										<div class="col-md-12 mb-4">
											<label for="pertimbangan" class="form-label">Usulan</label>
											<textarea class="form-control" id="usulan" name="usulan"></textarea>
										</div>
									</div>
									<!-- verifikasi -->
									
									<!-- Label umum -->
<div class="mb-3">
    <label class="form-label">Informasi Verifikasi Harga Tanah*</label>
</div>

<!-- Baris 1 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm11" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm11" name="nm11">
    </div>
    <div class="col-md-6">
        <label for="al11" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al11" name="al11">
    </div>
    <div class="col-md-3">
        <label for="hp11" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp11" name="hp11">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan00" class="form-label">Keterangan</label>
    <input type="text" class="form-control" id="keterangan00" name="keterangan00">
</div>

<!-- Baris 2 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm22" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm22" name="nm22">
    </div>
    <div class="col-md-6">
        <label for="al22" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al22" name="al22">
    </div>
    <div class="col-md-3">
        <label for="hp22" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp22" name="hp22">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan11" class="form-label">Keterangan</label>
    <input type="text" class="form-control" id="keterangan11" name="keterangan11">
</div>

<!-- Baris 3 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm33" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm33" name="nm33">
    </div>
    <div class="col-md-6">
        <label for="al33" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al33" name="al33">
    </div>
    <div class="col-md-3">
        <label for="hp33" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp33" name="hp33">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan22" class="form-label">Keterangan</label>
    <input type="text" class="form-control" id="keterangan22" name="keterangan22">
</div>



<!-- PENILAIAN KJJP -->
<div class="mb-3">
    <label class="form-label">Penilaian KJJP*</label>
</div>

<!-- Baris 1 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp1" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp1" name="nm_kjjp1">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan1" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan1" name="nm_agunan1">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar1" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar1" name="nm_npasar1">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid1" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid1" name="nm_nliquid1">
	</div>
</div>


<!-- Baris 2 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp2" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp2" name="nm_kjjp2">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan2" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan2" name="nm_agunan2">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar2" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar2" name="nm_npasar2">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid2" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid2" name="nm_nliquid2">
	</div>
</div>

<!-- Baris 3 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp3" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp3" name="nm_kjjp3">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan3" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan3" name="nm_agunan3">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar3" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar3" name="nm_npasar3">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid3" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid3" name="nm_nliquid3">
	</div>
</div>
										 <!--<div class="col-md-12 mb-4">
											<label for="pertimbangan" class="form-label">Informasi Verifikasi</label>
										</div>
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="nm01" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm01" name="nm01">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="al01" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al01" name="al01"></textarea>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="hp01" class="form-label">Tlp./HP</label>
                                            <input type="text" class="form-control" id="hp01" name="hp01">
                                        </div>
                                    </div>
								
									<div class="col-md-12 mb-5">
                                        <label for="keterangan01" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan01" name="keterangan01"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="nm02" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm02" name="nm02">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="al02" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al02" name="al02"></textarea>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="hp02" class="form-label">Tlp. /HP</label>
                                            <input type="text" class="form-control" id="hp02" name="hp02">
                                        </div>
                                    </div>
									
									<div class="col-md-12 mb-5">
                                        <label for="keterangan01" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan01" name="keterangan01"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="nm03" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nm03" name="nm03">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="al03" class="form-label">Alamat</label>
                                            <textarea class="form-control" id="al03" name="al03"></textarea>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="hp03" class="form-label">Tlp. /HP</label>
                                            <input type="text" class="form-control" id="hp03" name="hp03">
                                        </div>
                                    </div>
									<div class="col-md-12 mb-5">
                                        <label for="keterangan02" class="form-label">Keterangan*</label>
                                        <textarea class="form-control" id="keterangan02" name="keterangan02"></textarea>
                                    </div>
                                </div>-->
								
                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_collateralt" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<p class="box">* Jika harga atau luas tidak ada, harap isi dengan 0</p>
							<div id="reload">
								<table class="table table-sm" id="dataColta">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Jenis</th>
											<th scope="col">Nama</th>
											<th scope="col">No. SHM</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_colta">
									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-collateralk" role="tabpanel" aria-labelledby="v-pills-collateralk-tab">
                            <form id="collateralk" class="box">
								<!-- <div class="modal-header">
									<a href="http://127.0.0.1:8000/all/vehicleprice/list" target="_blank" class="btn btn-success">Cek Harga Kendaraan</a>
								</div> -->
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-4">
                                            <label for="status" class="form-label">Roda</label>
                                            <select class="form-control" aria-label="Default select example" id="roda" name="roda">
                                                <option value=""></option>
                                                <option value="2 (Dua)">2</option>
                                                <option value="4 (Empat)">4</option>
                                                <option value="6 (Enam)">6</option>
                                                <option value="8 (Delapan)">8</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="nopol" class="form-label">Nomor Polisi</label>
                                            <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                            <input type="text" class="form-control" id="nopol" name="nopol">
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="nama_stnk" class="form-label">Nama di STNK</label>
                                            <input type="text" class="form-control" id="nama_stnk" name="nama_stnk">
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="tahun" class="form-label">Tahun</label>
                                            <input type="year" class="form-control" id="tahun" name="tahun">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 mb-4">
                                            <label for="silinder" class="form-label">Isi Silinder</label>
                                            <input type="text" class="form-control" id="silinder" name="silinder">
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="no_rangka" class="form-label">No. Rangka</label>
                                            <input type="text" class="form-control" id="no_rangka" name="no_rangka">
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="no_mesin" class="form-label">No. Mesin</label>
                                            <input type="text" class="form-control" id="no_mesin" name="no_mesin">
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <label for="no_bpkb" class="form-label">No. BPKB</label>
                                            <input type="text" class="form-control" id="no_bpkb" name="no_bpkb">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="type" class="form-label">Merk / Type</label>
                                            <input type="text" class="form-control" id="type" name="type">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="jenis" class="form-label">Jenis / Model</label>
                                            <input type="text" class="form-control" id="jenis" name="jenis">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="warna" class="form-label">Warna</label>
                                            <input type="text" class="form-control" id="warna" name="warna">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label for="taksiran" class="form-label">Harga Pasaran</label>
                                            <input type="number" class="form-control" id="taksiran" name="taksiran" required>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="taksasi" class="form-label">Taksasi (%)</label>
                                            <input type="number" class="form-control" id="persentase" name="persentase" required placeholder="Contoh : 70">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="nl" class="form-label">NL</label>
                                            <input type="number" class="form-control" id="nl" name="nl">
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label for="milik" class="form-label">Hak Milik</label>
                                            <input type="text" class="form-control" id="milik" name="milik" placeholder="Contoh : Milik Sendiri">
                                        </div>
                                    </div>
                                    <div class="row">
										<div class="col-md-12 mb-4">
											<label for="alamat" class="form-label">Alamat Pemilik</label>
											<textarea class="form-control" id="alamat" name="alamat"></textarea>
										</div>
									</div>
                                    <div class="row">
										<div class="col-md-12 mb-4">
											<label for="kondisi" class="form-label">Usulan</label>
											<textarea class="form-control" id="usulan" name="usulan"></textarea>
										</div>
									</div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" id="btn_collateralk" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
							<div id="reload">
								<table class="table table-sm" id="dataColken">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Nopol</th>
											<th scope="col">Nama</th>
											<th scope="col">Type</th>
											<th scope="col">Aksi</th>
										</tr>
									</thead>
									<tbody id="show_data_colken">
									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-usulan" role="tabpanel" aria-labelledby="v-pills-usulan-tab">
                            <div class="modal-body">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="pills-realisasi-tab" data-toggle="pill" href="#pills-realisasi" role="tab" aria-controls="pills-realisasi" aria-selected="false">Realisasi Oleh</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-usulan-tab" data-toggle="pill" href="#pills-usulan" role="tab" aria-controls="pills-usulan" aria-selected="true">Usulan</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-realisasi" role="tabpanel" aria-labelledby="pills-realisasi-tab">
                                        <form id="realisasi" class="box">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-7 mb-3">
                                                        <label for="oleh" class="form-label">Nama</label>
                                                        <input type="text" class="form-control" id="oleh" name="oleh">
                                                        <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                                    </div>
                                                    <div class="col-md-5 mb-3">
                                                        <label for="sebagai" class="form-label">Sebagai</label>
                                                        <input type="text" class="form-control" id="sebagai" name="sebagai">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btn_realisasi" class="btn btn-success">Simpan</button>
                                            </div>
                                        </form>
                                        <div id="reload">
                                            <table class="table table-sm" id="dataReal">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th scope="col">Oleh</th>
                                                        <th scope="col">Sebagai</th>
                                                        <th scope="col">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="show_data_real">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-usulan" role="tabpanel" aria-labelledby="pills-usulan-tab">
                                        <form class="box" id="usulan_las">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-3 mb-4">
                                                        <label for="character" class="form-label">Character</label>
                                                        <input type="text" class="form-control" id="character" name="character">
                                                        <input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
                                                    </div>
                                                    <div class="col-md-3 mb-4">
                                                        <label for="capacity" class="form-label">Capacity</label>
                                                        <input type="text" class="form-control" id="capacity" name="capacity">
                                                    </div>
                                                    <div class="col-md-3 mb-4">
                                                        <label for="capital" class="form-label">Capital</label>
                                                        <input type="text" class="form-control" id="capital" name="capital">
                                                    </div>
                                                    <div class="col-md-3 mb-4">
                                                        <label for="coe" class="form-label">Condition</label>
                                                        <input type="text" class="form-control" id="coe" name="coe">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3 mb-4">
                                                        <label for="collateral" class="form-label">Collateral</label>
                                                        <input type="text" class="form-control" id="collateral" name="collateral">
                                                    </div>
                                                    <!-- <div class="col-md-4 mb-4">
                                                        <label for="realisasi" class="form-label">Tanggal Ralisasi</label>
                                                        <input type="date" class="form-control" id="realisasi" name="realisasi" readonly>
                                                    </div> -->
                                                    <div class="col-md-5 mb-4">
                                                        <label for="plafond" class="form-label">Plafond</label>
                                                        <input type="number" class="form-control" id="plafond_usulan" name="plafond_usulan">
                                                    </div>
													<div class="col-md-4 mb-4">
														<label for="waktu" class="form-label">Jangka Waktu (Bln)</label>
														<input type="number" class="form-control" id="waktu" name="waktu">
													</div>
													<div class="col-md-4 mb-4">
														<label for="angbul" class="form-label">Angsuran Per Bulan</label>
														<input type="number" class="form-control" id="angbul" name="angbul">
													</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <label for="bunga" class="form-label">Bunga</label>
                                                        <input type="text" class="form-control" id="bunga" name="bunga" placeholder="Contoh : 12% flat pertahun">
                                                    </div>
                                                    <div class="col-md-3 mb-4">
                                                        <label for="provisi" class="form-label">Provisi (%)</label>
                                                        <input type="number" class="form-control" id="provisi" name="provisi" placeholder="Contoh : 0.5" step="0.1" min="0" max="10">
                                                    </div>
                                                    <div class="col-md-3 mb-4">
                                                        <label for="administrasi" class="form-label">Administrasi (%)</label>
                                                        <input type="number" class="form-control" id="administrasi" name="administrasi" placeholder="Contoh : 0.75" step="0.1" min="0" max="10">
                                                    </div>
                                                </div>       
                                                <div class="row">
                                                    <div class="col-md-4 mb-4">
                                                        <label for="asuransi" class="form-label">Asuransi</label>
                                                        <input type="number" class="form-control" id="asuransi" name="asuransi">
                                                    </div>
                                                    <div class="col-md-4 mb-4">
                                                        <label for="materai" class="form-label">Materai</label>
                                                        <input type="number" class="form-control" id="materai" name="materai">
                                                    </div>
                                                    <div class="col-md-4 mb-4">
                                                        <label for="apht" class="form-label">APHT</label>
                                                        <input type="number" class="form-control" id="apht" name="apht">
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-md-4 mb-4">
                                                        <label for="skmht" class="form-label">SKMHT</label>
                                                        <input type="number" class="form-control" id="skmht" name="skmht">
                                                    </div>                                   
                                                    <div class="col-md-4 mb-4">
                                                        <label for="titipan" class="form-label">Biaya SKMHT ke APHT</label>
                                                        <input type="number" class="form-control" id="titipan" name="titipan">
                                                    </div>
                                                    <div class="col-md-4 mb-4">
                                                        <label for="fiduciare" class="form-label">Fiduciare Didaftarkan</label>
                                                        <input type="number" class="form-control" id="fiduciare" name="fiduciare">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-4">
                                                        <label for="legalisasi" class="form-label">Legalisasi</label>
                                                        <input type="number" class="form-control" id="legalisasi" name="legalisasi">
                                                    </div>
                                                    <div class="col-md-4 mb-4">
                                                        <label for="roya" class="form-label">Roya</label>
                                                        <input type="number" class="form-control" id="roya" name="roya">
                                                    </div>
                                                    <div class="col-md-4 mb-4">
                                                        <label for="lainnya" class="form-label">Lain -lain</label>
                                                        <input type="number" class="form-control" id="lainnya" name="lainnya">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-4">
                                                        <label for="notaris" class="form-label">Notaris(Nama)</label>
                                                        <input type="text" class="form-control" id="notaris" name="notaris">
                                                    </div>
                                                </div>
                                                <p>* Harap isi dengan 0 jika tidak ada biaya</p>
                                                <div class="modal-footer">
                                                    <button type="button" id="btn_usulan" class="btn btn-success">Simpan</button>
                                                </div>
                                            </div>
                                        </form>
                                        <div id="reload">
                                            <table class="table table-sm" id="dataUsul">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th scope="col">Character</th>
                                                        <th scope="col">Capacity</th>
                                                        <th scope="col">Capital</th>
                                                        <th scope="col">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="show_data_usul">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-upload" role="tabpanel" aria-labelledby="v-pills-upload-tab">
							<form id="upload" class="box" method="post" action="<?php echo base_url('upload_jaminan/upload'); ?>" enctype="multipart/form-data">
                                <div class="form-group">
                                    <div class="row">
										<div class="form-group">
											<div class="custom-file">
												<input type="hidden" class="form-control" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
												<input type="file" class="custom-file-input" id="file" name="userfile" accept="image/png, image/jpeg, image/jpg">
												<label class="custom-file-label" for="file">Pilih Jaminan</label>
												<p>** Ukuran gambar maksimal 2MB dan potrait</p>
											</div>
										</div>	
                                    </div>
                                </div>
								<div class="modal-footer">
									<button type="submit" id="btn_upload" class="btn btn-success">Upload</button>
								</div>
                            </form>
							<div id="reload">
								<table class="table table-sm" id="dataUpload">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Nama File</th>
											<th scope="col">Link</th>
										</tr>
									</thead>
									<tbody id="show_data_upload">
									</tbody>
								</table>
							</div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-print" role="tabpanel" aria-labelledby="v-pills-print-tab">
                            <div class="modal-body">
                                <div class="row">	
									
									<!-- 1 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															1</div>
														<div class="h5 mb-0 font-weight-bold text-success-800">
															<a href="pdf_lb?id_lb=<?php echo $id_lb; ?>" target="_blank">Latar Belakang</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 2 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															2</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="pdf_char?id_lb=<?php echo $id_lb; ?>" target="_blank">Character</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 3 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-info shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-info text-uppercase mb-1">
															3
														</div>
														<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
															<a href="capacity/templateword?id_lb=<?php echo $id_lb; ?>">Capacity</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 4 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-warning shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
															4</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															 <a href="<?php echo base_url('pdf_capiseb?id_lb=' . $id_lb); ?>" data-validasi="sebelum" id="btn-validasi-cetak" class="btn-validasi"  target="_blank">Capital Sebelum</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>	

									<!-- 5 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															5</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="<?php echo base_url('pdf_capiset?id_lb=' . $id_lb); ?>" data-validasi="setelah" id="btn-validasi-cetak" class="btn-validasi" target="_blank">Capital Setelah</span></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 6 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															6</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="pdf_cashlain?id_lb=<?php echo $id_lb; ?>" target="_blank">Keuangan Lain</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 7 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-info shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-info text-uppercase mb-1">
															7
														</div>
														<div class="row no-gutters align-items-center">
															<div class="col-auto">
																<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
																	<a href="pdf_coe?id_lb=<?php echo $id_lb; ?>" target="_blank">Condition</i></a>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 8 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-warning shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
															8</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="pdf_collateral?id_lb=<?php echo $id_lb; ?>" target="_blank">Collateral</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>	

									<!-- 9 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															9</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="pdf_usulan?id_lb=<?php echo $id_lb; ?>" target="_blank">Usulan</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 10 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-success shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
															10</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="pdf_disposisi?id_lb=<?php echo $id_lb; ?>" target="_blank">Disposisi</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 11 -->
									<div class="col-xl-4 col-md-6 mb-4">
										<div class="card border-left-warning shadow h-100 py-2">
											<div class="card-body">
												<div class="row no-gutters align-items-center">
													<div class="col mr-2">
														<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
															11</div>
														<div class="h5 mb-0 font-weight-bold text-gray-800">
															<a href="<?php echo base_url('Pdf_all?id_lb=' . $id_lb); ?>"  target="_blank" id="btn-validasi-cetak" data-validasi="semua" class="btn-validasi">Cetak Semua</i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-pengajuan" role="tabpanel" aria-labelledby="v-pills-pengajuan-tab">
                            <form id="pengajuan" class="box">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-5 mb-3">
                                            <label for="analis" class="form-label">Analis</label>
                                            <select class="form-control" aria-label="Default select example" id="analis" name="analis">
												<option value=""></option>
													<?php
													foreach ($analis->result() as $row) {
														echo "<option value='$row->name'>$row->name</option>";
													}
                                                ?>
                                            </select>	
											<input type="hidden" class="form-control" id="nama_ao" name="nama_ao" value="<?= $user['name']; ?>">
											<input type="hidden" class="form-control" id="kantor" name="kantor" value="<?= $user['kantor']; ?>">
											<?php
												foreach ($pengajuan->result() as $row) {
													echo "<input type='hidden' class='form-control' id='id_lb' name='id_lb' value='$row->id_lb'>";
													echo "<input type='hidden' class='form-control' id='nama_debitur' name='nama_debitur' value='$row->nama_debitur'>";
													echo "<input type='hidden' class='form-control' id='plafond' name='plafond' value='$row->plafon'>";
													echo "<input type='hidden' class='form-control' id='status' name='status' value='Diajukan'>";
												}
											?>
										</div>
                                    </div>
                                </div>
								<div class="modal-footer">
									<button type="button" id="btn_pengajuan" class="btn btn-success">Ajukan</button>
								</div>
                            </form>
							<div id="reload">
								<table class="table table-sm" id="dataPengajuan">
									<thead class="thead-dark">
										<tr>
											<th scope="col">Analis</th>
											<th scope="col">Status</th>
											<th scope="col">Komite</th>
										</tr>
									</thead>
									<tbody id="show_data_pengajuan">
									</tbody>
								</table>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<!-- JS untuk menyimpan data ke database dan reset form -->
    <script type="text/javascript">
		$(document).ready(function() {
    console.log('Loading sektor...');
    
    // Langsung panggil AJAX tanpa function
    $.ajax({
        url: '<?php echo base_url(); ?>cashflow/get_sektor_usaha',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            console.log('Data berhasil:', data);
            
            let options = '<option value="">Pilih Sektor Utama</option>';
            $.each(data, function(i, item) {
                options += '<option value="'+item.id+'">'+item.nama_sektor+'</option>';
            });
            
            $('#sektor_utama').html(options);
            $('#sektor_edit').html(options);
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.error('Response:', xhr.responseText);
        }
    });
});
        //riwayat
        $(document).ready(function() {
            tampil_data_rp(); //pemanggilan fungsi tampil riwayat.
            $('#dataRw').dataTable();

            //fungsi tampil riwayat
            function tampil_data_rp() {
                var id_lb = <?php echo $id_lb; ?>;
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url() ?>kredit/data_rw',
                    async: true,
                    dataType: 'json',
                    data: {
                        id_lb: id_lb
                    },
                    success: function(data) {
                        var html = '';
                        var i;
                        for (i = 0; i < data.length; i++) {
                            html += '<tr>' +
                                '<td>' + new Intl.NumberFormat().format(data[i].plafond) + '</td>' +
                                '<td>' + data[i].status + '</td>' +
                                '<td>' + new Intl.NumberFormat().format(data[i].saldo) + '</td>' +
                                '<td style="text-align:right;">' +
                                '<a href="javascript:;" class="btn btn-warning btn-sm item_edit_rp" data="' + data[i].id_rp + '"><i class="fas fa-edit"></i></a>' + ' ' +
                                '<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_rp" data="' + data[i].id_rp + '"><i class="fas fa-trash"></i></a>' +
                                '</td>' +
                                '</tr>';
                        }
                        $('#show_data').html(html);
                    }

                });
            }

            $('#close_rp').on('click', function() {
                document.getElementById("rp").reset();
            })

			//simpan riwayat
            $('#btn_rp').on('click', function() {
                var rp = $('#rp').serialize(); 
                //mengambil data dari input sejarah lalu jika kosong akan tampil error,jika ada isinya akan input ke database
                var sejarah = document.getElementById("sejarah").value;
                if (sejarah=="") {
                    document.getElementById("err_sejarah").innerHTML = "Data Kosong!";
                } else {
                    $.ajax({
                        url: "<?php echo base_url(); ?>kredit/add_rw",
                        type: "POST",
                        data: rp,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
                    
				    tampil_data_rp();
                    document.getElementById("rp").reset();
                    //menghapus pesan error sebelumnya
                    document.getElementById("err_sejarah").innerHTML = "";
                }
            })
            
			//GET UPDATE riwayat
			$('#show_data').on('click', '.item_edit_rp', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('kredit/get_rp') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(datarp) {
						$.each(datarp, function(id_rp, id_lb, plafond, status, saldo, sejarah, data) {
							$('#editrp').modal('show');
							$('[name="id_rp"]').val(datarp.id_rp);
							$('[name="id_lb"]').val(datarp.id_lb);
							$('[name="plafond"]').val(datarp.plafond);
							$('[name="status"]').val(datarp.status);
							$('[name="saldo"]').val(datarp.saldo);
							$('[name="sejarah"]').val(datarp.sejarah);
							$('[name="data"]').val(datarp.data);
						});
					}
				});
				return false;
			});
            
			//Update riwayat
			$('#btn_edit_rp').on('click', function() {
				var id_rp = $('#id_rp2').val();
				var id_lb = $('#id_lb2').val();
				var plafond = $('#plafond2').val();
				var status = $('#status2').val();
				var sejarah = $('#sejarah2').val();
				var saldo = $('#saldo2').val();
				var data = $('#data2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('kredit/update_rp') ?>",
					dataType: "JSON",
					data: {
						id_rp: id_rp,
						id_lb: id_lb,
						plafond: plafond,
						status: status,
						sejarah: sejarah,
						saldo: saldo,
						data: data
					},
					success: function(data) {
						document.getElementById("rp").reset();
						document.getElementById("form_rp").reset();
						$('#editrp').modal('hide');
						tampil_data_rp();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data').on('click', '.item_hapus_rp', function() {
				var id = $(this).attr('data');
				$('#deleterp').modal('show');
				$('[name="kode_rp"]').val(id);
			});

			//Hapus riwayat
			$('#btn_hapus_rp').on('click', function() {
				var kode = $('#textkode_rp').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('kredit/delete_rp') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deleterp').modal('hide');
						tampil_data_rp();
					}
				});
				return false;
			});

        });

        //character
        $(document).ready(function() {			
            tampil_data_char(); //pemanggilan fungsi tampil character.

			$('#dataChar').dataTable();

			//fungsi tampil character
			function tampil_data_char() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>character/data_char',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].info_pribadi + '</td>' +
								'<td>' + data[i].info_perilaku + '</td>' +
								'<td>' + data[i].info_keluarga + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_char" data="' + data[i].id_char + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_char" data="' + data[i].id_char + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_char').html(html);
					}

				});
			}

            $('#close_char').on('click', function() {
                document.getElementById("character").reset();
            })

			//simpan character
            $('#btn_character').on('click', function() {
                var character = $('#character').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>character/add",
                        type: "POST",
                        data: character,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_char();
				    document.getElementById("character").reset();
            })
            
			//GET UPDATE character
			$('#show_data_char').on('click', '.item_edit_char', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('character/get_char') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_char, id_lb, info_pribadi, info_perilaku, info_keluarga, nm1, nm2, nm3, al1, al2, al3, hp1, hp2, hp3, keterangan0, keterangan1, keterangan2) {
							$('#editchar').modal('show');
							$('[name="id_char"]').val(data.id_char);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="info_pribadi"]').val(data.info_pribadi);
							$('[name="info_perilaku"]').val(data.info_perilaku);
							$('[name="info_keluarga"]').val(data.info_keluarga);
							$('[name="nm1"]').val(data.nm1);
							$('[name="nm2"]').val(data.nm2);
							$('[name="nm3"]').val(data.nm3);
							$('[name="al1"]').val(data.al1);
							$('[name="al2"]').val(data.al2);
							$('[name="al3"]').val(data.al3);
							$('[name="hp1"]').val(data.hp1);
							$('[name="hp2"]').val(data.hp2);
							$('[name="hp3"]').val(data.hp3);
							$('[name="keterangan0"]').val(data.keterangan0);
							$('[name="keterangan1"]').val(data.keterangan1);
							$('[name="keterangan2"]').val(data.keterangan2);
						});
					}
				});
				return false;
			});

			//Update character
			$('#btn_edit_char').on('click', function() {
				var id_char = $('#id_char2').val();
				var id_lb = $('#id_lb2').val();
				var info_pribadi = $('#info_pribadi2').val();
				var info_perilaku = $('#info_perilaku2').val();
				var info_keluarga = $('#info_keluarga2').val();
				var nm1 = $('#nm12').val();
				var nm2 = $('#nm222').val();
				var nm3 = $('#nm32').val();
				var al1 = $('#al12').val();
				var al2 = $('#al222').val();
				var al3 = $('#al32').val();
				var hp1 = $('#hp12').val();
				var hp2 = $('#hp222').val();
				var hp3 = $('#hp32').val();
				var keterangan0 = $('#keterangan111').val();
				var keterangan1 = $('#keterangan222').val();
				var keterangan2 = $('#keterangan333').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('character/update_char') ?>",
					dataType: "JSON",
					data: {
						id_char: id_char,
						id_lb: id_lb,
						info_pribadi: info_pribadi,
						info_perilaku: info_perilaku,
						info_keluarga: info_keluarga,
						nm1: nm1,
						nm2: nm2,
						nm3: nm3,
						al1: al1,
						al2: al2,
						al3: al3,
						hp1: hp1,
						hp2: hp2,
						hp3: hp3,
						keterangan0 : keterangan0,
						keterangan1 : keterangan1,
						keterangan2 : keterangan2
					},
					success: function(data) {
						document.getElementById("character").reset();
						document.getElementById("form_char").reset();
						$('#editchar').modal('hide');
						tampil_data_char();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_char').on('click', '.item_hapus_char', function() {
				var id = $(this).attr('data');
				$('#deletechar').modal('show');
				$('[name="kode_char"]').val(id);
			});

			//Hapus character
			$('#btn_hapus_char').on('click', function() {
				var kode = $('#textkode_char').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('character/delete_char') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletechar').modal('hide');
						tampil_data_char();
					}
				});
				return false;
			});

        });

        //capacity
        $(document).ready(function() {
			tampil_data_capa(); //pemanggilan fungsi tampil capacity.

			$('#dataCapa').dataTable();

			//fungsi tampil capacity
			function tampil_data_capa() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>capacity/data_capa',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].nama_usaha + '</td>' +
								'<td>' + data[i].sektor + '</td>' +
								'<td>' + data[i].tgl_mulai + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_capa" data="' + data[i].id_cap + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_capa" data="' + data[i].id_cap + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_capa').html(html);
					}

				});
			}
            
            $('#close_capa').on('click', function() {
                document.getElementById("capacity").reset();
            })
            
			//simpan capacity
            $('#btn_capacity').on('click', function() {
                var capacity = $('#capacity').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>capacity/add",
                        type: "POST",
                        data: capacity,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_capa();
				    document.getElementById("capacity").reset();
            })
            
			//GET UPDATE capacity
			// =============================================================
// == KODE JAVASCRIPT UNTUK Fungsionalitas MODAL EDIT (VERSI FINAL)
// =============================================================

// --- FUNGSI BANTUAN UNTUK MENOMORI ULANG BARIS SLIK DI MODAL EDIT ---
function renumberSlikEntriesEdit() {
    $('#slik-entries-container-edit .slik-entry').each(function(index) {
        $(this).find('.entry-number').text(index + 1);
        if ($('#slik-entries-container-edit .slik-entry').length > 1) {
            $(this).find('.remove-slik-entry-edit').prop('disabled', false);
        } else {
            $(this).find('.remove-slik-entry-edit').prop('disabled', true);
        }
    });
}

// --- AKSI KETIKA TOMBOL "TAMBAH RINCIAN" DI MODAL EDIT DIKLIK ---
$('#add-slik-entry-edit').on('click', function() {
    var newEntry = $('#slik-entry-template').html();
    $('#slik-entries-container-edit').append(newEntry);
    renumberSlikEntriesEdit();
});

// --- AKSI KETIKA TOMBOL "HAPUS" DI MODAL EDIT DIKLIK ---
// 'slik-entries-container' mendengarkan klik pada tombol '.remove-slik-entry' di dalamnya
$('#slik-entries-container').on('click', '.remove-slik-entry', function() {
    // Menghapus elemen '.slik-entry' terdekat dari tombol yang diklik
    $(this).closest('.slik-entry').remove();
    
    // Menomori ulang baris yang tersisa
    renumberSlikEntries();
});


// --- GANTI BLOK '//GET UPDATE capacity' ANDA DENGAN INI ---
// Ganti blok '#show_data_capa' Anda yang lama dengan yang ini
$('#show_data_capa').on('click', '.item_edit_capa', function() {
    // 1. Ambil ID dari tombol yang diklik
    var id = $(this).attr('data');

    // 2. Lakukan panggilan AJAX untuk mengambil data lengkap
    $.ajax({
        type: "GET",
        url: "<?php echo base_url('capacity/get_capa') ?>",
        dataType: "JSON",
        data: {
            id: id
        },
        success: function(data) {
    // Cek apakah server mengembalikan data
    if (data) {
        // 1. Tampilkan modal edit
        $('#editcapa').modal('show');

        // 2. Isi semua input di form 'capacity' utama
        // Menggunakan ID unik dari modal edit Anda (yang berakhiran '2')
        $('#id_cap2').val(data.id_cap);
        $('#id_lb2').val(data.id_lb);
        $('#nama_usaha2').val(data.nama_usaha);
        $('#sektor2').val(data.sektor);
        $('#bidang2').val(data.bidang);
        $('#alamat_usaha2').val(data.alamat_usaha);
        $('#status_usaha2').val(data.status_usaha);
        $('#tlp_usaha2').val(data.tlp_usaha);
        $('#tgl_mulai2').val(data.tgl_mulai);
        $('#tgl_nasabah2').val(data.tgl_nasabah);
        $('#akta2').val(data.akta);
        $('#tgl_akta2').val(data.tgl_akta);
        $('#npwp2').val(data.npwp);
        $('#tgl_npwp2').val(data.tgl_npwp);
        $('#usaha_skrg2').val(data.usaha_skrg);
        $('#alokasi12').val(data.alokasi1);
        $('#alokasi22').val(data.alokasi2);
        $('#alokasi32').val(data.alokasi3);
        $('#dana12').val(data.dana1);
        $('#dana22').val(data.dana2);
        $('#dana32').val(data.dana3);
        $('#usaha_realisasi2').val(data.usaha_realisasi);

        // 3. Isi bagian Rincian SLIK
        // Kosongkan dulu kontainer SLIK untuk membersihkan data dari edit sebelumnya
        $('#slik-entries-container-edit').html('');

        // Cek apakah ada data 'detail_slik' di dalam respon JSON
        if (data.detail_slik && data.detail_slik.length > 0) {
            // Jika ada, loop melalui setiap data slik dan buat baris inputnya
            $.each(data.detail_slik, function(index, slik) {
                // Salin HTML dari template
                var newEntry = $('#slik-entry-template').clone().html();
                // Tambahkan ke kontainer
                $('#slik-entries-container-edit').append(newEntry);
                
                // Ambil baris terakhir yang baru ditambahkan
                var lastEntry = $('#slik-entries-container-edit .slik-entry:last');
                
                // Isi nilai input di baris tersebut
                lastEntry.find('[name="slik[bank][]"]').val(slik.bank);
                lastEntry.find('[name="slik[plafond][]"]').val(new Intl.NumberFormat('id-ID').format(slik.plafond));
                lastEntry.find('[name="slik[saldo][]"]').val(new Intl.NumberFormat('id-ID').format(slik.saldo));
                lastEntry.find('[name="slik[bunga][]"]').val(slik.bunga);
                lastEntry.find('[name="slik[angsuran][]"]').val(new Intl.NumberFormat('id-ID').format(slik.angsuran));
                lastEntry.find('[name="slik[keterangan][]"]').val(slik.keterangan);
            });
        } else {
            // Jika tidak ada data slik sama sekali dari server,
            // panggil klik pada tombol 'Tambah' untuk membuat satu baris isian kosong.
            $('#add-slik-entry-edit').click();
        }

        // 4. Panggil fungsi penomoran ulang untuk merapikan nomor urut dan status tombol hapus
        renumberSlikEntriesEdit();

    } else {
        // Jika server mengembalikan data kosong/null
        alert('Data tidak ditemukan.');
    }
},
error: function() {
    // Jika panggilan AJAX gagal karena masalah koneksi atau error server
    alert('Gagal mengambil data dari server. Silakan coba lagi.');
}
    });
    return false;
});


$('#btn_edit_capa').on('click', function() {
    // --- Bagian 1: Mengambil data 'capacity' satu per satu (seperti kode asli Anda) ---
    var id_cap = $('#id_cap2').val();
    var id_lb = $('#id_lb2').val();
    var nama_usaha = $('#nama_usaha2').val();
    var sektor = $('#sektor2').val();
    var bidang = $('#bidang2').val();
    var alamat_usaha = $('#alamat_usaha2').val();
    var status_usaha = $('#status_usaha2').val();
    var tlp_usaha = $('#tlp_usaha2').val();
    var tgl_mulai = $('#tgl_mulai2').val();
    var tgl_nasabah = $('#tgl_nasabah2').val();
    var akta = $('#akta2').val();
    var tgl_akta = $('#tgl_akta2').val();
    var npwp = $('#npwp2').val();
    var tgl_npwp = $('#tgl_npwp2').val();
    var usaha_skrg = $('#usaha_skrg2').val();
    var alokasi1 = $('#alokasi12').val();
    var alokasi2 = $('#alokasi22').val();
    var alokasi3 = $('#alokasi32').val();
    var dana1 = $('#dana12').val();
    var dana2 = $('#dana22').val();
    var dana3 = $('#dana32').val();
    var usaha_realisasi = $('#usaha_realisasi2').val();

    // --- Bagian 2: Mengambil data 'slik' secara otomatis ---
    // Kita hanya men-serialize bagian kontainer slik, bukan seluruh form
    var slikData = $('#slik-entries-container-edit :input').serialize();

    // --- Bagian 3: Menggabungkan semua data untuk dikirim via AJAX ---
    // Kita mulai dengan data capacity
    var postData = {
        id_cap: id_cap,
        id_lb: id_lb,
        nama_usaha: nama_usaha,
        sektor: sektor,
        bidang: bidang,
        alamat_usaha: alamat_usaha,
        status_usaha: status_usaha,
        tlp_usaha: tlp_usaha,
        tgl_mulai: tgl_mulai,
        tgl_nasabah: tgl_nasabah,
        akta: akta,
        tgl_akta: tgl_akta,
        npwp: npwp,
        tgl_npwp: tgl_npwp,
        usaha_skrg: usaha_skrg,
        alokasi1: alokasi1,
        alokasi2: alokasi2,
        alokasi3: alokasi3,
        dana1: dana1,
        dana2: dana2,
        dana3: dana3,
        usaha_realisasi: usaha_realisasi,
    };
    
    // Gabungkan data capacity (sebagai string) dengan data slik (sebagai string)
    var finalData = $.param(postData) + '&' + slikData;

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('capacity/add') ?>", // Mengarah ke fungsi 'add' yang benar
        dataType: "JSON", 
        data: finalData, // Kirim data yang sudah digabung
        success: function(response) {
            if (response.status === 'success') {
                document.getElementById("form_capa").reset();
                $('#editcapa').modal('hide');
                tampil_data_capa();
                alert(response.message);
            } else {
                alert(response.message || 'Gagal menyimpan data.');
            }
        },
        error: function() {
            alert('Gagal terhubung ke server. Periksa fungsi `edit_data` di model M_capacity.php');
        }
    });

    return false;
});

			//GET HAPUS
			$('#show_data_capa').on('click', '.item_hapus_capa', function() {
				var id = $(this).attr('data');
				$('#deletecapa').modal('show');
				$('[name="kode_capa"]').val(id);
			});

			//Hapus capacity
			$('#btn_hapus_capa').on('click', function() {
				var kode = $('#textkode_capa').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('capacity/delete_capa') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletecapa').modal('hide');
						tampil_data_capa();
					}
				});
				return false;
			});

            // ==========================================================
// == KODE UNTUK RINCIAN SLIK DINAMIS (MULAI DARI SINI) ==
// ==========================================================

// --- FUNGSI UNTUK MENOMORI ULANG ENTRI SLIK ---
function renumberSlikEntries() {
    $('#slik-entries-container .slik-entry').each(function(index) {
        // Update nomor urut di kolom pertama
        $(this).find('.entry-number').text(index + 1);

        // Logika untuk tombol hapus:
        // Tombol hapus di baris pertama akan non-aktif (disabled).
        // Tombol hapus di baris lainnya akan aktif.
        if (index === 0) {
            $(this).find('.remove-slik-entry').prop('disabled', true);
        } else {
            $(this).find('.remove-slik-entry').prop('disabled', false);
        }
    });
}

// --- AKSI KETIKA TOMBOL "TAMBAH RINCIAN" DIKLIK ---
$('#add-slik-entry').on('click', function() {
    // Ambil HTML dari template
    var newEntry = $('#slik-entry-template').html();
    // Tambahkan template sebagai entri baru di dalam kontainer
    $('#slik-entries-container').append(newEntry);
    // Panggil fungsi penomoran ulang
    renumberSlikEntries();
});

// --- AKSI KETIKA TOMBOL "HAPUS" DIKLIK ---
// Menggunakan 'event delegation' agar tombol hapus di baris baru juga berfungsi
$('#slik-entries-container').on('click', '.remove-slik-entry', function() {
    // Cari blok '.slik-entry' terdekat lalu hapus
    $(this).closest('.slik-entry').remove();
    // Panggil fungsi penomoran ulang
    renumberSlikEntries();
});

// Panggil fungsi penomoran ini saat halaman pertama kali dimuat
// untuk memberi nomor pada entri pertama yang sudah ada.
renumberSlikEntries();


// --- (OPSIONAL) SCRIPT UNTUK FORMAT MATA UANG ---
$(document).on('keyup', '.input-currency', function(event) {
    // 1. Ambil nilai input dan hapus semua karakter selain angka
    var value = $(this).val().replace(/[^0-9]/g, '');
    
    // 2. Format angka dengan pemisah ribuan (format Indonesia)
    // 3. Set kembali nilai input dengan yang sudah diformat
    $(this).val(new Intl.NumberFormat('id-ID').format(value));
});

// ==========================================================
// == AKHIR DARI KODE UNTUK RINCIAN SLIK ==
// ==========================================================


        });

        //capital
        $(document).ready(function() {
			tampil_data_capi(); //pemanggilan fungsi tampil capital.

			$('#dataCapi').dataTable();

			//fungsi tampil capital
			function tampil_data_capi() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>capital/data_capi',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + new Intl.NumberFormat().format(data[i].kas) + '</td>' +
								'<td>' + new Intl.NumberFormat().format(data[i].tanah) + '</td>' +
								'<td>' + new Intl.NumberFormat().format(data[i].hutang_jpk) + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_capi" data="' + data[i].id_capi + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_capi" data="' + data[i].id_capi + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_capi').html(html);
					}

				});
			}
                        
            $('#close_capi').on('click', function() {
                document.getElementById("capital").reset();
            })

            //simpan capital
            $('#btn_capital').on('click', function() {
                var capital = $('#capital').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>capital/add",
                        type: "POST",
                        data: capital,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_capi();
				    document.getElementById("capital").reset();
            })

			//GET UPDATE capital
			$('#show_data_capi').on('click', '.item_edit_capi', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('capital/get_capi') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_capi, kas, tabungan, deposito,
							piutang, peralatan, barang, barang2, barang3, sewa, lahan, gedung, operasional,
							lain, tanah, bangunan, kendaraan, inventaris, lain2, hutang_jpk, hutang_jpg, hutang_lain, hutang_dagang) {
							$('#editcapi').modal('show');
							$('[name="id_capi"]').val(data.id_capi);
							$('[name="kas"]').val(data.kas);
							$('[name="tabungan"]').val(data.tabungan);
							$('[name="deposito"]').val(data.deposito);
							$('[name="piutang"]').val(data.piutang);
							$('[name="peralatan"]').val(data.peralatan);
							$('[name="barang"]').val(data.barang);
							$('[name="barang2"]').val(data.barang2);
							$('[name="barang3"]').val(data.barang3);
							$('[name="sewa"]').val(data.sewa);
							$('[name="lahan"]').val(data.lahan);
							$('[name="gedung"]').val(data.gedung);
							$('[name="operasional"]').val(data.operasional);
							$('[name="lain"]').val(data.lain);
							$('[name="tanah"]').val(data.tanah);
							$('[name="bangunan"]').val(data.bangunan);
							$('[name="kendaraan"]').val(data.kendaraan);
							$('[name="inventaris"]').val(data.inventaris);
							$('[name="lain2"]').val(data.lain2);
							$('[name="hutang_jpk"]').val(data.hutang_jpk);
							$('[name="hutang_jpg"]').val(data.hutang_jpg);
							$('[name="hutang_lain"]').val(data.hutang_lain);
							$('[name="hutang_dagang"]').val(data.hutang_dagang);
						});
					}
				});
				return false;
			});

			//Update capital
			$('#btn_edit_capi').on('click', function() {
				var id_capi = $('#id_capi2').val();
				var kas = $('#kas2').val();
				var tabungan = $('#tabungan2').val();
				var deposito = $('#deposito2').val();
				var piutang = $('#piutang2').val();
				var peralatan = $('#peralatan2').val();
				var barang = $('#barangdua').val();
				var barang2 = $('#barang22').val();
				var barang3 = $('#barang32').val();
				var sewa = $('#sewa2').val();
				var lahan = $('#lahan2').val();
				var gedung = $('#gedung2').val();
				var operasional = $('#operasional2').val();
				var lain = $('#laindua').val();
				var tanah = $('#tanah2').val();
				var bangunan = $('#bangunan2').val();
				var kendaraan = $('#kendaraan2').val();
				var inventaris = $('#inventaris2').val();
				var lain2 = $('#lain22').val();
				var hutang_jpk = $('#hutang_jpk2').val();
				var hutang_jpg = $('#hutang_jpg2').val();
				var hutang_lain = $('#hutang_lain2').val();
				var hutang_dagang = $('#hutang_dagang2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('capital/update_capi') ?>",
					dataType: "json",
					data: {
						id_capi: id_capi,
						kas: kas,
						tabungan: tabungan,
						deposito: deposito,
						piutang: piutang,
						peralatan: peralatan,
						barang: barang,
						barang2: barang2,
						barang3: barang3,
						sewa: sewa,
						lahan: lahan,
						gedung: gedung,
						operasional: operasional,
						lain: lain,
						tanah: tanah,
						bangunan: bangunan,
						kendaraan: kendaraan,
						inventaris: inventaris,
						lain2: lain2,
						hutang_jpk: hutang_jpk,
						hutang_jpg: hutang_jpg,
						hutang_lain: hutang_lain,
						hutang_dagang: hutang_dagang,
					},
					success: function(data) {
						document.getElementById("capital").reset();
						document.getElementById("form_capi").reset();
						$('#editcapi').modal('hide');
						tampil_data_capi();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_capi').on('click', '.item_hapus_capi', function() {
				var id = $(this).attr('data');
				$('#deletecapi').modal('show');
				$('[name="kode_capi"]').val(id);
			});

			//Hapus capital
			$('#btn_hapus_capi').on('click', function() {
				var kode = $('#textkode_capi').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('capital/delete_capi') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletecapi').modal('hide');
						tampil_data_capi();
					}
				});
				return false;
			});

        });
		
		//cashflow awal pendapatan
        // ini code yang bisa
		$(document).ready(function() {

    // ====================================================================== //
    // BAGIAN 0: KONFIGURASI DAN VARIABEL GLOBAL
    // ====================================================================== //

    // Objek untuk menyimpan data agregat (total omset & sektor) dari setiap usaha
    let businessIncomeData = {};
    // Objek untuk menyimpan total akumulasi pengeluaran per usaha
    let businessExpenseData = {}; 
    
    // Objek untuk konfigurasi rentang margin keuntungan per sektor usaha
    const marginRanges = {
        '2.1': { min: 0.10, max: 0.20 }, '2.2': { min: 0.05, max: 0.15 },
        '2.3': { min: 0.20, max: 0.40 }, '2.4': { min: 0.15, max: 0.30 },
        '2.5': { min: 0.15, max: 0.30 }, '2.6': { min: 0.15, max: 0.35 },
        '2.7': { min: 0.20, max: 0.40 }, '2.8': { min: 0.15, max: 0.30 },
        '2.9': { min: 0.25, max: 0.50 }, '2.10': { min: 0.30, max: 0.60 },
        '2.11': { min: 0.30, max: 0.50 }, '2.12': { min: 0.25, max: 0.50 },
        '2.13': { min: 0.20, max: 0.40 }, '2.14': { min: 0.15, max: 0.25 },
        '2.15': { min: 0.08, max: 0.18 }, '2.16': { min: 0.10, max: 0.20 },
        '2.17': { min: 0.10, max: 0.50 }, '2.18': { min: 0.80, max: 1 }
    };

    // Variabel umum
    const id_lb = <?php echo $id_lb; ?>;
    const base_url = "<?php echo base_url(); ?>";

    // ====================================================================== //
    // BAGIAN 1: FUNGSI DAN EVENT UNTUK PENDAPATAN
    // ====================================================================== //

    // Load data sektor utama saat halaman dimuat
    function loadSektorUtama() {
        $.ajax({
            type: 'POST',
            url: base_url + 'cashflow/get_sektor_usaha',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">Pilih Sektor Utama</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sektor}</option>`;
                });
                $('#sektor_utama').html(options);
                $('#sektor_edit').html(options); // Untuk form edit
            },
            error: function() {
                console.log('Error loading sektor utama');
            }
        });
    }

    // Event listener untuk dropdown sektor utama (form tambah)
    $('#sektor_utama').on('change', function() {
        let sektor_id = $(this).val();
        $('#margin_info_container').hide(); // Hide margin info
        
        if (sektor_id) {
            loadSubSektor(sektor_id, '#sub_sektor_usaha');
        } else {
            $('#sub_sektor_usaha').html('<option value="">Pilih Sub Sektor</option>');
        }
    });

    // Event listener untuk dropdown sektor utama (form edit)
    $('#sektor_edit').on('change', function() {
        let sektor_id = $(this).val();
        
        if (sektor_id) {
            loadSubSektor(sektor_id, '#sub_sektor_edit');
        } else {
            $('#sub_sektor_edit').html('<option value="">Pilih Sub Sektor</option>');
        }
    });

    // Fungsi untuk load sub sektor berdasarkan sektor yang dipilih
    function loadSubSektor(sektor_id, target_selector) {
        $.ajax({
            type: 'POST',
            url: base_url + 'cashflow/get_sub_sektor',
            dataType: 'json',
            data: { sektor_id: sektor_id },
            success: function(data) {
                let options = '<option value="">Pilih Sub Sektor</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
                });
                $(target_selector).html(options);
            },
            error: function() {
                console.log('Error loading sub sektor');
            }
        });
    }

    // Event listener untuk dropdown sub sektor (form tambah)
    $('#sub_sektor_usaha').on('change', function() {
        let sub_sektor_id = $(this).val();
        
        if (sub_sektor_id) {
            loadMarginInfo(sub_sektor_id);
        } else {
            $('#margin_info_container').hide();
        }
    });

    // Fungsi untuk load informasi margin range
    function loadMarginInfo(sub_sektor_id) {
        $.ajax({
            type: 'POST',
            url: base_url + 'cashflow/get_margin_range',
            dataType: 'json',
            data: { sub_sektor_id: sub_sektor_id },
            success: function(data) {
                if (data) {
                    // Simpan data ke hidden fields
                    $('#margin_min').val(data.margin_min);
                    $('#margin_max').val(data.margin_max);
                    $('#range_omzet').val(data.range_omzet);
                    $('#risiko').val(data.risiko);
                    
                    // Tampilkan informasi margin
                    let marginInfo = `
                        <div><strong>Margin:</strong> ${(data.margin_min * 100)}% - ${(data.margin_max * 100)}%</div>
                        <div><strong>Range Omzet:</strong> ${data.range_omzet || 'Tidak ditentukan'}</div>
                        <div><strong>Tingkat Risiko:</strong> <span class="badge bg-${getRiskBadgeClass(data.risiko)}">${data.risiko}</span></div>
                    `;
                    $('#margin_info_content').html(marginInfo);
                    $('#margin_info_container').show();
                }
            },
            error: function() {
                console.log('Error loading margin info');
                $('#margin_info_container').hide();
            }
        });
    }

	// Event listener untuk dropdown kode perkiraan
$('#kode_perkiraan').on('change', function() {
    let pendapatan = $(this).val();
    
    if (pendapatan === '4.1.4') {
        // Hide sektor containers
        $('#sektor_utama').parent().hide();
        $('#sub_sektor_usaha').parent().hide();
        $('#margin_info_container').hide();
        
        // Show asal pendapatan
        $('#asal_pendapatan_container').show();
        
        // Load asal pendapatan via AJAX
        $.ajax({
            type: 'POST',
            url: base_url + 'cashflow/get_sub_sektor',
            data: { sektor_id: 12 },
            dataType: 'json',
            success: function(data) {
                if (data && data.length > 0) {
                    let options = '<option value="">Pilih Asal Pendapatan</option>';
                    $.each(data, function(index, item) {
                        options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
                    });
                    $('#asal_pendapatan').html(options);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error loading asal pendapatan');
            }
        });
        
    } else {
        // Show sektor containers
        $('#sektor_utama').parent().show();
        $('#sub_sektor_usaha').parent().show();
        
        // Hide asal pendapatan
        $('#asal_pendapatan_container').hide();
        
        // Reset dropdown asal pendapatan
        $('#asal_pendapatan').html('<option value="">Pilih Asal Pendapatan</option>');
    }
});

function loadAsalPendapatan() {
    $.ajax({
        type: 'POST',
        url: base_url + 'cashflow/get_sub_sektor',
        data: { sektor_id: 12 }, // ID sektor "Gaji & Pendapatan Lain"
        dataType: 'json',
        success: function(data) {
            let options = '<option value="">Pilih Asal Pendapatan</option>';
            $.each(data, function(index, item) {
                options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
            });
            $('#asal_pendapatan').html(options);
        }
    });
}
    // Fungsi helper untuk menentukan class badge berdasarkan tingkat risiko
    function getRiskBadgeClass(risiko) {
        switch(risiko) {
            case 'Rendah': return 'success';
            case 'Sedang': return 'warning';
            case 'Tinggi': return 'danger';
            default: return 'secondary';
        }
    }

    // ====================================================================== //
    // BAGIAN 2: FUNGSI DAN EVENT UNTUK PENDAPATAN (DIUPDATE)
    // ====================================================================== //

    // Fungsi untuk menampilkan data pendapatan sekaligus mengagregasi total omset
    function tampil_data_cashawpend() {
        $.ajax({
            type: 'POST',
            url: base_url + 'cashflow/data_cashawpend',
            dataType: 'json',
            data: { id_lb: id_lb },
            success: function(data) {
                let html = '';
                // 1. Reset objek data pendapatan sebelum diisi ulang
                businessIncomeData = {
                    '4.1.1': { omset: 0, sektor: '', sub_sektor: '', sektorText: '' },
                    '4.1.2': { omset: 0, sektor: '', sub_sektor: '', sektorText: '' },
                    '4.1.3': { omset: 0, sektor: '', sub_sektor: '', sektorText: '' }
                };

                // 2. Loop melalui data untuk mengisi tabel dan melakukan agregasi
                for (let i = 0; i < data.length; i++) {
                    let item = data[i];
                    html += `<tr>
                        <td>${item.keterangan}</td>
                        <td>${new Intl.NumberFormat().format(item.saldo)}</td>
                        <td>${item.jenis}</td>
                        <td style="text-align:right;">
                            <a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashawpend" data="${item.id_cf}"><i class="fas fa-edit"></i></a>
                            <a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashawpend" data="${item.kode}"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>`;

                    // 3. Proses Agregasi: Menjumlahkan total omset untuk setiap usaha
                    if (businessIncomeData.hasOwnProperty(item.kode_perkiraan)) {
                        businessIncomeData[item.kode_perkiraan].omset += parseFloat(item.omset) || 0;
                        businessIncomeData[item.kode_perkiraan].sektor = item.sektor;
                        businessIncomeData[item.kode_perkiraan].sub_sektor = item.sub_sektor;
                        // Ambil text dari dropdown (bisa dikustomisasi sesuai kebutuhan)
                        businessIncomeData[item.kode_perkiraan].sektorText = item.sektor;
                    }
                }
                $('#show_data_cashawpend').html(html);
            }
        });
    }

    // --- Event Listener untuk PENDAPATAN (DIUPDATE) ---

    // 1. SIMPAN PENDAPATAN BARU
    $('#btn_cashawpend').on('click', function() {
    // Ambil jenis pendapatan sebagai KUNCI untuk alur validasi
    // Ganti '#kode_perkiraan_aw' jika ID untuk dropdown ini berbeda
    let jenisPendapatan = $('#kode_perkiraan').val(); 
    
    let omsetValue = $('#omset').val();

    // 1. Validasi yang berlaku untuk semua kondisi
    if (!jenisPendapatan) {
        alert('Pilih jenis pendapatan terlebih dahulu.');
        return;
    }
    
    if (!omsetValue || omsetValue <= 0) {
        alert('Kolom Omset harus diisi dengan angka lebih dari nol.');
        return;
    }

    // 2. --- VALIDASI KONDISIONAL ---
    // Asumsi '4.1.4' adalah kode untuk Pendapatan Lain / Gaji
    if (jenisPendapatan === '4.1.4') {
        // Jika Pendapatan Lain / Gaji, validasi dropdown 'Asal Pendapatan'
        // Ganti '#asal_pendapatan' jika ID-nya berbeda
        let asalPendapatan = $('#asal_pendapatan').val();
        if (!asalPendapatan) {
            alert('Pilih Asal Pendapatan terlebih dahulu.');
            return;
        }
    } else {
        // Jika Pendapatan Usaha, validasi 'Sektor' dan 'Sub Sektor'
        let sektorUtama = $('#sektor_utama').val();
        let subSektor = $('#sub_sektor_usaha').val();

        if (!sektorUtama) {
            alert('Pilih sektor usaha utama terlebih dahulu.');
            return;
        }
        
        if (!subSektor) {
            alert('Pilih sub sektor usaha terlebih dahulu.');
            return;
        }
    }

    // 3. Jika semua validasi yang relevan lolos, siapkan data dan kirim via AJAX
    let formData = $('#cashflowawpend').serialize();
    formData += '&saldo=' + omsetValue; // Tetap tambahkan saldo dari omset

    $.ajax({
        url: base_url + 'cashflow/seleksi_cashawpend',
        type: "POST",
        data: formData,
        success: function(data) {
            $('#cashflowawpend')[0].reset();
            $('#margin_info_container').hide();
            $('#sub_sektor_usaha').html('<option value="">Pilih Sub Sektor</option>');
            // Reset juga dropdown lain jika perlu
            $('#asal_pendapatan_container').hide(); // Sembunyikan kontainer asal pendapatan
            tampil_data_cashawpend();
            // alert('Data berhasil disimpan!');
        },
        error: function() {
            alert('Terjadi kesalahan saat menyimpan data.');
        }
    });
});

	// 2. AMBIL DATA UNTUK EDIT PENDAPATAN
	
    // Tambahkan event listener untuk mengisi nama_perkiraan saat dropdown berubah
// Event listener untuk dropdown "Pendapatan dari" 
$('#koper_awpend_edit').on('change', function() {
    
    // --- Bagian 1: Logika Anda yang sudah ada (selalu dijalankan) ---
    // Mengambil teks dari opsi yang dipilih, contoh: "Pendapatan Lain / Gaji"
    var namaPerkiraan = $(this).find('option:selected').text();
    // Memasukkan teks tersebut ke dalam hidden input
    $('#nama_perkiraan_edit').val(namaPerkiraan);


    // --- Bagian 2: Logika baru untuk hide/show form (dijalankan setelahnya) ---
    // Mengambil nilai dari opsi yang dipilih, contoh: "4.1.4"
    let jenisPendapatan = $(this).val();

    // Cek nilainya untuk menentukan form mana yang ditampilkan
    if (jenisPendapatan === '4.1.4') {
        // Jika "Gaji", sembunyikan form Sektor dan tampilkan form "Asal Pendapatan"
        $('#sector_fields_edit').hide();
        $('#asal_pendapatan_container_edit').show();
        
        // Panggil AJAX untuk memuat opsi "Asal Pendapatan"
        loadAsalPendapatan('#asal_pendapatan_edit');

    } else {
        // Jika "Usaha", tampilkan form Sektor dan sembunyikan form "Asal Pendapatan"
        $('#sector_fields_edit').show();
        $('#asal_pendapatan_container_edit').hide();
    }
});

// Event listener untuk dropdown "Digunakan Untuk"
$('#koper_awpend2_edit').on('change', function() {
    var namaPerkiraan2 = $(this).find('option:selected').text();
    $('#naper_awpend2_edit').val(namaPerkiraan2);
    $('#nama_perkiraan2_edit').val(namaPerkiraan2); // Pastikan kedua field terisi
});
    $('#show_data_cashawpend').on('click', '.item_edit_cashawpend', function() {
        let id = $(this).attr('data');
        
        $.ajax({
            type: "GET",
            url: base_url + 'cashflow/get_cashawpend', // URL untuk mengambil 1 data by ID
            dataType: "JSON",
            data: { id: id },
            success: function(data) {
                if (!data) {
                    alert('Data tidak ditemukan!');
                    return;
                }

                // Isi semua field umum
                $('#id_cf_edit').val(data.id_cf);
                $('#id_lb_edit').val(data.id_lb);
                $('#kode_edit').val(data.kode);
                $('#koper_awpend2_edit').val(data.kode_perkiraan2);
                $('#keterangan_edit').val(data.keterangan);
                $('#margin_edit').val(data.saldo);
                
                // Set dan trigger change agar hidden field nama_perkiraan terisi
                $('#koper_awpend_edit').val(data.kode_perkiraan).trigger('change');
                $('#koper_awpend2_edit').trigger('change');

                // LOGIKA KONDISIONAL UNTUK MENAMPILKAN UI YANG BENAR
                if (data.kode_perkiraan === '4.1.4') {
                    // --- KASUS PENDAPATAN GAJI ---
                    $('#sector_fields_edit').hide();
                    $('#asal_pendapatan_container_edit').show();
                    
                    // Muat opsi Asal Pendapatan, lalu pilih yang sesuai
                    loadAsalPendapatan('#asal_pendapatan_edit').then(() => {
                        $('#asal_pendapatan_edit').val(data.sub_sektor);
                    });
                } else {
                    // --- KASUS PENDAPATAN USAHA ---
                    $('#sector_fields_edit').show();
                    $('#asal_pendapatan_container_edit').hide();
                    
                    // Muat Sektor, lalu pilih yang sesuai
                    loadSektor('#sektor_edit').then(() => {
                        $('#sektor_edit').val(data.sektor);
                        
                        // Setelah sektor terpilih, muat Sub Sektor, lalu pilih yang sesuai
                        loadSubSektor(data.sektor, '#sub_sektor_edit').then(() => {
                            $('#sub_sektor_edit').val(data.sub_sektor);
                        });
                    });
                }

                $('#editcashawpend').modal('show');
            }
        });
    });

    // ===================================================================
    // BAGIAN 2: EVENT HANDLER DINAMIS DI DALAM MODAL
    // ===================================================================
    // Saat dropdown "Pendapatan dari" diubah di dalam modal
    $('#koper_awpend_edit').on('change', function() {
        let pendapatan = $(this).val();
        $('#nama_perkiraan_edit').val($(this).find('option:selected').text());

        if (pendapatan === '4.1.4') {
            $('#sector_fields_edit').hide();
            $('#asal_pendapatan_container_edit').show();
            loadAsalPendapatan('#asal_pendapatan_edit'); // Muat opsi saat user mengganti
        } else {
            $('#sector_fields_edit').show();
            $('#asal_pendapatan_container_edit').hide();
            loadSektor('#sektor_edit'); // Muat opsi saat user mengganti
        }
    });

    // Event saat dropdown "Digunakan Untuk" berubah
    $('#koper_awpend2_edit').on('change', function() {
        $('#nama_perkiraan2_edit').val($(this).find('option:selected').text());
    });

    // Event saat Sektor Utama di modal edit berubah
    $('#sektor_edit').on('change', function() {
        let sektorId = $(this).val();
        if (sektorId) {
            loadSubSektor(sektorId, '#sub_sektor_edit');
        } else {
            $('#sub_sektor_edit').html('<option value="">Pilih Sub Sektor</option>');
        }
    });


    // ===================================================================
    // BAGIAN 3: MENYIMPAN PERUBAHAN (VALIDASI & SUBMIT)
    // ===================================================================
    $('#btn_edit_cashawpend').on('click', function() {
        let jenisPendapatan = $('#koper_awpend_edit').val();
        
        // VALIDASI KONDISIONAL
        if (jenisPendapatan === '4.1.4') {
            if (!$('#asal_pendapatan_edit').val()) {
                alert('Pilih Asal Pendapatan terlebih dahulu.');
                return;
            }
        } else {
            if (!$('#sektor_edit').val()) {
                alert('Pilih sektor usaha utama terlebih dahulu.');
                return;
            }
            if (!$('#sub_sektor_edit').val()) {
                alert('Pilih sub sektor usaha terlebih dahulu.');
                return;
            }
        }
        
        // Kirim data jika validasi lolos
        $.ajax({
            type: "POST",
            url: base_url + 'cashflow/update_cashawpend', // Pastikan URL ini benar
            dataType: "JSON",
            data: $('#form_edit_cashawpend').serialize(),
            success: function(response) {
                $('#editcashawpend').modal('hide');
                tampil_data_cashawpend();
                // alert('Data berhasil diupdate!');
            },
            error: function() {
                alert('Terjadi kesalahan saat mengupdate data.');
            }
        });
    });


    // ===================================================================
    // BAGIAN 4: FUNGSI-FUNGSI BANTU (HELPER FUNCTIONS)
    // Anda mungkin sudah punya fungsi ini, sesuaikan jika perlu
    // ===================================================================
    function loadSektor(targetElementId) {
        return $.ajax({ url: base_url + 'path/to/get_all_sektor', dataType: 'json' })
            .done(function(data) {
                let options = '<option value="">Pilih Sektor</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sektor}</option>`;
                });
                $(targetElementId).html(options);
            });
    }

    function loadSubSektor(sektorId, targetElementId) {
        return $.ajax({ url: base_url + 'cashflow/get_sub_sektor', type: 'POST', data: { sektor_id: sektorId }, dataType: 'json' })
            .done(function(data) {
                let options = '<option value="">Pilih Sub Sektor</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
                });
                $(targetElementId).html(options);
            });
    }
    
    // Kita buat fungsi ini fleksibel seperti saran sebelumnya
    function loadAsalPendapatan(targetElementId) {
        // ID 12 adalah untuk sektor "Gaji & Pendapatan Lain"
        return loadSubSektor(12, targetElementId); 
    }


    // 4. TAMPILKAN MODAL KONFIRMASI HAPUS PENDAPATAN
    $('#show_data_cashawpend').on('click', '.item_hapus_cashawpend', function() {
        let id = $(this).attr('data');
        $('#deletecashawpend').modal('show');
        $('[name="kode_cashawpend"]').val(id);
    });

    // 5. HAPUS PENDAPATAN
    $('#btn_hapus_cashawpend').on('click', function() {
        let kode = $('#textkode_cashawpend').val();
        $.ajax({
            type: "POST",
            url: base_url + 'cashflow/delete_cashawpend',
            dataType: "JSON",
            data: { kode: kode, id_lb: id_lb },
            success: function(data) {
                $('#deletecashawpend').modal('hide');
                tampil_data_cashawpend();
                // alert('Data berhasil dihapus!');
            },
            error: function() {
                alert('Terjadi kesalahan saat menghapus data.');
            }
        });
    });



    // Fungsi utama untuk menampilkan data pengeluaran awal di tabel
function tampil_data_cashawpeng() {
    $.ajax({
        type: 'POST',
        url: base_url + 'cashflow/data_cashawpeng', // Endpoint data "sebelum"
        dataType: 'json',
        data: { id_lb: id_lb }, // Variabel global untuk "sebelum"
        success: function(data) {
            let html = '';
            for (var i = 0; i < data.length; i++) {
                let item = data[i];
                html += `<tr>
                    <td>${item.keterangan}</td>
                    <td>${new Intl.NumberFormat('id-ID').format(item.saldo)}</td>
                    <td>${item.jenis}</td>
                    <td style="text-align:right;">
                        <a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashawpeng" data="${item.id_cf}"><i class="fas fa-edit"></i></a>
                        <a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashawpeng" data="${item.kode}"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>`;
            }
            $('#show_data_cashawpeng').html(html); // Target tbody "sebelum"
        }
    });
}

// SIMPAN PENGELUARAN BARU "SEBELUM"
$('#btn_cashawpeng').on('click', function() {
    $.ajax({
        url: base_url + "cashflow/seleksi_cashawpeng",
        type: "POST",
        data: $('#cashflowawpeng').serialize(),
        success: function(data) {
            $('#cashflowawpeng')[0].reset();
            tampil_data_cashawpeng(); // Refresh tabel "sebelum"
        }
    });
});

// Mengisi NAMA PERKIRAAN 1 (Menggunakan uang dari) di MODAL EDIT "SEBELUM"
$('#koper_awpeng').on('change', function() {
    var namaPerkiraan = $(this).find('option:selected').text();
    $('#naper_awpeng').val(namaPerkiraan);
});

// Mengisi NAMA PERKIRAAN 2 (Digunakan Untuk) di MODAL EDIT "SEBELUM"
$('#koper_awpeng2').on('change', function() {
    var namaPerkiraan2 = $(this).find('option:selected').text();
    $('#naper_awpeng2').val(namaPerkiraan2);
});

// AMBIL DATA UNTUK EDIT PENGELUARAN "SEBELUM"
$('#show_data_cashawpeng').on('click', '.item_edit_cashawpeng', function() {
    var id = $(this).attr('data');
    $.ajax({
        type: "GET",
        url: base_url + 'cashflow/get_cashawpeng',
        dataType: "JSON",
        data: { id: id },
        success: function(data) {
            $('#editcashawpeng').modal('show');
            
            // Isi field di modal edit "sebelum"
            $('[name="id_cf_awpeng"]').val(data.id_cf);
            $('[name="id_lb"]').val(data.id_lb);
            // Di bagian success AJAX, ubah menjadi:
$('[name="kode"]').val(data.kode);           // bukan kode_awpeng
$('[name="jenis"]').val('pengeluaran');      // bukan jenis_awpeng  
$('[name="keterangan"]').val(data.keterangan); // bukan keterangan_awpeng
$('[name="saldo"]').val(data.saldo);         // bukan saldo_awpeng
            
            // Pilih dropdown dan panggil 'change' agar input hidden juga terisi
            $('#koper_awpeng').val(data.kode_perkiraan).trigger('change');
            $('#koper_awpeng2').val(data.kode_perkiraan2).trigger('change');
        }
    });
});

// SIMPAN PERUBAHAN (UPDATE) PENGELUARAN "SEBELUM"
$('#btn_edit_cashawpeng').on('click', function() {
    $.ajax({
        type: "POST",
        url: base_url + 'cashflow/update_cashawpeng',
        data: $('#form_cashflowawpeng').serialize(),
        success: function(data) {
            $('#editcashawpeng').modal('hide');

            tampil_data_cashawpeng(); // Refresh tabel "sebelum"
        }
    });
});
    
    // 6. TAMPILKAN MODAL KONFIRMASI HAPUS PENGELUARAN
    $('#show_data_cashawpeng').on('click', '.item_hapus_cashawpeng', function() {
        let id = $(this).attr('data');
        $('#deletecashawpeng').modal('show');
        $('[name="kode_cashawpeng"]').val(id);
    });

    // 7. HAPUS PENGELUARAN
    $('#btn_hapus_cashawpeng').on('click', function() {
        let kode = $('#textkode_cashawpeng').val();
        $.ajax({
            type: "POST",
            url: base_url + 'cashflow/delete_cashawpeng',
            dataType: "JSON",
            data: { kode: kode, id_lb: id_lb },
            success: function(data) {
                $('#deletecashawpeng').modal('hide');
                tampil_data_cashawpeng(); // Refresh data & akumulasi
            }
        });
    });
// --- Event Listener untuk Tombol Cek Range SEBELUM ---
$('#btn_cek_range_sebelum').on('click', function() {
    // Menargetkan konten & modal BARU -> id="hasilCekRangeSebelum" & id="modalCekRangeSebelum"
    $('#hasilCekRangeSebelum').html('<p>Memuat data...</p>');
    $('#modalCekRangeSebelum').modal('show');
    
    // Memanggil endpoint AJAX yang benar untuk data SEBELUM
    $.ajax({
        url: `<?php echo base_url('cashflow/cek_validasi_laporan_sebelum_ajax/' . $id_lb); ?>`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let resultHtml = '<div class="table-responsive"><table class="table table-bordered" style="font-size: 0.9rem;">';
            resultHtml += `<thead><tr class="text-center">
                            <th>Usaha</th>
                            <th>Pendapatan</th>
                            <th>Pengeluaran</th>
                            <th>Range Pengeluaran Wajar</th>
                            <th>Range Margin Keuntungan</th>
                            <th>Status</th>
                           </tr></thead><tbody>`;

            response.forEach(function(usaha) {
                // Format angka
                let omset = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.total_omset);
                let pengeluaran = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.total_pengeluaran);
                let range = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.range_min) + ' - ' + 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.range_max);
                let persen = usaha.persen_range;
                
                // Beri warna pada status
                let statusClass = usaha.status === 'Aman' ? 'text-success' : 'text-danger font-weight-bold';
                
                resultHtml += `<tr>
                                <td>${usaha.nama_usaha}</td>
                                <td class="text-right">${omset}</td>
                                <td class="text-right">${pengeluaran}</td>
                                <td class="text-right">${range}</td>
                                <td class="text-center">${persen}</td>
                                <td class="text-center"><span class="${statusClass}">${usaha.status}</span></td>
                               </tr>`;
            });

            resultHtml += '</tbody></table></div>';
            
            // Menampilkan hasil di konten modal BARU
            $('#hasilCekRangeSebelum').html(resultHtml);
        },
        error: function() {
            // Menampilkan error di konten modal BARU
            $('#hasilCekRangeSebelum').html('<p class="text-danger">Gagal memuat data.</p>');
        }
    });
});
    // ====================================================================== //
    // INISIALISASI AWAL
    // ====================================================================== //
    
    // Memanggil kedua fungsi tampil data saat halaman pertama kali dimuat
    tampil_data_cashawpend();
    tampil_data_cashawpeng();

});
// pengeluaran end
				
		// yang perlu diganti start
		$(document).ready(function() {

    // ====================================================================== //
    // BAGIAN 0: KONFIGURASI DAN VARIABEL GLOBAL UNTUK "CASHFLOW SETELAH"
    // ====================================================================== //

    let businessIncomeData_c = {};
    let businessExpenseData_c = {}; 
    
    // Margin ranges lama - tetap dipertahankan untuk backward compatibility
    const marginRanges_c = {
        '2.1': { min: 0.10, max: 0.20 }, '2.2': { min: 0.05, max: 0.15 },
        '2.3': { min: 0.20, max: 0.40 }, '2.4': { min: 0.15, max: 0.30 },
        '2.5': { min: 0.15, max: 0.30 }, '2.6': { min: 0.15, max: 0.35 },
        '2.7': { min: 0.20, max: 0.40 }, '2.8': { min: 0.15, max: 0.30 },
        '2.9': { min: 0.25, max: 0.50 }, '2.10': { min: 0.30, max: 0.60 },
        '2.11': { min: 0.30, max: 0.50 }, '2.12': { min: 0.25, max: 0.50 },
        '2.13': { min: 0.20, max: 0.40 }, '2.14': { min: 0.15, max: 0.25 },
        '2.15': { min: 0.08, max: 0.18 }, '2.16': { min: 0.10, max: 0.20 },
        '2.17': { min: 0.10, max: 0.50 }, '2.18': { min: 0.80, max: 1 }
    };
    
    const id_lb_c = <?php echo $id_lb; ?>;
    const base_url_c = "<?php echo base_url(); ?>";

    // ====================================================================== //
    // BAGIAN 1: FUNGSI UNTUK SEKTOR & SUB SEKTOR (BARU)
    // ====================================================================== //

    // Load data sektor utama saat halaman dimuat
    function loadSektorUtama_c() {
        $.ajax({
            type: 'GET',
            url: base_url_c + 'cashflow/get_sektor_usaha',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">Pilih Sektor Utama</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sektor}</option>`;
                });
                $('#sektor_utama_cp').html(options);
                $('#sektor_edit_cp').html(options); // Untuk form edit
            },
            error: function() {
                console.log('Error loading sektor utama');
            }
        });
    }

    // Event listener untuk dropdown sektor utama (form tambah)
    $('#sektor_utama_cp').on('change', function() {
        let sektor_id = $(this).val();
        $('#margin_info_container_cp').hide();
        
        if (sektor_id) {
            loadSubSektor_c(sektor_id, '#sub_sektor_usaha_cp');
        } else {
            $('#sub_sektor_usaha_cp').html('<option value="">Pilih Sub Sektor</option>');
        }
    });

    // Fungsi untuk load sub sektor
    function loadSubSektor_c(sektor_id, target_selector) {
        $.ajax({
            type: 'POST',
            url: base_url_c + 'cashflow/get_sub_sektor',
            dataType: 'json',
            data: { sektor_id: sektor_id },
            success: function(data) {
                let options = '<option value="">Pilih Sub Sektor</option>';
                $.each(data, function(index, item) {
                    options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
                });
                $(target_selector).html(options);
            },
            error: function() {
                console.log('Error loading sub sektor');
            }
        });
    }

    // Event listener untuk dropdown sub sektor
    $('#sub_sektor_usaha_cp').on('change', function() {
        let sub_sektor_id = $(this).val();
        
        if (sub_sektor_id) {
            loadMarginInfo_c(sub_sektor_id);
        } else {
            $('#margin_info_container_cp').hide();
        }
    });

    // Fungsi untuk load informasi margin range
    function loadMarginInfo_c(sub_sektor_id) {
        $.ajax({
            type: 'POST',
            url: base_url_c + 'cashflow/get_margin_range',
            dataType: 'json',
            data: { sub_sektor_id: sub_sektor_id },
            success: function(data) {
                if (data) {
                    // Simpan data ke hidden fields
                    $('#margin_min_cp').val(data.margin_min);
                    $('#margin_max_cp').val(data.margin_max);
                    
                    // Tampilkan informasi margin
                    let marginInfo = `
                        <div><strong>Margin:</strong> ${(data.margin_min * 100)}% - ${(data.margin_max * 100)}%</div>
                        <div><strong>Range Omzet:</strong> ${data.range_omzet || 'Tidak ditentukan'}</div>
                        <div><strong>Tingkat Risiko:</strong> <span class="badge bg-${getRiskBadgeClass_c(data.risiko)}">${data.risiko}</span></div>
                    `;
                    $('#margin_info_content_cp').html(marginInfo);
                    $('#margin_info_container_cp').show();
                }
            },
            error: function() {
                console.log('Error loading margin info');
                $('#margin_info_container_cp').hide();
            }
        });
    }

	$('#kode_perkiraan_cp').on('change', function() {
    let pendapatan = $(this).val();
    
    if (pendapatan === '4.1.4') {
        // Hide sektor containers
        $('#sektor_utama_cp').parent().hide();
        $('#sub_sektor_usaha_cp').parent().hide();
        
        // Show asal pendapatan
        $('#asal_pendapatan_container_cp').show();
        
        // Load sub sektor untuk sektor "Gaji & Pendapatan Lain" (ID 10)
        loadAsalPendapatan_cp();
        
    } else {
        // Show sektor containers
        $('#sektor_utama_cp').parent().show();
        $('#sub_sektor_usaha_cp').parent().show();
        
        // Hide asal pendapatan
        $('#asal_pendapatan_container_cp').hide();
    }
});

function loadAsalPendapatan_cp() {
    $.ajax({
        type: 'POST',
        url: base_url_c + 'cashflow/get_sub_sektor',
        data: { sektor_id: 12 }, // ID sektor "Gaji & Pendapatan Lain"
        dataType: 'json',
        success: function(data) {
            let options = '<option value="">Pilih Asal Pendapatan</option>';
            $.each(data, function(index, item) {
                options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
            });
            $('#asal_pendapatan_cp').html(options);
        }
    });
}

    // Helper function untuk badge class
    function getRiskBadgeClass_c(risiko) {
        switch(risiko) {
            case 'Rendah': return 'success';
            case 'Sedang': return 'warning';
            case 'Tinggi': return 'danger';
            default: return 'secondary';
        }
    }

    // Deteksi format sektor lama
    function isOldSektorFormat_c(sektor) {
        return sektor && sektor.toString().includes('.');
    }

    // ====================================================================== //
    // BAGIAN 2: FUNGSI DAN EVENT UNTUK PENDAPATAN "SETELAH" (DIUPDATE)
    // ====================================================================== //

    // FUNGSI MENAMPILKAN DATA (DIUPDATE UNTUK HYBRID)
    function tampil_data_cashsetpend() {
        $.ajax({
            type: 'POST',
            url: base_url_c + 'cashflow/data_cashsetpend',
            dataType: 'json',
            data: { id_lb: id_lb_c },
            success: function(data) {
                let html = '';
                businessIncomeData_c = {
                    '4.1.1': { saldo: 0, sektor: '', sub_sektor: '', sektorText: '' },
                    '4.1.2': { saldo: 0, sektor: '', sub_sektor: '', sektorText: '' },
                    '4.1.3': { saldo: 0, sektor: '', sub_sektor: '', sektorText: '' }
                };
                
                for (let i = 0; i < data.length; i++) {
                    let item = data[i];
                    html += `<tr>
                        <td>${item.keterangan}</td>
                        <td>${new Intl.NumberFormat('id-ID').format(item.saldo)}</td>
                        <td>${item.jenis}</td>
                        <td style="text-align:right;">
                            <a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashsetpend" data="${item.id_cf}"><i class="fas fa-edit"></i></a>
                            <a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashsetpend" data="${item.kode}"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>`;
                    
                    if (businessIncomeData_c.hasOwnProperty(item.kode_perkiraan)) {
                        businessIncomeData_c[item.kode_perkiraan].saldo += parseFloat(item.saldo) || 0;
                        businessIncomeData_c[item.kode_perkiraan].sektor = item.sektor;
                        businessIncomeData_c[item.kode_perkiraan].sub_sektor = item.sub_sektor;
                        
                        // Display sektor info berdasarkan format
                        if (isOldSektorFormat_c(item.sektor)) {
                            // Data lama
                            let marginData = marginRanges_c[item.sektor];
                            businessIncomeData_c[item.kode_perkiraan].sektorText = `${item.sektor} (${marginData ? marginData.min*100 + '%-' + marginData.max*100 + '%' : 'Unknown'})`;
                        } else {
                            // Data baru
                            businessIncomeData_c[item.kode_perkiraan].sektorText = `Sektor ID: ${item.sektor}, Sub: ${item.sub_sektor}`;
                        }
                    }
                }
                $('#show_data_cashsetpend').html(html);
            }
        });
    }

    // SIMPAN DATA BARU (DIUPDATE DENGAN VALIDASI)
    $('#btn_cashsetpend').off('click').on('click', function() {
    // Ambil nilai dari dropdown pendapatan untuk menentukan alur validasi
    let jenisPendapatan = $('#kode_perkiraan_cp').val();
    let saldoValue = $('#saldo_cp').val();

    // 1. Validasi utama yang berlaku untuk semua kondisi
    if (!jenisPendapatan) {
        alert('Pilih sumber pendapatan terlebih dahulu.');
        return;
    }

    if (!saldoValue || saldoValue <= 0) {
        alert('Kolom Jumlah Pendapatan harus diisi dan lebih dari 0.');
        return;
    }

    // 2. Validasi kondisional berdasarkan jenis pendapatan
    if (jenisPendapatan === '4.1.4') {
        // --- JIKA PENDAPATAN LAIN / GAJI (4.1.4) ---
        let asalPendapatan = $('#asal_pendapatan_cp').val();
        
        // Validasi dropdown asal pendapatan
        if (!asalPendapatan) {
            alert('Pilih Asal Pendapatan terlebih dahulu.');
            return;
        }
    } else {
        // --- JIKA PENDAPATAN USAHA (selain 4.1.4) ---
        let sektorUtama = $('#sektor_utama_cp').val();
        let subSektor = $('#sub_sektor_usaha_cp').val();

        // Lakukan validasi sektor seperti kode Anda sebelumnya
        if (!sektorUtama) {
            alert('Pilih sektor usaha utama terlebih dahulu.');
            return;
        }
        
        if (!subSektor) {
            alert('Pilih sub sektor usaha terlebih dahulu.');
            return;
        }
    }

    // 3. Jika semua validasi yang relevan lolos, jalankan AJAX
    // Kode ini tidak perlu diubah, karena .serialize() akan mengambil data dari input yang ada
    $.ajax({
        url: base_url_c + "cashflow/seleksi_cashsetpend",
        type: "POST",
        data: $('#cashflowsetpend').serialize(),
        success: function(data) {
            $('#cashflowsetpend')[0].reset();
            $('#margin_info_container_cp').hide();
            $('#sub_sektor_usaha_cp').html('<option value="">Pilih Sub Sektor</option>');
            // Reset juga dropdown asal pendapatan untuk kebersihan
            $('#asal_pendapatan_cp').html('<option value="">Pilih Asal Pendapatan</option>'); 
            $('#asal_pendapatan_container_cp').hide();
            
            tampil_data_cashsetpend();
            // alert('Data berhasil disimpan!');
        },
        error: function() {
            alert('Terjadi kesalahan saat menyimpan data.');
        }
    });
});


/*
====================================================================
EVENT HANDLER UNTUK DROPDOWN DI MODAL EDIT (MENIRU FORM TAMBAH)
====================================================================
*/

// 1. Event saat Sektor Utama di form EDIT berubah
//    Fungsinya untuk memuat daftar Sub Sektor.
$('#sektor_edit_cp').on('change', function() {
    let sektor_id = $(this).val();
    
    // Targetkan ke dropdown sub sektor di form EDIT
    let subSektorDropdown = $('#sub_sektor_edit_cp'); 
    
    if (sektor_id) {
        // Panggil fungsi yang sudah ada untuk memuat data
        loadSubSektor_c(sektor_id, subSektorDropdown);
    } else {
        subSektorDropdown.html('<option value="">Pilih Sub Sektor</option>');
    }
});


// 2. Event saat Sub Sektor di form EDIT berubah
//    Fungsinya untuk memuat Info Margin.
$('#sub_sektor_edit_cp').on('change', function() {
    let sub_sektor_id = $(this).val();
    
    // Targetkan ke container info margin di form EDIT
    let marginInfoContainer = $('#margin_info_container_edit_cp');
    let marginInfoContent = $('#margin_info_content_edit_cp');

    if (sub_sektor_id) {
        // Panggil fungsi yang sudah ada untuk memuat data margin
        // Perlu sedikit modifikasi di fungsi loadMarginInfo_c jika ID-nya berbeda
        // Atau kita bisa panggil AJAX langsung di sini
        $.ajax({
            type: 'POST',
            url: base_url_c + 'cashflow/get_margin_range',
            dataType: 'json',
            data: { sub_sektor_id: sub_sektor_id },
            success: function(data) {
                if (data) {
                    let marginInfo = `
                        <div><strong>Margin:</strong> ${(data.margin_min * 100)}% - ${(data.margin_max * 100)}%</div>
                        <div><strong>Range Omzet:</strong> ${data.range_omzet || 'Tidak ditentukan'}</div>
                        <div><strong>Tingkat Risiko:</strong> <span class="badge bg-${getRiskBadgeClass_c(data.risiko)}">${data.risiko}</span></div>
                    `;
                    marginInfoContent.html(marginInfo);
                    marginInfoContainer.show();
                }
            },
            error: function() {
                console.log('Error loading margin info for edit form');
                marginInfoContainer.hide();
            }
        });

    } else {
        marginInfoContainer.hide();
    }
});


	/*
====================================================================
EVENT HANDLER UNTUK MENGISI NAMA PERKIRAAN DI MODAL EDIT
====================================================================
*/

// 1. Event saat dropdown 'Pendapatan dari' di form EDIT berubah
$('#kode_perkiraan_edit_cp').on('change', function() {
    // Ambil teks dari option yang dipilih (contoh: "Pendapatan Usaha 1")
    var namaPerkiraan = $(this).find('option:selected').text();
    // Masukkan teks tersebut ke input hidden
    $('#nama_perkiraan_edit_cp').val(namaPerkiraan);
});

// 2. Event saat dropdown 'Digunakan Untuk' di form EDIT berubah
$('#kode_perkiraan2_edit_cp').on('change', function() {
    // Ambil teks dari option yang dipilih (contoh: "Kas")
    var namaPerkiraan2 = $(this).find('option:selected').text();
    // Masukkan teks tersebut ke input hidden
    $('#nama_perkiraan2_edit_cp').val(namaPerkiraan2);
});
    $('#show_data_cashsetpend').on('click', '.item_edit_cashsetpend', function() {
        let id = $(this).attr('data');
        $.ajax({
            type: "GET",
            url: base_url_c + 'cashflow/get_cashsetpend', // URL ambil data by ID
            dataType: "JSON",
            data: { id: id },
            success: function(data) {
                if (!data) { alert('Data tidak ditemukan!'); return; }

                // Isi field umum
                $('#id_cf_edit_cp').val(data.id_cf);
                $('#id_lb_edit_cp').val(data.id_lb);
                $('#kode').val(data.kode);
                $('#keterangan_edit_cp').val(data.keterangan);
                $('#saldo_edit_cp').val(data.saldo);

                // LOGIKA KONDISIONAL UNTUK TAMPILAN FORM
                if (data.kode_perkiraan.trim() === '4.1.4') {
                    // --- KASUS GAJI ---
                    $('#sector_fields_edit_cp').hide();
                    $('#asal_pendapatan_container_edit_cp').show();
                    loadAsalPendapatan('#asal_pendapatan_edit_cp').then(() => {
                        $('#asal_pendapatan_edit_cp').val(data.sub_sektor);
                    });
                } else {
                    // --- KASUS USAHA ---
                    $('#sector_fields_edit_cp').show();
                    $('#asal_pendapatan_container_edit_cp').hide();
                    
                    // Ini logika Anda untuk memaksa upgrade data lama
                    if (isOldSektorFormat_c(data.sektor)) {
                        let infoMsg = `<div class="alert alert-warning"><strong>Data Lama Terdeteksi.</strong><br>Silakan pilih sektor dan sub sektor baru untuk upgrade sistem.</div>`;
                        $('#edit_info_container_cp').html(infoMsg).show();
                        $('#sektor_edit_cp').val('');
                        $('#sub_sektor_edit_cp').html('<option value="">Pilih Sub Sektor</option>');
                    } else {
                        // Untuk data baru, tampilkan seperti biasa
                        $('#edit_info_container_cp').hide();
                        loadSektor('#sektor_edit_cp').then(() => {
                            $('#sektor_edit_cp').val(data.sektor);
                            loadSubSektor_c(data.sektor, '#sub_sektor_edit_cp').then(() => {
                                $('#sub_sektor_edit_cp').val(data.sub_sektor);
                            });
                        });
                    }
                }

                // Set dropdown utama & trigger change di akhir agar semua UI sudah siap
                $('#kode_perkiraan_edit_cp').val(data.kode_perkiraan.trim());
                $('#kode_perkiraan2_edit_cp').val(data.kode_perkiraan2.trim()).trigger('change');
                
                // Panggil change secara manual untuk memastikan nama perkiraan terisi
                $('#kode_perkiraan_edit_cp').trigger('change');

                $('#editcashsetpend').modal('show');
            }
        });
    });

    // ===================================================================
    // BAGIAN 2: EVENT HANDLER DINAMIS DI DALAM MODAL
    // ===================================================================
    $('#kode_perkiraan_edit_cp').on('change', function() {
        let jenisPendapatan = $(this).val();
        $('#nama_perkiraan_edit_cp').val($(this).find('option:selected').text());

        if (jenisPendapatan === '4.1.4') {
            $('#sector_fields_edit_cp').hide();
            $('#asal_pendapatan_container_edit_cp').show();
            loadAsalPendapatan('#asal_pendapatan_edit_cp');
        } else {
            $('#sector_fields_edit_cp').show();
            $('#asal_pendapatan_container_edit_cp').hide();
            // Anda mungkin perlu memuat daftar sektor di sini jika belum ada
            // loadSektor('#sektor_edit_cp'); 
        }
    });

    $('#sektor_edit_cp').on('change', function() {
        let sektorId = $(this).val();
        if (sektorId) {
            loadSubSektor_c(sektorId, '#sub_sektor_edit_cp');
        } else {
            $('#sub_sektor_edit_cp').html('<option value="">Pilih Sub Sektor</option>');
        }
    });
    
    // Event untuk mengisi hidden input nama_perkiraan2
    $('#kode_perkiraan2_edit_cp').on('change', function() {
        $('#nama_perkiraan2_edit_cp').val($(this).find('option:selected').text());
    });

    // ===================================================================
    // BAGIAN 3: MENYIMPAN PERUBAHAN (DENGAN VALIDASI)
    // ===================================================================
    $('#btn_edit_cashsetpend').on('click', function() {
        let jenisPendapatan = $('#kode_perkiraan_edit_cp').val();

        // VALIDASI KONDISIONAL
        if (!jenisPendapatan) { alert('Pilih sumber pendapatan.'); return; }
        if (!$('#saldo_edit_cp').val() || $('#saldo_edit_cp').val() <= 0) { alert('Jumlah pendapatan harus diisi.'); return; }

        if (jenisPendapatan === '4.1.4') {
            if (!$('#asal_pendapatan_edit_cp').val()) { alert('Pilih Asal Pendapatan.'); return; }
        } else {
            if (!$('#sektor_edit_cp').val()) { alert('Pilih sektor usaha utama.'); return; }
            if (!$('#sub_sektor_edit_cp').val()) { alert('Pilih sub sektor usaha.'); return; }
        }

        $.ajax({
            type: "POST",
            url: base_url_c + 'cashflow/update_cashsetpend',
            dataType: "JSON",
            data: $('#form_edit_cashsetpend').serialize(),
            success: function(response) {
                $('#editcashsetpend').modal('hide');
                tampil_data_cashsetpend();
                // alert('Data berhasil diupdate!');
            },
            error: function() { alert('Gagal menyimpan perubahan.'); }
        });
    });
    // ===================================================================
// BAGIAN 4: FUNGSI-FUNGSI BANTUAN (HELPER FUNCTIONS)
// LETAKKAN INI DI LUAR $(document).ready(...)
// ===================================================================

/**
 * 1. FUNGSI UNTUK MEMUAT SEMUA SEKTOR UTAMA
 * Fungsi ini mengambil daftar semua sektor dari database.
 */
function loadSektor(targetElementId) {
    // $.ajax() mengembalikan 'Promise', yang bisa kita gunakan dengan .then()
    return $.ajax({
        // GANTI DENGAN URL YANG BENAR untuk mengambil semua data sektor
        url: base_url_c + 'M_sektor/get_all_sektor', 
        dataType: 'json'
    }).done(function(data) {
        let options = '<option value="">Pilih Sektor</option>';
        $.each(data, function(index, item) {
            // Sesuaikan 'item.id_sektor' dan 'item.nama_sektor' dengan nama kolom di database Anda
            options += `<option value="${item.id_sektor}">${item.nama_sektor}</option>`;
        });
        $(targetElementId).html(options);
    });
}


/**
 * 2. FUNGSI UNTUK MEMUAT SUB SEKTOR BERDASARKAN SEKTOR YANG DIPILIH
 * Fungsi ini sudah Anda gunakan sebelumnya.
 */
function loadSubSektor_c(sektorId, targetElementId) {
    return $.ajax({
        url: base_url_c + 'cashflow/get_sub_sektor',
        type: 'POST',
        data: { sektor_id: sektorId },
        dataType: 'json'
    }).done(function(data) {
        let options = '<option value="">Pilih Sub Sektor</option>';
        $.each(data, function(index, item) {
            // Sesuaikan 'item.id' dan 'item.nama_sub_sektor' dengan nama kolom di database Anda
            options += `<option value="${item.id}">${item.nama_sub_sektor}</option>`;
        });
        $(targetElementId).html(options);
    });
}

/**
 * 3. FUNGSI KHUSUS UNTUK MEMUAT ASAL PENDAPATAN (GAJI)
 * Fungsi ini hanya memanggil loadSubSektor_c dengan ID sektor Gaji (yaitu 12).
 */
function loadAsalPendapatan(targetElementId) {
    return loadSubSektor_c(12, targetElementId); 
}


/**
 * 4. FUNGSI UNTUK MENGECEK FORMAT SEKTOR LAMA
 * Anda perlu menyesuaikan logika di dalamnya jika perlu.
 * Asumsi saat ini: format lama adalah teks (bukan angka/ID).
 */
function isOldSektorFormat_c(sektorValue) {
    // isNaN (is Not a Number) akan bernilai true jika sektorValue adalah teks seperti "Padi", "Tebu", dll.
    // dan akan bernilai false jika berupa angka ID seperti "1", "2", dll.
    return isNaN(parseInt(sektorValue));
}

    // TAMPILKAN MODAL KONFIRMASI HAPUS PENDAPATAN "SETELAH"
    $('#show_data_cashsetpend').on('click', '.item_hapus_cashsetpend', function() {
        var kode = $(this).attr('data');
        $('#deletecashsetpend').modal('show');
        $('#textkode_cashsetpend').val(kode);
    });

    // EKSEKUSI HAPUS PENDAPATAN "SETELAH"
    $('#btn_hapus_cashsetpend').on('click', function() {
        var kode = $('#textkode_cashsetpend').val();
        
        $.ajax({
            type: "POST",
            url: base_url_c + 'cashflow/delete_cashsetpend',
            data: { 
                kode: kode, 
                id_lb: id_lb_c
            },
            success: function(data) {
                $('#deletecashsetpend').modal('hide');
                tampil_data_cashsetpend();
                // alert('Data berhasil dihapus!');
            }
        });
    });

    // ====================================================================== //
    // BAGIAN 3: PENGELUARAN & CEK RANGE (TIDAK DIUBAH - HANYA CEK RANGE)
    // ====================================================================== //

    function tampil_data_cashsetpeng() {
        $.ajax({
            type: 'POST',
            url: base_url_c + 'cashflow/data_cashsetpeng',
            dataType: 'json',
            data: { id_lb: id_lb_c },
            success: function(data) {
                let html = '';
                businessExpenseData_c = { '4.1.1': 0, '4.1.2': 0, '4.1.3': 0 };
                for (var i = 0; i < data.length; i++) {
                    let item = data[i];
                    html += `<tr>
                        <td>${item.keterangan}</td>
                        <td>${new Intl.NumberFormat('id-ID').format(item.saldo)}</td>
                        <td>${item.jenis}</td>
                        <td style="text-align:right;">
                            <a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashsetpeng" data="${item.id_cf}"><i class="fas fa-edit"></i></a>
                            <a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashsetpeng" data="${item.kode}"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>`;
                    if (item.sumber_pendapatan && businessExpenseData_c.hasOwnProperty(item.sumber_pendapatan)) {
                        businessExpenseData_c[item.sumber_pendapatan] += parseFloat(item.saldo) || 0;
                    }
                }
                $('#show_data_cashsetpeng').html(html);
            }
        });
    }
    
    // 1. SIMPAN DATA BARU
    $('#btn_cashsetpeng').on('click', function() {
        if (!$('#saldo_setpeng').val() || $('#saldo_setpeng').val() <= 0) {
            alert('Kolom "Sebesar" harus diisi dengan angka lebih dari nol.');
            return;
        }

        $.ajax({
            url: base_url_c + "cashflow/seleksi_cashsetpeng",
            type: "POST",
            data: $('#cashflowsetpeng').serialize(),
            success: function(data) {
                $('#cashflowsetpeng')[0].reset();
                tampil_data_cashsetpeng();
            }
        });
    });

    // 2. AMBIL DATA UNTUK EDIT
    $('#koper_edit_setpeng').on('change', function() {
        var namaPerkiraan = $(this).find('option:selected').text();
        $('#naper_edit_setpeng').val(namaPerkiraan);
    });

    $('#koper_edit_setpeng2').on('change', function() {
        var namaPerkiraan2 = $(this).find('option:selected').text();
        $('#naper_edit_setpeng2').val(namaPerkiraan2);
    });

    $('#show_data_cashsetpeng').on('click', '.item_edit_cashsetpeng', function() {
        var id = $(this).attr('data');
        $.ajax({
            type: "GET",
            url: base_url_c + 'cashflow/get_cashsetpeng',
            dataType: "JSON",
            data: { id: id },
            success: function(data) {
                $('#editcashsetpeng').modal('show');
                
                $('[name="id_cf_setpeng"]').val(data.id_cf);
                $('[name="kode_setpeng"]').val(data.kode);
                $('[name="id_lb"]').val(data.id_lb);
                $('[name="keterangan_setpeng"]').val(data.keterangan);
                $('[name="saldo_setpeng"]').val(data.saldo);
                
                $('#koper_edit_setpeng').val(data.kode_perkiraan).trigger('change');
                $('#koper_edit_setpeng2').val(data.kode_perkiraan2).trigger('change');
            }
        });
    });

    $('#btn_edit_cashsetpeng').on('click', function() {
        $.ajax({
            type: "POST",
            url: base_url_c + 'cashflow/update_cashsetpeng',
            data: $('#form_edit_cashsetpeng').serialize(),
            success: function(data) {
                $('#editcashsetpeng').modal('hide');
                tampil_data_cashsetpeng();
            }
        });
    });

    // 4. TAMPILKAN MODAL KONFIRMASI HAPUS
    $('#show_data_cashsetpeng').on('click', '.item_hapus_cashsetpeng', function() {
        var kode = $(this).attr('data');
        $('#deletecashsetpeng').modal('show');
        $('#textkode_cashsetpeng').val(kode);
    });

    // 5. EKSEKUSI HAPUS
    $('#btn_hapus_cashsetpeng').on('click', function() {
        var kode = $('#textkode_cashsetpeng').val();
        $.ajax({
            type: "POST",
            url: base_url_c + 'cashflow/delete_cashsetpeng',
            data: { kode: kode, id_lb: id_lb_c },
            success: function(data) {
                $('#deletecashsetpeng').modal('hide');
                tampil_data_cashsetpeng();
            }
        });
    });

    // CEK RANGE PENGELUARAN (DIUPDATE UNTUK HYBRID VALIDATION)
    $('#btn_cek_range').on('click', function() {
        $('#hasilCekRange').html('<p>Memuat data...</p>');
        $('#modalCekRange').modal('show');
        
        var url_validasi = base_url_c + "index.php/cashflow/cek_validasi_laporan_ajax/" + id_lb_c;

        $.ajax({
            url: url_validasi,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                let resultHtml = '<div class="table-responsive"><table class="table table-bordered" style="font-size: 0.9rem;">';
                resultHtml += `<thead><tr class="text-center">
                                <th>Usaha</th>
                                <th>Pendapatan</th>
                                <th>Pengeluaran</th>
                                <th>Range Wajar</th>
                                <th>Range Normal</th>
                                <th>Status</th>
                               </tr></thead><tbody>`;

                response.forEach(function(usaha) {
                    let omset = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.total_omset);
                    let pengeluaran = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.total_pengeluaran);
                    let range = 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.range_min) + ' - ' + 'Rp ' + new Intl.NumberFormat('id-ID').format(usaha.range_max);
                    let persen = usaha.persen_range;
                    let statusClass = usaha.status === 'Aman' ? 'text-success' : 'text-danger font-weight-bold';
                    
                    resultHtml += `<tr>
                                    <td>${usaha.nama_usaha}</td>
                                    <td class="text-right">${omset}</td>
                                    <td class="text-right">${pengeluaran}</td>
                                    <td class="text-right">${range}</td>
                                    <td class="text-center">${persen}</td>
                                    <td class="text-center"><span class="${statusClass}">${usaha.status}</span></td>
                                   </tr>`;
                });

                resultHtml += '</tbody></table></div>';
                
                $('#hasilCekRange').html(resultHtml);
            },
            error: function() {
                $('#hasilCekRange').html('<p class="text-danger">Gagal memuat data. Periksa URL atau fungsi Controller Anda.</p>');
            }
        });
    });
    
    // ====================================================================== //
    // BAGIAN 4: INISIALISASI AWAL
    // ====================================================================== //
    
    // Load data saat halaman pertama kali dimuat
    loadSektorUtama_c();
    tampil_data_cashsetpend();
    tampil_data_cashsetpeng();

});
// yang perlu diganti end
	
		//cashflow setelah hutang
		$(document).ready(function() {
			tampil_data_cashsethut(); //pemanggilan fungsi tampil cashflow setelah.

			$('#dataCashsethut').dataTable();

			//fungsi tampil cashflow setelah hutang
			function tampil_data_cashsethut() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>cashflow/data_cashsethut',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].keterangan + '</td>' +
								'<td>' + new Intl.NumberFormat().format(data[i].saldo) + '</td>' +
								'<td>' + data[i].jenis + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashsethut" data="' + data[i].id_cf + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashsethut" data="' + data[i].kode + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_cashsethut').html(html);
					}

				});
			}

			//simpan cashflow setelah hutang
			$('#btn_cashsethut').on('click', function() {
				var cashflowsethut = $('#cashflowsethut').serialize();
				$.ajax({
						url: "<?php echo base_url(); ?>cashflow/seleksi_cashsethut",
						type: "POST",
						data: cashflowsethut,
						dataType: "JSON",
						success: function(data) {
							console.log(data)
						}
					}),
					document.getElementById("cashflowsethut").reset();
					tampil_data_cashsethut();
			});

			//GET UPDATE cashflow setelah hutang - PERBAIKAN SEDERHANA
$('#show_data_cashsethut').on('click', '.item_edit_cashsethut', function() {
    var id = $(this).attr('data');
    $.ajax({
        type: "GET",
        url: "<?php echo base_url('cashflow/get_cashsethut') ?>",
        dataType: "JSON",
        data: {
            id: id
        },
        success: function(data) {
            console.log('Data yang diterima:', data); // Untuk debugging
            
            // Ambil kode dari data yang diterima untuk mengambil data lengkap
            var kode = data.kode;
            
            // AJAX kedua untuk mengambil data lengkap berdasarkan id_cf
            $.ajax({
                type: "GET",
                url: "<?php echo base_url('cashflow/get_cashsethut_by_kode') ?>",
                dataType: "JSON",
                data: {
                    id_cf: id
                },
                success: function(fullData) {
                    console.log('Data lengkap:', fullData); // Untuk debugging
                    
                    $('#editcashsethut').modal('show');
                    
                    // Set data dasar
                    $('[name="id_cf_sethut"]').val(fullData[0].id_cf);
                    $('[name="id_lb"]').val(fullData[0].id_lb);
                    $('[name="kode_sethut"]').val(fullData[0].kode);
                    $('[name="keterangan_sethut"]').val(fullData[0].keterangan);
                    $('[name="saldo_sethut"]').val(fullData[0].saldo);
                    $('[name="jenis_sethut"]').val(fullData[0].jenis);
                    
                    // Pisahkan data berdasarkan kode_jenis
                    var dataKredit = null;
                    var dataDebit = null;
                    
                    for(var i = 0; i < fullData.length; i++) {
                        if(fullData[i].kode_jenis == 'K') {
                            dataKredit = fullData[i];
                        } else if(fullData[i].kode_jenis == 'D') {
                            dataDebit = fullData[i];
                        }
                    }
                    
                    // Set Akun Asal (dari data Kredit - akun hutang)
                    if(dataKredit) {
                        $('#koper_sethut').val(dataKredit.kode_perkiraan);
                        $('[name="naper_sethut"]').val(dataKredit.nama_perkiraan);
                    }
                    
                    // Set Akun Untuk (dari data Debit - akun tujuan)
                    if(dataDebit) {
                        $('#koper_sethut2').val(dataDebit.kode_perkiraan);
                        $('[name="naper_sethut2"]').val(dataDebit.nama_perkiraan);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error getting full data:', error);
                }
            });
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data');
        }
    });
    return false;
});
			
			//Update cashflow setelah hutang
			$('#btn_edit_cashsethut').on('click', function() {
				var id_cf = $('#id_cf_sethut').val();
				var id_lb = $('#id_lb2').val();
				var kode = $('#kode_sethut').val();
				var koper_sethut = $('#koper_sethut').val();
				var koper_sethut2 = $('#koper_sethut2').val();
				var keterangan = $('#keterangan_sethut').val();
				var naper_sethut = $('#naper_sethut').val();
				var naper_sethut2 = $('#naper_sethut2').val();
				var jenis = $('#jenis_sethut').val();
				var saldo = $('#saldo_sethut').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/update_cashsethut') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_cf: id_cf,
						id_lb: id_lb,
						kode: kode,
						koper_sethut: koper_sethut,
						koper_sethut2: koper_sethut2,
						keterangan: keterangan,
						naper_sethut: naper_sethut,
						naper_sethut2: naper_sethut2,
						jenis: jenis,
						saldo: saldo,
					},
					success: function(data) {
						document.getElementById("cashflowsethut").reset();
						document.getElementById("form_cashflowsethut").reset();
						$('#editcashsethut').modal('hide');
						tampil_data_cashsethut();
					}
				});
				return false;
			});

			//GET HAPUS hutang
			$('#show_data_cashsethut').on('click', '.item_hapus_cashsethut', function() {
				var id = $(this).attr('data');
				$('#deletecashsethut').modal('show');
				$('[name="kode_cashsethut"]').val(id);
			});

			//Hapus hutang
			$('#btn_hapus_cashsethut').on('click', function() {
				var kode = $('#textkode_cashsethut').val();
				var id_lb = $('#id_lb').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/delete_cashsethut') ?>",
					dataType: "JSON",
					data: {
						kode: kode,
						id_lb: id_lb,
					},
					success: function(data) {
						tampil_data_cashsethut();
						$('#deletecashsethut').modal('hide');
					}
				});
				return false;
			});

		});
				
		//cashflow lain pendapatan
		$(document).ready(function() {
			tampil_data_cashpendlain(); //pemanggilan fungsi tampil cashflow lain.

			$('#dataCashpendlain').dataTable();

			//fungsi tampil cashflow lain
			function tampil_data_cashpendlain() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>cashflow/data_cashpendlain',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].keterangan + '</td>' +
								'<td>' + new Intl.NumberFormat().format(data[i].saldo) + '</td>' +
								'<td>' + data[i].jenis + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashpendlain" data="' + data[i].id_cf + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashpendlain" data="' + data[i].kode + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_cashpendlain').html(html);
					}

				});
			}

			//simpan cashflow awal pendapatan
			$('#btn_cashpendlain').on('click', function() {
				var cashflowpendlain = $('#cashflowpendlain').serialize();
				$.ajax({
						url: "<?php echo base_url(); ?>cashflow/seleksi_cashpendlain",
						type: "POST",
						data: cashflowpendlain,
						dataType: "JSON",
						success: function(data) {
							console.log(data)
						}
					}),
					tampil_data_cashpendlain();
					document.getElementById("cashflowpendlain").reset();
			});

			//GET UPDATE cashflow awal pendapatan
			$('#show_data_cashpendlain').on('click', '.item_edit_cashpendlain', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('cashflow/get_cashpendlain') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_cf,id_lb , kode, kode_perkiraan, nama_perkiraan, keterangan, saldo) {
							$('#editcashpendlain').modal('show');
							$('[name="id_cf_pendlain"]').val(data.id_cf);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="kode_pendlain"]').val(data.kode);
							$('[name="koper_pendlain"]').val(data.kode_perkiraan);
							$('[name="naper_pendlain"]').val(data.nama_perkiraan);
							$('[name="keterangan_pendlain"]').val(data.keterangan);
							$('[name="saldo_pendlain"]').val(data.saldo);
						});
					}
				});
				return false;
			});
			
			//Update cashflow awal pendapatan
			$('#btn_edit_cashpendlain').on('click', function() {
				var id_cf = $('#id_cf_pendlain').val();
				var id_lb = $('#id_lb2').val();
				var kode = $('#kode_pendlain').val();
				var koper_pendlain = $('#koper_pendlain').val();
				var koper_pendlain2 = $('#koper_pendlain2').val();
				var keterangan = $('#keterangan_pendlain').val();
				var naper_pendlain = $('#naper_pendlain').val();
				var naper_pendlain2 = $('#naper_pendlain2').val();
				var jenis = $('#jenis_pendlain').val();
				var saldo = $('#saldo_pendlain ').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/update_cashpendlain') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_cf: id_cf,
						id_lb: id_lb,
						kode: kode,
						koper_pendlain: koper_pendlain,
						koper_pendlain2: koper_pendlain2,
						keterangan: keterangan,
						naper_pendlain: naper_pendlain,
						naper_pendlain2: naper_pendlain2,
						jenis: jenis,
						saldo: saldo,
					},
					success: function(data) {
						document.getElementById("cashflowpendlain").reset();
						document.getElementById("form_cashflowpendlain").reset();
						$('#editcashpendlain').modal('hide');
						tampil_data_cashpendlain();
					}
				});
				return false;
			});

			//GET HAPUS pendapatan
			$('#show_data_cashpendlain').on('click', '.item_hapus_cashpendlain', function() {
				var id = $(this).attr('data');
				$('#deletecashpendlain').modal('show');
				$('[name="kode_cashpendlain"]').val(id);
			});

			//Hapus pendapatan
			$('#btn_hapus_cashpendlain').on('click', function() {
				var kode = $('#textkode_cashpendlain').val();
				var id_lb = $('#id_lb').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/delete_cashpendlain') ?>",
					dataType: "JSON",
					data: {
						kode: kode,
						id_lb: id_lb,
					},
					success: function(data) {
						$('#deletecashpendlain').modal('hide');
						tampil_data_cashpendlain();
					}
				});
				return false;
			});

		});
		
		//cashflow lain pengeluaran
		$(document).ready(function() {
			tampil_data_cashpenglain(); //pemanggilan fungsi tampil cashflow setelah.

			$('#dataCashpenglain').dataTable();

			//fungsi tampil cashflow setelah pengeluaran
			function tampil_data_cashpenglain() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>cashflow/data_cashpenglain',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].keterangan + '</td>' +
								'<td>' + new Intl.NumberFormat().format(data[i].saldo) + '</td>' +
								'<td>' + data[i].jenis + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_cashpenglain" data="' + data[i].id_cf + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_cashpenglain" data="' + data[i].kode + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_cashpenglain').html(html);
					}

				});
			}

			//simpan cashflow setelah pengeluaran
			$('#btn_cashpenglain').on('click', function() {
				var cashflowpenglain = $('#cashflowpenglain').serialize();
				$.ajax({
						url: "<?php echo base_url(); ?>cashflow/seleksi_cashpenglain",
						type: "POST",
						data: cashflowpenglain,
						dataType: "JSON",
						success: function(data) {
							console.log(data)
						}
					}),
					document.getElementById("cashflowpenglain").reset();
					tampil_data_cashpenglain();
			});

			//GET UPDATE cashflow setelah pengeluaran
			$('#show_data_cashpenglain').on('click', '.item_edit_cashpenglain', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('cashflow/get_cashpenglain') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_cf,id_lb , kode, kode_perkiraan, nama_perkiraan, keterangan, saldo) {
							$('#editcashpenglain').modal('show');
							$('[name="id_cf_penglain"]').val(data.id_cf);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="kode_penglain"]').val(data.kode);
							$('[name="koper_penglain"]').val(data.kode_perkiraan);
							$('[name="naper_penglain"]').val(data.nama_perkiraan);
							$('[name="keterangan_penglain"]').val(data.keterangan);
							$('[name="saldo_penglain"]').val(data.saldo);
						});
					}
				});
				return false;
			});
			
			//Update cashflow setelah pengeluaran
			$('#btn_edit_cashpenglain').on('click', function() {
				var id_cf = $('#id_cf_penglain').val();
				var id_lb = $('#id_lb2').val();
				var kode = $('#kode_penglain').val();
				var koper_penglain = $('#koper_penglain').val();
				var koper_penglain2 = $('#koper_penglain2').val();
				var keterangan = $('#keterangan_penglain').val();
				var naper_penglain = $('#naper_penglain').val();
				var naper_penglain2 = $('#naper_penglain2').val();
				var jenis = $('#jenis_penglain').val();
				var saldo = $('#saldo_penglain').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/update_cashpenglain') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_cf: id_cf,
						id_lb: id_lb,
						kode: kode,
						koper_penglain: koper_penglain,
						koper_penglain2: koper_penglain2,
						keterangan: keterangan,
						naper_penglain: naper_penglain,
						naper_penglain2: naper_penglain2,
						jenis: jenis,
						saldo: saldo,
					},
					success: function(data) {
						document.getElementById("cashflowpenglain").reset();
						document.getElementById("form_cashflowpenglain").reset();
						$('#editcashpenglain').modal('hide');
						tampil_data_cashpenglain();
					}
				});
				return false;
			});

			//GET HAPUS pengeluaran
			$('#show_data_cashpenglain').on('click', '.item_hapus_cashpenglain', function() {
				var id = $(this).attr('data');
				$('#deletecashpenglain').modal('show');
				$('[name="kode_cashpenglain"]').val(id);
			});

			//Hapus pengeluaran
			$('#btn_hapus_cashpenglain').on('click', function() {
				var kode = $('#textkode_cashpenglain').val();
				var id_lb = $('#id_lb').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('cashflow/delete_cashpenglain') ?>",
					dataType: "JSON",
					data: {
						kode: kode,
						id_lb: id_lb,
					},
					success: function(data) {
						$('#deletecashpenglain').modal('hide');
						tampil_data_cashpenglain();
					}
				});
				return false;
			});

		});

        //condition
        $(document).ready(function() {
			tampil_data_con(); //pemanggilan fungsi tampil condition.

			$('#dataCon').dataTable();

			//fungsi tampil condition
			function tampil_data_con() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>condition/data_con',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].kekuatan + '</td>' +
								'<td>' + data[i].kelemahan + '</td>' +
								'<td>' + data[i].peluang + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_con" data="' + data[i].id_con + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_con" data="' + data[i].id_con + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_con').html(html);
					}

				});
			}
                                    
            $('#close_con').on('click', function() {
                document.getElementById("condition").reset();
            })
            
			//simpan condition
            $('#btn_condition').on('click', function() {
                var condition = $('#condition').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>condition/add",
                        type: "POST",
                        data: condition,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_con();
				    document.getElementById("condition").reset();
            })
            
			//GET UPDATE condition
			$('#show_data_con').on('click', '.item_edit_con', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('condition/get_con') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_con, kekuatan, kelemahan, peluang, ancaman) {
							$('#editcon').modal('show');
							$('[name="id_con"]').val(data.id_con);
							$('[name="kekuatan"]').val(data.kekuatan);
							$('[name="kelemahan"]').val(data.kelemahan);
							$('[name="peluang"]').val(data.peluang);
							$('[name="ancaman"]').val(data.ancaman);
						});
					}
				});
				return false;
			});

			//Update condition
			$('#btn_edit_con').on('click', function() {
				var id_con = $('#id_con2').val();
				var kekuatan = $('#kekuatan2').val();
				var kelemahan = $('#kelemahan2').val();
				var peluang = $('#peluang2').val();
				var ancaman = $('#ancaman2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('condition/update_con') ?>",
					dataType: "JSON",
					data: {
						id_con: id_con,
						kekuatan: kekuatan,
						kelemahan: kelemahan,
						peluang: peluang,
						ancaman: ancaman,
					},
					success: function(data) {
						document.getElementById("condition").reset();
						document.getElementById("form_con").reset();
						$('#editcon').modal('hide');
						tampil_data_con();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_con').on('click', '.item_hapus_con', function() {
				var id = $(this).attr('data');
				$('#deletecon').modal('show');
				$('[name="kode_con"]').val(id);
			});

			//Hapus condition
			$('#btn_hapus_con').on('click', function() {
				var kode = $('#textkode_con').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('condition/delete_con') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletecon').modal('hide');
						tampil_data_con();
					}
				});
				return false;
			});
            
        });

        //collateral tanah
        $(document).ready(function() {
			tampil_data_colta(); //pemanggilan fungsi tampil collateral.

			$('#dataColta').dataTable();

			//fungsi tampil collateral
			function tampil_data_colta() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>collateral/data_colta',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].jenis + '</td>' +
								'<td>' + data[i].nama + '</td>' +
								'<td>' + data[i].no_shm + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_colta" data="' + data[i].id_col2 + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_colta" data="' + data[i].id_col2 + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_colta').html(html);
					}

				});
			}
                                                
            $('#close_collt').on('click', function() {
                document.getElementById("collateralt").reset();
            })

			//simpan collateral
            $('#btn_collateralt').on('click', function() {
                var collateralt = $('#collateralt').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>collateral/add2",
                        type: "POST",
                        data: collateralt,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_colta();
				    document.getElementById("collateralt").reset();
            })
            
			//GET UPDATE collateralll
			$('#show_data_colta').on('click', '.item_edit_colta', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('collateral/get_colta') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_col2, id_lb, jenis, nama, alamat,
							no_shm, lokasi, tgl_ukur, no_ukur, milik, fisik_jaminan, luas_t, luas_b, harga_t,
							harga_b, harga_t2, harga_b2, taksasi, usulan,
							 nm11, nm22, nm33, al11, al22, al33, 
							 hp11, hp22, hp33, keterangan00, keterangan11, keterangan22, 
							 nm_kjjp1, nm_agunan1, nm_npasar1, nm_nliquid1, 
							 nm_kjjp2, nm_agunan2, nm_npasar2, nm_nliquid2, 
							 nm_kjjp3, nm_agunan3, nm_npasar3, nm_nliquid3) {
							$('#editcolta').modal('show');
							$('[name="id_col2"]').val(data.id_col2);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="jenis_collt"]').val(data.jenis);
							$('[name="nama"]').val(data.nama);
							$('[name="alamat"]').val(data.alamat);
							$('[name="no_shm"]').val(data.no_shm);
							$('[name="lokasi"]').val(data.lokasi);
							$('[name="tgl_ukur"]').val(data.tgl_ukur);
							$('[name="no_ukur"]').val(data.no_ukur);
							$('[name="milik"]').val(data.milik);
							$('[name="fisik_jaminan"]').val(data.fisik_jaminan);
							$('[name="luas_t"]').val(data.luas_t);
							$('[name="luas_b"]').val(data.luas_b);
							$('[name="harga_t"]').val(data.harga_t);
							$('[name="harga_b"]').val(data.harga_b);
							$('[name="harga_t2"]').val(data.harga_t2);
							$('[name="harga_b2"]').val(data.harga_b2);
							$('[name="ht"]').val(data.ht);
							$('[name="taksasi"]').val(data.taksasi);
							$('[name="usulan"]').val(data.usulan);
							//verifikasi update
							// Untuk mengisi form pertama (index 0)			
							$('[name="nm11"]').val(data.nm11);
							$('[name="nm22"]').val(data.nm22);
							$('[name="nm33"]').val(data.nm33);
							$('[name="al11"]').val(data.al11);
							$('[name="al22"]').val(data.al22);
							$('[name="al33"]').val(data.al33);
							$('[name="hp11"]').val(data.hp11);
							$('[name="hp22"]').val(data.hp22);
							$('[name="hp33"]').val(data.hp33);
							$('[name="keterangan00"]').val(data.keterangan00);
							$('[name="keterangan11"]').val(data.keterangan11);
							$('[name="keterangan22"]').val(data.keterangan22);
							//Penilaian KJJP JS
							$('[name="nm_kjjp1"]').val(data.nm_kjjp1);
							$('[name="nm_agunan1"]').val(data.nm_agunan1);
							$('[name="nm_npasar1"]').val(data.nm_npasar1);
							$('[name="nm_nliquid1"]').val(data.nm_nliquid1);
							$('[name="nm_kjjp2"]').val(data.nm_kjjp2);
							$('[name="nm_agunan2"]').val(data.nm_agunan2);
							$('[name="nm_npasar2"]').val(data.nm_npasar2);
							$('[name="nm_nliquid2"]').val(data.nm_nliquid2);
							$('[name="nm_kjjp3"]').val(data.nm_kjjp3);
							$('[name="nm_agunan3"]').val(data.nm_agunan3);
							$('[name="nm_npasar3"]').val(data.nm_npasar3);
							$('[name="nm_nliquid3"]').val(data.nm_nliquid3);

						});
					}
				});
				return false;
			});

			//Update collateral
			$('#btn_edit_colta').on('click', function() {
				var id_col2 = $('#id_col22').val();
				var id_lb = $('#id_lb2').val();
				var jenis = $('#jenis_collt').val();
				var nama = $('#nama2').val();
				var alamat = $('#alamat2').val();
				var no_shm = $('#no_shm2').val();
				var lokasi = $('#lokasi2').val();
				var tgl_ukur = $('#tgl_ukur2').val();
				var no_ukur = $('#no_ukur2').val();
				var milik = $('#milik2').val();
				var fisik_jaminan = $('#fisik_jaminan2').val();
				var luas_t = $('#luas_t2').val();
				var luas_b = $('#luas_b2').val();
				var harga_t = $('#harga_t-2').val();
				var harga_b = $('#harga_b-2').val();
				var harga_t2 = $('#harga_tdua').val();
				var harga_b2 = $('#harga_bdua').val();
				var ht = $('#ht2').val();
				var taksasi = $('#taksasi2').val();
				var usulan = $('#usulan2').val();
				//verifikasi edit 
				var nm11 = $('#nm011').val();
				var nm22 = $('#nm022').val();
				var nm33 = $('#nm033').val();
				var al11 = $('#al011').val();
				var al22 = $('#al022').val();
				var al33 = $('#al033').val();
				var hp11 = $('#hp011').val();
				var hp22 = $('#hp022').val();
				var hp33 = $('#hp033').val();
				var keterangan00 = $('#keterangan011').val();
				var keterangan11 = $('#keterangan022').val();
				var keterangan22 = $('#keterangan033').val();
				//KJJP EDIT
				var nm_kjjp1 = $('#nm_kjjp11').val();
				var nm_kjjp2 = $('#nm_kjjp22').val();
				var nm_kjjp3 = $('#nm_kjjp33').val();
				var nm_agunan1 = $('#nm_agunan11').val();
				var nm_agunan2 = $('#nm_agunan22').val();
				var nm_agunan3 = $('#nm_agunan33').val();
				var nm_npasar1 = $('#nm_npasar11').val();
				var nm_npasar2 = $('#nm_npasar22').val();
				var nm_npasar3 = $('#nm_npasar33').val();
				var nm_nliquid1 = $('#nm_nliquid11').val();
				var nm_nliquid2 = $('#nm_nliquid22').val();
				var nm_nliquid3 = $('#nm_nliquid33').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('collateral/update_colta') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_col2: id_col2,
						id_lb: id_lb,
						jenis: jenis,
						nama: nama,
						alamat: alamat,
						no_shm: no_shm,
						lokasi: lokasi,
						tgl_ukur: tgl_ukur,
						no_ukur: no_ukur,
						milik: milik,
						fisik_jaminan: fisik_jaminan,
						luas_t: luas_t,
						luas_b: luas_b,
						harga_t: harga_t,
						harga_b: harga_b,
						harga_t2: harga_t2,
						harga_b2: harga_b2,
						ht: ht,
						taksasi: taksasi,
						usulan: usulan,
						//verikasi edit
						nm11: nm11,
						nm22: nm22,
						nm33: nm33,
						al11: al11,
						al22: al22,
						al33: al33,
						hp11: hp11,
						hp22: hp22,
						hp33: hp33,
						keterangan00 : keterangan00,
						keterangan11 : keterangan11,
						keterangan22 : keterangan22,
						//KJJP EDIT
						nm_kjjp1: nm_kjjp1,
						nm_kjjp2: nm_kjjp2,
						nm_kjjp3: nm_kjjp3,
						nm_agunan1: nm_agunan1,
						nm_agunan2: nm_agunan2,
						nm_agunan3: nm_agunan3,
						nm_npasar1: nm_npasar1,
						nm_npasar2: nm_npasar2,
						nm_npasar3: nm_npasar3,
						nm_nliquid1: nm_nliquid1,
						nm_nliquid2: nm_nliquid2,
						nm_nliquid3: nm_nliquid3
					},
					success: function(data) {
						document.getElementById("collateralt").reset();
						document.getElementById("form_colta").reset();
						$('#editcolta').modal('hide');
						tampil_data_colta();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_colta').on('click', '.item_hapus_colta', function() {
				var id = $(this).attr('data');
				$('#deletecolta').modal('show');
				$('[name="kode_colta"]').val(id);
			});

			//Hapus collateral
			$('#btn_hapus_colta').on('click', function() {
				var kode = $('#textkode_colta').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('collateral/delete_colta') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletecolta').modal('hide');
						tampil_data_colta();
					}
				});
				return false;
			});

        });

        //collateral kendaraan
        $(document).ready(function() {
			tampil_data_colken(); //pemanggilan fungsi tampil collateral.

			$('#dataColken').dataTable();

			//fungsi tampil collateral
			function tampil_data_colken() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>collateral/data_colken',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].nopol + '</td>' +
								'<td>' + data[i].nama_stnk + '</td>' +
								'<td>' + data[i].type + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_colken" data="' + data[i].id_col + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_colken" data="' + data[i].id_col + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_colken').html(html);
					}

				});
			}
                                                            
            $('#close_collk').on('click', function() {
                document.getElementById("collateralk").reset();
            })
            
			//simpan collateral
            $('#btn_collateralk').on('click', function() {
                var collateralk = $('#collateralk').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>collateral/add",
                        type: "POST",
                        data: collateralk,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_colken();
				    document.getElementById("collateralk").reset();
            })
            
			//GET UPDATE collateral
			$('#show_data_colken').on('click', '.item_edit_colken', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('collateral/get_colken') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_col, id_lb, roda, nopol, nama_stnk,
							alamat, type, jenis, tahun, warna, silinder, no_rangka, no_mesin, no_bpkb,
							milik, persentase, taksiran, nl, usulan) {
							$('#editcolken').modal('show');
							$('[name="id_col"]').val(data.id_col);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="roda"]').val(data.roda);
							$('[name="nopol"]').val(data.nopol);
							$('[name="nama_stnk"]').val(data.nama_stnk);
							$('[name="alamat"]').val(data.alamat);
							$('[name="type"]').val(data.type);
							$('[name="jenis"]').val(data.jenis);
							$('[name="tahun"]').val(data.tahun);
							$('[name="warna"]').val(data.warna);
							$('[name="silinder"]').val(data.silinder);
							$('[name="no_rangka"]').val(data.no_rangka);
							$('[name="no_mesin"]').val(data.no_mesin);
							$('[name="no_bpkb"]').val(data.no_bpkb);
							$('[name="milik"]').val(data.milik);
							$('[name="persentase"]').val(data.persentase);
							$('[name="taksiran"]').val(data.taksiran);
							$('[name="nl"]').val(data.nl);
							$('[name="usulan"]').val(data.usulan);
						});
					}
				});
				return false;
			});

			//Update collateral
			$('#btn_edit_colken').on('click', function() {
				var id_col = $('#id_col2').val();
				var id_lb = $('#id_lb2').val();
				var roda = $('#roda2').val();
				var nopol = $('#nopol2').val();
				var nama_stnk = $('#nama_stnk2').val();
				var alamat = $('#alamat2_colken').val();
				var type = $('#type2').val();
				var jenis = $('#jenis2_colken').val();
				var tahun = $('#tahun2').val();
				var warna = $('#warna2').val();
				var silinder = $('#silinder2').val();
				var no_rangka = $('#no_rangka2').val();
				var no_mesin = $('#no_mesin2').val();
				var no_bpkb = $('#no_bpkb2').val();
				var milik = $('#milik2_colken').val();
				var persentase = $('#persentase2').val();
				var taksiran = $('#taksiran2').val();
				var nl = $('#nl2').val();
				var usulan = $('#usulan2_colken').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('collateral/update_colken') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_col: id_col,
						id_lb: id_lb,
						roda: roda,
						nopol: nopol,
						nama_stnk: nama_stnk,
						alamat: alamat,
						type: type,
						jenis: jenis,
						tahun: tahun,
						warna: warna,
						silinder: silinder,
						no_rangka: no_rangka,
						no_mesin: no_mesin,
						no_bpkb: no_bpkb,
						milik: milik,
						persentase: persentase,
						taksiran: taksiran,
						nl: nl,
						usulan: usulan
					},
					success: function(data) {
						document.getElementById("collateralk").reset();
						document.getElementById("form_colken").reset();
						$('#editcolken').modal('hide');
						tampil_data_colken();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_colken').on('click', '.item_hapus_colken', function() {
				var id = $(this).attr('data');
				$('#deletecolken').modal('show');
				$('[name="kode_colken"]').val(id);
			});

			//Hapus collateral
			$('#btn_hapus_colken').on('click', function() {
				var kode = $('#textkode_colken').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('collateral/delete_colken') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletecolken').modal('hide');
						tampil_data_colken();
					}
				});
				return false;
			});

        });
        
        //realisasi
        $(document).ready(function() {
			tampil_data_real(); //pemanggilan fungsi tampil realisasi.

			$('#dataReal').dataTable();

			//fungsi tampil realisasi
			function tampil_data_real() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>usulan/data_real',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].oleh + '</td>' +
								'<td>' + data[i].sebagai + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_real" data="' + data[i].id_real + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_real" data="' + data[i].id_real + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_real').html(html);
					}

				});
			}
                                                            
            $('#close_real').on('click', function() {
                document.getElementById("realisasi").reset();
            })
            
			//simpan realisasi
            $('#btn_realisasi').on('click', function() {
                var realisasi = $('#realisasi').serialize(); 
                    $.ajax({
                        url: "<?php echo base_url(); ?>usulan/add_real",
                        type: "POST",
                        data: realisasi,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_real();
                    document.getElementById("realisasi").reset();
            })
                        
			//GET UPDATE realisasi
			$('#show_data_real').on('click', '.item_edit_real', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('usulan/get_real') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_real, id_lb, oleh, sebagai) {
							$('#editreal').modal('show');
							$('[name="id_real"]').val(data.id_real);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="oleh"]').val(data.oleh);
							$('[name="sebagai"]').val(data.sebagai);
						});
					}
				});
				return false;
			});

			//Update realisasi
			$('#btn_edit_real').on('click', function() {
				var id_real = $('#id_real2').val();
				var id_lb = $('#id_lb2').val();
				var oleh = $('#oleh2').val();
				var sebagai = $('#sebagai2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('usulan/update_real') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_real: id_real,
						id_lb: id_lb,
						oleh: oleh,
						sebagai: sebagai
					},
					success: function(data) {
						document.getElementById("realisasi").reset();
						document.getElementById("form_real").reset();
						$('#editreal').modal('hide');
						tampil_data_real();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_real').on('click', '.item_hapus_real', function() {
				var id = $(this).attr('data');
				$('#deletereal').modal('show');
				$('[name="kode_real"]').val(id);
			});

			//Hapus realisasi
			$('#btn_hapus_real').on('click', function() {
				var kode = $('#textkode_real').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('usulan/delete_real') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletereal').modal('hide');
						tampil_data_real();
					}
				});
				return false;
			});
        });

        //usulan
        $(document).ready(function() {
			tampil_data_usul(); //pemanggilan fungsi tampil usulan.

			$('#dataUsul').dataTable();

			//fungsi tampil usulan
			function tampil_data_usul() {
				var id_lb = <?php echo $id_lb; ?>;
				$.ajax({
					type: 'POST',
					url: '<?php echo base_url() ?>usulan/data_usul',
					async: true,
					dataType: 'json',
					data: {
						id_lb: id_lb
					},
					success: function(data) {
						var html = '';
						var i;
						for (i = 0; i < data.length; i++) {
							html += '<tr>' +
								'<td>' + data[i].character + '</td>' +
								'<td>' + data[i].capacity + '</td>' +
								'<td>' + data[i].capital + '</td>' +
								'<td style="text-align:right;">' +
								'<a href="javascript:;" class="btn btn-warning btn-sm item_edit_usul" data="' + data[i].id_usulan + '"><i class="fas fa-edit"></i></a>' + ' ' +
								'<a href="javascript:;" class="btn btn-danger btn-sm item_hapus_usul" data="' + data[i].id_usulan + '"><i class="fas fa-trash"></i></a>' +
								'</td>' +
								'</tr>';
						}
						$('#show_data_usul').html(html);
					}

				});
			}
                                                            
            $('#close_usul').on('click', function() {
                document.getElementById("usulan_las").reset();
            })
            
			//simpan usulan
            $('#btn_usulan').on('click', function() {
                var usulan = $('#usulan_las').serialize();
                $.ajax({
                        url: "<?php echo base_url(); ?>usulan/add",
                        type: "POST",
                        data: usulan,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
					tampil_data_usul();
				    document.getElementById("usulan_las").reset();
            })
            
			//GET UPDATE usulan
			$('#show_data_usul').on('click', '.item_edit_usul', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('usulan/get_usul') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(data) {
						$.each(data, function(id_usulan, id_lb, character, capacity, capital,
							coe, collateral, notaris, plafond_usulan,waktu,angbul,bunga,provisi,administrasi,
                            asuransi,materai,apht,skmht,titipan,fiduciare,legalisasi,roya,lainnya) {
							$('#editusul').modal('show');
							$('[name="id_usulan"]').val(data.id_usulan);
							$('[name="id_lb"]').val(data.id_lb);
							$('[name="character"]').val(data.character);
							$('[name="capacity"]').val(data.capacity);
							$('[name="capital"]').val(data.capital);
							$('[name="coe"]').val(data.coe);
							$('[name="collateral"]').val(data.collateral);
							// $('[name="realisasi"]').val(data.realisasi);
							$('[name="notaris"]').val(data.notaris);
							$('[name="plafond_usulan"]').val(data.plafond_usulan);
							$('[name="waktu"]').val(data.waktu);
							$('[name="angbul"]').val(data.angbul);
							$('[name="bunga"]').val(data.bunga);
							$('[name="provisi"]').val(data.provisi);
							$('[name="administrasi"]').val(data.administrasi);
							$('[name="asuransi"]').val(data.asuransi);
							$('[name="materai"]').val(data.materai);
							$('[name="apht"]').val(data.apht);
							$('[name="skmht"]').val(data.skmht);
							$('[name="titipan"]').val(data.titipan);
							$('[name="fiduciare"]').val(data.fiduciare);
							$('[name="legalisasi"]').val(data.legalisasi);
							$('[name="roya"]').val(data.roya);
							$('[name="lainnya"]').val(data.lainnya);
						});
					}
				});
				return false;
			});

			//Update usulan
			$('#btn_edit_usul').on('click', function() {
				var id_usulan = $('#id_usulan2').val();
				var id_lb = $('#id_lb2').val();
				var character = $('#character2').val();
				var capacity = $('#capacity2').val();
				var capital = $('#capital2').val();
				var coe = $('#coe2').val();
				var collateral = $('#collateral2').val();
				// var realisasi = $('#realisasi2').val();
				var notaris = $('#notaris2').val();
				var plafond_usulan = $('#plafonddua').val();
				var waktu = $('#waktu2').val();
				var angbul = $('#angbul2').val();
				var bunga = $('#bunga2').val();
				var provisi = $('#provisi2').val();
				var administrasi = $('#administrasi2').val();
				var asuransi = $('#asuransi2').val();
				var materai = $('#materai2').val();
				var apht = $('#apht2').val();
				var skmht = $('#skmht2').val();
				var titipan = $('#titipan2').val();
				var fiduciare = $('#fiduciare2').val();
				var legalisasi = $('#legalisasi2').val();
				var roya = $('#roya2').val();
				var lainnya = $('#lainnya2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('usulan/update_usul') ?>",
					dataType: "text", //update gagal ketika diklik simpan data berubah tapi modal tidak hilang, karena datatype json,lalu ganti ke text dan akhirnya bisa jalan
					data: {
						id_usulan: id_usulan,
						id_lb: id_lb,
						character: character,
						capacity: capacity,
						capital: capital,
						coe: coe,
						collateral: collateral,
						// realisasi: realisasi,
						notaris: notaris,
						plafond_usulan: plafond_usulan,
						waktu: waktu,
						angbul: angbul,
						bunga: bunga,
						provisi: provisi,
						administrasi: administrasi,
						asuransi: asuransi,
						materai: materai,
						apht: apht,
						skmht: skmht,
						titipan: titipan,
						fiduciare: fiduciare,
						legalisasi: legalisasi,
						roya: roya,
						lainnya: lainnya
					},
					success: function(data) {
						document.getElementById("usulan_las").reset();
						document.getElementById("form_usul").reset();
						$('#editusul').modal('hide');
						tampil_data_usul();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_usul').on('click', '.item_hapus_usul', function() {
				var id = $(this).attr('data');
				$('#deleteusul').modal('show');
				$('[name="kode_usul"]').val(id);
			});

			//Hapus usulan
			$('#btn_hapus_usul').on('click', function() {
				var kode = $('#textkode_usul').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('usulan/delete_usul') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deleteusul').modal('hide');
						tampil_data_usul();
					}
				});
				return false;
			});

        });
		
        //pengajuan
        $(document).ready(function() {
            tampil_data_pengajuan(); //pemanggilan fungsi tampil pengajuan.
            $('#dataPengajuan').dataTable();

            //fungsi tampil pengajuan
            function tampil_data_pengajuan() {
                var id_lb = <?php echo $id_lb; ?>;
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url() ?>analisa/data_pengajuan',
                    async: true,
                    dataType: 'json',
                    data: {
                        id_lb: id_lb
                    },
                    success: function(data) {
                        var html = '';
                        var i;
                        for (i = 0; i < data.length; i++) {	
							if (data[i].waktu_zoom==null){
                            	$waktuZoom = "Belum Ada";								
								$linkZoom = "#";
							}else{
								if(data[i].link_zoom == 'Offline'){
									$linkZoom = '#';
								}else{
									$linkZoom = data[i].link_zoom;
								}
								$waktuZoom = data[i].waktu_zoom;
							}

							switch (data[i].status) {
								case "Diajukan":
									$badge = "info";
									break;
								case "Tidak layak":
									$badge = "danger";
									break;
								case "Layak dgn catatan":
									$badge = "warning";
									break;
								case "Ditolak":
									$badge = "danger";
									break;
								case "Diteruskan ke Analis":
									$badge = "success";
									break;
								default:
									$badge = "success";
									break;
							}
							
							$test = "sscs";		
                            html += '<tr>' +
                                '<td>' + data[i].nama_analis + '</td>' +
                                '<td><span class="badge badge-'+$badge+'">' + data[i].status + '</span></td>' +
                                '<td><a href=' + $linkZoom + ' target="_blank">' + $waktuZoom + '</a></td>' +
                                '</tr>';
                        }
                        $('#show_data_pengajuan').html(html);
                    }

                });
            }

            $('#close_rp').on('click', function() {
                document.getElementById("rp").reset();
            })

			//simpan pengajuan
            $('#btn_pengajuan').on('click', function() {
                var pengajuan = $('#pengajuan').serialize(); 

                    $.ajax({
                        url: "<?php echo base_url(); ?>analisa/add_pengajuan",
                        type: "POST",
                        data: pengajuan,
                        dataType: "JSON",
                        success: function(data) {
                            console.log(data)
                        }
                    }),
				    tampil_data_pengajuan();
                    document.getElementById("pengajuan").reset();
                }
            )
 
        });		

        //upload
        $(document).ready(function() {
            tampil_data_upload(); //pemanggilan fungsi tampil upload.
            $('#dataUpload').dataTable();

            //fungsi tampil upload
            function tampil_data_upload() {
                var id_lb = <?php echo $id_lb; ?>;
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url() ?>usulan/data_jaminan',
                    async: true,
                    dataType: 'json',
                    data: {
                        id_lb: id_lb
                    },
                    success: function(data) {
                        var html = '';
                        var i;
						var BASE_URL = "<?php echo base_url();?>";
                        for (i = 0; i < data.length; i++) {	
							$file = data[i].file;
                            html += '<tr>' +
                                '<td>' + $file + '</td>' +
                                '<td><a href=./upload/file/jaminan/'+ $file +' class="btn btn-success btn-sm" target="_blank"><i class="far fa-image"></i></a></td>' +
                                '</tr>';
                        }
                        $('#show_data_upload').html(html);
                    }

                });
            }
 
        });
$(document).ready(function() {
    
    // Script ini akan berjalan untuk SEMUA elemen yang punya class="btn-validasi"
    $('.btn-validasi').on('click', function(e) {
        // 1. Hentikan aksi default dari link
        e.preventDefault(); 
        
        // Ambil data dari link yang DIKLIK SAAT INI
        const linkYangDiklik = $(this);
        const tujuanUrl = linkYangDiklik.attr('href');
        const tipeValidasi = linkYangDiklik.data('validasi'); // Mengambil nilai 'sebelum', 'setelah', atau 'semua'

        // Ambil id_lb dari URL
        const urlParams = new URLSearchParams(new URL(tujuanUrl).search);
        const id_lb = urlParams.get('id_lb');
        
        // Tampilkan loading pop-up
        Swal.fire({
            title: 'Memvalidasi Laporan...',
            text: 'Mohon tunggu sebentar.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        // 2. Lakukan panggilan AJAX ke controller validasi
        $.ajax({
            // Bangun URL secara dinamis menggunakan tipeValidasi
            url: "<?php echo base_url('validasi/cek_laporan_ajax/'); ?>" + id_lb + "/" + tipeValidasi,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // 3. Proses respons dari server
                if (response.status === 'success') {
                    Swal.close();
                    window.open(tujuanUrl, '_blank');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        html: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Tidak dapat terhubung ke server validasi.'
                });
            }
        });
    });

});
		
    </script>

	<!-- JS untuk mengambil data perkiraan -->
	<script>

        //cashflow pendapatan awal
        function js_koper_awpend() {
            var kode_perkiraan = document.getElementById('koper_awpend').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_awpend').value = val.kode_perkiraan;
                        document.getElementById('naper_awpend').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_awpend2() {
            var kode_perkiraan2 = document.getElementById('koper_awpend2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_awpend2').value = val.kode_perkiraan;
                        document.getElementById('naper_awpend2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow pengeluaran awal
        function js_koper_awpeng() {
            var kode_perkiraan = document.getElementById('koper_awpeng').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_awpeng').value = val.kode_perkiraan;
                        document.getElementById('naper_awpeng').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_awpeng2() {
            var kode_perkiraan2 = document.getElementById('koper_awpeng2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_awpeng2').value = val.kode_perkiraan;
                        document.getElementById('naper_awpeng2').value = val.nama_perkiraan;

                    });
                }
            });

        }
		
        //cashflow pendapatan setelah
        function js_koper_setpend() {
            var kode_perkiraan = document.getElementById('koper_setpend').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_setpend').value = val.kode_perkiraan;
                        document.getElementById('naper_setpend').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_setpend2() {
            var kode_perkiraan2 = document.getElementById('koper_setpend2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_setpend2').value = val.kode_perkiraan;
                        document.getElementById('naper_setpend2').value = val.nama_perkiraan;

                    });
                }
            });

        }		

        //cashflow pengeluaran setelah
        function js_koper_setpeng() {
            var kode_perkiraan = document.getElementById('koper_setpeng').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_setpeng').value = val.kode_perkiraan;
                        document.getElementById('naper_setpeng').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_setpeng2() {
            var kode_perkiraan2 = document.getElementById('koper_setpeng2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_setpeng2').value = val.kode_perkiraan;
                        document.getElementById('naper_setpeng2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow hutang setelah
        function js_koper_sethut() {
            var kode_perkiraan = document.getElementById('koper_sethut').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_sethut').value = val.kode_perkiraan;
                        document.getElementById('naper_sethut').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_sethut2() {
            var kode_perkiraan2 = document.getElementById('koper_sethut2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_sethut2').value = val.kode_perkiraan;
                        document.getElementById('naper_sethut2').value = val.nama_perkiraan;

                    });
                }
            });

        }
				
        //cashflow pendapatan lain
        function js_koper_pendlain() {
            var kode_perkiraan = document.getElementById('koper_pendlain').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_pendlain').value = val.kode_perkiraan;
                        document.getElementById('naper_pendlain').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_pendlain2() {
            var kode_perkiraan2 = document.getElementById('koper_pendlain2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_pendlain2').value = val.kode_perkiraan;
                        document.getElementById('naper_pendlain2').value = val.nama_perkiraan;

                    });
                }
            });

        }		

        //cashflow pengeluaran lain
        function js_koper_penglain() {
            var kode_perkiraan = document.getElementById('koper_penglain').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_penglain').value = val.kode_perkiraan;
                        document.getElementById('naper_penglain').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function js_koper_penglain2() {
            var kode_perkiraan2 = document.getElementById('koper_penglain2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('koper_penglain2').value = val.kode_perkiraan;
                        document.getElementById('naper_penglain2').value = val.nama_perkiraan;

                    });
                }
            });

        }


    </script>

	<!-- Modal edit riwayat pinjaman-->
	<div class="modal fade" id="editrp" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Riwayat Pinjaman</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>    
					</button>
				</div>
				<form id="form_rp">
					<div class="modal-body">
						<div class="row">
							<div class="col-md-3 mb-3">
								<label for="plafond" class="form-label">Plafond (Rp.)</label>
								<input type="text" class="form-control" id="plafond2" name="plafond" placeholder="Cth : 12000000">
								<input type="hidden" class="form-control" id="id_rp2" name="id_rp">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							</div>
							<div class="col-md-2 mb-3">
								<label for="status" class="form-label">Status</label>
								<select class="form-control" aria-label="Default select example" id="status2" name="status">
									<option value=""></option>
									<option value="Lunas">Lunas</option>
									<option value="Belum Lunas">Belum Lunas</option>
								</select>
							</div>
							<div class="col-md-3 mb-3">
								<label for="saldo" class="form-label">Saldo (Rp.)</label>
								<input type="text" class="form-control" id="saldo2" name="saldo">
							</div>
							<div class="col-md-2 mb-3">
								<label for="sejarah" class="form-label">Sejarah</label>
								<select class="form-control" aria-label="Default select example" id="sejarah2" name="sejarah">
									<option value=""></option>
									<option value="Baik">Baik</option>
									<option value="Tidak Baik">Tidak Baik</option>
								</select>
							</div>
							<div class="col-md-2 mb-3">
								<label for="data" class="form-label">Data</label>
								<select class="form-control" aria-label="Default select example" id="data2" name="data">
									<option value=""></option>
									<option value="Terlampir">Terlampir</option>
									<option value="Tidak Terlampir">Tidak Terlampir</option>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button id="close_rp" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_rp" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS riwayat pinjaman-->
	<div class="modal fade" id="deleterp" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_rp" id="textkode_rp" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus riwayat ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_rp">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit character-->
	<div class="modal fade" id="editchar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Character</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_char">
					<div class="modal-body">
						<div class="col-md-12 mb-4">
							<label for="info_pribadi" class="form-label">Informasi Pribadi</label>
							<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							<input type="hidden" class="form-control" id="id_char2" name="id_char">
							<textarea class="form-control" id="info_pribadi2" name="info_pribadi"></textarea>
						</div>
						<div class="col-md-12 mb-4">
							<label for="info_perilaku" class="form-label">Informasi Perilaku</label>
							<textarea class="form-control" id="info_perilaku2" name="info_perilaku"></textarea>
						</div>
						<div class="col-md-12 mb-5">
							<label for="info_keluarga" class="form-label">Informasi Keluarga</label>
							<textarea class="form-control" id="info_keluarga2" name="info_keluarga"></textarea>
						</div>
						<div class="col-md-12 mb-3">
							<h5>Informasi Karakter</h5>
						</div>
						<div class="row">
							<div class="col-md-3 mb-3">
								<label for="nm1" class="form-label">Nama</label>
								<input type="text" class="form-control" id="nm12" name="nm1">
							</div>
							<div class="col-md-6 mb-3">
								<label for="al1" class="form-label">Alamat</label>
								<textarea class="form-control" id="al12" name="al1"></textarea>
							</div>
							<div class="col-md-3 mb-3">
								<label for="hp1" class="form-label">Tlp./HP</label>
								<input type="text" class="form-control" id="hp12" name="hp1">
							</div>
						</div>

						<div class="col-md-12 mb-3">
							<label for="keterangan0" class="form-label">Keterangan</label>
							<textarea class="form-control" id="keterangan111" name="keterangan0"></textarea>
						</div>
						<div class="row">
							<div class="col-md-3 mb-3">
								<label for="nm2" class="form-label">Nama</label>
								<input type="text" class="form-control" id="nm222" name="nm2">
							</div>
							<div class="col-md-6 mb-3">
								<label for="al2" class="form-label">Alamat</label>
								<textarea class="form-control" id="al222" name="al2"></textarea>
							</div>
							<div class="col-md-3 mb-3">
								<label for="hp2" class="form-label">Tlp. /HP</label>
								<input type="text" class="form-control" id="hp222" name="hp2">
							</div>
						</div>

						<div class="col-md-12 mb-3">
							<label for="keterangan1" class="form-label">Keterangan</label>
							<textarea class="form-control" id="keterangan222" name="keterangan1"></textarea>
						</div>

						<div class="row">
							<div class="col-md-3 mb-3">
								<label for="nm3" class="form-label">Nama</label>
								<input type="text" class="form-control" id="nm32" name="nm3">
							</div>
							<div class="col-md-6 mb-3">
								<label for="al3" class="form-label">Alamat</label>
								<textarea class="form-control" id="al32" name="al3"></textarea>
							</div>
							<div class="col-md-3 mb-3">
								<label for="hp3" class="form-label">Tlp. /HP</label>
								<input type="text" class="form-control" id="hp32" name="hp3">
							</div>
						</div>

						<div class="col-md-12 mb-3">
							<label for="keterangan2" class="form-label">Keterangan</label>
							<textarea class="form-control" id="keterangan333" name="keterangan2"></textarea>
						</div>
					</div>
					<div class="modal-footer">
						<button id="close_char" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_char" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS character-->
	<div class="modal fade" id="deletechar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_char" id="textkode_char" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus riwayat ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_char">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit capacity-->
	<div class="modal fade" id="editcapa" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Capacity</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_capa">
					<div class="modal-body">
						<div class="col-md-4 mb-3">
							<label for="nama_usaha" class="form-label">Nama Bidang Usaha</label>
							<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							<input type="hidden" class="form-control" id="id_cap2" name="id_cap">
							<input type="text" class="form-control" id="nama_usaha2" name="nama_usaha">
						</div>
						<div class="col-md-4 mb-3">
							<label for="sektor" class="form-label">Sektor Usaha</label>
							<select class="form-control" aria-label="Default select example" id="sektor2" name="sektor">
								<option value="Industri">Industri</option>
								<option value="Jasa">Jasa</option>
								<option value="Kontraktor">Kontraktor</option>
								<option value="Pegawai">Pegawai</option>
								<option value="Perdagangan">Perdagangan</option>
								<option value="Pertanian">Pertanian</option>
								<option value="Konsumtif">Konsumtif</option>
							</select>
						</div>
						<div class="col-md-4 mb-3">
							<label for="bidang" class="form-label">Bidang Usaha</label>
							<input type="text" class="form-control" id="bidang2" name="bidang">
						</div>
						<div class="col-md-12 mb-3">
							<label for="alamat_usaha" class="form-label">Alamat Usaha / Kantor</label>
							<textarea class="form-control" id="alamat_usaha2" name="alamat_usaha"></textarea>
						</div>
						<div class="col-md-4 mb-3">
							<label for="status_usaha" class="form-label">Status Tempat Usaha / Kantor</label>
							<select class="form-control" aria-label="Default select example" id="status_usaha2" name="status_usaha">
								<option value="Milik Sendiri">Milik Sendiri</option>
								<option value="Milik Keluarga/Ortu">Milik Keluarga/Ortu</option>
								<option value="Instansi">Instansi</option>
								<option value="Kontrak">Kontrak</option>
								<option value="Kredit">Kredit</option>
							</select>
						</div>
						<div class="col-md-4 mb-3">
							<label for="tlp_usaha" class="form-label">No. Tlp Usaha / Kantor</label>
							<input type="text" class="form-control" id="tlp_usaha2" name="tlp_usaha">
						</div>
						<div class="col-md-4 mb-3">
							<label for="tgl_mulai" class="form-label">Tanggal Mulai Usaha</label>
							<input type="date" class="form-control" id="tgl_mulai2" name="tgl_mulai">
						</div>
						<div class="col-md-4 mb-3">
							<label for="tgl_nasabah" class="form-label">Jadi Nasabah Sejak</label>
							<input type="date" class="form-control" id="tgl_nasabah2" name="tgl_nasabah">
						</div>
						<div class="col-md-4 mb-3">
							<label for="akta" class="form-label">No. Akta</label>
							<input type="text" class="form-control" id="akta2" name="akta">
						</div>
						<div class="col-md-4 mb-3">
							<label for="tgl_akta" class="form-label">Tanggal Akta</label>
							<input type="date" class="form-control" id="tgl_akta2" name="tgl_akta">
						</div>
						<div class="col-md-4 mb-3">
							<label for="npwp" class="form-label">NPWP</label>
							<input type="text" class="form-control" id="npwp2" name="npwp">
						</div>
						<div class="col-md-4 mb-5">
							<label for="tgl_npwp" class="form-label">Tgl NPWP</label>
							<input type="date" class="form-control" id="tgl_npwp2" name="tgl_npwp">
						</div>
						<div class="col-md-12 mb-3">
							<h5>Alokasi Dana</h5>
						</div>
						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="alokasi1" class="form-label">Penggunaan</label>
								<input type="text" class="form-control" id="alokasi12" name="alokasi1">
							</div>
							<div class="col-md-4 mb-3">
								<label for="dana1" class="form-label">Dana</label>
								<input type="number" class="form-control" id="dana12" name="dana1">
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="alokasi2" class="form-label">Penggunaan</label>
								<input type="text" class="form-control" id="alokasi22" name="alokasi2">
							</div>
							<div class="col-md-4 mb-3">
								<label for="dana2" class="form-label">Dana</label>
								<input type="number" class="form-control" id="dana22" name="dana2">
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="alokasi3" class="form-label">Penggunaan</label>
								<input type="text" class="form-control" id="alokasi32" name="alokasi3">
							</div>
							<div class="col-md-4 mb-5">
								<label for="dana3" class="form-label">Dana</label>
								<input type="number" class="form-control" id="dana32" name="dana3">
							</div>
						</div>
						<div class="col-md-12 mb-3">
							<label for="usaha_skrg" class="form-label">Usaha Saat Ini</label>
							<textarea class="form-control" id="usaha_skrg2" name="usaha_skrg"></textarea>
						</div>
						<div class="col-md-12 mb-3">
							<label for="usaha_realisasi" class="form-label">Usaha Setelah Realisasi</label>
							<textarea class="form-control" id="usaha_realisasi2" name="usaha_realisasi"></textarea>
						</div>
                        <hr>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Rincian SLIK</h5>
    </div>

<div id="slik-entries-container-edit">
    </div>
<button type="button" id="add-slik-entry-edit" class="btn btn-primary btn-sm">Tambah Rincian</button>
<hr>

<template id="slik-entry-template">
    <div class="slik-entry row align-items-center mb-3 p-2 border rounded">
        <div class="col-md-1 text-center fw-bold entry-number"></div>
        <div class="col-md-10">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Bank</label>
                    <input type="text" name="slik[bank][]" class="form-control form-control-sm">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Plafond</label>
                    <input type="text" name="slik[plafond][]" class="form-control form-control-sm input-currency">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Saldo</label>
                    <input type="text" name="slik[saldo][]" class="form-control form-control-sm input-currency">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Bunga (%)</label>
                    <input type="text" name="slik[bunga][]" class="form-control form-control-sm">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Angsuran</label>
                    <input type="text" name="slik[angsuran][]" class="form-control form-control-sm input-currency">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="slik[keterangan][]" class="form-control form-control-sm">
                </div>
            </div>
        </div>
        <div class="col-md-1 text-center">
            <button type="button" class="btn btn-danger btn-sm remove-slik-entry">Hapus</button>
        </div>
    </div>
</template>
					</div>
					<div class="modal-footer">
						<button id="close_capa" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_capa" class="btn btn-success">Simpan</button>
					</div>
                    
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS capacity-->
	<div class="modal fade" id="deletecapa" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_capa" id="textkode_capa" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus riwayat ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_capa">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit capital-->
	<div class="modal fade" id="editcapi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Capital</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_capi" class="was-validated">
					<div class="modal-body">
						<div class="col-md-12 mb-3">
							<h5>Aktiva lancar</h5>
						</div>
						<div class="form-group row">
							<label for="kas" class="col-sm-6 col-form-label">Kas</label>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
								<input type="hidden" class="form-control" id="id_capi2" name="id_capi">
								<input type="number" class="form-control" id="kas2" name="kas" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="tabungan" class="col-sm-6 col-form-label">Tabungan</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="tabungan2" name="tabungan" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="deposito" class="col-sm-6 col-form-label">Deposito</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="deposito2" name="deposito" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="piutang" class="col-sm-6 col-form-label">Piutang</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="piutang2" name="piutang" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="peralatan" class="col-sm-6 col-form-label">Peralatan</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="peralatan2" name="peralatan" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="barang" class="col-sm-6 col-form-label">Persediaan Barang Usaha 1</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="barangdua" name="barang" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="barang2" class="col-sm-6 col-form-label">Persediaan Barang Usaha 2</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="barang22" name="barang2" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="barang3" class="col-sm-6 col-form-label">Persediaan Barang Usaha 3</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="barang32" name="barang3" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="sewa" class="col-sm-6 col-form-label">Sewa Dibayar Dimuka</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="sewa2" name="sewa" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="lahan" class="col-sm-6 col-form-label">Lahan Garap</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="lahan2" name="lahan" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="gedung" class="col-sm-6 col-form-label">Gedung / Ruko</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="gedung2" name="gedung" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="operasional" class="col-sm-6 col-form-label">Kendaraan Operasional</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="operasional2" name="operasional" required>
							</div>
						</div>
						<div class="form-group row mb-5">
							<label for="lain" class="col-sm-6 col-form-label">Lain-lain</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="laindua" name="lain" required>
							</div>
						</div>
						<div class="col-md-12 mb-3">
							<h5>Aktiva Tetap</h5>
						</div>
						<div class="form-group row">
							<label for="tanah" class="col-sm-6 col-form-label">Tanah</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="tanah2" name="tanah" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="bangunan" class="col-sm-6 col-form-label">Bangunan</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="bangunan2" name="bangunan" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="kendaraan" class="col-sm-6 col-form-label">Kendaraan</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="kendaraan2" name="kendaraan" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="inventaris" class="col-sm-6 col-form-label">Inventaris</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="inventaris2" name="inventaris" required>
							</div>
						</div>
						<div class="form-group row mb-5">
							<label for="lain2" class="col-sm-6 col-form-label">Lain-lain</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="lain22" name="lain2" required>
							</div>
						</div>
						<div class="col-md-12 mb-3">
							<h5>Hutang</h5>
						</div>
						<div class="form-group row">
							<label for="hutang_jpk" class="col-sm-6 col-form-label">Hutang Jangka Pendek</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="hutang_jpk2" name="hutang_jpk" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="hutang_jpg" class="col-sm-6 col-form-label">Hutang Jangka Panjang</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="hutang_jpg2" name="hutang_jpg" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="hutang_lain" class="col-sm-6 col-form-label">Hutang Lain</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="hutang_lain2" name="hutang_lain" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="hutang_dagang" class="col-sm-6 col-form-label">Hutang Dagang</label>
							<div class="col-sm-6">
								<input type="number" class="form-control" id="hutang_dagang2" name="hutang_dagang" required>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button id="close_capi" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_capi" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS capital-->
	<div class="modal fade" id="deletecapi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_capi" id="textkode_capi" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus capital ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_capi">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
	  
	<!-- Modal edit cashflow awal pendapatan-->
	<div class="modal fade" id="editcashawpend" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pendapatan Cashflow Awal</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="form_edit_cashawpend">
                <div class="modal-body">
                    
                    <div class="col-md-8 mb-4">
                        <label class="form-label">Pendapatan dari</label>
                        <select class="form-control" name="kode_perkiraan" id="koper_awpend_edit">
                            <option value="4.1.1">Pendapatan Usaha 1</option>
                            <option value="4.1.2">Pendapatan Usaha 2</option>
                            <option value="4.1.3">Pendapatan Usaha 3</option>
                            <option value="4.1.4">Pendapatan Lain / Gaji</option>
                        </select>
                    </div>

                    <div id="sector_fields_edit">

    <div class="col-md-12 mb-4">
        <label for="sektor_edit" class="form-label">Sektor Utama</label>
        <select class="form-control" id="sektor_edit" name="sektor">
            <option value="">Pilih Sektor</option>
        </select>
    </div>
    
    <div class="col-md-12 mb-4">
        <label for="sub_sektor_edit" class="form-label">Sub Sektor</label>
        <select class="form-control" id="sub_sektor_edit" name="sub_sektor">
            <option value="">Pilih Sub Sektor</option>
        </select>
    </div>

</div>
<div id="asal_pendapatan_container_edit" style="display: none;">
    <div class="col-md-12 mb-4">
        <label for="asal_pendapatan_edit" class="form-label">Asal Pendapatan</label>
        <select class="form-control" id="asal_pendapatan_edit" name="asal_pendapatan">
            <option value="">Pilih Asal Pendapatan</option>
            </select>
    </div>
</div>

                    <!-- <div class="col-md-8 mb-4">
                        <label class="form-label">Omset</label>
                        <input type="number" class="form-control" name="omset" id="omset_edit">
                    </div> -->

					<div class="col-md-8 mb-4">
    <label class="form-label">Digunakan Untuk</label>
    <select class="form-control" name="kode_perkiraan2" id="koper_awpend2_edit">
        <option value="1.1.1">Kas</option>
                                                        <option value="1.1.2">Tabungan</option>
                                                        <option value="1.1.3">Deposito</option>
                                                        <option value="1.1.4">Piutang</option>
                                                        <option value="1.1.5">Peralatan</option>
                                                        <option value="1.1.6">Persediaan Barang Usaha 1</option>
                                                        <option value="1.1.12">Persediaan Barang Usaha 2</option>
                                                        <option value="1.1.13">Persediaan Barang Usaha 3</option>
                                                        <option value="1.1.7">Sewa Dibayar Dimuka</option>
                                                        <option value="1.1.8">Lahan Garap</option>
                                                        <option value="1.1.9">Gedung / Ruko</option>
                                                        <option value="1.1.10">Kendaraan Operasional</option>
                                                        <option value="1.1.11">Lain - Lain</option>
        </select>
    <input type="hidden" name="nama_perkiraan2" id="naper_awpend2_edit">
</div>
                    
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Keterangan</label>
                        <input type="text" class="form-control" name="keterangan" id="keterangan_edit">
                    </div>
                    
                    <div class="col-md-8 mb-4">
                        <label class="form-label">Sebesar (Margin)</label>
                        <input type="number" class="form-control" name="margin" id="margin_edit">
                        <div id="margin-warning-edit" style="color: red; font-size: 0.9em; margin-top: 5px;"></div>
                    </div>

					<input type="hidden" class="form-control" id="nama_perkiraan_edit" name="nama_perkiraan">
<input type="hidden" class="form-control" id="nama_perkiraan2_edit" name="nama_perkiraan2">
                    <input type="hidden" name="id_cf" id="id_cf_edit">
                    <input type="hidden" name="id_lb" id="id_lb_edit">
                    <input type="hidden" name="kode" id="kode_edit">

                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger">Batal</button>
                    <button type="button" id="btn_edit_cashawpend" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow awal pendapatan-->
	<div class="modal fade" id="deletecashawpend" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashawpend" id="textkode_cashawpend" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashawpend">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
	  
	<!-- Modal edit cashflow awal pengeluaran-->
	<div class="modal fade" id="editcashawpeng" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Pengeluaran Awal</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form_cashflowawpeng">
                <div class="modal-body">
                    <!-- Hidden fields sesuai dengan yang dibutuhkan di PHP -->
                    <input type="hidden" name="id_cf_awpeng">
                    <input type="hidden" name="id_lb">
                    <input type="hidden" name="kode" id="kode_edit">
                    <input type="hidden" name="jenis" id="jenis_edit" value="pengeluaran">
                    <input type="hidden" id="naper_awpeng" name="naper_awpeng">
                    <input type="hidden" id="naper_awpeng2" name="naper_awpeng2">

                    <div class="form-group mb-4">
                        <label>Menggunakan uang dari</label>
                        <select class="form-control" name="koper_awpeng" id="koper_awpeng">
                            <option value=""></option>
                            <option value="1.1.1">Kas</option>
                            <option value="1.1.2">Tabungan</option>
                            <option value="1.1.3">Deposito</option>
                            <option value="1.1.4">Piutang</option>
                            <option value="1.1.5">Peralatan</option>
                            <option value="1.1.6">Persediaan Barang Usaha 1</option>
                            <option value="1.1.12">Persediaan Barang Usaha 2</option>
                            <option value="1.1.13">Persediaan Barang Usaha 3</option>
                            <option value="1.1.7">Sewa Dibayar Dimuka</option>
                            <option value="1.1.8">Lahan Garap</option>
                            <option value="1.1.9">Gedung / Ruko</option>
                            <option value="1.1.10">Kendaraan Operasional</option>
                            <option value="1.1.11">Lain - Lain</option>
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Digunakan Untuk</label>
                        <select class="form-control" name="koper_awpeng2" id="koper_awpeng2">
                            <option value=""></option>
                            <?php
                            foreach ($perkiraan->result() as $row) {
                                echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Keterangan</label>
                        <!-- Ubah name dari keterangan_awpeng menjadi keterangan -->
                        <input type="text" class="form-control" name="keterangan" id="keterangan_edit">
                    </div>
                    <div class="form-group mb-4">
                        <label>Sebesar</label>
                        <!-- Ubah name saldo_awpeng menjadi saldo sesuai PHP model -->
                        <input type="number" class="form-control" name="saldo" id="saldo_edit">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" id="btn_edit_cashawpeng" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow awal pengeluaran-->
	<div class="modal fade" id="deletecashawpeng" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashawpeng" id="textkode_cashawpeng" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashawpeng">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
		  
	<!-- Modal edit cashflow setelah pendapatan-->
	<div class="modal fade" id="editcashsetpend" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Pendapatan Cashflow</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form_edit_cashsetpend">
                <div class="modal-body">
                    
                    <div class="col-md-8 mb-4">
                        <label for="kode_perkiraan_edit_cp" class="form-label">Pendapatan dari</label>
                        <select class="form-control" id="kode_perkiraan_edit_cp" name="kode_perkiraan">
                            <option value=""></option>
                            <option value="4.1.1">Pendapatan Usaha 1</option>
                            <option value="4.1.2">Pendapatan Usaha 2</option>
                            <option value="4.1.3">Pendapatan Usaha 3</option>
                            <option value="4.1.4">Pendapatan Lain / Gaji</option>    
                        </select>
                    </div>

                    <div class="col-md-8 mb-4" id="edit_info_container_cp" style="display: none;">
                        </div>

                    <div id="sector_fields_edit_cp">
        <div class="col-md-8 mb-4">
            <label for="sektor_edit_cp" class="form-label">Sektor Usaha Utama</label>
            <select class="form-control" id="sektor_edit_cp" name="sektor">
                <option value="">Pilih Sektor Utama</option>
            </select>
        </div>
        
        <div class="col-md-8 mb-4">
            <label for="sub_sektor_edit_cp" class="form-label">Sub Sektor Usaha</label>
            <select class="form-control" id="sub_sektor_edit_cp" name="sub_sektor">
                <option value="">Pilih Sub Sektor</option>
            </select>
        </div>
    </div>

    <div id="asal_pendapatan_container_edit_cp" style="display: none;">
         <div class="col-md-8 mb-4">
            <label for="asal_pendapatan_edit_cp" class="form-label">Asal Pendapatan</label>
            <select class="form-control" id="asal_pendapatan_edit_cp" name="asal_pendapatan">
                <option value="">Pilih Asal Pendapatan</option>
            </select>
        </div>
    </div>
                    
                    <div class="col-md-8 mb-4">
                        <label for="saldo_edit_cp" class="form-label">Jumlah Pendapatan</label>
                        <input type="number" class="form-control" id="saldo_edit_cp" name="saldo">
                    </div>
                    
                    <div class="col-md-8 mb-4">
                        <label for="kode_perkiraan2_edit_cp" class="form-label">Digunakan Untuk</label>
                        <select class="form-control" id="kode_perkiraan2_edit_cp" name="kode_perkiraan2">
                            <option value=""></option>
                            <option value="1.1.1">Kas</option>
                            <option value="1.1.2">Tabungan</option>
                            <option value="1.1.3">Deposito</option>
                            <option value="1.1.4">Piutang</option>
                            <option value="1.1.5">Peralatan</option>
                            <option value="1.1.6">Persediaan Barang Usaha 1</option>
                            <option value="1.1.12">Persediaan Barang Usaha 2</option>
                            <option value="1.1.13">Persediaan Barang Usaha 3</option>
                            <option value="1.1.7">Sewa Dibayar Dimuka</option>
                            <option value="1.1.8">Lahan Garap</option>
                            <option value="1.1.9">Gedung / Ruko</option>
                            <option value="1.1.10">Kendaraan Operasional</option>
                            <option value="1.1.11">Lain - Lain</option>    
                        </select>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="keterangan_edit_cp" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan_edit_cp" name="keterangan">
                    </div>

                    <input type="hidden" id="id_cf_edit_cp" name="id_cf">
                    <input type="hidden" id="id_lb_edit_cp" name="id_lb">
                    <input type="hidden" id="kode" name="kode">
                    <input type="hidden" id="nama_perkiraan_edit_cp" name="nama_perkiraan">
                    <input type="hidden" id="nama_perkiraan2_edit_cp" name="nama_perkiraan2">
                    <input type="hidden" name="jenis" value="pendapatan">
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="button" id="btn_edit_cashsetpend" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow setelah pendapatan-->
	<div class="modal fade" id="deletecashsetpend" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashsetpend" id="textkode_cashsetpend" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashsetpend">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
		  
	<!-- Modal edit cashflow setelah pengeluaran-->
	<div class="modal fade" id="editcashsetpeng" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengeluaran (Setelah)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form_edit_cashsetpeng">
                <div class="modal-body">
                    <input type="hidden" name="id_cf_setpeng">
                    <input type="hidden" name="id_lb">
                    <input type="hidden" name="kode_setpeng">
                    <input type="hidden" name="jenis_setpeng" value="pengeluaran">
                    <input type="hidden" id="naper_edit_setpeng" name="naper_setpeng">
                    <input type="hidden" id="naper_edit_setpeng2" name="naper_setpeng2">

                    <div class="form-group mb-4">
                        <label>Menggunakan uang dari</label>
                        <select class="form-control" name="koper_setpeng" id="koper_edit_setpeng">
                            <option value=""></option>
                            <option value="1.1.1">Kas</option>
                    <option value="1.1.2">Tabungan</option>
                    <option value="1.1.3">Deposito</option>
                    <option value="1.1.4">Piutang</option>
                    <option value="1.1.5">Peralatan</option>
                    <option value="1.1.6">Persediaan Barang Usaha 1</option>
                    <option value="1.1.12">Persediaan Barang Usaha 2</option>
                    <option value="1.1.13">Persediaan Barang Usaha 3</option>
                    <option value="1.1.7">Sewa Dibayar Dimuka</option>
                    <option value="1.1.8">Lahan Garap</option>
                    <option value="1.1.9">Gedung / Ruko</option>
                    <option value="1.1.10">Kendaraan Operasional</option>
                    <option value="1.1.11">Lain - Lain</option>
                            </select>
                    </div>

                    <div class="form-group mb-4">
                        <label>Digunakan Untuk</label>
                        <select class="form-control" name="koper_setpeng2" id="koper_edit_setpeng2">
                            <option value=""></option>
                            <?php
                            foreach ($perkiraan->result() as $row) {
                                echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group mb-4">
                        <label>Keterangan</label>
                        <input type="text" class="form-control" name="keterangan_setpeng">
                    </div>

                    <div class="form-group mb-4">
                        <label>Sebesar</label>
                        <input type="number" class="form-control" name="saldo_setpeng">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" id="btn_edit_cashsetpeng" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow setelah pengeluaran-->
	<div class="modal fade" id="deletecashsetpeng" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashsetpeng" id="textkode_cashsetpeng" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>
 
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashsetpeng">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
			  
	<!-- Modal edit cashflow setelah hutang-->
	<div class="modal fade" id="editcashsethut" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Hutang</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_cashflowsethut">
					<div class="modal-body">
						<div class="col-md-8 mb-4">
							<label for="dari" class="form-label">Akun asal</label>
							<select class="form-control" aria-label="Default select example" id="koper_sethut" name="koper_sethut" onchange="return js_koper_sethut();">
								<option value=""></option>
								<option value="2.1.1">Hutang Jangka Pendek</option>
								<option value="2.1.2">Hutang Jangka Panjang</option>
								<option value="2.1.3">Hutang Dagang</option>
								<option value="2.1.4">Hutang Lain</option>
							</select>
						</div>
						<div class="col-md-8 mb-4">
							<label for="nopol" class="form-label">Akun untuk</label>
							<select class="form-control" aria-label="Default select example" id="koper_sethut2" name="koper_sethut2" onchange="return js_koper_sethut2();">
								<option value=""></option>
								<option value="1.1.1">Kas</option>
								<option value="1.1.2">Tabungan</option>
								<option value="1.1.3">Deposito</option>
								<option value="1.1.4">Piutang</option>
								<option value="1.1.5">Peralatan</option>
								<option value="1.1.6">Persediaan Barang Usaha 1</option>
								<option value="1.1.12">Persediaan Barang Usaha 2</option>
								<option value="1.1.13">Persediaan Barang Usaha 3</option>
								<option value="1.1.7">Sewa Dibayar Dimuka</option>
								<option value="1.1.8">Lahan Garap</option>
								<option value="1.1.9">Gedung / Ruko</option>
								<option value="1.1.10">Kendaraan Operasional</option>
								<option value="1.1.11">Lain - Lain</option>
								<option value="1.2.1">Tanah</option>
								<option value="1.2.2">Bangunan</option>
								<option value="1.2.3">Kendaraan Pribadi</option>
								<option value="1.2.4">Inventaris</option>
								<option value="1.2.5">Lain - lain</option>
								<option value="2.1.1">Hutang Jangka Pendek</option>
								<option value="2.1.2">Hutang Jangka Panjang</option>
								<option value="2.1.3">Hutang Dagang</option>
								<option value="2.1.4">Hutang Lain</option>
							</select>
						</div>
						<div class="col-md-12 mb-4">
							<label for="keterangan" class="form-label">Keterangan</label>
							<input type="text" class="form-control" id="keterangan_sethut" name="keterangan_sethut">
							<input type="hidden" class="form-control" id="id_cf_sethut" name="id_cf_sethut">
							<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							<input type="hidden" class="form-control" id="naper_sethut" name="naper_sethut">
							<input type="hidden" class="form-control" id="naper_sethut2" name="naper_sethut2">
							<input type="hidden" class="form-control" id="kode_sethut" name="kode_sethut">
							<input type="hidden" class="form-control" id="jenis_sethut" name="jenis_sethut" value="hutang">
						</div>
						<div class="col-md-8 mb-4">
							<label for="saldo" class="form-label">Sebesar</label>
							<input type="number" class="form-control" id="saldo_sethut" name="saldo_sethut">
						</div>
						<p>*Harap isi kembali kolom "Akun Untuk"</p>
					</div>
					<div class="modal-footer">
						<button type="button" id="btn_edit_cashsethut" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow setelah hutang-->
	<div class="modal fade" id="deletecashsethut" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashsethut" id="textkode_cashsethut" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>
 
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashsethut">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
			  
	<!-- Modal edit cashflow lain pendapatan-->
	<div class="modal fade" id="editcashpendlain" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Pendapatan Cashflow Lain</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_cashflowpendlain">
					<div class="modal-body">
						<div class="col-md-8 mb-4">
							<label for="dari" class="form-label">Pendapatan dari</label>
							<select class="form-control" aria-label="Default select example" id="koper_pendlain" name="koper_pendlain" onchange="return js_koper_pendlain();">
								<option value=""></option>
								<option value="4.1.1">Pendapatan Usaha 1</option>
								<option value="4.1.2">Pendapatan Usaha 2</option>
								<option value="4.1.3">Pendapatan Usaha 3</option>
								<option value="4.1.4">Pendapatan Lain / Gaji</option>
							</select>
						</div>
						<div class="col-md-8 mb-4">
							<label for="nopol" class="form-label">Digunakan Untuk</label>
							<select class="form-control" aria-label="Default select example" id="koper_pendlain2" name="koper_pendlain2" onchange="return js_koper_pendlain2();">
								<option value=""></option>
								<option value="1.1.1">Kas</option>
								<option value="1.1.2">Tabungan</option>
								<option value="1.1.3">Deposito</option>
								<option value="1.1.4">Piutang</option>
								<option value="1.1.5">Peralatan</option>
								<option value="1.1.6">Persediaan Barang Usaha 1</option>
								<option value="1.1.12">Persediaan Barang Usaha 2</option>
								<option value="1.1.13">Persediaan Barang Usaha 3</option>
								<option value="1.1.7">Sewa Dibayar Dimuka</option>
								<option value="1.1.8">Lahan Garap</option>
								<option value="1.1.9">Gedung / Ruko</option>
								<option value="1.1.10">Kendaraan Operasional</option>
								<option value="1.1.11">Lain - Lain</option>
							</select>
						</div>
						<div class="col-md-12 mb-4">
							<label for="keterangan" class="form-label">Keterangan</label>
							<input type="text" class="form-control" id="keterangan_pendlain" name="keterangan_pendlain">
							<input type="hidden" class="form-control" id="id_cf_pendlain" name="id_cf_pendlain">
							<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							<input type="hidden" class="form-control" id="naper_pendlain" name="naper_pendlain">
							<input type="hidden" class="form-control" id="naper_pendlain2" name="naper_pendlain2">
							<input type="hidden" class="form-control" id="kode_pendlain" name="kode_pendlain">
							<input type="hidden" class="form-control" id="jenis_pendlain" name="jenis_pendlain" value="pendapatan">
						</div>
						<div class="col-md-8 mb-4">
							<label for="nama_stnk" class="form-label">Sebesar</label>
							<input type="number" class="form-control" id="saldo_pendlain" name="saldo_pendlain">
						</div>
						<p>*Harap isi kembali kolom "Digunakan Untuk"</p>
					</div>
					<div class="modal-footer">
						<button id="close_cashpendlain" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button type="button" id="btn_edit_cashpendlain" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow lain pendapatan-->
	<div class="modal fade" id="deletecashpendlain" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashpendlain" id="textkode_cashpendlain" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashpendlain">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
		  
	<!-- Modal edit cashflow lain pengeluaran-->
	<div class="modal fade" id="editcashpenglain" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Pengeluaran Cashflow Lain</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_cashflowpenglain">
					<div class="modal-body">
						<div class="col-md-8 mb-4">
							<label for="dari" class="form-label">Menggunakan uang dari</label>
							<select class="form-control" aria-label="Default select example" id="koper_penglain" name="koper_penglain" onchange="return js_koper_penglain();">
								<option value=""></option>
								<option value="1.1.1">Kas</option>
								<option value="1.1.2">Tabungan</option>
								<option value="1.1.3">Deposito</option>
								<option value="1.1.4">Piutang</option>
								<option value="1.1.5">Peralatan</option>
								<option value="1.1.6">Persediaan Barang Usaha 1</option>
								<option value="1.1.12">Persediaan Barang Usaha 2</option>
								<option value="1.1.13">Persediaan Barang Usaha 3</option>
								<option value="1.1.7">Sewa Dibayar Dimuka</option>
								<option value="1.1.8">Lahan Garap</option>
								<option value="1.1.9">Gedung / Ruko</option>
								<option value="1.1.10">Kendaraan Operasional</option>
								<option value="1.1.11">Lain - Lain</option>
							</select>
						</div>
						<div class="col-md-8 mb-4">
							<label for="nopol" class="form-label">Digunakan Untuk</label>
							<select class="form-control" aria-label="Default select example" id="koper_penglain2" name="koper_penglain2" onchange="return js_koper_penglain2();">
								<option value=""></option>
								<?php
								foreach ($perkiraan->result() as $row) {
									echo "<option value='$row->kode_perkiraan'>$row->nama_perkiraan</option>";
								}
								?>
							</select>
						</div>
						<div class="col-md-12 mb-4">
							<label for="keterangan" class="form-label">Keterangan</label>
							<input type="text" class="form-control" id="keterangan_penglain" name="keterangan_penglain">
							<input type="hidden" class="form-control" id="id_cf_penglain" name="id_cf_penglain">
							<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							<input type="hidden" class="form-control" id="naper_penglain" name="naper_penglain">
							<input type="hidden" class="form-control" id="naper_penglain2" name="naper_penglain2">
							<input type="hidden" class="form-control" id="kode_penglain" name="kode_penglain">
							<input type="hidden" class="form-control" id="jenis_penglain" name="jenis_penglain" value="pengeluaran">
						</div>
						<div class="col-md-8 mb-4">
							<label for="saldo" class="form-label">Sebesar</label>
							<input type="number" class="form-control" id="saldo_penglain" name="saldo_penglain">
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" id="btn_edit_cashpenglain" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS cashflow lain pengeluaran-->
	<div class="modal fade" id="deletecashpenglain" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_cashpenglain" id="textkode_cashpenglain" value="">
						<input type="hidden" id="id_lb" name="id_lb" value="<?php echo $id_lb; ?>">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>
 
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_cashpenglain">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit condition-->
	<div class="modal fade" id="editcon" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Condition</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_con">
					<div class="modal-body">
						<div class="form-group row">
							<label for="kekuatan" class="col-sm-2 col-form-label">Kekuatan</label>
							<div class="col-sm-10">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
								<input type="hidden" class="form-control" id="id_con2" name="id_con">
								<textarea class="form-control" id="kekuatan2" name="kekuatan"></textarea>
							</div>
						</div>
						<div class="form-group row">
							<label for="kelemahan" class="col-sm-2 col-form-label">Kelemahan</label>
							<div class="col-sm-10">
								<textarea class="form-control" id="kelemahan2" name="kelemahan"></textarea>
							</div>
						</div>
						<div class="form-group row">
							<label for="peluang" class="col-sm-2 col-form-label">Peluang</label>
							<div class="col-sm-10">
								<textarea class="form-control" id="peluang2" name="peluang"></textarea>
							</div>
						</div>
						<div class="form-group row">
							<label for="ancaman" class="col-sm-2 col-form-label">Ancaman</label>
							<div class="col-sm-10">
								<textarea class="form-control" id="ancaman2" name="ancaman"></textarea>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button id="close_con" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_con" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS condition-->
	<div class="modal fade" id="deletecon" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_con" id="textkode_con" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus condition ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_con">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit collateral tanah-->
	<div class="modal fade" id="editcolta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Collateral Tanah</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_colta">
					<div class="modal-body">
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="jenis" class="form-label">Jenis</label>
								<input type="hidden" class="form-control" id="id_col22" name="id_col2">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
								<input type="text" class="form-control" id="jenis_collt" name="jenis_collt">
							</div>
							<div class="col-md-4 mb-4">
								<label for="nama" class="form-label">Nama Pemilik</label>
								<input type="text" class="form-control" id="nama2" name="nama">
							</div>
							<div class="col-md-4 mb-4">
								<label for="no_shm" class="form-label">No. SHM</label>
								<input type="text" class="form-control" id="no_shm2" name="no_shm">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="luas_t" class="form-label">Luas Tanah (M2)</label>
								<input type="number" class="form-control" id="luas_t2" name="luas_t" required>
							</div>
							<div class="col-md-4 mb-4">
								<label for="luas_b" class="form-label">Luas Bangunan (M2)</label>
								<input type="number" class="form-control" id="luas_b2" name="luas_b" required>
							</div>
							<div class="col-md-4 mb-4">
								<label for="harga_t2" class="form-label">Harga Tanah Pasar (Rp.)</label>
								<input type="number" class="form-control" id="harga_tdua" name="harga_t2" required placeholder="Harga per Meter">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="harga_b2" class="form-label">Harga Bangunan Pasar (Rp.)</label>
								<input type="number" class="form-control" id="harga_bdua" name="harga_b2" required placeholder="Harga per Meter">
							</div>
							<div class="col-md-4 mb-4">
								<label for="harga_t" class="form-label">Harga Tanah SPPT (Rp.)</label>
								<input type="number" class="form-control" id="harga_t-2" name="harga_t" required placeholder="Harga per Meter">
							</div>
							<div class="col-md-4 mb-4">
								<label for="harga_b" class="form-label">Harga Bangunan SPPT (Rp.)</label>
								<input type="number" class="form-control" id="harga_b-2" name="harga_b" required placeholder="Harga per Meter">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="tgl_ukur" class="form-label">Tgl Surat Ukur</label>
								<input type="date" class="form-control" id="tgl_ukur2" name="tgl_ukur">
							</div>
							<div class="col-md-4 mb-4">
								<label for="no_ukur" class="form-label">No. Surat Ukur</label>
								<input type="text" class="form-control" id="no_ukur2" name="no_ukur">
							</div>
							<div class="col-md-4 mb-4">
								<label for="milik" class="form-label">Kepemilikan</label>
								<input type="text" class="form-control" id="milik2" name="milik">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="ht" class="form-label">Nilai HT (Rp.)</label>
								<input type="number" class="form-control" id="ht2" name="ht" required>
							</div>
							<div class="col-md-4 mb-4">
								<label for="taksasi" class="form-label">Taksasi (%)</label>
								<input type="number" class="form-control" id="taksasi2" name="taksasi" required placeholder="Contoh : 70">
							</div>
						</div>
						<div class="col-md-12 mb-4">
							<label for="alamat" class="form-label">Alamat Pemilik</label>
							<textarea class="form-control" id="alamat2" name="alamat"></textarea>
						</div>
						<div class="col-md-12 mb-4">
							<label for="lokasi" class="form-label">Lokasi Jaminan</label>
							<textarea class="form-control" id="lokasi2" name="lokasi"></textarea>
						</div>
						<div class="col-md-12 mb-4">
							<label for="fisik_jaminan" class="form-label">Keterangan</label>
							<textarea class="form-control" id="fisik_jaminan2" name="fisik_jaminan" placeholder="Contoh : Sebidang tanah pertanian yang ......"></textarea>
						</div>
						<div class="col-md-12 mb-4">
							<label for="pertimbangan" class="form-label">Usulan</label>
							<textarea class="form-control" id="usulan2" name="usulan"></textarea>
						</div>
						<!-- edit tambah verifikasi -->
														<!-- Label umum -->
<div class="mb-3">
    <label class="form-label">Informasi Verifikasi Harga Tanah*</label>
</div>

<!-- Baris 1 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm11" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm011" name="nm11">
    </div>
    <div class="col-md-6">
        <label for="al11" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al011" name="al11">
    </div>
    <div class="col-md-3">
        <label for="hp11" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp011" name="hp11">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan00" class="form-label">Keterangan*</label>
    <input type="text" class="form-control" id="keterangan011" name="keterangan00">
</div>

<!-- Baris 2 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm22" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm022" name="nm22">
    </div>
    <div class="col-md-6">
        <label for="al22" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al022" name="al22">
    </div>
    <div class="col-md-3">
        <label for="hp22" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp022" name="hp22">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan11" class="form-label">Keterangan*</label>
    <input type="text" class="form-control" id="keterangan022" name="keterangan11">
</div>

<!-- Baris 3 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm33" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nm033" name="nm33">
    </div>
    <div class="col-md-6">
        <label for="al33" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="al033" name="al33">
    </div>
    <div class="col-md-3">
        <label for="hp33" class="form-label">Tlp./HP</label>
        <input type="text" class="form-control" id="hp033" name="hp33">
    </div>
</div>
<div class="mb-4">
    <label for="keterangan22" class="form-label">Keterangan*</label>
    <input type="text" class="form-control" id="keterangan033" name="keterangan22">
</div>

<!--EDIT PENILAIAN KJJP -->
<div class="mb-3">
    <label class="form-label">Penilaian KJJP*</label>
</div>

<!-- Baris 1 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp1" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp11" name="nm_kjjp1">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan1" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan11" name="nm_agunan1">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar1" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar11" name="nm_npasar1">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid1" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid11" name="nm_nliquid1">
	</div>
</div>


<!-- Baris 2 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp2" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp22" name="nm_kjjp2">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan2" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan22" name="nm_agunan2">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar2" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar22" name="nm_npasar2">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid2" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid22" name="nm_nliquid2">
	</div>
</div>

<!-- Baris 3 -->
<div class="row mb-3">
    <div class="col-md-3">
        <label for="nm_kjjp3" class="form-label">Nama KJJP</label>
        <input type="text" class="form-control" id="nm_kjjp33" name="nm_kjjp3">
    </div>
    <div class="col-md-3">
        <label for="nm_agunan3" class="form-label">Agunan</label>
        <input type="text" class="form-control" id="nm_agunan33" name="nm_agunan3">
    </div>
    <div class="col-md-3">
        <label for="nm_npasar3" class="form-label">Nilai Pasar</label>
        <input type="number" class="form-control" id="nm_npasar33" name="nm_npasar3">
    </div>
	<div class="col-md-3">
    	<label for="nm_nliquid3" class="form-label">Nilai Liquidasi</label>
    	<input type="number" class="form-control" id="nm_nliquid33" name="nm_nliquid3">
	</div>
</div>


	</div>
					
				

					
					<div class="modal-footer">
						<button id="close_collt" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button type="button" id="btn_edit_colta" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS collateral tanah-->
	<div class="modal fade" id="deletecolta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_colta" id="textkode_colta" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_colta">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit collateral kendaraan-->
	<div class="modal fade" id="editcolken" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Collateral Kendaraan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_colken">
					<div class="modal-body">
						<div class="row">
							<div class="col-md-3 mb-4">
								<label for="status" class="form-label">Roda</label>
								<select class="form-control" aria-label="Default select example" id="roda2" name="roda">
									<option value=""></option>
									<option value="2 (Dua)">2</option>
									<option value="4 (Empat)">4</option>
									<option value="6 (Enam)">6</option>
									<option value="8 (Delapan)">8</option>
								</select>
							</div>
							<div class="col-md-3 mb-4">
								<label for="nopol" class="form-label">Nomor Polisi</label>
								<input type="hidden" class="form-control" id="id_col2" name="id_col">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
								<input type="text" class="form-control" id="nopol2" name="nopol">
							</div>
							<div class="col-md-3 mb-4">
								<label for="nama_stnk" class="form-label">Nama di STNK</label>
								<input type="text" class="form-control" id="nama_stnk2" name="nama_stnk">
							</div>
							<div class="col-md-3 mb-4">
								<label for="tahun" class="form-label">Tahun</label>
								<input type="year" class="form-control" id="tahun2" name="tahun">
							</div>
						</div>
						<div class="row">
							<div class="col-md-3 mb-4">
								<label for="silinder" class="form-label">Isi Silinder</label>
								<input type="text" class="form-control" id="silinder2" name="silinder">
							</div>
							<div class="col-md-3 mb-4">
								<label for="no_rangka" class="form-label">No. Rangka</label>
								<input type="text" class="form-control" id="no_rangka2" name="no_rangka">
							</div>
							<div class="col-md-3 mb-4">
								<label for="no_mesin" class="form-label">No. Mesin</label>
								<input type="text" class="form-control" id="no_mesin2" name="no_mesin">
							</div>
							<div class="col-md-3 mb-4">
								<label for="no_bpkb" class="form-label">No. BPKB</label>
								<input type="text" class="form-control" id="no_bpkb2" name="no_bpkb">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="type" class="form-label">Merk / Type</label>
								<input type="text" class="form-control" id="type2" name="type">
							</div>
							<div class="col-md-4 mb-4">
								<label for="jenis" class="form-label">Jenis / Model</label>
								<input type="text" class="form-control" id="jenis2_colken" name="jenis">
							</div>
							<div class="col-md-4 mb-4">
								<label for="warna" class="form-label">Warna</label>
								<input type="text" class="form-control" id="warna2" name="warna">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-4">
								<label for="taksiran" class="form-label">Harga Pasaran</label>
								<input type="number" class="form-control" id="taksiran2" name="taksiran" required>
							</div>
							<div class="col-md-4 mb-4">
								<label for="nl" class="form-label">NL</label>
								<input type="number" class="form-control" id="nl2" name="nl">
							</div>
							<div class="col-md-4 mb-4">
								<label for="milik" class="form-label">Hak Milik</label>
								<input type="text" class="form-control" id="milik2_colken" name="milik">
							</div>
							<div class="col-md-4 mb-4">
								<label for="taksasi" class="form-label">Taksasi (%)</label>
								<input type="number" class="form-control" id="persentase2" name="persentase" required placeholder="Contoh : 70">
							</div>
						</div>
						<div class="col-md-12 mb-4">
							<label for="alamat" class="form-label">Alamat Pemilik</label>
							<textarea class="form-control" id="alamat2_colken" name="alamat"></textarea>
						</div>
						<div class="col-md-12 mb-4">
							<label for="kondisi" class="form-label">Usulan</label>
							<textarea class="form-control" id="usulan2_colken" name="usulan"></textarea>
						</div>
					</div>
					<div class="modal-footer">
						<button id="close_collk" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button type="button" id="btn_edit_colken" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS collateral kendaraan-->
	<div class="modal fade" id="deletecolken" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_colken" id="textkode_colken" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_colken">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit realisasi-->
	<div class="modal fade" id="editreal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">realisasi</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>                                        
                <form id="form_real">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="oleh" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="oleh2" name="oleh">
                                <input type="hidden" class="form-control" id="id_lb2" name="id_lb">
                                <input type="hidden" class="form-control" id="id_real2" name="id_real">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="sebagai" class="form-label">Sebagai</label>
                                <input type="text" class="form-control" id="sebagai2" name="sebagai">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
						<button id="close_real" data-dismiss="modal" class="btn btn-danger">Batal</button>
                        <button type="button" id="btn_edit_real" class="btn btn-success">Simpan</button>
                    </div>
                </form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS realisasi-->
	<div class="modal fade" id="deletereal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_real" id="textkode_real" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_real">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- Modal edit usulan-->
	<div class="modal fade" id="editusul" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Usulan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="form_usul">
					<div class="modal-body">
						<div class="row">
							<div class="col-md-3 mb-4">
								<label for="character" class="form-label">Character</label>
								<input type="text" class="form-control" id="character2" name="character">
								<input type="hidden" class="form-control" id="id_usulan2" name="id_usulan">
								<input type="hidden" class="form-control" id="id_lb2" name="id_lb">
							</div>
							<div class="col-md-3 mb-4">
								<label for="capacity" class="form-label">Capacity</label>
								<input type="text" class="form-control" id="capacity2" name="capacity">
							</div>
							<div class="col-md-3 mb-4">
								<label for="capital" class="form-label">Capital</label>
								<input type="text" class="form-control" id="capital2" name="capital">
							</div>
							<div class="col-md-3 mb-4">
								<label for="coe" class="form-label">Condition</label>
								<input type="text" class="form-control" id="coe2" name="coe">
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-md-3 mb-4">
								<label for="collateral" class="form-label">Collateral</label>
								<input type="text" class="form-control" id="collateral2" name="collateral">
							</div>
							<!-- <div class="col-md-4 mb-4">
								<label for="realisasi" class="form-label">Tanggal Ralisasi</label>
								<input type="date" class="form-control" id="realisasi2" name="realisasi" readonly>
							</div> -->
                            <div class="col-md-5 mb-4">
                                <label for="plafond" class="form-label">Plafond</label>
                                <input type="number" class="form-control" id="plafonddua" name="plafond_usulan">
                            </div>
							<div class="col-md-4 mb-4">
								<label for="waktu" class="form-label">Jangka Waktu (Bln)</label>
								<input type="number" class="form-control" id="waktu2" name="waktu">
							</div>
							<div class="col-md-4 mb-4">
								<label for="angbul" class="form-label">Angsuran Per Bulan</label>
								<input type="number" class="form-control" id="angbul2" name="angbul">
							</div>
						</div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="bunga" class="form-label">Bunga</label>
                                <input type="text" class="form-control" id="bunga2" name="bunga">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="provisi" class="form-label">Provisi (%)</label>
                                <input type="number" class="form-control" id="provisi2" name="provisi" placeholder="Contoh : 0.5" step="0.1" min="0" max="10">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="administrasi" class="form-label">Administrasi (%)</label>
                                <input type="number" class="form-control" id="administrasi2" name="administrasi" placeholder="Contoh : 0.75" step="0.1" min="0" max="10">
                            </div>
                        </div>          
                        <hr>  
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="asuransi" class="form-label">Asuransi</label>
                                <input type="text" class="form-control" id="asuransi2" name="asuransi">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="materai" class="form-label">Materai</label>
                                <input type="text" class="form-control" id="materai2" name="materai">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="apht" class="form-label">APHT</label>
                                <input type="text" class="form-control" id="apht2" name="apht">
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="skmht" class="form-label">SKMHT</label>
                                <input type="text" class="form-control" id="skmht2" name="skmht">
                            </div>                                   
                            <div class="col-md-4 mb-4">
                                <label for="titipan" class="form-label">Biaya SKMHT ke APHT</label>
                                <input type="text" class="form-control" id="titipan2" name="titipan">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="fiduciare" class="form-label">Fiduciare Didaftarkan</label>
                                <input type="text" class="form-control" id="fiduciare2" name="fiduciare">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="legalisasi" class="form-label">Legalisasi</label>
                                <input type="text" class="form-control" id="legalisasi2" name="legalisasi">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="roya" class="form-label">Roya</label>
                                <input type="text" class="form-control" id="roya2" name="roya">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="lainnya" class="form-label">Lain -lain</label>
                                <input type="text" class="form-control" id="lainnya2" name="lainnya">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="notaris" class="form-label">Notaris</label>
                                <input type="text" class="form-control" id="notaris2" name="notaris">
                            </div>
                        </div>
					</div>
					<div class="modal-footer">
						<button id="close_usul" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button type="button" id="btn_edit_usul" class="btn btn-success">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL EDIT-->

	<!--MODAL HAPUS usulan-->
	<div class="modal fade" id="deleteusul" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_usul" id="textkode_usul" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus data ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_usul">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->

	<!-- JS untuk mengambil data perkiraan -->
    <script>

        //cashflow pendapatan
        function nama_p() {
            var kode_perkiraan = document.getElementById('kode_perkiraan').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function nama_p2() {
            var kode_perkiraan2 = document.getElementById('kode_perkiraan2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow pengeluaran
        function perkiraan() {
            var kode_perkiraanp = document.getElementById('kode_perkiraanp').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraanp,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraanp').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraanp').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function perkiraan2() {
            var kode_perkiraanp2 = document.getElementById('kode_perkiraanp2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraanp2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraanp2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraanp2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow pendapatan sesudah
        function c_pendapatan() {
            var kode_perkiraan = document.getElementById('kode_perkiraan_cp').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_cp').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_cp').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function c_pendapatan2() {
            var kode_perkiraan2 = document.getElementById('kode_perkiraan_cp2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_cp2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_cp2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow pengeluaran sesudah
        function c_pengeluaran() {
            var kode_perkiraan = document.getElementById('kode_perkiraan_cpe').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_cpe').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_cpe').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function c_pengeluaran2() {
            var kode_perkiraan2 = document.getElementById('kode_perkiraan_cpe2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_cpe2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_cpe2').value = val.nama_perkiraan;

                    });
                }
            });

        }

		//cashflow hutang
		function hutangp() {
			var kode_perkiraan = document.getElementById('kode_perkiraan_hutang').value;
			$.ajax({
				url: "<?php echo base_url(); ?>test/cari",
				data: '&kode_perkiraan=' + kode_perkiraan,
				success: function(data) {
					var hasil = JSON.parse(data);

					$.each(hasil, function(key, val) {

						document.getElementById('kode_perkiraan_hutang').value = val.kode_perkiraan;
						document.getElementById('nama_perkiraan_hutang').value = val.nama_perkiraan;

					});
				}
			});

		}

		function hutangp2() {
			var kode_perkiraan2 = document.getElementById('kode_perkiraan_hutang2').value;
			$.ajax({
				url: "<?php echo base_url(); ?>test/cari",
				data: '&kode_perkiraan=' + kode_perkiraan2,
				success: function(data) {
					var hasil = JSON.parse(data);

					$.each(hasil, function(key, val) {

						document.getElementById('kode_perkiraan_hutang2').value = val.kode_perkiraan;
						document.getElementById('nama_perkiraan_hutang2').value = val.nama_perkiraan;

					});
				}
			});

		}
		
        //cashflow pendapatan lain
        function c_pendapatanlain() {
            var kode_perkiraan = document.getElementById('kode_perkiraan_pendlain').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_pendlain').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_pendlain').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function c_pendapatanlain2() {
            var kode_perkiraan2 = document.getElementById('kode_perkiraan_pendlain2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_pendlain2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_pendlain2').value = val.nama_perkiraan;

                    });
                }
            });

        }

        //cashflow pengeluaran sesudah
        function c_pengeluaranlain() {
            var kode_perkiraan = document.getElementById('kode_perkiraan_penglain').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_penglain').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_penglain').value = val.nama_perkiraan;

                    });
                }
            });

        }

        function c_pengeluaranlain2() {
            var kode_perkiraan2 = document.getElementById('kode_perkiraan_penglain2').value;
            $.ajax({
                url: "<?php echo base_url(); ?>test/cari",
                data: '&kode_perkiraan=' + kode_perkiraan2,
                success: function(data) {
                    var hasil = JSON.parse(data);

                    $.each(hasil, function(key, val) {

                        document.getElementById('kode_perkiraan_penglain2').value = val.kode_perkiraan;
                        document.getElementById('nama_perkiraan_penglain2').value = val.nama_perkiraan;

                    });
                }
            });

        }
		
    </script>

    <script src="<?php echo base_url(); ?>assets/ajax.js"></script>
    <script src="<?php echo base_url(); ?>assets/bootstrap.js"></script>
    <script src="<?php echo base_url(); ?>assets/jquery.min.js"></script>

</div>

</div>

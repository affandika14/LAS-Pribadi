<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <!-- Button modal Latar Belakang -->
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#lb">
        Tambah
    </button>
    <hr>

    <div class="card shadow mb-4">
        <div class="card-body">
			<div id="reload">
				<!-- <table class="table table-sm" id="dataLb"> -->
				<table class="table table-sm" id="dataTable">
					<thead class="thead-dark">
						<tr>
							<th scope="col">No</th>
							<th scope="col">Nama</th>
							<th scope="col">Alamat</th>
							<th scope="col">No Hp</th>
							<th scope="col">Keterangan</th>
							<th scope="col">Aksi</th>
						</tr>
					</thead>
					<tbody id="show_data_perorangan">
					<?php 
						$no = 1;
						foreach($query->result() as $row){
							echo "
							<tr>  
								<td>".$no."</td>
								<td>".$row->nama."</td>
								<td>Rp. ".$row->alamat."</td>
								<td>".$row->no_hp."</td>                     
								<td>".$row->keterangan."</span></td>
								<td>
									<a href='javascript:;' class='btn btn-warning btn-sm item_edit_data' data=".$row->id_daper."><i class='fas fa-edit'></i></a>    
									<a href='javascript:;' class='btn btn-danger btn-sm item_hapus_latar_belakang' data=".$row->id_daper."><i class='fas fa-trash'></i></a>
								</td>					
							</tr>"; $no++;
						} 
					?>
					</tbody>
				</table>
			</div>
        </div>
    </div>

    <!-- Modal LB-->
    <div class="modal fade" id="lb" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Data Perorangan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_lb" method="post" action="<?php echo base_url('kredit/add_data_perorangan'); ?>">
                    <div class="modal-body">
                        <div class="col-md-8 mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="hidden" class="form-control" id="id_daper" name="id_daper">
                            <input type="text" class="form-control" id="nama" name="nama">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat"></textarea>
                        </div>
                        <div class="col-md-8 mb-3">
							<label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp">
                        </div>
						<div class="col-md-12 mb-3">
							<label for="keterangan" class="form-label">Keterangan</label>
							<textarea class="form-control" id="keterangan" name="keterangan"></textarea>
						</div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal edit-->
    <div class="modal fade" id="modal_edit_data" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Input Data</h5>
                    <button type="button" id="close_lb" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
					<form id="form_lb">
						<div class="modal-body">
						<div class="col-md-8 mb-3">
                            <label for="nama" class="form-label">Nama</label>
							<input type="hidden" class="form-control" id="id_daper2" name="id_daper">
                            <input type="text" class="form-control" id="nama2" name="nama">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat2" name="alamat"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
							<label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp2" name="no_hp">
                        </div>
						<div class="col-md-12 mb-3">
							<label for="keterangan" class="form-label">Keterangan</label>
							<textarea class="form-control" id="keterangan2" name="keterangan"></textarea>
						</div>

						</div>
						<div class="modal-footer">
						<button id="close_lb" data-dismiss="modal" class="btn btn-danger">Batal</button>
						<button id="btn_edit_data" class="btn btn-primary">Simpan</button>
						</div>
					</form>
            </div>
        </div>
    </div>

	<!--MODAL HAPUS -->
	<div class="modal fade" id="deletelb" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Hapus Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
				</div>
				<form class="form-horizontal">
					<div class="modal-body">

						<input type="hidden" name="kode_lb" id="textkode_lb" value="">
						<div class="alert alert-warning">
							<p>Apakah Anda yakin mau menghapus riwayat ini?</p>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
						<button class="btn btn-danger" id="btn_hapus_lb">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!--END MODAL HAPUS-->
	
	<!-- JS untuk menyimpan data ke database dan reset form -->
    <script type="text/javascript">

		//latar belakang
		$(document).ready(function() {
			
			//GET edit latar belakang
			$('#show_data_perorangan').on('click', '.item_edit_data', function() {
				var id = $(this).attr('data');
				$.ajax({
					type: "GET",
					url: "<?php echo base_url('DataPerorangan/edit_data_perorangan') ?>",
					dataType: "JSON",
					data: {
						id: id
					},
					success: function(dataperorangan) {
						$.each(dataperorangan, function(id_daper, nama, alamat, no_hp, keterangan, kantor_kas) {
							$('#modal_edit_data').modal('show');
							$('[name="id_daper"]').val(dataperorangan.id_daper);
							$('[name="nama"]').val(dataperorangan.nama);
							$('[name="alamat"]').val(dataperorangan.alamat);
							$('[name="no_hp"]').val(dataperorangan.no_hp);
							$('[name="keterangan"]').val(dataperorangan.keterangan);
							$('[name="kantor_kas"]').val(dataperorangan.kantor_kas);
						});
					}
				});
				return false;
			});
			
			//Update latar Belakang
			$('#btn_edit_data').on('click', function() {
				var id_daper = $('#id_daper2').val();
				var nama = $('#nama2').val();
				var alamat = $('#alamat2').val();
				var no_hp = $('#no_hp2').val();
				var keterangan = $('#keterangan2').val();
				var kantor_kas = $('#kantor_kas2').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('kredit/update_latar_belakang') ?>",
					dataType: "text",
					data: {
						id_daper: id_daper,
						nama: nama,
						alamat: alamat,
						no_hp: no_hp,
						keterangan: keterangan,
						kantor_kas: kantor_kas,
					},
					success: function(data) {
						document.getElementById("form_lb").reset();
						$('#edit_latar_belakang').modal('hide');
						location.reload();
					}
				});
				return false;
			});

			//GET HAPUS
			$('#show_data_perorangan').on('click', '.item_hapus_latar_belakang', function() {
				var id = $(this).attr('data');
				$('#deletelb').modal('show');
				$('[name="kode_lb"]').val(id);
			});

			//Hapus latar belakang
			$('#btn_hapus_lb').on('click', function() {
				var kode = $('#textkode_lb').val();
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('kredit/destroy_latar_belakang') ?>",
					dataType: "JSON",
					data: {
						kode: kode
					},
					success: function(data) {
						$('#deletelb').modal('hide');
						location.reload();
					}
				});
				return false;
			});
			
			$('#close_lb').on('click', function() {
				document.getElementById("form_lb").reset();
			})
		});

    </script>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

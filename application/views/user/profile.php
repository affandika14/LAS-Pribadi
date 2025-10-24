<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>
<!-- 
    <div class="row">
        <div class="col-lg-6">
		<?= $this->session->flashdata('message'); ?>
        </div>
    </div>

    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="img-fluid rounded-start">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?= $user['name']; ?></h5>
                    <p class="card-text"><?= $user['email']; ?></p>
                    <p class="card-text"><small class="text-muted">Terdaftar Sejak <?= date('d M Y',$user['date_created']); ?></small></p>
                </div>
            </div>
        </div>
    </div> -->

	<div class="row">

		<!-- NAMA -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-primary shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
								NAMA</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $user['name']; ?></div>
						</div>
						<!-- <div class="col-auto">
							<i class="fas fa-user-tag fa-2x text-gray-300"></i>
						</div> -->
					</div>
				</div>
			</div>
		</div>

		<!-- Email -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-success shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
								Email</div>
							<div class="h7 mb-0 font-weight-bold text-gray-800"><?= $user['email']; ?></div>
						</div>
						<!-- <div class="col-auto">
							<i class="fas fa-envelope fa-2x text-gray-300"></i>
						</div> -->
					</div>
				</div>
			</div>
		</div>

		<!-- Terdaftar -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-warning shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
								Terdaftar</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800"><?= date('d M Y',$user['date_created']); ?></div>
						</div>
						<!-- <div class="col-auto">
							<i class="fas fa-calendar fa-2x text-gray-300"></i>
						</div> -->
					</div>
				</div>
			</div>
		</div>

		<?php
			if ($user['role_id'] == 2) {
		?>		
			<!-- Data -->
			<div class="col-xl-3 col-md-6 mb-4">
				<div class="card border-left-danger shadow h-100 py-2">
					<div class="card-body">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
									Total Plafond</div>
									
									<?php
										$plafon_akan_dijumlah = [];

if (!empty($query)) {
	foreach ($query as $data) {
		if (isset($data->plafon)) {
			$plafon_akan_dijumlah[] = $data->plafon;
		}
	}
}

// Hitung total hanya jika data tersedia
$total_plafon = !empty($plafon_akan_dijumlah) ? array_sum($plafon_akan_dijumlah) : 0;
?>				
									
								<div class="h5 mb-0 font-weight-bold text-gray-800">Rp. <?= number_format($total_plafon); ?></div>
							</div>
							<!-- <div class="col-auto">
								<i class="fas fa-calendar fa-2x text-gray-300"></i>
							</div> -->
						</div>
					</div>
				</div>
			</div>
			
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">APA YANG BARU ?</h6>
				</div>
				<div class="card-body">
					<div class="text-xs font-weight-bold text-danger mb-1">
						<h3>- Penambahan Form SLIK pada capacity.</h3>
						<h3>- Penambahan keterangan nilai likuidasi pada collateral kendaraan (otomatis).</h3>
						<h3>- Penambahan total ht pada collateral tanah (otomatis).</h3>
						<h3>* Untuk mencetak collateral harus mengisi usulan.</h3>
						<h3>* Penambahan Kolom Usulan untuk angsuran per bulan.</h3>
						<h3>- Penambahan kolom keterangan untuk Informasi Karakter.</h3>
						<h3>- Fitur penguncian pengeluaran pada cashflow/capital sesuai dengan range margin.</h3>
						<h3>- Integrasi Capital dengan word usulan.</h3>
						<h3>- Penambahan Harga Penilaian KJJP.</h3>
						<h3>- Penambahan Informasi Verifikasi Harga Tanah.</h3>
					</div>
				</div>
			</div>
		<?php
			}else
		?>

	</div>

</div>

</div>

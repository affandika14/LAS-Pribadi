<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>
    <hr>

	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-hover" id="dataTable">
					<thead class="thead-dark">
						<tr>
							<th scope="col">No</th>
							<th scope="col">Nama AO</th>
							<th scope="col">Nama Debitur</th>
							<th scope="col">Plafond</th>
							<th scope="col">Tgl</th>
							<th scope="col">Status</th>
						</tr>
					</thead>
					<tbody id="show_data_latar_belakang">
						<?php 
							$no = 1;
							foreach($query->result() as $row){
								echo "
								<tr>  
                                	<td>".$no."</td>
									<td>".$row->nama_ao."</td>
									<td>".$row->nama_debitur."</td>
									<td>Rp. ".number_format($row->plafon)."</td>
									<td>".$row->tgl_permohonan."</td>                     
									<td><span class='badge badge-success'>".$row->status."</span></td>				
								</tr>"; $no++;
							} 
						?>
					</tbody>
				</table>
			</div>
        </div>
    </div>

	

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

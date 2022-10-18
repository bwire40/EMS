<?php $this->view('includes/header') ?>
<!-- branch name -->
<title><?= Auth::getBranch_name() ?></title>

<!-- Loader starts-->
<!-- <div class="loader-wrapper">
	<div class="theme-loader"></div>
</div> -->
<!-- Loader ends-->
<!-- page-wrapper Start-->
<div class="page-wrapper compact-sidebar" id="pageWrapper">
	<!-- navbar -->
	<?php $this->view('includes/nav') ?>
	<!-- Page Body Start-->
	<div class="page-body-wrapper sidebar-icon">
		<!-- Page Sidebar Start-->
		<?php $this->view('includes/sidenav') ?>
		<!-- Page Sidebar Ends-->
		<div class="page-body">
			<div class="container-fluid p-4 m-5" style="max-width: 1000px;">
				<?php $this->view('includes/crumbs', ['crumbs' => $crumbs]) ?>

				<h5>branches</h5>
				<div class="card-group justify-content-center">
					<table class="table table-striped table-hover">
						<tr>
							<th></th>
							<th>branch</th>
							<th>Created by</th>
							<th>Date</th>
							<th>
								<a href="<?= ROOT ?>/branches/add">
									<button class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>Add New</button>
								</a>
							</th>
						</tr>
						<?php if ($rows) : ?>

							<?php foreach ($rows as $row) : ?>

								<tr>
									<td><button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i></button></td>
									<td><?= $row->branch ?></td>
									<td><?= $row->user->firstname ?> <?= $row->user->lastname ?></td>
									<td><?= get_date($row->date) ?></td>

									<td>
										<a href="<?= ROOT ?>/branches/edit/<?= $row->id ?>">
											<button class="btn-sm btn btn-info text-white"><i class="fa fa-edit"></i></button>
										</a>

										<a href="<?= ROOT ?>/branches/delete/<?= $row->id ?>">
											<button class="btn-sm btn btn-danger"><i class="fa fa-trash-alt"></i></button>
										</a>

										<a href="<?= ROOT ?>/switch_branch/<?= $row->id ?>">
											<button class="btn-sm btn btn-success">Switch to<i class="fa fa-chevron-right"></i></button>
										</a>
									</td>

								</tr>

							<?php endforeach; ?>
						<?php else : ?>
							<h4>No branches were found at this time</h4>
						<?php endif; ?>

					</table>

				</div>



			</div>
		</div>
	</div>
</div>


<?php $this->view('includes/footer') ?>
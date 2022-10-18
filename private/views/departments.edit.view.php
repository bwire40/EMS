<?php $this->view('includes/header') ?>
<!-- branch name -->
<title><?= Auth::getBranch_name() ?></title>

<!-- Loader starts-->
<div class="loader-wrapper">
	<div class="theme-loader"></div>
</div>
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
			<div class="container-fluid p-4 shadow mx-auto" style="max-width: 1000px;">
				<?php $this->view('includes/crumbs', ['crumbs' => $crumbs]) ?>

				<?php if ($row) : ?>
					<div class="card-group justify-content-center">


						<form method="post">
							<h3>Edit Department</h3>

							<?php if (count($errors) > 0) : ?>
								<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
									<strong>Errors:</strong>
									<?php foreach ($errors as $error) : ?>
										<br><?= $error ?>
									<?php endforeach; ?>
									<span type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</span>
								</div>
							<?php endif; ?>

							<input autofocus class="form-control" value="<?= get_var('department', $row[0]->department) ?>" type="text" name="department" placeholder="department Name"><br><br>
							<input class="btn btn-primary float-end" type="submit" value="Save">

							<a href="<?= ROOT ?>/departments">
								<input class="btn btn-danger" type="button" value="Cancel">
							</a>
						</form>

					</div>
				<?php else : ?>

					<div style="text-align: center;">
						<h3>That class was not found!</h3>
						<div class="clearfix"></div>
						<br><br>
						<a href="<?= ROOT ?>/departments">
							<input class="btn btn-danger" type="button" value="Cancel">
						</a>
					</div>
				<?php endif; ?>



			</div>
		</div>
	</div>
</div>


<?php $this->view('includes/footer') ?>
<?php $this->view('includes/header') ?>
<title>Sign In!</title>
<div class="custom--form container-fluid p-0" style="overflow: hidden;">
	<img src="<?= ROOT ?>/assets/back1.jpg" class="back--img opacity-50" />
	<div class="form--container p-4 mx-auto mt-5 shadow rounded" style="margin-top: 50px;width:100%;max-width: 340px;">
		<form method="post">
			<img src="<?= ROOT ?>/assets/logo.png" class="d-block p-4 mx-auto rounded border border-warning" alt="logo" style="width: 80%;">

			<?php if (count($errors) > 0) : ?>
				<div class="alert alert-danger m-2 alert-dismissible fade show" role="alert">
					<strong>Errors:</strong>
					
					<?php foreach ($errors as $error) : ?>
						<p class="fw-light"><?= $error ?>!</p>
					<?php endforeach; ?>
					<button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>

			<div class="form-group m-2">
				<div class="container">
					<div class="row">
						<div class="col-2">
							<i class="fa-solid fa-user col-3 fs-2"></i>
						</div>
						<div class="col-10">
							<input class="form-control" value="<?= get_var('email') ?>" type="email" name="email" placeholder="Email" autofocus autocomplete="off">
						</div>
					</div>
				</div>
			</div>

			<div class="form-group m-2">
				<div class="container">
					<div class="row">
						<div class="col-2">
							<i class="fa-solid fa-unlock fs-2"></i>
						</div>
						<div class="col-10">
							<input class="form-control" value="<?= get_var('password') ?>" type="password" name="password" placeholder="Password">
						</div>
					</div>
				</div>
			</div>

			<div class="form-group m-2">
				<button class="btn btn-primary" style="width:100%;">Login</button>
			</div>
			<div class="form-group m-2">
				<h5>Forgot password?<a href="http://">Reset</a></h5>
			</div>
		</form>
	</div>

</div>

<?php $this->view('includes/footer') ?>
<?php $this->view('includes/header') ?>
<title>Add User</title>

<div class="container px-5">

	<div class="row">
		<div class="col-md-5">
			<!-- form -->
			<div class="mx-auto" style="margin-top: 50px;width:100%;max-width: 500px;">
				<form method="post" class="p-2">

					<img src="<?= ROOT ?>/assets/logo.png" class="d-block mx-auto" style="width:40%;">
					<h2 class="text-center text-warning fw-bold opacity-75"><?= Auth::getSchool_name() ?></h2>
					<hr>
					<!-- <h3>Add User</h3> -->
					<?php if (count($errors) > 0) : ?>
						<div class="alert alert-warning m-2 alert-dismissible fade show" role="alert">
							<strong>Errors:</strong>
							<?php foreach ($errors as $error) : ?>
								<br><?= $error ?>
							<?php endforeach; ?>
							<button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					<?php endif; ?>

					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-user text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 border-0 border-bottom border-3 form-control" value="<?= get_var('firstname') ?>" type="firstname" name="firstname" placeholder="First Name">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-user text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 border-0 border-bottom border-3 form-control" value="<?= get_var('lastname') ?>" type="lastname" name="lastname" placeholder="Last Name">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-envelope text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 border-0 border-bottom border-3 form-control" value="<?= get_var('email') ?>" type="email" name="email" placeholder="Email">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-envelope text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 border-0 border-bottom border-3 form-control" value="<?= get_var('email') ?>" type="email" name="email" placeholder="Email">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-person-half-dress text-warning col-3"></i>
								</div>
								<div class="col-10">
									<select class="my-2 border-0 border-bottom border-3 form-control" name="gender">
										<option <?= get_select('gender', '') ?> value="">--Select a Gender--</option>
										<option <?= get_select('gender', 'male') ?> value="male">Male</option>
										<option <?= get_select('gender', 'female') ?> value="female">Female</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-ranking-star text-warning col-3"></i>
								</div>
								<div class="col-10">
									<?php if ($mode == 'students') : ?>
										<input type="hidden" value="student" name="rank">
									<?php else : ?>
										<select class="my-2 border-0 border-bottom border-3 form-control" name="rank">
											<option <?= get_select('rank', '') ?> value="">--Select a Rank--</option>
											<option <?= get_select('rank', 'student') ?> value="student">Student</option>
											<option <?= get_select('rank', 'reception') ?> value="reception">Reception</option>
											<option <?= get_select('rank', 'lecturer') ?> value="lecturer">Lecturer</option>
											<option <?= get_select('rank', 'admin') ?> value="admin">Admin</option>

											<?php if (Auth::getRank() == 'super_admin') : ?>
												<option <?= get_select('rank', 'super_admin') ?> value="super_admin">Super Admin</option>
											<?php endif; ?>

										</select>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-lock text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 form-control border-0 border-bottom border-3" value="<?= get_var('password') ?>" type="text" name="password" placeholder="Password">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center align-items-center">
								<div class="col-2">
									<i class="fa-solid fa-lock text-warning col-3"></i>
								</div>
								<div class="col-10">
									<input class="my-2 form-control border-0 border-bottom border-3" value="<?= get_var('password2') ?>" type="text" name="password2" placeholder="Retype Password">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="container">
							<div class="row d-flex justify-content-center py-3 align-items-center">
								<div class="col-6">
									<button class="btn btn-warning shadow float-end rounded" style="width: 100%;">Add User</button>
								</div>
								<div class="col-6">
									<?php if ($mode == 'students') : ?>
										<a href="<?= ROOT ?>/students">
											<button type="button" class="btn shadow btn-md btn-secondary rounded" style="width: 100%;">Cancel</button>
										</a>
									<?php else : ?>
										<a href="<?= ROOT ?>/users">
											<button type="button" class="btn shadow btn-md btn-secondary rounded" style="width: 100%;">Cancel</button>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
			<!-- form end -->
		</div>
		<div class="col-md-7 border mt-5 py-5 d-flex justify-content-center align-items-center">
			<img src="<?= ROOT ?>/assets/honey.jpg" class="d-block p-4 mx-auto rounded-circle" alt="logo" style="width: 80%;">
		</div>
	</div>

</div>

<?php $this->view('includes/footer') ?>
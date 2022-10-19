<?php $this->view('includes/header') ?>
<!-- Branch name -->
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

					<div class="row">
						<center>
							<h4><?= esc(ucwords($row->task)) ?></h4>
						</center>
						<table class="table table-hover table-striped table-bordered">
							<tr>
								<th>Created by:</th>
								<td><?= esc($row->user->firstname) ?> <?= esc($row->user->lastname) ?></td>
								<th>Date Created:</th>
								<td><?= get_date($row->date) ?></td>
								<td>
									<a href="<?= ROOT ?>/single_department/<?= $row->department_id ?>?tab=departments">
										<button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i>View Department</button>
									</a>

									<a href="<?= ROOT ?>/single_task/<?= $row->task_id ?>?tab=scores">
										<button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i>Employee Score</button>
									</a>


								</td>
							</tr>

							<?php $active = $row->disabled ? "No" : "Yes"; ?>
							<tr>
								<td>
									<b>Published:</b> <?= $active ?><br>

									<?php

									$btntext = 'Unpublish';
									$btncolor = 'btn-primary';
									if ($row->disabled) {
										$btntext = 'Publish';
										$btncolor = 'btn-secondary';
									}
									?>
									<a href="<?= ROOT ?>/single_task/<?= $row->task_id ?>?disable=true">
										<button class="btn btn-sm <?= $btncolor ?>"><?= $btntext ?></button>
									</a>
								</td>

								<td colspan="5"><b>Task Description:</b><br><?= esc($row->description) ?></td>
							</tr>
						</table>
					</div>


					<?php

					switch ($page_tab) {
						case 'view':
							// code...
							include(views_path('task-tab-view'));
							break;

						case 'add-instruction':
							// code...
							include(views_path('task-tab-add-instruction'));
							break;

						case 'edit-instruction':
							// code...
							include(views_path('task-tab-edit-instruction'));
							break;

						case 'delete-instruction':
							// code...
							include(views_path('task-tab-delete-instruction'));
							break;

						case 'edit':
							// code...
							include(views_path('task-tab-edit'));
							break;

						case 'delete':
							// code...
							include(views_path('task-tab-delete'));
							break;

						case 'scores':
							// code...
							include(views_path('task-tab-scores'));
							break;

						default:
							// code...
							break;
					}


					?>

				<?php else : ?>
					<center>
						<h4>That task was not found!</h4>
					</center>
				<?php endif; ?>

			</div>
		</div>
	</div>
</div>


<?php $this->view('includes/footer') ?>
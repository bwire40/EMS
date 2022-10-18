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

                <?php if ($row && $taken_task_row && $taken_task_row->submitted) : ?>

                    <div class="row">
                        <center>
                            <h4><?= esc(ucwords($row->task)) ?></h4>
                        </center>
                        <center class="row">

                            <h5 class="col">Class:
                                <a href="<?= ROOT ?>/single_class/<?= $row->class->class_id ?>?tab=employees">
                                    <?= $row->class->class ?>
                                </a>
                            </h5>

                            <h5 class="col">employee:
                                <a href="<?= ROOT ?>/profile/<?= $employee_row->user_id ?>?tab=tasks">
                                    <?= $employee_row->firstname ?> <?= $employee_row->lastname ?>
                                </a>
                            </h5>
                        </center>

                        <table class="table table-hover table-striped table-bordered">
                            <tr>
                                <th>Created by:</th>
                                <td>
                                    <a href="<?= ROOT ?>/profile/<?= $row->user->user_id ?>?tab=tasks">
                                        <?= esc($row->user->firstname) ?> <?= esc($row->user->lastname) ?>
                                    </a>
                                </td>
                                <th>Date Created:</th>
                                <td><?= get_date($row->date) ?></td>

                            </tr>

                            <?php $active = $row->disabled ? "No" : "Yes"; ?>
                            <tr>
                                <td><b>Class:</b> <?= $row->class->class ?></td>
                                <td colspan="5"><b>task Description:</b><br><?= esc($row->description) ?></td>
                            </tr>
                        </table>
                        <a href="<?= ROOT ?>/make_pdf/<?= $row->task_id ?>/<?= $employee_row->user_id ?>?type=task">
                            <button class="btn btn-primary float-end">Save as PDF</button>
                        </a>
                    </div>


                    <?php

                    switch ($page_tab) {
                        case 'view':
                            // code...
                            include(views_path('marked-single-tab-view'));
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
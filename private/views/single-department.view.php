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
                            <h4><?= esc(ucwords($row->department)) ?></h4>
                        </center>
                        <table class="table table-hover table-striped table-bordered">
                            <tr>
                                <th>Created by:</th>
                                <td><?= esc($row->user->firstname) ?> <?= esc($row->user->lastname) ?></td>
                                <th>Date Created:</th>
                                <td><?= get_date($row->date) ?></td>
                            </tr>

                        </table>
                    </div>

                    <ul class="nav nav-tabs">
                        <?php if (Auth::access('supervisor')) : ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $page_tab == 'supervisors' ? 'active' : ''; ?> " href="<?= ROOT ?>/single_department/<?= $row->department_id ?>?tab=supervisors">supervisors</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link <?= $page_tab == 'employees' ? 'active' : ''; ?> " href="<?= ROOT ?>/single_department/<?= $row->department_id ?>?tab=employees">employees</a>
                        </li>

                        <?php if (Auth::access('supervisor')) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $page_tab == 'tasks' ? 'active' : ''; ?> " href="<?= ROOT ?>/single_department/<?= $row->department_id ?>?tab=tasks">tasks</a>
                            </li>
                        <?php endif; ?>

                    </ul>



                    <?php

                    switch ($page_tab) {
                        case 'supervisors':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-supervisors'));
                            } else {
                                include(views_path('access-denied'));
                            }
                            break;

                        case 'employees':
                            // code...
                            include(views_path('department-tab-employees'));
                            break;

                        case 'tasks':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-tasks'));
                            } else {
                                include(views_path('access-denied'));
                            }
                            break;

                        case 'task-add':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-task-add'));
                            } else {
                                include(views_path('access-denied'));
                            }

                            break;

                        case 'task-edit':
                            // code...
                            include(views_path('department-tab-task-edit'));
                            break;

                        case 'task-delete':
                            // code...
                            include(views_path('department-tab-task-delete'));
                            break;


                        case 'supervisor-add':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-supervisors-add'));
                            } else {
                                include(views_path('access-denied'));
                            }

                            break;
                        case 'employee-add':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-employees-add.'));
                            } else {
                                include(views_path('access-denied'));
                            }

                            break;

                        case 'supervisor-remove':
                            // code...
                            include(views_path('department-tab-supervisors-remove'));

                            break;
                        case 'employee-remove':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-employees-remove'));
                            } else {
                                include(views_path('access-denied'));
                            }


                            break;

                        case 'employees-add':
                            // code...
                            if (Auth::access('supervisor')) {
                                include(views_path('department-tab-employees-add'));
                            } else {
                                include(views_path('access-denied'));
                            }

                            break;
                        case 'tasks-add':
                            // code...
                            include(views_path('department-tab-tasks-add'));

                            break;

                        default:
                            // code...
                            break;
                    }


                    ?>

                <?php else : ?>
                    <center>
                        <h4>That department was not found!</h4>
                    </center>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>


<?php $this->view('includes/footer') ?>
<?php $this->view('includes/header') ?>
<!-- school name -->
<title><?= Auth::getSchool_name() ?></title>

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
            <div class="container-fluid p-4 shadow mx-auto" style="max-width: 1000px;">
                <?php $this->view('includes/crumbs', ['crumbs' => $crumbs]) ?>

                <?php if ($row && $answered_test_row && $answered_test_row->submitted && !($row->disabled && Auth::access('student'))) : ?>

                    <div class="row">
                        <center>
                            <h4><?= esc(ucwords($row->test)) ?></h4>
                        </center>
                        <center class="row">
                            <h5 class="col">Class: <?= $row->class->class ?></h5>
                            <h5 class="col">Student: <?= $student_row->firstname ?> <?= $student_row->lastname ?></h5>
                        </center>

                        <table class="table table-hover table-striped table-bordered">
                            <tr>
                                <th>Created by:</th>
                                <td><?= esc($row->user->firstname) ?> <?= esc($row->user->lastname) ?></td>
                                <th>Date Created:</th>
                                <td><?= get_date($row->date) ?></td>

                            </tr>

                            <?php $active = $row->disabled ? "No" : "Yes"; ?>
                            <tr>
                                <td><b>Class:</b> <?= $row->class->class ?></td>
                                <td colspan="5"><b>Test Description:</b><br><?= esc($row->description) ?></td>
                            </tr>
                        </table>
                    </div>


                    <?php

                    switch ($page_tab) {
                        case 'view':
                            // code...
                            include(views_path('mark-test-tab-view'));
                            break;


                        default:
                            // code...
                            break;
                    }


                    ?>

                <?php else : ?>
                    <center>
                        <h4>That test was not found!</h4>
                    </center>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>


<?php $this->view('includes/footer') ?>
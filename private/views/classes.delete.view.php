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

                <?php if ($row) : ?>
                    <div class="card-group justify-content-center">


                        <form method="post">
                            <h3>Are you sure you want to delete?!</h3>

                            <input disabled autofocus class="form-control" value="<?= get_var('class', $row[0]->class) ?>" type="text" name="class" placeholder="School Name"><br><br>
                            <input type="hidden" name="id">
                            <input class="btn btn-danger float-end" type="submit" value="Delete">

                            <a href="<?= ROOT ?>/classes">
                                <input class="btn btn-success" type="button" value="Cancel">
                            </a>
                        </form>

                    </div>
                <?php else : ?>

                    <div style="text-align: center;">
                        <h3>That class was not found!</h3>
                        <div class="clearfix"></div>
                        <br><br>
                        <a href="<?= ROOT ?>/classes">
                            <input class="btn btn-danger" type="button" value="Cancel">
                        </a>
                    </div>
                <?php endif; ?>



            </div>
        </div>
    </div>
</div>


<?php $this->view('includes/footer') ?>
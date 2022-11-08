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
            <div class="container-fluid p-2" style="max-width: 1000px;">
                <?php $this->view('includes/crumbs', ['crumbs' => $crumbs]) ?>

                <h5>Departments</h5>
                <nav class="navbar navbar-light bg-light">
                    <form class="form-inline">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="input-group-text" id="basic-addon1"><i
                                        class="fa fa-search"></i>&nbsp</button>
                            </div>
                            <input name="find" value="<?= isset($_GET['find']) ? $_GET['find'] : ''; ?>" type="text"
                                class="form-control" placeholder="Search" aria-label="Search"
                                aria-describedby="basic-addon1">
                        </div>
                    </form>
                    <?php if (Auth::access('super_admin') || Auth::access('admin') || Auth::access('supervisor')) : ?>
                    <a href="<?= ROOT ?>/departments/add">
                        <button class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>Add New</button>
                    </a>
                    <?php endif; ?>
                </nav>

                <?php include(views_path('departments')) ?>

            </div>
        </div>
    </div>
</div>


<?php $this->view('includes/footer') ?>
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
                    <a href="<?= ROOT ?>/signup?mode=employees">
                        <button class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>Add New</button>
                    </a>
                </nav>

                <div class="card-group justify-content-start">

                    <?php if ($rows) : ?>
                    <?php foreach ($rows as $row) : ?>

                    <?php include(views_path('user')) ?>

                    <?php endforeach; ?>
                    <?php else : ?>
                    <h4>No employees were found at this time</h4>
                    <?php endif; ?>
                </div>

                <?php $pager->display() ?>
            </div>
        </div>
    </div>
</div>


<?php $this->view('includes/footer') ?>
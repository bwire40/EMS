<!-- Loader starts-->
<div class="loader-wrapper">
    <div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<?php $this->view('includes/header') ?>
<title>Sign In!</title>
<div class="container-fluid  py-4 mt-5">
    <div class="row">
        <div class="col-lg-5 col-md-6" style="margin: auto;">
            <!-- login form -->
            <div class="container  p-2 justify-content-center align-items-center"
                style="margin-top: 50px;width:100%;max-width: 400px;">
                <form method="post">
                    <img src="<?= ROOT ?>/assets/logo.png" class="d-block p-4 mx-auto" alt="logo" style="width: 60%;">
                    <h6 class="text-center p-3 fw-bold opacity-75">Login into your Account</h6>
                    <hr>
                    <?php if (count($errors) > 0) : ?>
                    <div class="alert alert-warning m-2 alert-dismissible fade show" role="alert">
                        <strong>Errors:</strong>

                        <?php foreach ($errors as $error) : ?>
                        <p class="fw-light"><?= $error ?>!</p>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <div class="form-group m-2 p-2">
                        <div class="container">
                            <div class="row">
                                <div class="col-2 d-flex justify-content-center align-items-center">
                                    <i class="fa-solid fa-envelope text-warning col-3"></i>
                                </div>
                                <div class="col-10">
                                    <input class="form-control border-2 text-dark " value="<?= get_var('email') ?>"
                                        type="email" name="email" placeholder="---email---" autocomplete="on">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group m-2 p-2">
                        <div class="container">
                            <div class="row">
                                <div class="col-2 d-flex justify-content-center align-items-center">
                                    <i class="fa-solid text-warning fa-unlock"></i>
                                </div>
                                <div class="col-10">
                                    <input class="form-control border-2 text-dark" value="<?= get_var('password') ?>"
                                        type="password" name="password" placeholder="---password---">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-2">

                                </div>
                                <div class="col-10 d-flex justify-content-end">
                                    <div class="form-group m-2">
                                        <!-- <h6><a href="http://" class="text-dark text-right"> <u>Forgot -->
                                        <!-- password?</u></a></h6> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group m-2 p-2">
                        <button class="btn btn-warning" style="width:100%;">Login</button>
                    </div>
                </form>
            </div>

        </div>
        <div class="ol-lg-7 col-md-6 py-3 mx-auto">
            <img src="<?= ROOT ?>/assets/back1.jpg" class="rounded-5 opacity-50 shadow" alt="BackImg" width="100%" />
        </div>
    </div>
</div>

<?php $this->view('includes/footer') ?>
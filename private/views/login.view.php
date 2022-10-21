<!-- Loader starts-->
<div class="loader-wrapper">
    <div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<?php $this->view('includes/header') ?>
<title>Sign In!</title>
<div class="container-fluid m-0 p-0">
    <div class="row p-4" style="height:100vh;">
        <div class="col-md-4  py-4 mt-5">
            <!-- login form -->
            <div class="container  p-2 justify-content-center align-items-center"
                style="margin-top: 50px;width:100%;max-width: 400px;">
                <form method="post">
                    <img src="<?= ROOT ?>/assets/logo.png" class="d-block p-4 mx-auto" alt="logo" style="width: 60%;">
                    <h6 class="text-center p-3">Login into your Account</h6>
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
                                    <input class="form-control border-0 border-bottom border-warning text-secondary "
                                        value="<?= get_var('email') ?>" type="email" name="email" placeholder="Email"
                                        autocomplete="off">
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
                                    <input class="form-control border-0 border-bottom border-warning text-secondary"
                                        value="<?= get_var('password') ?>" type="password" name="password"
                                        placeholder="Password">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-2">

                                </div>
                                <div class="col-10 d-flex justify-content-end">
                                    <div class="form-group m-2">
                                        <h6><a href="http://" class="text-primary text-right"> Forgot password?</a></h6>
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
        <div class="col-md-8 py-3 mt-2">
            <img src="<?= ROOT ?>/assets/back1.jpg" class="rounded-5 opacity-25 shadow" alt="BackImg" width="100%" />
        </div>
    </div>



</div>

<?php $this->view('includes/footer') ?>
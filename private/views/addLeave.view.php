<?php $this->view('includes/header') ?>
<title>Request for Leave</title>
<!-- Loader starts-->
<div class="loader-wrapper">
    <div class="theme-loader"></div>
</div>
<div class="container px-5">

    <div class="row">
        <div class="col-md-5">
            <!-- form -->
            <div class="mx-auto" style="margin-top: 50px;width:100%;max-width: 500px;">
                <form method="post" class="p-2">

                    <img src="<?= ROOT ?>/assets/logo.png" class="d-block mx-auto" style="width:40%;">
                    <h2 class="text-center text-warning fw-bold opacity-75"><?= Auth::getBranch_name() ?></h2>
                    <hr>
                    <!-- <h3>Add User</h3> -->
                    <?php if (count($errors) > 0) : ?>
                    <div class="alert alert-warning m-2 alert-dismissible fade show" role="alert">
                        <strong>Errors:</strong>
                        <?php foreach ($errors as $error) : ?>
                        <br><?= $error ?>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-2">
                                    <i class="fa-solid fa-user text-warning col-3"></i>
                                </div>
                                <div class="col-10">
                                    <input class="my-2 border-0 border-bottom border-3 form-control"
                                        value="<?= get_var('user id') ?>" type="text" name="userid"
                                        placeholder="Employee Id">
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
                                    <input class="my-2 border-0 border-bottom border-3 form-control"
                                        value="<?= get_var('email') ?>" type="email" name="email" placeholder="Email">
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
                                    <select class="my-2 border-0 border-bottom border-3 form-control" name="leave_type">
                                        <option <?= get_select('leave_type', '') ?> value="">--Select a Leave Type--
                                        </option>
                                        <option <?= get_select('leave_type', 'vacation') ?> value="vacation">Vacation
                                        </option>
                                        <option <?= get_select('leave_type', 'quitting') ?> value="quitting">Quitting
                                        </option>
                                        <option <?= get_select('leave_type', 'sick') ?> value="sick">Quitting</option>
                                        <option <?= get_select('leave_type', 'other') ?> value="other">Other</option>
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
                                    <?php if ($mode == 'employees') : ?>
                                    <select class="my-2 border-0 border-bottom border-3 form-control" name="rank"
                                        id="emp">
                                        <option value="employee">Employee</option>
                                    </select>
                                    <?php else : ?>
                                    <select class="my-2 border-0 border-bottom border-3 form-control" name="rank">
                                        <option <?= get_select('rank', '') ?> value="">--Select a Rank--</option>
                                        <option <?= get_select('rank', 'employee') ?> value="employee">employee</option>
                                        <option <?= get_select('rank', 'reception') ?> value="reception">Reception
                                        </option>
                                        <option <?= get_select('rank', 'supervisor') ?> value="supervisor">supervisor
                                        </option>
                                        <option <?= get_select('rank', 'admin') ?> value="admin">Admin</option>

                                        <?php if (Auth::getRank() == 'super_admin') : ?>
                                        <option <?= get_select('rank', 'super_admin') ?> value="super_admin">Super Admin
                                        </option>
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
                                    <input class="my-2 form-control border-0 border-bottom border-3"
                                        value="<?= get_var('phone') ?>" type="number" name="phone" placeholder="Phone">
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
                                    <input class="my-2 form-control border-0 border-bottom border-3"
                                        value="<?= get_var('start_date') ?>" type="date" name="start_date"
                                        placeholder="Start Date">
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
                                    <input class="my-2 form-control border-0 border-bottom border-3"
                                        value="<?= get_var('end_date') ?>" type="date" name="end_date"
                                        placeholder="End Date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-2">
                                    <i class="fa-solid fa-lock text-warning col-3"> Details</i>
                                </div>
                                <div class="col-10">
                                    <textarea name="details" id="Details" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center py-3 align-items-center">
                                <div class="col-6">
                                    <button class="btn btn-warning shadow float-end rounded" style="width: 100%;">Add
                                        User</button>
                                </div>
                                <div class="col-6">
                                    <?php if ($mode == 'employees') : ?>
                                    <a href="<?= ROOT ?>/employees">
                                        <button type="button" class="btn shadow btn-md btn-secondary rounded"
                                            style="width: 100%;">Cancel</button>
                                    </a>
                                    <?php else : ?>
                                    <a href="<?= ROOT ?>/users">
                                        <button type="button" class="btn shadow btn-md btn-secondary rounded"
                                            style="width: 100%;">Cancel</button>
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
        <div class="col-md-7 mt-5 py-5 d-flex justify-content-center align-items-center">
            <img src="<?= ROOT ?>/assets/honey.jpg" class="d-block p-4 mx-auto rounded-circle" alt="logo"
                style="width: 80%;">
        </div>
    </div>

</div>

<?php $this->view('includes/footer') ?>
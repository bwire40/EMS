<?php $this->view('includes/header') ?>
<title>Request for Leave</title>
<!-- Loader starts-->
<div class="loader-wrapper">
    <div class="theme-loader"></div>
</div>
<div class="container px-5">

    <div class="row">
        <div class="col-md-12 ">
            <!-- form -->
            <div class="px-5">
                <form method="post" class="p-2">

                    <h2>Leave request Form</h2>
                    <h5 class=" text-primary fw-bold opacity-75"><?= Auth::getRank() ?></h5>
                    <hr>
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
                                <div class="col-4">
                                    <h5>Name</h5>
                                </div>
                                <div class="col-4">
                                    <input class="my-2 border-3 form-control" value="<?= get_var('firstname') ?>"
                                        type="text" name="fname" placeholder="Firstname">
                                </div>
                                <div class="col-4">
                                    <input class="my-2 border-3 form-control" value="<?= get_var('lastname') ?>"
                                        type="text" name="lname" placeholder="Lastname">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>Employee Id</h5>
                                </div>
                                <div class="col-8">
                                    <input class="my-2 border-3 form-control" value="<?= get_var('user id') ?>"
                                        type="text" name="userid" placeholder="Employee Id">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>Email</h5>
                                </div>
                                <div class="col-8">
                                    <input class="my-2 border-3 form-control" value="<?= get_var('email') ?>"
                                        type="email" name="email" placeholder="Email">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>Rank</h5>
                                </div>
                                <div class="col-8">
                                    <?php if ($mode == 'employees') : ?>
                                    <select class="my-2 border-3 form-control" name="rank" id="emp">
                                        <option value="employee">Employee</option>
                                    </select>
                                    <?php else : ?>
                                    <select class="my-2 border-3 form-control" name="rank">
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
                                <div class="col-4">
                                    <h5>Phone</h5>
                                </div>
                                <div class="col-8">
                                    <input class="my-2 form-control border-3" value="<?= get_var('phone') ?>"
                                        type="number" name="phone" placeholder="Phone">
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3>Leave details</h3>
                    <hr>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>Start Date</h5>
                                </div>
                                <div class="col-8">
                                    <input class="my-2 form-control border-3" value="<?= get_var('start_date') ?>"
                                        type="date" name="start_date" placeholder="Start Date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>End Date</h5>
                                </div>
                                <div class="col-8">
                                    <input class="my-2 form-control border-3" value="<?= get_var('end_date') ?>"
                                        type="date" name="end_date" placeholder="End Date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- leave type -->
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center align-items-center">
                                <div class="col-4">
                                    <h5>Leave Type</h5>
                                </div>
                                <div class="col-8">
                                    <select class="my-2 border-3 form-control" name="leave_type">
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
                                <div class="col-4">
                                    <h5>Leave Details</h5>
                                </div>
                                <div class="col-8">
                                    <textarea name="details" id="Details" class="p-3 rounded border-3" cols="30"
                                        rows="10" style="width: 100%;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="container">
                            <div class="row d-flex justify-content-center py-3 align-items-center">
                                <div class="col-6">
                                    <button class="py-2 btn btn-warning shadow float-end rounded"
                                        style="width: 100%;">Request Leave</button>
                                </div>
                                <div class="col-6">
                                    <?php if ($mode == 'employees') : ?>
                                    <a href="<?= ROOT ?>/leaves">
                                        <button type="button" class="py-2 btn shadow btn-md btn-secondary rounded"
                                            style="width: 100%;">Cancel</button>
                                    </a>
                                    <?php else : ?>
                                    <a href="<?= ROOT ?>/leaves">
                                        <button type="button" class="py-2 btn shadow btn-md btn-secondary rounded"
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
        <!-- <div class="col-md-7 mt-5 py-5 d-flex justify-content-center align-items-center">
            <img src="<?= ROOT ?>/assets/honey.jpg" class="d-block p-4 mx-auto rounded-circle" alt="logo"
                style="width: 80%;">
        </div> -->
    </div>

</div>

<?php $this->view('includes/footer') ?>
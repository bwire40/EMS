<div class="card m-2 shadow-sm mx-auto" style="max-width: 20rem;min-width: 20rem; background:#FDFAF6 ; border:none;">
    <div class="card-body">
        <center>
            <h5>Leave request</h5>
            <hr>
            <h5 class="card-title"><?= $row->fname ?> <?= $row->lname ?></h5>
        </center>
        <center>
            <div class="row py-2  d-flex justify-content-center align-items-center">
                <div class="col-6">
                    <h6>Start date</h6>
                </div>
                <div class="col-6 ">
                    <p class="card-text py-2"><?= str_replace("_", " ", $row->start_date) ?></p>
                </div>
            </div>
            <div class="row py-2  d-flex justify-content-center align-items-center">
                <div class="col-6">
                    <h6>End date</h6>
                </div>
                <div class="col-6 ">
                    <p class="card-text py-2"><?= str_replace("_", " ", $row->end_date) ?></p>
                </div>
            </div>
            <div class="row py-2  d-flex justify-content-center align-items-center">
                <div class="col-6">
                    <h6>Leave Type</h6>
                </div>
                <div class="col-6 ">
                    <p class="card-text py-2"><?= str_replace("_", " ", $row->leave_type) ?></p>
                </div>
            </div>
            <div class="row py-2  d-flex justify-content-center align-items-center">
                <div class="col-6">
                    <h6>Leave Details</h6>
                </div>
                <div class="col-6 ">
                    <p class="card-text py-2"><?= str_replace("_", " ", $row->details) ?></p>
                </div>
            </div>
            <div class="row py-2  d-flex justify-content-center align-items-center">
                <div class="col-6">
                    <h6>Status</h6>
                </div>
                <div class="col-6 ">
                    <p class="card-text py-2"><?= str_replace("_", " ", $row->status) ?></p>
                </div>
            </div>

        </center>

        <?php if (isset($_GET['select'])) : ?>
        <button name="selected" value="<?= $row->leave_id ?>" class="btn btn-danger mt-2"
            style="width:100%;">Select</button>
        <?php endif; ?>

    </div>
</div>
<?php session_start(); ?>
<?php include 'header.php'; ?>

<body class="hold-transition login-page bg-light">
    <div class="login-box">
        <div class="login-logo">
            <p id="date"></p>
            <p id="time" class="bold"></p>
        </div>

        <div class="login-box-body rounded shadow">
            <h3 class="login-box-msg text-warning fw-bold">Check Attendance</h3>

            <form id="attendance">
                <div class="form-group">
                    <select class="form-control" name="status">
                        <option value="in">Time In</option>
                        <option value="out">Time Out</option>
                    </select>
                </div>
                <div class="form-group has-feedback">
                    <input type="text" class="form-control input-lg" id="employee" name="employee" placeholder="Employee Id" required>
                    <span class="glyphicon glyphicon-calendar form-control-feedback"></span>
                </div>
                <div class="row">
                    <div class="col-xs-6">
                        <button style="border: none;" type="submit" class="btn p-3 bg-primary btn-primary btn-block " name="signin"><i class="fa fa-sign-in"></i> Check In/Out</button>
                    </div>
                    <div class="col-xs-6">
                        <a href="index3.php"><button style="border: none;" type="button" class="btn p-3 bg-warning btn-primary btn-block" name="signin"><i class="fa fa-sign-in"></i>
                                Visit Dashboard</button></a>
                    </div>
                </div>
            </form>
        </div>
        <div class="alert alert-success alert-dismissible mt20 text-center opacity-50" style="display:none;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <span class="result"><i class="icon fa fa-check"></i> <span class="message"></span></span>
        </div>
        <div class="alert alert-danger alert-dismissible mt20 text-center opacity-50" style="display:none;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <span class="result"><i class="icon fa fa-warning"></i> <span class="message"></span></span>
        </div>

    </div>

    <?php include 'scripts.php' ?>
    <script type="text/javascript">
        $(function() {
            var interval = setInterval(function() {
                var momentNow = moment();
                $('#date').html(momentNow.format('dddd').substring(0, 3).toUpperCase() + ' - ' + momentNow
                    .format('MMMM DD, YYYY'));
                $('#time').html(momentNow.format('hh:mm:ss A'));
            }, 100);

            $('#attendance').submit(function(e) {
                e.preventDefault();
                var attendance = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: 'attendance.php',
                    data: attendance,
                    dataType: 'json',
                    success: function(response) {
                        if (response.error) {
                            $('.alert').hide();
                            $('.alert-danger').show();
                            $('.message').html(response.message);
                        } else {
                            $('.alert').hide();
                            $('.alert-success').show();
                            $('.message').html(response.message);
                            $('#employee').val('');
                        }
                    }
                });
            });

        });
    </script>
</body>

</html>
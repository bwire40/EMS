<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/menubar.php'; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Leaves
                </h1>
                <ol class="breadcrumb">
                    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Leaves</li>
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                <?php
                if (isset($_SESSION['error'])) {
                    echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              " . $_SESSION['error'] . "
            </div>
          ";
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              " . $_SESSION['success'] . "
            </div>
          ";
                    unset($_SESSION['success']);
                }
                ?>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-body table-responsive">
                                <table id="example1" class="table table-bordered">
                                    <thead>
                                        <th class="hidden"></th>
                                        <th>FirstName</th>
                                        <th>LastName</th>
                                        <th>Leave Type</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Details</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Rank</th>
                                        <th>Status</th>
                                        <th>Tools</th>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT * FROM leaves";
                                        $query = $conn->query($sql);
                                        while ($row = $query->fetch_assoc()) {
                                            $status = ($row['status'] == 'Approved') ? '<span class="label label-success pull-right">Approved</span>' :
                                                '<span class="label label-danger pull-right">Unapproved</span>';
                                            echo "
                        <tr>
                          <td class='hidden'></td>
                          <td>" . $row['fname'] . "</td>
                          <td>" . $row['lname'] . "</td>
                          <td>" . $row['leave_type'] . "</td>
                          <td>" . date('M d, Y', strtotime($row['start_date'])) . "</td>
                          <td>" . date('M d, Y', strtotime($row['end_date'])) . "</td>
                          <td>" . $row['details'] . "</td>
                          <td>" . $row['email'] . "</td>
                          <td>" . $row['phone'] . "</td>
                          <td>" . $row['rank'] . "</td>
                          <td>" . $status . "</td>
                          <td>
                          
                            <a href='leave_approve.php?id=" . $row['id'] . "'>
                                        <button class='btn btn-success btn-sm btn-flat'>
                                            <i class='fa-solid fa-thumbs-up'></i> Approve
                                        </button>
                                        </a>
                                        <a href='leave_disapproved.php?id=" . $row['id'] . "'>
                                        <button class='btn btn-warning btn-sm btn-flat'>
                                        <i class='fa-solid fa-thumbs-down'></i> Unapprove
                                        </button>
                                        </a>
                            <button class='btn btn-danger btn-sm btn-flat delete' data-id='" . $row['id'] . "'><i class='fa fa-trash'></i> Delete</button>
                          </td>
                        </tr>
                      ";
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
        <?php include 'includes/leave_modal.php'; ?>
    </div>
    <?php include 'includes/scripts.php'; ?>
    <script>
    $(function() {
        $('.edit').click(function(e) {
            e.preventDefault();
            $('#edit').modal('show');
            var id = $(this).data('id');
            getRow(id);
        });

        $('.delete').click(function(e) {
            e.preventDefault();
            $('#delete').modal('show');
            var id = $(this).data('id');
            getRow(id);
        });
    });

    function getRow(id) {
        $.ajax({
            type: 'POST',
            url: 'leave_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('#fname').val(response.date);
                $('#attendance_date').html(response.date);
                $('#edit_time_in').val(response.time_in);
                $('#edit_time_out').val(response.time_out);
                $('#attid').val(response.id);
                $('#employee_name').html(response.fname + ' ' + response.lname);
                $('#del_attid').val(response.id);
                $('#del_employee_name').html(response.fname + ' ' + response.lname);
            }
        });
    }
    </script>
    <?php include 'includes/datatable_initializer.php'; ?>
</body>

</html>
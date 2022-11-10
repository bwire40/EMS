<aside class="main-sidebar bg-light p-2 py-5">
    <!-- Logo -->
    <a href="home.php" class="logo py- d-flex justify-content-center">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <img src="../images/logo.png" class="d-block" width="50%" alt="">
    </a>
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel p text-center" style="height: 90px;">

            <div class="pull-left info">
                <p class="text-primary">
                    <?php echo ucfirst($user['firstname']) . ' ' . ucfirst($user['lastname']); ?>
                </p>
                <a class="text-dark fw-bold"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu  py-5" data-widget="tree">
            <li style="background-color: #377D71;" class="header rounded fw-bold text-light">REPORTS</li>
            <li class="rounded"><a href="home.php"><i class="fa fa-dashboard text-warning"></i>
                    <span class="text-secondary">Dashboard</span></a></li>
            <li style="background-color: #377D71;" class="header rounded fw-bold text-light">MANAGE</li>

            <li><a href="attendance.php"><i class="fa fa-calendar text-warning"></i> <span>Attendance</span></a></li>
            <li><a href="leave.php"><i class="fa-solid fa-door-open text-warning"></i> <span>Leave</span></a></li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-users text-warning"></i>
                    <span class="text-secondary">Employees</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right text-warning"></i>
                    </span>
                </a>
                <ul class="treeview-menu bg-light">
                    <li><a href="employee.php"><i class="fa fa-circle-o text-warning"></i>
                            Employee List</a>
                    </li>
                    <li><a href="overtime.php"><i class="fa fa-circle-o text-warning"></i> Overtime</a></li>
                    <li><a href="cashadvance.php"><i class="fa fa-circle-o text-warning"></i> Cash Advance</a></li>
                    <li><a href="schedule.php"><i class="fa fa-circle-o text-warning"></i> Schedules</a></li>
                </ul>
            </li>
            <li><a href="deduction.php"><i class="fa fa-file-text text-warning"></i> Deductions</a></li>
            <li><a href="position.php"><i class="fa fa-suitcase text-warning"></i> Positions</a></li>
            <li style="background-color: #377D71;" class="header rounded fw-bold text-light">PRINTABLES</li>
            <li><a href="payroll.php"><i class="fa fa-files-o text-warning"></i> <span>Payroll</span></a></li>
            <li><a href="schedule_employee.php"><i class="fa fa-clock-o text-warning"></i> <span>Schedule</span></a>
            </li>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
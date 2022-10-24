<header class="main-header">


    <!-- Header Navbar: style can be found in header.less -->
    <nav class="row navbar navbar-static-top bg-light">
        <!-- Sidebar toggle button-->
        <div class="col">
            <a href="#" class="bg-light sidebar-toggle" style="color: #377D71;" data-toggle="push-menu" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>
        </div>

        <div class="col bg-light navbar-custom-menu d-flex align-items-end justify-content-end">
            <ul class="nav navbar-nav">
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle bg-light text-dark fw-bold" data-toggle="dropdown">
                        <img src="<?php echo (!empty($user['image'])) ? '../public/' . $user['image'] : '../images/profile.jpg'; ?>"
                            class="user-image" alt="User Image">
                        <span
                            class="hidden-xs"><?php echo ucfirst($user['firstname']) . ' ' . ucfirst($user['lastname']); ?></span>
                    </a>
                    <ul class=" dropdown-menu">
                        <!-- User image -->
                        <li class="user-header bg-light">
                            <img src="<?php echo (!empty($user['image'])) ? '../public/' . $user['image'] : '../images/profile.jpg'; ?>"
                                class="img-circle" alt="User Image">

                            <p class="text-primary fw-bold"">
                                <?php echo ucfirst($user['firstname']) . ' ' . ucfirst($user['lastname']); ?>
                                <small>Member since <?php echo date('M. Y', strtotime($user['date'])); ?></small>
                            </p>
                        </li>
                        <li class=" user-footer">
                            <div class="pull-left">
                                <a href="#profile" data-toggle="modal" class="btn btn-default btn-flat"
                                    id="admin_profile">Update</a>
                            </div>
                            <div class="pull-right">
                                <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
<?php include 'includes/profile_modal.php'; ?>
<style>
.active-nav {
    background-color: #E4EFE9;
    color: black !important;
}
</style>
<header class="main-nav">
    <div class="sidebar-user text-center">
        <a class="setting-primary" href="<?= ROOT ?>/profile"><i data-feather="settings"></i></a><img
            class="img-90 rounded-circle" src="<?= ROOT ?>/assets/avatar1.png" alt="" />
        <div class="badge-bottom"><span class="badge badge-primary"><?= Auth::getRank() ?></span></div>
        <a href="<?= ROOT ?>/profile">
            <h6 class="mt-3 f-14 f-w-600"><?= Auth::getFirstname() ?> <?= Auth::getLastname() ?></h6>
        </a>
        <p class="mb-0 font-roboto"><?= Auth::getBranch_name() ?></p>
    </div>
    <nav>
        <div class="main-navbar">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                aria-hidden="true"></i></div>
                    </li>
                    <li class="sidebar-main-title">
                        <div>
                            <h6>Menu</h6>
                        </div>
                    </li>
                    <li class="dropdown">
                        <a class="nav-link menu-title" href="javascript:void(0)"><i
                                data-feather="home"></i><span>Dashboard</span></a>
                        <ul class="nav-submenu menu-content" style="display: block;">
                            <li><a class="nav-link <?= ($this->controller_name() == 'Home') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>">DASHBOARD</a></li>
                            <?php if (Auth::access('super_admin')) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($this->controller_name() == 'Branches') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/branches">Branches</a>
                            </li>
                            <?php endif; ?>

                            <?php if (Auth::access('admin')) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($this->controller_name() == 'Users') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/users">Staff</a>
                            </li>
                            <?php endif; ?>

                            <?php if (Auth::access('reception')) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($this->controller_name() == 'Employees') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/employees">Employees</a>
                            </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= ($this->controller_name() == 'Departments') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/departments">Departments</a>
                            </li>

                            <li class="nav-item" style="position: relative;">
                                <a class="nav-link <?= ($this->controller_name() == 'Tasks') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/tasks">Tasks

                                    <?php
                                    $unsubmitted_count = get_unsubmitted_tasks();
                                    ?>
                                    <?php if ($unsubmitted_count) : ?>
                                    <span class="badge bg-danger text-white"
                                        style="position: absolute;top:0px;right:0px"><?= $unsubmitted_count ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>

                            <?php if (Auth::access('supervisor')) : ?>
                            <li class="nav-item" style="position: relative;">
                                <a class="nav-link <?= ($this->controller_name() == 'To_mark') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/to_mark">To Asess
                                    <?php
                                        $to_mark_count = (new Tasks_model())->get_to_mark_count();
                                        ?>
                                    <?php if ($to_mark_count) : ?>
                                    <span class="badge bg-danger text-white"
                                        style="position: absolute;top:0px;right:0px"><?= $to_mark_count ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link <?= ($this->controller_name() == 'Marked') ? ' active-nav ' : '' ?> "
                                    href="<?= ROOT ?>/marked">Assessed</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a class="nav-link menu-title" href="javascript:void(0)"><i
                                class="fa fa-book"></i><span>Manage</span></a>
                        <ul class="nav-submenu menu-content" style="display: block;">
                            <li class="nav-item">
                                <a class="nav-link " href="<?= ROOT ?>/leaves">Leaves </a>
                            </li>
                            <?php if (Auth::access('reception')) : ?>
                            <li class="nav-item">
                                <a class="nav-link " href="<?= ROOT2 ?>/payroll.php">Payroll</a>
                            </li>
                            <?php endif; ?>
                            <?php if (Auth::access('admin')) : ?>
                            <li class="nav-item">
                                <a class="nav-link " href="<?= ROOT2 ?>/attendance.php">Attendance </a>
                            </li>
                            <?php endif; ?>
                            <?php if (!Auth::access('admin')) : ?>
                            <li class="nav-item">
                                <a class="nav-link " href="<?= ROOT2 ?>/payroll.php">CashAdvance</a>
                            </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link " href="<?= ROOT3 ?>">Take attendance </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </div>
    </nav>
</header>
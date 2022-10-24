<?php $this->view('includes/header') ?>


<title> <?= Auth::getBranch_name() ?> Dashboard</title>

<!-- Loader starts-->
<div class="loader-wrapper">
    <div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<!-- page-wrapper Start-->
<div class="page-wrapper compact-sidebar" id="pageWrapper">
    <!-- Page Header Start-->
    <?php $this->view('includes/nav') ?>
    <!-- Page Header Ends -->

    <!-- Page Body Start-->
    <div class="page-body-wrapper sidebar-icon">
        <!-- Page Sidebar Start-->
        <?php $this->view('includes/sidenav') ?>
        <!-- Page Sidebar Ends-->
        <div class="page-body">
            <!-- Container-fluid starts-->
            <div class="container-fluid dashboard-default-sec">
                <div class="row border">
                    <div class="col-xl-12 box-col-12 des-xl-100">
                        <div class="row">
                            <div class="col-xl-6 border col-md-6 box-col-6 des-xl-50">
                                <div class="card profile-greeting">
                                    <!-- card header -->
                                    <div class="card-header">
                                        <div class="header-top">
                                            <div class="setting-list bg-primary position-unset">
                                                <ul class="list-unstyled setting-option">
                                                    <li>
                                                        <div class="setting-white"><a href="<?= ROOT ?>/profile"><i
                                                                    class="fa-solid fa-gear"></i></a></i>
                                                        </div>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- card body -->
                                    <div class="card-body text-center p-t-0">
                                        <h3 class="font-light">Welcome Back, <?= Auth::getFirstname() ?> </h3>
                                        <p>Welcome to the WonderBee Family <?= Auth::getLastname() ?>! Let's grow our
                                            business together!.</p>
                                        <a href="#dash"><button class="btn btn-light">Get Started</button></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 border col-md-6 box-col-6 des-xl-50">
                                <div class="card profile-greeting">
                                    <div class="card-header">
                                        <div class="header-top">
                                            <div class="setting-list bg-primary position-unset">
                                                <ul class="list-unstyled setting-option">
                                                    <li>
                                                        <div class="setting-white"><a href="<?= ROOT ?>/profile"><i
                                                                    class="fa-solid fa-gear"></i></a></i>
                                                        </div>
                                                    </li>
                                                    <li><i class="view-html fa fa-code font-white"></i></li>
                                                    <li><i class="icofont icofont-maximize full-card font-white"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-minus minimize-card font-white"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-refresh reload-card font-white"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-error close-card font-white"></i></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body text-center p-t-0">
                                        <h3 class="font-light">Welcome Back, <?= Auth::getFirstname() ?> </h3>
                                        <p>Welcome to the WonderBee Family <?= Auth::getLastname() ?>! Let's grow our
                                            business together!.</p>
                                        <a href="#dash"><button class="btn btn-light">Get Started</button></a>
                                    </div>
                                </div>
                            </div>
                            <!-- sample card start-->

                            <!-- sample card end -->

                            <!-- loses start -->
                            <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                                <div class="card income-card card-secondary">
                                    <div class="card-body text-center">
                                        <div class="round-box">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </div>
                                        <h5>2,03,59</h5>
                                        <p>our Annual losses</p><a class="btn-arrow arrow-secondary"
                                            href="javascript:void(0)"><i
                                                class="toprightarrow-secondary fa fa-arrow-up me-2"></i>90.54% </a>
                                        <div class="parrten">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                                xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- loses card -->
                        </div>
                    </div>

                    <div class="col-xl-12 border box-col-12 des-xl-100">
                        <div class="row">
                            <div class="col-xl-6 col-50 box-col-6 des-xl-50">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="header-top d-sm-flex align-items-center">
                                            <h5>Growth Overview</h5>
                                            <div class="center-content">
                                                <p class="d-flex align-items-center"><i
                                                        class="toprightarrow-primary fa fa-arrow-up me-2"></i>80% Growth
                                                </p>
                                            </div>
                                            <div class="setting-list">
                                                <ul class="list-unstyled setting-option">
                                                    <li>
                                                        <div class="setting-primary"><i class="icon-settings"> </i>
                                                        </div>
                                                    </li>
                                                    <li><i class="view-html fa fa-code font-primary"></i></li>
                                                    <li><i class="icofont icofont-maximize full-card font-primary"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-minus minimize-card font-primary"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-refresh reload-card font-primary"></i>
                                                    </li>
                                                    <li><i class="icofont icofont-error close-card font-primary"></i>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div id="chart-dashbord"></div>
                                        <div class="code-box-copy">
                                            <button class="code-box-copy__btn btn-clipboard"
                                                data-clipboard-target="#sell-overview" title="Copy"><i
                                                    class="icofont icofont-copy-alt"></i></button>
                                            <pre><code class="language-html" id="sell-overview">                                     
												<div class="card">
													<div class="card-header">
														<div class="header-top d-sm-flex align-items-center">
															  <h5> Sell Overview </h5>
															      <div class="center-content" >
																	      <p class="d-flex align-items-center">
																			        <i class="toprightarrow-primary fa fa-arrow-up me-2" > </i>
																					        86% Growth
																		</p>
																	</div>
																	  <div class="setting-list">
																		    <ul class="list-unstyled setting-option">
																				      <li><div class="setting-primary"><i class="icon-settings"></i></div></li>      <li><i class="view-html fa fa-code font-primary"></i></li>
																					  <li><i class="icofont icofont-maximize full-card font-primary"></i></li>
																					  <li><i class="icofont icofont-minus minimize-card font-primary"></i></li>      <li><i class="icofont icofont-refresh reload-card font-primary"></i></li>      <li><i class="icofont icofont-error close-card font-primary"> </i></li>
																					
																					
																			</ul>
																		</div>
														</div>
													</div>
													<div class="card-body p-0">
														<div id="chart-dashbord"></div>
													</div>
												</div></code></pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Container-fluid Ends-->
                    <!-- Container-fluid Ends-->
                </div>

                <!-- dashboard content -->
                <div class="row border">

                    <?php if (Auth::access('super_admin')) : ?>
                    <div class="col-xl-4 border col-md-6 box-col-6  des-xl-50">
                        <div class="card" style="cursor: pointer;">
                            <!-- card header -->
                            <div class="card-header  bg-dark text-warning">
                                <h3>Branches</h3>
                            </div>
                            <!-- card body -->
                            <div class="card-body  bg-dark text-warning text-center p-t-0">
                                <h1 style="font-size: 68px;" class="text-center">
                                    <i class="fa fa-graduation-cap"></i>
                                </h1>
                                <a href="<?= ROOT ?>/branches"><button class="btn btn-primary bg-primary">View
                                        Branches</button></a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (Auth::access('admin')) : ?>
                    <div class="col-xl-6 border col-md-6 box-col-6 des-xl-50">
                        <div class="card">
                            <!-- card header -->
                            <div class="card-header">
                                <h3>Staff</h3>
                                <div class="header-top">
                                    <div class="setting-list bg-primary position-unset">
                                        <ul class="list-unstyled setting-option">
                                            <li>
                                                <div class="setting-white"><a href="<?= ROOT ?>/users"><i
                                                            class="fa-solid fa-gear"></i></a></i>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- card body -->
                            <div class="card-body text-center p-t-0">
                                <h1 class="text-center">
                                    <i class="fa fa-graduation-cap"></i>
                                </h1>
                                <a href="<?= ROOT ?>/users"><button class="btn btn-light">View
                                        Staff</button></a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (Auth::access('reception')) : ?>
                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/employees">
                            <div class="card-header">employees</div>
                            <h1 class="text-center">
                                <i class="fa fa-user-graduate"></i>
                            </h1>
                            <div class="card-footer">View all employees</div>
                        </a>
                    </div>
                    <?php endif; ?>

                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/departments">
                            <div class="card-header">departments</div>
                            <h1 class="text-center">
                                <i class="fa fa-university"></i>
                            </h1>
                            <div class="card-footer">View all departments</div>
                        </a>
                    </div>

                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/tasks">
                            <div class="card-header">tasks</div>
                            <h1 class="text-center">
                                <i class="fa fa-file-signature"></i>
                            </h1>
                            <div class="card-footer">View all tasks</div>
                        </a>
                    </div>

                    <?php if (Auth::access('admin')) : ?>
                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/statistics">
                            <div class="card-header">STATISTICS</div>
                            <h1 class="text-center">
                                <i class="fa fa-chart-pie"></i>
                            </h1>
                            <div class="card-footer">View student statistics</div>
                        </a>
                    </div>

                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/settings">
                            <div class="card-header">SETTINGS</div>
                            <h1 class="text-center">
                                <i class="fa fa-cogs"></i>
                            </h1>
                            <div class="card-footer">View app settings</div>
                        </a>
                    </div>
                    <?php endif; ?>

                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/profile">
                            <div class="card-header">PROFILE</div>
                            <h1 class="text-center">
                                <i class="fa fa-id-card"></i>
                            </h1>
                            <div class="card-footer">View your profile</div>
                        </a>
                    </div>

                    <div class="card col-3 shadow rounded m-4 p-0 border">
                        <a href="<?= ROOT ?>/logout">
                            <div class="card-header">LOGOUT</div>
                            <h1 class="text-center">
                                <i class="fa fa-sign-out-alt"></i>
                            </h1>
                            <div class="card-footer">Logout from the system</div>
                        </a>
                    </div>

                </div>
                <!-- footer start-->
                <?php $this->view('includes/footer') ?>
            </div>
        </div>
<?php
session_start();
if (isset($_SESSION['admin'])) {
    header('location:home.php');
}
?>
<?php include 'includes/header.php'; ?>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

i {
    font-size: 23px;
}
</style>

<body class="p-5 my-5" style="overflow:hidden;">
    <div class="container py-4 mt-5">
        <div class="row">
            <!-- form container start -->
            <div class=" col-lg-5 col-md-6" style=" margin:auto;">
                <!--logo -->
                <img src="../images/logo.png" class="d-block p-4 mx-auto" alt="Logo" width="60%">
                <p class="login-box-msg" style="color:#064420 ;">Verify you are admin</p>
                <hr class="border border-warning">
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-2 d-flex justify-content-center align-items-center">
                                <i class="fa-solid text-warning fa-user"></i>
                            </div>
                            <div class="col-10">
                                <input type="text" class="form-control rounded p-4" id="username" name="username"
                                    placeholder="Username" required autofocus>
                            </div>
                        </div>

                        <!-- <span class="glyphicon glyphicon-user form-control-feedback"></span> -->
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-2 d-flex justify-content-center align-items-center ">
                                <i class="fa-solid text-warning fa-lock"></i>
                            </div>
                            <div class="col-10">
                                <input type="password" class="form-control rounded p-4" id="username" name="password"
                                    placeholder="Password" required>
                            </div>
                        </div>
                        <!-- <span class="glyphicon glyphicon-user form-control-feedback"></span> -->
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-2">

                            </div>
                            <div class="col-10 d-flex justify-content-end">
                                <div class="form-group m-2">
                                    <h5><a href="http://" class="text-primary text-right"> Forgot password?</a></h5>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" name="login" class="btn btn-lg btn-warning opacity-75 rounded"
                                    style="width: 100%;">Sign
                                    In</button>
                            </div>
                        </div>

                    </div>
                </form>
                <!-- login start -->
                <?php
                if (isset($_SESSION['error'])) {
                    echo "
  				<div class='callout callout-danger opacity-50 text-center mt20'>
			  		<p>" . $_SESSION['error'] . "</p> 
			  	</div>
  			";
                    unset($_SESSION['error']);
                }
                ?>
                <!-- login end -->
            </div>

            <!-- form container end -->
            <div class="col-lg-7 col-md-6 d-flex justify-content-center align-items-center">
                <img src="../images/back.jpg" class="rounded-5 opacity-25 shadow" alt="BackImg" width="100%" />
            </div>
        </div>
    </div>
    <?php include 'includes/scripts.php' ?>
</body>

</html>
<?php
	include 'includes/session.php';

	if(isset($_POST['upload'])){
		$empid = $_POST['id'];
		$filename = $_FILES['image']['name'];
		if(!empty($filename)){
			move_uploaded_file($_FILES['image']['tmp_name'], '../images/'.$filename);	
		}
		
		$sql = "UPDATE users SET image = '$filename' WHERE id = '$empid'";
		if($conn->query($sql)){
			$_SESSION['success'] = 'Employee image updated successfully';
		}
		else{
			$_SESSION['error'] = $conn->error;
		}

	}
	else{
		$_SESSION['error'] = 'Select employee to update image first';
	}

	header('location: employee.php');
?>
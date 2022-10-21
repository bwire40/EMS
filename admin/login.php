<?php
session_start();
include 'includes/conn.php';

if (isset($_POST['login'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];


	$sql = "SELECT * FROM users WHERE email = '$username' AND rank='admin'";
	$query = $conn->query($sql);

	if ($query->num_rows < 1) {
		$_SESSION['error'] = 'You are not the Admin!';
	} else {
		$row = $query->fetch_assoc();
		if (password_verify($password, $row['password'])) {
			$_SESSION['admin'] = $row['id'];
			// $_SESSION['user'] = $row['rank'];
		} else {
			$_SESSION['error'] = 'Incorrect password';
		}
	}
} else {
	$_SESSION['error'] = 'Input admin credentials first';
}

header('location: index.php');
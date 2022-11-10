<?php
include 'includes/session.php';
include 'config.php';
if (isset($_GET['id'])) {
	$id = $_GET['id'];
}

// sql statement
$sql = "UPDATE leaves SET status='Approved' WHERE id=$id";
$result = $conn->query($sql);

if ($result) {
	echo 'Leave Approved successfully';
} else {
	echo 'Approval Error.' . $sql . $conn->error;
}

header('location:leave.php');
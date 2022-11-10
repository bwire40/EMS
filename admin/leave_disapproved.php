<?php
include 'includes/session.php';
include 'config.php';
if (isset($_GET['id'])) {
	$id = $_GET['id'];
}

// sql statement
$sql = "UPDATE leaves SET status='Unapproved' WHERE id=$id";
$result = $conn->query($sql);

if ($result) {
	echo 'Leave Unapproved successfully';
} else {
	echo 'Unapproval Error.' . $sql . $conn->error;
}

header('location:leave.php');
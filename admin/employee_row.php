<?php 
	include 'includes/session.php';

	if(isset($_POST['id'])){
		$id = $_POST['id'];
		$sql = "SELECT *, users.user_id as empid FROM users LEFT JOIN position ON position.id=users.rank LEFT JOIN schedules ON schedules.id=users.schedule_id WHERE users.user_id = '$id'";
		$query = $conn->query($sql);
		$row = $query->fetch_assoc();

		echo json_encode($row);
	}
?>
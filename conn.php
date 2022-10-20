<?php
	$conn = new mysqli('localhost', 'root', '', 'the_wonderbee');

	if ($conn->connect_error) {
	    die("Connection failed: " . $conn->connect_error);
	}
	
?>
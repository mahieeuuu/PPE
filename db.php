<?php
	define("HOST", "localhost");
	define("LOGIN", "root");
	define("PASSWORD", "");
	define("BASE", "ppe");


	$conn = mysqli_connect(HOST,LOGIN,PASSWORD,BASE);
	$conn->query("SET CHARACTER SET utf8");
?>
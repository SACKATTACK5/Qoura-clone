<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	session_start();
	/*echo "<pre>";
		print_r($_SESSION);
	echo "</pre>";*/
	if(session_status()===PHP_SESSION_ACTIVE){
		$file="lastuser.txt";
		if(!is_readable($file)) {
			die("Cannot read the file");
		}
		$mail="";
		$mail=$_SESSION["email"];
		$name=$_SESSION["name"];
		echo (htmlspecialchars($name));
	}
	else{
		echo"no file";
	}
	mysqli_close($db_connect);
?>

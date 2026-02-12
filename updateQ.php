<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	$qID=htmlspecialchars($_POST["hidd2"]);
	$ques=htmlspecialchars($_POST["updat"]);
	$query="UPDATE questions SET ques=? WHERE ques_id=?";
	$stmt=mysqli_prepare($db_connect,$query);
	mysqli_stmt_bind_param($stmt,"si",$ques,$qID);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	header('Location:main.php');
	?>
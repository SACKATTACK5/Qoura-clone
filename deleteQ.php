<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	$qID=htmlspecialchars($_POST["item_id"]);
	$query2="DELETE FROM answers WHERE ques_id=?";
	$stmt=mysqli_prepare($db_connect,$query2);
	mysqli_stmt_bind_param($stmt,"i",$qID);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	$query3="DELETE FROM `topics-questions` WHERE ques_id=?";	
	$stmt=mysqli_prepare($db_connect,$query3);
	mysqli_stmt_bind_param($stmt,"i",$qID);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	$query1="DELETE FROM questions WHERE ques_id=?";
	$stmt=mysqli_prepare($db_connect,$query1);
	mysqli_stmt_bind_param($stmt,"i",$qID);
	mysqli_stmt_execute($stmt);
	mysqli_close($db_connect);
	mysqli_stmt_close($stmt);
	header('Location:main.php');
	?>
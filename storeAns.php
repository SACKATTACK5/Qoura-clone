<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	if(file_exists("lastuser.txt")){
		$file="lastuser.txt";
		if(!is_readable($file)) {
			die("Cannot read the file");
		}
		$mail="";
		$mail=trim(file_get_contents($file));
		$query="SELECT * FROM users WHERE email=?";
		$stmt=mysqli_prepare($db_connect,$query);
		mysqli_stmt_bind_param($stmt,"s",$mail);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$uid,$email,$creation_date,$name,$pass);
		mysqli_stmt_fetch($stmt);
		$user_id=$uid;
		mysqli_stmt_close($stmt);
		$qId=htmlspecialchars($_POST["hidd"]);
		$ans=htmlspecialchars($_POST["ans"]);
		$query0="INSERT INTO answers (ques_id,user_id,answer) VALUES (?,?,?)";
		$stmt=mysqli_prepare($db_connect,$query0);
		mysqli_stmt_bind_param($stmt,"iis",$qId,$user_id,$ans);
		mysqli_stmt_execute($stmt);
	}  
	header("Location:main.php");
	mysqli_close($db_connect);
?>
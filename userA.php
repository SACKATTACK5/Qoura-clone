	<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	else{
		if(session_status()===PHP_SESSION_NONE)
			session_start();
		$mail=$_SESSION["email"];
		$query="SELECT * FROM users WHERE email=?";
		$stmt=mysqli_prepare($db_connect,$query);
		mysqli_stmt_bind_param($stmt,"s",$mail);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$uid,$email,$creation_date,$name,$pass);
		mysqli_stmt_fetch($stmt);
		$id=$uid;
		mysqli_stmt_close($stmt);
		$query2="SELECT * FROM answers WHERE user_id=?";
		$stmt=mysqli_prepare($db_connect,$query2);
		mysqli_stmt_bind_param($stmt,"i",$id);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$qid,$u_id,$ans_id,$ans);
		$results=[];
		while(mysqli_stmt_fetch($stmt)){
			$results[]=[
				'answer'=>$ans
			];
		}
		mysqli_stmt_close($stmt);
		foreach($results as $res){
			$ans0=htmlspecialchars($res['answer']);
			echo "<div class='ans'><p>".htmlspecialchars($ans0)."</p></div>";	
		}		
	}

	mysqli_close($db_connect);
	?>
<?php
	//$db_connect=mysqli_connect('localhost', 'root', 'password’, 'database') OR die('Not Connected');
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	else{
		mysqli_set_charset($db_connect, 'UTF8'); 
		$ques=htmlspecialchars($_POST["ques"]);
		$file="";
		if(session_status()===PHP_SESSION_NONE){
			session_start();
		}
		$mail=$_SESSION["email"];
		$query="SELECT * FROM users WHERE email=?";
		$stmt=mysqli_prepare($db_connect,$query);
		mysqli_stmt_bind_param($stmt,"s",$mail);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$uid,$email,$creation_date,$name,$pass);
		mysqli_stmt_fetch($stmt);
		$userId=htmlspecialchars($uid);
		mysqli_stmt_close($stmt);
		$query2="insert into questions (user_id,ques) values(?,?)";
		$stmt=mysqli_prepare($db_connect,$query2);
		mysqli_stmt_bind_param($stmt,"is",$userId,$ques);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
		if(isset($_POST["s1"])){
			$subject=htmlspecialchars($_POST["s1"]);
			$query3="SELECT topic_id FROM topics WHERE title=?";
			$stmt=mysqli_prepare($db_connect,$query3);
			mysqli_stmt_bind_param($stmt,"s",$subject);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$tid);
			mysqli_stmt_fetch($stmt);
			$topic_id = 1;
			mysqli_stmt_close($stmt);
			$query = "SELECT LAST_INSERT_ID() from questions";
			$stmt=mysqli_prepare($db_connect,$query);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$qiD);
			mysqli_stmt_fetch($stmt);
			$last_id = $qiD;
			mysqli_stmt_close($stmt);
			$query4="insert into `topics-questions` (ques_id,topic_id) values(?,?)";
			$stmt=mysqli_prepare($db_connect,$query4);
			mysqli_stmt_bind_param($stmt,"ii",$last_id,$topic_id);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		else if(isset($_POST["s2"])){
			$subject=htmlspecialchars($_POST["s2"]);
			echo $subject.$_POST["s2"];
			$query3="SELECT topic_id FROM topics WHERE title=?";
			$stmt=mysqli_prepare($db_connect,$query3);
			mysqli_stmt_bind_param($stmt,"s",$subject);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$tid);
			mysqli_stmt_fetch($stmt);
			$topic_id = 3;
			mysqli_stmt_close($stmt);
			$query = "SELECT LAST_INSERT_ID() from questions";
			$stmt=mysqli_prepare($db_connect,$query);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$qiD);
			mysqli_stmt_fetch($stmt);
			$last_id = $qiD;
			//echo$last_id;
			//echo$topic_id;
			mysqli_stmt_close($stmt);
			$query4="insert into `topics-questions` (ques_id,topic_id) values(?,?)";
			$stmt=mysqli_prepare($db_connect,$query4);
			mysqli_stmt_bind_param($stmt,"ii",$last_id,$topic_id);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		else if(isset($_POST["s3"])){
			$subject=htmlspecialchars($_POST["s3"]);
			$query3="SELECT topic_id FROM topics WHERE title=?";
			$stmt=mysqli_prepare($db_connect,$query3);
			mysqli_stmt_bind_param($stmt,"s",$subject);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$tid);
			mysqli_stmt_fetch($stmt);
			$topic_id = 5;
			mysqli_stmt_close($stmt);
			$query = "SELECT LAST_INSERT_ID() from questions";
			$stmt=mysqli_prepare($db_connect,$query);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$qiD);
			mysqli_stmt_fetch($stmt);
			$last_id = $qiD;
			mysqli_stmt_close($stmt);
			$query4="insert into `topics-questions` (ques_id,topic_id) values(?,?)";
			$stmt=mysqli_prepare($db_connect,$query4);
			mysqli_stmt_bind_param($stmt,"ii",$last_id,$topic_id);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		else if(isset($_POST["s4"])){
			$subject=htmlspecialchars($_POST["s4"]);
			$query3="SELECT topic_id FROM topics WHERE title=?";
			$stmt=mysqli_prepare($db_connect,$query3);
			mysqli_stmt_bind_param($stmt,"s",$subject);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$tid);
			mysqli_stmt_fetch($stmt);
			$topic_id = 7;
			mysqli_stmt_close($stmt);
			$query = "SELECT LAST_INSERT_ID() from questions";
			$stmt=mysqli_prepare($db_connect,$query);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$qiD);
			mysqli_stmt_fetch($stmt);
			$last_id = $qiD;
			mysqli_stmt_close($stmt);
			$query4="insert into `topics-questions` (ques_id,topic_id) values(?,?)";
			$stmt=mysqli_prepare($db_connect,$query4);
			mysqli_stmt_bind_param($stmt,"ii",$last_id,$topic_id);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		else{
			//echo"ha?";
		}
		//echo"here";
		header('Location:main.php');
	}
?>
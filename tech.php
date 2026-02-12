<!DOCTYPE html>
<html dir ="rtl" lang = "ar">
<head>
	<title>تكنولوجيا</title>
	<link rel="stylesheet" href="topics.css" />
	<script src="main.js"></script>
	<meta charset="utf-8"/>
</head>
<body>
<h1>تكنولوجيا</h1>
<?php
	//$db_connect=mysqli_connect('localhost', 'root', 'password’, 'database') OR die('Not Connected');
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
		if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	else{
		$query="SELECT * FROM `topics-questions` WHERE topic_id=?";
		$tId=5;
		$stmt=mysqli_prepare($db_connect,$query);
		if(!$stmt)
			echo"f";
		mysqli_stmt_bind_param($stmt,"i",$tId);
		if(mysqli_stmt_execute($stmt));
		else
			echo "<p color='red'>failed</p>";
		mysqli_stmt_bind_result($stmt,$q_id,$t_id);
		$results=[];
		while(mysqli_stmt_fetch($stmt)){
			$results[]=[
				'qid'=>$q_id,
				'tid'=>$t_id
			];
		}
		mysqli_stmt_close($stmt);
		foreach($results as $res){
			//echo $ques_id;
			#$query2="SELECT * FROM questions WHERE ques_id=?";
			$query3="SELECT * FROM `answers` WHERE ques_id=?";
			$query2 = "SELECT * FROM `questions` WHERE ques_id=?";
			$stmt2 = mysqli_prepare($db_connect, $query2);
			$stmt3=mysqli_prepare($db_connect, $query3);
			if (!$stmt2) {
				die("Error in prepare statement: " . mysqli_error($db_connect));
			}
			mysqli_stmt_bind_param($stmt2,"i",$res['qid']);
			#mysqli_stmt_bind_param($stmt3,"i",$q_id);			
			mysqli_stmt_execute($stmt2);
			mysqli_stmt_bind_result($stmt2,$q2_id,$u_id,$ques);
			while(mysqli_stmt_fetch($stmt2)){
				echo "<div class='ques'><p>".htmlspecialchars($ques)."</p></div>";
			}
			mysqli_stmt_close($stmt2);
			mysqli_stmt_bind_param($stmt3,"i",$q_id);
			mysqli_stmt_execute($stmt3);
			mysqli_stmt_bind_result($stmt3,$q3_id,$u2_id,$ans_id,$ans);
			$anss[]=[];
			while(mysqli_stmt_fetch($stmt3)){
				$anss[]=[
					'q_id'=>$q3_id,
					'u_id'=>$u2_id,
					'ans_id'=>$ans_id,
					'ans'=>$ans
				];
			}
			if (!empty($anss)) {
				foreach($anss as $answ){
				    if (isset($answ['ans']) && $answ['ans'] !== null) {
						echo "<div class='ans'><p>" . htmlspecialchars($answ['ans']) . "</p></div>";
					} else {
					}   
				}
			} else {
				echo "<div class='ans'><p>لا توجد إجابات بعد.</p></div>";
			}
			mysqli_stmt_close($stmt3);
		}
	}
	?>
</body>
</html>
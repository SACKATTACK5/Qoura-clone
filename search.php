<!DOCTYPE html>
<html dir ="rtl" lang = "ar">
<head>
	<title>الرئيسية</title>
	<link rel="stylesheet" href="topics.css" />
	<meta charset="utf-8"/>
</head>
<body>
<h1>نتائج البحث</h1>
<?php
	//$db_connect=mysqli_connect('localhost', 'root', 'password’, 'database') OR die('Not Connected');
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	else{
		$searched=htmlspecialchars($_GET['searchbar']);
		$query="SELECT * FROM questions WHERE ques LIKE ?";
		$stmt=mysqli_prepare($db_connect,$query);
		$search="%$searched%";
		mysqli_stmt_bind_param($stmt,"s",$search);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$q_id,$u_id,$q);
		$results=[];
		while(mysqli_stmt_fetch($stmt)){
			$results[]=[
				'qid'=>$q_id,
				'uid'=>$u_id,
				'$q'=>$q
			];
		}
		mysqli_stmt_close($stmt);
		foreach($results as $res){
			$ques=htmlspecialchars($res['$q']);
			//echo $ques_id;
			echo "<div class='ques'><p>".htmlspecialchars($ques)."</p></div>";	
		}
	}
	?>
</body>
</html>
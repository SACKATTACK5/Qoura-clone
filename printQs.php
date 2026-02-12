<?php
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	$query="SELECT * FROM questions";
	$stmt=mysqli_prepare($db_connect,$query);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_bind_result($stmt,$qid,$uid,$ques);
	$results=[];
	while(mysqli_stmt_fetch($stmt)){
		$results[]=[
			'user_id'=>$uid,
			'ques_id'=>$qid,
			'ques'=>$ques
		];
	}
	mysqli_stmt_close($stmt);
	if(session_status()===PHP_SESSION_NONE)
		session_start();
	$mail=$_SESSION["email"];
	$quer="SELECT * FROM users WHERE email=?";
	$stmt=mysqli_prepare($db_connect,$quer);
	mysqli_stmt_bind_param($stmt,"s",$mail);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_bind_result($stmt,$uID,$email,$creation_date,$name,$pass);
	mysqli_stmt_fetch($stmt);
	mysqli_stmt_close($stmt);
	foreach($results as $row){
		$u_id=htmlspecialchars($row['user_id']);
		//echo"<p>'$u_id2'</p>";
		$q_id=htmlspecialchars($row['ques_id']);
		$query="SELECT user_name FROM users WHERE user_id=?";
		$stmt=mysqli_prepare($db_connect,$query);
		mysqli_stmt_bind_param($stmt,"i",$u_id);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$nam);
		mysqli_stmt_fetch($stmt);
		$uname=htmlspecialchars($nam);
		mysqli_stmt_close($stmt);
		if($uID!=$u_id){
			//echo "<p>'$u_id'</p>";
			//echo "<p>'$uID'</p>";
			echo "<div class='ques'><h3>".$uname."</h3><br/><p>".htmlspecialchars($row['ques'])."</p><a class='reply' onclick=\"ans('" . $q_id . "')\">&#11178;</a></div><br/>";
		}
		else{
			
			echo "<div class='ques'><h3>".$uname."</h3><br/><p>".htmlspecialchars($row['ques'])."</p><a class='reply' onclick=\"ans('" . $q_id . "')\">&#11178;</a><form method='POST' action='deleteQ.php'><input type='hidden' name='item_id' value='$q_id'><button type='submit' class='delete-btn'> حذف </button></form><a class='update' onclick=\"upd('" . $q_id . "')\">تعديل</a></div><br/>";
		}
		$query2="SELECT * FROM answers WHERE ques_id=?";
		$stmt=mysqli_prepare($db_connect,$query2);
		mysqli_stmt_bind_param($stmt,"i",$q_id);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$quid,$udid,$ans_id,$ans);
		$ress=[];
		while(mysqli_stmt_fetch($stmt)){
			$ress[]=[
				'user_id'=>$udid,
				'ques_id'=>$quid,
				'ans_id'=>$ans_id,
				'answer'=>$ans
			];
		}
		mysqli_stmt_close($stmt);
		foreach($ress as $row3){
			$u_id2=$row3['user_id'];
			$query3="SELECT * FROM users WHERE user_id=?";
			$stmt=mysqli_prepare($db_connect,$quer);
			mysqli_stmt_bind_param($stmt,"s",$u_id2);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt,$uuID,$uemail,$ucreation_date,$uname,$upass);
			mysqli_stmt_fetch($stmt);
			mysqli_stmt_close($stmt);
			$ans=htmlspecialchars($row3['answer']);
			echo "<div class='ans'><h3>".$uname."</h3><br/><p>".htmlspecialchars($ans)."</p></div><br/>";	
		}
		echo "<div class='line'></div>";
		echo "<div class='line2'></div>";
	}
	mysqli_close($db_connect);
?>
<script>
function ans(q_id) {
	document.getElementById("hidd").value=q_id;
	document.getElementById("ansPopup").style.display = "flex";
}
function upd(q_id) {
	document.getElementById("hidd2").value=q_id;
	document.getElementById("upPopup").style.display = "flex";
}
function closePopupA() {
  document.getElementById("ansPopup").style.display = "none";
}
function closePopupU() {
  document.getElementById("upPopup").style.display = "none";
}
window.onclick = function(event) {
  const popup2 = document.getElementById("ansPopup");
  if (event.target === popup2) {
    popup2.style.display = "none";
  }
};
window.onclick = function(event) {
  const popup3 = document.getElementById("upPopup");
  if (event.target === popup3) {
    popup3.style.display = "none";
  }
};
</script>
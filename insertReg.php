<?php require_once "PassSecurity.php";
	//$db_connect=mysqli_connect('localhost', 'root', 'password’, 'database') OR die('Not Connected');
	$db_connect=mysqli_connect('localhost', 'root', '', 'qaapp');
	if (!$db_connect) {
		die("Connection failed: " . mysqli_connect_error());
	}
	else{
		if(session_status()===PHP_SESSION_NONE)
			session_start();
		mysqli_set_charset($db_connect, 'UTF8'); 
		$creation_date=date("Y-m-d");
		$name=htmlspecialchars($_POST["identity"]);
		$mail=htmlspecialchars($_POST["mail"]);
		$pas=$_POST["password"];
		$hashed_pass=PassSecurity::hashPass($pas);
		$query2="SELECT EXISTS(SELECT 1 FROM users WHERE email=?)";
		$stmt=mysqli_prepare($db_connect,$query2);
		mysqli_stmt_bind_param($stmt,"s",$mail);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_bind_result($stmt,$exists);
		mysqli_stmt_fetch($stmt);
		mysqli_stmt_close($stmt);
		if($exists!=1){
			$query="insert into users (user_name,email,	creation_date, password) values(?,?,?,?)";	
			$_SESSION["email"]=$mail;
			$_SESSION["name"]=$name;
			$stmt=mysqli_prepare($db_connect,$query);
			mysqli_stmt_bind_param($stmt,"ssss",$name,$mail,$creation_date,$hashed_pass);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
			mysqli_close($db_connect);		
			header('Location:main.php');
			exit();
		}			
		else{
			session_unset();
			session_destroy();
			echo "<script>
				alert('البريد المدخل مستخدم');
				window.location.href = 'register.html';
				</script>";
			
		}
	}
?>

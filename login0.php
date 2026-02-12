<?php require "PassSecurity.php";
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
		$mail=htmlspecialchars($_POST["mail"]);
		$pas=$_POST["password"];
		$query="SELECT EXISTS(SELECT 1 FROM users WHERE email=?)";
		$stnt=mysqli_prepare($db_connect,$query);
		mysqli_stmt_bind_param($stnt,"s",$mail);
		mysqli_stmt_execute($stnt);
		mysqli_stmt_bind_result($stnt,$exists);
		mysqli_stmt_fetch($stnt);
		if($exists==1){
			mysqli_stmt_close($stnt);
			if(file_exists("lastuser.txt")){
				$file="lastuser.txt";
				file_put_contents($file,$mail);
			}
			$query2="SELECT * from users where email=?";

			$stnt=mysqli_prepare($db_connect,$query2);
			mysqli_stmt_bind_param($stnt,"s",$mail);
			mysqli_stmt_execute($stnt);
			mysqli_stmt_bind_result($stnt,$uid,$email,$creation_date,$name,$pass);
			mysqli_stmt_fetch($stnt);			
			$_SESSION["email"]=$mail;
			$_SESSION["name"]=$name;
			//var_dump(PassSecurity::verifyPass($pas, $pass));
			if(PassSecurity::verifyPass($pas,$pass)){
				mysqli_close($db_connect);	
				mysqli_stmt_close($stnt);
				header('Location:main.php');
				exit();
			}
			else{
				
				echo "<script>
					alert('كلمة المرور خاطئة!');
					window.location.href = 'login.html';
					</script>";
			}
				
			mysqli_stmt_close($stnt);
		}
		else{
			mysqli_stmt_close($stnt);
			echo "<script>
				alert('المستخدم غير موجود، اذهب لصفحة التسجيل و أنشئ حساباً');
				window.location.href = 'login.html';
				</script>";
			
		}
	}
?>
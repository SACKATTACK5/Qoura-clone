<?php
	class PassSecurity{
		public static function hashPass($pass){
			$options=[
				'cost'=>12
			];
			return password_hash($pass,PASSWORD_BCRYPT,$options);
		}
		public static function verifyPass($pass,$hash){
			return password_verify($pass,$hash);
		}
	}
?>
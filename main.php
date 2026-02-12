<!DOCTYPE html>
<html dir ="rtl" lang = "ar">
<head>
	<title>الرئيسية</title>
	<link rel="stylesheet" href="main.css" />
	<script src="main.js"></script>
	<meta charset="utf-8"/>
</head>
<body>

	<header>
		<dl class="list1">
			<dt><button class="askB" id="ask" onclick='ask()'>أضف سؤالاً</button></dt>
			<dt><a class ="user" href="User.php"><?php include 'getUser.php'; ?></a></dt>
			<dt><div class="select"><select size="1" id="selection" class="dropdown" onchange="goToTopic()">
					<option value="0">الموضوع</option>
					<option value="1">لغات</option>
					<option value="2">رياضيات</option>
					<option value="3">تكنولوجيا</option>
					<option value="4">طبخ</option>
				</select></div>
			</dt>
			<dt><a href ="deepseek.html">اسأل ديب سييك</a></dt>
		</dl>
		<div class="logo">
			<div class="circle"></div>
			<div class ="letters"></div>
		</div>
		<form action="search.php">
			<label for="searchbar">ابحث :</label>
			<input type="search" id="searchbar" name="searchbar" style="height:30px; border-radius: 38%" placeholder="ابحث هنا..."/>
			<input type="submit" value="" style="background: url('searchIcon.png') no-repeat; width: 30px; height: 30px; border: none; cursor:pointer;"/>
		</form>
		<form action="logout.php">
			<button type="submit" class="askB">الخروج</button>
		</form>
	</header>
	<div id="customPopup" class="popup">
		<div class="insidePopUp">
		<form action="storeQues.php" method="POST">
			<span class="quitAsk" onclick="closePopup()">&times;</span>
			
			<dl class="tips">
				<dt>صنف سؤالك حسب موضوعه حتى يسهل الوصول إليه.</dt>
				<dt>ابحث عن سؤالك، من الممكن أن ىيكون سئل من قبل.</dt>
			</dl>
			<dl>
			<dt class="sub"><label for ="s1">لغات</label>
			<input type="radio" name="s1"></dt>
			<dt class="sub"><label for ="s2">رياضيات</label>
			<input type="radio" name="s2"></dt>
			<dt class="sub"><label for ="s3">تكنولوجيا</label>
			<input type="radio" name="s3"></dt>
			<dt class="sub"><label for ="s4">طبخ</label>
			<input type="radio" name="s4"></dt>
			</dl><br/>
			<textarea rows="15" cols="30" name="ques" placeholder="اكتب هنا سؤالك"></textarea>
			<input type="submit" value="أضف" class="askB">
		</form>	
		</div>
	</div>
	<?php include 'printQs.php'; ?>
	<div id="ansPopup" class="popup">
		<div class="insidePopUp">
		<form action="storeAns.php" method="POST">
			<span class="quitAsk" onclick="closePopupA()">&times;</span>
			<textarea rows="15" cols="30" name="ans" placeholder="اكتب هنا الإجابة"></textarea>
			<input type="hidden" id="hidd" name="hidd">
			<input type="submit" value="أضف" class="askB">
		</form>
		</div>
	</div>
	<div id="upPopup" class="popup">
		<div class="insidePopUp">
		<form action="updateQ.php" method="POST">
			<span class="quitAsk" onclick="closePopupU()">&times;</span>
			<textarea rows="15" cols="30" name="updat" placeholder="عدل السؤال"></textarea>
			<input type="hidden" id="hidd2" name="hidd2">
			<input type="submit" value="عدل" class="askB">
		</form>
		</div>
	</div>
</body>
</html>
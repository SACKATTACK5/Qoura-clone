function ask() {
  document.getElementById("customPopup").style.display = "flex";
}
function closePopup() {
  document.getElementById("customPopup").style.display = "none";
}
function goToUser(){
	window.location.href="User.html";
}
function goToTopic(){
	var x = document.getElementById("selection").value;
	switch(x){
		case '1':
			window.location.href="langs.php";
			break;
		case '2':
			window.location.href="math.php";
			break;
		case '3':
			window.location.href="tech.php";
			break;
		case '4':
			window.location.href="cook.php";
			break;
		default: break;
	}
}
window.onclick = function(event) {
  const popup = document.getElementById("customPopup");
  if (event.target === popup) {
    popup.style.display = "none";
  }
};
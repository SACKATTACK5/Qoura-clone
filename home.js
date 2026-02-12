function setBackground(){
	if(getComputedStyle(document.documentElement).getPropertyValue('background-image')==='radial-gradient(circle, rgb(255, 255, 255), rgb(10, 102, 194))'){
		document.documentElement.style.setProperty('background-image',"linear-gradient(135deg, #0A66C2 0%, #5FBA7D 100%)");
		document.querySelector('.changeback').style.setProperty('background-image',"radial-gradient(circle,white,#0A66C2)");
	}else{
		document.documentElement.style.setProperty('background-image',"radial-gradient(circle,white,#0A66C2)");
		document.querySelector('.changeback').style.setProperty('background-image',"linear-gradient(135deg, #0A66C2 0%, #5FBA7D 100%)");	
	}
	//alert(getComputedStyle(document.documentElement).getPropertyValue('background'));
}
function goToLogin(){
	localStorage.setItem('background_image',getComputedStyle(document.documentElement).getPropertyValue('background-image'));
	window.location.href="login.html";
}
function goToReg(){
	localStorage.setItem('background_image',getComputedStyle(document.documentElement).getPropertyValue('background-image'));
	window.location.href="register.html";
}
function f2(){
	window.onload=function(){
		let savedBG=localStorage.getItem('background_image');
		if(savedBG){
			document.documentElement.style.setProperty('background_image',savedBG);
		}
		//localStorage.clear();
	}
}
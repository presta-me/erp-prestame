window.addEventListener("load", function () {
	function showPopup() {
	  	document.getElementById("t-popup1").classList.remove("ocultar");
	}


	if (localStorage.getItem("presiono") == null) {
	  	setInterval(showPopup, 7000); 
	}

	if(localStorage.getItem("presiono") != null){
		document.getElementById("video").src = "";
	}

	const btn_cerrar = document.getElementById("btnCerrar");

	btn_cerrar.addEventListener("click", function () {
	  	document.getElementsByClassName("t-overlay")[0].style.display = "none";
	  	document.getElementById("video").src = "";

	  	localStorage.setItem("presiono", true);
	});
});

<!DOCTYPE html>
<html lang="es">

<head>
	<META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Iniciar sesión | T-ONE ERP</title>
	<link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css"
		integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
		rel="stylesheet">
	<style>
		
		
		* {
			margin: 0;
			padding: 0;
			text-decoration: none;
			outline-color: #2F80ED;
		}

		body {
			font-family: 'Inter', sans-serif;
			background-color: #fff;
		}

		#id_error_display_fixed {
			top: 50% !important;
			left: 50% !important;
			transform: translate(-50%, -50%) !important;
			background-color: white;
			padding: 19px;
			box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23) !important;
		}

		#id-links-1 > a {
			color: #2F80ED;
		}

		/*Clase para agregar al links-1 para que se deshabilite el click*/
		.bloqlink {
			pointer-events: none;
			cursor: default;
		}


		#contenedor {
			display: flex;
			flex-direction: row;
			flex-wrap: wrap;
			height: 100vh;
		}

		#col1 {
			/*background-color: #2F80ED;*/
			background-attachment: fixed;
			background-size: cover;
			color: #fff;
			position: relative;
			width: 50%;

		}

		#col2 {
			width: 50%;
			background-color: #fff;
			display: flex;
			justify-content: center;
			align-items: center;

		}

		h1 {
			position: relative;
			justify-content: center;
			top: 25px;
			color: #fff !important;
			font-weight: 600;
			font-size: 36px;
			line-height: 44px;
			display: flex;
			align-items: center;

			/* Gray 1 */

			color: #333333;
		}

		h2 {
			margin-bottom: 15px;
		}

		h3 {
			margin-bottom: 3px;
		}

		div#col1 p {
			text-align: justify;
		}

		div#col1 h2 {
			text-align: left;
		}

		.login-content {
			background-color: #fff;
			align-self: center;
			width: 400px;
			height: 500px;
		}

		/* Full-width inputs */
		input[type=text],
		input[type=password] {
			width: 100%;
			padding: 12px 20px;
			margin: 8px 0;
			display: inline-block;
			border: 1px solid #a5a5a5;/*#71A2EC;*/
			border-radius: 5px;
			box-sizing: border-box;
			background-color: #fff;
			font-size: 15px;
			text-indent: 15px;
			/*border-left: 10px solid #2F80ED;*/
		}


		/* Set a style for all buttons */
		button {
			height: 45px;
			font-size: 15px;
			background-color: #2F80ED;
			color: white;
			padding: 14px 20px;
			border-radius: 5px;
			cursor: pointer;
			width: 100%;
			border: 0px;
			text-transform: uppercase;
			font-weight: bold;
		}

		/* Add a hover effect for buttons */
		button:hover {
			opacity: 0.8;
		}

		.btn-pointer {
			cursor: pointer;
		}




		/* Center the avatar image inside this container */
		.imgcontainer {
			text-align: center;
			margin-bottom: 10px !important;
			margin-top: 20px !important;
		}

		/* Avatar image */
		img.avatar {
			width: 92% !important;
		}


		.container-login {
			padding: 15px 16px 0px;
		}

		.container-bottom {
			padding: 16px 0px;
		}

		/* The "Forgot password" text */

		.ocultar {
			display: none !important;
		}

		.psw a:hover {
			color: #337ab7;
			text-decoration: underline;
			cursor: pointer;
		}


		.inputWithIcon {
			position: relative;
		}

		.inputWithIcon i {
			position: absolute;
			left: 85%;
			top: 13px;
			padding: 28px 15px;
			color: #aaa;
			transition: 0.3s;
		}
		.iconos {
			position: relative;
		}

		.iconos i {
			position: absolute;
			left: 2px;
			padding: 10px 10px;
			color: #aaa;
		}

		#reset_clave {
			text-align: center;
		}

		span.psw {
			float: initial;
			padding-top: 16px;
		}


		.lds-ellipsis {
			top: -30px;
			left: -22px;
			display: inline-block;
			position: relative;
			width: 20px;
			height: 15px;
		}

		.lds-ellipsis div {
			position: absolute;
			top: 33px;
			width: 8px;
			height: 8px;
			border-radius: 50%;
			background: #fff;
			animation-timing-function: cubic-bezier(0, 1, 1, 0);
		}

		.lds-ellipsis div:nth-child(1) {
			left: 8px;
			animation: lds-ellipsis1 0.6s infinite;
		}

		.lds-ellipsis div:nth-child(2) {
			left: 8px;
			animation: lds-ellipsis2 0.6s infinite;
		}


		.lds-ellipsis div:nth-child(3) {
			left: 32px;
			animation: lds-ellipsis2 0.6s infinite;
		}

		.lds-ellipsis div:nth-child(4) {
			left: 56px;
			animation: lds-ellipsis3 0.6s infinite;
		}

		/*Keys del css del movimiento de carga del btn_ingresar*/
		@keyframes lds-ellipsis1 {
			0% {
				transform: scale(0);
			}

			100% {
				transform: scale(1);
			}
		}

		@keyframes lds-ellipsis3 {
			0% {
				transform: scale(1);
			}

			100% {
				transform: scale(0);
			}
		}

		@keyframes lds-ellipsis2 {
			0% {
				transform: translate(0, 0);
			}

			100% {
				transform: translate(24px, 0);
			}
		}


		.fadex {
			animation-name: fade;
			animation-duration: 2.5s;
		}

		@keyframes fade {
			from {
				opacity: .4
			}

			to {
				opacity: 1
			}
		}


		/* Change styles for span and cancel button on extra small screens */
		@media screen and (max-width: 300px) {
			span.psw {
				display: block;
				float: none;
				text-align: center;
			}

		}

		/*Cuando la pantalla sea menor a 1320px
		la col1 se ocultara y la col2 tomara el ancho de toda la pantalla - login
		*/
		@media screen and (max-width: 1080px) {

			#col1 {
				display: none;

			}

			#col2 {
				width: 100%;
			}

			.login-content {
				width: 380px;
			}

		}

		/*Efectos css para las animaciones del lado de las  novedades*/


		.dot {
			cursor: pointer;
			height: 15px;
			width: 15px;
			margin: 0 2px;
			background-color: #bbb;
			border-radius: 50%;
			display: inline-block;
			transition: background-color 0.6s ease;

		}
		
		#listdot {
			text-align: center;
		}


		.activex {
			background-color: #fff;
		}

		.active,
		.dot:hover {
			background-color: #717171;
		}

		.slider {
			height: 90%;
			position: relative;
			overflow: hidden;
			display: -webkit-box;
			display: -webkit-flex;
			display: -ms-flexbox;
			display: flex;
			text-align: left;
			-webkit-flex-flow: row nowrap;
			-ms-flex-flow: row nowrap;
			flex-flow: row nowrap;
			-webkit-box-align: end;
			-webkit-align-items: flex-end;
			-ms-flex-align: end;
			align-items: flex-end;
			-webkit-box-pack: center;
			-ms-flex-pack: center;
			justify-content: center;
		}

		.slider__inner {
			margin-left: 60px;
			position: absolute;
			top: 40px;
			left: 0;
			width: 400%;
			-webkit-transition: left 0.4s;
			transition: left 0.4s;
			display: -webkit-box;
			display: -webkit-flex;
			display: -ms-flexbox;
			display: flex;
			-webkit-flex-flow: row nowrap;
			-ms-flex-flow: row nowrap;
			flex-flow: row nowrap;

		}

		.slider__contents {
			height: 450px;
			overflow-y: auto;
			padding: 2rem;
			display: -webkit-box;
			display: -webkit-flex;
			display: -ms-flexbox;
			display: flex;
			-webkit-box-flex: 1;
			-webkit-flex: 1;
			-ms-flex: 1;
			flex: 1;
			-webkit-flex-flow: column nowrap;
			-ms-flex-flow: column nowrap;
			flex-flow: column nowrap;
			-webkit-box-align: center;
			-ms-flex-align: center;
			-webkit-box-pack: center;
			-webkit-justify-content: center;
			-ms-flex-pack: center;
			justify-content: center;

		}

		.slider__image {
			font-size: 2.5rem;
			margin-bottom: 1rem;
			color: #fff;
		}

		.slider__caption {
			text-align: left;
			margin: 1rem 0 1rem;
			text-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
			text-transform: uppercase;
		}

		.slider__txt {
			width: 20%;
		}

	</style>

</head>

<body>

	
	<div id="contenedor" >

		<div id="col1" style="background-image: url('../_lib/libraries/grp/ejejmplo2/login/img/background_login.svg') ";>

			<h1>NOVEDADES</h1>
			<div class="slider">
				<div id="listdot"></div>
				<div class="slider__inner" id="slider__inner"></div>
			</div>

		</div> 
        
		<div id="col2">
				<div class="login-content">
				<form action=""  name="F1" method="post" 
               action="./" 
               target="_self">
					<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($nmgp_url_saida); ?>">
<input type="hidden" name="bok" value="OK">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">


					<div class="imgcontainer">
						<img src="../_lib/libraries/grp/ejejmplo2/login/img/logo_t-one.png" alt="T-ONE" class="avatar">
					</div>

					<div class="container-login">

						<div class="inputWithIcon">
							<label for="nit"></label>
							<div class="iconos"><i class="fas fa-building"></i></div><input type="password"
								class=" sc-js-input "  name="serial" id="id_sc_field_serial" value="<?php echo $this->form_encode_input($serial) ?>"  alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: true, autoTab: true, selectOnFocus: true, watermark: 'Ingrese el NIT', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  name="serial" id="id_sc_field_serial"
								required autofocus maxlength="40">
							<i style="top: -5px" id="pass_nit" class="fas fa-eye fa-lg fa-fw btn-pointer" aria-hidden="true"></i>
						</div>

						<div class="inputWithIcon">
							<label for="usuario"></label>
							<div class="iconos"><i class="fas fa-user"></i></div><input type="text" id="usu"
								name="login" class=" sc-js-input "  name="login" id="id_sc_field_login" value="<?php echo $this->form_encode_input($login) ?>"  alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: true, autoTab: true, selectOnFocus: true, watermark: 'Ingrese su usuario', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  required maxlength="40">
						</div>

						<div class="inputWithIcon">
							<label for="contraseña"></label>
							<div class="iconos"><i class="fas fa-lock"></i></div><input type="password" name="pswd"
								id="pass" class=" sc-js-input "  name="pswd" id="id_sc_field_pswd" value="<?php echo $this->form_encode_input($pswd) ?>"  alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: true, autoTab: true, selectOnFocus: true, watermark: 'Ingrese su clave', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  required maxlength="40">
							<i style="top: -5px" id="show-password" class="fas fa-eye fa-lg fa-fw btn-pointer" aria-hidden="true"></i>
						</div>


						<div class="container-bottom">
							<button type="submit" id="sub"  onclick="nm_atualiza('alterar');" ><span
									id="btn-text-ingresar">Ingresar</span>
								<div id="cargar" class="lds-ellipsis ocultar">
									<div></div>
									<div></div>
									<div></div>
									<div></div>
								</div>
							</button>

						</div>
						<div id="reset_clave">
							<span class="psw"><input type="hidden" name="links" value = "">
<input type="hidden" name="links_sc_target_name" value = "">
<div id="id-links-1" class="class-links ">
 <a href="javascript:nm_menu_link_links('app_retrieve_pswd', '_self')">Recuperar Contraseña</a>
</div></span>
						</div>

					</div>
				</form>
			</div>
		</div>
	</div>


	<script>
	
		window.addEventListener("load", function () {
			const showNit = document.querySelector("#pass_nit");
			const showPassword = document.querySelector("#show-password");
			const btn_ing = document.querySelector("#sub");


			showNit.addEventListener("click", function () {
				const nitInput = document.querySelector("#id_sc_field_serial");

				if (nitInput.type === "text") {
					nitInput.type = "password";
					showNit.classList.remove("fa-eye-slash");
				} else {
					nitInput.type = "text";
					showNit.classList.toggle("fa-eye-slash");
				}
			});

			showPassword.addEventListener("click", function () {
				const passwordInput = document.querySelector("#pass");

				if (passwordInput.type === "text") {
					passwordInput.type = "password";
					showPassword.classList.remove("fa-eye-slash");
				} else {
					passwordInput.type = "text";
					showPassword.classList.toggle("fa-eye-slash");
				}
			});



			btn_ing.addEventListener("click", function () {

				let nit = document.querySelector("#id_sc_field_serial").value;
				let usuario = document.querySelector("#usu").value;
				let pass = document.querySelector("#pass").value;
				if (nit.trim() != '' && usuario.trim() != '' && pass.trim() != '') {
					const cargar = document.querySelector("#cargar");
					const btn_span = document.querySelector("#btn-text-ingresar");
					cargar.classList.remove("ocultar");
					btn_span.textContent = "";
					const etiquetalink = document.querySelector("#id-links-1 a");
					etiquetalink.classList.toggle(".bloqlink");
				}
				

			});
			

			$("#slider__inner").empty();
			$("#listdot").empty();

			let slideContent = "";
			let fil = 1;

			erp_novedades.forEach(novedad => {

				if (fil == 1) {
					$("#listdot").append($("<span class='dot activex' onclick='currentSlide(" + fil + ")'></span>"));
				} else {
					$("#listdot").append($("<span class='dot' onclick='currentSlide(" + fil + ")'></span>"));
				}
				

				let detalleItem = "";

				novedad.detalles.forEach(detalle => {
					detalleItem += '<h3 class="slider__caption">'+detalle.titulo+'</h3><p class="slider__txt">'+detalle.contenido+'</p>';
				});

				slideContent += '<div class="slider__contents fadex">'+'<i class="slider__image "></i>'+
						'<h2>'+novedad.titulo+'</h2>'+detalleItem +'</div>';

				fil++;
			});

			$("#slider__inner").append($(slideContent));
			
			
		showSlides();


		}); 
	</script>

	<!--Aqui referenciamos con macros-->
	<script src="../_lib/libraries/grp/ejejmplo2/login/slider_carousel.js"></script>


	 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript">
  var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
  var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_userSweetAlertDisplayed = false;
 </SCRIPT>
        <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" />

<script>
var scFocusFirstErrorField = true;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("app_Login_sajax_js.php");
?>
<script type="text/javascript">
var Nm_Proc_Atualiz = false;
</script>
<script type="text/javascript">
<?php

include_once('app_Login_jquery.php');

?>
</script>
<script type="text/javascript">
 $(function() {
  scJQElementsAdd('');
  scJQGeneralAdd();
 });

</script>
<script type="text/javascript">
function NM_tp_critica(TP)
{
    if (TP == 0 || TP == 1 || TP == 2)
    {
        nmdg_tipo_crit = TP;
    }
}
</script> 
<?php
 include_once("app_Login_js0.php");
?>
<?php
$msgDefClose = isset($this->arr_buttons['bmessageclose']) ? $this->arr_buttons['bmessageclose']['value'] : 'Ok';
?>
<script type="text/javascript">
var scMsgDefTitle = "<?php if (isset($this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'])) {echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'];} ?>";
var scMsgDefButton = "Ok";
var scMsgDefClose = "<?php echo $msgDefClose; ?>";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->page; ?>";
</script>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_Login']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_Login']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
$sIconTitle = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
$sErrorIcon = (isset($_SESSION['scriptcase']['error_icon']['app_Login']) && '' != $_SESSION['scriptcase']['error_icon']['app_Login']) ? $_SESSION['scriptcase']['error_icon']['app_Login']  : "";
$sCloseIcon = (isset($_SESSION['scriptcase']['error_close']['app_Login']) && '' != trim($_SESSION['scriptcase']['error_close']['app_Login'])) ? $_SESSION['scriptcase']['error_close']['app_Login'] : "<td><input class=\"scButton_default\" type=\"button\" onClick=\"document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false\" value=\"X\" /></td>";
if ('' != $sIconTitle && '' != $sErrorIcon) {
    $sErrorIcon = '';
}
?>
<script type="text/javascript">
$(function() {
    $(document.F1).on("submit", function (e) {
        e.preventDefault();
    });
});

if (typeof scDisplayUserError === "undefined") {
    function scDisplayUserError(errorMessage) {
        scJs_alert("ERROR:\r\n" + errorMessage.replace(/<br \/>/gi, "<!--SC_NL-->"), function() {}, {type: "error"});
    }
}
if (typeof scDisplayUserDebug === "undefined") {
    function scDisplayUserDebug(debugMessage) {
        scJs_alert("DEBUG:\r\n" + debugMessage.replace(/<br \/>/gi, "<!--SC_NL-->"), function() {}, {type: "warning"});
    }
}
if (typeof scDisplayUserMessage === "undefined") {
    function scDisplayUserMessage(userMessage) {
        scJs_alert("MESSAGE:\r\n" + userMessage.replace(/<br \/>/gi, "<!--SC_NL-->"), function() {}, {type: "info"});
    }
}
</script>


	<script type="text/javascript" src="../_lib/libraries/grp/ejejmplo2/libs/js/error.js"></script>
</body>

</html>
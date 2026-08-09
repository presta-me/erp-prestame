function saludar(mensaje){
	$.alert({
		title: 'Advertencia',
		content: mensaje,
		type: 'orange',
		useBootstrap: false,
		boxWidth : '50%'
	});
}

// funcion para imprimir un contenido html
function PrintElem(elem){
	var mywindow = window.open("", "_blank");
	mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
	mywindow.document.write(`<style> @media print{ *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
	mywindow.document.write(elem.html());
	mywindow.document.write(`</body></html>`);
	mywindow.document.close(); // necessary for IE >= 10
	mywindow.focus(); // necessary for IE >= 10

	setTimeout(function(){
        mywindow.print();
        mywindow.close();
    }, 500);

	//mywindow.print();
	//mywindow.close();
	return true;
}

function PrintElem2(elem){
	var mywindow = window.open("", "_blank");
	mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
	mywindow.document.write(`<style> @media print{ *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
	mywindow.document.write(elem.html());
	mywindow.document.write(`</body></html>`);
	mywindow.document.close(); // necessary for IE >= 10
	mywindow.focus(); // necessary for IE >= 10
	mywindow.print();
	//mywindow.close();
	return true;
}

function PrintCodeBar(idarti){
	var idarticulo = (idarti > 0 ) ? idarti : 0 ;
	$.when(
		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '../blank_service_POS/index.php',
			data: {funcion: "printCodeBar", id_art : idarticulo }
		})
	).then(
		function(data, status, objRes){
			if(objRes.statusText == "OK" && data.data.estado == 'ok'){
				var html_print = ''+data.data.paper+'';
				console.log(html_print);
				printPaperCodes(html_print);
			}else{
				alert("no trajo datos");
			}
		}
	);
	
	function printPaperCodes(elem){
		var mywindow = window.open("", "_parent");
		mywindow.document.write(''+elem+'');
		mywindow.document.close(); // necessary for IE >= 10
		mywindow.focus(); // necessary for IE >= 10
		mywindow.print();
		mywindow.close();
		return true;
	}
}

// funcion para imprimir un html de causacion
function imprimir_ticket_causacion(codigo_doc){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "getCausacion", causacion: codigo_doc },
			success: function(res){
				if(res.state == "OK"){
					var html_obj = $(""+res.data+"");
					PrintElem(html_obj);
				}else{
					alert("Ocurrió un error al ingresar la factura");
				}
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert({title:"Error!",content:"Pagina no encontrada"});
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
	});	
}

function imprimir_ticket_io(codigo_doc,movi){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "getIoCaja", cod_ioc: codigo_doc, mov: movi },
			success: function(res){
				if(res.state == "OK"){
					var html_obj = $(""+res.data+"");
					PrintElem(html_obj);
				}else{
					alert("Ocurrió un error al ingresar la factura");
				}
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert({title:"Error!",content:"Pagina no encontrada"});
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
	});	
}


function imprimir_ticket_io2(codigo_doc,movi){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "getIoCaja", cod_ioc: codigo_doc, mov: movi },
			success: function(res){
				if(res.state == "OK"){
					var html_obj = $(""+res.data+"");
					PrintElem2(html_obj);
				}else{
					alert("Ocurrió un error al ingresar la factura");
				}
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert({title:"Error!",content:"Pagina no encontrada"});
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
	});	
}


function imprimir_ticket_banco(banco_id, movi_id){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "getBanco", banco_id: banco_id, movi_id: movi_id },
			success: function(res){
				if(res.state == "OK"){
					var html_obj = $(""+res.data+"");
					PrintElem(html_obj);
				}else{
					alert("Ocurrió un error al ingresar la factura");
				}
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert({title:"Error!",content:"Pagina no encontrada"});
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
	});	
}
	
function imprimir_ticket_banco2(banco_id, movi_id){
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "getBanco", banco_id: banco_id, movi_id: movi_id },
			success: function(res){
				if(res.state == "OK"){
					var html_obj = $(""+res.data+"");
					PrintElem2(html_obj);
				}else{
					alert("Ocurrió un error al ingresar la factura");
				}
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert({title:"Error!",content:"Pagina no encontrada"});
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
	});	
}

function imprimir_ticket_factura(id_factura, option){
	
	console.log(id_factura);
	
	$.ajax({
		type: 'POST',
		dataType: 'json',
		url: '../blank_service_POS/index.php',
		data: {funcion: "PrintUltima", codfact: id_factura},
		success: function(res){
			console.log(res);
			var lista_cots = res.data.cots;
			lista_cots.forEach(function(obj_cot){
				var factu = obj_cot.factura;
				var html_obj = $(""+factu+"");
				
				PrintElemFact(html_obj, option);
			});
		},
		error: function( jqXHR, textStatus, errorThrown ) {
			if (jqXHR.status === 0) {
				alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
			} else if (jqXHR.status == 404) {
				alert({title:"Error!",content:"Pagina no encontrada"});
			} else if (jqXHR.status == 500) {
				alert("Error!","Error interno del servidor");
			} else if (textStatus === 'timeout') {
				alert("Error!","Error tiempo de espera");
			} else if (textStatus === 'abort') {
				alert("Error!","Error peticion abortada.");
			} else {
				alert("Error!","Error no detectado: " + jqXHR.responseText);
			}   
		}
	});	
}

function PrintElemFact(elem, opt){
	
	var mywindow = window.open("", "_blank");

	mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
	mywindow.document.write(`<style> @media print{ div.med1{width: 30%; padding-top: 10px !important;} div.med2{width:70%; margin-left: 2% !important; } div.med{display: -webkit-inline-box;} *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;}  .item-detail{display:flex;justify-content: space-between;} .codd{font-size:18px !important;} .vlr{display:flex;justify-content: space-between;} p.item-detail span{width:33.33%;} span.der{float:rigth; text-align:right;} .item-detail{display:flex;justify-content: space-between;}  }</style></head><body>`);
	mywindow.document.write(elem.html());
	mywindow.document.write(`</body></html>`);

	mywindow.document.close(); // necessary for IE >= 10
	mywindow.focus(); // necessary for IE >= 10*/

	setTimeout(function(){
		mywindow.print();
		if(opt) {
			mywindow.close();
		}
		
	}, 500);
	return true;
}

function printcarguehab(idped){
	$.ajax({
			type: 'POST',
			dataType: 'json',
			url: '../service_restaurante_mesa/index.php',
			data: {funcion: "printhotel" , idpedido: idped },
			success: function(res){ 
				if(res.data){
					if(res.data.impresion != ''){
						var html_obj = $(""+res.data.impresion+"");
						
						newWin= window.open("", "_blank");
						newWin.document.write(`<html><head><title>` + document.title  + `</title>`);
						newWin.document.write(`<style> @media print{ *{line-height: 15px; margin:0 !important; padding:0 !important; font-family: 'MS Courier New', monospace} p {font-size: 12px !important;}h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{font-size: 12px;text-align: center;}.hfont{font-size: 15px !important;} body{margin:0 !important;padding: 0 !important}  html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;} .vlr{display:flex;justify-content: space-between;} span.der{float:rigth; text-align:right; width:25%;} span.izq{float:left; text-align:left; width:75%;} .neg{font-weight: bold;font-size: 14px;} body:after{content: 'COPIA'; font-size: 5em;  color: rgba(52, 166, 214, 0.4);z-index: 9999;display: flex;justify-content: center;position: fixed;top: 33%;right: 0;bottom: 0;left: 0; -webkit-pointer-events: none; -moz-pointer-events: none; -ms-pointer-events: none; -o-pointer-events: none; pointer-events: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;-o-user-select: none; user-select: none;} }</style></head><body>`);
						newWin.document.write(html_obj.html());
						newWin.document.write(`</body></html>`);

						newWin.document.close(); 
						newWin.focus(); 

						setTimeout(function(){
							newWin.print();
							newWin.close(); 
						}, 60);
					}
				}	
			},
			error: function( jqXHR, textStatus, errorThrown ) {
				if (jqXHR.status === 0) {
					alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
				} else if (jqXHR.status == 404) {
					alert("Error!","Pagina no encontrada");
				} else if (jqXHR.status == 500) {
					alert("Error!","Error interno del servidor");
				} else if (textStatus === 'timeout') {
					alert("Error!","Error tiempo de espera.");
				} else if (textStatus === 'abort') {
					alert("Error!","Error peticion abortada.");
				} else {
					alert("Error!","Error no detectado: " + jqXHR.responseText);
				}   
			}
		}); 
}
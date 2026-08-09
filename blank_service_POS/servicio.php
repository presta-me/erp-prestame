<?php
//__NM__servicio para peticiones ajax__NM__FUNCTION__NM__//
class Service{
	
	function index($params = NULL){
		$res = $this->createJSON("Hello world!", $params);
		echo $res;
	}

	function createJSON($data = null, $state=0){
		$JSON = ["data" => $data, "state" => $state];
		return json_encode($JSON);
	}
	
	function createJSON2($data = null, $state=0){
		return json_encode($data);
	}
	
	function getcolors($datos = []){
		$status = 'OK';
		echo $this->createJSON($datos, $status);
	}
	
	function get_cuentas_bancarias($datos = []){
		$status = 'OK';
		echo $this->createJSON($datos, $status);
	}

	function error(){
		$res = $this->createJSON("SE  HA PRODUCIDO UN ERROR", $params);
		echo $res;
	}

	function getClient($datos = null){
		$status = 'OK';
		$result = [];
		if($datos == null){
			$result = null;
		}else{
			foreach($datos as $res){
				array_push($result, $res);
			}
		}
		echo $this->createJSON($result,$status);
	}
	
	function getClientName($datos = null){
		$status = 'OK';
		$result = [];
		if($datos == null){
			$result = null;
		}else{
			foreach($datos as $res){
				array_push($result, $res);
			}
		}
		echo $this->createJSON($result,$status);
	}
	
	function getFel($datos = null){
		$status = 'OK';
		$result = [];
		if($datos == null){
			$result = null;
		}else{
			foreach($datos as $res){
				array_push($result, $res);
			}
		}
		echo $this->createJSON($result,$status);
	}
	
	function getClientAnticipo($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getClientPuntos($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getClientCreditosAprobados($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getClientNotasCre($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getpeso($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function verificar_resu($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function cajas($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function opencaja($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getArticleName($datos = null){
		$status = 'OK';
		$result = [];
		if($datos == null){
			$result = null;
		}else{
			foreach($datos as $res){
				array_push($result, $res);
			}
		}
		echo $this->createJSON($result,$status);
	}
	
	function getArticleName2($datos = null){
		$status = 'OK';
		$result = [];
		if($datos == null){
			$result = null;
		}else{
			foreach($datos as $res){
				array_push($result, $res);
			}
		}
		echo $this->createJSON($result,$status);
	}
	
	function createClient($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getTypeID($datos = null){
		$status = 'OK';
		$result = [];
		foreach($datos as $res){
			array_push($result, $res);
		}
		echo $this->createJSON($result,$status);
	}
	
	function getArticle($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getArtinv($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getArtinvall($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getArticle2($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getClientDet($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getDesc($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getArts($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	function getFacturas($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function getArts2($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function Lista($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	
	function RepairFel($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function SLN_INACTIVAS($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function getExiDet($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	
	function getArtsDet($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function cotizar($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function cotijson($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function cotizar_remi($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function pagar($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function pagar2($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function convfel($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function convfel2($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function pagtopag2($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function pagar_remi($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getRete($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function updateaiu($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function updateplaz($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getDocumento($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function PrintUltima($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getDocumento_remi($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function saveCotizacion($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function saveCotizacion_remi($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function printCotizacion($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function printCotizacion_remi($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getCausacion($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getIoCaja($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getBanco($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function serialesEstado($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getSolicitudesSeriales($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function printDocumentOne($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function printCodeBar($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function estado_credito($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function solicitud_cupo($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getDocsCredito($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function getDocsRemision($datos = null){
		$status = 'OK';
		echo $this->createJSON2($datos,$status);
	}
	
	function getExistencia($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function EstadoDoc($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function Consignacion($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function AnularDoc($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	
	function Folios($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function Download($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function EnvioCorreo($datos = null){
		$status = 'OK';
		echo $this->createJSON($datos,$status);
	}
	
	function getVendedorName($datos = null){      
		$status = 'OK'; 
		$result = []; 
		if($datos == null){ 
			$result = null; 
		}else{ 
			foreach($datos as $res){ 
				array_push($result, $res); 
			} 
		} 
		echo $this->createJSON($result,$status); 
	 }
	
	function getVendedorUsuario($datos = null){      
		$status = 'OK'; 
		$result = []; 
		if($datos == null){ 
			$result = null; 
		}else{ 
			foreach($datos as $res){ 
				array_push($result, $res); 
			} 
		} 
		echo $this->createJSON($result,$status); 
	 }
}

?>
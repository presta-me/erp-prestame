<?php

class grid_identifica_analiza_peligro_total
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;

   var $nm_data;

   //----- 
   function __construct($sc_page)
   {
      $this->sc_page = $sc_page;
      $this->nm_data = new nm_data("es");
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_identifica_analiza_peligro']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_identifica_analiza_peligro']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->tipo = $Busca_temp['tipo']; 
          $tmp_pos = strpos($this->tipo, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo))
          {
              $this->tipo = substr($this->tipo, 0, $tmp_pos);
          }
          $tipo_2 = $Busca_temp['tipo_input_2']; 
          $this->tipo_2 = $Busca_temp['tipo_input_2']; 
          $this->idanalisis = $Busca_temp['idanalisis']; 
          $tmp_pos = strpos($this->idanalisis, "##@@");
          if ($tmp_pos !== false && !is_array($this->idanalisis))
          {
              $this->idanalisis = substr($this->idanalisis, 0, $tmp_pos);
          }
          $idanalisis_2 = $Busca_temp['idanalisis_input_2']; 
          $this->idanalisis_2 = $Busca_temp['idanalisis_input_2']; 
          $this->idcargo = $Busca_temp['idcargo']; 
          $tmp_pos = strpos($this->idcargo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcargo))
          {
              $this->idcargo = substr($this->idcargo, 0, $tmp_pos);
          }
          $idcargo_2 = $Busca_temp['idcargo_input_2']; 
          $this->idcargo_2 = $Busca_temp['idcargo_input_2']; 
      } 
   }

   //---- 
   function quebra_geral_funcion($res_limit=false)
   {
      global $nada, $nm_lang , $proceso, $area, $descripcion, $tipo, $idcargo, $clase;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['contr_total_geral'] = "OK";
   } 

   //-----  idcargo
   function quebra_idcargo_funcion($idcargo, $arg_sum_idcargo) 
   {
      global $tot_idcargo, $proceso, $area, $descripcion, $tipo, $idcargo, $clase;
      $tot_idcargo = array() ;  
      $tot_idcargo[0] = $idcargo ; 
   }
   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $trab_saida;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $trab_saida;
   } 
function calculo_consecuencia()
{
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
$resultado=$this->nivel_riesgo ;



if($resultado==20)
	{
		$this->NM_field_style["clasificacion_tarea"] = "background-color:#5cd412;";
	}


if($resultado>=40 and $resultado<=120)
	{
		$this->NM_field_style["clasificacion_tarea"] = "background-color:#5cd412;";
	}



if($resultado>=150 and $resultado<=500)
	{
		 $this->NM_field_style["clasificacion_tarea"] = "background-color:#d60e30;";
	}


if($resultado>=600 and $resultado<=4000)
	{
 		 $this->NM_field_style["clasificacion_tarea"] = "background-color:#d60e30;";
	}
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function calculo_probabilidad()
{
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
$resultado=$this->nivel_probabilidad ;


switch ($resultado) {
    case 2:
		$this->NM_field_style["probabilidad"] = "background-color:#5cd412;";
        break;
    case 4:
       $this->NM_field_style["probabilidad"] = "background-color:#5cd412;";
        break;
    case 6:
        $this->NM_field_style["probabilidad"] = "background-color:#f0f018;";
        break;
	 case 8:
       $this->NM_field_style["probabilidad"] = "background-color:#f0f018;";
        break;
	case 10:
       $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
    case 12:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
    case 18:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
	 case 20:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
	case 24:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
    case 30:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
	 case 40:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
}
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function enlaces_head(){
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
}

?>

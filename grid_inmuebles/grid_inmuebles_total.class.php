<?php

class grid_inmuebles_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_inmuebles']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_inmuebles']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_inmuebles = $Busca_temp['id_inmuebles']; 
          $tmp_pos = strpos($this->id_inmuebles, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_inmuebles))
          {
              $this->id_inmuebles = substr($this->id_inmuebles, 0, $tmp_pos);
          }
          $this->area_id_zona = $Busca_temp['area_id_zona']; 
          $tmp_pos = strpos($this->area_id_zona, "##@@");
          if ($tmp_pos !== false && !is_array($this->area_id_zona))
          {
              $this->area_id_zona = substr($this->area_id_zona, 0, $tmp_pos);
          }
          $this->propietario_id_propietario = $Busca_temp['propietario_id_propietario']; 
          $tmp_pos = strpos($this->propietario_id_propietario, "##@@");
          if ($tmp_pos !== false && !is_array($this->propietario_id_propietario))
          {
              $this->propietario_id_propietario = substr($this->propietario_id_propietario, 0, $tmp_pos);
          }
          $this->ubicacion_id_ubicacion = $Busca_temp['ubicacion_id_ubicacion']; 
          $tmp_pos = strpos($this->ubicacion_id_ubicacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->ubicacion_id_ubicacion))
          {
              $this->ubicacion_id_ubicacion = substr($this->ubicacion_id_ubicacion, 0, $tmp_pos);
          }
          $this->propiedad_id_propiedad = $Busca_temp['propiedad_id_propiedad']; 
          $tmp_pos = strpos($this->propiedad_id_propiedad, "##@@");
          if ($tmp_pos !== false && !is_array($this->propiedad_id_propiedad))
          {
              $this->propiedad_id_propiedad = substr($this->propiedad_id_propiedad, 0, $tmp_pos);
          }
          $this->direccion = $Busca_temp['direccion']; 
          $tmp_pos = strpos($this->direccion, "##@@");
          if ($tmp_pos !== false && !is_array($this->direccion))
          {
              $this->direccion = substr($this->direccion, 0, $tmp_pos);
          }
          $this->operacion = $Busca_temp['operacion']; 
          $tmp_pos = strpos($this->operacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->operacion))
          {
              $this->operacion = substr($this->operacion, 0, $tmp_pos);
          }
          $this->correo = $Busca_temp['correo']; 
          $tmp_pos = strpos($this->correo, "##@@");
          if ($tmp_pos !== false && !is_array($this->correo))
          {
              $this->correo = substr($this->correo, 0, $tmp_pos);
          }
          $this->valor = $Busca_temp['valor']; 
          $tmp_pos = strpos($this->valor, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor))
          {
              $this->valor = substr($this->valor, 0, $tmp_pos);
          }
          $valor_2 = $Busca_temp['valor_input_2']; 
          $this->valor_2 = $Busca_temp['valor_input_2']; 
          $this->admoninmueble = $Busca_temp['admoninmueble']; 
          $tmp_pos = strpos($this->admoninmueble, "##@@");
          if ($tmp_pos !== false && !is_array($this->admoninmueble))
          {
              $this->admoninmueble = substr($this->admoninmueble, 0, $tmp_pos);
          }
          $this->fechaingreso = $Busca_temp['fechaingreso']; 
          $tmp_pos = strpos($this->fechaingreso, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechaingreso))
          {
              $this->fechaingreso = substr($this->fechaingreso, 0, $tmp_pos);
          }
          $fechaingreso_2 = $Busca_temp['fechaingreso_input_2']; 
          $this->fechaingreso_2 = $Busca_temp['fechaingreso_input_2']; 
          $this->estrato = $Busca_temp['estrato']; 
          $tmp_pos = strpos($this->estrato, "##@@");
          if ($tmp_pos !== false && !is_array($this->estrato))
          {
              $this->estrato = substr($this->estrato, 0, $tmp_pos);
          }
          $estrato_2 = $Busca_temp['estrato_input_2']; 
          $this->estrato_2 = $Busca_temp['estrato_input_2']; 
          $this->metros = $Busca_temp['metros']; 
          $tmp_pos = strpos($this->metros, "##@@");
          if ($tmp_pos !== false && !is_array($this->metros))
          {
              $this->metros = substr($this->metros, 0, $tmp_pos);
          }
          $metros_2 = $Busca_temp['metros_input_2']; 
          $this->metros_2 = $Busca_temp['metros_input_2']; 
          $this->dormitorios = $Busca_temp['dormitorios']; 
          $tmp_pos = strpos($this->dormitorios, "##@@");
          if ($tmp_pos !== false && !is_array($this->dormitorios))
          {
              $this->dormitorios = substr($this->dormitorios, 0, $tmp_pos);
          }
          $dormitorios_2 = $Busca_temp['dormitorios_input_2']; 
          $this->dormitorios_2 = $Busca_temp['dormitorios_input_2']; 
          $this->banos = $Busca_temp['banos']; 
          $tmp_pos = strpos($this->banos, "##@@");
          if ($tmp_pos !== false && !is_array($this->banos))
          {
              $this->banos = substr($this->banos, 0, $tmp_pos);
          }
          $banos_2 = $Busca_temp['banos_input_2']; 
          $this->banos_2 = $Busca_temp['banos_input_2']; 
          $this->llaves = $Busca_temp['llaves']; 
          $tmp_pos = strpos($this->llaves, "##@@");
          if ($tmp_pos !== false && !is_array($this->llaves))
          {
              $this->llaves = substr($this->llaves, 0, $tmp_pos);
          }
          $llaves_2 = $Busca_temp['llaves_input_2']; 
          $this->llaves_2 = $Busca_temp['llaves_input_2']; 
          $this->sala = $Busca_temp['sala']; 
          $tmp_pos = strpos($this->sala, "##@@");
          if ($tmp_pos !== false && !is_array($this->sala))
          {
              $this->sala = substr($this->sala, 0, $tmp_pos);
          }
          $sala_2 = $Busca_temp['sala_input_2']; 
          $this->sala_2 = $Busca_temp['sala_input_2']; 
          $this->comedor = $Busca_temp['comedor']; 
          $tmp_pos = strpos($this->comedor, "##@@");
          if ($tmp_pos !== false && !is_array($this->comedor))
          {
              $this->comedor = substr($this->comedor, 0, $tmp_pos);
          }
          $comedor_2 = $Busca_temp['comedor_input_2']; 
          $this->comedor_2 = $Busca_temp['comedor_input_2']; 
          $this->cocina = $Busca_temp['cocina']; 
          $tmp_pos = strpos($this->cocina, "##@@");
          if ($tmp_pos !== false && !is_array($this->cocina))
          {
              $this->cocina = substr($this->cocina, 0, $tmp_pos);
          }
          $cocina_2 = $Busca_temp['cocina_input_2']; 
          $this->cocina_2 = $Busca_temp['cocina_input_2']; 
          $this->terraza = $Busca_temp['terraza']; 
          $tmp_pos = strpos($this->terraza, "##@@");
          if ($tmp_pos !== false && !is_array($this->terraza))
          {
              $this->terraza = substr($this->terraza, 0, $tmp_pos);
          }
          $terraza_2 = $Busca_temp['terraza_input_2']; 
          $this->terraza_2 = $Busca_temp['terraza_input_2']; 
          $this->hservicio = $Busca_temp['hservicio']; 
          $tmp_pos = strpos($this->hservicio, "##@@");
          if ($tmp_pos !== false && !is_array($this->hservicio))
          {
              $this->hservicio = substr($this->hservicio, 0, $tmp_pos);
          }
          $hservicio_2 = $Busca_temp['hservicio_input_2']; 
          $this->hservicio_2 = $Busca_temp['hservicio_input_2']; 
          $this->patio = $Busca_temp['patio']; 
          $tmp_pos = strpos($this->patio, "##@@");
          if ($tmp_pos !== false && !is_array($this->patio))
          {
              $this->patio = substr($this->patio, 0, $tmp_pos);
          }
          $patio_2 = $Busca_temp['patio_input_2']; 
          $this->patio_2 = $Busca_temp['patio_input_2']; 
          $this->zlabores = $Busca_temp['zlabores']; 
          $tmp_pos = strpos($this->zlabores, "##@@");
          if ($tmp_pos !== false && !is_array($this->zlabores))
          {
              $this->zlabores = substr($this->zlabores, 0, $tmp_pos);
          }
          $zlabores_2 = $Busca_temp['zlabores_input_2']; 
          $this->zlabores_2 = $Busca_temp['zlabores_input_2']; 
          $this->estudio = $Busca_temp['estudio']; 
          $tmp_pos = strpos($this->estudio, "##@@");
          if ($tmp_pos !== false && !is_array($this->estudio))
          {
              $this->estudio = substr($this->estudio, 0, $tmp_pos);
          }
          $estudio_2 = $Busca_temp['estudio_input_2']; 
          $this->estudio_2 = $Busca_temp['estudio_input_2']; 
          $this->ascensor = $Busca_temp['ascensor']; 
          $tmp_pos = strpos($this->ascensor, "##@@");
          if ($tmp_pos !== false && !is_array($this->ascensor))
          {
              $this->ascensor = substr($this->ascensor, 0, $tmp_pos);
          }
          $ascensor_2 = $Busca_temp['ascensor_input_2']; 
          $this->ascensor_2 = $Busca_temp['ascensor_input_2']; 
          $this->piscina = $Busca_temp['piscina']; 
          $tmp_pos = strpos($this->piscina, "##@@");
          if ($tmp_pos !== false && !is_array($this->piscina))
          {
              $this->piscina = substr($this->piscina, 0, $tmp_pos);
          }
          $piscina_2 = $Busca_temp['piscina_input_2']; 
          $this->piscina_2 = $Busca_temp['piscina_input_2']; 
          $this->garaje = $Busca_temp['garaje']; 
          $tmp_pos = strpos($this->garaje, "##@@");
          if ($tmp_pos !== false && !is_array($this->garaje))
          {
              $this->garaje = substr($this->garaje, 0, $tmp_pos);
          }
          $garaje_2 = $Busca_temp['garaje_input_2']; 
          $this->garaje_2 = $Busca_temp['garaje_input_2']; 
          $this->jardines = $Busca_temp['jardines']; 
          $tmp_pos = strpos($this->jardines, "##@@");
          if ($tmp_pos !== false && !is_array($this->jardines))
          {
              $this->jardines = substr($this->jardines, 0, $tmp_pos);
          }
          $jardines_2 = $Busca_temp['jardines_input_2']; 
          $this->jardines_2 = $Busca_temp['jardines_input_2']; 
          $this->closet = $Busca_temp['closet']; 
          $tmp_pos = strpos($this->closet, "##@@");
          if ($tmp_pos !== false && !is_array($this->closet))
          {
              $this->closet = substr($this->closet, 0, $tmp_pos);
          }
          $closet_2 = $Busca_temp['closet_input_2']; 
          $this->closet_2 = $Busca_temp['closet_input_2']; 
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $propietario_id_propietario, $propiedad_id_propiedad, $ubicacion_id_ubicacion, $area_id_zona, $operacion, $empleados_id_empleado;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq']; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['contr_total_geral'] = "OK";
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
function enlaces_head(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
}

?>

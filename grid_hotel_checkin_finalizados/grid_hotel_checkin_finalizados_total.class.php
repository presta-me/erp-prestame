<?php

class grid_hotel_checkin_finalizados_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_hotel_checkin_finalizados']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_hotel_checkin_finalizados']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id = $Busca_temp['id']; 
          $tmp_pos = strpos($this->id, "##@@");
          if ($tmp_pos !== false && !is_array($this->id))
          {
              $this->id = substr($this->id, 0, $tmp_pos);
          }
          $this->fecha_entrada = $Busca_temp['fecha_entrada']; 
          $tmp_pos = strpos($this->fecha_entrada, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_entrada))
          {
              $this->fecha_entrada = substr($this->fecha_entrada, 0, $tmp_pos);
          }
          $fecha_entrada_2 = $Busca_temp['fecha_entrada_input_2']; 
          $this->fecha_entrada_2 = $Busca_temp['fecha_entrada_input_2']; 
          $this->fecha_salida = $Busca_temp['fecha_salida']; 
          $tmp_pos = strpos($this->fecha_salida, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_salida))
          {
              $this->fecha_salida = substr($this->fecha_salida, 0, $tmp_pos);
          }
          $fecha_salida_2 = $Busca_temp['fecha_salida_input_2']; 
          $this->fecha_salida_2 = $Busca_temp['fecha_salida_input_2']; 
          $this->fecha_creacion = $Busca_temp['fecha_creacion']; 
          $tmp_pos = strpos($this->fecha_creacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_creacion))
          {
              $this->fecha_creacion = substr($this->fecha_creacion, 0, $tmp_pos);
          }
          $fecha_creacion_2 = $Busca_temp['fecha_creacion_input_2']; 
          $this->fecha_creacion_2 = $Busca_temp['fecha_creacion_input_2']; 
          $this->cliente_id = $Busca_temp['cliente_id']; 
          $tmp_pos = strpos($this->cliente_id, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente_id))
          {
              $this->cliente_id = substr($this->cliente_id, 0, $tmp_pos);
          }
          $this->client_factura_id = $Busca_temp['client_factura_id']; 
          $tmp_pos = strpos($this->client_factura_id, "##@@");
          if ($tmp_pos !== false && !is_array($this->client_factura_id))
          {
              $this->client_factura_id = substr($this->client_factura_id, 0, $tmp_pos);
          }
          $this->usuario = $Busca_temp['usuario']; 
          $tmp_pos = strpos($this->usuario, "##@@");
          if ($tmp_pos !== false && !is_array($this->usuario))
          {
              $this->usuario = substr($this->usuario, 0, $tmp_pos);
          }
          $this->estado = $Busca_temp['estado']; 
          $tmp_pos = strpos($this->estado, "##@@");
          if ($tmp_pos !== false && !is_array($this->estado))
          {
              $this->estado = substr($this->estado, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $cliente_id, $client_factura_id, $proposito_viaje, $centro_costo;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['where_pesq']; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_hotel_checkin_finalizados']['contr_total_geral'] = "OK";
   } 

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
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
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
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
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
function tiene_registro_rnt()
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT otras_configuraciones FROM hotel_config LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_config = false;
          $this->ds_config_erro = $this->Db->ErrorMsg();
      } 
;

$tiene_rnt = false;

if (!empty($this->ds_config ) && !empty($this->ds_config[0][0])) {
	$data = json_decode($this->ds_config[0][0], true);
	
	if (!empty($data['rnt_codigo']) && !empty($data['token_pms'])) {
		$tiene_rnt = true;
	}
}

return $tiene_rnt;
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
function verify_sec_apps($app_name, $app_description) 
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
  	
	 
      $nm_select = "SELECT description, modulo_id, submodulo_id FROM sec_apps WHERE app_name = '".$app_name."'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_app_name = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_app_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_app_name = false;
          $this->ds_app_name_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (!empty($this->ds_app_name )) {
		
		$app_detalles = $this->get_app_details($app_description);
		
		if (!isset($this->ds_app_name[0][0]) && $app_detalles) {
    
			$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

		} else {

			if ($app_detalles) {

				if ($app_detalles[0] != $this->ds_app_name[0][0] || $app_detalles[1] != $this->ds_app_name[0][1] || $app_detalles[2] != $this->ds_app_name[0][2]) {

					$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

				}

			}

		}
		
	}
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
function get_app_details($raw_description)
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
  	
	if ($raw_description != '') {
		return explode("_", $raw_description);
	}
	
	return [];

$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
function update_sec_apps($app_name, $description, $module, $submodule) 
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
  
	
     $nm_select = " 		UPDATE sec_apps SET  			description = '".trim($description)."',  			modulo_id = '".trim($module)."', 			submodulo_id = '".trim($submodule)."' 		WHERE  			app_name = '".$app_name."' 	"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
function isUserNotLogged()
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
if (!isset($_SESSION['logged_date_login'])) {$_SESSION['logged_date_login'] = "";}
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($_SESSION['logged_user'])) {$_SESSION['logged_user'] = "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
  
     
      $nm_select = "
		SELECT 
			count(*) 
		FROM 
			sec_logged 
		WHERE 
			login = '". $this->sc_temp_logged_user . "' AND 
			date_login = '". $this->sc_temp_logged_date_login ."' AND 
			sc_session <> '_SC_FAIL_SC_'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs_logged = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs_logged = false;
          $this->rs_logged_erro = $this->Db->ErrorMsg();
      } 
;
	
    if ($this->rs_logged[0][0] != 1) {
        return true;
    }
	
	return false;
if (isset($this->sc_temp_logged_user)) {$_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) {$_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
function ifUserNotLoggedRedirToAppLogin () 
{
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'on';
  
	if ($this->isUserNotLogged()) {
		 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('app_Login') . "/", $this->nm_location, "","_parent", 440, 630, "ret_self");
 };
	}
$_SESSION['scriptcase']['grid_hotel_checkin_finalizados']['contr_erro'] = 'off';
}
}

?>

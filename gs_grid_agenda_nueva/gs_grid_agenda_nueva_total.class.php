<?php

class gs_grid_agenda_nueva_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['gs_grid_agenda_nueva']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_grid_agenda_nueva']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $id_paciente;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['contr_total_geral'] = "OK";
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
function BOOTSTRAP_MODAL($tipo_modal, $titulo_modal, $app_name, $modal_size, $height, $globales)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
$frame_name = "frame_".$app_name;
$html_string = '
    <div class="'.$tipo_modal.'" id="modal_'.$app_name.'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal'.$modal_size.'">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">'.$titulo_modal.'</h1>
                    <button id="cerrar_modal_'.$app_name.'" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe src="" frameborder="0" id="'.$frame_name.'" width="100%" style="overflow:auto; height:'.$height.'px;"></iframe>
                </div>
            </div>
        </div>
    </div>';

    

return $html_string;




$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function CHECK_RECORD($check_table, $in_consulta, $in_control, $condicion)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  


$check_where = "consulta = '$in_consulta' AND control = '$in_control' AND $condicion"; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
	$resultado = 0;
}
elseif ($this->dataset->EOF)
{
	$resultado = 0;
}
else
{
	$resultado = 1;
}

return $resultado;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function MENSAJE_ESPECIALISTA($especialist)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
$params = array(
'title' => '',
'type' => 'warning',
'showConfirmButton' => true,
'position' => 'top',
'toast' => true
);

	$this->nm_mens_alert[] = "Seleccione un especialista!";$this->nm_params_alert[] = $params;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT name, int_ext, nom_ext FROM sec_users WHERE login = '$this->id_medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_name = array();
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
                        $this->ds_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_name = false;
          $this->ds_name_erro = $this->Db->ErrorMsg();
      } 
;
	$tipo_usuario = $this->ds_name[0][1];
	$id_empleado = $this->ds_name[0][0];
	$id_tercero = $this->ds_name[0][2];
	if(!empty($this->ds_name ))
	{
		switch($tipo_usuario)
		{
			case 0://empleados
				 
      $nm_select = "SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido), mail FROM empleados WHERE id_t = $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomempleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nomempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomempleado = false;
          $this->ds_nomempleado_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomempleado[0][0]);
				break;
			case 1://externos
				 
      $nm_select = "SELECT razonsocial, email FROM terceros WHERE id = $id_tercero"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomexterno = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nomexterno[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomexterno = false;
          $this->ds_nomexterno_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomexterno[0][0]);
				break;
		}
	}
	else
	{
		$nombre_medico = "No definido";
	}
	return $nombre_medico;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT CONCAT(primer_nom,\" \",segundo_nom,\" \",primer_apell,\" \",segundo_apell) FROM clientes WHERE id_cliente = $id_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paciente = false;
          $this->ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;
	$this->nombre_pac = strtoupper($this->ds_paciente[0][0]);
	return $this->nombre_pac;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
}

?>

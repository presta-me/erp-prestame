<?php

class grid_identifica_analiza_peligro_csv
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Tit_doc;
   var $Delim_dados;
   var $Delim_line;
   var $Delim_col;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_csv()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Csv_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
     global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo     = "sc_csv";
      $this->Arquivo    .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo    .= "_grid_identifica_analiza_peligro";
      $this->Arquivo    .= ".csv";
      $this->Tit_doc    = "grid_identifica_analiza_peligro.csv";
      $this->Delim_dados = "\"";
      $this->Delim_col   = ";";
      $this->Delim_line  = "\r\n";
   }

   //----- 
   function grava_arquivo()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Csv_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $csv_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca']))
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
          $this->tipo_2 = $Busca_temp['tipo_input_2']; 
          $this->idanalisis = $Busca_temp['idanalisis']; 
          $tmp_pos = strpos($this->idanalisis, "##@@");
          if ($tmp_pos !== false && !is_array($this->idanalisis))
          {
              $this->idanalisis = substr($this->idanalisis, 0, $tmp_pos);
          }
          $this->idanalisis_2 = $Busca_temp['idanalisis_input_2']; 
          $this->idcargo = $Busca_temp['idcargo']; 
          $tmp_pos = strpos($this->idcargo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcargo))
          {
              $this->idcargo = substr($this->idcargo, 0, $tmp_pos);
          }
          $this->idcargo_2 = $Busca_temp['idcargo_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->csv_registro = "";
         $this->NM_prim_col  = 0;
         $this->proceso = $rs->fields[0] ;  
         $this->proceso = (string)$this->proceso;
         $this->area = $rs->fields[1] ;  
         $this->area = (string)$this->area;
         $this->funcion = $rs->fields[2] ;  
         $this->rutina = $rs->fields[3] ;  
         $this->rutina = (string)$this->rutina;
         $this->descripcion = $rs->fields[4] ;  
         $this->tipo = $rs->fields[5] ;  
         $this->tipo = (string)$this->tipo;
         $this->efectos = $rs->fields[6] ;  
         $this->control_fuente = $rs->fields[7] ;  
         $this->control_medio = $rs->fields[8] ;  
         $this->control_persona = $rs->fields[9] ;  
         $this->nivel_deficiencia = $rs->fields[10] ;  
         $this->nivel_deficiencia = (string)$this->nivel_deficiencia;
         $this->nivel_exposicion = $rs->fields[11] ;  
         $this->nivel_exposicion = (string)$this->nivel_exposicion;
         $this->nivel_probabilidad = $rs->fields[12] ;  
         $this->nivel_probabilidad = (string)$this->nivel_probabilidad;
         $this->probabilidad = $rs->fields[13] ;  
         $this->nivel_consecuencia = $rs->fields[14] ;  
         $this->nivel_consecuencia = (string)$this->nivel_consecuencia;
         $this->nivel_riesgo = $rs->fields[15] ;  
         $this->nivel_riesgo = (string)$this->nivel_riesgo;
         $this->valoracion_riesgo = $rs->fields[16] ;  
         $this->clasificacion_tarea = $rs->fields[17] ;  
         $this->num_expuestos = $rs->fields[18] ;  
         $this->num_expuestos = (string)$this->num_expuestos;
         $this->peor_consec = $rs->fields[19] ;  
         $this->existencia_legal = $rs->fields[20] ;  
         $this->existencia_legal = (string)$this->existencia_legal;
         $this->idanalisis = $rs->fields[21] ;  
         $this->idanalisis = (string)$this->idanalisis;
         $this->idcargo = $rs->fields[22] ;  
         $this->idcargo = (string)$this->idcargo;
         $this->clase = $rs->fields[23] ;  
         $this->clase = (string)$this->clase;
         $this->detalle_control = $rs->fields[24] ;  
         //----- lookup - proceso
         $this->look_proceso = $this->proceso; 
         $this->Lookup->lookup_proceso($this->look_proceso, $this->proceso) ; 
         $this->look_proceso = ($this->look_proceso == "&nbsp;") ? "" : $this->look_proceso; 
         //----- lookup - area
         $this->look_area = $this->area; 
         $this->Lookup->lookup_area($this->look_area, $this->area) ; 
         $this->look_area = ($this->look_area == "&nbsp;") ? "" : $this->look_area; 
         //----- lookup - funcion
         $this->look_funcion = $this->funcion; 
         $this->Lookup->lookup_funcion($this->look_funcion) ; 
         $this->look_funcion = ($this->look_funcion == "&nbsp;") ? "" : $this->look_funcion; 
         //----- lookup - rutina
         $this->look_rutina = $this->rutina; 
         $this->Lookup->lookup_rutina($this->look_rutina); 
         $this->look_rutina = ($this->look_rutina == "&nbsp;") ? "" : $this->look_rutina; 
         //----- lookup - descripcion
         $this->look_descripcion = $this->descripcion; 
         $this->Lookup->lookup_descripcion($this->look_descripcion, $this->descripcion) ; 
         $this->look_descripcion = ($this->look_descripcion == "&nbsp;") ? "" : $this->look_descripcion; 
         //----- lookup - tipo
         $this->look_tipo = $this->tipo; 
         $this->Lookup->lookup_tipo($this->look_tipo, $this->tipo) ; 
         $this->look_tipo = ($this->look_tipo == "&nbsp;") ? "" : $this->look_tipo; 
         //----- lookup - idcargo
         $this->look_idcargo = $this->idcargo; 
         $this->Lookup->lookup_idcargo($this->look_idcargo, $this->idcargo) ; 
         $this->look_idcargo = ($this->look_idcargo == "&nbsp;") ? "" : $this->look_idcargo; 
         //----- lookup - clase
         $this->look_clase = $this->clase; 
         $this->Lookup->lookup_clase($this->look_clase, $this->clase) ; 
         $this->look_clase = ($this->look_clase == "&nbsp;") ? "" : $this->look_clase; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         $_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro']='off';




$ids_det = explode(";",$this->detalle_control );
$list_ids = "";
if(count($ids_det) > 1){
	$list_ids = implode(",",$ids_det);
}else{
	$list_ids = $ids_det[0];
}

 
      $nm_select = "select id_medida_control, descripcion from medidas_de_control_detalle where id_detalle in ($list_ids) order by id_medida_control ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->control_det = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->control_det[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->control_det = false;
          $this->control_det_erro = $this->Db->ErrorMsg();
      } 
;

$array_controles = array();

for($i=0; $i< count($this->control_det ); $i++){
	$medida = $this->control_det[$i][0];
	$detalle = $this->control_det[$i][1];
	$array_controles[$medida] .= "<li>$detalle</li>";;
}

$array_controles[1] = (!empty($array_controles[1])) ? $array_controles[1] : '';
$this->ctrl_elim  = "<ul>".$array_controles[1]."</ul>";
$array_controles[2] = (!empty($array_controles[2])) ? $array_controles[2] : '';
$this->ctrl_susti  = "<ul>$array_controles[2]</ul>";
$array_controles[3] = (!empty($array_controles[3])) ? $array_controles[3] : '';
$this->ctrl_inge  = "<ul>$array_controles[3]</ul>";
$array_controles[4] = (!empty($array_controles[4])) ? $array_controles[4] : '';
$this->ctrl_sena  = "<ul>$array_controles[4]</ul>";
$array_controles[5] = (!empty($array_controles[5])) ? $array_controles[5] : '';
$this->ctrl_admtvo  = "<ul>$array_controles[5]</ul>";
$array_controles[6] = (!empty($array_controles[6])) ? $array_controles[6] : '';
$this->ctrl_epp  = "<ul>$array_controles[6]</ul>";

$this->calculo_probabilidad();$this->calculo_consecuencia();
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->csv_registro .= $this->Delim_line;
         fwrite($csv_f, $this->csv_registro);
         $rs->MoveNext();
      }
      fclose($csv_f);
      $rs->Close();
   }
   //----- proceso
   function NM_export_proceso()
   {
         nmgp_Form_Num_Val($this->look_proceso, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_proceso);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- area
   function NM_export_area()
   {
         nmgp_Form_Num_Val($this->look_area, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_area);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- funcion
   function NM_export_funcion()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_funcion);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- rutina
   function NM_export_rutina()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_rutina);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- descripcion
   function NM_export_descripcion()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_descripcion);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- tipo
   function NM_export_tipo()
   {
         nmgp_Form_Num_Val($this->look_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_tipo);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- efectos
   function NM_export_efectos()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->efectos);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- control_fuente
   function NM_export_control_fuente()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->control_fuente);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- control_medio
   function NM_export_control_medio()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->control_medio);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- control_persona
   function NM_export_control_persona()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->control_persona);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nivel_deficiencia
   function NM_export_nivel_deficiencia()
   {
         nmgp_Form_Num_Val($this->nivel_deficiencia, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nivel_deficiencia);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nivel_exposicion
   function NM_export_nivel_exposicion()
   {
         nmgp_Form_Num_Val($this->nivel_exposicion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nivel_exposicion);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nivel_probabilidad
   function NM_export_nivel_probabilidad()
   {
         nmgp_Form_Num_Val($this->nivel_probabilidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nivel_probabilidad);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- probabilidad
   function NM_export_probabilidad()
   {
         nmgp_Form_Num_Val($this->probabilidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->probabilidad);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nivel_consecuencia
   function NM_export_nivel_consecuencia()
   {
         nmgp_Form_Num_Val($this->nivel_consecuencia, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nivel_consecuencia);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nivel_riesgo
   function NM_export_nivel_riesgo()
   {
         nmgp_Form_Num_Val($this->nivel_riesgo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nivel_riesgo);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valoracion_riesgo
   function NM_export_valoracion_riesgo()
   {
         nmgp_Form_Num_Val($this->valoracion_riesgo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valoracion_riesgo);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- clasificacion_tarea
   function NM_export_clasificacion_tarea()
   {
         nmgp_Form_Num_Val($this->clasificacion_tarea, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->clasificacion_tarea);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- num_expuestos
   function NM_export_num_expuestos()
   {
         nmgp_Form_Num_Val($this->num_expuestos, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->num_expuestos);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- peor_consec
   function NM_export_peor_consec()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->peor_consec);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- existencia_legal
   function NM_export_existencia_legal()
   {
         nmgp_Form_Num_Val($this->existencia_legal, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->existencia_legal);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_elim
   function NM_export_ctrl_elim()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_elim);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_susti
   function NM_export_ctrl_susti()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_susti);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_inge
   function NM_export_ctrl_inge()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_inge);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_sena
   function NM_export_ctrl_sena()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_sena);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_admtvo
   function NM_export_ctrl_admtvo()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_admtvo);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ctrl_epp
   function NM_export_ctrl_epp()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ctrl_epp);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- idanalisis
   function NM_export_idanalisis()
   {
         nmgp_Form_Num_Val($this->idanalisis, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->idanalisis);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- idcargo
   function NM_export_idcargo()
   {
         nmgp_Form_Num_Val($this->look_idcargo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_idcargo);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- clase
   function NM_export_clase()
   {
         nmgp_Form_Num_Val($this->look_clase, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_clase);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['csv_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Resumen de identificación de riesgos :: CSV</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT">
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?>" GMT">
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0">
 <META http-equiv="Pragma" content="no-cache">
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">CSV</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_identifica_analiza_peligro_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_identifica_analiza_peligro"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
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

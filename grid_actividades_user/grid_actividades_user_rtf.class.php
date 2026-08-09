<?php

class grid_actividades_user_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
      $this->Texto_tag = "";
   }

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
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
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_actividades_user";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_actividades_user.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_actividades_user']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_actividades_user']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_actividades_user']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['observaciones'])) ? $this->New_label['observaciones'] : "Plan de acción"; 
          if ($Cada_col == "observaciones" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_ejecucion'])) ? $this->New_label['fecha_ejecucion'] : "Fecha ejecución"; 
          if ($Cada_col == "fecha_ejecucion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['comite'])) ? $this->New_label['comite'] : "Comité"; 
          if ($Cada_col == "comite" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['num_acta'])) ? $this->New_label['num_acta'] : "N° Acta"; 
          if ($Cada_col == "num_acta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porcent'])) ? $this->New_label['porcent'] : "Progreso"; 
          if ($Cada_col == "porcent" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['addavance'])) ? $this->New_label['addavance'] : "addavance"; 
          if ($Cada_col == "addavance" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_tarea'])) ? $this->New_label['id_tarea'] : "Id Tarea"; 
          if ($Cada_col == "id_tarea" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estado'])) ? $this->New_label['estado'] : "Estado"; 
          if ($Cada_col == "estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_reunion'])) ? $this->New_label['id_reunion'] : "Id Reunion"; 
          if ($Cada_col == "id_reunion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_tarea = $Busca_temp['id_tarea']; 
          $tmp_pos = strpos($this->id_tarea, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_tarea))
          {
              $this->id_tarea = substr($this->id_tarea, 0, $tmp_pos);
          }
          $this->id_tarea_2 = $Busca_temp['id_tarea_input_2']; 
          $this->fecha_ejecucion = $Busca_temp['fecha_ejecucion']; 
          $tmp_pos = strpos($this->fecha_ejecucion, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_ejecucion))
          {
              $this->fecha_ejecucion = substr($this->fecha_ejecucion, 0, $tmp_pos);
          }
          $this->fecha_ejecucion_2 = $Busca_temp['fecha_ejecucion_input_2']; 
          $this->observaciones = $Busca_temp['observaciones']; 
          $tmp_pos = strpos($this->observaciones, "##@@");
          if ($tmp_pos !== false && !is_array($this->observaciones))
          {
              $this->observaciones = substr($this->observaciones, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT observaciones, str_replace (convert(char(10),fecha_ejecucion,102), '.', '-') + ' ' + convert(char(8),fecha_ejecucion,20), comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT observaciones, fecha_ejecucion, comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT observaciones, convert(char(23),fecha_ejecucion,121), comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT observaciones, fecha_ejecucion, comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT observaciones, EXTEND(fecha_ejecucion, YEAR TO DAY), comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT observaciones, fecha_ejecucion, comite, num_acta, porcent, id_tarea, estado, id_reunion from (SELECT      RA.id_tarea,     (SELECT nombre FROM comite_paritario WHERE id_comite = (SELECT id_comite FROM reunion_comite WHERE id_reunion=RA.id_reunion)) as comite,     (SELECT consecutivo FROM reunion_comite WHERE id_reunion=RA.id_reunion) as num_acta,     (SELECT porcentaje FROM reunion_actividad_avance WHERE id_actividad = RA.id_tarea ORDER BY id_avance DESC LIMIT 1) porcent,     RA.fecha_ejecucion,     RA.observaciones,     RA.estado,     RA.id_reunion,     RA.evidencia FROM      reunion_actividad RA WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['order_grid'];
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
         $this->Texto_tag .= "<tr>\r\n";
         $this->observaciones = $rs->fields[0] ;  
         $this->fecha_ejecucion = $rs->fields[1] ;  
         $this->comite = $rs->fields[2] ;  
         $this->num_acta = $rs->fields[3] ;  
         $this->num_acta = (string)$this->num_acta;
         $this->porcent = $rs->fields[4] ;  
         $this->porcent =  str_replace(",", ".", $this->porcent);
         $this->porcent = (strpos(strtolower($this->porcent), "e")) ? (float)$this->porcent : $this->porcent; 
         $this->porcent = (string)$this->porcent;
         $this->id_tarea = $rs->fields[5] ;  
         $this->id_tarea = (string)$this->id_tarea;
         $this->estado = $rs->fields[6] ;  
         $this->estado = (string)$this->estado;
         $this->id_reunion = $rs->fields[7] ;  
         $this->id_reunion = (string)$this->id_reunion;
         $this->Orig_observaciones = $this->observaciones;
         $this->Orig_fecha_ejecucion = $this->fecha_ejecucion;
         $this->Orig_comite = $this->comite;
         $this->Orig_num_acta = $this->num_acta;
         $this->Orig_porcent = $this->porcent;
         $this->Orig_id_tarea = $this->id_tarea;
         $this->Orig_estado = $this->estado;
         $this->Orig_id_reunion = $this->id_reunion;
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado); 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_actividades_user']['contr_erro'] = 'on';
 if($this->porcent  < 100){
	$this->Ini->link_addavance_apl_or = 'form_reunion_actividad_avance';
$this->Ini->link_addavance_apl = $this->Ini->path_link . "" . SC_dir_app_name('form_reunion_actividad_avance') . "/";
$this->Ini->link_addavance_apl = str_replace("'", "?&?'", $this->Ini->link_addavance_apl);
$this->Ini->link_addavance_parms = "id_actividad*scin" . $this->id_tarea  . "*scout";
$this->Ini->link_addavance_parms = str_replace("'", "?&?'", $this->Ini->link_addavance_parms);
$this->Ini->link_addavance_hint = "Agregar avance";
$this->Ini->link_addavance_hint = str_replace("'", "?&?'", $this->Ini->link_addavance_hint);
$this->Ini->link_addavance_target = "modal";
$this->Ini->link_addavance_pos = "";
$this->Ini->link_addavance_alt = "_self";
$this->Ini->link_addavance_larg = "_self";
;
}
$_SESSION['scriptcase']['grid_actividades_user']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      $rs->Close();
   }
   //----- observaciones
   function NM_export_observaciones()
   {
         $this->observaciones = html_entity_decode($this->observaciones, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->observaciones = strip_tags($this->observaciones);
         if (!NM_is_utf8($this->observaciones))
         {
             $this->observaciones = sc_convert_encoding($this->observaciones, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->observaciones = str_replace('<', '&lt;', $this->observaciones);
         $this->observaciones = str_replace('>', '&gt;', $this->observaciones);
         $this->Texto_tag .= "<td>" . $this->observaciones . "</td>\r\n";
   }
   //----- fecha_ejecucion
   function NM_export_fecha_ejecucion()
   {
         $conteudo_x =  $this->fecha_ejecucion;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_ejecucion, "YYYY-MM-DD  ");
             $this->fecha_ejecucion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_ejecucion))
         {
             $this->fecha_ejecucion = sc_convert_encoding($this->fecha_ejecucion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_ejecucion = str_replace('<', '&lt;', $this->fecha_ejecucion);
         $this->fecha_ejecucion = str_replace('>', '&gt;', $this->fecha_ejecucion);
         $this->Texto_tag .= "<td>" . $this->fecha_ejecucion . "</td>\r\n";
   }
   //----- comite
   function NM_export_comite()
   {
         $this->comite = html_entity_decode($this->comite, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->comite = strip_tags($this->comite);
         if (!NM_is_utf8($this->comite))
         {
             $this->comite = sc_convert_encoding($this->comite, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->comite = str_replace('<', '&lt;', $this->comite);
         $this->comite = str_replace('>', '&gt;', $this->comite);
         $this->Texto_tag .= "<td>" . $this->comite . "</td>\r\n";
   }
   //----- num_acta
   function NM_export_num_acta()
   {
         nmgp_Form_Num_Val($this->num_acta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->num_acta))
         {
             $this->num_acta = sc_convert_encoding($this->num_acta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->num_acta = str_replace('<', '&lt;', $this->num_acta);
         $this->num_acta = str_replace('>', '&gt;', $this->num_acta);
         $this->Texto_tag .= "<td>" . $this->num_acta . "</td>\r\n";
   }
   //----- porcent
   function NM_export_porcent()
   {
         nmgp_Form_Num_Val($this->porcent, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porcent))
         {
             $this->porcent = sc_convert_encoding($this->porcent, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porcent = str_replace('<', '&lt;', $this->porcent);
         $this->porcent = str_replace('>', '&gt;', $this->porcent);
         $this->Texto_tag .= "<td>" . $this->porcent . "</td>\r\n";
   }
   //----- addavance
   function NM_export_addavance()
   {
         if (!NM_is_utf8($this->addavance))
         {
             $this->addavance = sc_convert_encoding($this->addavance, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->addavance = str_replace('<', '&lt;', $this->addavance);
         $this->addavance = str_replace('>', '&gt;', $this->addavance);
         $this->Texto_tag .= "<td>" . $this->addavance . "</td>\r\n";
   }
   //----- id_tarea
   function NM_export_id_tarea()
   {
         nmgp_Form_Num_Val($this->id_tarea, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_tarea))
         {
             $this->id_tarea = sc_convert_encoding($this->id_tarea, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_tarea = str_replace('<', '&lt;', $this->id_tarea);
         $this->id_tarea = str_replace('>', '&gt;', $this->id_tarea);
         $this->Texto_tag .= "<td>" . $this->id_tarea . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         if (!NM_is_utf8($this->look_estado))
         {
             $this->look_estado = sc_convert_encoding($this->look_estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_estado = str_replace('<', '&lt;', $this->look_estado);
         $this->look_estado = str_replace('>', '&gt;', $this->look_estado);
         $this->Texto_tag .= "<td>" . $this->look_estado . "</td>\r\n";
   }
   //----- id_reunion
   function NM_export_id_reunion()
   {
         nmgp_Form_Num_Val($this->id_reunion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_reunion))
         {
             $this->id_reunion = sc_convert_encoding($this->id_reunion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_reunion = str_replace('<', '&lt;', $this->id_reunion);
         $this->id_reunion = str_replace('>', '&gt;', $this->id_reunion);
         $this->Texto_tag .= "<td>" . $this->id_reunion . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_actividades_user'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Mis actividades :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
  <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">RTF</td>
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
<form name="Fdown" method="get" action="grid_actividades_user_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_actividades_user"> 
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
}

?>

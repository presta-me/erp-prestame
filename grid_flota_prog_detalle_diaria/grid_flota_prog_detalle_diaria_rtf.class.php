<?php

class grid_flota_prog_detalle_diaria_rtf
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
      $this->Arquivo   .= "_grid_flota_prog_detalle_diaria";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_flota_prog_detalle_diaria.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_prog_detalle_diaria']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_prog_detalle_diaria']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_prog_detalle_diaria']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['vehiculo'])) ? $this->New_label['vehiculo'] : "Vehiculo"; 
          if ($Cada_col == "vehiculo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['turno'])) ? $this->New_label['turno'] : "Turno"; 
          if ($Cada_col == "turno" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['conductor'])) ? $this->New_label['conductor'] : "Conductor"; 
          if ($Cada_col == "conductor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['val'])) ? $this->New_label['val'] : "Valor"; 
          if ($Cada_col == "val" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_maestro'])) ? $this->New_label['id_maestro'] : "Id Maestro"; 
          if ($Cada_col == "id_maestro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['campos_busca'];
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
          $this->id_2 = $Busca_temp['id_input_2']; 
          $this->id_maestro = $Busca_temp['id_maestro']; 
          $tmp_pos = strpos($this->id_maestro, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_maestro))
          {
              $this->id_maestro = substr($this->id_maestro, 0, $tmp_pos);
          }
          $this->id_maestro_2 = $Busca_temp['id_maestro_input_2']; 
          $this->vehiculo = $Busca_temp['vehiculo']; 
          $tmp_pos = strpos($this->vehiculo, "##@@");
          if ($tmp_pos !== false && !is_array($this->vehiculo))
          {
              $this->vehiculo = substr($this->vehiculo, 0, $tmp_pos);
          }
          $this->vehiculo_2 = $Busca_temp['vehiculo_input_2']; 
          $this->turno = $Busca_temp['turno']; 
          $tmp_pos = strpos($this->turno, "##@@");
          if ($tmp_pos !== false && !is_array($this->turno))
          {
              $this->turno = substr($this->turno, 0, $tmp_pos);
          }
          $this->turno_2 = $Busca_temp['turno_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT vehiculo, turno, conductor, val, estado, id, id_maestro, prop from (SELECT      id,     id_maestro,     vehiculo,     turno,     conductor,     (select valor from flota_turnos where id=turno) as val,     estado,     (select tipo_equipo from vehiculos where id_vehiculo = vehiculo) as prop FROM      flota_prog_detalle_diaria WHERE id_maestro = (select id from flota_programacion_maestro where estado = 1 and centro_costo=" . $_SESSION['usr_centrocostos'] . " LIMIT 1)) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['order_grid'];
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
         $this->vehiculo = $rs->fields[0] ;  
         $this->vehiculo = (string)$this->vehiculo;
         $this->turno = $rs->fields[1] ;  
         $this->turno = (string)$this->turno;
         $this->conductor = $rs->fields[2] ;  
         $this->conductor = (string)$this->conductor;
         $this->val = $rs->fields[3] ;  
         $this->val = (strpos(strtolower($this->val), "e")) ? (float)$this->val : $this->val; 
         $this->val = (string)$this->val;
         $this->estado = $rs->fields[4] ;  
         $this->estado = (string)$this->estado;
         $this->id = $rs->fields[5] ;  
         $this->id = (string)$this->id;
         $this->id_maestro = $rs->fields[6] ;  
         $this->id_maestro = (string)$this->id_maestro;
         $this->prop = $rs->fields[7] ;  
         $this->prop = (string)$this->prop;
         //----- lookup - vehiculo
         $this->look_vehiculo = $this->vehiculo; 
         $this->Lookup->lookup_vehiculo($this->look_vehiculo, $this->vehiculo) ; 
         $this->look_vehiculo = ($this->look_vehiculo == "&nbsp;") ? "" : $this->look_vehiculo; 
         //----- lookup - turno
         $this->look_turno = $this->turno; 
         $this->Lookup->lookup_turno($this->look_turno, $this->turno) ; 
         $this->look_turno = ($this->look_turno == "&nbsp;") ? "" : $this->look_turno; 
         //----- lookup - conductor
         $this->look_conductor = $this->conductor; 
         $this->Lookup->lookup_conductor($this->look_conductor, $this->conductor) ; 
         $this->look_conductor = ($this->look_conductor == "&nbsp;") ? "" : $this->look_conductor; 
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado); 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_flota_prog_detalle_diaria']['contr_erro'] = 'on';
 if($this->estado  == 0){
	$this->Ini->link_estado_apl_or = 'form_flota_prog_detalle_diaria1';
$this->Ini->link_estado_apl = $this->Ini->path_link . "" . SC_dir_app_name('form_flota_prog_detalle_diaria1') . "/";
$this->Ini->link_estado_apl = str_replace("'", "?&?'", $this->Ini->link_estado_apl);
$this->Ini->link_estado_parms = "id_pro?#?" . $this->id  . "?@?";
$this->Ini->link_estado_parms = str_replace("'", "?&?'", $this->Ini->link_estado_parms);
$this->Ini->link_estado_hint = "Editar";
$this->Ini->link_estado_hint = str_replace("'", "?&?'", $this->Ini->link_estado_hint);
$this->Ini->link_estado_target = "_self";
$this->Ini->link_estado_pos = "";
$this->Ini->link_estado_alt = "440";
$this->Ini->link_estado_larg = "630";
;
}
$_SESSION['scriptcase']['grid_flota_prog_detalle_diaria']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['field_order'] as $Cada_col)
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
   //----- vehiculo
   function NM_export_vehiculo()
   {
         $this->look_vehiculo = html_entity_decode($this->look_vehiculo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_vehiculo = strip_tags($this->look_vehiculo);
         if (!NM_is_utf8($this->look_vehiculo))
         {
             $this->look_vehiculo = sc_convert_encoding($this->look_vehiculo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_vehiculo = str_replace('<', '&lt;', $this->look_vehiculo);
         $this->look_vehiculo = str_replace('>', '&gt;', $this->look_vehiculo);
         $this->Texto_tag .= "<td>" . $this->look_vehiculo . "</td>\r\n";
   }
   //----- turno
   function NM_export_turno()
   {
         $this->look_turno = html_entity_decode($this->look_turno, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_turno = strip_tags($this->look_turno);
         if (!NM_is_utf8($this->look_turno))
         {
             $this->look_turno = sc_convert_encoding($this->look_turno, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_turno = str_replace('<', '&lt;', $this->look_turno);
         $this->look_turno = str_replace('>', '&gt;', $this->look_turno);
         $this->Texto_tag .= "<td>" . $this->look_turno . "</td>\r\n";
   }
   //----- conductor
   function NM_export_conductor()
   {
         $this->look_conductor = html_entity_decode($this->look_conductor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_conductor = strip_tags($this->look_conductor);
         if (!NM_is_utf8($this->look_conductor))
         {
             $this->look_conductor = sc_convert_encoding($this->look_conductor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_conductor = str_replace('<', '&lt;', $this->look_conductor);
         $this->look_conductor = str_replace('>', '&gt;', $this->look_conductor);
         $this->Texto_tag .= "<td>" . $this->look_conductor . "</td>\r\n";
   }
   //----- val
   function NM_export_val()
   {
         nmgp_Form_Num_Val($this->val, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->val))
         {
             $this->val = sc_convert_encoding($this->val, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->val = str_replace('<', '&lt;', $this->val);
         $this->val = str_replace('>', '&gt;', $this->val);
         $this->Texto_tag .= "<td>" . $this->val . "</td>\r\n";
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
   //----- id
   function NM_export_id()
   {
         nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id))
         {
             $this->id = sc_convert_encoding($this->id, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id = str_replace('<', '&lt;', $this->id);
         $this->id = str_replace('>', '&gt;', $this->id);
         $this->Texto_tag .= "<td>" . $this->id . "</td>\r\n";
   }
   //----- id_maestro
   function NM_export_id_maestro()
   {
         nmgp_Form_Num_Val($this->id_maestro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_maestro))
         {
             $this->id_maestro = sc_convert_encoding($this->id_maestro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_maestro = str_replace('<', '&lt;', $this->id_maestro);
         $this->id_maestro = str_replace('>', '&gt;', $this->id_maestro);
         $this->Texto_tag .= "<td>" . $this->id_maestro . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_prog_detalle_diaria'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - Turnos :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_flota_prog_detalle_diaria_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_flota_prog_detalle_diaria"> 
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

<?php

class grid_requisicion_personal_rtf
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
      $this->Arquivo   .= "_grid_requisicion_personal";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_requisicion_personal.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_requisicion_personal']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_requisicion_personal']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_requisicion_personal']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cargo_solicitud'])) ? $this->New_label['cargo_solicitud'] : "Cargo Solicitud"; 
          if ($Cada_col == "cargo_solicitud" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_rq'])) ? $this->New_label['fecha_rq'] : "Fecha requisición "; 
          if ($Cada_col == "fecha_rq" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_limite_necesidad'])) ? $this->New_label['fecha_limite_necesidad'] : "Fecha Limite Necesidad"; 
          if ($Cada_col == "fecha_limite_necesidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['solicitante'])) ? $this->New_label['solicitante'] : "Solicitante"; 
          if ($Cada_col == "solicitante" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['lugar_trabajo_sede'])) ? $this->New_label['lugar_trabajo_sede'] : "Lugar Trabajo Sede"; 
          if ($Cada_col == "lugar_trabajo_sede" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['disponibilidad'])) ? $this->New_label['disponibilidad'] : "Disponibilidad"; 
          if ($Cada_col == "disponibilidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tiempo_contrato'])) ? $this->New_label['tiempo_contrato'] : "Tipo de Contrato"; 
          if ($Cada_col == "tiempo_contrato" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['aprobada'])) ? $this->New_label['aprobada'] : "Aprobada"; 
          if ($Cada_col == "aprobada" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['aprobar'])) ? $this->New_label['aprobar'] : "aprobar"; 
          if ($Cada_col == "aprobar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['campos_busca'];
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
          $this->fecha_rq = $Busca_temp['fecha_rq']; 
          $tmp_pos = strpos($this->fecha_rq, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_rq))
          {
              $this->fecha_rq = substr($this->fecha_rq, 0, $tmp_pos);
          }
          $this->fecha_rq_2 = $Busca_temp['fecha_rq_input_2']; 
          $this->solicitante = $Busca_temp['solicitante']; 
          $tmp_pos = strpos($this->solicitante, "##@@");
          if ($tmp_pos !== false && !is_array($this->solicitante))
          {
              $this->solicitante = substr($this->solicitante, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cargo_solicitud, str_replace (convert(char(10),fecha_rq,102), '.', '-') + ' ' + convert(char(8),fecha_rq,20), str_replace (convert(char(10),fecha_limite_necesidad,102), '.', '-') + ' ' + convert(char(8),fecha_limite_necesidad,20), solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cargo_solicitud, fecha_rq, fecha_limite_necesidad, solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT cargo_solicitud, convert(char(23),fecha_rq,121), convert(char(23),fecha_limite_necesidad,121), solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cargo_solicitud, fecha_rq, fecha_limite_necesidad, solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cargo_solicitud, EXTEND(fecha_rq, YEAR TO DAY), EXTEND(fecha_limite_necesidad, YEAR TO DAY), solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT cargo_solicitud, fecha_rq, fecha_limite_necesidad, solicitante, lugar_trabajo_sede, disponibilidad, tiempo_contrato, Aprobada, id from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['order_grid'];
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
         $this->cargo_solicitud = $rs->fields[0] ;  
         $this->cargo_solicitud = (string)$this->cargo_solicitud;
         $this->fecha_rq = $rs->fields[1] ;  
         $this->fecha_limite_necesidad = $rs->fields[2] ;  
         $this->solicitante = $rs->fields[3] ;  
         $this->lugar_trabajo_sede = $rs->fields[4] ;  
         $this->lugar_trabajo_sede = (string)$this->lugar_trabajo_sede;
         $this->disponibilidad = $rs->fields[5] ;  
         $this->tiempo_contrato = $rs->fields[6] ;  
         $this->tiempo_contrato = (string)$this->tiempo_contrato;
         $this->aprobada = $rs->fields[7] ;  
         $this->aprobada = (string)$this->aprobada;
         $this->id = $rs->fields[8] ;  
         $this->id = (string)$this->id;
         //----- lookup - cargo_solicitud
         $this->look_cargo_solicitud = $this->cargo_solicitud; 
         $this->Lookup->lookup_cargo_solicitud($this->look_cargo_solicitud, $this->cargo_solicitud) ; 
         $this->look_cargo_solicitud = ($this->look_cargo_solicitud == "&nbsp;") ? "" : $this->look_cargo_solicitud; 
         //----- lookup - lugar_trabajo_sede
         $this->look_lugar_trabajo_sede = $this->lugar_trabajo_sede; 
         $this->Lookup->lookup_lugar_trabajo_sede($this->look_lugar_trabajo_sede) ; 
         $this->look_lugar_trabajo_sede = ($this->look_lugar_trabajo_sede == "&nbsp;") ? "" : $this->look_lugar_trabajo_sede; 
         //----- lookup - disponibilidad
         $this->look_disponibilidad = $this->disponibilidad; 
         $this->Lookup->lookup_disponibilidad($this->look_disponibilidad); 
         $this->look_disponibilidad = ($this->look_disponibilidad == "&nbsp;") ? "" : $this->look_disponibilidad; 
         //----- lookup - tiempo_contrato
         $this->look_tiempo_contrato = $this->tiempo_contrato; 
         $this->Lookup->lookup_tiempo_contrato($this->look_tiempo_contrato, $this->tiempo_contrato) ; 
         $this->look_tiempo_contrato = ($this->look_tiempo_contrato == "&nbsp;") ? "" : $this->look_tiempo_contrato; 
         //----- lookup - aprobada
         $this->look_aprobada = $this->aprobada; 
         $this->Lookup->lookup_aprobada($this->look_aprobada); 
         $this->look_aprobada = ($this->look_aprobada == "&nbsp;") ? "" : $this->look_aprobada; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_requisicion_personal']['contr_erro'] = 'on';
 $this->Ini->link_aprobar_apl_or = 'form_requisicion_personal_1';
$this->Ini->link_aprobar_apl = $this->Ini->path_link . "" . SC_dir_app_name('form_requisicion_personal_1') . "/";
$this->Ini->link_aprobar_apl = str_replace("'", "?&?'", $this->Ini->link_aprobar_apl);
$this->Ini->link_aprobar_parms = "id?#?" . $this->id  . "?@?";
$this->Ini->link_aprobar_parms = str_replace("'", "?&?'", $this->Ini->link_aprobar_parms);
$this->Ini->link_aprobar_hint = "Aprobar Solicitud";
$this->Ini->link_aprobar_hint = str_replace("'", "?&?'", $this->Ini->link_aprobar_hint);
$this->Ini->link_aprobar_target = "_self";
$this->Ini->link_aprobar_pos = "";
$this->Ini->link_aprobar_alt = "440";
$this->Ini->link_aprobar_larg = "630";
;
$_SESSION['scriptcase']['grid_requisicion_personal']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['field_order'] as $Cada_col)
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
   //----- cargo_solicitud
   function NM_export_cargo_solicitud()
   {
         nmgp_Form_Num_Val($this->look_cargo_solicitud, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_cargo_solicitud))
         {
             $this->look_cargo_solicitud = sc_convert_encoding($this->look_cargo_solicitud, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_cargo_solicitud = str_replace('<', '&lt;', $this->look_cargo_solicitud);
         $this->look_cargo_solicitud = str_replace('>', '&gt;', $this->look_cargo_solicitud);
         $this->Texto_tag .= "<td>" . $this->look_cargo_solicitud . "</td>\r\n";
   }
   //----- fecha_rq
   function NM_export_fecha_rq()
   {
         $conteudo_x =  $this->fecha_rq;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_rq, "YYYY-MM-DD  ");
             $this->fecha_rq = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_rq))
         {
             $this->fecha_rq = sc_convert_encoding($this->fecha_rq, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_rq = str_replace('<', '&lt;', $this->fecha_rq);
         $this->fecha_rq = str_replace('>', '&gt;', $this->fecha_rq);
         $this->Texto_tag .= "<td>" . $this->fecha_rq . "</td>\r\n";
   }
   //----- fecha_limite_necesidad
   function NM_export_fecha_limite_necesidad()
   {
         $conteudo_x =  $this->fecha_limite_necesidad;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_limite_necesidad, "YYYY-MM-DD  ");
             $this->fecha_limite_necesidad = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_limite_necesidad))
         {
             $this->fecha_limite_necesidad = sc_convert_encoding($this->fecha_limite_necesidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_limite_necesidad = str_replace('<', '&lt;', $this->fecha_limite_necesidad);
         $this->fecha_limite_necesidad = str_replace('>', '&gt;', $this->fecha_limite_necesidad);
         $this->Texto_tag .= "<td>" . $this->fecha_limite_necesidad . "</td>\r\n";
   }
   //----- solicitante
   function NM_export_solicitante()
   {
         $this->solicitante = html_entity_decode($this->solicitante, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->solicitante = strip_tags($this->solicitante);
         if (!NM_is_utf8($this->solicitante))
         {
             $this->solicitante = sc_convert_encoding($this->solicitante, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->solicitante = str_replace('<', '&lt;', $this->solicitante);
         $this->solicitante = str_replace('>', '&gt;', $this->solicitante);
         $this->Texto_tag .= "<td>" . $this->solicitante . "</td>\r\n";
   }
   //----- lugar_trabajo_sede
   function NM_export_lugar_trabajo_sede()
   {
         nmgp_Form_Num_Val($this->look_lugar_trabajo_sede, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_lugar_trabajo_sede))
         {
             $this->look_lugar_trabajo_sede = sc_convert_encoding($this->look_lugar_trabajo_sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_lugar_trabajo_sede = str_replace('<', '&lt;', $this->look_lugar_trabajo_sede);
         $this->look_lugar_trabajo_sede = str_replace('>', '&gt;', $this->look_lugar_trabajo_sede);
         $this->Texto_tag .= "<td>" . $this->look_lugar_trabajo_sede . "</td>\r\n";
   }
   //----- disponibilidad
   function NM_export_disponibilidad()
   {
         if (!NM_is_utf8($this->look_disponibilidad))
         {
             $this->look_disponibilidad = sc_convert_encoding($this->look_disponibilidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_disponibilidad = str_replace('<', '&lt;', $this->look_disponibilidad);
         $this->look_disponibilidad = str_replace('>', '&gt;', $this->look_disponibilidad);
         $this->Texto_tag .= "<td>" . $this->look_disponibilidad . "</td>\r\n";
   }
   //----- tiempo_contrato
   function NM_export_tiempo_contrato()
   {
         nmgp_Form_Num_Val($this->look_tiempo_contrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_tiempo_contrato))
         {
             $this->look_tiempo_contrato = sc_convert_encoding($this->look_tiempo_contrato, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_tiempo_contrato = str_replace('<', '&lt;', $this->look_tiempo_contrato);
         $this->look_tiempo_contrato = str_replace('>', '&gt;', $this->look_tiempo_contrato);
         $this->Texto_tag .= "<td>" . $this->look_tiempo_contrato . "</td>\r\n";
   }
   //----- aprobada
   function NM_export_aprobada()
   {
         if (!NM_is_utf8($this->look_aprobada))
         {
             $this->look_aprobada = sc_convert_encoding($this->look_aprobada, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_aprobada = str_replace('<', '&lt;', $this->look_aprobada);
         $this->look_aprobada = str_replace('>', '&gt;', $this->look_aprobada);
         $this->Texto_tag .= "<td>" . $this->look_aprobada . "</td>\r\n";
   }
   //----- aprobar
   function NM_export_aprobar()
   {
         if (!NM_is_utf8($this->aprobar))
         {
             $this->aprobar = sc_convert_encoding($this->aprobar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->aprobar = str_replace('<', '&lt;', $this->aprobar);
         $this->aprobar = str_replace('>', '&gt;', $this->aprobar);
         $this->Texto_tag .= "<td>" . $this->aprobar . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_requisicion_personal'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - Requisición personal :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_requisicion_personal_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_requisicion_personal"> 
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

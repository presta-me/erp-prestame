<?php

class grid_rh_solicitud_vacaciones_2_rtf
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
      $this->Arquivo   .= "_grid_rh_solicitud_vacaciones_2";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_rh_solicitud_vacaciones_2.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_rh_solicitud_vacaciones_2']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_rh_solicitud_vacaciones_2']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_rh_solicitud_vacaciones_2']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['where_pesq_filtro'];
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha_solicitud'])) ? $this->New_label['fecha_solicitud'] : "Fecha Solicitud"; 
          if ($Cada_col == "fecha_solicitud" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_empleado'])) ? $this->New_label['id_empleado'] : "Aplicante"; 
          if ($Cada_col == "id_empleado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_inicio'])) ? $this->New_label['fecha_inicio'] : "Fecha Inicio"; 
          if ($Cada_col == "fecha_inicio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_final'])) ? $this->New_label['fecha_final'] : "Fecha Final"; 
          if ($Cada_col == "fecha_final" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dias_acumulados'])) ? $this->New_label['dias_acumulados'] : "Dias Acumulados"; 
          if ($Cada_col == "dias_acumulados" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dias_solicitados'])) ? $this->New_label['dias_solicitados'] : "Dias Solicitados"; 
          if ($Cada_col == "dias_solicitados" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dias_dinero'])) ? $this->New_label['dias_dinero'] : "Dias Dinero"; 
          if ($Cada_col == "dias_dinero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['comentarios_aplicante'])) ? $this->New_label['comentarios_aplicante'] : "Comentarios Aplicante"; 
          if ($Cada_col == "comentarios_aplicante" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['comentarios_jefe'])) ? $this->New_label['comentarios_jefe'] : "Comentarios Jefe"; 
          if ($Cada_col == "comentarios_jefe" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['aprobar'])) ? $this->New_label['aprobar'] : "Aprobar"; 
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
          $SC_Label = (isset($this->New_label['rechazar'])) ? $this->New_label['rechazar'] : "Rechazar"; 
          if ($Cada_col == "rechazar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_solicitud'])) ? $this->New_label['id_solicitud'] : "Id Solicitud"; 
          if ($Cada_col == "id_solicitud" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_solicitud = $Busca_temp['id_solicitud']; 
          $tmp_pos = strpos($this->id_solicitud, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_solicitud))
          {
              $this->id_solicitud = substr($this->id_solicitud, 0, $tmp_pos);
          }
          $this->id_empleado = $Busca_temp['id_empleado']; 
          $tmp_pos = strpos($this->id_empleado, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_empleado))
          {
              $this->id_empleado = substr($this->id_empleado, 0, $tmp_pos);
          }
          $this->fecha_inicio = $Busca_temp['fecha_inicio']; 
          $tmp_pos = strpos($this->fecha_inicio, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_inicio))
          {
              $this->fecha_inicio = substr($this->fecha_inicio, 0, $tmp_pos);
          }
          $this->fecha_inicio_2 = $Busca_temp['fecha_inicio_input_2']; 
          $this->fecha_final = $Busca_temp['fecha_final']; 
          $tmp_pos = strpos($this->fecha_final, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_final))
          {
              $this->fecha_final = substr($this->fecha_final, 0, $tmp_pos);
          }
          $this->fecha_final_2 = $Busca_temp['fecha_final_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha_solicitud,102), '.', '-') + ' ' + convert(char(8),fecha_solicitud,20), id_empleado, str_replace (convert(char(10),fecha_inicio,102), '.', '-') + ' ' + convert(char(8),fecha_inicio,20), str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20), dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha_solicitud, id_empleado, fecha_inicio, fecha_final, dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),fecha_solicitud,121), id_empleado, convert(char(23),fecha_inicio,121), convert(char(23),fecha_final,121), dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha_solicitud, id_empleado, fecha_inicio, fecha_final, dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha_solicitud, YEAR TO DAY), id_empleado, EXTEND(fecha_inicio, YEAR TO DAY), EXTEND(fecha_final, YEAR TO DAY), dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT fecha_solicitud, id_empleado, fecha_inicio, fecha_final, dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante, comentarios_jefe, id_solicitud, estado from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['order_grid'];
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
         $this->fecha_solicitud = $rs->fields[0] ;  
         $this->id_empleado = $rs->fields[1] ;  
         $this->id_empleado = (string)$this->id_empleado;
         $this->fecha_inicio = $rs->fields[2] ;  
         $this->fecha_final = $rs->fields[3] ;  
         $this->dias_acumulados = $rs->fields[4] ;  
         $this->dias_acumulados = (string)$this->dias_acumulados;
         $this->dias_solicitados = $rs->fields[5] ;  
         $this->dias_solicitados = (string)$this->dias_solicitados;
         $this->dias_dinero = $rs->fields[6] ;  
         $this->dias_dinero = (string)$this->dias_dinero;
         $this->comentarios_aplicante = $rs->fields[7] ;  
         $this->comentarios_jefe = $rs->fields[8] ;  
         $this->id_solicitud = $rs->fields[9] ;  
         $this->id_solicitud = (string)$this->id_solicitud;
         $this->estado = $rs->fields[10] ;  
         $this->estado = (string)$this->estado;
         //----- lookup - id_empleado
         $this->look_id_empleado = $this->id_empleado; 
         $this->Lookup->lookup_id_empleado($this->look_id_empleado, $this->id_empleado) ; 
         $this->look_id_empleado = ($this->look_id_empleado == "&nbsp;") ? "" : $this->look_id_empleado; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['field_order'] as $Cada_col)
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
   //----- fecha_solicitud
   function NM_export_fecha_solicitud()
   {
         $conteudo_x =  $this->fecha_solicitud;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_solicitud, "YYYY-MM-DD  ");
             $this->fecha_solicitud = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_solicitud))
         {
             $this->fecha_solicitud = sc_convert_encoding($this->fecha_solicitud, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_solicitud = str_replace('<', '&lt;', $this->fecha_solicitud);
         $this->fecha_solicitud = str_replace('>', '&gt;', $this->fecha_solicitud);
         $this->Texto_tag .= "<td>" . $this->fecha_solicitud . "</td>\r\n";
   }
   //----- id_empleado
   function NM_export_id_empleado()
   {
         nmgp_Form_Num_Val($this->look_id_empleado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_id_empleado))
         {
             $this->look_id_empleado = sc_convert_encoding($this->look_id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_id_empleado = str_replace('<', '&lt;', $this->look_id_empleado);
         $this->look_id_empleado = str_replace('>', '&gt;', $this->look_id_empleado);
         $this->Texto_tag .= "<td>" . $this->look_id_empleado . "</td>\r\n";
   }
   //----- fecha_inicio
   function NM_export_fecha_inicio()
   {
         $conteudo_x =  $this->fecha_inicio;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_inicio, "YYYY-MM-DD  ");
             $this->fecha_inicio = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_inicio))
         {
             $this->fecha_inicio = sc_convert_encoding($this->fecha_inicio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_inicio = str_replace('<', '&lt;', $this->fecha_inicio);
         $this->fecha_inicio = str_replace('>', '&gt;', $this->fecha_inicio);
         $this->Texto_tag .= "<td>" . $this->fecha_inicio . "</td>\r\n";
   }
   //----- fecha_final
   function NM_export_fecha_final()
   {
         $conteudo_x =  $this->fecha_final;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_final, "YYYY-MM-DD  ");
             $this->fecha_final = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_final))
         {
             $this->fecha_final = sc_convert_encoding($this->fecha_final, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_final = str_replace('<', '&lt;', $this->fecha_final);
         $this->fecha_final = str_replace('>', '&gt;', $this->fecha_final);
         $this->Texto_tag .= "<td>" . $this->fecha_final . "</td>\r\n";
   }
   //----- dias_acumulados
   function NM_export_dias_acumulados()
   {
         nmgp_Form_Num_Val($this->dias_acumulados, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->dias_acumulados))
         {
             $this->dias_acumulados = sc_convert_encoding($this->dias_acumulados, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->dias_acumulados = str_replace('<', '&lt;', $this->dias_acumulados);
         $this->dias_acumulados = str_replace('>', '&gt;', $this->dias_acumulados);
         $this->Texto_tag .= "<td>" . $this->dias_acumulados . "</td>\r\n";
   }
   //----- dias_solicitados
   function NM_export_dias_solicitados()
   {
         nmgp_Form_Num_Val($this->dias_solicitados, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->dias_solicitados))
         {
             $this->dias_solicitados = sc_convert_encoding($this->dias_solicitados, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->dias_solicitados = str_replace('<', '&lt;', $this->dias_solicitados);
         $this->dias_solicitados = str_replace('>', '&gt;', $this->dias_solicitados);
         $this->Texto_tag .= "<td>" . $this->dias_solicitados . "</td>\r\n";
   }
   //----- dias_dinero
   function NM_export_dias_dinero()
   {
         nmgp_Form_Num_Val($this->dias_dinero, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->dias_dinero))
         {
             $this->dias_dinero = sc_convert_encoding($this->dias_dinero, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->dias_dinero = str_replace('<', '&lt;', $this->dias_dinero);
         $this->dias_dinero = str_replace('>', '&gt;', $this->dias_dinero);
         $this->Texto_tag .= "<td>" . $this->dias_dinero . "</td>\r\n";
   }
   //----- comentarios_aplicante
   function NM_export_comentarios_aplicante()
   {
         $this->comentarios_aplicante = html_entity_decode($this->comentarios_aplicante, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->comentarios_aplicante = strip_tags($this->comentarios_aplicante);
         if (!NM_is_utf8($this->comentarios_aplicante))
         {
             $this->comentarios_aplicante = sc_convert_encoding($this->comentarios_aplicante, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->comentarios_aplicante = str_replace('<', '&lt;', $this->comentarios_aplicante);
         $this->comentarios_aplicante = str_replace('>', '&gt;', $this->comentarios_aplicante);
         $this->Texto_tag .= "<td>" . $this->comentarios_aplicante . "</td>\r\n";
   }
   //----- comentarios_jefe
   function NM_export_comentarios_jefe()
   {
         $this->comentarios_jefe = html_entity_decode($this->comentarios_jefe, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->comentarios_jefe = strip_tags($this->comentarios_jefe);
         if (!NM_is_utf8($this->comentarios_jefe))
         {
             $this->comentarios_jefe = sc_convert_encoding($this->comentarios_jefe, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->comentarios_jefe = str_replace('<', '&lt;', $this->comentarios_jefe);
         $this->comentarios_jefe = str_replace('>', '&gt;', $this->comentarios_jefe);
         $this->Texto_tag .= "<td>" . $this->comentarios_jefe . "</td>\r\n";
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
   //----- rechazar
   function NM_export_rechazar()
   {
         if (!NM_is_utf8($this->rechazar))
         {
             $this->rechazar = sc_convert_encoding($this->rechazar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->rechazar = str_replace('<', '&lt;', $this->rechazar);
         $this->rechazar = str_replace('>', '&gt;', $this->rechazar);
         $this->Texto_tag .= "<td>" . $this->rechazar . "</td>\r\n";
   }
   //----- id_solicitud
   function NM_export_id_solicitud()
   {
         nmgp_Form_Num_Val($this->id_solicitud, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_solicitud))
         {
             $this->id_solicitud = sc_convert_encoding($this->id_solicitud, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_solicitud = str_replace('<', '&lt;', $this->id_solicitud);
         $this->id_solicitud = str_replace('>', '&gt;', $this->id_solicitud);
         $this->Texto_tag .= "<td>" . $this->id_solicitud . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         nmgp_Form_Num_Val($this->estado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->estado))
         {
             $this->estado = sc_convert_encoding($this->estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->estado = str_replace('<', '&lt;', $this->estado);
         $this->estado = str_replace('>', '&gt;', $this->estado);
         $this->Texto_tag .= "<td>" . $this->estado . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rh_solicitud_vacaciones_2'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> rh_solicitud_vacaciones :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_rh_solicitud_vacaciones_2_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_rh_solicitud_vacaciones_2"> 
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

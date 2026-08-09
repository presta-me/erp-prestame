<?php

class grid_factura_caja_credito_rtf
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
      $this->Arquivo   .= "_grid_factura_caja_credito";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_factura_caja_credito.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja_credito']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja_credito']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja_credito']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cliente'])) ? $this->New_label['cliente'] : "Cliente"; 
          if ($Cada_col == "cliente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "Identificacion"; 
          if ($Cada_col == "identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_fact'])) ? $this->New_label['fecha_fact'] : "Fecha Factura"; 
          if ($Cada_col == "fecha_fact" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_vence'])) ? $this->New_label['fecha_vence'] : "Fecha Vencimiento"; 
          if ($Cada_col == "fecha_vence" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_factura'])) ? $this->New_label['doc_factura'] : "Factura"; 
          if ($Cada_col == "doc_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['plazo_dias'])) ? $this->New_label['plazo_dias'] : "Plazo Dias"; 
          if ($Cada_col == "plazo_dias" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_neto'])) ? $this->New_label['valor_neto'] : "Valor"; 
          if ($Cada_col == "valor_neto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Usuario"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['centrocost'])) ? $this->New_label['centrocost'] : "Centro de Costo"; 
          if ($Cada_col == "centrocost" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_venta'])) ? $this->New_label['tipo_venta'] : "Tipo Venta"; 
          if ($Cada_col == "tipo_venta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ver_fact'])) ? $this->New_label['ver_fact'] : "Ver Factura"; 
          if ($Cada_col == "ver_fact" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['enviar'])) ? $this->New_label['enviar'] : "@Enviar"; 
          if ($Cada_col == "enviar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_t'])) ? $this->New_label['id_t'] : "Id T"; 
          if ($Cada_col == "id_t" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->fecha_fact = $Busca_temp['fecha_fact']; 
          $tmp_pos = strpos($this->fecha_fact, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_fact))
          {
              $this->fecha_fact = substr($this->fecha_fact, 0, $tmp_pos);
          }
          $this->fecha_fact_2 = $Busca_temp['fecha_fact_input_2']; 
          $this->fecha_vence = $Busca_temp['fecha_vence']; 
          $tmp_pos = strpos($this->fecha_vence, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_vence))
          {
              $this->fecha_vence = substr($this->fecha_vence, 0, $tmp_pos);
          }
          $this->fecha_vence_2 = $Busca_temp['fecha_vence_input_2']; 
          $this->doc_factura = $Busca_temp['doc_factura']; 
          $tmp_pos = strpos($this->doc_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_factura))
          {
              $this->doc_factura = substr($this->doc_factura, 0, $tmp_pos);
          }
          $this->plazo_dias = $Busca_temp['plazo_dias']; 
          $tmp_pos = strpos($this->plazo_dias, "##@@");
          if ($tmp_pos !== false && !is_array($this->plazo_dias))
          {
              $this->plazo_dias = substr($this->plazo_dias, 0, $tmp_pos);
          }
          $this->plazo_dias_2 = $Busca_temp['plazo_dias_input_2']; 
          $this->tipo_venta = $Busca_temp['tipo_venta']; 
          $tmp_pos = strpos($this->tipo_venta, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_venta))
          {
              $this->tipo_venta = substr($this->tipo_venta, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cliente, identificacion, str_replace (convert(char(10),fecha_fact,102), '.', '-') + ' ' + convert(char(8),fecha_fact,20), str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20), doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cliente, identificacion, fecha_fact, fecha_vence, doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT cliente, identificacion, convert(char(23),fecha_fact,121), convert(char(23),fecha_vence,121), doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cliente, identificacion, fecha_fact, fecha_vence, doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cliente, identificacion, EXTEND(fecha_fact, YEAR TO FRACTION), EXTEND(fecha_vence, YEAR TO FRACTION), doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT cliente, identificacion, fecha_fact, fecha_vence, doc_factura, plazo_dias, valor_neto, usuario, centrocost, tipo_venta, id_t from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['order_grid'];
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
         $this->cliente = $rs->fields[0] ;  
         $this->cliente = (string)$this->cliente;
         $this->identificacion = $rs->fields[1] ;  
         $this->fecha_fact = $rs->fields[2] ;  
         $this->fecha_vence = $rs->fields[3] ;  
         $this->doc_factura = $rs->fields[4] ;  
         $this->plazo_dias = $rs->fields[5] ;  
         $this->plazo_dias = (string)$this->plazo_dias;
         $this->valor_neto = $rs->fields[6] ;  
         $this->valor_neto =  str_replace(",", ".", $this->valor_neto);
         $this->valor_neto = (strpos(strtolower($this->valor_neto), "e")) ? (float)$this->valor_neto : $this->valor_neto; 
         $this->valor_neto = (string)$this->valor_neto;
         $this->usuario = $rs->fields[7] ;  
         $this->centrocost = $rs->fields[8] ;  
         $this->centrocost = (string)$this->centrocost;
         $this->tipo_venta = $rs->fields[9] ;  
         $this->tipo_venta = (string)$this->tipo_venta;
         $this->id_t = $rs->fields[10] ;  
         $this->id_t = (string)$this->id_t;
         //----- lookup - cliente
         $this->look_cliente = $this->cliente; 
         $this->Lookup->lookup_cliente($this->look_cliente, $this->cliente) ; 
         $this->look_cliente = ($this->look_cliente == "&nbsp;") ? "" : $this->look_cliente; 
         //----- lookup - centrocost
         $this->look_centrocost = $this->centrocost; 
         $this->Lookup->lookup_centrocost($this->look_centrocost, $this->centrocost) ; 
         $this->look_centrocost = ($this->look_centrocost == "&nbsp;") ? "" : $this->look_centrocost; 
         //----- lookup - tipo_venta
         $this->look_tipo_venta = $this->tipo_venta; 
         $this->Lookup->lookup_tipo_venta($this->look_tipo_venta); 
         $this->look_tipo_venta = ($this->look_tipo_venta == "&nbsp;") ? "" : $this->look_tipo_venta; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['field_order'] as $Cada_col)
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
   //----- cliente
   function NM_export_cliente()
   {
         nmgp_Form_Num_Val($this->look_cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_cliente))
         {
             $this->look_cliente = sc_convert_encoding($this->look_cliente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_cliente = str_replace('<', '&lt;', $this->look_cliente);
         $this->look_cliente = str_replace('>', '&gt;', $this->look_cliente);
         $this->Texto_tag .= "<td>" . $this->look_cliente . "</td>\r\n";
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         if (!NM_is_utf8($this->identificacion))
         {
             $this->identificacion = sc_convert_encoding($this->identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->identificacion = str_replace('<', '&lt;', $this->identificacion);
         $this->identificacion = str_replace('>', '&gt;', $this->identificacion);
         $this->Texto_tag .= "<td>" . $this->identificacion . "</td>\r\n";
   }
   //----- fecha_fact
   function NM_export_fecha_fact()
   {
         if (substr($this->fecha_fact, 10, 1) == "-") 
         { 
             $this->fecha_fact = substr($this->fecha_fact, 0, 10) . " " . substr($this->fecha_fact, 11);
         } 
         if (substr($this->fecha_fact, 13, 1) == ".") 
         { 
            $this->fecha_fact = substr($this->fecha_fact, 0, 13) . ":" . substr($this->fecha_fact, 14, 2) . ":" . substr($this->fecha_fact, 17);
         } 
         $conteudo_x =  $this->fecha_fact;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_fact, "YYYY-MM-DD HH:II:SS  ");
             $this->fecha_fact = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
         if (!NM_is_utf8($this->fecha_fact))
         {
             $this->fecha_fact = sc_convert_encoding($this->fecha_fact, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_fact = str_replace('<', '&lt;', $this->fecha_fact);
         $this->fecha_fact = str_replace('>', '&gt;', $this->fecha_fact);
         $this->Texto_tag .= "<td>" . $this->fecha_fact . "</td>\r\n";
   }
   //----- fecha_vence
   function NM_export_fecha_vence()
   {
         $conteudo_x =  $this->fecha_vence;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_vence, "YYYY-MM-DD  ");
             $this->fecha_vence = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_vence))
         {
             $this->fecha_vence = sc_convert_encoding($this->fecha_vence, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_vence = str_replace('<', '&lt;', $this->fecha_vence);
         $this->fecha_vence = str_replace('>', '&gt;', $this->fecha_vence);
         $this->Texto_tag .= "<td>" . $this->fecha_vence . "</td>\r\n";
   }
   //----- doc_factura
   function NM_export_doc_factura()
   {
         $this->doc_factura = html_entity_decode($this->doc_factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_factura = strip_tags($this->doc_factura);
         if (!NM_is_utf8($this->doc_factura))
         {
             $this->doc_factura = sc_convert_encoding($this->doc_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->doc_factura = str_replace('<', '&lt;', $this->doc_factura);
         $this->doc_factura = str_replace('>', '&gt;', $this->doc_factura);
         $this->Texto_tag .= "<td>" . $this->doc_factura . "</td>\r\n";
   }
   //----- plazo_dias
   function NM_export_plazo_dias()
   {
         nmgp_Form_Num_Val($this->plazo_dias, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->plazo_dias))
         {
             $this->plazo_dias = sc_convert_encoding($this->plazo_dias, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->plazo_dias = str_replace('<', '&lt;', $this->plazo_dias);
         $this->plazo_dias = str_replace('>', '&gt;', $this->plazo_dias);
         $this->Texto_tag .= "<td>" . $this->plazo_dias . "</td>\r\n";
   }
   //----- valor_neto
   function NM_export_valor_neto()
   {
         nmgp_Form_Num_Val($this->valor_neto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_neto))
         {
             $this->valor_neto = sc_convert_encoding($this->valor_neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_neto = str_replace('<', '&lt;', $this->valor_neto);
         $this->valor_neto = str_replace('>', '&gt;', $this->valor_neto);
         $this->Texto_tag .= "<td>" . $this->valor_neto . "</td>\r\n";
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         if (!NM_is_utf8($this->usuario))
         {
             $this->usuario = sc_convert_encoding($this->usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->usuario = str_replace('<', '&lt;', $this->usuario);
         $this->usuario = str_replace('>', '&gt;', $this->usuario);
         $this->Texto_tag .= "<td>" . $this->usuario . "</td>\r\n";
   }
   //----- centrocost
   function NM_export_centrocost()
   {
         nmgp_Form_Num_Val($this->look_centrocost, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_centrocost))
         {
             $this->look_centrocost = sc_convert_encoding($this->look_centrocost, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_centrocost = str_replace('<', '&lt;', $this->look_centrocost);
         $this->look_centrocost = str_replace('>', '&gt;', $this->look_centrocost);
         $this->Texto_tag .= "<td>" . $this->look_centrocost . "</td>\r\n";
   }
   //----- tipo_venta
   function NM_export_tipo_venta()
   {
         if (!NM_is_utf8($this->look_tipo_venta))
         {
             $this->look_tipo_venta = sc_convert_encoding($this->look_tipo_venta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_tipo_venta = str_replace('<', '&lt;', $this->look_tipo_venta);
         $this->look_tipo_venta = str_replace('>', '&gt;', $this->look_tipo_venta);
         $this->Texto_tag .= "<td>" . $this->look_tipo_venta . "</td>\r\n";
   }
   //----- ver_fact
   function NM_export_ver_fact()
   {
         if (!NM_is_utf8($this->ver_fact))
         {
             $this->ver_fact = sc_convert_encoding($this->ver_fact, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ver_fact = str_replace('<', '&lt;', $this->ver_fact);
         $this->ver_fact = str_replace('>', '&gt;', $this->ver_fact);
         $this->Texto_tag .= "<td>" . $this->ver_fact . "</td>\r\n";
   }
   //----- enviar
   function NM_export_enviar()
   {
         if (!NM_is_utf8($this->enviar))
         {
             $this->enviar = sc_convert_encoding($this->enviar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->enviar = str_replace('<', '&lt;', $this->enviar);
         $this->enviar = str_replace('>', '&gt;', $this->enviar);
         $this->Texto_tag .= "<td>" . $this->enviar . "</td>\r\n";
   }
   //----- id_t
   function NM_export_id_t()
   {
         nmgp_Form_Num_Val($this->id_t, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_t))
         {
             $this->id_t = sc_convert_encoding($this->id_t, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_t = str_replace('<', '&lt;', $this->id_t);
         $this->id_t = str_replace('>', '&gt;', $this->id_t);
         $this->Texto_tag .= "<td>" . $this->id_t . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja_credito'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>LISTADO DE FACTURAS  A CREDITO :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_factura_caja_credito_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_factura_caja_credito"> 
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

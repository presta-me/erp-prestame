<?php

class grid_res_orden_procesado_xml
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Arquivo_view;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_xml()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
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
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->New_Format  = false;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nm_data    = new nm_data("es");
      $this->Arquivo      = "sc_xml";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo     .= "_grid_res_orden_procesado";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "grid_res_orden_procesado.xml";
      $this->Grava_view   = false;
      if (strtolower($_SESSION['scriptcase']['charset']) != strtolower($_SESSION['scriptcase']['charset_html']))
      {
          $this->Grava_view = true;
      }
   }

   //----- 
   function grava_arquivo()
   {
      global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_res_orden_procesado']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_res_orden_procesado']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_res_orden_procesado']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
      { 
          $xml_charset = $_SESSION['scriptcase']['charset'];
          $this->Xml_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $xml_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
          fwrite($xml_f, "<?xml version=\"1.0\" encoding=\"$xml_charset\" ?>\r\n");
          fwrite($xml_f, "<root>\r\n");
          if ($this->Grava_view)
          {
              $xml_charset_v = $_SESSION['scriptcase']['charset_html'];
              $xml_v         = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view, "w");
              fwrite($xml_v, "<?xml version=\"1.0\" encoding=\"$xml_charset_v\" ?>\r\n");
              fwrite($xml_v, "<root>\r\n");
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_ingreso = $Busca_temp['fecha_ingreso']; 
          $tmp_pos = strpos($this->fecha_ingreso, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_ingreso))
          {
              $this->fecha_ingreso = substr($this->fecha_ingreso, 0, $tmp_pos);
          }
          $this->fecha_ingreso_2 = $Busca_temp['fecha_ingreso_input_2']; 
          $this->id_ord_pro = $Busca_temp['id_ord_pro']; 
          $tmp_pos = strpos($this->id_ord_pro, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_ord_pro))
          {
              $this->id_ord_pro = substr($this->id_ord_pro, 0, $tmp_pos);
          }
          $this->id_ord_pro_2 = $Busca_temp['id_ord_pro_input_2']; 
          $this->nom_producto = $Busca_temp['nom_producto']; 
          $tmp_pos = strpos($this->nom_producto, "##@@");
          if ($tmp_pos !== false && !is_array($this->nom_producto))
          {
              $this->nom_producto = substr($this->nom_producto, 0, $tmp_pos);
          }
          $this->unidad_medida = $Busca_temp['unidad_medida']; 
          $tmp_pos = strpos($this->unidad_medida, "##@@");
          if ($tmp_pos !== false && !is_array($this->unidad_medida))
          {
              $this->unidad_medida = substr($this->unidad_medida, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT lote, nom_producto, cantidad, str_replace (convert(char(10),fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),fecha_ingreso,20), str_replace (convert(char(10),fecha_vencimiento,102), '.', '-') + ' ' + convert(char(8),fecha_vencimiento,20), estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT lote, nom_producto, cantidad, fecha_ingreso, fecha_vencimiento, estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT lote, nom_producto, cantidad, convert(char(23),fecha_ingreso,121), convert(char(23),fecha_vencimiento,121), estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT lote, nom_producto, cantidad, fecha_ingreso, fecha_vencimiento, estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT lote, nom_producto, cantidad, EXTEND(fecha_ingreso, YEAR TO DAY), EXTEND(fecha_vencimiento, YEAR TO DAY), estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT lote, nom_producto, cantidad, fecha_ingreso, fecha_vencimiento, estado, id_ord_pro, unidad_medida from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $this->xml_registro = "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<grid_res_orden_procesado>\r\n";
         }
         else
         {
             $this->xml_registro = "<grid_res_orden_procesado";
         }
         $this->lote = $rs->fields[0] ;  
         $this->lote = (string)$this->lote;
         $this->nom_producto = $rs->fields[1] ;  
         $this->nom_producto = (string)$this->nom_producto;
         $this->cantidad = $rs->fields[2] ;  
         $this->cantidad = (string)$this->cantidad;
         $this->fecha_ingreso = $rs->fields[3] ;  
         $this->fecha_vencimiento = $rs->fields[4] ;  
         $this->estado = $rs->fields[5] ;  
         $this->id_ord_pro = $rs->fields[6] ;  
         $this->id_ord_pro = (string)$this->id_ord_pro;
         $this->unidad_medida = $rs->fields[7] ;  
         $this->unidad_medida = (string)$this->unidad_medida;
         //----- lookup - nom_producto
         $this->look_nom_producto = $this->nom_producto; 
         $this->Lookup->lookup_nom_producto($this->look_nom_producto, $this->nom_producto) ; 
         $this->look_nom_producto = ($this->look_nom_producto == "&nbsp;") ? "" : $this->look_nom_producto; 
         //----- lookup - unidad_medida
         $this->look_unidad_medida = $this->unidad_medida; 
         $this->Lookup->lookup_unidad_medida($this->look_unidad_medida, $this->unidad_medida) ; 
         $this->look_unidad_medida = ($this->look_unidad_medida == "&nbsp;") ? "" : $this->look_unidad_medida; 
         $this->sc_proc_grid = true; 
         //----- lookup - producidas
         $this->Lookup->lookup_producidas($this->producidas, $this->id_ord_pro, $this->array_producidas); 
         $this->producidas = str_replace("<br>", " ", $this->producidas); 
         $this->producidas = ($this->producidas == "&nbsp;") ? "" : $this->producidas; 
         //----- lookup - rendi
         $this->Lookup->lookup_rendi($this->rendi, $this->id_ord_pro, $this->array_rendi); 
         $this->rendi = str_replace("<br>", " ", $this->rendi); 
         $this->rendi = ($this->rendi == "&nbsp;") ? "" : $this->rendi; 
         $_SESSION['scriptcase']['grid_res_orden_procesado']['contr_erro'] = 'on';
 $this->Ini->link_id_ord_pro_apl_or = 'grid_res_orden_procesado_1';
$this->Ini->link_id_ord_pro_apl = $this->Ini->path_link . "" . SC_dir_app_name('grid_res_orden_procesado_1') . "/";
$this->Ini->link_id_ord_pro_apl = str_replace("'", "?&?'", $this->Ini->link_id_ord_pro_apl);
$this->Ini->link_id_ord_pro_parms = "ord?#?" . $this->id_ord_pro  . "?@?";
$this->Ini->link_id_ord_pro_parms = str_replace("'", "?&?'", $this->Ini->link_id_ord_pro_parms);
$this->Ini->link_id_ord_pro_hint = "Ver Orden";
$this->Ini->link_id_ord_pro_hint = str_replace("'", "?&?'", $this->Ini->link_id_ord_pro_hint);
$this->Ini->link_id_ord_pro_target = "_self";
$this->Ini->link_id_ord_pro_pos = "";
$this->Ini->link_id_ord_pro_alt = "440";
$this->Ini->link_id_ord_pro_larg = "630";
;

if($this->estado  != 'PROCESO'){
	$this->Ini->link_estado_apl_or = 'cod_barra_produccion';
$this->Ini->link_estado_apl = $this->Ini->path_link . "" . SC_dir_app_name('cod_barra_produccion') . "/";
$this->Ini->link_estado_apl = str_replace("'", "?&?'", $this->Ini->link_estado_apl);
$this->Ini->link_estado_parms = "lote?#?" . $this->id_ord_pro  . "?@?";
$this->Ini->link_estado_parms = str_replace("'", "?&?'", $this->Ini->link_estado_parms);
$this->Ini->link_estado_hint = "Generar Codigos de Barra";
$this->Ini->link_estado_hint = str_replace("'", "?&?'", $this->Ini->link_estado_hint);
$this->Ini->link_estado_target = "_blank";
$this->Ini->link_estado_pos = "";
$this->Ini->link_estado_alt = "440";
$this->Ini->link_estado_larg = "630";
;
}
?>
<script>
$(document).ready(function(){
$("table #sc-ui-grid-body-7d3fe7cc tr:contains('PROCESO')").css("background","#fb2727");

});

</script>	
<?php
$_SESSION['scriptcase']['grid_res_orden_procesado']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</grid_res_orden_procesado>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['embutida'])
      { 
          if (!$this->New_Format)
          {
              $this->xml_registro = "";
          }
          $_SESSION['scriptcase']['export_return'] = $this->xml_registro;
      }
      else
      { 
          fwrite($xml_f, "</root>");
          fclose($xml_f);
          if ($this->Grava_view)
          {
             fwrite($xml_v, "</root>");
             fclose($xml_v);
          }
      }
      $rs->Close();
   }
   //----- lote
   function NM_export_lote()
   {
         nmgp_Form_Num_Val($this->lote, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->lote))
         {
             $this->lote = sc_convert_encoding($this->lote, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <lote>" . $this->trata_dados($this->lote) . "</lote>\r\n";
         }
         else
         {
             $this->xml_registro .= " lote =\"" . $this->trata_dados($this->lote) . "\"";
         }
   }
   //----- nom_producto
   function NM_export_nom_producto()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_nom_producto))
         {
             $this->look_nom_producto = sc_convert_encoding($this->look_nom_producto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <nom_producto>" . $this->trata_dados($this->look_nom_producto) . "</nom_producto>\r\n";
         }
         else
         {
             $this->xml_registro .= " nom_producto =\"" . $this->trata_dados($this->look_nom_producto) . "\"";
         }
   }
   //----- cantidad
   function NM_export_cantidad()
   {
         nmgp_Form_Num_Val($this->cantidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cantidad))
         {
             $this->cantidad = sc_convert_encoding($this->cantidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <cantidad>" . $this->trata_dados($this->cantidad) . "</cantidad>\r\n";
         }
         else
         {
             $this->xml_registro .= " cantidad =\"" . $this->trata_dados($this->cantidad) . "\"";
         }
   }
   //----- producidas
   function NM_export_producidas()
   {
         nmgp_Form_Num_Val($this->producidas, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->producidas))
         {
             $this->producidas = sc_convert_encoding($this->producidas, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <producidas>" . $this->trata_dados($this->producidas) . "</producidas>\r\n";
         }
         else
         {
             $this->xml_registro .= " producidas =\"" . $this->trata_dados($this->producidas) . "\"";
         }
   }
   //----- fecha_ingreso
   function NM_export_fecha_ingreso()
   {
         $conteudo_x =  $this->fecha_ingreso;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_ingreso, "YYYY-MM-DD  ");
             $this->fecha_ingreso = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fecha_ingreso))
         {
             $this->fecha_ingreso = sc_convert_encoding($this->fecha_ingreso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <fecha_ingreso>" . $this->trata_dados($this->fecha_ingreso) . "</fecha_ingreso>\r\n";
         }
         else
         {
             $this->xml_registro .= " fecha_ingreso =\"" . $this->trata_dados($this->fecha_ingreso) . "\"";
         }
   }
   //----- fecha_vencimiento
   function NM_export_fecha_vencimiento()
   {
         $conteudo_x =  $this->fecha_vencimiento;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_vencimiento, "YYYY-MM-DD  ");
             $this->fecha_vencimiento = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fecha_vencimiento))
         {
             $this->fecha_vencimiento = sc_convert_encoding($this->fecha_vencimiento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <fecha_vencimiento>" . $this->trata_dados($this->fecha_vencimiento) . "</fecha_vencimiento>\r\n";
         }
         else
         {
             $this->xml_registro .= " fecha_vencimiento =\"" . $this->trata_dados($this->fecha_vencimiento) . "\"";
         }
   }
   //----- estado
   function NM_export_estado()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->estado))
         {
             $this->estado = sc_convert_encoding($this->estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <estado>" . $this->trata_dados($this->estado) . "</estado>\r\n";
         }
         else
         {
             $this->xml_registro .= " estado =\"" . $this->trata_dados($this->estado) . "\"";
         }
   }
   //----- rendi
   function NM_export_rendi()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->rendi))
         {
             $this->rendi = sc_convert_encoding($this->rendi, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <rendi>" . $this->trata_dados($this->rendi) . "</rendi>\r\n";
         }
         else
         {
             $this->xml_registro .= " rendi =\"" . $this->trata_dados($this->rendi) . "\"";
         }
   }
   //----- add
   function NM_export_add()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->add))
         {
             $this->add = sc_convert_encoding($this->add, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <add>" . $this->trata_dados($this->add) . "</add>\r\n";
         }
         else
         {
             $this->xml_registro .= " add =\"" . $this->trata_dados($this->add) . "\"";
         }
   }
   //----- id_ord_pro
   function NM_export_id_ord_pro()
   {
         nmgp_Form_Num_Val($this->id_ord_pro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->id_ord_pro))
         {
             $this->id_ord_pro = sc_convert_encoding($this->id_ord_pro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <id_ord_pro>" . $this->trata_dados($this->id_ord_pro) . "</id_ord_pro>\r\n";
         }
         else
         {
             $this->xml_registro .= " id_ord_pro =\"" . $this->trata_dados($this->id_ord_pro) . "\"";
         }
   }
   //----- unidad_medida
   function NM_export_unidad_medida()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_unidad_medida))
         {
             $this->look_unidad_medida = sc_convert_encoding($this->look_unidad_medida, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <unidad_medida>" . $this->trata_dados($this->look_unidad_medida) . "</unidad_medida>\r\n";
         }
         else
         {
             $this->xml_registro .= " unidad_medida =\"" . $this->trata_dados($this->look_unidad_medida) . "\"";
         }
   }

   //----- 
   function trata_dados($conteudo)
   {
      $str_temp =  $conteudo;
      $str_temp =  str_replace("<br />", "",  $str_temp);
      $str_temp =  str_replace("&", "&amp;",  $str_temp);
      $str_temp =  str_replace("<", "&lt;",   $str_temp);
      $str_temp =  str_replace(">", "&gt;",   $str_temp);
      $str_temp =  str_replace("'", "&apos;", $str_temp);
      $str_temp =  str_replace('"', "&quot;",  $str_temp);
      $str_temp =  str_replace('(', "_",  $str_temp);
      $str_temp =  str_replace(')', "",  $str_temp);
      return ($str_temp);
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_res_orden_procesado'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Ordenes Procesados :: XML</TITLE>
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
   <td class="scExportTitle" style="height: 25px">XML</td>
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
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo_view ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_res_orden_procesado_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_res_orden_procesado"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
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

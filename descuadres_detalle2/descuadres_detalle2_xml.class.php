<?php

class descuadres_detalle2_xml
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
   var $count_ger;
   var $sum_debito;
   var $sum_credito;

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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
              $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
              $Temp = ob_get_clean();
              $oJson = new Services_JSON();
              echo $oJson->encode($this->Arr_result);
              exit;
          }
          else
          {
              $this->progress_bar_end();
          }
      }
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->New_Format  = false;
      $this->Xml_tag_label = false;
      $this->Tem_xml_res = false;
      $this->Xml_password = "";
      if (isset($_REQUEST['nm_xml_tag']) && !empty($_REQUEST['nm_xml_tag']))
      {
          $this->New_Format = ($_REQUEST['nm_xml_tag'] == "tag") ? true : false;
      }
      if (isset($_REQUEST['nm_xml_label']) && !empty($_REQUEST['nm_xml_label']))
      {
          $this->Xml_tag_label = ($_REQUEST['nm_xml_label'] == "S") ? true : false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_label'];
          $this->New_Format    = true;
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "descuadres_detalle2_total.class.php"); 
      $this->Tot      = new descuadres_detalle2_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['tot_geral'][1];
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['descuadres_detalle2']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_return']);
          if ($this->Tem_xml_res) {
              $PB_plus = intval ($this->count_ger * 0.04);
              $PB_plus = ($PB_plus < 2) ? 2 : $PB_plus;
          }
          else {
              $PB_plus = intval ($this->count_ger * 0.02);
              $PB_plus = ($PB_plus < 1) ? 1 : $PB_plus;
          }
          $PB_tot = $this->count_ger + $PB_plus;
          $this->PB_dif = $PB_tot - $this->count_ger;
          $this->pb->setTotalSteps($PB_tot);
      }
      $this->nm_data    = new nm_data("es");
      $this->Arquivo      = "sc_xml";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arq_zip      = $this->Arquivo . "_descuadres_detalle2.zip";
      $this->Arquivo     .= "_descuadres_detalle2";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "descuadres_detalle2.xml";
      $this->Tit_zip      = "descuadres_detalle2.zip";
      $this->Grava_view   = false;
      if (strtolower($_SESSION['scriptcase']['charset']) != strtolower($_SESSION['scriptcase']['charset_html']))
      {
          $this->Grava_view = true;
      }
   }

   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }

   //----- 
   function grava_arquivo()
   {
      global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['descuadres_detalle2']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['descuadres_detalle2']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['descuadres_detalle2']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_asiento = $Busca_temp['fecha_asiento']; 
          $tmp_pos = strpos($this->fecha_asiento, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_asiento))
          {
              $this->fecha_asiento = substr($this->fecha_asiento, 0, $tmp_pos);
          }
          $this->fecha_asiento_2 = $Busca_temp['fecha_asiento_input_2']; 
          $this->tipo_movimiento = $Busca_temp['tipo_movimiento']; 
          $tmp_pos = strpos($this->tipo_movimiento, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_movimiento))
          {
              $this->tipo_movimiento = substr($this->tipo_movimiento, 0, $tmp_pos);
          }
          $this->fuente_contable = $Busca_temp['fuente_contable']; 
          $tmp_pos = strpos($this->fuente_contable, "##@@");
          if ($tmp_pos !== false && !is_array($this->fuente_contable))
          {
              $this->fuente_contable = substr($this->fuente_contable, 0, $tmp_pos);
          }
          $this->consecutivo_tipo_mov = $Busca_temp['consecutivo_tipo_mov']; 
          $tmp_pos = strpos($this->consecutivo_tipo_mov, "##@@");
          if ($tmp_pos !== false && !is_array($this->consecutivo_tipo_mov))
          {
              $this->consecutivo_tipo_mov = substr($this->consecutivo_tipo_mov, 0, $tmp_pos);
          }
          $this->tipo_puc = $Busca_temp['tipo_puc']; 
          $tmp_pos = strpos($this->tipo_puc, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_puc))
          {
              $this->tipo_puc = substr($this->tipo_puc, 0, $tmp_pos);
          }
          $this->cuenta = $Busca_temp['cuenta']; 
          $tmp_pos = strpos($this->cuenta, "##@@");
          if ($tmp_pos !== false && !is_array($this->cuenta))
          {
              $this->cuenta = substr($this->cuenta, 0, $tmp_pos);
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
      { 
          $xml_charset = $_SESSION['scriptcase']['charset'];
          $this->Xml_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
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
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha_asiento,102), '.', '-') + ' ' + convert(char(8),fecha_asiento,20), cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha_asiento, cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),fecha_asiento,121), cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha_asiento, cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha_asiento, YEAR TO DAY), cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT fecha_asiento, cuenta, observacion, debito, credito, tercero, centro_costo, subcentro, tipo_movimiento, consecutivo_tipo_mov, fuente_contable, tipo_puc, usuario, anulacion, idasiento from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
             if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                 $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
             }
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<descuadres_detalle2>\r\n";
         }
         else
         {
             $this->xml_registro = "<descuadres_detalle2";
         }
         $this->fecha_asiento = $rs->fields[0] ;  
         $this->cuenta = $rs->fields[1] ;  
         $this->observacion = $rs->fields[2] ;  
         $this->debito = $rs->fields[3] ;  
         $this->debito =  str_replace(",", ".", $this->debito);
         $this->debito = (string)$this->debito;
         $this->credito = $rs->fields[4] ;  
         $this->credito =  str_replace(",", ".", $this->credito);
         $this->credito = (string)$this->credito;
         $this->tercero = $rs->fields[5] ;  
         $this->tercero = (string)$this->tercero;
         $this->centro_costo = $rs->fields[6] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->subcentro = $rs->fields[7] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->tipo_movimiento = $rs->fields[8] ;  
         $this->tipo_movimiento = (string)$this->tipo_movimiento;
         $this->consecutivo_tipo_mov = $rs->fields[9] ;  
         $this->fuente_contable = $rs->fields[10] ;  
         $this->fuente_contable = (string)$this->fuente_contable;
         $this->tipo_puc = $rs->fields[11] ;  
         $this->tipo_puc = (string)$this->tipo_puc;
         $this->usuario = $rs->fields[12] ;  
         $this->anulacion = $rs->fields[13] ;  
         $this->anulacion = (string)$this->anulacion;
         $this->idasiento = $rs->fields[14] ;  
         $this->idasiento = (string)$this->idasiento;
         //----- lookup - tercero
         $this->look_tercero = $this->tercero; 
         $this->Lookup->lookup_tercero($this->look_tercero, $this->tercero) ; 
         $this->look_tercero = ($this->look_tercero == "&nbsp;") ? "" : $this->look_tercero; 
         //----- lookup - centro_costo
         $this->look_centro_costo = $this->centro_costo; 
         $this->Lookup->lookup_centro_costo($this->look_centro_costo, $this->centro_costo) ; 
         $this->look_centro_costo = ($this->look_centro_costo == "&nbsp;") ? "" : $this->look_centro_costo; 
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         //----- lookup - tipo_movimiento
         $this->look_tipo_movimiento = $this->tipo_movimiento; 
         $this->Lookup->lookup_tipo_movimiento($this->look_tipo_movimiento, $this->tipo_movimiento) ; 
         $this->look_tipo_movimiento = ($this->look_tipo_movimiento == "&nbsp;") ? "" : $this->look_tipo_movimiento; 
         //----- lookup - fuente_contable
         $this->look_fuente_contable = $this->fuente_contable; 
         $this->Lookup->lookup_fuente_contable($this->look_fuente_contable, $this->fuente_contable) ; 
         $this->look_fuente_contable = ($this->look_fuente_contable == "&nbsp;") ? "" : $this->look_fuente_contable; 
         //----- lookup - tipo_puc
         $this->look_tipo_puc = $this->tipo_puc; 
         $this->Lookup->lookup_tipo_puc($this->look_tipo_puc, $this->tipo_puc) ; 
         $this->look_tipo_puc = ($this->look_tipo_puc == "&nbsp;") ? "" : $this->look_tipo_puc; 
         //----- lookup - anulacion
         $this->look_anulacion = $this->anulacion; 
         $this->Lookup->lookup_anulacion($this->look_anulacion); 
         $this->look_anulacion = ($this->look_anulacion == "&nbsp;") ? "" : $this->look_anulacion; 
         $this->sc_proc_grid = true; 
         //----- lookup - desc_cuenta
         $this->Lookup->lookup_desc_cuenta($this->desc_cuenta, $this->cuenta, $this->array_desc_cuenta); 
         $this->desc_cuenta = str_replace("<br>", " ", $this->desc_cuenta); 
         $this->desc_cuenta = ($this->desc_cuenta == "&nbsp;") ? "" : $this->desc_cuenta; 
         //----- lookup - identifica
         $this->Lookup->lookup_identifica($this->identifica, $this->tercero, $this->array_identifica); 
         $this->identifica = str_replace("<br>", " ", $this->identifica); 
         $this->identifica = ($this->identifica == "&nbsp;") ? "" : $this->identifica; 
         $_SESSION['scriptcase']['descuadres_detalle2']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['descuadres_detalle2']['contr_erro']='off';



switch($this->tipo_movimiento )
		{
			case 1:
				 
      $nm_select = "select id from _tmp_orden_compra where serial='$this->consecutivo_tipo_mov'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->buscaid = array();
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
                        $this->buscaid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->buscaid = false;
          $this->buscaid_erro = $this->Db->ErrorMsg();
      } 
;
				$idenc=$this->buscaid[0][0];
				$this->Ini->link_consecutivo_tipo_mov_apl_or = 'causacion_pdf';
$this->Ini->link_consecutivo_tipo_mov_apl = $this->Ini->path_link . "" . SC_dir_app_name('causacion_pdf') . "/";
$this->Ini->link_consecutivo_tipo_mov_apl = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_apl);
$this->Ini->link_consecutivo_tipo_mov_parms = "input_causacion?#?" . $idenc . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_consecutivo_tipo_mov_parms = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_parms);
$this->Ini->link_consecutivo_tipo_mov_hint = "Ver documento";
$this->Ini->link_consecutivo_tipo_mov_hint = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_hint);
$this->Ini->link_consecutivo_tipo_mov_target = "_blank";
$this->Ini->link_consecutivo_tipo_mov_pos = "";
$this->Ini->link_consecutivo_tipo_mov_alt = "440";
$this->Ini->link_consecutivo_tipo_mov_larg = "630";
;
			break;
				
			case 2:
					
				 
      $nm_select = "select id_t from factura_caja  where doc_factura='$this->consecutivo_tipo_mov'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->buscaid = array();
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
                        $this->buscaid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->buscaid = false;
          $this->buscaid_erro = $this->Db->ErrorMsg();
      } 
;
				$iden=$this->buscaid[0][0];
				$this->Ini->link_consecutivo_tipo_mov_apl_or = 'factura_pdf';
$this->Ini->link_consecutivo_tipo_mov_apl = $this->Ini->path_link . "" . SC_dir_app_name('factura_pdf') . "/";
$this->Ini->link_consecutivo_tipo_mov_apl = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_apl);
$this->Ini->link_consecutivo_tipo_mov_parms = "input_fact?#?" . $iden . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_consecutivo_tipo_mov_parms = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_parms);
$this->Ini->link_consecutivo_tipo_mov_hint = "Ver documento";
$this->Ini->link_consecutivo_tipo_mov_hint = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_hint);
$this->Ini->link_consecutivo_tipo_mov_target = "_blank";
$this->Ini->link_consecutivo_tipo_mov_pos = "";
$this->Ini->link_consecutivo_tipo_mov_alt = "440";
$this->Ini->link_consecutivo_tipo_mov_larg = "630";
;
			break;
	
			case 16:
					
				 
      $nm_select = "select id_t from factura_caja  where doc_factura='$this->consecutivo_tipo_mov'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->buscaid = array();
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
                        $this->buscaid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->buscaid = false;
          $this->buscaid_erro = $this->Db->ErrorMsg();
      } 
;
				$ident=$this->buscaid[0][0];
				$this->Ini->link_consecutivo_tipo_mov_apl_or = 'factura_pdf';
$this->Ini->link_consecutivo_tipo_mov_apl = $this->Ini->path_link . "" . SC_dir_app_name('factura_pdf') . "/";
$this->Ini->link_consecutivo_tipo_mov_apl = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_apl);
$this->Ini->link_consecutivo_tipo_mov_parms = "input_fact?#?" . $ident . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_consecutivo_tipo_mov_parms = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_parms);
$this->Ini->link_consecutivo_tipo_mov_hint = "Ver documento";
$this->Ini->link_consecutivo_tipo_mov_hint = str_replace("'", "?&?'", $this->Ini->link_consecutivo_tipo_mov_hint);
$this->Ini->link_consecutivo_tipo_mov_target = "_blank";
$this->Ini->link_consecutivo_tipo_mov_pos = "";
$this->Ini->link_consecutivo_tipo_mov_alt = "440";
$this->Ini->link_consecutivo_tipo_mov_larg = "630";
;
			break;
	}


if($this->anulacion ==1)
	{
      	$this->NM_field_style["fecha_asiento"] = "background-color:#fa8989;"; 
		$this->NM_field_style["cuenta"] = "background-color:#fa8989;"; 
		$this->NM_field_style["desc_cuenta"] = "background-color:#fa8989;"; 
		$this->NM_field_style["observacion"] = "background-color:#fa8989;"; 
		$this->NM_field_style["debito"] = "background-color:#fa8989;"; 
		$this->NM_field_style["credito"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tercero"] = "background-color:#fa8989;"; 
		$this->NM_field_style["identifica"] = "background-color:#fa8989;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#fa8989;"; 
		$this->NM_field_style["subcentro"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_movimiento"] = "background-color:#fa8989;"; 
		$this->NM_field_style["consecutivo_tipo_mov"] = "background-color:#fa8989;"; 
		$this->NM_field_style["fuente_contable"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_puc"] = "background-color:#fa8989;"; 
	
	
}

if($this->anulacion ==2)
	{
      	$this->NM_field_style["fecha_asiento"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["cuenta"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["desc_cuenta"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["observacion"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["debito"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["credito"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["tercero"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["identifica"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["subcentro"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["tipo_movimiento"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["consecutivo_tipo_mov"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["fuente_contable"] = "background-color:#f2f5a9;"; 
		$this->NM_field_style["tipo_puc"] = "background-color:#f2f5a9;"; 
	
	
}

if($this->anulacion ==3)
	{
      	$this->NM_field_style["fecha_asiento"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["cuenta"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["desc_cuenta"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["observacion"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["debito"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["credito"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["tercero"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["identifica"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["subcentro"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["tipo_movimiento"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["consecutivo_tipo_mov"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["fuente_contable"] = "background-color:#f7dc6f;"; 
		$this->NM_field_style["tipo_puc"] = "background-color:#f7dc6f;"; 
	
	
}
$_SESSION['scriptcase']['descuadres_detalle2']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</descuadres_detalle2>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['embutida'])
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
          if ($this->Tem_xml_res)
          { 
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = $this->Ini->Nm_lang['lang_othr_prcs'];
                  $Mens_smry = $this->Ini->Nm_lang['lang_othr_smry_titl'];
                  if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                      $Mens_bar  = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
                      $Mens_smry = sc_convert_encoding($Mens_smry, "UTF-8", $_SESSION['scriptcase']['charset']);
                  }
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "descuadres_detalle2_res_xml.class.php");
              $this->Res = new descuadres_detalle2_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = $this->Ini->Nm_lang['lang_btns_export_finished'];
              if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                  $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Xml_password != "" || $this->Tem_xml_res)
          { 
              $str_zip    = "";
              $Parm_pass  = ($this->Xml_password != "") ? " -p" : "";
              $Zip_f      = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input  = (FALSE !== strpos($this->Xml_f, ' ')) ? " \"" . $this->Xml_f . "\"" :  $this->Xml_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
              {
                  if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                  {
                      chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                  }
                  else
                  {
                      chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                  }
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              if (!empty($str_zip)) {
                  exec($str_zip);
              }
              // ----- ZIP log
              $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'w');
              if ($fp)
              {
                  @fwrite($fp, $str_zip . "\r\n\r\n");
                  @fclose($fp);
              }
              unlink($Arq_input);
              $this->Arquivo = $this->Arq_zip;
              $this->Xml_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
              if ($this->Tem_xml_res)
              { 
                  $str_zip   = "";
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_file']['xml'];
                  $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  if (!empty($str_zip)) {
                      exec($str_zip);
                  }
                  // ----- ZIP log
                  $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_file']['xml']);
              }
              if ($this->Grava_view)
              {
                  $str_zip    = "";
                  $xml_view_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view;
                  $zip_view_f = str_replace(".zip", "_view.zip", $this->Zip_f);
                  $zip_arq_v  = str_replace(".zip", "_view.zip", $this->Arq_zip);
                  $Zip_f      = (FALSE !== strpos($zip_view_f, ' ')) ? " \"" . $zip_view_f . "\"" :  $zip_view_f;
                  $Arq_input  = (FALSE !== strpos($xml_view_ff, ' ')) ? " \"" . $xml_view_f . "\"" :  $xml_view_f;
                  if (is_file($Zip_f)) {
                      unlink($Zip_f);
                  }
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      chdir($this->Ini->path_third . "/zip/windows");
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                      {
                          chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                      }
                      else
                      {
                          chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                      }
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      chdir($this->Ini->path_third . "/zip/mac/bin");
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  if (!empty($str_zip)) {
                      exec($str_zip);
                  }
                  // ----- ZIP log
                  $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($Arq_input);
                  $this->Arquivo_view = $zip_arq_v;
                  if ($this->Tem_xml_res)
                  { 
                      $str_zip   = "";
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_file']['view'];
                      $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                      if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                      {
                          $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      if (!empty($str_zip)) {
                          exec($str_zip);
                      }
                      // ----- ZIP log
                      $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                      if ($fp)
                      {
                          @fwrite($fp, $str_zip . "\r\n\r\n");
                          @fclose($fp);
                      }
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fecha_asiento
   function NM_export_fecha_asiento()
   {
         $conteudo_x =  $this->fecha_asiento;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_asiento, "YYYY-MM-DD  ");
             $this->fecha_asiento = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fecha_asiento))
         {
             $this->fecha_asiento = sc_convert_encoding($this->fecha_asiento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['fecha_asiento'])) ? $this->New_label['fecha_asiento'] : "Fecha Asiento"; 
          }
          else
          {
              $SC_Label = "fecha_asiento"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fecha_asiento) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fecha_asiento) . "\"";
         }
   }
   //----- cuenta
   function NM_export_cuenta()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cuenta))
         {
             $this->cuenta = sc_convert_encoding($this->cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['cuenta'])) ? $this->New_label['cuenta'] : "Cuenta"; 
          }
          else
          {
              $SC_Label = "cuenta"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cuenta) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cuenta) . "\"";
         }
   }
   //----- desc_cuenta
   function NM_export_desc_cuenta()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->desc_cuenta))
         {
             $this->desc_cuenta = sc_convert_encoding($this->desc_cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['desc_cuenta'])) ? $this->New_label['desc_cuenta'] : "Descripción"; 
          }
          else
          {
              $SC_Label = "desc_cuenta"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->desc_cuenta) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->desc_cuenta) . "\"";
         }
   }
   //----- observacion
   function NM_export_observacion()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->observacion))
         {
             $this->observacion = sc_convert_encoding($this->observacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['observacion'])) ? $this->New_label['observacion'] : "Observacion"; 
          }
          else
          {
              $SC_Label = "observacion"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->observacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->observacion) . "\"";
         }
   }
   //----- debito
   function NM_export_debito()
   {
         nmgp_Form_Num_Val($this->debito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->debito))
         {
             $this->debito = sc_convert_encoding($this->debito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['debito'])) ? $this->New_label['debito'] : "Debito"; 
          }
          else
          {
              $SC_Label = "debito"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->debito) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->debito) . "\"";
         }
   }
   //----- credito
   function NM_export_credito()
   {
         nmgp_Form_Num_Val($this->credito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->credito))
         {
             $this->credito = sc_convert_encoding($this->credito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['credito'])) ? $this->New_label['credito'] : "Credito"; 
          }
          else
          {
              $SC_Label = "credito"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->credito) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->credito) . "\"";
         }
   }
   //----- tercero
   function NM_export_tercero()
   {
         nmgp_Form_Num_Val($this->look_tercero, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tercero))
         {
             $this->look_tercero = sc_convert_encoding($this->look_tercero, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tercero'])) ? $this->New_label['tercero'] : "Tercero"; 
          }
          else
          {
              $SC_Label = "tercero"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tercero) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tercero) . "\"";
         }
   }
   //----- identifica
   function NM_export_identifica()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->identifica))
         {
             $this->identifica = sc_convert_encoding($this->identifica, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['identifica'])) ? $this->New_label['identifica'] : "NIT / CC"; 
          }
          else
          {
              $SC_Label = "identifica"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->identifica) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->identifica) . "\"";
         }
   }
   //----- centro_costo
   function NM_export_centro_costo()
   {
         nmgp_Form_Num_Val($this->look_centro_costo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_centro_costo))
         {
             $this->look_centro_costo = sc_convert_encoding($this->look_centro_costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['centro_costo'])) ? $this->New_label['centro_costo'] : "Sede"; 
          }
          else
          {
              $SC_Label = "centro_costo"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_centro_costo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_centro_costo) . "\"";
         }
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         nmgp_Form_Num_Val($this->look_subcentro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_subcentro))
         {
             $this->look_subcentro = sc_convert_encoding($this->look_subcentro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro de costos"; 
          }
          else
          {
              $SC_Label = "subcentro"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_subcentro) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_subcentro) . "\"";
         }
   }
   //----- tipo_movimiento
   function NM_export_tipo_movimiento()
   {
         nmgp_Form_Num_Val($this->look_tipo_movimiento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tipo_movimiento))
         {
             $this->look_tipo_movimiento = sc_convert_encoding($this->look_tipo_movimiento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tipo_movimiento'])) ? $this->New_label['tipo_movimiento'] : "Tipo Movimiento"; 
          }
          else
          {
              $SC_Label = "tipo_movimiento"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tipo_movimiento) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tipo_movimiento) . "\"";
         }
   }
   //----- consecutivo_tipo_mov
   function NM_export_consecutivo_tipo_mov()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->consecutivo_tipo_mov))
         {
             $this->consecutivo_tipo_mov = sc_convert_encoding($this->consecutivo_tipo_mov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['consecutivo_tipo_mov'])) ? $this->New_label['consecutivo_tipo_mov'] : "Documento"; 
          }
          else
          {
              $SC_Label = "consecutivo_tipo_mov"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->consecutivo_tipo_mov) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->consecutivo_tipo_mov) . "\"";
         }
   }
   //----- fuente_contable
   function NM_export_fuente_contable()
   {
         nmgp_Form_Num_Val($this->look_fuente_contable, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_fuente_contable))
         {
             $this->look_fuente_contable = sc_convert_encoding($this->look_fuente_contable, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['fuente_contable'])) ? $this->New_label['fuente_contable'] : "Fuente Contable"; 
          }
          else
          {
              $SC_Label = "fuente_contable"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_fuente_contable) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_fuente_contable) . "\"";
         }
   }
   //----- tipo_puc
   function NM_export_tipo_puc()
   {
         nmgp_Form_Num_Val($this->look_tipo_puc, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tipo_puc))
         {
             $this->look_tipo_puc = sc_convert_encoding($this->look_tipo_puc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tipo_puc'])) ? $this->New_label['tipo_puc'] : "Tipo Puc"; 
          }
          else
          {
              $SC_Label = "tipo_puc"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tipo_puc) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tipo_puc) . "\"";
         }
   }
   //----- usuario
   function NM_export_usuario()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->usuario))
         {
             $this->usuario = sc_convert_encoding($this->usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Usuario"; 
          }
          else
          {
              $SC_Label = "usuario"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->usuario) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->usuario) . "\"";
         }
   }
   //----- anulacion
   function NM_export_anulacion()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_anulacion))
         {
             $this->look_anulacion = sc_convert_encoding($this->look_anulacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['anulacion'])) ? $this->New_label['anulacion'] : "Anulacion"; 
          }
          else
          {
              $SC_Label = "anulacion"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_anulacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_anulacion) . "\"";
         }
   }
   //----- idasiento
   function NM_export_idasiento()
   {
         nmgp_Form_Num_Val($this->idasiento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->idasiento))
         {
             $this->idasiento = sc_convert_encoding($this->idasiento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['idasiento'])) ? $this->New_label['idasiento'] : "Idasiento"; 
          }
          else
          {
              $SC_Label = "idasiento"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->idasiento) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->idasiento) . "\"";
         }
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['nolabel'])
       {
           foreach ($this->arr_export['label'] as $col => $dados)
           {
               $this->arr_export['lines'][$row][$col] = $dados;
           }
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

   function clear_tag(&$conteudo)
   {
      $out = (is_numeric(substr($conteudo, 0, 1)) || substr($conteudo, 0, 1) == "") ? "_" : "";
      $str_temp = "abcdefghijklmnopqrstuwxyz0123456789";
      for ($i = 0; $i < strlen($conteudo); $i++)
      {
          $char = substr($conteudo, $i, 1);
          $ok = false;
          for ($z = 0; $z < strlen($str_temp); $z++)
          {
              if (strtolower($char) == substr($str_temp, $z, 1))
              {
                  $ok = true;
                  break;
              }
          }
          $out .= ($ok) ? $char : "_";
      }
      $conteudo = $out;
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - asientos :: XML</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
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
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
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
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo_view ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="descuadres_detalle2_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="descuadres_detalle2"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['descuadres_detalle2']['xml_return']); ?>"> 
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

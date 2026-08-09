<?php

class grid_factura_caja_rtf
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
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->progress_bar_end();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_factura_caja_total.class.php"); 
      $this->Tot      = new grid_factura_caja_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_factura_caja']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_factura_caja";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_factura_caja.rtf";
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
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_caja']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fec_mov = $Busca_temp['fec_mov']; 
          $tmp_pos = strpos($this->fec_mov, "##@@");
          if ($tmp_pos !== false && !is_array($this->fec_mov))
          {
              $this->fec_mov = substr($this->fec_mov, 0, $tmp_pos);
          }
          $this->fec_mov_2 = $Busca_temp['fec_mov_input_2']; 
          $this->centrocost = $Busca_temp['centrocost']; 
          $tmp_pos = strpos($this->centrocost, "##@@");
          if ($tmp_pos !== false && !is_array($this->centrocost))
          {
              $this->centrocost = substr($this->centrocost, 0, $tmp_pos);
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->doc_factura = $Busca_temp['doc_factura']; 
          $tmp_pos = strpos($this->doc_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_factura))
          {
              $this->doc_factura = substr($this->doc_factura, 0, $tmp_pos);
          }
          $this->tipo_venta = $Busca_temp['tipo_venta']; 
          $tmp_pos = strpos($this->tipo_venta, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_venta))
          {
              $this->tipo_venta = substr($this->tipo_venta, 0, $tmp_pos);
          }
          $this->estado = $Busca_temp['estado']; 
          $tmp_pos = strpos($this->estado, "##@@");
          if ($tmp_pos !== false && !is_array($this->estado))
          {
              $this->estado = substr($this->estado, 0, $tmp_pos);
          }
          $this->usuario = $Busca_temp['usuario']; 
          $tmp_pos = strpos($this->usuario, "##@@");
          if ($tmp_pos !== false && !is_array($this->usuario))
          {
              $this->usuario = substr($this->usuario, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'on';
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['ord'])) {$_SESSION['ord'] = "";}
if (!isset($this->sc_temp_ord)) {$this->sc_temp_ord = (isset($_SESSION['ord'])) ? $_SESSION['ord'] : "";}
if (!isset($_SESSION['sqlcc'])) {$_SESSION['sqlcc'] = "";}
if (!isset($this->sc_temp_sqlcc)) {$this->sc_temp_sqlcc = (isset($_SESSION['sqlcc'])) ? $_SESSION['sqlcc'] : "";}
 $sub=$this->sc_temp_sqlcc;


if($sub !='')
	{
		$this->sc_temp_ord=" centrocost=$this->sc_temp_usr_centrocostos";
	}
else
	{
		$this->sc_temp_ord = " 1";
	}

$this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();

if (isset($this->sc_temp_sqlcc)) {$_SESSION['sqlcc'] = $this->sc_temp_sqlcc;}
if (isset($this->sc_temp_ord)) {$_SESSION['ord'] = $this->sc_temp_ord;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
$_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_t'])) ? $this->New_label['id_t'] : "Id"; 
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
          $SC_Label = (isset($this->New_label['fecha_fact'])) ? $this->New_label['fecha_fact'] : "Fecha y Hora"; 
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
          $SC_Label = (isset($this->New_label['fec_ven'])) ? $this->New_label['fec_ven'] : "F. Vence"; 
          if ($Cada_col == "fec_ven" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['valor_neto'])) ? $this->New_label['valor_neto'] : "Vr. Venta"; 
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
          $SC_Label = (isset($this->New_label['centrocost'])) ? $this->New_label['centrocost'] : "Sede"; 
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
          $SC_Label = (isset($this->New_label['anular'])) ? $this->New_label['anular'] : "Anular"; 
          if ($Cada_col == "anular" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['obs'])) ? $this->New_label['obs'] : "Nota"; 
          if ($Cada_col == "obs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ticket'])) ? $this->New_label['ticket'] : ""; 
          if ($Cada_col == "ticket" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ticket_movil'])) ? $this->New_label['ticket_movil'] : ""; 
          if ($Cada_col == "ticket_movil" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT id_t, fecha_fact, estado, cliente, identificacion, fec_ven, doc_factura, plazo_dias, valor_neto, centrocost, tipo_venta, usuario, fec_mov from (SELECT      id_t,     cliente,     identificacion,     fecha_fact,     fecha_vence,     doc_factura,     centrocost,     usuario,     valor_neto,     plazo_dias,     tipo_venta,     (select COALESCE(SUM(valor),0) from devolucion_venta where factura=id_t)  as dev,     date(fecha_fact) as fec_mov,     date(fecha_vence) as fec_ven,     estado  FROM      factura_caja where  " . $_SESSION['ord'] . " ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['order_grid'];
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
      if (!$rs->EOF)
      {
         $this->id_t = $rs->fields[0] ;  
         $this->fecha_fact = $rs->fields[1] ;  
         $this->estado = $rs->fields[2] ;  
         $this->cliente = $rs->fields[3] ;  
         $this->identificacion = $rs->fields[4] ;  
         $this->fec_ven = $rs->fields[5] ;  
         $this->doc_factura = $rs->fields[6] ;  
         $this->plazo_dias = $rs->fields[7] ;  
         $this->valor_neto = $rs->fields[8] ;  
         $this->centrocost = $rs->fields[9] ;  
         $this->tipo_venta = $rs->fields[10] ;  
         $this->usuario = $rs->fields[11] ;  
         $this->fec_mov = $rs->fields[12] ;  
   $_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'on';
if (!isset($_SESSION['anularfact'])) {$_SESSION['anularfact'] = "";}
if (!isset($this->sc_temp_anularfact)) {$this->sc_temp_anularfact = (isset($_SESSION['anularfact'])) ? $_SESSION['anularfact'] : "";}
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'estilos', 'js/loading.js'); ?>"></script>
<style>
	.css_ticket_movil_label,
	.css_ticket_movil_grid_line {
		display: none !important;
	}
	@media screen and (max-width: 800px) {
		.css_ticket_label,
		.css_ticket_grid_line {
			display: none !important;
		}
		.css_ticket_movil_label,
		.css_ticket_movil_grid_line {
			display: block !important;
		}
	}
</style>

<?php


 
      $nm_select = "select usa_ptv,name from sec_users where login='$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsu = array();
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
                        $this->dsu[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsu = false;
          $this->dsu_erro = $this->Db->ErrorMsg();
      } 
;
$usarioptv=$this->dsu[0][0];
$usarioname=$this->dsu[0][1];

if(!empty($this->dsu )){
	if($usarioptv==1){
		 
      $nm_select = "select anular_factu_ante from ptv where cajero=$usarioname and bandera = 1 
		and centro_costo=$this->sc_temp_usr_centrocostos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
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
                        $this->dsf[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
;
		$this->sc_temp_anularfact= !empty($this->dsf ) ? $this->dsf[0][0] : 0;
	
	}
}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_anularfact)) {$_SESSION['anularfact'] = $this->sc_temp_anularfact;}
$_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
             if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                 $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
             }
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->id_t = $rs->fields[0] ;  
         $this->fecha_fact = $rs->fields[1] ;  
         $this->estado = $rs->fields[2] ;  
         $this->cliente = $rs->fields[3] ;  
         $this->identificacion = $rs->fields[4] ;  
         $this->fec_ven = $rs->fields[5] ;  
         $this->doc_factura = $rs->fields[6] ;  
         $this->plazo_dias = $rs->fields[7] ;  
         $this->valor_neto = $rs->fields[8] ;  
         $this->centrocost = $rs->fields[9] ;  
         $this->tipo_venta = $rs->fields[10] ;  
         $this->usuario = $rs->fields[11] ;  
         $this->fec_mov = $rs->fields[12] ;  
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado, $this->estado) ; 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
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
         $_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'on';
if (!isset($_SESSION['anularfact'])) {$_SESSION['anularfact'] = "";}
if (!isset($this->sc_temp_anularfact)) {$this->sc_temp_anularfact = (isset($_SESSION['anularfact'])) ? $_SESSION['anularfact'] : "";}
 $_SESSION['scriptcase']['grid_factura_caja']['contr_erro']='off';

$tarjeta=0;

$this->obs ='';

 
      $nm_select = "select (COALESCE(sum(cant),0) - COALESCE(sum(devolucion),0)),COALESCE(sum(devolucion),0) from factura_detalle_caja where id_factura=$this->id_t  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;

$opera=$this->ds[0][0];
$dev=$this->ds[0][1];
if($dev>0){
	if($opera==0){
		$this->obs ="FACTURA DEVUELTA COMPLETAMENTE";
	}else{
		$this->obs ="FACTURA TIENE ARTICULOS DEVUELTOS";
	}
}
?>
<script>
	$(document).ready(function(){
		$("tr .scGridFieldOdd:contains('DEVUELTA')").css("background","#FA8989");
		$("tr .scGridFieldEven:contains('DEVUELTA')").css("background","#FA8989");
		$("tr .scGridFieldOdd:contains('DEVUELTOS')").css("background","#FDFB75");
		$("tr .scGridFieldEven:contains('DEVUELTOS')").css("background","#FDFB75");
	});
</script>	
<?php


$this->Ini->link_obs_apl_or = 'grid_devolucion_venta';
$this->Ini->link_obs_apl = $this->Ini->path_link . "" . SC_dir_app_name('grid_devolucion_venta') . "/";
$this->Ini->link_obs_apl = str_replace("'", "?&?'", $this->Ini->link_obs_apl);
$this->Ini->link_obs_parms = "";
$this->Ini->link_obs_parms = str_replace("'", "?&?'", $this->Ini->link_obs_parms);
$this->Ini->link_obs_hint = "";
$this->Ini->link_obs_hint = str_replace("'", "?&?'", $this->Ini->link_obs_hint);
$this->Ini->link_obs_target = "_self";
$this->Ini->link_obs_pos = "";
$this->Ini->link_obs_alt = "440";
$this->Ini->link_obs_larg = "630";
;



$timee=date("Y-m-d");
switch ($this->tipo_venta ){

	case 1:
		if($dev==0){
			if($this->sc_temp_anularfact==1){
				if($this->estado  <= 1 and $this->fec_mov  <=$timee ){
					$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id_t  . "*scout" . "tipo*scin" . "16" . "*scout" . "formulario*scin" . 'grid_factura_caja' . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Solicitar anulación";
$this->Ini->link_anular_hint = str_replace("'", "?&?'", $this->Ini->link_anular_hint);
$this->Ini->link_anular_target = "modal";
$this->Ini->link_anular_pos = "";
$this->Ini->link_anular_alt = "440";
$this->Ini->link_anular_larg = "630";
;
					$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' border = '0' Title='Solicitar anulación'/>";
				}else{
					$imagen = "style=\"opacity:0.3\"";
					$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' $imagen border = '0' Title='Solicitar anulación'/>";
				}
			}else{
				if($this->estado  <= 1 and $this->fec_mov  == $timee ){
					$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id_t  . "*scout" . "tipo*scin" . "16" . "*scout" . "formulario*scin" . 'grid_factura_caja' . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Solicitar anulación";
$this->Ini->link_anular_hint = str_replace("'", "?&?'", $this->Ini->link_anular_hint);
$this->Ini->link_anular_target = "modal";
$this->Ini->link_anular_pos = "";
$this->Ini->link_anular_alt = "440";
$this->Ini->link_anular_larg = "630";
;
					$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' border = '0' Title='Solicitar anulación'/>";
				}else{
					$imagen = "style=\"opacity:0.3\"";
					$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' $imagen border = '0' Title='Solicitar anulación'/>";
				}


			}
		}
		break;

	case 2:

		if($dev==0){

			 
      $nm_select = "select count(*) from remisiones Where factura=$this->id_t   and cliente=$this->cliente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->factt = array();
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
                        $this->factt[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->factt = false;
          $this->factt_erro = $this->Db->ErrorMsg();
      } 
;
			$factrem = $this->factt[0][0];

			if($this->estado  <= 1 and $factrem < 1){
				$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id_t  . "*scout" . "tipo*scin" . "2" . "*scout" . "formulario*scin" . 'grid_factura_caja' . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Solicitar anulación";
$this->Ini->link_anular_hint = str_replace("'", "?&?'", $this->Ini->link_anular_hint);
$this->Ini->link_anular_target = "modal";
$this->Ini->link_anular_pos = "";
$this->Ini->link_anular_alt = "440";
$this->Ini->link_anular_larg = "630";
;
				$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' border = '0' Title='Solicitar anulación'/>";
			}else{
				$imagen = "style=\"opacity:0.3\"";
				$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' $imagen border = '0' Title='Solicitar anulación'/>";
			}
		}
		break;

}


$enlaceFac = "href=\"javascript:void(0)\" onclick=\"imprimir_ticket_factura('".$this->doc_factura ."', 1)\"";
$enlaceFacMovil = "href=\"javascript:void(0)\" onclick=\"imprimir_ticket_factura('".$this->doc_factura ."', 0)\"";
$imagenFac = "";

$this->ticket  = "<a $enlaceFac > <img src='../_lib/img/scriptcase__NM__ico__NM__receipt_printer_24.png' $imagenFac border = '0' Title='Imprimir tirilla'/></a>";
$this->ticket_movil  = "<a $enlaceFacMovil > <img src='../_lib/img/scriptcase__NM__ico__NM__receipt_printer_24.png' $imagenFac border = '0' Title='Imprimir tirilla movil'/></a>";
if (isset($this->sc_temp_anularfact)) {$_SESSION['anularfact'] = $this->sc_temp_anularfact;}
$_SESSION['scriptcase']['grid_factura_caja']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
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
   //----- fecha_fact
   function NM_export_fecha_fact()
   {
         $this->fecha_fact = html_entity_decode($this->fecha_fact, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fecha_fact = strip_tags($this->fecha_fact);
         if (!NM_is_utf8($this->fecha_fact))
         {
             $this->fecha_fact = sc_convert_encoding($this->fecha_fact, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_fact = str_replace('<', '&lt;', $this->fecha_fact);
         $this->fecha_fact = str_replace('>', '&gt;', $this->fecha_fact);
         $this->Texto_tag .= "<td>" . $this->fecha_fact . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         nmgp_Form_Num_Val($this->look_estado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_estado))
         {
             $this->look_estado = sc_convert_encoding($this->look_estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_estado = str_replace('<', '&lt;', $this->look_estado);
         $this->look_estado = str_replace('>', '&gt;', $this->look_estado);
         $this->Texto_tag .= "<td>" . $this->look_estado . "</td>\r\n";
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
   //----- fec_ven
   function NM_export_fec_ven()
   {
         $conteudo_x =  $this->fec_ven;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->fec_ven, "");
             $this->fec_ven = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", ""));
         } 
         if (!NM_is_utf8($this->fec_ven))
         {
             $this->fec_ven = sc_convert_encoding($this->fec_ven, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fec_ven = str_replace('<', '&lt;', $this->fec_ven);
         $this->fec_ven = str_replace('>', '&gt;', $this->fec_ven);
         $this->Texto_tag .= "<td>" . $this->fec_ven . "</td>\r\n";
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
   //----- anular
   function NM_export_anular()
   {
         $this->anular = html_entity_decode($this->anular, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->anular = strip_tags($this->anular);
         if (!NM_is_utf8($this->anular))
         {
             $this->anular = sc_convert_encoding($this->anular, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->anular = str_replace('<', '&lt;', $this->anular);
         $this->anular = str_replace('>', '&gt;', $this->anular);
         $this->Texto_tag .= "<td>" . $this->anular . "</td>\r\n";
   }
   //----- obs
   function NM_export_obs()
   {
         $this->obs = html_entity_decode($this->obs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->obs = strip_tags($this->obs);
         if (!NM_is_utf8($this->obs))
         {
             $this->obs = sc_convert_encoding($this->obs, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->obs = str_replace('<', '&lt;', $this->obs);
         $this->obs = str_replace('>', '&gt;', $this->obs);
         $this->Texto_tag .= "<td>" . $this->obs . "</td>\r\n";
   }
   //----- ticket
   function NM_export_ticket()
   {
         $this->ticket = html_entity_decode($this->ticket, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ticket = strip_tags($this->ticket);
         if (!NM_is_utf8($this->ticket))
         {
             $this->ticket = sc_convert_encoding($this->ticket, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ticket = str_replace('<', '&lt;', $this->ticket);
         $this->ticket = str_replace('>', '&gt;', $this->ticket);
         $this->Texto_tag .= "<td>" . $this->ticket . "</td>\r\n";
   }
   //----- ticket_movil
   function NM_export_ticket_movil()
   {
         $this->ticket_movil = html_entity_decode($this->ticket_movil, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ticket_movil = strip_tags($this->ticket_movil);
         if (!NM_is_utf8($this->ticket_movil))
         {
             $this->ticket_movil = sc_convert_encoding($this->ticket_movil, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ticket_movil = str_replace('<', '&lt;', $this->ticket_movil);
         $this->ticket_movil = str_replace('>', '&gt;', $this->ticket_movil);
         $this->Texto_tag .= "<td>" . $this->ticket_movil . "</td>\r\n";
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['nolabel'])
       {
           foreach ($this->arr_export['label'] as $col => $dados)
           {
               $this->arr_export['lines'][$row][$col] = $dados;
           }
       }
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_caja'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>LISTADO DE FACTURAS :: RTF</TITLE>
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
   <td class="scExportTitle" style="height: 25px">RTF</td>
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
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_factura_caja_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_factura_caja"> 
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

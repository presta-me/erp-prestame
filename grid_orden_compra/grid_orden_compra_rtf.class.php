<?php

class grid_orden_compra_rtf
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
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_grid_orden_compra($cadapar[1]);
                   nm_protect_num_grid_orden_compra($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_orden_compra']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($total_chkedt)) 
      {
          $_SESSION['total_chkedt'] = $total_chkedt;
          nm_limpa_str_grid_orden_compra($_SESSION["total_chkedt"]);
      }
      if (isset($t)) 
      {
          $_SESSION['t'] = $t;
          nm_limpa_str_grid_orden_compra($_SESSION["t"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_orden_compra_total.class.php"); 
      $this->Tot      = new grid_orden_compra_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['tot_geral'][1];
          $this->sum_total = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['tot_geral'][2];
          $this->sum_total_recibido = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['tot_geral'][3];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_orden_compra']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_orden_compra";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_orden_compra.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_orden_compra']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_orden_compra']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_orden_compra']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->proveedorid = $Busca_temp['proveedorid']; 
          $tmp_pos = strpos($this->proveedorid, "##@@");
          if ($tmp_pos !== false && !is_array($this->proveedorid))
          {
              $this->proveedorid = substr($this->proveedorid, 0, $tmp_pos);
          }
          $this->destino = $Busca_temp['destino']; 
          $tmp_pos = strpos($this->destino, "##@@");
          if ($tmp_pos !== false && !is_array($this->destino))
          {
              $this->destino = substr($this->destino, 0, $tmp_pos);
          }
          $this->estado = $Busca_temp['estado']; 
          $tmp_pos = strpos($this->estado, "##@@");
          if ($tmp_pos !== false && !is_array($this->estado))
          {
              $this->estado = substr($this->estado, 0, $tmp_pos);
          }
          $this->pedido = $Busca_temp['pedido']; 
          $tmp_pos = strpos($this->pedido, "##@@");
          if ($tmp_pos !== false && !is_array($this->pedido))
          {
              $this->pedido = substr($this->pedido, 0, $tmp_pos);
          }
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->fechaenviop = $Busca_temp['fechaenviop']; 
          $tmp_pos = strpos($this->fechaenviop, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechaenviop))
          {
              $this->fechaenviop = substr($this->fechaenviop, 0, $tmp_pos);
          }
          $this->fechaenviop_2 = $Busca_temp['fechaenviop_input_2']; 
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'on';
if (!isset($_SESSION['t'])) {$_SESSION['t'] = "";}
if (!isset($this->sc_temp_t)) {$this->sc_temp_t = (isset($_SESSION['t'])) ? $_SESSION['t'] : "";}
if (!isset($_SESSION['total_chkedt'])) {$_SESSION['total_chkedt'] = "";}
if (!isset($this->sc_temp_total_chkedt)) {$this->sc_temp_total_chkedt = (isset($_SESSION['total_chkedt'])) ? $_SESSION['total_chkedt'] : "";}
 $this->sc_temp_t = 0;
$this->sc_temp_total_chkedt = array();
if (isset($this->sc_temp_total_chkedt)) {$_SESSION['total_chkedt'] = $this->sc_temp_total_chkedt;}
if (isset($this->sc_temp_t)) {$_SESSION['t'] = $this->sc_temp_t;}
$_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['pedido'])) ? $this->New_label['pedido'] : "Pedido"; 
          if ($Cada_col == "pedido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estado'])) ? $this->New_label['estado'] : "Estado"; 
          if ($Cada_col == "estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['destino'])) ? $this->New_label['destino'] : "Destino MCIA."; 
          if ($Cada_col == "destino" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro"; 
          if ($Cada_col == "subcentro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha Emisión"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_limite'])) ? $this->New_label['fecha_limite'] : "Fecha Limite"; 
          if ($Cada_col == "fecha_limite" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['proveedorid'])) ? $this->New_label['proveedorid'] : "Proveedor"; 
          if ($Cada_col == "proveedorid" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechaenviop'])) ? $this->New_label['fechaenviop'] : "Envio Proveedor"; 
          if ($Cada_col == "fechaenviop" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechaenbodega'])) ? $this->New_label['fechaenbodega'] : "En Bodega"; 
          if ($Cada_col == "fechaenbodega" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechacausa'])) ? $this->New_label['fechacausa'] : "Con Causación"; 
          if ($Cada_col == "fechacausa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Realizó"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total'])) ? $this->New_label['total'] : "Total"; 
          if ($Cada_col == "total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total_recibido'])) ? $this->New_label['total_recibido'] : "Total Recibido"; 
          if ($Cada_col == "total_recibido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['previo'])) ? $this->New_label['previo'] : "Vista previa"; 
          if ($Cada_col == "previo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['items'])) ? $this->New_label['items'] : "Items"; 
          if ($Cada_col == "items" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario_nocausa'])) ? $this->New_label['usuario_nocausa'] : "NO Causación"; 
          if ($Cada_col == "usuario_nocausa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_nocausa'])) ? $this->New_label['fecha_nocausa'] : "Fecha NO Causación"; 
          if ($Cada_col == "fecha_nocausa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ccostos'])) ? $this->New_label['ccostos'] : "Centro de Costos"; 
          if ($Cada_col == "ccostos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20), proveedorid, str_replace (convert(char(10),fechaenviop,102), '.', '-') + ' ' + convert(char(8),fechaenviop,20), str_replace (convert(char(10),fechaenbodega,102), '.', '-') + ' ' + convert(char(8),fechaenbodega,20), str_replace (convert(char(10),fechacausa,102), '.', '-') + ' ' + convert(char(8),fechacausa,20), usuario, total, total_recibido, usuario_nocausa, str_replace (convert(char(10),fecha_nocausa,102), '.', '-') + ' ' + convert(char(8),fecha_nocausa,20), id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, fecha, fecha_limite, proveedorid, fechaenviop, fechaenbodega, fechacausa, usuario, total, total_recibido, usuario_nocausa, fecha_nocausa, id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, convert(char(23),fecha,121), convert(char(23),fecha_limite,121), proveedorid, convert(char(23),fechaenviop,121), convert(char(23),fechaenbodega,121), convert(char(23),fechacausa,121), usuario, total, total_recibido, usuario_nocausa, convert(char(23),fecha_nocausa,121), id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, fecha, fecha_limite, proveedorid, fechaenviop, fechaenbodega, fechacausa, usuario, total, total_recibido, usuario_nocausa, fecha_nocausa, id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, EXTEND(fecha, YEAR TO DAY), EXTEND(fecha_limite, YEAR TO DAY), proveedorid, EXTEND(fechaenviop, YEAR TO FRACTION), EXTEND(fechaenbodega, YEAR TO FRACTION), EXTEND(fechacausa, YEAR TO FRACTION), usuario, total, total_recibido, usuario_nocausa, EXTEND(fecha_nocausa, YEAR TO FRACTION), id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT pedido, estado, destino, subcentro, fecha, fecha_limite, proveedorid, fechaenviop, fechaenbodega, fechacausa, usuario, total, total_recibido, usuario_nocausa, fecha_nocausa, id, ccostos from (SELECT      id,     ccostos,     estado,     tipo,     pedido,     fecha,     fecha_limite,     proveedorid,     fechaenviop,     fechaenbodega,     fechacausa,     usuario,     destino,     total,     ofsolicita,      (select sum(l.total) from _tmp_orden_compra as l where l.pedido=id) as  total_recibido, usuario_nocausa, fecha_nocausa, subcentro FROM      orden_compra where  traslados=0 ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['order_grid'];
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
         $this->pedido = $rs->fields[0] ;  
         $this->estado = $rs->fields[1] ;  
         $this->estado = (string)$this->estado;
         $this->destino = $rs->fields[2] ;  
         $this->destino = (string)$this->destino;
         $this->subcentro = $rs->fields[3] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fecha = $rs->fields[4] ;  
         $this->fecha_limite = $rs->fields[5] ;  
         $this->proveedorid = $rs->fields[6] ;  
         $this->proveedorid = (string)$this->proveedorid;
         $this->fechaenviop = $rs->fields[7] ;  
         $this->fechaenbodega = $rs->fields[8] ;  
         $this->fechacausa = $rs->fields[9] ;  
         $this->usuario = $rs->fields[10] ;  
         $this->total = $rs->fields[11] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;
         $this->total_recibido = $rs->fields[12] ;  
         $this->total_recibido =  str_replace(",", ".", $this->total_recibido);
         $this->total_recibido = (strpos(strtolower($this->total_recibido), "e")) ? (float)$this->total_recibido : $this->total_recibido; 
         $this->total_recibido = (string)$this->total_recibido;
         $this->usuario_nocausa = $rs->fields[13] ;  
         $this->fecha_nocausa = $rs->fields[14] ;  
         $this->id = $rs->fields[15] ;  
         $this->id = (string)$this->id;
         $this->ccostos = $rs->fields[16] ;  
         $this->ccostos = (string)$this->ccostos;
   $_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->pedido = $rs->fields[0] ;  
         $this->estado = $rs->fields[1] ;  
         $this->estado = (string)$this->estado;
         $this->destino = $rs->fields[2] ;  
         $this->destino = (string)$this->destino;
         $this->subcentro = $rs->fields[3] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fecha = $rs->fields[4] ;  
         $this->fecha_limite = $rs->fields[5] ;  
         $this->proveedorid = $rs->fields[6] ;  
         $this->proveedorid = (string)$this->proveedorid;
         $this->fechaenviop = $rs->fields[7] ;  
         $this->fechaenbodega = $rs->fields[8] ;  
         $this->fechacausa = $rs->fields[9] ;  
         $this->usuario = $rs->fields[10] ;  
         $this->total = $rs->fields[11] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;
         $this->total_recibido = $rs->fields[12] ;  
         $this->total_recibido =  str_replace(",", ".", $this->total_recibido);
         $this->total_recibido = (strpos(strtolower($this->total_recibido), "e")) ? (float)$this->total_recibido : $this->total_recibido; 
         $this->total_recibido = (string)$this->total_recibido;
         $this->usuario_nocausa = $rs->fields[13] ;  
         $this->fecha_nocausa = $rs->fields[14] ;  
         $this->id = $rs->fields[15] ;  
         $this->id = (string)$this->id;
         $this->ccostos = $rs->fields[16] ;  
         $this->ccostos = (string)$this->ccostos;
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado, $this->estado) ; 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
         //----- lookup - destino
         $this->look_destino = $this->destino; 
         $this->Lookup->lookup_destino($this->look_destino, $this->destino) ; 
         $this->look_destino = ($this->look_destino == "&nbsp;") ? "" : $this->look_destino; 
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         //----- lookup - proveedorid
         $this->look_proveedorid = $this->proveedorid; 
         $this->Lookup->lookup_proveedorid($this->look_proveedorid, $this->proveedorid) ; 
         $this->look_proveedorid = ($this->look_proveedorid == "&nbsp;") ? "" : $this->look_proveedorid; 
         //----- lookup - ccostos
         $this->look_ccostos = $this->ccostos; 
         $this->Lookup->lookup_ccostos($this->look_ccostos, $this->ccostos) ; 
         $this->look_ccostos = ($this->look_ccostos == "&nbsp;") ? "" : $this->look_ccostos; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_orden_compra']['contr_erro']='off';



?>
<script>
$(document).ready(function(){
	$("tr .scGridFieldOdd:contains('ABIERTA')").css("background","#4EFF45");
	$("tr .scGridFieldEven:contains('ABIERTA')").css("background","#4EFF45");
});

</script>	
<?php

$_SESSION['scriptcase']['grid_orden_compra']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- pedido
   function NM_export_pedido()
   {
         $this->pedido = html_entity_decode($this->pedido, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pedido = strip_tags($this->pedido);
         $this->pedido = NM_charset_to_utf8($this->pedido);
         $this->pedido = str_replace('<', '&lt;', $this->pedido);
         $this->pedido = str_replace('>', '&gt;', $this->pedido);
         $this->Texto_tag .= "<td>" . $this->pedido . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         nmgp_Form_Num_Val($this->look_estado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_estado = NM_charset_to_utf8($this->look_estado);
         $this->look_estado = str_replace('<', '&lt;', $this->look_estado);
         $this->look_estado = str_replace('>', '&gt;', $this->look_estado);
         $this->Texto_tag .= "<td>" . $this->look_estado . "</td>\r\n";
   }
   //----- destino
   function NM_export_destino()
   {
         nmgp_Form_Num_Val($this->look_destino, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_destino = NM_charset_to_utf8($this->look_destino);
         $this->look_destino = str_replace('<', '&lt;', $this->look_destino);
         $this->look_destino = str_replace('>', '&gt;', $this->look_destino);
         $this->Texto_tag .= "<td>" . $this->look_destino . "</td>\r\n";
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         nmgp_Form_Num_Val($this->look_subcentro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_subcentro = NM_charset_to_utf8($this->look_subcentro);
         $this->look_subcentro = str_replace('<', '&lt;', $this->look_subcentro);
         $this->look_subcentro = str_replace('>', '&gt;', $this->look_subcentro);
         $this->Texto_tag .= "<td>" . $this->look_subcentro . "</td>\r\n";
   }
   //----- fecha
   function NM_export_fecha()
   {
             $conteudo_x =  $this->fecha;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD  ");
                 $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha = NM_charset_to_utf8($this->fecha);
         $this->fecha = str_replace('<', '&lt;', $this->fecha);
         $this->fecha = str_replace('>', '&gt;', $this->fecha);
         $this->Texto_tag .= "<td>" . $this->fecha . "</td>\r\n";
   }
   //----- fecha_limite
   function NM_export_fecha_limite()
   {
             $conteudo_x =  $this->fecha_limite;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_limite, "YYYY-MM-DD  ");
                 $this->fecha_limite = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_limite = NM_charset_to_utf8($this->fecha_limite);
         $this->fecha_limite = str_replace('<', '&lt;', $this->fecha_limite);
         $this->fecha_limite = str_replace('>', '&gt;', $this->fecha_limite);
         $this->Texto_tag .= "<td>" . $this->fecha_limite . "</td>\r\n";
   }
   //----- proveedorid
   function NM_export_proveedorid()
   {
         nmgp_Form_Num_Val($this->look_proveedorid, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_proveedorid = NM_charset_to_utf8($this->look_proveedorid);
         $this->look_proveedorid = str_replace('<', '&lt;', $this->look_proveedorid);
         $this->look_proveedorid = str_replace('>', '&gt;', $this->look_proveedorid);
         $this->Texto_tag .= "<td>" . $this->look_proveedorid . "</td>\r\n";
   }
   //----- fechaenviop
   function NM_export_fechaenviop()
   {
             if (substr($this->fechaenviop, 10, 1) == "-") 
             { 
                 $this->fechaenviop = substr($this->fechaenviop, 0, 10) . " " . substr($this->fechaenviop, 11);
             } 
             if (substr($this->fechaenviop, 13, 1) == ".") 
             { 
                $this->fechaenviop = substr($this->fechaenviop, 0, 13) . ":" . substr($this->fechaenviop, 14, 2) . ":" . substr($this->fechaenviop, 17);
             } 
             $conteudo_x =  $this->fechaenviop;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechaenviop, "YYYY-MM-DD HH:II:SS  ");
                 $this->fechaenviop = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         $this->fechaenviop = NM_charset_to_utf8($this->fechaenviop);
         $this->fechaenviop = str_replace('<', '&lt;', $this->fechaenviop);
         $this->fechaenviop = str_replace('>', '&gt;', $this->fechaenviop);
         $this->Texto_tag .= "<td>" . $this->fechaenviop . "</td>\r\n";
   }
   //----- fechaenbodega
   function NM_export_fechaenbodega()
   {
             if (substr($this->fechaenbodega, 10, 1) == "-") 
             { 
                 $this->fechaenbodega = substr($this->fechaenbodega, 0, 10) . " " . substr($this->fechaenbodega, 11);
             } 
             if (substr($this->fechaenbodega, 13, 1) == ".") 
             { 
                $this->fechaenbodega = substr($this->fechaenbodega, 0, 13) . ":" . substr($this->fechaenbodega, 14, 2) . ":" . substr($this->fechaenbodega, 17);
             } 
             $conteudo_x =  $this->fechaenbodega;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechaenbodega, "YYYY-MM-DD HH:II:SS  ");
                 $this->fechaenbodega = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         $this->fechaenbodega = NM_charset_to_utf8($this->fechaenbodega);
         $this->fechaenbodega = str_replace('<', '&lt;', $this->fechaenbodega);
         $this->fechaenbodega = str_replace('>', '&gt;', $this->fechaenbodega);
         $this->Texto_tag .= "<td>" . $this->fechaenbodega . "</td>\r\n";
   }
   //----- fechacausa
   function NM_export_fechacausa()
   {
             if (substr($this->fechacausa, 10, 1) == "-") 
             { 
                 $this->fechacausa = substr($this->fechacausa, 0, 10) . " " . substr($this->fechacausa, 11);
             } 
             if (substr($this->fechacausa, 13, 1) == ".") 
             { 
                $this->fechacausa = substr($this->fechacausa, 0, 13) . ":" . substr($this->fechacausa, 14, 2) . ":" . substr($this->fechacausa, 17);
             } 
             $conteudo_x =  $this->fechacausa;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechacausa, "YYYY-MM-DD HH:II:SS  ");
                 $this->fechacausa = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         $this->fechacausa = NM_charset_to_utf8($this->fechacausa);
         $this->fechacausa = str_replace('<', '&lt;', $this->fechacausa);
         $this->fechacausa = str_replace('>', '&gt;', $this->fechacausa);
         $this->Texto_tag .= "<td>" . $this->fechacausa . "</td>\r\n";
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         $this->usuario = NM_charset_to_utf8($this->usuario);
         $this->usuario = str_replace('<', '&lt;', $this->usuario);
         $this->usuario = str_replace('>', '&gt;', $this->usuario);
         $this->Texto_tag .= "<td>" . $this->usuario . "</td>\r\n";
   }
   //----- total
   function NM_export_total()
   {
             nmgp_Form_Num_Val($this->total, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->total = NM_charset_to_utf8($this->total);
         $this->total = str_replace('<', '&lt;', $this->total);
         $this->total = str_replace('>', '&gt;', $this->total);
         $this->Texto_tag .= "<td>" . $this->total . "</td>\r\n";
   }
   //----- total_recibido
   function NM_export_total_recibido()
   {
             nmgp_Form_Num_Val($this->total_recibido, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->total_recibido = NM_charset_to_utf8($this->total_recibido);
         $this->total_recibido = str_replace('<', '&lt;', $this->total_recibido);
         $this->total_recibido = str_replace('>', '&gt;', $this->total_recibido);
         $this->Texto_tag .= "<td>" . $this->total_recibido . "</td>\r\n";
   }
   //----- previo
   function NM_export_previo()
   {
         $this->previo = NM_charset_to_utf8($this->previo);
         $this->previo = str_replace('<', '&lt;', $this->previo);
         $this->previo = str_replace('>', '&gt;', $this->previo);
         $this->Texto_tag .= "<td>" . $this->previo . "</td>\r\n";
   }
   //----- items
   function NM_export_items()
   {
         $this->items = NM_charset_to_utf8($this->items);
         $this->items = str_replace('<', '&lt;', $this->items);
         $this->items = str_replace('>', '&gt;', $this->items);
         $this->Texto_tag .= "<td>" . $this->items . "</td>\r\n";
   }
   //----- usuario_nocausa
   function NM_export_usuario_nocausa()
   {
         $this->usuario_nocausa = html_entity_decode($this->usuario_nocausa, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario_nocausa = strip_tags($this->usuario_nocausa);
         $this->usuario_nocausa = NM_charset_to_utf8($this->usuario_nocausa);
         $this->usuario_nocausa = str_replace('<', '&lt;', $this->usuario_nocausa);
         $this->usuario_nocausa = str_replace('>', '&gt;', $this->usuario_nocausa);
         $this->Texto_tag .= "<td>" . $this->usuario_nocausa . "</td>\r\n";
   }
   //----- fecha_nocausa
   function NM_export_fecha_nocausa()
   {
             if (substr($this->fecha_nocausa, 10, 1) == "-") 
             { 
                 $this->fecha_nocausa = substr($this->fecha_nocausa, 0, 10) . " " . substr($this->fecha_nocausa, 11);
             } 
             if (substr($this->fecha_nocausa, 13, 1) == ".") 
             { 
                $this->fecha_nocausa = substr($this->fecha_nocausa, 0, 13) . ":" . substr($this->fecha_nocausa, 14, 2) . ":" . substr($this->fecha_nocausa, 17);
             } 
             $conteudo_x =  $this->fecha_nocausa;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_nocausa, "YYYY-MM-DD HH:II:SS  ");
                 $this->fecha_nocausa = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         $this->fecha_nocausa = NM_charset_to_utf8($this->fecha_nocausa);
         $this->fecha_nocausa = str_replace('<', '&lt;', $this->fecha_nocausa);
         $this->fecha_nocausa = str_replace('>', '&gt;', $this->fecha_nocausa);
         $this->Texto_tag .= "<td>" . $this->fecha_nocausa . "</td>\r\n";
   }
   //----- id
   function NM_export_id()
   {
             nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->id = NM_charset_to_utf8($this->id);
         $this->id = str_replace('<', '&lt;', $this->id);
         $this->id = str_replace('>', '&gt;', $this->id);
         $this->Texto_tag .= "<td>" . $this->id . "</td>\r\n";
   }
   //----- ccostos
   function NM_export_ccostos()
   {
         nmgp_Form_Num_Val($this->look_ccostos, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_ccostos = NM_charset_to_utf8($this->look_ccostos);
         $this->look_ccostos = str_replace('<', '&lt;', $this->look_ccostos);
         $this->look_ccostos = str_replace('>', '&gt;', $this->look_ccostos);
         $this->Texto_tag .= "<td>" . $this->look_ccostos . "</td>\r\n";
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_orden_compra'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>ORDENES DE COMPRA :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_orden_compra_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_orden_compra"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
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
}

?>

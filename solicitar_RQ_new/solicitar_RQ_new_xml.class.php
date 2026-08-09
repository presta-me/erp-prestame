<?php

class solicitar_RQ_new_xml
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['opcao'] = "";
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
                   nm_limpa_str_solicitar_RQ_new($cadapar[1]);
                   nm_protect_num_solicitar_RQ_new($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['solicitar_RQ_new']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($sede_centro_costos)) 
      {
          $_SESSION['sede_centro_costos'] = $sede_centro_costos;
          nm_limpa_str_solicitar_RQ_new($_SESSION["sede_centro_costos"]);
      }
      if (isset($linea_neg)) 
      {
          $_SESSION['linea_neg'] = $linea_neg;
          nm_limpa_str_solicitar_RQ_new($_SESSION["linea_neg"]);
      }
      if (isset($par_tipo_art)) 
      {
          $_SESSION['par_tipo_art'] = $par_tipo_art;
          nm_limpa_str_solicitar_RQ_new($_SESSION["par_tipo_art"]);
      }
      if (isset($tipo_restaurante)) 
      {
          $_SESSION['tipo_restaurante'] = $tipo_restaurante;
          nm_limpa_str_solicitar_RQ_new($_SESSION["tipo_restaurante"]);
      }
      if (isset($foot)) 
      {
          $_SESSION['foot'] = $foot;
          nm_limpa_str_solicitar_RQ_new($_SESSION["foot"]);
      }
      if (isset($entradalinea)) 
      {
          $_SESSION['entradalinea'] = $entradalinea;
          nm_limpa_str_solicitar_RQ_new($_SESSION["entradalinea"]);
      }
      if (isset($head)) 
      {
          $_SESSION['head'] = $head;
          nm_limpa_str_solicitar_RQ_new($_SESSION["head"]);
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_solicitar_RQ_new($_SESSION["sqlcc"]);
      }
      if (isset($entrada_select)) 
      {
          $_SESSION['entrada_select'] = $entrada_select;
          nm_limpa_str_solicitar_RQ_new($_SESSION["entrada_select"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_centrocostos"]);
      }
      if (isset($modulo)) 
      {
          $_SESSION['modulo'] = $modulo;
          nm_limpa_str_solicitar_RQ_new($_SESSION["modulo"]);
      }
      if (isset($total_chked)) 
      {
          $_SESSION['total_chked'] = $total_chked;
          nm_limpa_str_solicitar_RQ_new($_SESSION["total_chked"]);
      }
      if (isset($filtros)) 
      {
          $_SESSION['filtros'] = $filtros;
          nm_limpa_str_solicitar_RQ_new($_SESSION["filtros"]);
      }
      if (isset($i)) 
      {
          $_SESSION['i'] = $i;
          nm_limpa_str_solicitar_RQ_new($_SESSION["i"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_empresa"]);
      }
      if (isset($total_nuevo)) 
      {
          $_SESSION['total_nuevo'] = $total_nuevo;
          nm_limpa_str_solicitar_RQ_new($_SESSION["total_nuevo"]);
      }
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
      $this->Tem_xml_res  = true;
      if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
      { 
          $this->Tem_xml_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false) ? true : false;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "solicitar_RQ_new/solicitar_RQ_new_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_label'];
          $this->New_Format    = true;
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "solicitar_RQ_new_total.class.php"); 
      $this->Tot      = new solicitar_RQ_new_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['tot_geral'][1];
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['solicitar_RQ_new']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_return']);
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
      $this->Arq_zip      = $this->Arquivo . "_solicitar_RQ_new.zip";
      $this->Arquivo     .= "_solicitar_RQ_new";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "solicitar_RQ_new.xml";
      $this->Tit_zip      = "solicitar_RQ_new.zip";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idarticulo = $Busca_temp['idarticulo']; 
          $tmp_pos = strpos($this->idarticulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idarticulo))
          {
              $this->idarticulo = substr($this->idarticulo, 0, $tmp_pos);
          }
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
          $this->grupo = $Busca_temp['grupo']; 
          $tmp_pos = strpos($this->grupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->grupo))
          {
              $this->grupo = substr($this->grupo, 0, $tmp_pos);
          }
          $this->subgrupo = $Busca_temp['subgrupo']; 
          $tmp_pos = strpos($this->subgrupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->subgrupo))
          {
              $this->subgrupo = substr($this->subgrupo, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['filtros'])) {$_SESSION['filtros'] = "";}
if (!isset($this->sc_temp_filtros)) {$this->sc_temp_filtros = (isset($_SESSION['filtros'])) ? $_SESSION['filtros'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['modulo'])) {$_SESSION['modulo'] = "";}
if (!isset($this->sc_temp_modulo)) {$this->sc_temp_modulo = (isset($_SESSION['modulo'])) ? $_SESSION['modulo'] : "";}
  $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';

if($this->sc_temp_modulo==2){
	$this->NM_cmp_hidden["costo_p"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["costo_p"] = "off"; }
	$this->NM_cmp_hidden["mes1"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["mes1"] = "off"; }
	$this->NM_cmp_hidden["mes2"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["mes2"] = "off"; }
	
}	
	
	



$this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();


$temp=$this->sc_where_filtro ;
if(!empty ($temp))
	$this->sc_temp_filtros=" and $temp";
else
	$this->sc_temp_filtros=" ";
if (isset($this->sc_temp_modulo)) {$_SESSION['modulo'] = $this->sc_temp_modulo;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_filtros)) {$_SESSION['filtros'] = $this->sc_temp_filtros;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'] .= ".xml";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['order_grid'];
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
         $this->ref = $rs->fields[0] ;  
         $this->nombre = $rs->fields[1] ;  
         $this->marca = $rs->fields[2] ;  
         $this->marca = (string)$this->marca;
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->und = $rs->fields[5] ;  
         $this->und = (string)$this->und;
         $this->costo_p = $rs->fields[6] ;  
         $this->costo_p = (strpos(strtolower($this->costo_p), "e")) ? (float)$this->costo_p : $this->costo_p; 
         $this->costo_p = (string)$this->costo_p;
         $this->cantidad = $rs->fields[7] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->cant = $rs->fields[8] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->pendiente = $rs->fields[9] ;  
         $this->pendiente = (strpos(strtolower($this->pendiente), "e")) ? (float)$this->pendiente : $this->pendiente; 
         $this->pendiente = (string)$this->pendiente;
         $this->fec_ultma = $rs->fields[10] ;  
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
   $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<solicitar_RQ_new>\r\n";
         }
         else
         {
             $this->xml_registro = "<solicitar_RQ_new";
         }
         $this->ref = $rs->fields[0] ;  
         $this->nombre = $rs->fields[1] ;  
         $this->marca = $rs->fields[2] ;  
         $this->marca = (string)$this->marca;
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->und = $rs->fields[5] ;  
         $this->und = (string)$this->und;
         $this->costo_p = $rs->fields[6] ;  
         $this->costo_p = (strpos(strtolower($this->costo_p), "e")) ? (float)$this->costo_p : $this->costo_p; 
         $this->costo_p = (string)$this->costo_p;
         $this->cantidad = $rs->fields[7] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->cant = $rs->fields[8] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->pendiente = $rs->fields[9] ;  
         $this->pendiente = (strpos(strtolower($this->pendiente), "e")) ? (float)$this->pendiente : $this->pendiente; 
         $this->pendiente = (string)$this->pendiente;
         $this->fec_ultma = $rs->fields[10] ;  
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - und
         $this->look_und = $this->und; 
         $this->Lookup->lookup_und($this->look_und, $this->und) ; 
         $this->look_und = ($this->look_und == "&nbsp;") ? "" : $this->look_und; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';
$this->stock =0;


 
      $nm_select = "
	SELECT 
		IF(ROUND((SELECT ((COALESCE(SUM(acvt.cantidad),0) / (select meses_sugerido from empresa_matriz)) * 
		(select factor_seguridad from empresa_matriz)) AS sug 
	FROM 
		articulo_cantidades_vendidas_tmp acvt
	WHERE 
		acvt.articulo_id = $this->idarticulo   AND acvt.centro_costo= $this->sc_temp_sede_centro_costos and acvt.fecha >= (CURDATE() - INTERVAL (select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - $this->cant   - $this->pendiente  ) <=0 , 0 , ROUND((SELECT ((COALESCE(SUM(acvt2.cantidad),0) / (select meses_sugerido from empresa_matriz)) * (select factor_seguridad from empresa_matriz)) FROM articulo_cantidades_vendidas_tmp acvt2 WHERE acvt2.articulo_id =$this->idarticulo   AND acvt2.centro_costo=$this->sc_temp_sede_centro_costos AND acvt2.fecha >= (CURDATE() - INTERVAL (select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - $this->cant   - $this->pendiente  ))
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->idarticulo !== "" && $this->cant !== "" && $this->pendiente !== "" && $this->idarticulo !== "" && $this->cant !== "" && $this->pendiente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->new_sug  = $this->dss[0][0] ? $this->dss[0][0] : 0;


 
      $nm_select = "SELECT b.min,b.max FROM articulo_stock as b  WHERE b.id_art =$this->idarticulo   and b.id_sede= $this->sc_temp_sede_centro_costos "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->idarticulo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$stockmin=$this->dss[0][0];
$stockmax=$this->dss[0][1];

if($this->cant  < $stockmin and $stockmin > 0){
	$this->stock =$this->cant -$stockmin;
}

if($this->cant  > $stockmax and $stockmax > 0){
	$this->stock =$this->cant -$stockmax;
}




$this->mes1 =$this->mes_anterior($this->idarticulo ); 
$this->mes2 =$this->mes_actual($this->idarticulo );
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</solicitar_RQ_new>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "solicitar_RQ_new_res_xml.class.php");
              $this->Res = new solicitar_RQ_new_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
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
              $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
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
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_file']['xml'];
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
                  $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_file']['xml']);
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
                  $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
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
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_file']['view'];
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
                      $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
                      if ($fp)
                      {
                          @fwrite($fp, $str_zip . "\r\n\r\n");
                          @fclose($fp);
                      }
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- ref
   function NM_export_ref()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ref))
         {
             $this->ref = sc_convert_encoding($this->ref, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['ref'])) ? $this->New_label['ref'] : "Ref"; 
         }
         else
         {
             $SC_Label = "ref"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ref) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ref) . "\"";
         }
   }
   //----- nombre
   function NM_export_nombre()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nombre))
         {
             $this->nombre = sc_convert_encoding($this->nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
         }
         else
         {
             $SC_Label = "nombre"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nombre) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nombre) . "\"";
         }
   }
   //----- marca
   function NM_export_marca()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_marca))
         {
             $this->look_marca = sc_convert_encoding($this->look_marca, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
         }
         else
         {
             $SC_Label = "marca"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_marca) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_marca) . "\"";
         }
   }
   //----- grupo
   function NM_export_grupo()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_grupo))
         {
             $this->look_grupo = sc_convert_encoding($this->look_grupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo"; 
         }
         else
         {
             $SC_Label = "grupo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_grupo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_grupo) . "\"";
         }
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_subgrupo))
         {
             $this->look_subgrupo = sc_convert_encoding($this->look_subgrupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subgrupo"; 
         }
         else
         {
             $SC_Label = "subgrupo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_subgrupo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_subgrupo) . "\"";
         }
   }
   //----- und
   function NM_export_und()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_und))
         {
             $this->look_und = sc_convert_encoding($this->look_und, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['und'])) ? $this->New_label['und'] : "Und."; 
         }
         else
         {
             $SC_Label = "und"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_und) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_und) . "\"";
         }
   }
   //----- costo_p
   function NM_export_costo_p()
   {
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['costo_p'])) ? $this->New_label['costo_p'] : "Costo"; 
         }
         else
         {
             $SC_Label = "costo_p"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->costo_p) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->costo_p) . "\"";
         }
   }
   //----- mes1
   function NM_export_mes1()
   {
             nmgp_Form_Num_Val($this->mes1, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mes1'])) ? $this->New_label['mes1'] : "Vta. mes anterior"; 
         }
         else
         {
             $SC_Label = "mes1"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mes1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mes1) . "\"";
         }
   }
   //----- mes2
   function NM_export_mes2()
   {
             nmgp_Form_Num_Val($this->mes2, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mes2'])) ? $this->New_label['mes2'] : "Vta. mes actual"; 
         }
         else
         {
             $SC_Label = "mes2"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mes2) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mes2) . "\"";
         }
   }
   //----- cantidad
   function NM_export_cantidad()
   {
             nmgp_Form_Num_Val($this->cantidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cantidad'])) ? $this->New_label['cantidad'] : "Cant."; 
         }
         else
         {
             $SC_Label = "cantidad"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cantidad) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cantidad) . "\"";
         }
   }
   //----- cant
   function NM_export_cant()
   {
             nmgp_Form_Num_Val($this->cant, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "Cant. Bodega"; 
         }
         else
         {
             $SC_Label = "cant"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cant) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cant) . "\"";
         }
   }
   //----- pendiente
   function NM_export_pendiente()
   {
             nmgp_Form_Num_Val($this->pendiente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['pendiente'])) ? $this->New_label['pendiente'] : "Cant. Pendiente"; 
         }
         else
         {
             $SC_Label = "pendiente"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->pendiente) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->pendiente) . "\"";
         }
   }
   //----- fec_ultma
   function NM_export_fec_ultma()
   {
             $conteudo_x =  $this->fec_ultma;
             nm_conv_limpa_dado($conteudo_x, "");
             if (is_numeric($conteudo_x) && $conteudo_x > 0) 
             { 
                 $this->nm_data->SetaData($this->fec_ultma, "");
                 $this->fec_ultma = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fec_ultma))
         {
             $this->fec_ultma = sc_convert_encoding($this->fec_ultma, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec_ultma'])) ? $this->New_label['fec_ultma'] : "Ultima compra"; 
         }
         else
         {
             $SC_Label = "fec_ultma"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec_ultma) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec_ultma) . "\"";
         }
   }
   //----- new_sug
   function NM_export_new_sug()
   {
             nmgp_Form_Num_Val($this->new_sug, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['new_sug'])) ? $this->New_label['new_sug'] : "Sugerido"; 
         }
         else
         {
             $SC_Label = "new_sug"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->new_sug) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->new_sug) . "\"";
         }
   }
   //----- stock
   function NM_export_stock()
   {
             nmgp_Form_Num_Val($this->stock, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['stock'])) ? $this->New_label['stock'] : "Stock"; 
         }
         else
         {
             $SC_Label = "stock"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->stock) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->stock) . "\"";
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
      $str_temp = "abcdefghijklmnopqrstuvwxyz0123456789";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Selección de articulos :: XML</TITLE>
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
<form name="Fdown" method="get" action="solicitar_RQ_new_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="solicitar_RQ_new"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xml_return']); ?>"> 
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
function actualizar($codigo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
  
 
      $nm_select = "select SUM(cantidad*costopromedio) FROM 
articulo_req WHERE idrequi = $codigo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;



if(!empty($this->dataset[0][0]))
{
 $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';	
 $total = round($this->dataset[0][0]);
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total  WHERE id = $codigo"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
	
	
} else {

 $total = 0;
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total WHERE id = $codigo"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 	
		
 
}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function calcular_sugerido($id_articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';


 
      $nm_select = "SELECT 
if(round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo)-   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')) <0 , 0 , round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo) -   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')))	as sug


FROM 
    articulo
where 
    idarticulo=$id_articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
;
	
if(empty($this->dss ) or $this->dss[0][0]==NULL){
	$sugiere=0;		
}else{
	$sugiere=$this->dss[0][0];
}	




$mesanterior=$this->mes_anterior($id_articulo);

$mesactual=$this->mes_actual($id_articulo);

return array ($sugiere,$mesactual,$mesanterior);
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_actual($articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$current_mes = date('m');
$current_y = date('Y');






 
      $nm_select = "
	SELECT 
		COALESCE(sum(cv.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cv 
	WHERE 
		cv.articulo_id = $articulo AND 
		cv.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cv.fecha) = MONTH(CURDATE()) AND 
		YEAR(cv.fecha) = YEAR(CURDATE())
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

$venta_realact = $this->ds4[0][0] ? $this->ds4[0][0] : 0;


if($venta_realact<0)
	$venta_realact=0;

return $venta_realact;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_anterior($articulo_mes)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$ano= date('Y', strtotime('-1 months', strtotime(date('Y-m-d'))));
$mesant= date('m', strtotime('-1 months', strtotime(date('Y-m-d'))));







 
      $nm_select = "
	SELECT 
		COALESCE(sum(cvd.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cvd
	WHERE 
		cvd.articulo_id = $articulo_mes AND 
		cvd.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cvd.fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH )) AND 
		YEAR(cvd.fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH ))
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;


$venta_realm = $this->ds4[0][0] ? $this->ds4[0][0] : 0;

if($venta_realm<0)
	$venta_realm=0;

return $venta_realm;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
}

?>

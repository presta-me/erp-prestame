<?php

class grid_rotacion_new_rtf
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
                   nm_limpa_str_grid_rotacion_new($cadapar[1]);
                   nm_protect_num_grid_rotacion_new($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_rotacion_new']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($varsub)) 
      {
          $_SESSION['varsub'] = $varsub;
          nm_limpa_str_grid_rotacion_new($_SESSION["varsub"]);
      }
      if (isset($varcent1)) 
      {
          $_SESSION['varcent1'] = $varcent1;
          nm_limpa_str_grid_rotacion_new($_SESSION["varcent1"]);
      }
      if (isset($busco)) 
      {
          $_SESSION['busco'] = $busco;
          nm_limpa_str_grid_rotacion_new($_SESSION["busco"]);
      }
      if (isset($buscarl1)) 
      {
          $_SESSION['buscarl1'] = $buscarl1;
          nm_limpa_str_grid_rotacion_new($_SESSION["buscarl1"]);
      }
      if (isset($agrupar1)) 
      {
          $_SESSION['agrupar1'] = $agrupar1;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar1"]);
      }
      if (isset($varcent2)) 
      {
          $_SESSION['varcent2'] = $varcent2;
          nm_limpa_str_grid_rotacion_new($_SESSION["varcent2"]);
      }
      if (isset($busco1)) 
      {
          $_SESSION['busco1'] = $busco1;
          nm_limpa_str_grid_rotacion_new($_SESSION["busco1"]);
      }
      if (isset($buscarl2)) 
      {
          $_SESSION['buscarl2'] = $buscarl2;
          nm_limpa_str_grid_rotacion_new($_SESSION["buscarl2"]);
      }
      if (isset($agrupar2)) 
      {
          $_SESSION['agrupar2'] = $agrupar2;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar2"]);
      }
      if (isset($varcent4)) 
      {
          $_SESSION['varcent4'] = $varcent4;
          nm_limpa_str_grid_rotacion_new($_SESSION["varcent4"]);
      }
      if (isset($busco3)) 
      {
          $_SESSION['busco3'] = $busco3;
          nm_limpa_str_grid_rotacion_new($_SESSION["busco3"]);
      }
      if (isset($buscarl4)) 
      {
          $_SESSION['buscarl4'] = $buscarl4;
          nm_limpa_str_grid_rotacion_new($_SESSION["buscarl4"]);
      }
      if (isset($agrupar4)) 
      {
          $_SESSION['agrupar4'] = $agrupar4;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar4"]);
      }
      if (isset($varcent5)) 
      {
          $_SESSION['varcent5'] = $varcent5;
          nm_limpa_str_grid_rotacion_new($_SESSION["varcent5"]);
      }
      if (isset($busco4)) 
      {
          $_SESSION['busco4'] = $busco4;
          nm_limpa_str_grid_rotacion_new($_SESSION["busco4"]);
      }
      if (isset($buscarl5)) 
      {
          $_SESSION['buscarl5'] = $buscarl5;
          nm_limpa_str_grid_rotacion_new($_SESSION["buscarl5"]);
      }
      if (isset($agrupar5)) 
      {
          $_SESSION['agrupar5'] = $agrupar5;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar5"]);
      }
      if (isset($varcent3)) 
      {
          $_SESSION['varcent3'] = $varcent3;
          nm_limpa_str_grid_rotacion_new($_SESSION["varcent3"]);
      }
      if (isset($busco2)) 
      {
          $_SESSION['busco2'] = $busco2;
          nm_limpa_str_grid_rotacion_new($_SESSION["busco2"]);
      }
      if (isset($buscarl3)) 
      {
          $_SESSION['buscarl3'] = $buscarl3;
          nm_limpa_str_grid_rotacion_new($_SESSION["buscarl3"]);
      }
      if (isset($agrupar3)) 
      {
          $_SESSION['agrupar3'] = $agrupar3;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar3"]);
      }
      if (isset($agrupar)) 
      {
          $_SESSION['agrupar'] = $agrupar;
          nm_limpa_str_grid_rotacion_new($_SESSION["agrupar"]);
      }
      if (isset($varsub1)) 
      {
          $_SESSION['varsub1'] = $varsub1;
          nm_limpa_str_grid_rotacion_new($_SESSION["varsub1"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_rotacion_new_total.class.php"); 
      $this->Tot      = new grid_rotacion_new_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['tot_geral'][1];
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['SC_Ind_Groupby'] == "fecha")
          {
              $this->sum_rotacion = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['tot_geral'][2];
          }
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_rotacion_new']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_rotacion_new";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_rotacion_new.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_rotacion_new']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_rotacion_new']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_rotacion_new']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->linea = $Busca_temp['linea']; 
          $tmp_pos = strpos($this->linea, "##@@");
          if ($tmp_pos !== false && !is_array($this->linea))
          {
              $this->linea = substr($this->linea, 0, $tmp_pos);
          }
          $this->centro = $Busca_temp['centro']; 
          $tmp_pos = strpos($this->centro, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro))
          {
              $this->centro = substr($this->centro, 0, $tmp_pos);
          }
          $this->subgrupo = $Busca_temp['subgrupo']; 
          $tmp_pos = strpos($this->subgrupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->subgrupo))
          {
              $this->subgrupo = substr($this->subgrupo, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_rotacion_new']['contr_erro'] = 'on';
if (!isset($_SESSION['busco'])) {$_SESSION['busco'] = "";}
if (!isset($this->sc_temp_busco)) {$this->sc_temp_busco = (isset($_SESSION['busco'])) ? $_SESSION['busco'] : "";}
 $save_current_where = $this->sc_where_atual ;

$cort=substr($save_current_where,15,38);	
	
$this->sc_temp_busco=$cort;



if (isset($this->sc_temp_busco)) {$_SESSION['busco'] = $this->sc_temp_busco;}
$_SESSION['scriptcase']['grid_rotacion_new']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['inventario'])) ? $this->New_label['inventario'] : "Inventario"; 
          if ($Cada_col == "inventario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['venta'])) ? $this->New_label['venta'] : "Venta"; 
          if ($Cada_col == "venta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['rotacion'])) ? $this->New_label['rotacion'] : "Rotacion"; 
          if ($Cada_col == "rotacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, fecha, centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, convert(char(23),fecha,121), centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, fecha, centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, EXTEND(fecha, YEAR TO DAY), centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT inventario, venta, rotacion, subgrupo, fecha, centro from (SELECT sum(round(r.costo_inv,2)) as inventario ,sum(round(r.costo,2)) as venta,  r.subg as subgrupo ,(sum(round(r.costo,2))/(sum(round(r.costo_inv,2))/r.contar))*100 as rotacion ,r.f as fecha, r.centro,r.contar  FROM (  	select (sum(g.cost)) as costo_inv , 		(0) as costo, 		g.subgrupo as subg, 		g.fecha as f,                 g.centro 	as centro, count(DISTINCT g.fecha) as contar 	from rotacion_new as g  where 1 " . $_SESSION['varsub'] . " " . $_SESSION['varcent1'] . " and  g.fecha " . $_SESSION['busco'] . " " . $_SESSION['buscarl1'] . " " . $_SESSION['agrupar1'] . "   union all      SELECT     	(0) as costo_inv,          sum(d.cant*d.vr_costopromedio) as costo,         (select subgrupo from articulo where idarticulo=d.articulo) AS subg,         date(m.fecha_fact) as f,         m.centrocost as centro, count(*) as contar      FROM factura_detalle_caja d join factura_caja m on((d.id_factura = m.id_t))     WHERE m.estado !=2 " . $_SESSION['varcent2'] . " and date(m.fecha_fact)  " . $_SESSION['busco'] . " " . $_SESSION['busco1'] . "  " . $_SESSION['buscarl2'] . "    " . $_SESSION['agrupar2'] . "    UNION ALL  SELECT     	(0) as costo_inv,          sum(d1.cant*d1.costo) as costo,         (select subgrupo from articulo where idarticulo=d1.articulo) AS subg,         date(m1.fecha) as f,         m1.centro_costo as centro, count(*) as contar      FROM remisiones_detalle d1 join remisiones m1 on((d1.id_cotizacion = m1.id_t))     WHERE m1.estado !=2  " . $_SESSION['varcent4'] . " and date(m1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco3'] . "  " . $_SESSION['buscarl4'] . "    " . $_SESSION['agrupar4'] . "          UNION ALL  SELECT     (0) as costo_inv,          sum((v1.cant*-1)*v1.costo) as costo,         (select subgrupo from articulo where idarticulo=v1.producto) AS subg,         date(b1.fecha) as f,         (select centro_costo from remisiones where id_t=b1.remision) as centro, count(*) as contar     FROM devolucion_remision_detalle v1 join devolucion_remision b1 on((v1.idmaestro = b1.id))     WHERE b1.estado=2 " . $_SESSION['varcent5'] . " and date(b1.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco4'] . "  " . $_SESSION['buscarl5'] . "    " . $_SESSION['agrupar5'] . "  UNION ALL     SELECT     (0) as costo_inv,          sum((v.cant*-1)*v.costo_pro) as costo,         (select subgrupo from articulo where idarticulo=v.articulo) AS subg,         date(b.fecha) as f,         b.centro_costo as centro, count(*) as contar     FROM devolucion_venta_detalle v join devolucion_venta b on((v.id_devolucion = b.id_t))     WHERE b.estado=2 " . $_SESSION['varcent3'] . " and date(b.fecha) " . $_SESSION['busco'] . " " . $_SESSION['busco2'] . "  " . $_SESSION['buscarl3'] . "    " . $_SESSION['agrupar3'] . " ) AS r where 1 " . $_SESSION['agrupar'] . " " . $_SESSION['varsub1'] . ") nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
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
         $this->inventario = $rs->fields[0] ;  
         $this->inventario =  str_replace(",", ".", $this->inventario);
         $this->inventario = (strpos(strtolower($this->inventario), "e")) ? (float)$this->inventario : $this->inventario; 
         $this->inventario = (string)$this->inventario;
         $this->venta = $rs->fields[1] ;  
         $this->venta =  str_replace(",", ".", $this->venta);
         $this->venta = (strpos(strtolower($this->venta), "e")) ? (float)$this->venta : $this->venta; 
         $this->venta = (string)$this->venta;
         $this->rotacion = $rs->fields[2] ;  
         $this->rotacion =  str_replace(",", ".", $this->rotacion);
         $this->rotacion = (strpos(strtolower($this->rotacion), "e")) ? (float)$this->rotacion : $this->rotacion; 
         $this->rotacion = (string)$this->rotacion;
         $this->subgrupo = $rs->fields[3] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->fecha = $rs->fields[4] ;  
         $this->centro = $rs->fields[5] ;  
         $this->centro = (string)$this->centro;
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- inventario
   function NM_export_inventario()
   {
             nmgp_Form_Num_Val($this->inventario, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->inventario = NM_charset_to_utf8($this->inventario);
         $this->inventario = str_replace('<', '&lt;', $this->inventario);
         $this->inventario = str_replace('>', '&gt;', $this->inventario);
         $this->Texto_tag .= "<td>" . $this->inventario . "</td>\r\n";
   }
   //----- venta
   function NM_export_venta()
   {
             nmgp_Form_Num_Val($this->venta, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->venta = NM_charset_to_utf8($this->venta);
         $this->venta = str_replace('<', '&lt;', $this->venta);
         $this->venta = str_replace('>', '&gt;', $this->venta);
         $this->Texto_tag .= "<td>" . $this->venta . "</td>\r\n";
   }
   //----- rotacion
   function NM_export_rotacion()
   {
             nmgp_Form_Num_Val($this->rotacion, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->rotacion = NM_charset_to_utf8($this->rotacion);
         $this->rotacion = str_replace('<', '&lt;', $this->rotacion);
         $this->rotacion = str_replace('>', '&gt;', $this->rotacion);
         $this->Texto_tag .= "<td>" . $this->rotacion . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_rotacion_new'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>ROTACIÓN INVENTARIO :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_rotacion_new_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_rotacion_new"> 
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

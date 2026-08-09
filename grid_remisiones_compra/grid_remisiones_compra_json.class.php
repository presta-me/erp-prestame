<?php

class grid_remisiones_compra_json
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

   function __construct()
   {
      $this->nm_data = new nm_data("es");
   }

   function monta_json()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Json_f);
              $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
              $Temp = ob_get_clean();
              $result_json = json_encode($this->Arr_result, JSON_UNESCAPED_UNICODE);
              if ($result_json == false)
              {
                  $oJson = new Services_JSON();
                  $result_json = $oJson->encode($this->Arr_result);
              }
              echo $result_json;
              exit;
          }
          else
          {
              $this->progress_bar_end();
          }
      }
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['opcao'] = "";
      }
   }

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
                   nm_limpa_str_grid_remisiones_compra($cadapar[1]);
                   nm_protect_num_grid_remisiones_compra($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_remisiones_compra']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_grid_remisiones_compra($_SESSION["sqlcc"]);
      }
      if (isset($entrada_select)) 
      {
          $_SESSION['entrada_select'] = $entrada_select;
          nm_limpa_str_grid_remisiones_compra($_SESSION["entrada_select"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_grid_remisiones_compra($_SESSION["usr_centrocostos"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->Json_use_label = false;
      $this->Json_format = false;
      $this->Tem_json_res = false;
      $this->Json_password = "";
      if (isset($_REQUEST['nm_json_label']) && !empty($_REQUEST['nm_json_label']))
      {
          $this->Json_use_label = ($_REQUEST['nm_json_label'] == "S") ? true : false;
      }
      if (isset($_REQUEST['nm_json_format']) && !empty($_REQUEST['nm_json_format']))
      {
          $this->Json_format = ($_REQUEST['nm_json_format'] == "S") ? true : false;
      }
      $this->Tem_json_res  = true;
      if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
      { 
          $this->Tem_json_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false) ? true : false;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $this->Tem_json_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['SC_Gb_Free_cmp']))
      {
          $this->Tem_json_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "grid_remisiones_compra/grid_remisiones_compra_res_json.class.php"))
      {
          $this->Tem_json_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_label']))
      {
          $this->Json_use_label = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_label'];
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_format']))
      {
          $this->Json_format = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_format'];
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_remisiones_compra']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_return']);
          if ($this->Tem_json_res) {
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
      $this->nm_data = new nm_data("es");
      $this->Arquivo      = "sc_json";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arq_zip      = $this->Arquivo . "_grid_remisiones_compra.zip";
      $this->Arquivo     .= "_grid_remisiones_compra";
      $this->Arquivo     .= ".json";
      $this->Tit_doc      = "grid_remisiones_compra.json";
      $this->Tit_zip      = "grid_remisiones_compra.zip";
   }

   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }

   function grava_arquivo()
   {
      global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_remisiones_compra']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_remisiones_compra']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_remisiones_compra']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fechacausacion = $Busca_temp['fechacausacion']; 
          $tmp_pos = strpos($this->fechacausacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechacausacion))
          {
              $this->fechacausacion = substr($this->fechacausacion, 0, $tmp_pos);
          }
          $this->fechacausacion_2 = $Busca_temp['fechacausacion_input_2']; 
          $this->ofsolicita = $Busca_temp['ofsolicita']; 
          $tmp_pos = strpos($this->ofsolicita, "##@@");
          if ($tmp_pos !== false && !is_array($this->ofsolicita))
          {
              $this->ofsolicita = substr($this->ofsolicita, 0, $tmp_pos);
          }
          $this->subcentro = $Busca_temp['subcentro']; 
          $tmp_pos = strpos($this->subcentro, "##@@");
          if ($tmp_pos !== false && !is_array($this->subcentro))
          {
              $this->subcentro = substr($this->subcentro, 0, $tmp_pos);
          }
          $this->proveedorid = $Busca_temp['proveedorid']; 
          $tmp_pos = strpos($this->proveedorid, "##@@");
          if ($tmp_pos !== false && !is_array($this->proveedorid))
          {
              $this->proveedorid = substr($this->proveedorid, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'] .= ".json";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'])
      { 
          $this->Json_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
          $json_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      }
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, str_replace (convert(char(10),fechacausacion,102), '.', '-') + ' ' + convert(char(8),fechacausacion,20), proveedorid, factura_proveedor, str_replace (convert(char(10),fecha_facturap,102), '.', '-') + ' ' + convert(char(8),fecha_facturap,20), usuariocausacion, state, id_doc, id, ccostos, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20) from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, fechacausacion, proveedorid, factura_proveedor, fecha_facturap, usuariocausacion, state, id_doc, id, ccostos, fecha, fecha_limite from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, convert(char(23),fechacausacion,121), proveedorid, factura_proveedor, convert(char(23),fecha_facturap,121), usuariocausacion, state, id_doc, id, ccostos, convert(char(23),fecha,121), convert(char(23),fecha_limite,121) from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, fechacausacion, proveedorid, factura_proveedor, fecha_facturap, usuariocausacion, state, id_doc, id, ccostos, fecha, fecha_limite from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, EXTEND(fechacausacion, YEAR TO FRACTION), proveedorid, factura_proveedor, EXTEND(fecha_facturap, YEAR TO DAY), usuariocausacion, state, id_doc, id, ccostos, EXTEND(fecha, YEAR TO DAY), EXTEND(fecha_limite, YEAR TO DAY) from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT serial, ofsolicita, subcentro, pedido, fechacausacion, proveedorid, factura_proveedor, fecha_facturap, usuariocausacion, state, id_doc, id, ccostos, fecha, fecha_limite from (SELECT      id,     serial,     ccostos,     pedido,     fecha,     fecha_limite,     proveedorid,     usuario,     total,     destino,     factura_proveedor,     fechacausacion,     usuariocausacion,     ofsolicita,     fecha_facturap,      state,     (select v.serial from _tmp_orden_compra as v where v.id = x.id_doc) as id_doc, subcentro FROM      remisiones_compra as x where  tipo_causacion=0 and nomina=0 ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['order_grid'];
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
      $this->json_registro = array();
      $this->SC_seq_json   = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->serial = $rs->fields[0] ;  
         $this->ofsolicita = $rs->fields[1] ;  
         $this->ofsolicita = (string)$this->ofsolicita;
         $this->subcentro = $rs->fields[2] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->pedido = $rs->fields[3] ;  
         $this->pedido = (string)$this->pedido;
         $this->fechacausacion = $rs->fields[4] ;  
         $this->proveedorid = $rs->fields[5] ;  
         $this->proveedorid = (string)$this->proveedorid;
         $this->factura_proveedor = $rs->fields[6] ;  
         $this->fecha_facturap = $rs->fields[7] ;  
         $this->usuariocausacion = $rs->fields[8] ;  
         $this->state = $rs->fields[9] ;  
         $this->state = (string)$this->state;
         $this->id_doc = $rs->fields[10] ;  
         $this->id = $rs->fields[11] ;  
         $this->id = (string)$this->id;
         $this->ccostos = $rs->fields[12] ;  
         $this->ccostos = (string)$this->ccostos;
         $this->fecha = $rs->fields[13] ;  
         $this->fecha_limite = $rs->fields[14] ;  
         //----- lookup - ofsolicita
         $this->look_ofsolicita = $this->ofsolicita; 
         $this->Lookup->lookup_ofsolicita($this->look_ofsolicita, $this->ofsolicita) ; 
         $this->look_ofsolicita = ($this->look_ofsolicita == "&nbsp;") ? "" : $this->look_ofsolicita; 
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         //----- lookup - pedido
         $this->look_pedido = $this->pedido; 
         $this->Lookup->lookup_pedido($this->look_pedido, $this->pedido) ; 
         $this->look_pedido = ($this->look_pedido == "&nbsp;") ? "" : $this->look_pedido; 
         //----- lookup - proveedorid
         $this->look_proveedorid = $this->proveedorid; 
         $this->Lookup->lookup_proveedorid($this->look_proveedorid, $this->proveedorid) ; 
         $this->look_proveedorid = ($this->look_proveedorid == "&nbsp;") ? "" : $this->look_proveedorid; 
         //----- lookup - state
         $this->look_state = $this->state; 
         $this->Lookup->lookup_state($this->look_state); 
         $this->look_state = ($this->look_state == "&nbsp;") ? "" : $this->look_state; 
         //----- lookup - ccostos
         $this->look_ccostos = $this->ccostos; 
         $this->Lookup->lookup_ccostos($this->look_ccostos, $this->ccostos) ; 
         $this->look_ccostos = ($this->look_ccostos == "&nbsp;") ? "" : $this->look_ccostos; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_remisiones_compra']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_remisiones_compra']['contr_erro']='off';

 
      $nm_select = "select count(id) from detalle_remisiones_compra where idcausacion = $this->id   and idencaucompra >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
     if ($this->id !== "")
     { 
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
                        $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if($this->dsc[0][0]==0){
	$cuant_fact=0;
}else{
	$cuant_fact=$this->dsc[0][0];
}

 
      $nm_select = "select id from detalle_remisiones_compra where idcausacion = $this->id   and devolucion >0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
     if ($this->id !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if($this->dsv[0][0]>0){
	$dev=$this->dsv[0][0];
}else{
		$dev=0;
}
if($this->state  == 1 and $cuant_fact==0 and $dev==0){
	$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id  . "*scout" . "tipo*scin" . "54" . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Anular remisión";
$this->Ini->link_anular_hint = str_replace("'", "?&?'", $this->Ini->link_anular_hint);
$this->Ini->link_anular_target = "modal";
$this->Ini->link_anular_pos = "";
$this->Ini->link_anular_alt = "440";
$this->Ini->link_anular_larg = "630";
;
	$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' border = '0' Title='Anular Causación'/>";
}else{
	$imagen = "style=\"opacity:0.3\"";
	$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' $imagen border = '0' />";	
}

switch ($this->state ){
	case 2:
		$this->NM_field_style["state"] = "background-color:#fb8c00;color:#fff;font-weight:bold;"; 
		break;
	case 1:
		$this->NM_field_style["state"] = "background-color:#388e3c;color:#fff;font-weight:bold;"; 
		break;

}

if($this->id_doc  != ''){
	$this->NM_field_style["id_doc"] = "background-color:#388e3c;color:#fff;font-weight:bold;"; 
}
$_SESSION['scriptcase']['grid_remisiones_compra']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->SC_seq_json++;
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['embutida'])
      { 
          $_SESSION['scriptcase']['export_return'] = $this->json_registro;
      }
      else
      { 
          $result_json = json_encode($this->json_registro, JSON_UNESCAPED_UNICODE);
          if ($result_json == false)
          {
              $oJson = new Services_JSON();
              $result_json = $oJson->encode($this->json_registro);
          }
          fwrite($json_f, $result_json);
          fclose($json_f);
          if ($this->Tem_json_res)
          { 
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "grid_remisiones_compra_res_json.class.php");
              $this->Res = new grid_remisiones_compra_res_json();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_res_grid'] = true;
              $this->Res->monta_json();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Json_password != "" || $this->Tem_json_res)
          { 
              $str_zip    = "";
              $Parm_pass  = ($this->Json_password != "") ? " -p" : "";
              $Zip_f      = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input  = (FALSE !== strpos($this->Json_f, ' ')) ? " \"" . $this->Json_f . "\"" :  $this->Json_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Json_password . " " . $Zip_f . " " . $Arq_input;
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
                  $str_zip = "./7za " . $Parm_pass . $this->Json_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za " . $Parm_pass . $this->Json_password . " a " . $Zip_f . " " . $Arq_input;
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
              $this->Json_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
              if ($this->Tem_json_res)
              { 
                  $str_zip   = "";
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_res_file']['json'];
                  $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Json_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Json_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Json_password . " a " . $Zip_f . " " . $Arq_input;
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_res_file']['json']);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- serial
   function NM_export_serial()
   {
         $this->serial = NM_charset_to_utf8($this->serial);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['serial'])) ? $this->New_label['serial'] : "Documento"; 
         }
         else
         {
             $SC_Label = "serial"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->serial;
   }
   //----- ofsolicita
   function NM_export_ofsolicita()
   {
         nmgp_Form_Num_Val($this->look_ofsolicita, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_ofsolicita = NM_charset_to_utf8($this->look_ofsolicita);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['ofsolicita'])) ? $this->New_label['ofsolicita'] : "Sede"; 
         }
         else
         {
             $SC_Label = "ofsolicita"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_ofsolicita;
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         nmgp_Form_Num_Val($this->look_subcentro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_subcentro = NM_charset_to_utf8($this->look_subcentro);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro"; 
         }
         else
         {
             $SC_Label = "subcentro"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_subcentro;
   }
   //----- pedido
   function NM_export_pedido()
   {
         $this->look_pedido = NM_charset_to_utf8($this->look_pedido);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['pedido'])) ? $this->New_label['pedido'] : "O.C"; 
         }
         else
         {
             $SC_Label = "pedido"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_pedido;
   }
   //----- fechacausacion
   function NM_export_fechacausacion()
   {
         if ($this->Json_format)
         {
             if (substr($this->fechacausacion, 10, 1) == "-") 
             { 
                 $this->fechacausacion = substr($this->fechacausacion, 0, 10) . " " . substr($this->fechacausacion, 11);
             } 
             if (substr($this->fechacausacion, 13, 1) == ".") 
             { 
                $this->fechacausacion = substr($this->fechacausacion, 0, 13) . ":" . substr($this->fechacausacion, 14, 2) . ":" . substr($this->fechacausacion, 17);
             } 
             $conteudo_x =  $this->fechacausacion;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechacausacion, "YYYY-MM-DD HH:II:SS  ");
                 $this->fechacausacion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fechacausacion'])) ? $this->New_label['fechacausacion'] : "Fecha"; 
         }
         else
         {
             $SC_Label = "fechacausacion"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fechacausacion;
   }
   //----- proveedorid
   function NM_export_proveedorid()
   {
         nmgp_Form_Num_Val($this->look_proveedorid, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_proveedorid = NM_charset_to_utf8($this->look_proveedorid);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['proveedorid'])) ? $this->New_label['proveedorid'] : "Proveedor"; 
         }
         else
         {
             $SC_Label = "proveedorid"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_proveedorid;
   }
   //----- factura_proveedor
   function NM_export_factura_proveedor()
   {
         $this->factura_proveedor = NM_charset_to_utf8($this->factura_proveedor);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['factura_proveedor'])) ? $this->New_label['factura_proveedor'] : "Remisión No."; 
         }
         else
         {
             $SC_Label = "factura_proveedor"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->factura_proveedor;
   }
   //----- fecha_facturap
   function NM_export_fecha_facturap()
   {
         if ($this->Json_format)
         {
             $conteudo_x =  $this->fecha_facturap;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_facturap, "YYYY-MM-DD  ");
                 $this->fecha_facturap = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fecha_facturap'])) ? $this->New_label['fecha_facturap'] : "Fecha Remisión"; 
         }
         else
         {
             $SC_Label = "fecha_facturap"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fecha_facturap;
   }
   //----- usuariocausacion
   function NM_export_usuariocausacion()
   {
         $this->usuariocausacion = NM_charset_to_utf8($this->usuariocausacion);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['usuariocausacion'])) ? $this->New_label['usuariocausacion'] : "Usuario"; 
         }
         else
         {
             $SC_Label = "usuariocausacion"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->usuariocausacion;
   }
   //----- state
   function NM_export_state()
   {
         $this->look_state = NM_charset_to_utf8($this->look_state);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['state'])) ? $this->New_label['state'] : "Estado"; 
         }
         else
         {
             $SC_Label = "state"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_state;
   }
   //----- id_doc
   function NM_export_id_doc()
   {
         $this->id_doc = NM_charset_to_utf8($this->id_doc);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['id_doc'])) ? $this->New_label['id_doc'] : "Doc. Causación"; 
         }
         else
         {
             $SC_Label = "id_doc"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->id_doc;
   }
   //----- rem
   function NM_export_rem()
   {
         $this->rem = NM_charset_to_utf8($this->rem);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['rem'])) ? $this->New_label['rem'] : ""; 
         }
         else
         {
             $SC_Label = "rem"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->rem;
   }
   //----- anular
   function NM_export_anular()
   {
         $this->anular = NM_charset_to_utf8($this->anular);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['anular'])) ? $this->New_label['anular'] : ""; 
         }
         else
         {
             $SC_Label = "anular"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->anular;
   }
   //----- id
   function NM_export_id()
   {
         if ($this->Json_format)
         {
             nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
         }
         else
         {
             $SC_Label = "id"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->id;
   }
   //----- ccostos
   function NM_export_ccostos()
   {
         nmgp_Form_Num_Val($this->look_ccostos, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_ccostos = NM_charset_to_utf8($this->look_ccostos);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['ccostos'])) ? $this->New_label['ccostos'] : "Sede"; 
         }
         else
         {
             $SC_Label = "ccostos"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_ccostos;
   }
   //----- fecha
   function NM_export_fecha()
   {
         if ($this->Json_format)
         {
             $conteudo_x =  $this->fecha;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD  ");
                 $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
         }
         else
         {
             $SC_Label = "fecha"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fecha;
   }
   //----- fecha_limite
   function NM_export_fecha_limite()
   {
         if ($this->Json_format)
         {
             $conteudo_x =  $this->fecha_limite;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_limite, "YYYY-MM-DD  ");
                 $this->fecha_limite = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fecha_limite'])) ? $this->New_label['fecha_limite'] : "Fecha Limite"; 
         }
         else
         {
             $SC_Label = "fecha_limite"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fecha_limite;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>REMISIONES COMPRAS :: JSON</TITLE>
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
   <td class="scExportTitle" style="height: 25px">JSON</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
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
<form name="Fdown" method="get" action="grid_remisiones_compra_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_remisiones_compra"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_remisiones_compra']['json_return']); ?>"> 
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

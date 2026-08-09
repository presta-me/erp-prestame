<?php

class grid_mov_cliente_xml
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
   var $sum_mayor_0;
   var $sum_mayor_30;
   var $sum_mayor_60;
   var $sum_mayor_90;
   var $sum_total;
   var $sum_fact;
   var $sum_ant;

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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['opcao'] = "";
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
                   nm_limpa_str_grid_mov_cliente($cadapar[1]);
                   nm_protect_num_grid_mov_cliente($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_mov_cliente']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($usr_matriz)) 
      {
          $_SESSION['usr_matriz'] = $usr_matriz;
          nm_limpa_str_grid_mov_cliente($_SESSION["usr_matriz"]);
      }
      if (isset($fec)) 
      {
          $_SESSION['fec'] = $fec;
          nm_limpa_str_grid_mov_cliente($_SESSION["fec"]);
      }
      if (isset($cli)) 
      {
          $_SESSION['cli'] = $cli;
          nm_limpa_str_grid_mov_cliente($_SESSION["cli"]);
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "grid_mov_cliente/grid_mov_cliente_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_label'];
          $this->New_Format    = true;
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_mov_cliente_total.class.php"); 
      $this->Tot      = new grid_mov_cliente_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['tot_geral'][1];
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['SC_Ind_Groupby'] == "cli")
          {
              $this->sum_total = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['tot_geral'][2];
              $this->sum_fact = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['tot_geral'][3];
              $this->sum_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['tot_geral'][4];
          }
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_mov_cliente']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_return']);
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
      $this->Arq_zip      = $this->Arquivo . "_grid_mov_cliente.zip";
      $this->Arquivo     .= "_grid_mov_cliente";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "grid_mov_cliente.xml";
      $this->Tit_zip      = "grid_mov_cliente.zip";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_mov_cliente']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_mov_cliente']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_mov_cliente']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fec = $Busca_temp['fec']; 
          $tmp_pos = strpos($this->fec, "##@@");
          if ($tmp_pos !== false && !is_array($this->fec))
          {
              $this->fec = substr($this->fec, 0, $tmp_pos);
          }
          $this->fec_2 = $Busca_temp['fec_input_2']; 
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'] .= ".xml";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cliente, str_replace (convert(char(10),fec,102), '.', '-') + ' ' + convert(char(8),fec,20), str_replace (convert(char(10),fec_v,102), '.', '-') + ' ' + convert(char(8),fec_v,20), fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cliente, fec, fec_v, fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT cliente, convert(char(23),fec,121), convert(char(23),fec_v,121), fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cliente, fec, fec_v, fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cliente, EXTEND(fec, YEAR TO DAY), EXTEND(fec_v, YEAR TO DAY), fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT cliente, fec, fec_v, fechadef, tipo, id_movcliente, factura, ajuste_inv, saldo, c from (SELECT * , (select razon_social from clientes where id_cliente=a.cliente) as c FROM (sELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, d.ajuste_inv, (select p.saldo_credito from factura_caja as p where p.id_t=d.factura and p.saldo_credito >0) as saldo FROM mov_cliente as d where d.anulado = 0 and d.tipo=6 HAVING saldo > 0  union   SELECT d.id_movcliente, d.cliente, date(d.fecha) as fec, date(d.fecha_vence) as fec_v, (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, d.tipo, d.valor, (ABS(d.valor)-d.saldo_anticipo) as opera, d.factura, 0, (d.saldo_anticipo*-1) as saldo FROM mov_cliente as d where d.anulado = 0 and (d.tipo=20 or d.tipo=51 or d.tipo=34) and d.saldo_anticipo > 0  union SELECT d.idnota,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, d.mov_dinamico,  d.saldo,  d.saldo, d.id_factura, d.id_egreso, (d.saldo*-1)  FROM notas_credito as d  where  estado = 2 and d.saldo > 0  union  SELECT d.id,  (select c.id_cliente from clientes as c where c.identificacion = (SELECT t.identificacion FROM  terceros as t WHERE t.id=tercero limit 1) limit 1),  date(d.fecha) as fec,  date(d.fecha) as fec_v,  (DATEDIFF(curdate(),date(d.fecha))) as fechadef, (select tipo from mov_cliente where ajuste_inv = d.id limit 1),  d.saldo_inventario,  d.saldo_inventario, d.id, d.id, d.saldo_inventario  FROM inventario_fisico as d  where  d.saldo_inventario > 0 and d.inv_ajustado= 1 and tercero != (SELECT id FROM terceros WHERE identificacion = (SELECT nit FROM empresa_matriz WHERE  codigoempresa =" . $_SESSION['usr_matriz'] . ") limit 1)  union  SELECT d.id,  (select cliente from mov_cliente where nota_debito = d.id limit 1),  d.fecha as fec,  d.fecha_vence as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef, (select tipo from mov_cliente where nota_debito = d.id limit 1),  d.saldo_nota,  d.saldo_nota, 0, 0, d.saldo_nota  FROM ndebito_fact_cliente as d  where  d.saldo_nota > 0 and estado = 1  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,   d.valor,    (sum(d.valor)) as opera, d.factura, 0, (select saldo_rete from rete_garantias where id=d.factura ) FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=64) and (select saldo_rete from rete_garantias where id=d.factura ) >0  group by d.factura  union  SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=101) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux  union   SELECT d.id_movcliente,  d.cliente,  date(d.fecha) as fec,  date(d.fecha_vence) as fec_v,  (DATEDIFF(curdate(),date(d.fecha_vence))) as fechadef,  d.tipo,  d.valor,    (sum(d.valor)) as opera,  d.factura,  0,  (select saldo from creditos_banco where id=d.doc_aux)  FROM mov_cliente as d where d.anulado = 0 and  (d.tipo=102) and (select saldo from creditos_banco where id=d.doc_aux ) >0  group by d.doc_aux    ) a  order by (select razon_social from clientes where id_cliente=a.cliente) ,factura ASC    ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['order_grid'];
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
         $this->cliente = $rs->fields[0] ;  
         $this->cliente = (string)$this->cliente;
         $this->fec = $rs->fields[1] ;  
         $this->fec_v = $rs->fields[2] ;  
         $this->fechadef = $rs->fields[3] ;  
         $this->fechadef = (string)$this->fechadef;
         $this->tipo = $rs->fields[4] ;  
         $this->tipo = (string)$this->tipo;
         $this->id_movcliente = $rs->fields[5] ;  
         $this->id_movcliente = (string)$this->id_movcliente;
         $this->factura = $rs->fields[6] ;  
         $this->factura = (string)$this->factura;
         $this->ajuste_inv = $rs->fields[7] ;  
         $this->ajuste_inv = (string)$this->ajuste_inv;
         $this->saldo = $rs->fields[8] ;  
         $this->saldo = (strpos(strtolower($this->saldo), "e")) ? (float)$this->saldo : $this->saldo; 
         $this->saldo = (string)$this->saldo;
         $this->c = $rs->fields[9] ;  
   $_SESSION['scriptcase']['grid_mov_cliente']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_mov_cliente']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<grid_mov_cliente>\r\n";
         }
         else
         {
             $this->xml_registro = "<grid_mov_cliente";
         }
         $this->cliente = $rs->fields[0] ;  
         $this->cliente = (string)$this->cliente;
         $this->fec = $rs->fields[1] ;  
         $this->fec_v = $rs->fields[2] ;  
         $this->fechadef = $rs->fields[3] ;  
         $this->fechadef = (string)$this->fechadef;
         $this->tipo = $rs->fields[4] ;  
         $this->tipo = (string)$this->tipo;
         $this->id_movcliente = $rs->fields[5] ;  
         $this->id_movcliente = (string)$this->id_movcliente;
         $this->factura = $rs->fields[6] ;  
         $this->factura = (string)$this->factura;
         $this->ajuste_inv = $rs->fields[7] ;  
         $this->ajuste_inv = (string)$this->ajuste_inv;
         $this->saldo = $rs->fields[8] ;  
         $this->saldo = (strpos(strtolower($this->saldo), "e")) ? (float)$this->saldo : $this->saldo; 
         $this->saldo = (string)$this->saldo;
         $this->c = $rs->fields[9] ;  
         //----- lookup - cliente
         $this->look_cliente = $this->cliente; 
         $this->Lookup->lookup_cliente($this->look_cliente, $this->cliente) ; 
         $this->look_cliente = ($this->look_cliente == "&nbsp;") ? "" : $this->look_cliente; 
         //----- lookup - tipo
         $this->look_tipo = $this->tipo; 
         $this->Lookup->lookup_tipo($this->look_tipo, $this->tipo) ; 
         $this->look_tipo = ($this->look_tipo == "&nbsp;") ? "" : $this->look_tipo; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_mov_cliente']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_mov_cliente']['contr_erro']='off';

 
      $nm_select = "select id_banco_mov,id_caja_mov,devolucion from mov_cliente where id_movcliente=$this->id_movcliente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$mov_banco_master=$this->dsf[0][0];
$mov_caja_master=$this->dsf[0][1];
$mov_devolucion_master=$this->dsf[0][2];

$this->mayor_0 ='';
$this->mayor_30 ='';
$this->mayor_60 ='';
$this->mayor_90 ='';
$this->documento ='';
$this->usuario ='';
$this->ant ='';
$this->fact ='';

$vlr=$this->saldo ;
$dias_m=$this->fechadef ;

if($dias_m <=30)
$this->mayor_0 =$vlr;
if($dias_m > 30 and $dias_m <=60)
$this->mayor_30 =$vlr;
if($dias_m > 60 and $dias_m <=90)
$this->mayor_60 =$vlr;
if($dias_m > 90 )
$this->mayor_90 =$vlr;


$this->total =$this->mayor_0 +$this->mayor_30 +$this->mayor_60 +$this->mayor_90 ;
if($vlr<0){
	$this->ant =$vlr;
}else{
	$this->fact =$vlr;

}

if($this->tipo >0){

	if($this->tipo ==51 or $this->tipo ==34)
	{
		if($this->ajuste_inv  > 0){
			 
      $nm_select = "select id_banco_mov,id_caja_mov,tipo,ajuste_inv,devolucion,nota_debito from mov_cliente where 				ajuste_inv=$this->ajuste_inv  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_movimiento = array();
     if ($this->ajuste_inv !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_movimiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_movimiento = false;
          $this->ds_movimiento_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$movibanco=$this->ds_movimiento[0][0];
			$mov_caja=$this->ds_movimiento[0][1];
			$tipo_caja=$this->ds_movimiento[0][2];
			$invajuste=$this->ds_movimiento[0][3];
			$devv = $this->ds_movimiento[0][4];
			$notdebito = $this->ds_movimiento[0][5];
		}
	}
	else{
		 
      $nm_select = "select id_banco_mov,id_caja_mov,tipo,ajuste_inv,devolucion,nota_debito from mov_cliente where 			id_movcliente=$this->id_movcliente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_movimiento = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_movimiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_movimiento = false;
          $this->ds_movimiento_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		$movibanco=$this->ds_movimiento[0][0];
		$mov_caja=$this->ds_movimiento[0][1];
		$tipo_caja=$this->ds_movimiento[0][2];
		$invajuste=$this->ds_movimiento[0][3];
		$notdebito = $this->ds_movimiento[0][5];
	}


	switch ($this->tipo ) {
		case 20:
			if($mov_banco_master >0)
			{
				 
      $nm_select = "select usuario,serial from bancos where id_banco=$mov_banco_master  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1]; 
				$this->Ini->link_documento_apl_or = 'documento_banco';
$this->Ini->link_documento_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_banco') . "/";
$this->Ini->link_documento_apl = str_replace("'", "?&?'", $this->Ini->link_documento_apl);
$this->Ini->link_documento_parms = "mov_banco?#?" . "6" . "?@?" . "id_banco?#?" . $mov_banco_master . "?@?" . "in_dest?#?" . "1" . "?@?" . "input_fact?#?" . "1" . "?@?";
$this->Ini->link_documento_parms = str_replace("'", "?&?'", $this->Ini->link_documento_parms);
$this->Ini->link_documento_hint = "Ver 						documento";
$this->Ini->link_documento_hint = str_replace("'", "?&?'", $this->Ini->link_documento_hint);
$this->Ini->link_documento_target = "_blank";
$this->Ini->link_documento_pos = "";
$this->Ini->link_documento_alt = "440";
$this->Ini->link_documento_larg = "630";
;
			}
			if($mov_caja_master >0)
			{
				 
      $nm_select = "select usuario,serial from io_caja where id_caja=$mov_caja_master "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1];
				$this->Ini->link_documento_apl_or = 'io_caja_documento';
$this->Ini->link_documento_apl = $this->Ini->path_link . "" . SC_dir_app_name('io_caja_documento') . "/";
$this->Ini->link_documento_apl = str_replace("'", "?&?'", $this->Ini->link_documento_apl);
$this->Ini->link_documento_parms = "mov_caja?#?" . "9" . "?@?" . "id_caja1?#?" . $mov_caja_master . "?@?" . "in_dest?#?" . "1" . "?@?" . "input_fact?#?" . "1" . "?@?";
$this->Ini->link_documento_parms = str_replace("'", "?&?'", $this->Ini->link_documento_parms);
$this->Ini->link_documento_hint = "Ver 						documento";
$this->Ini->link_documento_hint = str_replace("'", "?&?'", $this->Ini->link_documento_hint);
$this->Ini->link_documento_target = "_blank";
$this->Ini->link_documento_pos = "";
$this->Ini->link_documento_alt = "440";
$this->Ini->link_documento_larg = "630";
;
			}
			break;

		case 19:
			if($mov_banco_master >0)
			{
				 
      $nm_select = "select usuario,serial from bancos where id_banco=$mov_banco_master  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1]; 
				$this->Ini->link_documento_apl_or = 'documento_banco';
$this->Ini->link_documento_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_banco') . "/";
$this->Ini->link_documento_apl = str_replace("'", "?&?'", $this->Ini->link_documento_apl);
$this->Ini->link_documento_parms = "mov_banco?#?" . "6" . "?@?" . "id_banco?#?" . $mov_banco_master . "?@?" . "in_dest?#?" . "1" . "?@?" . "input_fact?#?" . "1" . "?@?";
$this->Ini->link_documento_parms = str_replace("'", "?&?'", $this->Ini->link_documento_parms);
$this->Ini->link_documento_hint = "Ver documento";
$this->Ini->link_documento_hint = str_replace("'", "?&?'", $this->Ini->link_documento_hint);
$this->Ini->link_documento_target = "_blank";
$this->Ini->link_documento_pos = "";
$this->Ini->link_documento_alt = "440";
$this->Ini->link_documento_larg = "630";
;
			}

			if($mov_caja_master >0)
			{
				 
      $nm_select = "select usuario,serial from io_caja where id_caja=$mov_caja_master "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1];
				$this->Ini->link_documento_apl_or = 'io_caja_documento';
$this->Ini->link_documento_apl = $this->Ini->path_link . "" . SC_dir_app_name('io_caja_documento') . "/";
$this->Ini->link_documento_apl = str_replace("'", "?&?'", $this->Ini->link_documento_apl);
$this->Ini->link_documento_parms = "mov_caja?#?" . "9" . "?@?" . "id_caja1?#?" . $mov_caja_master . "?@?" . "in_dest?#?" . "1" . "?@?" . "input_fact?#?" . "1" . "?@?";
$this->Ini->link_documento_parms = str_replace("'", "?&?'", $this->Ini->link_documento_parms);
$this->Ini->link_documento_hint = "Ver documento";
$this->Ini->link_documento_hint = str_replace("'", "?&?'", $this->Ini->link_documento_hint);
$this->Ini->link_documento_target = "_blank";
$this->Ini->link_documento_pos = "";
$this->Ini->link_documento_alt = "440";
$this->Ini->link_documento_larg = "630";
;
			}
			break;
		case 21:
			 
      $nm_select = "select factura_fuente,usuario,serial 
			from notas_credito where idnota=$this->id_movcliente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->usuario =$this->ds_p[0][1];
			$this->documento =$this->ds_p[0][2];
			break;

		case 51:
			if($invajuste > 0){
				 
      $nm_select = "select usuario,id from inventario_fisico where id=$invajuste"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1];
			}
			break;	

		case 34:
			if($invajuste > 0){
				 
      $nm_select = "select usuario,id from inventario_fisico where id=$invajuste"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
				$this->usuario =$this->ds_p[0][0];
				$this->documento =$this->ds_p[0][1];
			}
			break;

		case 7:

			 
      $nm_select = "select usuario,serial from notas_credito where iddevolucion=$devv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
			$this->usuario =$this->ds_p[0][0];
			$this->documento =$this->ds_p[0][1];
			break;	

		case 8:

			 
      $nm_select = "select usuario,serial from notas_credito where iddevolucion=$devv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
			$this->usuario =$this->ds_p[0][0];
			$this->documento =$this->ds_p[0][1];
			break;	

		case ($this->tipo ==86 || $this->tipo  == 87):	
			 
      $nm_select = "select usuario,serial from ndebito_fact_cliente where id=$this->id_movcliente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nd = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nd = false;
          $this->ds_nd_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->usuario =$this->ds_nd[0][0];
			$this->documento =$this->ds_nd[0][1];
			break;	

		case 64:

			 
      $nm_select = "select (select usuario from bancos where id_banco=id_banco_mov),factura from mov_cliente where 
	id_movcliente=$this->id_movcliente   "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->usuario =$this->ds_p[0][0];
			$this->documento =$this->ds_p[0][1];

			break;	

		case 101:

			 
      $nm_select = "select usuario,serial from io_caja where id_caja=(select id_caja_mov from mov_cliente 
			where id_movcliente=$this->id_movcliente  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->usuario =$this->ds_p[0][0];
			$this->documento =$this->ds_p[0][1];

			break;			
			
		case 102:

			 
      $nm_select = "select usuario,serial from bancos where id_banco=(select id_banco_mov from mov_cliente 
			where id_movcliente=$this->id_movcliente  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
     if ($this->id_movcliente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->usuario =$this->ds_p[0][0];
			$this->documento =$this->ds_p[0][1];

			break;				

		default:
			 
      $nm_select = "select doc_factura,usu_ventas from factura_caja where id_t=$this->factura  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscaus = array();
     if ($this->factura !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dscaus[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscaus = false;
          $this->dscaus_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$this->documento =$this->dscaus[0][0];	
			$this->usuario =$this->dscaus[0][1];

	}
}
$_SESSION['scriptcase']['grid_mov_cliente']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</grid_mov_cliente>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['embutida'])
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
              require_once($this->Ini->path_aplicacao . "grid_mov_cliente_res_xml.class.php");
              $this->Res = new grid_mov_cliente_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_grid'] = true;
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
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_file']['xml'];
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_file']['xml']);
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
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_file']['view'];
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
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- cliente
   function NM_export_cliente()
   {
         nmgp_Form_Num_Val($this->look_cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_cliente))
         {
             $this->look_cliente = sc_convert_encoding($this->look_cliente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cliente'])) ? $this->New_label['cliente'] : "Cliente"; 
         }
         else
         {
             $SC_Label = "cliente"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_cliente) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_cliente) . "\"";
         }
   }
   //----- fec
   function NM_export_fec()
   {
             $conteudo_x =  $this->fec;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fec, "YYYY-MM-DD  ");
                 $this->fec = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec'])) ? $this->New_label['fec'] : "F. Doc"; 
         }
         else
         {
             $SC_Label = "fec"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec) . "\"";
         }
   }
   //----- fec_v
   function NM_export_fec_v()
   {
             $conteudo_x =  $this->fec_v;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fec_v, "YYYY-MM-DD  ");
                 $this->fec_v = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec_v'])) ? $this->New_label['fec_v'] : "F. Vence"; 
         }
         else
         {
             $SC_Label = "fec_v"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec_v) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec_v) . "\"";
         }
   }
   //----- fechadef
   function NM_export_fechadef()
   {
             nmgp_Form_Num_Val($this->fechadef, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fechadef'])) ? $this->New_label['fechadef'] : "Días"; 
         }
         else
         {
             $SC_Label = "fechadef"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fechadef) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fechadef) . "\"";
         }
   }
   //----- tipo
   function NM_export_tipo()
   {
         nmgp_Form_Num_Val($this->look_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tipo))
         {
             $this->look_tipo = sc_convert_encoding($this->look_tipo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tipo'])) ? $this->New_label['tipo'] : "Tipo"; 
         }
         else
         {
             $SC_Label = "tipo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tipo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tipo) . "\"";
         }
   }
   //----- documento
   function NM_export_documento()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->documento))
         {
             $this->documento = sc_convert_encoding($this->documento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['documento'])) ? $this->New_label['documento'] : "Doc."; 
         }
         else
         {
             $SC_Label = "documento"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->documento) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->documento) . "\"";
         }
   }
   //----- mayor_0
   function NM_export_mayor_0()
   {
             nmgp_Form_Num_Val($this->mayor_0, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mayor_0'])) ? $this->New_label['mayor_0'] : "0 - 30 días"; 
         }
         else
         {
             $SC_Label = "mayor_0"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mayor_0) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mayor_0) . "\"";
         }
   }
   //----- mayor_30
   function NM_export_mayor_30()
   {
             nmgp_Form_Num_Val($this->mayor_30, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mayor_30'])) ? $this->New_label['mayor_30'] : "31 - 60 días"; 
         }
         else
         {
             $SC_Label = "mayor_30"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mayor_30) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mayor_30) . "\"";
         }
   }
   //----- mayor_60
   function NM_export_mayor_60()
   {
             nmgp_Form_Num_Val($this->mayor_60, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mayor_60'])) ? $this->New_label['mayor_60'] : "61 - 90 días"; 
         }
         else
         {
             $SC_Label = "mayor_60"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mayor_60) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mayor_60) . "\"";
         }
   }
   //----- mayor_90
   function NM_export_mayor_90()
   {
             nmgp_Form_Num_Val($this->mayor_90, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['mayor_90'])) ? $this->New_label['mayor_90'] : "> 90 días"; 
         }
         else
         {
             $SC_Label = "mayor_90"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->mayor_90) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->mayor_90) . "\"";
         }
   }
   //----- total
   function NM_export_total()
   {
             nmgp_Form_Num_Val($this->total, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['total'])) ? $this->New_label['total'] : "Total"; 
         }
         else
         {
             $SC_Label = "total"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->total) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->total) . "\"";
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
             $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "usuario"; 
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
   //----- fact
   function NM_export_fact()
   {
             nmgp_Form_Num_Val($this->fact, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fact'])) ? $this->New_label['fact'] : "FACT"; 
         }
         else
         {
             $SC_Label = "fact"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fact) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fact) . "\"";
         }
   }
   //----- ant
   function NM_export_ant()
   {
             nmgp_Form_Num_Val($this->ant, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['ant'])) ? $this->New_label['ant'] : "ANT / NOTA"; 
         }
         else
         {
             $SC_Label = "ant"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ant) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ant) . "\"";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>ESTADO DE CUENTA   <?php echo $_SESSION['cli'] ?> :: XML</TITLE>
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
<form name="Fdown" method="get" action="grid_mov_cliente_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_mov_cliente"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_mov_cliente']['xml_return']); ?>"> 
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

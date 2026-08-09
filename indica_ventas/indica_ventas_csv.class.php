<?php

class indica_ventas_csv
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Tit_doc;
   var $Delim_dados;
   var $Delim_line;
   var $Delim_col;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_csv()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Csv_f);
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
      $this->Arquivo     = "sc_csv";
      $this->Arquivo    .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo    .= "_indica_ventas";
      $this->Arquivo    .= ".csv";
      $this->Tit_doc    = "indica_ventas.csv";
      $this->Delim_dados = "\"";
      $this->Delim_col   = ";";
      $this->Delim_line  = "\r\n";
   }

   //----- 
   function grava_arquivo()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Csv_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $csv_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->sede = $Busca_temp['sede']; 
          $tmp_pos = strpos($this->sede, "##@@");
          if ($tmp_pos !== false && !is_array($this->sede))
          {
              $this->sede = substr($this->sede, 0, $tmp_pos);
          }
          $this->periodo = $Busca_temp['periodo']; 
          $tmp_pos = strpos($this->periodo, "##@@");
          if ($tmp_pos !== false && !is_array($this->periodo))
          {
              $this->periodo = substr($this->periodo, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['order_grid'];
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
         $this->csv_registro = "";
         $this->NM_prim_col  = 0;
         $this->sede = $rs->fields[0] ;  
         $this->ene = $rs->fields[1] ;  
         $this->neto_ene = $rs->fields[2] ;  
         $this->feb = $rs->fields[3] ;  
         $this->neto_feb = $rs->fields[4] ;  
         $this->mar = $rs->fields[5] ;  
         $this->neto_mar = $rs->fields[6] ;  
         $this->abr = $rs->fields[7] ;  
         $this->neto_abr = $rs->fields[8] ;  
         $this->may = $rs->fields[9] ;  
         $this->neto_may = $rs->fields[10] ;  
         $this->jun = $rs->fields[11] ;  
         $this->neto_jun = $rs->fields[12] ;  
         $this->jul = $rs->fields[13] ;  
         $this->neto_jul = $rs->fields[14] ;  
         $this->ago = $rs->fields[15] ;  
         $this->neto_ago = $rs->fields[16] ;  
         $this->sep = $rs->fields[17] ;  
         $this->neto_sep = $rs->fields[18] ;  
         $this->oct = $rs->fields[19] ;  
         $this->neto_oct = $rs->fields[20] ;  
         $this->nov = $rs->fields[21] ;  
         $this->neto_nov = $rs->fields[22] ;  
         $this->dic = $rs->fields[23] ;  
         $this->neto_dic = $rs->fields[24] ;  
         $this->valor_meta = $rs->fields[25] ;  
         //----- lookup - sede
         $this->look_sede = $this->sede; 
         $this->Lookup->lookup_sede($this->look_sede, $this->sede) ; 
         $this->look_sede = ($this->look_sede == "&nbsp;") ? "" : $this->look_sede; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['indica_ventas']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['indica_ventas']['contr_erro']='off';
$sum=$this->neto_ene +$this->neto_feb +$this->neto_mar +$this->neto_abr +$this->neto_may +$this->neto_jun +$this->neto_jul +$this->neto_ago +$this->neto_sep +$this->neto_oct +$this->neto_nov +$this->neto_dic ;

$this->acumulado_ventas =$sum;

$this->porc_ene =($this->neto_ene *100)/$this->ene ;
$this->porc_feb =($this->neto_feb *100)/$this->feb ;
$this->porc_mar =($this->neto_mar *100)/$this->mar ;
$this->porc_abr =($this->neto_abr *100)/$this->abr ;
$this->porc_may =($this->neto_may *100)/$this->may ;
$this->porc_jun =($this->neto_jun *100)/$this->jun ;
$this->porc_jul =($this->neto_jul *100)/$this->jul ;
$this->porc_ago =($this->neto_ago *100)/$this->ago ;
$this->porc_sep =($this->neto_sep *100)/$this->sep ;
$this->porc_oct =($this->neto_oct *100)/$this->oct ;
$this->porc_nov =($this->neto_nov *100)/$this->nov ;
$this->porc_dic =($this->neto_dic *100)/$this->dic ;

$this->meta_cumplida =($sum*100)/$this->valor_meta ;

if ($this->neto_ene <$this->ene ){
	
$this->NM_field_style["neto_ene"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ene"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ene"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ene"] = "background-color:#81f7be;";

}

if ($this->neto_feb <$this->feb ){
	
$this->NM_field_style["neto_feb"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_feb"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_feb"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_feb"] = "background-color:#81f7be;";

}

if ($this->neto_mar <$this->mar ){
	
$this->NM_field_style["neto_mar"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_mar"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_mar"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_mar"] = "background-color:#81f7be;";

}

if ($this->neto_abr <$this->abr ){
	
$this->NM_field_style["neto_abr"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_abr"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_abr"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_abr"] = "background-color:#81f7be;";

}

if ($this->neto_may <$this->may ){
	
$this->NM_field_style["neto_may"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_may"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_may"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_may"] = "background-color:#81f7be;";

}

if ($this->neto_jun <$this->jun ){
	
$this->NM_field_style["neto_jun"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jun"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jun"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jun"] = "background-color:#81f7be;";

}

if ($this->neto_jul <$this->jul ){
	
$this->NM_field_style["neto_jul"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jul"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jul"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jul"] = "background-color:#81f7be;";

}

if ($this->neto_ago <$this->ago ){
	
$this->NM_field_style["neto_ago"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ago"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ago"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ago"] = "background-color:#81f7be;";

}

if ($this->neto_sep <$this->sep ){
	
$this->NM_field_style["neto_sep"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_sep"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_sep"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_sep"] = "background-color:#81f7be;";

}

if ($this->neto_oct <$this->oct ){
	
$this->NM_field_style["neto_oct"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_oct"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_oct"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_oct"] = "background-color:#81f7be;";
	

}
if ($this->neto_nov <$this->nov ){
	
$this->NM_field_style["neto_nov"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_nov"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_nov"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_nov"] = "background-color:#81f7be;";

}

if ($this->neto_dic <$this->dic ){
	
$this->NM_field_style["neto_dic"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_dic"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_dic"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_dic"] = "background-color:#81f7be;";

}

if ($this->acumulado_ventas <$this->valor_meta ){
	
$this->NM_field_style["acumulado_ventas"] = "background-color:#f5a9a9;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["acumulado_ventas"] = "background-color:#81f7be;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#81f7be;";

}
$_SESSION['scriptcase']['indica_ventas']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->csv_registro .= $this->Delim_line;
         fwrite($csv_f, $this->csv_registro);
         $rs->MoveNext();
      }
      fclose($csv_f);
      $rs->Close();
   }
   //----- sede
   function NM_export_sede()
   {
         nmgp_Form_Num_Val($this->look_sede, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_sede);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ene
   function NM_export_ene()
   {
         nmgp_Form_Num_Val($this->ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ene);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_ene
   function NM_export_neto_ene()
   {
         nmgp_Form_Num_Val($this->neto_ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_ene);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_ene
   function NM_export_porc_ene()
   {
         nmgp_Form_Num_Val($this->porc_ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_ene);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- feb
   function NM_export_feb()
   {
         nmgp_Form_Num_Val($this->feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->feb);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_feb
   function NM_export_neto_feb()
   {
         nmgp_Form_Num_Val($this->neto_feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_feb);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_feb
   function NM_export_porc_feb()
   {
         nmgp_Form_Num_Val($this->porc_feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_feb);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- mar
   function NM_export_mar()
   {
         nmgp_Form_Num_Val($this->mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->mar);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_mar
   function NM_export_neto_mar()
   {
         nmgp_Form_Num_Val($this->neto_mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_mar);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_mar
   function NM_export_porc_mar()
   {
         nmgp_Form_Num_Val($this->porc_mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_mar);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- abr
   function NM_export_abr()
   {
         nmgp_Form_Num_Val($this->abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->abr);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_abr
   function NM_export_neto_abr()
   {
         nmgp_Form_Num_Val($this->neto_abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_abr);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_abr
   function NM_export_porc_abr()
   {
         nmgp_Form_Num_Val($this->porc_abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_abr);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- may
   function NM_export_may()
   {
         nmgp_Form_Num_Val($this->may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->may);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_may
   function NM_export_neto_may()
   {
         nmgp_Form_Num_Val($this->neto_may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_may);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_may
   function NM_export_porc_may()
   {
         nmgp_Form_Num_Val($this->porc_may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_may);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- jun
   function NM_export_jun()
   {
         nmgp_Form_Num_Val($this->jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->jun);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_jun
   function NM_export_neto_jun()
   {
         nmgp_Form_Num_Val($this->neto_jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_jun);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_jun
   function NM_export_porc_jun()
   {
         nmgp_Form_Num_Val($this->porc_jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_jun);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- jul
   function NM_export_jul()
   {
         nmgp_Form_Num_Val($this->jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->jul);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_jul
   function NM_export_neto_jul()
   {
         nmgp_Form_Num_Val($this->neto_jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_jul);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_jul
   function NM_export_porc_jul()
   {
         nmgp_Form_Num_Val($this->porc_jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_jul);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- ago
   function NM_export_ago()
   {
         nmgp_Form_Num_Val($this->ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->ago);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_ago
   function NM_export_neto_ago()
   {
         nmgp_Form_Num_Val($this->neto_ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_ago);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_ago
   function NM_export_porc_ago()
   {
         nmgp_Form_Num_Val($this->porc_ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_ago);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- sep
   function NM_export_sep()
   {
         nmgp_Form_Num_Val($this->sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->sep);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_sep
   function NM_export_neto_sep()
   {
         nmgp_Form_Num_Val($this->neto_sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_sep);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_sep
   function NM_export_porc_sep()
   {
         nmgp_Form_Num_Val($this->porc_sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_sep);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- oct
   function NM_export_oct()
   {
         nmgp_Form_Num_Val($this->oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->oct);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_oct
   function NM_export_neto_oct()
   {
         nmgp_Form_Num_Val($this->neto_oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_oct);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_oct
   function NM_export_porc_oct()
   {
         nmgp_Form_Num_Val($this->porc_oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_oct);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- nov
   function NM_export_nov()
   {
         nmgp_Form_Num_Val($this->nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->nov);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_nov
   function NM_export_neto_nov()
   {
         nmgp_Form_Num_Val($this->neto_nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_nov);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_nov
   function NM_export_porc_nov()
   {
         nmgp_Form_Num_Val($this->porc_nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_nov);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- dic
   function NM_export_dic()
   {
         nmgp_Form_Num_Val($this->dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->dic);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- neto_dic
   function NM_export_neto_dic()
   {
         nmgp_Form_Num_Val($this->neto_dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->neto_dic);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- porc_dic
   function NM_export_porc_dic()
   {
         nmgp_Form_Num_Val($this->porc_dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->porc_dic);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valor_meta
   function NM_export_valor_meta()
   {
         nmgp_Form_Num_Val($this->valor_meta, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valor_meta);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- acumulado_ventas
   function NM_export_acumulado_ventas()
   {
         nmgp_Form_Num_Val($this->acumulado_ventas, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->acumulado_ventas);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- meta_cumplida
   function NM_export_meta_cumplida()
   {
         nmgp_Form_Num_Val($this->meta_cumplida, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "N", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->meta_cumplida);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['csv_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>INDICADOR DE VENTAS ACUMULADAS :: CSV</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT">
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?>" GMT">
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0">
 <META http-equiv="Pragma" content="no-cache">
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">CSV</td>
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
<form name="Fdown" method="get" action="indica_ventas_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="indica_ventas"> 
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

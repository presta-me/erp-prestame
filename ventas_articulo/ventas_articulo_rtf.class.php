<?php

class ventas_articulo_rtf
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
      $this->Arquivo   .= "_ventas_articulo";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "ventas_articulo.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['ventas_articulo']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['ventas_articulo']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['ventas_articulo']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['where_pesq_filtro'];
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['idarticulo'])) ? $this->New_label['idarticulo'] : "Articulo"; 
          if ($Cada_col == "idarticulo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['existencias_a_fecha'])) ? $this->New_label['existencias_a_fecha'] : "Existencias"; 
          if ($Cada_col == "existencias_a_fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ventas'])) ? $this->New_label['ventas'] : "Ventas"; 
          if ($Cada_col == "ventas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dias_sin_mov'])) ? $this->New_label['dias_sin_mov'] : "Dias sin Movimiento"; 
          if ($Cada_col == "dias_sin_mov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ultima_entrada_fecha'])) ? $this->New_label['ultima_entrada_fecha'] : "Ultima Entrada"; 
          if ($Cada_col == "ultima_entrada_fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['campos_busca'];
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
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, str_replace (convert(char(10),ultima_entrada_fecha,102), '.', '-') + ' ' + convert(char(8),ultima_entrada_fecha,20), str_replace (convert(char(10),ultima_venta_a_fecha,102), '.', '-') + ' ' + convert(char(8),ultima_venta_a_fecha,20) from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, ultima_entrada_fecha, ultima_venta_a_fecha from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, convert(char(23),ultima_entrada_fecha,121), convert(char(23),ultima_venta_a_fecha,121) from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, ultima_entrada_fecha, ultima_venta_a_fecha from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, EXTEND(ultima_entrada_fecha, YEAR TO DAY), EXTEND(ultima_venta_a_fecha, YEAR TO DAY) from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT idarticulo, existencias_a_fecha, ventas, ultima_entrada_fecha, ultima_venta_a_fecha from (SELECT      idarticulo,     (SELECT cantidad FROM exist_cc_consolidado WHERE articulo = idarticulo AND centro_costo = " . $_SESSION['sede_centra'] . " ) AS existencias_a_fecha,          (select COUNT(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) >= DATE_ADD(date(now()), INTERVAL -" . $_SESSION['dias_atras'] . " DAY) and tipo_mov IN (5, 6)) as ventas,          (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (5, 6) and articulos = idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1 and date(fecha) <= date(now()))) as ultima_venta_a_fecha,             (SELECT date(fecha) FROM `existencia_x_cc` WHERE `id_existe`=(SELECT max(id_existe) FROM existencia_x_cc where tipo_mov IN (SELECT id_mov FROM movimientos_inventario where tipo = 1) AND articulos=idarticulo and centro_costo=" . $_SESSION['sede_centra'] . " and  tipo_contabilidad=1)) as ultima_entrada_fecha       FROM      articulo WHERE estado = 0 and  (SELECT g.control_inv FROM grupo AS g WHERE g.idgrupo = grupo) = 0     having existencias_a_fecha>0  ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['order_grid'];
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
         $this->idarticulo = $rs->fields[0] ;  
         $this->idarticulo = (string)$this->idarticulo;
         $this->existencias_a_fecha = $rs->fields[1] ;  
         $this->existencias_a_fecha = (strpos(strtolower($this->existencias_a_fecha), "e")) ? (float)$this->existencias_a_fecha : $this->existencias_a_fecha; 
         $this->existencias_a_fecha = (string)$this->existencias_a_fecha;
         $this->ventas = $rs->fields[2] ;  
         $this->ventas = (string)$this->ventas;
         $this->ultima_entrada_fecha = $rs->fields[3] ;  
         $this->ultima_venta_a_fecha = $rs->fields[4] ;  
         //----- lookup - idarticulo
         $this->look_idarticulo = $this->idarticulo; 
         $this->Lookup->lookup_idarticulo($this->look_idarticulo, $this->idarticulo) ; 
         $this->look_idarticulo = ($this->look_idarticulo == "&nbsp;") ? "" : $this->look_idarticulo; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['ventas_articulo']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['ventas_articulo']['contr_erro']='off';	
$momento_actual = date("Y-m-d");

if ($this->ultima_venta_a_fecha ==''){

	$momento_actual2 = date("Y-01-01");
	$ultima_venta=$momento_actual2;

}else{

	$ultima_venta=$this->ultima_venta_a_fecha ;

}



$dias	= (strtotime($ultima_venta)-strtotime($momento_actual))/86400;
$dias 	= abs($dias); $dias = floor($dias);

$this->dias_sin_mov =$dias;



$_SESSION['scriptcase']['ventas_articulo']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- idarticulo
   function NM_export_idarticulo()
   {
         $this->look_idarticulo = html_entity_decode($this->look_idarticulo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_idarticulo = strip_tags($this->look_idarticulo);
         if (!NM_is_utf8($this->look_idarticulo))
         {
             $this->look_idarticulo = sc_convert_encoding($this->look_idarticulo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_idarticulo = str_replace('<', '&lt;', $this->look_idarticulo);
         $this->look_idarticulo = str_replace('>', '&gt;', $this->look_idarticulo);
         $this->Texto_tag .= "<td>" . $this->look_idarticulo . "</td>\r\n";
   }
   //----- existencias_a_fecha
   function NM_export_existencias_a_fecha()
   {
         $this->existencias_a_fecha = html_entity_decode($this->existencias_a_fecha, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->existencias_a_fecha = strip_tags($this->existencias_a_fecha);
         if (!NM_is_utf8($this->existencias_a_fecha))
         {
             $this->existencias_a_fecha = sc_convert_encoding($this->existencias_a_fecha, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->existencias_a_fecha = str_replace('<', '&lt;', $this->existencias_a_fecha);
         $this->existencias_a_fecha = str_replace('>', '&gt;', $this->existencias_a_fecha);
         $this->Texto_tag .= "<td>" . $this->existencias_a_fecha . "</td>\r\n";
   }
   //----- ventas
   function NM_export_ventas()
   {
         $this->ventas = html_entity_decode($this->ventas, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ventas = strip_tags($this->ventas);
         if (!NM_is_utf8($this->ventas))
         {
             $this->ventas = sc_convert_encoding($this->ventas, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ventas = str_replace('<', '&lt;', $this->ventas);
         $this->ventas = str_replace('>', '&gt;', $this->ventas);
         $this->Texto_tag .= "<td>" . $this->ventas . "</td>\r\n";
   }
   //----- dias_sin_mov
   function NM_export_dias_sin_mov()
   {
         nmgp_Form_Num_Val($this->dias_sin_mov, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->dias_sin_mov))
         {
             $this->dias_sin_mov = sc_convert_encoding($this->dias_sin_mov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->dias_sin_mov = str_replace('<', '&lt;', $this->dias_sin_mov);
         $this->dias_sin_mov = str_replace('>', '&gt;', $this->dias_sin_mov);
         $this->Texto_tag .= "<td>" . $this->dias_sin_mov . "</td>\r\n";
   }
   //----- ultima_entrada_fecha
   function NM_export_ultima_entrada_fecha()
   {
         $this->ultima_entrada_fecha = html_entity_decode($this->ultima_entrada_fecha, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ultima_entrada_fecha = strip_tags($this->ultima_entrada_fecha);
         if (!NM_is_utf8($this->ultima_entrada_fecha))
         {
             $this->ultima_entrada_fecha = sc_convert_encoding($this->ultima_entrada_fecha, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ultima_entrada_fecha = str_replace('<', '&lt;', $this->ultima_entrada_fecha);
         $this->ultima_entrada_fecha = str_replace('>', '&gt;', $this->ultima_entrada_fecha);
         $this->Texto_tag .= "<td>" . $this->ultima_entrada_fecha . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['ventas_articulo'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Artículos de baja rotación  :: RTF</TITLE>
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
<form name="Fdown" method="get" action="ventas_articulo_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="ventas_articulo"> 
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

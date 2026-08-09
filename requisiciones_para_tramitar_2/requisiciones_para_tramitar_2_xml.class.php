<?php

class requisiciones_para_tramitar_2_xml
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['opcao'] = "";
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
      $this->Arquivo     .= "_requisiciones_para_tramitar_2";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "requisiciones_para_tramitar_2.xml";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_2']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_2']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['requisiciones_para_tramitar_2']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'on';
if (!isset($_SESSION['k'])) {$_SESSION['k'] = "";}
if (!isset($this->sc_temp_k)) {$this->sc_temp_k = (isset($_SESSION['k'])) ? $_SESSION['k'] : "";}
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['id_art_req'])) {$_SESSION['id_art_req'] = "";}
if (!isset($this->sc_temp_id_art_req)) {$this->sc_temp_id_art_req = (isset($_SESSION['id_art_req'])) ? $_SESSION['id_art_req'] : "";}
if (!isset($_SESSION['total_rechazado'])) {$_SESSION['total_rechazado'] = "";}
if (!isset($this->sc_temp_total_rechazado)) {$this->sc_temp_total_rechazado = (isset($_SESSION['total_rechazado'])) ? $_SESSION['total_rechazado'] : "";}
if (!isset($_SESSION['total_solicitado'])) {$_SESSION['total_solicitado'] = "";}
if (!isset($this->sc_temp_total_solicitado)) {$this->sc_temp_total_solicitado = (isset($_SESSION['total_solicitado'])) ? $_SESSION['total_solicitado'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
   $this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();
$this->sc_temp_total_solicitado = array();

$this->sc_temp_k=0;
$this->sc_temp_total_rechazado=array();

$this->sc_temp_id_art_req = array();









if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_total_solicitado)) {$_SESSION['total_solicitado'] = $this->sc_temp_total_solicitado;}
if (isset($this->sc_temp_total_rechazado)) {$_SESSION['total_rechazado'] = $this->sc_temp_total_rechazado;}
if (isset($this->sc_temp_id_art_req)) {$_SESSION['id_art_req'] = $this->sc_temp_id_art_req;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
if (isset($this->sc_temp_k)) {$_SESSION['k'] = $this->sc_temp_k;}
$_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT ref, grupo, subgrupo, nombre, unidad, marca, cantidad, SOLICITADO, ultimo_costo, mejorprecio, prov_mejor, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,5,'0') as ref,    kit_inventario,     articulo.estado,     grupo,     subgrupo,     articulo.nombre,     unidad,     marca,     articulo.cantidad,     cacteristicas,     centrocost,     iva,     ultimo_costo,     (select SUM(cantidad)  		from articulo_req INNER JOIN requisiciones ON idrequi=requisiciones.id where producto=idarticulo and bandera='E' ) AS SOLICITADO, mejorprecio, prov_mejor, tipo_art_restaurante  FROM   articulo     having SOLICITADO >0 AND centrocost=" . $_SESSION['usr_empresa'] . " and tipo_art_restaurante = 1   ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['order_grid'];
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<requisiciones_para_tramitar_2>\r\n";
         }
         else
         {
             $this->xml_registro = "<requisiciones_para_tramitar_2";
         }
         $this->ref = $rs->fields[0] ;  
         $this->grupo = $rs->fields[1] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[2] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->nombre = $rs->fields[3] ;  
         $this->unidad = $rs->fields[4] ;  
         $this->unidad = (string)$this->unidad;
         $this->marca = $rs->fields[5] ;  
         $this->marca = (string)$this->marca;
         $this->cantidad = $rs->fields[6] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->solicitado = $rs->fields[7] ;  
         $this->solicitado = (strpos(strtolower($this->solicitado), "e")) ? (float)$this->solicitado : $this->solicitado; 
         $this->solicitado = (string)$this->solicitado;
         $this->ultimo_costo = $rs->fields[8] ;  
         $this->ultimo_costo = (strpos(strtolower($this->ultimo_costo), "e")) ? (float)$this->ultimo_costo : $this->ultimo_costo; 
         $this->ultimo_costo = (string)$this->ultimo_costo;
         $this->mejorprecio = $rs->fields[9] ;  
         $this->mejorprecio = (strpos(strtolower($this->mejorprecio), "e")) ? (float)$this->mejorprecio : $this->mejorprecio; 
         $this->mejorprecio = (string)$this->mejorprecio;
         $this->prov_mejor = $rs->fields[10] ;  
         $this->prov_mejor = (string)$this->prov_mejor;
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - unidad
         $this->look_unidad = $this->unidad; 
         $this->Lookup->lookup_unidad($this->look_unidad, $this->unidad) ; 
         $this->look_unidad = ($this->look_unidad == "&nbsp;") ? "" : $this->look_unidad; 
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         //----- lookup - prov_mejor
         $this->look_prov_mejor = $this->prov_mejor; 
         $this->Lookup->lookup_prov_mejor($this->look_prov_mejor, $this->prov_mejor) ; 
         $this->look_prov_mejor = ($this->look_prov_mejor == "&nbsp;") ? "" : $this->look_prov_mejor; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'on';
   $_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro']='off';
$temporal="";
$this->rq ="";

 
      $nm_select = "select idrequi,(select cod from requisiciones where id=idrequi) from articulo_req where bandera='E' and producto = $this->idarticulo  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscod = array();
     if ($this->idarticulo !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dscod[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscod = false;
          $this->dscod_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$codigos = count($this->dscod );

for($x=0;$x<$codigos;$x++)
	{
	$temporal=$this->dscod[$x][1];
	$this->rq ="$temporal $this->rq ";
	}


$diferencia=($this->mejorprecio -$this->ultimo_costo )/$this->mejorprecio ;

if($diferencia > 0 )
	{
if($diferencia>0.20)
	{
	$this->NM_field_style["mejorprecio"] = "background-color:#ff0033;font-size:15px;color:#000000;font-family:arial;font-weight:sans-serif;";
	}
	}

if($diferencia < 0)
	{
if($diferencia<-0.20)
	{
	$this->NM_field_style["mejorprecio"] = "background-color:#66cc00;font-size:15px;color:#000000;font-family:arial;font-weight:sans-serif;";
	}
}
$_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</requisiciones_para_tramitar_2>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['embutida'])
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
   //----- ref
   function NM_export_ref()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ref))
         {
             $this->ref = sc_convert_encoding($this->ref, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <ref>" . $this->trata_dados($this->ref) . "</ref>\r\n";
         }
         else
         {
             $this->xml_registro .= " ref =\"" . $this->trata_dados($this->ref) . "\"";
         }
   }
   //----- grupo
   function NM_export_grupo()
   {
         nmgp_Form_Num_Val($this->look_grupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_grupo))
         {
             $this->look_grupo = sc_convert_encoding($this->look_grupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <grupo>" . $this->trata_dados($this->look_grupo) . "</grupo>\r\n";
         }
         else
         {
             $this->xml_registro .= " grupo =\"" . $this->trata_dados($this->look_grupo) . "\"";
         }
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         nmgp_Form_Num_Val($this->look_subgrupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_subgrupo))
         {
             $this->look_subgrupo = sc_convert_encoding($this->look_subgrupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <subgrupo>" . $this->trata_dados($this->look_subgrupo) . "</subgrupo>\r\n";
         }
         else
         {
             $this->xml_registro .= " subgrupo =\"" . $this->trata_dados($this->look_subgrupo) . "\"";
         }
   }
   //----- nombre
   function NM_export_nombre()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nombre))
         {
             $this->nombre = sc_convert_encoding($this->nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <nombre>" . $this->trata_dados($this->nombre) . "</nombre>\r\n";
         }
         else
         {
             $this->xml_registro .= " nombre =\"" . $this->trata_dados($this->nombre) . "\"";
         }
   }
   //----- unidad
   function NM_export_unidad()
   {
         nmgp_Form_Num_Val($this->look_unidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_unidad))
         {
             $this->look_unidad = sc_convert_encoding($this->look_unidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <unidad>" . $this->trata_dados($this->look_unidad) . "</unidad>\r\n";
         }
         else
         {
             $this->xml_registro .= " unidad =\"" . $this->trata_dados($this->look_unidad) . "\"";
         }
   }
   //----- marca
   function NM_export_marca()
   {
         nmgp_Form_Num_Val($this->look_marca, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_marca))
         {
             $this->look_marca = sc_convert_encoding($this->look_marca, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <marca>" . $this->trata_dados($this->look_marca) . "</marca>\r\n";
         }
         else
         {
             $this->xml_registro .= " marca =\"" . $this->trata_dados($this->look_marca) . "\"";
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
   //----- solicitado
   function NM_export_solicitado()
   {
         nmgp_Form_Num_Val($this->solicitado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->solicitado))
         {
             $this->solicitado = sc_convert_encoding($this->solicitado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <solicitado>" . $this->trata_dados($this->solicitado) . "</solicitado>\r\n";
         }
         else
         {
             $this->xml_registro .= " solicitado =\"" . $this->trata_dados($this->solicitado) . "\"";
         }
   }
   //----- ultimo_costo
   function NM_export_ultimo_costo()
   {
         nmgp_Form_Num_Val($this->ultimo_costo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ultimo_costo))
         {
             $this->ultimo_costo = sc_convert_encoding($this->ultimo_costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <ultimo_costo>" . $this->trata_dados($this->ultimo_costo) . "</ultimo_costo>\r\n";
         }
         else
         {
             $this->xml_registro .= " ultimo_costo =\"" . $this->trata_dados($this->ultimo_costo) . "\"";
         }
   }
   //----- mejorprecio
   function NM_export_mejorprecio()
   {
         nmgp_Form_Num_Val($this->mejorprecio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->mejorprecio))
         {
             $this->mejorprecio = sc_convert_encoding($this->mejorprecio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <mejorprecio>" . $this->trata_dados($this->mejorprecio) . "</mejorprecio>\r\n";
         }
         else
         {
             $this->xml_registro .= " mejorprecio =\"" . $this->trata_dados($this->mejorprecio) . "\"";
         }
   }
   //----- prov_mejor
   function NM_export_prov_mejor()
   {
         nmgp_Form_Num_Val($this->look_prov_mejor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_prov_mejor))
         {
             $this->look_prov_mejor = sc_convert_encoding($this->look_prov_mejor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <prov_mejor>" . $this->trata_dados($this->look_prov_mejor) . "</prov_mejor>\r\n";
         }
         else
         {
             $this->xml_registro .= " prov_mejor =\"" . $this->trata_dados($this->look_prov_mejor) . "\"";
         }
   }
   //----- rq
   function NM_export_rq()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->rq))
         {
             $this->rq = sc_convert_encoding($this->rq, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->New_Format)
         {
             $this->xml_registro .= " <rq>" . $this->trata_dados($this->rq) . "</rq>\r\n";
         }
         else
         {
             $this->xml_registro .= " rq =\"" . $this->trata_dados($this->rq) . "\"";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['requisiciones_para_tramitar_2'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>PLANEAR COMPRA :: XML</TITLE>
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
<form name="Fdown" method="get" action="requisiciones_para_tramitar_2_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="requisiciones_para_tramitar_2"> 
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
function actualizar_bandera($articuloprod, $codigoc)
{
$_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'on';
   
$_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro']='off';
			
 
      $nm_select = "select idrequi,id,centrocosto from articulo_req where bandera='E' and producto = $articuloprod"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsreqarticulo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsreqarticulo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsreqarticulo = false;
          $this->dsreqarticulo_erro = $this->Db->ErrorMsg();
      } 
;


			$codigosid = count($this->dsreqarticulo );
			
			for($y=0;$y<$codigosid;$y++)
				{
				 
				$temporal=$this->dsreqarticulo[$y][0];
				$tmpid=$this->dsreqarticulo[$y][1];
				
				if($temporal<>0)
					{
					
     $nm_select = "UPDATE articulo_req SET bandera='$codigoc',contadorbandera=0  						WHERE id=$tmpid"; 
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
				
					
     $nm_select = "UPDATE requisiciones SET estado=3  						WHERE id = $temporal"; 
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
				
				
				}
$_SESSION['scriptcase']['requisiciones_para_tramitar_2']['contr_erro'] = 'off';
}
}

?>

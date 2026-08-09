<?php

class grid_relacion_existencia_rtf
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
      $this->Arquivo   .= "_grid_relacion_existencia";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_relacion_existencia.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_relacion_existencia']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_relacion_existencia']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_relacion_existencia']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['consulta'])) {$_SESSION['consulta'] = "";}
if (!isset($this->sc_temp_consulta)) {$this->sc_temp_consulta = (isset($_SESSION['consulta'])) ? $_SESSION['consulta'] : "";}
if (!isset($_SESSION['subgrupo'])) {$_SESSION['subgrupo'] = "";}
if (!isset($this->sc_temp_subgrupo)) {$this->sc_temp_subgrupo = (isset($_SESSION['subgrupo'])) ? $_SESSION['subgrupo'] : "";}
if (!isset($_SESSION['grupo'])) {$_SESSION['grupo'] = "";}
if (!isset($this->sc_temp_grupo)) {$this->sc_temp_grupo = (isset($_SESSION['grupo'])) ? $_SESSION['grupo'] : "";}
 $_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro']='off';
$banderagrupo=0;
$banderasubgrupo=0;
$vargrupo=$this->sc_temp_grupo;
$varsubgrupo=$this->sc_temp_subgrupo;

if ($vargrupo>0){
	$banderagrupo=1;
	
}
	

if ($varsubgrupo>0){
	$banderasubgrupo=1;
	
}
	
	
if ($banderagrupo==1 and $banderasubgrupo==1){
	$this->sc_temp_consulta=" centrocost=$this->sc_temp_usr_empresa and tipo_art_restaurante != 2 and grupo=$vargrupo and subgrupo=$varsubgrupo and cantidad > 0";
}
		
if ($banderagrupo==1 and $banderasubgrupo==0){
	$this->sc_temp_consulta=" centrocost=$this->sc_temp_usr_empresa and tipo_art_restaurante != 2 and grupo=$vargrupo and cantidad > 0";
}
		

if ($banderagrupo==0 and $banderasubgrupo==0){
		$this->sc_temp_consulta=" centrocost=$this->sc_temp_usr_empresa and tipo_art_restaurante != 2 and cantidad > 0";
}






if (isset($this->sc_temp_grupo)) {$_SESSION['grupo'] = $this->sc_temp_grupo;}
if (isset($this->sc_temp_subgrupo)) {$_SESSION['subgrupo'] = $this->sc_temp_subgrupo;}
if (isset($this->sc_temp_consulta)) {$_SESSION['consulta'] = $this->sc_temp_consulta;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['referencia_anter'])) ? $this->New_label['referencia_anter'] : "Ref."; 
          if ($Cada_col == "referencia_anter" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
          if ($Cada_col == "nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['parte_numero'])) ? $this->New_label['parte_numero'] : "Parte Numero"; 
          if ($Cada_col == "parte_numero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo"; 
          if ($Cada_col == "grupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subgrupo"; 
          if ($Cada_col == "subgrupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
          if ($Cada_col == "marca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cp'])) ? $this->New_label['cp'] : "Costo"; 
          if ($Cada_col == "cp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "Cant"; 
          if ($Cada_col == "cant" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total'])) ? $this->New_label['total'] : "Total"; 
          if ($Cada_col == "total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->nombre = $Busca_temp['nombre']; 
          $tmp_pos = strpos($this->nombre, "##@@");
          if ($tmp_pos !== false && !is_array($this->nombre))
          {
              $this->nombre = substr($this->nombre, 0, $tmp_pos);
          }
          $this->parte_numero = $Busca_temp['parte_numero']; 
          $tmp_pos = strpos($this->parte_numero, "##@@");
          if ($tmp_pos !== false && !is_array($this->parte_numero))
          {
              $this->parte_numero = substr($this->parte_numero, 0, $tmp_pos);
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
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT referencia_anter, nombre, parte_numero, grupo, subgrupo, marca, cp, cant, idarticulo from (SELECT      idarticulo,     referencia_anter,     nombre,     parte_numero,     grupo,     subgrupo,     marca,     (select costo_promedioinv from inv_costopromedio where art=idarticulo and ccosto=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and date(fecha) <='" . $_SESSION['infec'] . "'order by fecha DESC LIMIT 1) as cp,     (select SUM(cantidad) from existencia_x_cc where articulos=idarticulo and centro_costo=" . $_SESSION['in_centro'] . " and  tipo_contabilidad=1 and  date(fecha) <='" . $_SESSION['infec'] . "') as cant  FROM      articulo where " . $_SESSION['consulta'] . "  ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      if (!$rs->EOF)
      {
         $this->referencia_anter = $rs->fields[0] ;  
         $this->referencia_anter = (string)$this->referencia_anter;
         $this->nombre = $rs->fields[1] ;  
         $this->parte_numero = $rs->fields[2] ;  
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->marca = $rs->fields[5] ;  
         $this->marca = (string)$this->marca;
         $this->cp = $rs->fields[6] ;  
         $this->cp = (strpos(strtolower($this->cp), "e")) ? (float)$this->cp : $this->cp; 
         $this->cp = (string)$this->cp;
         $this->cant = $rs->fields[7] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->idarticulo = $rs->fields[8] ;  
         $this->idarticulo = (string)$this->idarticulo;
   $_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->referencia_anter = $rs->fields[0] ;  
         $this->referencia_anter = (string)$this->referencia_anter;
         $this->nombre = $rs->fields[1] ;  
         $this->parte_numero = $rs->fields[2] ;  
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->marca = $rs->fields[5] ;  
         $this->marca = (string)$this->marca;
         $this->cp = $rs->fields[6] ;  
         $this->cp = (strpos(strtolower($this->cp), "e")) ? (float)$this->cp : $this->cp; 
         $this->cp = (string)$this->cp;
         $this->cant = $rs->fields[7] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->idarticulo = $rs->fields[8] ;  
         $this->idarticulo = (string)$this->idarticulo;
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro']='off';

$this->total =$this->cp *$this->cant ;
$_SESSION['scriptcase']['grid_relacion_existencia']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['field_order'] as $Cada_col)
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
      $rs->Close();
   }
   //----- referencia_anter
   function NM_export_referencia_anter()
   {
         $this->referencia_anter = html_entity_decode($this->referencia_anter, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->referencia_anter = strip_tags($this->referencia_anter);
         if (!NM_is_utf8($this->referencia_anter))
         {
             $this->referencia_anter = sc_convert_encoding($this->referencia_anter, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->referencia_anter = str_replace('<', '&lt;', $this->referencia_anter);
         $this->referencia_anter = str_replace('>', '&gt;', $this->referencia_anter);
         $this->Texto_tag .= "<td>" . $this->referencia_anter . "</td>\r\n";
   }
   //----- nombre
   function NM_export_nombre()
   {
         $this->nombre = html_entity_decode($this->nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre = strip_tags($this->nombre);
         if (!NM_is_utf8($this->nombre))
         {
             $this->nombre = sc_convert_encoding($this->nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nombre = str_replace('<', '&lt;', $this->nombre);
         $this->nombre = str_replace('>', '&gt;', $this->nombre);
         $this->Texto_tag .= "<td>" . $this->nombre . "</td>\r\n";
   }
   //----- parte_numero
   function NM_export_parte_numero()
   {
         $this->parte_numero = html_entity_decode($this->parte_numero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->parte_numero = strip_tags($this->parte_numero);
         if (!NM_is_utf8($this->parte_numero))
         {
             $this->parte_numero = sc_convert_encoding($this->parte_numero, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->parte_numero = str_replace('<', '&lt;', $this->parte_numero);
         $this->parte_numero = str_replace('>', '&gt;', $this->parte_numero);
         $this->Texto_tag .= "<td>" . $this->parte_numero . "</td>\r\n";
   }
   //----- grupo
   function NM_export_grupo()
   {
         nmgp_Form_Num_Val($this->look_grupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_grupo))
         {
             $this->look_grupo = sc_convert_encoding($this->look_grupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_grupo = str_replace('<', '&lt;', $this->look_grupo);
         $this->look_grupo = str_replace('>', '&gt;', $this->look_grupo);
         $this->Texto_tag .= "<td>" . $this->look_grupo . "</td>\r\n";
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         nmgp_Form_Num_Val($this->look_subgrupo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_subgrupo))
         {
             $this->look_subgrupo = sc_convert_encoding($this->look_subgrupo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_subgrupo = str_replace('<', '&lt;', $this->look_subgrupo);
         $this->look_subgrupo = str_replace('>', '&gt;', $this->look_subgrupo);
         $this->Texto_tag .= "<td>" . $this->look_subgrupo . "</td>\r\n";
   }
   //----- marca
   function NM_export_marca()
   {
         nmgp_Form_Num_Val($this->look_marca, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_marca))
         {
             $this->look_marca = sc_convert_encoding($this->look_marca, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_marca = str_replace('<', '&lt;', $this->look_marca);
         $this->look_marca = str_replace('>', '&gt;', $this->look_marca);
         $this->Texto_tag .= "<td>" . $this->look_marca . "</td>\r\n";
   }
   //----- cp
   function NM_export_cp()
   {
         nmgp_Form_Num_Val($this->cp, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->cp))
         {
             $this->cp = sc_convert_encoding($this->cp, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cp = str_replace('<', '&lt;', $this->cp);
         $this->cp = str_replace('>', '&gt;', $this->cp);
         $this->Texto_tag .= "<td>" . $this->cp . "</td>\r\n";
   }
   //----- cant
   function NM_export_cant()
   {
         nmgp_Form_Num_Val($this->cant, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->cant))
         {
             $this->cant = sc_convert_encoding($this->cant, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cant = str_replace('<', '&lt;', $this->cant);
         $this->cant = str_replace('>', '&gt;', $this->cant);
         $this->Texto_tag .= "<td>" . $this->cant . "</td>\r\n";
   }
   //----- total
   function NM_export_total()
   {
         nmgp_Form_Num_Val($this->total, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->total))
         {
             $this->total = sc_convert_encoding($this->total, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->total = str_replace('<', '&lt;', $this->total);
         $this->total = str_replace('>', '&gt;', $this->total);
         $this->Texto_tag .= "<td>" . $this->total . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_relacion_existencia'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Relación de Existencia :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_relacion_existencia_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_relacion_existencia"> 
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

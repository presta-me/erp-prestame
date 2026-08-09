<?php

class grid_oc_x_ingresar_rtf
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
                   nm_limpa_str_grid_oc_x_ingresar($cadapar[1]);
                   nm_protect_num_grid_oc_x_ingresar($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_oc_x_ingresar']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($entrada_soli)) 
      {
          $_SESSION['entrada_soli'] = $entrada_soli;
          nm_limpa_str_grid_oc_x_ingresar($_SESSION["entrada_soli"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_grid_oc_x_ingresar($_SESSION["usr_login"]);
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_grid_oc_x_ingresar($_SESSION["sqlcc"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_grid_oc_x_ingresar($_SESSION["usr_centrocostos"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_oc_x_ingresar_total.class.php"); 
      $this->Tot      = new grid_oc_x_ingresar_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['tot_geral'][1];
          $this->sum_total = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['tot_geral'][2];
          $this->sum_saldo_credito = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['tot_geral'][3];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_oc_x_ingresar']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_oc_x_ingresar";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_oc_x_ingresar.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_oc_x_ingresar']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_oc_x_ingresar']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_oc_x_ingresar']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['campos_busca'];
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
          $this->fecha_facturap = $Busca_temp['fecha_facturap']; 
          $tmp_pos = strpos($this->fecha_facturap, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_facturap))
          {
              $this->fecha_facturap = substr($this->fecha_facturap, 0, $tmp_pos);
          }
          $this->fecha_facturap_2 = $Busca_temp['fecha_facturap_input_2']; 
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
          $this->factura_proveedor = $Busca_temp['factura_proveedor']; 
          $tmp_pos = strpos($this->factura_proveedor, "##@@");
          if ($tmp_pos !== false && !is_array($this->factura_proveedor))
          {
              $this->factura_proveedor = substr($this->factura_proveedor, 0, $tmp_pos);
          }
          $this->serial = $Busca_temp['serial']; 
          $tmp_pos = strpos($this->serial, "##@@");
          if ($tmp_pos !== false && !is_array($this->serial))
          {
              $this->serial = substr($this->serial, 0, $tmp_pos);
          }
          $this->doc_equivalente = $Busca_temp['doc_equivalente']; 
          $tmp_pos = strpos($this->doc_equivalente, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_equivalente))
          {
              $this->doc_equivalente = substr($this->doc_equivalente, 0, $tmp_pos);
          }
          $this->cuenta = $Busca_temp['cuenta']; 
          $tmp_pos = strpos($this->cuenta, "##@@");
          if ($tmp_pos !== false && !is_array($this->cuenta))
          {
              $this->cuenta = substr($this->cuenta, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_centrocostos'])) {$_SESSION['usr_centrocostos'] = "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($_SESSION['sqlcc'])) {$_SESSION['sqlcc'] = "";}
if (!isset($this->sc_temp_sqlcc)) {$this->sc_temp_sqlcc = (isset($_SESSION['sqlcc'])) ? $_SESSION['sqlcc'] : "";}
if (!isset($_SESSION['entrada_soli'])) {$_SESSION['entrada_soli'] = "";}
if (!isset($this->sc_temp_entrada_soli)) {$this->sc_temp_entrada_soli = (isset($_SESSION['entrada_soli'])) ? $_SESSION['entrada_soli'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<script rel="stylesheet" src="<?php echo sc_url_library('prj', 'estilos', 'js/loading.js'); ?>"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<?php
?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" />
<style>
	.badge-info {
		background-color: #659be0 !important;
	}
</style>

<style>
	.css_toolbar_obj {
		height: 38px;
	}

	.scButton_default {
		height: 26px;
	}
	.scButton_disabled {
		height: 26px;

	}


</style>
<?php


 
      $nm_select = "SELECT group_id FROM sec_users_groups WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsu = array();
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
                        $this->dsu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsu = false;
          $this->dsu_erro = $this->Db->ErrorMsg();
      } 
;
$gru=$this->dsu[0][0];

if($gru==1){
	$this->sc_temp_entrada_soli='';
}else{
	$sub=$this->sc_temp_sqlcc;
	if($sub !=''){
		$this->sc_temp_entrada_soli=" and ofsolicita=$this->sc_temp_usr_centrocostos";
	}else{
		$this->sc_temp_entrada_soli=$sub;
	}

}
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_entrada_soli)) {$_SESSION['entrada_soli'] = $this->sc_temp_entrada_soli;}
if (isset($this->sc_temp_sqlcc)) {$_SESSION['sqlcc'] = $this->sc_temp_sqlcc;}
if (isset($this->sc_temp_usr_centrocostos)) {$_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['serial'])) ? $this->New_label['serial'] : "Documento"; 
          if ($Cada_col == "serial" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ofsolicita'])) ? $this->New_label['ofsolicita'] : "Sede"; 
          if ($Cada_col == "ofsolicita" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cuenta'])) ? $this->New_label['cuenta'] : "P. Contable"; 
          if ($Cada_col == "cuenta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['fechacausacion'])) ? $this->New_label['fechacausacion'] : "F. Causación"; 
          if ($Cada_col == "fechacausacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pedido'])) ? $this->New_label['pedido'] : "Pedido"; 
          if ($Cada_col == "pedido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['factura_proveedor'])) ? $this->New_label['factura_proveedor'] : "Factura"; 
          if ($Cada_col == "factura_proveedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_facturap'])) ? $this->New_label['fecha_facturap'] : "F. Factura"; 
          if ($Cada_col == "fecha_facturap" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['saldo_credito'])) ? $this->New_label['saldo_credito'] : "Saldo"; 
          if ($Cada_col == "saldo_credito" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuariocausacion'])) ? $this->New_label['usuariocausacion'] : "Usuario"; 
          if ($Cada_col == "usuariocausacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ver_causa'])) ? $this->New_label['ver_causa'] : "Doc."; 
          if ($Cada_col == "ver_causa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['anexos'])) ? $this->New_label['anexos'] : "Anexos"; 
          if ($Cada_col == "anexos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['imprimir_ticket'])) ? $this->New_label['imprimir_ticket'] : ""; 
          if ($Cada_col == "imprimir_ticket" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gen_etiquet'])) ? $this->New_label['gen_etiquet'] : "Info. Etiquetas"; 
          if ($Cada_col == "gen_etiquet" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['anular'])) ? $this->New_label['anular'] : "Anular"; 
          if ($Cada_col == "anular" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ccostos'])) ? $this->New_label['ccostos'] : "Centro de Costo"; 
          if ($Cada_col == "ccostos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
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
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, str_replace (convert(char(10),fechacausacion,102), '.', '-') + ' ' + convert(char(8),fechacausacion,20), pedido, proveedorid, factura_proveedor, str_replace (convert(char(10),fecha_facturap,102), '.', '-') + ' ' + convert(char(8),fecha_facturap,20), total, saldo_credito, usuariocausacion, ccostos, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20), state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, fechacausacion, pedido, proveedorid, factura_proveedor, fecha_facturap, total, saldo_credito, usuariocausacion, ccostos, fecha, fecha_limite, state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, convert(char(23),fechacausacion,121), pedido, proveedorid, factura_proveedor, convert(char(23),fecha_facturap,121), total, saldo_credito, usuariocausacion, ccostos, convert(char(23),fecha,121), convert(char(23),fecha_limite,121), state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, fechacausacion, pedido, proveedorid, factura_proveedor, fecha_facturap, total, saldo_credito, usuariocausacion, ccostos, fecha, fecha_limite, state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, EXTEND(fechacausacion, YEAR TO FRACTION), pedido, proveedorid, factura_proveedor, EXTEND(fecha_facturap, YEAR TO DAY), total, saldo_credito, usuariocausacion, ccostos, EXTEND(fecha, YEAR TO DAY), EXTEND(fecha_limite, YEAR TO DAY), state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, serial, ofsolicita, cuenta, subcentro, fechacausacion, pedido, proveedorid, factura_proveedor, fecha_facturap, total, saldo_credito, usuariocausacion, ccostos, fecha, fecha_limite, state, band_doc_soporte, tipo_mov from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['order_grid'];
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
         $this->id = $rs->fields[0] ;  
         $this->id = (string)$this->id;
         $this->serial = $rs->fields[1] ;  
         $this->ofsolicita = $rs->fields[2] ;  
         $this->ofsolicita = (string)$this->ofsolicita;
         $this->cuenta = $rs->fields[3] ;  
         $this->cuenta = (string)$this->cuenta;
         $this->subcentro = $rs->fields[4] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fechacausacion = $rs->fields[5] ;  
         $this->pedido = $rs->fields[6] ;  
         $this->pedido = (string)$this->pedido;
         $this->proveedorid = $rs->fields[7] ;  
         $this->proveedorid = (string)$this->proveedorid;
         $this->factura_proveedor = $rs->fields[8] ;  
         $this->fecha_facturap = $rs->fields[9] ;  
         $this->total = $rs->fields[10] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (string)$this->total;
         $this->saldo_credito = $rs->fields[11] ;  
         $this->saldo_credito =  str_replace(",", ".", $this->saldo_credito);
         $this->saldo_credito = (string)$this->saldo_credito;
         $this->usuariocausacion = $rs->fields[12] ;  
         $this->ccostos = $rs->fields[13] ;  
         $this->ccostos = (string)$this->ccostos;
         $this->fecha = $rs->fields[14] ;  
         $this->fecha_limite = $rs->fields[15] ;  
         $this->state = $rs->fields[16] ;  
         $this->state = (string)$this->state;
         $this->band_doc_soporte = $rs->fields[17] ;  
         $this->band_doc_soporte = (string)$this->band_doc_soporte;
         $this->tipo_mov = $rs->fields[18] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
   $_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'off';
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
         $this->id = $rs->fields[0] ;  
         $this->id = (string)$this->id;
         $this->serial = $rs->fields[1] ;  
         $this->ofsolicita = $rs->fields[2] ;  
         $this->ofsolicita = (string)$this->ofsolicita;
         $this->cuenta = $rs->fields[3] ;  
         $this->cuenta = (string)$this->cuenta;
         $this->subcentro = $rs->fields[4] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fechacausacion = $rs->fields[5] ;  
         $this->pedido = $rs->fields[6] ;  
         $this->pedido = (string)$this->pedido;
         $this->proveedorid = $rs->fields[7] ;  
         $this->proveedorid = (string)$this->proveedorid;
         $this->factura_proveedor = $rs->fields[8] ;  
         $this->fecha_facturap = $rs->fields[9] ;  
         $this->total = $rs->fields[10] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (string)$this->total;
         $this->saldo_credito = $rs->fields[11] ;  
         $this->saldo_credito =  str_replace(",", ".", $this->saldo_credito);
         $this->saldo_credito = (string)$this->saldo_credito;
         $this->usuariocausacion = $rs->fields[12] ;  
         $this->ccostos = $rs->fields[13] ;  
         $this->ccostos = (string)$this->ccostos;
         $this->fecha = $rs->fields[14] ;  
         $this->fecha_limite = $rs->fields[15] ;  
         $this->state = $rs->fields[16] ;  
         $this->state = (string)$this->state;
         $this->band_doc_soporte = $rs->fields[17] ;  
         $this->band_doc_soporte = (string)$this->band_doc_soporte;
         $this->tipo_mov = $rs->fields[18] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         //----- lookup - ofsolicita
         $this->look_ofsolicita = $this->ofsolicita; 
         $this->Lookup->lookup_ofsolicita($this->look_ofsolicita, $this->ofsolicita) ; 
         $this->look_ofsolicita = ($this->look_ofsolicita == "&nbsp;") ? "" : $this->look_ofsolicita; 
         //----- lookup - cuenta
         $this->look_cuenta = $this->cuenta; 
         $this->Lookup->lookup_cuenta($this->look_cuenta, $this->cuenta) ; 
         $this->look_cuenta = ($this->look_cuenta == "&nbsp;") ? "" : $this->look_cuenta; 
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
         //----- lookup - ccostos
         $this->look_ccostos = $this->ccostos; 
         $this->Lookup->lookup_ccostos($this->look_ccostos, $this->ccostos) ; 
         $this->look_ccostos = ($this->look_ccostos == "&nbsp;") ? "" : $this->look_ccostos; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro']='off';

$this->imprimir_ticket  = "<a href=\"javascript:void%200\" onclick=\"imprimir_ticket_causacion(".$this->id .")\" > <img src='../_lib/img/scriptcase__NM__ico__NM__receipt_printer_24.png' border = '0' Title='Imprimir tirilla'/></a>";



if(($this->state  == 1) and (floor(($this->total *100)/100) == floor(($this->saldo_credito *100)/100)) and $this->tipo_mov ==0 and $this->band_doc_soporte ==0){
	$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id  . "*scout" . "tipo*scin" . "1" . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Anular Causación";
$this->Ini->link_anular_hint = str_replace("'", "?&?'", $this->Ini->link_anular_hint);
$this->Ini->link_anular_target = "modal";
$this->Ini->link_anular_pos = "";
$this->Ini->link_anular_alt = "440";
$this->Ini->link_anular_larg = "630";
;
	$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' border = '0' Title='Anular Causación'/>";
}else{
	if(($this->state  == 1) and (floor(($this->total *100)/100) != floor(($this->saldo_credito *100)/100)) and $this->tipo_mov ==0 
	   and $this->band_doc_soporte ==0){
		 
      $nm_select = "SELECT COALESCE(anticipo,0) FROM _tmp_orden_compra as t WHERE anticipo>0 and id=$this->id  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsa = array();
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
                        $this->dsa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsa = false;
          $this->dsa_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		$v_anti=$this->dsa[0][0];
		if($v_anti >0){
			$this->Ini->link_anular_apl_or = 'control_anulacion_all';
$this->Ini->link_anular_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_anulacion_all') . "/";
$this->Ini->link_anular_apl = str_replace("'", "?&?'", $this->Ini->link_anular_apl);
$this->Ini->link_anular_parms = "id_doc*scin" . $this->id  . "*scout" . "tipo*scin" . "1" . "*scout";
$this->Ini->link_anular_parms = str_replace("'", "?&?'", $this->Ini->link_anular_parms);
$this->Ini->link_anular_hint = "Anular Causación";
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
	}else{
		$imagen = "style=\"opacity:0.3\"";
		$this->anular  = "<img src='../_lib/img/scriptcase__NM__ico__NM__delete2_24.png' $imagen border = '0' />";
	}
}

 
      $nm_select = "select count(id) from fotos_causacion where id_causacion=$this->id  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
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

$arch=$this->dsf[0][0];

if($arch > 0){
	$this->NM_field_style["anexos"] = "background-color:#81f7be;";
}

$this->anexos  = '<span class="badge badge-info"> '.$arch.' </span>';
$_SESSION['scriptcase']['grid_oc_x_ingresar']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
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
   //----- serial
   function NM_export_serial()
   {
         $this->serial = html_entity_decode($this->serial, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->serial = strip_tags($this->serial);
         $this->serial = NM_charset_to_utf8($this->serial);
         $this->serial = str_replace('<', '&lt;', $this->serial);
         $this->serial = str_replace('>', '&gt;', $this->serial);
         $this->Texto_tag .= "<td>" . $this->serial . "</td>\r\n";
   }
   //----- ofsolicita
   function NM_export_ofsolicita()
   {
         nmgp_Form_Num_Val($this->look_ofsolicita, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_ofsolicita = NM_charset_to_utf8($this->look_ofsolicita);
         $this->look_ofsolicita = str_replace('<', '&lt;', $this->look_ofsolicita);
         $this->look_ofsolicita = str_replace('>', '&gt;', $this->look_ofsolicita);
         $this->Texto_tag .= "<td>" . $this->look_ofsolicita . "</td>\r\n";
   }
   //----- cuenta
   function NM_export_cuenta()
   {
         nmgp_Form_Num_Val($this->look_cuenta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_cuenta = NM_charset_to_utf8($this->look_cuenta);
         $this->look_cuenta = str_replace('<', '&lt;', $this->look_cuenta);
         $this->look_cuenta = str_replace('>', '&gt;', $this->look_cuenta);
         $this->Texto_tag .= "<td>" . $this->look_cuenta . "</td>\r\n";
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
   //----- fechacausacion
   function NM_export_fechacausacion()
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
         $this->fechacausacion = NM_charset_to_utf8($this->fechacausacion);
         $this->fechacausacion = str_replace('<', '&lt;', $this->fechacausacion);
         $this->fechacausacion = str_replace('>', '&gt;', $this->fechacausacion);
         $this->Texto_tag .= "<td>" . $this->fechacausacion . "</td>\r\n";
   }
   //----- pedido
   function NM_export_pedido()
   {
         $this->look_pedido = html_entity_decode($this->look_pedido, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_pedido = strip_tags($this->look_pedido);
         $this->look_pedido = NM_charset_to_utf8($this->look_pedido);
         $this->look_pedido = str_replace('<', '&lt;', $this->look_pedido);
         $this->look_pedido = str_replace('>', '&gt;', $this->look_pedido);
         $this->Texto_tag .= "<td>" . $this->look_pedido . "</td>\r\n";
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
   //----- factura_proveedor
   function NM_export_factura_proveedor()
   {
         $this->factura_proveedor = html_entity_decode($this->factura_proveedor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura_proveedor = strip_tags($this->factura_proveedor);
         $this->factura_proveedor = NM_charset_to_utf8($this->factura_proveedor);
         $this->factura_proveedor = str_replace('<', '&lt;', $this->factura_proveedor);
         $this->factura_proveedor = str_replace('>', '&gt;', $this->factura_proveedor);
         $this->Texto_tag .= "<td>" . $this->factura_proveedor . "</td>\r\n";
   }
   //----- fecha_facturap
   function NM_export_fecha_facturap()
   {
             $conteudo_x =  $this->fecha_facturap;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_facturap, "YYYY-MM-DD  ");
                 $this->fecha_facturap = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_facturap = NM_charset_to_utf8($this->fecha_facturap);
         $this->fecha_facturap = str_replace('<', '&lt;', $this->fecha_facturap);
         $this->fecha_facturap = str_replace('>', '&gt;', $this->fecha_facturap);
         $this->Texto_tag .= "<td>" . $this->fecha_facturap . "</td>\r\n";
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
   //----- saldo_credito
   function NM_export_saldo_credito()
   {
             nmgp_Form_Num_Val($this->saldo_credito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->saldo_credito = NM_charset_to_utf8($this->saldo_credito);
         $this->saldo_credito = str_replace('<', '&lt;', $this->saldo_credito);
         $this->saldo_credito = str_replace('>', '&gt;', $this->saldo_credito);
         $this->Texto_tag .= "<td>" . $this->saldo_credito . "</td>\r\n";
   }
   //----- usuariocausacion
   function NM_export_usuariocausacion()
   {
         $this->usuariocausacion = html_entity_decode($this->usuariocausacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuariocausacion = strip_tags($this->usuariocausacion);
         $this->usuariocausacion = NM_charset_to_utf8($this->usuariocausacion);
         $this->usuariocausacion = str_replace('<', '&lt;', $this->usuariocausacion);
         $this->usuariocausacion = str_replace('>', '&gt;', $this->usuariocausacion);
         $this->Texto_tag .= "<td>" . $this->usuariocausacion . "</td>\r\n";
   }
   //----- ver_causa
   function NM_export_ver_causa()
   {
         $this->ver_causa = NM_charset_to_utf8($this->ver_causa);
         $this->ver_causa = str_replace('<', '&lt;', $this->ver_causa);
         $this->ver_causa = str_replace('>', '&gt;', $this->ver_causa);
         $this->Texto_tag .= "<td>" . $this->ver_causa . "</td>\r\n";
   }
   //----- anexos
   function NM_export_anexos()
   {
         $this->anexos = html_entity_decode($this->anexos, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->anexos = strip_tags($this->anexos);
         $this->anexos = NM_charset_to_utf8($this->anexos);
         $this->anexos = str_replace('<', '&lt;', $this->anexos);
         $this->anexos = str_replace('>', '&gt;', $this->anexos);
         $this->Texto_tag .= "<td>" . $this->anexos . "</td>\r\n";
   }
   //----- imprimir_ticket
   function NM_export_imprimir_ticket()
   {
         $this->imprimir_ticket = html_entity_decode($this->imprimir_ticket, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->imprimir_ticket = strip_tags($this->imprimir_ticket);
         $this->imprimir_ticket = NM_charset_to_utf8($this->imprimir_ticket);
         $this->imprimir_ticket = str_replace('<', '&lt;', $this->imprimir_ticket);
         $this->imprimir_ticket = str_replace('>', '&gt;', $this->imprimir_ticket);
         $this->Texto_tag .= "<td>" . $this->imprimir_ticket . "</td>\r\n";
   }
   //----- gen_etiquet
   function NM_export_gen_etiquet()
   {
         $this->gen_etiquet = NM_charset_to_utf8($this->gen_etiquet);
         $this->gen_etiquet = str_replace('<', '&lt;', $this->gen_etiquet);
         $this->gen_etiquet = str_replace('>', '&gt;', $this->gen_etiquet);
         $this->Texto_tag .= "<td>" . $this->gen_etiquet . "</td>\r\n";
   }
   //----- anular
   function NM_export_anular()
   {
         $this->anular = html_entity_decode($this->anular, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->anular = strip_tags($this->anular);
         $this->anular = NM_charset_to_utf8($this->anular);
         $this->anular = str_replace('<', '&lt;', $this->anular);
         $this->anular = str_replace('>', '&gt;', $this->anular);
         $this->Texto_tag .= "<td>" . $this->anular . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_oc_x_ingresar'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>FACTURAS INGRESADAS :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_oc_x_ingresar_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_oc_x_ingresar"> 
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

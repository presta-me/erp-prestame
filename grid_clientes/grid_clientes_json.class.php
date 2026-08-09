<?php

class grid_clientes_json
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'])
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['opcao'] = "";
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
                   nm_limpa_str_grid_clientes($cadapar[1]);
                   nm_protect_num_grid_clientes($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_clientes']['opcao'] = $cadapar[1];
                   }
               }
          }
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $this->Tem_json_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['SC_Gb_Free_cmp']))
      {
          $this->Tem_json_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "grid_clientes/grid_clientes_res_json.class.php"))
      {
          $this->Tem_json_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_label']))
      {
          $this->Json_use_label = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_label'];
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_format']))
      {
          $this->Json_format = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_format'];
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_clientes']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_return']);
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
      $this->Arq_zip      = $this->Arquivo . "_grid_clientes.zip";
      $this->Arquivo     .= "_grid_clientes";
      $this->Arquivo     .= ".json";
      $this->Tit_doc      = "grid_clientes.json";
      $this->Tit_zip      = "grid_clientes.zip";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_clientes']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_clientes']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_clientes']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_ingreso = $Busca_temp['fecha_ingreso']; 
          $tmp_pos = strpos($this->fecha_ingreso, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_ingreso))
          {
              $this->fecha_ingreso = substr($this->fecha_ingreso, 0, $tmp_pos);
          }
          $this->fecha_ingreso_2 = $Busca_temp['fecha_ingreso_input_2']; 
          $this->tipo = $Busca_temp['tipo']; 
          $tmp_pos = strpos($this->tipo, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo))
          {
              $this->tipo = substr($this->tipo, 0, $tmp_pos);
          }
          $this->id_cliente = $Busca_temp['id_cliente']; 
          $tmp_pos = strpos($this->id_cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_cliente))
          {
              $this->id_cliente = substr($this->id_cliente, 0, $tmp_pos);
          }
          $this->nombre_comer = $Busca_temp['nombre_comer']; 
          $tmp_pos = strpos($this->nombre_comer, "##@@");
          if ($tmp_pos !== false && !is_array($this->nombre_comer))
          {
              $this->nombre_comer = substr($this->nombre_comer, 0, $tmp_pos);
          }
          $this->departamento = $Busca_temp['departamento']; 
          $tmp_pos = strpos($this->departamento, "##@@");
          if ($tmp_pos !== false && !is_array($this->departamento))
          {
              $this->departamento = substr($this->departamento, 0, $tmp_pos);
          }
          $this->municipio = $Busca_temp['municipio']; 
          $tmp_pos = strpos($this->municipio, "##@@");
          if ($tmp_pos !== false && !is_array($this->municipio))
          {
              $this->municipio = substr($this->municipio, 0, $tmp_pos);
          }
          $this->corregimiento_vereda = $Busca_temp['corregimiento_vereda']; 
          $tmp_pos = strpos($this->corregimiento_vereda, "##@@");
          if ($tmp_pos !== false && !is_array($this->corregimiento_vereda))
          {
              $this->corregimiento_vereda = substr($this->corregimiento_vereda, 0, $tmp_pos);
          }
          $this->direccion = $Busca_temp['direccion']; 
          $tmp_pos = strpos($this->direccion, "##@@");
          if ($tmp_pos !== false && !is_array($this->direccion))
          {
              $this->direccion = substr($this->direccion, 0, $tmp_pos);
          }
          $this->exento_iva = $Busca_temp['exento_iva']; 
          $tmp_pos = strpos($this->exento_iva, "##@@");
          if ($tmp_pos !== false && !is_array($this->exento_iva))
          {
              $this->exento_iva = substr($this->exento_iva, 0, $tmp_pos);
          }
          $this->lista_precios = $Busca_temp['lista_precios']; 
          $tmp_pos = strpos($this->lista_precios, "##@@");
          if ($tmp_pos !== false && !is_array($this->lista_precios))
          {
              $this->lista_precios = substr($this->lista_precios, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'on';
  $aparato=$this->sistema();


if($aparato==1){
	
	$this->nmgp_botoes["new_customer"] = "off";;
	

?>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" 
integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" 
integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

<?php
}
$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'] .= ".json";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'])
      { 
          $this->Json_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
          $json_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      }
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),fecha_ingreso,20), id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha_ingreso, id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),fecha_ingreso,121), id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha_ingreso, id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha_ingreso, YEAR TO DAY), id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT fecha_ingreso, id_cliente, tipo, tipo_identi, concat(identificacion,' - ',digito_verifica) as identifica, razon_social, nombre_comer, celular, mail, departamento, municipio, corregimiento_vereda, direccion, tipocuenta, exento_iva, usuario, telefono from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['order_grid'];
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
         $this->fecha_ingreso = $rs->fields[0] ;  
         $this->id_cliente = $rs->fields[1] ;  
         $this->id_cliente = (string)$this->id_cliente;
         $this->tipo = $rs->fields[2] ;  
         $this->tipo = (string)$this->tipo;
         $this->tipo_identi = $rs->fields[3] ;  
         $this->tipo_identi = (string)$this->tipo_identi;
         $this->identifica = $rs->fields[4] ;  
         $this->razon_social = $rs->fields[5] ;  
         $this->nombre_comer = $rs->fields[6] ;  
         $this->celular = $rs->fields[7] ;  
         $this->mail = $rs->fields[8] ;  
         $this->departamento = $rs->fields[9] ;  
         $this->departamento = (string)$this->departamento;
         $this->municipio = $rs->fields[10] ;  
         $this->municipio = (string)$this->municipio;
         $this->corregimiento_vereda = $rs->fields[11] ;  
         $this->corregimiento_vereda = (string)$this->corregimiento_vereda;
         $this->direccion = $rs->fields[12] ;  
         $this->tipocuenta = $rs->fields[13] ;  
         $this->tipocuenta = (string)$this->tipocuenta;
         $this->exento_iva = $rs->fields[14] ;  
         $this->exento_iva = (string)$this->exento_iva;
         $this->usuario = $rs->fields[15] ;  
         $this->telefono = $rs->fields[16] ;  
   $_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'estilos', 'js/loading.js'); ?>"></script>

<?php

$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $this->json_registro = array();
      $this->SC_seq_json   = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->fecha_ingreso = $rs->fields[0] ;  
         $this->id_cliente = $rs->fields[1] ;  
         $this->id_cliente = (string)$this->id_cliente;
         $this->tipo = $rs->fields[2] ;  
         $this->tipo = (string)$this->tipo;
         $this->tipo_identi = $rs->fields[3] ;  
         $this->tipo_identi = (string)$this->tipo_identi;
         $this->identifica = $rs->fields[4] ;  
         $this->razon_social = $rs->fields[5] ;  
         $this->nombre_comer = $rs->fields[6] ;  
         $this->celular = $rs->fields[7] ;  
         $this->mail = $rs->fields[8] ;  
         $this->departamento = $rs->fields[9] ;  
         $this->departamento = (string)$this->departamento;
         $this->municipio = $rs->fields[10] ;  
         $this->municipio = (string)$this->municipio;
         $this->corregimiento_vereda = $rs->fields[11] ;  
         $this->corregimiento_vereda = (string)$this->corregimiento_vereda;
         $this->direccion = $rs->fields[12] ;  
         $this->tipocuenta = $rs->fields[13] ;  
         $this->tipocuenta = (string)$this->tipocuenta;
         $this->exento_iva = $rs->fields[14] ;  
         $this->exento_iva = (string)$this->exento_iva;
         $this->usuario = $rs->fields[15] ;  
         $this->telefono = $rs->fields[16] ;  
         //----- lookup - tipo
         $this->look_tipo = $this->tipo; 
         $this->Lookup->lookup_tipo($this->look_tipo, $this->tipo) ; 
         $this->look_tipo = ($this->look_tipo == "&nbsp;") ? "" : $this->look_tipo; 
         //----- lookup - tipo_identi
         $this->look_tipo_identi = $this->tipo_identi; 
         $this->Lookup->lookup_tipo_identi($this->look_tipo_identi, $this->tipo_identi) ; 
         $this->look_tipo_identi = ($this->look_tipo_identi == "&nbsp;") ? "" : $this->look_tipo_identi; 
         //----- lookup - departamento
         $this->look_departamento = $this->departamento; 
         $this->Lookup->lookup_departamento($this->look_departamento, $this->departamento) ; 
         $this->look_departamento = ($this->look_departamento == "&nbsp;") ? "" : $this->look_departamento; 
         //----- lookup - municipio
         $this->look_municipio = $this->municipio; 
         $this->Lookup->lookup_municipio($this->look_municipio, $this->municipio) ; 
         $this->look_municipio = ($this->look_municipio == "&nbsp;") ? "" : $this->look_municipio; 
         //----- lookup - corregimiento_vereda
         $this->look_corregimiento_vereda = $this->corregimiento_vereda; 
         $this->Lookup->lookup_corregimiento_vereda($this->look_corregimiento_vereda, $this->corregimiento_vereda) ; 
         $this->look_corregimiento_vereda = ($this->look_corregimiento_vereda == "&nbsp;") ? "" : $this->look_corregimiento_vereda; 
         //----- lookup - tipocuenta
         $this->look_tipocuenta = $this->tipocuenta; 
         $this->Lookup->lookup_tipocuenta($this->look_tipocuenta, $this->tipocuenta) ; 
         $this->look_tipocuenta = ($this->look_tipocuenta == "&nbsp;") ? "" : $this->look_tipocuenta; 
         //----- lookup - exento_iva
         $this->look_exento_iva = $this->exento_iva; 
         $this->Lookup->lookup_exento_iva($this->look_exento_iva); 
         $this->look_exento_iva = ($this->look_exento_iva == "&nbsp;") ? "" : $this->look_exento_iva; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'on';
  $this->dis_mobile  = '<div class="alert alert-info alert-dismissable">
<h6>
'.$this->id_cliente .' - '.$this->razon_social .'
</h6>
IDEN: '.$this->identifica .' <p> CELULAR: '.$this->celular .'
</div>';

$cod_qr =$this->id_cliente .$this->razon_social ;



$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['field_order'] as $Cada_col)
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['embutida'])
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
              require_once($this->Ini->path_aplicacao . "grid_clientes_res_json.class.php");
              $this->Res = new grid_clientes_res_json();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_res_grid'] = true;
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
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_res_file']['json'];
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_res_file']['json']);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- edit
   function NM_export_edit()
   {
         $this->edit = NM_charset_to_utf8($this->edit);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['edit'])) ? $this->New_label['edit'] : ""; 
         }
         else
         {
             $SC_Label = "edit"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->edit;
   }
   //----- fecha_ingreso
   function NM_export_fecha_ingreso()
   {
         if ($this->Json_format)
         {
             $conteudo_x =  $this->fecha_ingreso;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_ingreso, "YYYY-MM-DD  ");
                 $this->fecha_ingreso = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fecha_ingreso'])) ? $this->New_label['fecha_ingreso'] : "F. Creación"; 
         }
         else
         {
             $SC_Label = "fecha_ingreso"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fecha_ingreso;
   }
   //----- id_cliente
   function NM_export_id_cliente()
   {
         if ($this->Json_format)
         {
             nmgp_Form_Num_Val($this->id_cliente, "", "", "0", "S", "2", "", "N:1", "-") ; 
         }
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['id_cliente'])) ? $this->New_label['id_cliente'] : "Id"; 
         }
         else
         {
             $SC_Label = "id_cliente"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->id_cliente;
   }
   //----- tipo
   function NM_export_tipo()
   {
         nmgp_Form_Num_Val($this->look_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo = NM_charset_to_utf8($this->look_tipo);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['tipo'])) ? $this->New_label['tipo'] : "Categoria"; 
         }
         else
         {
             $SC_Label = "tipo"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_tipo;
   }
   //----- tipo_identi
   function NM_export_tipo_identi()
   {
         nmgp_Form_Num_Val($this->look_tipo_identi, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo_identi = NM_charset_to_utf8($this->look_tipo_identi);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['tipo_identi'])) ? $this->New_label['tipo_identi'] : "Tipo Iden."; 
         }
         else
         {
             $SC_Label = "tipo_identi"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_tipo_identi;
   }
   //----- identifica
   function NM_export_identifica()
   {
         $this->identifica = NM_charset_to_utf8($this->identifica);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['identifica'])) ? $this->New_label['identifica'] : "No. Iden."; 
         }
         else
         {
             $SC_Label = "identifica"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->identifica;
   }
   //----- razon_social
   function NM_export_razon_social()
   {
         $this->razon_social = NM_charset_to_utf8($this->razon_social);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['razon_social'])) ? $this->New_label['razon_social'] : "Razon Social"; 
         }
         else
         {
             $SC_Label = "razon_social"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->razon_social;
   }
   //----- nombre_comer
   function NM_export_nombre_comer()
   {
         $this->nombre_comer = NM_charset_to_utf8($this->nombre_comer);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['nombre_comer'])) ? $this->New_label['nombre_comer'] : "Nom. Comercial"; 
         }
         else
         {
             $SC_Label = "nombre_comer"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->nombre_comer;
   }
   //----- celular
   function NM_export_celular()
   {
         $this->celular = NM_charset_to_utf8($this->celular);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['celular'])) ? $this->New_label['celular'] : "Movil"; 
         }
         else
         {
             $SC_Label = "celular"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->celular;
   }
   //----- mail
   function NM_export_mail()
   {
         $this->mail = NM_charset_to_utf8($this->mail);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['mail'])) ? $this->New_label['mail'] : "Correo"; 
         }
         else
         {
             $SC_Label = "mail"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->mail;
   }
   //----- departamento
   function NM_export_departamento()
   {
         nmgp_Form_Num_Val($this->look_departamento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_departamento = NM_charset_to_utf8($this->look_departamento);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['departamento'])) ? $this->New_label['departamento'] : "Departamento"; 
         }
         else
         {
             $SC_Label = "departamento"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_departamento;
   }
   //----- municipio
   function NM_export_municipio()
   {
         nmgp_Form_Num_Val($this->look_municipio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_municipio = NM_charset_to_utf8($this->look_municipio);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['municipio'])) ? $this->New_label['municipio'] : "Municipio"; 
         }
         else
         {
             $SC_Label = "municipio"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_municipio;
   }
   //----- corregimiento_vereda
   function NM_export_corregimiento_vereda()
   {
         nmgp_Form_Num_Val($this->look_corregimiento_vereda, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_corregimiento_vereda = NM_charset_to_utf8($this->look_corregimiento_vereda);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['corregimiento_vereda'])) ? $this->New_label['corregimiento_vereda'] : "Corregimiento /  Vereda"; 
         }
         else
         {
             $SC_Label = "corregimiento_vereda"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_corregimiento_vereda;
   }
   //----- direccion
   function NM_export_direccion()
   {
         $this->direccion = NM_charset_to_utf8($this->direccion);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "Direccion"; 
         }
         else
         {
             $SC_Label = "direccion"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->direccion;
   }
   //----- tipocuenta
   function NM_export_tipocuenta()
   {
         nmgp_Form_Num_Val($this->look_tipocuenta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipocuenta = NM_charset_to_utf8($this->look_tipocuenta);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['tipocuenta'])) ? $this->New_label['tipocuenta'] : "Tipo Cuenta"; 
         }
         else
         {
             $SC_Label = "tipocuenta"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_tipocuenta;
   }
   //----- exento_iva
   function NM_export_exento_iva()
   {
         $this->look_exento_iva = NM_charset_to_utf8($this->look_exento_iva);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['exento_iva'])) ? $this->New_label['exento_iva'] : "Exento Iva"; 
         }
         else
         {
             $SC_Label = "exento_iva"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->look_exento_iva;
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = NM_charset_to_utf8($this->usuario);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Creado por"; 
         }
         else
         {
             $SC_Label = "usuario"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->usuario;
   }
   //----- fat
   function NM_export_fat()
   {
         $this->fat = NM_charset_to_utf8($this->fat);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['fat'])) ? $this->New_label['fat'] : "FAT"; 
         }
         else
         {
             $SC_Label = "fat"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->fat;
   }
   //----- dis_mobile
   function NM_export_dis_mobile()
   {
         $this->dis_mobile = NM_charset_to_utf8($this->dis_mobile);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['dis_mobile'])) ? $this->New_label['dis_mobile'] : ""; 
         }
         else
         {
             $SC_Label = "dis_mobile"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->dis_mobile;
   }
   //----- telefono
   function NM_export_telefono()
   {
         $this->telefono = NM_charset_to_utf8($this->telefono);
         if ($this->Json_use_label)
         {
             $SC_Label = (isset($this->New_label['telefono'])) ? $this->New_label['telefono'] : "Telefono"; 
         }
         else
         {
             $SC_Label = "telefono"; 
         }
         $SC_Label = NM_charset_to_utf8($SC_Label); 
         $this->json_registro[$this->SC_seq_json][$SC_Label] = $this->telefono;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - clientes :: JSON</TITLE>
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
<form name="Fdown" method="get" action="grid_clientes_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_clientes"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['json_return']); ?>"> 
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
function sistema()
{
$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'on';
  
$dispositivo=sc_check_mobile();

 return $dispositivo;

$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'off';
}
}

?>

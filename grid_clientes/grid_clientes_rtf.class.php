<?php

class grid_clientes_rtf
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
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_clientes_total.class.php"); 
      $this->Tot      = new grid_clientes_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_clientes']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_clientes";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_clientes.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['edit'])) ? $this->New_label['edit'] : ""; 
          if ($Cada_col == "edit" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_ingreso'])) ? $this->New_label['fecha_ingreso'] : "F. Creación"; 
          if ($Cada_col == "fecha_ingreso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_cliente'])) ? $this->New_label['id_cliente'] : "Id"; 
          if ($Cada_col == "id_cliente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo'])) ? $this->New_label['tipo'] : "Categoria"; 
          if ($Cada_col == "tipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_identi'])) ? $this->New_label['tipo_identi'] : "Tipo Iden."; 
          if ($Cada_col == "tipo_identi" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identifica'])) ? $this->New_label['identifica'] : "No. Iden."; 
          if ($Cada_col == "identifica" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['razon_social'])) ? $this->New_label['razon_social'] : "Razon Social"; 
          if ($Cada_col == "razon_social" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nombre_comer'])) ? $this->New_label['nombre_comer'] : "Nom. Comercial"; 
          if ($Cada_col == "nombre_comer" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['celular'])) ? $this->New_label['celular'] : "Movil"; 
          if ($Cada_col == "celular" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['mail'])) ? $this->New_label['mail'] : "Correo"; 
          if ($Cada_col == "mail" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['departamento'])) ? $this->New_label['departamento'] : "Departamento"; 
          if ($Cada_col == "departamento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['municipio'])) ? $this->New_label['municipio'] : "Municipio"; 
          if ($Cada_col == "municipio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['corregimiento_vereda'])) ? $this->New_label['corregimiento_vereda'] : "Corregimiento /  Vereda"; 
          if ($Cada_col == "corregimiento_vereda" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "Direccion"; 
          if ($Cada_col == "direccion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipocuenta'])) ? $this->New_label['tipocuenta'] : "Tipo Cuenta"; 
          if ($Cada_col == "tipocuenta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['exento_iva'])) ? $this->New_label['exento_iva'] : "Exento Iva"; 
          if ($Cada_col == "exento_iva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Creado por"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fat'])) ? $this->New_label['fat'] : "FAT"; 
          if ($Cada_col == "fat" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dis_mobile'])) ? $this->New_label['dis_mobile'] : ""; 
          if ($Cada_col == "dis_mobile" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['telefono'])) ? $this->New_label['telefono'] : "Telefono"; 
          if ($Cada_col == "telefono" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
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
         $this->edit = str_replace('<', '&lt;', $this->edit);
         $this->edit = str_replace('>', '&gt;', $this->edit);
         $this->Texto_tag .= "<td>" . $this->edit . "</td>\r\n";
   }
   //----- fecha_ingreso
   function NM_export_fecha_ingreso()
   {
             $conteudo_x =  $this->fecha_ingreso;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_ingreso, "YYYY-MM-DD  ");
                 $this->fecha_ingreso = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_ingreso = NM_charset_to_utf8($this->fecha_ingreso);
         $this->fecha_ingreso = str_replace('<', '&lt;', $this->fecha_ingreso);
         $this->fecha_ingreso = str_replace('>', '&gt;', $this->fecha_ingreso);
         $this->Texto_tag .= "<td>" . $this->fecha_ingreso . "</td>\r\n";
   }
   //----- id_cliente
   function NM_export_id_cliente()
   {
             nmgp_Form_Num_Val($this->id_cliente, "", "", "0", "S", "2", "", "N:1", "-") ; 
         $this->id_cliente = NM_charset_to_utf8($this->id_cliente);
         $this->id_cliente = str_replace('<', '&lt;', $this->id_cliente);
         $this->id_cliente = str_replace('>', '&gt;', $this->id_cliente);
         $this->Texto_tag .= "<td>" . $this->id_cliente . "</td>\r\n";
   }
   //----- tipo
   function NM_export_tipo()
   {
         nmgp_Form_Num_Val($this->look_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo = NM_charset_to_utf8($this->look_tipo);
         $this->look_tipo = str_replace('<', '&lt;', $this->look_tipo);
         $this->look_tipo = str_replace('>', '&gt;', $this->look_tipo);
         $this->Texto_tag .= "<td>" . $this->look_tipo . "</td>\r\n";
   }
   //----- tipo_identi
   function NM_export_tipo_identi()
   {
         nmgp_Form_Num_Val($this->look_tipo_identi, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo_identi = NM_charset_to_utf8($this->look_tipo_identi);
         $this->look_tipo_identi = str_replace('<', '&lt;', $this->look_tipo_identi);
         $this->look_tipo_identi = str_replace('>', '&gt;', $this->look_tipo_identi);
         $this->Texto_tag .= "<td>" . $this->look_tipo_identi . "</td>\r\n";
   }
   //----- identifica
   function NM_export_identifica()
   {
         $this->identifica = html_entity_decode($this->identifica, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identifica = strip_tags($this->identifica);
         $this->identifica = NM_charset_to_utf8($this->identifica);
         $this->identifica = str_replace('<', '&lt;', $this->identifica);
         $this->identifica = str_replace('>', '&gt;', $this->identifica);
         $this->Texto_tag .= "<td>" . $this->identifica . "</td>\r\n";
   }
   //----- razon_social
   function NM_export_razon_social()
   {
         $this->razon_social = html_entity_decode($this->razon_social, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->razon_social = strip_tags($this->razon_social);
         $this->razon_social = NM_charset_to_utf8($this->razon_social);
         $this->razon_social = str_replace('<', '&lt;', $this->razon_social);
         $this->razon_social = str_replace('>', '&gt;', $this->razon_social);
         $this->Texto_tag .= "<td>" . $this->razon_social . "</td>\r\n";
   }
   //----- nombre_comer
   function NM_export_nombre_comer()
   {
         $this->nombre_comer = html_entity_decode($this->nombre_comer, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre_comer = strip_tags($this->nombre_comer);
         $this->nombre_comer = NM_charset_to_utf8($this->nombre_comer);
         $this->nombre_comer = str_replace('<', '&lt;', $this->nombre_comer);
         $this->nombre_comer = str_replace('>', '&gt;', $this->nombre_comer);
         $this->Texto_tag .= "<td>" . $this->nombre_comer . "</td>\r\n";
   }
   //----- celular
   function NM_export_celular()
   {
         $this->celular = html_entity_decode($this->celular, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->celular = strip_tags($this->celular);
         $this->celular = NM_charset_to_utf8($this->celular);
         $this->celular = str_replace('<', '&lt;', $this->celular);
         $this->celular = str_replace('>', '&gt;', $this->celular);
         $this->Texto_tag .= "<td>" . $this->celular . "</td>\r\n";
   }
   //----- mail
   function NM_export_mail()
   {
         $this->mail = NM_charset_to_utf8($this->mail);
         $this->mail = str_replace('<', '&lt;', $this->mail);
         $this->mail = str_replace('>', '&gt;', $this->mail);
         $this->Texto_tag .= "<td>" . $this->mail . "</td>\r\n";
   }
   //----- departamento
   function NM_export_departamento()
   {
         nmgp_Form_Num_Val($this->look_departamento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_departamento = NM_charset_to_utf8($this->look_departamento);
         $this->look_departamento = str_replace('<', '&lt;', $this->look_departamento);
         $this->look_departamento = str_replace('>', '&gt;', $this->look_departamento);
         $this->Texto_tag .= "<td>" . $this->look_departamento . "</td>\r\n";
   }
   //----- municipio
   function NM_export_municipio()
   {
         nmgp_Form_Num_Val($this->look_municipio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_municipio = NM_charset_to_utf8($this->look_municipio);
         $this->look_municipio = str_replace('<', '&lt;', $this->look_municipio);
         $this->look_municipio = str_replace('>', '&gt;', $this->look_municipio);
         $this->Texto_tag .= "<td>" . $this->look_municipio . "</td>\r\n";
   }
   //----- corregimiento_vereda
   function NM_export_corregimiento_vereda()
   {
         nmgp_Form_Num_Val($this->look_corregimiento_vereda, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_corregimiento_vereda = NM_charset_to_utf8($this->look_corregimiento_vereda);
         $this->look_corregimiento_vereda = str_replace('<', '&lt;', $this->look_corregimiento_vereda);
         $this->look_corregimiento_vereda = str_replace('>', '&gt;', $this->look_corregimiento_vereda);
         $this->Texto_tag .= "<td>" . $this->look_corregimiento_vereda . "</td>\r\n";
   }
   //----- direccion
   function NM_export_direccion()
   {
         $this->direccion = html_entity_decode($this->direccion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->direccion = strip_tags($this->direccion);
         $this->direccion = NM_charset_to_utf8($this->direccion);
         $this->direccion = str_replace('<', '&lt;', $this->direccion);
         $this->direccion = str_replace('>', '&gt;', $this->direccion);
         $this->Texto_tag .= "<td>" . $this->direccion . "</td>\r\n";
   }
   //----- tipocuenta
   function NM_export_tipocuenta()
   {
         nmgp_Form_Num_Val($this->look_tipocuenta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipocuenta = NM_charset_to_utf8($this->look_tipocuenta);
         $this->look_tipocuenta = str_replace('<', '&lt;', $this->look_tipocuenta);
         $this->look_tipocuenta = str_replace('>', '&gt;', $this->look_tipocuenta);
         $this->Texto_tag .= "<td>" . $this->look_tipocuenta . "</td>\r\n";
   }
   //----- exento_iva
   function NM_export_exento_iva()
   {
         $this->look_exento_iva = html_entity_decode($this->look_exento_iva, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_exento_iva = strip_tags($this->look_exento_iva);
         $this->look_exento_iva = NM_charset_to_utf8($this->look_exento_iva);
         $this->look_exento_iva = str_replace('<', '&lt;', $this->look_exento_iva);
         $this->look_exento_iva = str_replace('>', '&gt;', $this->look_exento_iva);
         $this->Texto_tag .= "<td>" . $this->look_exento_iva . "</td>\r\n";
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         $this->usuario = NM_charset_to_utf8($this->usuario);
         $this->usuario = str_replace('<', '&lt;', $this->usuario);
         $this->usuario = str_replace('>', '&gt;', $this->usuario);
         $this->Texto_tag .= "<td>" . $this->usuario . "</td>\r\n";
   }
   //----- fat
   function NM_export_fat()
   {
         $this->fat = NM_charset_to_utf8($this->fat);
         $this->fat = str_replace('<', '&lt;', $this->fat);
         $this->fat = str_replace('>', '&gt;', $this->fat);
         $this->Texto_tag .= "<td>" . $this->fat . "</td>\r\n";
   }
   //----- dis_mobile
   function NM_export_dis_mobile()
   {
         $this->dis_mobile = html_entity_decode($this->dis_mobile, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->dis_mobile = strip_tags($this->dis_mobile);
         $this->dis_mobile = NM_charset_to_utf8($this->dis_mobile);
         $this->dis_mobile = str_replace('<', '&lt;', $this->dis_mobile);
         $this->dis_mobile = str_replace('>', '&gt;', $this->dis_mobile);
         $this->Texto_tag .= "<td>" . $this->dis_mobile . "</td>\r\n";
   }
   //----- telefono
   function NM_export_telefono()
   {
         $this->telefono = html_entity_decode($this->telefono, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->telefono = strip_tags($this->telefono);
         $this->telefono = NM_charset_to_utf8($this->telefono);
         $this->telefono = str_replace('<', '&lt;', $this->telefono);
         $this->telefono = str_replace('>', '&gt;', $this->telefono);
         $this->Texto_tag .= "<td>" . $this->telefono . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_clientes'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - clientes :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_clientes_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_clientes"> 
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
function sistema()
{
$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'on';
  
$dispositivo=sc_check_mobile();

 return $dispositivo;

$_SESSION['scriptcase']['grid_clientes']['contr_erro'] = 'off';
}
}

?>

<?php

class grid_dia_sin_iva_reporte_rtf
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
                   nm_limpa_str_grid_dia_sin_iva_reporte($cadapar[1]);
                   nm_protect_num_grid_dia_sin_iva_reporte($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_dia_sin_iva_reporte']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($fecha)) 
      {
          $_SESSION['fecha'] = $fecha;
          nm_limpa_str_grid_dia_sin_iva_reporte($_SESSION["fecha"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_dia_sin_iva_reporte_total.class.php"); 
      $this->Tot      = new grid_dia_sin_iva_reporte_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_dia_sin_iva_reporte']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_dia_sin_iva_reporte";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_dia_sin_iva_reporte.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['tdoc'])) ? $this->New_label['tdoc'] : "Tipo Doc."; 
          if ($Cada_col == "tdoc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nid'])) ? $this->New_label['nid'] : "Num. Doc."; 
          if ($Cada_col == "nid" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['apl1'])) ? $this->New_label['apl1'] : "Prim. apellido"; 
          if ($Cada_col == "apl1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['apl2'])) ? $this->New_label['apl2'] : "Seg. apellido"; 
          if ($Cada_col == "apl2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom1'])) ? $this->New_label['nom1'] : "Prim. nombre"; 
          if ($Cada_col == "nom1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom2'])) ? $this->New_label['nom2'] : "Seg. nombre"; 
          if ($Cada_col == "nom2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tifac'])) ? $this->New_label['tifac'] : "Tipo factura"; 
          if ($Cada_col == "tifac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nufac'])) ? $this->New_label['nufac'] : "Num. factura"; 
          if ($Cada_col == "nufac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dptofac'])) ? $this->New_label['dptofac'] : "Cod. Dane Dpto."; 
          if ($Cada_col == "dptofac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['munfac'])) ? $this->New_label['munfac'] : "Cod. Dane Mun."; 
          if ($Cada_col == "munfac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fefac'])) ? $this->New_label['fefac'] : "Fecha"; 
          if ($Cada_col == "fefac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['medpag'])) ? $this->New_label['medpag'] : "Medio de pago"; 
          if ($Cada_col == "medpag" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ncom'])) ? $this->New_label['ncom'] : "Comprobante"; 
          if ($Cada_col == "ncom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['descc'])) ? $this->New_label['descc'] : "Producto"; 
          if ($Cada_col == "descc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vauni'])) ? $this->New_label['vauni'] : "Valor Unidad"; 
          if ($Cada_col == "vauni" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vatot'])) ? $this->New_label['vatot'] : "Valor total"; 
          if ($Cada_col == "vatot" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tdhab'])) ? $this->New_label['tdhab'] : "Tipo docu."; 
          if ($Cada_col == "tdhab" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nithab'])) ? $this->New_label['nithab'] : "Nithab"; 
          if ($Cada_col == "nithab" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['apl1h'])) ? $this->New_label['apl1h'] : "Apl 1h"; 
          if ($Cada_col == "apl1h" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['apl2h'])) ? $this->New_label['apl2h'] : "Apl 2h"; 
          if ($Cada_col == "apl2h" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom1h'])) ? $this->New_label['nom1h'] : "Nom 1h"; 
          if ($Cada_col == "nom1h" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom2h'])) ? $this->New_label['nom2h'] : "Nom 2h"; 
          if ($Cada_col == "nom2h" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['feent'])) ? $this->New_label['feent'] : "Feent"; 
          if ($Cada_col == "feent" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gen'])) ? $this->New_label['gen'] : "Gen"; 
          if ($Cada_col == "gen" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nuven'])) ? $this->New_label['nuven'] : "Nuven"; 
          if ($Cada_col == "nuven" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['unim'])) ? $this->New_label['unim'] : "Unim"; 
          if ($Cada_col == "unim" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['val1jun'])) ? $this->New_label['val1jun'] : "Val 1jun"; 
          if ($Cada_col == "val1jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, str_replace (convert(char(10),fefac,102), '.', '-') + ' ' + convert(char(8),fefac,20), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, str_replace (convert(char(10),feent,102), '.', '-') + ' ' + convert(char(8),feent,20), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, convert(char(23),fefac,121), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, convert(char(23),feent,121), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, EXTEND(fefac, YEAR TO DAY), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, EXTEND(feent, YEAR TO DAY), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['order_grid'];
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
         $this->tdoc = $rs->fields[0] ;  
         $this->nid = $rs->fields[1] ;  
         $this->apl1 = $rs->fields[2] ;  
         $this->apl2 = $rs->fields[3] ;  
         $this->nom1 = $rs->fields[4] ;  
         $this->nom2 = $rs->fields[5] ;  
         $this->tifac = $rs->fields[6] ;  
         $this->tifac = (string)$this->tifac;
         $this->nufac = $rs->fields[7] ;  
         $this->dptofac = $rs->fields[8] ;  
         $this->munfac = $rs->fields[9] ;  
         $this->fefac = $rs->fields[10] ;  
         $this->medpag = $rs->fields[11] ;  
         $this->medpag = (string)$this->medpag;
         $this->ncom = $rs->fields[12] ;  
         $this->descc = $rs->fields[13] ;  
         $this->vauni = $rs->fields[14] ;  
         $this->vauni = (strpos(strtolower($this->vauni), "e")) ? (float)$this->vauni : $this->vauni; 
         $this->vauni = (string)$this->vauni;
         $this->vatot = $rs->fields[15] ;  
         $this->vatot = (strpos(strtolower($this->vatot), "e")) ? (float)$this->vatot : $this->vatot; 
         $this->vatot = (string)$this->vatot;
         $this->tdhab = $rs->fields[16] ;  
         $this->nithab = $rs->fields[17] ;  
         $this->apl1h = $rs->fields[18] ;  
         $this->apl2h = $rs->fields[19] ;  
         $this->nom1h = $rs->fields[20] ;  
         $this->nom2h = $rs->fields[21] ;  
         $this->feent = $rs->fields[22] ;  
         $this->gen = $rs->fields[23] ;  
         $this->nuven = $rs->fields[24] ;  
         $this->nuven = (strpos(strtolower($this->nuven), "e")) ? (float)$this->nuven : $this->nuven; 
         $this->nuven = (string)$this->nuven;
         $this->unim = $rs->fields[25] ;  
         $this->val1jun = $rs->fields[26] ;  
         //----- lookup - tdoc
         $this->look_tdoc = $this->tdoc; 
         $this->Lookup->lookup_tdoc($this->look_tdoc); 
         $this->look_tdoc = ($this->look_tdoc == "&nbsp;") ? "" : $this->look_tdoc; 
         //----- lookup - tifac
         $this->look_tifac = $this->tifac; 
         $this->Lookup->lookup_tifac($this->look_tifac); 
         $this->look_tifac = ($this->look_tifac == "&nbsp;") ? "" : $this->look_tifac; 
         //----- lookup - medpag
         $this->look_medpag = $this->medpag; 
         $this->Lookup->lookup_medpag($this->look_medpag); 
         $this->look_medpag = ($this->look_medpag == "&nbsp;") ? "" : $this->look_medpag; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- tdoc
   function NM_export_tdoc()
   {
         $this->look_tdoc = html_entity_decode($this->look_tdoc, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_tdoc = strip_tags($this->look_tdoc);
         $this->look_tdoc = NM_charset_to_utf8($this->look_tdoc);
         $this->look_tdoc = str_replace('<', '&lt;', $this->look_tdoc);
         $this->look_tdoc = str_replace('>', '&gt;', $this->look_tdoc);
         $this->Texto_tag .= "<td>" . $this->look_tdoc . "</td>\r\n";
   }
   //----- nid
   function NM_export_nid()
   {
         $this->nid = html_entity_decode($this->nid, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nid = strip_tags($this->nid);
         $this->nid = NM_charset_to_utf8($this->nid);
         $this->nid = str_replace('<', '&lt;', $this->nid);
         $this->nid = str_replace('>', '&gt;', $this->nid);
         $this->Texto_tag .= "<td>" . $this->nid . "</td>\r\n";
   }
   //----- apl1
   function NM_export_apl1()
   {
         $this->apl1 = html_entity_decode($this->apl1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->apl1 = strip_tags($this->apl1);
         $this->apl1 = NM_charset_to_utf8($this->apl1);
         $this->apl1 = str_replace('<', '&lt;', $this->apl1);
         $this->apl1 = str_replace('>', '&gt;', $this->apl1);
         $this->Texto_tag .= "<td>" . $this->apl1 . "</td>\r\n";
   }
   //----- apl2
   function NM_export_apl2()
   {
         $this->apl2 = html_entity_decode($this->apl2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->apl2 = strip_tags($this->apl2);
         $this->apl2 = NM_charset_to_utf8($this->apl2);
         $this->apl2 = str_replace('<', '&lt;', $this->apl2);
         $this->apl2 = str_replace('>', '&gt;', $this->apl2);
         $this->Texto_tag .= "<td>" . $this->apl2 . "</td>\r\n";
   }
   //----- nom1
   function NM_export_nom1()
   {
         $this->nom1 = html_entity_decode($this->nom1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom1 = strip_tags($this->nom1);
         $this->nom1 = NM_charset_to_utf8($this->nom1);
         $this->nom1 = str_replace('<', '&lt;', $this->nom1);
         $this->nom1 = str_replace('>', '&gt;', $this->nom1);
         $this->Texto_tag .= "<td>" . $this->nom1 . "</td>\r\n";
   }
   //----- nom2
   function NM_export_nom2()
   {
         $this->nom2 = html_entity_decode($this->nom2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom2 = strip_tags($this->nom2);
         $this->nom2 = NM_charset_to_utf8($this->nom2);
         $this->nom2 = str_replace('<', '&lt;', $this->nom2);
         $this->nom2 = str_replace('>', '&gt;', $this->nom2);
         $this->Texto_tag .= "<td>" . $this->nom2 . "</td>\r\n";
   }
   //----- tifac
   function NM_export_tifac()
   {
         $this->look_tifac = NM_charset_to_utf8($this->look_tifac);
         $this->look_tifac = str_replace('<', '&lt;', $this->look_tifac);
         $this->look_tifac = str_replace('>', '&gt;', $this->look_tifac);
         $this->Texto_tag .= "<td>" . $this->look_tifac . "</td>\r\n";
   }
   //----- nufac
   function NM_export_nufac()
   {
         $this->nufac = html_entity_decode($this->nufac, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nufac = strip_tags($this->nufac);
         $this->nufac = NM_charset_to_utf8($this->nufac);
         $this->nufac = str_replace('<', '&lt;', $this->nufac);
         $this->nufac = str_replace('>', '&gt;', $this->nufac);
         $this->Texto_tag .= "<td>" . $this->nufac . "</td>\r\n";
   }
   //----- dptofac
   function NM_export_dptofac()
   {
         $this->dptofac = html_entity_decode($this->dptofac, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->dptofac = strip_tags($this->dptofac);
         $this->dptofac = NM_charset_to_utf8($this->dptofac);
         $this->dptofac = str_replace('<', '&lt;', $this->dptofac);
         $this->dptofac = str_replace('>', '&gt;', $this->dptofac);
         $this->Texto_tag .= "<td>" . $this->dptofac . "</td>\r\n";
   }
   //----- munfac
   function NM_export_munfac()
   {
         $this->munfac = html_entity_decode($this->munfac, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->munfac = strip_tags($this->munfac);
         $this->munfac = NM_charset_to_utf8($this->munfac);
         $this->munfac = str_replace('<', '&lt;', $this->munfac);
         $this->munfac = str_replace('>', '&gt;', $this->munfac);
         $this->Texto_tag .= "<td>" . $this->munfac . "</td>\r\n";
   }
   //----- fefac
   function NM_export_fefac()
   {
             $conteudo_x =  $this->fefac;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fefac, "YYYY-MM-DD  ");
                 $this->fefac = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fefac = NM_charset_to_utf8($this->fefac);
         $this->fefac = str_replace('<', '&lt;', $this->fefac);
         $this->fefac = str_replace('>', '&gt;', $this->fefac);
         $this->Texto_tag .= "<td>" . $this->fefac . "</td>\r\n";
   }
   //----- medpag
   function NM_export_medpag()
   {
         $this->look_medpag = NM_charset_to_utf8($this->look_medpag);
         $this->look_medpag = str_replace('<', '&lt;', $this->look_medpag);
         $this->look_medpag = str_replace('>', '&gt;', $this->look_medpag);
         $this->Texto_tag .= "<td>" . $this->look_medpag . "</td>\r\n";
   }
   //----- ncom
   function NM_export_ncom()
   {
         $this->ncom = html_entity_decode($this->ncom, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ncom = strip_tags($this->ncom);
         $this->ncom = NM_charset_to_utf8($this->ncom);
         $this->ncom = str_replace('<', '&lt;', $this->ncom);
         $this->ncom = str_replace('>', '&gt;', $this->ncom);
         $this->Texto_tag .= "<td>" . $this->ncom . "</td>\r\n";
   }
   //----- descc
   function NM_export_descc()
   {
         $this->descc = html_entity_decode($this->descc, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->descc = strip_tags($this->descc);
         $this->descc = NM_charset_to_utf8($this->descc);
         $this->descc = str_replace('<', '&lt;', $this->descc);
         $this->descc = str_replace('>', '&gt;', $this->descc);
         $this->Texto_tag .= "<td>" . $this->descc . "</td>\r\n";
   }
   //----- vauni
   function NM_export_vauni()
   {
             nmgp_Form_Num_Val($this->vauni, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->vauni = NM_charset_to_utf8($this->vauni);
         $this->vauni = str_replace('<', '&lt;', $this->vauni);
         $this->vauni = str_replace('>', '&gt;', $this->vauni);
         $this->Texto_tag .= "<td>" . $this->vauni . "</td>\r\n";
   }
   //----- vatot
   function NM_export_vatot()
   {
             nmgp_Form_Num_Val($this->vatot, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->vatot = NM_charset_to_utf8($this->vatot);
         $this->vatot = str_replace('<', '&lt;', $this->vatot);
         $this->vatot = str_replace('>', '&gt;', $this->vatot);
         $this->Texto_tag .= "<td>" . $this->vatot . "</td>\r\n";
   }
   //----- tdhab
   function NM_export_tdhab()
   {
         $this->tdhab = html_entity_decode($this->tdhab, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tdhab = strip_tags($this->tdhab);
         $this->tdhab = NM_charset_to_utf8($this->tdhab);
         $this->tdhab = str_replace('<', '&lt;', $this->tdhab);
         $this->tdhab = str_replace('>', '&gt;', $this->tdhab);
         $this->Texto_tag .= "<td>" . $this->tdhab . "</td>\r\n";
   }
   //----- nithab
   function NM_export_nithab()
   {
         $this->nithab = html_entity_decode($this->nithab, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nithab = strip_tags($this->nithab);
         $this->nithab = NM_charset_to_utf8($this->nithab);
         $this->nithab = str_replace('<', '&lt;', $this->nithab);
         $this->nithab = str_replace('>', '&gt;', $this->nithab);
         $this->Texto_tag .= "<td>" . $this->nithab . "</td>\r\n";
   }
   //----- apl1h
   function NM_export_apl1h()
   {
         $this->apl1h = html_entity_decode($this->apl1h, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->apl1h = strip_tags($this->apl1h);
         $this->apl1h = NM_charset_to_utf8($this->apl1h);
         $this->apl1h = str_replace('<', '&lt;', $this->apl1h);
         $this->apl1h = str_replace('>', '&gt;', $this->apl1h);
         $this->Texto_tag .= "<td>" . $this->apl1h . "</td>\r\n";
   }
   //----- apl2h
   function NM_export_apl2h()
   {
         $this->apl2h = html_entity_decode($this->apl2h, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->apl2h = strip_tags($this->apl2h);
         $this->apl2h = NM_charset_to_utf8($this->apl2h);
         $this->apl2h = str_replace('<', '&lt;', $this->apl2h);
         $this->apl2h = str_replace('>', '&gt;', $this->apl2h);
         $this->Texto_tag .= "<td>" . $this->apl2h . "</td>\r\n";
   }
   //----- nom1h
   function NM_export_nom1h()
   {
         $this->nom1h = html_entity_decode($this->nom1h, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom1h = strip_tags($this->nom1h);
         $this->nom1h = NM_charset_to_utf8($this->nom1h);
         $this->nom1h = str_replace('<', '&lt;', $this->nom1h);
         $this->nom1h = str_replace('>', '&gt;', $this->nom1h);
         $this->Texto_tag .= "<td>" . $this->nom1h . "</td>\r\n";
   }
   //----- nom2h
   function NM_export_nom2h()
   {
         $this->nom2h = html_entity_decode($this->nom2h, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom2h = strip_tags($this->nom2h);
         $this->nom2h = NM_charset_to_utf8($this->nom2h);
         $this->nom2h = str_replace('<', '&lt;', $this->nom2h);
         $this->nom2h = str_replace('>', '&gt;', $this->nom2h);
         $this->Texto_tag .= "<td>" . $this->nom2h . "</td>\r\n";
   }
   //----- feent
   function NM_export_feent()
   {
             $conteudo_x =  $this->feent;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->feent, "YYYY-MM-DD  ");
                 $this->feent = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->feent = NM_charset_to_utf8($this->feent);
         $this->feent = str_replace('<', '&lt;', $this->feent);
         $this->feent = str_replace('>', '&gt;', $this->feent);
         $this->Texto_tag .= "<td>" . $this->feent . "</td>\r\n";
   }
   //----- gen
   function NM_export_gen()
   {
         $this->gen = html_entity_decode($this->gen, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->gen = strip_tags($this->gen);
         $this->gen = NM_charset_to_utf8($this->gen);
         $this->gen = str_replace('<', '&lt;', $this->gen);
         $this->gen = str_replace('>', '&gt;', $this->gen);
         $this->Texto_tag .= "<td>" . $this->gen . "</td>\r\n";
   }
   //----- nuven
   function NM_export_nuven()
   {
             nmgp_Form_Num_Val($this->nuven, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nuven = NM_charset_to_utf8($this->nuven);
         $this->nuven = str_replace('<', '&lt;', $this->nuven);
         $this->nuven = str_replace('>', '&gt;', $this->nuven);
         $this->Texto_tag .= "<td>" . $this->nuven . "</td>\r\n";
   }
   //----- unim
   function NM_export_unim()
   {
         $this->unim = html_entity_decode($this->unim, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->unim = strip_tags($this->unim);
         $this->unim = NM_charset_to_utf8($this->unim);
         $this->unim = str_replace('<', '&lt;', $this->unim);
         $this->unim = str_replace('>', '&gt;', $this->unim);
         $this->Texto_tag .= "<td>" . $this->unim . "</td>\r\n";
   }
   //----- val1jun
   function NM_export_val1jun()
   {
         $this->val1jun = html_entity_decode($this->val1jun, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->val1jun = strip_tags($this->val1jun);
         $this->val1jun = NM_charset_to_utf8($this->val1jun);
         $this->val1jun = str_replace('<', '&lt;', $this->val1jun);
         $this->val1jun = str_replace('>', '&gt;', $this->val1jun);
         $this->Texto_tag .= "<td>" . $this->val1jun . "</td>\r\n";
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> día sin IVA -  <?php echo $_SESSION['fecha'] ?> :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_dia_sin_iva_reporte_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_dia_sin_iva_reporte"> 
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

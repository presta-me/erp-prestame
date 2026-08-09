<?php

class pdfreport_rh_liquidacion_rtf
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
                   nm_limpa_str_pdfreport_rh_liquidacion($cadapar[1]);
                   nm_protect_num_pdfreport_rh_liquidacion($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['pdfreport_rh_liquidacion']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($liqlab)) 
      {
          $_SESSION['liqlab'] = $liqlab;
          nm_limpa_str_pdfreport_rh_liquidacion($_SESSION["liqlab"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "pdfreport_rh_liquidacion_total.class.php"); 
      $this->Tot      = new pdfreport_rh_liquidacion_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['pdfreport_rh_liquidacion']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_pdfreport_rh_liquidacion";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "pdfreport_rh_liquidacion.rtf";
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
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_proc = $Busca_temp['fecha_proc']; 
          $tmp_pos = strpos($this->fecha_proc, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_proc))
          {
              $this->fecha_proc = substr($this->fecha_proc, 0, $tmp_pos);
          }
          $this->fecha_proc_2 = $Busca_temp['fecha_proc_input_2']; 
          $this->id_liquidacion = $Busca_temp['id_liquidacion']; 
          $tmp_pos = strpos($this->id_liquidacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_liquidacion))
          {
              $this->id_liquidacion = substr($this->id_liquidacion, 0, $tmp_pos);
          }
          $this->empleado = $Busca_temp['empleado']; 
          $tmp_pos = strpos($this->empleado, "##@@");
          if ($tmp_pos !== false && !is_array($this->empleado))
          {
              $this->empleado = substr($this->empleado, 0, $tmp_pos);
          }
          $this->iden = $Busca_temp['iden']; 
          $tmp_pos = strpos($this->iden, "##@@");
          if ($tmp_pos !== false && !is_array($this->iden))
          {
              $this->iden = substr($this->iden, 0, $tmp_pos);
          }
          $this->carg = $Busca_temp['carg']; 
          $tmp_pos = strpos($this->carg, "##@@");
          if ($tmp_pos !== false && !is_array($this->carg))
          {
              $this->carg = substr($this->carg, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_liquidacion'])) ? $this->New_label['id_liquidacion'] : "Id Liquidacion"; 
          if ($Cada_col == "id_liquidacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleado'])) ? $this->New_label['empleado'] : "Empleado"; 
          if ($Cada_col == "empleado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['iden'])) ? $this->New_label['iden'] : "Iden"; 
          if ($Cada_col == "iden" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['carg'])) ? $this->New_label['carg'] : "Carg"; 
          if ($Cada_col == "carg" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_ingreso'])) ? $this->New_label['fecha_ingreso'] : "Fecha Ingreso"; 
          if ($Cada_col == "fecha_ingreso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_terminacion'])) ? $this->New_label['fecha_terminacion'] : "Fecha Terminacion"; 
          if ($Cada_col == "fecha_terminacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_salario'])) ? $this->New_label['tipo_salario'] : "Tipo Salario"; 
          if ($Cada_col == "tipo_salario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['incluye'])) ? $this->New_label['incluye'] : "Incluye"; 
          if ($Cada_col == "incluye" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vacaciones'])) ? $this->New_label['vacaciones'] : "Vacaciones"; 
          if ($Cada_col == "vacaciones" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['prima'])) ? $this->New_label['prima'] : "Prima"; 
          if ($Cada_col == "prima" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cesantias'])) ? $this->New_label['cesantias'] : "Cesantias"; 
          if ($Cada_col == "cesantias" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['intereses_cesantias'])) ? $this->New_label['intereses_cesantias'] : "Intereses Cesantias"; 
          if ($Cada_col == "intereses_cesantias" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['indemnizacion'])) ? $this->New_label['indemnizacion'] : "Indemnizacion"; 
          if ($Cada_col == "indemnizacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tot_tiempo_laborado'])) ? $this->New_label['tot_tiempo_laborado'] : "Tot Tiempo Laborado"; 
          if ($Cada_col == "tot_tiempo_laborado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['prenomina_ante'])) ? $this->New_label['prenomina_ante'] : "Prenomina Ante"; 
          if ($Cada_col == "prenomina_ante" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sueldo_promedio'])) ? $this->New_label['sueldo_promedio'] : "Sueldo Promedio"; 
          if ($Cada_col == "sueldo_promedio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_bas_cesa'])) ? $this->New_label['sld_bas_cesa'] : "Sld Bas Cesa"; 
          if ($Cada_col == "sld_bas_cesa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_base_vaca'])) ? $this->New_label['sld_base_vaca'] : "Sld Base Vaca"; 
          if ($Cada_col == "sld_base_vaca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant_vacas'])) ? $this->New_label['cant_vacas'] : "Cant Vacas"; 
          if ($Cada_col == "cant_vacas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant_prima'])) ? $this->New_label['cant_prima'] : "Cant Prima"; 
          if ($Cada_col == "cant_prima" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_base_prima'])) ? $this->New_label['sld_base_prima'] : "Sld Base Prima"; 
          if ($Cada_col == "sld_base_prima" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_contrato'])) ? $this->New_label['tipo_contrato'] : "Tipo Contrato"; 
          if ($Cada_col == "tipo_contrato" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['causa'])) ? $this->New_label['causa'] : "Causa"; 
          if ($Cada_col == "causa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['observ'])) ? $this->New_label['observ'] : "Observ"; 
          if ($Cada_col == "observ" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_proc'])) ? $this->New_label['fecha_proc'] : "Fecha Proc"; 
          if ($Cada_col == "fecha_proc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['documento'])) ? $this->New_label['documento'] : "Documento"; 
          if ($Cada_col == "documento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['causa_ret'])) ? $this->New_label['causa_ret'] : "Causa Ret"; 
          if ($Cada_col == "causa_ret" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tiempo_contrato'])) ? $this->New_label['tiempo_contrato'] : "Tiempo Contrato"; 
          if ($Cada_col == "tiempo_contrato" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cesa_x_pagar'])) ? $this->New_label['cesa_x_pagar'] : "Cesa X Pagar"; 
          if ($Cada_col == "cesa_x_pagar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cabecera'])) ? $this->New_label['cabecera'] : "cabecera"; 
          if ($Cada_col == "cabecera" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cabecera1'])) ? $this->New_label['cabecera1'] : "cabecera1"; 
          if ($Cada_col == "cabecera1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "cant"; 
          if ($Cada_col == "cant" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cargo1'])) ? $this->New_label['cargo1'] : "cargo1"; 
          if ($Cada_col == "cargo1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['causa_ter'])) ? $this->New_label['causa_ter'] : "causa_ter"; 
          if ($Cada_col == "causa_ter" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ced'])) ? $this->New_label['ced'] : "ced"; 
          if ($Cada_col == "ced" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['deduc'])) ? $this->New_label['deduc'] : "deduc"; 
          if ($Cada_col == "deduc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['deducido'])) ? $this->New_label['deducido'] : "deducido"; 
          if ($Cada_col == "deducido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['deven'])) ? $this->New_label['deven'] : "deven"; 
          if ($Cada_col == "deven" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['devengado'])) ? $this->New_label['devengado'] : "devengado"; 
          if ($Cada_col == "devengado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dias_liq'])) ? $this->New_label['dias_liq'] : "dias_liq"; 
          if ($Cada_col == "dias_liq" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fec_ing'])) ? $this->New_label['fec_ing'] : "fec_ing"; 
          if ($Cada_col == "fec_ing" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fec_ini'])) ? $this->New_label['fec_ini'] : "fec_ini"; 
          if ($Cada_col == "fec_ini" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fec_ret'])) ? $this->New_label['fec_ret'] : "fec_ret"; 
          if ($Cada_col == "fec_ret" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto'])) ? $this->New_label['neto'] : "neto"; 
          if ($Cada_col == "neto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_pag'])) ? $this->New_label['neto_pag'] : "neto_pag"; 
          if ($Cada_col == "neto_pag" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom'])) ? $this->New_label['nom'] : "nom"; 
          if ($Cada_col == "nom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom_concep'])) ? $this->New_label['nom_concep'] : "nom_concep"; 
          if ($Cada_col == "nom_concep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina'])) ? $this->New_label['nomina'] : "nomina"; 
          if ($Cada_col == "nomina" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_bandera'])) ? $this->New_label['nomina_bandera'] : "Bandera"; 
          if ($Cada_col == "nomina_bandera" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_base_gravable'])) ? $this->New_label['nomina_base_gravable'] : "Base Gravable"; 
          if ($Cada_col == "nomina_base_gravable" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_cant_dias'])) ? $this->New_label['nomina_cant_dias'] : "Cant Dias"; 
          if ($Cada_col == "nomina_cant_dias" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_cant_dias_pend'])) ? $this->New_label['nomina_cant_dias_pend'] : "Cant Dias Pend"; 
          if ($Cada_col == "nomina_cant_dias_pend" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_cant_horas'])) ? $this->New_label['nomina_cant_horas'] : "Cant Horas"; 
          if ($Cada_col == "nomina_cant_horas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_const_sal'])) ? $this->New_label['nomina_const_sal'] : "Const Sal"; 
          if ($Cada_col == "nomina_const_sal" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_id'])) ? $this->New_label['nomina_id'] : "Id"; 
          if ($Cada_col == "nomina_id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_id_novedad'])) ? $this->New_label['nomina_id_novedad'] : "Id Novedad"; 
          if ($Cada_col == "nomina_id_novedad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_id_novnom'])) ? $this->New_label['nomina_id_novnom'] : "Id Novnom"; 
          if ($Cada_col == "nomina_id_novnom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_idmaestro'])) ? $this->New_label['nomina_idmaestro'] : "Idmaestro"; 
          if ($Cada_col == "nomina_idmaestro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nomina_valor'])) ? $this->New_label['nomina_valor'] : "Valor"; 
          if ($Cada_col == "nomina_valor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov_cesa'])) ? $this->New_label['nov_cesa'] : "nov_cesa"; 
          if ($Cada_col == "nov_cesa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov_indem'])) ? $this->New_label['nov_indem'] : "nov_indem"; 
          if ($Cada_col == "nov_indem" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov_intecesa'])) ? $this->New_label['nov_intecesa'] : "nov_intecesa"; 
          if ($Cada_col == "nov_intecesa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov_prima'])) ? $this->New_label['nov_prima'] : "nov_prima"; 
          if ($Cada_col == "nov_prima" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov_vaca'])) ? $this->New_label['nov_vaca'] : "nov_vaca"; 
          if ($Cada_col == "nov_vaca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pie_cedula'])) ? $this->New_label['pie_cedula'] : "pie_cedula"; 
          if ($Cada_col == "pie_cedula" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pie_nombre'])) ? $this->New_label['pie_nombre'] : "pie_nombre"; 
          if ($Cada_col == "pie_nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pie_txt'])) ? $this->New_label['pie_txt'] : "pie_txt"; 
          if ($Cada_col == "pie_txt" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sede'])) ? $this->New_label['sede'] : "sede"; 
          if ($Cada_col == "sede" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sede_subcentro'])) ? $this->New_label['sede_subcentro'] : "sede_subcentro"; 
          if ($Cada_col == "sede_subcentro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['separador'])) ? $this->New_label['separador'] : "separador"; 
          if ($Cada_col == "separador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['separador1'])) ? $this->New_label['separador1'] : "separador1"; 
          if ($Cada_col == "separador1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_bce'])) ? $this->New_label['sld_bce'] : "sld_bce"; 
          if ($Cada_col == "sld_bce" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_bpr'])) ? $this->New_label['sld_bpr'] : "sld_bpr"; 
          if ($Cada_col == "sld_bpr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_bva'])) ? $this->New_label['sld_bva'] : "sld_bva"; 
          if ($Cada_col == "sld_bva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sld_pro'])) ? $this->New_label['sld_pro'] : "sld_pro"; 
          if ($Cada_col == "sld_pro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tot'])) ? $this->New_label['tot'] : "tot"; 
          if ($Cada_col == "tot" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, str_replace (convert(char(10),fecha_ingreso,102), '.', '-') + ' ' + convert(char(8),fecha_ingreso,20), str_replace (convert(char(10),fecha_terminacion,102), '.', '-') + ' ' + convert(char(8),fecha_terminacion,20), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, str_replace (convert(char(10),fecha_proc,102), '.', '-') + ' ' + convert(char(8),fecha_proc,20), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, convert(char(23),fecha_ingreso,121), convert(char(23),fecha_terminacion,121), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, convert(char(23),fecha_proc,121), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, EXTEND(fecha_ingreso, YEAR TO DAY), EXTEND(fecha_terminacion, YEAR TO DAY), tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, EXTEND(fecha_proc, YEAR TO DAY), documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT id_liquidacion, empleado, iden, carg, fecha_ingreso, fecha_terminacion, tipo_salario, incluye, vacaciones, prima, cesantias, intereses_cesantias, indemnizacion, tot_tiempo_laborado, prenomina_ante, sueldo_promedio, sld_bas_cesa, sld_base_vaca, cant_vacas, cant_prima, sld_base_prima, tipo_contrato, causa, observ, fecha_proc, documento, causa_ret, tiempo_contrato, cesa_x_pagar from (SELECT     id_liquidacion,     empleado,     (select e.id_empleado from empleados as e where e.id_t=empleado) as iden,      (select e.cargo from empleados as e where e.id_t=empleado) as carg,     fecha_ingreso,     fecha_terminacion,     tipo_salario,     incluye,     vacaciones,     prima,     (cesantias+cesa_x_pagar) as cesantias,     (intereses_cesantias+int_x_pagar) as intereses_cesantias,     indemnizacion,     tot_tiempo_laborado,     prenomina_ante,     sueldo_promedio,     sld_bas_cesa,     sld_base_vaca,     cant_vacas,     cant_prima,     sld_base_prima,     tipo_contrato,     causa,     observ,     fecha_proc,     documento, causa_ret, tiempo_contrato, cesa_x_pagar FROM     rh_liquidacion where id_liquidacion=" . $_SESSION['liqlab'] . ") nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['order_grid'];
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
         $this->id_liquidacion = $rs->fields[0] ;  
         $this->id_liquidacion = (string)$this->id_liquidacion;
         $this->empleado = $rs->fields[1] ;  
         $this->empleado = (string)$this->empleado;
         $this->iden = $rs->fields[2] ;  
         $this->carg = $rs->fields[3] ;  
         $this->carg = (string)$this->carg;
         $this->fecha_ingreso = $rs->fields[4] ;  
         $this->fecha_terminacion = $rs->fields[5] ;  
         $this->tipo_salario = $rs->fields[6] ;  
         $this->tipo_salario = (string)$this->tipo_salario;
         $this->incluye = $rs->fields[7] ;  
         $this->vacaciones = $rs->fields[8] ;  
         $this->vacaciones =  str_replace(",", ".", $this->vacaciones);
         $this->vacaciones = (strpos(strtolower($this->vacaciones), "e")) ? (float)$this->vacaciones : $this->vacaciones; 
         $this->vacaciones = (string)$this->vacaciones;
         $this->prima = $rs->fields[9] ;  
         $this->prima =  str_replace(",", ".", $this->prima);
         $this->prima = (strpos(strtolower($this->prima), "e")) ? (float)$this->prima : $this->prima; 
         $this->prima = (string)$this->prima;
         $this->cesantias = $rs->fields[10] ;  
         $this->cesantias =  str_replace(",", ".", $this->cesantias);
         $this->cesantias = (strpos(strtolower($this->cesantias), "e")) ? (float)$this->cesantias : $this->cesantias; 
         $this->cesantias = (string)$this->cesantias;
         $this->intereses_cesantias = $rs->fields[11] ;  
         $this->intereses_cesantias =  str_replace(",", ".", $this->intereses_cesantias);
         $this->intereses_cesantias = (strpos(strtolower($this->intereses_cesantias), "e")) ? (float)$this->intereses_cesantias : $this->intereses_cesantias; 
         $this->intereses_cesantias = (string)$this->intereses_cesantias;
         $this->indemnizacion = $rs->fields[12] ;  
         $this->indemnizacion =  str_replace(",", ".", $this->indemnizacion);
         $this->indemnizacion = (strpos(strtolower($this->indemnizacion), "e")) ? (float)$this->indemnizacion : $this->indemnizacion; 
         $this->indemnizacion = (string)$this->indemnizacion;
         $this->tot_tiempo_laborado = $rs->fields[13] ;  
         $this->tot_tiempo_laborado = (string)$this->tot_tiempo_laborado;
         $this->prenomina_ante = $rs->fields[14] ;  
         $this->prenomina_ante = (string)$this->prenomina_ante;
         $this->sueldo_promedio = $rs->fields[15] ;  
         $this->sueldo_promedio =  str_replace(",", ".", $this->sueldo_promedio);
         $this->sueldo_promedio = (strpos(strtolower($this->sueldo_promedio), "e")) ? (float)$this->sueldo_promedio : $this->sueldo_promedio; 
         $this->sueldo_promedio = (string)$this->sueldo_promedio;
         $this->sld_bas_cesa = $rs->fields[16] ;  
         $this->sld_bas_cesa =  str_replace(",", ".", $this->sld_bas_cesa);
         $this->sld_bas_cesa = (strpos(strtolower($this->sld_bas_cesa), "e")) ? (float)$this->sld_bas_cesa : $this->sld_bas_cesa; 
         $this->sld_bas_cesa = (string)$this->sld_bas_cesa;
         $this->sld_base_vaca = $rs->fields[17] ;  
         $this->sld_base_vaca =  str_replace(",", ".", $this->sld_base_vaca);
         $this->sld_base_vaca = (strpos(strtolower($this->sld_base_vaca), "e")) ? (float)$this->sld_base_vaca : $this->sld_base_vaca; 
         $this->sld_base_vaca = (string)$this->sld_base_vaca;
         $this->cant_vacas = $rs->fields[18] ;  
         $this->cant_vacas =  str_replace(",", ".", $this->cant_vacas);
         $this->cant_vacas = (strpos(strtolower($this->cant_vacas), "e")) ? (float)$this->cant_vacas : $this->cant_vacas; 
         $this->cant_vacas = (string)$this->cant_vacas;
         $this->cant_prima = $rs->fields[19] ;  
         $this->cant_prima =  str_replace(",", ".", $this->cant_prima);
         $this->cant_prima = (strpos(strtolower($this->cant_prima), "e")) ? (float)$this->cant_prima : $this->cant_prima; 
         $this->cant_prima = (string)$this->cant_prima;
         $this->sld_base_prima = $rs->fields[20] ;  
         $this->sld_base_prima =  str_replace(",", ".", $this->sld_base_prima);
         $this->sld_base_prima = (strpos(strtolower($this->sld_base_prima), "e")) ? (float)$this->sld_base_prima : $this->sld_base_prima; 
         $this->sld_base_prima = (string)$this->sld_base_prima;
         $this->tipo_contrato = $rs->fields[21] ;  
         $this->tipo_contrato = (string)$this->tipo_contrato;
         $this->causa = $rs->fields[22] ;  
         $this->causa = (string)$this->causa;
         $this->observ = $rs->fields[23] ;  
         $this->fecha_proc = $rs->fields[24] ;  
         $this->documento = $rs->fields[25] ;  
         $this->causa_ret = $rs->fields[26] ;  
         $this->tiempo_contrato = $rs->fields[27] ;  
         $this->tiempo_contrato = (string)$this->tiempo_contrato;
         $this->cesa_x_pagar = $rs->fields[28] ;  
         $this->cesa_x_pagar = (strpos(strtolower($this->cesa_x_pagar), "e")) ? (float)$this->cesa_x_pagar : $this->cesa_x_pagar; 
         $this->cesa_x_pagar = (string)$this->cesa_x_pagar;
         //----- lookup - empleado
         $this->look_empleado = $this->empleado; 
         $this->Lookup->lookup_empleado($this->look_empleado, $this->empleado) ; 
         $this->look_empleado = ($this->look_empleado == "&nbsp;") ? "" : $this->look_empleado; 
         //----- lookup - carg
         $this->look_carg = $this->carg; 
         $this->Lookup->lookup_carg($this->look_carg, $this->carg) ; 
         $this->look_carg = ($this->look_carg == "&nbsp;") ? "" : $this->look_carg; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['pdfreport_rh_liquidacion']['contr_erro'] = 'on';
  
      $nm_select = "select concat(razonsocial,' ',nit) from empresa_matriz "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dse = false;
          $this->dse_erro = $this->Db->ErrorMsg();
      } 
;
$this->cabecera =$this->dse[0][0];
$this->cabecera1 ="LIQUIDACION DE PRESTACIONES SOCIALES A ".$this->fecha_terminacion ; ;

$this->nom ="NOMBRE............................:";
$this->ced ="CEDULA............................:";
$this->fec_ing ="FECHA DE INGRESO..................:";
$this->fec_ret ="FECHA DE RETIRO...................:";
$this->causa_ter ="CAUSA DE TERMINACION..............:";
$this->fec_ini ="FECHA INICIO DE CONTRATO..........:";
$this->dias_liq ="DIAS DE LIQUIDACION...............:";
$this->cargo1 ="ULTIMO CARGO......................:";
$this->sede ="SEDE..............................:";


$this->nom_concep ="CONCEPTO";
$this->cant ="CANTIDAD";
$this->deven ="DEVENGADOS";
$this->deduc ="DEDUCCIONES";
$this->neto ="NETO A PAGAR";



$this->sld_pro ="SUELDO PROMEDIO.......... :";
$this->sld_bce ="SUELDO BASE CESANTIAS.... :";
$this->sld_bva ="SUELDO BASE VACACIONES... :";
$this->sld_bpr ="SUELDO BASE PRIMA........ :";
$this->separador ="==========================================================================================";
$this->separador1 ="==========================================================================================";



$this->nov_prima ="PRIMA";
$this->nov_vaca ="VACACIONES DEF.";
$this->nov_cesa ="CESANTIAS";
$this->nov_intecesa ="INTERESES SOBRE CESAN.";
$this->nov_indem ="INDEMNIZACION";

$this->tot ="TOTAL TRABAJADOR: ";

 
      $nm_select = "select concat(primer_apellido,' ',segundo_apellido,' ',primer_nombre,' ',segundo_nombre),id_empleado,(select (select razonsocial from centrocostos where codigoempresa=id_sede) from empresa_subcentrocosto where id=Ccost) from empleados where id_t=$this->empleado  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse = array();
     if ($this->empleado !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dse = false;
          $this->dse_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$nomemp=$this->dse[0][0];
$ccemp=$this->dse[0][1];
$sedeemp=$this->dse[0][2];
$this->pie_txt ="RECIBIDO A CONFORMIDAD:";
$this->pie_nombre =$nomemp;
$this->pie_cedula ="CC.No.: ".$ccemp;
$this->sede_subcentro =$sedeemp;


 
      $nm_select = "select 
(select COALESCE(sum(valor),0) from rh_liquidacion_novedad where idmaestro=id_liquidacion and concepto IN (select idnovedades from rh_novedades where tipo_novedad=1 )) as dev,(select COALESCE(sum(valor),0) from rh_liquidacion_novedad where idmaestro=id_liquidacion and concepto IN (select idnovedades from rh_novedades where tipo_novedad=2 )) as ded
from rh_liquidacion
where 
 id_liquidacion = $this->id_liquidacion  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsl = array();
     if ($this->id_liquidacion !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsl = false;
          $this->dsl_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$tot_nov_dev=$this->dsl[0][0];
$tot_nov_ded=$this->dsl[0][1];


 
      $nm_select = "select total_pagado,total_descontado from rh_prenomina_maestro where idpago=$this->prenomina_ante   and empleado=$this->empleado  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspr = array();
     if ($this->prenomina_ante !== "" && $this->empleado !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dspr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspr = false;
          $this->dspr_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty ($this->dspr )){
$totpag=$this->dspr[0][0];
$totdes=$this->dspr[0][1];
}else{
$totpag=0;
$totdes=0;	
	}
$this->devengado =$totpag+$this->cesantias +$this->prima +$this->vacaciones +$this->intereses_cesantias +$this->indemnizacion +$tot_nov_dev;
$this->deducido =$totdes+$tot_nov_ded;
$this->neto_pag =$this->devengado -$this->deducido ;
$_SESSION['scriptcase']['pdfreport_rh_liquidacion']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- id_liquidacion
   function NM_export_id_liquidacion()
   {
             nmgp_Form_Num_Val($this->id_liquidacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->id_liquidacion = NM_charset_to_utf8($this->id_liquidacion);
         $this->id_liquidacion = str_replace('<', '&lt;', $this->id_liquidacion);
         $this->id_liquidacion = str_replace('>', '&gt;', $this->id_liquidacion);
         $this->Texto_tag .= "<td>" . $this->id_liquidacion . "</td>\r\n";
   }
   //----- empleado
   function NM_export_empleado()
   {
         nmgp_Form_Num_Val($this->look_empleado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_empleado = NM_charset_to_utf8($this->look_empleado);
         $this->look_empleado = str_replace('<', '&lt;', $this->look_empleado);
         $this->look_empleado = str_replace('>', '&gt;', $this->look_empleado);
         $this->Texto_tag .= "<td>" . $this->look_empleado . "</td>\r\n";
   }
   //----- iden
   function NM_export_iden()
   {
         $this->iden = html_entity_decode($this->iden, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->iden = strip_tags($this->iden);
         $this->iden = NM_charset_to_utf8($this->iden);
         $this->iden = str_replace('<', '&lt;', $this->iden);
         $this->iden = str_replace('>', '&gt;', $this->iden);
         $this->Texto_tag .= "<td>" . $this->iden . "</td>\r\n";
   }
   //----- carg
   function NM_export_carg()
   {
         nmgp_Form_Num_Val($this->look_carg, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_carg = NM_charset_to_utf8($this->look_carg);
         $this->look_carg = str_replace('<', '&lt;', $this->look_carg);
         $this->look_carg = str_replace('>', '&gt;', $this->look_carg);
         $this->Texto_tag .= "<td>" . $this->look_carg . "</td>\r\n";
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
   //----- fecha_terminacion
   function NM_export_fecha_terminacion()
   {
             $conteudo_x =  $this->fecha_terminacion;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_terminacion, "YYYY-MM-DD  ");
                 $this->fecha_terminacion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_terminacion = NM_charset_to_utf8($this->fecha_terminacion);
         $this->fecha_terminacion = str_replace('<', '&lt;', $this->fecha_terminacion);
         $this->fecha_terminacion = str_replace('>', '&gt;', $this->fecha_terminacion);
         $this->Texto_tag .= "<td>" . $this->fecha_terminacion . "</td>\r\n";
   }
   //----- tipo_salario
   function NM_export_tipo_salario()
   {
             nmgp_Form_Num_Val($this->tipo_salario, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->tipo_salario = NM_charset_to_utf8($this->tipo_salario);
         $this->tipo_salario = str_replace('<', '&lt;', $this->tipo_salario);
         $this->tipo_salario = str_replace('>', '&gt;', $this->tipo_salario);
         $this->Texto_tag .= "<td>" . $this->tipo_salario . "</td>\r\n";
   }
   //----- incluye
   function NM_export_incluye()
   {
         $this->incluye = html_entity_decode($this->incluye, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->incluye = strip_tags($this->incluye);
         $this->incluye = NM_charset_to_utf8($this->incluye);
         $this->incluye = str_replace('<', '&lt;', $this->incluye);
         $this->incluye = str_replace('>', '&gt;', $this->incluye);
         $this->Texto_tag .= "<td>" . $this->incluye . "</td>\r\n";
   }
   //----- vacaciones
   function NM_export_vacaciones()
   {
             nmgp_Form_Num_Val($this->vacaciones, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->vacaciones = NM_charset_to_utf8($this->vacaciones);
         $this->vacaciones = str_replace('<', '&lt;', $this->vacaciones);
         $this->vacaciones = str_replace('>', '&gt;', $this->vacaciones);
         $this->Texto_tag .= "<td>" . $this->vacaciones . "</td>\r\n";
   }
   //----- prima
   function NM_export_prima()
   {
             nmgp_Form_Num_Val($this->prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->prima = NM_charset_to_utf8($this->prima);
         $this->prima = str_replace('<', '&lt;', $this->prima);
         $this->prima = str_replace('>', '&gt;', $this->prima);
         $this->Texto_tag .= "<td>" . $this->prima . "</td>\r\n";
   }
   //----- cesantias
   function NM_export_cesantias()
   {
             nmgp_Form_Num_Val($this->cesantias, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->cesantias = NM_charset_to_utf8($this->cesantias);
         $this->cesantias = str_replace('<', '&lt;', $this->cesantias);
         $this->cesantias = str_replace('>', '&gt;', $this->cesantias);
         $this->Texto_tag .= "<td>" . $this->cesantias . "</td>\r\n";
   }
   //----- intereses_cesantias
   function NM_export_intereses_cesantias()
   {
             nmgp_Form_Num_Val($this->intereses_cesantias, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->intereses_cesantias = NM_charset_to_utf8($this->intereses_cesantias);
         $this->intereses_cesantias = str_replace('<', '&lt;', $this->intereses_cesantias);
         $this->intereses_cesantias = str_replace('>', '&gt;', $this->intereses_cesantias);
         $this->Texto_tag .= "<td>" . $this->intereses_cesantias . "</td>\r\n";
   }
   //----- indemnizacion
   function NM_export_indemnizacion()
   {
             nmgp_Form_Num_Val($this->indemnizacion, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->indemnizacion = NM_charset_to_utf8($this->indemnizacion);
         $this->indemnizacion = str_replace('<', '&lt;', $this->indemnizacion);
         $this->indemnizacion = str_replace('>', '&gt;', $this->indemnizacion);
         $this->Texto_tag .= "<td>" . $this->indemnizacion . "</td>\r\n";
   }
   //----- tot_tiempo_laborado
   function NM_export_tot_tiempo_laborado()
   {
             nmgp_Form_Num_Val($this->tot_tiempo_laborado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->tot_tiempo_laborado = NM_charset_to_utf8($this->tot_tiempo_laborado);
         $this->tot_tiempo_laborado = str_replace('<', '&lt;', $this->tot_tiempo_laborado);
         $this->tot_tiempo_laborado = str_replace('>', '&gt;', $this->tot_tiempo_laborado);
         $this->Texto_tag .= "<td>" . $this->tot_tiempo_laborado . "</td>\r\n";
   }
   //----- prenomina_ante
   function NM_export_prenomina_ante()
   {
         $this->prenomina_ante = html_entity_decode($this->prenomina_ante, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->prenomina_ante = strip_tags($this->prenomina_ante);
         $this->prenomina_ante = NM_charset_to_utf8($this->prenomina_ante);
         $this->prenomina_ante = str_replace('<', '&lt;', $this->prenomina_ante);
         $this->prenomina_ante = str_replace('>', '&gt;', $this->prenomina_ante);
         $this->Texto_tag .= "<td>" . $this->prenomina_ante . "</td>\r\n";
   }
   //----- sueldo_promedio
   function NM_export_sueldo_promedio()
   {
             nmgp_Form_Num_Val($this->sueldo_promedio, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->sueldo_promedio = NM_charset_to_utf8($this->sueldo_promedio);
         $this->sueldo_promedio = str_replace('<', '&lt;', $this->sueldo_promedio);
         $this->sueldo_promedio = str_replace('>', '&gt;', $this->sueldo_promedio);
         $this->Texto_tag .= "<td>" . $this->sueldo_promedio . "</td>\r\n";
   }
   //----- sld_bas_cesa
   function NM_export_sld_bas_cesa()
   {
             nmgp_Form_Num_Val($this->sld_bas_cesa, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->sld_bas_cesa = NM_charset_to_utf8($this->sld_bas_cesa);
         $this->sld_bas_cesa = str_replace('<', '&lt;', $this->sld_bas_cesa);
         $this->sld_bas_cesa = str_replace('>', '&gt;', $this->sld_bas_cesa);
         $this->Texto_tag .= "<td>" . $this->sld_bas_cesa . "</td>\r\n";
   }
   //----- sld_base_vaca
   function NM_export_sld_base_vaca()
   {
             nmgp_Form_Num_Val($this->sld_base_vaca, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->sld_base_vaca = NM_charset_to_utf8($this->sld_base_vaca);
         $this->sld_base_vaca = str_replace('<', '&lt;', $this->sld_base_vaca);
         $this->sld_base_vaca = str_replace('>', '&gt;', $this->sld_base_vaca);
         $this->Texto_tag .= "<td>" . $this->sld_base_vaca . "</td>\r\n";
   }
   //----- cant_vacas
   function NM_export_cant_vacas()
   {
             nmgp_Form_Num_Val($this->cant_vacas, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->cant_vacas = NM_charset_to_utf8($this->cant_vacas);
         $this->cant_vacas = str_replace('<', '&lt;', $this->cant_vacas);
         $this->cant_vacas = str_replace('>', '&gt;', $this->cant_vacas);
         $this->Texto_tag .= "<td>" . $this->cant_vacas . "</td>\r\n";
   }
   //----- cant_prima
   function NM_export_cant_prima()
   {
             nmgp_Form_Num_Val($this->cant_prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->cant_prima = NM_charset_to_utf8($this->cant_prima);
         $this->cant_prima = str_replace('<', '&lt;', $this->cant_prima);
         $this->cant_prima = str_replace('>', '&gt;', $this->cant_prima);
         $this->Texto_tag .= "<td>" . $this->cant_prima . "</td>\r\n";
   }
   //----- sld_base_prima
   function NM_export_sld_base_prima()
   {
             nmgp_Form_Num_Val($this->sld_base_prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->sld_base_prima = NM_charset_to_utf8($this->sld_base_prima);
         $this->sld_base_prima = str_replace('<', '&lt;', $this->sld_base_prima);
         $this->sld_base_prima = str_replace('>', '&gt;', $this->sld_base_prima);
         $this->Texto_tag .= "<td>" . $this->sld_base_prima . "</td>\r\n";
   }
   //----- tipo_contrato
   function NM_export_tipo_contrato()
   {
             nmgp_Form_Num_Val($this->tipo_contrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->tipo_contrato = NM_charset_to_utf8($this->tipo_contrato);
         $this->tipo_contrato = str_replace('<', '&lt;', $this->tipo_contrato);
         $this->tipo_contrato = str_replace('>', '&gt;', $this->tipo_contrato);
         $this->Texto_tag .= "<td>" . $this->tipo_contrato . "</td>\r\n";
   }
   //----- causa
   function NM_export_causa()
   {
             nmgp_Form_Num_Val($this->causa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->causa = NM_charset_to_utf8($this->causa);
         $this->causa = str_replace('<', '&lt;', $this->causa);
         $this->causa = str_replace('>', '&gt;', $this->causa);
         $this->Texto_tag .= "<td>" . $this->causa . "</td>\r\n";
   }
   //----- observ
   function NM_export_observ()
   {
             if ($this->observ !== "&nbsp;") 
             { 
                 $this->observ = sc_strtoupper($this->observ); 
             } 
         $this->observ = html_entity_decode($this->observ, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->observ = NM_charset_to_utf8($this->observ);
         $this->observ = str_replace('<', '&lt;', $this->observ);
         $this->observ = str_replace('>', '&gt;', $this->observ);
         $this->Texto_tag .= "<td>" . $this->observ . "</td>\r\n";
   }
   //----- fecha_proc
   function NM_export_fecha_proc()
   {
             $conteudo_x =  $this->fecha_proc;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_proc, "YYYY-MM-DD  ");
                 $this->fecha_proc = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_proc = NM_charset_to_utf8($this->fecha_proc);
         $this->fecha_proc = str_replace('<', '&lt;', $this->fecha_proc);
         $this->fecha_proc = str_replace('>', '&gt;', $this->fecha_proc);
         $this->Texto_tag .= "<td>" . $this->fecha_proc . "</td>\r\n";
   }
   //----- documento
   function NM_export_documento()
   {
         $this->documento = html_entity_decode($this->documento, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->documento = strip_tags($this->documento);
         $this->documento = NM_charset_to_utf8($this->documento);
         $this->documento = str_replace('<', '&lt;', $this->documento);
         $this->documento = str_replace('>', '&gt;', $this->documento);
         $this->Texto_tag .= "<td>" . $this->documento . "</td>\r\n";
   }
   //----- causa_ret
   function NM_export_causa_ret()
   {
         $this->causa_ret = html_entity_decode($this->causa_ret, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->causa_ret = strip_tags($this->causa_ret);
         $this->causa_ret = NM_charset_to_utf8($this->causa_ret);
         $this->causa_ret = str_replace('<', '&lt;', $this->causa_ret);
         $this->causa_ret = str_replace('>', '&gt;', $this->causa_ret);
         $this->Texto_tag .= "<td>" . $this->causa_ret . "</td>\r\n";
   }
   //----- tiempo_contrato
   function NM_export_tiempo_contrato()
   {
             nmgp_Form_Num_Val($this->tiempo_contrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->tiempo_contrato = NM_charset_to_utf8($this->tiempo_contrato);
         $this->tiempo_contrato = str_replace('<', '&lt;', $this->tiempo_contrato);
         $this->tiempo_contrato = str_replace('>', '&gt;', $this->tiempo_contrato);
         $this->Texto_tag .= "<td>" . $this->tiempo_contrato . "</td>\r\n";
   }
   //----- cesa_x_pagar
   function NM_export_cesa_x_pagar()
   {
             nmgp_Form_Num_Val($this->cesa_x_pagar, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cesa_x_pagar = NM_charset_to_utf8($this->cesa_x_pagar);
         $this->cesa_x_pagar = str_replace('<', '&lt;', $this->cesa_x_pagar);
         $this->cesa_x_pagar = str_replace('>', '&gt;', $this->cesa_x_pagar);
         $this->Texto_tag .= "<td>" . $this->cesa_x_pagar . "</td>\r\n";
   }
   //----- cabecera
   function NM_export_cabecera()
   {
         $this->cabecera = html_entity_decode($this->cabecera, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cabecera = strip_tags($this->cabecera);
         $this->cabecera = NM_charset_to_utf8($this->cabecera);
         $this->cabecera = str_replace('<', '&lt;', $this->cabecera);
         $this->cabecera = str_replace('>', '&gt;', $this->cabecera);
         $this->Texto_tag .= "<td>" . $this->cabecera . "</td>\r\n";
   }
   //----- cabecera1
   function NM_export_cabecera1()
   {
         $this->cabecera1 = html_entity_decode($this->cabecera1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cabecera1 = strip_tags($this->cabecera1);
         $this->cabecera1 = NM_charset_to_utf8($this->cabecera1);
         $this->cabecera1 = str_replace('<', '&lt;', $this->cabecera1);
         $this->cabecera1 = str_replace('>', '&gt;', $this->cabecera1);
         $this->Texto_tag .= "<td>" . $this->cabecera1 . "</td>\r\n";
   }
   //----- cant
   function NM_export_cant()
   {
         $this->cant = html_entity_decode($this->cant, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cant = strip_tags($this->cant);
         $this->cant = NM_charset_to_utf8($this->cant);
         $this->cant = str_replace('<', '&lt;', $this->cant);
         $this->cant = str_replace('>', '&gt;', $this->cant);
         $this->Texto_tag .= "<td>" . $this->cant . "</td>\r\n";
   }
   //----- cargo1
   function NM_export_cargo1()
   {
         $this->cargo1 = html_entity_decode($this->cargo1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cargo1 = strip_tags($this->cargo1);
         $this->cargo1 = NM_charset_to_utf8($this->cargo1);
         $this->cargo1 = str_replace('<', '&lt;', $this->cargo1);
         $this->cargo1 = str_replace('>', '&gt;', $this->cargo1);
         $this->Texto_tag .= "<td>" . $this->cargo1 . "</td>\r\n";
   }
   //----- causa_ter
   function NM_export_causa_ter()
   {
         $this->causa_ter = html_entity_decode($this->causa_ter, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->causa_ter = strip_tags($this->causa_ter);
         $this->causa_ter = NM_charset_to_utf8($this->causa_ter);
         $this->causa_ter = str_replace('<', '&lt;', $this->causa_ter);
         $this->causa_ter = str_replace('>', '&gt;', $this->causa_ter);
         $this->Texto_tag .= "<td>" . $this->causa_ter . "</td>\r\n";
   }
   //----- ced
   function NM_export_ced()
   {
         $this->ced = html_entity_decode($this->ced, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ced = strip_tags($this->ced);
         $this->ced = NM_charset_to_utf8($this->ced);
         $this->ced = str_replace('<', '&lt;', $this->ced);
         $this->ced = str_replace('>', '&gt;', $this->ced);
         $this->Texto_tag .= "<td>" . $this->ced . "</td>\r\n";
   }
   //----- deduc
   function NM_export_deduc()
   {
         $this->deduc = html_entity_decode($this->deduc, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->deduc = strip_tags($this->deduc);
         $this->deduc = NM_charset_to_utf8($this->deduc);
         $this->deduc = str_replace('<', '&lt;', $this->deduc);
         $this->deduc = str_replace('>', '&gt;', $this->deduc);
         $this->Texto_tag .= "<td>" . $this->deduc . "</td>\r\n";
   }
   //----- deducido
   function NM_export_deducido()
   {
             nmgp_Form_Num_Val($this->deducido, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->deducido = NM_charset_to_utf8($this->deducido);
         $this->deducido = str_replace('<', '&lt;', $this->deducido);
         $this->deducido = str_replace('>', '&gt;', $this->deducido);
         $this->Texto_tag .= "<td>" . $this->deducido . "</td>\r\n";
   }
   //----- deven
   function NM_export_deven()
   {
         $this->deven = html_entity_decode($this->deven, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->deven = strip_tags($this->deven);
         $this->deven = NM_charset_to_utf8($this->deven);
         $this->deven = str_replace('<', '&lt;', $this->deven);
         $this->deven = str_replace('>', '&gt;', $this->deven);
         $this->Texto_tag .= "<td>" . $this->deven . "</td>\r\n";
   }
   //----- devengado
   function NM_export_devengado()
   {
             nmgp_Form_Num_Val($this->devengado, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->devengado = NM_charset_to_utf8($this->devengado);
         $this->devengado = str_replace('<', '&lt;', $this->devengado);
         $this->devengado = str_replace('>', '&gt;', $this->devengado);
         $this->Texto_tag .= "<td>" . $this->devengado . "</td>\r\n";
   }
   //----- dias_liq
   function NM_export_dias_liq()
   {
         $this->dias_liq = html_entity_decode($this->dias_liq, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->dias_liq = strip_tags($this->dias_liq);
         $this->dias_liq = NM_charset_to_utf8($this->dias_liq);
         $this->dias_liq = str_replace('<', '&lt;', $this->dias_liq);
         $this->dias_liq = str_replace('>', '&gt;', $this->dias_liq);
         $this->Texto_tag .= "<td>" . $this->dias_liq . "</td>\r\n";
   }
   //----- fec_ing
   function NM_export_fec_ing()
   {
         $this->fec_ing = html_entity_decode($this->fec_ing, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fec_ing = strip_tags($this->fec_ing);
         $this->fec_ing = NM_charset_to_utf8($this->fec_ing);
         $this->fec_ing = str_replace('<', '&lt;', $this->fec_ing);
         $this->fec_ing = str_replace('>', '&gt;', $this->fec_ing);
         $this->Texto_tag .= "<td>" . $this->fec_ing . "</td>\r\n";
   }
   //----- fec_ini
   function NM_export_fec_ini()
   {
         $this->fec_ini = html_entity_decode($this->fec_ini, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fec_ini = strip_tags($this->fec_ini);
         $this->fec_ini = NM_charset_to_utf8($this->fec_ini);
         $this->fec_ini = str_replace('<', '&lt;', $this->fec_ini);
         $this->fec_ini = str_replace('>', '&gt;', $this->fec_ini);
         $this->Texto_tag .= "<td>" . $this->fec_ini . "</td>\r\n";
   }
   //----- fec_ret
   function NM_export_fec_ret()
   {
         $this->fec_ret = html_entity_decode($this->fec_ret, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fec_ret = strip_tags($this->fec_ret);
         $this->fec_ret = NM_charset_to_utf8($this->fec_ret);
         $this->fec_ret = str_replace('<', '&lt;', $this->fec_ret);
         $this->fec_ret = str_replace('>', '&gt;', $this->fec_ret);
         $this->Texto_tag .= "<td>" . $this->fec_ret . "</td>\r\n";
   }
   //----- neto
   function NM_export_neto()
   {
         $this->neto = html_entity_decode($this->neto, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->neto = strip_tags($this->neto);
         $this->neto = NM_charset_to_utf8($this->neto);
         $this->neto = str_replace('<', '&lt;', $this->neto);
         $this->neto = str_replace('>', '&gt;', $this->neto);
         $this->Texto_tag .= "<td>" . $this->neto . "</td>\r\n";
   }
   //----- neto_pag
   function NM_export_neto_pag()
   {
             nmgp_Form_Num_Val($this->neto_pag, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->neto_pag = NM_charset_to_utf8($this->neto_pag);
         $this->neto_pag = str_replace('<', '&lt;', $this->neto_pag);
         $this->neto_pag = str_replace('>', '&gt;', $this->neto_pag);
         $this->Texto_tag .= "<td>" . $this->neto_pag . "</td>\r\n";
   }
   //----- nom
   function NM_export_nom()
   {
         $this->nom = html_entity_decode($this->nom, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom = strip_tags($this->nom);
         $this->nom = NM_charset_to_utf8($this->nom);
         $this->nom = str_replace('<', '&lt;', $this->nom);
         $this->nom = str_replace('>', '&gt;', $this->nom);
         $this->Texto_tag .= "<td>" . $this->nom . "</td>\r\n";
   }
   //----- nom_concep
   function NM_export_nom_concep()
   {
         $this->nom_concep = html_entity_decode($this->nom_concep, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom_concep = strip_tags($this->nom_concep);
         $this->nom_concep = NM_charset_to_utf8($this->nom_concep);
         $this->nom_concep = str_replace('<', '&lt;', $this->nom_concep);
         $this->nom_concep = str_replace('>', '&gt;', $this->nom_concep);
         $this->Texto_tag .= "<td>" . $this->nom_concep . "</td>\r\n";
   }
   //----- nomina
   function NM_export_nomina()
   {
         $this->nomina = NM_charset_to_utf8($this->nomina);
         $this->nomina = str_replace('<', '&lt;', $this->nomina);
         $this->nomina = str_replace('>', '&gt;', $this->nomina);
         $this->Texto_tag .= "<td>" . $this->nomina . "</td>\r\n";
   }
   //----- nomina_bandera
   function NM_export_nomina_bandera()
   {
             nmgp_Form_Num_Val($this->nomina_bandera, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->nomina_bandera = NM_charset_to_utf8($this->nomina_bandera);
         $this->nomina_bandera = str_replace('<', '&lt;', $this->nomina_bandera);
         $this->nomina_bandera = str_replace('>', '&gt;', $this->nomina_bandera);
         $this->Texto_tag .= "<td>" . $this->nomina_bandera . "</td>\r\n";
   }
   //----- nomina_base_gravable
   function NM_export_nomina_base_gravable()
   {
             nmgp_Form_Num_Val($this->nomina_base_gravable, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->nomina_base_gravable = NM_charset_to_utf8($this->nomina_base_gravable);
         $this->nomina_base_gravable = str_replace('<', '&lt;', $this->nomina_base_gravable);
         $this->nomina_base_gravable = str_replace('>', '&gt;', $this->nomina_base_gravable);
         $this->Texto_tag .= "<td>" . $this->nomina_base_gravable . "</td>\r\n";
   }
   //----- nomina_cant_dias
   function NM_export_nomina_cant_dias()
   {
             nmgp_Form_Num_Val($this->nomina_cant_dias, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_cant_dias = NM_charset_to_utf8($this->nomina_cant_dias);
         $this->nomina_cant_dias = str_replace('<', '&lt;', $this->nomina_cant_dias);
         $this->nomina_cant_dias = str_replace('>', '&gt;', $this->nomina_cant_dias);
         $this->Texto_tag .= "<td>" . $this->nomina_cant_dias . "</td>\r\n";
   }
   //----- nomina_cant_dias_pend
   function NM_export_nomina_cant_dias_pend()
   {
             nmgp_Form_Num_Val($this->nomina_cant_dias_pend, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_cant_dias_pend = NM_charset_to_utf8($this->nomina_cant_dias_pend);
         $this->nomina_cant_dias_pend = str_replace('<', '&lt;', $this->nomina_cant_dias_pend);
         $this->nomina_cant_dias_pend = str_replace('>', '&gt;', $this->nomina_cant_dias_pend);
         $this->Texto_tag .= "<td>" . $this->nomina_cant_dias_pend . "</td>\r\n";
   }
   //----- nomina_cant_horas
   function NM_export_nomina_cant_horas()
   {
             nmgp_Form_Num_Val($this->nomina_cant_horas, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_cant_horas = NM_charset_to_utf8($this->nomina_cant_horas);
         $this->nomina_cant_horas = str_replace('<', '&lt;', $this->nomina_cant_horas);
         $this->nomina_cant_horas = str_replace('>', '&gt;', $this->nomina_cant_horas);
         $this->Texto_tag .= "<td>" . $this->nomina_cant_horas . "</td>\r\n";
   }
   //----- nomina_const_sal
   function NM_export_nomina_const_sal()
   {
             nmgp_Form_Num_Val($this->nomina_const_sal, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_const_sal = NM_charset_to_utf8($this->nomina_const_sal);
         $this->nomina_const_sal = str_replace('<', '&lt;', $this->nomina_const_sal);
         $this->nomina_const_sal = str_replace('>', '&gt;', $this->nomina_const_sal);
         $this->Texto_tag .= "<td>" . $this->nomina_const_sal . "</td>\r\n";
   }
   //----- nomina_id
   function NM_export_nomina_id()
   {
             nmgp_Form_Num_Val($this->nomina_id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_id = NM_charset_to_utf8($this->nomina_id);
         $this->nomina_id = str_replace('<', '&lt;', $this->nomina_id);
         $this->nomina_id = str_replace('>', '&gt;', $this->nomina_id);
         $this->Texto_tag .= "<td>" . $this->nomina_id . "</td>\r\n";
   }
   //----- nomina_id_novedad
   function NM_export_nomina_id_novedad()
   {
             nmgp_Form_Num_Val($this->nomina_id_novedad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_id_novedad = NM_charset_to_utf8($this->nomina_id_novedad);
         $this->nomina_id_novedad = str_replace('<', '&lt;', $this->nomina_id_novedad);
         $this->nomina_id_novedad = str_replace('>', '&gt;', $this->nomina_id_novedad);
         $this->Texto_tag .= "<td>" . $this->nomina_id_novedad . "</td>\r\n";
   }
   //----- nomina_id_novnom
   function NM_export_nomina_id_novnom()
   {
             nmgp_Form_Num_Val($this->nomina_id_novnom, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_id_novnom = NM_charset_to_utf8($this->nomina_id_novnom);
         $this->nomina_id_novnom = str_replace('<', '&lt;', $this->nomina_id_novnom);
         $this->nomina_id_novnom = str_replace('>', '&gt;', $this->nomina_id_novnom);
         $this->Texto_tag .= "<td>" . $this->nomina_id_novnom . "</td>\r\n";
   }
   //----- nomina_idmaestro
   function NM_export_nomina_idmaestro()
   {
             nmgp_Form_Num_Val($this->nomina_idmaestro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->nomina_idmaestro = NM_charset_to_utf8($this->nomina_idmaestro);
         $this->nomina_idmaestro = str_replace('<', '&lt;', $this->nomina_idmaestro);
         $this->nomina_idmaestro = str_replace('>', '&gt;', $this->nomina_idmaestro);
         $this->Texto_tag .= "<td>" . $this->nomina_idmaestro . "</td>\r\n";
   }
   //----- nomina_valor
   function NM_export_nomina_valor()
   {
             nmgp_Form_Num_Val($this->nomina_valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->nomina_valor = NM_charset_to_utf8($this->nomina_valor);
         $this->nomina_valor = str_replace('<', '&lt;', $this->nomina_valor);
         $this->nomina_valor = str_replace('>', '&gt;', $this->nomina_valor);
         $this->Texto_tag .= "<td>" . $this->nomina_valor . "</td>\r\n";
   }
   //----- nov_cesa
   function NM_export_nov_cesa()
   {
         $this->nov_cesa = html_entity_decode($this->nov_cesa, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nov_cesa = strip_tags($this->nov_cesa);
         $this->nov_cesa = NM_charset_to_utf8($this->nov_cesa);
         $this->nov_cesa = str_replace('<', '&lt;', $this->nov_cesa);
         $this->nov_cesa = str_replace('>', '&gt;', $this->nov_cesa);
         $this->Texto_tag .= "<td>" . $this->nov_cesa . "</td>\r\n";
   }
   //----- nov_indem
   function NM_export_nov_indem()
   {
         $this->nov_indem = html_entity_decode($this->nov_indem, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nov_indem = strip_tags($this->nov_indem);
         $this->nov_indem = NM_charset_to_utf8($this->nov_indem);
         $this->nov_indem = str_replace('<', '&lt;', $this->nov_indem);
         $this->nov_indem = str_replace('>', '&gt;', $this->nov_indem);
         $this->Texto_tag .= "<td>" . $this->nov_indem . "</td>\r\n";
   }
   //----- nov_intecesa
   function NM_export_nov_intecesa()
   {
         $this->nov_intecesa = html_entity_decode($this->nov_intecesa, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nov_intecesa = strip_tags($this->nov_intecesa);
         $this->nov_intecesa = NM_charset_to_utf8($this->nov_intecesa);
         $this->nov_intecesa = str_replace('<', '&lt;', $this->nov_intecesa);
         $this->nov_intecesa = str_replace('>', '&gt;', $this->nov_intecesa);
         $this->Texto_tag .= "<td>" . $this->nov_intecesa . "</td>\r\n";
   }
   //----- nov_prima
   function NM_export_nov_prima()
   {
         $this->nov_prima = html_entity_decode($this->nov_prima, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nov_prima = strip_tags($this->nov_prima);
         $this->nov_prima = NM_charset_to_utf8($this->nov_prima);
         $this->nov_prima = str_replace('<', '&lt;', $this->nov_prima);
         $this->nov_prima = str_replace('>', '&gt;', $this->nov_prima);
         $this->Texto_tag .= "<td>" . $this->nov_prima . "</td>\r\n";
   }
   //----- nov_vaca
   function NM_export_nov_vaca()
   {
         $this->nov_vaca = html_entity_decode($this->nov_vaca, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nov_vaca = strip_tags($this->nov_vaca);
         $this->nov_vaca = NM_charset_to_utf8($this->nov_vaca);
         $this->nov_vaca = str_replace('<', '&lt;', $this->nov_vaca);
         $this->nov_vaca = str_replace('>', '&gt;', $this->nov_vaca);
         $this->Texto_tag .= "<td>" . $this->nov_vaca . "</td>\r\n";
   }
   //----- pie_cedula
   function NM_export_pie_cedula()
   {
         $this->pie_cedula = html_entity_decode($this->pie_cedula, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pie_cedula = strip_tags($this->pie_cedula);
         $this->pie_cedula = NM_charset_to_utf8($this->pie_cedula);
         $this->pie_cedula = str_replace('<', '&lt;', $this->pie_cedula);
         $this->pie_cedula = str_replace('>', '&gt;', $this->pie_cedula);
         $this->Texto_tag .= "<td>" . $this->pie_cedula . "</td>\r\n";
   }
   //----- pie_nombre
   function NM_export_pie_nombre()
   {
         $this->pie_nombre = html_entity_decode($this->pie_nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pie_nombre = strip_tags($this->pie_nombre);
         $this->pie_nombre = NM_charset_to_utf8($this->pie_nombre);
         $this->pie_nombre = str_replace('<', '&lt;', $this->pie_nombre);
         $this->pie_nombre = str_replace('>', '&gt;', $this->pie_nombre);
         $this->Texto_tag .= "<td>" . $this->pie_nombre . "</td>\r\n";
   }
   //----- pie_txt
   function NM_export_pie_txt()
   {
         $this->pie_txt = html_entity_decode($this->pie_txt, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pie_txt = strip_tags($this->pie_txt);
         $this->pie_txt = NM_charset_to_utf8($this->pie_txt);
         $this->pie_txt = str_replace('<', '&lt;', $this->pie_txt);
         $this->pie_txt = str_replace('>', '&gt;', $this->pie_txt);
         $this->Texto_tag .= "<td>" . $this->pie_txt . "</td>\r\n";
   }
   //----- sede
   function NM_export_sede()
   {
         $this->sede = html_entity_decode($this->sede, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sede = strip_tags($this->sede);
         $this->sede = NM_charset_to_utf8($this->sede);
         $this->sede = str_replace('<', '&lt;', $this->sede);
         $this->sede = str_replace('>', '&gt;', $this->sede);
         $this->Texto_tag .= "<td>" . $this->sede . "</td>\r\n";
   }
   //----- sede_subcentro
   function NM_export_sede_subcentro()
   {
         $this->sede_subcentro = html_entity_decode($this->sede_subcentro, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sede_subcentro = strip_tags($this->sede_subcentro);
         $this->sede_subcentro = NM_charset_to_utf8($this->sede_subcentro);
         $this->sede_subcentro = str_replace('<', '&lt;', $this->sede_subcentro);
         $this->sede_subcentro = str_replace('>', '&gt;', $this->sede_subcentro);
         $this->Texto_tag .= "<td>" . $this->sede_subcentro . "</td>\r\n";
   }
   //----- separador
   function NM_export_separador()
   {
         $this->separador = html_entity_decode($this->separador, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->separador = strip_tags($this->separador);
         $this->separador = NM_charset_to_utf8($this->separador);
         $this->separador = str_replace('<', '&lt;', $this->separador);
         $this->separador = str_replace('>', '&gt;', $this->separador);
         $this->Texto_tag .= "<td>" . $this->separador . "</td>\r\n";
   }
   //----- separador1
   function NM_export_separador1()
   {
         $this->separador1 = html_entity_decode($this->separador1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->separador1 = strip_tags($this->separador1);
         $this->separador1 = NM_charset_to_utf8($this->separador1);
         $this->separador1 = str_replace('<', '&lt;', $this->separador1);
         $this->separador1 = str_replace('>', '&gt;', $this->separador1);
         $this->Texto_tag .= "<td>" . $this->separador1 . "</td>\r\n";
   }
   //----- sld_bce
   function NM_export_sld_bce()
   {
         $this->sld_bce = html_entity_decode($this->sld_bce, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sld_bce = strip_tags($this->sld_bce);
         $this->sld_bce = NM_charset_to_utf8($this->sld_bce);
         $this->sld_bce = str_replace('<', '&lt;', $this->sld_bce);
         $this->sld_bce = str_replace('>', '&gt;', $this->sld_bce);
         $this->Texto_tag .= "<td>" . $this->sld_bce . "</td>\r\n";
   }
   //----- sld_bpr
   function NM_export_sld_bpr()
   {
         $this->sld_bpr = html_entity_decode($this->sld_bpr, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sld_bpr = strip_tags($this->sld_bpr);
         $this->sld_bpr = NM_charset_to_utf8($this->sld_bpr);
         $this->sld_bpr = str_replace('<', '&lt;', $this->sld_bpr);
         $this->sld_bpr = str_replace('>', '&gt;', $this->sld_bpr);
         $this->Texto_tag .= "<td>" . $this->sld_bpr . "</td>\r\n";
   }
   //----- sld_bva
   function NM_export_sld_bva()
   {
         $this->sld_bva = html_entity_decode($this->sld_bva, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sld_bva = strip_tags($this->sld_bva);
         $this->sld_bva = NM_charset_to_utf8($this->sld_bva);
         $this->sld_bva = str_replace('<', '&lt;', $this->sld_bva);
         $this->sld_bva = str_replace('>', '&gt;', $this->sld_bva);
         $this->Texto_tag .= "<td>" . $this->sld_bva . "</td>\r\n";
   }
   //----- sld_pro
   function NM_export_sld_pro()
   {
         $this->sld_pro = html_entity_decode($this->sld_pro, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sld_pro = strip_tags($this->sld_pro);
         $this->sld_pro = NM_charset_to_utf8($this->sld_pro);
         $this->sld_pro = str_replace('<', '&lt;', $this->sld_pro);
         $this->sld_pro = str_replace('>', '&gt;', $this->sld_pro);
         $this->Texto_tag .= "<td>" . $this->sld_pro . "</td>\r\n";
   }
   //----- tot
   function NM_export_tot()
   {
         $this->tot = html_entity_decode($this->tot, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tot = strip_tags($this->tot);
         $this->tot = NM_charset_to_utf8($this->tot);
         $this->tot = str_replace('<', '&lt;', $this->tot);
         $this->tot = str_replace('>', '&gt;', $this->tot);
         $this->Texto_tag .= "<td>" . $this->tot . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_chart_title'] ?> rh_liquidacion :: RTF</TITLE>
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
<form name="Fdown" method="get" action="pdfreport_rh_liquidacion_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="pdfreport_rh_liquidacion"> 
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

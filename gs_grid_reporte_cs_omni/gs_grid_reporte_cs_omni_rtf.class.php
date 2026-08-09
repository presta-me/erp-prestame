<?php

class gs_grid_reporte_cs_omni_rtf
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
                   nm_limpa_str_gs_grid_reporte_cs_omni($cadapar[1]);
                   nm_protect_num_gs_grid_reporte_cs_omni($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['gs_grid_reporte_cs_omni']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "gs_grid_reporte_cs_omni_total.class.php"); 
      $this->Tot      = new gs_grid_reporte_cs_omni_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_gs_grid_reporte_cs_omni";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "gs_grid_reporte_cs_omni.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_reporte_cs_omni']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->gs_consulta_convenio = $Busca_temp['gs_consulta_convenio']; 
          $tmp_pos = strpos($this->gs_consulta_convenio, "##@@");
          if ($tmp_pos !== false && !is_array($this->gs_consulta_convenio))
          {
              $this->gs_consulta_convenio = substr($this->gs_consulta_convenio, 0, $tmp_pos);
          }
          $this->gs_consulta_lab_empresa = $Busca_temp['gs_consulta_lab_empresa']; 
          $tmp_pos = strpos($this->gs_consulta_lab_empresa, "##@@");
          if ($tmp_pos !== false && !is_array($this->gs_consulta_lab_empresa))
          {
              $this->gs_consulta_lab_empresa = substr($this->gs_consulta_lab_empresa, 0, $tmp_pos);
          }
          $this->gs_agenda_start_date = $Busca_temp['gs_agenda_start_date']; 
          $tmp_pos = strpos($this->gs_agenda_start_date, "##@@");
          if ($tmp_pos !== false && !is_array($this->gs_agenda_start_date))
          {
              $this->gs_agenda_start_date = substr($this->gs_agenda_start_date, 0, $tmp_pos);
          }
          $this->gs_agenda_start_date_2 = $Busca_temp['gs_agenda_start_date_input_2']; 
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['nombre_sucursal_empre'])) ? $this->New_label['nombre_sucursal_empre'] : "NOMBRE_SUCURSAL_EMPRESA"; 
          if ($Cada_col == "nombre_sucursal_empre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_consulta_lab_empresa'])) ? $this->New_label['gs_consulta_lab_empresa'] : "NOMBRE_ENTIDAD"; 
          if ($Cada_col == "gs_consulta_lab_empresa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_consulta_fecha'])) ? $this->New_label['gs_consulta_fecha'] : "FECHAREALIZACIONEXAMEN"; 
          if ($Cada_col == "gs_consulta_fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empresa_certificado'])) ? $this->New_label['empresa_certificado'] : "EMPRESA_CERTIFICADO"; 
          if ($Cada_col == "empresa_certificado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_identificacion'])) ? $this->New_label['clientes_identificacion'] : "ID_TRABAJADOR"; 
          if ($Cada_col == "clientes_identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_razon_social'])) ? $this->New_label['clientes_razon_social'] : "NOMBRE_TRABAJADOR"; 
          if ($Cada_col == "clientes_razon_social" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_sexo'])) ? $this->New_label['clientes_sexo'] : "GENERO"; 
          if ($Cada_col == "clientes_sexo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estrato'])) ? $this->New_label['estrato'] : "ESTRATO"; 
          if ($Cada_col == "estrato" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['edad'])) ? $this->New_label['edad'] : "EDAD"; 
          if ($Cada_col == "edad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_nivel_estudio_gs'])) ? $this->New_label['clientes_nivel_estudio_gs'] : "ESCOLARIDAD"; 
          if ($Cada_col == "clientes_nivel_estudio_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_estado_civil'])) ? $this->New_label['clientes_estado_civil'] : "ESTADO_CIVIL"; 
          if ($Cada_col == "clientes_estado_civil" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_grupo_sanguineo_gs'])) ? $this->New_label['clientes_grupo_sanguineo_gs'] : "GRUPO_SANGUINEO"; 
          if ($Cada_col == "clientes_grupo_sanguineo_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_eps_gs'])) ? $this->New_label['clientes_eps_gs'] : "ENTIDAD_SALUD"; 
          if ($Cada_col == "clientes_eps_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_fondo_pensiones_gs'])) ? $this->New_label['clientes_fondo_pensiones_gs'] : "ENTIDAD_PENSION"; 
          if ($Cada_col == "clientes_fondo_pensiones_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_consulta_lab_cargo'])) ? $this->New_label['gs_consulta_lab_cargo'] : "CARGO"; 
          if ($Cada_col == "gs_consulta_lab_cargo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_consulta_lab_tipo_consulta'])) ? $this->New_label['gs_consulta_lab_tipo_consulta'] : "TIPO_EXAMEN_REALIZADO"; 
          if ($Cada_col == "gs_consulta_lab_tipo_consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_concepto_medico'])) ? $this->New_label['tipo_concepto_medico'] : "TIPO_CONCEPTO_MEDICO"; 
          if ($Cada_col == "tipo_concepto_medico" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['biologicos_actual'])) ? $this->New_label['biologicos_actual'] : "BIOLOGICOS_ACTUAL"; 
          if ($Cada_col == "biologicos_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fisicos_actual'])) ? $this->New_label['fisicos_actual'] : "FISICOS_actual"; 
          if ($Cada_col == "fisicos_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['quimicos_actual'])) ? $this->New_label['quimicos_actual'] : "QUIMICOS_actual"; 
          if ($Cada_col == "quimicos_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['biomecanicos_actual'])) ? $this->New_label['biomecanicos_actual'] : "BIOMECANICOS_actual"; 
          if ($Cada_col == "biomecanicos_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['psicosociales_actual'])) ? $this->New_label['psicosociales_actual'] : "PSICOSOCIALES_actual"; 
          if ($Cada_col == "psicosociales_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['condiciones_seguridad_a'])) ? $this->New_label['condiciones_seguridad_a'] : "CONDICIONES_SEGURIDAD_actual"; 
          if ($Cada_col == "condiciones_seguridad_a" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fenomenos_naturales_a'])) ? $this->New_label['fenomenos_naturales_a'] : "FENOMENOS_NATURALES_actual"; 
          if ($Cada_col == "fenomenos_naturales_a" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['enfermedad_laboral'])) ? $this->New_label['enfermedad_laboral'] : "ENFERMEDAD_LABORAL"; 
          if ($Cada_col == "enfermedad_laboral" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidente_trabajo'])) ? $this->New_label['accidente_trabajo'] : "ACCIDENTE_TRABAJO"; 
          if ($Cada_col == "accidente_trabajo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_fumador'])) ? $this->New_label['tipo_fumador'] : "TIPO_FUMADOR"; 
          if ($Cada_col == "tipo_fumador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tiempo_bebedor'])) ? $this->New_label['tiempo_bebedor'] : "TIEMPO_BEBEDOR"; 
          if ($Cada_col == "tiempo_bebedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['deporte'])) ? $this->New_label['deporte'] : "DEPORTE"; 
          if ($Cada_col == "deporte" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['peso_ef'])) ? $this->New_label['peso_ef'] : "PESO"; 
          if ($Cada_col == "peso_ef" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['talla_ef'])) ? $this->New_label['talla_ef'] : "TALLA"; 
          if ($Cada_col == "talla_ef" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['imc_ef'])) ? $this->New_label['imc_ef'] : "IMC"; 
          if ($Cada_col == "imc_ef" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['imc_rango'])) ? $this->New_label['imc_rango'] : "IMC_RANGO"; 
          if ($Cada_col == "imc_rango" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_lejana_oi'])) ? $this->New_label['vision_lejana_oi'] : "VISION_LEJANA_OI"; 
          if ($Cada_col == "vision_lejana_oi" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_cercana_oi'])) ? $this->New_label['vision_cercana_oi'] : "VISION_CERCANA_OI"; 
          if ($Cada_col == "vision_cercana_oi" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_lejana_od'])) ? $this->New_label['vision_lejana_od'] : "VISION_LEJANA_OD"; 
          if ($Cada_col == "vision_lejana_od" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_cercana_od'])) ? $this->New_label['vision_cercana_od'] : "VISION_CERCANA_OD"; 
          if ($Cada_col == "vision_cercana_od" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_lejana_ao'])) ? $this->New_label['vision_lejana_ao'] : "VISION_LEJANA_AO"; 
          if ($Cada_col == "vision_lejana_ao" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['vision_cercana_ao'])) ? $this->New_label['vision_cercana_ao'] : "VISION_CERCANA_AO"; 
          if ($Cada_col == "vision_cercana_ao" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['diagnosticos'])) ? $this->New_label['diagnosticos'] : "EF_DIAGNOSTICO"; 
          if ($Cada_col == "diagnosticos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['audiometria_cie10'])) ? $this->New_label['audiometria_cie10'] : "AUDIOMETRIA_CIE10"; 
          if ($Cada_col == "audiometria_cie10" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['optometria_diagnostico'])) ? $this->New_label['optometria_diagnostico'] : "OPTOMETRIA_DIAGNOSTICO"; 
          if ($Cada_col == "optometria_diagnostico" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['interpretacion_visiometria'])) ? $this->New_label['interpretacion_visiometria'] : "INTERPRETACION_VISIOMETRIA"; 
          if ($Cada_col == "interpretacion_visiometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['espirometria'])) ? $this->New_label['espirometria'] : "INTERPRETACION_ESPIROMETRIA"; 
          if ($Cada_col == "espirometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['visiometria'])) ? $this->New_label['visiometria'] : "Visiometria Ojo Derecho"; 
          if ($Cada_col == "visiometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['visiometria_iz'])) ? $this->New_label['visiometria_iz'] : "Visiometria Ojo Izquierdo"; 
          if ($Cada_col == "visiometria_iz" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['optometria'])) ? $this->New_label['optometria'] : "Optometría Ojo Derecho"; 
          if ($Cada_col == "optometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['optometria_iz'])) ? $this->New_label['optometria_iz'] : "optometría Ojo Izquierdo"; 
          if ($Cada_col == "optometria_iz" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_consulta_estado'])) ? $this->New_label['gs_consulta_estado'] : "Estado"; 
          if ($Cada_col == "gs_consulta_estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['gs_agenda_category'])) ? $this->New_label['gs_agenda_category'] : "Category"; 
          if ($Cada_col == "gs_agenda_category" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_id_cliente'])) ? $this->New_label['clientes_id_cliente'] : "Id Cliente"; 
          if ($Cada_col == "clientes_id_cliente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_tipo'])) ? $this->New_label['clientes_tipo'] : "Tipo"; 
          if ($Cada_col == "clientes_tipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_tipo_identi'])) ? $this->New_label['clientes_tipo_identi'] : "Tipo Identi"; 
          if ($Cada_col == "clientes_tipo_identi" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_primer_nom'])) ? $this->New_label['clientes_primer_nom'] : "Primer Nom"; 
          if ($Cada_col == "clientes_primer_nom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clientes_segundo_nom'])) ? $this->New_label['clientes_segundo_nom'] : "Segundo Nom"; 
          if ($Cada_col == "clientes_segundo_nom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, str_replace (convert(char(10),gs_consulta.fecha,102), '.', '-') + ' ' + convert(char(8),gs_consulta.fecha,20) as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, str_replace (convert(char(10),clientes.fecha_nacimiento,102), '.', '-') + ' ' + convert(char(8),clientes.fecha_nacimiento,20) as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.fecha as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.fecha_nacimiento as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, convert(char(23),gs_consulta.fecha,121) as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, convert(char(23),clientes.fecha_nacimiento,121) as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.fecha as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.fecha_nacimiento as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, EXTEND(gs_consulta.fecha, YEAR TO FRACTION) as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, EXTEND(clientes.fecha_nacimiento, YEAR TO DAY) as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT gs_consulta.lab_empresa as gs_consulta_lab_empresa, gs_consulta.fecha as gs_consulta_fecha, clientes.identificacion as clientes_identificacion, clientes.razon_social as clientes_razon_social, clientes.sexo as clientes_sexo, clientes.nivel_estudio_gs as clientes_nivel_estudio_gs, clientes.estado_civil as clientes_estado_civil, clientes.grupo_sanguineo_gs as clientes_grupo_sanguineo_gs, clientes.eps_gs as clientes_eps_gs, clientes.fondo_pensiones_gs as clientes_fondo_pensiones_gs, gs_consulta.lab_cargo as gs_consulta_lab_cargo, gs_consulta.lab_tipo_consulta as gs_consulta_lab_tipo_consulta, gs_consulta.estado as gs_consulta_estado, gs_agenda.category as gs_agenda_category, clientes.id_cliente as clientes_id_cliente, clientes.tipo as clientes_tipo, clientes.tipo_identi as clientes_tipo_identi, clientes.primer_nom as clientes_primer_nom, clientes.segundo_nom as clientes_segundo_nom, clientes.fecha_nacimiento as clientes_fecha_nacimiento, gs_consulta.consulta as gs_consulta_consulta, gs_consulta.control as gs_consulta_control from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['order_grid'];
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
         $this->gs_consulta_lab_empresa = $rs->fields[0] ;  
         $this->gs_consulta_lab_empresa = (string)$this->gs_consulta_lab_empresa;
         $this->gs_consulta_fecha = $rs->fields[1] ;  
         $this->clientes_identificacion = $rs->fields[2] ;  
         $this->clientes_razon_social = $rs->fields[3] ;  
         $this->clientes_sexo = $rs->fields[4] ;  
         $this->clientes_sexo = (string)$this->clientes_sexo;
         $this->clientes_nivel_estudio_gs = $rs->fields[5] ;  
         $this->clientes_nivel_estudio_gs = (string)$this->clientes_nivel_estudio_gs;
         $this->clientes_estado_civil = $rs->fields[6] ;  
         $this->clientes_estado_civil = (string)$this->clientes_estado_civil;
         $this->clientes_grupo_sanguineo_gs = $rs->fields[7] ;  
         $this->clientes_grupo_sanguineo_gs = (string)$this->clientes_grupo_sanguineo_gs;
         $this->clientes_eps_gs = $rs->fields[8] ;  
         $this->clientes_eps_gs = (string)$this->clientes_eps_gs;
         $this->clientes_fondo_pensiones_gs = $rs->fields[9] ;  
         $this->clientes_fondo_pensiones_gs = (string)$this->clientes_fondo_pensiones_gs;
         $this->gs_consulta_lab_cargo = $rs->fields[10] ;  
         $this->gs_consulta_lab_tipo_consulta = $rs->fields[11] ;  
         $this->gs_consulta_estado = $rs->fields[12] ;  
         $this->gs_consulta_estado = (string)$this->gs_consulta_estado;
         $this->gs_agenda_category = $rs->fields[13] ;  
         $this->gs_agenda_category = (string)$this->gs_agenda_category;
         $this->clientes_id_cliente = $rs->fields[14] ;  
         $this->clientes_id_cliente = (string)$this->clientes_id_cliente;
         $this->clientes_tipo = $rs->fields[15] ;  
         $this->clientes_tipo = (string)$this->clientes_tipo;
         $this->clientes_tipo_identi = $rs->fields[16] ;  
         $this->clientes_tipo_identi = (string)$this->clientes_tipo_identi;
         $this->clientes_primer_nom = $rs->fields[17] ;  
         $this->clientes_segundo_nom = $rs->fields[18] ;  
         $this->clientes_fecha_nacimiento = $rs->fields[19] ;  
         $this->gs_consulta_consulta = $rs->fields[20] ;  
         $this->gs_consulta_consulta = (string)$this->gs_consulta_consulta;
         $this->gs_consulta_control = $rs->fields[21] ;  
         $this->gs_consulta_control = (string)$this->gs_consulta_control;
         //----- lookup - gs_consulta_lab_empresa
         $this->look_gs_consulta_lab_empresa = $this->gs_consulta_lab_empresa; 
         $this->Lookup->lookup_gs_consulta_lab_empresa($this->look_gs_consulta_lab_empresa, $this->gs_consulta_lab_empresa) ; 
         $this->look_gs_consulta_lab_empresa = ($this->look_gs_consulta_lab_empresa == "&nbsp;") ? "" : $this->look_gs_consulta_lab_empresa; 
         //----- lookup - clientes_sexo
         $this->look_clientes_sexo = $this->clientes_sexo; 
         $this->Lookup->lookup_clientes_sexo($this->look_clientes_sexo, $this->clientes_sexo) ; 
         $this->look_clientes_sexo = ($this->look_clientes_sexo == "&nbsp;") ? "" : $this->look_clientes_sexo; 
         //----- lookup - clientes_nivel_estudio_gs
         $this->look_clientes_nivel_estudio_gs = $this->clientes_nivel_estudio_gs; 
         $this->Lookup->lookup_clientes_nivel_estudio_gs($this->look_clientes_nivel_estudio_gs, $this->clientes_nivel_estudio_gs) ; 
         $this->look_clientes_nivel_estudio_gs = ($this->look_clientes_nivel_estudio_gs == "&nbsp;") ? "" : $this->look_clientes_nivel_estudio_gs; 
         //----- lookup - clientes_estado_civil
         $this->look_clientes_estado_civil = $this->clientes_estado_civil; 
         $this->Lookup->lookup_clientes_estado_civil($this->look_clientes_estado_civil, $this->clientes_estado_civil) ; 
         $this->look_clientes_estado_civil = ($this->look_clientes_estado_civil == "&nbsp;") ? "" : $this->look_clientes_estado_civil; 
         //----- lookup - clientes_grupo_sanguineo_gs
         $this->look_clientes_grupo_sanguineo_gs = $this->clientes_grupo_sanguineo_gs; 
         $this->Lookup->lookup_clientes_grupo_sanguineo_gs($this->look_clientes_grupo_sanguineo_gs, $this->clientes_grupo_sanguineo_gs) ; 
         $this->look_clientes_grupo_sanguineo_gs = ($this->look_clientes_grupo_sanguineo_gs == "&nbsp;") ? "" : $this->look_clientes_grupo_sanguineo_gs; 
         //----- lookup - clientes_eps_gs
         $this->look_clientes_eps_gs = $this->clientes_eps_gs; 
         $this->Lookup->lookup_clientes_eps_gs($this->look_clientes_eps_gs, $this->clientes_eps_gs) ; 
         $this->look_clientes_eps_gs = ($this->look_clientes_eps_gs == "&nbsp;") ? "" : $this->look_clientes_eps_gs; 
         //----- lookup - clientes_fondo_pensiones_gs
         $this->look_clientes_fondo_pensiones_gs = $this->clientes_fondo_pensiones_gs; 
         $this->Lookup->lookup_clientes_fondo_pensiones_gs($this->look_clientes_fondo_pensiones_gs, $this->clientes_fondo_pensiones_gs) ; 
         $this->look_clientes_fondo_pensiones_gs = ($this->look_clientes_fondo_pensiones_gs == "&nbsp;") ? "" : $this->look_clientes_fondo_pensiones_gs; 
         //----- lookup - gs_consulta_lab_tipo_consulta
         $this->look_gs_consulta_lab_tipo_consulta = $this->gs_consulta_lab_tipo_consulta; 
         $this->Lookup->lookup_gs_consulta_lab_tipo_consulta($this->look_gs_consulta_lab_tipo_consulta, $this->gs_consulta_lab_tipo_consulta) ; 
         $this->look_gs_consulta_lab_tipo_consulta = ($this->look_gs_consulta_lab_tipo_consulta == "&nbsp;") ? "" : $this->look_gs_consulta_lab_tipo_consulta; 
         //----- lookup - gs_consulta_estado
         $this->look_gs_consulta_estado = $this->gs_consulta_estado; 
         $this->Lookup->lookup_gs_consulta_estado($this->look_gs_consulta_estado); 
         $this->look_gs_consulta_estado = ($this->look_gs_consulta_estado == "&nbsp;") ? "" : $this->look_gs_consulta_estado; 
         //----- lookup - gs_agenda_category
         $this->look_gs_agenda_category = $this->gs_agenda_category; 
         $this->Lookup->lookup_gs_agenda_category($this->look_gs_agenda_category, $this->gs_agenda_category) ; 
         $this->look_gs_agenda_category = ($this->look_gs_agenda_category == "&nbsp;") ? "" : $this->look_gs_agenda_category; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  $id_consulta = $this->gs_consulta_consulta ;
$id_control = $this->gs_consulta_control ;

$this->nombre_sucursal_empre  = "Popayán";

$this->empresa_certificado  = $this->gs_consulta_lab_empresa ;


if(!empty($this->clientes_fecha_nacimiento ))
{
	$fecha_n = $this->clientes_fecha_nacimiento ;

	$c=strtotime($this->gs_consulta_fecha );
	$fecha_c = date("Y-m-d", $c);
	$n=strtotime($fecha_n);
	$fecha_n = date("Y-m-d", $n);
	$array_edad = $this->nm_data->Dif_Datas_2($fecha_n, "yyyy-mm-dd", $fecha_c, "yyyy-mm-dd", 1);
	$this->edad  = $array_edad[2];
}
else
{
	$this->edad  = "No definido";
	$this->NM_field_style["age"] = "background-color:#f54242;";
}
 
      $nm_select = "SELECT (SELECT concepto FROM gs_list_concepto WHERE id_concepto = concepto_medico) FROM gs_concepto_laboral WHERE consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipocon = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_tipocon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipocon = false;
          $this->ds_tipocon_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_tipocon ))
	{
	$this->tipo_concepto_medico  = $this->ds_tipocon[0][0];
	}
else
	{
	$this->tipo_concepto_medico  = "Sin Concepto";
	}
 
      $nm_select = "SELECT biologicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY biologicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_biologicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_biologicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_biologicos = false;
          $this->ds_biologicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->biologicos_actual  = $this->RIESGOS($this->ds_biologicos[0][0]);

 
      $nm_select = "SELECT fisicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY fisicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fisicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fisicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fisicos = false;
          $this->ds_fisicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->fisicos_actual  = $this->RIESGOS($this->ds_fisicos[0][0]);

 
      $nm_select = "SELECT quimicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY quimicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_quimicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_quimicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_quimicos = false;
          $this->ds_quimicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->quimicos_actual  = $this->RIESGOS($this->ds_quimicos[0][0]);


 
      $nm_select = "SELECT biomecanicos FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY biomecanicos"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_biomecanicos = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_biomecanicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_biomecanicos = false;
          $this->ds_biomecanicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->biomecanicos_actual  = $this->RIESGOS($this->ds_biomecanicos[0][0]);

 
      $nm_select = "SELECT psicosociales FROM gs_consulta_laboral WHERE consulta = $this->gs_consulta_consulta   AND control = $this->gs_consulta_control   ORDER BY psicosociales"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_psicosociales = array();
     if ($this->gs_consulta_consulta !== "" && $this->gs_consulta_control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_psicosociales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_psicosociales = false;
          $this->ds_psicosociales_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->psicosociales_actual  = $this->RIESGOS($this->ds_psicosociales[0][0]);

$arr_enflaboral = array();
 
      $nm_select = "SELECT (SELECT CONCAT(cod4,\"-\",desc4) FROM gs_list_cie10 WHERE id_cie10 = id_codcie10) FROM gs_laboral_enfermedad WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnostico = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_diagnostico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diagnostico = false;
          $this->ds_diagnostico_erro = $this->Db->ErrorMsg();
      } 
;
$c = count($this->ds_diagnostico );
if($c>0)
{
	for($t=0;$t<$c;$t++)
	{
		$arr_enflaboral[$t] = $this->ds_diagnostico[$t][0];
	}
}
$texto_enflaboral = implode("<br>",$arr_enflaboral);
$this->enfermedad_laboral  = $texto_enflaboral;


 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_habitos WHERE habito =2 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fuma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_fuma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fuma = false;
          $this->ds_fuma_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_fuma ))
	{
	$str_fuma = $this->ds_fuma[0][0]." ".$this->ds_fuma[0][1]." ".$this->ds_fuma[0][2];
	}
else
	{
	$str_fuma = "No fumador";
	}
$this->tipo_fumador  = $str_fuma;
 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_habitos WHERE habito =1 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bebe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_bebe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bebe = false;
          $this->ds_bebe_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_bebe ))
	{
	$str_bebe = $this->ds_bebe[0][0]." ".$this->ds_bebe[0][1]." ".$this->ds_bebe[0][2];
	}
else
	{
	$str_bebe = "No bebedor";
	}
$this->tiempo_bebedor  = $str_bebe;

 
      $nm_select = "SELECT cantidad, frecuencia, observaciones FROM gs_laboral_actividad WHERE habito =1 and consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_deporte = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_deporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_deporte = false;
          $this->ds_deporte_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_deporte ))
	{
	$str_deporte = $this->ds_deporte[0][0]." ".$this->ds_deporte[0][1]." ".$this->ds_deporte[0][2];
	}
else
	{
	$str_deporte = "No practica";
	}
$this->deporte  = $str_deporte;

 
      $nm_select = "SELECT typ_peso, typ_talla, typ_imc FROM gs_examen_fisico WHERE consulta = $id_consulta and control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fisico = array();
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
                        $this->ds_fisico[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fisico = false;
          $this->ds_fisico_erro = $this->Db->ErrorMsg();
      } 
;
$this->peso_ef  = $this->ds_fisico[0][0];
$this->talla_ef  = $this->ds_fisico[0][1];
$this->imc_ef  = $this->ds_fisico[0][2];



if($this->imc_ef  >= 18.5 and $this->imc_ef  < 25) 
	{
	$this->imc_rango  = "NORMAL";
	}

if($this->imc_ef  >= 25 and $this->imc_ef  < 30) 
	{
	$this->imc_rango  = "SOBREPESO";
	}

if($this->imc_ef  >= 30 and $this->imc_ef  < 35) 
	{
	$this->imc_rango  = "OBESIDAD GRADO I";
	}

if($this->imc_ef  >= 35 and $this->imc_ef  < 40) 
	{
	$this->imc_rango  = "OBESIDAD GRADO II";
	}

if($this->imc_ef  >= 40) 
	{
	$this->imc_rango  = "OBESIDAD GRADO III";
	}




 
      $nm_select = "SELECT Restricciones, obs_restricciones, concepto_otro, concepto_medico, observaciones_concepto, recomendaciones FROM gs_concepto_laboral WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_concepto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_concepto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_concepto = false;
          $this->ds_concepto_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->ds_concepto[0][5]))
{
	$this->recomendaciones_1  = $this->ds_concepto[0][5];
}
if(!empty($this->ds_concepto[0][1]))
{
	$obs_restricciones = $this->ds_concepto[0][1];
}
else
{
	$obs_restricciones = "";
}

if(!empty($this->ds_concepto[0][4]))
{
	$obs_concepto = $this->ds_concepto[0][4];
}
else
{
	$obs_concepto = "";
}
$this->observaciones_finales  = $obs_concepto."<br>".$obs_restricciones;

if(!empty($this->ds_concepto[0][3]))
{
	$concepto_id = $this->ds_concepto[0][3];
	 
      $nm_select = "SELECT concepto FROM gs_list_concepto WHERE id_concepto = $concepto_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cl = false;
          $this->ds_cl_erro = $this->Db->ErrorMsg();
      } 
;
	$text_concepto = $this->ds_cl[0][0];
}
else
{
	$text_concepto = "";
}
if(!empty($this->ds_concepto[0][0]))
{	   
	$restriccion_id = $this->ds_concepto[0][0];
	 
      $nm_select = "SELECT restricciones FROM gs_list_restricciones WHERE id_restricciones = $restriccion_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_re = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_re[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_re = false;
          $this->ds_re_erro = $this->Db->ErrorMsg();
      } 
;
	$text_restriccion = $this->ds_re[0][0];
}
else
{
	$text_restriccion ="";
}
$this->concepto_aptitud  = $text_concepto."<br>".$text_restriccion;

$arr_habitos = $this->HABITOS($id_consulta,$id_control);

$texto_conductas = implode("<br>",$arr_habitos);
$conductas_preventivas  = $texto_conductas;

$arr_diagnostico = array();
 
      $nm_select = "SELECT (SELECT CONCAT(cod4,\"-\",desc4) FROM gs_list_cie10 WHERE id_cie10 = id_codcie10) FROM gs_diagnostico WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diag = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_diag[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diag = false;
          $this->ds_diag_erro = $this->Db->ErrorMsg();
      } 
;
$c = count($this->ds_diag );
if($c>0)
{
	for($t=0;$t<$c;$t++)
	{
		$arr_diagnostico[$t] = $this->ds_diag[$t][0];
	}
}
$texto_diagnosticos = implode("<br>",$arr_diagnostico);
$this->diagnosticos  = $texto_diagnosticos;

$oido_right = "";
$oido_left = "";
$ojo_right = "";
$ojo_left = "";

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_derecho), oido_derecho_res, oido_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oido_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oido_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oido_derecho = false;
          $this->ds_oido_derecho_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_oido_derecho ))
{
	$oido_right = $this->ds_oido_derecho[0][0]." ".$this->ds_oido_derecho[0][1]." ".$this->ds_oido_derecho[0][2]; 
}
else
{
	$oido_right = "No realizado";
}

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = oido_izquierdo), oido_izquierdo_res, oido_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_oido_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_oido_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_oido_izquierdo = false;
          $this->ds_oido_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_oido_izquierdo ))
{
	$oido_left = $this->ds_oido_izquierdo[0][0]." ".$this->ds_oido_izquierdo[0][1]." ".$this->ds_oido_izquierdo[0][2]; 
}
else
{
	$oido_left = "No realizado";
}
$this->audiometria   = $oido_right;
$this->audiometria_iz  = $oido_left;

 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_derecho), ojo_derecho_res, ojo_derecho_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ojo_derecho = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ojo_derecho[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ojo_derecho = false;
          $this->ds_ojo_derecho_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_ojo_derecho ))
{
	$ojo_right = $this->ds_ojo_derecho[0][0]." ".$this->ds_ojo_derecho[0][1]." ".$this->ds_ojo_derecho[0][2]; 
}
else
{
	$ojo_right = "No realizado";
}
 
      $nm_select = "SELECT (SELECT descripcion FROM gs_list_normal WHERE id_normal  = ojo_izquierdo), ojo_izquierdo_res, ojo_izquierdo_obs FROM gs_lab_paraclinicos WHERE consulta = $id_consulta AND control = $id_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ojo_izquierdo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_ojo_izquierdo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ojo_izquierdo = false;
          $this->ds_ojo_izquierdo_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_ojo_izquierdo ))
{
	$ojo_left = $this->ds_ojo_izquierdo[0][0]." ".$this->ds_ojo_izquierdo[0][1]." ".$this->ds_ojo_izquierdo[0][2]; 
}
else
{
	$ojo_left = "No realizado";
}
$this->visiometria  = $ojo_right;
$this->visiometria_iz  = $ojo_left;
$this->optometria  = "";
$this->optometria_iz  = "";
$this->espirometria  = "";
$this->psicosensometrico  = "";
$this->toxicologica  = "";
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- nombre_sucursal_empre
   function NM_export_nombre_sucursal_empre()
   {
         $this->nombre_sucursal_empre = html_entity_decode($this->nombre_sucursal_empre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre_sucursal_empre = strip_tags($this->nombre_sucursal_empre);
         $this->nombre_sucursal_empre = NM_charset_to_utf8($this->nombre_sucursal_empre);
         $this->nombre_sucursal_empre = str_replace('<', '&lt;', $this->nombre_sucursal_empre);
         $this->nombre_sucursal_empre = str_replace('>', '&gt;', $this->nombre_sucursal_empre);
         $this->Texto_tag .= "<td>" . $this->nombre_sucursal_empre . "</td>\r\n";
   }
   //----- gs_consulta_lab_empresa
   function NM_export_gs_consulta_lab_empresa()
   {
         nmgp_Form_Num_Val($this->look_gs_consulta_lab_empresa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_gs_consulta_lab_empresa = NM_charset_to_utf8($this->look_gs_consulta_lab_empresa);
         $this->look_gs_consulta_lab_empresa = str_replace('<', '&lt;', $this->look_gs_consulta_lab_empresa);
         $this->look_gs_consulta_lab_empresa = str_replace('>', '&gt;', $this->look_gs_consulta_lab_empresa);
         $this->Texto_tag .= "<td>" . $this->look_gs_consulta_lab_empresa . "</td>\r\n";
   }
   //----- gs_consulta_fecha
   function NM_export_gs_consulta_fecha()
   {
             if (substr($this->gs_consulta_fecha, 10, 1) == "-") 
             { 
                 $this->gs_consulta_fecha = substr($this->gs_consulta_fecha, 0, 10) . " " . substr($this->gs_consulta_fecha, 11);
             } 
             if (substr($this->gs_consulta_fecha, 13, 1) == ".") 
             { 
                $this->gs_consulta_fecha = substr($this->gs_consulta_fecha, 0, 13) . ":" . substr($this->gs_consulta_fecha, 14, 2) . ":" . substr($this->gs_consulta_fecha, 17);
             } 
             $conteudo_x =  $this->gs_consulta_fecha;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->gs_consulta_fecha, "YYYY-MM-DD HH:II:SS  ");
                 $this->gs_consulta_fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa"));
             } 
         $this->gs_consulta_fecha = NM_charset_to_utf8($this->gs_consulta_fecha);
         $this->gs_consulta_fecha = str_replace('<', '&lt;', $this->gs_consulta_fecha);
         $this->gs_consulta_fecha = str_replace('>', '&gt;', $this->gs_consulta_fecha);
         $this->Texto_tag .= "<td>" . $this->gs_consulta_fecha . "</td>\r\n";
   }
   //----- empresa_certificado
   function NM_export_empresa_certificado()
   {
         $this->empresa_certificado = html_entity_decode($this->empresa_certificado, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->empresa_certificado = strip_tags($this->empresa_certificado);
         $this->empresa_certificado = NM_charset_to_utf8($this->empresa_certificado);
         $this->empresa_certificado = str_replace('<', '&lt;', $this->empresa_certificado);
         $this->empresa_certificado = str_replace('>', '&gt;', $this->empresa_certificado);
         $this->Texto_tag .= "<td>" . $this->empresa_certificado . "</td>\r\n";
   }
   //----- clientes_identificacion
   function NM_export_clientes_identificacion()
   {
         $this->clientes_identificacion = html_entity_decode($this->clientes_identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->clientes_identificacion = strip_tags($this->clientes_identificacion);
         $this->clientes_identificacion = NM_charset_to_utf8($this->clientes_identificacion);
         $this->clientes_identificacion = str_replace('<', '&lt;', $this->clientes_identificacion);
         $this->clientes_identificacion = str_replace('>', '&gt;', $this->clientes_identificacion);
         $this->Texto_tag .= "<td>" . $this->clientes_identificacion . "</td>\r\n";
   }
   //----- clientes_razon_social
   function NM_export_clientes_razon_social()
   {
         $this->clientes_razon_social = html_entity_decode($this->clientes_razon_social, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->clientes_razon_social = strip_tags($this->clientes_razon_social);
         $this->clientes_razon_social = NM_charset_to_utf8($this->clientes_razon_social);
         $this->clientes_razon_social = str_replace('<', '&lt;', $this->clientes_razon_social);
         $this->clientes_razon_social = str_replace('>', '&gt;', $this->clientes_razon_social);
         $this->Texto_tag .= "<td>" . $this->clientes_razon_social . "</td>\r\n";
   }
   //----- clientes_sexo
   function NM_export_clientes_sexo()
   {
         nmgp_Form_Num_Val($this->look_clientes_sexo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_sexo = NM_charset_to_utf8($this->look_clientes_sexo);
         $this->look_clientes_sexo = str_replace('<', '&lt;', $this->look_clientes_sexo);
         $this->look_clientes_sexo = str_replace('>', '&gt;', $this->look_clientes_sexo);
         $this->Texto_tag .= "<td>" . $this->look_clientes_sexo . "</td>\r\n";
   }
   //----- estrato
   function NM_export_estrato()
   {
         $this->estrato = html_entity_decode($this->estrato, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->estrato = strip_tags($this->estrato);
         $this->estrato = NM_charset_to_utf8($this->estrato);
         $this->estrato = str_replace('<', '&lt;', $this->estrato);
         $this->estrato = str_replace('>', '&gt;', $this->estrato);
         $this->Texto_tag .= "<td>" . $this->estrato . "</td>\r\n";
   }
   //----- edad
   function NM_export_edad()
   {
         $this->edad = html_entity_decode($this->edad, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->edad = strip_tags($this->edad);
         $this->edad = NM_charset_to_utf8($this->edad);
         $this->edad = str_replace('<', '&lt;', $this->edad);
         $this->edad = str_replace('>', '&gt;', $this->edad);
         $this->Texto_tag .= "<td>" . $this->edad . "</td>\r\n";
   }
   //----- clientes_nivel_estudio_gs
   function NM_export_clientes_nivel_estudio_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_nivel_estudio_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_nivel_estudio_gs = NM_charset_to_utf8($this->look_clientes_nivel_estudio_gs);
         $this->look_clientes_nivel_estudio_gs = str_replace('<', '&lt;', $this->look_clientes_nivel_estudio_gs);
         $this->look_clientes_nivel_estudio_gs = str_replace('>', '&gt;', $this->look_clientes_nivel_estudio_gs);
         $this->Texto_tag .= "<td>" . $this->look_clientes_nivel_estudio_gs . "</td>\r\n";
   }
   //----- clientes_estado_civil
   function NM_export_clientes_estado_civil()
   {
         nmgp_Form_Num_Val($this->look_clientes_estado_civil, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_estado_civil = NM_charset_to_utf8($this->look_clientes_estado_civil);
         $this->look_clientes_estado_civil = str_replace('<', '&lt;', $this->look_clientes_estado_civil);
         $this->look_clientes_estado_civil = str_replace('>', '&gt;', $this->look_clientes_estado_civil);
         $this->Texto_tag .= "<td>" . $this->look_clientes_estado_civil . "</td>\r\n";
   }
   //----- clientes_grupo_sanguineo_gs
   function NM_export_clientes_grupo_sanguineo_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_grupo_sanguineo_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_grupo_sanguineo_gs = NM_charset_to_utf8($this->look_clientes_grupo_sanguineo_gs);
         $this->look_clientes_grupo_sanguineo_gs = str_replace('<', '&lt;', $this->look_clientes_grupo_sanguineo_gs);
         $this->look_clientes_grupo_sanguineo_gs = str_replace('>', '&gt;', $this->look_clientes_grupo_sanguineo_gs);
         $this->Texto_tag .= "<td>" . $this->look_clientes_grupo_sanguineo_gs . "</td>\r\n";
   }
   //----- clientes_eps_gs
   function NM_export_clientes_eps_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_eps_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_eps_gs = NM_charset_to_utf8($this->look_clientes_eps_gs);
         $this->look_clientes_eps_gs = str_replace('<', '&lt;', $this->look_clientes_eps_gs);
         $this->look_clientes_eps_gs = str_replace('>', '&gt;', $this->look_clientes_eps_gs);
         $this->Texto_tag .= "<td>" . $this->look_clientes_eps_gs . "</td>\r\n";
   }
   //----- clientes_fondo_pensiones_gs
   function NM_export_clientes_fondo_pensiones_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_fondo_pensiones_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_clientes_fondo_pensiones_gs = NM_charset_to_utf8($this->look_clientes_fondo_pensiones_gs);
         $this->look_clientes_fondo_pensiones_gs = str_replace('<', '&lt;', $this->look_clientes_fondo_pensiones_gs);
         $this->look_clientes_fondo_pensiones_gs = str_replace('>', '&gt;', $this->look_clientes_fondo_pensiones_gs);
         $this->Texto_tag .= "<td>" . $this->look_clientes_fondo_pensiones_gs . "</td>\r\n";
   }
   //----- gs_consulta_lab_cargo
   function NM_export_gs_consulta_lab_cargo()
   {
         $this->gs_consulta_lab_cargo = html_entity_decode($this->gs_consulta_lab_cargo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->gs_consulta_lab_cargo = strip_tags($this->gs_consulta_lab_cargo);
         $this->gs_consulta_lab_cargo = NM_charset_to_utf8($this->gs_consulta_lab_cargo);
         $this->gs_consulta_lab_cargo = str_replace('<', '&lt;', $this->gs_consulta_lab_cargo);
         $this->gs_consulta_lab_cargo = str_replace('>', '&gt;', $this->gs_consulta_lab_cargo);
         $this->Texto_tag .= "<td>" . $this->gs_consulta_lab_cargo . "</td>\r\n";
   }
   //----- gs_consulta_lab_tipo_consulta
   function NM_export_gs_consulta_lab_tipo_consulta()
   {
         nmgp_Form_Num_Val($this->look_gs_consulta_lab_tipo_consulta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_gs_consulta_lab_tipo_consulta = NM_charset_to_utf8($this->look_gs_consulta_lab_tipo_consulta);
         $this->look_gs_consulta_lab_tipo_consulta = str_replace('<', '&lt;', $this->look_gs_consulta_lab_tipo_consulta);
         $this->look_gs_consulta_lab_tipo_consulta = str_replace('>', '&gt;', $this->look_gs_consulta_lab_tipo_consulta);
         $this->Texto_tag .= "<td>" . $this->look_gs_consulta_lab_tipo_consulta . "</td>\r\n";
   }
   //----- tipo_concepto_medico
   function NM_export_tipo_concepto_medico()
   {
         $this->tipo_concepto_medico = html_entity_decode($this->tipo_concepto_medico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tipo_concepto_medico = strip_tags($this->tipo_concepto_medico);
         $this->tipo_concepto_medico = NM_charset_to_utf8($this->tipo_concepto_medico);
         $this->tipo_concepto_medico = str_replace('<', '&lt;', $this->tipo_concepto_medico);
         $this->tipo_concepto_medico = str_replace('>', '&gt;', $this->tipo_concepto_medico);
         $this->Texto_tag .= "<td>" . $this->tipo_concepto_medico . "</td>\r\n";
   }
   //----- biologicos_actual
   function NM_export_biologicos_actual()
   {
         $this->biologicos_actual = html_entity_decode($this->biologicos_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->biologicos_actual = strip_tags($this->biologicos_actual);
         $this->biologicos_actual = NM_charset_to_utf8($this->biologicos_actual);
         $this->biologicos_actual = str_replace('<', '&lt;', $this->biologicos_actual);
         $this->biologicos_actual = str_replace('>', '&gt;', $this->biologicos_actual);
         $this->Texto_tag .= "<td>" . $this->biologicos_actual . "</td>\r\n";
   }
   //----- fisicos_actual
   function NM_export_fisicos_actual()
   {
         $this->fisicos_actual = html_entity_decode($this->fisicos_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fisicos_actual = strip_tags($this->fisicos_actual);
         $this->fisicos_actual = NM_charset_to_utf8($this->fisicos_actual);
         $this->fisicos_actual = str_replace('<', '&lt;', $this->fisicos_actual);
         $this->fisicos_actual = str_replace('>', '&gt;', $this->fisicos_actual);
         $this->Texto_tag .= "<td>" . $this->fisicos_actual . "</td>\r\n";
   }
   //----- quimicos_actual
   function NM_export_quimicos_actual()
   {
         $this->quimicos_actual = html_entity_decode($this->quimicos_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->quimicos_actual = strip_tags($this->quimicos_actual);
         $this->quimicos_actual = NM_charset_to_utf8($this->quimicos_actual);
         $this->quimicos_actual = str_replace('<', '&lt;', $this->quimicos_actual);
         $this->quimicos_actual = str_replace('>', '&gt;', $this->quimicos_actual);
         $this->Texto_tag .= "<td>" . $this->quimicos_actual . "</td>\r\n";
   }
   //----- biomecanicos_actual
   function NM_export_biomecanicos_actual()
   {
         $this->biomecanicos_actual = html_entity_decode($this->biomecanicos_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->biomecanicos_actual = strip_tags($this->biomecanicos_actual);
         $this->biomecanicos_actual = NM_charset_to_utf8($this->biomecanicos_actual);
         $this->biomecanicos_actual = str_replace('<', '&lt;', $this->biomecanicos_actual);
         $this->biomecanicos_actual = str_replace('>', '&gt;', $this->biomecanicos_actual);
         $this->Texto_tag .= "<td>" . $this->biomecanicos_actual . "</td>\r\n";
   }
   //----- psicosociales_actual
   function NM_export_psicosociales_actual()
   {
         $this->psicosociales_actual = html_entity_decode($this->psicosociales_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->psicosociales_actual = strip_tags($this->psicosociales_actual);
         $this->psicosociales_actual = NM_charset_to_utf8($this->psicosociales_actual);
         $this->psicosociales_actual = str_replace('<', '&lt;', $this->psicosociales_actual);
         $this->psicosociales_actual = str_replace('>', '&gt;', $this->psicosociales_actual);
         $this->Texto_tag .= "<td>" . $this->psicosociales_actual . "</td>\r\n";
   }
   //----- condiciones_seguridad_a
   function NM_export_condiciones_seguridad_a()
   {
         $this->condiciones_seguridad_a = html_entity_decode($this->condiciones_seguridad_a, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->condiciones_seguridad_a = strip_tags($this->condiciones_seguridad_a);
         $this->condiciones_seguridad_a = NM_charset_to_utf8($this->condiciones_seguridad_a);
         $this->condiciones_seguridad_a = str_replace('<', '&lt;', $this->condiciones_seguridad_a);
         $this->condiciones_seguridad_a = str_replace('>', '&gt;', $this->condiciones_seguridad_a);
         $this->Texto_tag .= "<td>" . $this->condiciones_seguridad_a . "</td>\r\n";
   }
   //----- fenomenos_naturales_a
   function NM_export_fenomenos_naturales_a()
   {
         $this->fenomenos_naturales_a = html_entity_decode($this->fenomenos_naturales_a, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fenomenos_naturales_a = strip_tags($this->fenomenos_naturales_a);
         $this->fenomenos_naturales_a = NM_charset_to_utf8($this->fenomenos_naturales_a);
         $this->fenomenos_naturales_a = str_replace('<', '&lt;', $this->fenomenos_naturales_a);
         $this->fenomenos_naturales_a = str_replace('>', '&gt;', $this->fenomenos_naturales_a);
         $this->Texto_tag .= "<td>" . $this->fenomenos_naturales_a . "</td>\r\n";
   }
   //----- enfermedad_laboral
   function NM_export_enfermedad_laboral()
   {
         $this->enfermedad_laboral = html_entity_decode($this->enfermedad_laboral, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->enfermedad_laboral = strip_tags($this->enfermedad_laboral);
         $this->enfermedad_laboral = NM_charset_to_utf8($this->enfermedad_laboral);
         $this->enfermedad_laboral = str_replace('<', '&lt;', $this->enfermedad_laboral);
         $this->enfermedad_laboral = str_replace('>', '&gt;', $this->enfermedad_laboral);
         $this->Texto_tag .= "<td>" . $this->enfermedad_laboral . "</td>\r\n";
   }
   //----- accidente_trabajo
   function NM_export_accidente_trabajo()
   {
         $this->accidente_trabajo = html_entity_decode($this->accidente_trabajo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidente_trabajo = strip_tags($this->accidente_trabajo);
         $this->accidente_trabajo = NM_charset_to_utf8($this->accidente_trabajo);
         $this->accidente_trabajo = str_replace('<', '&lt;', $this->accidente_trabajo);
         $this->accidente_trabajo = str_replace('>', '&gt;', $this->accidente_trabajo);
         $this->Texto_tag .= "<td>" . $this->accidente_trabajo . "</td>\r\n";
   }
   //----- tipo_fumador
   function NM_export_tipo_fumador()
   {
         $this->tipo_fumador = html_entity_decode($this->tipo_fumador, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tipo_fumador = strip_tags($this->tipo_fumador);
         $this->tipo_fumador = NM_charset_to_utf8($this->tipo_fumador);
         $this->tipo_fumador = str_replace('<', '&lt;', $this->tipo_fumador);
         $this->tipo_fumador = str_replace('>', '&gt;', $this->tipo_fumador);
         $this->Texto_tag .= "<td>" . $this->tipo_fumador . "</td>\r\n";
   }
   //----- tiempo_bebedor
   function NM_export_tiempo_bebedor()
   {
         $this->tiempo_bebedor = html_entity_decode($this->tiempo_bebedor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tiempo_bebedor = strip_tags($this->tiempo_bebedor);
         $this->tiempo_bebedor = NM_charset_to_utf8($this->tiempo_bebedor);
         $this->tiempo_bebedor = str_replace('<', '&lt;', $this->tiempo_bebedor);
         $this->tiempo_bebedor = str_replace('>', '&gt;', $this->tiempo_bebedor);
         $this->Texto_tag .= "<td>" . $this->tiempo_bebedor . "</td>\r\n";
   }
   //----- deporte
   function NM_export_deporte()
   {
         $this->deporte = html_entity_decode($this->deporte, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->deporte = strip_tags($this->deporte);
         $this->deporte = NM_charset_to_utf8($this->deporte);
         $this->deporte = str_replace('<', '&lt;', $this->deporte);
         $this->deporte = str_replace('>', '&gt;', $this->deporte);
         $this->Texto_tag .= "<td>" . $this->deporte . "</td>\r\n";
   }
   //----- peso_ef
   function NM_export_peso_ef()
   {
         $this->peso_ef = html_entity_decode($this->peso_ef, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->peso_ef = strip_tags($this->peso_ef);
         $this->peso_ef = NM_charset_to_utf8($this->peso_ef);
         $this->peso_ef = str_replace('<', '&lt;', $this->peso_ef);
         $this->peso_ef = str_replace('>', '&gt;', $this->peso_ef);
         $this->Texto_tag .= "<td>" . $this->peso_ef . "</td>\r\n";
   }
   //----- talla_ef
   function NM_export_talla_ef()
   {
         $this->talla_ef = html_entity_decode($this->talla_ef, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->talla_ef = strip_tags($this->talla_ef);
         $this->talla_ef = NM_charset_to_utf8($this->talla_ef);
         $this->talla_ef = str_replace('<', '&lt;', $this->talla_ef);
         $this->talla_ef = str_replace('>', '&gt;', $this->talla_ef);
         $this->Texto_tag .= "<td>" . $this->talla_ef . "</td>\r\n";
   }
   //----- imc_ef
   function NM_export_imc_ef()
   {
         $this->imc_ef = html_entity_decode($this->imc_ef, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->imc_ef = strip_tags($this->imc_ef);
         $this->imc_ef = NM_charset_to_utf8($this->imc_ef);
         $this->imc_ef = str_replace('<', '&lt;', $this->imc_ef);
         $this->imc_ef = str_replace('>', '&gt;', $this->imc_ef);
         $this->Texto_tag .= "<td>" . $this->imc_ef . "</td>\r\n";
   }
   //----- imc_rango
   function NM_export_imc_rango()
   {
         $this->imc_rango = html_entity_decode($this->imc_rango, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->imc_rango = strip_tags($this->imc_rango);
         $this->imc_rango = NM_charset_to_utf8($this->imc_rango);
         $this->imc_rango = str_replace('<', '&lt;', $this->imc_rango);
         $this->imc_rango = str_replace('>', '&gt;', $this->imc_rango);
         $this->Texto_tag .= "<td>" . $this->imc_rango . "</td>\r\n";
   }
   //----- vision_lejana_oi
   function NM_export_vision_lejana_oi()
   {
         $this->vision_lejana_oi = html_entity_decode($this->vision_lejana_oi, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_lejana_oi = strip_tags($this->vision_lejana_oi);
         $this->vision_lejana_oi = NM_charset_to_utf8($this->vision_lejana_oi);
         $this->vision_lejana_oi = str_replace('<', '&lt;', $this->vision_lejana_oi);
         $this->vision_lejana_oi = str_replace('>', '&gt;', $this->vision_lejana_oi);
         $this->Texto_tag .= "<td>" . $this->vision_lejana_oi . "</td>\r\n";
   }
   //----- vision_cercana_oi
   function NM_export_vision_cercana_oi()
   {
         $this->vision_cercana_oi = html_entity_decode($this->vision_cercana_oi, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_cercana_oi = strip_tags($this->vision_cercana_oi);
         $this->vision_cercana_oi = NM_charset_to_utf8($this->vision_cercana_oi);
         $this->vision_cercana_oi = str_replace('<', '&lt;', $this->vision_cercana_oi);
         $this->vision_cercana_oi = str_replace('>', '&gt;', $this->vision_cercana_oi);
         $this->Texto_tag .= "<td>" . $this->vision_cercana_oi . "</td>\r\n";
   }
   //----- vision_lejana_od
   function NM_export_vision_lejana_od()
   {
         $this->vision_lejana_od = html_entity_decode($this->vision_lejana_od, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_lejana_od = strip_tags($this->vision_lejana_od);
         $this->vision_lejana_od = NM_charset_to_utf8($this->vision_lejana_od);
         $this->vision_lejana_od = str_replace('<', '&lt;', $this->vision_lejana_od);
         $this->vision_lejana_od = str_replace('>', '&gt;', $this->vision_lejana_od);
         $this->Texto_tag .= "<td>" . $this->vision_lejana_od . "</td>\r\n";
   }
   //----- vision_cercana_od
   function NM_export_vision_cercana_od()
   {
         $this->vision_cercana_od = html_entity_decode($this->vision_cercana_od, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_cercana_od = strip_tags($this->vision_cercana_od);
         $this->vision_cercana_od = NM_charset_to_utf8($this->vision_cercana_od);
         $this->vision_cercana_od = str_replace('<', '&lt;', $this->vision_cercana_od);
         $this->vision_cercana_od = str_replace('>', '&gt;', $this->vision_cercana_od);
         $this->Texto_tag .= "<td>" . $this->vision_cercana_od . "</td>\r\n";
   }
   //----- vision_lejana_ao
   function NM_export_vision_lejana_ao()
   {
         $this->vision_lejana_ao = html_entity_decode($this->vision_lejana_ao, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_lejana_ao = strip_tags($this->vision_lejana_ao);
         $this->vision_lejana_ao = NM_charset_to_utf8($this->vision_lejana_ao);
         $this->vision_lejana_ao = str_replace('<', '&lt;', $this->vision_lejana_ao);
         $this->vision_lejana_ao = str_replace('>', '&gt;', $this->vision_lejana_ao);
         $this->Texto_tag .= "<td>" . $this->vision_lejana_ao . "</td>\r\n";
   }
   //----- vision_cercana_ao
   function NM_export_vision_cercana_ao()
   {
         $this->vision_cercana_ao = html_entity_decode($this->vision_cercana_ao, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->vision_cercana_ao = strip_tags($this->vision_cercana_ao);
         $this->vision_cercana_ao = NM_charset_to_utf8($this->vision_cercana_ao);
         $this->vision_cercana_ao = str_replace('<', '&lt;', $this->vision_cercana_ao);
         $this->vision_cercana_ao = str_replace('>', '&gt;', $this->vision_cercana_ao);
         $this->Texto_tag .= "<td>" . $this->vision_cercana_ao . "</td>\r\n";
   }
   //----- diagnosticos
   function NM_export_diagnosticos()
   {
         $this->diagnosticos = html_entity_decode($this->diagnosticos, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->diagnosticos = strip_tags($this->diagnosticos);
         $this->diagnosticos = NM_charset_to_utf8($this->diagnosticos);
         $this->diagnosticos = str_replace('<', '&lt;', $this->diagnosticos);
         $this->diagnosticos = str_replace('>', '&gt;', $this->diagnosticos);
         $this->Texto_tag .= "<td>" . $this->diagnosticos . "</td>\r\n";
   }
   //----- audiometria_cie10
   function NM_export_audiometria_cie10()
   {
         $this->audiometria_cie10 = html_entity_decode($this->audiometria_cie10, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->audiometria_cie10 = strip_tags($this->audiometria_cie10);
         $this->audiometria_cie10 = NM_charset_to_utf8($this->audiometria_cie10);
         $this->audiometria_cie10 = str_replace('<', '&lt;', $this->audiometria_cie10);
         $this->audiometria_cie10 = str_replace('>', '&gt;', $this->audiometria_cie10);
         $this->Texto_tag .= "<td>" . $this->audiometria_cie10 . "</td>\r\n";
   }
   //----- optometria_diagnostico
   function NM_export_optometria_diagnostico()
   {
         $this->optometria_diagnostico = html_entity_decode($this->optometria_diagnostico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->optometria_diagnostico = strip_tags($this->optometria_diagnostico);
         $this->optometria_diagnostico = NM_charset_to_utf8($this->optometria_diagnostico);
         $this->optometria_diagnostico = str_replace('<', '&lt;', $this->optometria_diagnostico);
         $this->optometria_diagnostico = str_replace('>', '&gt;', $this->optometria_diagnostico);
         $this->Texto_tag .= "<td>" . $this->optometria_diagnostico . "</td>\r\n";
   }
   //----- interpretacion_visiometria
   function NM_export_interpretacion_visiometria()
   {
         $this->interpretacion_visiometria = html_entity_decode($this->interpretacion_visiometria, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->interpretacion_visiometria = strip_tags($this->interpretacion_visiometria);
         $this->interpretacion_visiometria = NM_charset_to_utf8($this->interpretacion_visiometria);
         $this->interpretacion_visiometria = str_replace('<', '&lt;', $this->interpretacion_visiometria);
         $this->interpretacion_visiometria = str_replace('>', '&gt;', $this->interpretacion_visiometria);
         $this->Texto_tag .= "<td>" . $this->interpretacion_visiometria . "</td>\r\n";
   }
   //----- espirometria
   function NM_export_espirometria()
   {
         $this->espirometria = html_entity_decode($this->espirometria, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->espirometria = strip_tags($this->espirometria);
         $this->espirometria = NM_charset_to_utf8($this->espirometria);
         $this->espirometria = str_replace('<', '&lt;', $this->espirometria);
         $this->espirometria = str_replace('>', '&gt;', $this->espirometria);
         $this->Texto_tag .= "<td>" . $this->espirometria . "</td>\r\n";
   }
   //----- visiometria
   function NM_export_visiometria()
   {
         $this->visiometria = html_entity_decode($this->visiometria, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->visiometria = strip_tags($this->visiometria);
         $this->visiometria = NM_charset_to_utf8($this->visiometria);
         $this->visiometria = str_replace('<', '&lt;', $this->visiometria);
         $this->visiometria = str_replace('>', '&gt;', $this->visiometria);
         $this->Texto_tag .= "<td>" . $this->visiometria . "</td>\r\n";
   }
   //----- visiometria_iz
   function NM_export_visiometria_iz()
   {
         $this->visiometria_iz = html_entity_decode($this->visiometria_iz, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->visiometria_iz = strip_tags($this->visiometria_iz);
         $this->visiometria_iz = NM_charset_to_utf8($this->visiometria_iz);
         $this->visiometria_iz = str_replace('<', '&lt;', $this->visiometria_iz);
         $this->visiometria_iz = str_replace('>', '&gt;', $this->visiometria_iz);
         $this->Texto_tag .= "<td>" . $this->visiometria_iz . "</td>\r\n";
   }
   //----- optometria
   function NM_export_optometria()
   {
         $this->optometria = html_entity_decode($this->optometria, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->optometria = strip_tags($this->optometria);
         $this->optometria = NM_charset_to_utf8($this->optometria);
         $this->optometria = str_replace('<', '&lt;', $this->optometria);
         $this->optometria = str_replace('>', '&gt;', $this->optometria);
         $this->Texto_tag .= "<td>" . $this->optometria . "</td>\r\n";
   }
   //----- optometria_iz
   function NM_export_optometria_iz()
   {
         $this->optometria_iz = html_entity_decode($this->optometria_iz, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->optometria_iz = strip_tags($this->optometria_iz);
         $this->optometria_iz = NM_charset_to_utf8($this->optometria_iz);
         $this->optometria_iz = str_replace('<', '&lt;', $this->optometria_iz);
         $this->optometria_iz = str_replace('>', '&gt;', $this->optometria_iz);
         $this->Texto_tag .= "<td>" . $this->optometria_iz . "</td>\r\n";
   }
   //----- gs_consulta_estado
   function NM_export_gs_consulta_estado()
   {
         $this->look_gs_consulta_estado = NM_charset_to_utf8($this->look_gs_consulta_estado);
         $this->look_gs_consulta_estado = str_replace('<', '&lt;', $this->look_gs_consulta_estado);
         $this->look_gs_consulta_estado = str_replace('>', '&gt;', $this->look_gs_consulta_estado);
         $this->Texto_tag .= "<td>" . $this->look_gs_consulta_estado . "</td>\r\n";
   }
   //----- gs_agenda_category
   function NM_export_gs_agenda_category()
   {
         nmgp_Form_Num_Val($this->look_gs_agenda_category, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_gs_agenda_category = NM_charset_to_utf8($this->look_gs_agenda_category);
         $this->look_gs_agenda_category = str_replace('<', '&lt;', $this->look_gs_agenda_category);
         $this->look_gs_agenda_category = str_replace('>', '&gt;', $this->look_gs_agenda_category);
         $this->Texto_tag .= "<td>" . $this->look_gs_agenda_category . "</td>\r\n";
   }
   //----- clientes_id_cliente
   function NM_export_clientes_id_cliente()
   {
             nmgp_Form_Num_Val($this->clientes_id_cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->clientes_id_cliente = NM_charset_to_utf8($this->clientes_id_cliente);
         $this->clientes_id_cliente = str_replace('<', '&lt;', $this->clientes_id_cliente);
         $this->clientes_id_cliente = str_replace('>', '&gt;', $this->clientes_id_cliente);
         $this->Texto_tag .= "<td>" . $this->clientes_id_cliente . "</td>\r\n";
   }
   //----- clientes_tipo
   function NM_export_clientes_tipo()
   {
             nmgp_Form_Num_Val($this->clientes_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->clientes_tipo = NM_charset_to_utf8($this->clientes_tipo);
         $this->clientes_tipo = str_replace('<', '&lt;', $this->clientes_tipo);
         $this->clientes_tipo = str_replace('>', '&gt;', $this->clientes_tipo);
         $this->Texto_tag .= "<td>" . $this->clientes_tipo . "</td>\r\n";
   }
   //----- clientes_tipo_identi
   function NM_export_clientes_tipo_identi()
   {
             nmgp_Form_Num_Val($this->clientes_tipo_identi, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->clientes_tipo_identi = NM_charset_to_utf8($this->clientes_tipo_identi);
         $this->clientes_tipo_identi = str_replace('<', '&lt;', $this->clientes_tipo_identi);
         $this->clientes_tipo_identi = str_replace('>', '&gt;', $this->clientes_tipo_identi);
         $this->Texto_tag .= "<td>" . $this->clientes_tipo_identi . "</td>\r\n";
   }
   //----- clientes_primer_nom
   function NM_export_clientes_primer_nom()
   {
         $this->clientes_primer_nom = html_entity_decode($this->clientes_primer_nom, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->clientes_primer_nom = strip_tags($this->clientes_primer_nom);
         $this->clientes_primer_nom = NM_charset_to_utf8($this->clientes_primer_nom);
         $this->clientes_primer_nom = str_replace('<', '&lt;', $this->clientes_primer_nom);
         $this->clientes_primer_nom = str_replace('>', '&gt;', $this->clientes_primer_nom);
         $this->Texto_tag .= "<td>" . $this->clientes_primer_nom . "</td>\r\n";
   }
   //----- clientes_segundo_nom
   function NM_export_clientes_segundo_nom()
   {
         $this->clientes_segundo_nom = html_entity_decode($this->clientes_segundo_nom, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->clientes_segundo_nom = strip_tags($this->clientes_segundo_nom);
         $this->clientes_segundo_nom = NM_charset_to_utf8($this->clientes_segundo_nom);
         $this->clientes_segundo_nom = str_replace('<', '&lt;', $this->clientes_segundo_nom);
         $this->clientes_segundo_nom = str_replace('>', '&gt;', $this->clientes_segundo_nom);
         $this->Texto_tag .= "<td>" . $this->clientes_segundo_nom . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?>  :: RTF</TITLE>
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
<form name="Fdown" method="get" action="gs_grid_reporte_cs_omni_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_reporte_cs_omni"> 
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
function HABITOS($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  
$i=0;
$habitos = array();
 
      $nm_select = "SELECT  dejar_fumar, obs_dejarfumar, habitos_saludables, obs_habitos, fortaleci_muscular, obs_fortaleci, control_peso, obs_controlpeso, acti_fisica, obs_acti, hacer_deporte, obs_deporte, dejar_alcohol, obs_alcohol,dieta, obs_dieta FROM gs_concepto_laboral WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rec_habitos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_rec_habitos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rec_habitos = false;
          $this->ds_rec_habitos_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_rec_habitos[0][0]) and $this->ds_rec_habitos[0][0] == 1)
	{
	$habitos[$i] = "Dejar de fumar";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][2]) and $this->ds_rec_habitos[0][2] == 1)
	{
	$habitos[$i] =  "Habitos saludables";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][4]) and $this->ds_rec_habitos[0][4] == 1)
	{
	$habitos[$i] = "Fortelecimiento muscular";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][6]) and $this->ds_rec_habitos[0][6] == 1)
	{
	$habitos[$i] = "Control de peso";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][8]) and $this->ds_rec_habitos[0][8] == 1)
	{
	$habitos[$i] =  "Actividad física aeróbica";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][10]) and $this->ds_rec_habitos[0][10] == 1)
	{
	$habitos[$i] = "Hacer deporte";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][12]) and $this->ds_rec_habitos[0][12] == 1)
	{
	$habitos[$i] = "Dejar o reducir bebidas alcoholicas";
	$i=$i + 1;
	}

if(!empty($this->ds_rec_habitos[0][14]) and $this->ds_rec_habitos[0][14] == 1)
	{
	$habitos[$i] = "Dieta balanceada";
	}

return $habitos;
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off';
}
function RIESGOS($str_valores)
{
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'on';
  
$arr_valores = explode(";",$str_valores);
$row = 0;
$str_rows = "";
foreach($arr_valores as $valor)
{
	$row = $row+1;
	 
      $nm_select = "SELECT riesgo FROM gs_list_riesgos WHERE id_lista_riesgos = '$valor'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_texto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_texto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_texto = false;
          $this->ds_texto_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_texto ))
		$str_texto = $this->ds_texto[0][0];
	else
		$str_texto ="";
	if($row == 1)
	{
		$str_rows = $str_texto;
	}
	else
	{
		$str_rows = $str_rows."</br>".$str_texto;
	}
}
return $str_rows;
$_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['contr_erro'] = 'off';
}
}

?>

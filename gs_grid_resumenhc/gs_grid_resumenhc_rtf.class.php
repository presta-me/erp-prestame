<?php

class gs_grid_resumenhc_rtf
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
                   nm_limpa_str_gs_grid_resumenhc($cadapar[1]);
                   nm_protect_num_gs_grid_resumenhc($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['gs_grid_resumenhc']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($var_paciente)) 
      {
          $_SESSION['var_paciente'] = $var_paciente;
          nm_limpa_str_gs_grid_resumenhc($_SESSION["var_paciente"]);
      }
      if (isset($busca_esp)) 
      {
          $_SESSION['busca_esp'] = $busca_esp;
          nm_limpa_str_gs_grid_resumenhc($_SESSION["busca_esp"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "gs_grid_resumenhc_total.class.php"); 
      $this->Tot      = new gs_grid_resumenhc_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_resumenhc']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_gs_grid_resumenhc";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "gs_grid_resumenhc.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_resumenhc']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_resumenhc']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_resumenhc']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_consulta = $Busca_temp['id_consulta']; 
          $tmp_pos = strpos($this->id_consulta, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_consulta))
          {
              $this->id_consulta = substr($this->id_consulta, 0, $tmp_pos);
          }
          $this->cita = $Busca_temp['cita']; 
          $tmp_pos = strpos($this->cita, "##@@");
          if ($tmp_pos !== false && !is_array($this->cita))
          {
              $this->cita = substr($this->cita, 0, $tmp_pos);
          }
          $this->consulta = $Busca_temp['consulta']; 
          $tmp_pos = strpos($this->consulta, "##@@");
          if ($tmp_pos !== false && !is_array($this->consulta))
          {
              $this->consulta = substr($this->consulta, 0, $tmp_pos);
          }
          $this->control = $Busca_temp['control']; 
          $tmp_pos = strpos($this->control, "##@@");
          if ($tmp_pos !== false && !is_array($this->control))
          {
              $this->control = substr($this->control, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['gs_grid_resumenhc']['contr_erro'] = 'on';
 

$_SESSION['scriptcase']['gs_grid_resumenhc']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['motivo_consulta'])) ? $this->New_label['motivo_consulta'] : "Motivo de Consulta"; 
          if ($Cada_col == "motivo_consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['enf_actual'])) ? $this->New_label['enf_actual'] : "Enfermedad Actual"; 
          if ($Cada_col == "enf_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['origen_enfermedad'])) ? $this->New_label['origen_enfermedad'] : "Origen de la Enfermedad"; 
          if ($Cada_col == "origen_enfermedad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['diagnostico'])) ? $this->New_label['diagnostico'] : "Diagnósticos"; 
          if ($Cada_col == "diagnostico" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_consulta'])) ? $this->New_label['id_consulta'] : "Id Consulta"; 
          if ($Cada_col == "id_consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cita'])) ? $this->New_label['cita'] : "Cita"; 
          if ($Cada_col == "cita" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['consulta'])) ? $this->New_label['consulta'] : "Consulta"; 
          if ($Cada_col == "consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['control'])) ? $this->New_label['control'] : "Control"; 
          if ($Cada_col == "control" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha, motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT convert(char(23),fecha,121), motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha, motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha, YEAR TO FRACTION), motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT fecha, motivo_consulta, enf_actual, origen_enfermedad, id_consulta, cita, consulta, control, departamento from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     departamento,     ciudad,     nombre_ac,     parentesco_ac,     responsable_ac,     telefono_ac,     codigo_consulta,     finalidad_consulta,     causa_externa,     edad,     motivo_consulta,     enf_actual,     origen_enfermedad,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     temperatura,     presion_sistolica,     presion_diastolica,     saturometria,     frec_respiratoria,     frec_cardiaca,     talla,     peso,     imc,     hallazgos,     sist_osteo,     sist_neuro,     sist_respiratorio,     sist_gastro,     sist_cardio,     sist_endo,     sist_hema,     sist_renal,     sist_otros,     analisis,     dias_incapacidad,     fecha_incap,     telemedicina,     estado FROM     gs_consulta WHERE cita in (SELECT id FROM `gs_agenda` WHERE id_paciente= " . $_SESSION['var_paciente'] . ") AND control = 0) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['order_grid'];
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
         $this->fecha = $rs->fields[0] ;  
         $this->motivo_consulta = $rs->fields[1] ;  
         $this->enf_actual = $rs->fields[2] ;  
         $this->origen_enfermedad = $rs->fields[3] ;  
         $this->origen_enfermedad = (string)$this->origen_enfermedad;
         $this->id_consulta = $rs->fields[4] ;  
         $this->id_consulta = (string)$this->id_consulta;
         $this->cita = $rs->fields[5] ;  
         $this->cita = (string)$this->cita;
         $this->consulta = $rs->fields[6] ;  
         $this->consulta = (string)$this->consulta;
         $this->control = $rs->fields[7] ;  
         $this->control = (string)$this->control;
         $this->departamento = $rs->fields[8] ;  
         $this->departamento = (string)$this->departamento;
         $this->Orig_fecha = $this->fecha;
         $this->Orig_motivo_consulta = $this->motivo_consulta;
         $this->Orig_enf_actual = $this->enf_actual;
         $this->Orig_origen_enfermedad = $this->origen_enfermedad;
         $this->Orig_id_consulta = $this->id_consulta;
         $this->Orig_cita = $this->cita;
         $this->Orig_consulta = $this->consulta;
         $this->Orig_control = $this->control;
         $this->Orig_departamento = $this->departamento;
         //----- lookup - origen_enfermedad
         $this->look_origen_enfermedad = $this->origen_enfermedad; 
         $this->Lookup->lookup_origen_enfermedad($this->look_origen_enfermedad, $this->origen_enfermedad) ; 
         $this->look_origen_enfermedad = ($this->look_origen_enfermedad == "&nbsp;") ? "" : $this->look_origen_enfermedad; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['gs_grid_resumenhc']['contr_erro'] = 'on';
 
$diagnos = "No se dió un diagnostico";
 
      $nm_select = "SELECT id_codcie10 FROM gs_diagnostico WHERE consulta=$this->consulta  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnostico = array();
     if ($this->consulta !== "")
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
     } 
;

if(!empty($this->ds_diagnostico ))
	{
	$y=0;
	foreach ($this->ds_diagnostico  as $this->diagnostico)
		{
		$arr_pieces[$y+1] = $this->ds_diagnostico[$y][0];
		$y=$y+1;
		}
	$pieces =array_filter(array_unique($arr_pieces));

	$t=0;
	foreach ($pieces as $diagnosis)
		{
		 
      $nm_select = "SELECT CONCAT(cod4, \" - \",desc4) FROM gs_list_cie10 WHERE id_cie10 = '$diagnosis'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsdiagnos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsdiagnos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsdiagnos = false;
          $this->dsdiagnos_erro = $this->Db->ErrorMsg();
      } 
;
		$nom_diagnostico = $this->dsdiagnos[0][0];
		if($t==1)
			$diagnos = $nom_diagnostico;
		else
			$diagnos = "$diagnos <BR> $nom_diagnostico";
		$t=$t+1;
		}
	}
else
	{
	$diagnos = "No se dió un diagnostico";
	}

$this->diagnostico = $diagnos;
$_SESSION['scriptcase']['gs_grid_resumenhc']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fecha
   function NM_export_fecha()
   {
             if (substr($this->fecha, 10, 1) == "-") 
             { 
                 $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
             } 
             if (substr($this->fecha, 13, 1) == ".") 
             { 
                $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
             } 
             $conteudo_x =  $this->fecha;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD HH:II:SS  ");
                 $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa"));
             } 
         $this->fecha = NM_charset_to_utf8($this->fecha);
         $this->fecha = str_replace('<', '&lt;', $this->fecha);
         $this->fecha = str_replace('>', '&gt;', $this->fecha);
         $this->Texto_tag .= "<td>" . $this->fecha . "</td>\r\n";
   }
   //----- motivo_consulta
   function NM_export_motivo_consulta()
   {
         $this->motivo_consulta = html_entity_decode($this->motivo_consulta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->motivo_consulta = strip_tags($this->motivo_consulta);
         $this->motivo_consulta = NM_charset_to_utf8($this->motivo_consulta);
         $this->motivo_consulta = str_replace('<', '&lt;', $this->motivo_consulta);
         $this->motivo_consulta = str_replace('>', '&gt;', $this->motivo_consulta);
         $this->Texto_tag .= "<td>" . $this->motivo_consulta . "</td>\r\n";
   }
   //----- enf_actual
   function NM_export_enf_actual()
   {
         $this->enf_actual = html_entity_decode($this->enf_actual, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->enf_actual = strip_tags($this->enf_actual);
         $this->enf_actual = NM_charset_to_utf8($this->enf_actual);
         $this->enf_actual = str_replace('<', '&lt;', $this->enf_actual);
         $this->enf_actual = str_replace('>', '&gt;', $this->enf_actual);
         $this->Texto_tag .= "<td>" . $this->enf_actual . "</td>\r\n";
   }
   //----- origen_enfermedad
   function NM_export_origen_enfermedad()
   {
         nmgp_Form_Num_Val($this->look_origen_enfermedad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_origen_enfermedad = NM_charset_to_utf8($this->look_origen_enfermedad);
         $this->look_origen_enfermedad = str_replace('<', '&lt;', $this->look_origen_enfermedad);
         $this->look_origen_enfermedad = str_replace('>', '&gt;', $this->look_origen_enfermedad);
         $this->Texto_tag .= "<td>" . $this->look_origen_enfermedad . "</td>\r\n";
   }
   //----- diagnostico
   function NM_export_diagnostico()
   {
         $this->diagnostico = html_entity_decode($this->diagnostico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->diagnostico = strip_tags($this->diagnostico);
         $this->diagnostico = NM_charset_to_utf8($this->diagnostico);
         $this->diagnostico = str_replace('<', '&lt;', $this->diagnostico);
         $this->diagnostico = str_replace('>', '&gt;', $this->diagnostico);
         $this->Texto_tag .= "<td>" . $this->diagnostico . "</td>\r\n";
   }
   //----- id_consulta
   function NM_export_id_consulta()
   {
             nmgp_Form_Num_Val($this->id_consulta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->id_consulta = NM_charset_to_utf8($this->id_consulta);
         $this->id_consulta = str_replace('<', '&lt;', $this->id_consulta);
         $this->id_consulta = str_replace('>', '&gt;', $this->id_consulta);
         $this->Texto_tag .= "<td>" . $this->id_consulta . "</td>\r\n";
   }
   //----- cita
   function NM_export_cita()
   {
             nmgp_Form_Num_Val($this->cita, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cita = NM_charset_to_utf8($this->cita);
         $this->cita = str_replace('<', '&lt;', $this->cita);
         $this->cita = str_replace('>', '&gt;', $this->cita);
         $this->Texto_tag .= "<td>" . $this->cita . "</td>\r\n";
   }
   //----- consulta
   function NM_export_consulta()
   {
             nmgp_Form_Num_Val($this->consulta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->consulta = NM_charset_to_utf8($this->consulta);
         $this->consulta = str_replace('<', '&lt;', $this->consulta);
         $this->consulta = str_replace('>', '&gt;', $this->consulta);
         $this->Texto_tag .= "<td>" . $this->consulta . "</td>\r\n";
   }
   //----- control
   function NM_export_control()
   {
             nmgp_Form_Num_Val($this->control, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->control = NM_charset_to_utf8($this->control);
         $this->control = str_replace('<', '&lt;', $this->control);
         $this->control = str_replace('>', '&gt;', $this->control);
         $this->Texto_tag .= "<td>" . $this->control . "</td>\r\n";
   }
   //----- departamento
   function NM_export_departamento()
   {
             nmgp_Form_Num_Val($this->departamento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->departamento = NM_charset_to_utf8($this->departamento);
         $this->departamento = str_replace('<', '&lt;', $this->departamento);
         $this->departamento = str_replace('>', '&gt;', $this->departamento);
         $this->Texto_tag .= "<td>" . $this->departamento . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_resumenhc'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> gs_consulta :: RTF</TITLE>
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
<form name="Fdown" method="get" action="gs_grid_resumenhc_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_resumenhc"> 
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

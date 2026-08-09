<?php

class gs_grid_seguimiento_agenda_rtf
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
                   nm_limpa_str_gs_grid_seguimiento_agenda($cadapar[1]);
                   nm_protect_num_gs_grid_seguimiento_agenda($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['gs_grid_seguimiento_agenda']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "gs_grid_seguimiento_agenda_total.class.php"); 
      $this->Tot      = new gs_grid_seguimiento_agenda_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_seguimiento_agenda']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_gs_grid_seguimiento_agenda";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "gs_grid_seguimiento_agenda.rtf";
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_seguimiento_agenda']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_seguimiento_agenda']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_seguimiento_agenda']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->medico = $Busca_temp['medico']; 
          $tmp_pos = strpos($this->medico, "##@@");
          if ($tmp_pos !== false && !is_array($this->medico))
          {
              $this->medico = substr($this->medico, 0, $tmp_pos);
          }
          $this->convenio = $Busca_temp['convenio']; 
          $tmp_pos = strpos($this->convenio, "##@@");
          if ($tmp_pos !== false && !is_array($this->convenio))
          {
              $this->convenio = substr($this->convenio, 0, $tmp_pos);
          }
          $this->lab_empresa = $Busca_temp['lab_empresa']; 
          $tmp_pos = strpos($this->lab_empresa, "##@@");
          if ($tmp_pos !== false && !is_array($this->lab_empresa))
          {
              $this->lab_empresa = substr($this->lab_empresa, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_consulta'])) ? $this->New_label['id_consulta'] : "Id Consulta"; 
          if ($Cada_col == "id_consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['medico'])) ? $this->New_label['medico'] : "Médico"; 
          if ($Cada_col == "medico" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['paciente'])) ? $this->New_label['paciente'] : "Paciente"; 
          if ($Cada_col == "paciente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identifica'])) ? $this->New_label['identifica'] : "Identificación"; 
          if ($Cada_col == "identifica" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['convenio'])) ? $this->New_label['convenio'] : "Convenio"; 
          if ($Cada_col == "convenio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_portafolio'])) ? $this->New_label['id_portafolio'] : "Servicio"; 
          if ($Cada_col == "id_portafolio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['telefono'])) ? $this->New_label['telefono'] : "Teléfono"; 
          if ($Cada_col == "telefono" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['orden_imagenes'])) ? $this->New_label['orden_imagenes'] : "Imágenes"; 
          if ($Cada_col == "orden_imagenes" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['orden_interconsulta'])) ? $this->New_label['orden_interconsulta'] : "Interconsulta"; 
          if ($Cada_col == "orden_interconsulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['orden_paraclinicos'])) ? $this->New_label['orden_paraclinicos'] : "Paraclínicos"; 
          if ($Cada_col == "orden_paraclinicos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['orden_procedimientos'])) ? $this->New_label['orden_procedimientos'] : "Procedimientos"; 
          if ($Cada_col == "orden_procedimientos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['orden_recomendaciones'])) ? $this->New_label['orden_recomendaciones'] : "Recomendaciones"; 
          if ($Cada_col == "orden_recomendaciones" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['lab_tipo_consulta'])) ? $this->New_label['lab_tipo_consulta'] : "Propósito"; 
          if ($Cada_col == "lab_tipo_consulta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_consulta, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id_consulta, fecha, medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_consulta, convert(char(23),fecha,121), medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_consulta, fecha, medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_consulta, EXTEND(fecha, YEAR TO FRACTION), medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT id_consulta, fecha, medico, paciente, convenio, id_portafolio, cita, consulta, control, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa from (SELECT     id_consulta,     cita,     consulta,     control,     fecha,     lab_tipo_consulta,     lab_aptitud_especifica,     lab_empresa,     lab_cargo,     id_portafolio,     convenio,     remision, estado,     (SELECT id_medico FROM gs_agenda WHERE id = cita) as medico,      (SELECT id_paciente FROM gs_agenda WHERE id = cita) as paciente  FROM     gs_consulta WHERE     estado = 1 ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['order_grid'];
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
         $this->id_consulta = $rs->fields[0] ;  
         $this->id_consulta = (string)$this->id_consulta;
         $this->fecha = $rs->fields[1] ;  
         $this->medico = $rs->fields[2] ;  
         $this->paciente = $rs->fields[3] ;  
         $this->paciente = (string)$this->paciente;
         $this->convenio = $rs->fields[4] ;  
         $this->convenio = (string)$this->convenio;
         $this->id_portafolio = $rs->fields[5] ;  
         $this->id_portafolio = (string)$this->id_portafolio;
         $this->cita = $rs->fields[6] ;  
         $this->cita = (string)$this->cita;
         $this->consulta = $rs->fields[7] ;  
         $this->consulta = (string)$this->consulta;
         $this->control = $rs->fields[8] ;  
         $this->control = (string)$this->control;
         $this->lab_tipo_consulta = $rs->fields[9] ;  
         $this->lab_aptitud_especifica = $rs->fields[10] ;  
         $this->lab_empresa = $rs->fields[11] ;  
         $this->lab_empresa = (string)$this->lab_empresa;
         //----- lookup - paciente
         $this->look_paciente = $this->paciente; 
         $this->Lookup->lookup_paciente($this->look_paciente, $this->paciente) ; 
         $this->look_paciente = ($this->look_paciente == "&nbsp;") ? "" : $this->look_paciente; 
         //----- lookup - convenio
         $this->look_convenio = $this->convenio; 
         $this->Lookup->lookup_convenio($this->look_convenio, $this->convenio) ; 
         $this->look_convenio = ($this->look_convenio == "&nbsp;") ? "" : $this->look_convenio; 
         //----- lookup - id_portafolio
         $this->look_id_portafolio = $this->id_portafolio; 
         $this->Lookup->lookup_id_portafolio($this->look_id_portafolio, $this->id_portafolio) ; 
         $this->look_id_portafolio = ($this->look_id_portafolio == "&nbsp;") ? "" : $this->look_id_portafolio; 
         //----- lookup - lab_tipo_consulta
         $this->look_lab_tipo_consulta = $this->lab_tipo_consulta; 
         $this->Lookup->lookup_lab_tipo_consulta($this->look_lab_tipo_consulta, $this->lab_tipo_consulta) ; 
         $this->look_lab_tipo_consulta = ($this->look_lab_tipo_consulta == "&nbsp;") ? "" : $this->look_lab_tipo_consulta; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['gs_grid_seguimiento_agenda']['contr_erro'] = 'on';
  
      $nm_select = "SELECT identificacion, CONCAT(telefono,\"<br>\",celular) FROM clientes WHERE id_cliente = $this->paciente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->paciente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->identifica  = $this->ds[0][0];
$this->telefono  = $this->ds[0][1];

 
      $nm_select = "SELECT (SELECT tipo_imagen FROM gs_list_tipoimagen WHERE id_tipoimagen = tipo), descripcion FROM gs_conducta_imagenes WHERE consulta = $this->consulta   and control = $this->control  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_imagenes = array();
     if ($this->consulta !== "" && $this->control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_imagenes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_imagenes = false;
          $this->ds_imagenes_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$c = count($this->ds_imagenes );

$fila_i = "";
for($t=0;$t<$c;$t++)
	{
	$fi = $this->ds_imagenes[$t][0].": ".$this->ds_imagenes[$t][1];
	if($t==0)
		$fila_i = $fi;
	else
		$fila_i = "$fila_i <br> $fi";
	}
$this->orden_imagenes  = $fila_i;

 
      $nm_select = "SELECT (SELECT b.descripcion FROM gs_list_cups b WHERE b.id_cups = a.id_cups), a.anotaciones FROM gs_conducta_interconsulta a WHERE a.consulta = $this->consulta   and a.control = $this->control  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_interconsulta = array();
     if ($this->consulta !== "" && $this->control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_interconsulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_interconsulta = false;
          $this->ds_interconsulta_erro = $this->Db->ErrorMsg();
      } 
     } 
;  

$c = count($this->ds_interconsulta );

$fila_ic = "";
for($t=0;$t<$c;$t++)
	{
	$fic = $this->ds_interconsulta[$t][0].": ".$this->ds_interconsulta[$t][1];
	if($t==0)
		$fila_ic = $fic;
	else
		$fila_ic = "$fila_ic <br> $fic";
	}
$this->orden_interconsulta  = $fila_ic;

 
      $nm_select = "SELECT (SELECT b.descripcion FROM gs_list_cups b WHERE b.id_cups = a.id_cups), a.comentarios FROM gs_conducta_paraclinicos a WHERE a.consulta = $this->consulta   and a.control = $this->control  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paraclinicos = array();
     if ($this->consulta !== "" && $this->control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_paraclinicos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paraclinicos = false;
          $this->ds_paraclinicos_erro = $this->Db->ErrorMsg();
      } 
     } 
;  

$c = count($this->ds_paraclinicos );

$fila_p = "";
for($t=0;$t<$c;$t++)
	{
	$fp = $this->ds_paraclinicos[$t][0].": ".$this->ds_paraclinicos[$t][1];
	if($t==0)
		$fila_p = $fp;
	else
		$fila_p = "$fila_p <br> $fp";
	}
$this->orden_paraclinicos  = $fila_p;
 
      $nm_select = "SELECT a.recomendacion FROM gs_conducta_recomendaciones a WHERE a.consulta = $this->consulta   and a.control = $this->control  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_recomendaciones = array();
     if ($this->consulta !== "" && $this->control !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_recomendaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_recomendaciones = false;
          $this->ds_recomendaciones_erro = $this->Db->ErrorMsg();
      } 
     } 
;  

$c = count($this->ds_recomendaciones );

$fila_r = "";
for($t=0;$t<$c;$t++)
	{
	$fr = $this->ds_recomendaciones[$t][0];
	if($t==0)
		$fila_r = $fr;
	else
		$fila_r = "$fila_r <br> $fr";
	}
$this->orden_recomendaciones  = $fila_r;
$_SESSION['scriptcase']['gs_grid_seguimiento_agenda']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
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
   //----- medico
   function NM_export_medico()
   {
         $this->medico = html_entity_decode($this->medico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->medico = strip_tags($this->medico);
         $this->medico = NM_charset_to_utf8($this->medico);
         $this->medico = str_replace('<', '&lt;', $this->medico);
         $this->medico = str_replace('>', '&gt;', $this->medico);
         $this->Texto_tag .= "<td>" . $this->medico . "</td>\r\n";
   }
   //----- paciente
   function NM_export_paciente()
   {
         nmgp_Form_Num_Val($this->look_paciente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_paciente = NM_charset_to_utf8($this->look_paciente);
         $this->look_paciente = str_replace('<', '&lt;', $this->look_paciente);
         $this->look_paciente = str_replace('>', '&gt;', $this->look_paciente);
         $this->Texto_tag .= "<td>" . $this->look_paciente . "</td>\r\n";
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
   //----- convenio
   function NM_export_convenio()
   {
         nmgp_Form_Num_Val($this->look_convenio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_convenio = NM_charset_to_utf8($this->look_convenio);
         $this->look_convenio = str_replace('<', '&lt;', $this->look_convenio);
         $this->look_convenio = str_replace('>', '&gt;', $this->look_convenio);
         $this->Texto_tag .= "<td>" . $this->look_convenio . "</td>\r\n";
   }
   //----- id_portafolio
   function NM_export_id_portafolio()
   {
         nmgp_Form_Num_Val($this->look_id_portafolio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_id_portafolio = NM_charset_to_utf8($this->look_id_portafolio);
         $this->look_id_portafolio = str_replace('<', '&lt;', $this->look_id_portafolio);
         $this->look_id_portafolio = str_replace('>', '&gt;', $this->look_id_portafolio);
         $this->Texto_tag .= "<td>" . $this->look_id_portafolio . "</td>\r\n";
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
   //----- orden_imagenes
   function NM_export_orden_imagenes()
   {
         $this->orden_imagenes = html_entity_decode($this->orden_imagenes, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->orden_imagenes = strip_tags($this->orden_imagenes);
         $this->orden_imagenes = NM_charset_to_utf8($this->orden_imagenes);
         $this->orden_imagenes = str_replace('<', '&lt;', $this->orden_imagenes);
         $this->orden_imagenes = str_replace('>', '&gt;', $this->orden_imagenes);
         $this->Texto_tag .= "<td>" . $this->orden_imagenes . "</td>\r\n";
   }
   //----- orden_interconsulta
   function NM_export_orden_interconsulta()
   {
         $this->orden_interconsulta = html_entity_decode($this->orden_interconsulta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->orden_interconsulta = strip_tags($this->orden_interconsulta);
         $this->orden_interconsulta = NM_charset_to_utf8($this->orden_interconsulta);
         $this->orden_interconsulta = str_replace('<', '&lt;', $this->orden_interconsulta);
         $this->orden_interconsulta = str_replace('>', '&gt;', $this->orden_interconsulta);
         $this->Texto_tag .= "<td>" . $this->orden_interconsulta . "</td>\r\n";
   }
   //----- orden_paraclinicos
   function NM_export_orden_paraclinicos()
   {
         $this->orden_paraclinicos = html_entity_decode($this->orden_paraclinicos, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->orden_paraclinicos = strip_tags($this->orden_paraclinicos);
         $this->orden_paraclinicos = NM_charset_to_utf8($this->orden_paraclinicos);
         $this->orden_paraclinicos = str_replace('<', '&lt;', $this->orden_paraclinicos);
         $this->orden_paraclinicos = str_replace('>', '&gt;', $this->orden_paraclinicos);
         $this->Texto_tag .= "<td>" . $this->orden_paraclinicos . "</td>\r\n";
   }
   //----- orden_procedimientos
   function NM_export_orden_procedimientos()
   {
         $this->orden_procedimientos = html_entity_decode($this->orden_procedimientos, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->orden_procedimientos = strip_tags($this->orden_procedimientos);
         $this->orden_procedimientos = NM_charset_to_utf8($this->orden_procedimientos);
         $this->orden_procedimientos = str_replace('<', '&lt;', $this->orden_procedimientos);
         $this->orden_procedimientos = str_replace('>', '&gt;', $this->orden_procedimientos);
         $this->Texto_tag .= "<td>" . $this->orden_procedimientos . "</td>\r\n";
   }
   //----- orden_recomendaciones
   function NM_export_orden_recomendaciones()
   {
         $this->orden_recomendaciones = html_entity_decode($this->orden_recomendaciones, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->orden_recomendaciones = strip_tags($this->orden_recomendaciones);
         $this->orden_recomendaciones = NM_charset_to_utf8($this->orden_recomendaciones);
         $this->orden_recomendaciones = str_replace('<', '&lt;', $this->orden_recomendaciones);
         $this->orden_recomendaciones = str_replace('>', '&gt;', $this->orden_recomendaciones);
         $this->Texto_tag .= "<td>" . $this->orden_recomendaciones . "</td>\r\n";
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
   //----- lab_tipo_consulta
   function NM_export_lab_tipo_consulta()
   {
         $this->look_lab_tipo_consulta = html_entity_decode($this->look_lab_tipo_consulta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_lab_tipo_consulta = strip_tags($this->look_lab_tipo_consulta);
         $this->look_lab_tipo_consulta = NM_charset_to_utf8($this->look_lab_tipo_consulta);
         $this->look_lab_tipo_consulta = str_replace('<', '&lt;', $this->look_lab_tipo_consulta);
         $this->look_lab_tipo_consulta = str_replace('>', '&gt;', $this->look_lab_tipo_consulta);
         $this->Texto_tag .= "<td>" . $this->look_lab_tipo_consulta . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_seguimiento_agenda'][$path_doc_md5][1] = $this->Tit_doc;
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
<form name="Fdown" method="get" action="gs_grid_seguimiento_agenda_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_seguimiento_agenda"> 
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

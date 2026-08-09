<?php

class gs_grid_reporte_cs_omni_xml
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
   var $count_ger;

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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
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
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['opcao'] = "";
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
      $this->New_Format  = true;
      $this->Xml_tag_label = true;
      $this->Tem_xml_res = false;
      $this->Xml_password = "";
      if (isset($_REQUEST['nm_xml_tag']) && !empty($_REQUEST['nm_xml_tag']))
      {
          $this->New_Format = ($_REQUEST['nm_xml_tag'] == "tag") ? true : false;
      }
      if (isset($_REQUEST['nm_xml_label']) && !empty($_REQUEST['nm_xml_label']))
      {
          $this->Xml_tag_label = ($_REQUEST['nm_xml_label'] == "S") ? true : false;
      }
      $this->Tem_xml_res  = true;
      if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
      { 
          $this->Tem_xml_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false) ? true : false;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "gs_grid_reporte_cs_omni/gs_grid_reporte_cs_omni_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_label'];
          $this->New_Format    = true;
      }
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_reporte_cs_omni']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_return']);
          if ($this->Tem_xml_res) {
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
      $this->nm_data    = new nm_data("es");
      $this->Arquivo      = "sc_xml";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arq_zip      = $this->Arquivo . "_gs_grid_reporte_cs_omni.zip";
      $this->Arquivo     .= "_gs_grid_reporte_cs_omni";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "gs_grid_reporte_cs_omni.xml";
      $this->Tit_zip      = "gs_grid_reporte_cs_omni.zip";
      $this->Grava_view   = false;
      if (strtolower($_SESSION['scriptcase']['charset']) != strtolower($_SESSION['scriptcase']['charset_html']))
      {
          $this->Grava_view = true;
      }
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
   function grava_arquivo()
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'] .= ".xml";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
      { 
          $xml_charset = $_SESSION['scriptcase']['charset'];
          $this->Xml_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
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
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<gs_grid_reporte_cs_omni>\r\n";
         }
         else
         {
             $this->xml_registro = "<gs_grid_reporte_cs_omni";
         }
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</gs_grid_reporte_cs_omni>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['embutida'])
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
          if ($this->Tem_xml_res)
          { 
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "gs_grid_reporte_cs_omni_res_xml.class.php");
              $this->Res = new gs_grid_reporte_cs_omni_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Xml_password != "" || $this->Tem_xml_res)
          { 
              $str_zip    = "";
              $Parm_pass  = ($this->Xml_password != "") ? " -p" : "";
              $Zip_f      = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input  = (FALSE !== strpos($this->Xml_f, ' ')) ? " \"" . $this->Xml_f . "\"" :  $this->Xml_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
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
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
              $this->Xml_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
              if ($this->Tem_xml_res)
              { 
                  $str_zip   = "";
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_file']['xml'];
                  $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_file']['xml']);
              }
              if ($this->Grava_view)
              {
                  $str_zip    = "";
                  $xml_view_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view;
                  $zip_view_f = str_replace(".zip", "_view.zip", $this->Zip_f);
                  $zip_arq_v  = str_replace(".zip", "_view.zip", $this->Arq_zip);
                  $Zip_f      = (FALSE !== strpos($zip_view_f, ' ')) ? " \"" . $zip_view_f . "\"" :  $zip_view_f;
                  $Arq_input  = (FALSE !== strpos($xml_view_ff, ' ')) ? " \"" . $xml_view_f . "\"" :  $xml_view_f;
                  if (is_file($Zip_f)) {
                      unlink($Zip_f);
                  }
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      chdir($this->Ini->path_third . "/zip/windows");
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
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
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      chdir($this->Ini->path_third . "/zip/mac/bin");
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                  unlink($Arq_input);
                  $this->Arquivo_view = $zip_arq_v;
                  if ($this->Tem_xml_res)
                  { 
                      $str_zip   = "";
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_file']['view'];
                      $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                      if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                      {
                          $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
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
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_res_grid']);
          } 
      }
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
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nombre_sucursal_empre))
         {
             $this->nombre_sucursal_empre = sc_convert_encoding($this->nombre_sucursal_empre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nombre_sucursal_empre'])) ? $this->New_label['nombre_sucursal_empre'] : "NOMBRE_SUCURSAL_EMPRESA"; 
         }
         else
         {
             $SC_Label = "nombre_sucursal_empre"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nombre_sucursal_empre) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nombre_sucursal_empre) . "\"";
         }
   }
   //----- gs_consulta_lab_empresa
   function NM_export_gs_consulta_lab_empresa()
   {
         nmgp_Form_Num_Val($this->look_gs_consulta_lab_empresa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_gs_consulta_lab_empresa))
         {
             $this->look_gs_consulta_lab_empresa = sc_convert_encoding($this->look_gs_consulta_lab_empresa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_consulta_lab_empresa'])) ? $this->New_label['gs_consulta_lab_empresa'] : "NOMBRE_ENTIDAD"; 
         }
         else
         {
             $SC_Label = "gs_consulta_lab_empresa"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_gs_consulta_lab_empresa) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_gs_consulta_lab_empresa) . "\"";
         }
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
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_consulta_fecha'])) ? $this->New_label['gs_consulta_fecha'] : "FECHAREALIZACIONEXAMEN"; 
         }
         else
         {
             $SC_Label = "gs_consulta_fecha"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->gs_consulta_fecha) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->gs_consulta_fecha) . "\"";
         }
   }
   //----- empresa_certificado
   function NM_export_empresa_certificado()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->empresa_certificado))
         {
             $this->empresa_certificado = sc_convert_encoding($this->empresa_certificado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['empresa_certificado'])) ? $this->New_label['empresa_certificado'] : "EMPRESA_CERTIFICADO"; 
         }
         else
         {
             $SC_Label = "empresa_certificado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->empresa_certificado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->empresa_certificado) . "\"";
         }
   }
   //----- clientes_identificacion
   function NM_export_clientes_identificacion()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->clientes_identificacion))
         {
             $this->clientes_identificacion = sc_convert_encoding($this->clientes_identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_identificacion'])) ? $this->New_label['clientes_identificacion'] : "ID_TRABAJADOR"; 
         }
         else
         {
             $SC_Label = "clientes_identificacion"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_identificacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_identificacion) . "\"";
         }
   }
   //----- clientes_razon_social
   function NM_export_clientes_razon_social()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->clientes_razon_social))
         {
             $this->clientes_razon_social = sc_convert_encoding($this->clientes_razon_social, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_razon_social'])) ? $this->New_label['clientes_razon_social'] : "NOMBRE_TRABAJADOR"; 
         }
         else
         {
             $SC_Label = "clientes_razon_social"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_razon_social) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_razon_social) . "\"";
         }
   }
   //----- clientes_sexo
   function NM_export_clientes_sexo()
   {
         nmgp_Form_Num_Val($this->look_clientes_sexo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_sexo))
         {
             $this->look_clientes_sexo = sc_convert_encoding($this->look_clientes_sexo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_sexo'])) ? $this->New_label['clientes_sexo'] : "GENERO"; 
         }
         else
         {
             $SC_Label = "clientes_sexo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_sexo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_sexo) . "\"";
         }
   }
   //----- estrato
   function NM_export_estrato()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->estrato))
         {
             $this->estrato = sc_convert_encoding($this->estrato, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['estrato'])) ? $this->New_label['estrato'] : "ESTRATO"; 
         }
         else
         {
             $SC_Label = "estrato"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->estrato) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->estrato) . "\"";
         }
   }
   //----- edad
   function NM_export_edad()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->edad))
         {
             $this->edad = sc_convert_encoding($this->edad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['edad'])) ? $this->New_label['edad'] : "EDAD"; 
         }
         else
         {
             $SC_Label = "edad"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->edad) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->edad) . "\"";
         }
   }
   //----- clientes_nivel_estudio_gs
   function NM_export_clientes_nivel_estudio_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_nivel_estudio_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_nivel_estudio_gs))
         {
             $this->look_clientes_nivel_estudio_gs = sc_convert_encoding($this->look_clientes_nivel_estudio_gs, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_nivel_estudio_gs'])) ? $this->New_label['clientes_nivel_estudio_gs'] : "ESCOLARIDAD"; 
         }
         else
         {
             $SC_Label = "clientes_nivel_estudio_gs"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_nivel_estudio_gs) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_nivel_estudio_gs) . "\"";
         }
   }
   //----- clientes_estado_civil
   function NM_export_clientes_estado_civil()
   {
         nmgp_Form_Num_Val($this->look_clientes_estado_civil, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_estado_civil))
         {
             $this->look_clientes_estado_civil = sc_convert_encoding($this->look_clientes_estado_civil, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_estado_civil'])) ? $this->New_label['clientes_estado_civil'] : "ESTADO_CIVIL"; 
         }
         else
         {
             $SC_Label = "clientes_estado_civil"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_estado_civil) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_estado_civil) . "\"";
         }
   }
   //----- clientes_grupo_sanguineo_gs
   function NM_export_clientes_grupo_sanguineo_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_grupo_sanguineo_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_grupo_sanguineo_gs))
         {
             $this->look_clientes_grupo_sanguineo_gs = sc_convert_encoding($this->look_clientes_grupo_sanguineo_gs, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_grupo_sanguineo_gs'])) ? $this->New_label['clientes_grupo_sanguineo_gs'] : "GRUPO_SANGUINEO"; 
         }
         else
         {
             $SC_Label = "clientes_grupo_sanguineo_gs"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_grupo_sanguineo_gs) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_grupo_sanguineo_gs) . "\"";
         }
   }
   //----- clientes_eps_gs
   function NM_export_clientes_eps_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_eps_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_eps_gs))
         {
             $this->look_clientes_eps_gs = sc_convert_encoding($this->look_clientes_eps_gs, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_eps_gs'])) ? $this->New_label['clientes_eps_gs'] : "ENTIDAD_SALUD"; 
         }
         else
         {
             $SC_Label = "clientes_eps_gs"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_eps_gs) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_eps_gs) . "\"";
         }
   }
   //----- clientes_fondo_pensiones_gs
   function NM_export_clientes_fondo_pensiones_gs()
   {
         nmgp_Form_Num_Val($this->look_clientes_fondo_pensiones_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_clientes_fondo_pensiones_gs))
         {
             $this->look_clientes_fondo_pensiones_gs = sc_convert_encoding($this->look_clientes_fondo_pensiones_gs, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_fondo_pensiones_gs'])) ? $this->New_label['clientes_fondo_pensiones_gs'] : "ENTIDAD_PENSION"; 
         }
         else
         {
             $SC_Label = "clientes_fondo_pensiones_gs"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_clientes_fondo_pensiones_gs) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_clientes_fondo_pensiones_gs) . "\"";
         }
   }
   //----- gs_consulta_lab_cargo
   function NM_export_gs_consulta_lab_cargo()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->gs_consulta_lab_cargo))
         {
             $this->gs_consulta_lab_cargo = sc_convert_encoding($this->gs_consulta_lab_cargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_consulta_lab_cargo'])) ? $this->New_label['gs_consulta_lab_cargo'] : "CARGO"; 
         }
         else
         {
             $SC_Label = "gs_consulta_lab_cargo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->gs_consulta_lab_cargo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->gs_consulta_lab_cargo) . "\"";
         }
   }
   //----- gs_consulta_lab_tipo_consulta
   function NM_export_gs_consulta_lab_tipo_consulta()
   {
         nmgp_Form_Num_Val($this->look_gs_consulta_lab_tipo_consulta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_gs_consulta_lab_tipo_consulta))
         {
             $this->look_gs_consulta_lab_tipo_consulta = sc_convert_encoding($this->look_gs_consulta_lab_tipo_consulta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_consulta_lab_tipo_consulta'])) ? $this->New_label['gs_consulta_lab_tipo_consulta'] : "TIPO_EXAMEN_REALIZADO"; 
         }
         else
         {
             $SC_Label = "gs_consulta_lab_tipo_consulta"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_gs_consulta_lab_tipo_consulta) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_gs_consulta_lab_tipo_consulta) . "\"";
         }
   }
   //----- tipo_concepto_medico
   function NM_export_tipo_concepto_medico()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tipo_concepto_medico))
         {
             $this->tipo_concepto_medico = sc_convert_encoding($this->tipo_concepto_medico, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tipo_concepto_medico'])) ? $this->New_label['tipo_concepto_medico'] : "TIPO_CONCEPTO_MEDICO"; 
         }
         else
         {
             $SC_Label = "tipo_concepto_medico"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tipo_concepto_medico) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tipo_concepto_medico) . "\"";
         }
   }
   //----- biologicos_actual
   function NM_export_biologicos_actual()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->biologicos_actual))
         {
             $this->biologicos_actual = sc_convert_encoding($this->biologicos_actual, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['biologicos_actual'])) ? $this->New_label['biologicos_actual'] : "BIOLOGICOS_ACTUAL"; 
         }
         else
         {
             $SC_Label = "biologicos_actual"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->biologicos_actual) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->biologicos_actual) . "\"";
         }
   }
   //----- fisicos_actual
   function NM_export_fisicos_actual()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fisicos_actual))
         {
             $this->fisicos_actual = sc_convert_encoding($this->fisicos_actual, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fisicos_actual'])) ? $this->New_label['fisicos_actual'] : "FISICOS_actual"; 
         }
         else
         {
             $SC_Label = "fisicos_actual"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fisicos_actual) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fisicos_actual) . "\"";
         }
   }
   //----- quimicos_actual
   function NM_export_quimicos_actual()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->quimicos_actual))
         {
             $this->quimicos_actual = sc_convert_encoding($this->quimicos_actual, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['quimicos_actual'])) ? $this->New_label['quimicos_actual'] : "QUIMICOS_actual"; 
         }
         else
         {
             $SC_Label = "quimicos_actual"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->quimicos_actual) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->quimicos_actual) . "\"";
         }
   }
   //----- biomecanicos_actual
   function NM_export_biomecanicos_actual()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->biomecanicos_actual))
         {
             $this->biomecanicos_actual = sc_convert_encoding($this->biomecanicos_actual, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['biomecanicos_actual'])) ? $this->New_label['biomecanicos_actual'] : "BIOMECANICOS_actual"; 
         }
         else
         {
             $SC_Label = "biomecanicos_actual"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->biomecanicos_actual) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->biomecanicos_actual) . "\"";
         }
   }
   //----- psicosociales_actual
   function NM_export_psicosociales_actual()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->psicosociales_actual))
         {
             $this->psicosociales_actual = sc_convert_encoding($this->psicosociales_actual, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['psicosociales_actual'])) ? $this->New_label['psicosociales_actual'] : "PSICOSOCIALES_actual"; 
         }
         else
         {
             $SC_Label = "psicosociales_actual"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->psicosociales_actual) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->psicosociales_actual) . "\"";
         }
   }
   //----- condiciones_seguridad_a
   function NM_export_condiciones_seguridad_a()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->condiciones_seguridad_a))
         {
             $this->condiciones_seguridad_a = sc_convert_encoding($this->condiciones_seguridad_a, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['condiciones_seguridad_a'])) ? $this->New_label['condiciones_seguridad_a'] : "CONDICIONES_SEGURIDAD_actual"; 
         }
         else
         {
             $SC_Label = "condiciones_seguridad_a"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->condiciones_seguridad_a) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->condiciones_seguridad_a) . "\"";
         }
   }
   //----- fenomenos_naturales_a
   function NM_export_fenomenos_naturales_a()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fenomenos_naturales_a))
         {
             $this->fenomenos_naturales_a = sc_convert_encoding($this->fenomenos_naturales_a, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fenomenos_naturales_a'])) ? $this->New_label['fenomenos_naturales_a'] : "FENOMENOS_NATURALES_actual"; 
         }
         else
         {
             $SC_Label = "fenomenos_naturales_a"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fenomenos_naturales_a) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fenomenos_naturales_a) . "\"";
         }
   }
   //----- enfermedad_laboral
   function NM_export_enfermedad_laboral()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->enfermedad_laboral))
         {
             $this->enfermedad_laboral = sc_convert_encoding($this->enfermedad_laboral, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['enfermedad_laboral'])) ? $this->New_label['enfermedad_laboral'] : "ENFERMEDAD_LABORAL"; 
         }
         else
         {
             $SC_Label = "enfermedad_laboral"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->enfermedad_laboral) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->enfermedad_laboral) . "\"";
         }
   }
   //----- accidente_trabajo
   function NM_export_accidente_trabajo()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->accidente_trabajo))
         {
             $this->accidente_trabajo = sc_convert_encoding($this->accidente_trabajo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['accidente_trabajo'])) ? $this->New_label['accidente_trabajo'] : "ACCIDENTE_TRABAJO"; 
         }
         else
         {
             $SC_Label = "accidente_trabajo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->accidente_trabajo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->accidente_trabajo) . "\"";
         }
   }
   //----- tipo_fumador
   function NM_export_tipo_fumador()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tipo_fumador))
         {
             $this->tipo_fumador = sc_convert_encoding($this->tipo_fumador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tipo_fumador'])) ? $this->New_label['tipo_fumador'] : "TIPO_FUMADOR"; 
         }
         else
         {
             $SC_Label = "tipo_fumador"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tipo_fumador) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tipo_fumador) . "\"";
         }
   }
   //----- tiempo_bebedor
   function NM_export_tiempo_bebedor()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tiempo_bebedor))
         {
             $this->tiempo_bebedor = sc_convert_encoding($this->tiempo_bebedor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tiempo_bebedor'])) ? $this->New_label['tiempo_bebedor'] : "TIEMPO_BEBEDOR"; 
         }
         else
         {
             $SC_Label = "tiempo_bebedor"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tiempo_bebedor) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tiempo_bebedor) . "\"";
         }
   }
   //----- deporte
   function NM_export_deporte()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->deporte))
         {
             $this->deporte = sc_convert_encoding($this->deporte, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['deporte'])) ? $this->New_label['deporte'] : "DEPORTE"; 
         }
         else
         {
             $SC_Label = "deporte"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->deporte) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->deporte) . "\"";
         }
   }
   //----- peso_ef
   function NM_export_peso_ef()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->peso_ef))
         {
             $this->peso_ef = sc_convert_encoding($this->peso_ef, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['peso_ef'])) ? $this->New_label['peso_ef'] : "PESO"; 
         }
         else
         {
             $SC_Label = "peso_ef"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->peso_ef) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->peso_ef) . "\"";
         }
   }
   //----- talla_ef
   function NM_export_talla_ef()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->talla_ef))
         {
             $this->talla_ef = sc_convert_encoding($this->talla_ef, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['talla_ef'])) ? $this->New_label['talla_ef'] : "TALLA"; 
         }
         else
         {
             $SC_Label = "talla_ef"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->talla_ef) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->talla_ef) . "\"";
         }
   }
   //----- imc_ef
   function NM_export_imc_ef()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->imc_ef))
         {
             $this->imc_ef = sc_convert_encoding($this->imc_ef, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['imc_ef'])) ? $this->New_label['imc_ef'] : "IMC"; 
         }
         else
         {
             $SC_Label = "imc_ef"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->imc_ef) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->imc_ef) . "\"";
         }
   }
   //----- imc_rango
   function NM_export_imc_rango()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->imc_rango))
         {
             $this->imc_rango = sc_convert_encoding($this->imc_rango, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['imc_rango'])) ? $this->New_label['imc_rango'] : "IMC_RANGO"; 
         }
         else
         {
             $SC_Label = "imc_rango"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->imc_rango) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->imc_rango) . "\"";
         }
   }
   //----- vision_lejana_oi
   function NM_export_vision_lejana_oi()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_lejana_oi))
         {
             $this->vision_lejana_oi = sc_convert_encoding($this->vision_lejana_oi, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_lejana_oi'])) ? $this->New_label['vision_lejana_oi'] : "VISION_LEJANA_OI"; 
         }
         else
         {
             $SC_Label = "vision_lejana_oi"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_lejana_oi) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_lejana_oi) . "\"";
         }
   }
   //----- vision_cercana_oi
   function NM_export_vision_cercana_oi()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_cercana_oi))
         {
             $this->vision_cercana_oi = sc_convert_encoding($this->vision_cercana_oi, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_cercana_oi'])) ? $this->New_label['vision_cercana_oi'] : "VISION_CERCANA_OI"; 
         }
         else
         {
             $SC_Label = "vision_cercana_oi"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_cercana_oi) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_cercana_oi) . "\"";
         }
   }
   //----- vision_lejana_od
   function NM_export_vision_lejana_od()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_lejana_od))
         {
             $this->vision_lejana_od = sc_convert_encoding($this->vision_lejana_od, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_lejana_od'])) ? $this->New_label['vision_lejana_od'] : "VISION_LEJANA_OD"; 
         }
         else
         {
             $SC_Label = "vision_lejana_od"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_lejana_od) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_lejana_od) . "\"";
         }
   }
   //----- vision_cercana_od
   function NM_export_vision_cercana_od()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_cercana_od))
         {
             $this->vision_cercana_od = sc_convert_encoding($this->vision_cercana_od, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_cercana_od'])) ? $this->New_label['vision_cercana_od'] : "VISION_CERCANA_OD"; 
         }
         else
         {
             $SC_Label = "vision_cercana_od"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_cercana_od) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_cercana_od) . "\"";
         }
   }
   //----- vision_lejana_ao
   function NM_export_vision_lejana_ao()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_lejana_ao))
         {
             $this->vision_lejana_ao = sc_convert_encoding($this->vision_lejana_ao, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_lejana_ao'])) ? $this->New_label['vision_lejana_ao'] : "VISION_LEJANA_AO"; 
         }
         else
         {
             $SC_Label = "vision_lejana_ao"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_lejana_ao) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_lejana_ao) . "\"";
         }
   }
   //----- vision_cercana_ao
   function NM_export_vision_cercana_ao()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->vision_cercana_ao))
         {
             $this->vision_cercana_ao = sc_convert_encoding($this->vision_cercana_ao, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vision_cercana_ao'])) ? $this->New_label['vision_cercana_ao'] : "VISION_CERCANA_AO"; 
         }
         else
         {
             $SC_Label = "vision_cercana_ao"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vision_cercana_ao) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vision_cercana_ao) . "\"";
         }
   }
   //----- diagnosticos
   function NM_export_diagnosticos()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->diagnosticos))
         {
             $this->diagnosticos = sc_convert_encoding($this->diagnosticos, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['diagnosticos'])) ? $this->New_label['diagnosticos'] : "EF_DIAGNOSTICO"; 
         }
         else
         {
             $SC_Label = "diagnosticos"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->diagnosticos) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->diagnosticos) . "\"";
         }
   }
   //----- audiometria_cie10
   function NM_export_audiometria_cie10()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->audiometria_cie10))
         {
             $this->audiometria_cie10 = sc_convert_encoding($this->audiometria_cie10, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['audiometria_cie10'])) ? $this->New_label['audiometria_cie10'] : "AUDIOMETRIA_CIE10"; 
         }
         else
         {
             $SC_Label = "audiometria_cie10"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->audiometria_cie10) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->audiometria_cie10) . "\"";
         }
   }
   //----- optometria_diagnostico
   function NM_export_optometria_diagnostico()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->optometria_diagnostico))
         {
             $this->optometria_diagnostico = sc_convert_encoding($this->optometria_diagnostico, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['optometria_diagnostico'])) ? $this->New_label['optometria_diagnostico'] : "OPTOMETRIA_DIAGNOSTICO"; 
         }
         else
         {
             $SC_Label = "optometria_diagnostico"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->optometria_diagnostico) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->optometria_diagnostico) . "\"";
         }
   }
   //----- interpretacion_visiometria
   function NM_export_interpretacion_visiometria()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->interpretacion_visiometria))
         {
             $this->interpretacion_visiometria = sc_convert_encoding($this->interpretacion_visiometria, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['interpretacion_visiometria'])) ? $this->New_label['interpretacion_visiometria'] : "INTERPRETACION_VISIOMETRIA"; 
         }
         else
         {
             $SC_Label = "interpretacion_visiometria"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->interpretacion_visiometria) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->interpretacion_visiometria) . "\"";
         }
   }
   //----- espirometria
   function NM_export_espirometria()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->espirometria))
         {
             $this->espirometria = sc_convert_encoding($this->espirometria, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['espirometria'])) ? $this->New_label['espirometria'] : "INTERPRETACION_ESPIROMETRIA"; 
         }
         else
         {
             $SC_Label = "espirometria"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->espirometria) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->espirometria) . "\"";
         }
   }
   //----- visiometria
   function NM_export_visiometria()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->visiometria))
         {
             $this->visiometria = sc_convert_encoding($this->visiometria, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['visiometria'])) ? $this->New_label['visiometria'] : "Visiometria Ojo Derecho"; 
         }
         else
         {
             $SC_Label = "visiometria"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->visiometria) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->visiometria) . "\"";
         }
   }
   //----- visiometria_iz
   function NM_export_visiometria_iz()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->visiometria_iz))
         {
             $this->visiometria_iz = sc_convert_encoding($this->visiometria_iz, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['visiometria_iz'])) ? $this->New_label['visiometria_iz'] : "Visiometria Ojo Izquierdo"; 
         }
         else
         {
             $SC_Label = "visiometria_iz"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->visiometria_iz) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->visiometria_iz) . "\"";
         }
   }
   //----- optometria
   function NM_export_optometria()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->optometria))
         {
             $this->optometria = sc_convert_encoding($this->optometria, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['optometria'])) ? $this->New_label['optometria'] : "Optometría Ojo Derecho"; 
         }
         else
         {
             $SC_Label = "optometria"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->optometria) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->optometria) . "\"";
         }
   }
   //----- optometria_iz
   function NM_export_optometria_iz()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->optometria_iz))
         {
             $this->optometria_iz = sc_convert_encoding($this->optometria_iz, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['optometria_iz'])) ? $this->New_label['optometria_iz'] : "optometría Ojo Izquierdo"; 
         }
         else
         {
             $SC_Label = "optometria_iz"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->optometria_iz) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->optometria_iz) . "\"";
         }
   }
   //----- gs_consulta_estado
   function NM_export_gs_consulta_estado()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_gs_consulta_estado))
         {
             $this->look_gs_consulta_estado = sc_convert_encoding($this->look_gs_consulta_estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_consulta_estado'])) ? $this->New_label['gs_consulta_estado'] : "Estado"; 
         }
         else
         {
             $SC_Label = "gs_consulta_estado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_gs_consulta_estado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_gs_consulta_estado) . "\"";
         }
   }
   //----- gs_agenda_category
   function NM_export_gs_agenda_category()
   {
         nmgp_Form_Num_Val($this->look_gs_agenda_category, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_gs_agenda_category))
         {
             $this->look_gs_agenda_category = sc_convert_encoding($this->look_gs_agenda_category, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['gs_agenda_category'])) ? $this->New_label['gs_agenda_category'] : "Category"; 
         }
         else
         {
             $SC_Label = "gs_agenda_category"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_gs_agenda_category) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_gs_agenda_category) . "\"";
         }
   }
   //----- clientes_id_cliente
   function NM_export_clientes_id_cliente()
   {
             nmgp_Form_Num_Val($this->clientes_id_cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_id_cliente'])) ? $this->New_label['clientes_id_cliente'] : "Id Cliente"; 
         }
         else
         {
             $SC_Label = "clientes_id_cliente"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_id_cliente) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_id_cliente) . "\"";
         }
   }
   //----- clientes_tipo
   function NM_export_clientes_tipo()
   {
             nmgp_Form_Num_Val($this->clientes_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_tipo'])) ? $this->New_label['clientes_tipo'] : "Tipo"; 
         }
         else
         {
             $SC_Label = "clientes_tipo"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_tipo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_tipo) . "\"";
         }
   }
   //----- clientes_tipo_identi
   function NM_export_clientes_tipo_identi()
   {
             nmgp_Form_Num_Val($this->clientes_tipo_identi, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_tipo_identi'])) ? $this->New_label['clientes_tipo_identi'] : "Tipo Identi"; 
         }
         else
         {
             $SC_Label = "clientes_tipo_identi"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_tipo_identi) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_tipo_identi) . "\"";
         }
   }
   //----- clientes_primer_nom
   function NM_export_clientes_primer_nom()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->clientes_primer_nom))
         {
             $this->clientes_primer_nom = sc_convert_encoding($this->clientes_primer_nom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_primer_nom'])) ? $this->New_label['clientes_primer_nom'] : "Primer Nom"; 
         }
         else
         {
             $SC_Label = "clientes_primer_nom"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_primer_nom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_primer_nom) . "\"";
         }
   }
   //----- clientes_segundo_nom
   function NM_export_clientes_segundo_nom()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->clientes_segundo_nom))
         {
             $this->clientes_segundo_nom = sc_convert_encoding($this->clientes_segundo_nom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['clientes_segundo_nom'])) ? $this->New_label['clientes_segundo_nom'] : "Segundo Nom"; 
         }
         else
         {
             $SC_Label = "clientes_segundo_nom"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->clientes_segundo_nom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->clientes_segundo_nom) . "\"";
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

   function clear_tag(&$conteudo)
   {
      $out = (is_numeric(substr($conteudo, 0, 1)) || substr($conteudo, 0, 1) == "") ? "_" : "";
      $str_temp = "abcdefghijklmnopqrstuvwxyz0123456789";
      for ($i = 0; $i < strlen($conteudo); $i++)
      {
          $char = substr($conteudo, $i, 1);
          $ok = false;
          for ($z = 0; $z < strlen($str_temp); $z++)
          {
              if (strtolower($char) == substr($str_temp, $z, 1))
              {
                  $ok = true;
                  break;
              }
          }
          $out .= ($ok) ? $char : "_";
      }
      $conteudo = $out;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?>  :: XML</TITLE>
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
   <td class="scExportTitle" style="height: 25px">XML</td>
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
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo_view ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="gs_grid_reporte_cs_omni_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_reporte_cs_omni"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_reporte_cs_omni']['xml_return']); ?>"> 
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

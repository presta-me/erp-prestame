<?php

class pdfreport_rh_liquidacion_xml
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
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
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['opcao'] = "";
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "pdfreport_rh_liquidacion/pdfreport_rh_liquidacion_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_label'];
          $this->New_Format    = true;
      }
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['pdfreport_rh_liquidacion']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_return']);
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
      $this->Arq_zip      = $this->Arquivo . "_pdfreport_rh_liquidacion.zip";
      $this->Arquivo     .= "_pdfreport_rh_liquidacion";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "pdfreport_rh_liquidacion.xml";
      $this->Tit_zip      = "pdfreport_rh_liquidacion.zip";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'] .= ".xml";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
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
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<pdfreport_rh_liquidacion>\r\n";
         }
         else
         {
             $this->xml_registro = "<pdfreport_rh_liquidacion";
         }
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</pdfreport_rh_liquidacion>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['embutida'])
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
              require_once($this->Ini->path_aplicacao . "pdfreport_rh_liquidacion_res_xml.class.php");
              $this->Res = new pdfreport_rh_liquidacion_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_grid'] = true;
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
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_file']['xml'];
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
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_file']['xml']);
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
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_file']['view'];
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
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_res_grid']);
          } 
      }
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
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['id_liquidacion'])) ? $this->New_label['id_liquidacion'] : "Id Liquidacion"; 
         }
         else
         {
             $SC_Label = "id_liquidacion"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->id_liquidacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->id_liquidacion) . "\"";
         }
   }
   //----- empleado
   function NM_export_empleado()
   {
         nmgp_Form_Num_Val($this->look_empleado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_empleado))
         {
             $this->look_empleado = sc_convert_encoding($this->look_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['empleado'])) ? $this->New_label['empleado'] : "Empleado"; 
         }
         else
         {
             $SC_Label = "empleado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_empleado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_empleado) . "\"";
         }
   }
   //----- iden
   function NM_export_iden()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->iden))
         {
             $this->iden = sc_convert_encoding($this->iden, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['iden'])) ? $this->New_label['iden'] : "Iden"; 
         }
         else
         {
             $SC_Label = "iden"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->iden) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->iden) . "\"";
         }
   }
   //----- carg
   function NM_export_carg()
   {
         nmgp_Form_Num_Val($this->look_carg, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_carg))
         {
             $this->look_carg = sc_convert_encoding($this->look_carg, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['carg'])) ? $this->New_label['carg'] : "Carg"; 
         }
         else
         {
             $SC_Label = "carg"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_carg) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_carg) . "\"";
         }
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
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fecha_ingreso'])) ? $this->New_label['fecha_ingreso'] : "Fecha Ingreso"; 
         }
         else
         {
             $SC_Label = "fecha_ingreso"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fecha_ingreso) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fecha_ingreso) . "\"";
         }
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
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fecha_terminacion'])) ? $this->New_label['fecha_terminacion'] : "Fecha Terminacion"; 
         }
         else
         {
             $SC_Label = "fecha_terminacion"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fecha_terminacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fecha_terminacion) . "\"";
         }
   }
   //----- tipo_salario
   function NM_export_tipo_salario()
   {
             nmgp_Form_Num_Val($this->tipo_salario, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tipo_salario'])) ? $this->New_label['tipo_salario'] : "Tipo Salario"; 
         }
         else
         {
             $SC_Label = "tipo_salario"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tipo_salario) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tipo_salario) . "\"";
         }
   }
   //----- incluye
   function NM_export_incluye()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->incluye))
         {
             $this->incluye = sc_convert_encoding($this->incluye, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['incluye'])) ? $this->New_label['incluye'] : "Incluye"; 
         }
         else
         {
             $SC_Label = "incluye"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->incluye) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->incluye) . "\"";
         }
   }
   //----- vacaciones
   function NM_export_vacaciones()
   {
             nmgp_Form_Num_Val($this->vacaciones, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['vacaciones'])) ? $this->New_label['vacaciones'] : "Vacaciones"; 
         }
         else
         {
             $SC_Label = "vacaciones"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vacaciones) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vacaciones) . "\"";
         }
   }
   //----- prima
   function NM_export_prima()
   {
             nmgp_Form_Num_Val($this->prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['prima'])) ? $this->New_label['prima'] : "Prima"; 
         }
         else
         {
             $SC_Label = "prima"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->prima) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->prima) . "\"";
         }
   }
   //----- cesantias
   function NM_export_cesantias()
   {
             nmgp_Form_Num_Val($this->cesantias, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cesantias'])) ? $this->New_label['cesantias'] : "Cesantias"; 
         }
         else
         {
             $SC_Label = "cesantias"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cesantias) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cesantias) . "\"";
         }
   }
   //----- intereses_cesantias
   function NM_export_intereses_cesantias()
   {
             nmgp_Form_Num_Val($this->intereses_cesantias, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['intereses_cesantias'])) ? $this->New_label['intereses_cesantias'] : "Intereses Cesantias"; 
         }
         else
         {
             $SC_Label = "intereses_cesantias"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->intereses_cesantias) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->intereses_cesantias) . "\"";
         }
   }
   //----- indemnizacion
   function NM_export_indemnizacion()
   {
             nmgp_Form_Num_Val($this->indemnizacion, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['indemnizacion'])) ? $this->New_label['indemnizacion'] : "Indemnizacion"; 
         }
         else
         {
             $SC_Label = "indemnizacion"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->indemnizacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->indemnizacion) . "\"";
         }
   }
   //----- tot_tiempo_laborado
   function NM_export_tot_tiempo_laborado()
   {
             nmgp_Form_Num_Val($this->tot_tiempo_laborado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tot_tiempo_laborado'])) ? $this->New_label['tot_tiempo_laborado'] : "Tot Tiempo Laborado"; 
         }
         else
         {
             $SC_Label = "tot_tiempo_laborado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tot_tiempo_laborado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tot_tiempo_laborado) . "\"";
         }
   }
   //----- prenomina_ante
   function NM_export_prenomina_ante()
   {
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['prenomina_ante'])) ? $this->New_label['prenomina_ante'] : "Prenomina Ante"; 
         }
         else
         {
             $SC_Label = "prenomina_ante"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->prenomina_ante) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->prenomina_ante) . "\"";
         }
   }
   //----- sueldo_promedio
   function NM_export_sueldo_promedio()
   {
             nmgp_Form_Num_Val($this->sueldo_promedio, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sueldo_promedio'])) ? $this->New_label['sueldo_promedio'] : "Sueldo Promedio"; 
         }
         else
         {
             $SC_Label = "sueldo_promedio"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sueldo_promedio) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sueldo_promedio) . "\"";
         }
   }
   //----- sld_bas_cesa
   function NM_export_sld_bas_cesa()
   {
             nmgp_Form_Num_Val($this->sld_bas_cesa, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_bas_cesa'])) ? $this->New_label['sld_bas_cesa'] : "Sld Bas Cesa"; 
         }
         else
         {
             $SC_Label = "sld_bas_cesa"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_bas_cesa) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_bas_cesa) . "\"";
         }
   }
   //----- sld_base_vaca
   function NM_export_sld_base_vaca()
   {
             nmgp_Form_Num_Val($this->sld_base_vaca, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_base_vaca'])) ? $this->New_label['sld_base_vaca'] : "Sld Base Vaca"; 
         }
         else
         {
             $SC_Label = "sld_base_vaca"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_base_vaca) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_base_vaca) . "\"";
         }
   }
   //----- cant_vacas
   function NM_export_cant_vacas()
   {
             nmgp_Form_Num_Val($this->cant_vacas, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cant_vacas'])) ? $this->New_label['cant_vacas'] : "Cant Vacas"; 
         }
         else
         {
             $SC_Label = "cant_vacas"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cant_vacas) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cant_vacas) . "\"";
         }
   }
   //----- cant_prima
   function NM_export_cant_prima()
   {
             nmgp_Form_Num_Val($this->cant_prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cant_prima'])) ? $this->New_label['cant_prima'] : "Cant Prima"; 
         }
         else
         {
             $SC_Label = "cant_prima"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cant_prima) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cant_prima) . "\"";
         }
   }
   //----- sld_base_prima
   function NM_export_sld_base_prima()
   {
             nmgp_Form_Num_Val($this->sld_base_prima, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_base_prima'])) ? $this->New_label['sld_base_prima'] : "Sld Base Prima"; 
         }
         else
         {
             $SC_Label = "sld_base_prima"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_base_prima) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_base_prima) . "\"";
         }
   }
   //----- tipo_contrato
   function NM_export_tipo_contrato()
   {
             nmgp_Form_Num_Val($this->tipo_contrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tipo_contrato'])) ? $this->New_label['tipo_contrato'] : "Tipo Contrato"; 
         }
         else
         {
             $SC_Label = "tipo_contrato"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tipo_contrato) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tipo_contrato) . "\"";
         }
   }
   //----- causa
   function NM_export_causa()
   {
             nmgp_Form_Num_Val($this->causa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['causa'])) ? $this->New_label['causa'] : "Causa"; 
         }
         else
         {
             $SC_Label = "causa"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->causa) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->causa) . "\"";
         }
   }
   //----- observ
   function NM_export_observ()
   {
             if ($this->observ !== "&nbsp;") 
             { 
                 $this->observ = sc_strtoupper($this->observ); 
             } 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->observ))
         {
             $this->observ = sc_convert_encoding($this->observ, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['observ'])) ? $this->New_label['observ'] : "Observ"; 
         }
         else
         {
             $SC_Label = "observ"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->observ) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->observ) . "\"";
         }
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
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fecha_proc'])) ? $this->New_label['fecha_proc'] : "Fecha Proc"; 
         }
         else
         {
             $SC_Label = "fecha_proc"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fecha_proc) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fecha_proc) . "\"";
         }
   }
   //----- documento
   function NM_export_documento()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->documento))
         {
             $this->documento = sc_convert_encoding($this->documento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['documento'])) ? $this->New_label['documento'] : "Documento"; 
         }
         else
         {
             $SC_Label = "documento"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->documento) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->documento) . "\"";
         }
   }
   //----- causa_ret
   function NM_export_causa_ret()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->causa_ret))
         {
             $this->causa_ret = sc_convert_encoding($this->causa_ret, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['causa_ret'])) ? $this->New_label['causa_ret'] : "Causa Ret"; 
         }
         else
         {
             $SC_Label = "causa_ret"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->causa_ret) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->causa_ret) . "\"";
         }
   }
   //----- tiempo_contrato
   function NM_export_tiempo_contrato()
   {
             nmgp_Form_Num_Val($this->tiempo_contrato, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tiempo_contrato'])) ? $this->New_label['tiempo_contrato'] : "Tiempo Contrato"; 
         }
         else
         {
             $SC_Label = "tiempo_contrato"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tiempo_contrato) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tiempo_contrato) . "\"";
         }
   }
   //----- cesa_x_pagar
   function NM_export_cesa_x_pagar()
   {
             nmgp_Form_Num_Val($this->cesa_x_pagar, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cesa_x_pagar'])) ? $this->New_label['cesa_x_pagar'] : "Cesa X Pagar"; 
         }
         else
         {
             $SC_Label = "cesa_x_pagar"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cesa_x_pagar) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cesa_x_pagar) . "\"";
         }
   }
   //----- cabecera
   function NM_export_cabecera()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cabecera))
         {
             $this->cabecera = sc_convert_encoding($this->cabecera, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cabecera'])) ? $this->New_label['cabecera'] : "cabecera"; 
         }
         else
         {
             $SC_Label = "cabecera"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cabecera) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cabecera) . "\"";
         }
   }
   //----- cabecera1
   function NM_export_cabecera1()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cabecera1))
         {
             $this->cabecera1 = sc_convert_encoding($this->cabecera1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cabecera1'])) ? $this->New_label['cabecera1'] : "cabecera1"; 
         }
         else
         {
             $SC_Label = "cabecera1"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cabecera1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cabecera1) . "\"";
         }
   }
   //----- cant
   function NM_export_cant()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cant))
         {
             $this->cant = sc_convert_encoding($this->cant, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "cant"; 
         }
         else
         {
             $SC_Label = "cant"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cant) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cant) . "\"";
         }
   }
   //----- cargo1
   function NM_export_cargo1()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cargo1))
         {
             $this->cargo1 = sc_convert_encoding($this->cargo1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['cargo1'])) ? $this->New_label['cargo1'] : "cargo1"; 
         }
         else
         {
             $SC_Label = "cargo1"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cargo1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cargo1) . "\"";
         }
   }
   //----- causa_ter
   function NM_export_causa_ter()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->causa_ter))
         {
             $this->causa_ter = sc_convert_encoding($this->causa_ter, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['causa_ter'])) ? $this->New_label['causa_ter'] : "causa_ter"; 
         }
         else
         {
             $SC_Label = "causa_ter"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->causa_ter) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->causa_ter) . "\"";
         }
   }
   //----- ced
   function NM_export_ced()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ced))
         {
             $this->ced = sc_convert_encoding($this->ced, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['ced'])) ? $this->New_label['ced'] : "ced"; 
         }
         else
         {
             $SC_Label = "ced"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ced) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ced) . "\"";
         }
   }
   //----- deduc
   function NM_export_deduc()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->deduc))
         {
             $this->deduc = sc_convert_encoding($this->deduc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['deduc'])) ? $this->New_label['deduc'] : "deduc"; 
         }
         else
         {
             $SC_Label = "deduc"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->deduc) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->deduc) . "\"";
         }
   }
   //----- deducido
   function NM_export_deducido()
   {
             nmgp_Form_Num_Val($this->deducido, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['deducido'])) ? $this->New_label['deducido'] : "deducido"; 
         }
         else
         {
             $SC_Label = "deducido"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->deducido) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->deducido) . "\"";
         }
   }
   //----- deven
   function NM_export_deven()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->deven))
         {
             $this->deven = sc_convert_encoding($this->deven, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['deven'])) ? $this->New_label['deven'] : "deven"; 
         }
         else
         {
             $SC_Label = "deven"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->deven) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->deven) . "\"";
         }
   }
   //----- devengado
   function NM_export_devengado()
   {
             nmgp_Form_Num_Val($this->devengado, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['devengado'])) ? $this->New_label['devengado'] : "devengado"; 
         }
         else
         {
             $SC_Label = "devengado"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->devengado) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->devengado) . "\"";
         }
   }
   //----- dias_liq
   function NM_export_dias_liq()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->dias_liq))
         {
             $this->dias_liq = sc_convert_encoding($this->dias_liq, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['dias_liq'])) ? $this->New_label['dias_liq'] : "dias_liq"; 
         }
         else
         {
             $SC_Label = "dias_liq"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->dias_liq) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->dias_liq) . "\"";
         }
   }
   //----- fec_ing
   function NM_export_fec_ing()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fec_ing))
         {
             $this->fec_ing = sc_convert_encoding($this->fec_ing, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec_ing'])) ? $this->New_label['fec_ing'] : "fec_ing"; 
         }
         else
         {
             $SC_Label = "fec_ing"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec_ing) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec_ing) . "\"";
         }
   }
   //----- fec_ini
   function NM_export_fec_ini()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fec_ini))
         {
             $this->fec_ini = sc_convert_encoding($this->fec_ini, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec_ini'])) ? $this->New_label['fec_ini'] : "fec_ini"; 
         }
         else
         {
             $SC_Label = "fec_ini"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec_ini) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec_ini) . "\"";
         }
   }
   //----- fec_ret
   function NM_export_fec_ret()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fec_ret))
         {
             $this->fec_ret = sc_convert_encoding($this->fec_ret, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['fec_ret'])) ? $this->New_label['fec_ret'] : "fec_ret"; 
         }
         else
         {
             $SC_Label = "fec_ret"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec_ret) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec_ret) . "\"";
         }
   }
   //----- neto
   function NM_export_neto()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->neto))
         {
             $this->neto = sc_convert_encoding($this->neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['neto'])) ? $this->New_label['neto'] : "neto"; 
         }
         else
         {
             $SC_Label = "neto"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->neto) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->neto) . "\"";
         }
   }
   //----- neto_pag
   function NM_export_neto_pag()
   {
             nmgp_Form_Num_Val($this->neto_pag, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['neto_pag'])) ? $this->New_label['neto_pag'] : "neto_pag"; 
         }
         else
         {
             $SC_Label = "neto_pag"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->neto_pag) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->neto_pag) . "\"";
         }
   }
   //----- nom
   function NM_export_nom()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom))
         {
             $this->nom = sc_convert_encoding($this->nom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nom'])) ? $this->New_label['nom'] : "nom"; 
         }
         else
         {
             $SC_Label = "nom"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom) . "\"";
         }
   }
   //----- nom_concep
   function NM_export_nom_concep()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom_concep))
         {
             $this->nom_concep = sc_convert_encoding($this->nom_concep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nom_concep'])) ? $this->New_label['nom_concep'] : "nom_concep"; 
         }
         else
         {
             $SC_Label = "nom_concep"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom_concep) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom_concep) . "\"";
         }
   }
   //----- nomina
   function NM_export_nomina()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nomina))
         {
             $this->nomina = sc_convert_encoding($this->nomina, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina'])) ? $this->New_label['nomina'] : "nomina"; 
         }
         else
         {
             $SC_Label = "nomina"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina) . "\"";
         }
   }
   //----- nomina_bandera
   function NM_export_nomina_bandera()
   {
             nmgp_Form_Num_Val($this->nomina_bandera, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_bandera'])) ? $this->New_label['nomina_bandera'] : "Bandera"; 
         }
         else
         {
             $SC_Label = "nomina_bandera"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_bandera) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_bandera) . "\"";
         }
   }
   //----- nomina_base_gravable
   function NM_export_nomina_base_gravable()
   {
             nmgp_Form_Num_Val($this->nomina_base_gravable, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_base_gravable'])) ? $this->New_label['nomina_base_gravable'] : "Base Gravable"; 
         }
         else
         {
             $SC_Label = "nomina_base_gravable"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_base_gravable) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_base_gravable) . "\"";
         }
   }
   //----- nomina_cant_dias
   function NM_export_nomina_cant_dias()
   {
             nmgp_Form_Num_Val($this->nomina_cant_dias, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_cant_dias'])) ? $this->New_label['nomina_cant_dias'] : "Cant Dias"; 
         }
         else
         {
             $SC_Label = "nomina_cant_dias"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_cant_dias) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_cant_dias) . "\"";
         }
   }
   //----- nomina_cant_dias_pend
   function NM_export_nomina_cant_dias_pend()
   {
             nmgp_Form_Num_Val($this->nomina_cant_dias_pend, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_cant_dias_pend'])) ? $this->New_label['nomina_cant_dias_pend'] : "Cant Dias Pend"; 
         }
         else
         {
             $SC_Label = "nomina_cant_dias_pend"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_cant_dias_pend) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_cant_dias_pend) . "\"";
         }
   }
   //----- nomina_cant_horas
   function NM_export_nomina_cant_horas()
   {
             nmgp_Form_Num_Val($this->nomina_cant_horas, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_cant_horas'])) ? $this->New_label['nomina_cant_horas'] : "Cant Horas"; 
         }
         else
         {
             $SC_Label = "nomina_cant_horas"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_cant_horas) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_cant_horas) . "\"";
         }
   }
   //----- nomina_const_sal
   function NM_export_nomina_const_sal()
   {
             nmgp_Form_Num_Val($this->nomina_const_sal, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_const_sal'])) ? $this->New_label['nomina_const_sal'] : "Const Sal"; 
         }
         else
         {
             $SC_Label = "nomina_const_sal"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_const_sal) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_const_sal) . "\"";
         }
   }
   //----- nomina_id
   function NM_export_nomina_id()
   {
             nmgp_Form_Num_Val($this->nomina_id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_id'])) ? $this->New_label['nomina_id'] : "Id"; 
         }
         else
         {
             $SC_Label = "nomina_id"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_id) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_id) . "\"";
         }
   }
   //----- nomina_id_novedad
   function NM_export_nomina_id_novedad()
   {
             nmgp_Form_Num_Val($this->nomina_id_novedad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_id_novedad'])) ? $this->New_label['nomina_id_novedad'] : "Id Novedad"; 
         }
         else
         {
             $SC_Label = "nomina_id_novedad"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_id_novedad) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_id_novedad) . "\"";
         }
   }
   //----- nomina_id_novnom
   function NM_export_nomina_id_novnom()
   {
             nmgp_Form_Num_Val($this->nomina_id_novnom, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_id_novnom'])) ? $this->New_label['nomina_id_novnom'] : "Id Novnom"; 
         }
         else
         {
             $SC_Label = "nomina_id_novnom"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_id_novnom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_id_novnom) . "\"";
         }
   }
   //----- nomina_idmaestro
   function NM_export_nomina_idmaestro()
   {
             nmgp_Form_Num_Val($this->nomina_idmaestro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_idmaestro'])) ? $this->New_label['nomina_idmaestro'] : "Idmaestro"; 
         }
         else
         {
             $SC_Label = "nomina_idmaestro"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_idmaestro) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_idmaestro) . "\"";
         }
   }
   //----- nomina_valor
   function NM_export_nomina_valor()
   {
             nmgp_Form_Num_Val($this->nomina_valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nomina_valor'])) ? $this->New_label['nomina_valor'] : "Valor"; 
         }
         else
         {
             $SC_Label = "nomina_valor"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nomina_valor) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nomina_valor) . "\"";
         }
   }
   //----- nov_cesa
   function NM_export_nov_cesa()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nov_cesa))
         {
             $this->nov_cesa = sc_convert_encoding($this->nov_cesa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nov_cesa'])) ? $this->New_label['nov_cesa'] : "nov_cesa"; 
         }
         else
         {
             $SC_Label = "nov_cesa"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nov_cesa) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nov_cesa) . "\"";
         }
   }
   //----- nov_indem
   function NM_export_nov_indem()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nov_indem))
         {
             $this->nov_indem = sc_convert_encoding($this->nov_indem, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nov_indem'])) ? $this->New_label['nov_indem'] : "nov_indem"; 
         }
         else
         {
             $SC_Label = "nov_indem"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nov_indem) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nov_indem) . "\"";
         }
   }
   //----- nov_intecesa
   function NM_export_nov_intecesa()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nov_intecesa))
         {
             $this->nov_intecesa = sc_convert_encoding($this->nov_intecesa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nov_intecesa'])) ? $this->New_label['nov_intecesa'] : "nov_intecesa"; 
         }
         else
         {
             $SC_Label = "nov_intecesa"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nov_intecesa) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nov_intecesa) . "\"";
         }
   }
   //----- nov_prima
   function NM_export_nov_prima()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nov_prima))
         {
             $this->nov_prima = sc_convert_encoding($this->nov_prima, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nov_prima'])) ? $this->New_label['nov_prima'] : "nov_prima"; 
         }
         else
         {
             $SC_Label = "nov_prima"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nov_prima) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nov_prima) . "\"";
         }
   }
   //----- nov_vaca
   function NM_export_nov_vaca()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nov_vaca))
         {
             $this->nov_vaca = sc_convert_encoding($this->nov_vaca, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['nov_vaca'])) ? $this->New_label['nov_vaca'] : "nov_vaca"; 
         }
         else
         {
             $SC_Label = "nov_vaca"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nov_vaca) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nov_vaca) . "\"";
         }
   }
   //----- pie_cedula
   function NM_export_pie_cedula()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->pie_cedula))
         {
             $this->pie_cedula = sc_convert_encoding($this->pie_cedula, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['pie_cedula'])) ? $this->New_label['pie_cedula'] : "pie_cedula"; 
         }
         else
         {
             $SC_Label = "pie_cedula"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->pie_cedula) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->pie_cedula) . "\"";
         }
   }
   //----- pie_nombre
   function NM_export_pie_nombre()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->pie_nombre))
         {
             $this->pie_nombre = sc_convert_encoding($this->pie_nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['pie_nombre'])) ? $this->New_label['pie_nombre'] : "pie_nombre"; 
         }
         else
         {
             $SC_Label = "pie_nombre"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->pie_nombre) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->pie_nombre) . "\"";
         }
   }
   //----- pie_txt
   function NM_export_pie_txt()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->pie_txt))
         {
             $this->pie_txt = sc_convert_encoding($this->pie_txt, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['pie_txt'])) ? $this->New_label['pie_txt'] : "pie_txt"; 
         }
         else
         {
             $SC_Label = "pie_txt"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->pie_txt) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->pie_txt) . "\"";
         }
   }
   //----- sede
   function NM_export_sede()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sede))
         {
             $this->sede = sc_convert_encoding($this->sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sede'])) ? $this->New_label['sede'] : "sede"; 
         }
         else
         {
             $SC_Label = "sede"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sede) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sede) . "\"";
         }
   }
   //----- sede_subcentro
   function NM_export_sede_subcentro()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sede_subcentro))
         {
             $this->sede_subcentro = sc_convert_encoding($this->sede_subcentro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sede_subcentro'])) ? $this->New_label['sede_subcentro'] : "sede_subcentro"; 
         }
         else
         {
             $SC_Label = "sede_subcentro"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sede_subcentro) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sede_subcentro) . "\"";
         }
   }
   //----- separador
   function NM_export_separador()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->separador))
         {
             $this->separador = sc_convert_encoding($this->separador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['separador'])) ? $this->New_label['separador'] : "separador"; 
         }
         else
         {
             $SC_Label = "separador"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->separador) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->separador) . "\"";
         }
   }
   //----- separador1
   function NM_export_separador1()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->separador1))
         {
             $this->separador1 = sc_convert_encoding($this->separador1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['separador1'])) ? $this->New_label['separador1'] : "separador1"; 
         }
         else
         {
             $SC_Label = "separador1"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->separador1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->separador1) . "\"";
         }
   }
   //----- sld_bce
   function NM_export_sld_bce()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sld_bce))
         {
             $this->sld_bce = sc_convert_encoding($this->sld_bce, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_bce'])) ? $this->New_label['sld_bce'] : "sld_bce"; 
         }
         else
         {
             $SC_Label = "sld_bce"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_bce) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_bce) . "\"";
         }
   }
   //----- sld_bpr
   function NM_export_sld_bpr()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sld_bpr))
         {
             $this->sld_bpr = sc_convert_encoding($this->sld_bpr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_bpr'])) ? $this->New_label['sld_bpr'] : "sld_bpr"; 
         }
         else
         {
             $SC_Label = "sld_bpr"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_bpr) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_bpr) . "\"";
         }
   }
   //----- sld_bva
   function NM_export_sld_bva()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sld_bva))
         {
             $this->sld_bva = sc_convert_encoding($this->sld_bva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_bva'])) ? $this->New_label['sld_bva'] : "sld_bva"; 
         }
         else
         {
             $SC_Label = "sld_bva"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_bva) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_bva) . "\"";
         }
   }
   //----- sld_pro
   function NM_export_sld_pro()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->sld_pro))
         {
             $this->sld_pro = sc_convert_encoding($this->sld_pro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['sld_pro'])) ? $this->New_label['sld_pro'] : "sld_pro"; 
         }
         else
         {
             $SC_Label = "sld_pro"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->sld_pro) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->sld_pro) . "\"";
         }
   }
   //----- tot
   function NM_export_tot()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tot))
         {
             $this->tot = sc_convert_encoding($this->tot, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Xml_tag_label)
         {
             $SC_Label = (isset($this->New_label['tot'])) ? $this->New_label['tot'] : "tot"; 
         }
         else
         {
             $SC_Label = "tot"; 
         }
         $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tot) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tot) . "\"";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_chart_title'] ?> rh_liquidacion :: XML</TITLE>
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
<form name="Fdown" method="get" action="pdfreport_rh_liquidacion_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="pdfreport_rh_liquidacion"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_rh_liquidacion']['xml_return']); ?>"> 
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

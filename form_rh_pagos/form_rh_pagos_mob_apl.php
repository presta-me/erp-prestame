<?php
//
class form_rh_pagos_mob_apl
{
   var $has_where_params = false;
   var $NM_is_redirected = false;
   var $NM_non_ajax_info = false;
   var $formatado = false;
   var $use_100perc_fields = false;
   var $classes_100perc_fields = array();
   var $NM_ajax_flag    = false;
   var $NM_ajax_opcao   = '';
   var $NM_ajax_retorno = '';
   var $NM_ajax_info    = array('result'            => '',
                                'param'             => array(),
                                'autoComp'          => '',
                                'rsSize'            => '',
                                'msgDisplay'        => '',
                                'errList'           => array(),
                                'fldList'           => array(),
                                'varList'           => array(),
                                'focus'             => '',
                                'navStatus'         => array(),
                                'navSummary'        => array(),
                                'navPage'           => array(),
                                'redir'             => array(),
                                'blockDisplay'      => array(),
                                'fieldDisplay'      => array(),
                                'fieldLabel'        => array(),
                                'readOnly'          => array(),
                                'btnVars'           => array(),
                                'ajaxAlert'         => array(),
                                'ajaxMessage'       => array(),
                                'ajaxJavascript'    => array(),
                                'buttonDisplay'     => array(),
                                'buttonDisplayVert' => array(),
                                'calendarReload'    => false,
                                'quickSearchRes'    => false,
                                'displayMsg'        => false,
                                'displayMsgTxt'     => '',
                                'dyn_search'        => array(),
                                'empty_filter'      => '',
                                'event_field'       => '',
                                'fieldsWithErrors'  => array(),
                               );
   var $NM_ajax_force_values = false;
   var $Nav_permite_ava     = true;
   var $Nav_permite_ret     = true;
   var $Apl_com_erro        = false;
   var $app_is_initializing = false;
   var $Ini;
   var $Erro;
   var $Db;
   var $id_pago;
   var $femision;
   var $finicial;
   var $ffinal;
   var $liquidado;
   var $tiponom;
   var $empresa;
   var $empresa_1;
   var $empleados;
   var $empleados_1;
   var $pagar;
   var $diaslaborados;
   var $cont_previa;
   var $pagada;
   var $provisionada;
   var $prenominas_ante;
   var $prenominas_ante_1;
   var $fecha_pci;
   var $fecha_pcf;
   var $usuario;
   var $email_enviado;
   var $observacion;
   var $tipo_linea_subcentro;
   var $subcentro;
   var $subcentro_1;
   var $nm_data;
   var $nmgp_opcao;
   var $nmgp_opc_ant;
   var $sc_evento;
   var $sc_insert_on;
   var $nmgp_clone;
   var $nmgp_return_img = array();
   var $nmgp_dados_form = array();
   var $nmgp_dados_select = array();
   var $nm_location;
   var $nm_flag_iframe;
   var $nm_flag_saida_novo;
   var $nmgp_botoes = array();
   var $nmgp_url_saida;
   var $nmgp_form_show;
   var $nmgp_form_empty;
   var $nmgp_cmp_readonly = array();
   var $nmgp_cmp_hidden = array();
   var $form_paginacao = 'parcial';
   var $lig_edit_lookup      = false;
   var $lig_edit_lookup_call = false;
   var $lig_edit_lookup_cb   = '';
   var $lig_edit_lookup_row  = '';
   var $is_calendar_app = false;
   var $Embutida_call  = false;
   var $Embutida_ronly = false;
   var $Embutida_proc  = false;
   var $Embutida_form  = false;
   var $Grid_editavel  = false;
   var $url_webhelp = '';
   var $nm_todas_criticas;
   var $Campos_Mens_erro;
   var $nm_new_label = array();
   var $record_insert_ok = false;
   var $record_delete_ok = false;
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['empleados']))
          {
              $this->empleados = $this->NM_ajax_info['param']['empleados'];
          }
          if (isset($this->NM_ajax_info['param']['empresa']))
          {
              $this->empresa = $this->NM_ajax_info['param']['empresa'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_pcf']))
          {
              $this->fecha_pcf = $this->NM_ajax_info['param']['fecha_pcf'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_pci']))
          {
              $this->fecha_pci = $this->NM_ajax_info['param']['fecha_pci'];
          }
          if (isset($this->NM_ajax_info['param']['femision']))
          {
              $this->femision = $this->NM_ajax_info['param']['femision'];
          }
          if (isset($this->NM_ajax_info['param']['ffinal']))
          {
              $this->ffinal = $this->NM_ajax_info['param']['ffinal'];
          }
          if (isset($this->NM_ajax_info['param']['finicial']))
          {
              $this->finicial = $this->NM_ajax_info['param']['finicial'];
          }
          if (isset($this->NM_ajax_info['param']['id_pago']))
          {
              $this->id_pago = $this->NM_ajax_info['param']['id_pago'];
          }
          if (isset($this->NM_ajax_info['param']['nm_form_submit']))
          {
              $this->nm_form_submit = $this->NM_ajax_info['param']['nm_form_submit'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_ancora']))
          {
              $this->nmgp_ancora = $this->NM_ajax_info['param']['nmgp_ancora'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_arg_dyn_search']))
          {
              $this->nmgp_arg_dyn_search = $this->NM_ajax_info['param']['nmgp_arg_dyn_search'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_num_form']))
          {
              $this->nmgp_num_form = $this->NM_ajax_info['param']['nmgp_num_form'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_opcao']))
          {
              $this->nmgp_opcao = $this->NM_ajax_info['param']['nmgp_opcao'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_ordem']))
          {
              $this->nmgp_ordem = $this->NM_ajax_info['param']['nmgp_ordem'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_parms']))
          {
              $this->nmgp_parms = $this->NM_ajax_info['param']['nmgp_parms'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_fields']))
          {
              $this->nmgp_refresh_fields = $this->NM_ajax_info['param']['nmgp_refresh_fields'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['observacion']))
          {
              $this->observacion = $this->NM_ajax_info['param']['observacion'];
          }
          if (isset($this->NM_ajax_info['param']['pagar']))
          {
              $this->pagar = $this->NM_ajax_info['param']['pagar'];
          }
          if (isset($this->NM_ajax_info['param']['prenominas_ante']))
          {
              $this->prenominas_ante = $this->NM_ajax_info['param']['prenominas_ante'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['subcentro']))
          {
              $this->subcentro = $this->NM_ajax_info['param']['subcentro'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_linea_subcentro']))
          {
              $this->tipo_linea_subcentro = $this->NM_ajax_info['param']['tipo_linea_subcentro'];
          }
          if (isset($this->NM_ajax_info['param']['tiponom']))
          {
              $this->tiponom = $this->NM_ajax_info['param']['tiponom'];
          }
          if (isset($this->nmgp_refresh_fields))
          {
              $this->nmgp_refresh_fields = explode('_#fld#_', $this->nmgp_refresh_fields);
              $this->nmgp_opcao          = 'recarga';
          }
          if (!isset($this->nmgp_refresh_row))
          {
              $this->nmgp_refresh_row = '';
          }
      }

      $this->sc_conv_var = array();
      if (!empty($_FILES))
      {
          foreach ($_FILES as $nmgp_campo => $nmgp_valores)
          {
               if (isset($this->sc_conv_var[$nmgp_campo]))
               {
                   $nmgp_campo = $this->sc_conv_var[$nmgp_campo];
               }
               elseif (isset($this->sc_conv_var[strtolower($nmgp_campo)]))
               {
                   $nmgp_campo = $this->sc_conv_var[strtolower($nmgp_campo)];
               }
               $tmp_scfile_name     = $nmgp_campo . "_scfile_name";
               $tmp_scfile_type     = $nmgp_campo . "_scfile_type";
               $this->$nmgp_campo = is_array($nmgp_valores['tmp_name']) ? $nmgp_valores['tmp_name'][0] : $nmgp_valores['tmp_name'];
               $this->$tmp_scfile_type   = is_array($nmgp_valores['type'])     ? $nmgp_valores['type'][0]     : $nmgp_valores['type'];
               $this->$tmp_scfile_name   = is_array($nmgp_valores['name'])     ? $nmgp_valores['name'][0]     : $nmgp_valores['name'];
          }
      }
      $Sc_lig_md5 = false;
      if (!empty($_POST))
      {
          foreach ($_POST as $nmgp_var => $nmgp_val)
          {
               if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
               {
                   $nmgp_var = substr($nmgp_var, 11);
                   $nmgp_val = $_SESSION[$nmgp_val];
               }
              if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
              {
                  $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                  if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
                  {
                      $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                      $Sc_lig_md5 = true;
                  }
                  else
                  {
                      $_SESSION['sc_session']['SC_parm_violation'] = true;
                  }
              }
               if (isset($this->sc_conv_var[$nmgp_var]))
               {
                   $nmgp_var = $this->sc_conv_var[$nmgp_var];
               }
               elseif (isset($this->sc_conv_var[strtolower($nmgp_var)]))
               {
                   $nmgp_var = $this->sc_conv_var[strtolower($nmgp_var)];
               }
               $nmgp_val = NM_decode_input($nmgp_val);
               $this->$nmgp_var = $nmgp_val;
          }
      }
      if (!empty($_GET))
      {
          foreach ($_GET as $nmgp_var => $nmgp_val)
          {
               if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
               {
                   $nmgp_var = substr($nmgp_var, 11);
                   $nmgp_val = $_SESSION[$nmgp_val];
               }
              if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
              {
                  $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                  if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
                  {
                      $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                      $Sc_lig_md5 = true;
                  }
                  else
                  {
                       $_SESSION['sc_session']['SC_parm_violation'] = true;
                  }
              }
               if (isset($this->sc_conv_var[$nmgp_var]))
               {
                   $nmgp_var = $this->sc_conv_var[$nmgp_var];
               }
               elseif (isset($this->sc_conv_var[strtolower($nmgp_var)]))
               {
                   $nmgp_var = $this->sc_conv_var[strtolower($nmgp_var)];
               }
               $nmgp_val = NM_decode_input($nmgp_val);
               $this->$nmgp_var = $nmgp_val;
          }
      }
      if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
      {
          $_SESSION['sc_session']['SC_parm_violation'] = true;
      }
      if (isset($nmgp_parms) && $nmgp_parms == "SC_null")
      {
          $nmgp_parms = "";
      }
      if (isset($this->buscar_ln) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['buscar_ln'] = $this->buscar_ln;
      }
      if (isset($_POST["buscar_ln"]) && isset($this->buscar_ln)) 
      {
          $_SESSION['buscar_ln'] = $this->buscar_ln;
      }
      if (isset($_GET["buscar_ln"]) && isset($this->buscar_ln)) 
      {
          $_SESSION['buscar_ln'] = $this->buscar_ln;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['embutida_parms']);
      } 
      if (isset($this->nmgp_parms) && !empty($this->nmgp_parms)) 
      { 
          if (isset($_SESSION['nm_aba_bg_color'])) 
          { 
              unset($_SESSION['nm_aba_bg_color']);
          }   
          $nmgp_parms = NM_decode_input($nmgp_parms);
          $nmgp_parms = str_replace("@aspass@", "'", $this->nmgp_parms);
          $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
          $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
          $todo  = explode("?@?", $todox);
          $ix = 0;
          while (!empty($todo[$ix]))
          {
             $cadapar = explode("?#?", $todo[$ix]);
             if (1 < sizeof($cadapar))
             {
                if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                {
                    $cadapar[0] = substr($cadapar[0], 11);
                    $cadapar[1] = $_SESSION[$cadapar[1]];
                }
                 if (isset($this->sc_conv_var[$cadapar[0]]))
                 {
                     $cadapar[0] = $this->sc_conv_var[$cadapar[0]];
                 }
                 elseif (isset($this->sc_conv_var[strtolower($cadapar[0])]))
                 {
                     $cadapar[0] = $this->sc_conv_var[strtolower($cadapar[0])];
                 }
                 nm_limpa_str_form_rh_pagos_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->buscar_ln)) 
          {
              $_SESSION['buscar_ln'] = $this->buscar_ln;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->buscar_ln)) 
          {
              $_SESSION['buscar_ln'] = $this->buscar_ln;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['parms']);
              $todo  = explode("?@?", $todox);
              $ix = 0;
              while (!empty($todo[$ix]))
              {
                 $cadapar = explode("?#?", $todo[$ix]);
                 if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                 {
                     $cadapar[0] = substr($cadapar[0], 11);
                     $cadapar[1] = $_SESSION[$cadapar[1]];
                 }
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 $ix++;
              }
          }
      } 

      if (isset($this->nm_run_menu) && $this->nm_run_menu == 1)
      { 
          $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_rh_pagos_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_rh_pagos_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_rh_pagos_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_rh_pagos_mob'];
          }
          elseif (isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']]))
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']] as $init => $resto)
              {
                  if ($this->Ini->sc_page == $init)
                  {
                      $this->sc_init_menu = $init;
                      break;
                  }
              }
          }
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_pagos_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_pagos_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_rh_pagos_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_pagos_mob']['label'] = "PRE NOMINA";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_rh_pagos_mob")
                  {
                      $achou = true;
                  }
                  elseif ($achou)
                  {
                      unset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu][$apl]);
                      $this->Change_Menu = true;
                  }
              }
          }
      }
      if (!function_exists("nmButtonOutput"))
      {
          include_once($this->Ini->path_lib_php . "nm_gp_config_btn.php");
      }
      include("../_lib/css/" . $this->Ini->str_schema_all . "_form.php");
      $this->Ini->Str_btn_form = (isset($_SESSION['scriptcase']['str_button_all'])) ? $_SESSION['scriptcase']['str_button_all'] : "scriptcase9_SweetBlue";
      $_SESSION['scriptcase']['str_button_all'] = $this->Ini->Str_btn_form;
      include($this->Ini->path_btn . $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form . $_SESSION['scriptcase']['reg_conf']['css_dir'] . '.php');
      $_SESSION['scriptcase']['css_form_help'] = '../_lib/css/' . $this->Ini->str_schema_all . "_form.css";
      $_SESSION['scriptcase']['css_form_help_dir'] = '../_lib/css/' . $this->Ini->str_schema_all . "_form" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
      $this->Db = $this->Ini->Db; 
      $this->Ini->str_google_fonts = isset($str_google_fonts)?$str_google_fonts:'';
      $this->Ini->Img_sep_form    = "/" . trim($str_toolbar_separator);
      $this->Ini->Color_bg_ajax   = "" == trim($str_ajax_bg)         ? "#000" : $str_ajax_bg;
      $this->Ini->Border_c_ajax   = "" == trim($str_ajax_border_c)   ? ""     : $str_ajax_border_c;
      $this->Ini->Border_s_ajax   = "" == trim($str_ajax_border_s)   ? ""     : $str_ajax_border_s;
      $this->Ini->Border_w_ajax   = "" == trim($str_ajax_border_w)   ? ""     : $str_ajax_border_w;
      $this->Ini->Block_img_exp   = "" == trim($str_block_exp)       ? ""     : $str_block_exp;
      $this->Ini->Block_img_col   = "" == trim($str_block_col)       ? ""     : $str_block_col;
      $this->Ini->Msg_ico_title   = "" == trim($str_msg_ico_title)   ? ""     : $str_msg_ico_title;
      $this->Ini->Msg_ico_body    = "" == trim($str_msg_ico_body)    ? ""     : $str_msg_ico_body;
      $this->Ini->Err_ico_title   = "" == trim($str_err_ico_title)   ? ""     : $str_err_ico_title;
      $this->Ini->Err_ico_body    = "" == trim($str_err_ico_body)    ? ""     : $str_err_ico_body;
      $this->Ini->Cal_ico_back    = "" == trim($str_cal_ico_back)    ? ""     : $str_cal_ico_back;
      $this->Ini->Cal_ico_for     = "" == trim($str_cal_ico_for)     ? ""     : $str_cal_ico_for;
      $this->Ini->Cal_ico_close   = "" == trim($str_cal_ico_close)   ? ""     : $str_cal_ico_close;
      $this->Ini->Tab_space       = "" == trim($str_tab_space)       ? ""     : $str_tab_space;
      $this->Ini->Bubble_tail     = "" == trim($str_bubble_tail)     ? ""     : $str_bubble_tail;
      $this->Ini->Label_sort_pos  = "" == trim($str_label_sort_pos)  ? ""     : $str_label_sort_pos;
      $this->Ini->Label_sort      = "" == trim($str_label_sort)      ? ""     : $str_label_sort;
      $this->Ini->Label_sort_asc  = "" == trim($str_label_sort_asc)  ? ""     : $str_label_sort_asc;
      $this->Ini->Label_sort_desc = "" == trim($str_label_sort_desc) ? ""     : $str_label_sort_desc;
      $this->Ini->Img_status_ok       = "" == trim($str_img_status_ok)   ? ""     : $str_img_status_ok;
      $this->Ini->Img_status_err      = "" == trim($str_img_status_err)  ? ""     : $str_img_status_err;
      $this->Ini->Css_status          = "scFormInputError";
      $this->Ini->Css_status_pwd_box  = "scFormInputErrorPwdBox";
      $this->Ini->Css_status_pwd_text = "scFormInputErrorPwdText";
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);
      $this->Ini->form_table_width     = isset($str_form_table_width) && '' != trim($str_form_table_width) ? $str_form_table_width : '';

        $this->classes_100perc_fields['table'] = '';
        $this->classes_100perc_fields['input'] = '';
        $this->classes_100perc_fields['span_input'] = '';
        $this->classes_100perc_fields['span_select'] = '';
        $this->classes_100perc_fields['style_category'] = '';
        $this->classes_100perc_fields['keep_field_size'] = true;



      $_SESSION['scriptcase']['error_icon']['form_rh_pagos_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_rh_pagos_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "on";
      $this->nmgp_botoes['goto'] = "on";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_pagos_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_rh_pagos_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_rh_pagos_mob'];

              $this->nmgp_botoes['update']     = $tmpDashboardButtons['form_update']    ? 'on' : 'off';
              $this->nmgp_botoes['new']        = $tmpDashboardButtons['form_insert']    ? 'on' : 'off';
              $this->nmgp_botoes['insert']     = $tmpDashboardButtons['form_insert']    ? 'on' : 'off';
              $this->nmgp_botoes['delete']     = $tmpDashboardButtons['form_delete']    ? 'on' : 'off';
              $this->nmgp_botoes['copy']       = $tmpDashboardButtons['form_copy']      ? 'on' : 'off';
              $this->nmgp_botoes['first']      = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['back']       = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['last']       = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['forward']    = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['navpage']    = $tmpDashboardButtons['form_navpage']   ? 'on' : 'off';
              $this->nmgp_botoes['goto']       = $tmpDashboardButtons['form_goto']      ? 'on' : 'off';
              $this->nmgp_botoes['qtline']     = $tmpDashboardButtons['form_lineqty']   ? 'on' : 'off';
              $this->nmgp_botoes['summary']    = $tmpDashboardButtons['form_summary']   ? 'on' : 'off';
              $this->nmgp_botoes['qsearch']    = $tmpDashboardButtons['form_qsearch']   ? 'on' : 'off';
              $this->nmgp_botoes['dynsearch']  = $tmpDashboardButtons['form_dynsearch'] ? 'on' : 'off';
              $this->nmgp_botoes['reload']     = $tmpDashboardButtons['form_reload']    ? 'on' : 'off';
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form'];
          if (!isset($this->liquidado)){$this->liquidado = $this->nmgp_dados_form['liquidado'];} 
          if (!isset($this->diaslaborados)){$this->diaslaborados = $this->nmgp_dados_form['diaslaborados'];} 
          if (!isset($this->cont_previa)){$this->cont_previa = $this->nmgp_dados_form['cont_previa'];} 
          if (!isset($this->pagada)){$this->pagada = $this->nmgp_dados_form['pagada'];} 
          if (!isset($this->provisionada)){$this->provisionada = $this->nmgp_dados_form['provisionada'];} 
          if (!isset($this->usuario)){$this->usuario = $this->nmgp_dados_form['usuario'];} 
          if (!isset($this->email_enviado)){$this->email_enviado = $this->nmgp_dados_form['email_enviado'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_rh_pagos_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
      {
          $this->aba_iframe = true;
      }
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_limpa.php", "F", "nm_limpa_valor") ; 
      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      $_SESSION['scriptcase']['sc_tab_meses']['int'] = array(
                                      $this->Ini->Nm_lang['lang_mnth_janu'],
                                      $this->Ini->Nm_lang['lang_mnth_febr'],
                                      $this->Ini->Nm_lang['lang_mnth_marc'],
                                      $this->Ini->Nm_lang['lang_mnth_apri'],
                                      $this->Ini->Nm_lang['lang_mnth_mayy'],
                                      $this->Ini->Nm_lang['lang_mnth_june'],
                                      $this->Ini->Nm_lang['lang_mnth_july'],
                                      $this->Ini->Nm_lang['lang_mnth_augu'],
                                      $this->Ini->Nm_lang['lang_mnth_sept'],
                                      $this->Ini->Nm_lang['lang_mnth_octo'],
                                      $this->Ini->Nm_lang['lang_mnth_nove'],
                                      $this->Ini->Nm_lang['lang_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_meses']['abr'] = array(
                                      $this->Ini->Nm_lang['lang_shrt_mnth_janu'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_febr'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_marc'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_apri'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_mayy'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_june'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_july'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_augu'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_sept'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_octo'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_nove'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_dias']['int'] = array(
                                      $this->Ini->Nm_lang['lang_days_sund'],
                                      $this->Ini->Nm_lang['lang_days_mond'],
                                      $this->Ini->Nm_lang['lang_days_tued'],
                                      $this->Ini->Nm_lang['lang_days_wend'],
                                      $this->Ini->Nm_lang['lang_days_thud'],
                                      $this->Ini->Nm_lang['lang_days_frid'],
                                      $this->Ini->Nm_lang['lang_days_satd']);
      $_SESSION['scriptcase']['sc_tab_dias']['abr'] = array(
                                      $this->Ini->Nm_lang['lang_shrt_days_sund'],
                                      $this->Ini->Nm_lang['lang_shrt_days_mond'],
                                      $this->Ini->Nm_lang['lang_shrt_days_tued'],
                                      $this->Ini->Nm_lang['lang_shrt_days_wend'],
                                      $this->Ini->Nm_lang['lang_shrt_days_thud'],
                                      $this->Ini->Nm_lang['lang_shrt_days_frid'],
                                      $this->Ini->Nm_lang['lang_shrt_days_satd']);
      nm_gc($this->Ini->path_libs);
      $this->Ini->Gd_missing  = true;
      if(function_exists("getProdVersion"))
      {
         $_SESSION['scriptcase']['sc_prod_Version'] = str_replace(".", "", getProdVersion($this->Ini->path_libs));
         if(function_exists("gd_info"))
         {
            $this->Ini->Gd_missing = false;
         }
      }
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_trata_img.php", "C", "nm_trata_img") ; 
      if (isset($_GET['nm_cal_display']))
      {
          if ($this->Embutida_proc)
          { 
              include_once($this->Ini->path_embutida . 'form_rh_pagos/form_rh_pagos_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_rh_pagos_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_rh_pagos_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_rh_pagos_mob_help.txt');
          if ($arr_link_webhelp)
          {
              foreach ($arr_link_webhelp as $str_link_webhelp)
              {
                  $str_link_webhelp = trim($str_link_webhelp);
                  if ('form:' == substr($str_link_webhelp, 0, 5))
                  {
                      $arr_link_parts = explode(':', $str_link_webhelp);
                      if ('' != $arr_link_parts[1] && is_file($this->Ini->root . $this->Ini->path_help . $arr_link_parts[1]))
                      {
                          $this->url_webhelp = $this->Ini->path_help . $arr_link_parts[1];
                      }
                  }
              }
          }
      }

      if (is_dir($this->Ini->path_aplicacao . 'img'))
      {
          $Res_dir_img = @opendir($this->Ini->path_aplicacao . 'img');
          if ($Res_dir_img)
          {
              while (FALSE !== ($Str_arquivo = @readdir($Res_dir_img))) 
              {
                 if (@is_file($this->Ini->path_aplicacao . 'img/' . $Str_arquivo) && '.' != $Str_arquivo && '..' != $this->Ini->path_aplicacao . 'img/' . $Str_arquivo)
                 {
                     @unlink($this->Ini->path_aplicacao . 'img/' . $Str_arquivo);
                 }
              }
          }
          @closedir($Res_dir_img);
          rmdir($this->Ini->path_aplicacao . 'img');
      }

      if ($this->Embutida_proc)
      { 
          require_once($this->Ini->path_embutida . 'form_rh_pagos/form_rh_pagos_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_rh_pagos_mob_erro.class.php"); 
      }
      $this->Erro      = new form_rh_pagos_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao']))
         { 
             if ($this->id_pago != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_pagos_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id_pago)) { $this->nm_limpa_alfa($this->id_pago); }
      if (isset($this->tiponom)) { $this->nm_limpa_alfa($this->tiponom); }
      if (isset($this->empresa)) { $this->nm_limpa_alfa($this->empresa); }
      if (isset($this->empleados)) { $this->nm_limpa_alfa($this->empleados); }
      if (isset($this->pagar)) { $this->nm_limpa_alfa($this->pagar); }
      if (isset($this->prenominas_ante)) { $this->nm_limpa_alfa($this->prenominas_ante); }
      if (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
      if (isset($this->tipo_linea_subcentro)) { $this->nm_limpa_alfa($this->tipo_linea_subcentro); }
      if (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- femision
      $this->field_config['femision']                 = array();
      $this->field_config['femision']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['femision']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['femision']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'femision');
      //-- finicial
      $this->field_config['finicial']                 = array();
      $this->field_config['finicial']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['finicial']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['finicial']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'finicial');
      //-- ffinal
      $this->field_config['ffinal']                 = array();
      $this->field_config['ffinal']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['ffinal']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['ffinal']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'ffinal');
      //-- fecha_pci
      $this->field_config['fecha_pci']                 = array();
      $this->field_config['fecha_pci']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_pci']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_pci']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_pci');
      //-- fecha_pcf
      $this->field_config['fecha_pcf']                 = array();
      $this->field_config['fecha_pcf']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_pcf']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_pcf']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_pcf');
      //-- id_pago
      $this->field_config['id_pago']               = array();
      $this->field_config['id_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_pago']['symbol_dec'] = '';
      $this->field_config['id_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- diaslaborados
      $this->field_config['diaslaborados']               = array();
      $this->field_config['diaslaborados']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['diaslaborados']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['diaslaborados']['symbol_dec'] = '';
      $this->field_config['diaslaborados']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['diaslaborados']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cont_previa
      $this->field_config['cont_previa']               = array();
      $this->field_config['cont_previa']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cont_previa']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cont_previa']['symbol_dec'] = '';
      $this->field_config['cont_previa']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cont_previa']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pagada
      $this->field_config['pagada']               = array();
      $this->field_config['pagada']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pagada']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pagada']['symbol_dec'] = '';
      $this->field_config['pagada']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pagada']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- provisionada
      $this->field_config['provisionada']               = array();
      $this->field_config['provisionada']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['provisionada']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['provisionada']['symbol_dec'] = '';
      $this->field_config['provisionada']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['provisionada']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- email_enviado
      $this->field_config['email_enviado']               = array();
      $this->field_config['email_enviado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['email_enviado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['email_enviado']['symbol_dec'] = '';
      $this->field_config['email_enviado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['email_enviado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Gera_log_access'] = false;
      }

      if ('' != $_SESSION['scriptcase']['change_regional_old'])
      {
          $_SESSION['scriptcase']['str_conf_reg'] = $_SESSION['scriptcase']['change_regional_old'];
          $this->Ini->regionalDefault($_SESSION['scriptcase']['str_conf_reg']);
          $this->loadFieldConfig();
          $this->nm_tira_formatacao();

          $_SESSION['scriptcase']['str_conf_reg'] = $_SESSION['scriptcase']['change_regional_new'];
          $this->Ini->regionalDefault($_SESSION['scriptcase']['str_conf_reg']);
          $this->loadFieldConfig();
          $guarda_formatado = $this->formatado;
          $this->nm_formatar_campos();
          $this->formatado = $guarda_formatado;

          $_SESSION['scriptcase']['change_regional_old'] = '';
          $_SESSION['scriptcase']['change_regional_new'] = '';
      }

      if ($nm_form_submit == 1 && ($this->nmgp_opcao == 'inicio' || $this->nmgp_opcao == 'igual'))
      {
          $this->nm_tira_formatacao();
      }
      if (!$this->NM_ajax_flag || 'alterar' != $this->nmgp_opcao || 'submit_form' != $this->NM_ajax_opcao)
      {
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_femision' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'femision');
          }
          if ('validate_tipo_linea_subcentro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_linea_subcentro');
          }
          if ('validate_empresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empresa');
          }
          if ('validate_subcentro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subcentro');
          }
          if ('validate_empleados' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empleados');
          }
          if ('validate_finicial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'finicial');
          }
          if ('validate_ffinal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ffinal');
          }
          if ('validate_fecha_pci' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_pci');
          }
          if ('validate_fecha_pcf' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_pcf');
          }
          if ('validate_tiponom' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiponom');
          }
          if ('validate_pagar' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pagar');
          }
          if ('validate_prenominas_ante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prenominas_ante');
          }
          if ('validate_observacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion');
          }
          if ('validate_id_pago' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_pago');
          }
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_empresa_onchange' == $this->NM_ajax_opcao)
          {
              $this->empresa_onChange();
          }
          if ('event_pagar_onclick' == $this->NM_ajax_opcao)
          {
              $this->pagar_onClick();
          }
          if ('event_subcentro_onchange' == $this->NM_ajax_opcao)
          {
              $this->subcentro_onChange();
          }
          if ('event_tipo_linea_subcentro_onclick' == $this->NM_ajax_opcao)
          {
              $this->tipo_linea_subcentro_onClick();
          }
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_rh_pagos_mob_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          $this->nm_gera_html();
          $this->NM_close_db(); 
          $this->nmgp_opcao = ""; 
          exit; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_rh_pagos_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros, 4);
              $this->Campos_Mens_erro = ""; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $campos_erro); 
              $this->nmgp_opc_ant = $this->nmgp_opcao ; 
              if ($this->nmgp_opcao == "incluir" && $nm_apl_dependente == 1) 
              { 
                  $this->nm_flag_saida_novo = "S";; 
              }
              if ($this->nmgp_opcao == "incluir") 
              { 
                  $GLOBALS["erro_incl"] = 1; 
              }
              $this->nmgp_opcao = "nada" ; 
          }
      }
      elseif (isset($nm_form_submit) && 1 == $nm_form_submit && $this->nmgp_opcao != "menu_link" && $this->nmgp_opcao != "recarga_mobile")
      {
      }
//
      if ($this->nmgp_opcao != "nada")
      {
          $this->nm_acessa_banco();
      }
      else
      {
           if ($this->nmgp_opc_ant == "incluir") 
           { 
               $this->nm_proc_onload(false);
           }
           else
           { 
              $this->nm_guardar_campos();
           }
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
      $this->nm_formatar_campos();
      if ($this->NM_ajax_flag)
      {
          $this->NM_ajax_info['result'] = 'OK';
          if ('alterar' == $this->NM_ajax_info['param']['nmgp_opcao'])
          {
              $this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmu']);
          }
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
      $this->nm_gera_html();
      $this->NM_close_db(); 
      $this->nmgp_opcao = ""; 
      if ($this->Change_Menu)
      {
          $apl_menu  = $_SESSION['scriptcase']['menu_atual'];
          $Arr_rastro = array();
          if (isset($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) && count($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) > 1)
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu] as $menu => $apls)
              {
                 $Arr_rastro[] = "'<a href=\"" . $apls['link'] . "?script_case_init=" . $this->sc_init_menu . "\" target=\"#NMIframe#\">" . $apls['label'] . "</a>'";
              }
              $ult_apl = count($Arr_rastro) - 1;
              unset($Arr_rastro[$ult_apl]);
              $rastro = implode(",", $Arr_rastro);
?>
  <script type="text/javascript">
     link_atual = new Array (<?php echo $rastro ?>);
     parent.writeFastMenu(link_atual);
  </script>
<?php
          }
          else
          {
?>
  <script type="text/javascript">
     parent.clearFastMenu();
  </script>
<?php
          }
      }
   }
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_rh_pagos_mob.zip";
          $Arq_htm = $this->Ini->path_imag_temp . "/" . $Zip_name;
          $Arq_zip = $this->Ini->root . $Arq_htm;
          $Zip_f     = (FALSE !== strpos($Arq_zip, ' ')) ? " \"" . $Arq_zip . "\"" :  $Arq_zip;
          $Arq_input = (FALSE !== strpos($Arq_base, ' ')) ? " \"" . $Arq_base . "\"" :  $Arq_base;
           if (is_file($Arq_zip)) {
               unlink($Arq_zip);
           }
           $str_zip = "";
           if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
           {
               chdir($this->Ini->path_third . "/zip/windows");
               $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $Html_password . " " . $Zip_f . " " . $Arq_input;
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
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
           {
               chdir($this->Ini->path_third . "/zip/mac/bin");
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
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
           foreach ($this->Ini->Img_export_zip as $cada_img_zip)
           {
               $str_zip      = "";
              $cada_img_zip = '"' . $cada_img_zip . '"';
               if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
               {
                   $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $Html_password . " " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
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
           }
           if (is_file($Arq_zip)) {
               unlink($Arq_base);
           } 
          $path_doc_md5 = md5($Arq_htm);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("PRE NOMINA") ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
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
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" /> 
  <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
</HEAD>
<BODY class="scExportPage">
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: top">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">PRINT</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
   <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

   <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

   <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo  $this->form_encode_input($Arq_htm) ?>" target="_self" style="display: none"> 
</form>
<form name="Fdown" method="get" action="form_rh_pagos_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_rh_pagos_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_rh_pagos_mob.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nmgp_opcao" value="<?php echo $this->nmgp_opcao ?>"> 
</form> 
         </BODY>
         </HTML>
<?php
          exit;
  }
//
//--------------------------------------------------------------------------------------
   function NM_has_trans()
   {
       return !in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access);
   }
//
//--------------------------------------------------------------------------------------
   function NM_commit_db()
   {
       if ($this->Ini->sc_tem_trans_banco && !$this->Embutida_proc)
       { 
           $this->Db->CommitTrans(); 
           $this->Ini->sc_tem_trans_banco = false;
       } 
       if ($this->SC_log_atv)
       {
           $this->NM_gera_log_output();
       }
   }
//
//--------------------------------------------------------------------------------------
   function NM_rollback_db()
   {
       if ($this->Ini->sc_tem_trans_banco && !$this->Embutida_proc)
       { 
           $this->Db->RollbackTrans(); 
           $this->Ini->sc_tem_trans_banco = false;
       } 
   }
//
//--------------------------------------------------------------------------------------
   function NM_gera_log_insert($orig="Scriptcase", $evento="", $texto="")
   {
       $delim  = "'";
       $delim1 = "'";
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_access))
       { 
           $delim  = "#";
           $delim1 = "#";
       } 
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date1'];
       }
       $dt  = $delim . date('Y-m-d H:i:s') . $delim1;
       $usr = isset($_SESSION['usr_login']) ? $_SESSION['usr_login'] : "";
       if (strtolower($_SESSION['scriptcase']['glo_tpbanco']) == 'pdo_sqlsrv' || strtolower($_SESSION['scriptcase']['glo_tpbanco']) == 'pdo_dblib')
       { 
           $dt  = $delim . date('Ymd H:i:s') . $delim1;
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_access))
       { 
           $dt  = $delim . date('Y-m-d H:i:s') . $delim1;
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_informix))
       { 
           $dt  = "EXTEND(" . $dt . ", YEAR TO FRACTION)";
       } 
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_access))
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_rh_pagos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_rh_pagos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_rh_pagos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_rh_pagos_mob_pack_ajax_response();
               exit; 
           }
       }
   }
//
//--------------------------------------------------------------------------------------
   function NM_close_db()
   {
       if ($this->Db && !$this->Embutida_proc)
       { 
           $this->Db->Close(); 
       } 
   }
//
//--------------------------------------------------------------------------------------
   function Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros, $mode = 3) 
   {
       switch ($mode)
       {
           case 1:
               $campos_erro = array();
               if (!empty($Campos_Crit))
               {
                   $campos_erro[] = $Campos_Crit;
               }
               if (!empty($Campos_Falta))
               {
                   $campos_erro[] = $this->Formata_Campos_Falta($Campos_Falta);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_erro[] = $this->Campos_Mens_erro;
               }
               return implode('<br />', $campos_erro);
               break;

           case 2:
               $campos_erro = array();
               if (!empty($Campos_Crit))
               {
                   $campos_erro[] = $Campos_Crit;
               }
               if (!empty($Campos_Falta))
               {
                   $campos_erro[] = $this->Formata_Campos_Falta($Campos_Falta, true);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_erro[] = $this->Campos_Mens_erro;
               }
               return implode('<br />', $campos_erro);
               break;

           case 3:
               $campos_erro = array();
               if (!empty($Campos_Erros))
               {
                   $campos_erro[] = $this->Formata_Campos_Erros($Campos_Erros);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_mens_erro = str_replace(array('<br />', '<br>', '<BR />'), array('<BR>', '<BR>', '<BR>'), $this->Campos_Mens_erro);
                   $campos_mens_erro = explode('<BR>', $campos_mens_erro);
                   foreach ($campos_mens_erro as $msg_erro)
                   {
                       if ('' != $msg_erro && !in_array($msg_erro, $campos_erro))
                       {
                           $campos_erro[] = $msg_erro;
                       }
                   }
               }
               return implode('<br />', $campos_erro);
               break;

           case 4:
               $campos_erro = array();
               if (!empty($Campos_Erros))
               {
                   $campos_erro[] = $this->Formata_Campos_Erros_SweetAlert($Campos_Erros);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_mens_erro = str_replace(array('<br />', '<br>', '<BR />'), array('<BR>', '<BR>', '<BR>'), $this->Campos_Mens_erro);
                   $campos_mens_erro = explode('<BR>', $campos_mens_erro);
                   foreach ($campos_mens_erro as $msg_erro)
                   {
                       if ('' != $msg_erro && !in_array($msg_erro, $campos_erro))
                       {
                           $campos_erro[] = $msg_erro;
                       }
                   }
               }
               return implode('<br />', $campos_erro);
               break;
       }
   }

   function Formata_Campos_Falta($Campos_Falta, $table = false) 
   {
       $Campos_Falta = array_unique($Campos_Falta);

       if (!$table)
       {
           return $this->Ini->Nm_lang['lang_errm_reqd'] . ' ' . implode('; ', $Campos_Falta);
       }

       $aCols  = array();
       $iTotal = sizeof($Campos_Falta);
       $iCols  = 6 > $iTotal ? 1 : (11 > $iTotal ? 2 : (16 > $iTotal ? 3 : 4));
       $iItems = ceil($iTotal / $iCols);
       $iNowC  = 0;
       $iNowI  = 0;

       foreach ($Campos_Falta as $campo)
       {
           $aCols[$iNowC][] = $campo;
           if ($iItems == ++$iNowI)
           {
               $iNowC++;
               $iNowI = 0;
           }
       }

       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';
       $sError .= '<tr>';
       $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Ini->Nm_lang['lang_errm_reqd'] . '</td>';
       foreach ($aCols as $aCol)
       {
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', $aCol) . '</td>';
       }
       $sError .= '</tr>';
       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Crit($Campos_Crit, $table = false) 
   {
       $Campos_Crit = array_unique($Campos_Crit);

       if (!$table)
       {
           return $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . implode('; ', $Campos_Crit);
       }

       $aCols  = array();
       $iTotal = sizeof($Campos_Crit);
       $iCols  = 6 > $iTotal ? 1 : (11 > $iTotal ? 2 : (16 > $iTotal ? 3 : 4));
       $iItems = ceil($iTotal / $iCols);
       $iNowC  = 0;
       $iNowI  = 0;

       foreach ($Campos_Crit as $campo)
       {
           $aCols[$iNowC][] = $campo;
           if ($iItems == ++$iNowI)
           {
               $iNowC++;
               $iNowI = 0;
           }
       }

       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';
       $sError .= '<tr>';
       $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Ini->Nm_lang['lang_errm_flds'] . '</td>';
       foreach ($aCols as $aCol)
       {
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', $aCol) . '</td>';
       }
       $sError .= '</tr>';
       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Erros($Campos_Erros) 
   {
       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';

       foreach ($Campos_Erros as $campo => $erros)
       {
           $sError .= '<tr>';
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Recupera_Nome_Campo($campo) . ':</td>';
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', array_unique($erros)) . '</td>';
           $sError .= '</tr>';
       }

       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Erros_SweetAlert($Campos_Erros) 
   {
       $sError  = '';

       foreach ($Campos_Erros as $campo => $erros)
       {
           $sError .= $this->Recupera_Nome_Campo($campo) . ': ' . implode('<br />', array_unique($erros)) . '<br />';
       }

       return $sError;
   }

   function Recupera_Nome_Campo($campo) 
   {
       switch($campo)
       {
           case 'femision':
               return "Fecha de Generación";
               break;
           case 'tipo_linea_subcentro':
               return "Prenomina por:";
               break;
           case 'empresa':
               return "Linea de Negocio";
               break;
           case 'subcentro':
               return "Subcentro";
               break;
           case 'empleados':
               return "Empleados";
               break;
           case 'finicial':
               return "Periodo de:";
               break;
           case 'ffinal':
               return "Al:";
               break;
           case 'fecha_pci':
               return "Fecha inicial Prima / Cesantias";
               break;
           case 'fecha_pcf':
               return "Fecha final Prima / Cesantias";
               break;
           case 'tiponom':
               return "Forma de Pago";
               break;
           case 'pagar':
               return "Concepto a pagar";
               break;
           case 'prenominas_ante':
               return "SELECCIONAR PRENOMINA NO LIQUIDADA PARA TENER EN CUENTA EN LA OPERACION (OPCIONAL)";
               break;
           case 'observacion':
               return "Observación";
               break;
           case 'id_pago':
               return "Pre-nomina No.";
               break;
           case 'liquidado':
               return "Liquidado";
               break;
           case 'diaslaborados':
               return "Días a liquidar";
               break;
           case 'cont_previa':
               return "Cont Previa";
               break;
           case 'pagada':
               return "Pagada";
               break;
           case 'provisionada':
               return "Provisionada";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'email_enviado':
               return "Email Enviado";
               break;
       }

       return $campo;
   }

   function dateDefaultFormat()
   {
       if (isset($this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_format']))
       {
           $sDate = str_replace('yyyy', 'Y', $this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_format']);
           $sDate = str_replace('mm',   'm', $sDate);
           $sDate = str_replace('dd',   'd', $sDate);
           return substr(chunk_split($sDate, 1, $this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_sep']), 0, -1);
       }
       elseif ('en_us' == $this->Ini->str_lang)
       {
           return 'm/d/Y';
       }
       else
       {
           return 'd/m/Y';
       }
   } // dateDefaultFormat

//
//--------------------------------------------------------------------------------------
   function Valida_campos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros, $filtro = '') 
   {
     global $nm_browser, $teste_validade;
//---------------------------------------------------------
     $this->sc_force_zero = array();

     if ('' == $filtro && isset($this->nm_form_submit) && '1' == $this->nm_form_submit && $this->scCsrfGetToken() != $this->csrf_token)
     {
          $this->Campos_Mens_erro .= (empty($this->Campos_Mens_erro)) ? "" : "<br />";
          $this->Campos_Mens_erro .= "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          if ($this->NM_ajax_flag)
          {
              if (!isset($this->NM_ajax_info['errList']['geral_form_rh_pagos_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_rh_pagos_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_rh_pagos_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_rh_pagos_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'femision' == $filtro)
        $this->ValidateField_femision($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_linea_subcentro' == $filtro)
        $this->ValidateField_tipo_linea_subcentro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empresa' == $filtro)
        $this->ValidateField_empresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subcentro' == $filtro)
        $this->ValidateField_subcentro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empleados' == $filtro)
        $this->ValidateField_empleados($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'finicial' == $filtro)
        $this->ValidateField_finicial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ffinal' == $filtro)
        $this->ValidateField_ffinal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_pci' == $filtro)
        $this->ValidateField_fecha_pci($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_pcf' == $filtro)
        $this->ValidateField_fecha_pcf($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiponom' == $filtro)
        $this->ValidateField_tiponom($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pagar' == $filtro)
        $this->ValidateField_pagar($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prenominas_ante' == $filtro)
        $this->ValidateField_prenominas_ante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion' == $filtro)
        $this->ValidateField_observacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_pago' == $filtro)
        $this->ValidateField_id_pago($Campos_Crit, $Campos_Falta, $Campos_Erros);
//-- converter datas   
          $this->nm_converte_datas();
//---
      if (!empty($Campos_Crit) || !empty($Campos_Falta) || !empty($this->Campos_Mens_erro))
      {
          if (!empty($this->sc_force_zero))
          {
              foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
              {
                  eval('$this->' . $sc_force_zero_field . ' = "";');
                  unset($this->sc_force_zero[$i_force_zero]);
              }
          }
      }
   }

    function ValidateField_femision(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->femision, $this->field_config['femision']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['femision']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['femision']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['femision']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['femision']['date_sep']) ; 
          if (trim($this->femision) != "")  
          { 
              if ($teste_validade->Data($this->femision, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha de Generación; " ; 
                  if (!isset($Campos_Erros['femision']))
                  {
                      $Campos_Erros['femision'] = array();
                  }
                  $Campos_Erros['femision'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['femision']) || !is_array($this->NM_ajax_info['errList']['femision']))
                  {
                      $this->NM_ajax_info['errList']['femision'] = array();
                  }
                  $this->NM_ajax_info['errList']['femision'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['femision']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['femision'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha de Generación" ; 
              if (!isset($Campos_Erros['femision']))
              {
                  $Campos_Erros['femision'] = array();
              }
              $Campos_Erros['femision'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['femision']) || !is_array($this->NM_ajax_info['errList']['femision']))
                  {
                      $this->NM_ajax_info['errList']['femision'] = array();
                  }
                  $this->NM_ajax_info['errList']['femision'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['femision']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'femision';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_femision

    function ValidateField_tipo_linea_subcentro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_linea_subcentro == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['tipo_linea_subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['tipo_linea_subcentro'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Prenomina por:" ; 
          if (!isset($Campos_Erros['tipo_linea_subcentro']))
          {
              $Campos_Erros['tipo_linea_subcentro'] = array();
          }
          $Campos_Erros['tipo_linea_subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_linea_subcentro']) || !is_array($this->NM_ajax_info['errList']['tipo_linea_subcentro']))
                  {
                      $this->NM_ajax_info['errList']['tipo_linea_subcentro'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_linea_subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->tipo_linea_subcentro != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tipo_linea_subcentro']) && !in_array($this->tipo_linea_subcentro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tipo_linea_subcentro']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_linea_subcentro']))
              {
                  $Campos_Erros['tipo_linea_subcentro'] = array();
              }
              $Campos_Erros['tipo_linea_subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_linea_subcentro']) || !is_array($this->NM_ajax_info['errList']['tipo_linea_subcentro']))
              {
                  $this->NM_ajax_info['errList']['tipo_linea_subcentro'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_linea_subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_linea_subcentro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_linea_subcentro

    function ValidateField_empresa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->empresa) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']) && !in_array($this->empresa, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['empresa']))
                   {
                       $Campos_Erros['empresa'] = array();
                   }
                   $Campos_Erros['empresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['empresa']) || !is_array($this->NM_ajax_info['errList']['empresa']))
                   {
                       $this->NM_ajax_info['errList']['empresa'] = array();
                   }
                   $this->NM_ajax_info['errList']['empresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'empresa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_empresa

    function ValidateField_subcentro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->subcentro) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']) && !in_array($this->subcentro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['subcentro']))
                   {
                       $Campos_Erros['subcentro'] = array();
                   }
                   $Campos_Erros['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['subcentro']) || !is_array($this->NM_ajax_info['errList']['subcentro']))
                   {
                       $this->NM_ajax_info['errList']['subcentro'] = array();
                   }
                   $this->NM_ajax_info['errList']['subcentro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'subcentro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_subcentro

    function ValidateField_empleados(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->empleados == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['empleados']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['empleados'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Empleados" ; 
          if (!isset($Campos_Erros['empleados']))
          {
              $Campos_Erros['empleados'] = array();
          }
          $Campos_Erros['empleados'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['empleados']) || !is_array($this->NM_ajax_info['errList']['empleados']))
          {
              $this->NM_ajax_info['errList']['empleados'] = array();
          }
          $this->NM_ajax_info['errList']['empleados'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->empleados) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']) && !in_array($this->empleados, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['empleados']))
              {
                  $Campos_Erros['empleados'] = array();
              }
              $Campos_Erros['empleados'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['empleados']) || !is_array($this->NM_ajax_info['errList']['empleados']))
              {
                  $this->NM_ajax_info['errList']['empleados'] = array();
              }
              $this->NM_ajax_info['errList']['empleados'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'empleados';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_empleados

    function ValidateField_finicial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->finicial, $this->field_config['finicial']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['finicial']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['finicial']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['finicial']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['finicial']['date_sep']) ; 
          if (trim($this->finicial) != "")  
          { 
              if ($teste_validade->Data($this->finicial, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Periodo de:; " ; 
                  if (!isset($Campos_Erros['finicial']))
                  {
                      $Campos_Erros['finicial'] = array();
                  }
                  $Campos_Erros['finicial'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['finicial']) || !is_array($this->NM_ajax_info['errList']['finicial']))
                  {
                      $this->NM_ajax_info['errList']['finicial'] = array();
                  }
                  $this->NM_ajax_info['errList']['finicial'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['finicial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['finicial'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Periodo de:" ; 
              if (!isset($Campos_Erros['finicial']))
              {
                  $Campos_Erros['finicial'] = array();
              }
              $Campos_Erros['finicial'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['finicial']) || !is_array($this->NM_ajax_info['errList']['finicial']))
                  {
                      $this->NM_ajax_info['errList']['finicial'] = array();
                  }
                  $this->NM_ajax_info['errList']['finicial'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['finicial']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'finicial';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_finicial

    function ValidateField_ffinal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->ffinal, $this->field_config['ffinal']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['ffinal']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['ffinal']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['ffinal']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['ffinal']['date_sep']) ; 
          if (trim($this->ffinal) != "")  
          { 
              if ($teste_validade->Data($this->ffinal, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Al:; " ; 
                  if (!isset($Campos_Erros['ffinal']))
                  {
                      $Campos_Erros['ffinal'] = array();
                  }
                  $Campos_Erros['ffinal'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ffinal']) || !is_array($this->NM_ajax_info['errList']['ffinal']))
                  {
                      $this->NM_ajax_info['errList']['ffinal'] = array();
                  }
                  $this->NM_ajax_info['errList']['ffinal'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['ffinal']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['ffinal'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Al:" ; 
              if (!isset($Campos_Erros['ffinal']))
              {
                  $Campos_Erros['ffinal'] = array();
              }
              $Campos_Erros['ffinal'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ffinal']) || !is_array($this->NM_ajax_info['errList']['ffinal']))
                  {
                      $this->NM_ajax_info['errList']['ffinal'] = array();
                  }
                  $this->NM_ajax_info['errList']['ffinal'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['ffinal']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ffinal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ffinal

    function ValidateField_fecha_pci(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_pci, $this->field_config['fecha_pci']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_pci']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_pci']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_pci']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_pci']['date_sep']) ; 
          if (trim($this->fecha_pci) != "")  
          { 
              if ($teste_validade->Data($this->fecha_pci, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha inicial Prima / Cesantias; " ; 
                  if (!isset($Campos_Erros['fecha_pci']))
                  {
                      $Campos_Erros['fecha_pci'] = array();
                  }
                  $Campos_Erros['fecha_pci'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_pci']) || !is_array($this->NM_ajax_info['errList']['fecha_pci']))
                  {
                      $this->NM_ajax_info['errList']['fecha_pci'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_pci'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_pci']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_pci';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_pci

    function ValidateField_fecha_pcf(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_pcf, $this->field_config['fecha_pcf']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_pcf']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_pcf']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_pcf']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_pcf']['date_sep']) ; 
          if (trim($this->fecha_pcf) != "")  
          { 
              if ($teste_validade->Data($this->fecha_pcf, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha final Prima / Cesantias; " ; 
                  if (!isset($Campos_Erros['fecha_pcf']))
                  {
                      $Campos_Erros['fecha_pcf'] = array();
                  }
                  $Campos_Erros['fecha_pcf'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_pcf']) || !is_array($this->NM_ajax_info['errList']['fecha_pcf']))
                  {
                      $this->NM_ajax_info['errList']['fecha_pcf'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_pcf'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_pcf']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_pcf';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_pcf

    function ValidateField_tiponom(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tiponom == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['tiponom']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['tiponom'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Forma de Pago" ; 
          if (!isset($Campos_Erros['tiponom']))
          {
              $Campos_Erros['tiponom'] = array();
          }
          $Campos_Erros['tiponom'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tiponom']) || !is_array($this->NM_ajax_info['errList']['tiponom']))
                  {
                      $this->NM_ajax_info['errList']['tiponom'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiponom'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->tiponom != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tiponom']) && !in_array($this->tiponom, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tiponom']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tiponom']))
              {
                  $Campos_Erros['tiponom'] = array();
              }
              $Campos_Erros['tiponom'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tiponom']) || !is_array($this->NM_ajax_info['errList']['tiponom']))
              {
                  $this->NM_ajax_info['errList']['tiponom'] = array();
              }
              $this->NM_ajax_info['errList']['tiponom'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tiponom';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tiponom

    function ValidateField_pagar(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->pagar == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['pagar']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['php_cmp_required']['pagar'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Concepto a pagar" ; 
          if (!isset($Campos_Erros['pagar']))
          {
              $Campos_Erros['pagar'] = array();
          }
          $Campos_Erros['pagar'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['pagar']) || !is_array($this->NM_ajax_info['errList']['pagar']))
                  {
                      $this->NM_ajax_info['errList']['pagar'] = array();
                  }
                  $this->NM_ajax_info['errList']['pagar'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->pagar != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar']) && !in_array($this->pagar, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['pagar']))
              {
                  $Campos_Erros['pagar'] = array();
              }
              $Campos_Erros['pagar'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['pagar']) || !is_array($this->NM_ajax_info['errList']['pagar']))
              {
                  $this->NM_ajax_info['errList']['pagar'] = array();
              }
              $this->NM_ajax_info['errList']['pagar'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pagar';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pagar

    function ValidateField_prenominas_ante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->prenominas_ante) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']) && !in_array($this->prenominas_ante, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['prenominas_ante']))
                   {
                       $Campos_Erros['prenominas_ante'] = array();
                   }
                   $Campos_Erros['prenominas_ante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['prenominas_ante']) || !is_array($this->NM_ajax_info['errList']['prenominas_ante']))
                   {
                       $this->NM_ajax_info['errList']['prenominas_ante'] = array();
                   }
                   $this->NM_ajax_info['errList']['prenominas_ante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'prenominas_ante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_prenominas_ante

    function ValidateField_observacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Observación " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion']))
              {
                  $Campos_Erros['observacion'] = array();
              }
              $Campos_Erros['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion']) || !is_array($this->NM_ajax_info['errList']['observacion']))
              {
                  $this->NM_ajax_info['errList']['observacion'] = array();
              }
              $this->NM_ajax_info['errList']['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'observacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_observacion

    function ValidateField_id_pago(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_pago === "" || is_null($this->id_pago))  
      { 
          $this->id_pago = 0;
      } 
      nm_limpa_numero($this->id_pago, $this->field_config['id_pago']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_pago != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_pago) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Pre-nomina No.: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_pago']))
                  {
                      $Campos_Erros['id_pago'] = array();
                  }
                  $Campos_Erros['id_pago'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_pago']) || !is_array($this->NM_ajax_info['errList']['id_pago']))
                  {
                      $this->NM_ajax_info['errList']['id_pago'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_pago'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_pago, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Pre-nomina No.; " ; 
                  if (!isset($Campos_Erros['id_pago']))
                  {
                      $Campos_Erros['id_pago'] = array();
                  }
                  $Campos_Erros['id_pago'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_pago']) || !is_array($this->NM_ajax_info['errList']['id_pago']))
                  {
                      $this->NM_ajax_info['errList']['id_pago'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_pago'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_pago';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_pago

    function removeDuplicateDttmError($aErrDate, &$aErrTime)
    {
        if (empty($aErrDate) || empty($aErrTime))
        {
            return;
        }

        foreach ($aErrDate as $sErrDate)
        {
            foreach ($aErrTime as $iErrTime => $sErrTime)
            {
                if ($sErrDate == $sErrTime)
                {
                    unset($aErrTime[$iErrTime]);
                }
            }
        }
    } // removeDuplicateDttmError

   function nm_guardar_campos()
   {
    global
           $sc_seq_vert;
    $this->nmgp_dados_form['femision'] = (strlen(trim($this->femision)) > 19) ? str_replace(".", ":", $this->femision) : trim($this->femision);
    $this->nmgp_dados_form['tipo_linea_subcentro'] = $this->tipo_linea_subcentro;
    $this->nmgp_dados_form['empresa'] = $this->empresa;
    $this->nmgp_dados_form['subcentro'] = $this->subcentro;
    $this->nmgp_dados_form['empleados'] = $this->empleados;
    $this->nmgp_dados_form['finicial'] = (strlen(trim($this->finicial)) > 19) ? str_replace(".", ":", $this->finicial) : trim($this->finicial);
    $this->nmgp_dados_form['ffinal'] = (strlen(trim($this->ffinal)) > 19) ? str_replace(".", ":", $this->ffinal) : trim($this->ffinal);
    $this->nmgp_dados_form['fecha_pci'] = (strlen(trim($this->fecha_pci)) > 19) ? str_replace(".", ":", $this->fecha_pci) : trim($this->fecha_pci);
    $this->nmgp_dados_form['fecha_pcf'] = (strlen(trim($this->fecha_pcf)) > 19) ? str_replace(".", ":", $this->fecha_pcf) : trim($this->fecha_pcf);
    $this->nmgp_dados_form['tiponom'] = $this->tiponom;
    $this->nmgp_dados_form['pagar'] = $this->pagar;
    $this->nmgp_dados_form['prenominas_ante'] = $this->prenominas_ante;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['id_pago'] = $this->id_pago;
    $this->nmgp_dados_form['liquidado'] = $this->liquidado;
    $this->nmgp_dados_form['diaslaborados'] = $this->diaslaborados;
    $this->nmgp_dados_form['cont_previa'] = $this->cont_previa;
    $this->nmgp_dados_form['pagada'] = $this->pagada;
    $this->nmgp_dados_form['provisionada'] = $this->provisionada;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['email_enviado'] = $this->email_enviado;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['femision'] = $this->femision;
      nm_limpa_data($this->femision, $this->field_config['femision']['date_sep']) ; 
      $this->Before_unformat['finicial'] = $this->finicial;
      nm_limpa_data($this->finicial, $this->field_config['finicial']['date_sep']) ; 
      $this->Before_unformat['ffinal'] = $this->ffinal;
      nm_limpa_data($this->ffinal, $this->field_config['ffinal']['date_sep']) ; 
      $this->Before_unformat['fecha_pci'] = $this->fecha_pci;
      nm_limpa_data($this->fecha_pci, $this->field_config['fecha_pci']['date_sep']) ; 
      $this->Before_unformat['fecha_pcf'] = $this->fecha_pcf;
      nm_limpa_data($this->fecha_pcf, $this->field_config['fecha_pcf']['date_sep']) ; 
      $this->Before_unformat['id_pago'] = $this->id_pago;
      nm_limpa_numero($this->id_pago, $this->field_config['id_pago']['symbol_grp']) ; 
      $this->Before_unformat['diaslaborados'] = $this->diaslaborados;
      nm_limpa_numero($this->diaslaborados, $this->field_config['diaslaborados']['symbol_grp']) ; 
      $this->Before_unformat['cont_previa'] = $this->cont_previa;
      nm_limpa_numero($this->cont_previa, $this->field_config['cont_previa']['symbol_grp']) ; 
      $this->Before_unformat['pagada'] = $this->pagada;
      nm_limpa_numero($this->pagada, $this->field_config['pagada']['symbol_grp']) ; 
      $this->Before_unformat['provisionada'] = $this->provisionada;
      nm_limpa_numero($this->provisionada, $this->field_config['provisionada']['symbol_grp']) ; 
      $this->Before_unformat['email_enviado'] = $this->email_enviado;
      nm_limpa_numero($this->email_enviado, $this->field_config['email_enviado']['symbol_grp']) ; 
   }
   function sc_add_currency(&$value, $symbol, $pos)
   {
       if ('' == $value)
       {
           return;
       }
       $value = (1 == $pos || 3 == $pos) ? $symbol . ' ' . $value : $value . ' ' . $symbol;
   }
   function sc_remove_currency(&$value, $symbol_dec, $symbol_tho, $symbol_mon)
   {
       $value = preg_replace('~&#x0*([0-9a-f]+);~i', '', $value);
       $sNew  = str_replace($symbol_mon, '', $value);
       if ($sNew != $value)
       {
           $value = str_replace(' ', '', $sNew);
           return;
       }
       $aTest = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '-', $symbol_dec, $symbol_tho);
       $sNew  = '';
       for ($i = 0; $i < strlen($value); $i++)
       {
           if ($this->sc_test_currency_char($value[$i], $aTest))
           {
               $sNew .= $value[$i];
           }
       }
       $value = $sNew;
   }
   function sc_test_currency_char($char, $test)
   {
       $found = false;
       foreach ($test as $test_char)
       {
           if ($char === $test_char)
           {
               $found = true;
           }
       }
       return $found;
   }
   function nm_clear_val($Nome_Campo)
   {
      if ($Nome_Campo == "id_pago")
      {
          nm_limpa_numero($this->id_pago, $this->field_config['id_pago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "diaslaborados")
      {
          nm_limpa_numero($this->diaslaborados, $this->field_config['diaslaborados']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cont_previa")
      {
          nm_limpa_numero($this->cont_previa, $this->field_config['cont_previa']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "pagada")
      {
          nm_limpa_numero($this->pagada, $this->field_config['pagada']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "provisionada")
      {
          nm_limpa_numero($this->provisionada, $this->field_config['provisionada']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "email_enviado")
      {
          nm_limpa_numero($this->email_enviado, $this->field_config['email_enviado']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
      if ((!empty($this->femision) && 'null' != $this->femision) || (!empty($format_fields) && isset($format_fields['femision'])))
      {
          nm_volta_data($this->femision, $this->field_config['femision']['date_format']) ; 
          nmgp_Form_Datas($this->femision, $this->field_config['femision']['date_format'], $this->field_config['femision']['date_sep']) ;  
      }
      elseif ('null' == $this->femision || '' == $this->femision)
      {
          $this->femision = '';
      }
      if ((!empty($this->finicial) && 'null' != $this->finicial) || (!empty($format_fields) && isset($format_fields['finicial'])))
      {
          nm_volta_data($this->finicial, $this->field_config['finicial']['date_format']) ; 
          nmgp_Form_Datas($this->finicial, $this->field_config['finicial']['date_format'], $this->field_config['finicial']['date_sep']) ;  
      }
      elseif ('null' == $this->finicial || '' == $this->finicial)
      {
          $this->finicial = '';
      }
      if ((!empty($this->ffinal) && 'null' != $this->ffinal) || (!empty($format_fields) && isset($format_fields['ffinal'])))
      {
          nm_volta_data($this->ffinal, $this->field_config['ffinal']['date_format']) ; 
          nmgp_Form_Datas($this->ffinal, $this->field_config['ffinal']['date_format'], $this->field_config['ffinal']['date_sep']) ;  
      }
      elseif ('null' == $this->ffinal || '' == $this->ffinal)
      {
          $this->ffinal = '';
      }
      if ((!empty($this->fecha_pci) && 'null' != $this->fecha_pci) || (!empty($format_fields) && isset($format_fields['fecha_pci'])))
      {
          nm_volta_data($this->fecha_pci, $this->field_config['fecha_pci']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_pci, $this->field_config['fecha_pci']['date_format'], $this->field_config['fecha_pci']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_pci || '' == $this->fecha_pci)
      {
          $this->fecha_pci = '';
      }
      if ((!empty($this->fecha_pcf) && 'null' != $this->fecha_pcf) || (!empty($format_fields) && isset($format_fields['fecha_pcf'])))
      {
          nm_volta_data($this->fecha_pcf, $this->field_config['fecha_pcf']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_pcf, $this->field_config['fecha_pcf']['date_format'], $this->field_config['fecha_pcf']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_pcf || '' == $this->fecha_pcf)
      {
          $this->fecha_pcf = '';
      }
      if ('' !== $this->id_pago || (!empty($format_fields) && isset($format_fields['id_pago'])))
      {
          nmgp_Form_Num_Val($this->id_pago, $this->field_config['id_pago']['symbol_grp'], $this->field_config['id_pago']['symbol_dec'], "0", "S", $this->field_config['id_pago']['format_neg'], "", "", "-", $this->field_config['id_pago']['symbol_fmt']) ; 
      }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";

      if (false !== strpos($nm_mask, '9') || false !== strpos($nm_mask, 'a') || false !== strpos($nm_mask, '*'))
      {
          $new_campo = '';
          $a_mask_ord  = array();
          $i_mask_size = -1;

          foreach (explode(';', $nm_mask) as $str_mask)
          {
              $a_mask_ord[ $this->nm_conta_mask_chars($str_mask) ] = $str_mask;
          }
          ksort($a_mask_ord);

          foreach ($a_mask_ord as $i_size => $s_mask)
          {
              if (-1 == $i_mask_size)
              {
                  $i_mask_size = $i_size;
              }
              elseif (strlen($nm_campo) >= $i_size && strlen($nm_campo) > $i_mask_size)
              {
                  $i_mask_size = $i_size;
              }
          }
          $nm_mask = $a_mask_ord[$i_mask_size];

          for ($i = 0; $i < strlen($nm_mask); $i++)
          {
              $test_mask = substr($nm_mask, $i, 1);
              
              if ('9' == $test_mask || 'a' == $test_mask || '*' == $test_mask)
              {
                  $new_campo .= substr($nm_campo, 0, 1);
                  $nm_campo   = substr($nm_campo, 1);
              }
              else
              {
                  $new_campo .= $test_mask;
              }
          }

                  $nm_campo = $new_campo;

          return;
      }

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
              if ($cont1 < $cont2 && $tam_campo <= $cont2 && $tam_campo > $cont1)
              {
                  $trab_mask = $ver_duas[1];
              }
              elseif ($cont1 > $cont2 && $tam_campo <= $cont2)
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
   function nm_conta_mask_chars($sMask)
   {
       $iLength = 0;

       for ($i = 0; $i < strlen($sMask); $i++)
       {
           if (in_array($sMask[$i], array('9', 'a', '*')))
           {
               $iLength++;
           }
       }

       return $iLength;
   }
   function nm_tira_mask(&$nm_campo, $nm_mask, $nm_chars = '')
   { 
      $mask_dados = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $tam_mask   = strlen($nm_mask);
      $trab_saida = "";

      if (false !== strpos($nm_mask, '9') || false !== strpos($nm_mask, 'a') || false !== strpos($nm_mask, '*'))
      {
          $raw_campo = $this->sc_clear_mask($nm_campo, $nm_chars);
          $raw_mask  = $this->sc_clear_mask($nm_mask, $nm_chars);
          $new_campo = '';

          $test_mask = substr($raw_mask, 0, 1);
          $raw_mask  = substr($raw_mask, 1);

          while ('' != $raw_campo)
          {
              $test_val  = substr($raw_campo, 0, 1);
              $raw_campo = substr($raw_campo, 1);
              $ord       = ord($test_val);
              $found     = false;

              switch ($test_mask)
              {
                  case '9':
                      if (48 <= $ord && 57 >= $ord)
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;

                  case 'a':
                      if ((65 <= $ord && 90 >= $ord) || (97 <= $ord && 122 >= $ord))
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;

                  case '*':
                      if ((48 <= $ord && 57 >= $ord) || (65 <= $ord && 90 >= $ord) || (97 <= $ord && 122 >= $ord))
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;
              }

              if ($found)
              {
                  $test_mask = substr($raw_mask, 0, 1);
                  $raw_mask  = substr($raw_mask, 1);
              }
          }

          $nm_campo = $new_campo;

          return;
      }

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
          for ($x=0; $x < strlen($mask_dados); $x++)
          {
              if (is_numeric(substr($mask_dados, $x, 1)))
              {
                  $trab_saida .= substr($mask_dados, $x, 1);
              }
          }
          $nm_campo = $trab_saida;
          return;
      }
      if ($tam_mask > $tam_campo)
      {
         $mask_desfaz = "";
         for ($mask_ind = 0; $tam_mask > $tam_campo; $mask_ind++)
         {
              $mask_char = substr($trab_mask, $mask_ind, 1);
              if ($mask_char == "z")
              {
                  $tam_mask--;
              }
              else
              {
                  $mask_desfaz .= $mask_char;
              }
              if ($mask_ind == $tam_campo)
              {
                  $tam_mask = $tam_campo;
              }
         }
         $trab_mask = $mask_desfaz . substr($trab_mask, $mask_ind);
      }
      $mask_saida = "";
      for ($mask_ind = strlen($trab_mask); $mask_ind > 0; $mask_ind--)
      {
          $mask_char = substr($trab_mask, $mask_ind - 1, 1);
          if ($mask_char == "x" || $mask_char == "z")
          {
              if ($tam_campo > 0)
              {
                  $mask_saida = substr($mask_dados, $tam_campo - 1, 1) . $mask_saida;
              }
          }
          else
          {
              if ($mask_char != substr($mask_dados, $tam_campo - 1, 1) && $tam_campo > 0)
              {
                  $mask_saida = substr($mask_dados, $tam_campo - 1, 1) . $mask_saida;
                  $mask_ind--;
              }
          }
          $tam_campo--;
      }
      if ($tam_campo > 0)
      {
         $mask_saida = substr($mask_dados, 0, $tam_campo) . $mask_saida;
      }
      $nm_campo = $mask_saida;
   }

   function sc_clear_mask($value, $chars)
   {
       $new = '';

       for ($i = 0; $i < strlen($value); $i++)
       {
           if (false === strpos($chars, $value[$i]))
           {
               $new .= $value[$i];
           }
       }

       return $new;
   }
//
   function nm_limpa_alfa(&$str)
   {
       if (get_magic_quotes_gpc())
       {
           if (is_array($str))
           {
               $x = 0;
               foreach ($str as $cada_str)
               {
                   $str[$x] = stripslashes($str[$x]);
                   $x++;
               }
           }
           else
           {
               $str = stripslashes($str);
           }
       }
   }
//
//-- 
   function nm_converte_datas($use_null = true, $bForce = false)
   {
      $guarda_format_hora = $this->field_config['femision']['date_format'];
      if ($this->femision != "")  
      { 
          nm_conv_data($this->femision, $this->field_config['femision']['date_format']) ; 
          $this->femision_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->femision_hora = substr($this->femision_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->femision_hora = substr($this->femision_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->femision_hora = substr($this->femision_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->femision_hora = substr($this->femision_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->femision_hora = substr($this->femision_hora, 0, -4);
          }
      } 
      if ($this->femision == "" && $use_null)  
      { 
          $this->femision = "null" ; 
      } 
      $this->field_config['femision']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['finicial']['date_format'];
      if ($this->finicial != "")  
      { 
          nm_conv_data($this->finicial, $this->field_config['finicial']['date_format']) ; 
          $this->finicial_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->finicial_hora = substr($this->finicial_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->finicial_hora = substr($this->finicial_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->finicial_hora = substr($this->finicial_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->finicial_hora = substr($this->finicial_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->finicial_hora = substr($this->finicial_hora, 0, -4);
          }
      } 
      if ($this->finicial == "" && $use_null)  
      { 
          $this->finicial = "null" ; 
      } 
      $this->field_config['finicial']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['ffinal']['date_format'];
      if ($this->ffinal != "")  
      { 
          nm_conv_data($this->ffinal, $this->field_config['ffinal']['date_format']) ; 
          $this->ffinal_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->ffinal_hora = substr($this->ffinal_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->ffinal_hora = substr($this->ffinal_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->ffinal_hora = substr($this->ffinal_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->ffinal_hora = substr($this->ffinal_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->ffinal_hora = substr($this->ffinal_hora, 0, -4);
          }
      } 
      if ($this->ffinal == "" && $use_null)  
      { 
          $this->ffinal = "null" ; 
      } 
      $this->field_config['ffinal']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_pci']['date_format'];
      if ($this->fecha_pci != "")  
      { 
          nm_conv_data($this->fecha_pci, $this->field_config['fecha_pci']['date_format']) ; 
          $this->fecha_pci_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_pci_hora = substr($this->fecha_pci_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_pci_hora = substr($this->fecha_pci_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_pci_hora = substr($this->fecha_pci_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_pci_hora = substr($this->fecha_pci_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_pci_hora = substr($this->fecha_pci_hora, 0, -4);
          }
      } 
      if ($this->fecha_pci == "" && $use_null)  
      { 
          $this->fecha_pci = "null" ; 
      } 
      $this->field_config['fecha_pci']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_pcf']['date_format'];
      if ($this->fecha_pcf != "")  
      { 
          nm_conv_data($this->fecha_pcf, $this->field_config['fecha_pcf']['date_format']) ; 
          $this->fecha_pcf_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_pcf_hora = substr($this->fecha_pcf_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_pcf_hora = substr($this->fecha_pcf_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_pcf_hora = substr($this->fecha_pcf_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_pcf_hora = substr($this->fecha_pcf_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_pcf_hora = substr($this->fecha_pcf_hora, 0, -4);
          }
      } 
      if ($this->fecha_pcf == "" && $use_null)  
      { 
          $this->fecha_pcf = "null" ; 
      } 
      $this->field_config['fecha_pcf']['date_format'] = $guarda_format_hora;
   }
//
   function nm_prep_date_change($cmp_date, $format_dt)
   {
       $vl_return  = "";
       if ($cmp_date != 'null') {
           $vl_return .= (strpos($format_dt, "yy") !== false) ? substr($cmp_date,  0, 4) : "";
           $vl_return .= (strpos($format_dt, "mm") !== false) ? substr($cmp_date,  5, 2) : "";
           $vl_return .= (strpos($format_dt, "dd") !== false) ? substr($cmp_date,  8, 2) : "";
           $vl_return .= (strpos($format_dt, "hh") !== false) ? substr($cmp_date, 11, 2) : "";
           $vl_return .= (strpos($format_dt, "ii") !== false) ? substr($cmp_date, 14, 2) : "";
           $vl_return .= (strpos($format_dt, "ss") !== false) ? substr($cmp_date, 17, 2) : "";
       }
       return $vl_return;
   }
   function nm_conv_data_db($dt_in, $form_in, $form_out, $replaces = array())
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
           nm_conv_form_data($dt_out, $form_in, $form_out, $replaces);
           return $dt_out;
       }
   }

   function returnWhere($aCond, $sOp = 'AND')
   {
       $aWhere = array();
       foreach ($aCond as $sCond)
       {
           $this->handleWhereCond($sCond);
           if ('' != $sCond)
           {
               $aWhere[] = $sCond;
           }
       }
       if (empty($aWhere))
       {
           return '';
       }
       else
       {
           return ' WHERE (' . implode(') ' . $sOp . ' (', $aWhere) . ')';
       }
   } // returnWhere

   function handleWhereCond(&$sCond)
   {
       $sCond = trim($sCond);
       if ('where' == strtolower(substr($sCond, 0, 5)))
       {
           $sCond = trim(substr($sCond, 5));
       }
   } // handleWhereCond

   function ajax_return_values()
   {
          $this->ajax_return_values_femision();
          $this->ajax_return_values_tipo_linea_subcentro();
          $this->ajax_return_values_empresa();
          $this->ajax_return_values_subcentro();
          $this->ajax_return_values_empleados();
          $this->ajax_return_values_finicial();
          $this->ajax_return_values_ffinal();
          $this->ajax_return_values_fecha_pci();
          $this->ajax_return_values_fecha_pcf();
          $this->ajax_return_values_tiponom();
          $this->ajax_return_values_pagar();
          $this->ajax_return_values_prenominas_ante();
          $this->ajax_return_values_observacion();
          $this->ajax_return_values_id_pago();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_pago']['keyVal'] = form_rh_pagos_mob_pack_protect_string($this->nmgp_dados_form['id_pago']);
          }
   } // ajax_return_values

          //----- femision
   function ajax_return_values_femision($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("femision", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->femision);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['femision'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_linea_subcentro
   function ajax_return_values_tipo_linea_subcentro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_linea_subcentro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_linea_subcentro);
              $aLookup = array();
              $this->_tmp_lookup_tipo_linea_subcentro = $this->tipo_linea_subcentro;

$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("LINEA DE NEGOCIO")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("SUBCENTRO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tipo_linea_subcentro'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tipo_linea_subcentro'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tipo_linea_subcentro']) && !empty($this->NM_ajax_info['select_html']['tipo_linea_subcentro']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_linea_subcentro']);
          }
          $this->NM_ajax_info['fldList']['tipo_linea_subcentro'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_linea_subcentro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_linea_subcentro']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_linea_subcentro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_linea_subcentro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_linea_subcentro']['labList'] = $aLabel;
          }
   }

          //----- empresa
   function ajax_return_values_empresa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empresa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empresa);
              $aLookup = array();
              $this->_tmp_lookup_empresa = $this->empresa;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array(); 
}
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string('Seleccionar Linea de Negocio')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   $empleados_val_str = "''";
   if (!empty($this->empleados))
   {
       if (is_array($this->empleados))
       {
           $Tmp_array = $this->empleados;
       }
       else
       {
           $Tmp_array = explode(",", $this->empleados);
       }
       $empleados_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $empleados_val_str)
          {
             $empleados_val_str .= ", ";
          }
          $empleados_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prenominas_ante_val_str = "''";
   if (!empty($this->prenominas_ante))
   {
       if (is_array($this->prenominas_ante))
       {
           $Tmp_array = $this->prenominas_ante;
       }
       else
       {
           $Tmp_array = explode(",", $this->prenominas_ante);
       }
       $prenominas_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prenominas_ante_val_str)
          {
             $prenominas_ante_val_str .= ", ";
          }
          $prenominas_ante_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"empresa\"";
          if (isset($this->NM_ajax_info['select_html']['empresa']) && !empty($this->NM_ajax_info['select_html']['empresa']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['empresa']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->empresa == $sValue)
                  {
                      $this->_tmp_lookup_empresa = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['empresa'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['empresa']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['empresa']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['empresa']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['empresa']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['empresa']['labList'] = $aLabel;
          }
   }

          //----- subcentro
   function ajax_return_values_subcentro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("subcentro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->subcentro);
              $aLookup = array();
              $this->_tmp_lookup_subcentro = $this->subcentro;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array(); 
}
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string('Seleccionar Subcentro')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo, '  ', nombre)  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&'  '&nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"subcentro\"";
          if (isset($this->NM_ajax_info['select_html']['subcentro']) && !empty($this->NM_ajax_info['select_html']['subcentro']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['subcentro']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->subcentro == $sValue)
                  {
                      $this->_tmp_lookup_subcentro = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['subcentro'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['subcentro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['subcentro']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['subcentro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['subcentro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['subcentro']['labList'] = $aLabel;
          }
   }

          //----- empleados
   function ajax_return_values_empleados($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empleados", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empleados);
              $aLookup = array();
              $this->_tmp_lookup_empleados = $this->empleados;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido, '  -  ',id_empleado)  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&'  -  '&id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"empleados\"";
          if (isset($this->NM_ajax_info['select_html']['empleados']) && !empty($this->NM_ajax_info['select_html']['empleados']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['empleados']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->empleados == $sValue)
                  {
                      $this->_tmp_lookup_empleados = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['empleados'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['empleados']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['empleados']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['empleados']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['empleados']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['empleados']['labList'] = $aLabel;
          }
   }

          //----- finicial
   function ajax_return_values_finicial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("finicial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->finicial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['finicial'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ffinal
   function ajax_return_values_ffinal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ffinal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ffinal);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ffinal'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_pci
   function ajax_return_values_fecha_pci($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_pci", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_pci);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_pci'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_pcf
   function ajax_return_values_fecha_pcf($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_pcf", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_pcf);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_pcf'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tiponom
   function ajax_return_values_tiponom($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiponom", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiponom);
              $aLookup = array();
              $this->_tmp_lookup_tiponom = $this->tiponom;

$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Quincenal")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Mensual")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tiponom'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_tiponom'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tiponom']) && !empty($this->NM_ajax_info['select_html']['tiponom']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tiponom']);
          }
          $this->NM_ajax_info['fldList']['tiponom'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tiponom']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tiponom']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tiponom']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tiponom']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tiponom']['labList'] = $aLabel;
          }
   }

          //----- pagar
   function ajax_return_values_pagar($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pagar", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pagar);
              $aLookup = array();
              $this->_tmp_lookup_pagar = $this->pagar;

$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Nomina")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('4') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Nomina + Primas")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('6') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Nomina + Int. Cesantias")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Cesantias")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Primas")));
$aLookup[] = array(form_rh_pagos_mob_pack_protect_string('5') => str_replace('<', '&lt;',form_rh_pagos_mob_pack_protect_string("Int. Sobre Cesantias")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '6';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_pagar'][] = '5';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['pagar']) && !empty($this->NM_ajax_info['select_html']['pagar']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['pagar']);
          }
          $this->NM_ajax_info['fldList']['pagar'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 3,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['pagar']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['pagar']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['pagar']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['pagar']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['pagar']['labList'] = $aLabel;
          }
   }

          //----- prenominas_ante
   function ajax_return_values_prenominas_ante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("prenominas_ante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->prenominas_ante);
              $aLookup = array();
              $this->_tmp_lookup_prenominas_ante = $this->prenominas_ante;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   $nm_comando = "SELECT id_pago,  concat('PRE: ',id_pago,' - ',finicial,' al ', ffinal,' --> ',(IF(empresa=0,'Todos',(SELECT c.nomcomercial FROM empresa as c where c.codigoempresa=empresa))))  FROM rh_pagos where liquidado!='TRUE' ORDER BY finicial";

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_pagos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"prenominas_ante\"";
          if (isset($this->NM_ajax_info['select_html']['prenominas_ante']) && !empty($this->NM_ajax_info['select_html']['prenominas_ante']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['prenominas_ante']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->prenominas_ante == $sValue)
                  {
                      $this->_tmp_lookup_prenominas_ante = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['prenominas_ante'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['prenominas_ante']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['prenominas_ante']['valList'][$i] = form_rh_pagos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['prenominas_ante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['prenominas_ante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['prenominas_ante']['labList'] = $aLabel;
          }
   }

          //----- observacion
   function ajax_return_values_observacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_pago
   function ajax_return_values_id_pago($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_pago", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_pago);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_pago'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_pago", $this->form_encode_input($sTmpValue))),
              );
          }
   }

    function fetchUniqueUploadName($originalName, $uploadDir, $fieldName)
    {
        $originalName = trim($originalName);
        if ('' == $originalName)
        {
            return $originalName;
        }
        if (!@is_dir($uploadDir))
        {
            return $originalName;
        }
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['upload_dir'][$fieldName][] = $newName;
            return $newName;
        }
    } // fetchUniqueUploadName

    function fetchFileNextName($uniqueName, $uniqueList)
    {
        $aPathinfo     = pathinfo($uniqueName);
        $fileExtension = $aPathinfo['extension'];
        $fileName      = $aPathinfo['filename'];
        $foundName     = false;
        $nameIt        = 1;
        if ('' != $fileExtension)
        {
            $fileExtension = '.' . $fileExtension;
        }
        while (!$foundName)
        {
            $testName = $fileName . '(' . $nameIt . ')' . $fileExtension;
            if (in_array($testName, $uniqueList))
            {
                $nameIt++;
            }
            else
            {
                $foundName = true;
                return $testName;
            }
        }
    } // fetchFileNextName

   function ajax_add_parameters()
   {
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_empresa = $this->empresa;
    $original_fecha_pcf = $this->fecha_pcf;
    $original_fecha_pci = $this->fecha_pci;
    $original_pagar = $this->pagar;
    $original_prenominas_ante = $this->prenominas_ante;
    $original_subcentro = $this->subcentro;
    $original_tipo_linea_subcentro = $this->tipo_linea_subcentro;
}
if (!isset($this->sc_temp_buscar_ln)) {$this->sc_temp_buscar_ln = (isset($_SESSION['buscar_ln'])) ? $_SESSION['buscar_ln'] : "";}
  $pagar_load=$this->pagar ;

if($this->empresa ==0 and $this->subcentro ==0){
	$this->sc_temp_buscar_ln='';
}


switch($pagar_load){
	case ($pagar_load==1 || $pagar_load == ' '):
		$this->nmgp_cmp_hidden["prenominas_ante"] = "off"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
		break;

	case ($pagar_load==2 || $pagar_load == 3):
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
		break;

	case 4:
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'on';
		break;		
}

switch($this->tipo_linea_subcentro ){
	case 1:
		$this->nmgp_cmp_hidden["subcentro"] = "off"; $this->NM_ajax_info['fieldDisplay']['subcentro'] = 'off';
		$this->nmgp_cmp_hidden["empresa"] = "on"; $this->NM_ajax_info['fieldDisplay']['empresa'] = 'on';
		$this->sc_temp_buscar_ln= " and empresa in ($this->empresa )";
		break;
	case 2:
		$this->nmgp_cmp_hidden["subcentro"] = "on"; $this->NM_ajax_info['fieldDisplay']['subcentro'] = 'on';
		$this->nmgp_cmp_hidden["empresa"] = "off"; $this->NM_ajax_info['fieldDisplay']['empresa'] = 'off';
		$this->sc_temp_buscar_ln= " and Ccost in ($this->subcentro )";
		break;
	case 0:
		$this->nmgp_cmp_hidden["subcentro"] = "off"; $this->NM_ajax_info['fieldDisplay']['subcentro'] = 'off';
		$this->nmgp_cmp_hidden["empresa"] = "off"; $this->NM_ajax_info['fieldDisplay']['empresa'] = 'off';
		$this->sc_temp_buscar_ln='';
		break;
}
if (isset($this->sc_temp_buscar_ln)) { $_SESSION['buscar_ln'] = $this->sc_temp_buscar_ln;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_empresa != $this->empresa || (isset($bFlagRead_empresa) && $bFlagRead_empresa)))
    {
        $this->ajax_return_values_empresa(true);
    }
    if (($original_fecha_pcf != $this->fecha_pcf || (isset($bFlagRead_fecha_pcf) && $bFlagRead_fecha_pcf)))
    {
        $this->ajax_return_values_fecha_pcf(true);
    }
    if (($original_fecha_pci != $this->fecha_pci || (isset($bFlagRead_fecha_pci) && $bFlagRead_fecha_pci)))
    {
        $this->ajax_return_values_fecha_pci(true);
    }
    if (($original_pagar != $this->pagar || (isset($bFlagRead_pagar) && $bFlagRead_pagar)))
    {
        $this->ajax_return_values_pagar(true);
    }
    if (($original_prenominas_ante != $this->prenominas_ante || (isset($bFlagRead_prenominas_ante) && $bFlagRead_prenominas_ante)))
    {
        $this->ajax_return_values_prenominas_ante(true);
    }
    if (($original_subcentro != $this->subcentro || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro)))
    {
        $this->ajax_return_values_subcentro(true);
    }
    if (($original_tipo_linea_subcentro != $this->tipo_linea_subcentro || (isset($bFlagRead_tipo_linea_subcentro) && $bFlagRead_tipo_linea_subcentro)))
    {
        $this->ajax_return_values_tipo_linea_subcentro(true);
    }
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off'; 
      }
      $this->nm_guardar_campos();
      if ($bFormat) $this->nm_formatar_campos();
  }
//
//----------------------------------------------------
//-----> 
//----------------------------------------------------
//----------- 


   function temRegistros($sWhere)
   {
       if ('' == $sWhere)
       {
           return false;
       }
       $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . ' WHERE ' . $sWhere;
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
       $rsc = $this->Db->Execute($nmgp_sel_count); 
       if ($rsc === false && !$rsc->EOF)
       {
           $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg());
           exit; 
       }
       $iTotal = $rsc->fields[0];
       $rsc->Close();
       return 0 < $iTotal;
   } // temRegistros

   function deletaRegistros($sWhere)
   {
       if ('' == $sWhere)
       {
           return false;
       }
       $nmgp_sel_count = 'DELETE FROM ' . $this->Ini->nm_tabela . ' WHERE ' . $sWhere;
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
       $rsc = $this->Db->Execute($nmgp_sel_count); 
       $bResult = $rsc;
       $rsc->Close();
       return $bResult == true;
   } // deletaRegistros
    function handleDbErrorMessage(&$dbErrorMessage, $dbErrorCode)
    {
        if (1267 == $dbErrorCode) {
            $dbErrorMessage = $this->Ini->Nm_lang['lang_errm_db_invalid_collation'];
        }
    }


   function nm_acessa_banco() 
   { 
      global  $nm_form_submit, $teste_validade, $sc_where;
 
      $NM_val_null = array();
      $NM_val_form = array();
      $this->sc_erro_insert = "";
      $this->sc_erro_update = "";
      $this->sc_erro_delete = "";
      $this->SC_log_atv = false;
      if ("alterar" == $this->nmgp_opcao || "excluir" == $this->nmgp_opcao)
      {
          $this->NM_gera_log_key($this->nmgp_opcao);
      }
      if ("alterar" == $this->nmgp_opcao || "excluir" == $this->nmgp_opcao)
      {
          $this->NM_gera_log_old();
      }
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
    if ("incluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_empleados = $this->empleados;
    $original_fecha_pcf = $this->fecha_pcf;
    $original_fecha_pci = $this->fecha_pci;
    $original_pagar = $this->pagar;
    $original_prenominas_ante = $this->prenominas_ante;
}
  $pagar1 = $this->pagar ;

$fecinip=$this->fecha_pci ;
$fecfinp=$this->fecha_pcf ;


if($pagar1==4 and ($fecinip == 'null' or $fecfinp == 'null')) {

	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Falta Seleccionar periodo de Primas / Cesantias";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Falta Seleccionar periodo de Primas / Cesantias";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}elseif($fecinip == 'null' or $fecfinp == 'null'){
	$this->fecha_pci ='0000-00-00';
	$this->fecha_pcf ='0000-00-00';
}



if($pagar1==4 and $this->prenominas_ante ==null){

	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No escogio prenomina ";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No escogio prenomina ";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

$this->validar_empleados();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_empleados != $this->empleados || (isset($bFlagRead_empleados) && $bFlagRead_empleados)))
    {
        $this->ajax_return_values_empleados(true);
    }
    if (($original_fecha_pcf != $this->fecha_pcf || (isset($bFlagRead_fecha_pcf) && $bFlagRead_fecha_pcf)))
    {
        $this->ajax_return_values_fecha_pcf(true);
    }
    if (($original_fecha_pci != $this->fecha_pci || (isset($bFlagRead_fecha_pci) && $bFlagRead_fecha_pci)))
    {
        $this->ajax_return_values_fecha_pci(true);
    }
    if (($original_pagar != $this->pagar || (isset($bFlagRead_pagar) && $bFlagRead_pagar)))
    {
        $this->ajax_return_values_pagar(true);
    }
    if (($original_prenominas_ante != $this->prenominas_ante || (isset($bFlagRead_prenominas_ante) && $bFlagRead_prenominas_ante)))
    {
        $this->ajax_return_values_prenominas_ante(true);
    }
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_pago = $this->id_pago;
}
   
      $nm_select = "select id_t from rh_prenomina_maestro where idpago=$this->id_pago "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_master = array();
     if ($this->id_pago != "")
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
                      $this->ds_master[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_master = false;
          $this->ds_master_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$masterid=$this->ds_master[0][0];
		

     $nm_select ="DELETE FROM `rh_prenomina_maestro` WHERE idpago=$this->id_pago "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


     $nm_select ="DELETE FROM `rh_prenomina_detalle` WHERE idmaestro=$masterid"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_pago != $this->id_pago || (isset($bFlagRead_id_pago) && $bFlagRead_id_pago)))
    {
        $this->ajax_return_values_id_pago(true);
    }
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
          $this->Campos_Mens_erro = ""; 
          $this->nmgp_opc_ant = $this->nmgp_opcao ; 
          if ($this->nmgp_opcao == "incluir") 
          { 
              $GLOBALS["erro_incl"] = 1; 
          }
          else
          { 
              $this->sc_evento = ""; 
          }
          if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "excluir") 
          {
              $this->nmgp_opcao = "nada"; 
          } 
          $this->NM_rollback_db(); 
          $this->Campos_Mens_erro = ""; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $salva_opcao = $this->nmgp_opcao; 
      if ($this->sc_evento != "novo" && $this->sc_evento != "incluir") 
      { 
          $this->sc_evento = ""; 
      } 
      if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco && in_array($this->nmgp_opcao, array('excluir', 'incluir', 'alterar')))
      { 
          $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans(); 
      } 
      $NM_val_form['femision'] = $this->femision;
      $NM_val_form['tipo_linea_subcentro'] = $this->tipo_linea_subcentro;
      $NM_val_form['empresa'] = $this->empresa;
      $NM_val_form['subcentro'] = $this->subcentro;
      $NM_val_form['empleados'] = $this->empleados;
      $NM_val_form['finicial'] = $this->finicial;
      $NM_val_form['ffinal'] = $this->ffinal;
      $NM_val_form['fecha_pci'] = $this->fecha_pci;
      $NM_val_form['fecha_pcf'] = $this->fecha_pcf;
      $NM_val_form['tiponom'] = $this->tiponom;
      $NM_val_form['pagar'] = $this->pagar;
      $NM_val_form['prenominas_ante'] = $this->prenominas_ante;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['id_pago'] = $this->id_pago;
      $NM_val_form['liquidado'] = $this->liquidado;
      $NM_val_form['diaslaborados'] = $this->diaslaborados;
      $NM_val_form['cont_previa'] = $this->cont_previa;
      $NM_val_form['pagada'] = $this->pagada;
      $NM_val_form['provisionada'] = $this->provisionada;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['email_enviado'] = $this->email_enviado;
      if ($this->id_pago === "" || is_null($this->id_pago))  
      { 
          $this->id_pago = 0;
      } 
      if ($this->tiponom === "" || is_null($this->tiponom))  
      { 
          $this->tiponom = 0;
          $this->sc_force_zero[] = 'tiponom';
      } 
      if ($this->empresa === "" || is_null($this->empresa))  
      { 
          $this->empresa = 0;
          $this->sc_force_zero[] = 'empresa';
      } 
      if ($this->pagar === "" || is_null($this->pagar))  
      { 
          $this->pagar = 0;
          $this->sc_force_zero[] = 'pagar';
      } 
      if ($this->diaslaborados === "" || is_null($this->diaslaborados))  
      { 
          $this->diaslaborados = 0;
          $this->sc_force_zero[] = 'diaslaborados';
      } 
      if ($this->cont_previa === "" || is_null($this->cont_previa))  
      { 
          $this->cont_previa = 0;
          $this->sc_force_zero[] = 'cont_previa';
      } 
      if ($this->pagada === "" || is_null($this->pagada))  
      { 
          $this->pagada = 0;
          $this->sc_force_zero[] = 'pagada';
      } 
      if ($this->provisionada === "" || is_null($this->provisionada))  
      { 
          $this->provisionada = 0;
          $this->sc_force_zero[] = 'provisionada';
      } 
      if ($this->email_enviado === "" || is_null($this->email_enviado))  
      { 
          $this->email_enviado = 0;
          $this->sc_force_zero[] = 'email_enviado';
      } 
      if ($this->tipo_linea_subcentro === "" || is_null($this->tipo_linea_subcentro))  
      { 
          $this->tipo_linea_subcentro = 0;
          $this->sc_force_zero[] = 'tipo_linea_subcentro';
      } 
      if ($this->subcentro === "" || is_null($this->subcentro))  
      { 
          $this->subcentro = 0;
          $this->sc_force_zero[] = 'subcentro';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->femision == "")  
          { 
              $this->femision = "null"; 
              $NM_val_null[] = "femision";
          } 
          if ($this->finicial == "")  
          { 
              $this->finicial = "null"; 
              $NM_val_null[] = "finicial";
          } 
          if ($this->ffinal == "")  
          { 
              $this->ffinal = "null"; 
              $NM_val_null[] = "ffinal";
          } 
          $this->liquidado_before_qstr = $this->liquidado;
          $this->liquidado = substr($this->Db->qstr($this->liquidado), 1, -1); 
          if ($this->liquidado == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->liquidado = "null"; 
              $NM_val_null[] = "liquidado";
          } 
          $this->empleados_before_qstr = $this->empleados;
          $this->empleados = substr($this->Db->qstr($this->empleados), 1, -1); 
          if ($this->empleados == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->empleados = "null"; 
              $NM_val_null[] = "empleados";
          } 
          $this->prenominas_ante_before_qstr = $this->prenominas_ante;
          $this->prenominas_ante = substr($this->Db->qstr($this->prenominas_ante), 1, -1); 
          if ($this->prenominas_ante == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->prenominas_ante = "null"; 
              $NM_val_null[] = "prenominas_ante";
          } 
          if ($this->fecha_pci == "")  
          { 
              $this->fecha_pci = "null"; 
              $NM_val_null[] = "fecha_pci";
          } 
          if ($this->fecha_pcf == "")  
          { 
              $this->fecha_pcf = "null"; 
              $NM_val_null[] = "fecha_pcf";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_rh_pagos_mob_pack_ajax_response();
              }
              exit; 
          }  
          $bUpdateOk = true;
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $bUpdateOk = false;
              $this->sc_evento = 'update';
          } 
          $aUpdateOk = array();
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = #$this->femision#, finicial = #$this->finicial#, ffinal = #$this->ffinal#, tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = #$this->fecha_pci#, fecha_pcf = #$this->fecha_pcf#, observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = " . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", finicial = " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", ffinal = " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", fecha_pcf = " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = " . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", finicial = " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", ffinal = " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", fecha_pcf = " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = EXTEND('$this->femision', YEAR TO DAY), finicial = EXTEND('$this->finicial', YEAR TO DAY), ffinal = EXTEND('$this->ffinal', YEAR TO DAY), tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = EXTEND('$this->fecha_pci', YEAR TO DAY), fecha_pcf = EXTEND('$this->fecha_pcf', YEAR TO DAY), observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = " . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", finicial = " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", ffinal = " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", fecha_pcf = " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = " . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", finicial = " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", ffinal = " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", fecha_pcf = " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "femision = " . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", finicial = " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", ffinal = " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", tiponom = $this->tiponom, empresa = $this->empresa, empleados = '$this->empleados', pagar = $this->pagar, prenominas_ante = '$this->prenominas_ante', fecha_pci = " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", fecha_pcf = " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", observacion = '$this->observacion', tipo_linea_subcentro = $this->tipo_linea_subcentro, subcentro = $this->subcentro"; 
              } 
              if (isset($NM_val_form['liquidado']) && $NM_val_form['liquidado'] != $this->nmgp_dados_select['liquidado']) 
              { 
                  $SC_fields_update[] = "liquidado = '$this->liquidado'"; 
              } 
              if (isset($NM_val_form['diaslaborados']) && $NM_val_form['diaslaborados'] != $this->nmgp_dados_select['diaslaborados']) 
              { 
                  $SC_fields_update[] = "diaslaborados = $this->diaslaborados"; 
              } 
              if (isset($NM_val_form['cont_previa']) && $NM_val_form['cont_previa'] != $this->nmgp_dados_select['cont_previa']) 
              { 
                  $SC_fields_update[] = "cont_previa = $this->cont_previa"; 
              } 
              if (isset($NM_val_form['pagada']) && $NM_val_form['pagada'] != $this->nmgp_dados_select['pagada']) 
              { 
                  $SC_fields_update[] = "pagada = $this->pagada"; 
              } 
              if (isset($NM_val_form['provisionada']) && $NM_val_form['provisionada'] != $this->nmgp_dados_select['provisionada']) 
              { 
                  $SC_fields_update[] = "provisionada = $this->provisionada"; 
              } 
              if (isset($NM_val_form['usuario']) && $NM_val_form['usuario'] != $this->nmgp_dados_select['usuario']) 
              { 
                  $SC_fields_update[] = "usuario = '$this->usuario'"; 
              } 
              if (isset($NM_val_form['email_enviado']) && $NM_val_form['email_enviado'] != $this->nmgp_dados_select['email_enviado']) 
              { 
                  $SC_fields_update[] = "email_enviado = $this->email_enviado"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_pago = $this->id_pago ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_pago = $this->id_pago ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_pago = $this->id_pago ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_pago = $this->id_pago ";  
              }  
              else  
              {
                  $comando .= " WHERE id_pago = $this->id_pago ";  
              }  
              $comando = str_replace("N'null'", "null", $comando) ; 
              $comando = str_replace("'null'", "null", $comando) ; 
              $comando = str_replace("#null#", "null", $comando) ; 
              $comando = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $comando) ; 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                $comando = str_replace("EXTEND('', YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND('', YEAR TO DAY)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO DAY)", "null", $comando) ; 
              }  
              $useUpdateProcedure = false;
              if (!empty($SC_fields_update) || $useUpdateProcedure)
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
                  $rs = $this->Db->Execute($comando);  
                  if ($rs === false) 
                  { 
                      if (FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "MAIL SENT") && FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "WARNING"))
                      {
                          $dbErrorMessage = $this->Db->ErrorMsg();
                          $dbErrorCode = $this->Db->ErrorNo();
                          $this->handleDbErrorMessage($dbErrorMessage, $dbErrorCode);
                          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_updt'], $dbErrorMessage, true);
                          if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                          { 
                              $this->sc_erro_update = $dbErrorMessage;
                              $this->NM_rollback_db(); 
                              if ($this->NM_ajax_flag)
                              {
                                  form_rh_pagos_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->liquidado = $this->liquidado_before_qstr;
              $this->empleados = $this->empleados_before_qstr;
              $this->prenominas_ante = $this->prenominas_ante_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_pago'])) { $this->id_pago = $NM_val_form['id_pago']; }
              elseif (isset($this->id_pago)) { $this->nm_limpa_alfa($this->id_pago); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiponom'])) { $this->tiponom = $NM_val_form['tiponom']; }
              elseif (isset($this->tiponom)) { $this->nm_limpa_alfa($this->tiponom); }
              if     (isset($NM_val_form) && isset($NM_val_form['empresa'])) { $this->empresa = $NM_val_form['empresa']; }
              elseif (isset($this->empresa)) { $this->nm_limpa_alfa($this->empresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['empleados'])) { $this->empleados = $NM_val_form['empleados']; }
              elseif (isset($this->empleados)) { $this->nm_limpa_alfa($this->empleados); }
              if     (isset($NM_val_form) && isset($NM_val_form['pagar'])) { $this->pagar = $NM_val_form['pagar']; }
              elseif (isset($this->pagar)) { $this->nm_limpa_alfa($this->pagar); }
              if     (isset($NM_val_form) && isset($NM_val_form['prenominas_ante'])) { $this->prenominas_ante = $NM_val_form['prenominas_ante']; }
              elseif (isset($this->prenominas_ante)) { $this->nm_limpa_alfa($this->prenominas_ante); }
              if     (isset($NM_val_form) && isset($NM_val_form['observacion'])) { $this->observacion = $NM_val_form['observacion']; }
              elseif (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_linea_subcentro'])) { $this->tipo_linea_subcentro = $NM_val_form['tipo_linea_subcentro']; }
              elseif (isset($this->tipo_linea_subcentro)) { $this->nm_limpa_alfa($this->tipo_linea_subcentro); }
              if     (isset($NM_val_form) && isset($NM_val_form['subcentro'])) { $this->subcentro = $NM_val_form['subcentro']; }
              elseif (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('femision', 'tipo_linea_subcentro', 'empresa', 'subcentro', 'empleados', 'finicial', 'ffinal', 'fecha_pci', 'fecha_pcf', 'tiponom', 'pagar', 'prenominas_ante', 'observacion', 'id_pago'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_pago, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_rh_pagos_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (#$this->femision#, #$this->finicial#, #$this->ffinal#, '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', #$this->fecha_pci#, #$this->fecha_pcf#, '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "EXTEND('$this->femision', YEAR TO DAY), EXTEND('$this->finicial', YEAR TO DAY), EXTEND('$this->ffinal', YEAR TO DAY), '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', EXTEND('$this->fecha_pci', YEAR TO DAY), EXTEND('$this->fecha_pcf', YEAR TO DAY), '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->femision . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->finicial . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->ffinal . $this->Ini->date_delim1 . ", '$this->liquidado', $this->tiponom, $this->empresa, '$this->empleados', $this->pagar, $this->diaslaborados, $this->cont_previa, $this->pagada, $this->provisionada, '$this->prenominas_ante', " . $this->Ini->date_delim . $this->fecha_pci . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_pcf . $this->Ini->date_delim1 . ", '$this->usuario', $this->email_enviado, '$this->observacion', $this->tipo_linea_subcentro, $this->subcentro)"; 
              }
              $comando = str_replace("N'null'", "null", $comando) ; 
              $comando = str_replace("'null'", "null", $comando) ; 
              $comando = str_replace("#null#", "null", $comando) ; 
              $comando = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $comando) ; 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                $comando = str_replace("EXTEND('', YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND('', YEAR TO DAY)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO DAY)", "null", $comando) ; 
              }  
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
              $rs = $this->Db->Execute($comando); 
              if ($rs === false)  
              { 
                  if (FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "MAIL SENT") && FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "WARNING"))
                  {
                      $dbErrorMessage = $this->Db->ErrorMsg();
                      $dbErrorCode = $this->Db->ErrorNo();
                      $this->handleDbErrorMessage($dbErrorMessage, $dbErrorCode);
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $dbErrorMessage, true);
                      if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
                      { 
                          $this->sc_erro_insert = $dbErrorMessage;
                          $this->nmgp_opcao     = 'refresh_insert';
                          $this->NM_rollback_db(); 
                          if ($this->NM_ajax_flag)
                          {
                              form_rh_pagos_mob_pack_ajax_response();
                              exit; 
                          }
                      }  
                  }  
              }  
              if ('refresh_insert' != $this->nmgp_opcao)
              {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase)) 
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select @@identity"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      $this->NM_rollback_db(); 
                      if ($this->NM_ajax_flag)
                      {
                          form_rh_pagos_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_pago =  $rsy->fields[0];
                 $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_id()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SELECT dbinfo('sqlca.sqlerrd1') FROM " . $this->Ini->nm_tabela; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select .currval from dual"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $str_tabela = "SYSIBM.SYSDUMMY1"; 
                  if($this->Ini->nm_con_use_schema == "N") 
                  { 
                          $str_tabela = "SYSDUMMY1"; 
                  } 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SELECT IDENTITY_VAL_LOCAL() FROM " . $str_tabela; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select CURRVAL('')"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select gen_id(, 0) from " . $this->Ini->nm_tabela; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select last_insert_rowid()"; 
                  $rsy = $this->Db->Execute($_SESSION['scriptcase']['sc_sql_ult_comando']); 
                  if ($rsy === false && !$rsy->EOF)  
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                      exit; 
                  } 
                  $this->id_pago = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->liquidado = $this->liquidado_before_qstr;
              $this->empleados = $this->empleados_before_qstr;
              $this->prenominas_ante = $this->prenominas_ante_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->liquidado = $this->liquidado_before_qstr;
              $this->empleados = $this->empleados_before_qstr;
              $this->prenominas_ante = $this->prenominas_ante_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_pago = substr($this->Db->qstr($this->id_pago), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_dele_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $this->sc_evento = 'delete';
          } 
          else 
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pago = $this->id_pago "); 
              }  
              if ($rs === false) 
              { 
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg(), true); 
                  if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                  { 
                      $this->sc_erro_delete = $this->Db->ErrorMsg();  
                      $this->NM_rollback_db(); 
                      if ($this->NM_ajax_flag)
                      {
                          form_rh_pagos_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              if (empty($this->sc_erro_delete)) {
                  $this->record_delete_ok = true;
              }
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']);
              }

              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
          }

          }
          else
          {
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "igual"; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $sMsgErro); 
          }

      }  
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
      if (!empty($NM_val_null))
      {
          foreach ($NM_val_null as $i_val_null => $sc_val_null_field)
          {
              eval('$this->' . $sc_val_null_field . ' = "";');
          }
      }
    if ("insert" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($this->SC_log_atv)
        {
            $this->NM_gera_log_output();
        }
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_empleados = $this->empleados;
    $original_empresa = $this->empresa;
    $original_fecha_pcf = $this->fecha_pcf;
    $original_fecha_pci = $this->fecha_pci;
    $original_ffinal = $this->ffinal;
    $original_finicial = $this->finicial;
    $original_id_pago = $this->id_pago;
    $original_pagar = $this->pagar;
    $original_prenominas_ante = $this->prenominas_ante;
    $original_tiponom = $this->tiponom;
}
  


$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';

$tiponomi = $this->tiponom ;
$pagar1 = $this->pagar ;


$date = strtotime($this->finicial );
$ano=date("Y", $date);
$dia=date("d", $date);
$mes=date("m", $date);

$date_fin = strtotime($this->ffinal );
$ano_fin=date("Y", $date_fin);
$dia_fin=date("j", $date_fin);
$mes_fin=date("n", $date_fin);


$acc_cant=0;
$acc_ddinero=0;
$acc_ddinerov=0;
$dinervacpagados=0;
$vdiavaca=0;
$dias_nominal=0;
$vlrprosalud=0;
$vlrpropension=0;
$valor_fondo=0;
$vlrtotalaux=0;
$d_trabajados=0;
$sueldo_provision=0;
$sueldo1=0;
$licnoremuneradas=0;
$horas_total=0;
$acc_ddinero_inca=0;
$dias_totvacas[0]=0;
$valordia=0;
$total_licencia=0;
$dias_totvacas[0]=0;
$ddinero_p=0;
$dias_cesa=0;
$mes_fin_vaca=0;
$new_devengado_dia_pen=0;
$new_devengado_dia_salud=0;
$feccesa='0000-00-00';
$valorfijo_rete=0;
$valor_fondo1=0;
$acc_cant_liq=0;
$dias_incapa_liq=0;
$valor_globalnosal=0;
$resultado_bonno=0;
$provision_pen=0;
$bandera_ajuste=0;
$pension_vacas=0;
$salud_vacas=0;
$todo_dev=0;

 
      $nm_select = "select calc_cesantia,`prima_serv`, `cesantias`, horas_sub_tra, licencia_pension, int_cesantias, solidaridad_pensional1, solidaridad_pensional2 from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscalc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscalc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscalc = false;
          $this->dscalc_erro = $this->Db->ErrorMsg();
      } 
;
$metodo_calc=(!empty($this->dscalc )) ? $this->dscalc[0][0] : 0;
$prim_1=(!empty($this->dscalc )) ? $this->dscalc[0][1] : 0;
$cesa_1=(!empty($this->dscalc )) ? $this->dscalc[0][2] : 0;
$horas_afec_subsidio=(!empty($this->dscalc )) ? $this->dscalc[0][3] : 0; 
$desc_licencinorem_pension=(!empty($this->dscalc )) ? $this->dscalc[0][4] : 0; 

$interes_cesa_conf=(!empty($this->dscalc )) ? $this->dscalc[0][5] : 0;

$fondo_soli1_conf=(!empty($this->dscalc )) ? $this->dscalc[0][6] : 0;

$fondo_soli2_conf=(!empty($this->dscalc )) ? $this->dscalc[0][7] : 0;


 
      $nm_select = "
SELECT em.autoretenedor_cree
FROM empresa_matriz em
JOIN empresa e ON em.codigoempresa = e.id_matriz
WHERE e.codigoempresa = $this->empresa 
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsempcree = array();
     if ($this->empresa != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsempcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsempcree = false;
          $this->dsempcree_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$autocree=$this->dsempcree[0][0]; 

 
 
      $nm_select = "select smlv, auxtra, sminimointegral, tope_aux_tra, tope_max_cotss, uvt, tope_renta_excenta, lim_rent_infretefuente , porc_renta_trab_exenta from rh_sminimo where YEAR(avigente)= $ano"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds6 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds6[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds6 = false;
          $this->ds6_erro = $this->Db->ErrorMsg();
      } 
;
$salaminimo=$this->ds6[0][0];$aux=$this->ds6[0][1];$integral=$this->ds6[0][2];$tope_aux=$this->ds6[0][3];$tope_cotss=$this->ds6[0][4];$vr_UVT=$this->ds6[0][5]; 
$tope_rentaexc=$this->ds6[0][6];$liminf_retefuente=$this->ds6[0][7];$porc_rentatrab=$this->ds6[0][8];


if($vr_UVT ==0){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Parametro UVT se encuentra en cero (0), 
	por favor diligenciarlo en incrementos vigentes del año actual";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Parametro UVT se encuentra en cero (0), 
	por favor diligenciarlo en incrementos vigentes del año actual";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

$salamin_dia = $salaminimo/30;


switch($pagar1){
	case ($pagar1==1 || $pagar1 == 4 || $pagar1 == 6):

		$cad =" and id_t not in (select empleado from rh_prenomina_maestro 
		where idpago in (select id_pago from rh_pagos where liquidado='TRUE' and finicial = 
		'$this->finicial' and ffinal ='$this->ffinal')) "; 

		break;

	case 2:
		$cad=' ';

		break;	
}

 
      $nm_select = "select id_t,tipocont,salario,arl,Fecha_ing, pago_auxilio, quincena_auxilio, fechafin,eps,
		fpen,caja,tipo_salario,riesgo, termino_contrato,tipo_tra_minsalud, Ccost, operador_pila, Cargo
		from empleados where activo = 1 and (Fecha_ing <='$this->finicial' or Fecha_ing between '$this->finicial' 
		and '$this->ffinal') and formapago =$tiponomi  
		and id_t IN ($this->empleados ) 
		$cad"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsempleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsempleado = false;
          $this->dsempleado_erro = $this->Db->ErrorMsg();
      } 
; 



if(empty($this->dsempleado )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO EXISTEN EMPLEADOS CON ESE TIPO DE NOMINA";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO EXISTEN EMPLEADOS CON ESE TIPO DE NOMINA";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}else{

	$contar= count($this->dsempleado );

	for ($fila=0;$fila<$contar;$fila++)
	{ 					
		$bandera_ajuste=0;
		$bandera_sede=0;
		$idempleado=$this->dsempleado[$fila][0];
		$tipo_contrato=$this->dsempleado[$fila][1];
		$sueldo_nominal=$this->dsempleado[$fila][2];
		$clasearp=$this->dsempleado[$fila][3];	
		$fechaingreso=$this->dsempleado[$fila][4];
		$pay_auxilio=$this->dsempleado[$fila][5];
		$qui_auxilio=$this->dsempleado[$fila][6];
		$ideps=$this->dsempleado[$fila][8];
		$idpension=$this->dsempleado[$fila][9];
		$idcaja=$this->dsempleado[$fila][10];
		$tip_sal=$this->dsempleado[$fila][11];
		$tip_riesgo=$this->dsempleado[$fila][12];
		$tip_contrato_dian=$this->dsempleado[$fila][13];
		$tip_contrato_minsalud=$this->dsempleado[$fila][14];

		$sede_emp=$this->dsempleado[$fila][15];

		$pila_emp=$this->dsempleado[$fila][16];

		$cargo_emp=$this->dsempleado[$fila][17];

		$valordia=($sueldo_nominal/30);	
		$valordiaaux=($aux/30);
		$fecharetiro=$this->dsempleado[$fila][7];


		 
      $nm_select = "select multicentro from rh_novedadnom 
	where empleado = $idempleado and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 
	GROUP BY multicentro
	ORDER BY multicentro = $sede_emp , multicentro
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm = array();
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
                      $this->nvm[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm = false;
          $this->nvm_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->nvm )){

			 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 
		and multicentro != $sede_emp and novedad=200"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm1 = array();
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
                      $this->nvm1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm1 = false;
          $this->nvm1_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->nvm1 )){
				$bandera_sede=1;
			}else{
				$bandera_sede=0;
			}
			if($bandera_sede==0){
				 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 
		and multicentro = $sede_emp and novedad !=200"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm2 = array();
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
                      $this->nvm2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm2 = false;
          $this->nvm2_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->nvm2 )){
					$bandera_sede=0;
				}else{
					$bandera_sede=1;
				}
			}else{
				 
      $nm_select = "select multicentro from rh_novedadnom 
		where empleado = $idempleado and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 
		and multicentro = $sede_emp "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nvm2 = array();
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
                      $this->nvm2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nvm2 = false;
          $this->nvm2_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->nvm2 )){
					$bandera_ajuste=1;
				}else{
					$bandera_ajuste=0;
				}
			}



			$contar_sede=count($this->nvm ) + ($bandera_sede-$bandera_ajuste);
			$dias_multised=0;
			if($pagar1==2 or $pagar1==3 or $pagar1==5){
				$contar_sede=1;
			}

			for($multic=0;$multic<$contar_sede;$multic++){


				if($bandera_sede==1 and ($contar_sede-1)==$multic){
					$mulsede=$sede_emp;
				}else{
					$mulsede=$this->nvm[$multic][0];
				}

				
     $nm_select ="INSERT INTO `rh_prenomina_maestro`(`empleado`, `idpago`) VALUES ($idempleado,$this->id_pago )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 
				 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds6 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds6[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds6 = false;
          $this->ds6_erro = $this->Db->ErrorMsg();
      } 
;
				$idmaster=$this->ds6[0][0]; 

				$resu_param=$this->param_contrato($tipo_contrato);	



				

				switch($pagar1){
					case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):

						if(empty($fecharetiro) or $fecharetiro =='0000-00-00')
						{

							if ((strtotime($fechaingreso) >=$date) and (strtotime($fechaingreso) <=$date_fin))
							{

								$date_ingreso = strtotime($fechaingreso);
								$dia_in=date("d", $date_ingreso);
								switch($tiponomi){
									case 1://Quincenal
										if($dia_in<=15){
											$numdianom=$this->dia_nominal($dia_in);
											$dias_nominal = $numdianom - $dia_in + 1;  
										}else{
											$numdianom=$this->dia_nominal($dia_in);
											$dias_nominal = $numdianom - $dia_in + 1; 
										}
										break;

									case 2://Mensual
										$numdianom=$this->dia_nominal($dia_in);
										$dias_nominal = $numdianom - $dia_in + 1; 
										break;
								}
							}else{
								if($tiponomi==1){
									$dias_nominal = $this->dia_nominal();
								}else{	
									$dias_nominal = $this->dia_nominal();
								}
							}			
						}else{ 

							if (($fechaingreso >=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro <=$this->ffinal ))
							{
								$dias_nominal = $this->dias_trabajados($fechaingreso,$fecharetiro,$tiponomi);
							}
							if (($fechaingreso >=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro >=$this->ffinal ))
							{
								$dias_nominal = $this->dias_trabajados($fechaingreso,$this->ffinal ,$tiponomi);
							}
							if (($fechaingreso <=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro <=$this->ffinal ))
							{
								$dias_nominal = $this->dias_trabajados($this->finicial ,$fecharetiro,$tiponomi);
							}
							if (($fechaingreso <=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro >$this->ffinal ))
							{

								if($tiponomi==1){
									$dias_nominal = $this->dia_nominal();
								}else{	
									$dias_nominal = $this->dia_nominal();
								}
							}
						}


						break;
				}	



				switch($pagar1)	
				{
					case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):



						


						$dias_totnovremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$idmaster,1,$valordia,$salamin_dia,0,$mulsede);
						$dias_totnovincap=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,4,$idmaster,1,$valordia,$salamin_dia,1,$mulsede);

						$dias_totvacas=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,5,$idmaster,1,$valordia,$salamin_dia,1,$mulsede);



						$dias_totsueldodia = $this->novedades_x_tipo(2,0,$idempleado,$tiponomi,6,$idmaster,1,$valordia,$salamin_dia,0,$mulsede);	

						$dias_totsueldodia_multi = $this->novedades_x_tipo(2,1,$idempleado,$tiponomi,6,$idmaster,1,$valordia,$salamin_dia,0,$mulsede);	



						 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, 														valor_dia,id_novedadnom,novliquidada,novedad 
			FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=0 AND multicentro = $mulsede
			AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and  (novedad IN (SELECT  v.idnovedades 
			FROM rh_novedades AS v
			 WHERE v.con_dian=30 OR v.con_dian=29 ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones = false;
          $this->ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty ($this->ds_vacaciones )){
							$contarvacnew=count($this->ds_vacaciones );
							$acc_cant=0; $cant_h=0; $cant_p=0;
							for($t=0;$t<$contarvacnew;$t++){
								$cant_p=$this->ds_vacaciones[$t][0];
								$ddinero_p=$this->ds_vacaciones[$t][1];
								$dinerov_p=$this->ds_vacaciones[$t][2];
								$hijanov=$this->ds_vacaciones[$t][3];
								$vdiavaca=$this->ds_vacaciones[$t][4];
								$nov_id_new=$this->ds_vacaciones[$t][7];
								if($dinerov_p > 0 and $nov_id_new == 43)
								{
									 
      $nm_select = "SELECT COALESCE(SUM(cantidad),0), COALESCE(SUM(diasdinerovaca),0) 
						FROM rh_novedadnom WHERE  multicentro = $mulsede AND
						id_hija = $hijanov and 	 novedad=43 and vcuota=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hijas = array();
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
                      $this->ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hijas = false;
          $this->ds_hijas_erro = $this->Db->ErrorMsg();
      } 
; 
									$cant_h = $this->ds_hijas[0][0];
									$ddinero_h = $this->ds_hijas[0][1];
								}
								else
								{
									$cant_h = 0;
									$ddinero_h =0;
									$vdiavaca=0;
									$cant_p=0;
								}

								if($nov_id_new==43){
									$acc_cant = $acc_cant + $cant_h + $cant_p - $ddinero_p ;
									$dinervacpagados=$acc_cant*$vdiavaca;

								}

								$acc_ddinero = $acc_ddinero + $ddinero_h;
							}


						}else{
							 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada 
				FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=1 AND multicentro = $mulsede
				AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and (novedad=43 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_vacaciones_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones_liq = false;
          $this->ds_vacaciones_liq_erro = $this->Db->ErrorMsg();
      } 
;
							if(!empty ($this->ds_vacaciones_liq )){
								$contarvacnew_liq=count($this->ds_vacaciones_liq );
								for($l=0;$l<$contarvacnew_liq;$l++){
									$cant_pl=$this->ds_vacaciones_liq[$l][0];
									$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
								}
								$acc_ddinero=0;
								$acc_ddinerov=0;
								$dinervacpagados=0;
								$vdiavaca=0;
							}else{
								$acc_cant=0;
								$acc_ddinero=0;
								$acc_ddinerov=0;
								$dinervacpagados=0;
								$vdiavaca=0;
								$acc_cant_liq=0;
							}
						}

						$dinerolicencia=$this->new_licencias($idempleado,$mulsede);

						$dias_incapa_liq=$this->new_incapacidad_liq($idempleado,$mulsede);



						if (!empty ($dias_totvacas[2])){
							$dias_f =(date("j", strtotime($dias_totvacas[2])));
							$ano_vaca_i =(date("Y", strtotime($dias_totvacas[2])));
							$mes_inicion =(date("m", strtotime($dias_totvacas[2])));

							$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

							if($ult_dia_mes==31){

								$d_vacas = ($dias_f + $dias_totvacas[0]);
								if($d_vacas>30){
								}

								$add_days  = $dias_totvacas[0];  
								$add_months = 0;  
								$add_years = 0;   
								$fin_fechavaca = 
         $this->nm_data->CalculaData($dias_totvacas[2], 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

								$mes_fin_vaca =(date("m", strtotime($fin_fechavaca)));


							}




							if($mes_inicion=='02' and ($mes_fin_vaca > $mes_inicion)){
								if($this->tiponom ==1){
									if($dia_fin >15){
										$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
										$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
									}
								}else{

									$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
									$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);

								}
							}


						}



						 
      $nm_select = "SELECT COALESCE(SUM(vtotal),0) FROM rh_novedadnom WHERE empleado=$idempleado 
					and novliquidada=0 AND multicentro = $mulsede
					AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and novedad=28"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_inca = array();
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
                      $this->ds_inca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_inca = false;
          $this->ds_inca_erro = $this->Db->ErrorMsg();
      } 
;

						if(!empty ($this->ds_inca )){
							$acc_ddinero_inca=$this->ds_inca[0][0];

						}else{
							$acc_ddinero_inca=0;
						}








						$dias_totnovnoremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$idmaster,1,$valordia,$salamin_dia,1,$mulsede);



						$horas_total = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,1,0,$idmaster,1,$valordia,$mulsede);
						
						$dinero_pago_salarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,1,0,$idmaster,1,$valordia,$mulsede);

						$dinero_pago_nosalarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,$mulsede);



						$novedades_fijas = $this->nov_pago_dinero(3,1,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,$mulsede);



						$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$idmaster,2,$valordia,$mulsede);

						$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia,$mulsede);


						$horas_desc_empleado = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia,$mulsede);


						$valor_globalnosal = $this->novedad_nosalarial(3,0,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,$mulsede);


						if($dias_totsueldodia[0] != 0)
						{
							$dias_nominal = $dias_totsueldodia[0];

						}

						$dias_nominal_new=0;

						if($dias_totsueldodia_multi[0] > 0 and $mulsede != $sede_emp ){
							$dias_multised = $dias_multised + $dias_totsueldodia_multi[0];
							$dias_nominal_new = $dias_totsueldodia_multi[0];
						}elseif($mulsede != $sede_emp){
							$sueldo=0;
							$dias_nominal=0;
							if($dias_multised==0)							
								$dias_multised=0;
						}else{
							if($dias_multised>0){
								$dias_nominal = $dias_nominal - $dias_multised;
							}
						}

						if($dias_nominal_new>0 and $mulsede != $sede_emp){
							$dias_nominal=$dias_nominal_new;
						}else{
							$dias_nominal_new=0;
						}

						$tot_dias_remunerados=$dias_nominal-$dias_totnovnoremu[0]; 

						$d_trabajados=$dias_nominal-$dias_totnovremu[0]-$dias_totnovincap[0]-$dias_totvacas[0]-
							$dias_totnovnoremu[0]-$acc_cant_liq-$dinerolicencia[1]-$dias_incapa_liq;

						$vlr_salariales_per=$this->novedades_periodicas_new(($d_trabajados+$dias_totvacas[0]+
																	  $dias_totnovremu[0]+$dias_totnovincap[0]), $idempleado, $idmaster, $tiponomi, 
																	 $dia_fin, $dias_totnovnoremu[0],$dias_nominal,$bandera_sede,$d_trabajados);








						





						if($dia_fin>15 and $mes_fin=='02'){
							$dias_mes_f_new = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);
							$dias_nov_feb=$dias_totnovremu[0]+$dias_totnovincap[0]+$dias_totvacas[0]
								-$dias_totnovnoremu[0];

							if($tiponomi==1 and ($dias_mes_f_new-15==$dias_nov_feb)){
								$d_trabajados=15-$dias_nov_feb;
							}
							else if($tiponomi==2 and ($dias_mes_f_new-30==$dias_nov_feb)){
								$d_trabajados=0;
							}
						}

						



						




						if($d_trabajados<0)
							$d_trabajados=0;
						$sueldo=$d_trabajados*$valordia;  




						if($dias_totvacas[1]!=0)
							$dias_dinerovacas = $dias_totvacas[1] - $dias_totvacas[0];
						else
							$dias_dinerovacas = 0;
						$sueldo1=$sueldo+(($dias_totvacas[1]+$acc_ddinero)*$valordia)+$dinervacpagados+$acc_ddinero_inca + $dinerolicencia[0] + $horas_total+$dinero_pago_salarial + $vlr_salariales_per[0]; 









						$sueldo_provision =$sueldo+($dias_totvacas[0]+$dias_totvacas[1]+$acc_ddinero)*$dias_totvacas[4]+$acc_ddinero_inca + 			$horas_total+$dinero_pago_salarial+$dias_totnovremu[3]+$vlr_salariales_per[0];



						if($dia_fin >15 and $mulsede==$sede_emp)
						{


							 
      $nm_select = "SELECT (COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)),
						COALESCE(sum(pago_no_salarial-vacas_compensadas),0)
						FROM rh_prenomina_maestro WHERE idpago = $this->id_pago  and empleado=$idempleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->bono_new = array();
     if ($this->id_pago != "")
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
                      $this->bono_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->bono_new = false;
          $this->bono_new_erro = $this->Db->ErrorMsg();
      } 
     } 
;	
							$todo_dev=$this->bono_new[0][0];
							$nosalarial_pre=$this->bono_new[0][1];

							



							$resultado_bonno=$this->resultado_bono(($sueldo_provision+$todo_dev),$idempleado,( 
								$valor_globalnosal[0]+ $vlr_salariales_per[1] ), 
															$vlr_salariales_per[1],
															$valor_globalnosal[1],
															$valor_globalnosal[0],$dinero_pago_nosalarial,$nosalarial_pre);

							$sueldo1=$sueldo1+$resultado_bonno;

							$sueldo_provision=$sueldo_provision+$resultado_bonno;

						}


						switch($horas_afec_subsidio){
							case 1:
								$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
									$acc_ddinero_inca + $horas_total + $dinero_pago_salarial; 
								break;		
							default:
								$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
									$acc_ddinero_inca  + $dinero_pago_salarial;



								break;
						}
						$dias_totales = $d_trabajados + 																								$dias_totnovremu[0]+$dias_totnovincap[0]-$dias_totnovnoremu[0]+$dias_totvacas[0]+$dias_dinerovacas;


						$salario_diario = $valordia;
						$licnoremuneradas=$dias_totnovnoremu[0]*$valordia;
						$licremuneradas=$dinerolicencia[0]-$licnoremuneradas;

						$total_licencia=$licremuneradas;

						 
      $nm_select = "SELECT a.idnovedades,const_salario FROM rh_novedades a WHERE a.periodicidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovfija = array();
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
                      $this->dsnovfija[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovfija = false;
          $this->dsnovfija_erro = $this->Db->ErrorMsg();
      } 
;

						$contar_fija=count($this->dsnovfija );

						for($fija=0;$fija<$contar_fija;$fija++)
						{
							$idnov_fija=$this->dsnovfija[$fija][0];
							$con_sal=$this->dsnovfija[$fija][1];

							switch($idnov_fija)	
							{
								case 1://SUELDO


									$this->ins_prenomina_det($idmaster,1,($sueldo),1,$d_trabajados,0,0,0,0,$con_sal);
									break;

								case 2://AUX.TRNA

									if($pay_auxilio == 1) 
									{
										switch($tiponomi)
										{
											case 1: 
												switch($qui_auxilio)
												{
													case 1://Pago en la 2da quincena
														if($dia>15 AND $dia_fin>15)
														{
															$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin, 																$horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux);  
														}
														else
														{
															$vlrtotalaux=0;
														}

														break;

													case 2://Pago en las 2 quincenas


														if($dia>15 AND $dia_fin>15){
															$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																						   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux,2);  
														}else{
															if($sueldo_nominal <= ($tope_aux)){
																$d_auxilio = $d_trabajados;
																$vlrtotalaux=$d_auxilio*$valordiaaux;
															}else{
																$vlrtotalaux = 0;
															}
														}


														break;
												}
												break;

											case 2: 

												$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																			   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 
																			   $valordiaaux); 

												break;
										}

									}
									else 
									{
										$vlrtotalaux=0;
									}
									if($vlrtotalaux >0)	
									{
										$this->ins_prenomina_det($idmaster,2,$vlrtotalaux,1,0,0,0,0,0,$con_sal);
									}
									break;

								case 3://DSCTO SLUD EMP
									$valorfijo_salud=$this->verificar_novedad_fija($idempleado,3,$mulsede);

									if($this->tiponom ==1)
									{

										if(round($salario_diario) < round($salamin_dia)){

											if($resu_param[4]==0){	
												$new_devengado_dia_salud=($sueldo/$d_trabajados);


												if(round($new_devengado_dia_salud ) < round($salamin_dia)){
													$vlrtotsalud=(((($salamin_dia*($d_trabajados+ $dias_totvacas[0]))+ 																$acc_ddinero_inca) * $resu_param[0]) / 100);
												}else{
													$vlrtotsalud=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																   $resu_param[0]) / 100);
												}
											}else{
												if($desc_licencinorem_pension==0){
													$vlrtotsalud=((($sueldo1)*$resu_param[0])/100);
												}else{
													$vlrtotsalud=((($sueldo1-$licnoremuneradas)*$resu_param[0])/100);
												}

											}

											if($vlrtotsalud >0){

												$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)* 												$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);

										}else{
											if($desc_licencinorem_pension==0){
												$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100)+ 															$valorfijo_salud;
											}else{
												$vlrtotsalud=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100)+ 															$valorfijo_salud;
											}


											if($vlrtotsalud >0)
											{
												$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);

										}
									}
									else
									{
										if(round($salario_diario) < round($salamin_dia))
										{


											if($sueldo_provision<=$salaminimo){

												$vlrtotsalud=((($salamin_dia*($d_trabajados+$dias_totvacas[0])+$acc_ddinero_inca)*$resu_param[0])/100); 
											}else{

												$vlrtotsalud=((($sueldo1-($dias_totnovremu[0]*$valordia))*$resu_param[0])/100);
											}


											if($vlrtotsalud >0)
											{
												$this->ins_prenomina_det($idmaster,3,($vlrtotsalud+$valorfijo_salud),2,0,0,0,0,0,
																  $con_sal, $resu_param[0]);
												$vlrprosalud = round($vlrtotsalud);
											}
										}else{
											if($desc_licencinorem_pension==0){

												$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100) + 								   						$valorfijo_salud;
											}else{

												$vlrtotsalud=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[0])/100) + $valorfijo_salud;
											}




											if($vlrtotsalud >0){
												$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
												$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100); 
												$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																						$resu_param[0]);
											}
										}	
									}
									break;

								case 4://DSCTO PENSION EMP

									$valorfijo_pension=$this->verificar_novedad_fija($idempleado,4,$mulsede);
									if($this->tiponom ==1)
									{
										if(round($salario_diario) < round($salamin_dia))
										{
											if($resu_param[4]==0){


												$new_devengado_dia_pen=($sueldo/$d_trabajados);

												if(round($new_devengado_dia_pen ) < round($salamin_dia)){
													$vlrtotpension=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
																	 $resu_param[1]) / 100);
												}else{
													$vlrtotpension=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																	 $resu_param[1]) / 100);

												}
											}else{
												if($desc_licencinorem_pension==0){
													$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
												}else{
													$vlrtotpension=((($sueldo1-$licnoremuneradas)*$resu_param[1])/100);
												}
											}
											if($vlrtotpension >0)
											{
												$this->ins_prenomina_det($idmaster,4,($vlrtotpension+$valorfijo_pension), 2, 0, 0, 0, 0, 0, 												$con_sal, $resu_param[0]);

											}



											$vlrpropension=round((((($sueldo_provision)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);
										}else{

											if($desc_licencinorem_pension==0){
												$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 														$valorfijo_pension;
											}else{
												$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[1])/100)+ $valorfijo_salud;
											}

											if($vlrtotpension >0){
												$this->ins_prenomina_det($idmaster,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											}


											$provision_pen=$sueldo_provision+$licnoremuneradas;

											$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100);
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);
										}
									}
									else
									{

										if(round($salario_diario) < round($salamin_dia))
										{

											if($sueldo_provision<=$salaminimo){

												$vlrtotpension=((($salamin_dia*($d_trabajados+$dias_totvacas[0])+$acc_ddinero_inca)*$resu_param[1])/100);
											}else{

												$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
											}
											if($vlrtotpension >0)
											{
												$this->ins_prenomina_det($idmaster,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,
																  $con_sal, $resu_param[0]);
												$vlrpropension = round($vlrtotpension);
											}
										}else{

											if($desc_licencinorem_pension==0){

												$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 															$valorfijo_pension;
											}else{

												$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100) * 																$resu_param[1])/100) + 	$valorfijo_pension;
											}

											if($vlrtotpension >0)
											{

												$provision_pen=$sueldo_provision+$licnoremuneradas;

												$this->ins_prenomina_det($idmaster,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
												$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
												$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																						 $resu_param[1]);

											}
										}
									}	
									break;

								case 5://RETEFUENTE
									if($this->tiponom ==1){
										if($dia_fin >15){

											$varias_pren=$this->prenominas_noliq($idempleado,$idmaster,$this->id_pago );

											$sueldo_mensual=$this->mensual(($sueldo_provision-$resultado_bonno+$varias_pren[0]),$idempleado,
																	($valor_globalnosal[0]+ $vlr_salariales_per[1]));

											$valor_fondo=$this->calculo_fondo_soli($salaminimo,($sueldo_mensual[0]+$resultado_bonno),$tipo_contrato);



											$valor_rete=$this->calc_retefuente($sueldo_mensual[1], $idempleado, $tope_rentaexc,
																		$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,
																		$valor_fondo[0]);


											$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,$mulsede);
											$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;

											if($valor_rete[0] >0){
												$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,
																  $porc_rentatrab);
											}
										}
									}else{

										$varias_pren=$this->prenominas_noliq($idempleado,$idmaster,$this->id_pago );

										$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
										$valor_rete=$this->calc_retefuente($sueldo_provision+$dinero_pago_nosalarial+$vlr_salariales_per[1] 														+$varias_pren[1]-$resultado_bonno, $idempleado, $tope_rentaexc, 
																	$vr_UVT, $liminf_retefuente, $porc_rentatrab, $idmaster, 																					$valor_fondo[0]);

										$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5,$mulsede);

										$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;
										if($valor_rete[0] >0)
										{
											$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,$porc_rentatrab);
										}
									}
									break;

								case 6://FONDO SOLI

									if($this->tiponom ==1)
									{
										if($dia_fin >15)
										{
											$valor_fondo1=$this->proceso_fondo_soli($sueldo_provision,$idempleado,
																			 ($dinero_pago_nosalarial + $valor_globalnosal[0]+ 																				$vlr_salariales_per[1]),$salaminimo, $mulsede,$tipo_contrato);

											if($valor_fondo1 >0){
												$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
											}


										}else{
											$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,$mulsede);

											$valor_fondo1=$valor_fondo1+$valorfijo_new;

											if($valor_fondo1 >0){
												$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal);
											}
										}
									}else{
										$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
										$valorfijo_new=$this->verificar_novedad_fija($idempleado,6,$mulsede);

										$valor_fondo1=$valor_fondo[0]+$valorfijo_new;
										if($valor_fondo1 >0)
										{
											$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
										}

									}	


									break;

								case 7://PRIMA DE SERVICIO
									if($this->fecha_pci  <> '0000-00-00' or $this->fecha_pcf  <> '0000-00-00'){



										 
      $nm_select = "select sum(vtotal) from 
					rh_novedadnom where empleado = $idempleado AND multicentro = $mulsede and finicio between '$this->fecha_pci' 
					and '$this->fecha_pcf' 
					and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                      $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



										if(!empty ($this->dsvp )){					
											$valorpm=$this->dsvp[0][0];
											$this->ins_prenomina_det($idmaster,7,$valorpm,1,0,0,0,0,0,$con_sal);
										}
									}
									break;	
							}
						}

						if($pagar1 == 4){
							$this->calcular_prima($idempleado, $prim_1, $idmaster, 7, $pagar1, $sueldo_provision ,$tip_sal, $resu_param[3], 
										   $fechaingreso, $tope_aux, $vlrtotalaux, $aux , $horas_total,$pay_auxilio,$salaminimo);


							 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$idmaster and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
							$prim_rete=$this->dsr[0][0];


							$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
														$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,$valor_fondo1,1);





							if($valor_rete[0] >0)
							{
								$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
							}
						}
						if($pagar1 == 6){
							$feccesa=$this->calcular_int_cesa($idempleado,$idmaster,$interes_cesa_conf,$mulsede);
						}







						break;
					case 2:
						$this->calcular_prima($idempleado, $prim_1, $idmaster, 7, $pagar1,$sueldo_provision ,$tip_sal, $resu_param[3], 
									   $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$pay_auxilio,$salaminimo);
						$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia,$mulsede);

						$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$idmaster,2,$valordia,$mulsede);

						 
      $nm_select = "select sum(vtotal) from 
			rh_novedadnom where empleado = $idempleado AND multicentro = $mulsede and finicio between '$this->finicial' and '$this->ffinal' 
			and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                      $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



						if(!empty ($this->dsvp )){					
							$valorpm=$this->dsvp[0][0];
							$this->ins_prenomina_det($idmaster,7,$valorpm,1,0,0,0,0,0,2);
						}	


						 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$idmaster and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
						$prim_rete=$this->dsr[0][0];



						$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
													$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,$valor_fondo1,1);

						if($valor_rete[0] >0)
						{
							$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
						}


						break;

					case 3://CESANTIAS


						$dias_cesa=$this->calcular_cesantias($idempleado, $cesa_1, $idmaster, 8, $pagar1,$sueldo_provision ,
													  $tip_sal, $resu_param[3], 
													  $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$salaminimo,
													  $pay_auxilio,$metodo_calc,$mulsede);


						break;	

					case 5:
						$feccesa=$this->calcular_int_cesa($idempleado,$idmaster,$interes_cesa_conf,$mulsede);

						break;	

				}

				$var_dias_totnovnoremu = !empty($dias_totnovnoremu[0]) ? $dias_totnovnoremu[0] : 0;
				$var_dias_totnovincap = !empty($dias_totnovincap[0]) ? $dias_totnovincap[0] : 0;
				$var_dias_totnovremu = !empty($dias_totnovremu[0]) ? $dias_totnovremu[0] : 0;

				
     $nm_select ="UPDATE `rh_prenomina_maestro` SET `total_pagado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad NOT IN (7,8,10)),`total_descontado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 2),ibc=($sueldo_provision-$resultado_bonno),sueldo1=($sueldo1), dias_laborados = $d_trabajados , auxilio_transporte=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 2), labor_suplementaria=$horas_total, fecha_final='$this->ffinal',ent_arl=$clasearp, ent_eps=$ideps, ent_pen=$idpension,ent_caja=$idcaja,inca=$acc_ddinero_inca,vacasperiodo=($dias_totvacas[0]*$valordia), provision_salud = $vlrprosalud, provision_pension = $vlrpropension,provision_fondo_soli=$valor_fondo1, provision_lic=$total_licencia,dias_vacaciones=$dias_totvacas[0],pago_prima=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 7),pago_cesantias=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 8), dias_licremunerada=$var_dias_totnovremu,dias_licnoremuneradas=$var_dias_totnovnoremu,dias_incapacidad=$var_dias_totnovincap, pago_no_salarial=(select COALESCE(sum(ns.valor),0) from rh_prenomina_detalle as ns where ns.idmaestro=$idmaster  and ns.const_sal=2 and ns.bandera=1 and ns.id_novedad NOT IN (7,8,10)),pago_int_cesa=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 10),vacas_compensadas=($ddinero_p*$valordia),dias_cesantias=$dias_cesa, dia_sueldo_nominal=$valordia, fecha_cesantia='$feccesa',pagar_auxilio=$pay_auxilio,contratotipo=$tipo_contrato, tiporiesgo=$tip_riesgo, sueldo_actual=$sueldo_nominal, fecha_ingreso='$fechaingreso', contrato_dian=$tip_contrato_dian, tipo_minsalud=$tip_contrato_minsalud,multisede=$mulsede, pila_operador = $pila_emp, porcion_bono=$resultado_bonno, vacas_salud=$salud_vacas, vacas_pension=$pension_vacas, cargo_empleado=$cargo_emp where id_t=$idmaster and empleado =$idempleado"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	


				$this->verificar_prenomina_cero($idmaster);


				$dias_nominal=0;
				$vlrprosalud=0;
				$vlrpropension=0;
				$var_dias_totnovnoremu=0;
				$var_dias_totnovincap=0;
				$var_dias_totnovremu=0;
				$ddinero_p=0;
				$sueldo1=0;
				$sueldo_provision=0;
				$acc_ddinero_inca=0;
				$dias_totvacas[0]=0;
				$dias_totvacas[1]=0;
				$var_dias_totnovincap=0;

				$sueldo=0;
				$dias_totnovremu[0]=0;
				$dias_totnovnoremu[0]=0;
				$acc_cant=0;
				$acc_ddinero=0;
				$horas_total=0;
				$dinero_pago_salarial=0;
				$dias_cesa=0;
				$new_devengado_dia_pen=0;
				$new_devengado_dia_salud=0;
				$valor_fondo1=0;
				$dias_incapa_liq=0;
				$acc_cant_liq=0;
				$dias_nominal_new=0;
				$dinervacpagados=0;
				$valorpm=0;	
				$pension_vacas=0;
				$salud_vacas=0;
				$resultado_bonno=0;

			}
		}else{

			$mulsede=0;
			
     $nm_select ="INSERT INTO `rh_prenomina_maestro`(`empleado`, `idpago`) VALUES ($idempleado,$this->id_pago )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 
			 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds6 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds6[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds6 = false;
          $this->ds6_erro = $this->Db->ErrorMsg();
      } 
;
			$idmaster=$this->ds6[0][0]; 

			$resu_param=$this->param_contrato($tipo_contrato);	



			

			switch($pagar1){
				case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):

					if(empty($fecharetiro) or $fecharetiro =='0000-00-00')
					{

						if ((strtotime($fechaingreso) >=$date) and (strtotime($fechaingreso) <=$date_fin))
						{

							$date_ingreso = strtotime($fechaingreso);
							$dia_in=date("d", $date_ingreso);

							switch($tiponomi){
								case 1://Quincenal
									if($dia_in<=15){
										$numdianom=$this->dia_nominal($dia_in);
										$dias_nominal = $numdianom - $dia_in + 1;  
									}else{
										$numdianom=$this->dia_nominal($dia_in);

										$dias_nominal = $numdianom - $dia_in + 1; 
									}
									break;

								case 2://Mensual
									$numdianom=$this->dia_nominal($dia_in);
									$dias_nominal = $numdianom - $dia_in + 1; 
									break;
							}
						}
						else
						{

							if($tiponomi==1){
								$dias_nominal = $this->dia_nominal();
							}else{	
								$dias_nominal = $this->dia_nominal();
							}
						}			
					}
					else
					{

						if (($fechaingreso >=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro <=$this->ffinal ))
						{
							$dias_nominal = $this->dias_trabajados($fechaingreso,$fecharetiro,$tiponomi);
						}
						if (($fechaingreso >=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro >=$this->ffinal ))
						{
							$dias_nominal = $this->dias_trabajados($fechaingreso,$this->ffinal ,$tiponomi);
						}
						if (($fechaingreso <=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro <=$this->ffinal ))
						{
							$dias_nominal = $this->dias_trabajados($this->finicial ,$fecharetiro,$tiponomi);
						}
						if (($fechaingreso <=$this->finicial ) and ($fechaingreso <=$this->ffinal ) and  ($fecharetiro >=$this->finicial ) and ($fecharetiro >$this->ffinal ))
						{
							if($tiponomi==1){
								$dias_nominal = $this->dia_nominal();
							}else{	
								$dias_nominal = $this->dia_nominal();
							}
						}
					}


					break;
			}	
			switch($pagar1)	
			{
				case ($pagar1 == 1 || $pagar1 == 4 || $pagar1 == 6 ):



					


					$dias_totnovremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$idmaster,1,$valordia,$salamin_dia,0,0);
					$dias_totnovincap=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,4,$idmaster,1,$valordia,$salamin_dia,1,0);

					$dias_totvacas=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,5,$idmaster,1,$valordia,$salamin_dia,1,0);


					$dias_totsueldodia = $this->novedades_x_tipo(2,0,$idempleado,$tiponomi,6,$idmaster,1,$valordia,$salamin_dia,0,0);	

					$dias_totsueldodia_multi = $this->novedades_x_tipo(2,1,$idempleado,$tiponomi,6,$idmaster,1,$valordia,$salamin_dia,0,0);	



					 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada,novedad 
			FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=0
			AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and  (novedad IN (SELECT  v.idnovedades 
			FROM rh_novedades AS v
			 WHERE v.con_dian=30 OR v.con_dian=29 ))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones = false;
          $this->ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty ($this->ds_vacaciones )){

						$contarvacnew=count($this->ds_vacaciones );
						$acc_cant=0; $cant_h=0; $cant_p=0;
						for($t=0;$t<$contarvacnew;$t++){
							$cant_p=$this->ds_vacaciones[$t][0];
							$ddinero_p=$this->ds_vacaciones[$t][1];
							$dinerov_p=$this->ds_vacaciones[$t][2];
							$hijanov=$this->ds_vacaciones[$t][3];
							$vdiavaca=$this->ds_vacaciones[$t][4];
							$nov_id_new=$this->ds_vacaciones[$t][7];
							if($dinerov_p > 0 and $nov_id_new == 43)
							{
								 
      $nm_select = "SELECT COALESCE(SUM(cantidad),0), COALESCE(SUM(diasdinerovaca),0) 
						FROM rh_novedadnom WHERE 
						id_hija = $hijanov and 	 novedad=43 and vcuota=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hijas = array();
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
                      $this->ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hijas = false;
          $this->ds_hijas_erro = $this->Db->ErrorMsg();
      } 
; 
								$cant_h = $this->ds_hijas[0][0];
								$ddinero_h = $this->ds_hijas[0][1];
							}
							else
							{
								$cant_h = 0;
								$ddinero_h =0;
								$vdiavaca=0;
								$cant_p=0;
							}

							if($nov_id_new==43){
								$acc_cant = $acc_cant + $cant_h + $cant_p - $ddinero_p ;
								$dinervacpagados=$acc_cant*$vdiavaca;
							}

							$acc_ddinero = $acc_ddinero + $ddinero_h;
						}


					}else{
						 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_hija, valor_dia,id_novedadnom,novliquidada 
				FROM rh_novedadnom WHERE empleado=$idempleado  and novliquidada=1
				AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and (novedad=43 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_vacaciones_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones_liq = false;
          $this->ds_vacaciones_liq_erro = $this->Db->ErrorMsg();
      } 
;
						if(!empty ($this->ds_vacaciones_liq )){
							$contarvacnew_liq=count($this->ds_vacaciones_liq );
							for($l=0;$l<$contarvacnew_liq;$l++){
								$cant_pl=$this->ds_vacaciones_liq[$l][0];
								$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
							}
							$acc_ddinero=0;
							$acc_ddinerov=0;
							$dinervacpagados=0;
							$vdiavaca=0;
						}else{
							$acc_cant=0;
							$acc_ddinero=0;
							$acc_ddinerov=0;
							$dinervacpagados=0;
							$vdiavaca=0;
							$acc_cant_liq=0;
						}
					}

					$dinerolicencia=$this->new_licencias($idempleado);

					$dias_incapa_liq=$this->new_incapacidad_liq($idempleado);



					if (!empty ($dias_totvacas[2])){
						$dias_f =(date("j", strtotime($dias_totvacas[2])));
						$ano_vaca_i =(date("Y", strtotime($dias_totvacas[2])));
						$mes_inicion =(date("m", strtotime($dias_totvacas[2])));

						$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

						if($ult_dia_mes==31){

							$d_vacas = ($dias_f + $dias_totvacas[0]);
							if($d_vacas>30){
							}

							$add_days  = $dias_totvacas[0];  
							$add_months = 0;  
							$add_years = 0;   
							$fin_fechavaca = 
         $this->nm_data->CalculaData($dias_totvacas[2], 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

							$mes_fin_vaca =(date("m", strtotime($fin_fechavaca)));


						}




						if($mes_inicion=='02' and ($mes_fin_vaca > $mes_inicion)){
							if($this->tiponom ==1){
								if($dia_fin >15){
									$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
									$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
								}
							}else{
								$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mes_inicion, $ano_vaca_i);
								$dias_totvacas[0] = $dias_totvacas[0] + (30-$dias_mes_f);
							}
						}


					}



					 
      $nm_select = "SELECT COALESCE(SUM(vtotal),0) FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=0 
			AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and novedad=28"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_inca = array();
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
                      $this->ds_inca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_inca = false;
          $this->ds_inca_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty ($this->ds_inca )){
						$acc_ddinero_inca=$this->ds_inca[0][0];

					}else{
						$acc_ddinero_inca=0;
					}








					$dias_totnovnoremu=$this->novedades_x_tipo(2,0,$idempleado,$tiponomi,3,$idmaster,1,$valordia,$salamin_dia,1,0);



					$horas_total = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,1,0,$idmaster,1,$valordia,0);
					
					$dinero_pago_salarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,1,0,$idmaster,1,$valordia,0);

					$dinero_pago_nosalarial = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,0);




					$novedades_fijas = $this->nov_pago_dinero(3,1,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,0);



					$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$idmaster,2,$valordia,0);

					$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia,0);


					$horas_desc_empleado = $this->nov_pago_dinero(1,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia,0);


					$valor_globalnosal = $this->novedad_nosalarial(3,0,$idempleado,$tiponomi,2,0,$idmaster,1,$valordia,0);


					if($dias_totsueldodia[0] != 0)
					{
						$dias_nominal = $dias_totsueldodia[0];
					}




					$tot_dias_remunerados=$dias_nominal-$dias_totnovnoremu[0]; 

					$d_trabajados=$dias_nominal-$dias_totnovremu[0]-$dias_totnovincap[0]-$dias_totvacas[0]-
						$dias_totnovnoremu[0]-$acc_cant_liq-$dinerolicencia[1]-$dias_incapa_liq;




					$vlr_salariales_per=$this->novedades_periodicas_new(($d_trabajados+$dias_totvacas[0]+
																  $dias_totnovremu[0]+$dias_totnovincap[0]), $idempleado, $idmaster, $tiponomi, 
																 $dia_fin, $dias_totnovnoremu[0],$dias_nominal,0,$d_trabajados);





					





					if($dia_fin>15 and $mes_fin=='02'){
						$dias_mes_f_new = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);
						$dias_nov_feb=$dias_totnovremu[0]+$dias_totnovincap[0]+$dias_totvacas[0]
							-$dias_totnovnoremu[0];

						if($tiponomi==1 and ($dias_mes_f_new-15==$dias_nov_feb)){
							$d_trabajados=0;
						}
						else if($tiponomi==2 and ($dias_mes_f_new-30==$dias_nov_feb)){
							$d_trabajados=0;
						}
					}

					



					





					if($d_trabajados<0)
						$d_trabajados=0;
					$sueldo=$d_trabajados*$valordia;  




					if($dias_totvacas[1]!=0)
						$dias_dinerovacas = $dias_totvacas[1] - $dias_totvacas[0];
					else
						$dias_dinerovacas = 0;
					$sueldo1=$sueldo+(($dias_totvacas[1]+$acc_ddinero)*$valordia)+$dinervacpagados+$acc_ddinero_inca + $dinerolicencia[0] + $horas_total+$dinero_pago_salarial+$vlr_salariales_per[0]; 







					$sueldo_provision =$sueldo+($dias_totvacas[0]+$dias_totvacas[1]+$acc_ddinero)*$dias_totvacas[4]+$acc_ddinero_inca + 			$horas_total+$dinero_pago_salarial+$dias_totnovremu[3]+$vlr_salariales_per[0];



					if($dia_fin >15){
						$resultado_bonno=$this->resultado_bono($sueldo_provision,$idempleado,( 
							$valor_globalnosal[0]+ $vlr_salariales_per[1]),$vlr_salariales_per[1],$valor_globalnosal[1],
														$valor_globalnosal[0],$dinero_pago_nosalarial,0);

						$sueldo1=$sueldo1+$resultado_bonno;
						$sueldo_provision=$sueldo_provision+$resultado_bonno;
					}


					switch($horas_afec_subsidio){
						case 1:
							$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
								$acc_ddinero_inca + $horas_total + $dinero_pago_salarial; 
							break;		
						default:
							$sueldo1_aux= $sueldo + ($dias_totnovremu[0]-$dias_totnovnoremu[0]+$dias_totvacas[0])*$valordia +
								$acc_ddinero_inca  + $dinero_pago_salarial;



							break;
					}
					$dias_totales = $d_trabajados + 																								$dias_totnovremu[0]+$dias_totnovincap[0]-$dias_totnovnoremu[0]+$dias_totvacas[0]+$dias_dinerovacas;


					$salario_diario = $valordia;
					$licnoremuneradas=$dias_totnovnoremu[0]*$valordia;
					$licremuneradas=$dinerolicencia[0]-$licnoremuneradas;

					$total_licencia=$licremuneradas;

					 
      $nm_select = "SELECT a.idnovedades,const_salario FROM rh_novedades a WHERE a.periodicidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovfija = array();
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
                      $this->dsnovfija[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovfija = false;
          $this->dsnovfija_erro = $this->Db->ErrorMsg();
      } 
;

					$contar_fija=count($this->dsnovfija );

					for($fija=0;$fija<$contar_fija;$fija++)
					{
						$idnov_fija=$this->dsnovfija[$fija][0];
						$con_sal=$this->dsnovfija[$fija][1];

						switch($idnov_fija)	
						{
							case 1://SUELDO


								$this->ins_prenomina_det($idmaster,1,($sueldo),1,$d_trabajados,0,0,0,0,$con_sal);
								break;

							case 2://AUX.TRNA

								if($pay_auxilio == 1) 
								{
									switch($tiponomi)
									{
										case 1: 
											switch($qui_auxilio)
											{
												case 1://Pago en la 2da quincena
													if($dia>15 AND $dia_fin>15)
													{
														$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin, 																$horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux);  
													}
													else
													{
														$vlrtotalaux=0;
													}

													break;

												case 2://Pago en las 2 quincenas


													if($dia>15 AND $dia_fin>15){
														$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																					   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 												$valordiaaux,2);  
													}else{
														if($sueldo_nominal <= ($tope_aux)){
															$d_auxilio = $d_trabajados;
															$vlrtotalaux=$d_auxilio*$valordiaaux;
														}else{
															$vlrtotalaux = 0;
														}
													}


													break;
											}
											break;

										case 2: 

											$vlrtotalaux=$this->salario_devengado($idempleado, $mes_fin, $ano_fin,
																		   $horas_afec_subsidio,$sueldo_provision, $horas_total, $tope_aux, $d_trabajados, 
																		   $valordiaaux); 

											break;
									}

								}
								else 
								{
									$vlrtotalaux=0;
								}
								if($vlrtotalaux >0)	
								{
									$this->ins_prenomina_det($idmaster,2,$vlrtotalaux,1,0,0,0,0,0,$con_sal);
								}
								break;

							case 3://DSCTO SLUD EMP



								$valorfijo_salud=$this->verificar_novedad_fija($idempleado,3);


								if($this->tiponom ==1)
								{
									$bandera_salud_sm=0;
									if(round($salario_diario) < round($salamin_dia))
									{

										if($resu_param[4]==0){	
											$new_devengado_dia_salud=($sueldo/$d_trabajados);
											$bandera_salud_sm=1;

											if(round($new_devengado_dia_salud ) < round($salamin_dia)){
												$vlrtotsalud=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
															   $resu_param[0]) / 100);

											}else{

												$vlrtotsalud=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
															   $resu_param[0]) / 100);

											}
										}else{

											$vlrtotsalud=((($sueldo1)*$resu_param[0])/100);
										}

										if($vlrtotsalud >0)
										{

											$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
										}

										if($bandera_salud_sm==0){
											$vlrprosalud=round((((($sueldo_provision)* $resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);
										}else{
											$vlrprosalud=round($vlrtotsalud);
											$bandera_salud_sm=0;
										}


									}else{

										$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100)+ 											$valorfijo_salud;
										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
										}
										$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)* $resu_param[2])/100)*$resu_param[0])/100);
										$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																				$resu_param[0]);
									}
								}
								else
								{
									if(round($salario_diario) < round($salamin_dia))
									{


										if($sueldo_provision<=$salaminimo){
											$vlrtotsalud=((($salamin_dia*($d_trabajados+$dias_totvacas[0]))*$resu_param[0])/100); 
										}else{
											$vlrtotsalud=((($sueldo1-($dias_totnovremu[0]*$valordia))*$resu_param[0])/100);
										}


										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($idmaster,3,($vlrtotsalud+$valorfijo_salud),2,0,0,0,0,0,
															  $con_sal, $resu_param[0]);
											$vlrprosalud = round($vlrtotsalud);
										}
									}
									else{
										$vlrtotsalud=((((($sueldo1)*$resu_param[2])/100)*$resu_param[0])/100) + 								   						$valorfijo_salud;
										if($vlrtotsalud >0)
										{
											$this->ins_prenomina_det($idmaster,3,$vlrtotsalud,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											$vlrprosalud=round((((($sueldo_provision+$licnoremuneradas)*$resu_param[2])/100)*$resu_param[0])/100);
											$salud_vacas = $this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					$resu_param[0]);
										}
									}	
								}
								break;

							case 4://DSCTO PENSION EMP


								$valorfijo_pension=$this->verificar_novedad_fija($idempleado,4);
								if($this->tiponom ==1)
								{
									$bandera_pension_sm=0;
									if(round($salario_diario) < round($salamin_dia))
									{
										if($resu_param[4]==0){

											$bandera_pension_sm=1;
											$new_devengado_dia_pen=($sueldo/$d_trabajados);

											if(round($new_devengado_dia_pen ) < round($salamin_dia)){
												$vlrtotpension=(((($salamin_dia*($d_trabajados+$dias_totvacas[0]))+$acc_ddinero_inca) *
																 $resu_param[1]) / 100);
											}else{
												$vlrtotpension=(((($salamin_dia*$d_trabajados) + $sueldo1 - $sueldo) *
																 $resu_param[1]) / 100);

											}
										}else{

											$vlrtotpension=((($sueldo1)*$resu_param[1])/100);

										}

										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($idmaster,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,$con_sal,
															  $resu_param[0]);

										}

										if($bandera_pension_sm==0){
											$vlrpropension=round((((($sueldo_provision)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);

										}else{
											$vlrpropension=round($vlrtotpension);
											$bandera_pension_sm=0;
										}
									}
									else
									{

										$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + 														$valorfijo_pension;



										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($idmaster,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);

										}



										$provision_pen=$sueldo_provision+$licnoremuneradas;

										$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
										$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																				 $resu_param[1]);

									}
								}
								else
								{

									if(round($salario_diario) < round($salamin_dia))
									{

										if($sueldo_provision<=$salaminimo){

											$vlrtotpension=((($salamin_dia*($d_trabajados+$dias_totvacas[0]))*$resu_param[1])/100);
										}else{


											$vlrtotpension=((($sueldo1)*$resu_param[1])/100);
										}


										if($vlrtotpension >0)
										{
											$this->ins_prenomina_det($idmaster,4,($vlrtotpension+$valorfijo_pension),2,0,0,0,0,0,
															  $con_sal, $resu_param[0]);
											$vlrpropension = round($vlrtotpension);
										}
									}else{

										if($desc_licencinorem_pension==0){

											$vlrtotpension=((((($sueldo1)*$resu_param[2])/100)*$resu_param[1])/100) + $valorfijo_pension;
										}else{

											$vlrtotpension=((((($sueldo1-$licnoremuneradas)*$resu_param[2])/100)*$resu_param[1])/100) 
												+ $valorfijo_pension;
										}
										if($vlrtotpension >0){
											if($desc_licencinorem_pension==0){
												$provision_pen=$sueldo_provision+$licnoremuneradas;
											}else{
												$provision_pen=$sueldo_provision;
											}
											$this->ins_prenomina_det($idmaster,4,$vlrtotpension,2,0,0,0,0,0,$con_sal, $resu_param[0]);
											$vlrpropension=round((((($provision_pen)*$resu_param[2])/100) * $resu_param[1])/100); 
											$pension_vacas =$this->salud_vacaciones_periodo($dias_totvacas[0]*$valordia,$resu_param[2],
																					 $resu_param[1]);


										}
									}
								}	
								break;

							case 5://RETEFUENTE

								if($this->tiponom ==1)
								{
									if($dia_fin >15){

										$varias_pren=$this->prenominas_noliq($idempleado,$idmaster,$this->id_pago );

										$sueldo_mensual=$this->mensual(($sueldo_provision-$resultado_bonno+$varias_pren[0]),$idempleado,
																($valor_globalnosal[0]+ $vlr_salariales_per[1]));
										$valor_fondo=$this->calculo_fondo_soli($salaminimo,($sueldo_mensual[0]+$resultado_bonno),$tipo_contrato);
										$valor_rete=$this->calc_retefuente($sueldo_mensual[1],$idempleado,$tope_rentaexc,
																	$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,
																	$valor_fondo[0]);
										$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5);

										$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;

										if($valor_rete[0] >0){
											$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,
															  $porc_rentatrab);
										}
									}
								}else{
									$varias_pren=$this->prenominas_noliq($idempleado,$idmaster,$this->id_pago );

									$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);

									$valor_rete=$this->calc_retefuente($sueldo_provision+$dinero_pago_nosalarial+$vlr_salariales_per[1]+$varias_pren[1]-$resultado_bonno,$idempleado,$tope_rentaexc,
																$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,$valor_fondo[0]);
									$valorfijo_rete=$this->verificar_novedad_fija($idempleado,5);

									$valor_rete[0]=$valor_rete[0]+$valorfijo_rete;
									if($valor_rete[0] >0)
									{
										$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],$con_sal,$porc_rentatrab);
									}
								}
								break;

							case 6://FONDO SOLI

								if($this->tiponom ==1){
									if($dia_fin >15){
										$valor_fondo1=$this->proceso_fondo_soli($sueldo_provision,$idempleado,
																		 ($dinero_pago_nosalarial + $valor_globalnosal[0]+ 																				$vlr_salariales_per[1]),$salaminimo, $mulsede,$tipo_contrato);

										if($valor_fondo1 >0){
											$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
										}
									}else{
										$valorfijo_new=$this->verificar_novedad_fija($idempleado,6);

										$valor_fondo1=$valor_fondo1+$valorfijo_new;

										if($valor_fondo1 >0){
											$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal);
										}
									}
								}else{
									$valor_fondo=$this->calculo_fondo_soli($salaminimo,$sueldo_provision,$tipo_contrato);
									$valorfijo_new=$this->verificar_novedad_fija($idempleado,6);

									$valor_fondo1=$valor_fondo[0]+$valorfijo_new;
									if($valor_fondo1 >0)
									{
										$this->ins_prenomina_det($idmaster,6,$valor_fondo1,2,0,0,0,0,0,$con_sal,$valor_fondo[1]);
									}

								}	


								break;

							case 7://PRIMA DE SERVICIO

								if( $this->fecha_pci  <> '0000-00-00' or $this->fecha_pcf  <> '0000-00-00'){

									 
      $nm_select = "select sum(vtotal) from 
					rh_novedadnom where empleado = $idempleado and finicio between '$this->fecha_pci' and '$this->fecha_pcf' 
					and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                      $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



									if(!empty ($this->dsvp )){					
										$valorpm=$this->dsvp[0][0];
										$this->ins_prenomina_det($idmaster,7,$valorpm,1,0,0,0,0,0,$con_sal);
									}
								}
								break;	
						}
					}

					

					if($pagar1 == 4){
						$this->calcular_prima($idempleado, $prim_1, $idmaster, 7, $pagar1, $sueldo_provision ,$tip_sal, $resu_param[3], 
									   $fechaingreso, $tope_aux, $vlrtotalaux, $aux , $horas_total,$pay_auxilio,$salaminimo);


						 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$idmaster and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
						$prim_rete=$this->dsr[0][0];


						$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
													$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,$valor_fondo1,1);

						if($valor_rete[0] >0){
							$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
						}
					}
					if($pagar1 == 6){
						$feccesa=$this->calcular_int_cesa($idempleado,$idmaster,$interes_cesa_conf,$mulsede);
					}







					break;
				case 2:
					$this->calcular_prima($idempleado, $prim_1, $idmaster, 7, $pagar1,$sueldo_provision ,$tip_sal, $resu_param[3], 
								   $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$pay_auxilio,$salaminimo);
					$dinero_desc_empleado = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,4,$idmaster,2,$valordia);

					$dinero_desc_terceros = $this->nov_pago_dinero(3,0,$idempleado,$tiponomi,0,3,$idmaster,2,$valordia);

					 
      $nm_select = "select sum(vtotal) from 
			rh_novedadnom where empleado = $idempleado and finicio between '$this->finicial' and '$this->ffinal' 
			and novliquidada = 0 and novedad=7 group by empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvp = array();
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
                      $this->dsvp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvp = false;
          $this->dsvp_erro = $this->Db->ErrorMsg();
      } 
;



					if(!empty ($this->dsvp )){					
						$valorpm=$this->dsvp[0][0];
						$this->ins_prenomina_det($idmaster,7,$valorpm,1,0,0,0,0,0,2);
					}	


					 
      $nm_select = "select sum(valor) from rh_prenomina_detalle where idmaestro=$idmaster and id_novedad=7"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
					$prim_rete=$this->dsr[0][0];



					$valor_rete=$this->calc_retefuente($prim_rete,$idempleado,$tope_rentaexc,
												$vr_UVT,$liminf_retefuente,$porc_rentatrab,$idmaster,$valor_fondo1,1);

					if($valor_rete[0] >0)
					{
						$this->ins_prenomina_det($idmaster,5,$valor_rete[0],2,0,0,0,0,$valor_rete[1],0);
					}


					break;

				case 3://CESANTIAS


					$dias_cesa=$this->calcular_cesantias($idempleado, $cesa_1, $idmaster, 8, $pagar1,$sueldo_provision ,
												  $tip_sal, $resu_param[3], 
												  $fechaingreso, $tope_aux, $vlrtotalaux, $aux ,$horas_total,$salaminimo,
												  $pay_auxilio,$metodo_calc,$sede_emp);


					break;	

				case 5:
					$feccesa=$this->calcular_int_cesa($idempleado,$idmaster,$interes_cesa_conf,$mulsede);

					break;	

			}

			$var_dias_totnovnoremu = !empty($dias_totnovnoremu[0]) ? $dias_totnovnoremu[0] : 0;
			$var_dias_totnovincap = !empty($dias_totnovincap[0]) ? $dias_totnovincap[0] : 0;
			$var_dias_totnovremu = !empty($dias_totnovremu[0]) ? $dias_totnovremu[0] : 0;



			
     $nm_select ="UPDATE `rh_prenomina_maestro` SET `total_pagado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad NOT IN (7,8,10)),`total_descontado`=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 2),ibc=($sueldo_provision-$resultado_bonno),sueldo1=($sueldo1), dias_laborados = $d_trabajados , auxilio_transporte=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 2), labor_suplementaria=$horas_total, fecha_final='$this->ffinal',ent_arl=$clasearp, ent_eps=$ideps, ent_pen=$idpension,ent_caja=$idcaja,inca=$acc_ddinero_inca,vacasperiodo=($dias_totvacas[0]*$valordia), provision_salud = $vlrprosalud, provision_pension = $vlrpropension,provision_fondo_soli=$valor_fondo1, provision_lic=$total_licencia,dias_vacaciones=$dias_totvacas[0],pago_prima=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 7),pago_cesantias=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 8), dias_licremunerada=$var_dias_totnovremu,dias_licnoremuneradas=$var_dias_totnovnoremu,dias_incapacidad=$var_dias_totnovincap, pago_no_salarial=(select COALESCE(sum(ns.valor),0) from rh_prenomina_detalle as ns where ns.idmaestro=$idmaster  and ns.const_sal=2 and ns.bandera=1 and ns.id_novedad NOT IN (7,8,10)),pago_int_cesa=(select ROUND(COALESCE(SUM(`valor`),0),2) from rh_prenomina_detalle where `idmaestro` = $idmaster and bandera = 1 and id_novedad = 10),vacas_compensadas=($ddinero_p*$valordia),dias_cesantias=$dias_cesa, dia_sueldo_nominal=$valordia, fecha_cesantia='$feccesa',pagar_auxilio=$pay_auxilio,contratotipo=$tipo_contrato, tiporiesgo=$tip_riesgo, sueldo_actual=$sueldo_nominal, fecha_ingreso='$fechaingreso', contrato_dian=$tip_contrato_dian, tipo_minsalud=$tip_contrato_minsalud, multisede=$sede_emp, pila_operador = $pila_emp , porcion_bono=$resultado_bonno, vacas_salud=$salud_vacas, vacas_pension=$pension_vacas, cargo_empleado=$cargo_emp where id_t=$idmaster and empleado =$idempleado"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	
			$this->verificar_prenomina_cero($idmaster);

			$dias_nominal=0;
			$vlrprosalud=0;
			$vlrpropension=0;
			$var_dias_totnovnoremu=0;
			$var_dias_totnovincap=0;
			$var_dias_totnovremu=0;
			$ddinero_p=0;
			$sueldo1=0;
			$sueldo_provision=0;
			$acc_ddinero_inca=0;
			$dias_totvacas[0]=0;
			$dias_totvacas[1]=0;
			$var_dias_totnovincap=0;

			$sueldo=0;
			$dias_totnovremu[0]=0;
			$dias_totnovnoremu[0]=0;
			$acc_cant=0;
			$acc_ddinero=0;
			$valordia=0;
			$horas_total=0;
			$dinero_pago_salarial=0;
			$dias_cesa=0;
			$new_devengado_dia_pen=0;
			$new_devengado_dia_salud=0;
			$valor_fondo1=0;
			$dias_incapa_liq=0;
			$acc_cant_liq=0;
			$dias_nominal_new=0;
			$dinervacpagados=0;	
			$valorpm=0;	
			$pension_vacas=0;
			$salud_vacas=0;
			$todo_dev=0;
			$resultado_bonno=0;
		}
	}
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}
	
	 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_rh_pagos') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_empleados != $this->empleados || (isset($bFlagRead_empleados) && $bFlagRead_empleados)))
    {
        $this->ajax_return_values_empleados(true);
    }
    if (($original_empresa != $this->empresa || (isset($bFlagRead_empresa) && $bFlagRead_empresa)))
    {
        $this->ajax_return_values_empresa(true);
    }
    if (($original_fecha_pcf != $this->fecha_pcf || (isset($bFlagRead_fecha_pcf) && $bFlagRead_fecha_pcf)))
    {
        $this->ajax_return_values_fecha_pcf(true);
    }
    if (($original_fecha_pci != $this->fecha_pci || (isset($bFlagRead_fecha_pci) && $bFlagRead_fecha_pci)))
    {
        $this->ajax_return_values_fecha_pci(true);
    }
    if (($original_ffinal != $this->ffinal || (isset($bFlagRead_ffinal) && $bFlagRead_ffinal)))
    {
        $this->ajax_return_values_ffinal(true);
    }
    if (($original_finicial != $this->finicial || (isset($bFlagRead_finicial) && $bFlagRead_finicial)))
    {
        $this->ajax_return_values_finicial(true);
    }
    if (($original_id_pago != $this->id_pago || (isset($bFlagRead_id_pago) && $bFlagRead_id_pago)))
    {
        $this->ajax_return_values_id_pago(true);
    }
    if (($original_pagar != $this->pagar || (isset($bFlagRead_pagar) && $bFlagRead_pagar)))
    {
        $this->ajax_return_values_pagar(true);
    }
    if (($original_prenominas_ante != $this->prenominas_ante || (isset($bFlagRead_prenominas_ante) && $bFlagRead_prenominas_ante)))
    {
        $this->ajax_return_values_prenominas_ante(true);
    }
    if (($original_tiponom != $this->tiponom || (isset($bFlagRead_tiponom) && $bFlagRead_tiponom)))
    {
        $this->ajax_return_values_tiponom(true);
    }
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
          $this->Campos_Mens_erro = ""; 
          $this->nmgp_opc_ant = $salva_opcao ; 
          if ($salva_opcao == "incluir") 
          { 
              $GLOBALS["erro_incl"] = 1; 
          }
          if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "excluir") 
          {
              $this->nmgp_opcao = "nada"; 
          } 
          $this->sc_evento = ""; 
          $this->NM_rollback_db(); 
          return; 
      }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['parms'] = "id_pago?#?$this->id_pago?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_pago = null === $this->id_pago ? null : substr($this->Db->qstr($this->id_pago), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_pago)) 
          { 
              $this->nmgp_opcao = "inicio"; 
          } 
          else 
          { 
              $this->nmgp_opcao = "igual"; 
          } 
      } 
      if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) 
      { 
          $this->nmgp_opcao = "inicio";
      } 
      if ($this->nmgp_opcao != "nada" && (trim($this->id_pago) == "")) 
      { 
          if ($this->nmgp_opcao == "avanca")  
          { 
              $this->nmgp_opcao = "final"; 
          } 
          elseif ($this->nmgp_opcao != "novo")
          { 
              $this->nmgp_opcao = "inicio"; 
          } 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("");
      if (substr(strtolower($sc_where), 0, 5) == "where")
      {
          $sc_where  = substr($sc_where , 5);
      }
      if (!empty($sc_where))
      {
          $sc_where = " where " . $sc_where . " ";
      }
      if ('' != $sc_where_filter)
      {
          $sc_where = ('' != $sc_where) ? $sc_where . ' and (' . $sc_where_filter . ')' : ' where ' . $sc_where_filter;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_rh_pagos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'] = $qt_geral_reg_form_rh_pagos_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_pago))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_pago < $this->id_pago "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_pago < $this->id_pago "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_pago < $this->id_pago "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_pago < $this->id_pago "; 
              }
              else  
              {
                  $Key_Where = "id_pago < $this->id_pago "; 
              }
              $Where_Start = (empty($sc_where)) ? " where " . $Key_Where :  $sc_where . " and (" . $Key_Where . ")";
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $Where_Start; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rt = $this->Db->Execute($nmgp_select) ; 
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
              { 
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit ; 
              }  
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_rh_pagos_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] > $qt_geral_reg_form_rh_pagos_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = $qt_geral_reg_form_rh_pagos_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = $qt_geral_reg_form_rh_pagos_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_rh_pagos_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_pago, str_replace (convert(char(10),femision,102), '.', '-') + ' ' + convert(char(8),femision,20), str_replace (convert(char(10),finicial,102), '.', '-') + ' ' + convert(char(8),finicial,20), str_replace (convert(char(10),ffinal,102), '.', '-') + ' ' + convert(char(8),ffinal,20), liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, str_replace (convert(char(10),fecha_pci,102), '.', '-') + ' ' + convert(char(8),fecha_pci,20), str_replace (convert(char(10),fecha_pcf,102), '.', '-') + ' ' + convert(char(8),fecha_pcf,20), usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_pago, convert(char(23),femision,121), convert(char(23),finicial,121), convert(char(23),ffinal,121), liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, convert(char(23),fecha_pci,121), convert(char(23),fecha_pcf,121), usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_pago, femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_pago, EXTEND(femision, YEAR TO DAY), EXTEND(finicial, YEAR TO DAY), EXTEND(ffinal, YEAR TO DAY), liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, EXTEND(fecha_pci, YEAR TO DAY), EXTEND(fecha_pcf, YEAR TO DAY), usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_pago, femision, finicial, ffinal, liquidado, tiponom, empresa, empleados, pagar, diaslaborados, cont_previa, pagada, provisionada, prenominas_ante, fecha_pci, fecha_pcf, usuario, email_enviado, observacion, tipo_linea_subcentro, subcentro from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_pago = $this->id_pago"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_pago = $this->id_pago"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_pago = $this->id_pago"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_pago = $this->id_pago"; 
              }  
              else  
              {
                  $aWhere[] = "id_pago = $this->id_pago"; 
              }  
              if (!empty($sc_where_filter))  
              {
                  $teste_select = $nmgp_select . $this->returnWhere($aWhere);
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $teste_select; 
                  $rs = $this->Db->Execute($teste_select); 
                  if ($rs->EOF)
                  {
                     $aWhere = array($sc_where_filter);
                  }  
                  $rs->Close(); 
              }  
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_pago";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start']) ;  
              } 
          } 
          if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_nfnd_extr'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($rs->EOF) 
          { 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter'] = true;
                  return; 
              }
              if ($this->nmgp_botoes['insert'] != "on")
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
              }
              $this->nmgp_opcao = "novo"; 
              $this->nm_flag_saida_novo = "S"; 
              $rs->Close(); 
              if ($this->aba_iframe)
              {
                  $this->NM_ajax_info['buttonDisplay']['exit'] = $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd_extr']); 
              $this->nmgp_opcao = "novo"; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->id_pago = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_pago'] = $this->id_pago;
              $this->femision = $rs->fields[1] ; 
              $this->nmgp_dados_select['femision'] = $this->femision;
              $this->finicial = $rs->fields[2] ; 
              $this->nmgp_dados_select['finicial'] = $this->finicial;
              $this->ffinal = $rs->fields[3] ; 
              $this->nmgp_dados_select['ffinal'] = $this->ffinal;
              $this->liquidado = $rs->fields[4] ; 
              $this->nmgp_dados_select['liquidado'] = $this->liquidado;
              $this->tiponom = $rs->fields[5] ; 
              $this->nmgp_dados_select['tiponom'] = $this->tiponom;
              $this->empresa = $rs->fields[6] ; 
              $this->nmgp_dados_select['empresa'] = $this->empresa;
              $this->empleados = $rs->fields[7] ; 
              $this->nmgp_dados_select['empleados'] = $this->empleados;
              $this->pagar = $rs->fields[8] ; 
              $this->nmgp_dados_select['pagar'] = $this->pagar;
              $this->diaslaborados = $rs->fields[9] ; 
              $this->nmgp_dados_select['diaslaborados'] = $this->diaslaborados;
              $this->cont_previa = $rs->fields[10] ; 
              $this->nmgp_dados_select['cont_previa'] = $this->cont_previa;
              $this->pagada = $rs->fields[11] ; 
              $this->nmgp_dados_select['pagada'] = $this->pagada;
              $this->provisionada = $rs->fields[12] ; 
              $this->nmgp_dados_select['provisionada'] = $this->provisionada;
              $this->prenominas_ante = $rs->fields[13] ; 
              $this->nmgp_dados_select['prenominas_ante'] = $this->prenominas_ante;
              $this->fecha_pci = $rs->fields[14] ; 
              $this->nmgp_dados_select['fecha_pci'] = $this->fecha_pci;
              $this->fecha_pcf = $rs->fields[15] ; 
              $this->nmgp_dados_select['fecha_pcf'] = $this->fecha_pcf;
              $this->usuario = $rs->fields[16] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->email_enviado = $rs->fields[17] ; 
              $this->nmgp_dados_select['email_enviado'] = $this->email_enviado;
              $this->observacion = $rs->fields[18] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->tipo_linea_subcentro = $rs->fields[19] ; 
              $this->nmgp_dados_select['tipo_linea_subcentro'] = $this->tipo_linea_subcentro;
              $this->subcentro = $rs->fields[20] ; 
              $this->nmgp_dados_select['subcentro'] = $this->subcentro;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_pago = (string)$this->id_pago; 
              $this->tiponom = (string)$this->tiponom; 
              $this->empresa = (string)$this->empresa; 
              $this->pagar = (string)$this->pagar; 
              $this->diaslaborados = (string)$this->diaslaborados; 
              $this->cont_previa = (string)$this->cont_previa; 
              $this->pagada = (string)$this->pagada; 
              $this->provisionada = (string)$this->provisionada; 
              $this->email_enviado = (string)$this->email_enviado; 
              $this->tipo_linea_subcentro = (string)$this->tipo_linea_subcentro; 
              $this->subcentro = (string)$this->subcentro; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['parms'] = "id_pago?#?$this->id_pago?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] < $qt_geral_reg_form_rh_pagos_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao']   = '';
          }
      } 
      if ($this->nmgp_opcao == "novo" || $this->nmgp_opcao == "refresh_insert") 
      { 
          $this->sc_evento_old = $this->sc_evento;
          $this->sc_evento = "novo";
          if ('refresh_insert' == $this->nmgp_opcao)
          {
              $this->nmgp_opcao = 'novo';
          }
          else
          {
              $this->nm_formatar_campos();
              $this->id_pago = "";  
              $this->nmgp_dados_form["id_pago"] = $this->id_pago;
              $this->femision =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["femision"] = $this->femision;
              $this->finicial = "";  
              $this->finicial_hora = "" ;  
              $this->nmgp_dados_form["finicial"] = $this->finicial;
              $this->ffinal = "";  
              $this->ffinal_hora = "" ;  
              $this->nmgp_dados_form["ffinal"] = $this->ffinal;
              $this->liquidado = "";  
              $this->nmgp_dados_form["liquidado"] = $this->liquidado;
              $this->tiponom = "";  
              $this->nmgp_dados_form["tiponom"] = $this->tiponom;
              $this->empresa = "0";  
              $this->nmgp_dados_form["empresa"] = $this->empresa;
              $this->empleados = "";  
              $this->nmgp_dados_form["empleados"] = $this->empleados;
              $this->pagar = "";  
              $this->nmgp_dados_form["pagar"] = $this->pagar;
              $this->diaslaborados = "";  
              $this->nmgp_dados_form["diaslaborados"] = $this->diaslaborados;
              $this->cont_previa = "";  
              $this->nmgp_dados_form["cont_previa"] = $this->cont_previa;
              $this->pagada = "";  
              $this->nmgp_dados_form["pagada"] = $this->pagada;
              $this->provisionada = "";  
              $this->nmgp_dados_form["provisionada"] = $this->provisionada;
              $this->prenominas_ante = "";  
              $this->nmgp_dados_form["prenominas_ante"] = $this->prenominas_ante;
              $this->fecha_pci = "0000-00-00";  
              $this->fecha_pci_hora = "" ;  
              $this->nmgp_dados_form["fecha_pci"] = $this->fecha_pci;
              $this->fecha_pcf = "0000-00-00";  
              $this->fecha_pcf_hora = "" ;  
              $this->nmgp_dados_form["fecha_pcf"] = $this->fecha_pcf;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->email_enviado = "";  
              $this->nmgp_dados_form["email_enviado"] = $this->email_enviado;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->tipo_linea_subcentro = "";  
              $this->nmgp_dados_form["tipo_linea_subcentro"] = $this->tipo_linea_subcentro;
              $this->subcentro = "0";  
              $this->nmgp_dados_form["subcentro"] = $this->subcentro;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
      }  
//
//
//-- 
      if ($this->nmgp_opcao != "novo") 
      {
      }
      if (!isset($this->nmgp_refresh_fields)) 
      { 
          $this->nm_proc_onload();
      }
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " where id_pago < $this->id_pago" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_pago = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
         $rs->Close();  
         $this->nmgp_opcao = "igual";  
         return ;  
     } 
     else 
     { 
        $this->nmgp_opcao = "inicio";  
        $rs->Close();  
        return ; 
     } 
   } 
// 
//-- 
   function nm_db_avanca($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " where id_pago > $this->id_pago" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_pago = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
         $rs->Close();  
         $this->nmgp_opcao = "igual";  
         return ;  
     } 
     else 
     { 
        $this->nmgp_opcao = "final";  
        $rs->Close();  
        return ; 
     } 
   } 
// 
//-- 
   function nm_db_inicio($str_where_param = '') 
   {   
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela; 
     $rs = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela);
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if ($rs->fields[0] == 0) 
     { 
         $this->nmgp_opcao = "novo"; 
         $this->nm_flag_saida_novo = "S"; 
         $rs->Close(); 
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return;
     }
     $str_where_filter = ('' != $str_where_param) ? ' where ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter']))
         { 
             $rs->Close();  
             return ; 
         } 
         $this->nm_flag_saida_novo = "S"; 
         $this->nmgp_opcao = "novo";  
         $rs->Close();  
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return ; 
     } 
     $this->id_pago = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
     $rs->Close();  
     $this->nmgp_opcao = "igual";  
     return ;  
   } 
// 
//-- 
   function nm_db_final($str_where_param = '') 
   { 
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' where ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_pago) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         $this->nm_flag_saida_novo = "S"; 
         $this->nmgp_opcao = "novo";  
         $rs->Close();  
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return ; 
     } 
     $this->id_pago = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
     $rs->Close();  
     $this->nmgp_opcao = "igual";  
     return ;  
   } 
// 
   function NM_gera_log_key($evt) 
   {
       $this->SC_log_arr = array();
       $this->SC_log_atv = true;
       if ($evt == "incluir")
       {
           $this->SC_log_evt = "insert";
       }
       if ($evt == "alterar")
       {
           $this->SC_log_evt = "update";
       }
       if ($evt == "excluir")
       {
           $this->SC_log_evt = "delete";
       }
       $this->SC_log_arr['keys']['id_pago'] =  $this->id_pago;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dados_select'];
           $this->SC_log_arr['fields']['femision']['0'] =  $nmgp_dados_select['femision'];
           $this->SC_log_arr['fields']['finicial']['0'] =  $nmgp_dados_select['finicial'];
           $this->SC_log_arr['fields']['ffinal']['0'] =  $nmgp_dados_select['ffinal'];
           $this->SC_log_arr['fields']['liquidado']['0'] =  $nmgp_dados_select['liquidado'];
           $this->SC_log_arr['fields']['tiponom']['0'] =  $nmgp_dados_select['tiponom'];
           $this->SC_log_arr['fields']['empresa']['0'] =  $nmgp_dados_select['empresa'];
           $this->SC_log_arr['fields']['empleados']['0'] =  $nmgp_dados_select['empleados'];
           $this->SC_log_arr['fields']['pagar']['0'] =  $nmgp_dados_select['pagar'];
           $this->SC_log_arr['fields']['diaslaborados']['0'] =  $nmgp_dados_select['diaslaborados'];
           $this->SC_log_arr['fields']['cont_previa']['0'] =  $nmgp_dados_select['cont_previa'];
           $this->SC_log_arr['fields']['pagada']['0'] =  $nmgp_dados_select['pagada'];
           $this->SC_log_arr['fields']['provisionada']['0'] =  $nmgp_dados_select['provisionada'];
           $this->SC_log_arr['fields']['prenominas_ante']['0'] =  $nmgp_dados_select['prenominas_ante'];
           $this->SC_log_arr['fields']['fecha_pci']['0'] =  $nmgp_dados_select['fecha_pci'];
           $this->SC_log_arr['fields']['fecha_pcf']['0'] =  $nmgp_dados_select['fecha_pcf'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['email_enviado']['0'] =  $nmgp_dados_select['email_enviado'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['tipo_linea_subcentro']['0'] =  $nmgp_dados_select['tipo_linea_subcentro'];
           $this->SC_log_arr['fields']['subcentro']['0'] =  $nmgp_dados_select['subcentro'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['femision']['1'] =  $this->femision;
       $this->SC_log_arr['fields']['finicial']['1'] =  $this->finicial;
       $this->SC_log_arr['fields']['ffinal']['1'] =  $this->ffinal;
       $this->SC_log_arr['fields']['liquidado']['1'] =  $this->liquidado;
       $this->SC_log_arr['fields']['tiponom']['1'] =  $this->tiponom;
       $this->SC_log_arr['fields']['empresa']['1'] =  $this->empresa;
       $this->SC_log_arr['fields']['empleados']['1'] =  $this->empleados;
       $this->SC_log_arr['fields']['pagar']['1'] =  $this->pagar;
       $this->SC_log_arr['fields']['diaslaborados']['1'] =  $this->diaslaborados;
       $this->SC_log_arr['fields']['cont_previa']['1'] =  $this->cont_previa;
       $this->SC_log_arr['fields']['pagada']['1'] =  $this->pagada;
       $this->SC_log_arr['fields']['provisionada']['1'] =  $this->provisionada;
       $this->SC_log_arr['fields']['prenominas_ante']['1'] =  $this->prenominas_ante;
       $this->SC_log_arr['fields']['fecha_pci']['1'] =  $this->fecha_pci;
       $this->SC_log_arr['fields']['fecha_pcf']['1'] =  $this->fecha_pcf;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['email_enviado']['1'] =  $this->email_enviado;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['tipo_linea_subcentro']['1'] =  $this->tipo_linea_subcentro;
       $this->SC_log_arr['fields']['subcentro']['1'] =  $this->subcentro;
   }
// 
   function NM_gera_log_compress() 
   {
       foreach ($this->SC_log_arr['fields'] as $fild => $data_f)
       {
           if ($data_f[0] == $data_f[1] || ($data_f[0] == "" && $data_f[1] == "null"))
           {
               unset($this->SC_log_arr['fields'][$fild]);
           }
       }
   }
// 
   function NM_gera_log_output() 
   {
       $Log_output = "";
       $prim_delim = "";
       $Log_labels = array();
       $Log_labels['femision'] =  "Fecha de Generación";
       $Log_labels['finicial'] =  "Periodo de:";
       $Log_labels['ffinal'] =  "Al:";
       $Log_labels['liquidado'] =  "Liquidado";
       $Log_labels['tiponom'] =  "Forma de Pago";
       $Log_labels['empresa'] =  "Linea de Negocio";
       $Log_labels['empleados'] =  "Empleados";
       $Log_labels['pagar'] =  "Concepto a pagar";
       $Log_labels['diaslaborados'] =  "Días a liquidar";
       $Log_labels['cont_previa'] =  "Cont Previa";
       $Log_labels['pagada'] =  "Pagada";
       $Log_labels['provisionada'] =  "Provisionada";
       $Log_labels['prenominas_ante'] =  "SELECCIONAR PRENOMINA NO LIQUIDADA PARA TENER EN CUENTA EN LA OPERACION (OPCIONAL)";
       $Log_labels['fecha_pci'] =  "Fecha inicial Prima / Cesantias";
       $Log_labels['fecha_pcf'] =  "Fecha final Prima / Cesantias";
       $Log_labels['usuario'] =  "Usuario";
       $Log_labels['email_enviado'] =  "Email Enviado";
       $Log_labels['observacion'] =  "Observación";
       $Log_labels['tipo_linea_subcentro'] =  "Prenomina por:";
       $Log_labels['subcentro'] =  "Subcentro";
       foreach ($this->SC_log_arr as $type => $dats)
       {
           if ($type == "keys")
           {
               $Log_output .= "--> keys <-- ";
               foreach ($dats as $key => $data)
               {
                   $Log_output .=  $prim_delim . $key . " : " . $data;
                   $prim_delim  = "||";
               }
           }
           if ($type == "fields")
           {
               $Log_output .= $prim_delim . "--> fields <-- ";
               $prim_delim = "";
               if (empty($dats) && $this->SC_log_evt == "update")
               {
                   return;
               }
               foreach ($dats as $key => $data)
               {
                   foreach ($data as $tp => $val)
                   {
                      $tpok = ($tp == 0) ? " (old) " : " (new) ";
                      $Log_output .= $prim_delim . $key . $tpok . " : " . $val;
                      $prim_delim  = "||";
                   }
                   $Log_output .= $prim_delim . $key . " (label) " . " : " . $Log_labels[$key];
               }
           }
       }
       $this->NM_gera_log_insert("Scriptcase", $this->SC_log_evt, $Log_output);
   }
   function NM_gera_nav_page() 
   {
       $this->SC_nav_page = "";
       $Arr_result        = array();
       $Ind_result        = 0;
       $Reg_Page   = 1;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['reg_start'] + 1;
       $rec_fim    = ($rec_fim > $rec_tot) ? $rec_tot : $rec_fim;
       if ($rec_tot == 0)
       {
           return;
       }
       $Qtd_Pages  = ceil($rec_tot / $Reg_Page);
       $Page_Atu   = ceil($rec_fim / $Reg_Page);
       $Link_ini   = 1;
       if ($Page_Atu > $Max_link)
       {
           $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
       }
       elseif ($Page_Atu > $Mid_link)
       {
           $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
       }
       if (($Qtd_Pages - $Link_ini) < $Max_link)
       {
           $Link_ini = ($Qtd_Pages - $Max_link) + 1;
       }
       if ($Link_ini < 1)
       {
           $Link_ini = 1;
       }
       for ($x = 0; $x < $Max_link && $Link_ini <= $Qtd_Pages; $x++)
       {
           $rec = (($Link_ini - 1) * $Reg_Page) + 1;
           if ($Link_ini == $Page_Atu)
           {
               $Arr_result[$Ind_result] = '<span class="scFormToolbarNavOpen" style="vertical-align: middle;">' . $Link_ini . '</span>';
           }
           else
           {
               $Arr_result[$Ind_result] = '<a class="scFormToolbarNav" style="vertical-align: middle;" href="javascript: nm_navpage(' . $rec . ')">' . $Link_ini . '</a>';
           }
           $Link_ini++;
           $Ind_result++;
           if (($x + 1) < $Max_link && $Link_ini <= $Qtd_Pages && '' != $this->Ini->Str_toolbarnav_separator && @is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator))
           {
               $Arr_result[$Ind_result] = '<img src="' . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator . '" align="absmiddle" style="vertical-align: middle;">';
               $Ind_result++;
           }
       }
       if ($_SESSION['scriptcase']['reg_conf']['css_dir'] == "RTL")
       {
           krsort($Arr_result);
       }
       foreach ($Arr_result as $Ind_result => $Lin_result)
       {
           $this->SC_nav_page .= $Lin_result;
       }
   }
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function calc_deducciones($id_empleado, $sueldo1, $fecha_ini, $UVT)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT valor_mensual, tope FROM rh_deducciones WHERE empleado = $id_empleado AND YEAR(deduccion_year) = YEAR('$fecha_ini')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_deduccion = array();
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
                      $this->ds_deduccion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_deduccion = false;
          $this->ds_deduccion_erro = $this->Db->ErrorMsg();
      } 
;



$cont = count($this->ds_deduccion );

if(!empty ($this->ds_deduccion )){
	for($t=0;$t<$cont;$t++){
		$valor_mes = $this->ds_deduccion[$t][0];
		$tope  = $this->ds_deduccion[$t][1];

		if($tope==6){
			$valor_mes=$sueldo1;
		}
		$valor_UVT = $valor_mes/$UVT;

		 
      $nm_select = "SELECT a.uvt, a.porc_ingreso_tope FROM rh_materia_trib a WHERE a.id = $tope"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_topes = array();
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
                      $this->ds_topes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_topes = false;
          $this->ds_topes_erro = $this->Db->ErrorMsg();
      } 
;
		$tope_UVT = $this->ds_topes[0][0];
		$tope_por = $this->ds_topes[0][1];
		$tope_salario = ($sueldo1*$tope_por)/100;
		
		
		if($tope_UVT != 0){
			if($valor_UVT > $tope_UVT)
				$deduccion_UVT = $tope_UVT;
			else
				$deduccion_UVT = $valor_UVT;
		}else{
			$deduccion_UVT = $valor_UVT;
		}

		if($tope_salario != 0){
			if($valor_mes > $tope_salario)
				$deduccion_p_UVT = $tope_salario/$UVT;
			else
				$deduccion_p_UVT = $valor_mes/$UVT;
		}else{
			$deduccion_p_UVT = $valor_mes/$UVT;
		}

		if($deduccion_UVT <= $deduccion_p_UVT)
			$max_deduccion[$t] = $deduccion_UVT*$UVT;
		else
			$max_deduccion[$t] = $deduccion_p_UVT*$UVT;

	}

	$sum_deducciones = array_sum($max_deduccion);
}else{
	$sum_deducciones=0;
}

return $sum_deducciones;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calc_materia_trib($dsliq, $ent_renta, $UVT, $tope_uvt_renta=0, $salario_ing)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro']='off';
 
      $nm_select = "select porc_ingreso_tope from rh_materia_trib where fijo=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_trib = array();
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
                      $this->ds_trib[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_trib = false;
          $this->ds_trib_erro = $this->Db->ErrorMsg();
      } 
;
$tope_ingreso_mes=$this->ds_trib[0][0];

$valor_tope_excenta=$UVT*$tope_uvt_renta;

$tope_parametros_fijo=($salario_ing*$tope_ingreso_mes)/100;
	 
      $nm_select = "SELECT
					  t.`tope_rentaexcenta`,
					  (select uvt from rh_materia_trib where id=t.tope_rentaexcenta) uvt_nov ,
					  (select COALESCE(SUM(VALOR),0) from rh_prenomina_detalle where bandera=2 and 
					  Upper(idmaestro) in ($dsliq)  and id_novedad=t.idnovedades) vlr,
					  (select fijo from rh_materia_trib where id=t.tope_rentaexcenta) uvt_fija 
					  FROM
					  (select idnovedades,`tope_rentaexcenta` from rh_novedades where renta_excenta=$ent_renta 
					  and tipo_descuento=3 ) t
					  having vlr >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_nov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nov = false;
          $this->ds_nov_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty ($this->ds_nov )){
			$contar_r=count($this->ds_nov );
			for($r=0;$r<$contar_r;$r++){
				$vlr_tope_uvt_novedad=$this->ds_nov[$r][1]*$UVT;
				$vr_nov=$this->ds_nov[$r][2];
				
				 
				$parametro_fijo=$this->ds_nov[$r][3]; 
				$tope_param=$this->ds_nov[$r][0];
				if($tope_param!=0){
					if($parametro_fijo==0 ){
						if($vr_nov > $vlr_tope_uvt_novedad)
							$vr_nov=$vlr_tope_uvt_novedad;
					}else{
						$vlr_param_fijo=$vlr_param_fijo+$vr_nov;
						if($vlr_param_fijo > $tope_parametros_fijo)
							$vr_nov= $tope_parametros_fijo;
					}
				}
				$vrl_total_novexc=$vrl_total_novexc+$vr_nov;
				
				
					
			}
			
		
	if($tope_param!=0){	
		if($vrl_total_novexc >$valor_tope_excenta)
			$TotalRentaExt=$valor_tope_excenta;
		else	
			$TotalRentaExt=$vrl_total_novexc;
		}
	else{
			$TotalRentaExt=$vrl_total_novexc;
		}
}
else{
		$TotalRentaExt=0;
	}

return $TotalRentaExt;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calc_retefuente($sueldo_ent, $empleado, $tope_excenta, $UVT, $limiteInf_UVT, $porcrentatrab, $iden_master, $fdo_soli, $no_salario=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$date_f = strtotime($this->ffinal );
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);



$salario_UVT = $sueldo_ent/$UVT;


$valor_tope_excenta=$tope_excenta*$UVT;

$TotalRentaExt=0;
$TotalDedEmpleado=0;
$TotalNoconsRenta=0;



if($salario_UVT < $limiteInf_UVT){

	$retefinalsalario=0;
	$BaseGravable=0;

}else{


	 
      $nm_select = "select id_t from rh_prenomina_maestro where empleado = $empleado and  idpago  IN (select id_pago from         rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f ) "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_liq = false;
          $this->ds_liq_erro = $this->Db->ErrorMsg();
      } 
; 

	if(!empty ($this->ds_liq )){

		$contarlos=count($this->ds_liq );

		for($l=0;$l<$contarlos;$l++){

			$vectorliq[$l]=$this->ds_liq[$l][0];

		}


		array_push($vectorliq, $iden_master);


		$id_ent = implode(",", $vectorliq);


		if($no_salario==0){

			$TotalRentaExt=$this->calc_materia_trib("$id_ent",1,$UVT,$tope_excenta,$sueldo_ent);




			$TotalDedEmpleado=$this->calc_deducciones($empleado,$sueldo_ent,$this->ffinal ,$UVT);




			$TotalNoconsRenta=$this->calc_materia_trib("$id_ent",3,$UVT,0,$sueldo_ent)+$fdo_soli;

		}
	}else{
		if($no_salario==0){

			$TotalRentaExt=$this->calc_materia_trib("$iden_master",1,$UVT,$tope_excenta,$sueldo_ent);




			$TotalDedEmpleado=$this->calc_deducciones($empleado,$sueldo_ent,$this->ffinal ,$UVT);




			$TotalNoconsRenta=$this->calc_materia_trib("$iden_master",3,$UVT,0,$sueldo_ent)+$fdo_soli;

		}

	}




	$Base=$sueldo_ent-$TotalNoconsRenta-$TotalRentaExt-$TotalDedEmpleado;


	$RentaEx = ($Base * $porcrentatrab)/100;

	if(($RentaEx-$valor_tope_excenta) > 0 ){
		$RentaEx = $valor_tope_excenta;
	}

	$BaseGravable = $Base - $RentaEx;

	$BaseGravableUVT = ($BaseGravable/$UVT);

	



	


	 
      $nm_select = "select * from rh_art383 where rangoini <= $BaseGravableUVT and rangofin >=$BaseGravableUVT"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds21 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds21[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds21 = false;
          $this->ds21_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->ds21 )){
		$tarifa=$this->ds21[0][3]; 
		$fact_base =$this->ds21[0][1]; 
		$fact_tarifa =$this->ds21[0][4]; 
	}else{
		$tarifa=0;
		$fact_base=0;
		$fact_tarifa=0;
	}

	$reteart=((($BaseGravableUVT-$fact_base)*$tarifa+$fact_tarifa)*$UVT);




	

	$retefinalsalario=ceil($reteart/1000)*1000;



}

return array ($retefinalsalario,$BaseGravable);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calcular_cesantias($idt_empleado, $prim, $idmaestro, $idnov, $pagar_1, $suel1, $tiposalario, $contrato, $fingreso, $tope_aux, $pago_auxilio, $sub_transp, $labor_sup, $smlv_vig, $pay_auxt, $met_cal, $sede_emp)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  


$dias_acum_vac=0;
$dias_acum_inca=0;
$vlr_aux_prima=0;
$vlr_salario_mes=0;
$dias_acum_mes=0;
$horas_suplementarias=0;
$subsidio_transporte=0;
$dias_acum_licno=0;
$vlrmult=$prim/100;
$m=0;
$valor_incapacidad=0;
$base_con_aux=0;
$fin_cesa=0;


$p_mes1=0;
$p_mes=0;
$promedio_sin_aux=0;
$p_dias=0;
$p_dias1=0;
$p_mes1p=0;
$p_diasp=0;
$p_mes_sup=0;
$promedio_sal=0;
$promedio_labor=0;
$p_horas=0;
$p_diashoras=0;
$p_varia_final=0;
$p_varia_tres=0;
$bandera_var=0;
$p_varia_horas=0;
$p_varia_mesfinal=0;
$p_varia_tres_sal=0;
$p_varia_tres_horas=0;
$num_mult=0;
$p_dias_new=0;
$p_mes_sup1=0;
$valorfijo_cesa=0;

 
      $nm_select = "select prima_minimo from empleados where id_t=$idt_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnew = array();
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
                      $this->dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnew = false;
          $this->dsnew_erro = $this->Db->ErrorMsg();
      } 
;
$psm=$this->dsnew[0][0];

if($this->prenominas_ante   != ''){
	$cadena= " or idpago IN ($this->prenominas_ante )";
}else{
	$cadena=' ';
}

switch($pagar_1){
	case 3: 

		$date1 = strtotime($this->finicial );
		$date_fin1 = strtotime($this->ffinal );	
		if ((strtotime($fingreso) >=$date1) and (strtotime($fingreso) <=$date_fin1)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$this->ffinal ;

		}else{
			$fini_operacion=$this->finicial ;
			$ffin_operacion=$this->ffinal ;

		}

		break;


}

if($pagar_1 > 1 and $contrato!=1){


	 
      $nm_select = "SELECT id_t, pago_cesantias
				FROM 
					rh_prenomina_maestro as c
				WHERE
					c.empleado=$idt_empleado
					and c.ibc = 0 AND c.pago_cesantias >0 AND 
					(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  
					and `ffinal`>='$fini_operacion' 
					and `ffinal`<='$ffin_operacion'))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscesn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscesn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscesn = false;
          $this->dscesn_erro = $this->Db->ErrorMsg();
      } 
;

	if(empty($this->dscesn )){

		 
      $nm_select = "SELECT 
	COALESCE(GROUP_CONCAT(DISTINCT pre_reemplazada),0)
	FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND pre_reemplazada >1

AND
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
		if($this->dsr[0][0] != 0){

			$cadena_remplazo=$this->dsr[0][0];

			$remp= "AND c.id_t NOT IN ($cadena_remplazo)";	
		}else{
			$remp=' ';
		}





		 
      $nm_select = "SELECT (sum(c.ibc)-sum(c.labor_suplementaria)-sum(inca) + (sum(dias_incapacidad*dia_sueldo_nominal))),
sum(c.auxilio_transporte),
sum(c.labor_suplementaria),
SUM(c.dias_laborados)/30, 
(sum(c.sueldo1)/(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad-c.dias_licnoremuneradas))),((sum(c.sueldo1)+sum(c.auxilio_transporte))/(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad-c.dias_licnoremuneradas)/30)),
(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad+c.dias_licnoremuneradas)) as d1,
c.id_t,
COALESCE(SUM(pago_prima),0),
fecha_final,
(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad)) as d4,
COALESCE(sum(c.dias_licnoremuneradas),0) as vlr_licno,
((COALESCE(sum(c.ibc),0) - COALESCE(sum(c.labor_suplementaria),0) )  / 
(COALESCE(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+
c.dias_incapacidad+c.dias_licnoremuneradas),0)))
as dia_lab,
COALESCE(sum(c.vacas_compensadas),0) as vlr_vacas_comp
FROM 
rh_prenomina_maestro as c
WHERE
c.empleado=$idt_empleado
$remp
and c.ibc > 0 and 
(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and `ffinal`<='$ffin_operacion') $cadena )
group by YEAR(c.fecha_final),MONTH(c.fecha_final)  order by c.id_t DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_summes = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_summes[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_summes = false;
          $this->ds_summes_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds_summes )){


			$p=count($this->ds_summes );

			for($d=0;$d<$p;$d++){
				$p_dias1=$p_dias1+$this->ds_summes[$d][6];
				$p_dias_new=$p_dias_new+$this->ds_summes[$d][10];
			}

			if($tiposalario==1){

				$p_varia_mesfinal=round((($this->ds_summes[0][0])/
										 $this->ds_summes[0][10])*30);



				$p_dias=$this->ds_summes[0][6];
				$p_varia_final=$p_varia_mesfinal+$p_varia_horas;



				

				$contar_periodo=count($this->ds_summes );

				if($contar_periodo < 3)
					$c_per=$contar_periodo;
				else
					$c_per=3;

				for($v=0;$v<$c_per;$v++){
					$p_varia_tres_sal=round((($this->ds_summes[$v][0])/
											 $this->ds_summes[$v][10])*30);



					$p_varia_tres=$p_varia_tres_sal+$p_varia_tres_horas;


					if($p_varia_final != $p_varia_tres){
						$bandera_var=1;
					}
				}
				if($bandera_var==1 or $met_cal==1){


					$p_dias=0;
					$p_dias_new=0;
					for($t=0;$t<$p;$t++){
						$p_mes1=$p_mes1+($this->ds_summes[$t][0]);
						$p_mes_sup=$p_mes_sup+$this->ds_summes[$t][2];
						$p_dias=$p_dias+$this->ds_summes[$t][6];
						$p_dias_new=$p_dias_new+$this->ds_summes[$t][10];

					}

					$promedio_sal=round(($p_mes1/$p_dias_new)*30);
					$promedio_labor=round(($p_mes_sup/$p_dias_new)*30);

					$promedio_sin_aux=$promedio_sal+$promedio_labor;
					

				}else{
					$promedio_sal=round($p_varia_mesfinal);
					for($t=0;$t<$p;$t++){
						$p_mes_sup1=$p_mes_sup1+$this->ds_summes[$t][2];
					}
					$promedio_labor=round(($p_mes_sup1/$p_dias_new)*30);

					$promedio_sin_aux=$promedio_sal+$promedio_labor;


				}


			}else{ 
				$p_dias=0;
				$p_dias_new=0;

				for($t=0;$t<$p;$t++){
					$p_mes1=$p_mes1+($this->ds_summes[$t][0]-($this->ds_summes[$t][11]*$this->ds_summes[$t][12]));
					$p_mes_sup=$p_mes_sup+$this->ds_summes[$t][2];
					$p_dias=$p_dias+$this->ds_summes[$t][6];
					$p_dias_new=$p_dias_new+$this->ds_summes[$t][10];
				}


				$promedio_sal=round(($p_mes1/$p_dias_new)*30);
				$promedio_labor=round(($p_mes_sup/$p_dias_new)*30);


				$promedio_sin_aux=$promedio_sal+$promedio_labor;



			}


			if($psm==1){
				$promedio_sin_aux=$smlv_vig;
			}

			if($pay_auxt==0){
				$sub_transp=0;
			}

			if($promedio_sin_aux <= $tope_aux){
				$base_con_aux=round($promedio_sin_aux+$sub_transp);

			}else{
				$base_con_aux=round($promedio_sin_aux);
			}

			$cesa  = round(($base_con_aux * $p_dias_new)/ 360) ;
			
		}else{
			$cesa=0;
		}

		$valorfijo_cesa=$this->verificar_novedad_fija($idt_empleado,8,$sede_emp);

		$fin_cesa=$cesa+$valorfijo_cesa;

		if($fin_cesa >0){

			$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,cant_dias,porcentaje)
			values(1,$idmaestro,$idnov,($cesa+$valorfijo_cesa),2,$p_dias_new,$prim)";
			
     $nm_select = $sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}


	}


}
return $p_dias_new;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calcular_int_cesa($idt_empleado, $id_maestro, $porcent, $empl_sede)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$valorfijo_intcesa=0;
if($this->prenominas_ante  != null){

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias) as 0, 0) as 1, COALESCE(sum(c.dias_cesantias) as 2, 0) as 3, str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20) FROM  	rh_prenomina_maestro as c WHERE 	c.empleado=$idt_empleado and  	c.idpago IN ($this->prenominas_ante )"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias) as 0, 0) as 1, COALESCE(sum(c.dias_cesantias) as 2, 0) as 3, convert(char(19),fecha_final,121) FROM  	rh_prenomina_maestro as c WHERE 	c.empleado=$idt_empleado and  	c.idpago IN ($this->prenominas_ante )"; 
      }
      else
      { 
          $nm_select = "SELECT COALESCE(sum(c.pago_cesantias),0),COALESCE(sum(c.dias_cesantias),0),fecha_final
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado
and 
	c.idpago IN ($this->prenominas_ante )
	"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsp = array();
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
                      $this->dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsp = false;
          $this->dsp_erro = $this->Db->ErrorMsg();
      } 
;

	$valorfijo_intcesa=$this->verificar_novedad_fija($idt_empleado,10,$empl_sede);	
	$intcesa  = round(($this->dsp[0][0]*($porcent/100)*$this->dsp[0][1])/ 360);

	$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,porcentaje)
			values(1,$id_maestro,10,($intcesa+$valorfijo_intcesa),2,$porcent)";
	
     $nm_select = $sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	

	return ($this->dsp[0][2]);

}else{
	 
      $nm_select = "SELECT COALESCE(sum(c.pago_cesantias),0),COALESCE(sum(c.dias_cesantias),0),fecha_final
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND YEAR(c.fecha_final)='$this->ffinal' AND c.pago_cesantias > 0
and 
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE' and pagar < 7 order by id_pago DESC)
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsp = false;
          $this->dsp_erro = $this->Db->ErrorMsg();
      } 
;
	
	$valorfijo_intcesa=$this->verificar_novedad_fija($idt_empleado,10,$empl_sede);	
	$intcesa  = round(($this->dsp[0][0]*($porcent/100)*$this->dsp[0][1])/ 360);



	$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,porcentaje)
			values(1,$id_maestro,10,($intcesa+$valorfijo_intcesa),2,$porcent)";
	
     $nm_select = $sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	

	return ($this->ffinal );
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calcular_prima($idt_empleado, $prim, $idmaestro, $idnov, $pagar_1, $suel1=0, $tiposalario, $contrato, $fingreso, $tope_aux, $pago_auxilio, $sub_transp, $labor_sup, $pay_auxt, $smlv_vig)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$dias_acum_vac=0;
$dias_acum_inca=0;
$vlr_aux_prima=0;
$vlr_salario_mes=0;
$dias_acum_mes=0;
$horas_suplementarias=0;
$subsidio_transporte=0;
$dias_acum_licno=0;
$dias_acum_lic=0;
$vlrmult=$prim/100;
$m=0;
$valor_incapacidad=0;
$dias_acum_mes1=0;
$dias_acum_licno1=0;
$dias_inca_sub1=0;
$dias_tot_nov=0;

$dias_lab_sub=0;
$dias_vac_sub=0;
$dias_inca_sub=0;
$dias_licno_sub=0;
$dias_licrem_sub=0;

 
      $nm_select = "select prima_minimo, salario from empleados where id_t=$idt_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnew = array();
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
                      $this->dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnew = false;
          $this->dsnew_erro = $this->Db->ErrorMsg();
      } 
;
$psm=$this->dsnew[0][0];
$sal_empleado=$this->dsnew[0][1];

if($this->prenominas_ante   != ''){
	$cadena= " or idpago IN ($this->prenominas_ante )";
}else{
	$cadena=' ';
}

switch($pagar_1){
	case 2: 

		$date1 = strtotime($this->finicial );
		$date_fin1 = strtotime($this->ffinal );	
		if ((strtotime($fingreso) >=$date1) and (strtotime($fingreso) <=$date_fin1)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$this->ffinal ;

		}else{
			$fini_operacion=$this->finicial ;
			$ffin_operacion=$this->ffinal ;

		}

		break;

	case 4:
		$date2 = strtotime($this->fecha_pci );
		$date_fin2 = strtotime($this->fecha_pcf );	
		if ((strtotime($fingreso) >=$date2) and (strtotime($fingreso) <=$date_fin2)){
			$fini_operacion=$fingreso;
			$ffin_operacion=$this->fecha_pcf ;

		}else{
			$fini_operacion=$this->fecha_pci ;
			$ffin_operacion=$this->fecha_pcf ;
		}


		break;	
}

if($pagar_1 > 1 and $contrato!=1){

	 
      $nm_select = "SELECT 
	COALESCE(GROUP_CONCAT(DISTINCT pre_reemplazada),0)
	FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado AND pre_reemplazada >1

AND
	c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
	if($this->dsr[0][0] != 0){

		$cadena_remplazo=$this->dsr[0][0];

		$remp= "AND c.id_t NOT IN ($cadena_remplazo)";	
	}else{
		$remp=' ';
	}


	 
      $nm_select = "SELECT 
COALESCE(((sum(c.ibc)-sum(c.labor_suplementaria)-sum(c.inca))+(sum(c.dias_incapacidad)*dia_sueldo_nominal)),0) as ibc, 
COALESCE(SUM(c.dias_laborados+ c.dias_vacaciones+c.dias_licremunerada+c.dias_incapacidad+c.dias_licnoremuneradas-c.dias_incapacidad),0) as d1,
COALESCE(sum(c.labor_suplementaria),0) as ls,
COALESCE(sum(c.auxilio_transporte),0) as aux,
COALESCE(sum(c.dias_vacaciones),0) as vac,
COALESCE(sum(c.dias_incapacidad),0) as din,
COALESCE(sum(c.inca),0) as vlr_inca,
COALESCE(sum(c.dias_licnoremuneradas),0) as vlr_licno,
COALESCE(sum(c.vacas_compensadas),0) as vlr_vacas_comp,
COALESCE(sum(c.dias_licremunerada),0) as licremun,
c.id_t
FROM 
	rh_prenomina_maestro as c
WHERE
	c.empleado=$idt_empleado
	$remp
and
	(c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  and pagar < 7 and `ffinal`>='$fini_operacion' and 						`ffinal`<='$ffin_operacion') $cadena )
	group by MONTH(c.fecha_final)  order by c.id_t DESC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsp = false;
          $this->dsp_erro = $this->Db->ErrorMsg();
      } 
;

	


	if(!empty ($this->dsp )){
		$contar_prima=count($this->dsp );
		for($d=0;$d<$contar_prima;$d++){
			$dias_acum_mes=$dias_acum_mes+$this->dsp[$d][1];
			$dias_acum_vac=$dias_acum_vac+$this->dsp[$d][4];
			$dias_acum_inca=$dias_acum_inca+$this->dsp[$d][5];
			$dias_acum_licno=$dias_acum_licno+$this->dsp[$d][7];
			$dias_acum_lic=$dias_acum_lic+$this->dsp[$d][9];
		}


		if($tiposalario==1){
			for($p=0;$p<$contar_prima;$p++){
				$vlr_salario_mes=$vlr_salario_mes+($this->dsp[$p][0]);
				$dias_acum_mes1=$dias_acum_mes1+$this->dsp[$p][1];
				$dias_acum_licno1=$dias_acum_licno1+$this->dsp[$p][7];
				$dias_inca_sub1=$dias_inca_sub1+$this->dsp[$p][5];
				$horas_suplementarias=$horas_suplementarias+$this->dsp[$p][2];
				if($this->dsp[$p][3]>0){
					$subsidio_transporte=$subsidio_transporte+$this->dsp[$p][3];
					$dias_lab_sub=$dias_lab_sub+$this->dsp[$p][1];
					$dias_vac_sub=$dias_vac_sub+$this->dsp[$p][4];
					$dias_inca_sub=$dias_inca_sub+$this->dsp[$p][5];
					$dias_licno_sub=$dias_licno_sub+$this->dsp[$p][7];
					$dias_licrem_sub=$dias_licrem_sub+$this->dsp[$p][9];

				}
				$valor_incapacidad=$valor_incapacidad+$this->dsp[$p][6];
			}
		}else{

			if($contar_prima>=6)
				$m=6;
			else
				$m=$contar_prima;


			for($p=0;$p<$m;$p++){
				$vlr_salario_mes=$vlr_salario_mes+($this->dsp[$p][0]);
				$dias_acum_mes1=$dias_acum_mes1+$this->dsp[$p][1];
				$dias_acum_licno1=$dias_acum_licno1+$this->dsp[$p][7];
				$dias_inca_sub1=$dias_inca_sub1+$this->dsp[$p][5];
				$horas_suplementarias=$horas_suplementarias+$this->dsp[$p][2];
				if($this->dsp[$p][3]>0){
					$subsidio_transporte=$subsidio_transporte+$this->dsp[$p][3];
					$dias_lab_sub=$dias_lab_sub+$this->dsp[$p][1];
					$dias_vac_sub=$dias_vac_sub+$this->dsp[$p][4];
					$dias_inca_sub=$dias_inca_sub+$this->dsp[$p][5];
					$dias_licno_sub=$dias_licno_sub+$this->dsp[$p][7];
					$dias_licrem_sub=$dias_licrem_sub+$this->dsp[$p][9];
				}
				$valor_incapacidad=$valor_incapacidad+$this->dsp[$p][6];
			}

		}

		if($pay_auxt==1){
			$vlr_aux_prima=$sub_transp;
		}else{

			
			$vlr_aux_prima=0;

		}



		$promedio_salario=((($vlr_salario_mes)/($dias_acum_mes1+$dias_inca_sub1-$dias_acum_licno1)) * 30) ; 




		$promedio_horas=(($horas_suplementarias / ($dias_acum_mes+$dias_acum_inca-$dias_acum_licno1) ) * 30);


		if($psm==1){
			$promedio_salario=$smlv_vig;
		}


		$promedio_salario=$promedio_salario+$vlr_aux_prima+$promedio_horas;



		$valor_prima_final=ceil($promedio_salario / 30 * ($dias_acum_mes+$dias_inca_sub1) * $vlrmult);


		$dias_tot_nov=$dias_acum_mes+$dias_inca_sub1;
		if($dias_tot_nov > 180){
			$dias_tot_nov=180;
		}


		$sql="INSERT INTO rh_prenomina_detalle(bandera,idmaestro,id_novedad,valor,const_sal,cant_dias)
			values(1,$idmaestro,$idnov,$valor_prima_final,2,$dias_tot_nov)";
		
     $nm_select = $sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;



	}


}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calculo_fondo_soli($slminimo, $sldo_mensual, $cont)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$fondo_por=$this->porcentaje_fondo_soli($slminimo,$sldo_mensual,$cont);
if($fondo_por>0)
{				
	$vlr_fdo=($sldo_mensual*$fondo_por)/100;
}else{
	$vlr_fdo=0;
}
return array($vlr_fdo,$fondo_por);



$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function calculo_promedio($emple, $fecha_ini, $fecha_fin)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select AVG(sueldo1),SUM(dias_laborados) from rh_prenomina_maestro where empleado =$emple and  idpago in (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE' and  `finicial`>='$fecha_ini' and `ffinal`<='$fecha_fin')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_promedio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_promedio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_promedio = false;
          $this->ds_promedio_erro = $this->Db->ErrorMsg();
      } 
;

$sueldo_base = $this->ds_promedio[0][0];
$dias_laborados = $this->ds_promedio[0][1];
$valor_prima = $sueldo_base*$dias_laborados/360;
	
return $valor_prima;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function dia_nominal($diaingreso=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$date = strtotime($this->ffinal );
$anof=date("Y", $date);
$diaf=date("d", $date);
$mesf=date("m", $date);



$datei = strtotime($this->finicial );
$anoi=date("Y", $datei);
$diai=date("d", $datei);
$mesi=date("m", $datei);

if($this->tiponom ==1){
	if($diaf <= 15){
		$daynom=15;

	}else{
		if($diaf>=30){
			if($diaingreso >0){
				$daynom=30;
			}else{
				$daynom=15;
			}
		}else{
			if($mesf=='02'){
				$dias_mes_f = cal_days_in_month(CAL_GREGORIAN, $mesf, $anof);
				if($diaf<$dias_mes_f){
					if($diaingreso >0){
						$daynom=30;
					}else{
						$daynom=15;}
				}else{
					if($diaingreso >0){
						$daynom=30;
					}else{				 
						$daynom=15;
					}
				}
			}else{		  
				$daynom=abs(($diaf-$diai)+1);
				if($daynom > 15){
					$daynom=15;
				}
			}
		}

	}
}else{
	$daynom=30;
}

return $daynom;



$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function dias_trabajados($fecha_inicial, $fecha_final, $tipo_pago, $cant_nov=1)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$dias_ret=0;
$num_meses=0;

$str_finicial = $fecha_inicial;

$time_finicial = strtotime($str_finicial);
$dia_inicial = date("j", $time_finicial);
$mes_inicial = date("n", $time_finicial);
$ano_inicial = date("Y", $time_finicial);

$str_ffinal = $fecha_final;

$time_ffinal = strtotime($str_ffinal);
$dia_final = date("j", $time_ffinal);
$mes_final = date("n", $time_ffinal);
$ano_final = date("Y", $time_ffinal);
$dias_mesinicial = cal_days_in_month(CAL_GREGORIAN, $mes_inicial, $ano_inicial);
$dias_mesfinal = cal_days_in_month(CAL_GREGORIAN, $mes_final, $ano_final);


if(($ano_final - $ano_inicial) == 0){
	if(($mes_final - $mes_inicial) == 0)
	{

		if($tipo_pago == 2) 
		{
			$numero_dias[$ano_final][$mes_final][0]  = ($dia_final - $dia_inicial)+1;
		}
		if($tipo_pago == 1) 
		{
			$dias_mes = cal_days_in_month(CAL_GREGORIAN, $mes_final, $ano_final);
			if(($dia_inicial <= 15) AND ($dia_final <=15))
			{
				$numero_dias[$ano_final][$mes_final][1]  = ($dia_final - $dia_inicial)+1;
			}
			if(($dia_inicial > 15) AND ($dia_final >15))
			{
				$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - $dia_inicial)+1;

			}
			if(($dia_inicial <= 15) AND ($dia_final >15))
			{
				$numero_dias[$ano_final][$mes_final][1]  = (15 - $dia_inicial)+1;
				$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - 15);
			}
		}
	}
	else
	{
		if($tipo_pago == 2) 
		{
			if(($dias_mesinicial==31 or $dias_mesinicial==28 or $dias_mesinicial==29) and $dia_inicial<31)
				{
					$dias_mesinicial=30;

				}
			
			$numero_dias[$ano_inicial][$mes_inicial][0]  = ($dias_mesinicial - $dia_inicial)+1;
			
			$numero_dias[$ano_final][$mes_final][0]  = $dia_final;
			
						 
			for($t=$mes_inicial;$t<$mes_final;$t++)
			{
				if($dias_mesinicial==$numero_dias[$ano_inicial][$mes_inicial][0]){
					$numero_dias[$ano_final][$t][0]=30;
				}else{
					$numero_dias[$ano_final][$t][0]  = $numero_dias[$ano_inicial][$mes_inicial][0];
					
				}
			}
		}
		if($tipo_pago == 1) 
		{
			if($dia_inicial <= 15)
			{
				$numero_dias[$ano_inicial][$mes_inicial][1]  = (15 - $dia_inicial)+1;
				$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - 15);
			}
			else
			{
				if(($dias_mesinicial==31 or $dias_mesinicial==28 or $dias_mesinicial==29) and $dia_inicial<31)
				{
					$dias_mesinicial=30;

				}

				$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - $dia_inicial)+1;

			}
			
		}
	}
}
else{
	if($tipo_pago == 2) 
	{
		$numero_dias[$ano_inicial][$mes_inicial][0]  = ($dias_mesinicial - $dia_inicial);
		$numero_dias[$ano_final][$mes_final][0]  = $dia_final;

		for($t=$mes_inicial;$t<=12;$t++)
		{
			$numero_dias[$ano_inicial][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $ano_inicial);
		}
		for($t=1;$t<$mes_final;$t++)
		{
			$numero_dias[$ano_final][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $ano_final);
		}
		for($a>$ano_inicial;$a<$ano_final;$a++)
		{
			for($t=1;$t<=12;$t++)
			{
				$numero_dias[$a][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $a);
			}
		}
	}
	if($tipo_pago == 1) 
	{

		if($dia_inicial <= 15)
		{
			$numero_dias[$ano_inicial][$mes_inicial][1]  = (15 - $dia_inicial)+1;
			$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - 15);
		}
		else
		{
			$numero_dias[$ano_inicial][$mes_inicial][2]  = ($dias_mesinicial - $dia_inicial);
		}
		if($dia_final <= 15)
		{
			$numero_dias[$ano_final][$mes_final][1]  = $dia_final;
		}
		else
		{
			$numero_dias[$ano_final][$mes_final][1]  = 15;
			$numero_dias[$ano_final][$mes_final][2]  = ($dia_final - 15);
		}
		if($mes_final > $mes_inicial)
		{
			$num_meses = 12 + $mes_final;
		}
		for($t=$mes_inicial+1;$t<$num_meses;$t++)
		{
			if($t>12)
			{
				$t = $t - 12;
			}
			$numero_dias[$ano_final][$t][1]  = 15;
			$numero_dias[$ano_final][$t][2]  = (cal_days_in_month(CAL_GREGORIAN, $t, $ano_final) - 15);
		}
		for($a=$ano_inicial+1;$a<$ano_final;$a++)
		{
			for($t=1;$t<=12;$t++)
			{
				$numero_dias[$a][$t][1]  = 15;
				$numero_dias[$a][$t][2]  = cal_days_in_month(CAL_GREGORIAN, $t, $a) - 15;
			}
		}

	}

}

$date = strtotime($this->ffinal );
$ano_liq=date('Y', $date);
$dia_liq=date('j', $date);
$mes_liq=date('n', $date);

if($tipo_pago ==1) 
{
	if($dia_liq <= 15)
		$quincena=1;
	else			 
		$quincena=2;
}
else 
	$quincena=0;


$dias_ret = ($numero_dias[$ano_liq][$mes_liq][$quincena]);
if($cant_nov==0){
	$dias_ret=0;
}

return $dias_ret;


$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function empresa_onChange()
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_buscar_ln)) {$this->sc_temp_buscar_ln = (isset($_SESSION['buscar_ln'])) ? $_SESSION['buscar_ln'] : "";}
  
$original_empresa = $this->empresa;

if($this->empresa ==0){
	$this->sc_temp_buscar_ln='';
}else{
	$this->sc_temp_buscar_ln= " and empresa in ($this->empresa )";
}





if (isset($this->sc_temp_buscar_ln)) { $_SESSION['buscar_ln'] = $this->sc_temp_buscar_ln;}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
$modificado_empresa = $this->empresa;
$this->nm_formatar_campos('empresa');
if ($original_empresa !== $modificado_empresa || isset($this->nmgp_cmp_readonly['empresa']) || (isset($bFlagRead_empresa) && $bFlagRead_empresa))
{
    $this->ajax_return_values_empresa(true);
}
$this->NM_ajax_info['event_field'] = 'empresa';
form_rh_pagos_mob_pack_ajax_response();
exit;
}
function fondo_descontado($id_empleado)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$date_f = strtotime($this->ffinal );
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(SUM(provision_fondo_soli),0) from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_liq = false;
          $this->ds_liq_erro = $this->Db->ErrorMsg();
      } 
;
	
$fondo_descontado = $this->ds_liq[0][0];

return $fondo_descontado;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function ins_prenomina_det($maestro, $nov, $vlr, $tipo_bandera, $num_dias=0, $num_horas=0, $dia_pendiente=0, $idnov_nom=0, $bases=0, $constitu_sal=0, $por_novedad=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro']='off';

$vlr=round($vlr);


     $nm_select ="INSERT INTO `rh_prenomina_detalle`(`idmaestro`, `id_novedad`, `valor`,`bandera`,`cant_dias`,`cant_horas`,`cant_dias_pend`,`id_novnom`,base_gravable,const_sal,porcentaje) VALUES ($maestro,$nov,$vlr,$tipo_bandera,$num_dias,$num_horas,$dia_pendiente,$idnov_nom,$bases,$constitu_sal, $por_novedad)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function mensual($sueldo_2q, $id_empleado, $nosalarial_2q=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$date_f = strtotime($this->ffinal );
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(sum(ibc),0),(COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)) , COALESCE(sum(pago_no_salarial-vacas_compensadas))
from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and pagar < 7 and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_liq = false;
          $this->ds_liq_erro = $this->Db->ErrorMsg();
      } 
;


$sueldo_1q = $this->ds_liq[0][0];

$sueldo_1qnosal = $this->ds_liq[0][1];
$solo_nosalarial = $this->ds_liq[0][2];
$sueldo_mes = $sueldo_1q + $sueldo_2q;

$sueldopagonosal=$sueldo_1qnosal + $sueldo_2q + $nosalarial_2q;

return array ($sueldo_mes,$sueldopagonosal,$solo_nosalarial,$sueldo_1qnosal);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function new_incapacidad_liq($idemple, $multisede=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$acc_cant_liq=0;

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 1 and novedad=28"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(19),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 1 and novedad=28"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 1 and novedad=28"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty ($this->dsc )){
	$contarvacnew=count($this->dsc );
	for($t=0;$t<$contarvacnew;$t++){
		$cant_pl=$this->dsc[$t][0];
		$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
	}
}

return $acc_cant_liq;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function new_licencias($idempleado, $multisede=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$acc_cant=0;
$acc_ddinero=0;
$acc_ddinerov=0;
$dinervacpagados=0;
$vdiavaca=0;
$acc_cant_liq=0;


 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_novedadnom, valor_dia 
			FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=0 AND multicentro = $multisede
			AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and novedad IN ( select idnovedades from rh_novedades 
			where tipo_pago=3 and const_salario=1 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vacaciones = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_vacaciones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vacaciones = false;
          $this->ds_vacaciones_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty ($this->ds_vacaciones )){
	$vdiavaca=$this->ds_vacaciones[0][4];
	$contarvacnew=count($this->ds_vacaciones );
	for($t=0;$t<$contarvacnew;$t++){
		$cant_p=$this->ds_vacaciones[$t][0];
		$ddinero_p=$this->ds_vacaciones[$t][1];
		$dinerov_p=$this->ds_vacaciones[$t][2];
		$hijanov=$this->ds_vacaciones[$t][3];
		if($dinerov_p > 0)
		{
			 
      $nm_select = "SELECT SUM(cantidad), SUM(diasdinerovaca) FROM rh_novedadnom WHERE 
						id_novedadnom = $hijanov and novliquidada=0 AND multicentro = $multisede"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_hijas = array();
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
                      $this->ds_hijas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_hijas = false;
          $this->ds_hijas_erro = $this->Db->ErrorMsg();
      } 
;
			$cant_h = $this->ds_hijas[0][0];
			$ddinero_h = $this->ds_hijas[0][1];
		}
		else
		{
			$cant_h = 0;
			$ddinero_h =0;
		}
		$acc_cant = $acc_cant + $cant_h;
		$acc_ddinero = $acc_ddinero + $ddinero_h;
	}
	$dinervacpagados=$acc_cant*$vdiavaca;
}else{

	 
      $nm_select = "SELECT cantidad,diasdinerovaca,vtotal,id_novedadnom, valor_dia 
			FROM rh_novedadnom WHERE empleado=$idempleado and novliquidada=1 AND multicentro = $multisede
			AND finicio BETWEEN '$this->finicial' AND '$this->ffinal' and novedad IN ( select idnovedades from rh_novedades 
			where tipo_pago=3 and const_salario=1 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_licencias = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_licencias[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_licencias = false;
          $this->ds_licencias_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty ($this->ds_licencias )){
		$contarvacnew_liq=count($this->ds_licencias );
		for($l=0;$l<$contarvacnew_liq;$l++){
			$cant_pl=$this->ds_licencias[$l][0];
			$acc_cant_liq = $acc_cant_liq + $cant_pl  ;
		}

		$acc_ddinero=0;
		$acc_ddinerov=0;
		$dinervacpagados=0;
		$vdiavaca=0;
	}else{

		$acc_cant=0;
		$acc_ddinero=0;
		$acc_ddinerov=0;
		$dinervacpagados=0;
		$vdiavaca=0;
		$acc_cant_liq=0;
	}

}


return array ($dinervacpagados,$acc_cant_liq);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function nov_pago_dinero($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $descuento_tipo, $masterid, $tipo_pag_desc, $valordia, $sedemulti=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$contador=0;
$counter=0;
$cant_total_nov=0;
$vlr_total = 0;
$vlr_totresul = 0;
$pagar_2=$this->pagar ;



switch($pagar_2){
	case 2 :
		$cadena=" and pagar_nom=1";
		break;

	default :
		$cadena=' and pagar_nom=0';
		break;	
}



if($tipo_pag_desc == 1) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.const_salario =$pago_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdinero = array();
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
                      $this->dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdinero = false;
          $this->dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}
if($tipo_pag_desc == 2) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_descuento =$descuento_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdinero = array();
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
                      $this->dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdinero = false;
          $this->dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($this->dsnovdinero ))
{
	$vlr_totresul = 0;
	$contar_novdinero=count($this->dsnovdinero );
	for($filanov=0;$filanov<$contar_novdinero;$filanov++)
	{

		$iden_nov=$this->dsnovdinero[$filanov][0];
		$contsal=$this->dsnovdinero[$filanov][1];
		$concepto_dian=$this->dsnovdinero[$filanov][2];

		 
      $nm_select = "select vcuota, vtotal, tipo,id_novedadnom, cantidad from rh_novedadnom where empleado = $idemple and 	finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$iden_nov and multicentro=$sedemulti $cadena"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds25 ))
		{
			$vlr_total = 0;

			$contar_fila1=count($this->ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{
				
				$vlr_total=$this->ds25[$fila1][1];

				if($vlr_total>0){
					$idennovedad=$this->ds25[$fila1][3];
					if($concepto==1){
						 
      $nm_select = "	SELECT p.factor
										FROM rh_novedades AS n
										JOIN rh_parafiscales AS p 
											 ON p.id_para = n.factor__multiplicador
										WHERE n.idnovedades = $iden_nov;
									"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fc = array();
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
                      $this->fc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fc = false;
          $this->fc_erro = $this->Db->ErrorMsg();
      } 
; 

						$poc_fac=$this->fc[0][0];
						$canthoras=$this->ds25[$fila1][4];

					}else{

						$poc_fac=0;
						$canthoras=0;
					}

					if($iden_nov==10){
						 
      $nm_select = "select calc_cesantia,`prima_serv`, `cesantias`, horas_sub_tra, 
						licencia_pension, int_cesantias from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscalc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscalc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscalc = false;
          $this->dscalc_erro = $this->Db->ErrorMsg();
      } 
;
						$poc_fac=(!empty($this->dscalc )) ? $this->dscalc[0][5] : 0;
					}

					$this->ins_prenomina_det($masterid,$iden_nov,$vlr_total,$tipo_pag_desc,0,$canthoras,0,$idennovedad,0,$contsal,
									  $poc_fac);
				}
				$vlr_totresul=$vlr_totresul+$vlr_total;
			}
		}

	}
}

return $vlr_totresul;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function nov_pago_salariales($idemple, $masterid)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro']='off';
$vlr_totresul=0;

 
      $nm_select = "SELECT a.idnovedades FROM rh_novedades a WHERE a.nconcepto != 2 and a.periodicidad !=1 and tipo_novedad=1 and tipo_pago=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdia = array();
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
                      $this->dsnovdia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdia = false;
          $this->dsnovdia_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dsnovdia ));
	{
	$contar_novdias=count($this->dsnovdia );
	for($filanov=0;$filanov<$contar_novdias;$filanov++)
		{
		$iden_nov=$this->dsnovdia[$filanov][0];
		 
      $nm_select = "select vtotal,id_novedadnom from rh_novedadnom where empleado = $idemple and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$iden_nov "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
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
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds25 ))
			{
			$contar_fila1=count($this->ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
				{
				$vlr_total=$this->ds25[$fila1][0];
				if($vlr_total>0){
					$iden_novedadnom=$this->ds25[$fila1][1];
					$this->ins_prenomina_det($masterid,$iden_nov,$vlr_total,1,0,0,0,$iden_novedadnom);
					}
				$vlr_totresul=$vlr_totalresul+$vlr_total;
				}
			}
		}
	}

return $vlr_totresul;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function novedad_fija_sueldo($idemple, $idnove, $multisede=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(19),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;
$vfin=0;
if(!empty ($this->ds25 )){
	$contarn=count($this->ds25 );
	for($i=0;$i<$contarn;$i++){
		$vfin=$vfin+$this->ds25[$i][5];
		$cantfin=$cantfin+$this->ds25[$i][0];

	}

}

return array ($vfin,$cantfin);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function novedad_nosalarial($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $descuento_tipo, $masterid, $tipo_pag_desc, $valordia, $sedemulti=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$contador=0;
$counter=0;
$cant_total_nov=0;
$vlr_total = 0;
$vlr_totresul = 0;
$pagar_2=$this->pagar ;
$vlr_bononosalarial=0;
$vlr_bononosalarial1=0;

$date_f = strtotime($this->ffinal );
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);

	if($dia_f >15)
	{

switch($pagar_2){
	case 2 :
		$cadena=" and pagar_nom=1";
		break;

	default :
		$cadena=' and pagar_nom=0';
		break;	
}



if($tipo_pag_desc == 1) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.const_salario =$pago_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdinero = array();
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
                      $this->dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdinero = false;
          $this->dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}
if($tipo_pag_desc == 2) 
{
	 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_descuento =$descuento_tipo and a.tipo_novedad=$tipo_pag_desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdinero = array();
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
                      $this->dsnovdinero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdinero = false;
          $this->dsnovdinero_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($this->dsnovdinero ))
{
	$vlr_totresul = 0;
	$contar_novdinero=count($this->dsnovdinero );
	for($filanov=0;$filanov<$contar_novdinero;$filanov++)
	{

		$iden_nov=$this->dsnovdinero[$filanov][0];
		$contsal=$this->dsnovdinero[$filanov][1];
		$concepto_dian=$this->dsnovdinero[$filanov][2];

		 
      $nm_select = "select vcuota, vtotal, tipo,id_novedadnom, cantidad from rh_novedadnom where empleado = $idemple and 	finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$iden_nov and multicentro=$sedemulti $cadena"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds25 ))
		{
			$vlr_total = 0;

			$contar_fila1=count($this->ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{

				$vlr_total=$this->ds25[$fila1][1];

				if($vlr_total>0){
					$idennovedad=$this->ds25[$fila1][3];
					if($concepto==1){
						 
      $nm_select = "SELECT  
									(SELECT  p.factor FROM rh_parafiscales AS p  WHERE p.id_para= n.factor__multiplicador) 
									FROM rh_novedades AS n WHERE n.idnovedades=$iden_nov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->fc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fc = false;
          $this->fc_erro = $this->Db->ErrorMsg();
      } 
; 

						$poc_fac=$this->fc[0][0];
						$canthoras=$this->ds25[$fila1][4];

					}else{

						$poc_fac=0;
						$canthoras=0;
					}

					if($pago_tipo==2 and ($concepto_dian==3 or $concepto_dian==5 or $concepto_dian==6)){
						$vlr_bononosalarial=$vlr_bononosalarial+$vlr_total;
					}

				}
				$vlr_totresul=$vlr_totresul+$vlr_total;
			}
		}

	}
}



		 
      $nm_select = "select id_t from rh_prenomina_maestro where 
idpago IN (select id_pago from rh_pagos Where liquidado='TRUE' and YEAR(ffinal)=$ano_f and MONTH(ffinal)=$mes_f 
) and empleado= $idemple"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_liq = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_liq = false;
          $this->ds_liq_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds_liq )){
			$contar_liq=count($this->ds_liq );
			for($l=0;$l<$contar_liq;$l++){
				$idtt=$this->ds_liq[$l][0];
				 
      $nm_select = "SELECT COALESCE(sum(valor),0) FROM rh_prenomina_detalle WHERE idmaestro=$idtt 
				and const_sal= 2 and id_novedad in 
				(SELECT idnovedades FROM rh_novedades WHERE con_dian in (3,5,6))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pre = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_pre[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pre = false;
          $this->ds_pre_erro = $this->Db->ErrorMsg();
      } 
;
				

				$det_t=$this->ds_pre[0][0];
				
				$vlr_bononosalarial1=$vlr_bononosalarial1+$det_t;
				

			}
		}
	}
return array ($vlr_bononosalarial,$vlr_bononosalarial1);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function novedades_periodicas_new($d_traba, $idt_emp, $masterid, $tiponomina, $diafinalnom, $proceso_nom, $nominal_day, $novdiaslaborados, $dias_trabajados_netos)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, str_replace (convert(char(10),fecha_final_rec,102), '.', '-') + ' ' + convert(char(8),fecha_final_rec,20),aplica_dias_trabajados  FROM rh_novedades_periodicas  WHERE idt_empleado = $idt_emp   AND estado = 1    AND (fecha_final_rec >= '$this->finicial'         OR CAST(fecha_final_rec AS CHAR) = '0000-00-00'         OR fecha_final_rec IS NULL)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, convert(char(19),fecha_final_rec,121),aplica_dias_trabajados  FROM rh_novedades_periodicas  WHERE idt_empleado = $idt_emp   AND estado = 1    AND (fecha_final_rec >= '$this->finicial'         OR CAST(fecha_final_rec AS CHAR) = '0000-00-00'         OR fecha_final_rec IS NULL)"; 
      }
      else
      { 
          $nm_select = "SELECT novedad, valor_dia, tipo_valor, aplicar, fecha_final_rec,aplica_dias_trabajados 
FROM rh_novedades_periodicas 
WHERE idt_empleado = $idt_emp
  AND estado = 1 
  AND (fecha_final_rec >= '$this->finicial' 
       OR CAST(fecha_final_rec AS CHAR) = '0000-00-00' 
       OR fecha_final_rec IS NULL)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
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
;

$valor_salarial=0;
$valor_nosalarial=0;
$vlr_total=0;
if(!empty($this->dsf )){
	$contar_p=count($this->dsf );
	for($i=0;$i<$contar_p;$i++){
		$iden_nov=$this->dsf[$i][0];
		$monto_dia=$this->dsf[$i][1];
		$tip_vlr=$this->dsf[$i][2]; 
		$aplicar_new=$this->dsf[$i][3];
		$sol_traba=$this->dsf[$i][5];
		if($sol_traba == 1) {
			$dias_labor=$dias_trabajados_netos;
		}else{
			$dias_labor=$d_traba;
		}

		   switch ($aplicar_new){
			   case 1:
			   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   break;
			   case 2:
			   if($diafinalnom <= 15){
				   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   }
			   break;
			   case 3:
			   if($diafinalnom > 15){
				   $vlr_total=$this->valor_nov_periodicas($tip_vlr,$monto_dia,$dias_labor,$proceso_nom,$nominal_day ,$novdiaslaborados);
			   }
			   break;
		   }


		    
      $nm_select = "SELECT tipo_novedad,const_salario FROM rh_novedades WHERE idnovedades=$iden_nov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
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
                      $this->dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsn = false;
          $this->dsn_erro = $this->Db->ErrorMsg();
      } 
;
		   $tipo_pag_desc=$this->dsn[0][0];
		   $contsal=$this->dsn[0][1];
		   if($contsal==1){
			   $valor_salarial=$valor_salarial+$vlr_total;
		   }elseif($tipo_pag_desc==1){
			   $valor_nosalarial=$valor_nosalarial+$vlr_total;
		   }
		   if($d_traba > 0){
			   $this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc,0, 0, 0, 0, 0,  $contsal);
		   }
		   }
		   }

		   return array ($valor_salarial,$valor_nosalarial);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function novedades_x_tipo($concepto, $periodo, $idemple, $tipo_nomina, $pago_tipo, $masterid, $tipo_pag_desc, $valordia, $salamin_d, $permanentenov=0, $sedemulti=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$contador=0;
$counter=0;
$cant_total_nov=0;
$hija = 0;
$fecha_inicio_nov='';
$nohay_canti=1;
$vlr_total=0;
$dia_valor_vac=0;

$dias_periodo = 0; 

if($pago_tipo==5){
	$permanentenov='1,0';
}

 
      $nm_select = "SELECT a.idnovedades,a.const_salario,a.con_dian FROM rh_novedades a WHERE a.nconcepto=$concepto and a.periodicidad =$periodo and a.tipo_pago=$pago_tipo and a.tipo_novedad=$tipo_pag_desc and novpermanente in ($permanentenov)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnovdia = array();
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
                      $this->dsnovdia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnovdia = false;
          $this->dsnovdia_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->dsnovdia ))
{
	$contar_novdias=count($this->dsnovdia );

	for($filanov=0;$filanov<$contar_novdias;$filanov++){
		$iden_nov=$this->dsnovdia[$filanov][0];
		$contsal=$this->dsnovdia[$filanov][1];
		$codigo_dian=$this->dsnovdia[$filanov][2];
		 
      $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom, valor_dia, vcuota
		from rh_novedadnom 
		where empleado = $idemple and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$iden_nov
		and multicentro=$sedemulti"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds25 ))
		{
			$contar_fila1=count($this->ds25 );
			for($fila1=0;$fila1<$contar_fila1;$fila1++)
			{
				$cant[$fila1]=$this->ds25[$fila1][0];
				$factor=$this->ds25[$fila1][2];
				$hija = $this->ds25[$fila1][4];
				$valor_t = $this->ds25[$fila1][5];
				$dia_valor_vac = $this->ds25[$fila1][7];	
				$valor_cuota_new = $this->ds25[$fila1][8];	
				$cant_ent = $cant[$fila1] -1;
				if($cant_ent<0){
					$cant_ent=0;
					$nohay_canti=0;
				}
				$cant_total_nov=$cant_total_nov+$cant[$fila1];
				$fecha_inicio_nov=$this->ds25[$fila1][1];
				$fecha_final_nov = date('Y-m-d', strtotime($fecha_inicio_nov . " + $cant_ent days"));

				$dias_novedad[$contador] = $this->dias_trabajados($fecha_inicio_nov,$fecha_final_nov,$tipo_nomina,$nohay_canti);
				$valor_tot[$contador]=$dias_novedad[$contador]*$valordia;
				$vlr_total=$valor_tot[$contador];
				$cant_total=$dias_novedad[$contador];

				$cant_pend=$cant_total_nov-$cant_total;	
				if($pago_tipo==5 and $codigo_dian==30){

					$dias_novedad[$contador]=0;
					$cant_total=$cant[$fila1];
					$cant[$fila1]=0;
				}




				if($pago_tipo == 4 or $pago_tipo == 5 or $pago_tipo == 3){
					$vlr_total = $valor_t;
				}	

				$ano_vaca_i =(date("Y", strtotime($fecha_inicio_nov)));
				$mes_inicion =(date("m", strtotime($fecha_inicio_nov)));	


				$ult_dia_mes = cal_days_in_month(CAL_GREGORIAN, ($mes_inicion), ($ano_vaca_i));

				if($ult_dia_mes==31){		
					if($pago_tipo == 5)
					{
						$dias_f =(date("j", strtotime($fecha_inicio_nov)));
						$d_vacas = ($dias_f + array_sum($dias_novedad));
					}
				}
				$iden_novnom=$this->ds25[$fila1][6];		
				if($vlr_total>0 and $pago_tipo != 6 and $codigo_dian!=27){
					$this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc, $cant_total, 0, $cant_pend, $iden_novnom, 0, 				 $contsal);
				}elseif($vlr_total==0 and $pago_tipo != 6 and $codigo_dian!=27 and $iden_nov==43 ){
					$this->ins_prenomina_det($masterid, $iden_nov, $vlr_total, $tipo_pag_desc, $cant_total, 0, $cant_pend, $iden_novnom, 0, 				 $contsal);
				}

				if($codigo_dian == 27){
					 
      $nm_select = "select lic_noremuneradapdf from rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrem = array();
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
                      $this->dsrem[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsrem = false;
          $this->dsrem_erro = $this->Db->ErrorMsg();
      } 
;
					$licnor=$this->dsrem[0][0];
					if($licnor ==1 ){
						$this->ins_prenomina_det($masterid, $iden_nov, 0, $tipo_pag_desc, $cant_total, 0, $cant_pend, 
										  $iden_novnom, 0, 	$contsal);
					}

				}



				$contador++;
			}
			$counter++;
			$cant_total_nov=0;
		}
	}

	if(!empty($dias_novedad))
	{
		$dias_periodo=array_sum($dias_novedad);
		$dias_totales=array_sum($cant);
	}
	else
	{
		$dias_periodo=0;
		$dias_totales=0;
	}
}
else
{
	$dias_periodo=0;
	$dias_totales=0;
}

if($hija != 0){
	$dias_totales = 0;
}

return array($dias_periodo,$dias_totales,$fecha_inicio_nov,$vlr_total,$dia_valor_vac);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function pagar_onClick()
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$original_pagar = $this->pagar;
$original_prenominas_ante = $this->prenominas_ante;
$this->prenominas_ante = str_replace("@?@", ",", $this->prenominas_ante);
$original_fecha_pci = $this->fecha_pci;
$original_fecha_pcf = $this->fecha_pcf;



$pagar_evento=$this->pagar ;
switch($pagar_evento){
	case 1:
		$this->nmgp_cmp_hidden["prenominas_ante"] = "off"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
	break;
		
	case ($pagar_evento==2 || $pagar_evento == 3 ):
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
	break;
		
	case 4:
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'on';
	break;		
		
	case 5:
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
	break;			
		
	case 6:
		$this->nmgp_cmp_hidden["prenominas_ante"] = "on"; $this->NM_ajax_info['fieldDisplay']['prenominas_ante'] = 'on';
		$this->nmgp_cmp_hidden["fecha_pci"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pci'] = 'off';
		$this->nmgp_cmp_hidden["fecha_pcf"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_pcf'] = 'off';
	break;			
}

$modificado_pagar = $this->pagar;
$modificado_prenominas_ante = $this->prenominas_ante;
$modificado_fecha_pci = $this->fecha_pci;
$modificado_fecha_pcf = $this->fecha_pcf;
$this->nm_formatar_campos('pagar', 'prenominas_ante', 'fecha_pci', 'fecha_pcf');
if ($original_pagar !== $modificado_pagar || isset($this->nmgp_cmp_readonly['pagar']) || (isset($bFlagRead_pagar) && $bFlagRead_pagar))
{
    $this->ajax_return_values_pagar(true);
}
if ($original_prenominas_ante !== $modificado_prenominas_ante || isset($this->nmgp_cmp_readonly['prenominas_ante']) || (isset($bFlagRead_prenominas_ante) && $bFlagRead_prenominas_ante))
{
    $this->ajax_return_values_prenominas_ante(true);
}
if ($original_fecha_pci !== $modificado_fecha_pci || isset($this->nmgp_cmp_readonly['fecha_pci']) || (isset($bFlagRead_fecha_pci) && $bFlagRead_fecha_pci))
{
    $this->ajax_return_values_fecha_pci(true);
}
if ($original_fecha_pcf !== $modificado_fecha_pcf || isset($this->nmgp_cmp_readonly['fecha_pcf']) || (isset($bFlagRead_fecha_pcf) && $bFlagRead_fecha_pcf))
{
    $this->ajax_return_values_fecha_pcf(true);
}
$this->NM_ajax_info['event_field'] = 'pagar';
form_rh_pagos_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function param_contrato($contrato_tipo)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select eps_trabajador,afp_trabajador,porcentaje_ibc,cont_apren,base_minimo,salud_asumida,pension_asumida from rh_tipo_contrato where id=$contrato_tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscontrat = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscontrat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscontrat = false;
          $this->dscontrat_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dscontrat )){
	$eps_emp=$this->dscontrat[0][0];
	$afp_emp=$this->dscontrat[0][1];
	$ibc_emp=$this->dscontrat[0][2];
	$contract=$this->dscontrat[0][3];
	$base_min=$this->dscontrat[0][4];
	$saludasume=$this->dscontrat[0][5];
	$pensionasume=$this->dscontrat[0][6];
}
if($saludasume==1 ){
	$eps_emp=0;
}
if($pensionasume==1 ){
	$afp_emp=0;
}

return array($eps_emp,$afp_emp,$ibc_emp,$contract,$base_min);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function porcentaje_fondo_soli($minimo, $vlr_sueldo, $contract)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro']='off';


 
      $nm_select = "SELECT cont_pensionado FROM rh_tipo_contrato WHERE id=$contract"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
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
                      $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
;
$pens=$this->dsc[0][0];

if($pens==0){


	$resultado=$vlr_sueldo/$minimo;



	 
      $nm_select = "SELECT MIN(`id`),MAX(`id`) FROM `rh_fondosoli` WHERE 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsprimer = array();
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
                      $this->dsprimer[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsprimer = false;
          $this->dsprimer_erro = $this->Db->ErrorMsg();
      } 
;
	$r_min=$this->dsprimer[0][0];
	$r_max=$this->dsprimer[0][1];

	 
      $nm_select = "select rango_inicial from `rh_fondosoli` where id=$r_min"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvalormin = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsvalormin[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvalormin = false;
          $this->dsvalormin_erro = $this->Db->ErrorMsg();
      } 
;
	$rango_minimo=$this->dsvalormin[0][0];
	 
      $nm_select = "select rango_inicial from `rh_fondosoli` where id=$r_max"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvalormax = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsvalormax[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvalormax = false;
          $this->dsvalormax_erro = $this->Db->ErrorMsg();
      } 
;
	$rango_maximo=$this->dsvalormax[0][0];


	if($resultado<$rango_minimo){
		$porcent=0;
	}

	if($resultado>$rango_maximo){
		$resultado=$rango_maximo;
		 
      $nm_select = "SELECT `porcentaje` FROM `rh_fondosoli` WHERE `rango_inicial` <= $resultado and `rango_final` > 				$resultado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsporcentaje = array();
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
                      $this->dsporcentaje[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsporcentaje = false;
          $this->dsporcentaje_erro = $this->Db->ErrorMsg();
      } 
;
		$porcent=$this->dsporcentaje[0][0];
	}


	if($resultado >= $rango_minimo and  $resultado <=$rango_maximo)
	{
		 
      $nm_select = "SELECT `porcentaje` FROM `rh_fondosoli` WHERE `rango_inicial` <= $resultado and `rango_final` > 				$resultado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsporcentaje = array();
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
                      $this->dsporcentaje[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsporcentaje = false;
          $this->dsporcentaje_erro = $this->Db->ErrorMsg();
      } 
;
		$porcent=$this->dsporcentaje[0][0];
	}

	return $porcent;
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function prenominas_noliq($id_empleado, $idt_prenomina, $id_pagop)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$date_f = strtotime($this->ffinal );
$ano_f=date("Y", $date_f);
$dia_f=date("j", $date_f);
$mes_f=date("m", $date_f);


 
      $nm_select = "select COALESCE(sum(ibc),0),(COALESCE(sum(ibc),0) + COALESCE(sum(pago_no_salarial-vacas_compensadas),0)) , COALESCE(sum(pago_no_salarial-vacas_compensadas),0)
from rh_prenomina_maestro where 
idpago = $id_pagop AND empleado= $id_empleado AND id_t != $idt_prenomina"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_liq = array();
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
                      $this->ds_liq[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_liq = false;
          $this->ds_liq_erro = $this->Db->ErrorMsg();
      } 
;



$sueldo_1q = $this->ds_liq[0][0];

$sueldo_1qnosal = $this->ds_liq[0][1];
$solo_nosalarial = $this->ds_liq[0][2];


$sueldopagonosal=$sueldo_1qnosal;

return array ($sueldopagonosal,$solo_nosalarial,$sueldo_1qnosal);
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function proceso_bononosalarial_prestac($valor_bonon, $valor_totdevengado)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$valores_ss=0;

$resultado_por=$valor_totdevengado*0.40;
if($resultado_por < $valor_bonon){
	$valores_ss=$valor_bonon-$resultado_por;
}

return $valores_ss;




$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function proceso_fondo_soli($sueldo_entrada, $emp, $no_salarial, $s_minimo, $multi_sede=0, $contrato)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$sueldo_mensualf=$this->mensual($sueldo_entrada,$emp,$no_salarial);




$valor_fondo=$this->calculo_fondo_soli($s_minimo,$sueldo_mensualf[0],$contrato);
$valorfijo_new=$this->verificar_novedad_fija($emp,6,$multi_sede);

$fondo_descontado_new=$this->fondo_descontado($emp);

return  ($valor_fondo[0]+$valorfijo_new-$fondo_descontado_new);




$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function resultado_bono($sueldo_entrada, $empleadoid, $valor_nosal2q, $valor_nosalper_2q, $valor_nosal_1q, $vlr_bononosal_2q, $dinero_pago_nosalarial2q, $solonosalarial)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  

$sueldo_mensual=$this->mensual($sueldo_entrada,$empleadoid,$valor_nosal2q);





$resultado_bonno_new=$this->proceso_bononosalarial_prestac(($vlr_bononosal_2q+$valor_nosal_1q
 + $valor_nosalper_2q + ($solonosalarial+$sueldo_mensual[2]-$valor_nosal_1q)),$sueldo_mensual[1]);

return $resultado_bonno_new;





$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function salario_devengado($idemp1, $mes1, $ano1, $horas_afec_new, $sueldo_new, $horas_total_new, $tope_aux_new, $dias_trabajados_new, $valordiaaux_new, $pagotipo=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT COALESCE(sum(c.ibc),0),COALESCE(sum(c.dias_laborados),0),COALESCE(SUM(c.labor_suplementaria),0), 
COALESCE(sum(c.auxilio_transporte),0)
FROM rh_prenomina_maestro as c 
 WHERE c.empleado=$idemp1
 and c.ibc > 0 and c.pagar_auxilio=1 and
c.idpago IN (SELECT `id_pago` FROM `rh_pagos` WHERE `liquidado` ='TRUE'  
and MONTH(ffinal) = $mes1 and YEAR(ffinal)='$ano1')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sueldo1q1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_sueldo1q1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sueldo1q1 = false;
          $this->ds_sueldo1q1_erro = $this->Db->ErrorMsg();
      } 
;

$sueldo1q1=$this->ds_sueldo1q1[0][0];
$dias_q1=$this->ds_sueldo1q1[0][1];
$labor_q1=$this->ds_sueldo1q1[0][2];
$aux_q1=$this->ds_sueldo1q1[0][3];

if($pagotipo==2){
	$dias_q1=0;
	$aux_q1=0;
}

if($horas_afec_new==1)
	$sueldom = $sueldo1q1 + $sueldo_new;
else
	$sueldom = ($sueldo1q1-$labor_q1) + ($sueldo_new-$horas_total_new);

if($sueldom <= $tope_aux_new){
	$d_auxilio = $dias_trabajados_new + $dias_q1;
	$vlrtotalaux=($d_auxilio*$valordiaaux_new)-$aux_q1;
}else{
	$vlrtotalaux=0;
}

return $vlrtotalaux;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function salud_vacaciones_periodo($valor_vacaciones, $parametro1, $parametro2)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$sal_vacas=(((($valor_vacaciones*$parametro1)/100)* $parametro2)/100);

return $sal_vacas;



$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function subcentro_onChange()
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_buscar_ln)) {$this->sc_temp_buscar_ln = (isset($_SESSION['buscar_ln'])) ? $_SESSION['buscar_ln'] : "";}
  
$original_subcentro = $this->subcentro;

if($this->subcentro ==0){
	$this->sc_temp_buscar_ln='';
}else{
	$this->sc_temp_buscar_ln= " and Ccost in ($this->subcentro )";
}





if (isset($this->sc_temp_buscar_ln)) { $_SESSION['buscar_ln'] = $this->sc_temp_buscar_ln;}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
$modificado_subcentro = $this->subcentro;
$this->nm_formatar_campos('subcentro');
if ($original_subcentro !== $modificado_subcentro || isset($this->nmgp_cmp_readonly['subcentro']) || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro))
{
    $this->ajax_return_values_subcentro(true);
}
$this->NM_ajax_info['event_field'] = 'subcentro';
form_rh_pagos_mob_pack_ajax_response();
exit;
}
function tipo_linea_subcentro_onClick()
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
$original_tipo_linea_subcentro = $this->tipo_linea_subcentro;
$original_subcentro = $this->subcentro;
$original_empresa = $this->empresa;

if($this->tipo_linea_subcentro ==1){
	$this->subcentro ==0;
	$this->nmgp_cmp_hidden["subcentro"] = "off"; $this->NM_ajax_info['fieldDisplay']['subcentro'] = 'off';
	$this->nmgp_cmp_hidden["empresa"] = "on"; $this->NM_ajax_info['fieldDisplay']['empresa'] = 'on';
}else{
	$this->empresa ==0;
	$this->nmgp_cmp_hidden["subcentro"] = "on"; $this->NM_ajax_info['fieldDisplay']['subcentro'] = 'on';
	$this->nmgp_cmp_hidden["empresa"] = "off"; $this->NM_ajax_info['fieldDisplay']['empresa'] = 'off';
}

$modificado_tipo_linea_subcentro = $this->tipo_linea_subcentro;
$modificado_subcentro = $this->subcentro;
$modificado_empresa = $this->empresa;
$this->nm_formatar_campos('tipo_linea_subcentro', 'subcentro', 'empresa');
if ($original_tipo_linea_subcentro !== $modificado_tipo_linea_subcentro || isset($this->nmgp_cmp_readonly['tipo_linea_subcentro']) || (isset($bFlagRead_tipo_linea_subcentro) && $bFlagRead_tipo_linea_subcentro))
{
    $this->ajax_return_values_tipo_linea_subcentro(true);
}
if ($original_subcentro !== $modificado_subcentro || isset($this->nmgp_cmp_readonly['subcentro']) || (isset($bFlagRead_subcentro) && $bFlagRead_subcentro))
{
    $this->ajax_return_values_subcentro(true);
}
if ($original_empresa !== $modificado_empresa || isset($this->nmgp_cmp_readonly['empresa']) || (isset($bFlagRead_empresa) && $bFlagRead_empresa))
{
    $this->ajax_return_values_empresa(true);
}
$this->NM_ajax_info['event_field'] = 'tipo';
form_rh_pagos_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function validar_empleados()
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
if($this->empleados ==0){
	 
      $nm_select = "select id_t,tipocont,termino_contrato, pais, departamento, municipio,riesgo,tipo_tra_minsalud, direccion,mail,
concat(primer_nombre, ' ', primer_apellido)
from empleados where activo = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsn = false;
          $this->dsn_erro = $this->Db->ErrorMsg();
      } 
;
}else{
	 
      $nm_select = "select id_t,tipocont,termino_contrato, pais, departamento, municipio,riesgo,tipo_tra_minsalud, direccion,mail,
concat(primer_nombre, ' ', primer_apellido)
from empleados where activo = 1 AND id_t in ($this->empleados )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsn[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsn = false;
          $this->dsn_erro = $this->Db->ErrorMsg();
      } 
;
}

if(!empty($this->dsn )){
	$contar_emp=count($this->dsn );
	for($i=0;$i<$contar_emp;$i++){
		$modalidad_cont=$this->dsn[$i][1];
		$tipo_cont=$this->dsn[$i][2];
		$country=$this->dsn[$i][3];
		$dpto=$this->dsn[$i][4];
		$muni=$this->dsn[$i][5];
		$riesgo_arl=$this->dsn[$i][6];
		$min_salud=$this->dsn[$i][7];
		$dir=$this->dsn[$i][8];
		$correo=$this->dsn[$i][9];
		$nom_empleado=$this->dsn[$i][10];



		if($modalidad_cont==0 or $tipo_cont==0 or $country==0 or $dpto == 0 or $muni == 0 or $riesgo_arl==0 or $min_salud== 0){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE UNO O VARIOS CAMPOS OBLIGATORIOS ESTAN VACIOS, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "EL EMPLEADO $nom_empleado TIENE UNO O VARIOS CAMPOS OBLIGATORIOS ESTAN VACIOS, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

		if($dir ==''){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE EL CAMPO DIRECCION VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "EL EMPLEADO $nom_empleado TIENE EL CAMPO DIRECCION VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}


		if($correo ==''){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "EL EMPLEADO $nom_empleado TIENE EL CAMPO CORREO ELECTRONICO VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_pagos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "EL EMPLEADO $nom_empleado TIENE EL CAMPO CORREO ELECTRONICO VACIO, POR FAVOR IR AL 
			FORMULARIO DEL EMPLEADO Y CORREGIRLO.";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
        form_rh_pagos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	}

}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function valor_arl($arl_empleado)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "select vinicial from rh_clasearp where id_clasearp = $arl_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds11 = array();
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
                      $this->ds11[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds11 = false;
          $this->ds11_erro = $this->Db->ErrorMsg();
      } 
;
$clase=$this->ds11[0][0];

return $clase;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function valor_nov_periodicas($tip_vlr, $monto, $dtrabajados, $proceso_nomv, $dianominal, $banderad)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
switch ($tip_vlr){
	case 1:
		$vlr_total=$monto*$dtrabajados;
		break;
	case 2:
		if($banderad==1){
			$montofinal=$monto/15;
		}else{
			$montofinal=$monto/$dianominal;
		}
		$vlr_total=$montofinal*($dtrabajados+$proceso_nomv);
		break;	
	case 3:
		if($banderad==1){
			$montofinal=$monto/30;
		}else{
			$montofinal=$monto/$dianominal;
		}
		$vlr_total=$montofinal*($dtrabajados+$proceso_nomv);
		break;		
}


return $vlr_total;




$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function verificar_novedad_fija($idemple, $idnove, $multisede=0)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
echo $multisede;
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select cantidad,str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select cantidad,convert(char(19),finicio,121),factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom  		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      else
      { 
          $nm_select = "select cantidad,finicio,factor_in,inca_tipo,id_hija,vtotal,id_novedadnom from rh_novedadnom 
		where empleado = $idemple AND multicentro = $multisede and finicio between '$this->finicial' and '$this->ffinal' and novliquidada = 0 and novedad=$idnove"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds25 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds25[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds25 = false;
          $this->ds25_erro = $this->Db->ErrorMsg();
      } 
;
$vfin=0;
if(!empty ($this->ds25 )){
	$contarn=count($this->ds25 );
	for($i=0;$i<$contarn;$i++){
		$vfin=$vfin+$this->ds25[$i][5];

	}

}

return $vfin;
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
function verificar_prenomina_cero($idpren)
{
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT COUNT(d.id) FROM rh_prenomina_detalle AS d  WHERE d.idmaestro=$idpren AND d.valor>0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsreg = array();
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
                      $this->dsreg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsreg = false;
          $this->dsreg_erro = $this->Db->ErrorMsg();
      } 
;
$reg=$this->dsreg[0][0];

if($reg == 0){
	 
      $nm_select = "SELECT COUNT(d.id) FROM rh_prenomina_detalle AS d  WHERE d.idmaestro=$idpren AND d.id_novedad = 43"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvac = array();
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
                      $this->dsvac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvac = false;
          $this->dsvac_erro = $this->Db->ErrorMsg();
      } 
;
		$nov_vac=$this->dsvac[0][0];	
	if($nov_vac == 0){
		
     $nm_select ="DELETE FROM rh_prenomina_detalle where idmaestro=$idpren"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		
     $nm_select ="DELETE FROM rh_prenomina_maestro where id_t=$idpren"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_pagos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
}
$_SESSION['scriptcase']['form_rh_pagos_mob']['contr_erro'] = 'off';
}
//
 function nm_gera_html()
 {
    global
           $nm_url_saida, $nmgp_url_saida, $nm_saida_global, $nm_apl_dependente, $glo_subst, $sc_check_excl, $sc_check_incl, $nmgp_num_form, $NM_run_iframe;
     if ($this->Embutida_proc)
     {
         return;
     }
     if ($this->nmgp_form_show == 'off')
     {
         exit;
     }
      if (isset($NM_run_iframe) && $NM_run_iframe == 1)
      {
          $this->nmgp_botoes['exit'] = "off";
      }
     $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opc_ant'] = $this->nmgp_opcao;
     }
     else
     {
         $this->nmgp_opcao = $this->nmgp_opc_ant;
     }
     if (!empty($this->Campos_Mens_erro)) 
     {
         $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
         $this->Campos_Mens_erro = "";
     }
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_rh_pagos_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_rh_pagos_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_format_readonly($field, $value)
    {
        $result = $value;

        $this->form_highlight_search($result, $field, $value);

        return $result;
    }

    function form_highlight_search(&$result, $field, $value)
    {
        if ($this->proc_fast_search) {
            $this->form_highlight_search_quicksearch($result, $field, $value);
        }
    }

    function form_highlight_search_quicksearch(&$result, $field, $value)
    {
        $searchOk = false;
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_pago", "liquidado", "tiponom", "empresa", "empleados", "pagar", "diaslaborados"))) {
            $searchOk = true;
        }
        elseif ($field == $this->nmgp_fast_search && in_array($field, array(""))) {
            $searchOk = true;
        }

        if (!$searchOk || '' == $this->nmgp_arg_fast_search) {
            return;
        }

        $htmlIni = '<div class="highlight" style="background-color: #fafaca; display: inline-block">';
        $htmlFim = '</div>';

        if ('qp' == $this->nmgp_cond_fast_search) {
            $result = preg_replace('/'. $this->nmgp_arg_fast_search .'/i', $htmlIni . '$0' . $htmlFim, $result);
        } elseif ('eq' == $this->nmgp_cond_fast_search) {
            if (strcasecmp($this->nmgp_arg_fast_search, $value) == 0) {
                $result = $htmlIni. $result .$htmlFim;
            }
        }
    }


    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['table_refresh'])
        {
            return NM_encode_input(NM_encode_input($string));
        }
        else
        {
            return NM_encode_input($string);
        }
    } // form_encode_input

   function jqueryCalendarDtFormat($sFormat, $sSep)
   {
       $sFormat = chunk_split(str_replace('yyyy', 'yy', $sFormat), 2, $sSep);

       if ($sSep == substr($sFormat, -1))
       {
           $sFormat = substr($sFormat, 0, -1);
       }

       return $sFormat;
   } // jqueryCalendarDtFormat

   function jqueryCalendarTimeStart($sFormat)
   {
       $aDateParts = explode(';', $sFormat);

       if (2 == sizeof($aDateParts))
       {
           $sTime = $aDateParts[1];
       }
       else
       {
           $sTime = 'hh:mm:ss';
       }

       return str_replace(array('h', 'm', 'i', 's'), array('0', '0', '0', '0'), $sTime);
   } // jqueryCalendarTimeStart

   function jqueryCalendarWeekInit($sDay)
   {
       switch ($sDay) {
           case 'MO': return 1; break;
           case 'TU': return 2; break;
           case 'WE': return 3; break;
           case 'TH': return 4; break;
           case 'FR': return 5; break;
           case 'SA': return 6; break;
           default  : return 7; break;
       }
   } // jqueryCalendarWeekInit

   function jqueryIconFile($sModule)
   {
       $sImage = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && 'image' == $this->arr_buttons['bcalendario']['type'] && 'only_fontawesomeicon' != $this->arr_buttons['bcalendario']['display'])
           {
               $sImage = $this->arr_buttons['bcalendario']['image'];
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && 'image' == $this->arr_buttons['bcalculadora']['type'] && 'only_fontawesomeicon' != $this->arr_buttons['bcalculadora']['display'])
           {
               $sImage = $this->arr_buttons['bcalculadora']['image'];
           }
       }

       return '' == $sImage ? '' : $this->Ini->path_icones . '/' . $sImage;
   } // jqueryIconFile

   function jqueryFAFile($sModule)
   {
       $sFA = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && ('image' == $this->arr_buttons['bcalendario']['type'] || 'button' == $this->arr_buttons['bcalendario']['type']) && 'only_fontawesomeicon' == $this->arr_buttons['bcalendario']['display'])
           {
               $sFA = $this->arr_buttons['bcalendario']['fontawesomeicon'];
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && ('image' == $this->arr_buttons['bcalculadora']['type'] || 'button' == $this->arr_buttons['bcalculadora']['type']) && 'only_fontawesomeicon' == $this->arr_buttons['bcalculadora']['display'])
           {
               $sFA = $this->arr_buttons['bcalculadora']['fontawesomeicon'];
           }
       }

       return '' == $sFA ? '' : "<span class='scButton_fontawesome " . $sFA . "'></span>";
   } // jqueryFAFile

   function jqueryButtonText($sModule)
   {
       $sClass = '';
       $sText  = '';
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && ('image' == $this->arr_buttons['bcalendario']['type'] || 'button' == $this->arr_buttons['bcalendario']['type']))
           {
               if ('only_text' == $this->arr_buttons['bcalendario']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   $sText  = $this->arr_buttons['bcalendario']['value'];
               }
               elseif ('text_fontawesomeicon' == $this->arr_buttons['bcalendario']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   if ('text_right' == $this->arr_buttons['bcalendario']['display_position'])
                   {
                       $sText = "<i class='icon_fa " . $this->arr_buttons['bcalendario']['fontawesomeicon'] . "'></i> " . $this->arr_buttons['bcalendario']['value'];
                   }
                   else
                   {
                       $sText = $this->arr_buttons['bcalendario']['value'] . " <i class='icon_fa " . $this->arr_buttons['bcalendario']['fontawesomeicon'] . "'></i>";
                   }
               }
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && ('image' == $this->arr_buttons['bcalculadora']['type'] || 'button' == $this->arr_buttons['bcalculadora']['type']))
           {
               if ('only_text' == $this->arr_buttons['bcalculadora']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   $sText  = $this->arr_buttons['bcalculadora']['value'];
               }
               elseif ('text_fontawesomeicon' == $this->arr_buttons['bcalculadora']['display'])
               {
                   $sClass = 'scButton_' . $this->arr_buttons['bcalendario']['style'];
                   if ('text_right' == $this->arr_buttons['bcalendario']['display_position'])
                   {
                       $sText = "<i class='icon_fa " . $this->arr_buttons['bcalculadora']['fontawesomeicon'] . "'></i> " . $this->arr_buttons['bcalculadora']['value'];
                   }
                   else
                   {
                       $sText = $this->arr_buttons['bcalculadora']['value'] . " <i class='icon_fa " . $this->arr_buttons['bcalculadora']['fontawesomeicon'] . "'></i> ";
                   }
               }
           }
       }

       return '' == $sText ? array('', '') : array($sText, $sClass);
   } // jqueryButtonText


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['csrf_token'];
    }

    function scCsrfGenerateToken()
    {
        $aSources = array(
            'abcdefghijklmnopqrstuvwxyz',
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            '1234567890',
            '!@$*()-_[]{},.;:'
        );

        $sRandom = '';

        $aSourcesSizes = array();
        $iSourceSize   = sizeof($aSources) - 1;
        for ($i = 0; $i <= $iSourceSize; $i++)
        {
            $aSourcesSizes[$i] = strlen($aSources[$i]) - 1;
        }

        for ($i = 0; $i < 64; $i++)
        {
            $iSource = $this->scCsrfRandom(0, $iSourceSize);
            $sRandom .= substr($aSources[$iSource], $this->scCsrfRandom(0, $aSourcesSizes[$iSource]), 1);
        }

        return $sRandom;
    }

    function scCsrfRandom($iMin, $iMax)
    {
        return mt_rand($iMin, $iMax);
    }

        function addUrlParam($url, $param, $value) {
                $urlParts  = explode('?', $url);
                $urlParams = isset($urlParts[1]) ? explode('&', $urlParts[1]) : array();
                $objParams = array();
                foreach ($urlParams as $paramInfo) {
                        $paramParts = explode('=', $paramInfo);
                        $objParams[ $paramParts[0] ] = isset($paramParts[1]) ? $paramParts[1] : '';
                }
                $objParams[$param] = $value;
                $urlParams = array();
                foreach ($objParams as $paramName => $paramValue) {
                        $urlParams[] = $paramName . '=' . $paramValue;
                }
                return $urlParts[0] . '?' . implode('&', $urlParams);
        }
 function allowedCharsCharset($charlist)
 {
     if ($_SESSION['scriptcase']['charset'] != 'UTF-8')
     {
         $charlist = NM_conv_charset($charlist, $_SESSION['scriptcase']['charset'], 'UTF-8');
     }
     return str_replace("'", "\'", $charlist);
 }

function sc_file_size($file, $format = false)
{
    if ('' == $file) {
        return '';
    }
    if (!@is_file($file)) {
        return '';
    }
    $fileSize = @filesize($file);
    if ($format) {
        $suffix = '';
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' KB';
        }
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' MB';
        }
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' GB';
        }
        $fileSize = $fileSize . $suffix;
    }
    return $fileSize;
}


 function new_date_format($type, $field)
 {
     $new_date_format_out = '';

     if ('DT' == $type)
     {
         $date_format  = $this->field_config[$field]['date_format'];
         $date_sep     = $this->field_config[$field]['date_sep'];
         $date_display = $this->field_config[$field]['date_display'];
         $time_format  = '';
         $time_sep     = '';
         $time_display = '';
     }
     elseif ('DH' == $type)
     {
         $date_format  = false !== strpos($this->field_config[$field]['date_format'] , ';') ? substr($this->field_config[$field]['date_format'] , 0, strpos($this->field_config[$field]['date_format'] , ';')) : $this->field_config[$field]['date_format'];
         $date_sep     = $this->field_config[$field]['date_sep'];
         $date_display = false !== strpos($this->field_config[$field]['date_display'], ';') ? substr($this->field_config[$field]['date_display'], 0, strpos($this->field_config[$field]['date_display'], ';')) : $this->field_config[$field]['date_display'];
         $time_format  = false !== strpos($this->field_config[$field]['date_format'] , ';') ? substr($this->field_config[$field]['date_format'] , strpos($this->field_config[$field]['date_format'] , ';') + 1) : '';
         $time_sep     = $this->field_config[$field]['time_sep'];
         $time_display = false !== strpos($this->field_config[$field]['date_display'], ';') ? substr($this->field_config[$field]['date_display'], strpos($this->field_config[$field]['date_display'], ';') + 1) : '';
     }
     elseif ('HH' == $type)
     {
         $date_format  = '';
         $date_sep     = '';
         $date_display = '';
         $time_format  = $this->field_config[$field]['date_format'];
         $time_sep     = $this->field_config[$field]['time_sep'];
         $time_display = $this->field_config[$field]['date_display'];
     }

     if ('DT' == $type || 'DH' == $type)
     {
         $date_array = array();
         $date_index = 0;
         $date_ult   = '';
         for ($i = 0; $i < strlen($date_format); $i++)
         {
             $char = strtolower(substr($date_format, $i, 1));
             if (in_array($char, array('d', 'm', 'y', 'a')))
             {
                 if ('a' == $char)
                 {
                     $char = 'y';
                 }
                 if ($char == $date_ult)
                 {
                     $date_array[$date_index] .= $char;
                 }
                 else
                 {
                     if ('' != $date_ult)
                     {
                         $date_index++;
                     }
                     $date_array[$date_index] = $char;
                 }
             }
             $date_ult = $char;
         }

         $disp_array = array();
         $date_index = 0;
         $date_ult   = '';
         for ($i = 0; $i < strlen($date_display); $i++)
         {
             $char = strtolower(substr($date_display, $i, 1));
             if (in_array($char, array('d', 'm', 'y', 'a')))
             {
                 if ('a' == $char)
                 {
                     $char = 'y';
                 }
                 if ($char == $date_ult)
                 {
                     $disp_array[$date_index] .= $char;
                 }
                 else
                 {
                     if ('' != $date_ult)
                     {
                         $date_index++;
                     }
                     $disp_array[$date_index] = $char;
                 }
             }
             $date_ult = $char;
         }

         $date_final = array();
         foreach ($date_array as $date_part)
         {
             if (in_array($date_part, $disp_array))
             {
                 $date_final[] = $date_part;
             }
         }

         $date_format = implode($date_sep, $date_final);
     }
     if ('HH' == $type || 'DH' == $type)
     {
         $time_array = array();
         $time_index = 0;
         $time_ult   = '';
         for ($i = 0; $i < strlen($time_format); $i++)
         {
             $char = strtolower(substr($time_format, $i, 1));
             if (in_array($char, array('h', 'i', 's')))
             {
                 if ($char == $time_ult)
                 {
                     $time_array[$time_index] .= $char;
                 }
                 else
                 {
                     if ('' != $time_ult)
                     {
                         $time_index++;
                     }
                     $time_array[$time_index] = $char;
                 }
             }
             $time_ult = $char;
         }

         $disp_array = array();
         $time_index = 0;
         $time_ult   = '';
         for ($i = 0; $i < strlen($time_display); $i++)
         {
             $char = strtolower(substr($time_display, $i, 1));
             if (in_array($char, array('h', 'i', 's')))
             {
                 if ($char == $time_ult)
                 {
                     $disp_array[$time_index] .= $char;
                 }
                 else
                 {
                     if ('' != $time_ult)
                     {
                         $time_index++;
                     }
                     $disp_array[$time_index] = $char;
                 }
             }
             $time_ult = $char;
         }

         $time_final = array();
         foreach ($time_array as $time_part)
         {
             if (in_array($time_part, $disp_array))
             {
                 $time_final[] = $time_part;
             }
         }

         $time_format = implode($time_sep, $time_final);
     }

     if ('DT' == $type)
     {
         $old_date_format = $date_format;
     }
     elseif ('DH' == $type)
     {
         $old_date_format = $date_format . ';' . $time_format;
     }
     elseif ('HH' == $type)
     {
         $old_date_format = $time_format;
     }

     for ($i = 0; $i < strlen($old_date_format); $i++)
     {
         $char = substr($old_date_format, $i, 1);
         if ('/' == $char)
         {
             $new_date_format_out .= $date_sep;
         }
         elseif (':' == $char)
         {
             $new_date_format_out .= $time_sep;
         }
         else
         {
             $new_date_format_out .= $char;
         }
     }

     $this->field_config[$field]['date_format'] = $new_date_format_out;
     if ('DH' == $type)
     {
         $new_date_format_out                                  = explode(';', $new_date_format_out);
         $this->field_config[$field]['date_format_js']        = $new_date_format_out[0];
         $this->field_config[$field . '_hora']['date_format'] = $new_date_format_out[1];
         $this->field_config[$field . '_hora']['time_sep']    = $this->field_config[$field]['time_sep'];
     }
 } // new_date_format

   function Form_lookup_tipo_linea_subcentro()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "LINEA DE NEGOCIO?#?1?#??@?";
       $nmgp_def_dados .= "SUBCENTRO?#?2?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_empresa()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'] = array(); 
    }

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   $empleados_val_str = "''";
   if (!empty($this->empleados))
   {
       if (is_array($this->empleados))
       {
           $Tmp_array = $this->empleados;
       }
       else
       {
           $Tmp_array = explode(",", $this->empleados);
       }
       $empleados_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $empleados_val_str)
          {
             $empleados_val_str .= ", ";
          }
          $empleados_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prenominas_ante_val_str = "''";
   if (!empty($this->prenominas_ante))
   {
       if (is_array($this->prenominas_ante))
       {
           $Tmp_array = $this->prenominas_ante;
       }
       else
       {
           $Tmp_array = explode(",", $this->prenominas_ante);
       }
       $prenominas_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prenominas_ante_val_str)
          {
             $prenominas_ante_val_str .= ", ";
          }
          $prenominas_ante_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empresa'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   return $todo;

   }
   function Form_lookup_subcentro()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo, '  ', nombre)  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&'  '&nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado = 0 ORDER BY codigo, nombre";
   }

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_subcentro'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   return $todo;

   }
   function Form_lookup_empleados()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'] = array(); 
    }

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido, '  -  ',id_empleado)  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&'  -  '&id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado  FROM empleados  where  activo = '1'  " . $_SESSION['buscar_ln'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido";
   }

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_empleados'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   return $todo;

   }
   function Form_lookup_tiponom()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Quincenal?#?1?#?N?@?";
       $nmgp_def_dados .= "Mensual?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_pagar()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Nomina?#?1?#?N?@?";
       $nmgp_def_dados .= "Nomina + Primas?#?4?#?N?@?";
       $nmgp_def_dados .= "Nomina + Int. Cesantias?#?6?#?N?@?";
       $nmgp_def_dados .= "Cesantias?#?3?#?N?@?";
       $nmgp_def_dados .= "Primas?#?2?#?N?@?";
       $nmgp_def_dados .= "Int. Sobre Cesantias?#?5?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_prenominas_ante()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'] = array(); 
    }

   $old_value_femision = $this->femision;
   $old_value_finicial = $this->finicial;
   $old_value_ffinal = $this->ffinal;
   $old_value_fecha_pci = $this->fecha_pci;
   $old_value_fecha_pcf = $this->fecha_pcf;
   $old_value_id_pago = $this->id_pago;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_femision = $this->femision;
   $unformatted_value_finicial = $this->finicial;
   $unformatted_value_ffinal = $this->ffinal;
   $unformatted_value_fecha_pci = $this->fecha_pci;
   $unformatted_value_fecha_pcf = $this->fecha_pcf;
   $unformatted_value_id_pago = $this->id_pago;

   $nm_comando = "SELECT id_pago,  concat('PRE: ',id_pago,' - ',finicial,' al ', ffinal,' --> ',(IF(empresa=0,'Todos',(SELECT c.nomcomercial FROM empresa as c where c.codigoempresa=empresa))))  FROM rh_pagos where liquidado!='TRUE' ORDER BY finicial";

   $this->femision = $old_value_femision;
   $this->finicial = $old_value_finicial;
   $this->ffinal = $old_value_ffinal;
   $this->fecha_pci = $old_value_fecha_pci;
   $this->fecha_pcf = $old_value_fecha_pcf;
   $this->id_pago = $old_value_id_pago;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['Lookup_prenominas_ante'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_rh_pagos_mob_pack_ajax_response();
              exit;
          }
          return;
      }
      $comando = "";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($data_search))
      {
          $data_search = NM_conv_charset($data_search, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
      $sv_data = $data_search;
      foreach ($fields as $field) {
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "id_pago", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "liquidado", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_tiponom($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "tiponom", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_empresa($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "empresa", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_empleados($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "empleados", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_pagar($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "pagar", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "diaslaborados", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter_form'] . " and (" . $comando . ")";
      }
      else
      {
         $sc_where = " where " . $comando;
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_rh_pagos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['total'] = $qt_geral_reg_form_rh_pagos_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_rh_pagos_mob_pack_ajax_response();
          exit;
      }
   }
   function SC_monta_condicao(&$comando, $nome, $condicao, $campo, $tp_campo="")
   {
      $nm_aspas   = "'";
      $nm_aspas1  = "'";
      $nm_numeric = array();
      $Nm_datas   = array();
      $nm_esp_postgres = array();
      $campo_join = strtolower(str_replace(".", "_", $nome));
      $nm_ini_lower = "";
      $nm_fim_lower = "";
      $nm_numeric[] = "id_pago";$nm_numeric[] = "tiponom";$nm_numeric[] = "empresa";$nm_numeric[] = "pagar";$nm_numeric[] = "diaslaborados";$nm_numeric[] = "cont_previa";$nm_numeric[] = "pagada";$nm_numeric[] = "provisionada";$nm_numeric[] = "email_enviado";$nm_numeric[] = "tipo_linea_subcentro";$nm_numeric[] = "subcentro";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['decimal_db'] == ".")
         {
             $nm_aspas  = "";
             $nm_aspas1 = "";
         }
         if (is_array($campo))
         {
             foreach ($campo as $Ind => $Cmp)
             {
                if (!is_numeric($Cmp))
                {
                    return;
                }
                if ($Cmp == "")
                {
                    $campo[$Ind] = 0;
                }
             }
         }
         else
         {
             if (!is_numeric($campo))
             {
                 return;
             }
             if ($campo == "")
             {
                $campo = 0;
             }
         }
      }
         if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
         {
             $nome      = "CAST ($nome AS TEXT)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         if (in_array($campo_join, $nm_esp_postgres) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
         {
             $nome      = "CAST ($nome AS TEXT)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
         {
             $nome      = "CAST ($nome AS VARCHAR)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
      $Nm_datas['femision'] = "date";$Nm_datas['finicial'] = "date";$Nm_datas['ffinal'] = "date";$Nm_datas['fecha_pci'] = "date";$Nm_datas['fecha_pcf'] = "date";
         if (isset($Nm_datas[$campo_join]))
         {
             for ($x = 0; $x < strlen($campo); $x++)
             {
                 $tst = substr($campo, $x, 1);
                 if (!is_numeric($tst) && ($tst != "-" && $tst != ":" && $tst != " "))
                 {
                     return;
                 }
             }
         }
          if (isset($Nm_datas[$campo_join]))
          {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
             $nm_aspas  = "#";
             $nm_aspas1 = "#";
          }
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['SC_sep_date1'];
              }
          }
      if (isset($Nm_datas[$campo_join]) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP" || strtoupper($condicao) == "DF"))
      {
          if (strtoupper($condicao) == "DF")
          {
              $condicao = "NP";
          }
          if (($Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'YYYY-MM-DD')";
          }
          elseif ($Nm_datas[$campo_join] == "time" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $nome = "to_char (" . $nome . ", 'hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $nome = "convert(char(10)," . $nome . ",121)";
          }
          elseif (($Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $nome = "convert(char(19)," . $nome . ",121)";
          }
          elseif (($Nm_datas[$campo_join] == "times" || $Nm_datas[$campo_join] == "datetime" || $Nm_datas[$campo_join] == "timestamp") && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $nome  = "TO_DATE(TO_CHAR(" . $nome . ", 'yyyy-mm-dd hh24:mi:ss'), 'yyyy-mm-dd hh24:mi:ss')";
          }
          elseif ($Nm_datas[$campo_join] == "datetime" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $nome = "EXTEND(" . $nome . ", YEAR TO FRACTION)";
          }
          elseif ($Nm_datas[$campo_join] == "date" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $nome = "EXTEND(" . $nome . ", YEAR TO DAY)";
          }
      }
         $comando .= (!empty($comando) ? " or " : "");
         if (is_array($campo))
         {
             $prep = "";
             foreach ($campo as $Ind => $Cmp)
             {
                 $prep .= (!empty($prep)) ? "," : "";
                 $Cmp   = substr($this->Db->qstr($Cmp), 1, -1);
                 $prep .= $nm_ini_lower . $nm_aspas . $Cmp . $nm_aspas1 . $nm_fim_lower;
             }
             $prep .= (empty($prep)) ? $nm_aspas . $nm_aspas1 : "";
             $comando .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $prep . ")";
             return;
         }
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         $cond_tst = strtoupper($condicao);
         if ($cond_tst == "II" || $cond_tst == "QP" || $cond_tst == "NP")
         {
             if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && $this->NM_case_insensitive)
             {
                 $op_like      = " ilike ";
                 $nm_ini_lower = "";
                 $nm_fim_lower = "";
             }
             else
             {
                 $op_like = " like ";
             }
         }
         switch ($cond_tst)
         {
            case "EQ":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "II":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_like . $nm_ini_lower . "'" . $campo . "%'" . $nm_fim_lower;
            break;
            case "QP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . $op_like . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
            break;
            case "NP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " not" . $op_like . $nm_ini_lower . "'%" . $campo . "%'" . $nm_fim_lower;
            break;
            case "DF":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " > " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " >= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " < " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
         }
   }
   function SC_lookup_tiponom($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Quincenal";
       $data_look['2'] = "Mensual";
       $result = array();
       foreach ($data_look as $chave => $label) 
       {
           if ($condicao == "eq" && $campo == $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
           {
               $result[] = $chave;
           }
           if ($condicao == "qp" && strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "np" && !strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "df" && $campo != $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "gt" && $label > $campo )
           {
               $result[] = $chave;
           }
           if ($condicao == "ge" && $label >= $campo)
            {
               $result[] = $chave;
           }
           if ($condicao == "lt" && $label < $campo)
           {
               $result[] = $chave;
           }
           if ($condicao == "le" && $label <= $campo)
           {
               $result[] = $chave;
           }
          
       }
       return $result;
   }
   function SC_lookup_empresa($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nomcomercial, codigoempresa FROM empresa WHERE (nomcomercial LIKE '%$campo%')" ; 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "LIKE '$campo%'", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "NOT LIKE '%$campo%'", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "> '$campo'", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", ">= '$campo'", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "< '$campo'", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "<= '$campo'", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($condicao == "eq" && $campo == $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
               {
                   $result[] = $chave;
               }
               if ($condicao == "qp" && strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "np" && !strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "df" && $campo != $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "gt" && $label > $campo )
               {
                   $result[] = $chave;
               }
               if ($condicao == "ge" && $label >= $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "lt" && $label < $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "le" && $label <= $campo)
               {
                   $result[] = $chave;
               }
               $rx->MoveNext() ;
           }  
           return $result;
       }  
       elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
       { 
           $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
           exit; 
       } 
   }
   function SC_lookup_empleados($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido,'  -  ',id_empleado), id_t FROM empleados WHERE (concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido,'  -  ',id_empleado) LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&'  -  '&id_empleado, id_t FROM empleados WHERE (primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&'  -  '&id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + '  -  ' + id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||'  -  '||id_empleado LIKE '%$campo%') AND (activo = '1'  " . $_SESSION['buscar_ln'] . ")" ; 
      } 
       if ($condicao == "ii")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "LIKE '$campo%'", $nm_comando);
       }
       if ($condicao == "df" || $condicao == "np")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "NOT LIKE '%$campo%'", $nm_comando);
       }
       if ($condicao == "gt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "> '$campo'", $nm_comando);
       }
       if ($condicao == "ge")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", ">= '$campo'", $nm_comando);
       }
       if ($condicao == "lt")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "< '$campo'", $nm_comando);
       }
       if ($condicao == "le")
       {
           $nm_comando = str_replace("LIKE '%$campo%'", "<= '$campo'", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($condicao == "eq" && $campo == $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
               {
                   $result[] = $chave;
               }
               if ($condicao == "qp" && strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "np" && !strstr($label, $campo))
               {
                   $result[] = $chave;
               }
               if ($condicao == "df" && $campo != $label)
               {
                   $result[] = $chave;
               }
               if ($condicao == "gt" && $label > $campo )
               {
                   $result[] = $chave;
               }
               if ($condicao == "ge" && $label >= $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "lt" && $label < $campo)
               {
                   $result[] = $chave;
               }
               if ($condicao == "le" && $label <= $campo)
               {
                   $result[] = $chave;
               }
               $rx->MoveNext() ;
           }  
           return $result;
       }  
       elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
       { 
           $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
           exit; 
       } 
   }
   function SC_lookup_pagar($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Nomina";
       $data_look['4'] = "Nomina + Primas";
       $data_look['6'] = "Nomina + Int. Cesantias";
       $data_look['3'] = "Cesantias";
       $data_look['2'] = "Primas";
       $data_look['5'] = "Int. Sobre Cesantias";
       $result = array();
       foreach ($data_look as $chave => $label) 
       {
           if ($condicao == "eq" && $campo == $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "ii" && $campo == substr($label, 0, strlen($campo)))
           {
               $result[] = $chave;
           }
           if ($condicao == "qp" && strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "np" && !strstr($label, $campo))
           {
               $result[] = $chave;
           }
           if ($condicao == "df" && $campo != $label)
           {
               $result[] = $chave;
           }
           if ($condicao == "gt" && $label > $campo )
           {
               $result[] = $chave;
           }
           if ($condicao == "ge" && $label >= $campo)
            {
               $result[] = $chave;
           }
           if ($condicao == "lt" && $label < $campo)
           {
               $result[] = $chave;
           }
           if ($condicao == "le" && $label <= $campo)
           {
               $result[] = $chave;
           }
          
       }
       return $result;
   }
function nmgp_redireciona($tipo=0)
{
   global $nm_apl_dependente;
   if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['scriptcase']['sc_tp_saida'] != "D" && $nm_apl_dependente != 1) 
   {
       $nmgp_saida_form = $_SESSION['scriptcase']['nm_sc_retorno'];
   }
   else
   {
       $nmgp_saida_form = $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page];
   }
   if ($tipo == 2)
   {
       $nmgp_saida_form = "form_rh_pagos_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_rh_pagos_mob_fim.php";
   }
   $diretorio = explode("/", $nmgp_saida_form);
   $cont = count($diretorio);
   $apl = $diretorio[$cont - 1];
   $apl = str_replace(".php", "", $apl);
   $pos = strpos($apl, "?");
   if ($pos !== false)
   {
       $apl = substr($apl, 0, $pos);
   }
   if ($tipo != 1 && $tipo != 2)
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page][$apl]['where_orig']);
   }
   if ($this->NM_ajax_flag)
   {
       $sTarget = '_self';
       $this->NM_ajax_info['redir']['metodo']              = 'post';
       $this->NM_ajax_info['redir']['action']              = $nmgp_saida_form;
       $this->NM_ajax_info['redir']['target']              = $sTarget;
       $this->NM_ajax_info['redir']['script_case_init']    = $this->Ini->sc_page;
       if (0 == $tipo)
       {
           $this->NM_ajax_info['redir']['nmgp_url_saida'] = $this->nm_location;
       }
       form_rh_pagos_mob_pack_ajax_response();
       exit;
   }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

   <HTML>
   <HEAD>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

   if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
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
   </HEAD>
   <BODY>
   <FORM name="form_ok" method="POST" action="<?php echo $this->form_encode_input($nmgp_saida_form); ?>" target="_self">
<?php
   if ($tipo == 0)
   {
?>
     <INPUT type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($this->nm_location); ?>"> 
<?php
   }
?>
     <INPUT type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
   </FORM>
   <SCRIPT type="text/javascript">
      bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
      function scLigEditLookupCall()
      {
<?php
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['sc_modal'])
   {
?>
        parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
   }
   elseif ($this->lig_edit_lookup)
   {
?>
        opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
   }
?>
      }
      if (bLigEditLookupCall)
      {
        scLigEditLookupCall();
      }
<?php
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['masterValue']);
?>
}
<?php
    }
}
?>
      document.form_ok.submit();
   </SCRIPT>
   </BODY>
   </HTML>
<?php
  exit;
}
function nmgp_redireciona_form($nm_apl_dest, $nm_apl_retorno, $nm_apl_parms, $nm_target="", $opc="", $alt_modal=430, $larg_modal=630)
{
   if (isset($this->NM_is_redirected) && $this->NM_is_redirected)
   {
       return;
   }
   if (is_array($nm_apl_parms))
   {
       $tmp_parms = "";
       foreach ($nm_apl_parms as $par => $val)
       {
           $par = trim($par);
           $val = trim($val);
           $tmp_parms .= str_replace(".", "_", $par) . "?#?";
           if (substr($val, 0, 1) == "$")
           {
               $tmp_parms .= $$val;
           }
           elseif (substr($val, 0, 1) == "{")
           {
               $val        = substr($val, 1, -1);
               $tmp_parms .= $this->$val;
           }
           elseif (substr($val, 0, 1) == "[")
           {
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob'][substr($val, 1, -1)];
           }
           else
           {
               $tmp_parms .= $val;
           }
           $tmp_parms .= "?@?";
       }
       $nm_apl_parms = $tmp_parms;
   }
   if (empty($opc))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_pagos_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_rh_pagos_mob_pack_ajax_response();
           exit;
       }
       echo "<SCRIPT language=\"javascript\">";
       if (strtolower($nm_target) == "_blank")
       {
           echo "window.open ('" . $nm_apl_dest . "');";
           echo "</SCRIPT>";
           return;
       }
       else
       {
           echo "window.location='" . $nm_apl_dest . "';";
           echo "</SCRIPT>";
           $this->NM_close_db();
           exit;
       }
   }
   $dir = explode("/", $nm_apl_dest);
   if (count($dir) == 1)
   {
       $nm_apl_dest = str_replace(".php", "", $nm_apl_dest);
       $nm_apl_dest = $this->Ini->path_link . SC_dir_app_name($nm_apl_dest) . "/" . $nm_apl_dest . ".php";
   }
   if ($this->NM_ajax_flag)
   {
       $nm_apl_parms = str_replace("?#?", "*scin", NM_charset_to_utf8($nm_apl_parms));
       $nm_apl_parms = str_replace("?@?", "*scout", $nm_apl_parms);
       $this->NM_ajax_info['redir']['metodo']     = 'post';
       $this->NM_ajax_info['redir']['action']     = $nm_apl_dest;
       $this->NM_ajax_info['redir']['nmgp_parms'] = $nm_apl_parms;
       $this->NM_ajax_info['redir']['target']     = $nm_target_form;
       $this->NM_ajax_info['redir']['h_modal']    = $alt_modal;
       $this->NM_ajax_info['redir']['w_modal']    = $larg_modal;
       if ($nm_target_form == "_blank")
       {
           $this->NM_ajax_info['redir']['nmgp_outra_jan'] = 'true';
       }
       else
       {
           $this->NM_ajax_info['redir']['nmgp_url_saida']      = $nm_apl_retorno;
           $this->NM_ajax_info['redir']['script_case_init']    = $this->Ini->sc_page;
       }
       form_rh_pagos_mob_pack_ajax_response();
       exit;
   }
   if ($nm_target == "modal")
   {
       if (!empty($nm_apl_parms))
       {
           $nm_apl_parms = str_replace("?#?", "*scin", $nm_apl_parms);
           $nm_apl_parms = str_replace("?@?", "*scout", $nm_apl_parms);
           $nm_apl_parms = "nmgp_parms=" . $nm_apl_parms . "&";
       }
       $par_modal = "?script_case_init=" . $this->Ini->sc_page . "&nmgp_outra_jan=true&nmgp_url_saida=modal&NMSC_modal=ok&";
       $this->redir_modal = "$(function() { tb_show('', '" . $nm_apl_dest . $par_modal . $nm_apl_parms . "TB_iframe=true&modal=true&height=" . $alt_modal . "&width=" . $larg_modal . "', '') })";
       $this->NM_is_redirected = true;
       return;
   }
   if ($nm_target == "_blank")
   {
?>
<form name="Fredir" method="post" target="_blank" action="<?php echo $nm_apl_dest; ?>">
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($nm_apl_parms); ?>"/>
</form>
<script type="text/javascript">
setTimeout(function() { document.Fredir.submit(); }, 250);
</script>
<?php
    return;
   }
?>
<?php
   if ($nm_target_form != "_blank" && $nm_target_form != "modal")
   {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

   <HTML>
   <HEAD>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

   if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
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
    <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
   </HEAD>
   <BODY>
<?php
   }
?>
<form name="Fredir" method="post" 
                  target="_self"> 
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($nm_apl_parms); ?>"/>
<?php
   if ($nm_target_form == "_blank")
   {
?>
  <input type="hidden" name="nmgp_outra_jan" value="true"/> 
<?php
   }
   else
   {
?>
  <input type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($nm_apl_retorno) ?>">
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
<?php
   }
?>
</form> 
   <SCRIPT type="text/javascript">
<?php
   if ($nm_target_form == "modal")
   {
?>
       $(document).ready(function(){
           tb_show('', '<?php echo $nm_apl_dest ?>?script_case_init=<?php echo $this->Ini->sc_page; ?>&nmgp_url_saida=modal&nmgp_parms=<?php echo $this->form_encode_input($nm_apl_parms); ?>&nmgp_outra_jan=true&TB_iframe=true&height=<?php echo $alt_modal; ?>&width=<?php echo $larg_modal; ?>&modal=true', '');
       });
<?php
   }
   else
   {
?>
    $(function() {
       document.Fredir.target = "<?php echo $nm_target_form ?>"; 
       document.Fredir.action = "<?php echo $nm_apl_dest ?>";
       document.Fredir.submit();
    });
<?php
   }
?>
   </SCRIPT>
<?php
   if ($nm_target_form != "_blank" && $nm_target_form != "modal")
   {
?>
   </BODY>
   </HTML>
<?php
   }
?>
<?php
   if ($nm_target_form != "_blank" && $nm_target_form != "modal")
   {
       $this->NM_close_db();
       exit;
   }
}
}
?>

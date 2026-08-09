<?php
//
class form_rh_solicitud_vacaciones_directa_mob_apl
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
   var $id_solicitud;
   var $id_empleado;
   var $fecha_inicio;
   var $fecha_final;
   var $estado;
   var $dias_acumulados;
   var $dias_solicitados;
   var $dias_dinero;
   var $fecha_solicitud;
   var $aprobador;
   var $fecha_aprobacion;
   var $comentarios_aplicante;
   var $comentarios_jefe;
   var $comentarios_rh;
   var $fecha_suspension;
   var $valor_labor_sup;
   var $dinero;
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
          if (isset($this->NM_ajax_info['param']['dias_acumulados']))
          {
              $this->dias_acumulados = $this->NM_ajax_info['param']['dias_acumulados'];
          }
          if (isset($this->NM_ajax_info['param']['dias_dinero']))
          {
              $this->dias_dinero = $this->NM_ajax_info['param']['dias_dinero'];
          }
          if (isset($this->NM_ajax_info['param']['dias_solicitados']))
          {
              $this->dias_solicitados = $this->NM_ajax_info['param']['dias_solicitados'];
          }
          if (isset($this->NM_ajax_info['param']['dinero']))
          {
              $this->dinero = $this->NM_ajax_info['param']['dinero'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_final']))
          {
              $this->fecha_final = $this->NM_ajax_info['param']['fecha_final'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_inicio']))
          {
              $this->fecha_inicio = $this->NM_ajax_info['param']['fecha_inicio'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_solicitud']))
          {
              $this->fecha_solicitud = $this->NM_ajax_info['param']['fecha_solicitud'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_suspension']))
          {
              $this->fecha_suspension = $this->NM_ajax_info['param']['fecha_suspension'];
          }
          if (isset($this->NM_ajax_info['param']['id_empleado']))
          {
              $this->id_empleado = $this->NM_ajax_info['param']['id_empleado'];
          }
          if (isset($this->NM_ajax_info['param']['id_solicitud']))
          {
              $this->id_solicitud = $this->NM_ajax_info['param']['id_solicitud'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['valor_labor_sup']))
          {
              $this->valor_labor_sup = $this->NM_ajax_info['param']['valor_labor_sup'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['embutida_parms']);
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
                 nm_limpa_str_form_rh_solicitud_vacaciones_directa_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_rh_solicitud_vacaciones_directa_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_rh_solicitud_vacaciones_directa_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_rh_solicitud_vacaciones_directa_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_rh_solicitud_vacaciones_directa_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_solicitud_vacaciones_directa_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_solicitud_vacaciones_directa_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_rh_solicitud_vacaciones_directa_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_rh_solicitud_vacaciones_directa_mob']['label'] = "Modulo vacaciones";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_rh_solicitud_vacaciones_directa_mob")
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


      $this->arr_buttons['susp']['hint']             = "Suspende las vacaciones generdas";
      $this->arr_buttons['susp']['type']             = "button";
      $this->arr_buttons['susp']['value']            = "Suspender Vacaciones";
      $this->arr_buttons['susp']['display']          = "only_text";
      $this->arr_buttons['susp']['display_position'] = "text_right";
      $this->arr_buttons['susp']['style']            = "default";
      $this->arr_buttons['susp']['image']            = "";

      $this->arr_buttons['final']['hint']             = "";
      $this->arr_buttons['final']['type']             = "button";
      $this->arr_buttons['final']['value']            = "Finalizar y generar novedades";
      $this->arr_buttons['final']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['final']['display_position'] = "text_right";
      $this->arr_buttons['final']['style']            = "ok";
      $this->arr_buttons['final']['image']            = "";
      $this->arr_buttons['final']['has_fa']            = "true";
      $this->arr_buttons['final']['fontawesomeicon']            = "fas fa-check";


      $_SESSION['scriptcase']['error_icon']['form_rh_solicitud_vacaciones_directa_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_rh_solicitud_vacaciones_directa_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['susp'] = "on";
      $this->nmgp_botoes['final'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_rh_solicitud_vacaciones_directa_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_rh_solicitud_vacaciones_directa_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_rh_solicitud_vacaciones_directa_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form'];
          if (!isset($this->aprobador)){$this->aprobador = $this->nmgp_dados_form['aprobador'];} 
          if (!isset($this->fecha_aprobacion)){$this->fecha_aprobacion = $this->nmgp_dados_form['fecha_aprobacion'];} 
          if (!isset($this->comentarios_aplicante)){$this->comentarios_aplicante = $this->nmgp_dados_form['comentarios_aplicante'];} 
          if (!isset($this->comentarios_jefe)){$this->comentarios_jefe = $this->nmgp_dados_form['comentarios_jefe'];} 
          if (!isset($this->comentarios_rh)){$this->comentarios_rh = $this->nmgp_dados_form['comentarios_rh'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_rh_solicitud_vacaciones_directa_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_rh_solicitud_vacaciones_directa/form_rh_solicitud_vacaciones_directa_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_rh_solicitud_vacaciones_directa_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_rh_solicitud_vacaciones_directa_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_rh_solicitud_vacaciones_directa_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_rh_solicitud_vacaciones_directa/form_rh_solicitud_vacaciones_directa_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_rh_solicitud_vacaciones_directa_mob_erro.class.php"); 
      }
      $this->Erro      = new form_rh_solicitud_vacaciones_directa_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao']))
         { 
             if ($this->id_solicitud != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_rh_solicitud_vacaciones_directa_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['susp'] = "off";
          $this->nmgp_botoes['final'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['susp'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['botoes']['susp'];
          $this->nmgp_botoes['final'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['botoes']['final'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form'];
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
      if (isset($this->id_solicitud)) { $this->nm_limpa_alfa($this->id_solicitud); }
      if (isset($this->id_empleado)) { $this->nm_limpa_alfa($this->id_empleado); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->dias_acumulados)) { $this->nm_limpa_alfa($this->dias_acumulados); }
      if (isset($this->dias_solicitados)) { $this->nm_limpa_alfa($this->dias_solicitados); }
      if (isset($this->dias_dinero)) { $this->nm_limpa_alfa($this->dias_dinero); }
      if (isset($this->valor_labor_sup)) { $this->nm_limpa_alfa($this->valor_labor_sup); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "susp")
          { 
              $this->sc_btn_susp();
          } 
          if ($nm_call_php == "final")
          { 
              $this->sc_btn_final();
          } 
          $this->NM_close_db(); 
          exit;
      } 
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_solicitud
      $this->field_config['fecha_solicitud']                 = array();
      $this->field_config['fecha_solicitud']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_solicitud']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_solicitud']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_solicitud');
      //-- id_empleado
      $this->field_config['id_empleado']               = array();
      $this->field_config['id_empleado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_empleado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_empleado']['symbol_dec'] = '';
      $this->field_config['id_empleado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_empleado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dias_acumulados
      $this->field_config['dias_acumulados']               = array();
      $this->field_config['dias_acumulados']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_acumulados']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_acumulados']['symbol_dec'] = '';
      $this->field_config['dias_acumulados']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_acumulados']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_inicio
      $this->field_config['fecha_inicio']                 = array();
      $this->field_config['fecha_inicio']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_inicio']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_inicio']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_inicio');
      //-- fecha_final
      $this->field_config['fecha_final']                 = array();
      $this->field_config['fecha_final']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_final']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_final']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_final');
      //-- dias_solicitados
      $this->field_config['dias_solicitados']               = array();
      $this->field_config['dias_solicitados']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_solicitados']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_solicitados']['symbol_dec'] = '';
      $this->field_config['dias_solicitados']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_solicitados']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dias_dinero
      $this->field_config['dias_dinero']               = array();
      $this->field_config['dias_dinero']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_dinero']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_dinero']['symbol_dec'] = '';
      $this->field_config['dias_dinero']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_dinero']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dinero
      $this->field_config['dinero']               = array();
      $this->field_config['dinero']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dinero']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dinero']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dinero']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['dinero']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dinero']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_labor_sup
      $this->field_config['valor_labor_sup']               = array();
      $this->field_config['valor_labor_sup']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_labor_sup']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_labor_sup']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_labor_sup']['symbol_mon'] = '';
      $this->field_config['valor_labor_sup']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_labor_sup']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- fecha_suspension
      $this->field_config['fecha_suspension']                 = array();
      $this->field_config['fecha_suspension']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_suspension']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_suspension']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_suspension');
      //-- id_solicitud
      $this->field_config['id_solicitud']               = array();
      $this->field_config['id_solicitud']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_solicitud']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_solicitud']['symbol_dec'] = '';
      $this->field_config['id_solicitud']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_solicitud']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- aprobador
      $this->field_config['aprobador']               = array();
      $this->field_config['aprobador']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['aprobador']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['aprobador']['symbol_dec'] = '';
      $this->field_config['aprobador']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['aprobador']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_aprobacion
      $this->field_config['fecha_aprobacion']                 = array();
      $this->field_config['fecha_aprobacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_aprobacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_aprobacion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_aprobacion');
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha_solicitud' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_solicitud');
          }
          if ('validate_id_empleado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_empleado');
          }
          if ('validate_dias_acumulados' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dias_acumulados');
          }
          if ('validate_fecha_inicio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_inicio');
          }
          if ('validate_fecha_final' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_final');
          }
          if ('validate_dias_solicitados' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dias_solicitados');
          }
          if ('validate_dias_dinero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dias_dinero');
          }
          if ('validate_dinero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dinero');
          }
          if ('validate_valor_labor_sup' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_labor_sup');
          }
          if ('validate_fecha_suspension' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_suspension');
          }
          if ('validate_id_solicitud' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_solicitud');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_dias_dinero_onchange' == $this->NM_ajax_opcao)
          {
              $this->dias_dinero_onChange();
          }
          if ('event_id_empleado_onchange' == $this->NM_ajax_opcao)
          {
              $this->id_empleado_onChange();
          }
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_id_empleado' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->id_empleado = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->id_empleado = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'] = array(); 
    }

   $old_value_fecha_solicitud = $this->fecha_solicitud;
   $old_value_id_empleado = $this->id_empleado;
   $old_value_dias_acumulados = $this->dias_acumulados;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_dias_solicitados = $this->dias_solicitados;
   $old_value_dias_dinero = $this->dias_dinero;
   $old_value_dinero = $this->dinero;
   $old_value_valor_labor_sup = $this->valor_labor_sup;
   $old_value_fecha_suspension = $this->fecha_suspension;
   $old_value_id_solicitud = $this->id_solicitud;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_empleado");

   $unformatted_value_fecha_solicitud = $this->fecha_solicitud;
   $unformatted_value_id_empleado = $this->id_empleado;
   $unformatted_value_dias_acumulados = $this->dias_acumulados;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_dias_solicitados = $this->dias_solicitados;
   $unformatted_value_dias_dinero = $this->dias_dinero;
   $unformatted_value_dinero = $this->dinero;
   $unformatted_value_valor_labor_sup = $this->valor_labor_sup;
   $unformatted_value_fecha_suspension = $this->fecha_suspension;
   $unformatted_value_id_solicitud = $this->id_solicitud;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE (activo = 1) AND concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->id_empleado), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fecha_solicitud = $old_value_fecha_solicitud;
   $this->id_empleado = $old_value_id_empleado;
   $this->dias_acumulados = $old_value_dias_acumulados;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->dias_solicitados = $old_value_dias_solicitados;
   $this->dias_dinero = $old_value_dias_dinero;
   $this->dinero = $old_value_dinero;
   $this->valor_labor_sup = $old_value_valor_labor_sup;
   $this->fecha_suspension = $old_value_fecha_suspension;
   $this->id_solicitud = $old_value_id_solicitud;
   $this->estado = $old_value_estado;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'][] = $rs->fields[0];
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
              $AjaxLim = 0;
              $aResponse = array();
              foreach ($aLookup as $sLkpIndex => $aLkpList)
              {
                  $AjaxLim++;
                  if ($AjaxLim > 10)
                  {
                      break;
                  }
                  foreach ($aLkpList as $sLkpIndex => $sLkpValue)
                  {
                      $sLkpIndex = str_replace(array("\r", "\n"), array('', '<br />'), $sLkpIndex);
                      $sLkpValue = str_replace(array("\r", "\n"), array('', '<br />'), $sLkpValue);
                      $aResponse[] = array('label' => $sLkpValue, 'value' => $sLkpIndex);
                  }
              }
              $oJson = new Services_JSON();
              echo $oJson->encode($aResponse);
              exit;
          }
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_rh_solicitud_vacaciones_directa_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Modulo vacaciones") ?></TITLE>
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
<form name="Fdown" method="get" action="form_rh_solicitud_vacaciones_directa_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_rh_solicitud_vacaciones_directa_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_rh_solicitud_vacaciones_directa_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_rh_solicitud_vacaciones_directa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_rh_solicitud_vacaciones_directa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_rh_solicitud_vacaciones_directa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
   function sc_btn_susp() 
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

      if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
      {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }

?>
        <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
    <SCRIPT type="text/javascript">
      var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
      var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
      var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
      var sc_userSweetAlertDisplayed = false;
    </SCRIPT>
    <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<?php
include_once("form_rh_solicitud_vacaciones_directa_mob_sajax_js.php");
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
    <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 </head>
  <body class="scFormPage">
      <table class="scFormTabela" align="center"><tr><td>
<?php
      $varloc_btn_php = array();
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->fecha_suspension) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension']))
          {
              $varloc_btn_php['fecha_suspension'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension'];
          }
          if (!isset($this->fecha_suspension) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension']))
          {
              $varloc_btn_php['fecha_suspension'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension'];
          }
          if (!isset($this->fecha_inicio) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_inicio']))
          {
              $varloc_btn_php['fecha_inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_inicio'];
          }
          if (!isset($this->fecha_final) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_final']))
          {
              $varloc_btn_php['fecha_final'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_final'];
          }
          if (!isset($this->id_solicitud) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud']))
          {
              $varloc_btn_php['id_solicitud'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud'];
          }
          if (!isset($this->dsf) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsf']))
          {
              $varloc_btn_php['dsf'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsf'];
          }
          if (!isset($this->fecha_suspension) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension']))
          {
              $varloc_btn_php['fecha_suspension'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension'];
          }
          if (!isset($this->fecha_suspension) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension']))
          {
              $varloc_btn_php['fecha_suspension'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension'];
          }
          if (!isset($this->id_solicitud) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud']))
          {
              $varloc_btn_php['id_solicitud'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud'];
          }
          if (!isset($this->fecha_suspension) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension']))
          {
              $varloc_btn_php['fecha_suspension'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['fecha_suspension'];
          }
          if (!isset($this->dsn) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsn']))
          {
              $varloc_btn_php['dsn'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsn'];
          }
          if (!isset($this->dsn) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsn']))
          {
              $varloc_btn_php['dsn'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsn'];
          }
          if (!isset($this->id_solicitud) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud']))
          {
              $varloc_btn_php['id_solicitud'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud'];
          }
      }
      $nm_f_saida = "form_rh_solicitud_vacaciones_directa_mob.php";
      nm_limpa_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_sep']) ; 
      nm_limpa_numero($this->id_empleado, $this->field_config['id_empleado']['symbol_grp']) ; 
      nm_limpa_numero($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_sep']) ; 
      nm_limpa_data($this->fecha_final, $this->field_config['fecha_final']['date_sep']) ; 
      nm_limpa_numero($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp']) ; 
      nm_limpa_numero($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp']) ; 
      if (!empty($this->field_config['dinero']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_mon']); 
          nm_limpa_valor($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valor_labor_sup']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_mon']); 
          nm_limpa_valor($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp']) ; 
      }
      nm_limpa_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_sep']) ; 
      nm_limpa_numero($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  if($this->fecha_suspension  != NULL){
	 
      $nm_select = "select id_solicitud from rh_solicitud_vacaciones where '$this->fecha_suspension' between '$this->fecha_inicio' and 			'$this->fecha_final' and id_solicitud=$this->id_solicitud "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->id_solicitud != "")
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
     } 
;

	if(!empty ($this->dsf )){
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select id_novedadnom, str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20), cantidad, novliquidada, DATE_ADD(str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20), INTERVAL (cantidad-1) DAY) as f_fin, (DAY('$this->fecha_suspension')-DAY(str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20))),(cantidad-(DAY('$this->fecha_suspension')-DAY(str_replace (convert(char(10),finicio,102), '.', '-') + ' ' + convert(char(8),finicio,20)))) as 0 from rh_novedadnom where novedad=43 and id_hija=$this->id_solicitud  and '$this->fecha_suspension' between finicio and 					DATE_ADD(finicio, INTERVAL (cantidad-1) DAY)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select id_novedadnom, convert(char(19),finicio,121), cantidad, novliquidada, DATE_ADD(convert(char(19),finicio,121), INTERVAL (cantidad-1) DAY) as f_fin, (DAY('$this->fecha_suspension')-DAY(convert(char(19),finicio,121))),(cantidad-(DAY('$this->fecha_suspension')-DAY(convert(char(19),finicio,121)))) as 0 from rh_novedadnom where novedad=43 and id_hija=$this->id_solicitud  and '$this->fecha_suspension' between finicio and 					DATE_ADD(finicio, INTERVAL (cantidad-1) DAY)"; 
      }
      else
      { 
          $nm_select = "select id_novedadnom,finicio,cantidad,novliquidada,DATE_ADD(finicio, INTERVAL (cantidad-1) DAY) as f_fin,
		(DAY('$this->fecha_suspension')-DAY(finicio)),(cantidad-(DAY('$this->fecha_suspension')-DAY(finicio))) 
		from rh_novedadnom where novedad=43 and id_hija=$this->id_solicitud  and '$this->fecha_suspension' between finicio and 					DATE_ADD(finicio, INTERVAL (cantidad-1) DAY)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsn = array();
     if ($this->id_solicitud != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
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
     } 
;
		$contar=count($this->dsn );
		if(!empty($this->dsn )){
			$iden=$this->dsn[0][0];
			$cant_day=$this->dsn[0][5];
			$cant_day1=$this->dsn[0][6];
			
     $nm_select ="UPDATE rh_novedadnom SET cantidad=$cant_day where id_novedadnom=$iden"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
     $nm_select ="DELETE FROM rh_novedadnom  where id_hija=$this->id_solicitud  and novedad=43 and novliquidada=0 and 						id_novedadnom > $iden"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
			
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No existen novedades asociadas";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen novedades asociadas";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_susp();
    return;
}
}
	
	}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Fecha no está dentro de los días de las vacaciones";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Fecha no está dentro de los días de las vacaciones";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_susp();
    return;
}
}
	
	
	
}else{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Fecha de suspención esta vacia";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Fecha de suspención esta vacia";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_susp();
    return;
}
}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_susp(); 
   }
   function SC_exit_susp() 
   {
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="id_solicitud" value="<?php echo $this->form_encode_input($this->id_solicitud) ?>"/>
      <input type=hidden name="nmgp_opcao" value="<?php echo $this->form_encode_input($nmgp_opcao_saida_php); ?>"/>
      <input type=hidden name="nmgp_opc_ant" value="<?php echo $this->form_encode_input($nmgp_opc_ant_saida_php); ?>"/>
      <input type=submit name="nmgp_bok" value="<?php echo $this->Ini->Nm_lang['lang_btns_cfrm'] ?>"/>
      </form>
      </td></tr></table>
      </body>
      </html>
<?php
       if (isset($this->redir_modal) && !empty($this->redir_modal))
       {
           echo "<script type=\"text/javascript\">" . $this->redir_modal . "</script>";
           $this->redir_modal = "";
       }
   }
   function sc_btn_final() 
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

      if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
      {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }

?>
        <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
    <SCRIPT type="text/javascript">
      var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
      var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
      var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
      var sc_userSweetAlertDisplayed = false;
    </SCRIPT>
    <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<?php
include_once("form_rh_solicitud_vacaciones_directa_mob_sajax_js.php");
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
    <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 </head>
  <body class="scFormPage">
      <table class="scFormTabela" align="center"><tr><td>
<?php
      $varloc_btn_php = array();
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->estado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['estado']))
          {
              $varloc_btn_php['estado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['estado'];
          }
          if (!isset($this->dias_dinero) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dias_dinero']))
          {
              $varloc_btn_php['dias_dinero'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dias_dinero'];
          }
          if (!isset($this->dsv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsv']))
          {
              $varloc_btn_php['dsv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['dsv'];
          }
          if (!isset($this->id_solicitud) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud']))
          {
              $varloc_btn_php['id_solicitud'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form']['id_solicitud'];
          }
      }
      $nm_f_saida = "form_rh_solicitud_vacaciones_directa_mob.php";
      nm_limpa_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_sep']) ; 
      nm_limpa_numero($this->id_empleado, $this->field_config['id_empleado']['symbol_grp']) ; 
      nm_limpa_numero($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_sep']) ; 
      nm_limpa_data($this->fecha_final, $this->field_config['fecha_final']['date_sep']) ; 
      nm_limpa_numero($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp']) ; 
      nm_limpa_numero($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp']) ; 
      if (!empty($this->field_config['dinero']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_mon']); 
          nm_limpa_valor($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valor_labor_sup']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_mon']); 
          nm_limpa_valor($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp']) ; 
      }
      nm_limpa_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_sep']) ; 
      nm_limpa_numero($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  if($this->estado ==3){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "SOLICITUD DE VACACIONES YA ESTA FINALIZADA, VERIFIQUE LAS NOVEDADES CREADAS";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "SOLICITUD DE VACACIONES YA ESTA FINALIZADA, VERIFIQUE LAS NOVEDADES CREADAS";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_final();
    return;
}
}else{
	$dianc=0;
	if($this->dias_dinero  > 0){
		 
      $nm_select = "SELECT idnovedades FROM rh_novedades WHERE con_dian=30 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
;
		if(empty ($this->dsv )){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO EXISTE LA NOVEDAD VACACIONES COMPENSADAS, VERIFIQUE EL CONCEPTO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO EXISTE LA NOVEDAD VACACIONES COMPENSADAS, VERIFIQUE EL CONCEPTO";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_final();
    return;
}
}else{
			$dianc=$this->dsv[0][0];
		}
	}

	$this->aprobacion($dianc);
	
     $nm_select ="UPDATE rh_solicitud_vacaciones set estado=3 where id_solicitud=$this->id_solicitud "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_final(); 
   }
   function SC_exit_final() 
   {
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="id_solicitud" value="<?php echo $this->form_encode_input($this->id_solicitud) ?>"/>
      <input type=hidden name="nmgp_opcao" value="<?php echo $this->form_encode_input($nmgp_opcao_saida_php); ?>"/>
      <input type=hidden name="nmgp_opc_ant" value="<?php echo $this->form_encode_input($nmgp_opc_ant_saida_php); ?>"/>
      <input type=submit name="nmgp_bok" value="<?php echo $this->Ini->Nm_lang['lang_btns_cfrm'] ?>"/>
      </form>
      </td></tr></table>
      </body>
      </html>
<?php
       if (isset($this->redir_modal) && !empty($this->redir_modal))
       {
           echo "<script type=\"text/javascript\">" . $this->redir_modal . "</script>";
           $this->redir_modal = "";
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
           case 'fecha_solicitud':
               return "Fecha Solicitud";
               break;
           case 'id_empleado':
               return "Empleado";
               break;
           case 'dias_acumulados':
               return "Vacaciones acumuladas (dias)";
               break;
           case 'fecha_inicio':
               return "Fecha de Inicio de Vacaciones:";
               break;
           case 'fecha_final':
               return "Se Reportará a Trabajar el:";
               break;
           case 'dias_solicitados':
               return "Dias Solicitados";
               break;
           case 'dias_dinero':
               return "Dias a Pagar en Dinero";
               break;
           case 'dinero':
               return "Equivalente en dinero";
               break;
           case 'valor_labor_sup':
               return "Valor de labor suplementaria ";
               break;
           case 'fecha_suspension':
               return "Fecha Suspension";
               break;
           case 'id_solicitud':
               return "Id Solicitud";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'aprobador':
               return "Aprobador";
               break;
           case 'fecha_aprobacion':
               return "Fecha Aprobacion";
               break;
           case 'comentarios_aplicante':
               return "";
               break;
           case 'comentarios_jefe':
               return "Comentarios Jefe";
               break;
           case 'comentarios_rh':
               return "Comentarios Rh";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_rh_solicitud_vacaciones_directa_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_rh_solicitud_vacaciones_directa_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_rh_solicitud_vacaciones_directa_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_rh_solicitud_vacaciones_directa_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha_solicitud' == $filtro)
        $this->ValidateField_fecha_solicitud($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_empleado' == $filtro)
        $this->ValidateField_id_empleado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dias_acumulados' == $filtro)
        $this->ValidateField_dias_acumulados($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_inicio' == $filtro)
        $this->ValidateField_fecha_inicio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_final' == $filtro)
        $this->ValidateField_fecha_final($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dias_solicitados' == $filtro)
        $this->ValidateField_dias_solicitados($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dias_dinero' == $filtro)
        $this->ValidateField_dias_dinero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dinero' == $filtro)
        $this->ValidateField_dinero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_labor_sup' == $filtro)
        $this->ValidateField_valor_labor_sup($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_suspension' == $filtro)
        $this->ValidateField_fecha_suspension($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_solicitud' == $filtro)
        $this->ValidateField_id_solicitud($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_fecha_solicitud(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_solicitud']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_solicitud']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_solicitud']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_solicitud']['date_sep']) ; 
          if (trim($this->fecha_solicitud) != "")  
          { 
              if ($teste_validade->Data($this->fecha_solicitud, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Solicitud; " ; 
                  if (!isset($Campos_Erros['fecha_solicitud']))
                  {
                      $Campos_Erros['fecha_solicitud'] = array();
                  }
                  $Campos_Erros['fecha_solicitud'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_solicitud']) || !is_array($this->NM_ajax_info['errList']['fecha_solicitud']))
                  {
                      $this->NM_ajax_info['errList']['fecha_solicitud'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_solicitud'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_solicitud']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_solicitud'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Solicitud" ; 
              if (!isset($Campos_Erros['fecha_solicitud']))
              {
                  $Campos_Erros['fecha_solicitud'] = array();
              }
              $Campos_Erros['fecha_solicitud'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_solicitud']) || !is_array($this->NM_ajax_info['errList']['fecha_solicitud']))
                  {
                      $this->NM_ajax_info['errList']['fecha_solicitud'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_solicitud'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_solicitud']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_solicitud';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_solicitud

    function ValidateField_id_empleado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->id_empleado, $this->field_config['id_empleado']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_empleado != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_empleado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Empleado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_empleado']))
                  {
                      $Campos_Erros['id_empleado'] = array();
                  }
                  $Campos_Erros['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_empleado']) || !is_array($this->NM_ajax_info['errList']['id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_empleado, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Empleado; " ; 
                  if (!isset($Campos_Erros['id_empleado']))
                  {
                      $Campos_Erros['id_empleado'] = array();
                  }
                  $Campos_Erros['id_empleado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_empleado']) || !is_array($this->NM_ajax_info['errList']['id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_empleado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['id_empleado'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Empleado" ; 
              if (!isset($Campos_Erros['id_empleado']))
              {
                  $Campos_Erros['id_empleado'] = array();
              }
              $Campos_Erros['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['id_empleado']) || !is_array($this->NM_ajax_info['errList']['id_empleado']))
                  {
                      $this->NM_ajax_info['errList']['id_empleado'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_empleado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_empleado

    function ValidateField_dias_acumulados(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dias_acumulados === "" || is_null($this->dias_acumulados))  
      { 
          $this->dias_acumulados = 0;
          $this->sc_force_zero[] = 'dias_acumulados';
      } 
      nm_limpa_numero($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dias_acumulados != '')  
          { 
              $iTestSize = 3;
              if ('-' == substr($this->dias_acumulados, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->dias_acumulados, -1))
              {
                  $iTestSize++;
                  $this->dias_acumulados = '-' . substr($this->dias_acumulados, 0, -1);
              }
              if (strlen($this->dias_acumulados) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vacaciones acumuladas (dias): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dias_acumulados']))
                  {
                      $Campos_Erros['dias_acumulados'] = array();
                  }
                  $Campos_Erros['dias_acumulados'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dias_acumulados']) || !is_array($this->NM_ajax_info['errList']['dias_acumulados']))
                  {
                      $this->NM_ajax_info['errList']['dias_acumulados'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_acumulados'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dias_acumulados, 3, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vacaciones acumuladas (dias); " ; 
                  if (!isset($Campos_Erros['dias_acumulados']))
                  {
                      $Campos_Erros['dias_acumulados'] = array();
                  }
                  $Campos_Erros['dias_acumulados'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dias_acumulados']) || !is_array($this->NM_ajax_info['errList']['dias_acumulados']))
                  {
                      $this->NM_ajax_info['errList']['dias_acumulados'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_acumulados'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dias_acumulados';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dias_acumulados

    function ValidateField_fecha_inicio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_inicio']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_inicio']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_inicio']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_inicio']['date_sep']) ; 
          if (trim($this->fecha_inicio) != "")  
          { 
              if ($teste_validade->Data($this->fecha_inicio, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha de Inicio de Vacaciones:; " ; 
                  if (!isset($Campos_Erros['fecha_inicio']))
                  {
                      $Campos_Erros['fecha_inicio'] = array();
                  }
                  $Campos_Erros['fecha_inicio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_inicio']) || !is_array($this->NM_ajax_info['errList']['fecha_inicio']))
                  {
                      $this->NM_ajax_info['errList']['fecha_inicio'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_inicio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_inicio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_inicio'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha de Inicio de Vacaciones:" ; 
              if (!isset($Campos_Erros['fecha_inicio']))
              {
                  $Campos_Erros['fecha_inicio'] = array();
              }
              $Campos_Erros['fecha_inicio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_inicio']) || !is_array($this->NM_ajax_info['errList']['fecha_inicio']))
                  {
                      $this->NM_ajax_info['errList']['fecha_inicio'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_inicio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_inicio']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_inicio';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_inicio

    function ValidateField_fecha_final(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_final, $this->field_config['fecha_final']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_final']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_final']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_final']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_final']['date_sep']) ; 
          if (trim($this->fecha_final) != "")  
          { 
              if ($teste_validade->Data($this->fecha_final, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Se Reportará a Trabajar el:; " ; 
                  if (!isset($Campos_Erros['fecha_final']))
                  {
                      $Campos_Erros['fecha_final'] = array();
                  }
                  $Campos_Erros['fecha_final'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_final']) || !is_array($this->NM_ajax_info['errList']['fecha_final']))
                  {
                      $this->NM_ajax_info['errList']['fecha_final'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_final'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_final']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['fecha_final'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Se Reportará a Trabajar el:" ; 
              if (!isset($Campos_Erros['fecha_final']))
              {
                  $Campos_Erros['fecha_final'] = array();
              }
              $Campos_Erros['fecha_final'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_final']) || !is_array($this->NM_ajax_info['errList']['fecha_final']))
                  {
                      $this->NM_ajax_info['errList']['fecha_final'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_final'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_final']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_final';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_final

    function ValidateField_dias_solicitados(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dias_solicitados != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->dias_solicitados) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dias Solicitados: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dias_solicitados']))
                  {
                      $Campos_Erros['dias_solicitados'] = array();
                  }
                  $Campos_Erros['dias_solicitados'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dias_solicitados']) || !is_array($this->NM_ajax_info['errList']['dias_solicitados']))
                  {
                      $this->NM_ajax_info['errList']['dias_solicitados'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_solicitados'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dias_solicitados, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dias Solicitados; " ; 
                  if (!isset($Campos_Erros['dias_solicitados']))
                  {
                      $Campos_Erros['dias_solicitados'] = array();
                  }
                  $Campos_Erros['dias_solicitados'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dias_solicitados']) || !is_array($this->NM_ajax_info['errList']['dias_solicitados']))
                  {
                      $this->NM_ajax_info['errList']['dias_solicitados'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_solicitados'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['dias_solicitados']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['dias_solicitados'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Dias Solicitados" ; 
              if (!isset($Campos_Erros['dias_solicitados']))
              {
                  $Campos_Erros['dias_solicitados'] = array();
              }
              $Campos_Erros['dias_solicitados'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['dias_solicitados']) || !is_array($this->NM_ajax_info['errList']['dias_solicitados']))
                  {
                      $this->NM_ajax_info['errList']['dias_solicitados'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_solicitados'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dias_solicitados';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dias_solicitados

    function ValidateField_dias_dinero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dias_dinero != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->dias_dinero) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dias a Pagar en Dinero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dias_dinero']))
                  {
                      $Campos_Erros['dias_dinero'] = array();
                  }
                  $Campos_Erros['dias_dinero'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dias_dinero']) || !is_array($this->NM_ajax_info['errList']['dias_dinero']))
                  {
                      $this->NM_ajax_info['errList']['dias_dinero'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_dinero'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dias_dinero, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dias a Pagar en Dinero; " ; 
                  if (!isset($Campos_Erros['dias_dinero']))
                  {
                      $Campos_Erros['dias_dinero'] = array();
                  }
                  $Campos_Erros['dias_dinero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dias_dinero']) || !is_array($this->NM_ajax_info['errList']['dias_dinero']))
                  {
                      $this->NM_ajax_info['errList']['dias_dinero'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_dinero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['dias_dinero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['php_cmp_required']['dias_dinero'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Dias a Pagar en Dinero" ; 
              if (!isset($Campos_Erros['dias_dinero']))
              {
                  $Campos_Erros['dias_dinero'] = array();
              }
              $Campos_Erros['dias_dinero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['dias_dinero']) || !is_array($this->NM_ajax_info['errList']['dias_dinero']))
                  {
                      $this->NM_ajax_info['errList']['dias_dinero'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_dinero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dias_dinero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dias_dinero

    function ValidateField_dinero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dinero === "" || is_null($this->dinero))  
      { 
          $this->dinero = 0;
          $this->sc_force_zero[] = 'dinero';
      } 
      if (!empty($this->field_config['dinero']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_mon']); 
          nm_limpa_valor($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp']) ; 
          if ('.' == substr($this->dinero, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dinero, 1)))
              {
                  $this->dinero = '';
              }
              else
              {
                  $this->dinero = '0' . $this->dinero;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dinero != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->dinero, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->dinero, -1))
              {
                  $iTestSize++;
                  $this->dinero = '-' . substr($this->dinero, 0, -1);
              }
              if (strlen($this->dinero) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Equivalente en dinero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dinero']))
                  {
                      $Campos_Erros['dinero'] = array();
                  }
                  $Campos_Erros['dinero'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dinero']) || !is_array($this->NM_ajax_info['errList']['dinero']))
                  {
                      $this->NM_ajax_info['errList']['dinero'] = array();
                  }
                  $this->NM_ajax_info['errList']['dinero'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dinero, 20, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Equivalente en dinero; " ; 
                  if (!isset($Campos_Erros['dinero']))
                  {
                      $Campos_Erros['dinero'] = array();
                  }
                  $Campos_Erros['dinero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dinero']) || !is_array($this->NM_ajax_info['errList']['dinero']))
                  {
                      $this->NM_ajax_info['errList']['dinero'] = array();
                  }
                  $this->NM_ajax_info['errList']['dinero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dinero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dinero

    function ValidateField_valor_labor_sup(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->valor_labor_sup === "" || is_null($this->valor_labor_sup))  
      { 
          $this->valor_labor_sup = 0;
          $this->sc_force_zero[] = 'valor_labor_sup';
      } 
      if (!empty($this->field_config['valor_labor_sup']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_mon']); 
          nm_limpa_valor($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp']) ; 
          if ('.' == substr($this->valor_labor_sup, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_labor_sup, 1)))
              {
                  $this->valor_labor_sup = '';
              }
              else
              {
                  $this->valor_labor_sup = '0' . $this->valor_labor_sup;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_labor_sup != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_labor_sup) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor de labor suplementaria : " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_labor_sup']))
                  {
                      $Campos_Erros['valor_labor_sup'] = array();
                  }
                  $Campos_Erros['valor_labor_sup'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_labor_sup']) || !is_array($this->NM_ajax_info['errList']['valor_labor_sup']))
                  {
                      $this->NM_ajax_info['errList']['valor_labor_sup'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_labor_sup'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_labor_sup, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor de labor suplementaria ; " ; 
                  if (!isset($Campos_Erros['valor_labor_sup']))
                  {
                      $Campos_Erros['valor_labor_sup'] = array();
                  }
                  $Campos_Erros['valor_labor_sup'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_labor_sup']) || !is_array($this->NM_ajax_info['errList']['valor_labor_sup']))
                  {
                      $this->NM_ajax_info['errList']['valor_labor_sup'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_labor_sup'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valor_labor_sup';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valor_labor_sup

    function ValidateField_fecha_suspension(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_suspension']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_suspension']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_suspension']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_suspension']['date_sep']) ; 
          if (trim($this->fecha_suspension) != "")  
          { 
              if ($teste_validade->Data($this->fecha_suspension, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Suspension; " ; 
                  if (!isset($Campos_Erros['fecha_suspension']))
                  {
                      $Campos_Erros['fecha_suspension'] = array();
                  }
                  $Campos_Erros['fecha_suspension'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_suspension']) || !is_array($this->NM_ajax_info['errList']['fecha_suspension']))
                  {
                      $this->NM_ajax_info['errList']['fecha_suspension'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_suspension'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_suspension']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_suspension';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_suspension

    function ValidateField_id_solicitud(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_solicitud === "" || is_null($this->id_solicitud))  
      { 
          $this->id_solicitud = 0;
      } 
      nm_limpa_numero($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_solicitud != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_solicitud) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Solicitud: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_solicitud']))
                  {
                      $Campos_Erros['id_solicitud'] = array();
                  }
                  $Campos_Erros['id_solicitud'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_solicitud']) || !is_array($this->NM_ajax_info['errList']['id_solicitud']))
                  {
                      $this->NM_ajax_info['errList']['id_solicitud'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_solicitud'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_solicitud, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Solicitud; " ; 
                  if (!isset($Campos_Erros['id_solicitud']))
                  {
                      $Campos_Erros['id_solicitud'] = array();
                  }
                  $Campos_Erros['id_solicitud'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_solicitud']) || !is_array($this->NM_ajax_info['errList']['id_solicitud']))
                  {
                      $this->NM_ajax_info['errList']['id_solicitud'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_solicitud'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_solicitud';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_solicitud

    function ValidateField_estado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->estado != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->estado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Estado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->estado, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Estado; " ; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'estado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_estado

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
    $this->nmgp_dados_form['fecha_solicitud'] = (strlen(trim($this->fecha_solicitud)) > 19) ? str_replace(".", ":", $this->fecha_solicitud) : trim($this->fecha_solicitud);
    $this->nmgp_dados_form['id_empleado'] = $this->id_empleado;
    $this->nmgp_dados_form['dias_acumulados'] = $this->dias_acumulados;
    $this->nmgp_dados_form['fecha_inicio'] = (strlen(trim($this->fecha_inicio)) > 19) ? str_replace(".", ":", $this->fecha_inicio) : trim($this->fecha_inicio);
    $this->nmgp_dados_form['fecha_final'] = (strlen(trim($this->fecha_final)) > 19) ? str_replace(".", ":", $this->fecha_final) : trim($this->fecha_final);
    $this->nmgp_dados_form['dias_solicitados'] = $this->dias_solicitados;
    $this->nmgp_dados_form['dias_dinero'] = $this->dias_dinero;
    $this->nmgp_dados_form['dinero'] = $this->dinero;
    $this->nmgp_dados_form['valor_labor_sup'] = $this->valor_labor_sup;
    $this->nmgp_dados_form['fecha_suspension'] = (strlen(trim($this->fecha_suspension)) > 19) ? str_replace(".", ":", $this->fecha_suspension) : trim($this->fecha_suspension);
    $this->nmgp_dados_form['id_solicitud'] = $this->id_solicitud;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['aprobador'] = $this->aprobador;
    $this->nmgp_dados_form['fecha_aprobacion'] = $this->fecha_aprobacion;
    $this->nmgp_dados_form['comentarios_aplicante'] = $this->comentarios_aplicante;
    $this->nmgp_dados_form['comentarios_jefe'] = $this->comentarios_jefe;
    $this->nmgp_dados_form['comentarios_rh'] = $this->comentarios_rh;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_solicitud'] = $this->fecha_solicitud;
      nm_limpa_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_sep']) ; 
      $this->Before_unformat['id_empleado'] = $this->id_empleado;
      nm_limpa_numero($this->id_empleado, $this->field_config['id_empleado']['symbol_grp']) ; 
      $this->Before_unformat['dias_acumulados'] = $this->dias_acumulados;
      nm_limpa_numero($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp']) ; 
      $this->Before_unformat['fecha_inicio'] = $this->fecha_inicio;
      nm_limpa_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_sep']) ; 
      $this->Before_unformat['fecha_final'] = $this->fecha_final;
      nm_limpa_data($this->fecha_final, $this->field_config['fecha_final']['date_sep']) ; 
      $this->Before_unformat['dias_solicitados'] = $this->dias_solicitados;
      nm_limpa_numero($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp']) ; 
      $this->Before_unformat['dias_dinero'] = $this->dias_dinero;
      nm_limpa_numero($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp']) ; 
      $this->Before_unformat['dinero'] = $this->dinero;
      if (!empty($this->field_config['dinero']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_mon']);
         nm_limpa_valor($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp']);
      }
      $this->Before_unformat['valor_labor_sup'] = $this->valor_labor_sup;
      if (!empty($this->field_config['valor_labor_sup']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_mon']);
         nm_limpa_valor($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp']);
      }
      $this->Before_unformat['fecha_suspension'] = $this->fecha_suspension;
      nm_limpa_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_sep']) ; 
      $this->Before_unformat['id_solicitud'] = $this->id_solicitud;
      nm_limpa_numero($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp']) ; 
      $this->Before_unformat['estado'] = $this->estado;
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->Before_unformat['aprobador'] = $this->aprobador;
      nm_limpa_numero($this->aprobador, $this->field_config['aprobador']['symbol_grp']) ; 
      $this->Before_unformat['fecha_aprobacion'] = $this->fecha_aprobacion;
      nm_limpa_data($this->fecha_aprobacion, $this->field_config['fecha_aprobacion']['date_sep']) ; 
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
      if ($Nome_Campo == "id_empleado")
      {
          nm_limpa_numero($this->id_empleado, $this->field_config['id_empleado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dias_acumulados")
      {
          nm_limpa_numero($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dias_solicitados")
      {
          nm_limpa_numero($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dias_dinero")
      {
          nm_limpa_numero($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dinero")
      {
          if (!empty($this->field_config['dinero']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_mon']);
             nm_limpa_valor($this->dinero, $this->field_config['dinero']['symbol_dec'], $this->field_config['dinero']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_labor_sup")
      {
          if (!empty($this->field_config['valor_labor_sup']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_mon']);
             nm_limpa_valor($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_dec'], $this->field_config['valor_labor_sup']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_solicitud")
      {
          nm_limpa_numero($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "aprobador")
      {
          nm_limpa_numero($this->aprobador, $this->field_config['aprobador']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_solicitud) && 'null' != $this->fecha_solicitud) || (!empty($format_fields) && isset($format_fields['fecha_solicitud'])))
      {
          nm_volta_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_format'], $this->field_config['fecha_solicitud']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_solicitud || '' == $this->fecha_solicitud)
      {
          $this->fecha_solicitud = '';
      }
      if ('' !== $this->id_empleado || (!empty($format_fields) && isset($format_fields['id_empleado'])))
      {
          nmgp_Form_Num_Val($this->id_empleado, $this->field_config['id_empleado']['symbol_grp'], $this->field_config['id_empleado']['symbol_dec'], "0", "S", $this->field_config['id_empleado']['format_neg'], "", "", "-", $this->field_config['id_empleado']['symbol_fmt']) ; 
      }
      if ('' !== $this->dias_acumulados || (!empty($format_fields) && isset($format_fields['dias_acumulados'])))
      {
          nmgp_Form_Num_Val($this->dias_acumulados, $this->field_config['dias_acumulados']['symbol_grp'], $this->field_config['dias_acumulados']['symbol_dec'], "0", "S", $this->field_config['dias_acumulados']['format_neg'], "", "", "-", $this->field_config['dias_acumulados']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_inicio) && 'null' != $this->fecha_inicio) || (!empty($format_fields) && isset($format_fields['fecha_inicio'])))
      {
          nm_volta_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_inicio, $this->field_config['fecha_inicio']['date_format'], $this->field_config['fecha_inicio']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_inicio || '' == $this->fecha_inicio)
      {
          $this->fecha_inicio = '';
      }
      if ((!empty($this->fecha_final) && 'null' != $this->fecha_final) || (!empty($format_fields) && isset($format_fields['fecha_final'])))
      {
          nm_volta_data($this->fecha_final, $this->field_config['fecha_final']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_final, $this->field_config['fecha_final']['date_format'], $this->field_config['fecha_final']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_final || '' == $this->fecha_final)
      {
          $this->fecha_final = '';
      }
      if ('' !== $this->dias_solicitados || (!empty($format_fields) && isset($format_fields['dias_solicitados'])))
      {
          nmgp_Form_Num_Val($this->dias_solicitados, $this->field_config['dias_solicitados']['symbol_grp'], $this->field_config['dias_solicitados']['symbol_dec'], "0", "S", $this->field_config['dias_solicitados']['format_neg'], "", "", "-", $this->field_config['dias_solicitados']['symbol_fmt']) ; 
      }
      if ('' !== $this->dias_dinero || (!empty($format_fields) && isset($format_fields['dias_dinero'])))
      {
          nmgp_Form_Num_Val($this->dias_dinero, $this->field_config['dias_dinero']['symbol_grp'], $this->field_config['dias_dinero']['symbol_dec'], "0", "S", $this->field_config['dias_dinero']['format_neg'], "", "", "-", $this->field_config['dias_dinero']['symbol_fmt']) ; 
      }
      if ('' !== $this->dinero || (!empty($format_fields) && isset($format_fields['dinero'])))
      {
          nmgp_Form_Num_Val($this->dinero, $this->field_config['dinero']['symbol_grp'], $this->field_config['dinero']['symbol_dec'], "0", "S", $this->field_config['dinero']['format_neg'], "", "", "-", $this->field_config['dinero']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['dinero']['symbol_mon'];
          $this->sc_add_currency($this->dinero, $sMonSymb, $this->field_config['dinero']['format_pos']); 
      }
      if ('' !== $this->valor_labor_sup || (!empty($format_fields) && isset($format_fields['valor_labor_sup'])))
      {
          nmgp_Form_Num_Val($this->valor_labor_sup, $this->field_config['valor_labor_sup']['symbol_grp'], $this->field_config['valor_labor_sup']['symbol_dec'], "2", "S", $this->field_config['valor_labor_sup']['format_neg'], "", "", "-", $this->field_config['valor_labor_sup']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_suspension) && 'null' != $this->fecha_suspension) || (!empty($format_fields) && isset($format_fields['fecha_suspension'])))
      {
          nm_volta_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_suspension, $this->field_config['fecha_suspension']['date_format'], $this->field_config['fecha_suspension']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_suspension || '' == $this->fecha_suspension)
      {
          $this->fecha_suspension = '';
      }
      if ('' !== $this->id_solicitud || (!empty($format_fields) && isset($format_fields['id_solicitud'])))
      {
          nmgp_Form_Num_Val($this->id_solicitud, $this->field_config['id_solicitud']['symbol_grp'], $this->field_config['id_solicitud']['symbol_dec'], "0", "S", $this->field_config['id_solicitud']['format_neg'], "", "", "-", $this->field_config['id_solicitud']['symbol_fmt']) ; 
      }
      if ('' !== $this->estado || (!empty($format_fields) && isset($format_fields['estado'])))
      {
          nmgp_Form_Num_Val($this->estado, $this->field_config['estado']['symbol_grp'], $this->field_config['estado']['symbol_dec'], "0", "S", $this->field_config['estado']['format_neg'], "", "", "-", $this->field_config['estado']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_solicitud']['date_format'];
      if ($this->fecha_solicitud != "")  
      { 
          nm_conv_data($this->fecha_solicitud, $this->field_config['fecha_solicitud']['date_format']) ; 
          $this->fecha_solicitud_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_solicitud_hora = substr($this->fecha_solicitud_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_solicitud_hora = substr($this->fecha_solicitud_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_solicitud_hora = substr($this->fecha_solicitud_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_solicitud_hora = substr($this->fecha_solicitud_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_solicitud_hora = substr($this->fecha_solicitud_hora, 0, -4);
          }
      } 
      if ($this->fecha_solicitud == "" && $use_null)  
      { 
          $this->fecha_solicitud = "null" ; 
      } 
      $this->field_config['fecha_solicitud']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_inicio']['date_format'];
      if ($this->fecha_inicio != "")  
      { 
          nm_conv_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_format']) ; 
          $this->fecha_inicio_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_inicio_hora = substr($this->fecha_inicio_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_inicio_hora = substr($this->fecha_inicio_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_inicio_hora = substr($this->fecha_inicio_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_inicio_hora = substr($this->fecha_inicio_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_inicio_hora = substr($this->fecha_inicio_hora, 0, -4);
          }
      } 
      if ($this->fecha_inicio == "" && $use_null)  
      { 
          $this->fecha_inicio = "null" ; 
      } 
      $this->field_config['fecha_inicio']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_final']['date_format'];
      if ($this->fecha_final != "")  
      { 
          nm_conv_data($this->fecha_final, $this->field_config['fecha_final']['date_format']) ; 
          $this->fecha_final_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_final_hora = substr($this->fecha_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_final_hora = substr($this->fecha_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_final_hora = substr($this->fecha_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_final_hora = substr($this->fecha_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_final_hora = substr($this->fecha_final_hora, 0, -4);
          }
      } 
      if ($this->fecha_final == "" && $use_null)  
      { 
          $this->fecha_final = "null" ; 
      } 
      $this->field_config['fecha_final']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_suspension']['date_format'];
      if ($this->fecha_suspension != "")  
      { 
          nm_conv_data($this->fecha_suspension, $this->field_config['fecha_suspension']['date_format']) ; 
          $this->fecha_suspension_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_suspension_hora = substr($this->fecha_suspension_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_suspension_hora = substr($this->fecha_suspension_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_suspension_hora = substr($this->fecha_suspension_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_suspension_hora = substr($this->fecha_suspension_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_suspension_hora = substr($this->fecha_suspension_hora, 0, -4);
          }
      } 
      if ($this->fecha_suspension == "" && $use_null)  
      { 
          $this->fecha_suspension = "null" ; 
      } 
      $this->field_config['fecha_suspension']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha_solicitud();
          $this->ajax_return_values_id_empleado();
          $this->ajax_return_values_dias_acumulados();
          $this->ajax_return_values_fecha_inicio();
          $this->ajax_return_values_fecha_final();
          $this->ajax_return_values_dias_solicitados();
          $this->ajax_return_values_dias_dinero();
          $this->ajax_return_values_dinero();
          $this->ajax_return_values_valor_labor_sup();
          $this->ajax_return_values_fecha_suspension();
          $this->ajax_return_values_id_solicitud();
          $this->ajax_return_values_estado();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_solicitud']['keyVal'] = form_rh_solicitud_vacaciones_directa_mob_pack_protect_string($this->nmgp_dados_form['id_solicitud']);
          }
   } // ajax_return_values

          //----- fecha_solicitud
   function ajax_return_values_fecha_solicitud($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_solicitud", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_solicitud);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_solicitud'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id_empleado
   function ajax_return_values_id_empleado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_empleado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_empleado);
              $aLookup = array();
              $this->_tmp_lookup_id_empleado = $this->id_empleado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'] = array(); 
    }

   $old_value_fecha_solicitud = $this->fecha_solicitud;
   $old_value_id_empleado = $this->id_empleado;
   $old_value_dias_acumulados = $this->dias_acumulados;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_dias_solicitados = $this->dias_solicitados;
   $old_value_dias_dinero = $this->dias_dinero;
   $old_value_dinero = $this->dinero;
   $old_value_valor_labor_sup = $this->valor_labor_sup;
   $old_value_fecha_suspension = $this->fecha_suspension;
   $old_value_id_solicitud = $this->id_solicitud;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_empleado");

   $unformatted_value_fecha_solicitud = $this->fecha_solicitud;
   $unformatted_value_id_empleado = $this->id_empleado;
   $unformatted_value_dias_acumulados = $this->dias_acumulados;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_dias_solicitados = $this->dias_solicitados;
   $unformatted_value_dias_dinero = $this->dias_dinero;
   $unformatted_value_dinero = $this->dinero;
   $unformatted_value_valor_labor_sup = $this->valor_labor_sup;
   $unformatted_value_fecha_suspension = $this->fecha_suspension;
   $unformatted_value_id_solicitud = $this->id_solicitud;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo = 1) AND id_t = " . substr($this->Db->qstr($this->id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fecha_solicitud = $old_value_fecha_solicitud;
   $this->id_empleado = $old_value_id_empleado;
   $this->dias_acumulados = $old_value_dias_acumulados;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->dias_solicitados = $old_value_dias_solicitados;
   $this->dias_dinero = $old_value_dias_dinero;
   $this->dinero = $old_value_dinero;
   $this->valor_labor_sup = $old_value_valor_labor_sup;
   $this->fecha_suspension = $old_value_fecha_suspension;
   $this->id_solicitud = $old_value_id_solicitud;
   $this->estado = $old_value_estado;

   if ('' != $this->id_empleado && '' != $this->id_empleado && '' != $this->id_empleado && '' != $this->id_empleado && '' != $this->id_empleado && '' != $this->id_empleado && '' != $this->id_empleado)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['Lookup_id_empleado'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_empleado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_id_empleado),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_empleado']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_empleado']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_empleado']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_id_empleado))]) ? $aLookup[0][form_rh_solicitud_vacaciones_directa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_id_empleado))] : "";
          $this->NM_ajax_info['fldList']['id_empleado_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- dias_acumulados
   function ajax_return_values_dias_acumulados($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dias_acumulados", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dias_acumulados);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dias_acumulados'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_inicio
   function ajax_return_values_fecha_inicio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_inicio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_inicio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_inicio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_final
   function ajax_return_values_fecha_final($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_final", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_final);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_final'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dias_solicitados
   function ajax_return_values_dias_solicitados($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dias_solicitados", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dias_solicitados);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dias_solicitados'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dias_dinero
   function ajax_return_values_dias_dinero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dias_dinero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dias_dinero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dias_dinero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dinero
   function ajax_return_values_dinero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dinero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dinero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dinero'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_labor_sup
   function ajax_return_values_valor_labor_sup($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_labor_sup", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_labor_sup);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_labor_sup'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_suspension
   function ajax_return_values_fecha_suspension($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_suspension", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_suspension);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_suspension'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id_solicitud
   function ajax_return_values_id_solicitud($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_solicitud", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_solicitud);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_solicitud'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_solicitud", $this->form_encode_input($sTmpValue))),
              );
          }
   }

          //----- estado
   function ajax_return_values_estado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['estado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  







$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
      }
      $this->nm_guardar_campos();
      if ($bFormat) $this->nm_formatar_campos();
  }
//
//----------------------------------------------------
//-----> 
//----------------------------------------------------
//
   function nm_troca_decimal($sc_parm1, $sc_parm2) 
   { 
      $this->dinero = str_replace($sc_parm1, $sc_parm2, $this->dinero); 
      $this->valor_labor_sup = str_replace($sc_parm1, $sc_parm2, $this->valor_labor_sup); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->dinero = "'" . $this->dinero . "'";
      $this->valor_labor_sup = "'" . $this->valor_labor_sup . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->dinero = str_replace("'", "", $this->dinero); 
      $this->valor_labor_sup = str_replace("'", "", $this->valor_labor_sup); 
   } 
//----------- 

   function return_after_insert()
   {
      global $sc_where;
      $sc_where_pos = " WHERE ((id_solicitud < $this->id_solicitud))";
      if ('' != $sc_where)
      {
          if ('where ' == strtolower(substr(trim($sc_where), 0, 6)))
          {
              $sc_where = substr(trim($sc_where), 6);
          }
          if ('and ' == strtolower(substr(trim($sc_where), 0, 4)))
          {
              $sc_where = substr(trim($sc_where), 4);
          }
          $sc_where_pos .= ' AND (' . $sc_where . ')';
          $sc_where = ' WHERE ' . $sc_where;
      }
      if ('' != $this->id_solicitud)
      {
          $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . $sc_where_pos;
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count;
          $rsc = $this->Db->Execute($nmgp_sel_count);
          if ($rsc === false && !$rsc->EOF)
          {
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg());
              exit;
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = $rsc->fields[0];
          $rsc->Close();
      }
   }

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
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_fecha_final = $this->fecha_final;
    $original_fecha_inicio = $this->fecha_inicio;
}
  $datei = strtotime($this->fecha_inicio );
$ano_ini =date('Y', $datei);
$mes_ini=date('m', $datei);
$dia_ini=date('d', $datei);

$datef = strtotime($this->fecha_final );
$ano_f =date('Y', $datef);
$mes_f=date('m', $datef);
$dia_f=date('d', $datef);


if($datef < $datei){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "FECHA FINAL INFERIOR A LA FECHA INICIAL";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "FECHA FINAL INFERIOR A LA FECHA INICIAL";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
        form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_fecha_final != $this->fecha_final || (isset($bFlagRead_fecha_final) && $bFlagRead_fecha_final)))
    {
        $this->ajax_return_values_fecha_final(true);
    }
    if (($original_fecha_inicio != $this->fecha_inicio || (isset($bFlagRead_fecha_inicio) && $bFlagRead_fecha_inicio)))
    {
        $this->ajax_return_values_fecha_inicio(true);
    }
}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
    $original_fecha_suspension = $this->fecha_suspension;
}
  if($this->estado ==3){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "SOLICITUD DE VACACIONES YA ESTA FINALIZADA, VERIFIQUE LAS NOVEDADES CREADAS";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "SOLICITUD DE VACACIONES YA ESTA FINALIZADA, VERIFIQUE LAS NOVEDADES CREADAS";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
        form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

if($this->fecha_suspension  == NULL){

	 
      $nm_select = "select id_novedadnom from rh_novedadnom where id_hija = '$this->id' and novedad = 43 and novliquidada=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ca = array();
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
                      $this->ds_ca[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ca = false;
          $this->ds_ca_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->ds_ca )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede modificar, ya la novedad se encuentra liquidada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede modificar, ya la novedad se encuentra liquidada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
        form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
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
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_fecha_suspension != $this->fecha_suspension || (isset($bFlagRead_fecha_suspension) && $bFlagRead_fecha_suspension)))
    {
        $this->ajax_return_values_fecha_suspension(true);
    }
}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_solicitud = $this->id_solicitud;
}
   
      $nm_select = "select id_novedadnom from rh_novedadnom where id_hija = '$this->id_solicitud' and 
(novedad = 43 or novedad = (SELECT idnovedades FROM rh_novedades WHERE con_dian=30 limit 1))
and novliquidada=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_inca = array();
     if ($this->id_solicitud != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
     } 
;

if(!empty ($this->ds_inca )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede modificar, ya la novedad se encuentra liquidada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_rh_solicitud_vacaciones_directa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede modificar, ya la novedad se encuentra liquidada";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
        form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}else{
	
     $nm_select ="DELETE FROM rh_novedadnom WHERE id_hija=$this->id_solicitud  and  novliquidada=0 and (novedad= 43 or  	novedad =(SELECT idnovedades FROM rh_novedades WHERE con_dian=30 limit 1))"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_solicitud != $this->id_solicitud || (isset($bFlagRead_id_solicitud) && $bFlagRead_id_solicitud)))
    {
        $this->ajax_return_values_id_solicitud(true);
    }
}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['fecha_solicitud'] = $this->fecha_solicitud;
      $NM_val_form['id_empleado'] = $this->id_empleado;
      $NM_val_form['dias_acumulados'] = $this->dias_acumulados;
      $NM_val_form['fecha_inicio'] = $this->fecha_inicio;
      $NM_val_form['fecha_final'] = $this->fecha_final;
      $NM_val_form['dias_solicitados'] = $this->dias_solicitados;
      $NM_val_form['dias_dinero'] = $this->dias_dinero;
      $NM_val_form['dinero'] = $this->dinero;
      $NM_val_form['valor_labor_sup'] = $this->valor_labor_sup;
      $NM_val_form['fecha_suspension'] = $this->fecha_suspension;
      $NM_val_form['id_solicitud'] = $this->id_solicitud;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['aprobador'] = $this->aprobador;
      $NM_val_form['fecha_aprobacion'] = $this->fecha_aprobacion;
      $NM_val_form['comentarios_aplicante'] = $this->comentarios_aplicante;
      $NM_val_form['comentarios_jefe'] = $this->comentarios_jefe;
      $NM_val_form['comentarios_rh'] = $this->comentarios_rh;
      if ($this->id_solicitud === "" || is_null($this->id_solicitud))  
      { 
          $this->id_solicitud = 0;
      } 
      if ($this->id_empleado === "" || is_null($this->id_empleado))  
      { 
          $this->id_empleado = 0;
          $this->sc_force_zero[] = 'id_empleado';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->dias_acumulados === "" || is_null($this->dias_acumulados))  
      { 
          $this->dias_acumulados = 0;
          $this->sc_force_zero[] = 'dias_acumulados';
      } 
      if ($this->dias_solicitados === "" || is_null($this->dias_solicitados))  
      { 
          $this->dias_solicitados = 0;
          $this->sc_force_zero[] = 'dias_solicitados';
      } 
      if ($this->dias_dinero === "" || is_null($this->dias_dinero))  
      { 
          $this->dias_dinero = 0;
          $this->sc_force_zero[] = 'dias_dinero';
      } 
      if ($this->aprobador === "" || is_null($this->aprobador))  
      { 
          $this->aprobador = 0;
          $this->sc_force_zero[] = 'aprobador';
      } 
      if ($this->valor_labor_sup === "" || is_null($this->valor_labor_sup))  
      { 
          $this->valor_labor_sup = 0;
          $this->sc_force_zero[] = 'valor_labor_sup';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_inicio == "")  
          { 
              $this->fecha_inicio = "null"; 
              $NM_val_null[] = "fecha_inicio";
          } 
          if ($this->fecha_final == "")  
          { 
              $this->fecha_final = "null"; 
              $NM_val_null[] = "fecha_final";
          } 
          if ($this->fecha_solicitud == "")  
          { 
              $this->fecha_solicitud = "null"; 
              $NM_val_null[] = "fecha_solicitud";
          } 
          if ($this->fecha_aprobacion == "")  
          { 
              $this->fecha_aprobacion = "null"; 
              $NM_val_null[] = "fecha_aprobacion";
          } 
          $this->comentarios_aplicante_before_qstr = $this->comentarios_aplicante;
          $this->comentarios_aplicante = substr($this->Db->qstr($this->comentarios_aplicante), 1, -1); 
          if ($this->comentarios_aplicante == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios_aplicante = "null"; 
              $NM_val_null[] = "comentarios_aplicante";
          } 
          $this->comentarios_jefe_before_qstr = $this->comentarios_jefe;
          $this->comentarios_jefe = substr($this->Db->qstr($this->comentarios_jefe), 1, -1); 
          if ($this->comentarios_jefe == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios_jefe = "null"; 
              $NM_val_null[] = "comentarios_jefe";
          } 
          $this->comentarios_rh_before_qstr = $this->comentarios_rh;
          $this->comentarios_rh = substr($this->Db->qstr($this->comentarios_rh), 1, -1); 
          if ($this->comentarios_rh == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios_rh = "null"; 
              $NM_val_null[] = "comentarios_rh";
          } 
          if ($this->fecha_suspension == "")  
          { 
              $this->fecha_suspension = "null"; 
              $NM_val_null[] = "fecha_suspension";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = #$this->fecha_inicio#, fecha_final = #$this->fecha_final#, estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = #$this->fecha_solicitud#, fecha_suspension = #$this->fecha_suspension#, valor_labor_sup = $this->valor_labor_sup"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", fecha_suspension = " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", valor_labor_sup = $this->valor_labor_sup"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", fecha_suspension = " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", valor_labor_sup = $this->valor_labor_sup"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = EXTEND('$this->fecha_inicio', YEAR TO DAY), fecha_final = EXTEND('$this->fecha_final', YEAR TO DAY), estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = EXTEND('$this->fecha_solicitud', YEAR TO DAY), fecha_suspension = EXTEND('$this->fecha_suspension', YEAR TO DAY), valor_labor_sup = $this->valor_labor_sup"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", fecha_suspension = " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", valor_labor_sup = $this->valor_labor_sup"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", fecha_suspension = " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", valor_labor_sup = $this->valor_labor_sup"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_empleado = $this->id_empleado, fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", estado = $this->estado, dias_acumulados = $this->dias_acumulados, dias_solicitados = $this->dias_solicitados, dias_dinero = $this->dias_dinero, fecha_solicitud = " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", fecha_suspension = " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", valor_labor_sup = $this->valor_labor_sup"; 
              } 
              if (isset($NM_val_form['aprobador']) && $NM_val_form['aprobador'] != $this->nmgp_dados_select['aprobador']) 
              { 
                  $SC_fields_update[] = "aprobador = $this->aprobador"; 
              } 
              if (isset($NM_val_form['fecha_aprobacion']) && $NM_val_form['fecha_aprobacion'] != $this->nmgp_dados_select['fecha_aprobacion']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_aprobacion = #$this->fecha_aprobacion#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_aprobacion = EXTEND('" . $this->fecha_aprobacion . "', YEAR TO FRACTION)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_aprobacion = " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['comentarios_aplicante']) && $NM_val_form['comentarios_aplicante'] != $this->nmgp_dados_select['comentarios_aplicante']) 
              { 
                  $SC_fields_update[] = "comentarios_aplicante = '$this->comentarios_aplicante'"; 
              } 
              if (isset($NM_val_form['comentarios_jefe']) && $NM_val_form['comentarios_jefe'] != $this->nmgp_dados_select['comentarios_jefe']) 
              { 
                  $SC_fields_update[] = "comentarios_jefe = '$this->comentarios_jefe'"; 
              } 
              if (isset($NM_val_form['comentarios_rh']) && $NM_val_form['comentarios_rh'] != $this->nmgp_dados_select['comentarios_rh']) 
              { 
                  $SC_fields_update[] = "comentarios_rh = '$this->comentarios_rh'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_solicitud = $this->id_solicitud ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_solicitud = $this->id_solicitud ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_solicitud = $this->id_solicitud ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_solicitud = $this->id_solicitud ";  
              }  
              else  
              {
                  $comando .= " WHERE id_solicitud = $this->id_solicitud ";  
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
                                  form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->comentarios_aplicante = $this->comentarios_aplicante_before_qstr;
              $this->comentarios_jefe = $this->comentarios_jefe_before_qstr;
              $this->comentarios_rh = $this->comentarios_rh_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_solicitud'])) { $this->id_solicitud = $NM_val_form['id_solicitud']; }
              elseif (isset($this->id_solicitud)) { $this->nm_limpa_alfa($this->id_solicitud); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_empleado'])) { $this->id_empleado = $NM_val_form['id_empleado']; }
              elseif (isset($this->id_empleado)) { $this->nm_limpa_alfa($this->id_empleado); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['dias_acumulados'])) { $this->dias_acumulados = $NM_val_form['dias_acumulados']; }
              elseif (isset($this->dias_acumulados)) { $this->nm_limpa_alfa($this->dias_acumulados); }
              if     (isset($NM_val_form) && isset($NM_val_form['dias_solicitados'])) { $this->dias_solicitados = $NM_val_form['dias_solicitados']; }
              elseif (isset($this->dias_solicitados)) { $this->nm_limpa_alfa($this->dias_solicitados); }
              if     (isset($NM_val_form) && isset($NM_val_form['dias_dinero'])) { $this->dias_dinero = $NM_val_form['dias_dinero']; }
              elseif (isset($this->dias_dinero)) { $this->nm_limpa_alfa($this->dias_dinero); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_labor_sup'])) { $this->valor_labor_sup = $NM_val_form['valor_labor_sup']; }
              elseif (isset($this->valor_labor_sup)) { $this->nm_limpa_alfa($this->valor_labor_sup); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha_solicitud', 'id_empleado', 'dias_acumulados', 'fecha_inicio', 'fecha_final', 'dias_solicitados', 'dias_dinero', 'dinero', 'valor_labor_sup', 'fecha_suspension', 'id_solicitud', 'estado'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_solicitud, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES ($this->id_empleado, #$this->fecha_inicio#, #$this->fecha_final#, $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, #$this->fecha_solicitud#, $this->aprobador, #$this->fecha_aprobacion#, '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', #$this->fecha_suspension#, $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, EXTEND('$this->fecha_inicio', YEAR TO DAY), EXTEND('$this->fecha_final', YEAR TO DAY), $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, EXTEND('$this->fecha_solicitud', YEAR TO DAY), $this->aprobador, EXTEND('$this->fecha_aprobacion', YEAR TO FRACTION), '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', EXTEND('$this->fecha_suspension', YEAR TO DAY), $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup) VALUES (" . $NM_seq_auto . "$this->id_empleado, " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->estado, $this->dias_acumulados, $this->dias_solicitados, $this->dias_dinero, " . $this->Ini->date_delim . $this->fecha_solicitud . $this->Ini->date_delim1 . ", $this->aprobador, " . $this->Ini->date_delim . $this->fecha_aprobacion . $this->Ini->date_delim1 . ", '$this->comentarios_aplicante', '$this->comentarios_jefe', '$this->comentarios_rh', " . $this->Ini->date_delim . $this->fecha_suspension . $this->Ini->date_delim1 . ", $this->valor_labor_sup)"; 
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
                              form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
                          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_solicitud =  $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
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
                  $this->id_solicitud = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->comentarios_aplicante = $this->comentarios_aplicante_before_qstr;
              $this->comentarios_jefe = $this->comentarios_jefe_before_qstr;
              $this->comentarios_rh = $this->comentarios_rh_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->comentarios_aplicante = $this->comentarios_aplicante_before_qstr;
              $this->comentarios_jefe = $this->comentarios_jefe_before_qstr;
              $this->comentarios_rh = $this->comentarios_rh_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['susp'] = "on";
              $this->nmgp_botoes['final'] = "on";
              $this->return_after_insert();
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_solicitud = substr($this->Db->qstr($this->id_solicitud), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_solicitud = $this->id_solicitud "); 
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
                          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']);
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
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",")
        {
           $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  

$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['parms'] = "id_solicitud?#?$this->id_solicitud?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_solicitud = null === $this->id_solicitud ? null : substr($this->Db->qstr($this->id_solicitud), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "R")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_solicitud)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_solicitud) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'] = $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_solicitud))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_solicitud < $this->id_solicitud "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_solicitud < $this->id_solicitud "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_solicitud < $this->id_solicitud "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_solicitud < $this->id_solicitud "; 
              }
              else  
              {
                  $Key_Where = "id_solicitud < $this->id_solicitud "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] > $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_solicitud, id_empleado, str_replace (convert(char(10),fecha_inicio,102), '.', '-') + ' ' + convert(char(8),fecha_inicio,20), str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20), estado, dias_acumulados, dias_solicitados, dias_dinero, str_replace (convert(char(10),fecha_solicitud,102), '.', '-') + ' ' + convert(char(8),fecha_solicitud,20), aprobador, str_replace (convert(char(10),fecha_aprobacion,102), '.', '-') + ' ' + convert(char(8),fecha_aprobacion,20), comentarios_aplicante, comentarios_jefe, comentarios_rh, str_replace (convert(char(10),fecha_suspension,102), '.', '-') + ' ' + convert(char(8),fecha_suspension,20), valor_labor_sup from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_solicitud, id_empleado, convert(char(23),fecha_inicio,121), convert(char(23),fecha_final,121), estado, dias_acumulados, dias_solicitados, dias_dinero, convert(char(23),fecha_solicitud,121), aprobador, convert(char(23),fecha_aprobacion,121), comentarios_aplicante, comentarios_jefe, comentarios_rh, convert(char(23),fecha_suspension,121), valor_labor_sup from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_solicitud, id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_solicitud, id_empleado, EXTEND(fecha_inicio, YEAR TO DAY), EXTEND(fecha_final, YEAR TO DAY), estado, dias_acumulados, dias_solicitados, dias_dinero, EXTEND(fecha_solicitud, YEAR TO DAY), aprobador, EXTEND(fecha_aprobacion, YEAR TO FRACTION), comentarios_aplicante, comentarios_jefe, comentarios_rh, EXTEND(fecha_suspension, YEAR TO DAY), valor_labor_sup from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_solicitud, id_empleado, fecha_inicio, fecha_final, estado, dias_acumulados, dias_solicitados, dias_dinero, fecha_solicitud, aprobador, fecha_aprobacion, comentarios_aplicante, comentarios_jefe, comentarios_rh, fecha_suspension, valor_labor_sup from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_solicitud = $this->id_solicitud"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_solicitud = $this->id_solicitud"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_solicitud = $this->id_solicitud"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_solicitud = $this->id_solicitud"; 
              }  
              else  
              {
                  $aWhere[] = "id_solicitud = $this->id_solicitud"; 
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
          $sc_order_by = "id_solicitud";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "insert" || $this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['susp'] = $this->nmgp_botoes['susp'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['final'] = $this->nmgp_botoes['final'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['susp'] = $this->nmgp_botoes['susp'] = "off";
              $this->NM_ajax_info['buttonDisplay']['final'] = $this->nmgp_botoes['final'] = "off";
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
              $this->id_solicitud = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_solicitud'] = $this->id_solicitud;
              $this->id_empleado = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_empleado'] = $this->id_empleado;
              $this->fecha_inicio = $rs->fields[2] ; 
              $this->nmgp_dados_select['fecha_inicio'] = $this->fecha_inicio;
              $this->fecha_final = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha_final'] = $this->fecha_final;
              $this->estado = $rs->fields[4] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->dias_acumulados = $rs->fields[5] ; 
              $this->nmgp_dados_select['dias_acumulados'] = $this->dias_acumulados;
              $this->dias_solicitados = $rs->fields[6] ; 
              $this->nmgp_dados_select['dias_solicitados'] = $this->dias_solicitados;
              $this->dias_dinero = $rs->fields[7] ; 
              $this->nmgp_dados_select['dias_dinero'] = $this->dias_dinero;
              $this->fecha_solicitud = $rs->fields[8] ; 
              $this->nmgp_dados_select['fecha_solicitud'] = $this->fecha_solicitud;
              $this->aprobador = $rs->fields[9] ; 
              $this->nmgp_dados_select['aprobador'] = $this->aprobador;
              $this->fecha_aprobacion = $rs->fields[10] ; 
              if (substr($this->fecha_aprobacion, 10, 1) == "-") 
              { 
                 $this->fecha_aprobacion = substr($this->fecha_aprobacion, 0, 10) . " " . substr($this->fecha_aprobacion, 11);
              } 
              if (substr($this->fecha_aprobacion, 13, 1) == ".") 
              { 
                 $this->fecha_aprobacion = substr($this->fecha_aprobacion, 0, 13) . ":" . substr($this->fecha_aprobacion, 14, 2) . ":" . substr($this->fecha_aprobacion, 17);
              } 
              $this->nmgp_dados_select['fecha_aprobacion'] = $this->fecha_aprobacion;
              $this->comentarios_aplicante = $rs->fields[11] ; 
              $this->nmgp_dados_select['comentarios_aplicante'] = $this->comentarios_aplicante;
              $this->comentarios_jefe = $rs->fields[12] ; 
              $this->nmgp_dados_select['comentarios_jefe'] = $this->comentarios_jefe;
              $this->comentarios_rh = $rs->fields[13] ; 
              $this->nmgp_dados_select['comentarios_rh'] = $this->comentarios_rh;
              $this->fecha_suspension = $rs->fields[14] ; 
              $this->nmgp_dados_select['fecha_suspension'] = $this->fecha_suspension;
              $this->valor_labor_sup = $rs->fields[15] ; 
              $this->nmgp_dados_select['valor_labor_sup'] = $this->valor_labor_sup;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_solicitud = (string)$this->id_solicitud; 
              $this->id_empleado = (string)$this->id_empleado; 
              $this->estado = (string)$this->estado; 
              $this->dias_acumulados = (string)$this->dias_acumulados; 
              $this->dias_solicitados = (string)$this->dias_solicitados; 
              $this->dias_dinero = (string)$this->dias_dinero; 
              $this->aprobador = (string)$this->aprobador; 
              $this->valor_labor_sup = (string)$this->valor_labor_sup; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['parms'] = "id_solicitud?#?$this->id_solicitud?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] < $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opcao']   = '';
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
              $this->id_solicitud = "";  
              $this->nmgp_dados_form["id_solicitud"] = $this->id_solicitud;
              $this->id_empleado = "";  
              $this->nmgp_dados_form["id_empleado"] = $this->id_empleado;
              $this->fecha_inicio = "";  
              $this->fecha_inicio_hora = "" ;  
              $this->nmgp_dados_form["fecha_inicio"] = $this->fecha_inicio;
              $this->fecha_final = "";  
              $this->fecha_final_hora = "" ;  
              $this->nmgp_dados_form["fecha_final"] = $this->fecha_final;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->dias_acumulados = "";  
              $this->nmgp_dados_form["dias_acumulados"] = $this->dias_acumulados;
              $this->dias_solicitados = "";  
              $this->nmgp_dados_form["dias_solicitados"] = $this->dias_solicitados;
              $this->dias_dinero = "0";  
              $this->nmgp_dados_form["dias_dinero"] = $this->dias_dinero;
              $this->fecha_solicitud =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha_solicitud"] = $this->fecha_solicitud;
              $this->aprobador = "";  
              $this->nmgp_dados_form["aprobador"] = $this->aprobador;
              $this->fecha_aprobacion = "";  
              $this->fecha_aprobacion_hora = "" ;  
              $this->nmgp_dados_form["fecha_aprobacion"] = $this->fecha_aprobacion;
              $this->comentarios_aplicante = "";  
              $this->nmgp_dados_form["comentarios_aplicante"] = $this->comentarios_aplicante;
              $this->comentarios_jefe = "";  
              $this->nmgp_dados_form["comentarios_jefe"] = $this->comentarios_jefe;
              $this->comentarios_rh = "";  
              $this->nmgp_dados_form["comentarios_rh"] = $this->comentarios_rh;
              $this->fecha_suspension = "";  
              $this->fecha_suspension_hora = "" ;  
              $this->nmgp_dados_form["fecha_suspension"] = $this->fecha_suspension;
              $this->valor_labor_sup = "";  
              $this->nmgp_dados_form["valor_labor_sup"] = $this->valor_labor_sup;
              $this->dinero = "";  
              $this->nmgp_dados_form["dinero"] = $this->dinero;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud < $this->id_solicitud" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_solicitud = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " where id_solicitud > $this->id_solicitud" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_solicitud = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter']))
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
     $this->id_solicitud = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_solicitud) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_solicitud = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_solicitud'] =  $this->id_solicitud;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_empleado']['0'] =  $nmgp_dados_select['id_empleado'];
           $this->SC_log_arr['fields']['fecha_inicio']['0'] =  $nmgp_dados_select['fecha_inicio'];
           $this->SC_log_arr['fields']['fecha_final']['0'] =  $nmgp_dados_select['fecha_final'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['dias_acumulados']['0'] =  $nmgp_dados_select['dias_acumulados'];
           $this->SC_log_arr['fields']['dias_solicitados']['0'] =  $nmgp_dados_select['dias_solicitados'];
           $this->SC_log_arr['fields']['dias_dinero']['0'] =  $nmgp_dados_select['dias_dinero'];
           $this->SC_log_arr['fields']['fecha_solicitud']['0'] =  $nmgp_dados_select['fecha_solicitud'];
           $this->SC_log_arr['fields']['aprobador']['0'] =  $nmgp_dados_select['aprobador'];
           $this->SC_log_arr['fields']['fecha_aprobacion']['0'] =  $nmgp_dados_select['fecha_aprobacion'];
           $this->SC_log_arr['fields']['comentarios_aplicante']['0'] =  $nmgp_dados_select['comentarios_aplicante'];
           $this->SC_log_arr['fields']['comentarios_jefe']['0'] =  $nmgp_dados_select['comentarios_jefe'];
           $this->SC_log_arr['fields']['comentarios_rh']['0'] =  $nmgp_dados_select['comentarios_rh'];
           $this->SC_log_arr['fields']['fecha_suspension']['0'] =  $nmgp_dados_select['fecha_suspension'];
           $this->SC_log_arr['fields']['valor_labor_sup']['0'] =  $nmgp_dados_select['valor_labor_sup'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_empleado']['1'] =  $this->id_empleado;
       $this->SC_log_arr['fields']['fecha_inicio']['1'] =  $this->fecha_inicio;
       $this->SC_log_arr['fields']['fecha_final']['1'] =  $this->fecha_final;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['dias_acumulados']['1'] =  $this->dias_acumulados;
       $this->SC_log_arr['fields']['dias_solicitados']['1'] =  $this->dias_solicitados;
       $this->SC_log_arr['fields']['dias_dinero']['1'] =  $this->dias_dinero;
       $this->SC_log_arr['fields']['fecha_solicitud']['1'] =  $this->fecha_solicitud;
       $this->SC_log_arr['fields']['aprobador']['1'] =  $this->aprobador;
       $this->SC_log_arr['fields']['fecha_aprobacion']['1'] =  $this->fecha_aprobacion;
       $this->SC_log_arr['fields']['comentarios_aplicante']['1'] =  $this->comentarios_aplicante;
       $this->SC_log_arr['fields']['comentarios_jefe']['1'] =  $this->comentarios_jefe;
       $this->SC_log_arr['fields']['comentarios_rh']['1'] =  $this->comentarios_rh;
       $this->SC_log_arr['fields']['fecha_suspension']['1'] =  $this->fecha_suspension;
       $this->SC_log_arr['fields']['valor_labor_sup']['1'] =  $this->valor_labor_sup;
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
       $Log_labels['id_empleado'] =  "Empleado";
       $Log_labels['fecha_inicio'] =  "Fecha de Inicio de Vacaciones:";
       $Log_labels['fecha_final'] =  "Se Reportará a Trabajar el:";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['dias_acumulados'] =  "Vacaciones acumuladas (dias)";
       $Log_labels['dias_solicitados'] =  "Dias Solicitados";
       $Log_labels['dias_dinero'] =  "Dias a Pagar en Dinero";
       $Log_labels['fecha_solicitud'] =  "Fecha Solicitud";
       $Log_labels['aprobador'] =  "Aprobador";
       $Log_labels['fecha_aprobacion'] =  "Fecha Aprobacion";
       $Log_labels['comentarios_aplicante'] =  "";
       $Log_labels['comentarios_jefe'] =  "Comentarios Jefe";
       $Log_labels['comentarios_rh'] =  "Comentarios Rh";
       $Log_labels['fecha_suspension'] =  "Fecha Suspension";
       $Log_labels['valor_labor_sup'] =  "Valor de labor suplementaria ";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function aprobacion($dian_cod)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha_solicitud,102), '.', '-') + ' ' + convert(char(8),fecha_solicitud,20), id_empleado, str_replace (convert(char(10),fecha_inicio,102), '.', '-') + ' ' + convert(char(8),fecha_inicio,20), str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20), dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante,valor_labor_sup FROM rh_solicitud_vacaciones WHERE id_solicitud = $this->id_solicitud "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),fecha_solicitud,121), id_empleado, convert(char(19),fecha_inicio,121), convert(char(19),fecha_final,121), dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante,valor_labor_sup FROM rh_solicitud_vacaciones WHERE id_solicitud = $this->id_solicitud "; 
      }
      else
      { 
          $nm_select = "SELECT fecha_solicitud, id_empleado, fecha_inicio, fecha_final, dias_acumulados, dias_solicitados, dias_dinero, comentarios_aplicante,valor_labor_sup FROM rh_solicitud_vacaciones WHERE id_solicitud = $this->id_solicitud "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infoapl = array();
     if ($this->id_solicitud != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_infoapl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infoapl = false;
          $this->ds_infoapl_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$id_empleado= $this->ds_infoapl[0][1];

 
      $nm_select = "SELECT formapago,salario FROM empleados WHERE id_t = $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tiponom = array();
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
                      $this->ds_tiponom[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tiponom = false;
          $this->ds_tiponom_erro = $this->Db->ErrorMsg();
      } 
;
$tipo_nomina = $this->ds_tiponom[0][0];
$sueldo_nominal=$this->ds_tiponom[0][1]+$this->ds_infoapl[0][8];
$v_dia=($sueldo_nominal/30);
$laborsup=$this->ds_infoapl[0][8];






$dias_calendario = $this->nm_data->Dif_Datas($this->fecha_final , "YYYY-mm-dd", $this->fecha_inicio , "YYYY-mm-dd");

$nov_dias_descanso = $this->recurrencia_new($this->fecha_inicio ,$dias_calendario,$tipo_nomina);


$numero_dias = $nov_dias_descanso[3];
$valor_vd = 0;
$valor_vp = 0;
$n=-1;
foreach($numero_dias as $dias)
{
	$n++;
	$valor_vd = $valor_vd + ($dias*$v_dia);
	$valor_novdd[$n] = 0;
	$dias_money[$n] = 0;
}



$valor_novdd[0] = $valor_vd;
$this->insertar_novedades($nov_dias_descanso[0],$nov_dias_descanso[1],$nov_dias_descanso[2],$nov_dias_descanso[3],$this->id_empleado,43,$valor_novdd,0,0,0,$v_dia,$dias_money);




if($this->dias_dinero  > 0){



	




	$valor_vp=$this->dias_dinero *$v_dia;

	$dias_money = $this->dias_dinero ;


	$this->insertar_novedades_new(0,$this->fecha_inicio ,$this->fecha_final ,$dias_money,$this->id_empleado,
					   $dian_cod,$valor_vp,0,0,0,$v_dia,$dias_money);
}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function dias_dinero_onChange()
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
$original_id_empleado = $this->id_empleado;
$original_dias_solicitados = $this->dias_solicitados;
$original_dias_dinero = $this->dias_dinero;
$original_dinero = $this->dinero;

 
      $nm_select = "SELECT salario FROM empleados WHERE id_t = $this->id_empleado "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_valordia = array();
     if ($this->id_empleado != "")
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
                      $this->ds_valordia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_valordia = false;
          $this->ds_valordia_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$valor_dia = $this->ds_valordia[0][0]/30;


		$this->dinero  = $this->dias_dinero  * $valor_dia;



$modificado_id_empleado = $this->id_empleado;
$modificado_dias_solicitados = $this->dias_solicitados;
$modificado_dias_dinero = $this->dias_dinero;
$modificado_dinero = $this->dinero;
$this->nm_formatar_campos('id_empleado', 'dias_solicitados', 'dias_dinero', 'dinero');
if ($original_id_empleado !== $modificado_id_empleado || isset($this->nmgp_cmp_readonly['id_empleado']) || (isset($bFlagRead_id_empleado) && $bFlagRead_id_empleado))
{
    $this->ajax_return_values_id_empleado(true);
}
if ($original_dias_solicitados !== $modificado_dias_solicitados || isset($this->nmgp_cmp_readonly['dias_solicitados']) || (isset($bFlagRead_dias_solicitados) && $bFlagRead_dias_solicitados))
{
    $this->ajax_return_values_dias_solicitados(true);
}
if ($original_dias_dinero !== $modificado_dias_dinero || isset($this->nmgp_cmp_readonly['dias_dinero']) || (isset($bFlagRead_dias_dinero) && $bFlagRead_dias_dinero))
{
    $this->ajax_return_values_dias_dinero(true);
}
if ($original_dinero !== $modificado_dinero || isset($this->nmgp_cmp_readonly['dinero']) || (isset($bFlagRead_dinero) && $bFlagRead_dinero))
{
    $this->ajax_return_values_dinero(true);
}
$this->NM_ajax_info['event_field'] = 'dias';
form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function fecha_prenomina($fecha_inicio, $tipo_nomina)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
$str_finicial = $this->fecha_inicio;
$time_finicial = strtotime($str_finicial);
$dia_inicial = date("j", $time_finicial);
$mes_inicial = date("m", $time_finicial);
$ano_inicial = date("Y", $time_finicial);

if($tipo_nomina == 1)
	{
	
	if($dia_inicial>15)
		{
		$dia_final = cal_days_in_month(CAL_GREGORIAN, $mes_inicial, $ano_inicial);
		$fecha_pre = "$ano_inicial-$mes_inicial-$dia_final";
	
		}
	else
		{
		$dia_final = 15;
		$fecha_pre = "$ano_inicial-$mes_inicial-$dia_final";

		}
	}
else
	{
	$dia_final = cal_days_in_month(CAL_GREGORIAN, $mes_inicial, $ano_inicial);
	$fecha_pre = "$ano_inicial-$mes_inicial-$dia_final";
	
	}

return $fecha_pre;

$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function ibc_anterior()
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
$add_days  = 0;  
$add_months = 1;  
$add_years = 0;   
$fecha_resutado = 
         $this->nm_data->CalculaData($this->fecha_inicio , 'yyyy-mm-dd', '-', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;



$date = strtotime($fecha_resutado);
$ano=date("Y", $date);
$dia=date("d", $date);
$mes=date("m", $date);


 
      $nm_select = "select COALESCE(sum(ibc),0) 
	 from rh_prenomina_maestro  
	where empleado=$this->id_empleado  and fecha_final like '%$ano-$mes%' and idpago IN (select id_pago from rh_pagos where 					liquidado ='TRUE')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsprov = array();
     if ($this->id_empleado != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsprov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsprov = false;
          $this->dsprov_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$ibc_anter=$this->dsprov[0][0];



return $ibc_anter;
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function id_empleado_onChange()
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
$original_id_empleado = $this->id_empleado;
$original_dias_acumulados = $this->dias_acumulados;



 
      $nm_select = "SELECT (sum(dias_pendientes)-sum(dias_disfrutados)) as dacum FROM rh_vacaciones_periodo WHERE idmaster=$this->id_empleado "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
     if ($this->id_empleado != "")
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
                      $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->dias_acumulados  = $this->dsv[0][0];



$modificado_id_empleado = $this->id_empleado;
$modificado_dias_acumulados = $this->dias_acumulados;
$this->nm_formatar_campos('id_empleado', 'dias_acumulados');
if ($original_id_empleado !== $modificado_id_empleado || isset($this->nmgp_cmp_readonly['id_empleado']) || (isset($bFlagRead_id_empleado) && $bFlagRead_id_empleado))
{
    $this->ajax_return_values_id_empleado(true);
}
if ($original_dias_acumulados !== $modificado_dias_acumulados || isset($this->nmgp_cmp_readonly['dias_acumulados']) || (isset($bFlagRead_dias_acumulados) && $bFlagRead_dias_acumulados))
{
    $this->ajax_return_values_dias_acumulados(true);
}
$this->NM_ajax_info['event_field'] = 'id';
form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function insertar_novedades($num_prenominas, $fechas_ini, $fechas_fin, $dias_pre, $empleado, $novedad_num, $valor, $num_cuotas, $valor_cuota, $saldo_novedad, $valor_d, $dias_money)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT Ccost from empleados where id_t=$this->id_empleado "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->id_empleado != "")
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
                      $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$multi=$this->dss[0][0];


for($u=0;$u<=$num_prenominas;$u++)
	{
	
	$add_days =0;
		$date_ini = strtotime($fechas_ini[$u]);
		$ano_ini =date('Y', $date_ini);
		$mes_ini=date('m', $date_ini);
		$dia_ini=date('d', $date_ini);

		$add_days  = $dias_pre[$u]-1;

		if($mes_ini==02){
			$dias_enmes = cal_days_in_month(CAL_GREGORIAN, $mes_ini, $ano_ini);
			if($dias_enmes==$dia_ini){
				$add_days=1;
			}else{
				if(($dia_ini+$add_days) > $dias_enmes){
					$add_days=($dias_enmes-$dia_ini);
				}
			}
		}




		$f_fin_nov = 
         $this->nm_data->CalculaData("$ano_ini-$mes_ini-$dia_ini", 'yyyy-mm-dd', '+', $add_days, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;	


	
	
	
	
		$insert_table  = 'rh_novedadnom';      
		$insert_fields = array(   
     	'id_hija' => "'$this->id_solicitud'",
     	'fnovedad' => "'$this->fecha_solicitud'",
		'empleado' => "'$empleado'",
		'novedad' => "'$novedad_num'",
		'tipo' => "'1'",
		'cantidad' => "'$dias_pre[$u]'",
		'vcuota' => "'$valor[$u]'",
		'numcuota' => "'$num_cuotas[$u]'",
		'vtotal' => "'$valor[$u]'",
		'saldonovedad' => "'$saldo_novedad[$u]'",
		'finicio' => "'$fechas_ini[$u]'",
		'observ' => "''",
		'novliquidada' => "'0'",
		'inca_tipo' => "'0'",
		'factor_in' => "'0'",
		'valor_dia' => "'$valor_d'",
		'diasdinerovaca' => "'$dias_money[$u]'",
		'fecha_inicio' => "'$fechas_ini[$u]'",
		'fecha_fin' => "'$f_fin_nov'",
		'multicentro' => "'$multi'",	
 		);
		$insert_sql = 'INSERT INTO ' . $insert_table
    	. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
    	. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';
		
     $nm_select = $insert_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function insertar_novedades_new($num_prenominas, $fechas_ini, $fechas_fin, $dias_pre, $empleado, $novedad_num, $valor, $num_cuotas, $valor_cuota, $saldo_novedad, $valor_d, $dias_money)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT Ccost from empleados where id_t=$this->id_empleado "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->id_empleado != "")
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
                      $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$multi=$this->dss[0][0];
	$add_days =0;
		$date_ini = strtotime($fechas_ini);
		$ano_ini =date('Y', $date_ini);
		$mes_ini=date('m', $date_ini);
		$dia_ini=date('d', $date_ini);

		$add_days  = $dias_pre-1;

		if($mes_ini==02){
			$dias_enmes = cal_days_in_month(CAL_GREGORIAN, $mes_ini, $ano_ini);
			if($dias_enmes==$dia_ini){
				$add_days=1;
			}else{
				if(($dia_ini+$add_days) > $dias_enmes){
					$add_days=($dias_enmes-$dia_ini);
				}
			}
		}




		$f_fin_nov = 
         $this->nm_data->CalculaData("$ano_ini-$mes_ini-$dia_ini", 'yyyy-mm-dd', '+', $add_days, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;	


	
	
	
	
		$insert_table  = 'rh_novedadnom';      
		$insert_fields = array(   
     	'id_hija' => "'$this->id_solicitud'",
     	'fnovedad' => "'$this->fecha_solicitud'",
		'empleado' => "'$empleado'",
		'novedad' => "'$novedad_num'",
		'tipo' => "'1'",
		'cantidad' => "'$dias_pre'",
		'vcuota' => "'$valor'",
		'numcuota' => "'$num_cuotas'",
		'vtotal' => "'$valor'",
		'saldonovedad' => "'$saldo_novedad'",
		'finicio' => "'$fechas_ini'",
		'observ' => "''",
		'novliquidada' => "'0'",
		'inca_tipo' => "'0'",
		'factor_in' => "'0'",
		'valor_dia' => "'$valor_d'",
		'diasdinerovaca' => "'$dias_money'",
		'fecha_inicio' => "'$fechas_ini'",
		'fecha_fin' => "'$f_fin_nov'",	
		'multicentro' => "'$multi'",	
 		);
		$insert_sql = 'INSERT INTO ' . $insert_table
    	. ' ('   . implode(', ', array_keys($insert_fields))   . ')'
    	. ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';
		
     $nm_select = $insert_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function recurrencia($f_inicio, $quantity, $tipo_nom)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  

$add_days  = $quantity -1;  
$add_months = 0;  
$add_years = 0;   
$this->fecha_final = 
         $this->nm_data->CalculaData($f_inicio , 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;


$date_fi = strtotime($this->fecha_final);
$ano_fin =date('Y', $date_fi);
$mes_fin=date('n', $date_fi);
$dia_fin=date('j', $date_fi);

$date_ini = strtotime($f_inicio);
$ano_ini =date('Y', $date_ini);
$mes_ini=date('n', $date_ini);
$dia_ini=date('j', $date_ini);

$dias_mesinicial = cal_days_in_month(CAL_GREGORIAN, $mes_ini, $ano_ini);
$dias_mesfinal = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);

if($dias_mesinicial == 31)
	$dias_mesinicial =30;

if($dias_mesfinal == 31)
	$dias_mesfinal =30;

if($dia_fin == 31)
	$dia_fin =30;


if($ano_ini == $ano_fin)
	{
	if($tipo_nom == 2) 
	{
	if($mes_ini == $mes_fin)
		{
		$numero_dias[$ano_fin][$mes_fin][0]  = ($dia_fin - $dia_ini)+1;
		}
	else
		{
		$numero_dias[$ano_ini][$mes_ini][0]  = ($dias_mesinicial - $dia_ini)+1;
		$numero_dias[$ano_fin][$mes_fin][0]  = $dia_fin;
		for($t=($mes_ini+1);$t<$mes_fin;$t++)
			{
			$numero_dias[$ano_fin][$t][0]  = cal_days_in_month(CAL_GREGORIAN, $t, $ano_fin);
			}
		}
	}
	if($tipo_nom == 1) 
		{
		if($mes_ini == $mes_fin)
			{
			if($dia_ini <= 15 AND $dia_fin <= 15)
				{
				$numero_dias[$ano_fin][$mes_fin][1]  = ($dia_fin - $dia_ini)+1;
				}
			if($dia_ini > 15 AND $dia_fin > 15)
				{
				$numero_dias[$ano_fin][$mes_fin][2]  = ($dia_fin - $dia_ini)+1;
				}
			if($dia_ini <= 15 AND $dia_fin > 15)
				{
				$numero_dias[$ano_fin][$mes_fin][1]  = (15 - $dia_ini)+1;
				$numero_dias[$ano_fin][$mes_fin][2]  = ($dia_fin - 15); 
				}
			}
		else
			{
			
			if($dia_ini <= 15)
				{
				$numero_dias[$ano_ini][$mes_ini][1]  = (15 - $dia_ini)+1;
				$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - 15);
				}
			else
				{
				$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - $dia_ini)+1;
				}
			
			if($dia_fin <= 15)
				{
				$numero_dias[$ano_fin][$mes_fin][1]  = $dia_fin ;
				}
			else
				{
				$numero_dias[$ano_fin][$mes_fin][1]  = 15;
				$numero_dias[$ano_fin][$mes_fin][2]  = ((15+$dia_fin)-$dias_mesfinal);
				}
			for($t=($mes_ini+1);$t<$mes_fin;$t++)
				{
				$numero_dias[$ano_fin][$t][1]  = 15;
				$numero_dias[$ano_fin][$t][2]  = (cal_days_in_month(CAL_GREGORIAN, $t, $ano_fin) - 15);
				}

			}

		}

	}
else
	{
	if($tipo_nom == 2) 
		{
		$numero_dias[$ano_ini][$mes_ini][0]  = ($dias_mesinicial - $dia_ini)+1;
		$numero_dias[$ano_fin][$mes_fin][0]  = $dia_fin;
		for($t0=($mes_ini+1);$t0<=12;$t0++)
			{
			$numero_dias[$ano_ini][$t0][0]  = cal_days_in_month(CAL_GREGORIAN, $t0, $ano_ini);
			}
		for($t1=1;($t1<=$mes_fin-1);$t1++)
			{
			$numero_dias[$ano_fin][$t1][0]  = cal_days_in_month(CAL_GREGORIAN, $t1, $ano_fin);
			}
		}

	if($tipo_nom == 1) 
		{
		if($dia_ini <= 15)
			{
			$numero_dias[$ano_ini][$mes_ini][1]  = (15 - $dia_ini)+1;
			$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - 15);
			}
		else
			{
			$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - $dia_ini+1);
			}
		if($dia_fin <= 15)
			{
			$numero_dias[$ano_fin][$mes_fin][1]  = $dia_fin;
			
			}
		else
			{
			
			$numero_dias[$ano_fin][$mes_fin][1]  = 15;
			$numero_dias[$ano_fin][$mes_fin][2]  = ((15+$dia_fin)-$dias_mesfinal);
		
			}
		
		for($a1 = $ano_ini;$a1 <= $ano_fin;$a1++)
			{
			if($a1 == $ano_ini)
				{
				$m_ini = $mes_ini;
				$m_fin = 12;
				for($t1 = ($m_ini+1);$t1 <= $m_fin;$t1++)
					{
					$numero_dias[$a1][$t1][1]  = 15;
					$numero_dias[$a1][$t1][2]  = (cal_days_in_month(CAL_GREGORIAN, $t1, $ano_fin) - 15);
					}
				}
			if($a1 == $ano_fin)
				{
				$m_ini = 1;
				$m_fin = $mes_fin;
				for($t1 = $m_ini;$t1 < $m_fin;$t1++)
					{
					$numero_dias[$a1][$t1][1]  = 15;
					$numero_dias[$a1][$t1][2]  = (cal_days_in_month(CAL_GREGORIAN, $t1, $ano_fin) - 15);
					}
				}
			
			}
		}
	}

$n = -1;
for($a = $ano_ini;$a <= $ano_fin;$a++)
	{
	if($ano_fin > $ano_ini)
		{
		if($a == $ano_ini)
			{
			$m_ini = $mes_ini;
			$m_fin = 12;
			}
		if($a == $ano_fin)
			{
			$m_ini = 1;
			$m_fin = $mes_fin;
			}
		}
	else
		{
		$m_ini = $mes_ini;
		$m_fin = $mes_fin;
		}
	
	if($m_fin < $m_ini)
		$m_t = $m_fin + $m_ini;
	else
		$m_t = $m_fin;
	
	for($m = $m_ini;$m <= $m_t;$m++)
		{
		if($m>12)
			$m = $m - 12;
		
			if(isset($numero_dias[$a][$m][0]))
			{
			$n=$n+1;
			$q0=$numero_dias[$a][$m][0];
			if($m == $m_ini AND $a == $ano_ini)
				$fecha0 = $f_inicio;
			else
				$fecha0 = "$a-$m-1";
			$fecha_p0 = $this->fecha_prenomina("$a-$m-1",$tipo_nom);
			$fecha_start[$n] = $fecha0;
			$fecha_pre[$n] = $fecha_p0;
			$dias[$n] = $q0;
			}

		if(isset($numero_dias[$a][$m][1]))
			{
			$n=$n+1;
			$q1=$numero_dias[$a][$m][1];
			if($m == $m_ini AND $dia_ini <= 15 AND $a == $ano_ini)
				$fecha1 = $f_inicio;
			else
				$fecha1 = "$a-$m-1";
			$fecha_p1 = $this->fecha_prenomina("$a-$m-1",$tipo_nom);
			$fecha_start[$n] = $fecha1;
			$fecha_pre[$n] = $fecha_p1;
			$dias[$n]= $q1;
			}
		if(isset($numero_dias[$a][$m][2]))
			{
			$n=$n+1;
			$q2=$numero_dias[$a][$m][2] ;
			if($m == $m_ini AND $dia_ini>15 AND $a == $ano_ini)
				$fecha2 = $f_inicio;
			else
				$fecha2 = "$a-$m-16";
			$fecha_p2 = $this->fecha_prenomina("$a-$m-16",$tipo_nom);
			$fecha_start[$n] = $fecha2;
			$fecha_pre[$n] = $fecha_p2;
			$dias[$n]= $q2;
			}
			
		}
	}




return array($n,$fecha_start,$fecha_pre,$dias);
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
}
function recurrencia_new($f_inicio, $quantity, $tipo_nom)
{
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'on';
  

$add_days  = $quantity-1;  
$add_months = 0;  
$add_years = 0;   
$this->fecha_final = 
         $this->nm_data->CalculaData($f_inicio , 'yyyy-mm-dd', '+', $add_days, $add_months, $add_years, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ;

$date_fi = strtotime($this->fecha_final);
$ano_fin =date('Y', $date_fi);
$mes_fin=date('n', $date_fi);
$dia_fin=date('j', $date_fi);
$date_ini = strtotime($f_inicio);
$ano_ini =date('Y', $date_ini);
$mes_ini=date('n', $date_ini);
$dia_ini=date('j', $date_ini);
$dia_ini_new=date('d', $date_ini);
$dia_fin_new=date('d', $date_fi);





$dias_enmes = cal_days_in_month(CAL_GREGORIAN, $mes_ini, $ano_ini);
if($dias_enmes>30 or $dias_enmes==28 or $dias_enmes==29 ){
	$dias_enmes = 30;
}
$dias_mesinicial  = $dias_enmes;

$dias_enmes1 = cal_days_in_month(CAL_GREGORIAN, $mes_fin, $ano_fin);


if($dias_enmes1>30 or $dias_enmes1==28 or $dias_enmes1==29 ){
	$dias_enmes2 = 30;
	if($dia_fin!=$dias_enmes1){
		$dias_enmes2 = $dia_fin;
	}elseif(((($dias_enmes2-$dia_ini_new)+1)!=15) and ((($dias_enmes2-$dia_ini_new)+1)!=30)){
		$dias_enmes2 = $dia_fin;
		if($dias_enmes2==31 or $dias_enmes2==28){
			$dias_enmes2 =30;
		}
	}
}else{
	$dias_enmes2 = $dia_fin;
}
$dias_mesfinal = $dias_enmes2;



if($ano_ini == $ano_fin)
{
	if($tipo_nom == 2) 
	{
		if($mes_ini == $mes_fin)
		{
			$numero_dias[$ano_fin][$mes_fin][0]  = ($dia_fin - $dia_ini)+1;
		}
		else
		{
			$numero_dias[$ano_ini][$mes_ini][0]  = ($dias_mesinicial - $dia_ini)+1;
			$numero_dias[$ano_fin][$mes_fin][0]  = $dia_fin;
			for($t=($mes_ini+1);$t<$mes_fin;$t++)
			{
				$dias_enmes = cal_days_in_month(CAL_GREGORIAN, $t, $ano_fin);
				if($dias_enmes>30)
					$dias_enmes = 30;
				$numero_dias[$ano_fin][$t][0]  = $dias_enmes;
			}
		}
	}
	if($tipo_nom == 1) 
	{
		if($mes_ini == $mes_fin)
		{
			if($dia_ini <= 15 AND $dia_fin <= 15)
			{
				$numero_dias[$ano_fin][$mes_fin][1]  = ($dia_fin - $dia_ini)+1;
			}
			if($dia_ini > 15 AND $dia_fin > 15)
			{
				if($dias_mesfinal  == 30){
					$numero_dias[$ano_fin][$mes_fin][2]  = ($dias_mesfinal  - $dia_ini)+1;
				}else{
					$numero_dias[$ano_fin][$mes_fin][2]  = ($dia_fin - $dia_ini)+1;
				}


			}
			if($dia_ini <= 15 AND $dia_fin > 15)
			{
				$numero_dias[$ano_fin][$mes_fin][1]  = (15 - $dia_ini)+1;
				$numero_dias[$ano_fin][$mes_fin][2]  = ( $dias_mesfinal - 15);
			}
		}
		else
		{

			if($dia_ini <= 15)
			{
				$numero_dias[$ano_ini][$mes_ini][1]  = (15 - $dia_ini)+1;
				$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - 15);
			}
			else
			{
				$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - $dia_ini)+1;

			}

			if($dia_fin <= 15)
			{
				$numero_dias[$ano_fin][$mes_fin][1]  = $dia_fin;
			}
			else
			{
				$numero_dias[$ano_fin][$mes_fin][1]  = 15;

				$numero_dias[$ano_fin][$mes_fin][2]  = ($dias_mesfinal - 15);
				echo "B";
			}
			for($t=($mes_ini+1);$t<$mes_fin;$t++)
			{
				$numero_dias[$ano_fin][$t][1]  = 15;
				$dias_enmes = 15;
				$numero_dias[$ano_fin][$t][2]  = $dias_enmes;
			}

		}

	}

}
else
{
	if($tipo_nom == 2) 
	{
		$numero_dias[$ano_ini][$mes_ini][0]  = ($dias_mesinicial - $dia_ini)+1;
		$numero_dias[$ano_fin][$mes_fin][0]  = $dia_fin;
		for($t0=($mes_ini+1);$t0<=12;$t0++)
		{
			$dias_enmes  = cal_days_in_month(CAL_GREGORIAN, $t0, $ano_ini);
			if($dias_enmes>30)
				$dias_enmes = 30;
			$numero_dias[$ano_ini][$t0][0]  = $dias_enmes;
		}
		for($t1=1;($t1<=$mes_fin-1);$t1++)
		{
			$dias_enmes   = cal_days_in_month(CAL_GREGORIAN, $t1, $ano_fin);
			if($dias_enmes>30)
				$dias_enmes = 30;
			$numero_dias[$ano_fin][$t1][0]  = $dias_enmes;
		}
	}

	if($tipo_nom == 1) 
	{
		if($dia_ini <= 15)
		{
			$numero_dias[$ano_ini][$mes_ini][1]  = (15 - $dia_ini)+1;
			$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - 15)+1;
		}
		else
		{
			$numero_dias[$ano_ini][$mes_ini][2]  = ($dias_mesinicial - $dia_ini)+1;

		}
		if($dia_fin <= 15)
		{
			$numero_dias[$ano_fin][$mes_fin][1]  = $dia_fin;
		}
		else
		{
			$numero_dias[$ano_fin][$mes_fin][1]  = 15;
			$numero_dias[$ano_fin][$mes_fin][2]  = ($dia_fin - 15);
		}


		for($a1 = $ano_ini;$a1 <= $ano_fin;$a1++)
		{
			if($a1 == $ano_ini)
			{

				$m_ini = $mes_ini;
				$m_fin = 12;
				for($t1 = $m_ini;$t1 <= $m_fin;$t1++)
				{
					if($tipo_nom==2){
						$diam1=(30 - $dia_ini_new )+1;
						$numero_dias[$a1][$t1][0]=$diam1;
						$diam=0;
						$dias_enmes=0;
					}else{
						if($dia_ini_new <= 15){
							$diam=(15 - $dia_ini_new )+1;
							$numero_dias[$a1][$t1][1]  = $diam ;
							$dias_enmes   =  (cal_days_in_month(CAL_GREGORIAN, $t1, $ano_ini));
							if($dias_enmes>30)
								$dias_enmes = 30 - 15 ;	
						}else{
							$dias_enmes   =  (cal_days_in_month(CAL_GREGORIAN, $t1, $ano_ini));
							if($dias_enmes>30)
								$dias_enmes = (30 - $dia_ini_new) +1 ;	
						}
					}
					$numero_dias[$a1][$t1][2] = $dias_enmes;
				}
			}
			if($a1 == $ano_fin)
			{
				$m_ini = 1;
				$m_fin = $mes_fin;
				for($t1 = $m_ini;$t1 <= $m_fin;$t1++)
				{
					if($tipo_nom==2){
						$diam1=(30 - $dia_ini_fin )+1;
						$numero_dias[$a1][$t1][0]=$diam1;
						$diam=0;
						$dias_enmes=0;
					}else{
						if($dia_fin_new <= 15 ){
							if($t1==$m_fin){
								$numero_dias[$a1][$t1][1]  = $dia_fin_new;
								$dias_enmes =0;
							}else{
								$numero_dias[$a1][$t1][1]=15;
								$numero_dias[$a1][$t1][2] = 15;
								$dias_enmes =0;
							}
						}else{
							$dias_enmes   =  (cal_days_in_month(CAL_GREGORIAN, $t1, $ano_fin));
							if($dias_enmes>30)
								$dias_enmes = 30 - 15;

							$numero_dias[$a1][$t1][1]  = 15;
							if($m_fin==1)
								$numero_dias[$a1][$t1][2] = ($dia_fin_new - $dias_enmes);	
							else
								$numero_dias[$a1][$t1][2] = 15;
						}

					}


				}
			}

		}
	}
}

$n = -1;
for($a = $ano_ini;$a <= $ano_fin;$a++)
{
	if($ano_fin > $ano_ini)
	{
		if($a == $ano_ini)
		{
			$m_ini = $mes_ini;
			$m_fin = 12;
		}
		if($a == $ano_fin)
		{
			$m_ini = 1;
			$m_fin = $mes_fin;
		}
	}
	else
	{
		$m_ini = $mes_ini;
		$m_fin = $mes_fin;
	}

	for($m = $m_ini;$m <= $m_fin;$m++)
	{
		if(isset($numero_dias[$a][$m][0]))
		{
			$n=$n+1;
			$q0=$numero_dias[$a][$m][0];
			if($m == $m_ini AND $a == $ano_ini)
				$fecha0 = $f_inicio;
			else
				$fecha0 = "$a-$m-1";
			$fecha_p0 = $this->fecha_prenomina("$a-$m-1",$tipo_nom);
			$fecha_start[$n] = $fecha0;
			$fecha_pre[$n] = $fecha_p0;
			$dias[$n] = $q0;
		}

		if(isset($numero_dias[$a][$m][1]))
		{
			$n=$n+1;
			$q1=$numero_dias[$a][$m][1];
			if($m == $m_ini AND $dia_ini <= 15 AND $a == $ano_ini)
				$fecha1 = $f_inicio;
			else
				$fecha1 = "$a-$m-1";
			$fecha_p1 = $this->fecha_prenomina("$a-$m-1",$tipo_nom);
			$fecha_start[$n] = $fecha1;
			$fecha_pre[$n] = $fecha_p1;
			$dias[$n]= $q1;
		}
		if(isset($numero_dias[$a][$m][2]))
		{
			$n=$n+1;
			$q2=$numero_dias[$a][$m][2] ;
			if($m == $m_ini AND $dia_ini>15 AND $a == $ano_ini)
				$fecha2 = $f_inicio;
			else
				$fecha2 = "$a-$m-16";
			$fecha_p2 = $this->fecha_prenomina("$a-$m-16",$tipo_nom);
			$fecha_start[$n] = $fecha2;
			$fecha_pre[$n] = $fecha_p2;
			$dias[$n]= $q2;
		}

	}
}


return array($n,$fecha_start,$fecha_pre,$dias);
$_SESSION['scriptcase']['form_rh_solicitud_vacaciones_directa_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_rh_solicitud_vacaciones_directa_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_solicitud", "id_empleado"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['csrf_token'];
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

   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_solicitud", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_id_empleado($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "id_empleado", $arg_search, $data_lookup);
              }
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['total'] = $qt_geral_reg_form_rh_solicitud_vacaciones_directa_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_solicitud";$nm_numeric[] = "id_empleado";$nm_numeric[] = "estado";$nm_numeric[] = "dias_acumulados";$nm_numeric[] = "dias_solicitados";$nm_numeric[] = "dias_dinero";$nm_numeric[] = "aprobador";$nm_numeric[] = "valor_labor_sup";$nm_numeric[] = "";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_inicio'] = "date";$Nm_datas['fecha_final'] = "date";$Nm_datas['fecha_solicitud'] = "date";$Nm_datas['fecha_aprobacion'] = "datetime";$Nm_datas['fecha_suspension'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['SC_sep_date1'];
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
   function SC_lookup_id_empleado($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido), id_t FROM empleados WHERE (concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido, id_t FROM empleados WHERE (primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido, id_t FROM empleados WHERE (primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido, id_t FROM empleados WHERE (primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%$campo%') AND (activo = 1)" ; 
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
       $nmgp_saida_form = "form_rh_solicitud_vacaciones_directa_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_rh_solicitud_vacaciones_directa_mob_fim.php";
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
       form_rh_solicitud_vacaciones_directa_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_vacaciones_directa_mob']['masterValue']);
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
}
?>

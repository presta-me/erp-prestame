<?php
//
class gs_control_anexo_optometria_mob_apl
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
   var $info_paciente;
   var $infor_consulta;
   var $consulta;
   var $firma;
   var $nm_data;
   var $nmgp_opcao;
   var $nmgp_opc_ant;
   var $sc_evento;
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
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['consulta']))
          {
              $this->consulta = $this->NM_ajax_info['param']['consulta'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['firma']))
          {
              $this->firma = $this->NM_ajax_info['param']['firma'];
          }
          if (isset($this->NM_ajax_info['param']['info_paciente']))
          {
              $this->info_paciente = $this->NM_ajax_info['param']['info_paciente'];
          }
          if (isset($this->NM_ajax_info['param']['infor_consulta']))
          {
              $this->infor_consulta = $this->NM_ajax_info['param']['infor_consulta'];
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
      if (isset($this->var_consulta) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($this->var_control) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($this->entorno) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['entorno'] = $this->entorno;
      }
      if (isset($_POST["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_POST["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_POST["entorno"]) && isset($this->entorno)) 
      {
          $_SESSION['entorno'] = $this->entorno;
      }
      if (isset($_GET["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_GET["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_GET["entorno"]) && isset($this->entorno)) 
      {
          $_SESSION['entorno'] = $this->entorno;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_control_anexo_optometria_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->entorno)) 
          {
              $_SESSION['entorno'] = $this->entorno;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->entorno)) 
          {
              $_SESSION['entorno'] = $this->entorno;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_control_anexo_optometria_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_control_anexo_optometria_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_anexo_optometria_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_anexo_optometria_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_anexo_optometria_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_anexo_optometria_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_control_anexo_optometria_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_anexo_optometria_mob']['label'] = "Reporte de Audiometría Ocupacional";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_control_anexo_optometria_mob")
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
      $this->Ini->Str_btn_form    = trim($str_button);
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



      $_SESSION['scriptcase']['error_icon']['gs_control_anexo_optometria_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_control_anexo_optometria_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['ok'] = "on";
      $this->nmgp_botoes['facebook'] = "off";
      $this->nmgp_botoes['google'] = "off";
      $this->nmgp_botoes['twitter'] = "off";
      $this->nmgp_botoes['paypal'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_anexo_optometria_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_anexo_optometria_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_anexo_optometria_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_control_anexo_optometria_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'gs_control_anexo_optometria_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_control_anexo_optometria_mob_help.txt');
          if ($arr_link_webhelp)
          {
              foreach ($arr_link_webhelp as $str_link_webhelp)
              {
                  $str_link_webhelp = trim($str_link_webhelp);
                  if ('contr:' == substr($str_link_webhelp, 0, 6))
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
          require_once($this->Ini->path_embutida . 'gs_control_anexo_optometria/gs_control_anexo_optometria_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_control_anexo_optometria_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_control_anexo_optometria_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_anexo_optometria_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
?>
<style>
.scFormLabelOddMult:hover {
    border-style: none !important;
}
.scFormBorder {
    box-shadow: none !important;
    moz-border-radius: 0px !important;
    -webkit-border-radius: 0px !important;
    border-radius: 0px !important;
    padding: 0px !important;
}
.scFormPage{
margin-top:0px !important;
margin-bottom:0px !important;
}
</style>

<script>
	console.log("Aplicación SC: <?php echo $_SERVER['SCRIPT_NAME'] ?>");

	$(document).ready(function(){
		if($("#bc").attr("show_bc")=="--"){
			$("#bc").hide();
		}

	});
</script>
<?php

$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off'; 
      }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['Gera_log_access'] = false;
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
         $this->info_paciente = "";
         $this->infor_consulta = "";
         $this->consulta = "";
         $this->firma = "";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          gs_control_anexo_optometria_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              gs_control_anexo_optometria_mob_pack_ajax_response();
              exit;
          }
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          $this->nm_gera_html();
          $this->NM_close_db(); 
          $this->nmgp_opcao = ""; 
          exit; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_anexo_optometria_mob_pack_ajax_response();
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
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_anexo_optometria_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
              $this->Campos_Mens_erro = ""; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $campos_erro); 
              $this->nmgp_opc_ant = $this->nmgp_opcao ; 
              if ($this->nmgp_opcao == "incluir") 
              { 
                  $GLOBALS["erro_incl"] = 1; 
              }
              $this->nmgp_opcao = "nada" ; 
          }
      }
//
      if (!isset($nm_form_submit) && $this->nmgp_opcao != "nada")
      {
          $this->info_paciente = "" ;  
          $this->infor_consulta = "" ;  
          $this->consulta = "" ;  
          $this->firma = "" ;  
          $this->info_paciente = "";
          $this->infor_consulta = "";
          $this->consulta = "";
          $this->firma = "";
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form'] as $NM_campo => $NM_valor)
              {
                  $$NM_campo = $NM_valor;
              }
          }
      }
      else
      {
           if ($this->nmgp_opcao != "nada")
           {
           }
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos']))
              { 
                  $info_paciente = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][0]; 
                  $infor_consulta = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][1]; 
                  $consulta = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][2]; 
                  $firma = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][3]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][0] = $this->info_paciente; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][1] = $this->infor_consulta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][2] = $this->consulta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['campos'][3] = $this->firma; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("gs_control_anexo_optometria_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("gs_control_anexo_optometria_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              gs_control_anexo_optometria_mob_pack_ajax_response();
              exit;
          }
      }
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_control_anexo_optometria_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Reporte de Audiometría Ocupacional") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_control_anexo_optometria_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_control_anexo_optometria_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_control_anexo_optometria_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_anexo_optometria_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_control_anexo_optometria_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_anexo_optometria_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_control_anexo_optometria_mob_pack_ajax_response();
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
           case 'info_paciente':
               return "info_paciente";
               break;
           case 'infor_consulta':
               return "infor_consulta";
               break;
           case 'consulta':
               return "consulta";
               break;
           case 'firma':
               return "firma";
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_control_anexo_optometria_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_control_anexo_optometria_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_control_anexo_optometria_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_control_anexo_optometria_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }

      if (empty($Campos_Crit) && empty($Campos_Falta))
      {
      if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
      {
      $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  $enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_anexo_optometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";

echo "<script>javascript:void window.open('$enlace','1597789186870','width=700,height=500,toolbar=0,menubar=0,location=0,status=1,scrollbars=1,resizable=1,left=0,top=0');</script>";
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off'; 
      }
      }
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

      if (empty($Campos_Crit) && empty($Campos_Falta) && empty($this->Campos_Mens_erro))
      {
          if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
          {
              $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  

$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off'; 
          }
      }
   }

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
    $this->nmgp_dados_form['info_paciente'] = $this->info_paciente;
    $this->nmgp_dados_form['infor_consulta'] = $this->infor_consulta;
    $this->nmgp_dados_form['consulta'] = $this->consulta;
    $this->nmgp_dados_form['firma'] = $this->firma;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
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
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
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

   function ajax_return_values()
   {
          $this->ajax_return_values_info_paciente();
          $this->ajax_return_values_infor_consulta();
          $this->ajax_return_values_consulta();
          $this->ajax_return_values_firma();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- info_paciente
   function ajax_return_values_info_paciente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("info_paciente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->info_paciente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['info_paciente'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- infor_consulta
   function ajax_return_values_infor_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("infor_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->infor_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['infor_consulta'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- consulta
   function ajax_return_values_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['consulta'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- firma
   function ajax_return_values_firma($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("firma", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->firma);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['firma'] = array(
                       'row'    => '',
               'type'    => 'label',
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['upload_dir'][$fieldName][] = $newName;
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
//
function DATOS_CONSULTA($in_medico, $in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT `fecha`, `edad`, (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE  idmunicipios = `ciudad`), `nombre_ac`, `parentesco_ac`, `responsable_ac`, `telefono_ac`, `nombre_responsable`, `parentesco_resp`, `tel_responsable` FROM `gs_consulta` WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->infoconsulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->infoconsulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->infoconsulta = false;
          $this->infoconsulta_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->infoconsulta[0][0])) $fecha =$this->infoconsulta[0][0]; else $fecha = 'No definida';
if(!empty($this->infoconsulta[0][1])) $edad =$this->infoconsulta[0][1]; else $edad ='No definida';
if(!empty($this->infoconsulta[0][2])) $departamento =$this->infoconsulta[0][2]; else $departamento='No refiere';
if(!empty($this->infoconsulta[0][3])) $municipio =$this->infoconsulta[0][3];else $municipio ='No refiere';
if(!empty($this->infoconsulta[0][4])) $name_ac =$this->infoconsulta[0][4]; else $name_ac = 'No definida';
if(!empty($this->infoconsulta[0][5])) $parentesco =$this->infoconsulta[0][5]; else $parentesco = 'No definida';
if(!empty($this->infoconsulta[0][6])) $responsable =$this->infoconsulta[0][6]; else $responsable = 'No definida';
if(!empty($this->infoconsulta[0][7])) $tele_ac =$this->infoconsulta[0][7]; else $tele_ac = 'No definida';
if(!empty($this->infoconsulta[0][8])) $name_res =$this->infoconsulta[0][8]; else $name_res = 'No definida';
if(!empty($this->infoconsulta[0][9])) $parentesco_res =$this->infoconsulta[0][9]; else $parentesco_res = 'No definida';
if(!empty($this->infoconsulta[0][10])) $tele_res =$this->infoconsulta[0][10]; else $tele_res = 'No definida';
if(!empty($this->infoconsulta[0][11])) $servicio =$this->infoconsulta[0][11]; else $servicio = 'No definido';
if(!empty($this->infoconsulta[0][12])) $convenio =$this->infoconsulta[0][12]; else $convenio = 'No definido';
if(!empty($this->infoconsulta[0][13])) $codigo =$this->infoconsulta[0][13]; else $codigo = 'No definido';

$medico_tratante = $this->nombre_medico($in_medico);
 
      $nm_select = "SELECT a.registro_gs FROM proveedores a WHERE a.identificacion = (select b.identificacion 
				from terceros b where b.id=(select nom_ext from sec_users where login='$in_medico') limit 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_registro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_registro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_registro = false;
          $this->ds_registro_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_registro[0][0])) $registro_medico =$this->ds_registro[0][0]; else $registro_medico = 'No definido';

$tabla_consulta = '
<table class="tabla-trabajador">
  <tr>
    <th colspan="4" class="titulo">DATOS GENERALES DE LA CONSULTA</th>
  </tr>

  <!-- Fila 1 -->
  <tr class="encabezado">
    <td>Fecha de Consulta</td>
    <td>Edad del Paciente</td>
    <td>Departamento</td>
    <td>Ciudad</td>
  </tr>
  <tr>
    <td>' . $fecha . '</td>
    <td>' . $edad . '</td>
    <td>' . $departamento . '</td>
    <td>' . $municipio . '</td>
  </tr>

  <!-- Fila 2 -->
  <tr class="encabezado">
    <td>Nombre del Acompañante</td>
    <td>Parentesco</td>
    <td>Responsable</td>
    <td >Teléfono</td>
  </tr>
  <tr>
    <td>' . $name_ac . '</td>
    <td>' . $parentesco . '</td>
    <td>' . $responsable . '</td>
    <td >' . $tele_ac . '</td>
  </tr>

 <!-- Fila 3 -->
  <tr class="encabezado">
    <td style="width: 50%;">Nombre del Responsable</td>
    <td style="width: 25%;">Parentesco</td>
    <td colspan="2" style="width: 25%;">Teléfono</td>
  </tr>
  <tr>
    <td>' . $name_res . '</td>
    <td>' . $parentesco_res . '</td>
    <td colspan="2">' . $tele_res . '</td>
  </tr>

  <!-- Fila 4 -->
  <tr class="encabezado">
    <td>Servicio de Salud</td>
    <td>Convenio</td>
    <td colspan="2">Código</td>
  </tr>
  <tr>
    <td>' . $servicio . '</td>
    <td>' . $convenio . '</td>
    <td colspan="2">' . $codigo . '</td>
  </tr>


  <!-- Fila 5: Médico tratante -->
  <tr class="encabezado">
    <td colspan="2" style="width: 50%;">Médico Tratante</td>
    <td colspan="2" style="width: 50%;">Registro Médico</td>
  </tr>
  <tr>
    <td colspan="2">' . $medico_tratante . '</td>
    <td colspan="2">' . $registro_medico . '</td>
  </tr>
</table>';

$datos_generales = $tabla_consulta
. '<br>';
return $datos_generales;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function ESTILO_CSS()
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
$estilo_CSS = '
	<style>
  .tabla-trabajador {
    width: 100%;
    margin: 5px auto;
    border-collapse: collapse;
    font-family: Verdana, sans-serif;
	  }

	  .tabla-trabajador th,
	  .tabla-trabajador td {
		border: 1px solid #ccc;
		padding: 8px;
		text-align: left;
		font-size: 8pt;
	  }

	  .tabla-trabajador .titulo {
		font-size: 10pt;
		font-weight: bold;
		background-color: #e6e6e6;
	  }

	  .tabla-trabajador .encabezado {
		font-weight: bold;
		background-color: #f2f2f2;
	  }
	  .tabla-firma {
    width: 100%;
    margin: 5px auto;
    border-collapse: collapse;
    font-family: Verdana, sans-serif;
	  }
	</style>';

return $estilo_CSS;

$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function FIRMAS($in_consulta, $in_control, $in_medico, $in_paciente)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_entorno)) {$this->sc_temp_entorno = (isset($_SESSION['entorno'])) ? $_SESSION['entorno'] : "";}
  
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro']='off';
list($ruta_fs, $ruta_web) = $this->getPaths($this->sc_temp_entorno);
$medico_tratante = $this->nombre_medico($in_medico);
 
      $nm_select = "SELECT fecha,(SELECT nombremunicipio FROM municipio WHERE  idmunicipios = `ciudad`), (SELECT nombre FROM departamento WHERE iddepartamento = departamento) FROM gs_consulta WHERE consulta = $in_consulta AND control = $in_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infocons = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_infocons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infocons = false;
          $this->ds_infocons_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT a.registro_gs, firma_gs, identificacion FROM proveedores a WHERE a.identificacion = (select b.identificacion 
				from terceros b where b.id=(select nom_ext from sec_users where login='$in_medico') limit 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmedic = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsmedic[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmedic = false;
          $this->dsmedic_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dsmedic ))
{
	$regis = $this->dsmedic[0][0];
	$registromd = "Registro Médico: $regis";
	$fecha_cons = $this->ds_infocons[0][0];
	$muni_cons = $this->ds_infocons[0][1];
	$depto_cons = $this->ds_infocons[0][2];
	$lugaryfecha = "$fecha_cons - $muni_cons, $depto_cons";
	$signa = $this->dsmedic[0][1];
	$carpeta = "img".$this->dsmedic[0][2];
	$anchofirma = 20;
	$largofirma = 60;
	$ruta_entorno = $ruta_web;
	$ruta_imagen =  $ruta_entorno.$carpeta."/".$signa;

	if(file_exists($ruta_imagen) and !empty($signa))
	{
		$ruta_signa = $ruta_imagen;
	}
	else
	{
		 
      $nm_select = "SELECT archivo FROM gs_configuracion_imagenes WHERE id_imagen = 5"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_firma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_firma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_firma = false;
          $this->ds_firma_erro = $this->Db->ErrorMsg();
      } 
;
		$firma_defecto = $this->ds_firma[0][0];
		$carpeta = "imgImagen_Corporativa";
		$ruta_entorno = $ruta_web;
		$ruta_signa = $ruta_entorno.$carpeta."/".$firma_defecto; 	
	}
}
	 
      $nm_select = "SELECT CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi), identificacion), identificacion FROM clientes WHERE  id_cliente = '$in_paciente'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->infopaci = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->infopaci[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->infopaci = false;
          $this->infopaci_erro = $this->Db->ErrorMsg();
      } 
;
	$nom_paciente = $this->nombre_paciente($in_paciente);
	$info_paci = $this->infopaci[0][0];
	 
      $nm_select = "SELECT firma_paciente FROM gs_identificacion_pac WHERE id_paciente = $in_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_firmapac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_firmapac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_firmapac = false;
          $this->ds_firmapac_erro = $this->Db->ErrorMsg();
      } 
;
	$ruta_firma = $ruta_web;
	if(!empty($this->ds_firmapac ))
	{
		$firmapac = $this->ds_firmapac[0][0];
		$file_firma = $this->infopaci[0][1]."_".$in_paciente.".jpg";
		$ruta_pac = $ruta_firma."firmas_paciente/$file_firma";

		if(file_exists($ruta_pac))
		{
			$ruta_signa_pac = $ruta_pac;
		}
		else
		{
			$ruta_signa_pac = $ruta_firma.'firmas_paciente/signa_defecto_pac.jpg';
		}
	}
	else
	{
		$ruta_signa_pac = $ruta_firma.'firmas_paciente/signa_defecto_pac.jpg';
	}
	
	$sign = '<table class = "tabla-firma"><tr><td style="width: 50%;"><img src="'.$ruta_signa.'" width="180" height="60" border="0"/></td><td style="width: 50%;"><img src="'.$ruta_signa_pac.'" width="180" height="60" border="0"/></td></tr></table>';
	$texto_sign ='<table class = "tabla-firma"><tr><td style="width: 50%;">'.$medico_tratante.'</td><td style="width: 50%;">'.$nom_paciente.'</td></tr><tr><td style="width: 50%;">'.$registromd.'</td><td style="width: 50%;">'.$info_paci.'</td></tr></table>';
	$signature = '<br><br>'.$sign.$texto_sign;

return $signature;
if (isset($this->sc_temp_entorno)) { $_SESSION['entorno'] = $this->sc_temp_entorno;}
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function GENERA_LISTA($str_lista, $campo, $tabla, $id_tabla)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
if(!empty($str_lista))
{
	$arr_lista = explode(";",$str_lista);
	$t=0;
	$arr_elementos =[];
	foreach($arr_lista as $elemento)
	{
		 
      $nm_select = "SELECT ".$campo." FROM ".$tabla." WHERE ". $id_tabla." = '$elemento'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_risk = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_risk[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_risk = false;
          $this->ds_risk_erro = $this->Db->ErrorMsg();
      } 
;
		$arr_elementos[$t] = $this->ds_risk[0][0];
		$t++;
	}
	$str_elementos = implode("<br>",$arr_elementos); 
}
else 
{
	$str_elementos='No refiere';
}

return $str_elementos;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function INFORMACION_PACIENTE($in_pac)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT razon_social, CONCAT((SELECT cod2 FROM tipo_identifica  WHERE idtipo_identifica = tipo_identi),\" \", identificacion), (SELECT nombre FROM estado_civil WHERE `estado_civil`= idt), (SELECT nombre FROM estado_sexo WHERE id = sexo), ocupacion_gs FROM clientes WHERE  id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paciente = false;
          $this->ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;

 if(!empty($this->ds_paciente[0][0])) $nombre_paciente = $this->ds_paciente[0][0]; else $nombre_paciente='No definido';
 if(!empty($this->ds_paciente[0][1])) $identificacion = $this->ds_paciente[0][1]; else $identificacion='No definido';
if(!empty($this->ds_paciente[0][2])) $estado_civil = $this->ds_paciente[0][2]; else $estado_civil='No definido';
if(!empty($this->ds_paciente[0][3])) $sexo = $this->ds_paciente[0][3]; else $sexo='No definido';
if(!empty($this->ds_paciente[0][4])) $ocupacion = $this->ds_paciente[0][4]; else $ocupacion='No definido';

$tabla_paciente = '
<table class="tabla-trabajador">
  <tr>
    <th colspan="5" class="titulo">INFORMACIÓN DEL PACIENTE</th>
  </tr>
  <tr class="encabezado">
    <td style="width: 40%;">Nombre del Paciente</td>
    <td style="width: 15%;">Documento de Identificación</td>
    <td style="width: 10%;">Estado Civil</td>
    <td style="width: 15%;">Sexo</td>
    <td style="width: 20%;">Ocupación</td>
  </tr>
  <tr>
    <td>' . $nombre_paciente . '</td>
    <td>' . $identificacion . '</td>
    <td>' . $estado_civil . '</td>
    <td>' . $sexo . '</td>
    <td>' . $ocupacion . '</td>
  </tr>
</table>';

 
      $nm_select = "SELECT fecha_nacimiento, (SELECT name FROM country WHERE pais_nacimiento_gs =  id), (SELECT nombre 
FROM departamento WHERE iddepartamento = dep_nacimiento_gs), (SELECT nombremunicipio FROM municipio WHERE  idmunicipios = mun_nacimiento_gs) FROM clientes WHERE id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nacimiento = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_nacimiento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nacimiento = false;
          $this->ds_nacimiento_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->ds_nacimiento[0][0])) $fecha_nacimiento = $this->ds_nacimiento[0][0]; else $fecha_nacimiento='No definido';
if(!empty($this->ds_nacimiento[0][1])) $pais_nacimiento = $this->ds_nacimiento[0][1]; else $pais_nacimiento='No definido';
if(!empty($this->ds_nacimiento[0][2])) $departamento = $this->ds_nacimiento[0][2]; else $departamento='No definido';
if(!empty($this->ds_nacimiento[0][3])) $municipio = $this->ds_nacimiento[0][3]; else $municipio='No definido';

$tabla_nacimiento = '
<table class="tabla-trabajador">
  <tr>
    <th colspan="4" class="titulo">FECHA Y LUGAR DE NACIMIENTO</th>
  </tr>
  <tr class="encabezado">
    <td>Fecha de Nacimiento</td>
    <td>País</td>
    <td>Departamento</td>
    <td>Ciudad</td>
  </tr>
  <tr>
    <td>' . $fecha_nacimiento . '</td>
    <td>' . $pais_nacimiento . '</td>
    <td>' . $departamento . '</td>
    <td>' . $municipio . '</td>
  </tr>
</table>';

 
      $nm_select = "SELECT (SELECT name FROM country WHERE pais =  id), (SELECT nombre FROM departamento WHERE iddepartamento = departamento), (SELECT nombremunicipio FROM municipio WHERE idmunicipios = municipio), direccion, mail, telefono FROM clientes WHERE id_cliente = $in_pac"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_residencia = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_residencia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_residencia = false;
          $this->ds_residencia_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->ds_residencia[0][0])) $pais = $this->ds_residencia[0][0]; else $pais='No definido';
if(!empty($this->ds_residencia[0][1])) $depto = $this->ds_residencia[0][1]; else $depto='No definido';
if(!empty($this->ds_residencia[0][2])) $ciudad = $this->ds_residencia[0][2]; else $ciudad='No definido';
if(!empty($this->ds_residencia[0][3])) $address = $this->ds_residencia[0][3]; else $address='No definido';
if(!empty($this->ds_residencia[0][4])) $correo = $this->ds_residencia[0][4]; else $correo='No definido';
if(!empty($this->ds_residencia[0][5])) $tele = $this->ds_residencia[0][5]; else $tele='No definido';

$tabla_contacto = '
<table class="tabla-trabajador">
  <tr>
    <th colspan="3" class="titulo">INFORMACIÓN DE CONTACTO O RESIDENCIA</th>
  </tr>
  <tr class="encabezado">
    <td>País</td>
    <td>Departamento</td>
    <td>Ciudad</td>
  </tr>
  <tr>
    <td>' . $pais . '</td>
    <td>' . $depto . '</td>
    <td>' . $ciudad . '</td>
  </tr>
  <tr class="encabezado">
    <td>Dirección</td>
    <td>Correo Electrónico</td>
    <td>Teléfono</td>
  </tr>
  <tr>
    <td>' . $address . '</td>
    <td>' . $correo . '</td>
    <td>' . $tele . '</td>
  </tr>
</table>';


$this->info_paciente =  $tabla_paciente 
   . '<br>' . $tabla_nacimiento 
   . '<br>' . $tabla_contacto
   . '<br>';

return $this->info_paciente;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function OPTOMETRIA($in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
$check_table = 'gs_consulta_oftalmologia';    
$check_where = "consulta = '$in_consulta' AND control = '$in_control'"; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
}
elseif ($this->dataset->EOF)
{
	$optometria = "";
}
else
{
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `str_replace (convert(char(10),fecha_control,102), '.', '-') + ' ' + convert(char(8),fecha_control,20)`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `convert(char(19),fecha_control,121)`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      else
      { 
          $nm_select = "SELECT `rx_uso_od_esf`, `rx_uso_od_cil`, `rx_uso_od_eje`, `rx_uso_od_av`, `rx_uso_od_add`, `rx_uso_od_av1`, `rx_uso_oi_esf`, `rx_uso_oi_cil`, `rx_uso_oi_eje`, `rx_uso_oi_av`, `rx_uso_oi_add`, `rx_uso_oi_av1`, `rx_uso_od_tipo_lente`, `rx_uso_oi_tipo_lente`, `rx_uso_observaciones`, `av_sinrx_od_vl`, `av_sinrx_od_vp`, `av_sinrx_od_ph`, `av_sinrx_od_examen_externo`, `av_sinrx_oi_vl`, `av_sinrx_oi_vp`, `av_sinrx_oi_ph`, `av_sinrx_oi_examen_externo`, `av_sinrx_observaciones`, `moti_ocular_ct_vl`, `moti_ocular_ct_vp`, `moti_ocular_ppc_or`, `moti_ocular_ppc_fr`, `moti_ocular_ppc_luz`, `ducciones_od`, `ducciones_oi`, `versiones`, `queratometria_od`, `queratometria_oi`, `oftalmoscopia_od`, `oftalmoscopia_oi`, `refraccion_od_esf`, `refraccion_od_cil`, `refraccion_od_eje`, `refraccion_oi_eje`, `refraccion_od_av`, `refraccion_od_estatica`, `refraccion_oi_esf`, `refraccion_oi_cil`, `refraccion_oi_av`, `refraccion_oi_estatica`, `test_color`, `esteropsis`, `ojo_dominante`, `rx_final_od_esf`, `rx_final_od_cil`, `rx_final_od_av`, `rx_final_od_add`, `rx_final_od_eje`, `rx_final_od_av1`, `rx_final_oi_esf`, `rx_final_oi_cil`, `rx_final_oi_av`, `rx_final_oi_add`, `rx_final_oi_eje`, `rx_final_oi_av1`, `dp_od`, `dp_oi`, `rx_lc_od_tipolente`, `rx_lc_oi_tipolente`, `rx_lc_od_esf`, `rx_lc_od_cil`, `rx_lc_od_eje`, `rx_lc_oi_esf`, `rx_lc_oi_cil`, `rx_lc_oi_eje`, `fecha_control`, `observaciones`, `recomendaciones` FROM `gs_consulta_oftalmologia` WHERE consulta = $in_consulta AND control = $in_control"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_optometria = array();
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
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[36] = str_replace(',', '.', $SCrx->fields[36]);
                 $SCrx->fields[37] = str_replace(',', '.', $SCrx->fields[37]);
                 $SCrx->fields[38] = str_replace(',', '.', $SCrx->fields[38]);
                 $SCrx->fields[39] = str_replace(',', '.', $SCrx->fields[39]);
                 $SCrx->fields[40] = str_replace(',', '.', $SCrx->fields[40]);
                 $SCrx->fields[42] = str_replace(',', '.', $SCrx->fields[42]);
                 $SCrx->fields[43] = str_replace(',', '.', $SCrx->fields[43]);
                 $SCrx->fields[44] = str_replace(',', '.', $SCrx->fields[44]);
                 $SCrx->fields[46] = str_replace(',', '.', $SCrx->fields[46]);
                 $SCrx->fields[47] = str_replace(',', '.', $SCrx->fields[47]);
                 $SCrx->fields[48] = str_replace(',', '.', $SCrx->fields[48]);
                 $SCrx->fields[49] = str_replace(',', '.', $SCrx->fields[49]);
                 $SCrx->fields[50] = str_replace(',', '.', $SCrx->fields[50]);
                 $SCrx->fields[51] = str_replace(',', '.', $SCrx->fields[51]);
                 $SCrx->fields[52] = str_replace(',', '.', $SCrx->fields[52]);
                 $SCrx->fields[53] = str_replace(',', '.', $SCrx->fields[53]);
                 $SCrx->fields[54] = str_replace(',', '.', $SCrx->fields[54]);
                 $SCrx->fields[55] = str_replace(',', '.', $SCrx->fields[55]);
                 $SCrx->fields[56] = str_replace(',', '.', $SCrx->fields[56]);
                 $SCrx->fields[57] = str_replace(',', '.', $SCrx->fields[57]);
                 $SCrx->fields[58] = str_replace(',', '.', $SCrx->fields[58]);
                 $SCrx->fields[59] = str_replace(',', '.', $SCrx->fields[59]);
                 $SCrx->fields[60] = str_replace(',', '.', $SCrx->fields[60]);
                 $SCrx->fields[61] = str_replace(',', '.', $SCrx->fields[61]);
                 $SCrx->fields[62] = str_replace(',', '.', $SCrx->fields[62]);
                 $SCrx->fields[65] = str_replace(',', '.', $SCrx->fields[65]);
                 $SCrx->fields[66] = str_replace(',', '.', $SCrx->fields[66]);
                 $SCrx->fields[67] = str_replace(',', '.', $SCrx->fields[67]);
                 $SCrx->fields[68] = str_replace(',', '.', $SCrx->fields[68]);
                 $SCrx->fields[69] = str_replace(',', '.', $SCrx->fields[69]);
                 $SCrx->fields[70] = str_replace(',', '.', $SCrx->fields[70]);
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
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[36] = (strpos(strtolower($SCrx->fields[36]), "e")) ? (float)$SCrx->fields[36] : $SCrx->fields[36];
                 $SCrx->fields[36] = (string)$SCrx->fields[36];
                 $SCrx->fields[37] = (strpos(strtolower($SCrx->fields[37]), "e")) ? (float)$SCrx->fields[37] : $SCrx->fields[37];
                 $SCrx->fields[37] = (string)$SCrx->fields[37];
                 $SCrx->fields[38] = (strpos(strtolower($SCrx->fields[38]), "e")) ? (float)$SCrx->fields[38] : $SCrx->fields[38];
                 $SCrx->fields[38] = (string)$SCrx->fields[38];
                 $SCrx->fields[39] = (strpos(strtolower($SCrx->fields[39]), "e")) ? (float)$SCrx->fields[39] : $SCrx->fields[39];
                 $SCrx->fields[39] = (string)$SCrx->fields[39];
                 $SCrx->fields[40] = (strpos(strtolower($SCrx->fields[40]), "e")) ? (float)$SCrx->fields[40] : $SCrx->fields[40];
                 $SCrx->fields[40] = (string)$SCrx->fields[40];
                 $SCrx->fields[42] = (strpos(strtolower($SCrx->fields[42]), "e")) ? (float)$SCrx->fields[42] : $SCrx->fields[42];
                 $SCrx->fields[42] = (string)$SCrx->fields[42];
                 $SCrx->fields[43] = (strpos(strtolower($SCrx->fields[43]), "e")) ? (float)$SCrx->fields[43] : $SCrx->fields[43];
                 $SCrx->fields[43] = (string)$SCrx->fields[43];
                 $SCrx->fields[44] = (strpos(strtolower($SCrx->fields[44]), "e")) ? (float)$SCrx->fields[44] : $SCrx->fields[44];
                 $SCrx->fields[44] = (string)$SCrx->fields[44];
                 $SCrx->fields[46] = (strpos(strtolower($SCrx->fields[46]), "e")) ? (float)$SCrx->fields[46] : $SCrx->fields[46];
                 $SCrx->fields[46] = (string)$SCrx->fields[46];
                 $SCrx->fields[47] = (strpos(strtolower($SCrx->fields[47]), "e")) ? (float)$SCrx->fields[47] : $SCrx->fields[47];
                 $SCrx->fields[47] = (string)$SCrx->fields[47];
                 $SCrx->fields[48] = (strpos(strtolower($SCrx->fields[48]), "e")) ? (float)$SCrx->fields[48] : $SCrx->fields[48];
                 $SCrx->fields[48] = (string)$SCrx->fields[48];
                 $SCrx->fields[49] = (strpos(strtolower($SCrx->fields[49]), "e")) ? (float)$SCrx->fields[49] : $SCrx->fields[49];
                 $SCrx->fields[49] = (string)$SCrx->fields[49];
                 $SCrx->fields[50] = (strpos(strtolower($SCrx->fields[50]), "e")) ? (float)$SCrx->fields[50] : $SCrx->fields[50];
                 $SCrx->fields[50] = (string)$SCrx->fields[50];
                 $SCrx->fields[51] = (strpos(strtolower($SCrx->fields[51]), "e")) ? (float)$SCrx->fields[51] : $SCrx->fields[51];
                 $SCrx->fields[51] = (string)$SCrx->fields[51];
                 $SCrx->fields[52] = (strpos(strtolower($SCrx->fields[52]), "e")) ? (float)$SCrx->fields[52] : $SCrx->fields[52];
                 $SCrx->fields[52] = (string)$SCrx->fields[52];
                 $SCrx->fields[53] = (strpos(strtolower($SCrx->fields[53]), "e")) ? (float)$SCrx->fields[53] : $SCrx->fields[53];
                 $SCrx->fields[53] = (string)$SCrx->fields[53];
                 $SCrx->fields[54] = (strpos(strtolower($SCrx->fields[54]), "e")) ? (float)$SCrx->fields[54] : $SCrx->fields[54];
                 $SCrx->fields[54] = (string)$SCrx->fields[54];
                 $SCrx->fields[55] = (strpos(strtolower($SCrx->fields[55]), "e")) ? (float)$SCrx->fields[55] : $SCrx->fields[55];
                 $SCrx->fields[55] = (string)$SCrx->fields[55];
                 $SCrx->fields[56] = (strpos(strtolower($SCrx->fields[56]), "e")) ? (float)$SCrx->fields[56] : $SCrx->fields[56];
                 $SCrx->fields[56] = (string)$SCrx->fields[56];
                 $SCrx->fields[57] = (strpos(strtolower($SCrx->fields[57]), "e")) ? (float)$SCrx->fields[57] : $SCrx->fields[57];
                 $SCrx->fields[57] = (string)$SCrx->fields[57];
                 $SCrx->fields[58] = (strpos(strtolower($SCrx->fields[58]), "e")) ? (float)$SCrx->fields[58] : $SCrx->fields[58];
                 $SCrx->fields[58] = (string)$SCrx->fields[58];
                 $SCrx->fields[59] = (strpos(strtolower($SCrx->fields[59]), "e")) ? (float)$SCrx->fields[59] : $SCrx->fields[59];
                 $SCrx->fields[59] = (string)$SCrx->fields[59];
                 $SCrx->fields[60] = (strpos(strtolower($SCrx->fields[60]), "e")) ? (float)$SCrx->fields[60] : $SCrx->fields[60];
                 $SCrx->fields[60] = (string)$SCrx->fields[60];
                 $SCrx->fields[61] = (strpos(strtolower($SCrx->fields[61]), "e")) ? (float)$SCrx->fields[61] : $SCrx->fields[61];
                 $SCrx->fields[61] = (string)$SCrx->fields[61];
                 $SCrx->fields[62] = (strpos(strtolower($SCrx->fields[62]), "e")) ? (float)$SCrx->fields[62] : $SCrx->fields[62];
                 $SCrx->fields[62] = (string)$SCrx->fields[62];
                 $SCrx->fields[65] = (strpos(strtolower($SCrx->fields[65]), "e")) ? (float)$SCrx->fields[65] : $SCrx->fields[65];
                 $SCrx->fields[65] = (string)$SCrx->fields[65];
                 $SCrx->fields[66] = (strpos(strtolower($SCrx->fields[66]), "e")) ? (float)$SCrx->fields[66] : $SCrx->fields[66];
                 $SCrx->fields[66] = (string)$SCrx->fields[66];
                 $SCrx->fields[67] = (strpos(strtolower($SCrx->fields[67]), "e")) ? (float)$SCrx->fields[67] : $SCrx->fields[67];
                 $SCrx->fields[67] = (string)$SCrx->fields[67];
                 $SCrx->fields[68] = (strpos(strtolower($SCrx->fields[68]), "e")) ? (float)$SCrx->fields[68] : $SCrx->fields[68];
                 $SCrx->fields[68] = (string)$SCrx->fields[68];
                 $SCrx->fields[69] = (strpos(strtolower($SCrx->fields[69]), "e")) ? (float)$SCrx->fields[69] : $SCrx->fields[69];
                 $SCrx->fields[69] = (string)$SCrx->fields[69];
                 $SCrx->fields[70] = (strpos(strtolower($SCrx->fields[70]), "e")) ? (float)$SCrx->fields[70] : $SCrx->fields[70];
                 $SCrx->fields[70] = (string)$SCrx->fields[70];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_optometria[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_optometria = false;
          $this->ds_optometria_erro = $this->Db->ErrorMsg();
      } 
;


	if(!empty($this->ds_optometria[0][0])) $var_rx_uso_od_esf= $this->ds_optometria[0][0]; else $var_rx_uso_od_esf='';
	if(!empty($this->ds_optometria[0][1])) $var_rx_uso_od_cil= $this->ds_optometria[0][1]; else $var_rx_uso_od_cil='';
	if(!empty($this->ds_optometria[0][2])) $var_rx_uso_od_eje= $this->ds_optometria[0][2]; else $var_rx_uso_od_eje='';
	if(!empty($this->ds_optometria[0][3])) $var_rx_uso_od_av= $this->ds_optometria[0][3]; else $var_rx_uso_od_av='';
	if(!empty($this->ds_optometria[0][4])) $var_rx_uso_od_add= $this->ds_optometria[0][4]; else $var_rx_uso_od_add='';
	if(!empty($this->ds_optometria[0][5])) $var_rx_uso_od_av1= $this->ds_optometria[0][5]; else $var_rx_uso_od_av1='';
	if(!empty($this->ds_optometria[0][6])) $var_rx_uso_oi_esf= $this->ds_optometria[0][6]; else $var_rx_uso_oi_esf='';
	if(!empty($this->ds_optometria[0][7])) $var_rx_uso_oi_cil= $this->ds_optometria[0][7]; else $var_rx_uso_oi_cil='';
	if(!empty($this->ds_optometria[0][8])) $var_rx_uso_oi_eje= $this->ds_optometria[0][8]; else $var_rx_uso_oi_eje='';
	if(!empty($this->ds_optometria[0][9])) $var_rx_uso_oi_av= $this->ds_optometria[0][9]; else $var_rx_uso_oi_av='';
	if(!empty($this->ds_optometria[0][10])) $var_rx_uso_oi_add= $this->ds_optometria[0][10]; else $var_rx_uso_oi_add='';
	if(!empty($this->ds_optometria[0][11])) $var_rx_uso_oi_av1= $this->ds_optometria[0][11]; else $var_rx_uso_oi_av1='';
	if(!empty($this->ds_optometria[0][12])) {$tipo_d = $this->ds_optometria[0][12]; 
      $nm_select = "SELECT tipo_lente FROM gs_list_opt_tipolente WHERE id_tipolente = $tipo_d"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipod = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_tipod[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipod = false;
          $this->ds_tipod_erro = $this->Db->ErrorMsg();
      } 
; $var_rx_uso_od_tipo_lente= $this->ds_tipod[0][0];} else $var_rx_uso_od_tipo_lente='';
	if(!empty($this->ds_optometria[0][13])) {$tipo_i = $this->ds_optometria[0][13]; 
      $nm_select = "SELECT tipo_lente FROM gs_list_opt_tipolente WHERE id_tipolente = $tipo_i"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipoi = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_tipoi[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipoi = false;
          $this->ds_tipoi_erro = $this->Db->ErrorMsg();
      } 
; $var_rx_uso_oi_tipo_lente= $this->ds_tipoi[0][0];} else $var_rx_uso_oi_tipo_lente='';
	if(!empty($this->ds_optometria[0][14])) $var_rx_uso_observaciones= $this->ds_optometria[0][14]; else $var_rx_uso_observaciones='';

	if(!empty($this->ds_optometria[0][15])) $var_av_sinrx_od_vl= $this->ds_optometria[0][15]; else $var_av_sinrx_od_vl='';
	if(!empty($this->ds_optometria[0][16])) $var_av_sinrx_od_vp= $this->ds_optometria[0][16]; else $var_av_sinrx_od_vp='';
	if(!empty($this->ds_optometria[0][17])) $var_av_sinrx_od_ph= $this->ds_optometria[0][17]; else $var_av_sinrx_od_ph='';
	if(!empty($this->ds_optometria[0][18])) $var_av_sinrx_od_examen_externo= $this->ds_optometria[0][18]; else $var_av_sinrx_od_examen_externo='';
	if(!empty($this->ds_optometria[0][19])) $var_av_sinrx_oi_vl= $this->ds_optometria[0][19]; else $var_av_sinrx_oi_vl='';
	if(!empty($this->ds_optometria[0][20])) $var_av_sinrx_oi_vp= $this->ds_optometria[0][20]; else $var_av_sinrx_oi_vp='';
	if(!empty($this->ds_optometria[0][21])) $var_av_sinrx_oi_ph= $this->ds_optometria[0][21]; else $var_av_sinrx_oi_ph='';
	if(!empty($this->ds_optometria[0][22])) $var_av_sinrx_oi_examen_externo= $this->ds_optometria[0][22]; else $var_av_sinrx_oi_examen_externo='';
	if(!empty($this->ds_optometria[0][23])) $var_av_sinrx_observaciones= $this->ds_optometria[0][23]; else $var_av_sinrx_observaciones='';

	if(!empty($this->ds_optometria[0][24])) $var_moti_ocular_ct_vl= $this->ds_optometria[0][24]; else $var_moti_ocular_ct_vl='';
	if(!empty($this->ds_optometria[0][25])) $var_moti_ocular_ct_vp= $this->ds_optometria[0][25]; else $var_moti_ocular_ct_vp='';
	if(!empty($this->ds_optometria[0][26])) $var_moti_ocular_ppc_or= $this->ds_optometria[0][26]; else $var_moti_ocular_ppc_or='';
	if(!empty($this->ds_optometria[0][27])) $var_moti_ocular_ppc_fr= $this->ds_optometria[0][27]; else $var_moti_ocular_ppc_fr='';
	if(!empty($this->ds_optometria[0][28])) $var_moti_ocular_ppc_luz= $this->ds_optometria[0][28]; else $var_moti_ocular_ppc_luz='';
	if(!empty($this->ds_optometria[0][29])) $var_ducciones_od= $this->ds_optometria[0][29]; else $var_ducciones_od='';
	if(!empty($this->ds_optometria[0][30])) $var_ducciones_oi= $this->ds_optometria[0][30]; else $var_ducciones_oi='';
	if(!empty($this->ds_optometria[0][31])) $var_versiones= $this->ds_optometria[0][31]; else $var_versiones='';

	if(!empty($this->ds_optometria[0][32])) $var_queratometria_od= $this->ds_optometria[0][32]; else $var_queratometria_od='';
	if(!empty($this->ds_optometria[0][33])) $var_queratometria_oi= $this->ds_optometria[0][33]; else $var_queratometria_oi='';
	if(!empty($this->ds_optometria[0][34])) $var_oftalmoscopia_od= $this->ds_optometria[0][34]; else $var_oftalmoscopia_od='';
	if(!empty($this->ds_optometria[0][35])) $var_oftalmoscopia_oi= $this->ds_optometria[0][35]; else $var_oftalmoscopia_oi='';

	if(!empty($this->ds_optometria[0][36])) $var_refraccion_od_esf= $this->ds_optometria[0][36]; else $var_refraccion_od_esf='';
	if(!empty($this->ds_optometria[0][37])) $var_refraccion_od_cil= $this->ds_optometria[0][37]; else $var_refraccion_od_cil='';
	if(!empty($this->ds_optometria[0][38])) $var_refraccion_od_eje= $this->ds_optometria[0][38]; else $var_refraccion_od_eje='';
	if(!empty($this->ds_optometria[0][39])) $var_refraccion_oi_eje= $this->ds_optometria[0][39]; else $var_refraccion_oi_eje='';
	if(!empty($this->ds_optometria[0][40])) $var_refraccion_od_av= $this->ds_optometria[0][40]; else $var_refraccion_od_av='';
	if(!empty($this->ds_optometria[0][41])) $var_refraccion_od_estatica= $this->ds_optometria[0][41]; else $var_refraccion_od_estatica='';
	if(!empty($this->ds_optometria[0][42])) $var_refraccion_oi_esf= $this->ds_optometria[0][42]; else $var_refraccion_oi_esf='';
	if(!empty($this->ds_optometria[0][43])) $var_refraccion_oi_cil= $this->ds_optometria[0][43]; else $var_refraccion_oi_cil='';
	if(!empty($this->ds_optometria[0][44])) $var_refraccion_oi_av= $this->ds_optometria[0][44]; else $var_refraccion_oi_av='';
	if(!empty($this->ds_optometria[0][45])) $var_refraccion_oi_estatica= $this->ds_optometria[0][45]; else $var_refraccion_oi_estatica='';

	if(!empty($this->ds_optometria[0][46])) $var_test_color= $this->ds_optometria[0][46]; else $var_test_color='';
	if(!empty($this->ds_optometria[0][47])) $var_esteropsis= $this->ds_optometria[0][47]; else $var_esteropsis='';
	if(!empty($this->ds_optometria[0][48])) $var_ojo_dominante= $this->ds_optometria[0][48]; else $var_ojo_dominante='';

	if(!empty($this->ds_optometria[0][49])) $var_rx_final_od_esf= $this->ds_optometria[0][49]; else $var_rx_final_od_esf='';
	if(!empty($this->ds_optometria[0][50])) $var_rx_final_od_cil= $this->ds_optometria[0][50]; else $var_rx_final_od_cil='';
	if(!empty($this->ds_optometria[0][51])) $var_rx_final_od_av= $this->ds_optometria[0][51]; else $var_rx_final_od_av='';
	if(!empty($this->ds_optometria[0][52])) $var_rx_final_od_add= $this->ds_optometria[0][52]; else $var_rx_final_od_add='';
	if(!empty($this->ds_optometria[0][53])) $var_rx_final_od_eje= $this->ds_optometria[0][53]; else $var_rx_final_od_eje='';
	if(!empty($this->ds_optometria[0][54])) $var_rx_final_od_av1= $this->ds_optometria[0][54]; else $var_rx_final_od_av1='';
	if(!empty($this->ds_optometria[0][55])) $var_rx_final_oi_esf= $this->ds_optometria[0][55]; else $var_rx_final_oi_esf='';
	if(!empty($this->ds_optometria[0][56])) $var_rx_final_oi_cil= $this->ds_optometria[0][56]; else $var_rx_final_oi_cil='';
	if(!empty($this->ds_optometria[0][57])) $var_rx_final_oi_av= $this->ds_optometria[0][57]; else $var_rx_final_oi_av='';
	if(!empty($this->ds_optometria[0][58])) $var_rx_final_oi_add= $this->ds_optometria[0][58]; else $var_rx_final_oi_add='';
	if(!empty($this->ds_optometria[0][59])) $var_rx_final_oi_eje= $this->ds_optometria[0][59]; else $var_rx_final_oi_eje='';
	if(!empty($this->ds_optometria[0][60])) $var_rx_final_oi_av1= $this->ds_optometria[0][60]; else $var_rx_final_oi_av1='';
	if(!empty($this->ds_optometria[0][61])) $var_dp_od= $this->ds_optometria[0][61]; else $var_dp_od='';
	if(!empty($this->ds_optometria[0][62])) $var_dp_oi= $this->ds_optometria[0][62]; else $var_dp_oi='';

	if(!empty($this->ds_optometria[0][63])) $var_rx_lc_od_tipolente= $this->ds_optometria[0][63]; else $var_rx_lc_od_tipolente='';
	if(!empty($this->ds_optometria[0][64])) $var_rx_lc_oi_tipolente= $this->ds_optometria[0][64]; else $var_rx_lc_oi_tipolente='';
	if(!empty($this->ds_optometria[0][65])) $var_rx_lc_od_esf= $this->ds_optometria[0][65]; else $var_rx_lc_od_esf='';
	if(!empty($this->ds_optometria[0][66])) $var_rx_lc_od_cil= $this->ds_optometria[0][66]; else $var_rx_lc_od_cil='';
	if(!empty($this->ds_optometria[0][67])) $var_rx_lc_od_eje= $this->ds_optometria[0][67]; else $var_rx_lc_od_eje='';
	if(!empty($this->ds_optometria[0][68])) $var_rx_lc_oi_esf= $this->ds_optometria[0][68]; else $var_rx_lc_oi_esf='';
	if(!empty($this->ds_optometria[0][69])) $var_rx_lc_oi_cil= $this->ds_optometria[0][69]; else $var_rx_lc_oi_cil='';
	if(!empty($this->ds_optometria[0][70])) $var_rx_lc_oi_eje= $this->ds_optometria[0][70]; else $var_rx_lc_oi_eje='';

	if(!empty($this->ds_optometria[0][71])) $var_fecha_control= $this->ds_optometria[0][71]; else $var_fecha_control='';
	if(!empty($this->ds_optometria[0][72])) $var_observaciones= $this->ds_optometria[0][72]; else $var_observaciones='';
	if(!empty($this->ds_optometria[0][73])) $var_recomendaciones= $this->ds_optometria[0][73]; else $var_recomendaciones='';






	$tabla_rx_final = '
<table class="tabla-trabajador">
  <tr>
    <th colspan="8" class="titulo">RX FINAL LENTES OFTÁLMICOS</th>
  </tr>
	<tr class = "encabezado">
		<td></td><td  colspan="4">VISION LEJANA</td><td colspan="2">VISION PROXIMA</td><td rowspan = "2">DISTANCIA PUPILAR</td>
	</tr>
	<tr class = "encabezado">
		<td></td><td>ESF</td><td>CIL</td><td>EJE</td><td>AV</td><td>ADD</td><td>AV</td>
	</tr>
	<tr>
		<td class = "encabezado">Ojo Derecho</td><td>'.$var_rx_final_od_esf.'</td><td>'.$var_rx_final_od_cil.'</td><td>'.$var_rx_final_od_eje.'</td><td> 20/'.$var_rx_final_od_av.'</td><td>'.$var_rx_final_od_add.'</td><td> 20/'.$var_rx_final_od_av1.'</td><td>'.$var_dp_od.'</td>
	</tr>
	<tr>
		<td class = "encabezado">Ojo Izquierdo</td><td>'.$var_rx_final_oi_esf.'</td><td>'.$var_rx_final_oi_cil.'</td><td>'.$var_rx_final_oi_eje.'</td><td> 20/'.$var_rx_final_oi_av.'</td><td>'.$var_rx_final_oi_add.'</td><td> 20/'.$var_rx_final_oi_av1.'</td><td>'.$var_dp_oi.'</td>
	</tr>
</table>';
	
	$tabla_rx_final_lc = '
<table class = "tabla-trabajador">
  	<tr>
    	<th colspan="5" class="titulo">RX FINAL LENTES DE CONTACTO</th>
  	</tr>
	<tr class = "encabezado">
		<td></td><td>ESF</td><td>CIL</td><td>EJE</td><td>TIPO DE LENTE</td>
	</tr>
	<tr>
		<td>Ojo Derecho</td><td>'.$var_rx_lc_od_esf.'</td><td>'.$var_rx_lc_od_cil.'</td><td>'.$var_rx_lc_od_eje.'</td><td>'.$var_rx_lc_od_tipolente.'</td>
	</tr>
	<tr>
		<td class = "encabezado">Ojo Izquierdo</td><td>'.$var_rx_lc_oi_esf.'</td><td>'.$var_rx_lc_oi_cil.'</td><td>'.$var_rx_lc_oi_eje.'</td><td>'.$var_rx_lc_oi_tipolente.'</td>
	</tr>
</table>';

	$tabla_observa_recomienda = '	
<table class = "tabla-trabajador">
  	<tr class = "titulo">
    	<td width="50%">OBSERVACIONES</td><td width="50%">RECOMENDACIONES</td>
  	</tr>
	<tr>
		<td>'.$var_observaciones.'</td><td>'.$var_recomendaciones.'</td>
	</tr>
</table>';

	
	$optometria = $tabla_rx_final.$tabla_rx_final_lc.$tabla_observa_recomienda;
	
		
}
return $optometria;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function RUTA_IMAGENES($sel_entorno)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
switch($sel_entorno)
	{
	case 1: 
			$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."scriptcase/file/";
	break;
		
	case 2: 
			$ruta_archivo = $_SERVER['DOCUMENT_ROOT']."_lib/file/";
	break;  
	}

return $ruta_archivo;


$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function getPaths($sel_entorno)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
    switch ($sel_entorno) {
        case 1: 
            $fs  = rtrim($_SERVER['DOCUMENT_ROOT'], '/').'/scriptcase/file/'; 
            $web = '/scriptcase/file/';                                       
            break;

        case 2: 
            $fs  = rtrim($_SERVER['DOCUMENT_ROOT'], '/').'/_lib/file/';       
            $web = '/_lib/file/';                                   
            break;
    }
    return [$fs, $web];   

$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT name, int_ext, nom_ext FROM sec_users WHERE login = '$id_medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_name = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_name = false;
          $this->ds_name_erro = $this->Db->ErrorMsg();
      } 
;
	$tipo_usuario = $this->ds_name[0][1];
	$id_empleado = $this->ds_name[0][0];
	$id_tercero = $this->ds_name[0][2];
	if(!empty($this->ds_name ))
	{
		switch($tipo_usuario)
		{
			case 0://empleados
				 
      $nm_select = "SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido), mail FROM empleados WHERE id_t = $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomempleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_nomempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomempleado = false;
          $this->ds_nomempleado_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomempleado[0][0]);
				break;
			case 1://externos
				 
      $nm_select = "SELECT razonsocial, email FROM terceros WHERE id = $id_tercero"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomexterno = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_nomexterno[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomexterno = false;
          $this->ds_nomexterno_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomexterno[0][0]);
				break;
		}
	}
	else
	{
		$nombre_medico = "No definido";
	}
	return $nombre_medico;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT CONCAT(primer_nom,\" \",segundo_nom,\" \",primer_apell,\" \",segundo_apell) FROM clientes WHERE id_cliente = $id_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paciente = false;
          $this->ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;
	$nombre_pac = strtoupper($this->ds_paciente[0][0]);
	return $nombre_pac;
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_control_anexo_optometria_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1) 
      { 
          $nm_saida_global = $_SESSION['scriptcase']['nm_sc_retorno']; 
      } 
    if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
    $_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_consulta = $this->consulta;
    $original_firma = $this->firma;
    $original_info_paciente = $this->info_paciente;
    $original_infor_consulta = $this->infor_consulta;
}
if (!isset($this->sc_temp_entorno)) {$this->sc_temp_entorno = (isset($_SESSION['entorno'])) ? $_SESSION['entorno'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  $in_consulta =$this->sc_temp_var_consulta;
$in_control = $this->sc_temp_var_control;

$this->sc_temp_entorno = 2; 

 
      $nm_select = "SELECT cita FROM gs_consulta WHERE consulta = '$in_consulta' and control = '$in_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita = array();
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
                      $this->ds_cita[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita = false;
          $this->ds_cita_erro = $this->Db->ErrorMsg();
      } 
;
$cita = $this->ds_cita[0][0];
 
      $nm_select = "SELECT id_paciente, id_medico FROM gs_agenda WHERE id = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paciente = array();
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
                      $this->ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paciente = false;
          $this->ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;
$paciente = $this->ds_paciente[0][0];
$medico = $this->ds_paciente[0][1];

$estilo = $this->ESTILO_CSS();
$informacion_paciente = $this->INFORMACION_PACIENTE($paciente);
$datos_consulta = $this->DATOS_CONSULTA($medico,$in_consulta, $in_control);
$optometria = $this->OPTOMETRIA($in_consulta, $in_control);
$firmas = $this->FIRMAS($in_consulta, $in_control,$medico,$paciente);

$this->info_paciente  = $estilo.$informacion_paciente;
$this->infor_consulta  = $estilo.$datos_consulta;
$this->consulta  = $estilo.$optometria;
$this->firma  = $firmas;
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_entorno)) { $_SESSION['entorno'] = $this->sc_temp_entorno;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_consulta != $this->consulta || (isset($bFlagRead_consulta) && $bFlagRead_consulta)))
    {
        $this->ajax_return_values_consulta(true);
    }
    if (($original_firma != $this->firma || (isset($bFlagRead_firma) && $bFlagRead_firma)))
    {
        $this->ajax_return_values_firma(true);
    }
    if (($original_info_paciente != $this->info_paciente || (isset($bFlagRead_info_paciente) && $bFlagRead_info_paciente)))
    {
        $this->ajax_return_values_info_paciente(true);
    }
    if (($original_infor_consulta != $this->infor_consulta || (isset($bFlagRead_infor_consulta) && $bFlagRead_infor_consulta)))
    {
        $this->ajax_return_values_infor_consulta(true);
    }
}
$_SESSION['scriptcase']['gs_control_anexo_optometria_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("gs_control_anexo_optometria_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array(""))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['table_refresh'])
        {
            return NM_encode_input(NM_encode_input($string));
        }
        else
        {
            return NM_encode_input($string);
        }
    } // form_encode_input


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['csrf_token'];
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
       $nmgp_saida_form = "gs_control_anexo_optometria_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_control_anexo_optometria_mob_fim.php";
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
       gs_control_anexo_optometria_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_anexo_optometria_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           gs_control_anexo_optometria_mob_pack_ajax_response();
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
       gs_control_anexo_optometria_mob_pack_ajax_response();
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

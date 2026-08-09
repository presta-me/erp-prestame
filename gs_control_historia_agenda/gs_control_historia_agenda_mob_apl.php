<?php
//
class gs_control_historia_agenda_mob_apl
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
   var $tipo_filtro;
   var $fecha_ini;
   var $fecha_fin;
   var $especialista;
   var $especialista_1;
   var $ingreso;
   var $ingreso_1;
   var $show_historia;
   var $lbl_ok;
   var $mail_paciente;
   var $boton_mail;
   var $boton_descargar;
   var $boton_fechas;
   var $fill1;
   var $fill2;
   var $fill3;
   var $fill4;
   var $fill5;
   var $fill6;
   var $fill7;
   var $boton_abrir;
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
          if (isset($this->NM_ajax_info['param']['boton_abrir']))
          {
              $this->boton_abrir = $this->NM_ajax_info['param']['boton_abrir'];
          }
          if (isset($this->NM_ajax_info['param']['boton_descargar']))
          {
              $this->boton_descargar = $this->NM_ajax_info['param']['boton_descargar'];
          }
          if (isset($this->NM_ajax_info['param']['boton_fechas']))
          {
              $this->boton_fechas = $this->NM_ajax_info['param']['boton_fechas'];
          }
          if (isset($this->NM_ajax_info['param']['boton_mail']))
          {
              $this->boton_mail = $this->NM_ajax_info['param']['boton_mail'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['especialista']))
          {
              $this->especialista = $this->NM_ajax_info['param']['especialista'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_fin']))
          {
              $this->fecha_fin = $this->NM_ajax_info['param']['fecha_fin'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_ini']))
          {
              $this->fecha_ini = $this->NM_ajax_info['param']['fecha_ini'];
          }
          if (isset($this->NM_ajax_info['param']['fill1']))
          {
              $this->fill1 = $this->NM_ajax_info['param']['fill1'];
          }
          if (isset($this->NM_ajax_info['param']['fill2']))
          {
              $this->fill2 = $this->NM_ajax_info['param']['fill2'];
          }
          if (isset($this->NM_ajax_info['param']['mail_paciente']))
          {
              $this->mail_paciente = $this->NM_ajax_info['param']['mail_paciente'];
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
          if (isset($this->NM_ajax_info['param']['show_historia']))
          {
              $this->show_historia = $this->NM_ajax_info['param']['show_historia'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_filtro']))
          {
              $this->tipo_filtro = $this->NM_ajax_info['param']['tipo_filtro'];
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
      if (isset($this->var_especialista) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_especialista'] = $this->var_especialista;
      }
      if (isset($this->var_paciente) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($this->var_consulta) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($this->var_control) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_POST["var_especialista"]) && isset($this->var_especialista)) 
      {
          $_SESSION['var_especialista'] = $this->var_especialista;
      }
      if (isset($_POST["var_paciente"]) && isset($this->var_paciente)) 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($_POST["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_POST["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_GET["var_especialista"]) && isset($this->var_especialista)) 
      {
          $_SESSION['var_especialista'] = $this->var_especialista;
      }
      if (isset($_GET["var_paciente"]) && isset($this->var_paciente)) 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($_GET["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_GET["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_control_historia_agenda_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->var_especialista)) 
          {
              $_SESSION['var_especialista'] = $this->var_especialista;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->var_especialista)) 
          {
              $_SESSION['var_especialista'] = $this->var_especialista;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_control_historia_agenda_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_control_historia_agenda_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_historia_agenda_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_historia_agenda_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_historia_agenda_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_historia_agenda_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_control_historia_agenda_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_historia_agenda_mob']['label'] = "Historia Clínica";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_control_historia_agenda_mob")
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


      $this->arr_buttons['envia_mail']['hint']             = "";
      $this->arr_buttons['envia_mail']['type']             = "";
      $this->arr_buttons['envia_mail']['value']            = "";
      $this->arr_buttons['envia_mail']['display']          = "only_text";
      $this->arr_buttons['envia_mail']['display_position'] = "text_right";
      $this->arr_buttons['envia_mail']['style']            = "";
      $this->arr_buttons['envia_mail']['image']            = "";

      $this->arr_buttons['descargar']['hint']             = "";
      $this->arr_buttons['descargar']['type']             = "button";
      $this->arr_buttons['descargar']['value']            = "Descargar PDF";
      $this->arr_buttons['descargar']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['descargar']['display_position'] = "text_right";
      $this->arr_buttons['descargar']['style']            = "default";
      $this->arr_buttons['descargar']['image']            = "";
      $this->arr_buttons['descargar']['has_fa']            = "true";
      $this->arr_buttons['descargar']['fontawesomeicon']            = "fas fa-download";

      $this->arr_buttons['fechas']['hint']             = "";
      $this->arr_buttons['fechas']['type']             = "button";
      $this->arr_buttons['fechas']['value']            = "Filtrar por Fechas";
      $this->arr_buttons['fechas']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['fechas']['display_position'] = "text_right";
      $this->arr_buttons['fechas']['style']            = "default";
      $this->arr_buttons['fechas']['image']            = "";
      $this->arr_buttons['fechas']['has_fa']            = "true";
      $this->arr_buttons['fechas']['fontawesomeicon']            = "fas fa-calendar-alt";

      $this->arr_buttons['abrir']['hint']             = "";
      $this->arr_buttons['abrir']['type']             = "button";
      $this->arr_buttons['abrir']['value']            = "abrir";
      $this->arr_buttons['abrir']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['abrir']['display_position'] = "text_right";
      $this->arr_buttons['abrir']['style']            = "default";
      $this->arr_buttons['abrir']['image']            = "";
      $this->arr_buttons['abrir']['has_fa']            = "true";
      $this->arr_buttons['abrir']['fontawesomeicon']            = "";


      $_SESSION['scriptcase']['error_icon']['gs_control_historia_agenda_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_control_historia_agenda_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['ok'] = "on";
      $this->nmgp_botoes['facebook'] = "off";
      $this->nmgp_botoes['google'] = "off";
      $this->nmgp_botoes['twitter'] = "off";
      $this->nmgp_botoes['paypal'] = "off";
      $this->nmgp_botoes['envia_mail'] = "on";
      $this->nmgp_botoes['descargar'] = "on";
      $this->nmgp_botoes['fechas'] = "on";
      $this->nmgp_botoes['abrir'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_historia_agenda_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_historia_agenda_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_historia_agenda_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form'];
          if (!isset($this->ingreso)){$this->ingreso = $this->nmgp_dados_form['ingreso'];} 
          if (!isset($this->lbl_ok)){$this->lbl_ok = $this->nmgp_dados_form['lbl_ok'];} 
          if (!isset($this->fill3)){$this->fill3 = $this->nmgp_dados_form['fill3'];} 
          if (!isset($this->fill4)){$this->fill4 = $this->nmgp_dados_form['fill4'];} 
          if (!isset($this->fill5)){$this->fill5 = $this->nmgp_dados_form['fill5'];} 
          if (!isset($this->fill6)){$this->fill6 = $this->nmgp_dados_form['fill6'];} 
          if (!isset($this->fill7)){$this->fill7 = $this->nmgp_dados_form['fill7'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_control_historia_agenda_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'gs_control_historia_agenda/gs_control_historia_agenda_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'gs_control_historia_agenda_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'gs_control_historia_agenda_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_control_historia_agenda_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_control_historia_agenda/gs_control_historia_agenda_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_control_historia_agenda_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_control_historia_agenda_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_historia_agenda_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['envia_mail'] = "off";
          $this->nmgp_botoes['descargar'] = "off";
          $this->nmgp_botoes['fechas'] = "off";
          $this->nmgp_botoes['abrir'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['envia_mail'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes']['envia_mail'];
          $this->nmgp_botoes['descargar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes']['descargar'];
          $this->nmgp_botoes['fechas'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes']['fechas'];
          $this->nmgp_botoes['abrir'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes']['abrir'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form'];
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
      $_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_boton_fechas = $this->boton_fechas;
    $original_fecha_fin = $this->fecha_fin;
    $original_fecha_ini = $this->fecha_ini;
}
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
overflow: hidden;
}

.tooltip-container {
			position: relative;
			display: inline-block;
		}

		.tooltip-container .tooltip-text {
			visibility: hidden;
			background-color: #d0ebff;
			color: #000;
			font-family: Verdana, sans-serif;
			font-size: 10px;
			font-weight: normal;
			text-align: center;
			padding: 6px;
			border-radius: 6px;
			position: absolute;
			bottom: -45px; 
			left: 50%;
			transform: translateX(-50%);
			white-space: nowrap;
			z-index: 10;
			opacity: 0;
			transition: opacity 0.3s ease-in-out;
		}

		
		.tooltip-container .tooltip-text::after {
			content: "";
			position: absolute;
			top: -6px;
			left: 50%;
			transform: translateX(-50%);
			border-width: 6px;
			border-style: solid;
			border-color: transparent transparent #d0ebff transparent;
			z-index: 11;
		}

		.tooltip-container:hover .tooltip-text {
			visibility: visible;
			opacity: 1;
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

	
$this->nmgp_cmp_hidden["fecha_ini"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_ini'] = 'off';
$this->nmgp_cmp_hidden["fecha_fin"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_fin'] = 'off';
$this->nmgp_cmp_hidden["boton_fechas"] = "off"; $this->NM_ajax_info['fieldDisplay']['boton_fechas'] = 'off';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_boton_fechas != $this->boton_fechas || (isset($bFlagRead_boton_fechas) && $bFlagRead_boton_fechas)))
    {
        $this->ajax_return_values_boton_fechas(true);
    }
    if (($original_fecha_fin != $this->fecha_fin || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin)))
    {
        $this->ajax_return_values_fecha_fin(true);
    }
    if (($original_fecha_ini != $this->fecha_ini || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini)))
    {
        $this->ajax_return_values_fecha_ini(true);
    }
}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off'; 
      }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "descargar")
          { 
              $this->sc_btn_descargar();
          } 
          if ($nm_call_php == "fechas")
          { 
              $this->sc_btn_fechas();
          } 
          if ($nm_call_php == "abrir")
          { 
              $this->sc_btn_abrir();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_ini
      $this->field_config['fecha_ini']                 = array();
      $this->field_config['fecha_ini']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_ini']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_ini']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_ini');
      //-- fecha_fin
      $this->field_config['fecha_fin']                 = array();
      $this->field_config['fecha_fin']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_fin']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_fin']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_fin');
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Gera_log_access'] = false;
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
         $this->fill1 = "";
         $this->boton_mail = "";
         $this->boton_descargar = "";
         $this->boton_abrir = "";
         $this->boton_fechas = "";
         $this->fill2 = "";
         $this->show_historia = "";
         $this->lbl_ok = "";
         $this->fill3 = "";
         $this->fill4 = "";
         $this->fill5 = "";
         $this->fill6 = "";
         $this->fill7 = "";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_especialista' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'especialista');
          }
          if ('validate_tipo_filtro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_filtro');
          }
          if ('validate_mail_paciente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mail_paciente');
          }
          if ('validate_fecha_ini' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_ini');
          }
          if ('validate_fecha_fin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_fin');
          }
          gs_control_historia_agenda_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_tipo_filtro_onclick' == $this->NM_ajax_opcao)
          {
              $this->tipo_filtro_onClick();
          }
          if ('event_scajaxbutton_descargar_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_descargar_onClick();
          }
          if ('event_scajaxbutton_fechas_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_fechas_onClick();
          }
          if ('event_scajaxbutton_abrir_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_abrir_onClick();
          }
          gs_control_historia_agenda_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->especialista))
          {
              $x = 0; 
              $this->especialista_1 = $this->especialista;
              $this->especialista = ""; 
              if ($this->especialista_1 != "") 
              { 
                  foreach ($this->especialista_1 as $dados_especialista_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->especialista .= ",";
                      } 
                      $this->especialista .= $dados_especialista_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->ingreso))
          {
              $x = 0; 
              $this->ingreso_1 = $this->ingreso;
              $this->ingreso = ""; 
              if ($this->ingreso_1 != "") 
              { 
                  foreach ($this->ingreso_1 as $dados_ingreso_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->ingreso .= ";";
                      } 
                      $this->ingreso .= $dados_ingreso_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              gs_control_historia_agenda_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_historia_agenda_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_historia_agenda_mob_pack_ajax_response();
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
          $this->tipo_filtro = "" ;  
          $this->fecha_ini = "" ;  
          $this->fecha_fin = "" ;  
          $this->especialista = "" . $_SESSION['var_especialista'] . "" ;  
          $this->ingreso = "" ;  
          $this->show_historia = "" ;  
          $this->lbl_ok = "" ;  
          $this->mail_paciente = "" ;  
          $this->boton_mail = "" ;  
          $this->boton_descargar = "" ;  
          $this->boton_fechas = "" ;  
          $this->fill1 = "" ;  
          $this->fill2 = "" ;  
          $this->fill3 = "" ;  
          $this->fill4 = "" ;  
          $this->fill5 = "" ;  
          $this->fill6 = "" ;  
          $this->fill7 = "" ;  
          $this->boton_abrir = "" ;  
          $this->fill1 = "";
          $this->boton_mail = "";
          $this->boton_descargar = "";
          $this->boton_abrir = "";
          $this->boton_fechas = "";
          $this->fill2 = "";
          $this->show_historia = "";
          $this->lbl_ok = "";
          $this->fill3 = "";
          $this->fill4 = "";
          $this->fill5 = "";
          $this->fill6 = "";
          $this->fill7 = "";
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form'] as $NM_campo => $NM_valor)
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos']))
              { 
                  $especialista = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][0]; 
                  $tipo_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][1]; 
                  $mail_paciente = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][2]; 
                  $fecha_ini = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][3]; 
                  $fecha_fin = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][4]; 
                  $fill1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][5]; 
                  $boton_mail = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][6]; 
                  $boton_descargar = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][7]; 
                  $boton_abrir = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][8]; 
                  $boton_fechas = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][9]; 
                  $fill2 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][10]; 
                  $show_historia = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][11]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][0] = $this->especialista; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][1] = $this->tipo_filtro; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][2] = $this->mail_paciente; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][3] = $this->fecha_ini; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][4] = $this->fecha_fin; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][5] = $this->fill1; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][6] = $this->boton_mail; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][7] = $this->boton_descargar; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][8] = $this->boton_abrir; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][9] = $this->boton_fechas; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][10] = $this->fill2; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['campos'][11] = $this->show_historia; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("gs_control_historia_agenda_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("gs_control_historia_agenda_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              gs_control_historia_agenda_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_control_historia_agenda_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Historia Clínica") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_control_historia_agenda_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_control_historia_agenda_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_control_historia_agenda_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_historia_agenda_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_control_historia_agenda_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_historia_agenda_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_control_historia_agenda_mob_pack_ajax_response();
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
           case 'especialista':
               return "Especialista";
               break;
           case 'tipo_filtro':
               return "Tipo de Historia";
               break;
           case 'mail_paciente':
               return "E-mail";
               break;
           case 'fecha_ini':
               return "Fecha Inicio";
               break;
           case 'fecha_fin':
               return "Fecha Final";
               break;
           case 'fill1':
               return "";
               break;
           case 'boton_mail':
               return "";
               break;
           case 'boton_descargar':
               return "";
               break;
           case 'boton_abrir':
               return "";
               break;
           case 'boton_fechas':
               return "";
               break;
           case 'fill2':
               return "";
               break;
           case 'show_historia':
               return "";
               break;
           case 'ingreso':
               return "Ingresos";
               break;
           case 'lbl_ok':
               return "";
               break;
           case 'fill3':
               return "";
               break;
           case 'fill4':
               return "";
               break;
           case 'fill5':
               return "";
               break;
           case 'fill6':
               return "";
               break;
           case 'fill7':
               return "";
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_control_historia_agenda_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_control_historia_agenda_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_control_historia_agenda_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_control_historia_agenda_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'especialista' == $filtro)
        $this->ValidateField_especialista($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_filtro' == $filtro)
        $this->ValidateField_tipo_filtro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mail_paciente' == $filtro)
        $this->ValidateField_mail_paciente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_ini' == $filtro)
        $this->ValidateField_fecha_ini($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_fin' == $filtro)
        $this->ValidateField_fecha_fin($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

      if (empty($Campos_Crit) && empty($Campos_Falta) && empty($this->Campos_Mens_erro))
      {
          if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
          {
              $_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_especialista = $this->especialista;
    $original_fecha_fin = $this->fecha_fin;
    $original_fecha_ini = $this->fecha_ini;
    $original_tipo_filtro = $this->tipo_filtro;
}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";

echo "<script>javascript:void window.open('$enlace','1597789186870','width=700,height=500,toolbar=0,menubar=0,location=0,status=1,scrollbars=1,resizable=1,left=0,top=0');</script>";
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_especialista != $this->especialista || (isset($bFlagRead_especialista) && $bFlagRead_especialista)))
    {
        $this->ajax_return_values_especialista(true);
    }
    if (($original_fecha_fin != $this->fecha_fin || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin)))
    {
        $this->ajax_return_values_fecha_fin(true);
    }
    if (($original_fecha_ini != $this->fecha_ini || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini)))
    {
        $this->ajax_return_values_fecha_ini(true);
    }
    if (($original_tipo_filtro != $this->tipo_filtro || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro)))
    {
        $this->ajax_return_values_tipo_filtro(true);
    }
}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off'; 
          }
      }
   }

    function ValidateField_especialista(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (is_array($this->especialista))
      {
          $x = 0; 
          $this->especialista_1 = array(); 
          foreach ($this->especialista as $ind => $dados_especialista_1 ) 
          {
              if ($dados_especialista_1 != "") 
              {
                  $this->especialista_1[] = $dados_especialista_1;
              } 
          } 
          $this->especialista = ""; 
          if ($this->especialista_1 != "") 
          { 
              foreach ($this->especialista_1 as $dados_especialista_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->especialista .= ",";
                       } 
                       $this->especialista .= $dados_especialista_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']) && !in_array($dados_especialista_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['especialista']))
                           {
                               $Campos_Erros['especialista'] = array();
                           }
                           $Campos_Erros['especialista'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['especialista']) || !is_array($this->NM_ajax_info['errList']['especialista']))
                           {
                               $this->NM_ajax_info['errList']['especialista'] = array();
                           }
                           $this->NM_ajax_info['errList']['especialista'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'especialista';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_especialista

    function ValidateField_tipo_filtro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_filtro == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->tipo_filtro != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_tipo_filtro']) && !in_array($this->tipo_filtro, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_tipo_filtro']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_filtro']))
              {
                  $Campos_Erros['tipo_filtro'] = array();
              }
              $Campos_Erros['tipo_filtro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_filtro']) || !is_array($this->NM_ajax_info['errList']['tipo_filtro']))
              {
                  $this->NM_ajax_info['errList']['tipo_filtro'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_filtro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_filtro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_filtro

    function ValidateField_mail_paciente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->mail_paciente) != "")  
          { 
              if ($teste_validade->Email($this->mail_paciente) == false)  
              { 
                  $hasError = true;
                      $Campos_Crit .= "E-mail; " ; 
                  if (!isset($Campos_Erros['mail_paciente']))
                  {
                      $Campos_Erros['mail_paciente'] = array();
                  }
                  $Campos_Erros['mail_paciente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                      if (!isset($this->NM_ajax_info['errList']['mail_paciente']) || !is_array($this->NM_ajax_info['errList']['mail_paciente']))
                      {
                          $this->NM_ajax_info['errList']['mail_paciente'] = array();
                      }
                      $this->NM_ajax_info['errList']['mail_paciente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'mail_paciente';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_mail_paciente

    function ValidateField_fecha_ini(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_ini, $this->field_config['fecha_ini']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_ini']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_ini']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_ini']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_ini']['date_sep']) ; 
          if (trim($this->fecha_ini) != "")  
          { 
              if ($teste_validade->Data($this->fecha_ini, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Inicio; " ; 
                  if (!isset($Campos_Erros['fecha_ini']))
                  {
                      $Campos_Erros['fecha_ini'] = array();
                  }
                  $Campos_Erros['fecha_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_ini']) || !is_array($this->NM_ajax_info['errList']['fecha_ini']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_ini']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_ini';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_ini

    function ValidateField_fecha_fin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_fin, $this->field_config['fecha_fin']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_fin']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_fin']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_fin']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_fin']['date_sep']) ; 
          if (trim($this->fecha_fin) != "")  
          { 
              if ($teste_validade->Data($this->fecha_fin, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Final; " ; 
                  if (!isset($Campos_Erros['fecha_fin']))
                  {
                      $Campos_Erros['fecha_fin'] = array();
                  }
                  $Campos_Erros['fecha_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_fin']) || !is_array($this->NM_ajax_info['errList']['fecha_fin']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_fin']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_fin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_fin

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
    $this->nmgp_dados_form['especialista'] = $this->especialista;
    $this->nmgp_dados_form['tipo_filtro'] = $this->tipo_filtro;
    $this->nmgp_dados_form['mail_paciente'] = $this->mail_paciente;
    $this->nmgp_dados_form['fecha_ini'] = (strlen(trim($this->fecha_ini)) > 19) ? str_replace(".", ":", $this->fecha_ini) : trim($this->fecha_ini);
    $this->nmgp_dados_form['fecha_fin'] = (strlen(trim($this->fecha_fin)) > 19) ? str_replace(".", ":", $this->fecha_fin) : trim($this->fecha_fin);
    $this->nmgp_dados_form['fill1'] = $this->fill1;
    $this->nmgp_dados_form['boton_mail'] = $this->boton_mail;
    $this->nmgp_dados_form['boton_descargar'] = $this->boton_descargar;
    $this->nmgp_dados_form['boton_abrir'] = $this->boton_abrir;
    $this->nmgp_dados_form['boton_fechas'] = $this->boton_fechas;
    $this->nmgp_dados_form['fill2'] = $this->fill2;
    $this->nmgp_dados_form['show_historia'] = $this->show_historia;
    $this->nmgp_dados_form['ingreso'] = $this->ingreso;
    $this->nmgp_dados_form['lbl_ok'] = $this->lbl_ok;
    $this->nmgp_dados_form['fill3'] = $this->fill3;
    $this->nmgp_dados_form['fill4'] = $this->fill4;
    $this->nmgp_dados_form['fill5'] = $this->fill5;
    $this->nmgp_dados_form['fill6'] = $this->fill6;
    $this->nmgp_dados_form['fill7'] = $this->fill7;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_ini'] = $this->fecha_ini;
      nm_limpa_data($this->fecha_ini, $this->field_config['fecha_ini']['date_sep']) ; 
      $this->Before_unformat['fecha_fin'] = $this->fecha_fin;
      nm_limpa_data($this->fecha_fin, $this->field_config['fecha_fin']['date_sep']) ; 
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
      if ((!empty($this->fecha_ini) && 'null' != $this->fecha_ini) || (!empty($format_fields) && isset($format_fields['fecha_ini'])))
      {
          nm_volta_data($this->fecha_ini, $this->field_config['fecha_ini']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_ini, $this->field_config['fecha_ini']['date_format'], $this->field_config['fecha_ini']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_ini || '' == $this->fecha_ini)
      {
          $this->fecha_ini = '';
      }
      if ((!empty($this->fecha_fin) && 'null' != $this->fecha_fin) || (!empty($format_fields) && isset($format_fields['fecha_fin'])))
      {
          nm_volta_data($this->fecha_fin, $this->field_config['fecha_fin']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_fin, $this->field_config['fecha_fin']['date_format'], $this->field_config['fecha_fin']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_fin || '' == $this->fecha_fin)
      {
          $this->fecha_fin = '';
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
      if ($this->fecha_ini != "")  
      {
     nm_conv_form_data($this->fecha_ini, $this->field_config['fecha_ini']['date_format'], "AAAA-MM-DD", array($this->field_config['fecha_ini']['date_sep'])) ;  
      }
      if ($this->fecha_fin != "")  
      {
     nm_conv_form_data($this->fecha_fin, $this->field_config['fecha_fin']['date_format'], "AAAA-MM-DD", array($this->field_config['fecha_fin']['date_sep'])) ;  
      }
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

   function ajax_return_values()
   {
          $this->ajax_return_values_especialista();
          $this->ajax_return_values_tipo_filtro();
          $this->ajax_return_values_mail_paciente();
          $this->ajax_return_values_fecha_ini();
          $this->ajax_return_values_fecha_fin();
          $this->ajax_return_values_fill1();
          $this->ajax_return_values_boton_mail();
          $this->ajax_return_values_boton_descargar();
          $this->ajax_return_values_boton_abrir();
          $this->ajax_return_values_boton_fechas();
          $this->ajax_return_values_fill2();
          $this->ajax_return_values_show_historia();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- especialista
   function ajax_return_values_especialista($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("especialista", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->especialista);
              $aLookup = array();
              $this->_tmp_lookup_especialista = $this->especialista;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $nm_comando = "SELECT login, IF(int_ext = 0,(SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido) FROM empleados WHERE id_t = name),(SELECT razonsocial FROM terceros WHERE id = nom_ext))  FROM sec_users WHERE especialidad_medica != 0";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(gs_control_historia_agenda_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_control_historia_agenda_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'][] = $rs->fields[0];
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
          $sSelComp = "name=\"especialista\"";
          if (isset($this->NM_ajax_info['select_html']['especialista']) && !empty($this->NM_ajax_info['select_html']['especialista']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['especialista']);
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

                  if ($this->especialista == $sValue)
                  {
                      $this->_tmp_lookup_especialista = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['especialista'] = array(
                       'row'    => '',
               'type'    => 'selectdd',
               'valList' => explode(',', $sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['especialista']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['especialista']['valList'][$i] = gs_control_historia_agenda_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['especialista']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['especialista']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['especialista']['labList'] = $aLabel;
          }
   }

          //----- tipo_filtro
   function ajax_return_values_tipo_filtro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_filtro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_filtro);
              $aLookup = array();
              $this->_tmp_lookup_tipo_filtro = $this->tipo_filtro;

$aLookup[] = array(gs_control_historia_agenda_mob_pack_protect_string('4') => str_replace('<', '&lt;',gs_control_historia_agenda_mob_pack_protect_string("Esta Consulta")));
$aLookup[] = array(gs_control_historia_agenda_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_control_historia_agenda_mob_pack_protect_string("Completa")));
$aLookup[] = array(gs_control_historia_agenda_mob_pack_protect_string('3') => str_replace('<', '&lt;',gs_control_historia_agenda_mob_pack_protect_string("Por Fecha")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_tipo_filtro'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_tipo_filtro'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_tipo_filtro'][] = '3';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tipo_filtro']) && !empty($this->NM_ajax_info['select_html']['tipo_filtro']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_filtro']);
          }
          $this->NM_ajax_info['fldList']['tipo_filtro'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 3,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_filtro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_filtro']['valList'][$i] = gs_control_historia_agenda_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_filtro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_filtro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_filtro']['labList'] = $aLabel;
          }
   }

          //----- mail_paciente
   function ajax_return_values_mail_paciente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mail_paciente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->mail_paciente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['mail_paciente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_ini
   function ajax_return_values_fecha_ini($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_ini", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_ini);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_ini'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_fin
   function ajax_return_values_fecha_fin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_fin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_fin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_fin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fill1
   function ajax_return_values_fill1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fill1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fill1);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fill1'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- boton_mail
   function ajax_return_values_boton_mail($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("boton_mail", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->boton_mail);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['boton_mail'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- boton_descargar
   function ajax_return_values_boton_descargar($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("boton_descargar", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->boton_descargar);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['boton_descargar'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- boton_abrir
   function ajax_return_values_boton_abrir($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("boton_abrir", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->boton_abrir);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['boton_abrir'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- boton_fechas
   function ajax_return_values_boton_fechas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("boton_fechas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->boton_fechas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['boton_fechas'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fill2
   function ajax_return_values_fill2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fill2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fill2);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fill2'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- show_historia
   function ajax_return_values_show_historia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("show_historia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->show_historia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['show_historia'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['upload_dir'][$fieldName][] = $newName;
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
function tipo_filtro_onClick()
{
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  
$original_tipo_filtro = $this->tipo_filtro;
$original_fecha_ini = $this->fecha_ini;
$original_fecha_fin = $this->fecha_fin;
$original_boton_fechas = $this->boton_fechas;
$original_especialista = $this->especialista;
$original_show_historia = $this->show_historia;

if($this->tipo_filtro  == 3)
{
	$this->nmgp_cmp_hidden["fecha_ini"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_ini'] = 'on';
	$this->nmgp_cmp_hidden["fecha_fin"] = "on"; $this->NM_ajax_info['fieldDisplay']['fecha_fin'] = 'on';
	$this->nmgp_cmp_hidden["boton_fechas"] = "on"; $this->NM_ajax_info['fieldDisplay']['boton_fechas'] = 'on';
}
else
{
	$this->nmgp_cmp_hidden["fecha_ini"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_ini'] = 'off';
	$this->nmgp_cmp_hidden["fecha_fin"] = "off"; $this->NM_ajax_info['fieldDisplay']['fecha_fin'] = 'off';
	$this->nmgp_cmp_hidden["boton_fechas"] = "off"; $this->NM_ajax_info['fieldDisplay']['boton_fechas'] = 'off';
	$ruta_pdf = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_destino*scin" . 3 . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";
	$this->show_historia = '<iframe id="historia" style="border:0" src="'.$ruta_pdf.'" width="100%" height="800px"scrolling="yes"></iframe>';
}




if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
$modificado_tipo_filtro = $this->tipo_filtro;
$modificado_fecha_ini = $this->fecha_ini;
$modificado_fecha_fin = $this->fecha_fin;
$modificado_boton_fechas = $this->boton_fechas;
$modificado_especialista = $this->especialista;
$modificado_show_historia = $this->show_historia;
$this->nm_formatar_campos('tipo_filtro', 'fecha_ini', 'fecha_fin', 'boton_fechas', 'especialista', 'show_historia');
if ($original_tipo_filtro !== $modificado_tipo_filtro || isset($this->nmgp_cmp_readonly['tipo_filtro']) || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro))
{
    $this->ajax_return_values_tipo_filtro(true);
}
if ($original_fecha_ini !== $modificado_fecha_ini || isset($this->nmgp_cmp_readonly['fecha_ini']) || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini))
{
    $this->ajax_return_values_fecha_ini(true);
}
if ($original_fecha_fin !== $modificado_fecha_fin || isset($this->nmgp_cmp_readonly['fecha_fin']) || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin))
{
    $this->ajax_return_values_fecha_fin(true);
}
if ($original_boton_fechas !== $modificado_boton_fechas || isset($this->nmgp_cmp_readonly['boton_fechas']) || (isset($bFlagRead_boton_fechas) && $bFlagRead_boton_fechas))
{
    $this->ajax_return_values_boton_fechas(true);
}
if ($original_especialista !== $modificado_especialista || isset($this->nmgp_cmp_readonly['especialista']) || (isset($bFlagRead_especialista) && $bFlagRead_especialista))
{
    $this->ajax_return_values_especialista(true);
}
if ($original_show_historia !== $modificado_show_historia || isset($this->nmgp_cmp_readonly['show_historia']) || (isset($bFlagRead_show_historia) && $bFlagRead_show_historia))
{
    $this->ajax_return_values_show_historia(true);
}
$this->NM_ajax_info['event_field'] = 'tipo';
gs_control_historia_agenda_mob_pack_ajax_response();
exit;
}
function scajaxbutton_descargar_onClick()
{
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  
$original_especialista = $this->especialista;
$original_tipo_filtro = $this->tipo_filtro;
$original_fecha_ini = $this->fecha_ini;
$original_fecha_fin = $this->fecha_fin;
$original_mail_paciente = $this->mail_paciente;
$original_show_historia = $this->show_historia;

$ruta_pdf = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_destino*scin" . 2 . "*scout" . "var_mail*scin" . $this->mail_paciente  . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";

$this->show_historia = '<iframe id="historia" style="border:0" src="'.$ruta_pdf.'" width="100%" height="800px"scrolling="yes"></iframe>';


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
$modificado_especialista = $this->especialista;
$modificado_tipo_filtro = $this->tipo_filtro;
$modificado_fecha_ini = $this->fecha_ini;
$modificado_fecha_fin = $this->fecha_fin;
$modificado_mail_paciente = $this->mail_paciente;
$modificado_show_historia = $this->show_historia;
$this->nm_formatar_campos('especialista', 'tipo_filtro', 'fecha_ini', 'fecha_fin', 'mail_paciente', 'show_historia');
if ($original_especialista !== $modificado_especialista || isset($this->nmgp_cmp_readonly['especialista']) || (isset($bFlagRead_especialista) && $bFlagRead_especialista))
{
    $this->ajax_return_values_especialista(true);
}
if ($original_tipo_filtro !== $modificado_tipo_filtro || isset($this->nmgp_cmp_readonly['tipo_filtro']) || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro))
{
    $this->ajax_return_values_tipo_filtro(true);
}
if ($original_fecha_ini !== $modificado_fecha_ini || isset($this->nmgp_cmp_readonly['fecha_ini']) || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini))
{
    $this->ajax_return_values_fecha_ini(true);
}
if ($original_fecha_fin !== $modificado_fecha_fin || isset($this->nmgp_cmp_readonly['fecha_fin']) || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin))
{
    $this->ajax_return_values_fecha_fin(true);
}
if ($original_mail_paciente !== $modificado_mail_paciente || isset($this->nmgp_cmp_readonly['mail_paciente']) || (isset($bFlagRead_mail_paciente) && $bFlagRead_mail_paciente))
{
    $this->ajax_return_values_mail_paciente(true);
}
if ($original_show_historia !== $modificado_show_historia || isset($this->nmgp_cmp_readonly['show_historia']) || (isset($bFlagRead_show_historia) && $bFlagRead_show_historia))
{
    $this->ajax_return_values_show_historia(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_historia_agenda_mob_pack_ajax_response();
exit;
}
function scajaxbutton_fechas_onClick()
{
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  
$original_especialista = $this->especialista;
$original_tipo_filtro = $this->tipo_filtro;
$original_fecha_ini = $this->fecha_ini;
$original_fecha_fin = $this->fecha_fin;
$original_show_historia = $this->show_historia;

$ruta_pdf = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_destino*scin" . 3 . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";
$this->show_historia = '<iframe id="historia" style="border:0" src="'.$ruta_pdf.'" width="100%" height="800px"scrolling="yes"></iframe>';


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
$modificado_especialista = $this->especialista;
$modificado_tipo_filtro = $this->tipo_filtro;
$modificado_fecha_ini = $this->fecha_ini;
$modificado_fecha_fin = $this->fecha_fin;
$modificado_show_historia = $this->show_historia;
$this->nm_formatar_campos('especialista', 'tipo_filtro', 'fecha_ini', 'fecha_fin', 'show_historia');
if ($original_especialista !== $modificado_especialista || isset($this->nmgp_cmp_readonly['especialista']) || (isset($bFlagRead_especialista) && $bFlagRead_especialista))
{
    $this->ajax_return_values_especialista(true);
}
if ($original_tipo_filtro !== $modificado_tipo_filtro || isset($this->nmgp_cmp_readonly['tipo_filtro']) || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro))
{
    $this->ajax_return_values_tipo_filtro(true);
}
if ($original_fecha_ini !== $modificado_fecha_ini || isset($this->nmgp_cmp_readonly['fecha_ini']) || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini))
{
    $this->ajax_return_values_fecha_ini(true);
}
if ($original_fecha_fin !== $modificado_fecha_fin || isset($this->nmgp_cmp_readonly['fecha_fin']) || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin))
{
    $this->ajax_return_values_fecha_fin(true);
}
if ($original_show_historia !== $modificado_show_historia || isset($this->nmgp_cmp_readonly['show_historia']) || (isset($bFlagRead_show_historia) && $bFlagRead_show_historia))
{
    $this->ajax_return_values_show_historia(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_historia_agenda_mob_pack_ajax_response();
exit;
}
function scajaxbutton_abrir_onClick()
{
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  
$original_especialista = $this->especialista;
$original_tipo_filtro = $this->tipo_filtro;
$original_fecha_ini = $this->fecha_ini;
$original_fecha_fin = $this->fecha_fin;

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_destino*scin" . 3 . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";


$this->sc_ajax_javascript('ABRIR_VENTANA',array($enlace));



if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off';
$modificado_especialista = $this->especialista;
$modificado_tipo_filtro = $this->tipo_filtro;
$modificado_fecha_ini = $this->fecha_ini;
$modificado_fecha_fin = $this->fecha_fin;
$this->nm_formatar_campos('especialista', 'tipo_filtro', 'fecha_ini', 'fecha_fin');
if ($original_especialista !== $modificado_especialista || isset($this->nmgp_cmp_readonly['especialista']) || (isset($bFlagRead_especialista) && $bFlagRead_especialista))
{
    $this->ajax_return_values_especialista(true);
}
if ($original_tipo_filtro !== $modificado_tipo_filtro || isset($this->nmgp_cmp_readonly['tipo_filtro']) || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro))
{
    $this->ajax_return_values_tipo_filtro(true);
}
if ($original_fecha_ini !== $modificado_fecha_ini || isset($this->nmgp_cmp_readonly['fecha_ini']) || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini))
{
    $this->ajax_return_values_fecha_ini(true);
}
if ($original_fecha_fin !== $modificado_fecha_fin || isset($this->nmgp_cmp_readonly['fecha_fin']) || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin))
{
    $this->ajax_return_values_fecha_fin(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_historia_agenda_mob_pack_ajax_response();
exit;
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_control_historia_agenda_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] . "';";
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
    $_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_boton_abrir = $this->boton_abrir;
    $original_boton_descargar = $this->boton_descargar;
    $original_boton_fechas = $this->boton_fechas;
    $original_boton_mail = $this->boton_mail;
    $original_especialista = $this->especialista;
    $original_fecha_fin = $this->fecha_fin;
    $original_fecha_ini = $this->fecha_ini;
    $original_mail_paciente = $this->mail_paciente;
    $original_show_historia = $this->show_historia;
    $original_tipo_filtro = $this->tipo_filtro;
}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  $this->NM_ajax_info['buttonDisplay']['envia_mail'] = $this->nmgp_botoes["envia_mail"] = "off";;
$this->boton_mail ='<div class="tooltip-container"><a id="sc_envia_mail_top" onclick="sc_btn_envia_mail(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-envelope"></i></a><span class="tooltip-text">Enviar por correo</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['descargar'] = $this->nmgp_botoes["descargar"] = "off";;
$this->boton_descargar ='<div class="tooltip-container"><a id="sc_descargar_top" onclick="sc_btn_descargar(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-download"></i></a><span class="tooltip-text">Descargar</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['abrir'] = $this->nmgp_botoes["abrir"] = "off";;
$this->boton_abrir ='<div class="tooltip-container"><a id="sc_abrir_top" onclick="sc_btn_abrir(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-external-link-alt"></i></a><span class="tooltip-text">Abrir en otra ventana</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['fechas'] = $this->nmgp_botoes["fechas"] = "off";;
$this->boton_fechas ='<div class="tooltip-container"><a id="sc_fechas_top" onclick="sc_btn_fechas(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-calendar-alt"></i></a><span class="tooltip-text">Filtrar por fechas</span>
</div>';

$this->tipo_filtro  = 4;

 
      $nm_select = "SELECT mail FROM clientes WHERE id_cliente = '$this->sc_temp_var_paciente'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_mail = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_mail[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_mail = false;
          $this->ds_mail_erro = $this->Db->ErrorMsg();
      } 
;
if($this->ds_mail[0][0] != '')
	{
	$this->mail_paciente  = $this->ds_mail[0][0];
	}
else
	{
	$this->mail_paciente  = 'No definido';
	}

$ruta_pdf = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_pdf_historia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "medicos*scin" . $this->especialista  . "*scout" . "tipo*scin" . $this->tipo_filtro  . "*scout" . "fecha_i*scin" . $this->fecha_ini  . "*scout" . "fecha_f*scin" . $this->fecha_fin  . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_destino*scin" . 3 . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";
$this->show_historia = '<iframe id="historia" style="border:0" src="'.$ruta_pdf.'" width="100%" height="800px"scrolling="yes"></iframe>';
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_boton_abrir != $this->boton_abrir || (isset($bFlagRead_boton_abrir) && $bFlagRead_boton_abrir)))
    {
        $this->ajax_return_values_boton_abrir(true);
    }
    if (($original_boton_descargar != $this->boton_descargar || (isset($bFlagRead_boton_descargar) && $bFlagRead_boton_descargar)))
    {
        $this->ajax_return_values_boton_descargar(true);
    }
    if (($original_boton_fechas != $this->boton_fechas || (isset($bFlagRead_boton_fechas) && $bFlagRead_boton_fechas)))
    {
        $this->ajax_return_values_boton_fechas(true);
    }
    if (($original_boton_mail != $this->boton_mail || (isset($bFlagRead_boton_mail) && $bFlagRead_boton_mail)))
    {
        $this->ajax_return_values_boton_mail(true);
    }
    if (($original_especialista != $this->especialista || (isset($bFlagRead_especialista) && $bFlagRead_especialista)))
    {
        $this->ajax_return_values_especialista(true);
    }
    if (($original_fecha_fin != $this->fecha_fin || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin)))
    {
        $this->ajax_return_values_fecha_fin(true);
    }
    if (($original_fecha_ini != $this->fecha_ini || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini)))
    {
        $this->ajax_return_values_fecha_ini(true);
    }
    if (($original_mail_paciente != $this->mail_paciente || (isset($bFlagRead_mail_paciente) && $bFlagRead_mail_paciente)))
    {
        $this->ajax_return_values_mail_paciente(true);
    }
    if (($original_show_historia != $this->show_historia || (isset($bFlagRead_show_historia) && $bFlagRead_show_historia)))
    {
        $this->ajax_return_values_show_historia(true);
    }
    if (($original_tipo_filtro != $this->tipo_filtro || (isset($bFlagRead_tipo_filtro) && $bFlagRead_tipo_filtro)))
    {
        $this->ajax_return_values_tipo_filtro(true);
    }
}
$_SESSION['scriptcase']['gs_control_historia_agenda_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("gs_control_historia_agenda_mob_form0.php");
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['csrf_token'];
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

   function Form_lookup_especialista()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $nm_comando = "SELECT login, IF(int_ext = 0,(SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido) FROM empleados WHERE id_t = name),(SELECT razonsocial FROM terceros WHERE id = nom_ext))  FROM sec_users WHERE especialidad_medica != 0";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['Lookup_especialista'][] = $rs->fields[0];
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
   function Form_lookup_tipo_filtro()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Esta Consulta?#?4?#?S?@?";
       $nmgp_def_dados .= "Completa?#?1?#?N?@?";
       $nmgp_def_dados .= "Por Fecha?#?3?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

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
       $nmgp_saida_form = "gs_control_historia_agenda_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_control_historia_agenda_mob_fim.php";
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
       gs_control_historia_agenda_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_historia_agenda_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           gs_control_historia_agenda_mob_pack_ajax_response();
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
       gs_control_historia_agenda_mob_pack_ajax_response();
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
    function sc_ajax_javascript($sJsFunc, $aParam = array())
    {
        if ($this->NM_ajax_flag)
        {
            foreach ($aParam as $i => $v)
            {
                $aParam[$i] = NM_charset_to_utf8($v);
            }
            $this->NM_ajax_info['ajaxJavascript'][] = array(NM_charset_to_utf8($sJsFunc), $aParam);
        }
        else
        {
            foreach ($aParam as $i => $v)
            {
                $aParam[$i] = '"' . str_replace('"', '\"', $v) . '"';
            }
            $this->NM_non_ajax_info['ajaxJavascript'][] = array($sJsFunc, $aParam);
        }
    } // sc_ajax_javascript
}
?>

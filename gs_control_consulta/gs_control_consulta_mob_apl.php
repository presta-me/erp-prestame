<?php
//
class gs_control_consulta_mob_apl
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
   var $iframe_historia;
   var $iframe_general;
   var $paraclinicos;
   var $relleno;
   var $btn_paciente;
   var $btn_ver_historia;
   var $btn_resumen;
   var $btn_examenes;
   var $btn_telemedicina;
   var $tabla_info;
   var $btn_audio;
   var $btn_opto;
   var $btn_espiro;
   var $filling;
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
          if (isset($this->NM_ajax_info['param']['btn_audio']))
          {
              $this->btn_audio = $this->NM_ajax_info['param']['btn_audio'];
          }
          if (isset($this->NM_ajax_info['param']['btn_espiro']))
          {
              $this->btn_espiro = $this->NM_ajax_info['param']['btn_espiro'];
          }
          if (isset($this->NM_ajax_info['param']['btn_examenes']))
          {
              $this->btn_examenes = $this->NM_ajax_info['param']['btn_examenes'];
          }
          if (isset($this->NM_ajax_info['param']['btn_opto']))
          {
              $this->btn_opto = $this->NM_ajax_info['param']['btn_opto'];
          }
          if (isset($this->NM_ajax_info['param']['btn_paciente']))
          {
              $this->btn_paciente = $this->NM_ajax_info['param']['btn_paciente'];
          }
          if (isset($this->NM_ajax_info['param']['btn_resumen']))
          {
              $this->btn_resumen = $this->NM_ajax_info['param']['btn_resumen'];
          }
          if (isset($this->NM_ajax_info['param']['btn_telemedicina']))
          {
              $this->btn_telemedicina = $this->NM_ajax_info['param']['btn_telemedicina'];
          }
          if (isset($this->NM_ajax_info['param']['btn_ver_historia']))
          {
              $this->btn_ver_historia = $this->NM_ajax_info['param']['btn_ver_historia'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['filling']))
          {
              $this->filling = $this->NM_ajax_info['param']['filling'];
          }
          if (isset($this->NM_ajax_info['param']['iframe_general']))
          {
              $this->iframe_general = $this->NM_ajax_info['param']['iframe_general'];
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
          if (isset($this->NM_ajax_info['param']['tabla_info']))
          {
              $this->tabla_info = $this->NM_ajax_info['param']['tabla_info'];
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
      if (isset($this->var_paciente) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($this->name_pac) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['name_pac'] = $this->name_pac;
      }
      if (isset($this->var_medico) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_medico'] = $this->var_medico;
      }
      if (isset($this->var_hora) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_hora'] = $this->var_hora;
      }
      if (isset($this->var_estado) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_estado'] = $this->var_estado;
      }
      if (isset($this->var_teleconsulta) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_teleconsulta'] = $this->var_teleconsulta;
      }
      if (isset($this->var_cita) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_cita'] = $this->var_cita;
      }
      if (isset($this->var_tipocita) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_tipocita'] = $this->var_tipocita;
      }
      if (isset($this->var_pricita) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_pricita'] = $this->var_pricita;
      }
      if (isset($this->var_consulta) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($this->var_control) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["var_paciente"]) && isset($this->var_paciente)) 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($_POST["name_pac"]) && isset($this->name_pac)) 
      {
          $_SESSION['name_pac'] = $this->name_pac;
      }
      if (isset($_POST["var_medico"]) && isset($this->var_medico)) 
      {
          $_SESSION['var_medico'] = $this->var_medico;
      }
      if (isset($_POST["var_hora"]) && isset($this->var_hora)) 
      {
          $_SESSION['var_hora'] = $this->var_hora;
      }
      if (isset($_POST["var_estado"]) && isset($this->var_estado)) 
      {
          $_SESSION['var_estado'] = $this->var_estado;
      }
      if (isset($_POST["var_teleconsulta"]) && isset($this->var_teleconsulta)) 
      {
          $_SESSION['var_teleconsulta'] = $this->var_teleconsulta;
      }
      if (isset($_POST["var_cita"]) && isset($this->var_cita)) 
      {
          $_SESSION['var_cita'] = $this->var_cita;
      }
      if (isset($_POST["var_tipocita"]) && isset($this->var_tipocita)) 
      {
          $_SESSION['var_tipocita'] = $this->var_tipocita;
      }
      if (isset($_POST["var_pricita"]) && isset($this->var_pricita)) 
      {
          $_SESSION['var_pricita'] = $this->var_pricita;
      }
      if (isset($_POST["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_POST["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["var_paciente"]) && isset($this->var_paciente)) 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($_GET["name_pac"]) && isset($this->name_pac)) 
      {
          $_SESSION['name_pac'] = $this->name_pac;
      }
      if (isset($_GET["var_medico"]) && isset($this->var_medico)) 
      {
          $_SESSION['var_medico'] = $this->var_medico;
      }
      if (isset($_GET["var_hora"]) && isset($this->var_hora)) 
      {
          $_SESSION['var_hora'] = $this->var_hora;
      }
      if (isset($_GET["var_estado"]) && isset($this->var_estado)) 
      {
          $_SESSION['var_estado'] = $this->var_estado;
      }
      if (isset($_GET["var_teleconsulta"]) && isset($this->var_teleconsulta)) 
      {
          $_SESSION['var_teleconsulta'] = $this->var_teleconsulta;
      }
      if (isset($_GET["var_cita"]) && isset($this->var_cita)) 
      {
          $_SESSION['var_cita'] = $this->var_cita;
      }
      if (isset($_GET["var_tipocita"]) && isset($this->var_tipocita)) 
      {
          $_SESSION['var_tipocita'] = $this->var_tipocita;
      }
      if (isset($_GET["var_pricita"]) && isset($this->var_pricita)) 
      {
          $_SESSION['var_pricita'] = $this->var_pricita;
      }
      if (isset($_GET["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_GET["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_control_consulta_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
          if (isset($this->name_pac)) 
          {
              $_SESSION['name_pac'] = $this->name_pac;
          }
          if (isset($this->var_medico)) 
          {
              $_SESSION['var_medico'] = $this->var_medico;
          }
          if (isset($this->var_hora)) 
          {
              $_SESSION['var_hora'] = $this->var_hora;
          }
          if (isset($this->var_estado)) 
          {
              $_SESSION['var_estado'] = $this->var_estado;
          }
          if (isset($this->var_teleconsulta)) 
          {
              $_SESSION['var_teleconsulta'] = $this->var_teleconsulta;
          }
          if (isset($this->var_cita)) 
          {
              $_SESSION['var_cita'] = $this->var_cita;
          }
          if (isset($this->var_tipocita)) 
          {
              $_SESSION['var_tipocita'] = $this->var_tipocita;
          }
          if (isset($this->var_pricita)) 
          {
              $_SESSION['var_pricita'] = $this->var_pricita;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
          if (isset($this->name_pac)) 
          {
              $_SESSION['name_pac'] = $this->name_pac;
          }
          if (isset($this->var_medico)) 
          {
              $_SESSION['var_medico'] = $this->var_medico;
          }
          if (isset($this->var_hora)) 
          {
              $_SESSION['var_hora'] = $this->var_hora;
          }
          if (isset($this->var_estado)) 
          {
              $_SESSION['var_estado'] = $this->var_estado;
          }
          if (isset($this->var_teleconsulta)) 
          {
              $_SESSION['var_teleconsulta'] = $this->var_teleconsulta;
          }
          if (isset($this->var_cita)) 
          {
              $_SESSION['var_cita'] = $this->var_cita;
          }
          if (isset($this->var_tipocita)) 
          {
              $_SESSION['var_tipocita'] = $this->var_tipocita;
          }
          if (isset($this->var_pricita)) 
          {
              $_SESSION['var_pricita'] = $this->var_pricita;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_control_consulta_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['initialize'])
          {
              $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_name_pac)) {$this->sc_temp_name_pac = (isset($_SESSION['name_pac'])) ? $_SESSION['name_pac'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
  
 
      $nm_select = "SELECT CONCAT(primer_nom,\" \",segundo_nom,\" \",primer_apell,\" \",segundo_apell) FROM clientes WHERE id_cliente = '$this->sc_temp_var_paciente'"; 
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

$this->sc_temp_name_pac = $nombre_pac;
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_name_pac)) { $_SESSION['name_pac'] = $this->sc_temp_name_pac;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_control_consulta_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_consulta_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_control_consulta_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_consulta_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_consulta_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_control_consulta_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_control_consulta_mob")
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


      $this->arr_buttons['cerrar_consulta']['hint']             = "La consulta será cerrada y no podrá editar los datos";
      $this->arr_buttons['cerrar_consulta']['type']             = "button";
      $this->arr_buttons['cerrar_consulta']['value']            = "Cerrar";
      $this->arr_buttons['cerrar_consulta']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['cerrar_consulta']['display_position'] = "text_right";
      $this->arr_buttons['cerrar_consulta']['style']            = "check";
      $this->arr_buttons['cerrar_consulta']['image']            = "";
      $this->arr_buttons['cerrar_consulta']['has_fa']            = "true";
      $this->arr_buttons['cerrar_consulta']['fontawesomeicon']            = "far fa-check-circle";

      $this->arr_buttons['borrar_consulta']['hint']             = "";
      $this->arr_buttons['borrar_consulta']['type']             = "button";
      $this->arr_buttons['borrar_consulta']['value']            = "Borrar";
      $this->arr_buttons['borrar_consulta']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['borrar_consulta']['display_position'] = "text_right";
      $this->arr_buttons['borrar_consulta']['style']            = "cancel";
      $this->arr_buttons['borrar_consulta']['image']            = "";
      $this->arr_buttons['borrar_consulta']['has_fa']            = "true";
      $this->arr_buttons['borrar_consulta']['fontawesomeicon']            = "far fa-trash-alt";

      $this->arr_buttons['aplazar']['hint']             = "";
      $this->arr_buttons['aplazar']['type']             = "button";
      $this->arr_buttons['aplazar']['value']            = "Aplazar";
      $this->arr_buttons['aplazar']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['aplazar']['display_position'] = "text_right";
      $this->arr_buttons['aplazar']['style']            = "small";
      $this->arr_buttons['aplazar']['image']            = "";
      $this->arr_buttons['aplazar']['has_fa']            = "true";
      $this->arr_buttons['aplazar']['fontawesomeicon']            = "far fa-clock";

      $this->arr_buttons['informacion']['hint']             = "";
      $this->arr_buttons['informacion']['type']             = "button";
      $this->arr_buttons['informacion']['value']            = "Información";
      $this->arr_buttons['informacion']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['informacion']['display_position'] = "text_right";
      $this->arr_buttons['informacion']['style']            = "default";
      $this->arr_buttons['informacion']['image']            = "";
      $this->arr_buttons['informacion']['has_fa']            = "true";
      $this->arr_buttons['informacion']['fontawesomeicon']            = "fas fa-info-circle";

      $this->arr_buttons['telemedicina']['hint']             = "Abra teleconferencia";
      $this->arr_buttons['telemedicina']['type']             = "button";
      $this->arr_buttons['telemedicina']['value']            = "";
      $this->arr_buttons['telemedicina']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['telemedicina']['display_position'] = "text_right";
      $this->arr_buttons['telemedicina']['style']            = "fontawesome";
      $this->arr_buttons['telemedicina']['image']            = "";
      $this->arr_buttons['telemedicina']['has_fa']            = "true";
      $this->arr_buttons['telemedicina']['fontawesomeicon']            = "fas fa-video";

      $this->arr_buttons['ordenes']['hint']             = "";
      $this->arr_buttons['ordenes']['type']             = "button";
      $this->arr_buttons['ordenes']['value']            = "Órdenes";
      $this->arr_buttons['ordenes']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['ordenes']['display_position'] = "text_right";
      $this->arr_buttons['ordenes']['style']            = "default";
      $this->arr_buttons['ordenes']['image']            = "";
      $this->arr_buttons['ordenes']['has_fa']            = "true";
      $this->arr_buttons['ordenes']['fontawesomeicon']            = "fas fa-prescription";

      $this->arr_buttons['certificados']['hint']             = "";
      $this->arr_buttons['certificados']['type']             = "button";
      $this->arr_buttons['certificados']['value']            = "Certificados";
      $this->arr_buttons['certificados']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['certificados']['display_position'] = "text_right";
      $this->arr_buttons['certificados']['style']            = "default";
      $this->arr_buttons['certificados']['image']            = "";
      $this->arr_buttons['certificados']['has_fa']            = "true";
      $this->arr_buttons['certificados']['fontawesomeicon']            = "fas fa-file-signature";

      $this->arr_buttons['historia']['hint']             = "";
      $this->arr_buttons['historia']['type']             = "button";
      $this->arr_buttons['historia']['value']            = "Historia";
      $this->arr_buttons['historia']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['historia']['display_position'] = "text_right";
      $this->arr_buttons['historia']['style']            = "default";
      $this->arr_buttons['historia']['image']            = "";
      $this->arr_buttons['historia']['has_fa']            = "true";
      $this->arr_buttons['historia']['fontawesomeicon']            = "fas fa-file-contract";

      $this->arr_buttons['notas']['hint']             = "";
      $this->arr_buttons['notas']['type']             = "button";
      $this->arr_buttons['notas']['value']            = "Notas";
      $this->arr_buttons['notas']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['notas']['display_position'] = "text_right";
      $this->arr_buttons['notas']['style']            = "default";
      $this->arr_buttons['notas']['image']            = "";
      $this->arr_buttons['notas']['has_fa']            = "true";
      $this->arr_buttons['notas']['fontawesomeicon']            = "fas fa-comment-alt";

      $this->arr_buttons['archivos']['hint']             = "";
      $this->arr_buttons['archivos']['type']             = "button";
      $this->arr_buttons['archivos']['value']            = "Archivos";
      $this->arr_buttons['archivos']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['archivos']['display_position'] = "text_right";
      $this->arr_buttons['archivos']['style']            = "default";
      $this->arr_buttons['archivos']['image']            = "";
      $this->arr_buttons['archivos']['has_fa']            = "true";
      $this->arr_buttons['archivos']['fontawesomeicon']            = "fa fa-file-pdf";

      $this->arr_buttons['abre_consulta']['hint']             = "";
      $this->arr_buttons['abre_consulta']['type']             = "button";
      $this->arr_buttons['abre_consulta']['value']            = "Consulta";
      $this->arr_buttons['abre_consulta']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['abre_consulta']['display_position'] = "text_right";
      $this->arr_buttons['abre_consulta']['style']            = "default";
      $this->arr_buttons['abre_consulta']['image']            = "";
      $this->arr_buttons['abre_consulta']['has_fa']            = "true";
      $this->arr_buttons['abre_consulta']['fontawesomeicon']            = "fas fa-user-md";

      $this->arr_buttons['paciente_name']['hint']             = "";
      $this->arr_buttons['paciente_name']['type']             = "link";
      $this->arr_buttons['paciente_name']['value']            = "" . $_SESSION['name_pac'] . "";
      $this->arr_buttons['paciente_name']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['paciente_name']['display_position'] = "text_right";
      $this->arr_buttons['paciente_name']['style']            = "default";
      $this->arr_buttons['paciente_name']['image']            = "";
      $this->arr_buttons['paciente_name']['has_fa']            = "true";
      $this->arr_buttons['paciente_name']['fontawesomeicon']            = "";

      $this->arr_buttons['paciente']['hint']             = "";
      $this->arr_buttons['paciente']['type']             = "button";
      $this->arr_buttons['paciente']['value']            = "paciente";
      $this->arr_buttons['paciente']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['paciente']['display_position'] = "text_right";
      $this->arr_buttons['paciente']['style']            = "default";
      $this->arr_buttons['paciente']['image']            = "";
      $this->arr_buttons['paciente']['has_fa']            = "true";
      $this->arr_buttons['paciente']['fontawesomeicon']            = "fas fa-user-injured";

      $this->arr_buttons['examenes']['hint']             = "";
      $this->arr_buttons['examenes']['type']             = "button";
      $this->arr_buttons['examenes']['value']            = "examenes";
      $this->arr_buttons['examenes']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['examenes']['display_position'] = "text_right";
      $this->arr_buttons['examenes']['style']            = "default";
      $this->arr_buttons['examenes']['image']            = "";
      $this->arr_buttons['examenes']['has_fa']            = "true";
      $this->arr_buttons['examenes']['fontawesomeicon']            = "fas fa-flask";

      $this->arr_buttons['resumen']['hint']             = "";
      $this->arr_buttons['resumen']['type']             = "button";
      $this->arr_buttons['resumen']['value']            = "resumen";
      $this->arr_buttons['resumen']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['resumen']['display_position'] = "text_right";
      $this->arr_buttons['resumen']['style']            = "default";
      $this->arr_buttons['resumen']['image']            = "";
      $this->arr_buttons['resumen']['has_fa']            = "true";
      $this->arr_buttons['resumen']['fontawesomeicon']            = "fas fa-file-medical-alt";

      $this->arr_buttons['ver_historia']['hint']             = "";
      $this->arr_buttons['ver_historia']['type']             = "button";
      $this->arr_buttons['ver_historia']['value']            = "ver_historia";
      $this->arr_buttons['ver_historia']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['ver_historia']['display_position'] = "text_right";
      $this->arr_buttons['ver_historia']['style']            = "default";
      $this->arr_buttons['ver_historia']['image']            = "";
      $this->arr_buttons['ver_historia']['has_fa']            = "true";
      $this->arr_buttons['ver_historia']['fontawesomeicon']            = "fas fa-eye";

      $this->arr_buttons['audio']['hint']             = "";
      $this->arr_buttons['audio']['type']             = "button";
      $this->arr_buttons['audio']['value']            = "audio";
      $this->arr_buttons['audio']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['audio']['display_position'] = "text_right";
      $this->arr_buttons['audio']['style']            = "default";
      $this->arr_buttons['audio']['image']            = "";
      $this->arr_buttons['audio']['has_fa']            = "true";
      $this->arr_buttons['audio']['fontawesomeicon']            = "fas fa-assistive-listening-systems";

      $this->arr_buttons['opto']['hint']             = "";
      $this->arr_buttons['opto']['type']             = "button";
      $this->arr_buttons['opto']['value']            = "opto";
      $this->arr_buttons['opto']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['opto']['display_position'] = "text_right";
      $this->arr_buttons['opto']['style']            = "default";
      $this->arr_buttons['opto']['image']            = "";
      $this->arr_buttons['opto']['has_fa']            = "true";
      $this->arr_buttons['opto']['fontawesomeicon']            = "far fa-eye";

      $this->arr_buttons['espiro']['hint']             = "";
      $this->arr_buttons['espiro']['type']             = "button";
      $this->arr_buttons['espiro']['value']            = "espiro";
      $this->arr_buttons['espiro']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['espiro']['display_position'] = "text_right";
      $this->arr_buttons['espiro']['style']            = "default";
      $this->arr_buttons['espiro']['image']            = "";
      $this->arr_buttons['espiro']['has_fa']            = "true";
      $this->arr_buttons['espiro']['fontawesomeicon']            = "fas fa-stethoscope";


      $_SESSION['scriptcase']['error_icon']['gs_control_consulta_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_control_consulta_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['ok'] = "on";
      $this->nmgp_botoes['facebook'] = "off";
      $this->nmgp_botoes['google'] = "off";
      $this->nmgp_botoes['twitter'] = "off";
      $this->nmgp_botoes['paypal'] = "off";
      $this->nmgp_botoes['cerrar_consulta'] = "on";
      $this->nmgp_botoes['borrar_consulta'] = "on";
      $this->nmgp_botoes['aplazar'] = "on";
      $this->nmgp_botoes['Informacion'] = "on";
      $this->nmgp_botoes['telemedicina'] = "on";
      $this->nmgp_botoes['ordenes'] = "on";
      $this->nmgp_botoes['certificados'] = "on";
      $this->nmgp_botoes['historia'] = "on";
      $this->nmgp_botoes['notas'] = "on";
      $this->nmgp_botoes['archivos'] = "on";
      $this->nmgp_botoes['abre_consulta'] = "on";
      $this->nmgp_botoes['paciente_name'] = "on";
      $this->nmgp_botoes['paciente'] = "on";
      $this->nmgp_botoes['examenes'] = "on";
      $this->nmgp_botoes['resumen'] = "on";
      $this->nmgp_botoes['ver_historia'] = "on";
      $this->nmgp_botoes['audio'] = "on";
      $this->nmgp_botoes['opto'] = "on";
      $this->nmgp_botoes['espiro'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_control_consulta_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_consulta_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_control_consulta_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form'];
          if (!isset($this->iframe_historia)){$this->iframe_historia = $this->nmgp_dados_form['iframe_historia'];} 
          if (!isset($this->paraclinicos)){$this->paraclinicos = $this->nmgp_dados_form['paraclinicos'];} 
          if (!isset($this->relleno)){$this->relleno = $this->nmgp_dados_form['relleno'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_control_consulta_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'gs_control_consulta_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_control_consulta_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_control_consulta/gs_control_consulta_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_control_consulta_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_control_consulta_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_control_consulta_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['cerrar_consulta'] = "off";
          $this->nmgp_botoes['borrar_consulta'] = "off";
          $this->nmgp_botoes['aplazar'] = "off";
          $this->nmgp_botoes['Informacion'] = "off";
          $this->nmgp_botoes['telemedicina'] = "off";
          $this->nmgp_botoes['ordenes'] = "off";
          $this->nmgp_botoes['certificados'] = "off";
          $this->nmgp_botoes['historia'] = "off";
          $this->nmgp_botoes['notas'] = "off";
          $this->nmgp_botoes['archivos'] = "off";
          $this->nmgp_botoes['abre_consulta'] = "off";
          $this->nmgp_botoes['paciente_name'] = "off";
          $this->nmgp_botoes['paciente'] = "off";
          $this->nmgp_botoes['examenes'] = "off";
          $this->nmgp_botoes['resumen'] = "off";
          $this->nmgp_botoes['ver_historia'] = "off";
          $this->nmgp_botoes['audio'] = "off";
          $this->nmgp_botoes['opto'] = "off";
          $this->nmgp_botoes['espiro'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['cerrar_consulta'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['cerrar_consulta'];
          $this->nmgp_botoes['borrar_consulta'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['borrar_consulta'];
          $this->nmgp_botoes['aplazar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['aplazar'];
          $this->nmgp_botoes['Informacion'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['Informacion'];
          $this->nmgp_botoes['telemedicina'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['telemedicina'];
          $this->nmgp_botoes['ordenes'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['ordenes'];
          $this->nmgp_botoes['certificados'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['certificados'];
          $this->nmgp_botoes['historia'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['historia'];
          $this->nmgp_botoes['notas'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['notas'];
          $this->nmgp_botoes['archivos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['archivos'];
          $this->nmgp_botoes['abre_consulta'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['abre_consulta'];
          $this->nmgp_botoes['paciente_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['paciente_name'];
          $this->nmgp_botoes['paciente'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['paciente'];
          $this->nmgp_botoes['examenes'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['examenes'];
          $this->nmgp_botoes['resumen'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['resumen'];
          $this->nmgp_botoes['ver_historia'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['ver_historia'];
          $this->nmgp_botoes['audio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['audio'];
          $this->nmgp_botoes['opto'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['opto'];
          $this->nmgp_botoes['espiro'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes']['espiro'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form'];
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
      $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  ?>
<script>
	console.log("Aplicación SC: <?php echo $_SERVER['SCRIPT_NAME'] ?>");

	$(document).ready(function(){
		if($("#bc").attr("show_bc")=="--"){
			$("#bc").hide();
		}

	});
	window.ajustarAlturaIframe = function(nombre_app) {
		var nombre_frame = "frame_" + nombre_app;
		var nombre_selector = "#modal_" + nombre_app + " .modal-dialog";
		var iframe = document.getElementById(nombre_frame);

		if (!iframe) {
			console.error("Iframe not found.");
			return;
		}

		function ajustarAltura() {
			var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
			if (iframeDoc) {
				var altura = iframeDoc.body.scrollHeight;
				iframe.style.height = altura + "px";

				var modalDialog = document.querySelector(nombre_selector);
				if (modalDialog) {
					modalDialog.style.height = (altura + 50) + "px";
					console.log("Iframe height adjusted: " + altura);
				} else {
					console.error("No modal dialog found.");
				}
			}
		}

		ajustarAltura();

	};


</script>
<?php

?>
<head>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


	<!--MODAL NOTA ACLARATORIA-->
	<div class="modal fade" id="modal_gs_form_nota_aclaratoria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Nota Aclaratoria</h5>
					<button type="button" button id="cerrar_nota" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_form_nota_aclaratoria" width="100%" height="280px"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!--MODAL INFO CONSULTA-->
	<div class="modal fade" id="modal_gs_form_infoconsulta_temp" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Información de la Consulta</h5>
					<button type="button" button id="cerrar_info" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_form_infoconsulta_temp" width="100%" height="627px"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!--MODAL GENERAR ORDENES-->
	<div class="modal fade" id="modal_gs_control_ordenes_consulta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Órdenes</h5>
					<button type="button" button id="cerrar_ordenes" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_control_ordenes_consulta" width="100%" height="400px"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!--MODAL GENERAR HC-->
	<div class="modal fade" id="modal_gs_control_historia_agenda" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Historia Clínica</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_control_historia_agenda" width="100%" height="800px"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!--MODAL CERTIFICADOS-->
	<div class="modal fade" id="modal_gs_grid_certificados_agenda" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Certificados</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_grid_certificados_agenda" width="100%" height="100px"></iframe>
				</div>
			</div>
		</div>
	</div>


	<!--MODAL INFO PACIENTE-->
	<div class="modal fade" id="modal_gs_grid_paciente_slide" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Información de Paciente</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_grid_paciente_slide" width="100%" height="100px"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!--MODAL EXAMENES PARACLINICOS-->
	<div class="modal fade" id="modal_gs_control_examenes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Exámenes Paraclínicos</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_control_examenes" width="100%" height="100px"></iframe>
				</div>
			</div>
		</div>
	</div>

		<!--MODAL AUDIOMETRIA-->
	<div class="modal fade" id="modal_gs_control_anexo_audiometria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Reporte de Audiometría</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_control_anexo_audiometria" width="100%" height="500px"></iframe>
				</div>
			</div>
		</div>
	</div>

		<!--MODAL ESPIROMETRIA-->
	<div class="modal fade" id="modal_gs_control_anexo_espirometria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Reporte de Espirometría</h5>
					<button type="button" button id="cerrar_historia" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<iframe src="" frameborder="0" id="frame_gs_control_anexo_espirometria" width="100%" height="300px"></iframe>
				</div>
			</div>
		</div>
	</div>	
	
	<style>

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


		.tabla-info {
			width: 100%;
			background-color: #ffffff;
			border-collapse: collapse;
			font-family: Verdana, sans-serif;
		}

		.tabla-info td {
			padding: 2px;
			vertical-align: middle;
		}

		.tabla-info .titulo {
			width: 160px;
			font-size: 12px;
			font-weight: bold;
			text-align: left;
		}

		.tabla-info .valor {
			font-size: 12px;
			font-weight: normal;
			text-align: left;
		}
		.scLink_default{
			font-size:20px !important;
			font-weight:bold !important;
			color:#339EF5!important;
			font-family: Arial, sans-serif !important;
			text-decoration:none !important;
			cursor: default;
		}
		.forma_estado {
			color: black;
			width: 82px;
			border: none;
			padding: 5px 5px;
			text-align: center;
			text-decoration: none;
			display: inline-block;
			font-size: 10px;
			margin: 2px 2px;
			border-radius:10px;
		}

		.estado1 {background-color:#ffff33;} 
		.estado2 {background-color: #3399ff;} 
		.estado3 {background-color: #00FFFF;} 
		.estado4 {background-color: #66cc66;} 
		.estado5 {background-color: #999999;} 
	</style>

</head>
<?php





$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off'; 
      }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "cerrar_consulta")
          { 
              $this->sc_btn_cerrar_consulta();
          } 
          if ($nm_call_php == "borrar_consulta")
          { 
              $this->sc_btn_borrar_consulta();
          } 
          if ($nm_call_php == "Informacion")
          { 
              $this->sc_btn_Informacion();
          } 
          if ($nm_call_php == "telemedicina")
          { 
              $this->sc_btn_telemedicina();
          } 
          if ($nm_call_php == "ordenes")
          { 
              $this->sc_btn_ordenes();
          } 
          if ($nm_call_php == "certificados")
          { 
              $this->sc_btn_certificados();
          } 
          if ($nm_call_php == "historia")
          { 
              $this->sc_btn_historia();
          } 
          if ($nm_call_php == "notas")
          { 
              $this->sc_btn_notas();
          } 
          if ($nm_call_php == "abre_consulta")
          { 
              $this->sc_btn_abre_consulta();
          } 
          if ($nm_call_php == "paciente")
          { 
              $this->sc_btn_paciente();
          } 
          if ($nm_call_php == "examenes")
          { 
              $this->sc_btn_examenes();
          } 
          if ($nm_call_php == "resumen")
          { 
              $this->sc_btn_resumen();
          } 
          if ($nm_call_php == "audio")
          { 
              $this->sc_btn_audio();
          } 
          if ($nm_call_php == "opto")
          { 
              $this->sc_btn_opto();
          } 
          if ($nm_call_php == "espiro")
          { 
              $this->sc_btn_espiro();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_select'];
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['Gera_log_access'] = false;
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
         $this->tabla_info = "";
         $this->btn_paciente = "";
         $this->btn_ver_historia = "";
         $this->btn_resumen = "";
         $this->btn_examenes = "";
         $this->btn_telemedicina = "";
         $this->filling = "";
         $this->btn_audio = "";
         $this->btn_opto = "";
         $this->btn_espiro = "";
         $this->iframe_general = "";
         $this->iframe_historia = "";
         $this->paraclinicos = "";
         $this->relleno = "";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          gs_control_consulta_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_scajaxbutton_cerrar_consulta_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_cerrar_consulta_onClick();
          }
          if ('event_scajaxbutton_borrar_consulta_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_borrar_consulta_onClick();
          }
          if ('event_scajaxbutton_informacion_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_Informacion_onClick();
          }
          if ('event_scajaxbutton_ordenes_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_ordenes_onClick();
          }
          if ('event_scajaxbutton_certificados_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_certificados_onClick();
          }
          if ('event_scajaxbutton_historia_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_historia_onClick();
          }
          if ('event_scajaxbutton_notas_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_notas_onClick();
          }
          if ('event_scajaxbutton_abre_consulta_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_abre_consulta_onClick();
          }
          if ('event_scajaxbutton_paciente_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_paciente_onClick();
          }
          if ('event_scajaxbutton_examenes_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_examenes_onClick();
          }
          if ('event_scajaxbutton_resumen_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_resumen_onClick();
          }
          if ('event_scajaxbutton_audio_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_audio_onClick();
          }
          if ('event_scajaxbutton_opto_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_opto_onClick();
          }
          if ('event_scajaxbutton_espiro_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_espiro_onClick();
          }
          gs_control_consulta_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              gs_control_consulta_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_consulta_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_control_consulta_mob_pack_ajax_response();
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
          $this->iframe_historia = "" ;  
          $this->iframe_general = "" ;  
          $this->paraclinicos = "" ;  
          $this->relleno = "" ;  
          $this->btn_paciente = "" ;  
          $this->btn_ver_historia = "" ;  
          $this->btn_resumen = "" ;  
          $this->btn_examenes = "" ;  
          $this->btn_telemedicina = "" ;  
          $this->tabla_info = "" ;  
          $this->btn_audio = "" ;  
          $this->btn_opto = "" ;  
          $this->btn_espiro = "" ;  
          $this->filling = "" ;  
          $this->tabla_info = "";
          $this->btn_paciente = "";
          $this->btn_ver_historia = "";
          $this->btn_resumen = "";
          $this->btn_examenes = "";
          $this->btn_telemedicina = "";
          $this->filling = "";
          $this->btn_audio = "";
          $this->btn_opto = "";
          $this->btn_espiro = "";
          $this->iframe_general = "";
          $this->iframe_historia = "";
          $this->paraclinicos = "";
          $this->relleno = "";
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form'] as $NM_campo => $NM_valor)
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos']))
              { 
                  $tabla_info = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][0]; 
                  $btn_paciente = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][1]; 
                  $btn_ver_historia = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][2]; 
                  $btn_resumen = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][3]; 
                  $btn_examenes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][4]; 
                  $btn_telemedicina = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][5]; 
                  $filling = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][6]; 
                  $btn_audio = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][7]; 
                  $btn_opto = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][8]; 
                  $btn_espiro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][9]; 
                  $iframe_general = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][10]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][0] = $this->tabla_info; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][1] = $this->btn_paciente; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][2] = $this->btn_ver_historia; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][3] = $this->btn_resumen; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][4] = $this->btn_examenes; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][5] = $this->btn_telemedicina; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][6] = $this->filling; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][7] = $this->btn_audio; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][8] = $this->btn_opto; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][9] = $this->btn_espiro; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['campos'][10] = $this->iframe_general; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("gs_control_consulta_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("gs_control_consulta_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              gs_control_consulta_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_control_consulta_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . "") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_control_consulta_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_control_consulta_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_control_consulta_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_control_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_control_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_control_consulta_mob_pack_ajax_response();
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
   function sc_btn_telemedicina() 
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;
 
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
include_once("gs_control_consulta_mob_sajax_js.php");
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
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "gs_control_consulta_mob.php";
      $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  $consulta = $this->sc_temp_var_consulta;
$control = $this->sc_temp_var_control;
 
      $nm_select = "SELECT cita FROM gs_consulta WHERE consulta = $consulta AND control = $control"; 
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
$id_cita = $this->ds_cita[0][0];
 
      $nm_select = "SELECT enlace_meets FROM gs_agenda WHERE id = $id_cita"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_meets = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_meets[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_meets = false;
          $this->ds_meets_erro = $this->Db->ErrorMsg();
      } 
;
$link = $this->ds_meets[0][0];


echo "<script>javascript:void window.open('$link','1597789186870','width=1400,height=800,toolbar=0,menubar=0,location=0,status=1,scrollbars=1,resizable=1,left=0,top=0');</script>";
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="filling" value="<?php echo $this->form_encode_input($this->filling) ?>"/>
      <input type=hidden name="nmgp_opcao" value="<?php echo $this->form_encode_input($nmgp_opcao_saida_php); ?>"/>
      <input type=hidden name="nmgp_opc_ant" value="<?php echo $this->form_encode_input($nmgp_opc_ant_saida_php); ?>"/>
      <input type=submit name="nmgp_bok" value="<?php echo $this->Ini->Nm_lang['lang_btns_cfrm'] ?>" onclick="window.close()"/>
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
           case 'tabla_info':
               return "tabla_info";
               break;
           case 'btn_paciente':
               return "btn_paciente";
               break;
           case 'btn_ver_historia':
               return "btn_ver_historia";
               break;
           case 'btn_resumen':
               return "btn_resumen";
               break;
           case 'btn_examenes':
               return "btn_examenes";
               break;
           case 'btn_telemedicina':
               return "btn_telemedicina";
               break;
           case 'filling':
               return "";
               break;
           case 'btn_audio':
               return "btn_audio";
               break;
           case 'btn_opto':
               return "btn_opto";
               break;
           case 'btn_espiro':
               return "btn_espiro";
               break;
           case 'iframe_general':
               return "";
               break;
           case 'iframe_historia':
               return "iframe_historia";
               break;
           case 'paraclinicos':
               return "paraclinicos";
               break;
           case 'relleno':
               return "relleno";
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_control_consulta_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_control_consulta_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_control_consulta_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_control_consulta_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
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
    $this->nmgp_dados_form['tabla_info'] = $this->tabla_info;
    $this->nmgp_dados_form['btn_paciente'] = $this->btn_paciente;
    $this->nmgp_dados_form['btn_ver_historia'] = $this->btn_ver_historia;
    $this->nmgp_dados_form['btn_resumen'] = $this->btn_resumen;
    $this->nmgp_dados_form['btn_examenes'] = $this->btn_examenes;
    $this->nmgp_dados_form['btn_telemedicina'] = $this->btn_telemedicina;
    $this->nmgp_dados_form['filling'] = $this->filling;
    $this->nmgp_dados_form['btn_audio'] = $this->btn_audio;
    $this->nmgp_dados_form['btn_opto'] = $this->btn_opto;
    $this->nmgp_dados_form['btn_espiro'] = $this->btn_espiro;
    $this->nmgp_dados_form['iframe_general'] = $this->iframe_general;
    $this->nmgp_dados_form['iframe_historia'] = $this->iframe_historia;
    $this->nmgp_dados_form['paraclinicos'] = $this->paraclinicos;
    $this->nmgp_dados_form['relleno'] = $this->relleno;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dados_form'] = $this->nmgp_dados_form;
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
          $this->ajax_return_values_tabla_info();
          $this->ajax_return_values_btn_paciente();
          $this->ajax_return_values_btn_ver_historia();
          $this->ajax_return_values_btn_resumen();
          $this->ajax_return_values_btn_examenes();
          $this->ajax_return_values_btn_telemedicina();
          $this->ajax_return_values_filling();
          $this->ajax_return_values_btn_audio();
          $this->ajax_return_values_btn_opto();
          $this->ajax_return_values_btn_espiro();
          $this->ajax_return_values_iframe_general();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- tabla_info
   function ajax_return_values_tabla_info($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tabla_info", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tabla_info);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tabla_info'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_paciente
   function ajax_return_values_btn_paciente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_paciente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_paciente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_paciente'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_ver_historia
   function ajax_return_values_btn_ver_historia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_ver_historia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_ver_historia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_ver_historia'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_resumen
   function ajax_return_values_btn_resumen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_resumen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_resumen);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_resumen'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_examenes
   function ajax_return_values_btn_examenes($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_examenes", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_examenes);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_examenes'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_telemedicina
   function ajax_return_values_btn_telemedicina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_telemedicina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_telemedicina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_telemedicina'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- filling
   function ajax_return_values_filling($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("filling", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->filling);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['filling'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_audio
   function ajax_return_values_btn_audio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_audio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_audio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_audio'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_opto
   function ajax_return_values_btn_opto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_opto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_opto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_opto'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- btn_espiro
   function ajax_return_values_btn_espiro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("btn_espiro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->btn_espiro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['btn_espiro'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- iframe_general
   function ajax_return_values_iframe_general($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iframe_general", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->iframe_general);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['iframe_general'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['upload_dir'][$fieldName][] = $newName;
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
function DESHABILITA_BOTON($nombre_boton)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  

$this->sc_ajax_javascript('DESHABILITA_BTN',array($nombre_boton));

$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function ESPECIALIDAD($usuario)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT especialidad_medica FROM sec_users WHERE login = '$usuario'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_especialidad = array();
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
                      $this->ds_especialidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_especialidad = false;
          $this->ds_especialidad_erro = $this->Db->ErrorMsg();
      } 
;
$user_especial = $this->ds_especialidad[0][0];

return $user_especial;
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function FECHA_CONSULTA($cons, $cont)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
$fecha_cons = date('Y-m-d h:i:s');
$update_table  = 'gs_consulta';      
$update_where  = "consulta = '$cons' AND control = '$cont'"; 
$update_fields = array(   
     "fecha = '$fecha_cons'",
 );

$update_sql = 'UPDATE ' . $update_table
    . ' SET '   . implode(', ', $update_fields)
    . ' WHERE ' . $update_where;

     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                gs_control_consulta_mob_pack_ajax_response();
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


return;
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function INICIALIZA_TABLA($nombre_tabla, $in_consulta, $in_control)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
$check_table = $nombre_tabla;    
$check_where = "consulta = $in_consulta AND control = $in_control"; 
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
	$insert_table  = $nombre_tabla;      
	$insert_fields = array(   
		'consulta' => "'$in_consulta'",
		'control' => "'$in_control'",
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
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
else
{
}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function INSERTA_CONTROL($id_cita, $consulta_id)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT MAX(control) FROM gs_consulta WHERE consulta = $consulta_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_control = array();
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
                      $this->ds_control[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_control = false;
          $this->ds_control_erro = $this->Db->ErrorMsg();
      } 
;
$max_control = $this->ds_control[0][0];
$max_control= $max_control + 1;
$fecha_cons = date('Y-m-d h:i:s');
if(empty($max_control) or empty($consulta_id) or empty($id_cita))
{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede registrar la consulta!";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_gs_control_consulta_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede registrar la consulta!";
 }
;
}
else
{
	 
      $nm_select = "SELECT departamento, ciudad, finalidad_consulta, causa_externa, motivo_consulta, enf_actual, origen_enfermedad FROM gs_consulta WHERE consulta = $consulta_id AND control = 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_consulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consulta = false;
          $this->ds_consulta_erro = $this->Db->ErrorMsg();
      } 
;
	 
      $nm_select = "SELECT id_codcie10, tipo_diagnostico FROM gs_diagnostico WHERE consulta = $consulta_id AND control = 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnostico = array();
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

	$depto = $this->ds_consulta[0][0];
	$munic = $this->ds_consulta[0][1];
	$final = $this->ds_consulta[0][2];
	$causa = $this->ds_consulta[0][3];
	$motiv = $this->ds_consulta[0][4];
	$enfer = $this->ds_consulta[0][5];
	$orige = $this->ds_consulta[0][6];
	if(!empty($this->ds_diagnostico ))
	{
		$idcie = $this->ds_diagnostico[0][0];
		$tipo = $this->ds_diagnostico[0][1];
	}
	else
	{
		$idcie = 0;
		$tipo = 0;
	}

$insert_table  = 'gs_consulta';      
$insert_fields = array(   
	'cita' => "'$id_cita'",
	'consulta' => "'$consulta_id'",
	'control' => "'$max_control'",
	'fecha' => "'$fecha_cons'",
	'departamento'=> "'$depto'",
	'ciudad' => "'$munic'",
	'finalidad_consulta'=> "'$final'",
	'causa_externa'=> "'$causa'",
	'motivo_consulta'=> "'$motiv'",
	'enf_actual'=>"'$enfer'",
	'origen_enfermedad'=> "'$orige'",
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
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

$insert_table  = 'gs_diagnostico';      
$insert_fields = array(   
	'consulta' => "'$consulta_id'",
	'control' => "'$max_control'",
	'id_codcie10'  => "'$idcie'",
	'tipo_diagnostico' => "'$tipo'",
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
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

return array($consulta_id, $max_control);
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function INSERTA_INGRESO($id_cita)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT MAX(consulta) FROM gs_consulta WHERE 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consulta = array();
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
                      $this->ds_consulta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consulta = false;
          $this->ds_consulta_erro = $this->Db->ErrorMsg();
      } 
;
$max_consulta = $this->ds_consulta[0][0];
$max_consulta = $max_consulta + 1;
$max_control = 0;

$fecha_cons = date('Y-m-d h:i:s');
if(empty($max_consulta) or empty($id_cita))
	{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede registrar la consulta!";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_gs_control_consulta_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede registrar la consulta!";
 }
;
	}
else
	{
$insert_table  = 'gs_consulta';      
$insert_fields = array(   
     'cita' => "'$id_cita'",
     'consulta' => "'$max_consulta'",
     'control' => "'$max_control'",
	 'fecha' => "'$fecha_cons'",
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
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}

return array($max_consulta, $max_control);
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function scajaxbutton_cerrar_consulta_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$consulta = $this->sc_temp_var_consulta;
$control = $this->sc_temp_var_control;
 
      $nm_select = "SELECT motivo_consulta FROM gs_consulta WHERE consulta = $consulta AND control = $control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_motivo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_motivo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_motivo = false;
          $this->ds_motivo_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_motivo[0][0]))
{
	$motivo = 1;
	$mensaje1 = "";
}
else
{
	$motivo = 0;
	$mensaje1 = "No ha grabado la consulta!";
}

 
      $nm_select = "SELECT id_diagnostico FROM gs_diagnostico WHERE consulta = $consulta AND control = $control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diagnostico = array();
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
;
if(!empty($this->ds_diagnostico[0][0]))
{
	$diagnostico = 2;
	$mensaje2 = "";
}
else
{
	$diagnostico = 0;
	$mensaje2 = "No ha grabado un diagnostico para esta consulta!";
}
$criterio = $motivo  + $diagnostico;

switch($criterio)
{
	case 0: 
		$mensaje = $mensaje1."<br>".$mensaje2;
		$this->sc_ajax_javascript('CERRAR_RETORNAR',array($mensaje));
		break;

	case 1: 
		$mensaje = $mensaje2;
		$this->sc_ajax_javascript('CERRAR_RETORNAR',array($mensaje));
		break;

	case 2: 
		$mensaje = $mensaje1;
		$this->sc_ajax_javascript('CERRAR_RETORNAR',array($mensaje));
		break;

	case 3: 
		$this->FECHA_CONSULTA($consulta,$control);
		$link_salida = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_cerrar_consulta') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;
		$this->sc_ajax_javascript('CERRAR_SALIR',array($link_salida));
		break;
}



if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_borrar_consulta_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$link_borrar = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_borrar_consulta') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";
$ruta_borrar = "'"."../gs_blank_borrar_consulta/index.php"."'";

$this->sc_ajax_javascript('BORRA_CONSULTA',array($link_borrar));




if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_Informacion_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_form_infoconsulta_temp') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "glo_cita*scin" . $this->sc_temp_var_cita . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_form_infoconsulta_temp'));



if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_ordenes_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_ordenes_consulta') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_ordenes_consulta'));


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_certificados_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_grid_certificados_agenda') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta_cert*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control_cert*scin" . $this->sc_temp_var_control . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_grid_certificados_agenda'));


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_historia_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_var_medico)) {$this->sc_temp_var_medico = (isset($_SESSION['var_medico'])) ? $_SESSION['var_medico'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_historia_agenda') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_especialista*scin" . $this->sc_temp_var_medico . "*scout" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";

$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_historia_agenda'));



if (isset($this->sc_temp_var_medico)) { $_SESSION['var_medico'] = $this->sc_temp_var_medico;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_notas_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_form_nota_aclaratoria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_form_nota_aclaratoria'));


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_abre_consulta_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$original_iframe_general = $this->iframe_general;

$this->var_consulta = $this->sc_temp_var_consulta;
$this->var_control = $this->sc_temp_var_control;
$this->cita = $this->sc_temp_var_cita;
 
      $nm_select = "SELECT especialidad_medica FROM sec_users WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_especialidad = array();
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
                      $this->ds_especialidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_especialidad = false;
          $this->ds_especialidad_erro = $this->Db->ErrorMsg();
      } 
;
$user_especial = $this->ds_especialidad[0][0];
 
      $nm_select = "SELECT estado FROM gs_consulta WHERE consulta = '$this->var_consulta' AND control = '$this->var_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_estado = array();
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
                      $this->ds_estado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_estado = false;
          $this->ds_estado_erro = $this->Db->ErrorMsg();
      } 
;
$cons_estado = $this->ds_estado[0][0];
if($user_especial > 0 and $cons_estado ==0)
{
	switch($user_especial)
	{
		case 3://ORTOPEDIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 4://FISIOTERAPIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_fisioterapia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_fisioterapia";
			break;
		case 5://LABORAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_laboral') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 6://PSIQUIATRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_psiquiatria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_psiquiatria";
			break;
		case 7://OTORRINO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 8://FISIATRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 9://CIRUGIA DE MANO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 10://NEUROCIRUGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 11://PSICOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 12://TERAPIA OCUPACIONAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_fisioterapia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_fisioterapia";
			break;
		case 13://ANESTESIOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 14://MEDICINA GENERAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 15://ENFERMERIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;	
		case 16://INSTRUMENTACION
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 17://CIRUGIA PLASTICA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 18://CIRUGIA GENERAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 19://NEUROPSICOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_neuropsicologia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_neuropsicologia";
			break;
		case 20://FONOAUDIOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_audiometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;   
			$app_name = "gs_control_consulta_audiometria";
			break;
		case 21://GINECO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 22://ODONTOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_odontologia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_odontologia";
			break;
		case 23://OPTOMETRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_optometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_optometria";
			break;
	}
}
else
{
	if($user_especial == 0)
		{
		$tipo_mensaje = 1;
		}
	else
		{
		$tipo_mensaje = 2;
		}
	
	$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_notifica_cerrada') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "mensaje*scin" . $tipo_mensaje . "*scout";  
	$app_name = "gs_blank_notifica_cerrada";
}

 
      $nm_select = "SELECT medico_espirtometria FROM gs_agenda WHERE id = '$this->cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espiro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_espiro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espiro = false;
          $this->ds_espiro_erro = $this->Db->ErrorMsg();
      } 
;

if($this->ds_espiro[0][0] == $this->sc_temp_usr_login)
	{
	$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_espirometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
	$app_name = "gs_control_espirometria";
	}

$this->iframe_general  ="<iframe id=\"modal_$app_name\" style=\"border:0\" src=\"$link_consulta\" width=\"100%\" height=\"1600px\"scrolling=\"no\"></iframe>";



if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$modificado_iframe_general = $this->iframe_general;
$this->nm_formatar_campos('iframe_general');
if ($original_iframe_general !== $modificado_iframe_general || isset($this->nmgp_cmp_readonly['iframe_general']) || (isset($bFlagRead_iframe_general) && $bFlagRead_iframe_general))
{
    $this->ajax_return_values_iframe_general(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_paciente_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_grid_paciente_slide') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_paciente*scin" . $this->sc_temp_var_paciente . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_grid_paciente_slide'));


if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_examenes_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_examenes') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $this->sc_temp_var_consulta . "*scout" . "var_control*scin" . $this->sc_temp_var_control . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_examenes'));


if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_resumen_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  

$this->nm_mens_alert[] = "resumen historia"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("resumen historia"); }$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function scajaxbutton_audio_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
  

$cita = $this->sc_temp_var_cita;
 
      $nm_select = "SELECT medico_audiometria FROM gs_agenda WHERE id = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_citas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_citas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_citas = false;
          $this->ds_citas_erro = $this->Db->ErrorMsg();
      } 
;
$med_fono = $this->ds_citas[0][0];
 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_fono'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_aux = array();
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
                      $this->ds_cita_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_aux = false;
          $this->ds_cita_aux_erro = $this->Db->ErrorMsg();
      } 
;
$cita_aux = $this->ds_cita_aux[0][0];
 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_aux'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conscont = array();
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
                      $this->ds_conscont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conscont = false;
          $this->ds_conscont_erro = $this->Db->ErrorMsg();
      } 
;
$consulta_aux = $this->ds_conscont[0][0];
$control_aux = $this->ds_conscont[0][1];

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_anexo_audiometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $consulta_aux . "*scout" . "var_control*scin" . $control_aux . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_anexo_audiometria'));


if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_opto_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
  

$cita = $this->sc_temp_var_cita;
 
      $nm_select = "SELECT medico_espirtometria FROM gs_agenda WHERE id = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_citas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_citas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_citas = false;
          $this->ds_citas_erro = $this->Db->ErrorMsg();
      } 
;
$med_opto = $this->ds_citas[0][0];
 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_opto'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_aux = array();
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
                      $this->ds_cita_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_aux = false;
          $this->ds_cita_aux_erro = $this->Db->ErrorMsg();
      } 
;
$cita_aux = $this->ds_cita_aux[0][0];
 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_aux'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conscont = array();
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
                      $this->ds_conscont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conscont = false;
          $this->ds_conscont_erro = $this->Db->ErrorMsg();
      } 
;
$consulta_aux = $this->ds_conscont[0][0];
$control_aux = $this->ds_conscont[0][1];

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_anexo_optometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $consulta_aux . "*scout" . "var_control*scin" . $control_aux . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_anexo_optometria'));


if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function scajaxbutton_espiro_onClick()
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
  

$cita = $this->sc_temp_var_cita;
 
      $nm_select = "SELECT medico_espirtometria FROM gs_agenda WHERE id = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_citas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_citas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_citas = false;
          $this->ds_citas_erro = $this->Db->ErrorMsg();
      } 
;
$med_espiro = $this->ds_citas[0][0];
 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_espiro'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_aux = array();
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
                      $this->ds_cita_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_aux = false;
          $this->ds_cita_aux_erro = $this->Db->ErrorMsg();
      } 
;
$cita_aux = $this->ds_cita_aux[0][0];
 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_aux'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conscont = array();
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
                      $this->ds_conscont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conscont = false;
          $this->ds_conscont_erro = $this->Db->ErrorMsg();
      } 
;
$consulta_aux = $this->ds_conscont[0][0];
$control_aux = $this->ds_conscont[0][1];

$enlace = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_anexo_espirometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "var_consulta*scin" . $consulta_aux . "*scout" . "var_control*scin" . $control_aux . "*scout";
$this->sc_ajax_javascript('MUESTRA_MOD',array($enlace,'gs_control_anexo_espirometria'));


if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_control_consulta_mob_pack_ajax_response();
exit;
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_control_consulta_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] . "';";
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
    $_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_btn_audio = $this->btn_audio;
    $original_btn_espiro = $this->btn_espiro;
    $original_btn_examenes = $this->btn_examenes;
    $original_btn_opto = $this->btn_opto;
    $original_btn_paciente = $this->btn_paciente;
    $original_btn_resumen = $this->btn_resumen;
    $original_btn_telemedicina = $this->btn_telemedicina;
    $original_btn_ver_historia = $this->btn_ver_historia;
    $original_iframe_general = $this->iframe_general;
    $original_tabla_info = $this->tabla_info;
}
if (!isset($this->sc_temp_var_pricita)) {$this->sc_temp_var_pricita = (isset($_SESSION['var_pricita'])) ? $_SESSION['var_pricita'] : "";}
if (!isset($this->sc_temp_var_tipocita)) {$this->sc_temp_var_tipocita = (isset($_SESSION['var_tipocita'])) ? $_SESSION['var_tipocita'] : "";}
if (!isset($this->sc_temp_var_cita)) {$this->sc_temp_var_cita = (isset($_SESSION['var_cita'])) ? $_SESSION['var_cita'] : "";}
if (!isset($this->sc_temp_var_teleconsulta)) {$this->sc_temp_var_teleconsulta = (isset($_SESSION['var_teleconsulta'])) ? $_SESSION['var_teleconsulta'] : "";}
if (!isset($this->sc_temp_var_estado)) {$this->sc_temp_var_estado = (isset($_SESSION['var_estado'])) ? $_SESSION['var_estado'] : "";}
if (!isset($this->sc_temp_var_hora)) {$this->sc_temp_var_hora = (isset($_SESSION['var_hora'])) ? $_SESSION['var_hora'] : "";}
if (!isset($this->sc_temp_var_medico)) {$this->sc_temp_var_medico = (isset($_SESSION['var_medico'])) ? $_SESSION['var_medico'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  $medico = $this->sc_temp_var_medico; 
$this->paciente = $this->sc_temp_var_paciente; 
$hora = $this->sc_temp_var_hora; 
$this->estado = $this->sc_temp_var_estado; 
$teleconsulta = $this->sc_temp_var_teleconsulta; 
$cita = $this->sc_temp_var_cita; 
$tipo_cita = $this->sc_temp_var_tipocita; 
$pri_cita = $this->sc_temp_var_pricita; 




$this->NM_ajax_info['buttonDisplay']['paciente'] = $this->nmgp_botoes["paciente"] = "off";;
$this->btn_paciente ='<div class="tooltip-container"><a id="sc_paciente_top" onclick="sc_btn_paciente(); return false;" class="scButton_small"   style="vertical-align: middle; display:inline-block;"><i class="fas fa-user-injured"></i></a><span class="tooltip-text">Información del Paciente</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['examenes'] = $this->nmgp_botoes["examenes"] = "off";;
$this->btn_examenes ='<div class="tooltip-container"><a id="sc_examenes_top" onclick="sc_btn_examenes(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-flask"></i></a><span class="tooltip-text">Paraclínicos</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['resumen'] = $this->nmgp_botoes["resumen"] = "off";;
$this->btn_resumen ='<div class="tooltip-container"><a id="sc_resumen_top" onclick="sc_btn_resumen(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-file-medical-alt"></i></a><span class="tooltip-text">Resumen de la Historia</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['telemedicina'] = $this->nmgp_botoes["telemedicina"] = "off";;
$this->btn_telemedicina ='<div class="tooltip-container"><a id="sc_telemedicina_top" onclick="sc_btn_telemedicina(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-video"></i></a><span class="tooltip-text">Telemedicina</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['ver_historia'] = $this->nmgp_botoes["ver_historia"] = "off";;
$this->btn_ver_historia ='<div class="tooltip-container"><a id="sc_ver_historia_top" onclick="sc_btn_ver_historia(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-eye"></i></a><span class="tooltip-text">Ver Historia</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['audio'] = $this->nmgp_botoes["audio"] = "off";;
$this->btn_audio ='<div class="tooltip-container"><a id="sc_audio_top" onclick="sc_btn_audio(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-assistive-listening-systems"></i></a><span class="tooltip-text">Reporte Audiometría</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['espiro'] = $this->nmgp_botoes["espiro"] = "off";;
$this->btn_espiro ='<div class="tooltip-container"><a id="sc_espiro_top" onclick="sc_btn_espiro(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-stethoscope"></i></a><span class="tooltip-text">Reporte Espriometría</span>
</div>';

$this->NM_ajax_info['buttonDisplay']['opto'] = $this->nmgp_botoes["opto"] = "off";;
$this->btn_opto ='<div class="tooltip-container"><a id="sc_opto_top" onclick="sc_btn_opto(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-eye"></i></a><span class="tooltip-text">Reporte Optometría</span>
</div>';

 
      $nm_select = "SELECT especialidad_medica FROM sec_users WHERE login = '$medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espec = array();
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
                      $this->ds_espec[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espec = false;
          $this->ds_espec_erro = $this->Db->ErrorMsg();
      } 
;
$this->especialidad = $this->ds_espec[0][0];

if (empty($medico) || empty($this->especialidad) || empty($this->paciente) || empty($cita) || empty($tipo_cita)) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede registrar la consulta! CODx01";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_gs_control_consulta_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede registrar la consulta! CODx01";
 }
;
}

switch($tipo_cita)
{
	case 1://NUEVO INGRESO
		$llave = $this->INSERTA_INGRESO($cita);
		$this->var_consulta = $llave[0];
		$this->var_control = $llave[1];
		break;
	case 2://CONTROL
		 
      $nm_select = "SELECT consulta FROM gs_consulta WHERE id_consulta = '$pri_cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cons = array();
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
                      $this->ds_cons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cons = false;
          $this->ds_cons_erro = $this->Db->ErrorMsg();
      } 
;
		$pri_consulta = $this->ds_cons[0][0];
		$llave = $this->INSERTA_CONTROL($cita, $pri_consulta);
		$this->var_consulta = $llave[0];
		$this->var_control = $llave[1];
		break;
	case 3://EXISTENTE
		 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_llaves = array();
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
                      $this->ds_llaves[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_llaves = false;
          $this->ds_llaves_erro = $this->Db->ErrorMsg();
      } 
;
		$this->var_consulta = $this->ds_llaves[0][0];
		$this->var_control = $this->ds_llaves[0][1];
		break;
	default:
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede registrar la consulta! CODx02";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_gs_control_consulta_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede registrar la consulta! CODx02";
 }
;
}

$this->sc_temp_var_consulta = $this->var_consulta;
$this->sc_temp_var_control = $this->var_control;

 if (isset($this->var_paciente)) {$this->sc_temp_var_paciente = $this->var_paciente;}
;
 if (isset($this->var_consulta)) {$this->sc_temp_var_consulta = $this->var_consulta;}
;
 if (isset($this->var_control)) {$this->sc_temp_var_control = $this->var_control;}
;


 
      $nm_select = "SELECT aplicacion FROM gs_list_aplicaciones WHERE inicializa = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tablas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_tablas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tablas = false;
          $this->ds_tablas_erro = $this->Db->ErrorMsg();
      } 
;
foreach ($this->ds_tablas  as $rows => $nom_tabla) {
	$this->INICIALIZA_TABLA($nom_tabla[0], $this->sc_temp_var_consulta, $this->sc_temp_var_control);
}

$user_especial = $this->ESPECIALIDAD($this->sc_temp_usr_login);

 
      $nm_select = "SELECT estado FROM gs_consulta WHERE consulta = '$this->var_consulta' AND control = '$this->var_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_estado = array();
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
                      $this->ds_estado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_estado = false;
          $this->ds_estado_erro = $this->Db->ErrorMsg();
      } 
;
$cons_estado = $this->ds_estado[0][0];

if ($user_especial > 0 && $cons_estado == 0) {
	$hab_consulta = 1;
} else {
	$hab_consulta = 0;
}

$check_table = 'gs_agenda';    
$check_where = "category = '$cita'"; 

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
	$this->nmgp_cmp_hidden["btn_audio"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_audio'] = 'off';
	$this->nmgp_cmp_hidden["btn_espiro"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_espiro'] = 'off';
	$this->nmgp_cmp_hidden["btn_opto"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_opto'] = 'off';
}
else
{
	 
      $nm_select = "SELECT medico_audiometria, medico_espirtometria, medico_optometria FROM gs_agenda WHERE id = '$cita'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_citas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_citas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_citas = false;
          $this->ds_citas_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_citas[0][0]))
	{
		$this->nmgp_cmp_hidden["btn_audio"] = "on"; $this->NM_ajax_info['fieldDisplay']['btn_audio'] = 'on';
		$med_fono = $this->ds_citas[0][0];
		 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_fono'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_audio = array();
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
                      $this->ds_cita_audio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_audio = false;
          $this->ds_cita_audio_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds_cita_audio[0][0]))
		{
			$cita_audio = $this->ds_cita_audio[0][0];
			 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_audio'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conscont = array();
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
                      $this->ds_conscont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conscont = false;
          $this->ds_conscont_erro = $this->Db->ErrorMsg();
      } 
;
			$consulta_audio = $this->ds_conscont[0][0];
			$control_audio = $this->ds_conscont[0][1];
			 
      $nm_select = "SELECT impresion_diagnostica FROM gs_audio WHERE consulta = '$consulta_audio' and control = '$control_audio'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fono = array();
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
                      $this->ds_fono[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fono = false;
          $this->ds_fono_erro = $this->Db->ErrorMsg();
      } 
;
			$data_fono = $this->ds_fono[0][0];
		}
		else
		{
			$data_fono = 0;
		}
		if($data_fono == 0)
		{
			$this->btn_audio ='<div class="tooltip-container"><a id="sc_audio_top"; class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-assistive-listening-systems" style="color:red;"></i></a><span class="tooltip-text">Reporte Pendiente</span>
</div>';
		}
		else
		{
			$this->btn_audio ='<div class="tooltip-container"><a id="sc_audio_top" onclick="sc_btn_audio(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-assistive-listening-systems"></i></a><span class="tooltip-text">Reporte Audiometría</span>
</div>';
		}
	}
	else
	{
		$this->nmgp_cmp_hidden["btn_audio"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_audio'] = 'off';
	}

	if(!empty($this->ds_citas[0][1]))
	{
		$this->nmgp_cmp_hidden["btn_espiro"] = "on"; $this->NM_ajax_info['fieldDisplay']['btn_espiro'] = 'on';
		$med_espiro = $this->ds_citas[0][1];
		 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_espiro'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_espiro = array();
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
                      $this->ds_cita_espiro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_espiro = false;
          $this->ds_cita_espiro_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds_cita_espiro[0][0]))
		{
			$cita_espiro = $this->ds_cita_espiro[0][0];
			 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_espiro'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cons_espiro = array();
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
                      $this->ds_cons_espiro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cons_espiro = false;
          $this->ds_cons_espiro_erro = $this->Db->ErrorMsg();
      } 
;
			$consulta_espiro = $this->ds_cons_espiro[0][0];
			$control_espiro = $this->ds_cons_espiro[0][1];
			 
      $nm_select = "SELECT interpretacion_resultados FROM gs_espirometria WHERE consulta = '$consulta_espiro' and control = '$control_espiro'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_espiro = array();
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
                      $this->ds_espiro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_espiro = false;
          $this->ds_espiro_erro = $this->Db->ErrorMsg();
      } 
;
			$data_espiro = $this->ds_espiro[0][0];
		}
		else
		{
			$data_espiro = 0;
		}
		if($data_espiro == 0)
		{
			$this->btn_espiro ='<div class="tooltip-container"><a id="sc_espiro_top"; class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-stethoscope" style="color:red;"></i></a><span class="tooltip-text">Reporte Pendiente</span>
</div>';
		}
		else
		{
			$this->btn_espiro ='<div class="tooltip-container"><a id="sc_espiro_top" onclick="sc_btn_espiro(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-stethoscope"></i></a><span class="tooltip-text">Reporte Espriometría</span>
</div>';
		}
	}
	else
	{
		$this->nmgp_cmp_hidden["btn_espiro"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_espiro'] = 'off';
	}

	if($this->ds_citas[0][2] !== '')
	{
		$this->nmgp_cmp_hidden["btn_opto"] = "on"; $this->NM_ajax_info['fieldDisplay']['btn_opto'] = 'on';
		$med_opto = $this->ds_citas[0][2];
		 
      $nm_select = "SELECT id FROM gs_agenda WHERE category = '$cita' AND id_medico = '$med_opto'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cita_opto = array();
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
                      $this->ds_cita_opto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cita_opto = false;
          $this->ds_cita_opto_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds_cita_opto[0][0]))
		{
			$cita_opto = $this->ds_cita_opto[0][0];
			 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$cita_opto'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cons_opto = array();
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
                      $this->ds_cons_opto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cons_opto = false;
          $this->ds_cons_opto_erro = $this->Db->ErrorMsg();
      } 
;
			$consulta_opto = $this->ds_cons_opto[0][0];
			$control_opto = $this->ds_cons_opto[0][1];
			 
      $nm_select = "SELECT observaciones FROM gs_consulta_oftalmologia WHERE consulta = '$consulta_opto' and control = '$control_opto'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_opto = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_opto[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_opto = false;
          $this->ds_opto_erro = $this->Db->ErrorMsg();
      } 
;
			$data_opto = $this->ds_opto[0][0];
		}
		else
		{
			$data_opto = 0;
		}
		if($data_opto == 0)
		{
			$this->btn_opto ='<div class="tooltip-container"><a id="sc_opto_top"; class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-eye" style="color:red;"></i></a><span class="tooltip-text">Reporte Pendiente</span>
</div>';
		}
		else
		{
			$this->btn_opto ='<div class="tooltip-container"><a id="sc_opto_top" onclick="sc_btn_opto(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-eye"></i></a><span class="tooltip-text">Reporte Optometría</span>
</div>';
		}
	}
	else
	{
		$this->nmgp_cmp_hidden["btn_opto"] = "off"; $this->NM_ajax_info['fieldDisplay']['btn_opto'] = 'off';
	}

}

if($user_especial == 20)
{
	$check_sql = "SELECT * FROM gs_audiograma WHERE consulta = '$this->var_consulta' AND control = '$this->var_control'";
	 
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
		for($t=0;$t<=120;$t+=5)
		{
			$insert_sql_R ="INSERT INTO gs_audiograma (cita,consulta,control,freq,lado) VALUES($cita,$this->var_consulta,$this->var_control,$t,1)";
			
     $nm_select = $insert_sql_R; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		for($t=0;$t<=120;$t+=5)
		{
			$insert_sql_L ="INSERT INTO gs_audiograma (cita,consulta,control,freq,lado) VALUES($cita,$this->var_consulta,$this->var_control,$t,2)";
			
     $nm_select = $insert_sql_L; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                gs_control_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}

	}
	else
	{
	}

}

 
      $nm_select = "SELECT especialidad_medica FROM sec_users WHERE login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_especialidad = array();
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
                      $this->ds_especialidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_especialidad = false;
          $this->ds_especialidad_erro = $this->Db->ErrorMsg();
      } 
;
$user_especial = $this->ds_especialidad[0][0];
 
      $nm_select = "SELECT estado FROM gs_consulta WHERE consulta = '$this->var_consulta' AND control = '$this->var_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_estado = array();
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
                      $this->ds_estado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_estado = false;
          $this->ds_estado_erro = $this->Db->ErrorMsg();
      } 
;
$cons_estado = $this->ds_estado[0][0];
if($user_especial > 0 and $cons_estado ==0)
{
	switch($user_especial)
	{
		case 3://ORTOPEDIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 4://FISIOTERAPIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_fisioterapia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_fisioterapia";
			break;
		case 5://LABORAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_laboral') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 6://PSIQUIATRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_psiquiatria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_psiquiatria";
			break;
		case 7://OTORRINO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 8://FISIATRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 9://CIRUGIA DE MANO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 10://NEUROCIRUGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 11://PSICOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 12://TERAPIA OCUPACIONAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_fisioterapia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_fisioterapia";
			break;
		case 13://ANESTESIOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location; 
			$app_name = "gs_control_consulta_estandar";
			break;
		case 14://MEDICINA GENERAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 15://ENFERMERIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;	
		case 16://INSTRUMENTACION
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 17://CIRUGIA PLASTICA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 18://CIRUGIA GENERAL
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 19://NEUROPSICOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_neuropsicologia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_neuropsicologia";
			break;
		case 20://FONOAUDIOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_audiometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;   
			$app_name = "gs_control_consulta_audiometria";
			break;
		case 21://GINECO
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_estandar') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_estandar";
			break;
		case 22://ODONTOLOGIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_odontologia') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_odontologia";
			break;
		case 23://OPTOMETRIA
			$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_control_consulta_optometria') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;  
			$app_name = "gs_control_consulta_optometria";
			break;
	}
}
else
{
	if($user_especial == 0)
	{
		$tipo_mensaje = 1;
	}
	else
	{
		$tipo_mensaje = 2;
	}

	$link_consulta = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_notifica_cerrada') . "/?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "mensaje*scin" . $tipo_mensaje . "*scout";  
	$app_name = "gs_blank_notifica_cerrada";
}



 
      $nm_select = "SELECT celular, mail, (SELECT cod2 FROM tipo_identifica WHERE idtipo_identifica = tipo_identi), identificacion FROM clientes WHERE id_cliente = '$this->paciente'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_infopaciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_infopaciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_infopaciente = false;
          $this->ds_infopaciente_erro = $this->Db->ErrorMsg();
      } 
;
$telefono = $this->ds_infopaciente[0][0];
$correo = $this->ds_infopaciente[0][1];
$tipo_id = $this->ds_infopaciente[0][2];
$num_identificacion = $this->ds_infopaciente[0][3];
$historia_num = $tipo_id.$num_identificacion;

 
      $nm_select = "SELECT (SELECT razon_social FROM clientes WHERE id_cliente = convenio) FROM gs_consulta WHERE consulta = '$this->var_consulta' AND control = '$this->var_control'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_convenio = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_convenio[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_convenio = false;
          $this->ds_convenio_erro = $this->Db->ErrorMsg();
      } 
;
$convenio = $this->ds_convenio[0][0];

$nom_medico = $this->nombre_medico($medico);
$nom_paciente = $this->nombre_paciente($this->paciente);


 
      $nm_select = "SELECT especialidad FROM gs_list_especialidades WHERE id_especialidad = '$this->especialidad'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_especialidad = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_especialidad[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_especialidad = false;
          $this->ds_especialidad_erro = $this->Db->ErrorMsg();
      } 
;
$nom_especialidad = $this->ds_especialidad[0][0];

 
      $nm_select = "SELECT estado, color FROM gs_list_estadocita WHERE id_estadocita = '$this->estado'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_estado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_estado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_estado = false;
          $this->ds_estado_erro = $this->Db->ErrorMsg();
      } 
;
$nom_estado = $this->ds_estado[0][0];
$color_estado = $this->ds_estado[0][1];

$clase_estado = "forma_estado estado".$this->estado;
$script_radio = '<a  class="'.$clase_estado.'">'.$nom_estado.'</a>';

$estado_a  = $script_radio;


if($this->var_control == 0)
{
	$tipo_consulta = "Primera Consulta";
}
else
{
	$tipo_consulta = "Control Número: ".$this->var_control;
}

$this->tabla_info  = '
<table class="tabla-info">
    <tr>
        <td class="titulo">Historia Clínica No:</td>
        <td class="valor">'.$historia_num.'</td>
    </tr>
    <tr>
        <td class="titulo">Convenio:</td>
        <td class="valor">'.$convenio.'</td>
    </tr>
    <tr>
        <td class="titulo">Estado de la Agenda:</td>
        <td class="valor">'.$script_radio.'</td>
    </tr>
</table>';


$this->iframe_general  ="<iframe id=\"modal_$app_name\" style=\"border:0\" src=\"$link_consulta\" width=\"100%\" height=\"1600px\"scrolling=\"no\"></iframe>";
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_var_medico)) { $_SESSION['var_medico'] = $this->sc_temp_var_medico;}
if (isset($this->sc_temp_var_hora)) { $_SESSION['var_hora'] = $this->sc_temp_var_hora;}
if (isset($this->sc_temp_var_estado)) { $_SESSION['var_estado'] = $this->sc_temp_var_estado;}
if (isset($this->sc_temp_var_teleconsulta)) { $_SESSION['var_teleconsulta'] = $this->sc_temp_var_teleconsulta;}
if (isset($this->sc_temp_var_cita)) { $_SESSION['var_cita'] = $this->sc_temp_var_cita;}
if (isset($this->sc_temp_var_tipocita)) { $_SESSION['var_tipocita'] = $this->sc_temp_var_tipocita;}
if (isset($this->sc_temp_var_pricita)) { $_SESSION['var_pricita'] = $this->sc_temp_var_pricita;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_btn_audio != $this->btn_audio || (isset($bFlagRead_btn_audio) && $bFlagRead_btn_audio)))
    {
        $this->ajax_return_values_btn_audio(true);
    }
    if (($original_btn_espiro != $this->btn_espiro || (isset($bFlagRead_btn_espiro) && $bFlagRead_btn_espiro)))
    {
        $this->ajax_return_values_btn_espiro(true);
    }
    if (($original_btn_examenes != $this->btn_examenes || (isset($bFlagRead_btn_examenes) && $bFlagRead_btn_examenes)))
    {
        $this->ajax_return_values_btn_examenes(true);
    }
    if (($original_btn_opto != $this->btn_opto || (isset($bFlagRead_btn_opto) && $bFlagRead_btn_opto)))
    {
        $this->ajax_return_values_btn_opto(true);
    }
    if (($original_btn_paciente != $this->btn_paciente || (isset($bFlagRead_btn_paciente) && $bFlagRead_btn_paciente)))
    {
        $this->ajax_return_values_btn_paciente(true);
    }
    if (($original_btn_resumen != $this->btn_resumen || (isset($bFlagRead_btn_resumen) && $bFlagRead_btn_resumen)))
    {
        $this->ajax_return_values_btn_resumen(true);
    }
    if (($original_btn_telemedicina != $this->btn_telemedicina || (isset($bFlagRead_btn_telemedicina) && $bFlagRead_btn_telemedicina)))
    {
        $this->ajax_return_values_btn_telemedicina(true);
    }
    if (($original_btn_ver_historia != $this->btn_ver_historia || (isset($bFlagRead_btn_ver_historia) && $bFlagRead_btn_ver_historia)))
    {
        $this->ajax_return_values_btn_ver_historia(true);
    }
    if (($original_iframe_general != $this->iframe_general || (isset($bFlagRead_iframe_general) && $bFlagRead_iframe_general)))
    {
        $this->ajax_return_values_iframe_general(true);
    }
    if (($original_tabla_info != $this->tabla_info || (isset($bFlagRead_tabla_info) && $bFlagRead_tabla_info)))
    {
        $this->ajax_return_values_tabla_info(true);
    }
}
$_SESSION['scriptcase']['gs_control_consulta_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("gs_control_consulta_mob_form0.php");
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['csrf_token'];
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
       $nmgp_saida_form = "gs_control_consulta_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_control_consulta_mob_fim.php";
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
       gs_control_consulta_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           gs_control_consulta_mob_pack_ajax_response();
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
       gs_control_consulta_mob_pack_ajax_response();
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
    function sc_ajax_alert($sMessage, $params = array())
    {
        if ($this->NM_ajax_flag)
        {
            $this->NM_ajax_info['ajaxAlert']['message'] = NM_charset_to_utf8($sMessage);
            $this->NM_ajax_info['ajaxAlert']['params']  = $this->sc_ajax_alert_params($params);
        }
    } // sc_ajax_alert

    function sc_ajax_alert_params($params)
    {
        $paramList = array();
        foreach ($params as $paramName => $paramValue)
        {
            if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding', 'position')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('background' == $paramName)
            {
                $paramList[$paramName] = $this->sc_ajax_alert_image(NM_charset_to_utf8($paramValue));
            }
        }
        return $paramList;
    } // sc_ajax_alert_params

    function sc_ajax_alert_image($background)
    {
        $image_param = $background;
        preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $background, $matches, PREG_PATTERN_ORDER);
        if (isset($matches[3])) {
            foreach ($matches[3] as $match) {
                if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                    $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                }
            }
        }
        return $image_param;
    } // sc_ajax_alert_image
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

<?php
//
class form_reunion_comite_mob_apl
{
   var $has_where_params = false;
   var $NM_is_redirected = false;
   var $NM_non_ajax_info = false;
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
                                'ajaxAlert'         => '',
                                'ajaxMessage'       => '',
                                'ajaxJavascript'    => array(),
                                'buttonDisplay'     => array(),
                                'buttonDisplayVert' => array(),
                                'calendarReload'    => false,
                                'quickSearchRes'    => false,
                                'displayMsg'        => false,
                                'displayMsgTxt'     => '',
                                'dyn_search'        => array(),
                                'empty_filter'      => '',
                               );
   var $NM_ajax_force_values = false;
   var $Nav_permite_ava     = true;
   var $Nav_permite_ret     = true;
   var $Apl_com_erro        = false;
   var $app_is_initializing = false;
   var $Ini;
   var $Erro;
   var $Db;
   var $id_reunion;
   var $asunto_reunion;
   var $fecha_reunion;
   var $hora_reunion;
   var $consecutivo;
   var $hora_final;
   var $fecha_prox_reu;
   var $hora_prox_reu;
   var $observacion;
   var $creador;
   var $fecha_creacion;
   var $estado_reunion;
   var $estado_reunion_1;
   var $id_comite;
   var $id_comite_1;
   var $file_reu;
   var $file_reu_scfile_name;
   var $file_reu_ul_name;
   var $file_reu_ul_type;
   var $file_reu_limpa;
   var $file_reu_salva;
   var $desarrollo_orden;
   var $detalle_activida;
   var $detalle_asistente;
   var $detalle_invitado;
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
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['asunto_reunion']))
          {
              $this->asunto_reunion = $this->NM_ajax_info['param']['asunto_reunion'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['desarrollo_orden']))
          {
              $this->desarrollo_orden = $this->NM_ajax_info['param']['desarrollo_orden'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_activida']))
          {
              $this->detalle_activida = $this->NM_ajax_info['param']['detalle_activida'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_asistente']))
          {
              $this->detalle_asistente = $this->NM_ajax_info['param']['detalle_asistente'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_invitado']))
          {
              $this->detalle_invitado = $this->NM_ajax_info['param']['detalle_invitado'];
          }
          if (isset($this->NM_ajax_info['param']['estado_reunion']))
          {
              $this->estado_reunion = $this->NM_ajax_info['param']['estado_reunion'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_prox_reu']))
          {
              $this->fecha_prox_reu = $this->NM_ajax_info['param']['fecha_prox_reu'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_reunion']))
          {
              $this->fecha_reunion = $this->NM_ajax_info['param']['fecha_reunion'];
          }
          if (isset($this->NM_ajax_info['param']['file_reu']))
          {
              $this->file_reu = $this->NM_ajax_info['param']['file_reu'];
          }
          if (isset($this->NM_ajax_info['param']['file_reu_limpa']))
          {
              $this->file_reu_limpa = $this->NM_ajax_info['param']['file_reu_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['file_reu_salva']))
          {
              $this->file_reu_salva = $this->NM_ajax_info['param']['file_reu_salva'];
          }
          if (isset($this->NM_ajax_info['param']['file_reu_ul_name']))
          {
              $this->file_reu_ul_name = $this->NM_ajax_info['param']['file_reu_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['file_reu_ul_type']))
          {
              $this->file_reu_ul_type = $this->NM_ajax_info['param']['file_reu_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['hora_final']))
          {
              $this->hora_final = $this->NM_ajax_info['param']['hora_final'];
          }
          if (isset($this->NM_ajax_info['param']['hora_prox_reu']))
          {
              $this->hora_prox_reu = $this->NM_ajax_info['param']['hora_prox_reu'];
          }
          if (isset($this->NM_ajax_info['param']['hora_reunion']))
          {
              $this->hora_reunion = $this->NM_ajax_info['param']['hora_reunion'];
          }
          if (isset($this->NM_ajax_info['param']['id_comite']))
          {
              $this->id_comite = $this->NM_ajax_info['param']['id_comite'];
          }
          if (isset($this->NM_ajax_info['param']['id_reunion']))
          {
              $this->id_reunion = $this->NM_ajax_info['param']['id_reunion'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_arg_fast_search']))
          {
              $this->nmgp_arg_fast_search = $this->NM_ajax_info['param']['nmgp_arg_fast_search'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_cond_fast_search']))
          {
              $this->nmgp_cond_fast_search = $this->NM_ajax_info['param']['nmgp_cond_fast_search'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_fast_search']))
          {
              $this->nmgp_fast_search = $this->NM_ajax_info['param']['nmgp_fast_search'];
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
          if (isset($this->NM_ajax_info['param']['observacion']))
          {
              $this->observacion = $this->NM_ajax_info['param']['observacion'];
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
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['embutida_parms']);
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
                 nm_limpa_str_form_reunion_comite_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_reunion_comite_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_reunion_comite_mob']['upload_field_info']['file_reu'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_reunion_comite_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      $this->Ini->Init_apl_lig = array();
      $this->List_apl_lig = array('reunion_genera_acta'=>array('type'=>'blank', 'lab'=>'reunion_genera_acta', 'hint'=>'', 'img_on'=>'', 'img_off'=>''));
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_outra_jan'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_modal']))
      {
          foreach ($this->List_apl_lig as $apl_name => $Lig_parms)
          {
              if (!isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name]))
              {
                  $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name] = rand(2, 10000);
              }
              $this->Ini->Init_apl_lig[$apl_name]['ini']     = "&script_case_init=" . $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name];
              $this->Ini->Init_apl_lig[$apl_name]['type']    = $Lig_parms['type'];
              $this->Ini->Init_apl_lig[$apl_name]['lab']     = $Lig_parms['lab'];
              $this->Ini->Init_apl_lig[$apl_name]['hint']    = $Lig_parms['hint'];
              $this->Ini->Init_apl_lig[$apl_name]['img_on']  = $Lig_parms['img_on'];
              $this->Ini->Init_apl_lig[$apl_name]['img_off'] = $Lig_parms['img_off'];
          }
      }
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_reunion_comite_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_reunion_comite_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reunion_comite_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reunion_comite_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_reunion_comite_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reunion_comite_mob']['label'] = "Actualizar reunión";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_reunion_comite_mob")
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
      $this->Db = $this->Ini->Db; 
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
      $this->Ini->Img_status_ok   = "" == trim($str_img_status_ok)   ? ""     : $str_img_status_ok;
      $this->Ini->Img_status_err  = "" == trim($str_img_status_err)  ? ""     : $str_img_status_err;
      $this->Ini->Css_status      = "scFormInputError";
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);


      $this->arr_buttons['btn_generar_acta']['hint']             = "";
      $this->arr_buttons['btn_generar_acta']['type']             = "button";
      $this->arr_buttons['btn_generar_acta']['value']            = "Generar acta";
      $this->arr_buttons['btn_generar_acta']['display']          = "only_text";
      $this->arr_buttons['btn_generar_acta']['display_position'] = "text_right";
      $this->arr_buttons['btn_generar_acta']['style']            = "default";
      $this->arr_buttons['btn_generar_acta']['image']            = "";

      $this->arr_buttons['cerrar_reunion']['hint']             = "";
      $this->arr_buttons['cerrar_reunion']['type']             = "button";
      $this->arr_buttons['cerrar_reunion']['value']            = "Cerrar reunión";
      $this->arr_buttons['cerrar_reunion']['display']          = "only_text";
      $this->arr_buttons['cerrar_reunion']['display_position'] = "text_right";
      $this->arr_buttons['cerrar_reunion']['style']            = "default";
      $this->arr_buttons['cerrar_reunion']['image']            = "";


      $_SESSION['scriptcase']['error_icon']['form_reunion_comite_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_reunion_comite_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['file_reu_ul_name']) && '' != $this->NM_ajax_info['param']['file_reu_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_field_ul_name'][$this->file_reu_ul_name]))
          {
              $this->NM_ajax_info['param']['file_reu_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_field_ul_name'][$this->file_reu_ul_name];
          }
          $this->file_reu = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['file_reu_ul_name'];
          $this->file_reu_scfile_name = substr($this->NM_ajax_info['param']['file_reu_ul_name'], 12);
          $this->file_reu_scfile_type = $this->NM_ajax_info['param']['file_reu_ul_type'];
          $this->file_reu_ul_name = $this->NM_ajax_info['param']['file_reu_ul_name'];
          $this->file_reu_ul_type = $this->NM_ajax_info['param']['file_reu_ul_type'];
      }
      elseif (isset($this->file_reu_ul_name) && '' != $this->file_reu_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_field_ul_name'][$this->file_reu_ul_name]))
          {
              $this->file_reu_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_field_ul_name'][$this->file_reu_ul_name];
          }
          $this->file_reu = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->file_reu_ul_name;
          $this->file_reu_scfile_name = substr($this->file_reu_ul_name, 12);
          $this->file_reu_scfile_type = $this->file_reu_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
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
      $this->nmgp_botoes['btn_generar_acta'] = "on";
      $this->nmgp_botoes['cerrar_reunion'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reunion_comite_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_reunion_comite_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_reunion_comite_mob'];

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
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form'];
          if (!isset($this->consecutivo)){$this->consecutivo = $this->nmgp_dados_form['consecutivo'];} 
          if (!isset($this->creador)){$this->creador = $this->nmgp_dados_form['creador'];} 
          if (!isset($this->fecha_creacion)){$this->fecha_creacion = $this->nmgp_dados_form['fecha_creacion'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_reunion_comite_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_reunion_comite/form_reunion_comite_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_reunion_comite_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_reunion_comite_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_reunion_comite_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_reunion_comite/form_reunion_comite_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_reunion_comite_mob_erro.class.php"); 
      }
      $this->Erro      = new form_reunion_comite_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao']))
         { 
             if ($this->id_reunion != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_reunion_comite_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['btn_generar_acta'] = "off";
          $this->nmgp_botoes['cerrar_reunion'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['btn_generar_acta'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['botoes']['btn_generar_acta'];
          $this->nmgp_botoes['cerrar_reunion'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['botoes']['cerrar_reunion'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      if ($this->nmgp_opcao == "excluir")
      {
          $GLOBALS['script_case_init'] = $this->Ini->sc_page;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_asistente_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_asistente_mob') . "/form_reunion_asistente_mob_apl.php");
          $this->form_reunion_asistente_mob = new form_reunion_asistente_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_invitado_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_invitado_mob') . "/form_reunion_invitado_mob_apl.php");
          $this->form_reunion_invitado_mob = new form_reunion_invitado_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_actividad_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reunion_actividad_mob') . "/form_reunion_actividad_mob_apl.php");
          $this->form_reunion_actividad_mob = new form_reunion_actividad_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id_reunion)) { $this->nm_limpa_alfa($this->id_reunion); }
      if (isset($this->asunto_reunion)) { $this->nm_limpa_alfa($this->asunto_reunion); }
      if (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
      if (isset($this->estado_reunion)) { $this->nm_limpa_alfa($this->estado_reunion); }
      if (isset($this->id_comite)) { $this->nm_limpa_alfa($this->id_comite); }
      if (isset($this->desarrollo_orden)) { $this->nm_limpa_alfa($this->desarrollo_orden); }
      if (isset($this->detalle_activida)) { $this->nm_limpa_alfa($this->detalle_activida); }
      if (isset($this->detalle_asistente)) { $this->nm_limpa_alfa($this->detalle_asistente); }
      if (isset($this->detalle_invitado)) { $this->nm_limpa_alfa($this->detalle_invitado); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "cerrar_reunion")
          { 
              $this->sc_btn_cerrar_reunion();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_reunion
      $this->field_config['fecha_reunion']                 = array();
      $this->field_config['fecha_reunion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_reunion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_reunion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_reunion');
      //-- hora_reunion
      $this->field_config['hora_reunion']                 = array();
      $this->field_config['hora_reunion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_reunion']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_reunion']['date_display'] = "hhii";
      $this->new_date_format('HH', 'hora_reunion');
      //-- hora_final
      $this->field_config['hora_final']                 = array();
      $this->field_config['hora_final']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_final']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_final']['date_display'] = "hhii";
      $this->new_date_format('HH', 'hora_final');
      //-- fecha_prox_reu
      $this->field_config['fecha_prox_reu']                 = array();
      $this->field_config['fecha_prox_reu']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_prox_reu']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_prox_reu']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_prox_reu');
      //-- hora_prox_reu
      $this->field_config['hora_prox_reu']                 = array();
      $this->field_config['hora_prox_reu']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_prox_reu']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_prox_reu']['date_display'] = "hhii";
      $this->new_date_format('HH', 'hora_prox_reu');
      //-- id_reunion
      $this->field_config['id_reunion']               = array();
      $this->field_config['id_reunion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_reunion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_reunion']['symbol_dec'] = '';
      $this->field_config['id_reunion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_reunion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consecutivo
      $this->field_config['consecutivo']               = array();
      $this->field_config['consecutivo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consecutivo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consecutivo']['symbol_dec'] = '';
      $this->field_config['consecutivo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consecutivo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_creacion
      $this->field_config['fecha_creacion']                 = array();
      $this->field_config['fecha_creacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_creacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_creacion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_creacion');
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Gera_log_access'] = false;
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
          if ('validate_asunto_reunion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'asunto_reunion');
          }
          if ('validate_id_comite' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_comite');
          }
          if ('validate_estado_reunion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado_reunion');
          }
          if ('validate_fecha_reunion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_reunion');
          }
          if ('validate_hora_reunion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hora_reunion');
          }
          if ('validate_hora_final' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hora_final');
          }
          if ('validate_fecha_prox_reu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_prox_reu');
          }
          if ('validate_hora_prox_reu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hora_prox_reu');
          }
          if ('validate_observacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion');
          }
          if ('validate_desarrollo_orden' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'desarrollo_orden');
          }
          if ('validate_detalle_asistente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_asistente');
          }
          if ('validate_detalle_invitado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_invitado');
          }
          if ('validate_detalle_activida' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_activida');
          }
          if ('validate_file_reu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'file_reu');
          }
          if ('validate_id_reunion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_reunion');
          }
          form_reunion_comite_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_reunion_comite_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_reunion_comite_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_reunion_comite_mob_pack_ajax_response();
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
          form_reunion_comite_mob_pack_ajax_response();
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
                 $Arr_rastro[] = "'<a href=\"" . $apls['link'] . "?script_case_init=" . $this->sc_init_menu . "&script_case_session=" . session_id() . "\" target=\"#NMIframe#\">" . $apls['label'] . "</a>'";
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_reunion_comite_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_reunion_comite_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_reunion_comite_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_reunion_comite_mob_pack_ajax_response();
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
   function sc_btn_cerrar_reunion() 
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
    </SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
    <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 </head>
  <body class="scFormPage">
      <table class="scFormTabela" align="center"><tr><td>
<?php
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_reunion_comite_mob.php";
      nm_limpa_data($this->fecha_reunion, $this->field_config['fecha_reunion']['date_sep']) ; 
      nm_limpa_hora($this->hora_reunion, $this->field_config['hora_reunion']['time_sep']) ; 
      nm_limpa_hora($this->hora_final, $this->field_config['hora_final']['time_sep']) ; 
      nm_limpa_data($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_sep']) ; 
      nm_limpa_hora($this->hora_prox_reu, $this->field_config['hora_prox_reu']['time_sep']) ; 
      nm_limpa_numero($this->id_reunion, $this->field_config['id_reunion']['symbol_grp']) ; 
      $this->nm_converte_datas();
      $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                     if($this->file_reu  != "" || $this->file_reu  != " " || !empty($this->file_reu )){
	
     $nm_select ="UPDATE reunion_comite SET estado_reunion = 1 WHERE id_reunion = $this->id_reunion "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	echo "<script>alert('¡La reunión se ha clausurado con exito!');</script>";
	$momento_actual = date("Y-m-d");
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      else
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_actividades = array();
     if ($this->id_reunion != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_actividades[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_actividades = false;
          $this->ds_actividades_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	if(!empty($this->ds_actividades )){
		for($i=0; $i<count($this->ds_actividades ); $i++){
			$tipo = "TC$this->id_reunion ".$this->ds_actividades[$i][0];
			$tarea = $this->ds_actividades[$i][3];
			$fecha_final = $this->ds_actividades[$i][2];
			$responsable = $this->ds_actividades[$i][1];
			 
      $nm_select = "select login from sec_users where name=$responsable"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;
			$usu=$this->ds[0][0];
		$this->insertar_agenda('ACTIVIDAD COMITE',$tarea,$momento_actual,$fecha_final,$this->sc_temp_usr_login,$usu,'N','D',$tipo);
		}
	}
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('form_reunion_comite') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
}else{
	echo "<script>alert('Aun no ha subido el acta firmada para poder clausurar la reunión');</script>";
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('form_reunion_comite') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="id_reunion" value="<?php echo $this->form_encode_input($this->id_reunion) ?>"/>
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

   function Recupera_Nome_Campo($campo) 
   {
       switch($campo)
       {
           case 'asunto_reunion':
               return "Asunto reunión";
               break;
           case 'id_comite':
               return "Comité";
               break;
           case 'estado_reunion':
               return "Estado reunión";
               break;
           case 'fecha_reunion':
               return "Fecha de reunión";
               break;
           case 'hora_reunion':
               return "Hora de inicio";
               break;
           case 'hora_final':
               return "Hora de finalización";
               break;
           case 'fecha_prox_reu':
               return "Fecha de proxima reunión";
               break;
           case 'hora_prox_reu':
               return "Hora proxima reunión";
               break;
           case 'observacion':
               return "ORDEN DEL DIA";
               break;
           case 'desarrollo_orden':
               return "DESARROLLO DEL ORDEN DEL DIA";
               break;
           case 'detalle_asistente':
               return "";
               break;
           case 'detalle_invitado':
               return "";
               break;
           case 'detalle_activida':
               return "";
               break;
           case 'file_reu':
               return "Acta";
               break;
           case 'id_reunion':
               return "Id Reunion";
               break;
           case 'consecutivo':
               return "Consecutivo";
               break;
           case 'creador':
               return "Creador";
               break;
           case 'fecha_creacion':
               return "Fecha Creacion";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_reunion_comite_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_reunion_comite_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_reunion_comite_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_reunion_comite_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'asunto_reunion' == $filtro)
        $this->ValidateField_asunto_reunion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_comite' == $filtro)
        $this->ValidateField_id_comite($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado_reunion' == $filtro)
        $this->ValidateField_estado_reunion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_reunion' == $filtro)
        $this->ValidateField_fecha_reunion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hora_reunion' == $filtro)
        $this->ValidateField_hora_reunion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hora_final' == $filtro)
        $this->ValidateField_hora_final($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_prox_reu' == $filtro)
        $this->ValidateField_fecha_prox_reu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hora_prox_reu' == $filtro)
        $this->ValidateField_hora_prox_reu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion' == $filtro)
        $this->ValidateField_observacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'desarrollo_orden' == $filtro)
        $this->ValidateField_desarrollo_orden($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_asistente' == $filtro)
        $this->ValidateField_detalle_asistente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_invitado' == $filtro)
        $this->ValidateField_detalle_invitado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_activida' == $filtro)
        $this->ValidateField_detalle_activida($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'file_reu' == $filtro)
        $this->ValidateField_file_reu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_reunion' == $filtro)
        $this->ValidateField_id_reunion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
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

    function ValidateField_asunto_reunion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->asunto_reunion = sc_strtoupper($this->asunto_reunion); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['php_cmp_required']['asunto_reunion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['php_cmp_required']['asunto_reunion'] == "on")) 
      { 
          if ($this->asunto_reunion == "")  
          { 
              $Campos_Falta[] =  "Asunto reunión" ; 
              if (!isset($Campos_Erros['asunto_reunion']))
              {
                  $Campos_Erros['asunto_reunion'] = array();
              }
              $Campos_Erros['asunto_reunion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['asunto_reunion']) || !is_array($this->NM_ajax_info['errList']['asunto_reunion']))
                  {
                      $this->NM_ajax_info['errList']['asunto_reunion'] = array();
                  }
                  $this->NM_ajax_info['errList']['asunto_reunion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->asunto_reunion) > 150) 
          { 
              $Campos_Crit .= "Asunto reunión " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['asunto_reunion']))
              {
                  $Campos_Erros['asunto_reunion'] = array();
              }
              $Campos_Erros['asunto_reunion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['asunto_reunion']) || !is_array($this->NM_ajax_info['errList']['asunto_reunion']))
              {
                  $this->NM_ajax_info['errList']['asunto_reunion'] = array();
              }
              $this->NM_ajax_info['errList']['asunto_reunion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_asunto_reunion

    function ValidateField_id_comite(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_comite == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['php_cmp_required']['id_comite']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['php_cmp_required']['id_comite'] == "on"))
      {
          $Campos_Falta[] = "Comité" ; 
          if (!isset($Campos_Erros['id_comite']))
          {
              $Campos_Erros['id_comite'] = array();
          }
          $Campos_Erros['id_comite'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['id_comite']) || !is_array($this->NM_ajax_info['errList']['id_comite']))
          {
              $this->NM_ajax_info['errList']['id_comite'] = array();
          }
          $this->NM_ajax_info['errList']['id_comite'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->id_comite) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']) && !in_array($this->id_comite, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['id_comite']))
              {
                  $Campos_Erros['id_comite'] = array();
              }
              $Campos_Erros['id_comite'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['id_comite']) || !is_array($this->NM_ajax_info['errList']['id_comite']))
              {
                  $this->NM_ajax_info['errList']['id_comite'] = array();
              }
              $this->NM_ajax_info['errList']['id_comite'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_id_comite

    function ValidateField_estado_reunion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estado_reunion == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->estado_reunion == "")  
      { 
          $this->estado_reunion = 0;
          $this->sc_force_zero[] = 'estado_reunion';
      } 
    } // ValidateField_estado_reunion

    function ValidateField_fecha_reunion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_reunion, $this->field_config['fecha_reunion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_reunion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_reunion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_reunion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_reunion']['date_sep']) ; 
          if (trim($this->fecha_reunion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_reunion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de reunión; " ; 
                  if (!isset($Campos_Erros['fecha_reunion']))
                  {
                      $Campos_Erros['fecha_reunion'] = array();
                  }
                  $Campos_Erros['fecha_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_reunion']) || !is_array($this->NM_ajax_info['errList']['fecha_reunion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_reunion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_reunion']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_reunion

    function ValidateField_hora_reunion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_hora($this->hora_reunion, $this->field_config['hora_reunion']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['hora_reunion']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['hora_reunion']['time_sep']) ; 
          if (trim($this->hora_reunion) != "")  
          { 
              if ($teste_validade->Hora($this->hora_reunion, $Format_Hora) == false)  
              { 
                  $Campos_Crit .= "Hora de inicio; " ; 
                  if (!isset($Campos_Erros['hora_reunion']))
                  {
                      $Campos_Erros['hora_reunion'] = array();
                  }
                  $Campos_Erros['hora_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['hora_reunion']) || !is_array($this->NM_ajax_info['errList']['hora_reunion']))
                  {
                      $this->NM_ajax_info['errList']['hora_reunion'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_hora_reunion

    function ValidateField_hora_final(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_hora($this->hora_final, $this->field_config['hora_final']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['hora_final']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['hora_final']['time_sep']) ; 
          if (trim($this->hora_final) != "")  
          { 
              if ($teste_validade->Hora($this->hora_final, $Format_Hora) == false)  
              { 
                  $Campos_Crit .= "Hora de finalización; " ; 
                  if (!isset($Campos_Erros['hora_final']))
                  {
                      $Campos_Erros['hora_final'] = array();
                  }
                  $Campos_Erros['hora_final'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['hora_final']) || !is_array($this->NM_ajax_info['errList']['hora_final']))
                  {
                      $this->NM_ajax_info['errList']['hora_final'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_final'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_hora_final

    function ValidateField_fecha_prox_reu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_prox_reu']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_prox_reu']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_prox_reu']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_prox_reu']['date_sep']) ; 
          if (trim($this->fecha_prox_reu) != "")  
          { 
              if ($teste_validade->Data($this->fecha_prox_reu, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de proxima reunión; " ; 
                  if (!isset($Campos_Erros['fecha_prox_reu']))
                  {
                      $Campos_Erros['fecha_prox_reu'] = array();
                  }
                  $Campos_Erros['fecha_prox_reu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_prox_reu']) || !is_array($this->NM_ajax_info['errList']['fecha_prox_reu']))
                  {
                      $this->NM_ajax_info['errList']['fecha_prox_reu'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_prox_reu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_prox_reu']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_prox_reu

    function ValidateField_hora_prox_reu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_hora($this->hora_prox_reu, $this->field_config['hora_prox_reu']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['hora_prox_reu']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['hora_prox_reu']['time_sep']) ; 
          if (trim($this->hora_prox_reu) != "")  
          { 
              if ($teste_validade->Hora($this->hora_prox_reu, $Format_Hora) == false)  
              { 
                  $Campos_Crit .= "Hora proxima reunión; " ; 
                  if (!isset($Campos_Erros['hora_prox_reu']))
                  {
                      $Campos_Erros['hora_prox_reu'] = array();
                  }
                  $Campos_Erros['hora_prox_reu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['hora_prox_reu']) || !is_array($this->NM_ajax_info['errList']['hora_prox_reu']))
                  {
                      $this->NM_ajax_info['errList']['hora_prox_reu'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_prox_reu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_hora_prox_reu

    function ValidateField_observacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion) > 32767) 
          { 
              $Campos_Crit .= "ORDEN DEL DIA " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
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
    } // ValidateField_observacion

    function ValidateField_desarrollo_orden(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->desarrollo_orden) > 32767) 
          { 
              $Campos_Crit .= "DESARROLLO DEL ORDEN DEL DIA " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['desarrollo_orden']))
              {
                  $Campos_Erros['desarrollo_orden'] = array();
              }
              $Campos_Erros['desarrollo_orden'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['desarrollo_orden']) || !is_array($this->NM_ajax_info['errList']['desarrollo_orden']))
              {
                  $this->NM_ajax_info['errList']['desarrollo_orden'] = array();
              }
              $this->NM_ajax_info['errList']['desarrollo_orden'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_desarrollo_orden

    function ValidateField_detalle_asistente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalle_asistente) != "")  
          { 
          } 
      } 
    } // ValidateField_detalle_asistente

    function ValidateField_detalle_invitado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalle_invitado) != "")  
          { 
          } 
      } 
    } // ValidateField_detalle_invitado

    function ValidateField_detalle_activida(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalle_activida) != "")  
          { 
          } 
      } 
    } // ValidateField_detalle_activida

    function ValidateField_file_reu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->file_reu;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'form_reunion_comite_mob_doc_name.php';
            }
            $this->file_reu = sc_upload_unprotect_chars($this->file_reu);
            $this->file_reu_scfile_name = sc_upload_unprotect_chars($this->file_reu_scfile_name);
            if ("" != $this->file_reu && "S" != $this->file_reu_limpa && !$teste_validade->ArqExtensao($this->file_reu, array('pdf')))
            {
                $Campos_Crit .= "Acta: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['file_reu']))
                {
                    $Campos_Erros['file_reu'] = array();
                }
                $Campos_Erros['file_reu'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['file_reu']) || !is_array($this->NM_ajax_info['errList']['file_reu']))
                {
                    $this->NM_ajax_info['errList']['file_reu'] = array();
                }
                $this->NM_ajax_info['errList']['file_reu'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_file_reu

    function ValidateField_id_reunion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_reunion == "")  
      { 
          $this->id_reunion = 0;
      } 
      nm_limpa_numero($this->id_reunion, $this->field_config['id_reunion']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_reunion != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_reunion) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id Reunion: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_reunion']))
                  {
                      $Campos_Erros['id_reunion'] = array();
                  }
                  $Campos_Erros['id_reunion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_reunion']) || !is_array($this->NM_ajax_info['errList']['id_reunion']))
                  {
                      $this->NM_ajax_info['errList']['id_reunion'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_reunion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_reunion, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Id Reunion; " ; 
                  if (!isset($Campos_Erros['id_reunion']))
                  {
                      $Campos_Erros['id_reunion'] = array();
                  }
                  $Campos_Erros['id_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_reunion']) || !is_array($this->NM_ajax_info['errList']['id_reunion']))
                  {
                      $this->NM_ajax_info['errList']['id_reunion'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_reunion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_reunion
//
//--------------------------------------------------------------------------------------
   function upload_img_doc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros) 
   {
     global $nm_browser;
     if (!empty($Campos_Crit) || !empty($Campos_Falta))
     {
          return;
     }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->file_reu == "none") 
          { 
              $this->file_reu = ""; 
          } 
          if ($this->file_reu != "") 
          { 
              if (is_file($this->file_reu))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_file_reu = $this->file_reu;
                  } 
                  else 
                  { 
                      $arq_file_reu = fopen($this->file_reu, "r") ; 
                      $reg_file_reu = fread($arq_file_reu, filesize($this->file_reu)) ; 
                      fclose($arq_file_reu) ;  
                  } 
                  $this->file_reu =  trim($this->file_reu_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (nm_mkdir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->file_reu_scfile_name, $dir_doc, "file_reu");
                      if (trim($this->file_reu_scfile_name) != $_test_file)
                      {
                          $this->file_reu_scfile_name = $_test_file;
                          $this->file_reu = $_test_file;
                      }
                      $arq_file_reu = fopen($dir_doc . trim($this->file_reu_scfile_name), "w") ; 
                      fwrite($arq_file_reu, $reg_file_reu) ;  
                      fclose($arq_file_reu) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Acta: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                      if (!isset($Campos_Erros['file_reu']))
                      {
                          $Campos_Erros['file_reu'] = array();
                      }
                      $Campos_Erros['file_reu'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      if (!isset($this->NM_ajax_info['errList']['file_reu']) || !is_array($this->NM_ajax_info['errList']['file_reu']))
                      {
                          $this->NM_ajax_info['errList']['file_reu'] = array();
                      }
                      $this->NM_ajax_info['errList']['file_reu'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Acta " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->file_reu = "";
                  if (!isset($Campos_Erros['file_reu']))
                  {
                      $Campos_Erros['file_reu'] = array();
                  }
                  $Campos_Erros['file_reu'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['file_reu']) || !is_array($this->NM_ajax_info['errList']['file_reu']))
                  {
                      $this->NM_ajax_info['errList']['file_reu'] = array();
                  }
                  $this->NM_ajax_info['errList']['file_reu'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->file_reu_salva) && $this->file_reu_limpa != "S")
          {
              $this->file_reu = $this->file_reu_salva;
          }
      } 
      elseif (!empty($this->file_reu_salva) && $this->file_reu_limpa != "S")
      {
          $this->file_reu = $this->file_reu_salva;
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
    $this->nmgp_dados_form['asunto_reunion'] = $this->asunto_reunion;
    $this->nmgp_dados_form['id_comite'] = $this->id_comite;
    $this->nmgp_dados_form['estado_reunion'] = $this->estado_reunion;
    $this->nmgp_dados_form['fecha_reunion'] = (strlen(trim($this->fecha_reunion)) > 19) ? str_replace(".", ":", $this->fecha_reunion) : trim($this->fecha_reunion);
    $this->nmgp_dados_form['hora_reunion'] = (strlen(trim($this->hora_reunion)) > 19) ? str_replace(".", ":", $this->hora_reunion) : trim($this->hora_reunion);
    $this->nmgp_dados_form['hora_final'] = (strlen(trim($this->hora_final)) > 19) ? str_replace(".", ":", $this->hora_final) : trim($this->hora_final);
    $this->nmgp_dados_form['fecha_prox_reu'] = (strlen(trim($this->fecha_prox_reu)) > 19) ? str_replace(".", ":", $this->fecha_prox_reu) : trim($this->fecha_prox_reu);
    $this->nmgp_dados_form['hora_prox_reu'] = (strlen(trim($this->hora_prox_reu)) > 19) ? str_replace(".", ":", $this->hora_prox_reu) : trim($this->hora_prox_reu);
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['desarrollo_orden'] = $this->desarrollo_orden;
    $this->nmgp_dados_form['detalle_asistente'] = $this->detalle_asistente;
    $this->nmgp_dados_form['detalle_invitado'] = $this->detalle_invitado;
    $this->nmgp_dados_form['detalle_activida'] = $this->detalle_activida;
    if (empty($this->file_reu))
    {
        $this->file_reu = $this->nmgp_dados_form['file_reu'];
    }
    $this->nmgp_dados_form['file_reu'] = $this->file_reu;
    $this->nmgp_dados_form['file_reu_limpa'] = $this->file_reu_limpa;
    $this->nmgp_dados_form['id_reunion'] = $this->id_reunion;
    $this->nmgp_dados_form['consecutivo'] = $this->consecutivo;
    $this->nmgp_dados_form['creador'] = $this->creador;
    $this->nmgp_dados_form['fecha_creacion'] = (strlen(trim($this->fecha_creacion)) > 19) ? str_replace(".", ":", $this->fecha_creacion) : trim($this->fecha_creacion);
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_data($this->fecha_reunion, $this->field_config['fecha_reunion']['date_sep']) ; 
      nm_limpa_hora($this->hora_reunion, $this->field_config['hora_reunion']['time_sep']) ; 
      nm_limpa_hora($this->hora_final, $this->field_config['hora_final']['time_sep']) ; 
      nm_limpa_data($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_sep']) ; 
      nm_limpa_hora($this->hora_prox_reu, $this->field_config['hora_prox_reu']['time_sep']) ; 
      nm_limpa_numero($this->id_reunion, $this->field_config['id_reunion']['symbol_grp']) ; 
      nm_limpa_numero($this->consecutivo, $this->field_config['consecutivo']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_sep']) ; 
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
      if ($Nome_Campo == "id_reunion")
      {
          nm_limpa_numero($this->id_reunion, $this->field_config['id_reunion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consecutivo")
      {
          nm_limpa_numero($this->consecutivo, $this->field_config['consecutivo']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_reunion) && 'null' != $this->fecha_reunion) || (!empty($format_fields) && isset($format_fields['fecha_reunion'])))
      {
          nm_volta_data($this->fecha_reunion, $this->field_config['fecha_reunion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_reunion, $this->field_config['fecha_reunion']['date_format'], $this->field_config['fecha_reunion']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_reunion || '' == $this->fecha_reunion)
      {
          $this->fecha_reunion = '';
      }
      if ((!empty($this->hora_reunion) && 'null' != $this->hora_reunion) || (!empty($format_fields) && isset($format_fields['hora_reunion'])))
      {
          nm_volta_hora($this->hora_reunion, $this->field_config['hora_reunion']['date_format']) ; 
          nmgp_Form_Hora($this->hora_reunion, $this->field_config['hora_reunion']['date_format'], $this->field_config['hora_reunion']['time_sep']) ;  
      }
      elseif ('null' == $this->hora_reunion || '' == $this->hora_reunion)
      {
          $this->hora_reunion = '';
      }
      if ((!empty($this->hora_final) && 'null' != $this->hora_final) || (!empty($format_fields) && isset($format_fields['hora_final'])))
      {
          nm_volta_hora($this->hora_final, $this->field_config['hora_final']['date_format']) ; 
          nmgp_Form_Hora($this->hora_final, $this->field_config['hora_final']['date_format'], $this->field_config['hora_final']['time_sep']) ;  
      }
      elseif ('null' == $this->hora_final || '' == $this->hora_final)
      {
          $this->hora_final = '';
      }
      if ((!empty($this->fecha_prox_reu) && 'null' != $this->fecha_prox_reu) || (!empty($format_fields) && isset($format_fields['fecha_prox_reu'])))
      {
          nm_volta_data($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_format'], $this->field_config['fecha_prox_reu']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_prox_reu || '' == $this->fecha_prox_reu)
      {
          $this->fecha_prox_reu = '';
      }
      if ((!empty($this->hora_prox_reu) && 'null' != $this->hora_prox_reu) || (!empty($format_fields) && isset($format_fields['hora_prox_reu'])))
      {
          nm_volta_hora($this->hora_prox_reu, $this->field_config['hora_prox_reu']['date_format']) ; 
          nmgp_Form_Hora($this->hora_prox_reu, $this->field_config['hora_prox_reu']['date_format'], $this->field_config['hora_prox_reu']['time_sep']) ;  
      }
      elseif ('null' == $this->hora_prox_reu || '' == $this->hora_prox_reu)
      {
          $this->hora_prox_reu = '';
      }
      if ('' !== $this->id_reunion || (!empty($format_fields) && isset($format_fields['id_reunion'])))
      {
          nmgp_Form_Num_Val($this->id_reunion, $this->field_config['id_reunion']['symbol_grp'], $this->field_config['id_reunion']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_reunion']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_reunion']['date_format'];
      if ($this->fecha_reunion != "")  
      { 
          nm_conv_data($this->fecha_reunion, $this->field_config['fecha_reunion']['date_format']) ; 
          $this->fecha_reunion_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_reunion_hora = substr($this->fecha_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_reunion_hora = substr($this->fecha_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_reunion_hora = substr($this->fecha_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_reunion_hora = substr($this->fecha_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_reunion_hora = substr($this->fecha_reunion_hora, 0, -4);
          }
      } 
      if ($this->fecha_reunion == "" && $use_null)  
      { 
          $this->fecha_reunion = "null" ; 
      } 
      $this->field_config['fecha_reunion']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['hora_reunion']['date_format'];
      if ($this->hora_reunion != "")  
      { 
          $this->hora_reunion_hora = $this->hora_reunion;
          $this->hora_reunion = "1900-01-01";
          nm_conv_hora($this->hora_reunion_hora, $this->field_config['hora_reunion']['date_format']) ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->hora_reunion_hora = substr($this->hora_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->hora_reunion_hora = substr($this->hora_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->hora_reunion_hora = substr($this->hora_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->hora_reunion_hora = substr($this->hora_reunion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->hora_reunion_hora = substr($this->hora_reunion_hora, 0, -4);
          }
          $this->hora_reunion = $this->hora_reunion_hora;
      } 
      if ($this->hora_reunion == "" && $use_null)  
      { 
          $this->hora_reunion = "null" ; 
      } 
      $this->field_config['hora_reunion']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['hora_final']['date_format'];
      if ($this->hora_final != "")  
      { 
          $this->hora_final_hora = $this->hora_final;
          $this->hora_final = "1900-01-01";
          nm_conv_hora($this->hora_final_hora, $this->field_config['hora_final']['date_format']) ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->hora_final_hora = substr($this->hora_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->hora_final_hora = substr($this->hora_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->hora_final_hora = substr($this->hora_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->hora_final_hora = substr($this->hora_final_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->hora_final_hora = substr($this->hora_final_hora, 0, -4);
          }
          $this->hora_final = $this->hora_final_hora;
      } 
      if ($this->hora_final == "" && $use_null)  
      { 
          $this->hora_final = "null" ; 
      } 
      $this->field_config['hora_final']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_prox_reu']['date_format'];
      if ($this->fecha_prox_reu != "")  
      { 
          nm_conv_data($this->fecha_prox_reu, $this->field_config['fecha_prox_reu']['date_format']) ; 
          $this->fecha_prox_reu_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_prox_reu_hora = substr($this->fecha_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_prox_reu_hora = substr($this->fecha_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_prox_reu_hora = substr($this->fecha_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_prox_reu_hora = substr($this->fecha_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_prox_reu_hora = substr($this->fecha_prox_reu_hora, 0, -4);
          }
      } 
      if ($this->fecha_prox_reu == "" && $use_null)  
      { 
          $this->fecha_prox_reu = "null" ; 
      } 
      $this->field_config['fecha_prox_reu']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['hora_prox_reu']['date_format'];
      if ($this->hora_prox_reu != "")  
      { 
          $this->hora_prox_reu_hora = $this->hora_prox_reu;
          $this->hora_prox_reu = "1900-01-01";
          nm_conv_hora($this->hora_prox_reu_hora, $this->field_config['hora_prox_reu']['date_format']) ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->hora_prox_reu_hora = substr($this->hora_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->hora_prox_reu_hora = substr($this->hora_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->hora_prox_reu_hora = substr($this->hora_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->hora_prox_reu_hora = substr($this->hora_prox_reu_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->hora_prox_reu_hora = substr($this->hora_prox_reu_hora, 0, -4);
          }
          $this->hora_prox_reu = $this->hora_prox_reu_hora;
      } 
      if ($this->hora_prox_reu == "" && $use_null)  
      { 
          $this->hora_prox_reu = "null" ; 
      } 
      $this->field_config['hora_prox_reu']['date_format'] = $guarda_format_hora;
   }
   function nm_conv_data_db($dt_in, $form_in, $form_out, $replaces = array())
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
       nm_conv_form_data($dt_out, $form_in, $form_out, $replaces);
       return $dt_out;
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
          $this->ajax_return_values_asunto_reunion();
          $this->ajax_return_values_id_comite();
          $this->ajax_return_values_estado_reunion();
          $this->ajax_return_values_fecha_reunion();
          $this->ajax_return_values_hora_reunion();
          $this->ajax_return_values_hora_final();
          $this->ajax_return_values_fecha_prox_reu();
          $this->ajax_return_values_hora_prox_reu();
          $this->ajax_return_values_observacion();
          $this->ajax_return_values_desarrollo_orden();
          $this->ajax_return_values_detalle_asistente();
          $this->ajax_return_values_detalle_invitado();
          $this->ajax_return_values_detalle_activida();
          $this->ajax_return_values_file_reu();
          $this->ajax_return_values_id_reunion();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_reunion']['keyVal'] = form_reunion_comite_mob_pack_protect_string($this->nmgp_dados_form['id_reunion']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['foreign_key']['id_reunion'] = $this->nmgp_dados_form['id_reunion'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['where_filter'] = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['where_detal']  = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['foreign_key']['id_reunion'] = $this->nmgp_dados_form['id_reunion'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['where_filter'] = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['where_detal']  = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['foreign_key']['id_reunion'] = $this->nmgp_dados_form['id_reunion'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['where_filter'] = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['where_detal']  = "id_reunion = " . $this->nmgp_dados_form['id_reunion'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- asunto_reunion
   function ajax_return_values_asunto_reunion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("asunto_reunion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->asunto_reunion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['asunto_reunion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_comite
   function ajax_return_values_id_comite($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_comite", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_comite);
              $aLookup = array();
              $this->_tmp_lookup_id_comite = $this->id_comite;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array(); 
}
$aLookup[] = array(form_reunion_comite_mob_pack_protect_string('') => form_reunion_comite_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_reunion = $this->fecha_reunion;
   $old_value_hora_reunion = $this->hora_reunion;
   $old_value_hora_final = $this->hora_final;
   $old_value_fecha_prox_reu = $this->fecha_prox_reu;
   $old_value_hora_prox_reu = $this->hora_prox_reu;
   $old_value_id_reunion = $this->id_reunion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reunion = $this->fecha_reunion;
   $unformatted_value_hora_reunion = $this->hora_reunion;
   $unformatted_value_hora_final = $this->hora_final;
   $unformatted_value_fecha_prox_reu = $this->fecha_prox_reu;
   $unformatted_value_hora_prox_reu = $this->hora_prox_reu;
   $unformatted_value_id_reunion = $this->id_reunion;

   $nm_comando = "SELECT id_comite, nombre  FROM comite_paritario  ORDER BY nombre";

   $this->fecha_reunion = $old_value_fecha_reunion;
   $this->hora_reunion = $old_value_hora_reunion;
   $this->hora_final = $old_value_hora_final;
   $this->fecha_prox_reu = $old_value_fecha_prox_reu;
   $this->hora_prox_reu = $old_value_hora_prox_reu;
   $this->id_reunion = $old_value_id_reunion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_reunion_comite_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_reunion_comite_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'][] = $rs->fields[0];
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
          $sSelComp = "name=\"id_comite\"";
          if (isset($this->NM_ajax_info['select_html']['id_comite']) && !empty($this->NM_ajax_info['select_html']['id_comite']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['id_comite'];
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

                  if ($this->id_comite == $sValue)
                  {
                      $this->_tmp_lookup_id_comite = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['id_comite'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['id_comite']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['id_comite']['valList'][$i] = form_reunion_comite_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_comite']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_comite']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_comite']['labList'] = $aLabel;
          }
   }

          //----- estado_reunion
   function ajax_return_values_estado_reunion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado_reunion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado_reunion);
              $aLookup = array();
              $this->_tmp_lookup_estado_reunion = $this->estado_reunion;

$aLookup[] = array(form_reunion_comite_mob_pack_protect_string('0') => form_reunion_comite_mob_pack_protect_string("SIN CLAUSURAR"));
$aLookup[] = array(form_reunion_comite_mob_pack_protect_string('1') => form_reunion_comite_mob_pack_protect_string("CLAUSURADA"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_estado_reunion'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_estado_reunion'][] = '1';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"estado_reunion\"";
          if (isset($this->NM_ajax_info['select_html']['estado_reunion']) && !empty($this->NM_ajax_info['select_html']['estado_reunion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['estado_reunion'];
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

                  if ($this->estado_reunion == $sValue)
                  {
                      $this->_tmp_lookup_estado_reunion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['estado_reunion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estado_reunion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estado_reunion']['valList'][$i] = form_reunion_comite_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estado_reunion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estado_reunion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estado_reunion']['labList'] = $aLabel;
          }
   }

          //----- fecha_reunion
   function ajax_return_values_fecha_reunion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_reunion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_reunion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_reunion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hora_reunion
   function ajax_return_values_hora_reunion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hora_reunion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hora_reunion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hora_reunion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hora_final
   function ajax_return_values_hora_final($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hora_final", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hora_final);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hora_final'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_prox_reu
   function ajax_return_values_fecha_prox_reu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_prox_reu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_prox_reu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_prox_reu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hora_prox_reu
   function ajax_return_values_hora_prox_reu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hora_prox_reu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hora_prox_reu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hora_prox_reu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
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

          //----- desarrollo_orden
   function ajax_return_values_desarrollo_orden($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("desarrollo_orden", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->desarrollo_orden);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['desarrollo_orden'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- detalle_asistente
   function ajax_return_values_detalle_asistente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_asistente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_asistente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle_asistente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalle_invitado
   function ajax_return_values_detalle_invitado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_invitado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_invitado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle_invitado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalle_activida
   function ajax_return_values_detalle_activida($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_activida", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_activida);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle_activida'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- file_reu
   function ajax_return_values_file_reu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("file_reu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->file_reu);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->file_reu, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_file_reu_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames'][$sTmpFile] = $this->file_reu;
              $tmp_file_file_reu = trim(NM_charset_to_utf8($this->file_reu));
              $tmp_icon_file_reu = '';
              if ('' != $tmp_file_file_reu)
              {
                  $tmp_icon_file_reu = $this->gera_icone($tmp_file_file_reu);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['file_reu'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('0', '" . $sTmpFile . "', 'form_reunion_comite')\">" . $tmp_file_file_reu . "</a>",
               'docIcon' => $tmp_icon_file_reu,
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['file_reu_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- id_reunion
   function ajax_return_values_id_reunion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_reunion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_reunion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_reunion'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['upload_dir'][$fieldName][] = $newName;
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
       $this->NM_ajax_info['btnVars']['var_btn_btn_generar_acta_id_reunion'] = $this->form_encode_input($this->nmgp_dados_form['id_reunion']);
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_asunto_reunion = $this->asunto_reunion;
    $original_desarrollo_orden = $this->desarrollo_orden;
    $original_estado_reunion = $this->estado_reunion;
    $original_fecha_prox_reu = $this->fecha_prox_reu;
    $original_fecha_reunion = $this->fecha_reunion;
    $original_file_reu = $this->file_reu;
    $original_hora_final = $this->hora_final;
    $original_hora_prox_reu = $this->hora_prox_reu;
    $original_hora_reunion = $this->hora_reunion;
    $original_id_comite = $this->id_comite;
    $original_observacion = $this->observacion;
}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                     $this->sc_field_readonly("estado_reunion", 'on');
if($this->estado_reunion  == 1){ 
	$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['cerrar_reunion'] = $this->nmgp_botoes["cerrar_reunion"] = "off";;
	$this->sc_field_readonly("fecha_reunion", 'on');
	$this->sc_field_readonly("hora_reunion", 'on');
	$this->sc_field_readonly("hora_final", 'on');
	$this->sc_field_readonly("fecha_prox_reu", 'on');
	$this->sc_field_readonly("hora_prox_reu", 'on');
	$this->sc_field_readonly("observacion", 'on');
	$this->sc_field_readonly("asunto_reunion", 'on');
	$this->sc_field_readonly("desarrollo_orden", 'on');
	$this->sc_field_readonly("file_reu", 'on');
	$this->sc_field_readonly("id_comite", 'on');
}

if($this->creador  == $this->sc_temp_usr_login){
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "on";;
}else{
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "on";;
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_asunto_reunion != $this->asunto_reunion || (isset($bFlagRead_asunto_reunion) && $bFlagRead_asunto_reunion)))
    {
        $this->ajax_return_values_asunto_reunion(true);
    }
    if (($original_desarrollo_orden != $this->desarrollo_orden || (isset($bFlagRead_desarrollo_orden) && $bFlagRead_desarrollo_orden)))
    {
        $this->ajax_return_values_desarrollo_orden(true);
    }
    if (($original_estado_reunion != $this->estado_reunion || (isset($bFlagRead_estado_reunion) && $bFlagRead_estado_reunion)))
    {
        $this->ajax_return_values_estado_reunion(true);
    }
    if (($original_fecha_prox_reu != $this->fecha_prox_reu || (isset($bFlagRead_fecha_prox_reu) && $bFlagRead_fecha_prox_reu)))
    {
        $this->ajax_return_values_fecha_prox_reu(true);
    }
    if (($original_fecha_reunion != $this->fecha_reunion || (isset($bFlagRead_fecha_reunion) && $bFlagRead_fecha_reunion)))
    {
        $this->ajax_return_values_fecha_reunion(true);
    }
    if (($original_file_reu != $this->file_reu || (isset($bFlagRead_file_reu) && $bFlagRead_file_reu)))
    {
        $this->ajax_return_values_file_reu(true);
    }
    if (($original_hora_final != $this->hora_final || (isset($bFlagRead_hora_final) && $bFlagRead_hora_final)))
    {
        $this->ajax_return_values_hora_final(true);
    }
    if (($original_hora_prox_reu != $this->hora_prox_reu || (isset($bFlagRead_hora_prox_reu) && $bFlagRead_hora_prox_reu)))
    {
        $this->ajax_return_values_hora_prox_reu(true);
    }
    if (($original_hora_reunion != $this->hora_reunion || (isset($bFlagRead_hora_reunion) && $bFlagRead_hora_reunion)))
    {
        $this->ajax_return_values_hora_reunion(true);
    }
    if (($original_id_comite != $this->id_comite || (isset($bFlagRead_id_comite) && $bFlagRead_id_comite)))
    {
        $this->ajax_return_values_id_comite(true);
    }
    if (($original_observacion != $this->observacion || (isset($bFlagRead_observacion) && $bFlagRead_observacion)))
    {
        $this->ajax_return_values_observacion(true);
    }
}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off'; 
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
      $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_comite = $this->id_comite;
}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                     if(!empty($this->id_comite )){
	 
      $nm_select = "SELECT MAX(consecutivo) FROM reunion_comite WHERE id_comite = $this->id_comite "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consec = array();
     if ($this->id_comite != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consec[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->consec = false;
          $this->consec_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$consecu = (!empty($this->consec ) && $this->consec[0][0]) ? $this->consec[0][0] + 1 : 2;
	$this->consecutivo  = $consecu;
}else{
	$this->consecutivo  = 1;
}

$this->fecha_creacion  = date("Y-m-d");
$this->creador  = $this->sc_temp_usr_login;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_comite != $this->id_comite || (isset($bFlagRead_id_comite) && $bFlagRead_id_comite)))
    {
        $this->ajax_return_values_id_comite(true);
    }
}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_comite = $this->id_comite;
}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                     if(!empty($this->id_comite )){
	 
      $nm_select = "SELECT MAX(consecutivo) FROM reunion_comite WHERE id_comite = $this->id_comite "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consec = array();
     if ($this->id_comite != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consec[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->consec = false;
          $this->consec_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$consecu = (!empty($this->consec ) && $this->consec[0][0]) ? $this->consec[0][0] + 1 : 2;
	$this->consecutivo  = $consecu;
}else{
	$this->consecutivo  = 1;
}

$this->creador  = $this->sc_temp_usr_login;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_comite != $this->id_comite || (isset($bFlagRead_id_comite) && $bFlagRead_id_comite)))
    {
        $this->ajax_return_values_id_comite(true);
    }
}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_reunion = $this->id_reunion;
}
                                                                                                      
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      else
      { 
          $nm_select = "SELECT * FROM reunion_actividad WHERE id_reunion = $this->id_reunion "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_actividades = array();
     if ($this->id_reunion != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_actividades[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_actividades = false;
          $this->ds_actividades_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->ds_actividades )){
	for($i=0; $i<count($this->ds_actividades ); $i++){
		$tipo = "TC$this->id_reunion ".trim($this->ds_actividades[$i][0]);
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM calendar WHERE tipo = '$tipo'"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM calendar WHERE tipo = '$tipo'"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM calendar WHERE tipo = '$tipo'"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_calendar = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_calendar[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_calendar = false;
          $this->ds_calendar_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds_calendar )){
			echo "EXISTE";
			
     $nm_select ="DELETE FROM calendar WHERE tipo='$tipo'"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	
		}
	}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_reunion != $this->id_reunion || (isset($bFlagRead_id_reunion) && $bFlagRead_id_reunion)))
    {
        $this->ajax_return_values_id_reunion(true);
    }
}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off'; 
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
      $SC_tem_cmp_update = true; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $salva_opcao = $this->nmgp_opcao; 
      if ($this->sc_evento != "novo" && $this->sc_evento != "incluir") 
      { 
          $this->sc_evento = ""; 
      } 
      if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco && in_array($this->nmgp_opcao, array('excluir', 'incluir', 'alterar')))
      { 
          $this->Db->BeginTrans(); 
          $this->Ini->sc_tem_trans_banco = true; 
      } 
      $NM_val_form['asunto_reunion'] = $this->asunto_reunion;
      $NM_val_form['id_comite'] = $this->id_comite;
      $NM_val_form['estado_reunion'] = $this->estado_reunion;
      $NM_val_form['fecha_reunion'] = $this->fecha_reunion;
      $NM_val_form['hora_reunion'] = $this->hora_reunion;
      $NM_val_form['hora_final'] = $this->hora_final;
      $NM_val_form['fecha_prox_reu'] = $this->fecha_prox_reu;
      $NM_val_form['hora_prox_reu'] = $this->hora_prox_reu;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['desarrollo_orden'] = $this->desarrollo_orden;
      $NM_val_form['detalle_asistente'] = $this->detalle_asistente;
      $NM_val_form['detalle_invitado'] = $this->detalle_invitado;
      $NM_val_form['detalle_activida'] = $this->detalle_activida;
      $NM_val_form['file_reu'] = $this->file_reu;
      $NM_val_form['id_reunion'] = $this->id_reunion;
      $NM_val_form['consecutivo'] = $this->consecutivo;
      $NM_val_form['creador'] = $this->creador;
      $NM_val_form['fecha_creacion'] = $this->fecha_creacion;
      if ($this->id_reunion == "")  
      { 
          $this->id_reunion = 0;
      } 
      if ($this->consecutivo == "")  
      { 
          $this->consecutivo = 0;
          $this->sc_force_zero[] = 'consecutivo';
      } 
      if ($this->estado_reunion == "")  
      { 
          $this->estado_reunion = 0;
          $this->sc_force_zero[] = 'estado_reunion';
      } 
      if ($this->id_comite == "")  
      { 
          $this->id_comite = 0;
          $this->sc_force_zero[] = 'id_comite';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->asunto_reunion_before_qstr = $this->asunto_reunion;
          $this->asunto_reunion = substr($this->Db->qstr($this->asunto_reunion), 1, -1); 
          if ($this->asunto_reunion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->asunto_reunion = "null"; 
              $NM_val_null[] = "asunto_reunion";
          } 
          if ($this->fecha_reunion == "")  
          { 
              $this->fecha_reunion = "null"; 
              $NM_val_null[] = "fecha_reunion";
          } 
          if ($this->hora_reunion == "")  
          { 
              $this->hora_reunion = "null"; 
              $NM_val_null[] = "hora_reunion";
          } 
          if ($this->hora_final == "")  
          { 
              $this->hora_final = "null"; 
              $NM_val_null[] = "hora_final";
          } 
          if ($this->fecha_prox_reu == "")  
          { 
              $this->fecha_prox_reu = "null"; 
              $NM_val_null[] = "fecha_prox_reu";
          } 
          if ($this->hora_prox_reu == "")  
          { 
              $this->hora_prox_reu = "null"; 
              $NM_val_null[] = "hora_prox_reu";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          $this->creador_before_qstr = $this->creador;
          $this->creador = substr($this->Db->qstr($this->creador), 1, -1); 
          if ($this->creador == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->creador = "null"; 
              $NM_val_null[] = "creador";
          } 
          if ($this->fecha_creacion == "")  
          { 
              $this->fecha_creacion = "null"; 
              $NM_val_null[] = "fecha_creacion";
          } 
          $this->file_reu_original_filename = $this->file_reu; 
          $this->file_reu_before_qstr = $this->file_reu;
          $this->file_reu = substr($this->Db->qstr($this->file_reu), 1, -1); 
          if ($this->file_reu == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->file_reu = "null"; 
              $NM_val_null[] = "file_reu";
          } 
          $this->desarrollo_orden_before_qstr = $this->desarrollo_orden;
          $this->desarrollo_orden = substr($this->Db->qstr($this->desarrollo_orden), 1, -1); 
          if ($this->desarrollo_orden == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->desarrollo_orden = "null"; 
              $NM_val_null[] = "desarrollo_orden";
          } 
          $this->detalle_activida_before_qstr = $this->detalle_activida;
          $this->detalle_activida = substr($this->Db->qstr($this->detalle_activida), 1, -1); 
          if ($this->detalle_activida == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_activida = "null"; 
              $NM_val_null[] = "detalle_activida";
          } 
          $this->detalle_asistente_before_qstr = $this->detalle_asistente;
          $this->detalle_asistente = substr($this->Db->qstr($this->detalle_asistente), 1, -1); 
          if ($this->detalle_asistente == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_asistente = "null"; 
              $NM_val_null[] = "detalle_asistente";
          } 
          $this->detalle_invitado_before_qstr = $this->detalle_invitado;
          $this->detalle_invitado = substr($this->Db->qstr($this->detalle_invitado), 1, -1); 
          if ($this->detalle_invitado == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_invitado = "null"; 
              $NM_val_null[] = "detalle_invitado";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_reunion_comite_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = #$this->fecha_reunion#, hora_reunion = #$this->hora_reunion#, hora_final = #$this->hora_final#, fecha_prox_reu = #$this->fecha_prox_reu#, hora_prox_reu = #$this->hora_prox_reu#, observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = EXTEND('$this->fecha_reunion', YEAR TO DAY), hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = EXTEND('$this->fecha_prox_reu', YEAR TO DAY), hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET asunto_reunion = '$this->asunto_reunion', fecha_reunion = " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", hora_reunion = " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", hora_final = " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", fecha_prox_reu = " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", hora_prox_reu = " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", observacion = '$this->observacion', estado_reunion = $this->estado_reunion, id_comite = $this->id_comite, desarrollo_orden = '$this->desarrollo_orden'";  
              } 
              if (isset($NM_val_form['consecutivo']) && $NM_val_form['consecutivo'] != $this->nmgp_dados_select['consecutivo']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " consecutivo = $this->consecutivo"; 
                  $comando_oracle        .= " consecutivo = $this->consecutivo"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['creador']) && $NM_val_form['creador'] != $this->nmgp_dados_select['creador']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " creador = '$this->creador'"; 
                  $comando_oracle        .= " creador = '$this->creador'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_creacion']) && $NM_val_form['fecha_creacion'] != $this->nmgp_dados_select['fecha_creacion']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_creacion = #$this->fecha_creacion#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_creacion = " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_creacion = EXTEND('" . $this->fecha_creacion . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_creacion = " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $temp_cmd_sql = "";
              if ($this->file_reu_limpa == "S") 
              { 
                  $sDirErase     = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['file_reu']);
                  if ($this->file_reu != "null") 
                  { 
                      $this->file_reu = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", file_reu = '" . $this->file_reu . "'"; 
                      $comando_oracle .= ", file_reu = '" . $this->file_reu . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " file_reu = '" . $this->file_reu . "'"; 
                     $comando_oracle .= " file_reu = '" . $this->file_reu . "'"; 
                     $SC_ex_upd_or = true; 
                     $SC_ex_update = true; 
                  } 
                  $this->file_reu = "";
              } 
              else 
              { 
                  if ($this->file_reu != "none" && $this->file_reu != "") 
                  { 
                      $NM_conteudo =  $this->file_reu;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", file_reu = '$NM_conteudo'" ; 
                          $comando_oracle .= ", file_reu = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " file_reu = '$NM_conteudo'" ; 
                          $comando_oracle .= " file_reu = '$NM_conteudo'" ; 
                          $SC_ex_upd_or = true; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "file_reu";
                  }
              } 
              if (!empty($temp_cmd_sql)) 
              { 
                  $comando .= $temp_cmd_sql;
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_reunion = $this->id_reunion ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_reunion = $this->id_reunion ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_reunion = $this->id_reunion ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_reunion = $this->id_reunion ";  
              }  
              else  
              {
                  $comando .= " WHERE id_reunion = $this->id_reunion ";  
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
              if ($SC_ex_update || $SC_tem_cmp_update)
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
                  $rs = $this->Db->Execute($comando);  
                  if ($rs === false) 
                  { 
                      if (FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "MAIL SENT") && FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "WARNING"))
                      {
                          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_updt'], $this->Db->ErrorMsg(), true); 
                          if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                          { 
                              $this->sc_erro_update = $this->Db->ErrorMsg();  
                              $this->NM_rollback_db(); 
                              if ($this->NM_ajax_flag)
                              {
                                  form_reunion_comite_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->file_reu_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['file_reu_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if (!empty($aEraseFiles))
              {
                  foreach ($aEraseFiles as $aEraseData)
                  {
                      $sEraseFile = $aEraseData['dir'] . $aEraseData['file'];
                      if (@is_file($sEraseFile))
                      {
                          @unlink($sEraseFile);
                      }
                  }
              }
          $this->asunto_reunion = $this->asunto_reunion_before_qstr;
          $this->observacion = $this->observacion_before_qstr;
          $this->creador = $this->creador_before_qstr;
          $this->file_reu = $this->file_reu_before_qstr;
          $this->desarrollo_orden = $this->desarrollo_orden_before_qstr;
          $this->detalle_activida = $this->detalle_activida_before_qstr;
          $this->detalle_asistente = $this->detalle_asistente_before_qstr;
          $this->detalle_invitado = $this->detalle_invitado_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_reunion'])) { $this->id_reunion = $NM_val_form['id_reunion']; }
              elseif (isset($this->id_reunion)) { $this->nm_limpa_alfa($this->id_reunion); }
              if     (isset($NM_val_form) && isset($NM_val_form['asunto_reunion'])) { $this->asunto_reunion = $NM_val_form['asunto_reunion']; }
              elseif (isset($this->asunto_reunion)) { $this->nm_limpa_alfa($this->asunto_reunion); }
              if     (isset($NM_val_form) && isset($NM_val_form['observacion'])) { $this->observacion = $NM_val_form['observacion']; }
              elseif (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado_reunion'])) { $this->estado_reunion = $NM_val_form['estado_reunion']; }
              elseif (isset($this->estado_reunion)) { $this->nm_limpa_alfa($this->estado_reunion); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_comite'])) { $this->id_comite = $NM_val_form['id_comite']; }
              elseif (isset($this->id_comite)) { $this->nm_limpa_alfa($this->id_comite); }
              if     (isset($NM_val_form) && isset($NM_val_form['desarrollo_orden'])) { $this->desarrollo_orden = $NM_val_form['desarrollo_orden']; }
              elseif (isset($this->desarrollo_orden)) { $this->nm_limpa_alfa($this->desarrollo_orden); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_activida'])) { $this->detalle_activida = $NM_val_form['detalle_activida']; }
              elseif (isset($this->detalle_activida)) { $this->nm_limpa_alfa($this->detalle_activida); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_asistente'])) { $this->detalle_asistente = $NM_val_form['detalle_asistente']; }
              elseif (isset($this->detalle_asistente)) { $this->nm_limpa_alfa($this->detalle_asistente); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_invitado'])) { $this->detalle_invitado = $NM_val_form['detalle_invitado']; }
              elseif (isset($this->detalle_invitado)) { $this->nm_limpa_alfa($this->detalle_invitado); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $bChange_file_reu = false;
              if (isset($this->file_reu_original_filename) && '' != $this->file_reu_original_filename && $this->file_reu_original_filename != $this->file_reu)
              {
                  $sTmpOrig_file_reu = $this->file_reu;
                  $this->file_reu    = $this->file_reu_original_filename;
                  $bChange_file_reu  = true;
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('asunto_reunion', 'id_comite', 'estado_reunion', 'fecha_reunion', 'hora_reunion', 'hora_final', 'fecha_prox_reu', 'hora_prox_reu', 'observacion', 'desarrollo_orden', 'detalle_asistente', 'detalle_invitado', 'detalle_activida', 'file_reu', 'id_reunion'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if ($bChange_file_reu)
              {
                  $this->file_reu                   = $sTmpOrig_file_reu;
                  $this->file_reu_original_filename = '';
              }

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_reunion, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_reunion_comite_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->file_reu_scfile_name, $dir_file, "file_reu");
              if (trim($this->file_reu_scfile_name) != $_test_file)
              {
                  $this->file_reu_scfile_name = $_test_file;
                  $this->file_reu = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES ('$this->asunto_reunion', #$this->fecha_reunion#, #$this->hora_reunion#, $this->consecutivo, #$this->hora_final#, #$this->fecha_prox_reu#, #$this->hora_prox_reu#, '$this->observacion', '$this->creador', #$this->fecha_creacion#, $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ", $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ", $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ", $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', EXTEND('$this->fecha_reunion', YEAR TO DAY), " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", EXTEND('$this->fecha_prox_reu', YEAR TO DAY), " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', EXTEND('$this->fecha_creacion', YEAR TO DAY), $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ", $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden) VALUES (" . $NM_seq_auto . "'$this->asunto_reunion', " . $this->Ini->date_delim . $this->fecha_reunion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_reunion . $this->Ini->date_delim1 . ", $this->consecutivo, " . $this->Ini->date_delim . $this->hora_final . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prox_reu . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_prox_reu . $this->Ini->date_delim1 . ", '$this->observacion', '$this->creador', " . $this->Ini->date_delim . $this->fecha_creacion . $this->Ini->date_delim1 . ", $this->estado_reunion, $this->id_comite, '$this->file_reu', '$this->desarrollo_orden')"; 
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
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg(), true); 
                      if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                      { 
                          $this->sc_erro_insert = $this->Db->ErrorMsg();  
                          $this->nmgp_opcao     = 'refresh_insert';
                          $this->NM_rollback_db(); 
                          if ($this->NM_ajax_flag)
                          {
                              form_reunion_comite_mob_pack_ajax_response();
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
                          form_reunion_comite_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_reunion =  $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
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
                  $this->id_reunion = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']);
              }

              $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_doc))  
              { 
                  $arq_file_reu = fopen($this->SC_DOC_file_reu, "r") ; 
                  $reg_file_reu = fread($arq_file_reu, filesize($this->SC_DOC_file_reu)) ; 
                  fclose($arq_file_reu) ;  
                  $arq_file_reu = fopen($dir_doc . trim($this->file_reu_scfile_name), "w") ; 
                  fwrite($arq_file_reu, $reg_file_reu) ;  
                  fclose($arq_file_reu) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['btn_generar_acta'] = "on";
              $this->nmgp_botoes['cerrar_reunion'] = "on";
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
          $this->id_reunion = substr($this->Db->qstr($this->id_reunion), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_reunion = " . $this->id_reunion . "";
              $this->form_reunion_actividad_mob->ini_controle();
              if ($this->form_reunion_actividad_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_reunion = " . $this->id_reunion . "";
              $this->form_reunion_asistente_mob->ini_controle();
              if ($this->form_reunion_asistente_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_reunion = " . $this->id_reunion . "";
              $this->form_reunion_invitado_mob->ini_controle();
              if ($this->form_reunion_invitado_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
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
          $aEraseFiles = array();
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_reunion = $this->id_reunion "); 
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
                          form_reunion_comite_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
                  $sDirErase     = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['file_reu']);
              if (!empty($aEraseFiles))
              {
                  foreach ($aEraseFiles as $aEraseData)
                  {
                      $sEraseFile = $aEraseData['dir'] . $aEraseData['file'];
                      if (@is_file($sEraseFile))
                      {
                          @unlink($sEraseFile);
                      }
                  }
              }
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']);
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
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['parms'] = "id_reunion?#?$this->id_reunion?@?"; 
      }
      $this->nmgp_dados_form['file_reu'] = ""; 
      $this->file_reu_limpa = ""; 
      $this->file_reu_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_reunion = substr($this->Db->qstr($this->id_reunion), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_reunion)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_reunion) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_reunion_comite_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] = $qt_geral_reg_form_reunion_comite_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_reunion))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_reunion < $this->id_reunion "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_reunion < $this->id_reunion "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_reunion < $this->id_reunion "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_reunion < $this->id_reunion "; 
              }
              else  
              {
                  $Key_Where = "id_reunion < $this->id_reunion "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_reunion_comite_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] > $qt_geral_reg_form_reunion_comite_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = $qt_geral_reg_form_reunion_comite_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = $qt_geral_reg_form_reunion_comite_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_reunion_comite_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_reunion, asunto_reunion, str_replace (convert(char(10),fecha_reunion,102), '.', '-') + ' ' + convert(char(8),fecha_reunion,20), str_replace (convert(char(10),hora_reunion,102), '.', '-') + ' ' + convert(char(8),hora_reunion,20), consecutivo, str_replace (convert(char(10),hora_final,102), '.', '-') + ' ' + convert(char(8),hora_final,20), str_replace (convert(char(10),fecha_prox_reu,102), '.', '-') + ' ' + convert(char(8),fecha_prox_reu,20), str_replace (convert(char(10),hora_prox_reu,102), '.', '-') + ' ' + convert(char(8),hora_prox_reu,20), observacion, creador, str_replace (convert(char(10),fecha_creacion,102), '.', '-') + ' ' + convert(char(8),fecha_creacion,20), estado_reunion, id_comite, file_reu, desarrollo_orden from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_reunion, asunto_reunion, convert(char(23),fecha_reunion,121), convert(char(23),hora_reunion,121), consecutivo, convert(char(23),hora_final,121), convert(char(23),fecha_prox_reu,121), convert(char(23),hora_prox_reu,121), observacion, creador, convert(char(23),fecha_creacion,121), estado_reunion, id_comite, file_reu, desarrollo_orden from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_reunion, asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_reunion, asunto_reunion, EXTEND(fecha_reunion, YEAR TO DAY), hora_reunion, consecutivo, hora_final, EXTEND(fecha_prox_reu, YEAR TO DAY), hora_prox_reu, observacion, creador, EXTEND(fecha_creacion, YEAR TO DAY), estado_reunion, id_comite, file_reu, desarrollo_orden from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_reunion, asunto_reunion, fecha_reunion, hora_reunion, consecutivo, hora_final, fecha_prox_reu, hora_prox_reu, observacion, creador, fecha_creacion, estado_reunion, id_comite, file_reu, desarrollo_orden from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_reunion = $this->id_reunion"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_reunion = $this->id_reunion"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_reunion = $this->id_reunion"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_reunion = $this->id_reunion"; 
              }  
              else  
              {
                  $aWhere[] = "id_reunion = $this->id_reunion"; 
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
          $sc_order_by = "id_reunion";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['btn_generar_acta'] = $this->nmgp_botoes['btn_generar_acta'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['cerrar_reunion'] = $this->nmgp_botoes['cerrar_reunion'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['btn_generar_acta'] = $this->nmgp_botoes['btn_generar_acta'] = "off";
              $this->NM_ajax_info['buttonDisplay']['cerrar_reunion'] = $this->nmgp_botoes['cerrar_reunion'] = "off";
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
              $this->id_reunion = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_reunion'] = $this->id_reunion;
              $this->asunto_reunion = $rs->fields[1] ; 
              $this->nmgp_dados_select['asunto_reunion'] = $this->asunto_reunion;
              $this->fecha_reunion = $rs->fields[2] ; 
              $this->nmgp_dados_select['fecha_reunion'] = $this->fecha_reunion;
              $this->hora_reunion = $rs->fields[3] ; 
              $this->nmgp_dados_select['hora_reunion'] = $this->hora_reunion;
              $this->consecutivo = $rs->fields[4] ; 
              $this->nmgp_dados_select['consecutivo'] = $this->consecutivo;
              $this->hora_final = $rs->fields[5] ; 
              $this->nmgp_dados_select['hora_final'] = $this->hora_final;
              $this->fecha_prox_reu = $rs->fields[6] ; 
              $this->nmgp_dados_select['fecha_prox_reu'] = $this->fecha_prox_reu;
              $this->hora_prox_reu = $rs->fields[7] ; 
              $this->nmgp_dados_select['hora_prox_reu'] = $this->hora_prox_reu;
              $this->observacion = $rs->fields[8] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->creador = $rs->fields[9] ; 
              $this->nmgp_dados_select['creador'] = $this->creador;
              $this->fecha_creacion = $rs->fields[10] ; 
              $this->nmgp_dados_select['fecha_creacion'] = $this->fecha_creacion;
              $this->estado_reunion = $rs->fields[11] ; 
              $this->nmgp_dados_select['estado_reunion'] = $this->estado_reunion;
              $this->id_comite = $rs->fields[12] ; 
              $this->nmgp_dados_select['id_comite'] = $this->id_comite;
              $this->file_reu = $rs->fields[13] ; 
              $this->nmgp_dados_select['file_reu'] = $this->file_reu;
              $this->desarrollo_orden = $rs->fields[14] ; 
              $this->nmgp_dados_select['desarrollo_orden'] = $this->desarrollo_orden;
              $this->detalle_activida = $rs->fields[15] ; 
              $this->nmgp_dados_select['detalle_activida'] = $this->detalle_activida;
              $this->detalle_asistente = $rs->fields[16] ; 
              $this->nmgp_dados_select['detalle_asistente'] = $this->detalle_asistente;
              $this->detalle_invitado = $rs->fields[17] ; 
              $this->nmgp_dados_select['detalle_invitado'] = $this->detalle_invitado;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_reunion = (string)$this->id_reunion; 
              $this->consecutivo = (string)$this->consecutivo; 
              $this->estado_reunion = (string)$this->estado_reunion; 
              $this->id_comite = (string)$this->id_comite; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['parms'] = "id_reunion?#?$this->id_reunion?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] < $qt_geral_reg_form_reunion_comite_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao']   = '';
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
              $this->id_reunion = "";  
              $this->nmgp_dados_form["id_reunion"] = $this->id_reunion;
              $this->asunto_reunion = "";  
              $this->nmgp_dados_form["asunto_reunion"] = $this->asunto_reunion;
              $this->fecha_reunion = "";  
              $this->fecha_reunion_hora = "" ;  
              $this->nmgp_dados_form["fecha_reunion"] = $this->fecha_reunion;
              $this->hora_reunion = "";  
              $this->hora_reunion_hora = "" ;  
              $this->nmgp_dados_form["hora_reunion"] = $this->hora_reunion;
              $this->consecutivo = "";  
              $this->nmgp_dados_form["consecutivo"] = $this->consecutivo;
              $this->hora_final = "";  
              $this->hora_final_hora = "" ;  
              $this->nmgp_dados_form["hora_final"] = $this->hora_final;
              $this->fecha_prox_reu = "";  
              $this->fecha_prox_reu_hora = "" ;  
              $this->nmgp_dados_form["fecha_prox_reu"] = $this->fecha_prox_reu;
              $this->hora_prox_reu = "";  
              $this->hora_prox_reu_hora = "" ;  
              $this->nmgp_dados_form["hora_prox_reu"] = $this->hora_prox_reu;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->creador = "";  
              $this->nmgp_dados_form["creador"] = $this->creador;
              $this->fecha_creacion = "";  
              $this->fecha_creacion_hora = "" ;  
              $this->nmgp_dados_form["fecha_creacion"] = $this->fecha_creacion;
              $this->estado_reunion = "";  
              $this->nmgp_dados_form["estado_reunion"] = $this->estado_reunion;
              $this->id_comite = "";  
              $this->nmgp_dados_form["id_comite"] = $this->id_comite;
              $this->file_reu = "";  
              $this->file_reu_ul_name = "" ;  
              $this->file_reu_ul_type = "" ;  
              $this->nmgp_dados_form["file_reu"] = $this->file_reu;
              $this->desarrollo_orden = "";  
              $this->nmgp_dados_form["desarrollo_orden"] = $this->desarrollo_orden;
              $this->detalle_activida = "";  
              $this->nmgp_dados_form["detalle_activida"] = $this->detalle_activida;
              $this->detalle_asistente = "";  
              $this->nmgp_dados_form["detalle_asistente"] = $this->detalle_asistente;
              $this->detalle_invitado = "";  
              $this->nmgp_dados_form["detalle_invitado"] = $this->detalle_invitado;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_asistente_mob_script_case_init'] ]['form_reunion_asistente_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_invitado_mob_script_case_init'] ]['form_reunion_invitado_mob']['embutida_parms'] = "id_reunion*scin" . $this->nmgp_dados_form['id_reunion'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['form_reunion_actividad_mob_script_case_init'] ]['form_reunion_actividad_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion < $this->id_reunion" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_reunion = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " where id_reunion > $this->id_reunion" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_reunion = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_reunion = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_reunion) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_reunion = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_reunion'] =  $this->id_reunion;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dados_select'];
           $this->SC_log_arr['fields']['asunto_reunion']['0'] =  $nmgp_dados_select['asunto_reunion'];
           $this->SC_log_arr['fields']['fecha_reunion']['0'] =  $nmgp_dados_select['fecha_reunion'];
           $this->SC_log_arr['fields']['hora_reunion']['0'] =  $nmgp_dados_select['hora_reunion'];
           $this->SC_log_arr['fields']['consecutivo']['0'] =  $nmgp_dados_select['consecutivo'];
           $this->SC_log_arr['fields']['hora_final']['0'] =  $nmgp_dados_select['hora_final'];
           $this->SC_log_arr['fields']['fecha_prox_reu']['0'] =  $nmgp_dados_select['fecha_prox_reu'];
           $this->SC_log_arr['fields']['hora_prox_reu']['0'] =  $nmgp_dados_select['hora_prox_reu'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['creador']['0'] =  $nmgp_dados_select['creador'];
           $this->SC_log_arr['fields']['fecha_creacion']['0'] =  $nmgp_dados_select['fecha_creacion'];
           $this->SC_log_arr['fields']['estado_reunion']['0'] =  $nmgp_dados_select['estado_reunion'];
           $this->SC_log_arr['fields']['id_comite']['0'] =  $nmgp_dados_select['id_comite'];
           $this->SC_log_arr['fields']['file_reu']['0'] =  $nmgp_dados_select['file_reu'];
           $this->SC_log_arr['fields']['desarrollo_orden']['0'] =  $nmgp_dados_select['desarrollo_orden'];
           $this->SC_log_arr['fields']['detalle_activida']['0'] =  $nmgp_dados_select['detalle_activida'];
           $this->SC_log_arr['fields']['detalle_asistente']['0'] =  $nmgp_dados_select['detalle_asistente'];
           $this->SC_log_arr['fields']['detalle_invitado']['0'] =  $nmgp_dados_select['detalle_invitado'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['asunto_reunion']['1'] =  $this->asunto_reunion;
       $this->SC_log_arr['fields']['fecha_reunion']['1'] =  $this->fecha_reunion;
       $this->SC_log_arr['fields']['hora_reunion']['1'] =  $this->hora_reunion;
       $this->SC_log_arr['fields']['consecutivo']['1'] =  $this->consecutivo;
       $this->SC_log_arr['fields']['hora_final']['1'] =  $this->hora_final;
       $this->SC_log_arr['fields']['fecha_prox_reu']['1'] =  $this->fecha_prox_reu;
       $this->SC_log_arr['fields']['hora_prox_reu']['1'] =  $this->hora_prox_reu;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['creador']['1'] =  $this->creador;
       $this->SC_log_arr['fields']['fecha_creacion']['1'] =  $this->fecha_creacion;
       $this->SC_log_arr['fields']['estado_reunion']['1'] =  $this->estado_reunion;
       $this->SC_log_arr['fields']['id_comite']['1'] =  $this->id_comite;
       $this->SC_log_arr['fields']['file_reu']['1'] =  $this->file_reu;
       $this->SC_log_arr['fields']['desarrollo_orden']['1'] =  $this->desarrollo_orden;
       $this->SC_log_arr['fields']['detalle_activida']['1'] =  $this->detalle_activida;
       $this->SC_log_arr['fields']['detalle_asistente']['1'] =  $this->detalle_asistente;
       $this->SC_log_arr['fields']['detalle_invitado']['1'] =  $this->detalle_invitado;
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

// 
 function gera_icone($doc) 
 {
    $cam_icone = "";
    $path =  $this->Ini->root . $this->Ini->path_icones . "/";
    if (is_dir($path))
    {
        $nm_icones = nm_list_icon($path); 
        $nm_tipo = strtolower(substr($doc, strrpos($doc, ".") + 1));
        $nm_tipo = str_replace(array('docx', 'xlsx'), array('doc', 'xls'), $nm_tipo);
        if (isset($nm_icones[$nm_tipo]) && !empty($nm_icones[$nm_tipo]))
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones[$nm_tipo];
        }
        else
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones["default"];
        }
    }
    return $cam_icone;
 } 
//
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';


	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indiceret group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup = false;
          $this->ds_grup_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->ds_grup )){
		$contar=count($this->ds_grup );
		for($g=0;$g<$contar;$g++)
		{
			$grup_cau=$this->ds_grup[$g][0];
			 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo),(select base from 
		tipo_retenciones where id=retegrupo),retefuente_compras,retegrupo from grupo  where idgrupo=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty ($this->ds_grup ))
			{
				$ret=$this->ds_cuentas[0][0]/100;
				$baseret=$this->ds_cuentas[0][1];

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 
										where idcausacion=$indiceret and grupo_art=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrete = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsrete = false;
          $this->dsrete_erro = $this->Db->ErrorMsg();
      } 
;
				$base_gru=$this->dsrete[0][0];



				if($base_gru >= $baseret )
				{
					$total_rete=round($base_gru*$ret);
					$cta_ret=$this->traer_cuenta_puc($this->ds_cuentas[0][2]);
					$observ_final=$observ_rete.' '."Retefuente del ".$this->ds_cuentas[0][0].'%';
					$result_natu=$this->debito_credito($tipo_ret,$total_rete);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecrete,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
												  $sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$subrete,$tipo_asi
												  ,$indiceret,NULL,$this->ds_cuentas[0][3],NULL,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	 
      $nm_select = "select articulo,total from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_art = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_art[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_art = false;
          $this->ds_art_erro = $this->Db->ErrorMsg();
      } 
;
	$contar_art=count($this->ds_art );

	if(!empty($this->ds_art )){
		for($v=0;$v<$contar_art;$v++){
			$art_id=$this->ds_art[$v][0];
			$tot_serv=$this->ds_art[$v][1];

			 
      $nm_select = "select cuenta_contable from detalle_servicos_tmovimiento where id_master =(select id 
			from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_orden_compra where id=$indice_serv) 
			and movimiento=1)  and servicio_art=$art_id and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_serv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

			$serv_cuenta=$this->ds_serv[0][0];


			if($variable_ser==6 and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dsconiva[0][0]);
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dsconiva[0][0]);
				}


			}

			if($variable_ser==25 and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dssiniva[0][0]);
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dssiniva[0][0]);

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				$cta_con=$this->traer_cuenta_puc($serv_cuenta);
				$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
											  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,$tipo_asi_serv,$indice_serv,
											  $comprasiva,NULL,NULL,NULL,NULL,NULL,$valor_base);

			}


		}


	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	 
      $nm_select = "SELECT exento_iva FROM proveedores where idproveedores=(select proveedorid from _tmp_orden_compra 
	where id=$indice)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsiva = false;
          $this->dsiva_erro = $this->Db->ErrorMsg();
      } 
;
	$resuliva=$this->dsiva[0][0]; 

	 
      $nm_select = "select d.grupo_art from _tmp_detalle_orden_compra as d where d.idcausacion=$indice group by d.grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup = false;
          $this->ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
	$contar=count($this->ds_grup );


	for($g=0;$g<$contar;$g++)
	{

		$basegra=0;
		$por_base=0;
		$tipo_grupo=0;
		$valor_iva=0;
		$grup=$this->ds_grup[$g][0];

		 
      $nm_select = "select base_grav_sinflecomp,(select porcentaje from tabla_iva 
			where id=iva_compra),grupo_tipo,iva_compra from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
		$basegra=$this->ds_cuentas[0][0];
		$por_base=$this->ds_cuentas[0][1];
		$tipo_grupo=$this->ds_cuentas[0][2];
		$ivacompras=$this->ds_cuentas[0][3];





		if($variable_case==6 and $por_base > 0)
		{

			if($resuliva==2){

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dsconiva[0][0]);
			}
			else{

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dsconiva[0][0]);
			}


		}

		if($variable_case==25 and $por_base == 0)
		{

			if($resuliva==2){
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dssiniva[0][0]);
			}else{
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dssiniva[0][0]);

			}
		}

		if($por_base > 0){
			$valor_base=0;
		}
		else{
			$valor_base=$valor_iva;
		}

		if($basegra > 0)
		{


			$cta_con=$this->traer_cuenta_puc($basegra);
			$result_natu=$this->debito_credito($tipo_con,$valor_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
										  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
										  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);

		}
		else
		{

			if($tipo_grupo==3)
			{
			$this->servicio_compra($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
								$id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc,
								$fecha_grupo,$indice,$ivacompras);

			}
			else
			{
				$cta_con=$this->traer_cuenta_puc($cta_dafault);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
											  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     


	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indicec group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup = false;
          $this->ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
	$contar=count($this->ds_grup );


	for($g=0;$g<$contar;$g++)
	{
		$grup=$this->ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_grupo),iva_compra  
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
		$iva_comp=$this->ds_cuentas[0][0];


		 
      $nm_select = "select  ROUND(COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
			from _tmp_detalle_orden_compra 	where idcausacion=$indicec and  grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivagru[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivagru = false;
          $this->ds_ivagru_erro = $this->Db->ErrorMsg();
      } 
;
		$tot_iva=$this->ds_ivagru[0][0];
		$base_iva=$this->ds_ivagru[0][1];




		if($iva_comp > 0)
		{


			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			$observ_finalivag=$observ_ivag.' '."IVA del ".$this->ds_cuentas[0][1].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);



		}
		else
		{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);

		}



	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	 
      $nm_select = "select porcentaje,cta_contable,base from tipo_retenciones where id=$id_conceptorete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retetabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retetabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retetabla = false;
          $this->ds_retetabla_erro = $this->Db->ErrorMsg();
      } 
;

	$porcentaje_rete=$this->ds_retetabla[0][0];
	$cta_reteid=$this->ds_retetabla[0][1];
	$base_reteid=$this->ds_retetabla[0][2];

	return array($porcentaje_rete,$cta_reteid,$base_reteid);
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	 
      $nm_select = "select porcentaje,cta_contable from tabla_iva where id=$id_concept"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivatabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivatabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivatabla = false;
          $this->ds_ivatabla_erro = $this->Db->ErrorMsg();
      } 
;

	$porcentaje_iva=$this->ds_ivatabla[0][0];
	$cta_ivaid=$this->ds_ivatabla[0][1];

	return array($porcentaje_iva,$cta_ivaid);
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	
     $nm_select ="UPDATE cuentas_bancarias SET saldo=saldo+$valor_act WHERE id_cuenta=$cuenta_banc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	$total_rete=0;

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$causa group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup = false;
          $this->ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
	$contar=count($this->ds_grup );


	if(!empty ($this->ds_grup ))
	{
		for($g=0;$g<$contar;$g++)
		{
			$grup_cau=$this->ds_grup[$g][0];
			 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo),
			(select base from tipo_retenciones where id=retegrupo) from grupo where idgrupo=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
			$ret=$this->ds_cuentas[0][0]/100;
			$baseret=$this->ds_cuentas[0][1];

			 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$causa and grupo_art=$grup_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrete = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsrete = false;
          $this->dsrete_erro = $this->Db->ErrorMsg();
      } 
;
			$base_gru=$this->dsrete[0][0];


			if($baseret > 0){
				if($base_gru >= $baseret )
					$total_rete=$total_rete+($base_gru*$ret);
			}

		}
	}
	else
	{

		$total_rete=0;
	}


	return $total_rete;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	 
      $nm_select = "select dscto,cod_provee,codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;

	$contador=count($this->ds );

	if(!empty ($this->ds ))
	{
		for($p=0;$p<$contador;$p++){

			$descuento=$this->ds[$p][0];		
			$cod_proveedor=$this->ds[$p][1];		
			$cod_artiprov=$this->ds[$p][2];		


			 
      $nm_select = "select valor,proveedor,cod from lista_precios where proveedor=$cod_prov and cod ='$cod_artiprov' and valor >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsprov = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsprov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsprov = false;
          $this->dsprov_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty ($this->dsprov )){

				$val=$this->dsprov[0][0];	

				$resultado=round(($val*$descuento)/100);


				$this->sc_temp_valor_minimo[$p]=$val-$resultado;

				$this->sc_temp_razon_prov[$p]=$this->dsprov[0][1];

				$this->sc_temp_codigo[$p]=$this->dsprov[0][2];	
			}


		}
	}


	$c= min($this->sc_temp_valor_minimo);

	$clave = array_search($c, $this->sc_temp_valor_minimo); 

	$idp=$this->sc_temp_razon_prov[$clave];	

	$cod_art=$this->sc_temp_codigo[$clave];	

	if($cod_art <> NULL)
	{
		$cod_art=$cod_art;
	}
	else
	{
		 
      $nm_select = "select codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov 
			order by id_artp ASC limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_prim = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_prim[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_prim = false;
          $this->ds_prim_erro = $this->Db->ErrorMsg();
      } 
;
		$cod_art=$this->ds_prim[0][0];
	}

	$this->sc_temp_valor_minimo = "";
	$this->sc_temp_razon_prov =  "";

	$c='';
	$idp='';


	return $cod_art;
if (isset($this->sc_temp_valor_minimo)) { $_SESSION['valor_minimo'] = $this->sc_temp_valor_minimo;}
if (isset($this->sc_temp_razon_prov)) { $_SESSION['razon_prov'] = $this->sc_temp_razon_prov;}
if (isset($this->sc_temp_codigo)) { $_SESSION['codigo'] = $this->sc_temp_codigo;}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
                                                                                                     
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM promociones WHERE id = id_pro) = 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promos_arti = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->promos_arti[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promos_arti = false;
          $this->promos_arti_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->promos_arti )){
			$array_promos = [];
			$array_valores = [];
			foreach($this->promos_arti  as $promo){
				array_push($array_promos,$promo[0]);
				array_push($array_valores,$promo[1]);
			}
			$ids = implode(",",$array_promos);
			
			 
      $nm_select = "SELECT *, IF(INSTR(dias,'$dia')>0,1,0) as valido_hoy, TIME_TO_SEC(TIMEDIFF(hora_final,'$hora_actual')) as tiempo_restante FROM promociones WHERE ( id IN($ids) and INSTR(dias,'$dia') > 0 and ('$fecha_actual' >= fecha_inicio and '$fecha_actual' <= fecha_final) and FIND_IN_SET('$this->sc_temp_usr_centrocostos', sede) > 0 and estado = 1) HAVING tiempo_restante > 0 and valido_hoy = 1 ORDER BY fecha_final, hora_final ASC, tiempo_restante ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promo_infoo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->promo_infoo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promo_infoo = false;
          $this->promo_infoo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->promo_infoo )){
				$array_promociones = [];
				foreach($this->promo_infoo  as $promo_obj){
					$val_porcen = 0;
					 
      $nm_select = "SELECT valor FROM promociones_detalle WHERE id_pro=".$promo_obj[0]." and articulo=$idarti"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_porce_promo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_porce_promo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_porce_promo = false;
          $this->ds_porce_promo_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($this->ds_porce_promo )) ? $this->ds_porce_promo[0][0] : 0;
					$obj_prom = [
						"id" => $promo_obj[0],
						"nombre" => $promo_obj[1],
						"tipo" => $promo_obj[4],
						"valor_tope" => $promo_obj[7],
						"val_porcentaje" => $val_porcen,
						"dias" => $promo_obj[11],
						"fecha_final" => $promo_obj[3],
						"hora_final" => $promo_obj[10]
					];
					array_push($array_promociones,$obj_prom);
				}
				$res["hay_errores"] = false;
				$res["message"] = "El articulo tiene vigente las siguintes promociones";
				$res["promociones_vigentes"] = $array_promociones;
			}else{
				$res["hay_errores"] = false;
				$res["message"] = "No se encontraron promociones vigentes para este articulo";
			}
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	$insert_table_det  = 'asientos_detalles_formularios';      
	$insert_fields_det = array(   
		'maestro_asi' => "'$maestro_det'",
		'idformulario_asi' => "'$formulario_det'",	
		'cuenta_asi' => "'$cuenta_det'",
		'debito_asi' => "'$debito_det'",
		'credito_asi' => "'$credito_det'",

	);


	$insert_sql_det = 'INSERT INTO ' . $insert_table_det
		. ' ('   . implode(', ', array_keys($insert_fields_det))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields_det)) . ')';

	
     $nm_select = $insert_sql_det; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     



	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinvdev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinvdev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinvdev = false;
          $this->dsinvdev_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinvdev ))
	{

		$inv_id_libinternadev=$this->dsinvdev[0][0];
		$cant_antigua_libinternadev=$this->dsinvdev[0][10];
		$valor_antiguo_libinternadev=$this->dsinvdev[0][11];
		$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
		$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev) / 											$cantidades_inv_libinternadev);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinternadev, 																c_saldo=$valor_antiguo_libinternadev,total_saldop=$total_antiguo_libinternadev, 													cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinternadev, total_unidades=$cantidades_inv_libinternadev, 												costo_promedioinv=$costo_promedio_nuevo_libinternadev  WHERE id_inv = $inv_id_libinternadev"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and 										ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC 								LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1dev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1dev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1dev = false;
          $this->dsinv1dev_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1dev ))
		{
			$cant_antigua_libinternadev=0;
			$valor_antiguo_libinternadev=0;
			$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
			$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
			$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

			$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

		$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

		}
		else
		{


			$fultimo_libinternadev=$this->dsinv1dev[0][1];

			if($fultimo_libinternadev<$fec_libinternadev)	
			{		    

				$inv_id_libinternadev=$this->dsinv1dev[0][0];
				$cant_antigua_libinternadev=$this->dsinv1dev[0][10];
				$valor_antiguo_libinternadev=$this->dsinv1dev[0][11];
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

			}
			else
			{

				$cant_antigua_libinternadev=0;
				$valor_antiguo_libinternadev=0;
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);


			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 







			}


		}
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from puc where id_puc=$indice_puc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstraer_ctapuc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstraer_ctapuc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstraer_ctapuc = false;
          $this->dstraer_ctapuc_erro = $this->Db->ErrorMsg();
      } 
;
		$cta_puc_sel=trim($this->dstraer_ctapuc[0][0]);

		return (int)$cta_puc_sel;
	}
	else{
		return 0;
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->lib_ds_form = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->lib_ds_form[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->lib_ds_form = false;
          $this->lib_ds_form_erro = $this->Db->ErrorMsg();
      } 
;
	if(empty($this->lib_ds_form )){
		$res_df["existe"] = false;
		$res_df["nombre"] = "" ;
		$res_df["fuente"] = 0 ;
		$res_df["movimiento"] = 0 ;
		$res_df["num_prefijos"] = 0 ;
		$res_df["num_interfaz"] = 0 ;
	}else{
		$res_df["existe"] = true;
		$res_df["nombre"] = (!empty($this->lib_ds_form[0][0])) ? $this->lib_ds_form[0][1] : "" ;
		$res_df["fuente"] = (!empty($this->lib_ds_form[0][2])) ? $this->lib_ds_form[0][2] : 0 ;
		$res_df["movimiento"] = (!empty($this->lib_ds_form[0][3])) ? $this->lib_ds_form[0][3] : 0 ;
		$res_df["num_prefijos"] = (!empty($this->lib_ds_form[0][4])) ? $this->lib_ds_form[0][4] : 0 ;
		$res_df["num_interfaz"] = (!empty($this->lib_ds_form[0][5])) ? $this->lib_ds_form[0][5] : 0 ;
	}
	return $res_df;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$detalles_form =$this->detalles_formulario($id_formulario);
	$template_alert = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	$mensaje_pref = "";
	$mensaje_int = "";

	if($detalles_form["existe"] == true){

		 
      $nm_select = "SELECT nombre FROM movimientos_inventario WHERE id_mov=".$detalles_form["movimiento"]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->lib_ds_nommov = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->lib_ds_nommov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->lib_ds_nommov = false;
          $this->lib_ds_nommov_erro = $this->Db->ErrorMsg();
      } 
;
		$nom_mov = (!empty($this->lib_ds_nommov[0][0])) ? $this->lib_ds_nommov[0][0] : 0 ;

		if($detalles_form["num_prefijos"] == 0){	
			$mensaje_pref = '<li>NO SE ENCONTRARON TIPOS DE MOVIMIENTOS <strong>(PREFIJOS)</strong> REGISTRADOS, HASTA AHORA SOLO CUENTA CON EL TIPO DE MOVIMIENTO POR DEFECTO <strong>('.$nom_mov.')</strong> CONFIGURADO PARA ESTE FORMULARIO.<li>';
		}

		if($detalles_form["num_interfaz"] == 0){
			$mensaje_int = '<li>NO SE ENCONTRARON INTERFACES CONTABLES CONFIGURADOS PARA ESTE FORMULARIO.</li>';
		}

		if(!empty($mensaje_int) || !empty($mensaje_pref) ){
			echo str_replace("#mensaje#","<ul>".$mensaje_pref."".$mensaje_int."</ul>",$template_alert);
		}

	}else{
		echo str_replace("#mensaje#","<ul><li>ESTE FORMULARIO NO TIENE NINGUNA FUENTE CONTABLE ASIGNADA</li></ul>",$template_alert);
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$insert_table_inv_cpinterno  = 'inv_costopromedio';      
	$insert_fields_inv_cpinterno = array(   
		'fecha' => "'$fecha_inv_cpinterno'",
		'art' => "'$articuloinv_cpinterno'",
		'ccosto' => "'$sedesinv_cpinterno'",
		'cantidad_saldo' => "'$c_antiguo_cpinterno'",
		'c_saldo' => "'$v_antiguo_cpinterno'",	
		'total_saldop' => "'$t_antiguo_cpinterno'",
		'cantidad_nueva' => "'$cantidadinv_cpinterno'",
		'c_nuevo' => "'$costoinv_cpinterno'",
		'total_nuevop' => "'$t_nuevo_cpinterno'",
		'total_unidades' => "'$c_inv_cpinterno'",
		'costo_promedioinv' => "'$cp_cpinterno'",	
		'idinventarioini' => "'$invini_cpinterno'",
		'tipo_contabilidad' => "'$tipo_cont_cpinterno'",	
	);


	$insert_sql_inv_cpinterno = 'INSERT INTO ' . $insert_table_inv_cpinterno
		. ' ('   . implode(', ', array_keys($insert_fields_inv_cpinterno))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields_inv_cpinterno)) . ')';

	
     $nm_select = $insert_sql_inv_cpinterno; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function proceso_inventario_interno($articulo_proc, $fecha_var_proc, $sitio_proc, $tipo_cont_pro_proc){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv_proc = false;
          $this->dsinv_proc_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_proc = count($this->dsinv_proc );



	for($inv_proc=0;$inv_proc<$contar_proc;$inv_proc++)
	{

		$inv_id_proc=$this->dsinv_proc[$inv_proc][0];
		$fec_proc=$this->dsinv_proc[$inv_proc][1];

		 
      $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 							fecha<'$fec_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfecha_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsfecha_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfecha_proc = false;
          $this->dsfecha_proc_erro = $this->Db->ErrorMsg();
      } 
;

		if(empty($this->dsfecha_proc ))
		{
			$cant_antigua_proc=$this->dsinv_proc[$inv_proc][4];
			$valor_antiguo_proc=$this->dsinv_proc[$inv_proc][5];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;



		}
		else
		{	
			$cant_antigua_proc=$this->dsfecha_proc[0][10];
			$valor_antiguo_proc=$this->dsfecha_proc[0][11];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;


		}
		if($cantidades_inv_proc==0)
			$costo_promedio_nuevo_proc=0;
		else
			$costo_promedio_nuevo_proc=(($total_antiguo_proc+$total_nuevo_proc)/$cantidades_inv_proc);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_proc, c_saldo=$valor_antiguo_proc, 									total_saldop=$total_antiguo_proc, cantidad_nueva=$rec_proc, c_nuevo=$costoinser_proc, 												total_nuevop=$total_nuevo_proc,total_unidades=$cantidades_inv_proc, 																costo_promedioinv=$costo_promedio_nuevo_proc  WHERE id_inv = $inv_id_proc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 												$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     



	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv = false;
          $this->dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinv ))
	{

		$inv_id_libinterna=$this->dsinv[0][0];
		$cant_antigua_libinterna=$this->dsinv[0][10];
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna) / 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinterna, 																c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 															cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 														total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 													costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;





	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and 														ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1 = false;
          $this->dsinv1_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1 ))
		{
			$cant_antigua_libinterna=0;
			$valor_antiguo_libinterna=0;
			$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
			$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
			$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

			$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 



		}
		else
		{


			$fultimo_libinterna=$this->dsinv1[0][1];

			if($fultimo_libinterna<$fec_libinterna)	
			{		    

				$inv_id_libinterna=$this->dsinv1[0][0];
				$cant_antigua_libinterna=$this->dsinv1[0][10];
				$valor_antiguo_libinterna=$this->dsinv1[0][11];
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 


			}
			else
			{

				$cant_antigua_libinterna=0;
				$valor_antiguo_libinterna=0;
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);


			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 






			}


		}
	}



$this->proceso_inventario_interno($cauarticulo_libinterna,$fec_libinterna,$sede_libinterna,$tipocontabilidad_libinterna);  

	if($tipocontabilidad_libinterna==1)	
	{
	$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
			existencia_x_cc where articulos =$cant_art_pro and  tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cant_verifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cant_verifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cant_verifica = false;
          $this->ds_cant_verifica_erro = $this->Db->ErrorMsg();
      } 
;

	$cant_total_art=$this->ds_cant_verifica[0][0];

	 
      $nm_select = "select COALESCE(valor_un,0) FROM existencia_x_cc WHERE articulos = $cant_art_pro 
		and tipo_contabilidad=1 order by id_existe DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsult_costo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsult_costo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsult_costo = false;
          $this->dsult_costo_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->dsult_costo )){
		$ultimov=$this->dsult_costo[0][0];
	}
	else{
		$ultimov=0;
	}

	
     $nm_select ="UPDATE articulo SET cantidad=$cant_total_art,ultimo_costo=$ultimov  WHERE idarticulo =$cant_art_pro"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$momento_actual_kardex=date('Y-m-d h:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardex"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscaract = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscaract[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscaract = false;
          $this->dscaract_erro = $this->Db->ErrorMsg();
      } 
;
	$gr=$this->dscaract[0][0];
	$sgr=$this->dscaract[0][1];
	$mar=$this->dscaract[0][2];

	$total_kardex=abs($cant_kardex*$valor_kardex);

	$insert_table_kardex  = 'existencia_x_cc';      
	$insert_fields__kardex = array(   
		'fecha' => "'$momento_actual_kardex'",
		'tipo_mov' => "'$tipo_mov_kardex'",
		'centro_costo' => "'$centro_kardex'",
		'articulos' => "'$art_kardex'",	
		'documento' => "'$docid_kardex'",
		'cantidad' => "'$cant_kardex'",	
		'valor_un' => "'$valor_kardex'",
		'total' => "'$total_kardex'",	
		'factura' => "'$factura_kardex'",
		'fechaopera' => "'$momento_actual_kardex'",	
		'usuario' => "'$usr_kardex'",	
		'matriz' => "'$emp_kardex'",
		'tipo_contabilidad' => "'$tipo_cont_kardex'",	
		'subcentro' => "'$subcentro_kardex'",	
		'observacion' => "'$observacion_kardex'",
		'grupo' => "'$gr'",
		'subgrupo' => "'$sgr'",
		'marca' => "'$mar'",
	);


	$insert_sql__kardex = 'INSERT INTO ' . $insert_table_kardex
		. ' ('   . implode(', ', array_keys($insert_fields__kardex))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields__kardex)) . ')';

	
     $nm_select = $insert_sql__kardex; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	 
      $nm_select = "select id_inv,total_unidades from inv_costopromedio where art=$cauarticulo and ccosto=$sede and 					tipo_contabilidad = $libro_cont order by id_inv DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv = false;
          $this->dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->dsinv ))
	{
		$inv_id=$this->dsinv[0][0];

		 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
				existencia_x_cc where articulos =$cauarticulo and  tipo_contabilidad=$libro_cont and centro_costo=$sede"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cant_cp = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cant_cp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cant_cp = false;
          $this->ds_cant_cp_erro = $this->Db->ErrorMsg();
      } 
;

		$cant_total_art=$this->ds_cant_cp[0][0];

		
     $nm_select ="UPDATE inv_costopromedio SET total_unidades=$cant_total_art WHERE id_inv = $inv_id"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	

	$obj_consecutivo = [];
	$log_errores = "";
	if($pref == null){
		$obj_consecutivo["con_prefijo"] = false;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse = false;
          $this->ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}else{
		$obj_consecutivo["con_prefijo"] = true;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto=$subcen and pref='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse = false;
          $this->ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}

	if(!empty($this->ds_conse )){

		$obj_consecutivo["mov_dinamico"] = $this->ds_conse[0][0];
		$obj_consecutivo["descripcion"] = $this->ds_conse[0][1];
		$obj_consecutivo["fuente_contable"] = $this->ds_conse[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;

		if($pref == null){
			if(!empty($this->ds_conse[0][2])){
				 
      $nm_select = "SELECT consecutivo FROM fuentes_contables WHERE id=".$this->ds_conse[0][2] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consecutivo = false;
          $this->ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
				$obj_consecutivo["conse_actual"] = (int)$this->ds_consecutivo[0][0];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "El movimiento no tiene fuente contable.";
				$obj_consecutivo["estado"] = "error";
			}
		}else{
			$obj_consecutivo["prefijo"] = $pref;
			 
      $nm_select = "SELECT id_pref,consecutivo FROM tipo_formulario_prefijo WHERE(id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve and prefijo='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consecutivo = false;
          $this->ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->ds_consecutivo )){
				$obj_consecutivo["id_pref"] = $this->ds_consecutivo[0][0];
				$obj_consecutivo["conse_actual"] = $this->ds_consecutivo[0][1];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "No se encontró consecutivo para el prefijo $pref";
				$obj_consecutivo["estado"] = "error" ;
			}
		}

	}else{
		$log_errores .= "No se encontró movimiento dinámico. para formulario=$formulario, movinve=$mov_inve, subcen=$subcen";
		$obj_consecutivo["estado"] = "error";
	}

	if($log_errores != ""){
		$obj_consecutivo["errores"] = $log_errores;
	}

	return $obj_consecutivo;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	

	$realizado = false;
	if($objconse != null){
		if($objconse["con_prefijo"] == false){
			$new_conse = $objconse["conse_actual"] + 1;
			
     $nm_select ="UPDATE fuentes_contables SET consecutivo=$new_conse WHERE id=".$objconse["fuente_contable"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}else{
			$new_conse = ($objconse["conse_actual"] + 1);
			
     $nm_select ="UPDATE tipo_formulario_prefijo SET consecutivo=$new_conse WHERE id_pref=".$objconse["id_pref"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->consecutivo_pref = false;
          $this->consecutivo_pref_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->consecutivo_pref )){
		$res_conse["tipo"] = "prefijo";
		$res_conse["prefijo"] = $this->consecutivo_pref[0][0];
		$res_conse["consecutivo"] = $this->consecutivo_pref[0][1];
		$res_conse["fuente"] = (!empty($this->consecutivo_pref[0][4])) ? $this->consecutivo_pref[0][4] : $this->consecutivo_pref[0][2];
		$res_conse["movimiento"] = $this->consecutivo_pref[0][3];
	}else{
		$res_conse = null;
	}
	return $res_conse;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$res_conse = [];
	if($movimiento_lib != 0){
		 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib),mov_inventario FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario_lib and mov_inventario=$movimiento_lib)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->consecutivo_pref = false;
          $this->consecutivo_pref_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->consecutivo_pref[0][0])){
			$res_conse["tipo"] = "prefijo";
			$res_conse["prefijo"] = $this->consecutivo_pref[0][0];
			$res_conse["consecutivo"] = $this->consecutivo_pref[0][1];
			$res_conse["fuente"] = $this->consecutivo_pref[0][2];
			$res_conse["movimiento"] = $this->consecutivo_pref[0][3];
		}
	}else{
		 
      $nm_select = "SELECT (SELECT consecutivo FROM fuentes_contables WHERE id=id_fuente), id_fuente, id_mov FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->consecutivo = false;
          $this->consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->consecutivo )){
			$res_conse["tipo"] = "general";
			$res_conse["consecutivo"] = $this->consecutivo[0][0];
			$res_conse["fuente"] = $this->consecutivo[0][1];
			$res_conse["movimiento"] = $this->consecutivo[0][2];
		}else{
			$res_conse = null;
		}
	}
	return $res_conse;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	if($tipo == "general"){
		$sql_update = "UPDATE fuentes_contables SET consecutivo = $nuevo_id WHERE id=(SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario)";
	}else{
		$sql_update = "UPDATE tipo_formulario_prefijo SET consecutivo = $nuevo_id WHERE (id_formulario=$formulario and prefijo='$fuente_pref')";
	}
	
     $nm_select = $sql_update; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id = 
		(select otros_imp_ventas from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->ds_ivart ))	
	{
		$outiva=$this->ds_ivart[0][0];
	}
	else
	{
		$outiva=0;
	}


	return $outiva;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     


	$insert_table  = 'trazabilidad_seriales';      
	$insert_fields = array(   
		'serial' => "'$cod'",
		'articulo' => "'$art'",
		'fecha_mov' => "'$momento'",
		'usuario' => "'$user'",
		'tipo_mov' => "'$tmov'",
		'nombre_articulo' => "'$nomart'",
		'centro_costo' => "'$centroc'",
		'matriz' => "'$empres'",
		'documento' => "'$numdoc'",
		'observacion' => "'$texto'",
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
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_resolid = false;
          $this->ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_resolid )){

		$conse_actual = $this->ds_resolid[0][5];
		$conse_fin = $this->ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_vence = $this->ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_vence) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $this->ds_resolid[0][6];
		$result_res["conse_final"] = $this->ds_resolid[0][7];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];
		$result_res["resolucion"] = $this->ds_resolid[0][3]." de ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][6]." a ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][7];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	
     $nm_select ="UPDATE factura_parametros SET consecutivo=$newconse WHERE id_factp=$id_resol"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$sql_resol = "select * from factura_parametros where idcentrocosto=$centroc and movimiento in($mov,99)";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_resolid = false;
          $this->ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_resolid )){

		$conse_actual = $this->ds_resolid[0][5];
		$conse_fin = $this->ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_vence = $this->ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_vence) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual > $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["conse_actual"] = $conse_actual = $this->ds_resolid[0][5];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	if($idresol == null){
		$sql_resol = "select * from factura_parametros where idcentrocosto=$centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in#";
	}else{
		$sql_resol = "select * from factura_parametros where idcentrocosto=$centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in# and id_factp <> $idresol";
	}

	if($mov == 99){
		$sql_resol = str_replace("#list_in#","(5,6)",$sql_resol);
	}else{
		$sql_resol = str_replace("#list_in#","($mov,99)",$sql_resol);
	}

	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resol = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resol[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_resol = false;
          $this->ds_resol_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_resol )){

		$pre=$this->ds_resol[0][2];
		$consecutivo=$this->ds_resol[0][5]+1;
		$final=$this->ds_resol[0][7];
		$identifica=$this->ds_resol[0][0];

		if($consecutivo>$final){

			$response = false;

		}else{
			$response = true;
		}

	}else{
		$response = false;
	}

	return $response;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      else
      { 
          $nm_select = "select * from factura_parametros where idcentrocosto=$centro_c and CURDATE()<=fecha_vence and 						movimiento in ($mov,99)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds ))
	{
		$pre=$this->ds[0][2];
		$consecutivo=$this->ds[0][5]+1;
		$final=$this->ds[0][7];
		$identifica=$this->ds[0][0];

		if($consecutivo>$final)
		{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No exite facturación vigente por consecutivo excedido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reunion_comite_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
        form_reunion_comite_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
$pre="";
			$consecutivo="";
		}



	}
	else
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No exite facturación vigente";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reunion_comite_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
        form_reunion_comite_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$this->consecutivo,$identifica);
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$response = false;
	if($mov != null){
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM factura_parametros WHERE (movimiento in($mov,99) and idcentrocosto=$cc)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_valido = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_valido[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_valido = false;
          $this->ds_valido_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->ds_valido )){
			$response = true;
		}
	}
	return $response;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0),(select nombre from articulo where idarticulo=$art_pro) FROM 
			existencia_x_cc where articulos =$art_pro and centro_costo=	$centro_verifica and tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsverifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsverifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsverifica = false;
          $this->dsverifica_erro = $this->Db->ErrorMsg();
      } 
;

	$total_verifica = $this->dsverifica[0][0];
	$nom_verifica= $this->dsverifica[0][1];
	$resultado_ex = array($total_verifica,$nom_verifica);

	return $resultado_ex;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select utilidad,id,automatico from lista_precios_venta where id_articulo=$idproducto and centro_costo=$centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsutil = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsutil[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsutil = false;
          $this->dsutil_erro = $this->Db->ErrorMsg();
      } 
;

	$auto=$this->dsutil[0][2];

	if($auto==1)
	{

		if(!empty ($this->dsutil ))
		{
			$util=$this->dsutil[0][0];
			$identifica=$this->dsutil[0][1];

			$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

			$valor_utilidad=round(($costo_p*$util)/100); 

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 

			
     $nm_select ="UPDATE lista_precios_venta SET valor_venta= $valor_venta  WHERE id = $identifica"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

		else
		{
			$util=0;

			$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

			$valor_utilidad=0;

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$costo_mas_iva=$costo_p+$valor_iva;

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 


			$insert_table  = 'lista_precios_venta';      
			$insert_fields = array(   
				'id_articulo' => "'$idproducto'", 	
				'centro_costo' => "'$centro '",
				'utilidad' => "'$util'",
				'valor_venta' => "'$valor_venta'",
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
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstipocuenta = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstipocuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstipocuenta = false;
          $this->dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;

	$id_reteiva=$this->dstipocuenta[0][3];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retiva = false;
          $this->ds_retiva_erro = $this->Db->ErrorMsg();
      } 
;
		$ret_ivapor=$this->ds_retiva[0][0];
		$ret_baseiva=$this->ds_retiva[0][1];
	}
	else
	{
		$ret_ivapor=0;
	}

	$id_rete=$this->dstipocuenta[0][4];
	 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_rete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ret = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ret[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ret = false;
          $this->ds_ret_erro = $this->Db->ErrorMsg();
      } 
;
	$ret_por=$this->ds_ret[0][0];
	$ret_base=$this->ds_ret[0][1];

	$id_reteica=$this->dstipocuenta[0][5];
	if( $id_reteica > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
		$ret_icapor=$this->ds_retica[0][0];
		$ret_baseica=$this->ds_retica[0][1];
	}
	else{
		$ret_icapor=0;
	}

	$tot_concep=$this->dstipocuenta[0][9];


	if($rx_imp==3)
	{

		if($valor_base>=$ret_baseiva)
		{							
			$riva=($base_iva*$ret_ivapor)/100;


		}

	}


	if($rx_imp==4)
	{
		if($valor_base>=$ret_base)
		{							
			$rfuente=($valor_base*$ret_por)/100;

		}
	}


	if($rx_imp==5)
	{
		if($base_reteica>=$ret_baseica)
		{							
			$rica=($base_reteica*$ret_icapor)/100;

		}

	}



	return array($riva,$rica,$rfuente,$tot_concep);
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	$valor_deb=0;
	$valor_cre=0;
	if($tipodc==1)
	{
		$valor_deb=$valor_func;
		$valor_cre=0;
	}
	else
	{
		$valor_deb=0;
		$valor_cre=$valor_func;
	}
	return array($valor_deb,$valor_cre);		

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
	centro_costo=$centro LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;
	

	$costo_p= (!empty($this->ds ) && !empty($this->ds[0][0])) ? $this->ds[0][0] : 0 ;

	return $costo_p;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     	


	$insert_table1  = 'calendar';      
	$insert_fields1 = array(   
		'title' => "'$titulo'",
		'description' => "'$descripcion'",
		'start_date' => "'$f_inicio'",
		'end_date' => "'$f_final'",
		'autor' => "'$autor'",
		'usuario' => "'$usu'",	
		'recurrence' => "'$recurrencia'",
		'period' => "'$periodo'",
		'tipo' => "'$tipo'",
	);

	$insert_sql1 = 'INSERT INTO ' . $insert_table1
		. ' ('   . implode(', ', array_keys($insert_fields1))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields1)) . ')';

	
     $nm_select = $insert_sql1; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	
	 
      $nm_select = "select porcentaje from tabla_iva where id = 
		(select $iva_tipo from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty ($this->ds_ivart ))	
	{
		$outiva=$this->ds_ivart[0][0];
	}
	else
	{
		$outiva=0;
	}


	return $outiva;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                     
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';

	if($tipo_as==NULL){	

		 
      $nm_select = "SELECT `id_puc` FROM `puc` WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctaas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsctaas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctaas = false;
          $this->dsctaas_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty ($this->dsctaas )){
			$id_puccta=$this->dsctaas[0][0];
		}else{
			$id_puccta=0;}

		$insert_table_as  = 'asientos';      
		$insert_fields_as = array(   
			'fecha_asiento' => "'$fecha_as'",
			'cuenta' => "'$cuenta_cont_as'",
			'observacion' => "'$detalle_as'",
			'debito' => "'$valor_debito_as'",
			'credito' => "'$valor_credito_as'",
			'centro_costo' => "'$centro_as'",
			'tercero' => "'$tercero_as'",
			'consecutivo_tipo_mov' => "'$id_movimiento_as'",
			'tipo_movimiento' => "'$tipomov_as'",
			'fuente_contable' => "'$f_contable_as'",
			'tipo_puc' => "'$tipopuc_as'",
			'subcentro' => "'$subcentro_as'",
			'usuario' => "'$this->sc_temp_usr_login'",
			'valor_iva' => "'$ivapor_as'",
			'valor_rete' => "'$retepor'",
			'por_reteica' => "'$por_ret_ica'",
			'por_reteiva' => "'$por_ret_iva'",
			'por_cree' => "'$por_ret_cree'",
			'por_ica' => "'$por_ica_ing'",
			'bases' => "'$bases_as'",
			'idpuccta' => "'$id_puccta'", 

		);


		$insert_sql_as = 'INSERT INTO ' . $insert_table_as
			. ' ('   . implode(', ', array_keys($insert_fields_as))   . ')'
			. ' VALUES ('    . implode(', ', array_values($insert_fields_as)) . ')';

		
     $nm_select = $insert_sql_as; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
	else{
		$insert_table_det  = 'asientos_detalles_formularios';      
		$insert_fields_det = array(   
			'maestro_asi' => "'$identificacion_as'",
			'idformulario_asi' => "'$tipomov_as'",	
			'cuenta_asi' => "'$cuenta_cont_as'",
			'debito_asi' => "'$valor_debito_as'",
			'credito_asi' => "'$valor_credito_as'",

		);


		$insert_sql_det = 'INSERT INTO ' . $insert_table_det
			. ' ('   . implode(', ', array_keys($insert_fields_det))   . ')'
			. ' VALUES ('    . implode(', ', array_values($insert_fields_det)) . ')';

		
     $nm_select = $insert_sql_det; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reunion_comite_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     
	$long = strlen($nit)-1;
	$digitos = str_split($nit);
	$numerador =0;
	$divisor = 11;
	$primo[0]=3;
	$primo[1]=7;
	$primo[2]=13;
	$primo[3]=17;
	$primo[4]=19;
	$primo[5]=23;
	$primo[6]=29;
	$primo[7]=37;
	$primo[8]=41;
	$primo[9]=43;
	$primo[10]=47;
	$primo[11]=53;
	$primo[12]=59;
	$primo[13]=67;
	$primo[14]=71;


	for ($t=$long;$t>=0;$t--)
	{
		$indi = $long-$t;
		$numerador = $numerador + ($digitos[$t]*$primo[$indi]);
	}

	$residuo = $numerador % $divisor;

	if ($residuo == 0)
	{
		$digitover = 0;
	}
	else
	{
		if ($residuo == 1)
		{
			$digitover = 1;
		}
		else
		{
			$digitover = ($divisor - $residuo);
		}
	}



	return $digitover;

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                     

	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	 
      $nm_select = "select * from smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmtp = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsmtp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmtp = false;
          $this->dsmtp_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsmtp )){

		 
      $nm_select = "select email from sec_users where login ='$correo_usu'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmail = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsmail[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmail = false;
          $this->dsmail_erro = $this->Db->ErrorMsg();
      } 
;


		$mail_smtp_server    =  $this->dsmtp[0][1];
		$mail_smtp_user      =  $this->dsmtp[0][2];
		$mail_smtp_pass      =  $this->dsmtp[0][3];
		$mail_from           =  $this->dsmtp[0][4];
		$mail_to             =  $this->dsmail[0][0];
		$mail_subject		= $asunto;
		$mail_message        = $mensaje; 
		$mail_format         = 'H';                       
		$mail_copies         = $lista[0];                        
		$mail_tp_copies      = 'BCC';                        
		$mail_port           = $this->dsmtp[0][6];
		$mail_tp_connection  = 'S';                       

		if($archivo !== null){
			$mail_attachments 		= array($archivo );                  
			    include_once($this->Ini->path_third . "/swift/swift_required.php");
    $sc_mail_port     = "$mail_port";
    $sc_mail_tp_port  = "$mail_tp_connection";
    $sc_mail_tp_mens  = "$mail_format";
    $sc_mail_tp_copy  = "$mail_tp_copies";
    $this->sc_mail_count = 0;
    $this->sc_mail_erro  = "";
    $this->sc_mail_ok    = true;
    if ($sc_mail_tp_port == "S" || $sc_mail_tp_port == "Y")
    {
        $sc_mail_port = (!empty($sc_mail_port)) ? $sc_mail_port : 465;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'ssl');
    }
    elseif ($sc_mail_tp_port == "T")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 587;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'tls');
    }
    else
    {
        $sc_mail_port = (!empty($sc_mail_port)) ? $sc_mail_port : 25;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port);
    }
    $Con_Mail->setUsername($mail_smtp_user);
    $Con_Mail->setpassword($mail_smtp_pass);
    $Send_Mail = Swift_Mailer::newInstance($Con_Mail);
    if ($sc_mail_tp_mens == "H")
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject);
        $Mens_Mail->setBody(SC_Mail_Image($mail_message, $Mens_Mail))->setContentType("text/html");
    }
    else
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message);
    }
    if (!empty($_SESSION['scriptcase']['charset']))
    {
        $Mens_Mail->setCharset($_SESSION['scriptcase']['charset']);
    }
    $Temp_mail = $mail_attachments;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_attachments);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Mens_Mail->attach(Swift_Attachment::fromPath($NM_dest));
        }
    }
    $Temp_mail = $mail_to;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_to);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            $Mens_Mail->addTo($Arr_addr[0], $Arr_addr[1]);
        }
    }
    $Temp_mail = $mail_copies;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_copies);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            if (strtoupper(substr($sc_mail_tp_copy, 0, 2)) == "CC")
            {
                $Mens_Mail->addCc($Arr_addr[0], $Arr_addr[1]);
            }
            else
            {
                $Mens_Mail->addBcc($Arr_addr[0], $Arr_addr[1]);
            }
        }
    }
    $Arr_addr = SC_Mail_Address($mail_from);
    $Err_mail = array();
    $this->sc_mail_count = $Send_Mail->send($Mens_Mail->setFrom($Arr_addr[0], $Arr_addr[1]), $Err_mail);
    if (!empty($Err_mail))
    {
        $this->sc_mail_erro = $Err_mail;
        $this->sc_mail_ok   = false;
    }
;

		}else{
			    include_once($this->Ini->path_third . "/swift/swift_required.php");
    $sc_mail_port     = "$mail_port";
    $sc_mail_tp_port  = "$mail_tp_connection";
    $sc_mail_tp_mens  = "$mail_format";
    $sc_mail_tp_copy  = "$mail_tp_copies";
    $this->sc_mail_count = 0;
    $this->sc_mail_erro  = "";
    $this->sc_mail_ok    = true;
    if ($sc_mail_tp_port == "S" || $sc_mail_tp_port == "Y")
    {
        $sc_mail_port = (!empty($sc_mail_port)) ? $sc_mail_port : 465;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'ssl');
    }
    elseif ($sc_mail_tp_port == "T")
    {
        $sc_mail_port = !empty($sc_mail_port) ? $sc_mail_port : 587;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port, 'tls');
    }
    else
    {
        $sc_mail_port = (!empty($sc_mail_port)) ? $sc_mail_port : 25;
        $Con_Mail = Swift_SmtpTransport::newInstance($mail_smtp_server, $sc_mail_port);
    }
    $Con_Mail->setUsername($mail_smtp_user);
    $Con_Mail->setpassword($mail_smtp_pass);
    $Send_Mail = Swift_Mailer::newInstance($Con_Mail);
    if ($sc_mail_tp_mens == "H")
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject);
        $Mens_Mail->setBody(SC_Mail_Image($mail_message, $Mens_Mail))->setContentType("text/html");
    }
    else
    {
        $Mens_Mail = Swift_Message::newInstance($mail_subject)->setBody($mail_message);
    }
    if (!empty($_SESSION['scriptcase']['charset']))
    {
        $Mens_Mail->setCharset($_SESSION['scriptcase']['charset']);
    }
    $Temp_mail = $mail_to;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_to);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            $Mens_Mail->addTo($Arr_addr[0], $Arr_addr[1]);
        }
    }
    $Temp_mail = $mail_copies;
    if (!is_array($Temp_mail))
    {
        $Temp_mail = explode(";", $mail_copies);
    }
    foreach ($Temp_mail as $NM_dest)
    {
        if (!empty($NM_dest))
        {
            $Arr_addr = SC_Mail_Address($NM_dest);
            if (strtoupper(substr($sc_mail_tp_copy, 0, 2)) == "CC")
            {
                $Mens_Mail->addCc($Arr_addr[0], $Arr_addr[1]);
            }
            else
            {
                $Mens_Mail->addBcc($Arr_addr[0], $Arr_addr[1]);
            }
        }
    }
    $Arr_addr = SC_Mail_Address($mail_from);
    $Err_mail = array();
    $this->sc_mail_count = $Send_Mail->send($Mens_Mail->setFrom($Arr_addr[0], $Arr_addr[1]), $Err_mail);
    if (!empty($Err_mail))
    {
        $this->sc_mail_erro = $Err_mail;
        $this->sc_mail_ok   = false;
    }
;
		}


		if ($this->sc_mail_ok ){
			$resultado=1;
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= $this->sc_mail_erro ;
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reunion_comite_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = $this->sc_mail_erro ;
 }
;
			$resultado=0;	
		}
	}
	else{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No existen los parametros de correo del sistema";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reunion_comite_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
        form_reunion_comite_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                      
	$xarray = array(0 => "Cero",
					1 => "UN", "DOS", "TRES", "CUATRO", "CINCO", "SEIS", "SIETE", "OCHO", "NUEVE", 
					"DIEZ", "ONCE", "DOCE", "TRECE", "CATORCE", "QUINCE", "DIECISEIS", "DIECISIETE", "DIECIOCHO", "DIECINUEVE", 
					"VEINTI", 30 => "TREINTA", 40 => "CUARENTA", 50 => "CINCUENTA", 60 => "SESENTA", 70 => "SETENTA", 80 => "OCHENTA", 90 => "NOVENTA", 
					100 => "CIENTO", 200 => "DOSCIENTOS", 300 => "TRESCIENTOS", 400 => "CUATROCIENTOS", 500 => "QUINIENTOS", 600 => "SEISCIENTOS", 700 => "SETECIENTOS", 800 => "OCHOCIENTOS", 900 => "NOVECIENTOS"
				   );
	$xcifra = trim($xcifra);
	$xlength = strlen($xcifra);
	$xpos_punto = strpos($xcifra, ".");
	$xaux_int = $xcifra;
	$xdecimales = "00";
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
	if (!($xpos_punto === false))
	{
		if ($xpos_punto == 0)
		{
			$xcifra = "0".$xcifra;
			$xpos_punto = strpos($xcifra, ".");
		}
		$xaux_int = substr($xcifra, 0, $xpos_punto); 
		$xdecimales = substr($xcifra."00", $xpos_punto + 1, 2); 
	}

	$XAUX = str_pad($xaux_int, 18, " ", STR_PAD_LEFT); 
	$xcadena = "";
	for($xz = 0; $xz < 3; $xz++)
	{
		$xaux = substr($XAUX, $xz * 6, 6);
		$xi = 0; $xlimite = 6; 
		$xexit = true; 
		while ($xexit)
		{
			if ($xi == $xlimite) 
			{
				break; 
			}

			$x3digitos = ($xlimite - $xi) * -1; 
			$xaux = substr($xaux, $x3digitos, abs($x3digitos)); 
			for ($xy = 1; $xy < 4; $xy++) 
			{
				switch ($xy) 
				{
					case 1: 
					if (substr($xaux, 0, 3) < 100) 
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 0, 3)]; 
						if ($xseek)
						{
							$xsub =$this->subfijo($xaux); 
							if (substr($xaux, 0, 3) == 100) 
								$xcadena = " ".$xcadena." CIEN ".$xsub;
							else
								$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
							$xy = 3; 
						}
						else 
						{
							$xseek = $xarray[substr($xaux, 0, 1) * 100]; 
							$xcadena = " ".$xcadena." ".$xseek;
						} 
					} 
					break;
					case 2: 
					if (substr($xaux, 1, 2) < 10)
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 1, 2)];
						if ($xseek)
						{
							$xsub =$this->subfijo($xaux);
							if (substr($xaux, 1, 2) == 20)
								$xcadena = " ".$xcadena." VEINTE ".$xsub;
							else
								$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
							$xy = 3;
						}
						else
						{
							$xseek = $xarray[substr($xaux, 1, 1) * 10];
							if (substr($xaux, 1, 1) * 10 == 20)
								$xcadena = " ".$xcadena." ".$xseek;
							else 
								$xcadena = " ".$xcadena." ".$xseek." Y ";
						} 
					} 
					break;
					case 3: 
					if (substr($xaux, 2, 1) < 1) 
					{
					}
					else
					{
						$xseek = $xarray[substr($xaux, 2, 1)]; 
						$xsub =$this->subfijo($xaux);
						$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
					} 
					break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';
		if (substr(trim($xcadena), -5, 5) == "ILLON") 
			$xcadena.= " DE";

		if (substr(trim($xcadena), -7, 7) == "ILLONES") 
			$xcadena.= " DE";

		if (trim($xaux) != "")
		{
			switch ($xz)
			{
				case 0:
				if (trim(substr($XAUX, $xz * 6, 6)) == "1")
					$xcadena.= "UN BILLON ";
				else
					$xcadena.= " BILLONES ";
				break;
				case 1:
				if (trim(substr($XAUX, $xz * 6, 6)) == "1")
					$xcadena.= "UN MILLON ";
				else
					$xcadena.= " MILLONES ";
				break;
				case 2:
				if ($xcifra < 1 )
				{
					$xcadena = "CERO $plural ";
				}
				if ($xcifra >= 1 && $xcifra < 2)
				{
					$xcadena = "UN $sing ";
				}
				if ($xcifra >= 2)
				{
					$xcadena.= " $plural "; 
				}
				break;
			} 
		} 

		$xcadena = str_replace("VEINTI ", "VEINTI", $xcadena); 
		$xcadena = str_replace(" ", " ", $xcadena); 
		$xcadena = str_replace("UN UN", "UN", $xcadena); 
		$xcadena = str_replace(" ", " ", $xcadena); 
		$xcadena = str_replace("BILLON DE MILLONES", "BILLON DE", $xcadena); 
		$xcadena = str_replace("BILLONES DE MILLONES", "BILLONES DE", $xcadena); 
		$xcadena = str_replace("DE UN", "UN", $xcadena); 
	} 
	return trim($xcadena);

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'on';
                                                                                                      
	$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_reunion_comite_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_reunion_comite_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
   if ($this->file_reu != "" && $this->file_reu != "none")   
   { 
       $sTmpExtension = pathinfo($this->file_reu, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_file_reu = 'sc_file_reu_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite']['download_filenames'][$sTmpFile_file_reu] = $this->file_reu;
   } 
        $this->initFormPages();
        include_once("form_reunion_comite_mob_form0.php");
        include_once("form_reunion_comite_mob_form1.php");
        include_once("form_reunion_comite_mob_form2.php");
        include_once("form_reunion_comite_mob_form3.php");
        include_once("form_reunion_comite_mob_form4.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag_asistentes' => '1',
                        'pag_invitados' => '2',
                        'Actividades' => '3',
                        'Pag_evidencia' => '4',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                        ),
                        'pag_asistentes' => array(
                                3 => 'on',
                        ),
                        'pag_invitados' => array(
                                4 => 'on',
                        ),
                        'Actividades' => array(
                                5 => 'on',
                        ),
                        'Pag_evidencia' => array(
                                6 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'pag_asistentes',
                        4 => 'pag_invitados',
                        5 => 'Actividades',
                        6 => 'Pag_evidencia',
                );

                if (!empty($this->Ini->nm_hidden_blocos)) {
                        foreach ($this->Ini->nm_hidden_blocos as $blockNo => $blockStatus) {
                                if ('off' == $blockStatus) {
                                        $this->Ini->nm_page_blocks[ $this->Ini->nm_block_page[$blockNo] ][$blockNo] = 'off';
                                }
                        }
                }

                foreach ($this->Ini->nm_page_blocks as $pageName => $pageBlocks) {
                        $hasDisplayedBlock = false;

                        foreach ($pageBlocks as $blockNo => $blockStatus) {
                                if ('on' == $blockStatus) {
                                        $hasDisplayedBlock = true;
                                }
                        }

                        if (!$hasDisplayedBlock) {
                                $this->Ini->nm_hidden_pages[$pageName] = 'off';
                        }
                }
        } // initFormPages

        function hideFormPages() {
                if (!empty($this->Ini->nm_hidden_pages)) {
?>
<script type="text/javascript">
$(function() {
        scResetPagesDisplay();
<?php
                        foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                                if ('off' == $pageStatus) {
?>
        scHidePage("<?php echo $this->Ini->nm_page_names[$pageName]; ?>");
<?php
                                }
                        }
?>
        scCheckNoPageSelected();
});
</script>
<?php
                }
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['table_refresh'])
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
       if ('calendar' == $sModule)
       {
           if (isset($this->arr_buttons['bcalendario']) && isset($this->arr_buttons['bcalendario']['type']) && 'image' == $this->arr_buttons['bcalendario']['type'])
           {
               $sImage = $this->arr_buttons['bcalendario']['image'];
           }
       }
       elseif ('calculator' == $sModule)
       {
           if (isset($this->arr_buttons['bcalculadora']) && isset($this->arr_buttons['bcalculadora']['type']) && 'image' == $this->arr_buttons['bcalculadora']['type'])
           {
               $sImage = $this->arr_buttons['bcalculadora']['image'];
           }
       }

       return $this->Ini->path_icones . '/' . $sImage;
   } // jqueryIconFile


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['csrf_token'];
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

 function new_date_format($type, $field)
 {
     $new_date_format = '';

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
             $new_date_format .= $date_sep;
         }
         elseif (':' == $char)
         {
             $new_date_format .= $time_sep;
         }
         else
         {
             $new_date_format .= $char;
         }
     }

     $this->field_config[$field]['date_format'] = $new_date_format;
     if ('DH' == $type)
     {
         $new_date_format                                      = explode(';', $new_date_format);
         $this->field_config[$field]['date_format_js']        = $new_date_format[0];
         $this->field_config[$field . '_hora']['date_format'] = $new_date_format[1];
         $this->field_config[$field . '_hora']['time_sep']    = $this->field_config[$field]['time_sep'];
     }
 } // new_date_format

   function Form_lookup_id_comite()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'] = array(); 
    }

   $old_value_fecha_reunion = $this->fecha_reunion;
   $old_value_hora_reunion = $this->hora_reunion;
   $old_value_hora_final = $this->hora_final;
   $old_value_fecha_prox_reu = $this->fecha_prox_reu;
   $old_value_hora_prox_reu = $this->hora_prox_reu;
   $old_value_id_reunion = $this->id_reunion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reunion = $this->fecha_reunion;
   $unformatted_value_hora_reunion = $this->hora_reunion;
   $unformatted_value_hora_final = $this->hora_final;
   $unformatted_value_fecha_prox_reu = $this->fecha_prox_reu;
   $unformatted_value_hora_prox_reu = $this->hora_prox_reu;
   $unformatted_value_id_reunion = $this->id_reunion;

   $nm_comando = "SELECT id_comite, nombre  FROM comite_paritario  ORDER BY nombre";

   $this->fecha_reunion = $old_value_fecha_reunion;
   $this->hora_reunion = $old_value_hora_reunion;
   $this->hora_final = $old_value_hora_final;
   $this->fecha_prox_reu = $old_value_fecha_prox_reu;
   $this->hora_prox_reu = $old_value_hora_prox_reu;
   $this->id_reunion = $old_value_id_reunion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['Lookup_id_comite'][] = $rs->fields[0];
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
   function Form_lookup_estado_reunion()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SIN CLAUSURAR?#?0?#?N?@?";
       $nmgp_def_dados .= "CLAUSURADA?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_reunion_comite_mob_pack_ajax_response();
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
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_reunion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "asunto_reunion", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_reunion", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "hora_reunion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "consecutivo", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "hora_final", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_prox_reu", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "hora_prox_reu", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "creador", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_creacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_estado_reunion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "estado_reunion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_id_comite($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "id_comite", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "file_reu", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "desarrollo_orden", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_reunion_comite_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['total'] = $qt_geral_reg_form_reunion_comite_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_reunion_comite_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_reunion_comite_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_reunion";$nm_numeric[] = "consecutivo";$nm_numeric[] = "estado_reunion";$nm_numeric[] = "id_comite";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_reunion'] = "date";$Nm_datas['hora_reunion'] = "time";$Nm_datas['hora_final'] = "time";$Nm_datas['fecha_prox_reu'] = "date";$Nm_datas['hora_prox_reu'] = "time";$Nm_datas['fecha_creacion'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['SC_sep_date1'];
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
                 $prep .= $nm_aspas . $Cmp . $nm_aspas1;
             }
             $prep .= (empty($prep)) ? $nm_aspas . $nm_aspas1 : "";
             $comando .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $prep . ")";
             return;
         }
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         switch (strtoupper($condicao))
         {
            case "EQ":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_aspas . $campo . $nm_aspas1;
            break;
            case "II":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " like '" . $campo . "%'";
            break;
            case "QP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower ." like '%" . $campo . "%'";
            break;
            case "NP":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower ." not like '%" . $campo . "%'";
            break;
            case "DF":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_aspas . $campo . $nm_aspas1;
            break;
            case "GT":     // 
               $comando        .= " $nome > " . $nm_aspas . $campo . $nm_aspas1;
            break;
            case "GE":     // 
               $comando        .= " $nome >= " . $nm_aspas . $campo . $nm_aspas1;
            break;
            case "LT":     // 
               $comando        .= " $nome < " . $nm_aspas . $campo . $nm_aspas1;
            break;
            case "LE":     // 
               $comando        .= " $nome <= " . $nm_aspas . $campo . $nm_aspas1;
            break;
         }
   }
   function SC_lookup_estado_reunion($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['0'] = "SIN CLAUSURAR";
       $data_look['1'] = "CLAUSURADA";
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
   function SC_lookup_id_comite($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, id_comite FROM comite_paritario WHERE (nombre LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_reunion_comite_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_reunion_comite_mob_fim.php";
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
       $this->NM_ajax_info['redir']['script_case_session'] = session_id();
       if (0 == $tipo)
       {
           $this->NM_ajax_info['redir']['nmgp_url_saida'] = $this->nm_location;
       }
       form_reunion_comite_mob_pack_ajax_response();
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
     <INPUT type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
   </FORM>
   <SCRIPT type="text/javascript">
      bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
      function scLigEditLookupCall()
      {
<?php
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_asistente_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_asistente_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_invitado_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_invitado_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_actividad_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_actividad_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reunion_comite_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_reunion_comite_mob_pack_ajax_response();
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
           $this->NM_ajax_info['redir']['script_case_session'] = session_id();
       }
       form_reunion_comite_mob_pack_ajax_response();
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
       $par_modal = "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_outra_jan=true&nmgp_url_saida=modal&NMSC_modal=ok&";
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
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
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
  <input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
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
           tb_show('', '<?php echo $nm_apl_dest ?>?script_case_init=<?php echo $this->Ini->sc_page; ?>&script_case_session=<?php echo session_id() ?> &nmgp_url_saida=modal&nmgp_parms=<?php echo $this->form_encode_input($nm_apl_parms); ?>&nmgp_outra_jan=true&TB_iframe=true&height=<?php echo $alt_modal; ?>&width=<?php echo $larg_modal; ?>&modal=true', '');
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
    function sc_field_readonly($sField, $sStatus, $iSeq = '')
    {
        if ('on' != $sStatus && 'off' != $sStatus)
        {
            return;
        }

        $sFieldDateTime = '';

        $sFlagVar        = 'bFlagRead_' . $sField;
        $this->$sFlagVar = 'on' == $sStatus;

        $this->nmgp_cmp_readonly[$sField]                = $sStatus;
        $this->NM_ajax_info['readOnly'][$sField . $iSeq] = $sStatus;
        if ('' != $sFieldDateTime)
        {
            $this->NM_ajax_info['readOnly'][$sFieldDateTime . $iSeq] = $sStatus;
        }
    } // sc_field_readonly
}
?>

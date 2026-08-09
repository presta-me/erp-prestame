<?php
//
class gs_form_osteomuscular_mob_apl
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
   var $id_osteomuscular;
   var $consulta;
   var $control;
   var $antecedentes_osteo;
   var $antecedentes_osteo_1;
   var $antecedentes_carga;
   var $antecedentes_carga_1;
   var $antecedentes_otros;
   var $sintomas;
   var $sintomas_1;
   var $sintomas_otros;
   var $fuerza;
   var $fuerza_obs;
   var $sensibilidad;
   var $sensibilidad_obs;
   var $motilidad;
   var $motilidad_obs;
   var $marcha;
   var $marcha_obs;
   var $columna;
   var $columna_obs;
   var $reflejos;
   var $reflejos_obs;
   var $tinel_manos;
   var $tinelmanos_obs;
   var $phanel_manos;
   var $phanelmanos_obs;
   var $filkestein;
   var $filkestein_obs;
   var $hombros;
   var $hombros_obs;
   var $rodillas_cajon;
   var $rodillascajon_obs;
   var $rodillas_bostezo;
   var $rodillasostezo_obs;
   var $lasegue;
   var $lasegue_obs;
   var $resultado_examen;
   var $observaciones;
   var $label_cargas;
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
          if (isset($this->NM_ajax_info['param']['antecedentes_carga']))
          {
              $this->antecedentes_carga = $this->NM_ajax_info['param']['antecedentes_carga'];
          }
          if (isset($this->NM_ajax_info['param']['antecedentes_osteo']))
          {
              $this->antecedentes_osteo = $this->NM_ajax_info['param']['antecedentes_osteo'];
          }
          if (isset($this->NM_ajax_info['param']['antecedentes_otros']))
          {
              $this->antecedentes_otros = $this->NM_ajax_info['param']['antecedentes_otros'];
          }
          if (isset($this->NM_ajax_info['param']['columna']))
          {
              $this->columna = $this->NM_ajax_info['param']['columna'];
          }
          if (isset($this->NM_ajax_info['param']['columna_obs']))
          {
              $this->columna_obs = $this->NM_ajax_info['param']['columna_obs'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['filkestein']))
          {
              $this->filkestein = $this->NM_ajax_info['param']['filkestein'];
          }
          if (isset($this->NM_ajax_info['param']['filkestein_obs']))
          {
              $this->filkestein_obs = $this->NM_ajax_info['param']['filkestein_obs'];
          }
          if (isset($this->NM_ajax_info['param']['fuerza']))
          {
              $this->fuerza = $this->NM_ajax_info['param']['fuerza'];
          }
          if (isset($this->NM_ajax_info['param']['fuerza_obs']))
          {
              $this->fuerza_obs = $this->NM_ajax_info['param']['fuerza_obs'];
          }
          if (isset($this->NM_ajax_info['param']['hombros']))
          {
              $this->hombros = $this->NM_ajax_info['param']['hombros'];
          }
          if (isset($this->NM_ajax_info['param']['hombros_obs']))
          {
              $this->hombros_obs = $this->NM_ajax_info['param']['hombros_obs'];
          }
          if (isset($this->NM_ajax_info['param']['id_osteomuscular']))
          {
              $this->id_osteomuscular = $this->NM_ajax_info['param']['id_osteomuscular'];
          }
          if (isset($this->NM_ajax_info['param']['lasegue']))
          {
              $this->lasegue = $this->NM_ajax_info['param']['lasegue'];
          }
          if (isset($this->NM_ajax_info['param']['lasegue_obs']))
          {
              $this->lasegue_obs = $this->NM_ajax_info['param']['lasegue_obs'];
          }
          if (isset($this->NM_ajax_info['param']['marcha']))
          {
              $this->marcha = $this->NM_ajax_info['param']['marcha'];
          }
          if (isset($this->NM_ajax_info['param']['marcha_obs']))
          {
              $this->marcha_obs = $this->NM_ajax_info['param']['marcha_obs'];
          }
          if (isset($this->NM_ajax_info['param']['motilidad']))
          {
              $this->motilidad = $this->NM_ajax_info['param']['motilidad'];
          }
          if (isset($this->NM_ajax_info['param']['motilidad_obs']))
          {
              $this->motilidad_obs = $this->NM_ajax_info['param']['motilidad_obs'];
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
          if (isset($this->NM_ajax_info['param']['observaciones']))
          {
              $this->observaciones = $this->NM_ajax_info['param']['observaciones'];
          }
          if (isset($this->NM_ajax_info['param']['phanel_manos']))
          {
              $this->phanel_manos = $this->NM_ajax_info['param']['phanel_manos'];
          }
          if (isset($this->NM_ajax_info['param']['phanelmanos_obs']))
          {
              $this->phanelmanos_obs = $this->NM_ajax_info['param']['phanelmanos_obs'];
          }
          if (isset($this->NM_ajax_info['param']['reflejos']))
          {
              $this->reflejos = $this->NM_ajax_info['param']['reflejos'];
          }
          if (isset($this->NM_ajax_info['param']['reflejos_obs']))
          {
              $this->reflejos_obs = $this->NM_ajax_info['param']['reflejos_obs'];
          }
          if (isset($this->NM_ajax_info['param']['resultado_examen']))
          {
              $this->resultado_examen = $this->NM_ajax_info['param']['resultado_examen'];
          }
          if (isset($this->NM_ajax_info['param']['rodillas_bostezo']))
          {
              $this->rodillas_bostezo = $this->NM_ajax_info['param']['rodillas_bostezo'];
          }
          if (isset($this->NM_ajax_info['param']['rodillas_cajon']))
          {
              $this->rodillas_cajon = $this->NM_ajax_info['param']['rodillas_cajon'];
          }
          if (isset($this->NM_ajax_info['param']['rodillascajon_obs']))
          {
              $this->rodillascajon_obs = $this->NM_ajax_info['param']['rodillascajon_obs'];
          }
          if (isset($this->NM_ajax_info['param']['rodillasostezo_obs']))
          {
              $this->rodillasostezo_obs = $this->NM_ajax_info['param']['rodillasostezo_obs'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sensibilidad']))
          {
              $this->sensibilidad = $this->NM_ajax_info['param']['sensibilidad'];
          }
          if (isset($this->NM_ajax_info['param']['sensibilidad_obs']))
          {
              $this->sensibilidad_obs = $this->NM_ajax_info['param']['sensibilidad_obs'];
          }
          if (isset($this->NM_ajax_info['param']['sintomas']))
          {
              $this->sintomas = $this->NM_ajax_info['param']['sintomas'];
          }
          if (isset($this->NM_ajax_info['param']['sintomas_otros']))
          {
              $this->sintomas_otros = $this->NM_ajax_info['param']['sintomas_otros'];
          }
          if (isset($this->NM_ajax_info['param']['tinel_manos']))
          {
              $this->tinel_manos = $this->NM_ajax_info['param']['tinel_manos'];
          }
          if (isset($this->NM_ajax_info['param']['tinelmanos_obs']))
          {
              $this->tinelmanos_obs = $this->NM_ajax_info['param']['tinelmanos_obs'];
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
      if (isset($this->nombre_p) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nombre_p'] = $this->nombre_p;
      }
      if (isset($this->var_paciente) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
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
      if (isset($_POST["nombre_p"]) && isset($this->nombre_p)) 
      {
          $_SESSION['nombre_p'] = $this->nombre_p;
      }
      if (isset($_POST["var_paciente"]) && isset($this->var_paciente)) 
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
      if (isset($_GET["nombre_p"]) && isset($this->nombre_p)) 
      {
          $_SESSION['nombre_p'] = $this->nombre_p;
      }
      if (isset($_GET["var_paciente"]) && isset($this->var_paciente)) 
      {
          $_SESSION['var_paciente'] = $this->var_paciente;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_form_osteomuscular_mob($cadapar[1]);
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
          if (isset($this->nombre_p)) 
          {
              $_SESSION['nombre_p'] = $this->nombre_p;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->var_consulta)) 
          {
              $_SESSION['var_consulta'] = $this->var_consulta;
          }
          if (isset($this->var_control)) 
          {
              $_SESSION['var_control'] = $this->var_control;
          }
          if (isset($this->nombre_p)) 
          {
              $_SESSION['nombre_p'] = $this->nombre_p;
          }
          if (isset($this->var_paciente)) 
          {
              $_SESSION['var_paciente'] = $this->var_paciente;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_form_osteomuscular_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_form_osteomuscular_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_osteomuscular_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_osteomuscular_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_osteomuscular_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_osteomuscular_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_form_osteomuscular_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_osteomuscular_mob']['label'] = "" . $_SESSION['nombre_p'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_form_osteomuscular_mob")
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


      $this->arr_buttons['anexo_osteo']['hint']             = "";
      $this->arr_buttons['anexo_osteo']['type']             = "button";
      $this->arr_buttons['anexo_osteo']['value']            = "Ver Anexo";
      $this->arr_buttons['anexo_osteo']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['anexo_osteo']['display_position'] = "text_right";
      $this->arr_buttons['anexo_osteo']['style']            = "default";
      $this->arr_buttons['anexo_osteo']['image']            = "";
      $this->arr_buttons['anexo_osteo']['has_fa']            = "true";
      $this->arr_buttons['anexo_osteo']['fontawesomeicon']            = "far fa-file-alt";

      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'fontawesomeicon'  => "",
          'has_fa'           => true,
          'content_icons'    => false,
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['gs_form_osteomuscular_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_form_osteomuscular_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "on";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      $this->nmgp_botoes['anexo_osteo'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_orig'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_pesq'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_osteomuscular_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_osteomuscular_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_osteomuscular_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form'];
          if (!isset($this->id_osteomuscular)){$this->id_osteomuscular = $this->nmgp_dados_form['id_osteomuscular'];} 
          if (!isset($this->consulta)){$this->consulta = $this->nmgp_dados_form['consulta'];} 
          if (!isset($this->control)){$this->control = $this->nmgp_dados_form['control'];} 
          if (!isset($this->label_cargas)){$this->label_cargas = $this->nmgp_dados_form['label_cargas'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_form_osteomuscular_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'gs_form_osteomuscular_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_form_osteomuscular_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_form_osteomuscular/gs_form_osteomuscular_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_form_osteomuscular_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_form_osteomuscular_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao']))
         { 
             if ($this->id_osteomuscular != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_osteomuscular_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['anexo_osteo'] = "on";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['anexo_osteo'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['botoes']['anexo_osteo'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form'];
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
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_nombre_p)) {$this->sc_temp_nombre_p = (isset($_SESSION['nombre_p'])) ? $_SESSION['nombre_p'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
  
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


$_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro']='off';
$local_paciente = $this->sc_temp_var_paciente;
$this->sc_temp_nombre_p = $this->nombre_paciente($local_paciente);



if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_nombre_p)) { $_SESSION['nombre_p'] = $this->sc_temp_nombre_p;}
$_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->antecedentes_osteo)) { $this->nm_limpa_alfa($this->antecedentes_osteo); }
      if (isset($this->antecedentes_carga)) { $this->nm_limpa_alfa($this->antecedentes_carga); }
      if (isset($this->antecedentes_otros)) { $this->nm_limpa_alfa($this->antecedentes_otros); }
      if (isset($this->sintomas)) { $this->nm_limpa_alfa($this->sintomas); }
      if (isset($this->sintomas_otros)) { $this->nm_limpa_alfa($this->sintomas_otros); }
      if (isset($this->fuerza)) { $this->nm_limpa_alfa($this->fuerza); }
      if (isset($this->fuerza_obs)) { $this->nm_limpa_alfa($this->fuerza_obs); }
      if (isset($this->sensibilidad)) { $this->nm_limpa_alfa($this->sensibilidad); }
      if (isset($this->sensibilidad_obs)) { $this->nm_limpa_alfa($this->sensibilidad_obs); }
      if (isset($this->motilidad)) { $this->nm_limpa_alfa($this->motilidad); }
      if (isset($this->motilidad_obs)) { $this->nm_limpa_alfa($this->motilidad_obs); }
      if (isset($this->marcha)) { $this->nm_limpa_alfa($this->marcha); }
      if (isset($this->marcha_obs)) { $this->nm_limpa_alfa($this->marcha_obs); }
      if (isset($this->columna)) { $this->nm_limpa_alfa($this->columna); }
      if (isset($this->columna_obs)) { $this->nm_limpa_alfa($this->columna_obs); }
      if (isset($this->reflejos)) { $this->nm_limpa_alfa($this->reflejos); }
      if (isset($this->reflejos_obs)) { $this->nm_limpa_alfa($this->reflejos_obs); }
      if (isset($this->tinel_manos)) { $this->nm_limpa_alfa($this->tinel_manos); }
      if (isset($this->tinelmanos_obs)) { $this->nm_limpa_alfa($this->tinelmanos_obs); }
      if (isset($this->phanel_manos)) { $this->nm_limpa_alfa($this->phanel_manos); }
      if (isset($this->phanelmanos_obs)) { $this->nm_limpa_alfa($this->phanelmanos_obs); }
      if (isset($this->filkestein)) { $this->nm_limpa_alfa($this->filkestein); }
      if (isset($this->filkestein_obs)) { $this->nm_limpa_alfa($this->filkestein_obs); }
      if (isset($this->hombros)) { $this->nm_limpa_alfa($this->hombros); }
      if (isset($this->hombros_obs)) { $this->nm_limpa_alfa($this->hombros_obs); }
      if (isset($this->rodillas_cajon)) { $this->nm_limpa_alfa($this->rodillas_cajon); }
      if (isset($this->rodillascajon_obs)) { $this->nm_limpa_alfa($this->rodillascajon_obs); }
      if (isset($this->rodillas_bostezo)) { $this->nm_limpa_alfa($this->rodillas_bostezo); }
      if (isset($this->rodillasostezo_obs)) { $this->nm_limpa_alfa($this->rodillasostezo_obs); }
      if (isset($this->lasegue)) { $this->nm_limpa_alfa($this->lasegue); }
      if (isset($this->lasegue_obs)) { $this->nm_limpa_alfa($this->lasegue_obs); }
      if (isset($this->resultado_examen)) { $this->nm_limpa_alfa($this->resultado_examen); }
      if (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_osteomuscular
      $this->field_config['id_osteomuscular']               = array();
      $this->field_config['id_osteomuscular']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_osteomuscular']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_osteomuscular']['symbol_dec'] = '';
      $this->field_config['id_osteomuscular']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_osteomuscular']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consulta
      $this->field_config['consulta']               = array();
      $this->field_config['consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consulta']['symbol_dec'] = '';
      $this->field_config['consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- control
      $this->field_config['control']               = array();
      $this->field_config['control']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['control']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['control']['symbol_dec'] = '';
      $this->field_config['control']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['control']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();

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
         $this->label_cargas = "Manipulación de Cargas";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_antecedentes_osteo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antecedentes_osteo');
          }
          if ('validate_antecedentes_carga' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antecedentes_carga');
          }
          if ('validate_antecedentes_otros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antecedentes_otros');
          }
          if ('validate_sintomas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sintomas');
          }
          if ('validate_sintomas_otros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sintomas_otros');
          }
          if ('validate_fuerza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fuerza');
          }
          if ('validate_fuerza_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fuerza_obs');
          }
          if ('validate_sensibilidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sensibilidad');
          }
          if ('validate_sensibilidad_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sensibilidad_obs');
          }
          if ('validate_motilidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'motilidad');
          }
          if ('validate_motilidad_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'motilidad_obs');
          }
          if ('validate_marcha' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'marcha');
          }
          if ('validate_marcha_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'marcha_obs');
          }
          if ('validate_columna' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'columna');
          }
          if ('validate_columna_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'columna_obs');
          }
          if ('validate_reflejos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reflejos');
          }
          if ('validate_reflejos_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reflejos_obs');
          }
          if ('validate_tinel_manos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tinel_manos');
          }
          if ('validate_tinelmanos_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tinelmanos_obs');
          }
          if ('validate_phanel_manos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'phanel_manos');
          }
          if ('validate_phanelmanos_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'phanelmanos_obs');
          }
          if ('validate_filkestein' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'filkestein');
          }
          if ('validate_filkestein_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'filkestein_obs');
          }
          if ('validate_hombros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hombros');
          }
          if ('validate_hombros_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hombros_obs');
          }
          if ('validate_rodillas_cajon' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rodillas_cajon');
          }
          if ('validate_rodillascajon_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rodillascajon_obs');
          }
          if ('validate_rodillas_bostezo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rodillas_bostezo');
          }
          if ('validate_rodillasostezo_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rodillasostezo_obs');
          }
          if ('validate_lasegue' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lasegue');
          }
          if ('validate_lasegue_obs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lasegue_obs');
          }
          if ('validate_resultado_examen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resultado_examen');
          }
          if ('validate_observaciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observaciones');
          }
          gs_form_osteomuscular_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->antecedentes_osteo))
          {
              $x = 0; 
              $this->antecedentes_osteo_1 = $this->antecedentes_osteo;
              $this->antecedentes_osteo = ""; 
              if ($this->antecedentes_osteo_1 != "") 
              { 
                  foreach ($this->antecedentes_osteo_1 as $dados_antecedentes_osteo_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->antecedentes_osteo .= ";";
                      } 
                      $this->antecedentes_osteo .= $dados_antecedentes_osteo_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->antecedentes_carga))
          {
              $x = 0; 
              $this->antecedentes_carga_1 = $this->antecedentes_carga;
              $this->antecedentes_carga = ""; 
              if ($this->antecedentes_carga_1 != "") 
              { 
                  foreach ($this->antecedentes_carga_1 as $dados_antecedentes_carga_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->antecedentes_carga .= ";";
                      } 
                      $this->antecedentes_carga .= $dados_antecedentes_carga_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->sintomas))
          {
              $x = 0; 
              $this->sintomas_1 = $this->sintomas;
              $this->sintomas = ""; 
              if ($this->sintomas_1 != "") 
              { 
                  foreach ($this->sintomas_1 as $dados_sintomas_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->sintomas .= ";";
                      } 
                      $this->sintomas .= $dados_sintomas_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              gs_form_osteomuscular_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_form_osteomuscular_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          gs_form_osteomuscular_mob_pack_ajax_response();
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
          gs_form_osteomuscular_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_form_osteomuscular_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("[nombre_p]") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_form_osteomuscular_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_form_osteomuscular_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_form_osteomuscular_mob.php" target="_self" style="display: none"> 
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
           case 'antecedentes_osteo':
               return "";
               break;
           case 'antecedentes_carga':
               return "Manipulación de Cargas";
               break;
           case 'antecedentes_otros':
               return "Otros Antecedentes";
               break;
           case 'sintomas':
               return "";
               break;
           case 'sintomas_otros':
               return "Otros Síntomas";
               break;
           case 'fuerza':
               return "Fuerza";
               break;
           case 'fuerza_obs':
               return "";
               break;
           case 'sensibilidad':
               return "Sensibilidad";
               break;
           case 'sensibilidad_obs':
               return "";
               break;
           case 'motilidad':
               return "Motilidad";
               break;
           case 'motilidad_obs':
               return "";
               break;
           case 'marcha':
               return "Marcha";
               break;
           case 'marcha_obs':
               return "";
               break;
           case 'columna':
               return "Columna Vertebral";
               break;
           case 'columna_obs':
               return "";
               break;
           case 'reflejos':
               return "Reflejos OT";
               break;
           case 'reflejos_obs':
               return "";
               break;
           case 'tinel_manos':
               return "Tinel Manos";
               break;
           case 'tinelmanos_obs':
               return "";
               break;
           case 'phanel_manos':
               return "Phanel Manos";
               break;
           case 'phanelmanos_obs':
               return "";
               break;
           case 'filkestein':
               return "Filkestein";
               break;
           case 'filkestein_obs':
               return "";
               break;
           case 'hombros':
               return "Maniobras para Hombros";
               break;
           case 'hombros_obs':
               return "";
               break;
           case 'rodillas_cajon':
               return "Signo del Cajón Rodillas";
               break;
           case 'rodillascajon_obs':
               return "";
               break;
           case 'rodillas_bostezo':
               return "Signo del Bostezo Rodillas";
               break;
           case 'rodillasostezo_obs':
               return "";
               break;
           case 'lasegue':
               return "Signo de Lasegue";
               break;
           case 'lasegue_obs':
               return "";
               break;
           case 'resultado_examen':
               return "Resultado Examen";
               break;
           case 'observaciones':
               return "";
               break;
           case 'id_osteomuscular':
               return "Id Osteomuscular";
               break;
           case 'consulta':
               return "Consulta";
               break;
           case 'control':
               return "Control";
               break;
           case 'label_cargas':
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_form_osteomuscular_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_osteomuscular_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_form_osteomuscular_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_form_osteomuscular_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'antecedentes_osteo' == $filtro)
        $this->ValidateField_antecedentes_osteo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antecedentes_carga' == $filtro)
        $this->ValidateField_antecedentes_carga($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antecedentes_otros' == $filtro)
        $this->ValidateField_antecedentes_otros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sintomas' == $filtro)
        $this->ValidateField_sintomas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sintomas_otros' == $filtro)
        $this->ValidateField_sintomas_otros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fuerza' == $filtro)
        $this->ValidateField_fuerza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fuerza_obs' == $filtro)
        $this->ValidateField_fuerza_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sensibilidad' == $filtro)
        $this->ValidateField_sensibilidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sensibilidad_obs' == $filtro)
        $this->ValidateField_sensibilidad_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'motilidad' == $filtro)
        $this->ValidateField_motilidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'motilidad_obs' == $filtro)
        $this->ValidateField_motilidad_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'marcha' == $filtro)
        $this->ValidateField_marcha($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'marcha_obs' == $filtro)
        $this->ValidateField_marcha_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'columna' == $filtro)
        $this->ValidateField_columna($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'columna_obs' == $filtro)
        $this->ValidateField_columna_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reflejos' == $filtro)
        $this->ValidateField_reflejos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reflejos_obs' == $filtro)
        $this->ValidateField_reflejos_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tinel_manos' == $filtro)
        $this->ValidateField_tinel_manos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tinelmanos_obs' == $filtro)
        $this->ValidateField_tinelmanos_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'phanel_manos' == $filtro)
        $this->ValidateField_phanel_manos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'phanelmanos_obs' == $filtro)
        $this->ValidateField_phanelmanos_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'filkestein' == $filtro)
        $this->ValidateField_filkestein($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'filkestein_obs' == $filtro)
        $this->ValidateField_filkestein_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hombros' == $filtro)
        $this->ValidateField_hombros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hombros_obs' == $filtro)
        $this->ValidateField_hombros_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rodillas_cajon' == $filtro)
        $this->ValidateField_rodillas_cajon($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rodillascajon_obs' == $filtro)
        $this->ValidateField_rodillascajon_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rodillas_bostezo' == $filtro)
        $this->ValidateField_rodillas_bostezo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rodillasostezo_obs' == $filtro)
        $this->ValidateField_rodillasostezo_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lasegue' == $filtro)
        $this->ValidateField_lasegue($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lasegue_obs' == $filtro)
        $this->ValidateField_lasegue_obs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resultado_examen' == $filtro)
        $this->ValidateField_resultado_examen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observaciones' == $filtro)
        $this->ValidateField_observaciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_antecedentes_osteo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->antecedentes_osteo) && !is_array($this->antecedentes_osteo))
      {
          $this->antecedentes_osteo = explode(";", $this->antecedentes_osteo);
      }
      if (is_array($this->antecedentes_osteo))
      {
          $x = 0; 
          $this->antecedentes_osteo_1 = array(); 
          foreach ($this->antecedentes_osteo as $ind => $dados_antecedentes_osteo_1 ) 
          {
              if ($dados_antecedentes_osteo_1 != "") 
              {
                  $this->antecedentes_osteo_1[] = $dados_antecedentes_osteo_1;
              } 
          } 
          $this->antecedentes_osteo = ""; 
          if ($this->antecedentes_osteo_1 != "") 
          { 
              foreach ($this->antecedentes_osteo_1 as $dados_antecedentes_osteo_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->antecedentes_osteo .= ";";
                       } 
                       $this->antecedentes_osteo .= $dados_antecedentes_osteo_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']) && !in_array($dados_antecedentes_osteo_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['antecedentes_osteo']))
                           {
                               $Campos_Erros['antecedentes_osteo'] = array();
                           }
                           $Campos_Erros['antecedentes_osteo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['antecedentes_osteo']) || !is_array($this->NM_ajax_info['errList']['antecedentes_osteo']))
                           {
                               $this->NM_ajax_info['errList']['antecedentes_osteo'] = array();
                           }
                           $this->NM_ajax_info['errList']['antecedentes_osteo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antecedentes_osteo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antecedentes_osteo

    function ValidateField_antecedentes_carga(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->antecedentes_carga) && !is_array($this->antecedentes_carga))
      {
          $this->antecedentes_carga = explode(";", $this->antecedentes_carga);
      }
      if (is_array($this->antecedentes_carga))
      {
          $x = 0; 
          $this->antecedentes_carga_1 = array(); 
          foreach ($this->antecedentes_carga as $ind => $dados_antecedentes_carga_1 ) 
          {
              if ($dados_antecedentes_carga_1 != "") 
              {
                  $this->antecedentes_carga_1[] = $dados_antecedentes_carga_1;
              } 
          } 
          $this->antecedentes_carga = ""; 
          if ($this->antecedentes_carga_1 != "") 
          { 
              foreach ($this->antecedentes_carga_1 as $dados_antecedentes_carga_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->antecedentes_carga .= ";";
                       } 
                       $this->antecedentes_carga .= $dados_antecedentes_carga_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']) && !in_array($dados_antecedentes_carga_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['antecedentes_carga']))
                           {
                               $Campos_Erros['antecedentes_carga'] = array();
                           }
                           $Campos_Erros['antecedentes_carga'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['antecedentes_carga']) || !is_array($this->NM_ajax_info['errList']['antecedentes_carga']))
                           {
                               $this->NM_ajax_info['errList']['antecedentes_carga'] = array();
                           }
                           $this->NM_ajax_info['errList']['antecedentes_carga'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antecedentes_carga';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antecedentes_carga

    function ValidateField_antecedentes_otros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->antecedentes_otros) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Antecedentes " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['antecedentes_otros']))
              {
                  $Campos_Erros['antecedentes_otros'] = array();
              }
              $Campos_Erros['antecedentes_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['antecedentes_otros']) || !is_array($this->NM_ajax_info['errList']['antecedentes_otros']))
              {
                  $this->NM_ajax_info['errList']['antecedentes_otros'] = array();
              }
              $this->NM_ajax_info['errList']['antecedentes_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antecedentes_otros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antecedentes_otros

    function ValidateField_sintomas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->sintomas) && !is_array($this->sintomas))
      {
          $this->sintomas = explode(";", $this->sintomas);
      }
      if (is_array($this->sintomas))
      {
          $x = 0; 
          $this->sintomas_1 = array(); 
          foreach ($this->sintomas as $ind => $dados_sintomas_1 ) 
          {
              if ($dados_sintomas_1 != "") 
              {
                  $this->sintomas_1[] = $dados_sintomas_1;
              } 
          } 
          $this->sintomas = ""; 
          if ($this->sintomas_1 != "") 
          { 
              foreach ($this->sintomas_1 as $dados_sintomas_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->sintomas .= ";";
                       } 
                       $this->sintomas .= $dados_sintomas_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']) && !in_array($dados_sintomas_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['sintomas']))
                           {
                               $Campos_Erros['sintomas'] = array();
                           }
                           $Campos_Erros['sintomas'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['sintomas']) || !is_array($this->NM_ajax_info['errList']['sintomas']))
                           {
                               $this->NM_ajax_info['errList']['sintomas'] = array();
                           }
                           $this->NM_ajax_info['errList']['sintomas'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sintomas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sintomas

    function ValidateField_sintomas_otros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sintomas_otros) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Síntomas " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sintomas_otros']))
              {
                  $Campos_Erros['sintomas_otros'] = array();
              }
              $Campos_Erros['sintomas_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sintomas_otros']) || !is_array($this->NM_ajax_info['errList']['sintomas_otros']))
              {
                  $this->NM_ajax_info['errList']['sintomas_otros'] = array();
              }
              $this->NM_ajax_info['errList']['sintomas_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sintomas_otros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sintomas_otros

    function ValidateField_fuerza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->fuerza == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->fuerza === "" || is_null($this->fuerza))  
      { 
          $this->fuerza = 0;
          $this->sc_force_zero[] = 'fuerza';
      } 
      if ($this->fuerza != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']) && !in_array($this->fuerza, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['fuerza']))
              {
                  $Campos_Erros['fuerza'] = array();
              }
              $Campos_Erros['fuerza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['fuerza']) || !is_array($this->NM_ajax_info['errList']['fuerza']))
              {
                  $this->NM_ajax_info['errList']['fuerza'] = array();
              }
              $this->NM_ajax_info['errList']['fuerza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fuerza';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fuerza

    function ValidateField_fuerza_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->fuerza_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['fuerza_obs']))
              {
                  $Campos_Erros['fuerza_obs'] = array();
              }
              $Campos_Erros['fuerza_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['fuerza_obs']) || !is_array($this->NM_ajax_info['errList']['fuerza_obs']))
              {
                  $this->NM_ajax_info['errList']['fuerza_obs'] = array();
              }
              $this->NM_ajax_info['errList']['fuerza_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fuerza_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fuerza_obs

    function ValidateField_sensibilidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sensibilidad == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->sensibilidad === "" || is_null($this->sensibilidad))  
      { 
          $this->sensibilidad = 0;
          $this->sc_force_zero[] = 'sensibilidad';
      } 
      if ($this->sensibilidad != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']) && !in_array($this->sensibilidad, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['sensibilidad']))
              {
                  $Campos_Erros['sensibilidad'] = array();
              }
              $Campos_Erros['sensibilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['sensibilidad']) || !is_array($this->NM_ajax_info['errList']['sensibilidad']))
              {
                  $this->NM_ajax_info['errList']['sensibilidad'] = array();
              }
              $this->NM_ajax_info['errList']['sensibilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sensibilidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sensibilidad

    function ValidateField_sensibilidad_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sensibilidad_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sensibilidad_obs']))
              {
                  $Campos_Erros['sensibilidad_obs'] = array();
              }
              $Campos_Erros['sensibilidad_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sensibilidad_obs']) || !is_array($this->NM_ajax_info['errList']['sensibilidad_obs']))
              {
                  $this->NM_ajax_info['errList']['sensibilidad_obs'] = array();
              }
              $this->NM_ajax_info['errList']['sensibilidad_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sensibilidad_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sensibilidad_obs

    function ValidateField_motilidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->motilidad == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->motilidad === "" || is_null($this->motilidad))  
      { 
          $this->motilidad = 0;
          $this->sc_force_zero[] = 'motilidad';
      } 
      if ($this->motilidad != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']) && !in_array($this->motilidad, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['motilidad']))
              {
                  $Campos_Erros['motilidad'] = array();
              }
              $Campos_Erros['motilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['motilidad']) || !is_array($this->NM_ajax_info['errList']['motilidad']))
              {
                  $this->NM_ajax_info['errList']['motilidad'] = array();
              }
              $this->NM_ajax_info['errList']['motilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'motilidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_motilidad

    function ValidateField_motilidad_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->motilidad_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['motilidad_obs']))
              {
                  $Campos_Erros['motilidad_obs'] = array();
              }
              $Campos_Erros['motilidad_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['motilidad_obs']) || !is_array($this->NM_ajax_info['errList']['motilidad_obs']))
              {
                  $this->NM_ajax_info['errList']['motilidad_obs'] = array();
              }
              $this->NM_ajax_info['errList']['motilidad_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'motilidad_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_motilidad_obs

    function ValidateField_marcha(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->marcha == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->marcha === "" || is_null($this->marcha))  
      { 
          $this->marcha = 0;
          $this->sc_force_zero[] = 'marcha';
      } 
      if ($this->marcha != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']) && !in_array($this->marcha, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['marcha']))
              {
                  $Campos_Erros['marcha'] = array();
              }
              $Campos_Erros['marcha'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['marcha']) || !is_array($this->NM_ajax_info['errList']['marcha']))
              {
                  $this->NM_ajax_info['errList']['marcha'] = array();
              }
              $this->NM_ajax_info['errList']['marcha'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'marcha';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_marcha

    function ValidateField_marcha_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->marcha_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['marcha_obs']))
              {
                  $Campos_Erros['marcha_obs'] = array();
              }
              $Campos_Erros['marcha_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['marcha_obs']) || !is_array($this->NM_ajax_info['errList']['marcha_obs']))
              {
                  $this->NM_ajax_info['errList']['marcha_obs'] = array();
              }
              $this->NM_ajax_info['errList']['marcha_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'marcha_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_marcha_obs

    function ValidateField_columna(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->columna == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->columna === "" || is_null($this->columna))  
      { 
          $this->columna = 0;
          $this->sc_force_zero[] = 'columna';
      } 
      if ($this->columna != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']) && !in_array($this->columna, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['columna']))
              {
                  $Campos_Erros['columna'] = array();
              }
              $Campos_Erros['columna'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['columna']) || !is_array($this->NM_ajax_info['errList']['columna']))
              {
                  $this->NM_ajax_info['errList']['columna'] = array();
              }
              $this->NM_ajax_info['errList']['columna'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'columna';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_columna

    function ValidateField_columna_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->columna_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['columna_obs']))
              {
                  $Campos_Erros['columna_obs'] = array();
              }
              $Campos_Erros['columna_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['columna_obs']) || !is_array($this->NM_ajax_info['errList']['columna_obs']))
              {
                  $this->NM_ajax_info['errList']['columna_obs'] = array();
              }
              $this->NM_ajax_info['errList']['columna_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'columna_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_columna_obs

    function ValidateField_reflejos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->reflejos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->reflejos === "" || is_null($this->reflejos))  
      { 
          $this->reflejos = 0;
          $this->sc_force_zero[] = 'reflejos';
      } 
      if ($this->reflejos != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']) && !in_array($this->reflejos, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['reflejos']))
              {
                  $Campos_Erros['reflejos'] = array();
              }
              $Campos_Erros['reflejos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['reflejos']) || !is_array($this->NM_ajax_info['errList']['reflejos']))
              {
                  $this->NM_ajax_info['errList']['reflejos'] = array();
              }
              $this->NM_ajax_info['errList']['reflejos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'reflejos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_reflejos

    function ValidateField_reflejos_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->reflejos_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['reflejos_obs']))
              {
                  $Campos_Erros['reflejos_obs'] = array();
              }
              $Campos_Erros['reflejos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['reflejos_obs']) || !is_array($this->NM_ajax_info['errList']['reflejos_obs']))
              {
                  $this->NM_ajax_info['errList']['reflejos_obs'] = array();
              }
              $this->NM_ajax_info['errList']['reflejos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'reflejos_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_reflejos_obs

    function ValidateField_tinel_manos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tinel_manos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->tinel_manos === "" || is_null($this->tinel_manos))  
      { 
          $this->tinel_manos = 0;
          $this->sc_force_zero[] = 'tinel_manos';
      } 
      if ($this->tinel_manos != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']) && !in_array($this->tinel_manos, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tinel_manos']))
              {
                  $Campos_Erros['tinel_manos'] = array();
              }
              $Campos_Erros['tinel_manos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tinel_manos']) || !is_array($this->NM_ajax_info['errList']['tinel_manos']))
              {
                  $this->NM_ajax_info['errList']['tinel_manos'] = array();
              }
              $this->NM_ajax_info['errList']['tinel_manos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tinel_manos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tinel_manos

    function ValidateField_tinelmanos_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->tinelmanos_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['tinelmanos_obs']))
              {
                  $Campos_Erros['tinelmanos_obs'] = array();
              }
              $Campos_Erros['tinelmanos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['tinelmanos_obs']) || !is_array($this->NM_ajax_info['errList']['tinelmanos_obs']))
              {
                  $this->NM_ajax_info['errList']['tinelmanos_obs'] = array();
              }
              $this->NM_ajax_info['errList']['tinelmanos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tinelmanos_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tinelmanos_obs

    function ValidateField_phanel_manos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->phanel_manos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->phanel_manos === "" || is_null($this->phanel_manos))  
      { 
          $this->phanel_manos = 0;
          $this->sc_force_zero[] = 'phanel_manos';
      } 
      if ($this->phanel_manos != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']) && !in_array($this->phanel_manos, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['phanel_manos']))
              {
                  $Campos_Erros['phanel_manos'] = array();
              }
              $Campos_Erros['phanel_manos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['phanel_manos']) || !is_array($this->NM_ajax_info['errList']['phanel_manos']))
              {
                  $this->NM_ajax_info['errList']['phanel_manos'] = array();
              }
              $this->NM_ajax_info['errList']['phanel_manos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'phanel_manos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_phanel_manos

    function ValidateField_phanelmanos_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->phanelmanos_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['phanelmanos_obs']))
              {
                  $Campos_Erros['phanelmanos_obs'] = array();
              }
              $Campos_Erros['phanelmanos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['phanelmanos_obs']) || !is_array($this->NM_ajax_info['errList']['phanelmanos_obs']))
              {
                  $this->NM_ajax_info['errList']['phanelmanos_obs'] = array();
              }
              $this->NM_ajax_info['errList']['phanelmanos_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'phanelmanos_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_phanelmanos_obs

    function ValidateField_filkestein(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->filkestein == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->filkestein === "" || is_null($this->filkestein))  
      { 
          $this->filkestein = 0;
          $this->sc_force_zero[] = 'filkestein';
      } 
      if ($this->filkestein != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']) && !in_array($this->filkestein, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['filkestein']))
              {
                  $Campos_Erros['filkestein'] = array();
              }
              $Campos_Erros['filkestein'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['filkestein']) || !is_array($this->NM_ajax_info['errList']['filkestein']))
              {
                  $this->NM_ajax_info['errList']['filkestein'] = array();
              }
              $this->NM_ajax_info['errList']['filkestein'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'filkestein';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_filkestein

    function ValidateField_filkestein_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->filkestein_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['filkestein_obs']))
              {
                  $Campos_Erros['filkestein_obs'] = array();
              }
              $Campos_Erros['filkestein_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['filkestein_obs']) || !is_array($this->NM_ajax_info['errList']['filkestein_obs']))
              {
                  $this->NM_ajax_info['errList']['filkestein_obs'] = array();
              }
              $this->NM_ajax_info['errList']['filkestein_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'filkestein_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_filkestein_obs

    function ValidateField_hombros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->hombros == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->hombros === "" || is_null($this->hombros))  
      { 
          $this->hombros = 0;
          $this->sc_force_zero[] = 'hombros';
      } 
      if ($this->hombros != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']) && !in_array($this->hombros, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['hombros']))
              {
                  $Campos_Erros['hombros'] = array();
              }
              $Campos_Erros['hombros'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['hombros']) || !is_array($this->NM_ajax_info['errList']['hombros']))
              {
                  $this->NM_ajax_info['errList']['hombros'] = array();
              }
              $this->NM_ajax_info['errList']['hombros'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'hombros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_hombros

    function ValidateField_hombros_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->hombros_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['hombros_obs']))
              {
                  $Campos_Erros['hombros_obs'] = array();
              }
              $Campos_Erros['hombros_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['hombros_obs']) || !is_array($this->NM_ajax_info['errList']['hombros_obs']))
              {
                  $this->NM_ajax_info['errList']['hombros_obs'] = array();
              }
              $this->NM_ajax_info['errList']['hombros_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'hombros_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_hombros_obs

    function ValidateField_rodillas_cajon(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rodillas_cajon == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->rodillas_cajon === "" || is_null($this->rodillas_cajon))  
      { 
          $this->rodillas_cajon = 0;
          $this->sc_force_zero[] = 'rodillas_cajon';
      } 
      if ($this->rodillas_cajon != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']) && !in_array($this->rodillas_cajon, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['rodillas_cajon']))
              {
                  $Campos_Erros['rodillas_cajon'] = array();
              }
              $Campos_Erros['rodillas_cajon'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['rodillas_cajon']) || !is_array($this->NM_ajax_info['errList']['rodillas_cajon']))
              {
                  $this->NM_ajax_info['errList']['rodillas_cajon'] = array();
              }
              $this->NM_ajax_info['errList']['rodillas_cajon'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rodillas_cajon';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rodillas_cajon

    function ValidateField_rodillascajon_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->rodillascajon_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['rodillascajon_obs']))
              {
                  $Campos_Erros['rodillascajon_obs'] = array();
              }
              $Campos_Erros['rodillascajon_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['rodillascajon_obs']) || !is_array($this->NM_ajax_info['errList']['rodillascajon_obs']))
              {
                  $this->NM_ajax_info['errList']['rodillascajon_obs'] = array();
              }
              $this->NM_ajax_info['errList']['rodillascajon_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rodillascajon_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rodillascajon_obs

    function ValidateField_rodillas_bostezo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rodillas_bostezo == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->rodillas_bostezo === "" || is_null($this->rodillas_bostezo))  
      { 
          $this->rodillas_bostezo = 0;
          $this->sc_force_zero[] = 'rodillas_bostezo';
      } 
      if ($this->rodillas_bostezo != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']) && !in_array($this->rodillas_bostezo, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['rodillas_bostezo']))
              {
                  $Campos_Erros['rodillas_bostezo'] = array();
              }
              $Campos_Erros['rodillas_bostezo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['rodillas_bostezo']) || !is_array($this->NM_ajax_info['errList']['rodillas_bostezo']))
              {
                  $this->NM_ajax_info['errList']['rodillas_bostezo'] = array();
              }
              $this->NM_ajax_info['errList']['rodillas_bostezo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rodillas_bostezo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rodillas_bostezo

    function ValidateField_rodillasostezo_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->rodillasostezo_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['rodillasostezo_obs']))
              {
                  $Campos_Erros['rodillasostezo_obs'] = array();
              }
              $Campos_Erros['rodillasostezo_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['rodillasostezo_obs']) || !is_array($this->NM_ajax_info['errList']['rodillasostezo_obs']))
              {
                  $this->NM_ajax_info['errList']['rodillasostezo_obs'] = array();
              }
              $this->NM_ajax_info['errList']['rodillasostezo_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rodillasostezo_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rodillasostezo_obs

    function ValidateField_lasegue(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->lasegue == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->lasegue === "" || is_null($this->lasegue))  
      { 
          $this->lasegue = 0;
          $this->sc_force_zero[] = 'lasegue';
      } 
      if ($this->lasegue != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']) && !in_array($this->lasegue, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['lasegue']))
              {
                  $Campos_Erros['lasegue'] = array();
              }
              $Campos_Erros['lasegue'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['lasegue']) || !is_array($this->NM_ajax_info['errList']['lasegue']))
              {
                  $this->NM_ajax_info['errList']['lasegue'] = array();
              }
              $this->NM_ajax_info['errList']['lasegue'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lasegue';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lasegue

    function ValidateField_lasegue_obs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->lasegue_obs) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['lasegue_obs']))
              {
                  $Campos_Erros['lasegue_obs'] = array();
              }
              $Campos_Erros['lasegue_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['lasegue_obs']) || !is_array($this->NM_ajax_info['errList']['lasegue_obs']))
              {
                  $this->NM_ajax_info['errList']['lasegue_obs'] = array();
              }
              $this->NM_ajax_info['errList']['lasegue_obs'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lasegue_obs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lasegue_obs

    function ValidateField_resultado_examen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resultado_examen == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->resultado_examen === "" || is_null($this->resultado_examen))  
      { 
          $this->resultado_examen = 0;
          $this->sc_force_zero[] = 'resultado_examen';
      } 
      if ($this->resultado_examen != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']) && !in_array($this->resultado_examen, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['resultado_examen']))
              {
                  $Campos_Erros['resultado_examen'] = array();
              }
              $Campos_Erros['resultado_examen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['resultado_examen']) || !is_array($this->NM_ajax_info['errList']['resultado_examen']))
              {
                  $this->NM_ajax_info['errList']['resultado_examen'] = array();
              }
              $this->NM_ajax_info['errList']['resultado_examen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resultado_examen';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resultado_examen

    function ValidateField_observaciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observaciones) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observaciones']))
              {
                  $Campos_Erros['observaciones'] = array();
              }
              $Campos_Erros['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observaciones']) || !is_array($this->NM_ajax_info['errList']['observaciones']))
              {
                  $this->NM_ajax_info['errList']['observaciones'] = array();
              }
              $this->NM_ajax_info['errList']['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'observaciones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_observaciones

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
    $this->nmgp_dados_form['antecedentes_osteo'] = $this->antecedentes_osteo;
    $this->nmgp_dados_form['antecedentes_carga'] = $this->antecedentes_carga;
    $this->nmgp_dados_form['antecedentes_otros'] = $this->antecedentes_otros;
    $this->nmgp_dados_form['sintomas'] = $this->sintomas;
    $this->nmgp_dados_form['sintomas_otros'] = $this->sintomas_otros;
    $this->nmgp_dados_form['fuerza'] = $this->fuerza;
    $this->nmgp_dados_form['fuerza_obs'] = $this->fuerza_obs;
    $this->nmgp_dados_form['sensibilidad'] = $this->sensibilidad;
    $this->nmgp_dados_form['sensibilidad_obs'] = $this->sensibilidad_obs;
    $this->nmgp_dados_form['motilidad'] = $this->motilidad;
    $this->nmgp_dados_form['motilidad_obs'] = $this->motilidad_obs;
    $this->nmgp_dados_form['marcha'] = $this->marcha;
    $this->nmgp_dados_form['marcha_obs'] = $this->marcha_obs;
    $this->nmgp_dados_form['columna'] = $this->columna;
    $this->nmgp_dados_form['columna_obs'] = $this->columna_obs;
    $this->nmgp_dados_form['reflejos'] = $this->reflejos;
    $this->nmgp_dados_form['reflejos_obs'] = $this->reflejos_obs;
    $this->nmgp_dados_form['tinel_manos'] = $this->tinel_manos;
    $this->nmgp_dados_form['tinelmanos_obs'] = $this->tinelmanos_obs;
    $this->nmgp_dados_form['phanel_manos'] = $this->phanel_manos;
    $this->nmgp_dados_form['phanelmanos_obs'] = $this->phanelmanos_obs;
    $this->nmgp_dados_form['filkestein'] = $this->filkestein;
    $this->nmgp_dados_form['filkestein_obs'] = $this->filkestein_obs;
    $this->nmgp_dados_form['hombros'] = $this->hombros;
    $this->nmgp_dados_form['hombros_obs'] = $this->hombros_obs;
    $this->nmgp_dados_form['rodillas_cajon'] = $this->rodillas_cajon;
    $this->nmgp_dados_form['rodillascajon_obs'] = $this->rodillascajon_obs;
    $this->nmgp_dados_form['rodillas_bostezo'] = $this->rodillas_bostezo;
    $this->nmgp_dados_form['rodillasostezo_obs'] = $this->rodillasostezo_obs;
    $this->nmgp_dados_form['lasegue'] = $this->lasegue;
    $this->nmgp_dados_form['lasegue_obs'] = $this->lasegue_obs;
    $this->nmgp_dados_form['resultado_examen'] = $this->resultado_examen;
    $this->nmgp_dados_form['observaciones'] = $this->observaciones;
    $this->nmgp_dados_form['id_osteomuscular'] = $this->id_osteomuscular;
    $this->nmgp_dados_form['consulta'] = $this->consulta;
    $this->nmgp_dados_form['control'] = $this->control;
    $this->nmgp_dados_form['label_cargas'] = $this->label_cargas;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id_osteomuscular'] = $this->id_osteomuscular;
      nm_limpa_numero($this->id_osteomuscular, $this->field_config['id_osteomuscular']['symbol_grp']) ; 
      $this->Before_unformat['consulta'] = $this->consulta;
      nm_limpa_numero($this->consulta, $this->field_config['consulta']['symbol_grp']) ; 
      $this->Before_unformat['control'] = $this->control;
      nm_limpa_numero($this->control, $this->field_config['control']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_osteomuscular")
      {
          nm_limpa_numero($this->id_osteomuscular, $this->field_config['id_osteomuscular']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consulta")
      {
          nm_limpa_numero($this->consulta, $this->field_config['consulta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "control")
      {
          nm_limpa_numero($this->control, $this->field_config['control']['symbol_grp']) ; 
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
          $this->ajax_return_values_antecedentes_osteo();
          $this->ajax_return_values_antecedentes_carga();
          $this->ajax_return_values_antecedentes_otros();
          $this->ajax_return_values_sintomas();
          $this->ajax_return_values_sintomas_otros();
          $this->ajax_return_values_fuerza();
          $this->ajax_return_values_fuerza_obs();
          $this->ajax_return_values_sensibilidad();
          $this->ajax_return_values_sensibilidad_obs();
          $this->ajax_return_values_motilidad();
          $this->ajax_return_values_motilidad_obs();
          $this->ajax_return_values_marcha();
          $this->ajax_return_values_marcha_obs();
          $this->ajax_return_values_columna();
          $this->ajax_return_values_columna_obs();
          $this->ajax_return_values_reflejos();
          $this->ajax_return_values_reflejos_obs();
          $this->ajax_return_values_tinel_manos();
          $this->ajax_return_values_tinelmanos_obs();
          $this->ajax_return_values_phanel_manos();
          $this->ajax_return_values_phanelmanos_obs();
          $this->ajax_return_values_filkestein();
          $this->ajax_return_values_filkestein_obs();
          $this->ajax_return_values_hombros();
          $this->ajax_return_values_hombros_obs();
          $this->ajax_return_values_rodillas_cajon();
          $this->ajax_return_values_rodillascajon_obs();
          $this->ajax_return_values_rodillas_bostezo();
          $this->ajax_return_values_rodillasostezo_obs();
          $this->ajax_return_values_lasegue();
          $this->ajax_return_values_lasegue_obs();
          $this->ajax_return_values_resultado_examen();
          $this->ajax_return_values_observaciones();
          $this->ajax_return_values_id_osteomuscular();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_osteomuscular']['keyVal'] = gs_form_osteomuscular_mob_pack_protect_string($this->nmgp_dados_form['id_osteomuscular']);
          }
   } // ajax_return_values

          //----- antecedentes_osteo
   function ajax_return_values_antecedentes_osteo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antecedentes_osteo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antecedentes_osteo);
              $aLookup = array();
              $this->_tmp_lookup_antecedentes_osteo = $this->antecedentes_osteo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_antecedentes, antecedente  FROM gs_list_antecedentes  ORDER BY id_antecedentes ASC";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['antecedentes_osteo']) && !empty($this->NM_ajax_info['select_html']['antecedentes_osteo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['antecedentes_osteo']);
          }
          $this->NM_ajax_info['fldList']['antecedentes_osteo'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 5,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-antecedentes_osteo',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['antecedentes_osteo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['antecedentes_osteo']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['antecedentes_osteo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['antecedentes_osteo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['antecedentes_osteo']['labList'] = $aLabel;
          }
   }

          //----- antecedentes_carga
   function ajax_return_values_antecedentes_carga($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antecedentes_carga", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antecedentes_carga);
              $aLookup = array();
              $this->_tmp_lookup_antecedentes_carga = $this->antecedentes_carga;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_manejo, manejo  FROM gs_list_manejo_carga  ORDER BY id_manejo ASC";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['antecedentes_carga']) && !empty($this->NM_ajax_info['select_html']['antecedentes_carga']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['antecedentes_carga']);
          }
          $this->NM_ajax_info['fldList']['antecedentes_carga'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 6,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-antecedentes_carga',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['antecedentes_carga']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['antecedentes_carga']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['antecedentes_carga']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['antecedentes_carga']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['antecedentes_carga']['labList'] = $aLabel;
          }
   }

          //----- antecedentes_otros
   function ajax_return_values_antecedentes_otros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antecedentes_otros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antecedentes_otros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['antecedentes_otros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sintomas
   function ajax_return_values_sintomas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sintomas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sintomas);
              $aLookup = array();
              $this->_tmp_lookup_sintomas = $this->sintomas;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_sintomas, sintoma  FROM gs_list_sintomas  ORDER BY id_sintomas ASC";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['sintomas']) && !empty($this->NM_ajax_info['select_html']['sintomas']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['sintomas']);
          }
          $this->NM_ajax_info['fldList']['sintomas'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 4,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-sintomas',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sintomas']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sintomas']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sintomas']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sintomas']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sintomas']['labList'] = $aLabel;
          }
   }

          //----- sintomas_otros
   function ajax_return_values_sintomas_otros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sintomas_otros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sintomas_otros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sintomas_otros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fuerza
   function ajax_return_values_fuerza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fuerza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fuerza);
              $aLookup = array();
              $this->_tmp_lookup_fuerza = $this->fuerza;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['fuerza']) && !empty($this->NM_ajax_info['select_html']['fuerza']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['fuerza']);
          }
          $this->NM_ajax_info['fldList']['fuerza'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['fuerza']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['fuerza']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['fuerza']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['fuerza']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['fuerza']['labList'] = $aLabel;
          }
   }

          //----- fuerza_obs
   function ajax_return_values_fuerza_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fuerza_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fuerza_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fuerza_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sensibilidad
   function ajax_return_values_sensibilidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sensibilidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sensibilidad);
              $aLookup = array();
              $this->_tmp_lookup_sensibilidad = $this->sensibilidad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['sensibilidad']) && !empty($this->NM_ajax_info['select_html']['sensibilidad']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['sensibilidad']);
          }
          $this->NM_ajax_info['fldList']['sensibilidad'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sensibilidad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sensibilidad']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sensibilidad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sensibilidad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sensibilidad']['labList'] = $aLabel;
          }
   }

          //----- sensibilidad_obs
   function ajax_return_values_sensibilidad_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sensibilidad_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sensibilidad_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sensibilidad_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- motilidad
   function ajax_return_values_motilidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("motilidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->motilidad);
              $aLookup = array();
              $this->_tmp_lookup_motilidad = $this->motilidad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['motilidad']) && !empty($this->NM_ajax_info['select_html']['motilidad']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['motilidad']);
          }
          $this->NM_ajax_info['fldList']['motilidad'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['motilidad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['motilidad']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['motilidad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['motilidad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['motilidad']['labList'] = $aLabel;
          }
   }

          //----- motilidad_obs
   function ajax_return_values_motilidad_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("motilidad_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->motilidad_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['motilidad_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- marcha
   function ajax_return_values_marcha($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("marcha", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->marcha);
              $aLookup = array();
              $this->_tmp_lookup_marcha = $this->marcha;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['marcha']) && !empty($this->NM_ajax_info['select_html']['marcha']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['marcha']);
          }
          $this->NM_ajax_info['fldList']['marcha'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['marcha']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['marcha']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['marcha']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['marcha']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['marcha']['labList'] = $aLabel;
          }
   }

          //----- marcha_obs
   function ajax_return_values_marcha_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("marcha_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->marcha_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['marcha_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- columna
   function ajax_return_values_columna($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("columna", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->columna);
              $aLookup = array();
              $this->_tmp_lookup_columna = $this->columna;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['columna']) && !empty($this->NM_ajax_info['select_html']['columna']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['columna']);
          }
          $this->NM_ajax_info['fldList']['columna'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['columna']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['columna']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['columna']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['columna']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['columna']['labList'] = $aLabel;
          }
   }

          //----- columna_obs
   function ajax_return_values_columna_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("columna_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->columna_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['columna_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- reflejos
   function ajax_return_values_reflejos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("reflejos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->reflejos);
              $aLookup = array();
              $this->_tmp_lookup_reflejos = $this->reflejos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['reflejos']) && !empty($this->NM_ajax_info['select_html']['reflejos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['reflejos']);
          }
          $this->NM_ajax_info['fldList']['reflejos'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['reflejos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['reflejos']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['reflejos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['reflejos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['reflejos']['labList'] = $aLabel;
          }
   }

          //----- reflejos_obs
   function ajax_return_values_reflejos_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("reflejos_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->reflejos_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['reflejos_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- tinel_manos
   function ajax_return_values_tinel_manos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tinel_manos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tinel_manos);
              $aLookup = array();
              $this->_tmp_lookup_tinel_manos = $this->tinel_manos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tinel_manos']) && !empty($this->NM_ajax_info['select_html']['tinel_manos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tinel_manos']);
          }
          $this->NM_ajax_info['fldList']['tinel_manos'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tinel_manos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tinel_manos']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tinel_manos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tinel_manos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tinel_manos']['labList'] = $aLabel;
          }
   }

          //----- tinelmanos_obs
   function ajax_return_values_tinelmanos_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tinelmanos_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tinelmanos_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tinelmanos_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- phanel_manos
   function ajax_return_values_phanel_manos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("phanel_manos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->phanel_manos);
              $aLookup = array();
              $this->_tmp_lookup_phanel_manos = $this->phanel_manos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['phanel_manos']) && !empty($this->NM_ajax_info['select_html']['phanel_manos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['phanel_manos']);
          }
          $this->NM_ajax_info['fldList']['phanel_manos'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['phanel_manos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['phanel_manos']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['phanel_manos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['phanel_manos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['phanel_manos']['labList'] = $aLabel;
          }
   }

          //----- phanelmanos_obs
   function ajax_return_values_phanelmanos_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("phanelmanos_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->phanelmanos_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['phanelmanos_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- filkestein
   function ajax_return_values_filkestein($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("filkestein", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->filkestein);
              $aLookup = array();
              $this->_tmp_lookup_filkestein = $this->filkestein;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['filkestein']) && !empty($this->NM_ajax_info['select_html']['filkestein']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['filkestein']);
          }
          $this->NM_ajax_info['fldList']['filkestein'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['filkestein']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['filkestein']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['filkestein']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['filkestein']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['filkestein']['labList'] = $aLabel;
          }
   }

          //----- filkestein_obs
   function ajax_return_values_filkestein_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("filkestein_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->filkestein_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['filkestein_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- hombros
   function ajax_return_values_hombros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hombros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hombros);
              $aLookup = array();
              $this->_tmp_lookup_hombros = $this->hombros;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['hombros']) && !empty($this->NM_ajax_info['select_html']['hombros']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['hombros']);
          }
          $this->NM_ajax_info['fldList']['hombros'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['hombros']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['hombros']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['hombros']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['hombros']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['hombros']['labList'] = $aLabel;
          }
   }

          //----- hombros_obs
   function ajax_return_values_hombros_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hombros_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hombros_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hombros_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- rodillas_cajon
   function ajax_return_values_rodillas_cajon($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rodillas_cajon", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rodillas_cajon);
              $aLookup = array();
              $this->_tmp_lookup_rodillas_cajon = $this->rodillas_cajon;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['rodillas_cajon']) && !empty($this->NM_ajax_info['select_html']['rodillas_cajon']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['rodillas_cajon']);
          }
          $this->NM_ajax_info['fldList']['rodillas_cajon'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rodillas_cajon']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rodillas_cajon']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rodillas_cajon']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rodillas_cajon']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rodillas_cajon']['labList'] = $aLabel;
          }
   }

          //----- rodillascajon_obs
   function ajax_return_values_rodillascajon_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rodillascajon_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rodillascajon_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['rodillascajon_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- rodillas_bostezo
   function ajax_return_values_rodillas_bostezo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rodillas_bostezo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rodillas_bostezo);
              $aLookup = array();
              $this->_tmp_lookup_rodillas_bostezo = $this->rodillas_bostezo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['rodillas_bostezo']) && !empty($this->NM_ajax_info['select_html']['rodillas_bostezo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['rodillas_bostezo']);
          }
          $this->NM_ajax_info['fldList']['rodillas_bostezo'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rodillas_bostezo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rodillas_bostezo']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rodillas_bostezo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rodillas_bostezo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rodillas_bostezo']['labList'] = $aLabel;
          }
   }

          //----- rodillasostezo_obs
   function ajax_return_values_rodillasostezo_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rodillasostezo_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rodillasostezo_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['rodillasostezo_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- lasegue
   function ajax_return_values_lasegue($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lasegue", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lasegue);
              $aLookup = array();
              $this->_tmp_lookup_lasegue = $this->lasegue;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['lasegue']) && !empty($this->NM_ajax_info['select_html']['lasegue']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['lasegue']);
          }
          $this->NM_ajax_info['fldList']['lasegue'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['lasegue']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['lasegue']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['lasegue']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['lasegue']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['lasegue']['labList'] = $aLabel;
          }
   }

          //----- lasegue_obs
   function ajax_return_values_lasegue_obs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lasegue_obs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lasegue_obs);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lasegue_obs'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- resultado_examen
   function ajax_return_values_resultado_examen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resultado_examen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resultado_examen);
              $aLookup = array();
              $this->_tmp_lookup_resultado_examen = $this->resultado_examen;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado FROM gs_list_normalidad  ORDER BY id_normalidad ASC";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_osteomuscular_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['resultado_examen']) && !empty($this->NM_ajax_info['select_html']['resultado_examen']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resultado_examen']);
          }
          $this->NM_ajax_info['fldList']['resultado_examen'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resultado_examen']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resultado_examen']['valList'][$i] = gs_form_osteomuscular_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resultado_examen']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resultado_examen']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resultado_examen']['labList'] = $aLabel;
          }
   }

          //----- observaciones
   function ajax_return_values_observaciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observaciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observaciones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observaciones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_osteomuscular
   function ajax_return_values_id_osteomuscular($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_osteomuscular", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_osteomuscular);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_osteomuscular'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_osteomuscular", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_antecedentes_carga = $this->antecedentes_carga;
    $original_antecedentes_osteo = $this->antecedentes_osteo;
    $original_antecedentes_otros = $this->antecedentes_otros;
    $original_columna = $this->columna;
    $original_filkestein = $this->filkestein;
    $original_fuerza = $this->fuerza;
    $original_hombros = $this->hombros;
    $original_lasegue = $this->lasegue;
    $original_marcha = $this->marcha;
    $original_motilidad = $this->motilidad;
    $original_phanel_manos = $this->phanel_manos;
    $original_reflejos = $this->reflejos;
    $original_rodillas_bostezo = $this->rodillas_bostezo;
    $original_rodillas_cajon = $this->rodillas_cajon;
    $original_sensibilidad = $this->sensibilidad;
    $original_sintomas = $this->sintomas;
    $original_sintomas_otros = $this->sintomas_otros;
    $original_tinel_manos = $this->tinel_manos;
}
  if(empty($this->sintomas ))
	$this->sintomas  = 8;
if(empty($this->fuerza ))
$this->fuerza  = 1;
if(empty($this->sensibilidad ))
$this->sensibilidad  = 1;
if(empty($this->motilidad ))
$this->motilidad   = 1;
if(empty($this->marcha ))
$this->marcha  = 1;
if(empty($this->columna ))
$this->columna  = 1;
if(empty($this->reflejos ))
$this->reflejos  = 1;
if(empty($this->tinel_manos ))
$this->tinel_manos  = 2;
if(empty($this->phanel_manos ))
$this->phanel_manos  = 2;
if(empty($this->filkestein ))
$this->filkestein  = 2;
if(empty($this->hombros ))
$this->hombros  = 2;
if(empty($this->rodillas_cajon ))
$this->rodillas_cajon  = 2; 
if(empty($this->rodillas_bostezo ))
$this->rodillas_bostezo  = 2; 
if(empty($this->lasegue ))
$this->lasegue  = 2;
if(empty($this->antecedentes_carga ))
$this->antecedentes_carga  = 7;
if(empty($this->antecedentes_osteo ))
$this->antecedentes_osteo  = 6;
if(empty($this->antecedentes_otros ))
$this->antecedentes_otros  = "Niega / No Refiere";
if(empty($this->sintomas_otros ))
$this->sintomas_otros  = "Niega / No Refiere";
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_antecedentes_carga != $this->antecedentes_carga || (isset($bFlagRead_antecedentes_carga) && $bFlagRead_antecedentes_carga)))
    {
        $this->ajax_return_values_antecedentes_carga(true);
    }
    if (($original_antecedentes_osteo != $this->antecedentes_osteo || (isset($bFlagRead_antecedentes_osteo) && $bFlagRead_antecedentes_osteo)))
    {
        $this->ajax_return_values_antecedentes_osteo(true);
    }
    if (($original_antecedentes_otros != $this->antecedentes_otros || (isset($bFlagRead_antecedentes_otros) && $bFlagRead_antecedentes_otros)))
    {
        $this->ajax_return_values_antecedentes_otros(true);
    }
    if (($original_columna != $this->columna || (isset($bFlagRead_columna) && $bFlagRead_columna)))
    {
        $this->ajax_return_values_columna(true);
    }
    if (($original_filkestein != $this->filkestein || (isset($bFlagRead_filkestein) && $bFlagRead_filkestein)))
    {
        $this->ajax_return_values_filkestein(true);
    }
    if (($original_fuerza != $this->fuerza || (isset($bFlagRead_fuerza) && $bFlagRead_fuerza)))
    {
        $this->ajax_return_values_fuerza(true);
    }
    if (($original_hombros != $this->hombros || (isset($bFlagRead_hombros) && $bFlagRead_hombros)))
    {
        $this->ajax_return_values_hombros(true);
    }
    if (($original_lasegue != $this->lasegue || (isset($bFlagRead_lasegue) && $bFlagRead_lasegue)))
    {
        $this->ajax_return_values_lasegue(true);
    }
    if (($original_marcha != $this->marcha || (isset($bFlagRead_marcha) && $bFlagRead_marcha)))
    {
        $this->ajax_return_values_marcha(true);
    }
    if (($original_motilidad != $this->motilidad || (isset($bFlagRead_motilidad) && $bFlagRead_motilidad)))
    {
        $this->ajax_return_values_motilidad(true);
    }
    if (($original_phanel_manos != $this->phanel_manos || (isset($bFlagRead_phanel_manos) && $bFlagRead_phanel_manos)))
    {
        $this->ajax_return_values_phanel_manos(true);
    }
    if (($original_reflejos != $this->reflejos || (isset($bFlagRead_reflejos) && $bFlagRead_reflejos)))
    {
        $this->ajax_return_values_reflejos(true);
    }
    if (($original_rodillas_bostezo != $this->rodillas_bostezo || (isset($bFlagRead_rodillas_bostezo) && $bFlagRead_rodillas_bostezo)))
    {
        $this->ajax_return_values_rodillas_bostezo(true);
    }
    if (($original_rodillas_cajon != $this->rodillas_cajon || (isset($bFlagRead_rodillas_cajon) && $bFlagRead_rodillas_cajon)))
    {
        $this->ajax_return_values_rodillas_cajon(true);
    }
    if (($original_sensibilidad != $this->sensibilidad || (isset($bFlagRead_sensibilidad) && $bFlagRead_sensibilidad)))
    {
        $this->ajax_return_values_sensibilidad(true);
    }
    if (($original_sintomas != $this->sintomas || (isset($bFlagRead_sintomas) && $bFlagRead_sintomas)))
    {
        $this->ajax_return_values_sintomas(true);
    }
    if (($original_sintomas_otros != $this->sintomas_otros || (isset($bFlagRead_sintomas_otros) && $bFlagRead_sintomas_otros)))
    {
        $this->ajax_return_values_sintomas_otros(true);
    }
    if (($original_tinel_manos != $this->tinel_manos || (isset($bFlagRead_tinel_manos) && $bFlagRead_tinel_manos)))
    {
        $this->ajax_return_values_tinel_manos(true);
    }
}
$_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'off'; 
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
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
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
      $NM_val_form['antecedentes_osteo'] = $this->antecedentes_osteo;
      $NM_val_form['antecedentes_carga'] = $this->antecedentes_carga;
      $NM_val_form['antecedentes_otros'] = $this->antecedentes_otros;
      $NM_val_form['sintomas'] = $this->sintomas;
      $NM_val_form['sintomas_otros'] = $this->sintomas_otros;
      $NM_val_form['fuerza'] = $this->fuerza;
      $NM_val_form['fuerza_obs'] = $this->fuerza_obs;
      $NM_val_form['sensibilidad'] = $this->sensibilidad;
      $NM_val_form['sensibilidad_obs'] = $this->sensibilidad_obs;
      $NM_val_form['motilidad'] = $this->motilidad;
      $NM_val_form['motilidad_obs'] = $this->motilidad_obs;
      $NM_val_form['marcha'] = $this->marcha;
      $NM_val_form['marcha_obs'] = $this->marcha_obs;
      $NM_val_form['columna'] = $this->columna;
      $NM_val_form['columna_obs'] = $this->columna_obs;
      $NM_val_form['reflejos'] = $this->reflejos;
      $NM_val_form['reflejos_obs'] = $this->reflejos_obs;
      $NM_val_form['tinel_manos'] = $this->tinel_manos;
      $NM_val_form['tinelmanos_obs'] = $this->tinelmanos_obs;
      $NM_val_form['phanel_manos'] = $this->phanel_manos;
      $NM_val_form['phanelmanos_obs'] = $this->phanelmanos_obs;
      $NM_val_form['filkestein'] = $this->filkestein;
      $NM_val_form['filkestein_obs'] = $this->filkestein_obs;
      $NM_val_form['hombros'] = $this->hombros;
      $NM_val_form['hombros_obs'] = $this->hombros_obs;
      $NM_val_form['rodillas_cajon'] = $this->rodillas_cajon;
      $NM_val_form['rodillascajon_obs'] = $this->rodillascajon_obs;
      $NM_val_form['rodillas_bostezo'] = $this->rodillas_bostezo;
      $NM_val_form['rodillasostezo_obs'] = $this->rodillasostezo_obs;
      $NM_val_form['lasegue'] = $this->lasegue;
      $NM_val_form['lasegue_obs'] = $this->lasegue_obs;
      $NM_val_form['resultado_examen'] = $this->resultado_examen;
      $NM_val_form['observaciones'] = $this->observaciones;
      $NM_val_form['id_osteomuscular'] = $this->id_osteomuscular;
      $NM_val_form['consulta'] = $this->consulta;
      $NM_val_form['control'] = $this->control;
      $NM_val_form['label_cargas'] = $this->label_cargas;
      if ($this->id_osteomuscular === "" || is_null($this->id_osteomuscular))  
      { 
          $this->id_osteomuscular = 0;
      } 
      if ($this->consulta === "" || is_null($this->consulta))  
      { 
          $this->consulta = 0;
          $this->sc_force_zero[] = 'consulta';
      } 
      if ($this->control === "" || is_null($this->control))  
      { 
          $this->control = 0;
          $this->sc_force_zero[] = 'control';
      } 
      if ($this->fuerza === "" || is_null($this->fuerza))  
      { 
          $this->fuerza = 0;
          $this->sc_force_zero[] = 'fuerza';
      } 
      if ($this->sensibilidad === "" || is_null($this->sensibilidad))  
      { 
          $this->sensibilidad = 0;
          $this->sc_force_zero[] = 'sensibilidad';
      } 
      if ($this->motilidad === "" || is_null($this->motilidad))  
      { 
          $this->motilidad = 0;
          $this->sc_force_zero[] = 'motilidad';
      } 
      if ($this->marcha === "" || is_null($this->marcha))  
      { 
          $this->marcha = 0;
          $this->sc_force_zero[] = 'marcha';
      } 
      if ($this->columna === "" || is_null($this->columna))  
      { 
          $this->columna = 0;
          $this->sc_force_zero[] = 'columna';
      } 
      if ($this->reflejos === "" || is_null($this->reflejos))  
      { 
          $this->reflejos = 0;
          $this->sc_force_zero[] = 'reflejos';
      } 
      if ($this->tinel_manos === "" || is_null($this->tinel_manos))  
      { 
          $this->tinel_manos = 0;
          $this->sc_force_zero[] = 'tinel_manos';
      } 
      if ($this->phanel_manos === "" || is_null($this->phanel_manos))  
      { 
          $this->phanel_manos = 0;
          $this->sc_force_zero[] = 'phanel_manos';
      } 
      if ($this->filkestein === "" || is_null($this->filkestein))  
      { 
          $this->filkestein = 0;
          $this->sc_force_zero[] = 'filkestein';
      } 
      if ($this->hombros === "" || is_null($this->hombros))  
      { 
          $this->hombros = 0;
          $this->sc_force_zero[] = 'hombros';
      } 
      if ($this->rodillas_cajon === "" || is_null($this->rodillas_cajon))  
      { 
          $this->rodillas_cajon = 0;
          $this->sc_force_zero[] = 'rodillas_cajon';
      } 
      if ($this->rodillas_bostezo === "" || is_null($this->rodillas_bostezo))  
      { 
          $this->rodillas_bostezo = 0;
          $this->sc_force_zero[] = 'rodillas_bostezo';
      } 
      if ($this->lasegue === "" || is_null($this->lasegue))  
      { 
          $this->lasegue = 0;
          $this->sc_force_zero[] = 'lasegue';
      } 
      if ($this->resultado_examen === "" || is_null($this->resultado_examen))  
      { 
          $this->resultado_examen = 0;
          $this->sc_force_zero[] = 'resultado_examen';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->antecedentes_osteo_before_qstr = $this->antecedentes_osteo;
          $this->antecedentes_osteo = substr($this->Db->qstr($this->antecedentes_osteo), 1, -1); 
          if ($this->antecedentes_osteo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antecedentes_osteo = "null"; 
              $NM_val_null[] = "antecedentes_osteo";
          } 
          $this->antecedentes_carga_before_qstr = $this->antecedentes_carga;
          $this->antecedentes_carga = substr($this->Db->qstr($this->antecedentes_carga), 1, -1); 
          if ($this->antecedentes_carga == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antecedentes_carga = "null"; 
              $NM_val_null[] = "antecedentes_carga";
          } 
          $this->antecedentes_otros_before_qstr = $this->antecedentes_otros;
          $this->antecedentes_otros = substr($this->Db->qstr($this->antecedentes_otros), 1, -1); 
          if ($this->antecedentes_otros == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antecedentes_otros = "null"; 
              $NM_val_null[] = "antecedentes_otros";
          } 
          $this->sintomas_before_qstr = $this->sintomas;
          $this->sintomas = substr($this->Db->qstr($this->sintomas), 1, -1); 
          if ($this->sintomas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sintomas = "null"; 
              $NM_val_null[] = "sintomas";
          } 
          $this->sintomas_otros_before_qstr = $this->sintomas_otros;
          $this->sintomas_otros = substr($this->Db->qstr($this->sintomas_otros), 1, -1); 
          if ($this->sintomas_otros == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sintomas_otros = "null"; 
              $NM_val_null[] = "sintomas_otros";
          } 
          $this->fuerza_obs_before_qstr = $this->fuerza_obs;
          $this->fuerza_obs = substr($this->Db->qstr($this->fuerza_obs), 1, -1); 
          if ($this->fuerza_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->fuerza_obs = "null"; 
              $NM_val_null[] = "fuerza_obs";
          } 
          $this->sensibilidad_obs_before_qstr = $this->sensibilidad_obs;
          $this->sensibilidad_obs = substr($this->Db->qstr($this->sensibilidad_obs), 1, -1); 
          if ($this->sensibilidad_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sensibilidad_obs = "null"; 
              $NM_val_null[] = "sensibilidad_obs";
          } 
          $this->motilidad_obs_before_qstr = $this->motilidad_obs;
          $this->motilidad_obs = substr($this->Db->qstr($this->motilidad_obs), 1, -1); 
          if ($this->motilidad_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->motilidad_obs = "null"; 
              $NM_val_null[] = "motilidad_obs";
          } 
          $this->marcha_obs_before_qstr = $this->marcha_obs;
          $this->marcha_obs = substr($this->Db->qstr($this->marcha_obs), 1, -1); 
          if ($this->marcha_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->marcha_obs = "null"; 
              $NM_val_null[] = "marcha_obs";
          } 
          $this->columna_obs_before_qstr = $this->columna_obs;
          $this->columna_obs = substr($this->Db->qstr($this->columna_obs), 1, -1); 
          if ($this->columna_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->columna_obs = "null"; 
              $NM_val_null[] = "columna_obs";
          } 
          $this->reflejos_obs_before_qstr = $this->reflejos_obs;
          $this->reflejos_obs = substr($this->Db->qstr($this->reflejos_obs), 1, -1); 
          if ($this->reflejos_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->reflejos_obs = "null"; 
              $NM_val_null[] = "reflejos_obs";
          } 
          $this->tinelmanos_obs_before_qstr = $this->tinelmanos_obs;
          $this->tinelmanos_obs = substr($this->Db->qstr($this->tinelmanos_obs), 1, -1); 
          if ($this->tinelmanos_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tinelmanos_obs = "null"; 
              $NM_val_null[] = "tinelmanos_obs";
          } 
          $this->phanelmanos_obs_before_qstr = $this->phanelmanos_obs;
          $this->phanelmanos_obs = substr($this->Db->qstr($this->phanelmanos_obs), 1, -1); 
          if ($this->phanelmanos_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->phanelmanos_obs = "null"; 
              $NM_val_null[] = "phanelmanos_obs";
          } 
          $this->filkestein_obs_before_qstr = $this->filkestein_obs;
          $this->filkestein_obs = substr($this->Db->qstr($this->filkestein_obs), 1, -1); 
          if ($this->filkestein_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->filkestein_obs = "null"; 
              $NM_val_null[] = "filkestein_obs";
          } 
          $this->hombros_obs_before_qstr = $this->hombros_obs;
          $this->hombros_obs = substr($this->Db->qstr($this->hombros_obs), 1, -1); 
          if ($this->hombros_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->hombros_obs = "null"; 
              $NM_val_null[] = "hombros_obs";
          } 
          $this->rodillascajon_obs_before_qstr = $this->rodillascajon_obs;
          $this->rodillascajon_obs = substr($this->Db->qstr($this->rodillascajon_obs), 1, -1); 
          if ($this->rodillascajon_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->rodillascajon_obs = "null"; 
              $NM_val_null[] = "rodillascajon_obs";
          } 
          $this->rodillasostezo_obs_before_qstr = $this->rodillasostezo_obs;
          $this->rodillasostezo_obs = substr($this->Db->qstr($this->rodillasostezo_obs), 1, -1); 
          if ($this->rodillasostezo_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->rodillasostezo_obs = "null"; 
              $NM_val_null[] = "rodillasostezo_obs";
          } 
          $this->lasegue_obs_before_qstr = $this->lasegue_obs;
          $this->lasegue_obs = substr($this->Db->qstr($this->lasegue_obs), 1, -1); 
          if ($this->lasegue_obs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lasegue_obs = "null"; 
              $NM_val_null[] = "lasegue_obs";
          } 
          $this->observaciones_before_qstr = $this->observaciones;
          $this->observaciones = substr($this->Db->qstr($this->observaciones), 1, -1); 
          if ($this->observaciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observaciones = "null"; 
              $NM_val_null[] = "observaciones";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 gs_form_osteomuscular_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "antecedentes_osteo = '$this->antecedentes_osteo', antecedentes_carga = '$this->antecedentes_carga', antecedentes_otros = '$this->antecedentes_otros', sintomas = '$this->sintomas', sintomas_otros = '$this->sintomas_otros', fuerza = $this->fuerza, fuerza_obs = '$this->fuerza_obs', sensibilidad = $this->sensibilidad, sensibilidad_obs = '$this->sensibilidad_obs', motilidad = $this->motilidad, motilidad_obs = '$this->motilidad_obs', marcha = $this->marcha, marcha_obs = '$this->marcha_obs', columna = $this->columna, columna_obs = '$this->columna_obs', reflejos = $this->reflejos, reflejos_obs = '$this->reflejos_obs', tinel_manos = $this->tinel_manos, tinelmanos_obs = '$this->tinelmanos_obs', phanel_manos = $this->phanel_manos, phanelmanos_obs = '$this->phanelmanos_obs', filkestein = $this->filkestein, filkestein_obs = '$this->filkestein_obs', hombros = $this->hombros, hombros_obs = '$this->hombros_obs', rodillas_cajon = $this->rodillas_cajon, rodillascajon_obs = '$this->rodillascajon_obs', rodillas_bostezo = $this->rodillas_bostezo, rodillasostezo_obs = '$this->rodillasostezo_obs', lasegue = $this->lasegue, lasegue_obs = '$this->lasegue_obs', resultado_examen = $this->resultado_examen, observaciones = '$this->observaciones'"; 
              } 
              if (isset($NM_val_form['consulta']) && $NM_val_form['consulta'] != $this->nmgp_dados_select['consulta']) 
              { 
                  $SC_fields_update[] = "consulta = $this->consulta"; 
              } 
              if (isset($NM_val_form['control']) && $NM_val_form['control'] != $this->nmgp_dados_select['control']) 
              { 
                  $SC_fields_update[] = "control = $this->control"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_osteomuscular = $this->id_osteomuscular ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_osteomuscular = $this->id_osteomuscular ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_osteomuscular = $this->id_osteomuscular ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_osteomuscular = $this->id_osteomuscular ";  
              }  
              else  
              {
                  $comando .= " WHERE id_osteomuscular = $this->id_osteomuscular ";  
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
                                  gs_form_osteomuscular_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->antecedentes_osteo = $this->antecedentes_osteo_before_qstr;
              $this->antecedentes_carga = $this->antecedentes_carga_before_qstr;
              $this->antecedentes_otros = $this->antecedentes_otros_before_qstr;
              $this->sintomas = $this->sintomas_before_qstr;
              $this->sintomas_otros = $this->sintomas_otros_before_qstr;
              $this->fuerza_obs = $this->fuerza_obs_before_qstr;
              $this->sensibilidad_obs = $this->sensibilidad_obs_before_qstr;
              $this->motilidad_obs = $this->motilidad_obs_before_qstr;
              $this->marcha_obs = $this->marcha_obs_before_qstr;
              $this->columna_obs = $this->columna_obs_before_qstr;
              $this->reflejos_obs = $this->reflejos_obs_before_qstr;
              $this->tinelmanos_obs = $this->tinelmanos_obs_before_qstr;
              $this->phanelmanos_obs = $this->phanelmanos_obs_before_qstr;
              $this->filkestein_obs = $this->filkestein_obs_before_qstr;
              $this->hombros_obs = $this->hombros_obs_before_qstr;
              $this->rodillascajon_obs = $this->rodillascajon_obs_before_qstr;
              $this->rodillasostezo_obs = $this->rodillasostezo_obs_before_qstr;
              $this->lasegue_obs = $this->lasegue_obs_before_qstr;
              $this->observaciones = $this->observaciones_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_osteomuscular'])) { $this->id_osteomuscular = $NM_val_form['id_osteomuscular']; }
              elseif (isset($this->id_osteomuscular)) { $this->nm_limpa_alfa($this->id_osteomuscular); }
              if     (isset($NM_val_form) && isset($NM_val_form['antecedentes_osteo'])) { $this->antecedentes_osteo = $NM_val_form['antecedentes_osteo']; }
              elseif (isset($this->antecedentes_osteo)) { $this->nm_limpa_alfa($this->antecedentes_osteo); }
              if     (isset($NM_val_form) && isset($NM_val_form['antecedentes_carga'])) { $this->antecedentes_carga = $NM_val_form['antecedentes_carga']; }
              elseif (isset($this->antecedentes_carga)) { $this->nm_limpa_alfa($this->antecedentes_carga); }
              if     (isset($NM_val_form) && isset($NM_val_form['antecedentes_otros'])) { $this->antecedentes_otros = $NM_val_form['antecedentes_otros']; }
              elseif (isset($this->antecedentes_otros)) { $this->nm_limpa_alfa($this->antecedentes_otros); }
              if     (isset($NM_val_form) && isset($NM_val_form['sintomas'])) { $this->sintomas = $NM_val_form['sintomas']; }
              elseif (isset($this->sintomas)) { $this->nm_limpa_alfa($this->sintomas); }
              if     (isset($NM_val_form) && isset($NM_val_form['sintomas_otros'])) { $this->sintomas_otros = $NM_val_form['sintomas_otros']; }
              elseif (isset($this->sintomas_otros)) { $this->nm_limpa_alfa($this->sintomas_otros); }
              if     (isset($NM_val_form) && isset($NM_val_form['fuerza'])) { $this->fuerza = $NM_val_form['fuerza']; }
              elseif (isset($this->fuerza)) { $this->nm_limpa_alfa($this->fuerza); }
              if     (isset($NM_val_form) && isset($NM_val_form['fuerza_obs'])) { $this->fuerza_obs = $NM_val_form['fuerza_obs']; }
              elseif (isset($this->fuerza_obs)) { $this->nm_limpa_alfa($this->fuerza_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['sensibilidad'])) { $this->sensibilidad = $NM_val_form['sensibilidad']; }
              elseif (isset($this->sensibilidad)) { $this->nm_limpa_alfa($this->sensibilidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['sensibilidad_obs'])) { $this->sensibilidad_obs = $NM_val_form['sensibilidad_obs']; }
              elseif (isset($this->sensibilidad_obs)) { $this->nm_limpa_alfa($this->sensibilidad_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['motilidad'])) { $this->motilidad = $NM_val_form['motilidad']; }
              elseif (isset($this->motilidad)) { $this->nm_limpa_alfa($this->motilidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['motilidad_obs'])) { $this->motilidad_obs = $NM_val_form['motilidad_obs']; }
              elseif (isset($this->motilidad_obs)) { $this->nm_limpa_alfa($this->motilidad_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['marcha'])) { $this->marcha = $NM_val_form['marcha']; }
              elseif (isset($this->marcha)) { $this->nm_limpa_alfa($this->marcha); }
              if     (isset($NM_val_form) && isset($NM_val_form['marcha_obs'])) { $this->marcha_obs = $NM_val_form['marcha_obs']; }
              elseif (isset($this->marcha_obs)) { $this->nm_limpa_alfa($this->marcha_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['columna'])) { $this->columna = $NM_val_form['columna']; }
              elseif (isset($this->columna)) { $this->nm_limpa_alfa($this->columna); }
              if     (isset($NM_val_form) && isset($NM_val_form['columna_obs'])) { $this->columna_obs = $NM_val_form['columna_obs']; }
              elseif (isset($this->columna_obs)) { $this->nm_limpa_alfa($this->columna_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['reflejos'])) { $this->reflejos = $NM_val_form['reflejos']; }
              elseif (isset($this->reflejos)) { $this->nm_limpa_alfa($this->reflejos); }
              if     (isset($NM_val_form) && isset($NM_val_form['reflejos_obs'])) { $this->reflejos_obs = $NM_val_form['reflejos_obs']; }
              elseif (isset($this->reflejos_obs)) { $this->nm_limpa_alfa($this->reflejos_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['tinel_manos'])) { $this->tinel_manos = $NM_val_form['tinel_manos']; }
              elseif (isset($this->tinel_manos)) { $this->nm_limpa_alfa($this->tinel_manos); }
              if     (isset($NM_val_form) && isset($NM_val_form['tinelmanos_obs'])) { $this->tinelmanos_obs = $NM_val_form['tinelmanos_obs']; }
              elseif (isset($this->tinelmanos_obs)) { $this->nm_limpa_alfa($this->tinelmanos_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['phanel_manos'])) { $this->phanel_manos = $NM_val_form['phanel_manos']; }
              elseif (isset($this->phanel_manos)) { $this->nm_limpa_alfa($this->phanel_manos); }
              if     (isset($NM_val_form) && isset($NM_val_form['phanelmanos_obs'])) { $this->phanelmanos_obs = $NM_val_form['phanelmanos_obs']; }
              elseif (isset($this->phanelmanos_obs)) { $this->nm_limpa_alfa($this->phanelmanos_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['filkestein'])) { $this->filkestein = $NM_val_form['filkestein']; }
              elseif (isset($this->filkestein)) { $this->nm_limpa_alfa($this->filkestein); }
              if     (isset($NM_val_form) && isset($NM_val_form['filkestein_obs'])) { $this->filkestein_obs = $NM_val_form['filkestein_obs']; }
              elseif (isset($this->filkestein_obs)) { $this->nm_limpa_alfa($this->filkestein_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['hombros'])) { $this->hombros = $NM_val_form['hombros']; }
              elseif (isset($this->hombros)) { $this->nm_limpa_alfa($this->hombros); }
              if     (isset($NM_val_form) && isset($NM_val_form['hombros_obs'])) { $this->hombros_obs = $NM_val_form['hombros_obs']; }
              elseif (isset($this->hombros_obs)) { $this->nm_limpa_alfa($this->hombros_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['rodillas_cajon'])) { $this->rodillas_cajon = $NM_val_form['rodillas_cajon']; }
              elseif (isset($this->rodillas_cajon)) { $this->nm_limpa_alfa($this->rodillas_cajon); }
              if     (isset($NM_val_form) && isset($NM_val_form['rodillascajon_obs'])) { $this->rodillascajon_obs = $NM_val_form['rodillascajon_obs']; }
              elseif (isset($this->rodillascajon_obs)) { $this->nm_limpa_alfa($this->rodillascajon_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['rodillas_bostezo'])) { $this->rodillas_bostezo = $NM_val_form['rodillas_bostezo']; }
              elseif (isset($this->rodillas_bostezo)) { $this->nm_limpa_alfa($this->rodillas_bostezo); }
              if     (isset($NM_val_form) && isset($NM_val_form['rodillasostezo_obs'])) { $this->rodillasostezo_obs = $NM_val_form['rodillasostezo_obs']; }
              elseif (isset($this->rodillasostezo_obs)) { $this->nm_limpa_alfa($this->rodillasostezo_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['lasegue'])) { $this->lasegue = $NM_val_form['lasegue']; }
              elseif (isset($this->lasegue)) { $this->nm_limpa_alfa($this->lasegue); }
              if     (isset($NM_val_form) && isset($NM_val_form['lasegue_obs'])) { $this->lasegue_obs = $NM_val_form['lasegue_obs']; }
              elseif (isset($this->lasegue_obs)) { $this->nm_limpa_alfa($this->lasegue_obs); }
              if     (isset($NM_val_form) && isset($NM_val_form['resultado_examen'])) { $this->resultado_examen = $NM_val_form['resultado_examen']; }
              elseif (isset($this->resultado_examen)) { $this->nm_limpa_alfa($this->resultado_examen); }
              if     (isset($NM_val_form) && isset($NM_val_form['observaciones'])) { $this->observaciones = $NM_val_form['observaciones']; }
              elseif (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('antecedentes_osteo', 'antecedentes_carga', 'antecedentes_otros', 'sintomas', 'sintomas_otros', 'fuerza', 'fuerza_obs', 'sensibilidad', 'sensibilidad_obs', 'motilidad', 'motilidad_obs', 'marcha', 'marcha_obs', 'columna', 'columna_obs', 'reflejos', 'reflejos_obs', 'tinel_manos', 'tinelmanos_obs', 'phanel_manos', 'phanelmanos_obs', 'filkestein', 'filkestein_obs', 'hombros', 'hombros_obs', 'rodillas_cajon', 'rodillascajon_obs', 'rodillas_bostezo', 'rodillasostezo_obs', 'lasegue', 'lasegue_obs', 'resultado_examen', 'observaciones'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_osteomuscular, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      gs_form_osteomuscular_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES ($this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones) VALUES (" . $NM_seq_auto . "$this->consulta, $this->control, '$this->antecedentes_osteo', '$this->antecedentes_carga', '$this->antecedentes_otros', '$this->sintomas', '$this->sintomas_otros', $this->fuerza, '$this->fuerza_obs', $this->sensibilidad, '$this->sensibilidad_obs', $this->motilidad, '$this->motilidad_obs', $this->marcha, '$this->marcha_obs', $this->columna, '$this->columna_obs', $this->reflejos, '$this->reflejos_obs', $this->tinel_manos, '$this->tinelmanos_obs', $this->phanel_manos, '$this->phanelmanos_obs', $this->filkestein, '$this->filkestein_obs', $this->hombros, '$this->hombros_obs', $this->rodillas_cajon, '$this->rodillascajon_obs', $this->rodillas_bostezo, '$this->rodillasostezo_obs', $this->lasegue, '$this->lasegue_obs', $this->resultado_examen, '$this->observaciones')"; 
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
                              gs_form_osteomuscular_mob_pack_ajax_response();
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
                          gs_form_osteomuscular_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_osteomuscular =  $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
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
                  $this->id_osteomuscular = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->antecedentes_osteo = $this->antecedentes_osteo_before_qstr;
              $this->antecedentes_carga = $this->antecedentes_carga_before_qstr;
              $this->antecedentes_otros = $this->antecedentes_otros_before_qstr;
              $this->sintomas = $this->sintomas_before_qstr;
              $this->sintomas_otros = $this->sintomas_otros_before_qstr;
              $this->fuerza_obs = $this->fuerza_obs_before_qstr;
              $this->sensibilidad_obs = $this->sensibilidad_obs_before_qstr;
              $this->motilidad_obs = $this->motilidad_obs_before_qstr;
              $this->marcha_obs = $this->marcha_obs_before_qstr;
              $this->columna_obs = $this->columna_obs_before_qstr;
              $this->reflejos_obs = $this->reflejos_obs_before_qstr;
              $this->tinelmanos_obs = $this->tinelmanos_obs_before_qstr;
              $this->phanelmanos_obs = $this->phanelmanos_obs_before_qstr;
              $this->filkestein_obs = $this->filkestein_obs_before_qstr;
              $this->hombros_obs = $this->hombros_obs_before_qstr;
              $this->rodillascajon_obs = $this->rodillascajon_obs_before_qstr;
              $this->rodillasostezo_obs = $this->rodillasostezo_obs_before_qstr;
              $this->lasegue_obs = $this->lasegue_obs_before_qstr;
              $this->observaciones = $this->observaciones_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->antecedentes_osteo = $this->antecedentes_osteo_before_qstr;
              $this->antecedentes_carga = $this->antecedentes_carga_before_qstr;
              $this->antecedentes_otros = $this->antecedentes_otros_before_qstr;
              $this->sintomas = $this->sintomas_before_qstr;
              $this->sintomas_otros = $this->sintomas_otros_before_qstr;
              $this->fuerza_obs = $this->fuerza_obs_before_qstr;
              $this->sensibilidad_obs = $this->sensibilidad_obs_before_qstr;
              $this->motilidad_obs = $this->motilidad_obs_before_qstr;
              $this->marcha_obs = $this->marcha_obs_before_qstr;
              $this->columna_obs = $this->columna_obs_before_qstr;
              $this->reflejos_obs = $this->reflejos_obs_before_qstr;
              $this->tinelmanos_obs = $this->tinelmanos_obs_before_qstr;
              $this->phanelmanos_obs = $this->phanelmanos_obs_before_qstr;
              $this->filkestein_obs = $this->filkestein_obs_before_qstr;
              $this->hombros_obs = $this->hombros_obs_before_qstr;
              $this->rodillascajon_obs = $this->rodillascajon_obs_before_qstr;
              $this->rodillasostezo_obs = $this->rodillasostezo_obs_before_qstr;
              $this->lasegue_obs = $this->lasegue_obs_before_qstr;
              $this->observaciones = $this->observaciones_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['return_edit'] = "new";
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
          $this->id_osteomuscular = substr($this->Db->qstr($this->id_osteomuscular), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_osteomuscular = $this->id_osteomuscular "); 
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
                          gs_form_osteomuscular_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['parms'] = "id_osteomuscular?#?$this->id_osteomuscular?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_osteomuscular = null === $this->id_osteomuscular ? null : substr($this->Db->qstr($this->id_osteomuscular), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_osteomuscular)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_osteomuscular) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "");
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_gs_form_osteomuscular_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'] = $qt_geral_reg_gs_form_osteomuscular_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_osteomuscular))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_osteomuscular < $this->id_osteomuscular "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_osteomuscular < $this->id_osteomuscular "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_osteomuscular < $this->id_osteomuscular "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_osteomuscular < $this->id_osteomuscular "; 
              }
              else  
              {
                  $Key_Where = "id_osteomuscular < $this->id_osteomuscular "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_gs_form_osteomuscular_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] > $qt_geral_reg_gs_form_osteomuscular_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = $qt_geral_reg_gs_form_osteomuscular_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = $qt_geral_reg_gs_form_osteomuscular_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_osteomuscular, consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_osteomuscular, consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_osteomuscular, consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_osteomuscular, consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_osteomuscular, consulta, control, antecedentes_osteo, antecedentes_carga, antecedentes_otros, sintomas, sintomas_otros, fuerza, fuerza_obs, sensibilidad, sensibilidad_obs, motilidad, motilidad_obs, marcha, marcha_obs, columna, columna_obs, reflejos, reflejos_obs, tinel_manos, tinelmanos_obs, phanel_manos, phanelmanos_obs, filkestein, filkestein_obs, hombros, hombros_obs, rodillas_cajon, rodillascajon_obs, rodillas_bostezo, rodillasostezo_obs, lasegue, lasegue_obs, resultado_examen, observaciones from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }
              } 
              else
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                      $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                      $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                      $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                      $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }  
                  else  
                  {
                      $aWhere[] = "id_osteomuscular = $this->id_osteomuscular"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_osteomuscular";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['anexo_osteo'] = $this->nmgp_botoes['anexo_osteo'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['anexo_osteo'] = $this->nmgp_botoes['anexo_osteo'] = "on";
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
              $this->id_osteomuscular = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_osteomuscular'] = $this->id_osteomuscular;
              $this->consulta = $rs->fields[1] ; 
              $this->nmgp_dados_select['consulta'] = $this->consulta;
              $this->control = $rs->fields[2] ; 
              $this->nmgp_dados_select['control'] = $this->control;
              $this->antecedentes_osteo = $rs->fields[3] ; 
              $this->nmgp_dados_select['antecedentes_osteo'] = $this->antecedentes_osteo;
              $this->antecedentes_carga = $rs->fields[4] ; 
              $this->nmgp_dados_select['antecedentes_carga'] = $this->antecedentes_carga;
              $this->antecedentes_otros = $rs->fields[5] ; 
              $this->nmgp_dados_select['antecedentes_otros'] = $this->antecedentes_otros;
              $this->sintomas = $rs->fields[6] ; 
              $this->nmgp_dados_select['sintomas'] = $this->sintomas;
              $this->sintomas_otros = $rs->fields[7] ; 
              $this->nmgp_dados_select['sintomas_otros'] = $this->sintomas_otros;
              $this->fuerza = $rs->fields[8] ; 
              $this->nmgp_dados_select['fuerza'] = $this->fuerza;
              $this->fuerza_obs = $rs->fields[9] ; 
              $this->nmgp_dados_select['fuerza_obs'] = $this->fuerza_obs;
              $this->sensibilidad = $rs->fields[10] ; 
              $this->nmgp_dados_select['sensibilidad'] = $this->sensibilidad;
              $this->sensibilidad_obs = $rs->fields[11] ; 
              $this->nmgp_dados_select['sensibilidad_obs'] = $this->sensibilidad_obs;
              $this->motilidad = $rs->fields[12] ; 
              $this->nmgp_dados_select['motilidad'] = $this->motilidad;
              $this->motilidad_obs = $rs->fields[13] ; 
              $this->nmgp_dados_select['motilidad_obs'] = $this->motilidad_obs;
              $this->marcha = $rs->fields[14] ; 
              $this->nmgp_dados_select['marcha'] = $this->marcha;
              $this->marcha_obs = $rs->fields[15] ; 
              $this->nmgp_dados_select['marcha_obs'] = $this->marcha_obs;
              $this->columna = $rs->fields[16] ; 
              $this->nmgp_dados_select['columna'] = $this->columna;
              $this->columna_obs = $rs->fields[17] ; 
              $this->nmgp_dados_select['columna_obs'] = $this->columna_obs;
              $this->reflejos = $rs->fields[18] ; 
              $this->nmgp_dados_select['reflejos'] = $this->reflejos;
              $this->reflejos_obs = $rs->fields[19] ; 
              $this->nmgp_dados_select['reflejos_obs'] = $this->reflejos_obs;
              $this->tinel_manos = $rs->fields[20] ; 
              $this->nmgp_dados_select['tinel_manos'] = $this->tinel_manos;
              $this->tinelmanos_obs = $rs->fields[21] ; 
              $this->nmgp_dados_select['tinelmanos_obs'] = $this->tinelmanos_obs;
              $this->phanel_manos = $rs->fields[22] ; 
              $this->nmgp_dados_select['phanel_manos'] = $this->phanel_manos;
              $this->phanelmanos_obs = $rs->fields[23] ; 
              $this->nmgp_dados_select['phanelmanos_obs'] = $this->phanelmanos_obs;
              $this->filkestein = $rs->fields[24] ; 
              $this->nmgp_dados_select['filkestein'] = $this->filkestein;
              $this->filkestein_obs = $rs->fields[25] ; 
              $this->nmgp_dados_select['filkestein_obs'] = $this->filkestein_obs;
              $this->hombros = $rs->fields[26] ; 
              $this->nmgp_dados_select['hombros'] = $this->hombros;
              $this->hombros_obs = $rs->fields[27] ; 
              $this->nmgp_dados_select['hombros_obs'] = $this->hombros_obs;
              $this->rodillas_cajon = $rs->fields[28] ; 
              $this->nmgp_dados_select['rodillas_cajon'] = $this->rodillas_cajon;
              $this->rodillascajon_obs = $rs->fields[29] ; 
              $this->nmgp_dados_select['rodillascajon_obs'] = $this->rodillascajon_obs;
              $this->rodillas_bostezo = $rs->fields[30] ; 
              $this->nmgp_dados_select['rodillas_bostezo'] = $this->rodillas_bostezo;
              $this->rodillasostezo_obs = $rs->fields[31] ; 
              $this->nmgp_dados_select['rodillasostezo_obs'] = $this->rodillasostezo_obs;
              $this->lasegue = $rs->fields[32] ; 
              $this->nmgp_dados_select['lasegue'] = $this->lasegue;
              $this->lasegue_obs = $rs->fields[33] ; 
              $this->nmgp_dados_select['lasegue_obs'] = $this->lasegue_obs;
              $this->resultado_examen = $rs->fields[34] ; 
              $this->nmgp_dados_select['resultado_examen'] = $this->resultado_examen;
              $this->observaciones = $rs->fields[35] ; 
              $this->nmgp_dados_select['observaciones'] = $this->observaciones;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_osteomuscular = (string)$this->id_osteomuscular; 
              $this->consulta = (string)$this->consulta; 
              $this->control = (string)$this->control; 
              $this->fuerza = (string)$this->fuerza; 
              $this->sensibilidad = (string)$this->sensibilidad; 
              $this->motilidad = (string)$this->motilidad; 
              $this->marcha = (string)$this->marcha; 
              $this->columna = (string)$this->columna; 
              $this->reflejos = (string)$this->reflejos; 
              $this->tinel_manos = (string)$this->tinel_manos; 
              $this->phanel_manos = (string)$this->phanel_manos; 
              $this->filkestein = (string)$this->filkestein; 
              $this->hombros = (string)$this->hombros; 
              $this->rodillas_cajon = (string)$this->rodillas_cajon; 
              $this->rodillas_bostezo = (string)$this->rodillas_bostezo; 
              $this->lasegue = (string)$this->lasegue; 
              $this->resultado_examen = (string)$this->resultado_examen; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['parms'] = "id_osteomuscular?#?$this->id_osteomuscular?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] < $qt_geral_reg_gs_form_osteomuscular_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opcao']   = '';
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
              $this->id_osteomuscular = "";  
              $this->nmgp_dados_form["id_osteomuscular"] = $this->id_osteomuscular;
              $this->consulta = "";  
              $this->nmgp_dados_form["consulta"] = $this->consulta;
              $this->control = "";  
              $this->nmgp_dados_form["control"] = $this->control;
              $this->antecedentes_osteo = "";  
              $this->nmgp_dados_form["antecedentes_osteo"] = $this->antecedentes_osteo;
              $this->antecedentes_carga = "";  
              $this->nmgp_dados_form["antecedentes_carga"] = $this->antecedentes_carga;
              $this->antecedentes_otros = "Niega / No Refiere";  
              $this->nmgp_dados_form["antecedentes_otros"] = $this->antecedentes_otros;
              $this->sintomas = "";  
              $this->nmgp_dados_form["sintomas"] = $this->sintomas;
              $this->sintomas_otros = "Niega / No Refiere";  
              $this->nmgp_dados_form["sintomas_otros"] = $this->sintomas_otros;
              $this->fuerza = "";  
              $this->nmgp_dados_form["fuerza"] = $this->fuerza;
              $this->fuerza_obs = "";  
              $this->nmgp_dados_form["fuerza_obs"] = $this->fuerza_obs;
              $this->sensibilidad = "";  
              $this->nmgp_dados_form["sensibilidad"] = $this->sensibilidad;
              $this->sensibilidad_obs = "";  
              $this->nmgp_dados_form["sensibilidad_obs"] = $this->sensibilidad_obs;
              $this->motilidad = "";  
              $this->nmgp_dados_form["motilidad"] = $this->motilidad;
              $this->motilidad_obs = "";  
              $this->nmgp_dados_form["motilidad_obs"] = $this->motilidad_obs;
              $this->marcha = "";  
              $this->nmgp_dados_form["marcha"] = $this->marcha;
              $this->marcha_obs = "";  
              $this->nmgp_dados_form["marcha_obs"] = $this->marcha_obs;
              $this->columna = "";  
              $this->nmgp_dados_form["columna"] = $this->columna;
              $this->columna_obs = "";  
              $this->nmgp_dados_form["columna_obs"] = $this->columna_obs;
              $this->reflejos = "";  
              $this->nmgp_dados_form["reflejos"] = $this->reflejos;
              $this->reflejos_obs = "";  
              $this->nmgp_dados_form["reflejos_obs"] = $this->reflejos_obs;
              $this->tinel_manos = "";  
              $this->nmgp_dados_form["tinel_manos"] = $this->tinel_manos;
              $this->tinelmanos_obs = "";  
              $this->nmgp_dados_form["tinelmanos_obs"] = $this->tinelmanos_obs;
              $this->phanel_manos = "";  
              $this->nmgp_dados_form["phanel_manos"] = $this->phanel_manos;
              $this->phanelmanos_obs = "";  
              $this->nmgp_dados_form["phanelmanos_obs"] = $this->phanelmanos_obs;
              $this->filkestein = "";  
              $this->nmgp_dados_form["filkestein"] = $this->filkestein;
              $this->filkestein_obs = "";  
              $this->nmgp_dados_form["filkestein_obs"] = $this->filkestein_obs;
              $this->hombros = "";  
              $this->nmgp_dados_form["hombros"] = $this->hombros;
              $this->hombros_obs = "";  
              $this->nmgp_dados_form["hombros_obs"] = $this->hombros_obs;
              $this->rodillas_cajon = "";  
              $this->nmgp_dados_form["rodillas_cajon"] = $this->rodillas_cajon;
              $this->rodillascajon_obs = "";  
              $this->nmgp_dados_form["rodillascajon_obs"] = $this->rodillascajon_obs;
              $this->rodillas_bostezo = "";  
              $this->nmgp_dados_form["rodillas_bostezo"] = $this->rodillas_bostezo;
              $this->rodillasostezo_obs = "";  
              $this->nmgp_dados_form["rodillasostezo_obs"] = $this->rodillasostezo_obs;
              $this->lasegue = "";  
              $this->nmgp_dados_form["lasegue"] = $this->lasegue;
              $this->lasegue_obs = "";  
              $this->nmgp_dados_form["lasegue_obs"] = $this->lasegue_obs;
              $this->resultado_examen = "";  
              $this->nmgp_dados_form["resultado_examen"] = $this->resultado_examen;
              $this->observaciones = "";  
              $this->nmgp_dados_form["observaciones"] = $this->observaciones;
              $this->nmgp_dados_form["label_cargas"] = $this->label_cargas;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dados_select'];
                  $this->consulta = $this->nmgp_dados_select['consulta'];  
                  $this->control = $this->nmgp_dados_select['control'];  
                  $this->antecedentes_osteo = $this->nmgp_dados_select['antecedentes_osteo'];  
                  $this->antecedentes_carga = $this->nmgp_dados_select['antecedentes_carga'];  
                  $this->antecedentes_otros = $this->nmgp_dados_select['antecedentes_otros'];  
                  $this->sintomas = $this->nmgp_dados_select['sintomas'];  
                  $this->sintomas_otros = $this->nmgp_dados_select['sintomas_otros'];  
                  $this->fuerza = $this->nmgp_dados_select['fuerza'];  
                  $this->fuerza_obs = $this->nmgp_dados_select['fuerza_obs'];  
                  $this->sensibilidad = $this->nmgp_dados_select['sensibilidad'];  
                  $this->sensibilidad_obs = $this->nmgp_dados_select['sensibilidad_obs'];  
                  $this->motilidad = $this->nmgp_dados_select['motilidad'];  
                  $this->motilidad_obs = $this->nmgp_dados_select['motilidad_obs'];  
                  $this->marcha = $this->nmgp_dados_select['marcha'];  
                  $this->marcha_obs = $this->nmgp_dados_select['marcha_obs'];  
                  $this->columna = $this->nmgp_dados_select['columna'];  
                  $this->columna_obs = $this->nmgp_dados_select['columna_obs'];  
                  $this->reflejos = $this->nmgp_dados_select['reflejos'];  
                  $this->reflejos_obs = $this->nmgp_dados_select['reflejos_obs'];  
                  $this->tinel_manos = $this->nmgp_dados_select['tinel_manos'];  
                  $this->tinelmanos_obs = $this->nmgp_dados_select['tinelmanos_obs'];  
                  $this->phanel_manos = $this->nmgp_dados_select['phanel_manos'];  
                  $this->phanelmanos_obs = $this->nmgp_dados_select['phanelmanos_obs'];  
                  $this->filkestein = $this->nmgp_dados_select['filkestein'];  
                  $this->filkestein_obs = $this->nmgp_dados_select['filkestein_obs'];  
                  $this->hombros = $this->nmgp_dados_select['hombros'];  
                  $this->hombros_obs = $this->nmgp_dados_select['hombros_obs'];  
                  $this->rodillas_cajon = $this->nmgp_dados_select['rodillas_cajon'];  
                  $this->rodillascajon_obs = $this->nmgp_dados_select['rodillascajon_obs'];  
                  $this->rodillas_bostezo = $this->nmgp_dados_select['rodillas_bostezo'];  
                  $this->rodillasostezo_obs = $this->nmgp_dados_select['rodillasostezo_obs'];  
                  $this->lasegue = $this->nmgp_dados_select['lasegue'];  
                  $this->lasegue_obs = $this->nmgp_dados_select['lasegue_obs'];  
                  $this->resultado_examen = $this->nmgp_dados_select['resultado_examen'];  
                  $this->observaciones = $this->nmgp_dados_select['observaciones'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['foreign_key'] as $sFKName => $sFKValue)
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
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_form_osteomuscular_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_form_osteomuscular_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("gs_form_osteomuscular_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_osteomuscular", "abdomen", "cabeza", "hombros", "miembros_inferiores", "miembros_superiores", "pelvis", "tronco", "otra_1", "codo_ext_180", "codo_flex_145", "codo_prona_90", "codo_supina_90", "cuello_cervical_ext30", "cuello_cervical_inc30", "cuello_cervical_rot30", "dedos_mano_abduc_20", "dedos_mano_ext40", "dedos_mano_flex90", "hombro_abdu_180", "hombro_abdu_3045", "hombro_circundiccion360", "hombro_ext30", "hombro_flex180", "hombro_rota_ext90", "hombro_rota_int90", "muneca_desv_ext45", "muneca_desv_int15", "muneca_flex_dors_80", "muneca_flex_pal_85", "otra_2", "finkelstein_derecho", "finkelstein_izquierdo", "phalen_derecho", "phalen_izquierdo", "tinel_derecho", "tinel_izquierdo", "otra_3", "lassegue_derecho", "lassegue_izquierdo", "cifosis_dorsal", "epalda_plana", "lordosis_cervical", "lordosis_lumbar", "prueba_schrober", "rectificacion", "rotoescoliosis", "test_wells", "observaciones"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['csrf_token'];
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

   function Form_lookup_antecedentes_osteo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_antecedentes, antecedente  FROM gs_list_antecedentes  ORDER BY id_antecedentes ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'][] = $rs->fields[0];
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
   function Form_lookup_antecedentes_carga()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_manejo, manejo  FROM gs_list_manejo_carga  ORDER BY id_manejo ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'][] = $rs->fields[0];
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
   function Form_lookup_sintomas()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_sintomas, sintoma  FROM gs_list_sintomas  ORDER BY id_sintomas ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'][] = $rs->fields[0];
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
   function Form_lookup_fuerza()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'][] = $rs->fields[0];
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
   function Form_lookup_sensibilidad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'][] = $rs->fields[0];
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
   function Form_lookup_motilidad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'][] = $rs->fields[0];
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
   function Form_lookup_marcha()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'][] = $rs->fields[0];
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
   function Form_lookup_columna()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'][] = $rs->fields[0];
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
   function Form_lookup_reflejos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'][] = $rs->fields[0];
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
   function Form_lookup_tinel_manos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'][] = $rs->fields[0];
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
   function Form_lookup_phanel_manos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'][] = $rs->fields[0];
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
   function Form_lookup_filkestein()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'][] = $rs->fields[0];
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
   function Form_lookup_hombros()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'][] = $rs->fields[0];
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
   function Form_lookup_rodillas_cajon()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'][] = $rs->fields[0];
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
   function Form_lookup_rodillas_bostezo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'][] = $rs->fields[0];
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
   function Form_lookup_lasegue()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'][] = $rs->fields[0];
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
   function Form_lookup_resultado_examen()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado FROM gs_list_normalidad  ORDER BY id_normalidad ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              gs_form_osteomuscular_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_osteomuscular", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_hombros($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "hombros", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "observaciones", $arg_search, $data_search);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter_form'] . " and (consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_gs_form_osteomuscular_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'] = $qt_geral_reg_gs_form_osteomuscular_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_osteomuscular_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_osteomuscular_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_osteomuscular";$nm_numeric[] = "consulta";$nm_numeric[] = "control";$nm_numeric[] = "fuerza";$nm_numeric[] = "sensibilidad";$nm_numeric[] = "motilidad";$nm_numeric[] = "marcha";$nm_numeric[] = "columna";$nm_numeric[] = "reflejos";$nm_numeric[] = "tinel_manos";$nm_numeric[] = "phanel_manos";$nm_numeric[] = "filkestein";$nm_numeric[] = "hombros";$nm_numeric[] = "rodillas_cajon";$nm_numeric[] = "rodillas_bostezo";$nm_numeric[] = "lasegue";$nm_numeric[] = "resultado_examen";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['decimal_db'] == ".")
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
   function SC_lookup_hombros($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT resultado, id_positivo FROM gs_list_positivo WHERE (resultado LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "gs_form_osteomuscular_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_form_osteomuscular_mob_fim.php";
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
       gs_form_osteomuscular_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']);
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

<?php
//
class gs_form_audio_mob_apl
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
   var $id_audio;
   var $cita;
   var $consulta;
   var $control;
   var $ocupacion_anterior;
   var $exposicion_ruido;
   var $antiguedad_anterior;
   var $utilizaba_proteccion;
   var $tipo_proteccion;
   var $motivo_evaluacion;
   var $motivo_evaluacion_1;
   var $ocupacion_actual;
   var $antiguedad_actual;
   var $elementos_proteccion;
   var $elementos_proteccion_1;
   var $frecuecia_proteccion;
   var $proteccion_texto;
   var $factores_riesgo;
   var $factores_riesgo_1;
   var $otro_riesgo;
   var $frecuencia_riesgo;
   var $solventes_organicos;
   var $solventes_organicos_1;
   var $soventes_otros;
   var $quimicos_industriales;
   var $quimicos_industriales_1;
   var $industriales_otros;
   var $antecedentes_morbidos;
   var $antecedentes_morbidos_1;
   var $antecedentes_otologicos;
   var $antecedentes_otologicos_1;
   var $audiometrias_anteriores;
   var $audiometria_ago;
   var $resultado_audiometria;
   var $detalle_audiometria;
   var $otoscopia_derecho_mt;
   var $otoscopia_derecho_cae;
   var $otoscopia_izquierdo_mt;
   var $otoscopia_izquierdo_cae;
   var $impresion_diagnostica;
   var $impresion_diagnostica_i;
   var $texto_diagnostico;
   var $texto_diagnostico_i;
   var $conducta;
   var $conducta_1;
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
          if (isset($this->NM_ajax_info['param']['antecedentes_morbidos']))
          {
              $this->antecedentes_morbidos = $this->NM_ajax_info['param']['antecedentes_morbidos'];
          }
          if (isset($this->NM_ajax_info['param']['antecedentes_otologicos']))
          {
              $this->antecedentes_otologicos = $this->NM_ajax_info['param']['antecedentes_otologicos'];
          }
          if (isset($this->NM_ajax_info['param']['antiguedad_actual']))
          {
              $this->antiguedad_actual = $this->NM_ajax_info['param']['antiguedad_actual'];
          }
          if (isset($this->NM_ajax_info['param']['antiguedad_anterior']))
          {
              $this->antiguedad_anterior = $this->NM_ajax_info['param']['antiguedad_anterior'];
          }
          if (isset($this->NM_ajax_info['param']['audiometria_ago']))
          {
              $this->audiometria_ago = $this->NM_ajax_info['param']['audiometria_ago'];
          }
          if (isset($this->NM_ajax_info['param']['audiometrias_anteriores']))
          {
              $this->audiometrias_anteriores = $this->NM_ajax_info['param']['audiometrias_anteriores'];
          }
          if (isset($this->NM_ajax_info['param']['conducta']))
          {
              $this->conducta = $this->NM_ajax_info['param']['conducta'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_audiometria']))
          {
              $this->detalle_audiometria = $this->NM_ajax_info['param']['detalle_audiometria'];
          }
          if (isset($this->NM_ajax_info['param']['elementos_proteccion']))
          {
              $this->elementos_proteccion = $this->NM_ajax_info['param']['elementos_proteccion'];
          }
          if (isset($this->NM_ajax_info['param']['exposicion_ruido']))
          {
              $this->exposicion_ruido = $this->NM_ajax_info['param']['exposicion_ruido'];
          }
          if (isset($this->NM_ajax_info['param']['factores_riesgo']))
          {
              $this->factores_riesgo = $this->NM_ajax_info['param']['factores_riesgo'];
          }
          if (isset($this->NM_ajax_info['param']['frecuecia_proteccion']))
          {
              $this->frecuecia_proteccion = $this->NM_ajax_info['param']['frecuecia_proteccion'];
          }
          if (isset($this->NM_ajax_info['param']['frecuencia_riesgo']))
          {
              $this->frecuencia_riesgo = $this->NM_ajax_info['param']['frecuencia_riesgo'];
          }
          if (isset($this->NM_ajax_info['param']['id_audio']))
          {
              $this->id_audio = $this->NM_ajax_info['param']['id_audio'];
          }
          if (isset($this->NM_ajax_info['param']['impresion_diagnostica']))
          {
              $this->impresion_diagnostica = $this->NM_ajax_info['param']['impresion_diagnostica'];
          }
          if (isset($this->NM_ajax_info['param']['impresion_diagnostica_i']))
          {
              $this->impresion_diagnostica_i = $this->NM_ajax_info['param']['impresion_diagnostica_i'];
          }
          if (isset($this->NM_ajax_info['param']['industriales_otros']))
          {
              $this->industriales_otros = $this->NM_ajax_info['param']['industriales_otros'];
          }
          if (isset($this->NM_ajax_info['param']['motivo_evaluacion']))
          {
              $this->motivo_evaluacion = $this->NM_ajax_info['param']['motivo_evaluacion'];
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
          if (isset($this->NM_ajax_info['param']['ocupacion_actual']))
          {
              $this->ocupacion_actual = $this->NM_ajax_info['param']['ocupacion_actual'];
          }
          if (isset($this->NM_ajax_info['param']['ocupacion_anterior']))
          {
              $this->ocupacion_anterior = $this->NM_ajax_info['param']['ocupacion_anterior'];
          }
          if (isset($this->NM_ajax_info['param']['otoscopia_derecho_cae']))
          {
              $this->otoscopia_derecho_cae = $this->NM_ajax_info['param']['otoscopia_derecho_cae'];
          }
          if (isset($this->NM_ajax_info['param']['otoscopia_derecho_mt']))
          {
              $this->otoscopia_derecho_mt = $this->NM_ajax_info['param']['otoscopia_derecho_mt'];
          }
          if (isset($this->NM_ajax_info['param']['otoscopia_izquierdo_cae']))
          {
              $this->otoscopia_izquierdo_cae = $this->NM_ajax_info['param']['otoscopia_izquierdo_cae'];
          }
          if (isset($this->NM_ajax_info['param']['otoscopia_izquierdo_mt']))
          {
              $this->otoscopia_izquierdo_mt = $this->NM_ajax_info['param']['otoscopia_izquierdo_mt'];
          }
          if (isset($this->NM_ajax_info['param']['otro_riesgo']))
          {
              $this->otro_riesgo = $this->NM_ajax_info['param']['otro_riesgo'];
          }
          if (isset($this->NM_ajax_info['param']['proteccion_texto']))
          {
              $this->proteccion_texto = $this->NM_ajax_info['param']['proteccion_texto'];
          }
          if (isset($this->NM_ajax_info['param']['quimicos_industriales']))
          {
              $this->quimicos_industriales = $this->NM_ajax_info['param']['quimicos_industriales'];
          }
          if (isset($this->NM_ajax_info['param']['resultado_audiometria']))
          {
              $this->resultado_audiometria = $this->NM_ajax_info['param']['resultado_audiometria'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['solventes_organicos']))
          {
              $this->solventes_organicos = $this->NM_ajax_info['param']['solventes_organicos'];
          }
          if (isset($this->NM_ajax_info['param']['soventes_otros']))
          {
              $this->soventes_otros = $this->NM_ajax_info['param']['soventes_otros'];
          }
          if (isset($this->NM_ajax_info['param']['texto_diagnostico']))
          {
              $this->texto_diagnostico = $this->NM_ajax_info['param']['texto_diagnostico'];
          }
          if (isset($this->NM_ajax_info['param']['texto_diagnostico_i']))
          {
              $this->texto_diagnostico_i = $this->NM_ajax_info['param']['texto_diagnostico_i'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_proteccion']))
          {
              $this->tipo_proteccion = $this->NM_ajax_info['param']['tipo_proteccion'];
          }
          if (isset($this->NM_ajax_info['param']['utilizaba_proteccion']))
          {
              $this->utilizaba_proteccion = $this->NM_ajax_info['param']['utilizaba_proteccion'];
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
      if (isset($_POST["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_POST["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_GET["var_consulta"]) && isset($this->var_consulta)) 
      {
          $_SESSION['var_consulta'] = $this->var_consulta;
      }
      if (isset($_GET["var_control"]) && isset($this->var_control)) 
      {
          $_SESSION['var_control'] = $this->var_control;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_form_audio_mob($cadapar[1]);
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
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['sc_redir_insert'] = $this->sc_redir_insert;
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
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_form_audio_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_form_audio_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_audio_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_audio_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_audio_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_audio_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_form_audio_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_audio_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_audio";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_form_audio_mob")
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


      $_SESSION['scriptcase']['error_icon']['gs_form_audio_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_form_audio_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto']      = 'on';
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
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_orig'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_pesq'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_audio_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_audio_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_audio_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form'];
          if (!isset($this->id_audio)){$this->id_audio = $this->nmgp_dados_form['id_audio'];} 
          if (!isset($this->cita)){$this->cita = $this->nmgp_dados_form['cita'];} 
          if (!isset($this->consulta)){$this->consulta = $this->nmgp_dados_form['consulta'];} 
          if (!isset($this->control)){$this->control = $this->nmgp_dados_form['control'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_form_audio_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'gs_form_audio_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_form_audio_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_form_audio/gs_form_audio_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_form_audio_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_form_audio_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao']))
         { 
             if ($this->id_audio != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_audio_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form'];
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
      $_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'on';
 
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

$_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->ocupacion_anterior)) { $this->nm_limpa_alfa($this->ocupacion_anterior); }
      if (isset($this->exposicion_ruido)) { $this->nm_limpa_alfa($this->exposicion_ruido); }
      if (isset($this->antiguedad_anterior)) { $this->nm_limpa_alfa($this->antiguedad_anterior); }
      if (isset($this->utilizaba_proteccion)) { $this->nm_limpa_alfa($this->utilizaba_proteccion); }
      if (isset($this->tipo_proteccion)) { $this->nm_limpa_alfa($this->tipo_proteccion); }
      if (isset($this->motivo_evaluacion)) { $this->nm_limpa_alfa($this->motivo_evaluacion); }
      if (isset($this->ocupacion_actual)) { $this->nm_limpa_alfa($this->ocupacion_actual); }
      if (isset($this->antiguedad_actual)) { $this->nm_limpa_alfa($this->antiguedad_actual); }
      if (isset($this->elementos_proteccion)) { $this->nm_limpa_alfa($this->elementos_proteccion); }
      if (isset($this->frecuecia_proteccion)) { $this->nm_limpa_alfa($this->frecuecia_proteccion); }
      if (isset($this->proteccion_texto)) { $this->nm_limpa_alfa($this->proteccion_texto); }
      if (isset($this->factores_riesgo)) { $this->nm_limpa_alfa($this->factores_riesgo); }
      if (isset($this->otro_riesgo)) { $this->nm_limpa_alfa($this->otro_riesgo); }
      if (isset($this->frecuencia_riesgo)) { $this->nm_limpa_alfa($this->frecuencia_riesgo); }
      if (isset($this->solventes_organicos)) { $this->nm_limpa_alfa($this->solventes_organicos); }
      if (isset($this->soventes_otros)) { $this->nm_limpa_alfa($this->soventes_otros); }
      if (isset($this->quimicos_industriales)) { $this->nm_limpa_alfa($this->quimicos_industriales); }
      if (isset($this->industriales_otros)) { $this->nm_limpa_alfa($this->industriales_otros); }
      if (isset($this->antecedentes_morbidos)) { $this->nm_limpa_alfa($this->antecedentes_morbidos); }
      if (isset($this->antecedentes_otologicos)) { $this->nm_limpa_alfa($this->antecedentes_otologicos); }
      if (isset($this->audiometrias_anteriores)) { $this->nm_limpa_alfa($this->audiometrias_anteriores); }
      if (isset($this->audiometria_ago)) { $this->nm_limpa_alfa($this->audiometria_ago); }
      if (isset($this->resultado_audiometria)) { $this->nm_limpa_alfa($this->resultado_audiometria); }
      if (isset($this->detalle_audiometria)) { $this->nm_limpa_alfa($this->detalle_audiometria); }
      if (isset($this->otoscopia_derecho_mt)) { $this->nm_limpa_alfa($this->otoscopia_derecho_mt); }
      if (isset($this->otoscopia_derecho_cae)) { $this->nm_limpa_alfa($this->otoscopia_derecho_cae); }
      if (isset($this->otoscopia_izquierdo_mt)) { $this->nm_limpa_alfa($this->otoscopia_izquierdo_mt); }
      if (isset($this->otoscopia_izquierdo_cae)) { $this->nm_limpa_alfa($this->otoscopia_izquierdo_cae); }
      if (isset($this->impresion_diagnostica)) { $this->nm_limpa_alfa($this->impresion_diagnostica); }
      if (isset($this->impresion_diagnostica_i)) { $this->nm_limpa_alfa($this->impresion_diagnostica_i); }
      if (isset($this->texto_diagnostico)) { $this->nm_limpa_alfa($this->texto_diagnostico); }
      if (isset($this->texto_diagnostico_i)) { $this->nm_limpa_alfa($this->texto_diagnostico_i); }
      if (isset($this->conducta)) { $this->nm_limpa_alfa($this->conducta); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_audio
      $this->field_config['id_audio']               = array();
      $this->field_config['id_audio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_audio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_audio']['symbol_dec'] = '';
      $this->field_config['id_audio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_audio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cita
      $this->field_config['cita']               = array();
      $this->field_config['cita']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cita']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cita']['symbol_dec'] = '';
      $this->field_config['cita']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cita']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Gera_log_access'] = false;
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
          if ('validate_ocupacion_anterior' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ocupacion_anterior');
          }
          if ('validate_exposicion_ruido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'exposicion_ruido');
          }
          if ('validate_antiguedad_anterior' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antiguedad_anterior');
          }
          if ('validate_utilizaba_proteccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'utilizaba_proteccion');
          }
          if ('validate_tipo_proteccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_proteccion');
          }
          if ('validate_motivo_evaluacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'motivo_evaluacion');
          }
          if ('validate_ocupacion_actual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ocupacion_actual');
          }
          if ('validate_antiguedad_actual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antiguedad_actual');
          }
          if ('validate_elementos_proteccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'elementos_proteccion');
          }
          if ('validate_frecuecia_proteccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'frecuecia_proteccion');
          }
          if ('validate_proteccion_texto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'proteccion_texto');
          }
          if ('validate_factores_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factores_riesgo');
          }
          if ('validate_otro_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otro_riesgo');
          }
          if ('validate_frecuencia_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'frecuencia_riesgo');
          }
          if ('validate_solventes_organicos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'solventes_organicos');
          }
          if ('validate_soventes_otros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'soventes_otros');
          }
          if ('validate_quimicos_industriales' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'quimicos_industriales');
          }
          if ('validate_industriales_otros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'industriales_otros');
          }
          if ('validate_antecedentes_morbidos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antecedentes_morbidos');
          }
          if ('validate_antecedentes_otologicos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'antecedentes_otologicos');
          }
          if ('validate_audiometrias_anteriores' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'audiometrias_anteriores');
          }
          if ('validate_audiometria_ago' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'audiometria_ago');
          }
          if ('validate_resultado_audiometria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resultado_audiometria');
          }
          if ('validate_detalle_audiometria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_audiometria');
          }
          if ('validate_otoscopia_derecho_mt' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otoscopia_derecho_mt');
          }
          if ('validate_otoscopia_derecho_cae' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otoscopia_derecho_cae');
          }
          if ('validate_otoscopia_izquierdo_mt' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otoscopia_izquierdo_mt');
          }
          if ('validate_otoscopia_izquierdo_cae' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otoscopia_izquierdo_cae');
          }
          if ('validate_impresion_diagnostica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'impresion_diagnostica');
          }
          if ('validate_texto_diagnostico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'texto_diagnostico');
          }
          if ('validate_impresion_diagnostica_i' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'impresion_diagnostica_i');
          }
          if ('validate_texto_diagnostico_i' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'texto_diagnostico_i');
          }
          if ('validate_conducta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'conducta');
          }
          gs_form_audio_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->motivo_evaluacion))
          {
              $x = 0; 
              $this->motivo_evaluacion_1 = $this->motivo_evaluacion;
              $this->motivo_evaluacion = ""; 
              if ($this->motivo_evaluacion_1 != "") 
              { 
                  foreach ($this->motivo_evaluacion_1 as $dados_motivo_evaluacion_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->motivo_evaluacion .= ";";
                      } 
                      $this->motivo_evaluacion .= $dados_motivo_evaluacion_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->elementos_proteccion))
          {
              $x = 0; 
              $this->elementos_proteccion_1 = $this->elementos_proteccion;
              $this->elementos_proteccion = ""; 
              if ($this->elementos_proteccion_1 != "") 
              { 
                  foreach ($this->elementos_proteccion_1 as $dados_elementos_proteccion_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->elementos_proteccion .= ";";
                      } 
                      $this->elementos_proteccion .= $dados_elementos_proteccion_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->factores_riesgo))
          {
              $x = 0; 
              $this->factores_riesgo_1 = $this->factores_riesgo;
              $this->factores_riesgo = ""; 
              if ($this->factores_riesgo_1 != "") 
              { 
                  foreach ($this->factores_riesgo_1 as $dados_factores_riesgo_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->factores_riesgo .= ";";
                      } 
                      $this->factores_riesgo .= $dados_factores_riesgo_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->solventes_organicos))
          {
              $x = 0; 
              $this->solventes_organicos_1 = $this->solventes_organicos;
              $this->solventes_organicos = ""; 
              if ($this->solventes_organicos_1 != "") 
              { 
                  foreach ($this->solventes_organicos_1 as $dados_solventes_organicos_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->solventes_organicos .= ";";
                      } 
                      $this->solventes_organicos .= $dados_solventes_organicos_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->quimicos_industriales))
          {
              $x = 0; 
              $this->quimicos_industriales_1 = $this->quimicos_industriales;
              $this->quimicos_industriales = ""; 
              if ($this->quimicos_industriales_1 != "") 
              { 
                  foreach ($this->quimicos_industriales_1 as $dados_quimicos_industriales_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->quimicos_industriales .= ";";
                      } 
                      $this->quimicos_industriales .= $dados_quimicos_industriales_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->antecedentes_morbidos))
          {
              $x = 0; 
              $this->antecedentes_morbidos_1 = $this->antecedentes_morbidos;
              $this->antecedentes_morbidos = ""; 
              if ($this->antecedentes_morbidos_1 != "") 
              { 
                  foreach ($this->antecedentes_morbidos_1 as $dados_antecedentes_morbidos_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->antecedentes_morbidos .= ";";
                      } 
                      $this->antecedentes_morbidos .= $dados_antecedentes_morbidos_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->antecedentes_otologicos))
          {
              $x = 0; 
              $this->antecedentes_otologicos_1 = $this->antecedentes_otologicos;
              $this->antecedentes_otologicos = ""; 
              if ($this->antecedentes_otologicos_1 != "") 
              { 
                  foreach ($this->antecedentes_otologicos_1 as $dados_antecedentes_otologicos_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->antecedentes_otologicos .= ";";
                      } 
                      $this->antecedentes_otologicos .= $dados_antecedentes_otologicos_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->conducta))
          {
              $x = 0; 
              $this->conducta_1 = $this->conducta;
              $this->conducta = ""; 
              if ($this->conducta_1 != "") 
              { 
                  foreach ($this->conducta_1 as $dados_conducta_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->conducta .= ";";
                      } 
                      $this->conducta .= $dados_conducta_1;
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
              gs_form_audio_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_form_audio_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          gs_form_audio_mob_pack_ajax_response();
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
          gs_form_audio_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_form_audio_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_audio") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_form_audio_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_form_audio_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_form_audio_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_audio_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_form_audio_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_audio_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_form_audio_mob_pack_ajax_response();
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
           case 'ocupacion_anterior':
               return "Ocupacion Anterior";
               break;
           case 'exposicion_ruido':
               return "Exposicion a Ruido";
               break;
           case 'antiguedad_anterior':
               return "Antiguedad en Cargo Anterior";
               break;
           case 'utilizaba_proteccion':
               return "Utilizaba Elementos de Protección Auditiva?";
               break;
           case 'tipo_proteccion':
               return "Tipo de Protección";
               break;
           case 'motivo_evaluacion':
               return "Motivo de Evaluación Auditiva";
               break;
           case 'ocupacion_actual':
               return "Ocupación  - Actividad Actual";
               break;
           case 'antiguedad_actual':
               return "Antiguedad en Cargo Actual";
               break;
           case 'elementos_proteccion':
               return "Utilización de Elementos de Proteccion";
               break;
           case 'frecuecia_proteccion':
               return "Frecuencia de Uso de Proteccion";
               break;
           case 'proteccion_texto':
               return "Por qué?";
               break;
           case 'factores_riesgo':
               return "Factores de Riesgo";
               break;
           case 'otro_riesgo':
               return "Otros Riesgos";
               break;
           case 'frecuencia_riesgo':
               return "Frecuencia  de Exposición al Riesgo";
               break;
           case 'solventes_organicos':
               return "Solventes Orgánicos";
               break;
           case 'soventes_otros':
               return "Otros Solventes";
               break;
           case 'quimicos_industriales':
               return "Quimicos Industriales";
               break;
           case 'industriales_otros':
               return "Otros Químicos Industriales";
               break;
           case 'antecedentes_morbidos':
               return "Antecedentes Mórbidos";
               break;
           case 'antecedentes_otologicos':
               return "Antecedentes Otológicos";
               break;
           case 'audiometrias_anteriores':
               return "Audiometrias Anteriores";
               break;
           case 'audiometria_ago':
               return "Hace Cuánto Tiempo?";
               break;
           case 'resultado_audiometria':
               return "Resultado";
               break;
           case 'detalle_audiometria':
               return "Detalle";
               break;
           case 'otoscopia_derecho_mt':
               return "Oido Derecho MT";
               break;
           case 'otoscopia_derecho_cae':
               return "Oido Derecho CAE";
               break;
           case 'otoscopia_izquierdo_mt':
               return "Oido Izquierdo MT";
               break;
           case 'otoscopia_izquierdo_cae':
               return "Oido Izquierdo CAE";
               break;
           case 'impresion_diagnostica':
               return "Impresión Diagnóstica Oido Derecho";
               break;
           case 'texto_diagnostico':
               return "Observaciones Oido Derecho";
               break;
           case 'impresion_diagnostica_i':
               return "Impresión Diagnostica Oido Izquierdo";
               break;
           case 'texto_diagnostico_i':
               return "Observaciones Oido Izquierdo";
               break;
           case 'conducta':
               return "Conducta";
               break;
           case 'id_audio':
               return "Id Audio";
               break;
           case 'cita':
               return "Cita";
               break;
           case 'consulta':
               return "Consulta";
               break;
           case 'control':
               return "Control";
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_form_audio_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_audio_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_form_audio_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_form_audio_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'ocupacion_anterior' == $filtro)
        $this->ValidateField_ocupacion_anterior($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'exposicion_ruido' == $filtro)
        $this->ValidateField_exposicion_ruido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antiguedad_anterior' == $filtro)
        $this->ValidateField_antiguedad_anterior($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'utilizaba_proteccion' == $filtro)
        $this->ValidateField_utilizaba_proteccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_proteccion' == $filtro)
        $this->ValidateField_tipo_proteccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'motivo_evaluacion' == $filtro)
        $this->ValidateField_motivo_evaluacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ocupacion_actual' == $filtro)
        $this->ValidateField_ocupacion_actual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antiguedad_actual' == $filtro)
        $this->ValidateField_antiguedad_actual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'elementos_proteccion' == $filtro)
        $this->ValidateField_elementos_proteccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'frecuecia_proteccion' == $filtro)
        $this->ValidateField_frecuecia_proteccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'proteccion_texto' == $filtro)
        $this->ValidateField_proteccion_texto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factores_riesgo' == $filtro)
        $this->ValidateField_factores_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otro_riesgo' == $filtro)
        $this->ValidateField_otro_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'frecuencia_riesgo' == $filtro)
        $this->ValidateField_frecuencia_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'solventes_organicos' == $filtro)
        $this->ValidateField_solventes_organicos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'soventes_otros' == $filtro)
        $this->ValidateField_soventes_otros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'quimicos_industriales' == $filtro)
        $this->ValidateField_quimicos_industriales($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'industriales_otros' == $filtro)
        $this->ValidateField_industriales_otros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antecedentes_morbidos' == $filtro)
        $this->ValidateField_antecedentes_morbidos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'antecedentes_otologicos' == $filtro)
        $this->ValidateField_antecedentes_otologicos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'audiometrias_anteriores' == $filtro)
        $this->ValidateField_audiometrias_anteriores($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'audiometria_ago' == $filtro)
        $this->ValidateField_audiometria_ago($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resultado_audiometria' == $filtro)
        $this->ValidateField_resultado_audiometria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_audiometria' == $filtro)
        $this->ValidateField_detalle_audiometria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otoscopia_derecho_mt' == $filtro)
        $this->ValidateField_otoscopia_derecho_mt($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otoscopia_derecho_cae' == $filtro)
        $this->ValidateField_otoscopia_derecho_cae($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otoscopia_izquierdo_mt' == $filtro)
        $this->ValidateField_otoscopia_izquierdo_mt($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otoscopia_izquierdo_cae' == $filtro)
        $this->ValidateField_otoscopia_izquierdo_cae($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'impresion_diagnostica' == $filtro)
        $this->ValidateField_impresion_diagnostica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'texto_diagnostico' == $filtro)
        $this->ValidateField_texto_diagnostico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'impresion_diagnostica_i' == $filtro)
        $this->ValidateField_impresion_diagnostica_i($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'texto_diagnostico_i' == $filtro)
        $this->ValidateField_texto_diagnostico_i($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'conducta' == $filtro)
        $this->ValidateField_conducta($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_ocupacion_anterior(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ocupacion_anterior) > 200) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ocupacion Anterior " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ocupacion_anterior']))
              {
                  $Campos_Erros['ocupacion_anterior'] = array();
              }
              $Campos_Erros['ocupacion_anterior'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ocupacion_anterior']) || !is_array($this->NM_ajax_info['errList']['ocupacion_anterior']))
              {
                  $this->NM_ajax_info['errList']['ocupacion_anterior'] = array();
              }
              $this->NM_ajax_info['errList']['ocupacion_anterior'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ocupacion_anterior';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ocupacion_anterior

    function ValidateField_exposicion_ruido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->exposicion_ruido == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->exposicion_ruido === "" || is_null($this->exposicion_ruido))  
      { 
          $this->exposicion_ruido = 0;
          $this->sc_force_zero[] = 'exposicion_ruido';
      } 
      if ($this->exposicion_ruido != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido']) && !in_array($this->exposicion_ruido, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['exposicion_ruido']))
              {
                  $Campos_Erros['exposicion_ruido'] = array();
              }
              $Campos_Erros['exposicion_ruido'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['exposicion_ruido']) || !is_array($this->NM_ajax_info['errList']['exposicion_ruido']))
              {
                  $this->NM_ajax_info['errList']['exposicion_ruido'] = array();
              }
              $this->NM_ajax_info['errList']['exposicion_ruido'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'exposicion_ruido';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_exposicion_ruido

    function ValidateField_antiguedad_anterior(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->antiguedad_anterior) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Antiguedad en Cargo Anterior " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['antiguedad_anterior']))
              {
                  $Campos_Erros['antiguedad_anterior'] = array();
              }
              $Campos_Erros['antiguedad_anterior'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['antiguedad_anterior']) || !is_array($this->NM_ajax_info['errList']['antiguedad_anterior']))
              {
                  $this->NM_ajax_info['errList']['antiguedad_anterior'] = array();
              }
              $this->NM_ajax_info['errList']['antiguedad_anterior'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antiguedad_anterior';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antiguedad_anterior

    function ValidateField_utilizaba_proteccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->utilizaba_proteccion == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->utilizaba_proteccion === "" || is_null($this->utilizaba_proteccion))  
      { 
          $this->utilizaba_proteccion = 0;
          $this->sc_force_zero[] = 'utilizaba_proteccion';
      } 
      if ($this->utilizaba_proteccion != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion']) && !in_array($this->utilizaba_proteccion, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['utilizaba_proteccion']))
              {
                  $Campos_Erros['utilizaba_proteccion'] = array();
              }
              $Campos_Erros['utilizaba_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['utilizaba_proteccion']) || !is_array($this->NM_ajax_info['errList']['utilizaba_proteccion']))
              {
                  $this->NM_ajax_info['errList']['utilizaba_proteccion'] = array();
              }
              $this->NM_ajax_info['errList']['utilizaba_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'utilizaba_proteccion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_utilizaba_proteccion

    function ValidateField_tipo_proteccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->tipo_proteccion) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Tipo de Protección " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['tipo_proteccion']))
              {
                  $Campos_Erros['tipo_proteccion'] = array();
              }
              $Campos_Erros['tipo_proteccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['tipo_proteccion']) || !is_array($this->NM_ajax_info['errList']['tipo_proteccion']))
              {
                  $this->NM_ajax_info['errList']['tipo_proteccion'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_proteccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_proteccion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_proteccion

    function ValidateField_motivo_evaluacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->motivo_evaluacion) && !is_array($this->motivo_evaluacion))
      {
          $this->motivo_evaluacion = explode(";", $this->motivo_evaluacion);
      }
      if (is_array($this->motivo_evaluacion))
      {
          $x = 0; 
          $this->motivo_evaluacion_1 = array(); 
          foreach ($this->motivo_evaluacion as $ind => $dados_motivo_evaluacion_1 ) 
          {
              if ($dados_motivo_evaluacion_1 != "") 
              {
                  $this->motivo_evaluacion_1[] = $dados_motivo_evaluacion_1;
              } 
          } 
          $this->motivo_evaluacion = ""; 
          if ($this->motivo_evaluacion_1 != "") 
          { 
              foreach ($this->motivo_evaluacion_1 as $dados_motivo_evaluacion_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->motivo_evaluacion .= ";";
                       } 
                       $this->motivo_evaluacion .= $dados_motivo_evaluacion_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']) && !in_array($dados_motivo_evaluacion_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['motivo_evaluacion']))
                           {
                               $Campos_Erros['motivo_evaluacion'] = array();
                           }
                           $Campos_Erros['motivo_evaluacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['motivo_evaluacion']) || !is_array($this->NM_ajax_info['errList']['motivo_evaluacion']))
                           {
                               $this->NM_ajax_info['errList']['motivo_evaluacion'] = array();
                           }
                           $this->NM_ajax_info['errList']['motivo_evaluacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'motivo_evaluacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_motivo_evaluacion

    function ValidateField_ocupacion_actual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ocupacion_actual) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ocupación  - Actividad Actual " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ocupacion_actual']))
              {
                  $Campos_Erros['ocupacion_actual'] = array();
              }
              $Campos_Erros['ocupacion_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ocupacion_actual']) || !is_array($this->NM_ajax_info['errList']['ocupacion_actual']))
              {
                  $this->NM_ajax_info['errList']['ocupacion_actual'] = array();
              }
              $this->NM_ajax_info['errList']['ocupacion_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ocupacion_actual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ocupacion_actual

    function ValidateField_antiguedad_actual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->antiguedad_actual) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Antiguedad en Cargo Actual " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['antiguedad_actual']))
              {
                  $Campos_Erros['antiguedad_actual'] = array();
              }
              $Campos_Erros['antiguedad_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['antiguedad_actual']) || !is_array($this->NM_ajax_info['errList']['antiguedad_actual']))
              {
                  $this->NM_ajax_info['errList']['antiguedad_actual'] = array();
              }
              $this->NM_ajax_info['errList']['antiguedad_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antiguedad_actual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antiguedad_actual

    function ValidateField_elementos_proteccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->elementos_proteccion) && !is_array($this->elementos_proteccion))
      {
          $this->elementos_proteccion = explode(";", $this->elementos_proteccion);
      }
      if (is_array($this->elementos_proteccion))
      {
          $x = 0; 
          $this->elementos_proteccion_1 = array(); 
          foreach ($this->elementos_proteccion as $ind => $dados_elementos_proteccion_1 ) 
          {
              if ($dados_elementos_proteccion_1 != "") 
              {
                  $this->elementos_proteccion_1[] = $dados_elementos_proteccion_1;
              } 
          } 
          $this->elementos_proteccion = ""; 
          if ($this->elementos_proteccion_1 != "") 
          { 
              foreach ($this->elementos_proteccion_1 as $dados_elementos_proteccion_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->elementos_proteccion .= ";";
                       } 
                       $this->elementos_proteccion .= $dados_elementos_proteccion_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']) && !in_array($dados_elementos_proteccion_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['elementos_proteccion']))
                           {
                               $Campos_Erros['elementos_proteccion'] = array();
                           }
                           $Campos_Erros['elementos_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['elementos_proteccion']) || !is_array($this->NM_ajax_info['errList']['elementos_proteccion']))
                           {
                               $this->NM_ajax_info['errList']['elementos_proteccion'] = array();
                           }
                           $this->NM_ajax_info['errList']['elementos_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'elementos_proteccion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_elementos_proteccion

    function ValidateField_frecuecia_proteccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->frecuecia_proteccion == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->frecuecia_proteccion != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']) && !in_array($this->frecuecia_proteccion, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['frecuecia_proteccion']))
              {
                  $Campos_Erros['frecuecia_proteccion'] = array();
              }
              $Campos_Erros['frecuecia_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['frecuecia_proteccion']) || !is_array($this->NM_ajax_info['errList']['frecuecia_proteccion']))
              {
                  $this->NM_ajax_info['errList']['frecuecia_proteccion'] = array();
              }
              $this->NM_ajax_info['errList']['frecuecia_proteccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'frecuecia_proteccion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_frecuecia_proteccion

    function ValidateField_proteccion_texto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->proteccion_texto) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Por qué? " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['proteccion_texto']))
              {
                  $Campos_Erros['proteccion_texto'] = array();
              }
              $Campos_Erros['proteccion_texto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['proteccion_texto']) || !is_array($this->NM_ajax_info['errList']['proteccion_texto']))
              {
                  $this->NM_ajax_info['errList']['proteccion_texto'] = array();
              }
              $this->NM_ajax_info['errList']['proteccion_texto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'proteccion_texto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_proteccion_texto

    function ValidateField_factores_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->factores_riesgo) && !is_array($this->factores_riesgo))
      {
          $this->factores_riesgo = explode(";", $this->factores_riesgo);
      }
      if (is_array($this->factores_riesgo))
      {
          $x = 0; 
          $this->factores_riesgo_1 = array(); 
          foreach ($this->factores_riesgo as $ind => $dados_factores_riesgo_1 ) 
          {
              if ($dados_factores_riesgo_1 != "") 
              {
                  $this->factores_riesgo_1[] = $dados_factores_riesgo_1;
              } 
          } 
          $this->factores_riesgo = ""; 
          if ($this->factores_riesgo_1 != "") 
          { 
              foreach ($this->factores_riesgo_1 as $dados_factores_riesgo_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->factores_riesgo .= ";";
                       } 
                       $this->factores_riesgo .= $dados_factores_riesgo_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']) && !in_array($dados_factores_riesgo_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['factores_riesgo']))
                           {
                               $Campos_Erros['factores_riesgo'] = array();
                           }
                           $Campos_Erros['factores_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['factores_riesgo']) || !is_array($this->NM_ajax_info['errList']['factores_riesgo']))
                           {
                               $this->NM_ajax_info['errList']['factores_riesgo'] = array();
                           }
                           $this->NM_ajax_info['errList']['factores_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'factores_riesgo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_factores_riesgo

    function ValidateField_otro_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->otro_riesgo) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Riesgos " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['otro_riesgo']))
              {
                  $Campos_Erros['otro_riesgo'] = array();
              }
              $Campos_Erros['otro_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['otro_riesgo']) || !is_array($this->NM_ajax_info['errList']['otro_riesgo']))
              {
                  $this->NM_ajax_info['errList']['otro_riesgo'] = array();
              }
              $this->NM_ajax_info['errList']['otro_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otro_riesgo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otro_riesgo

    function ValidateField_frecuencia_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->frecuencia_riesgo) > 200) 
          { 
              $hasError = true;
              $Campos_Crit .= "Frecuencia  de Exposición al Riesgo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['frecuencia_riesgo']))
              {
                  $Campos_Erros['frecuencia_riesgo'] = array();
              }
              $Campos_Erros['frecuencia_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['frecuencia_riesgo']) || !is_array($this->NM_ajax_info['errList']['frecuencia_riesgo']))
              {
                  $this->NM_ajax_info['errList']['frecuencia_riesgo'] = array();
              }
              $this->NM_ajax_info['errList']['frecuencia_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'frecuencia_riesgo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_frecuencia_riesgo

    function ValidateField_solventes_organicos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->solventes_organicos) && !is_array($this->solventes_organicos))
      {
          $this->solventes_organicos = explode(";", $this->solventes_organicos);
      }
      if (is_array($this->solventes_organicos))
      {
          $x = 0; 
          $this->solventes_organicos_1 = array(); 
          foreach ($this->solventes_organicos as $ind => $dados_solventes_organicos_1 ) 
          {
              if ($dados_solventes_organicos_1 != "") 
              {
                  $this->solventes_organicos_1[] = $dados_solventes_organicos_1;
              } 
          } 
          $this->solventes_organicos = ""; 
          if ($this->solventes_organicos_1 != "") 
          { 
              foreach ($this->solventes_organicos_1 as $dados_solventes_organicos_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->solventes_organicos .= ";";
                       } 
                       $this->solventes_organicos .= $dados_solventes_organicos_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']) && !in_array($dados_solventes_organicos_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['solventes_organicos']))
                           {
                               $Campos_Erros['solventes_organicos'] = array();
                           }
                           $Campos_Erros['solventes_organicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['solventes_organicos']) || !is_array($this->NM_ajax_info['errList']['solventes_organicos']))
                           {
                               $this->NM_ajax_info['errList']['solventes_organicos'] = array();
                           }
                           $this->NM_ajax_info['errList']['solventes_organicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'solventes_organicos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_solventes_organicos

    function ValidateField_soventes_otros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->soventes_otros) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Solventes " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['soventes_otros']))
              {
                  $Campos_Erros['soventes_otros'] = array();
              }
              $Campos_Erros['soventes_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['soventes_otros']) || !is_array($this->NM_ajax_info['errList']['soventes_otros']))
              {
                  $this->NM_ajax_info['errList']['soventes_otros'] = array();
              }
              $this->NM_ajax_info['errList']['soventes_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'soventes_otros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_soventes_otros

    function ValidateField_quimicos_industriales(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->quimicos_industriales) && !is_array($this->quimicos_industriales))
      {
          $this->quimicos_industriales = explode(";", $this->quimicos_industriales);
      }
      if (is_array($this->quimicos_industriales))
      {
          $x = 0; 
          $this->quimicos_industriales_1 = array(); 
          foreach ($this->quimicos_industriales as $ind => $dados_quimicos_industriales_1 ) 
          {
              if ($dados_quimicos_industriales_1 != "") 
              {
                  $this->quimicos_industriales_1[] = $dados_quimicos_industriales_1;
              } 
          } 
          $this->quimicos_industriales = ""; 
          if ($this->quimicos_industriales_1 != "") 
          { 
              foreach ($this->quimicos_industriales_1 as $dados_quimicos_industriales_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->quimicos_industriales .= ";";
                       } 
                       $this->quimicos_industriales .= $dados_quimicos_industriales_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']) && !in_array($dados_quimicos_industriales_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['quimicos_industriales']))
                           {
                               $Campos_Erros['quimicos_industriales'] = array();
                           }
                           $Campos_Erros['quimicos_industriales'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['quimicos_industriales']) || !is_array($this->NM_ajax_info['errList']['quimicos_industriales']))
                           {
                               $this->NM_ajax_info['errList']['quimicos_industriales'] = array();
                           }
                           $this->NM_ajax_info['errList']['quimicos_industriales'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'quimicos_industriales';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_quimicos_industriales

    function ValidateField_industriales_otros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->industriales_otros) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Químicos Industriales " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['industriales_otros']))
              {
                  $Campos_Erros['industriales_otros'] = array();
              }
              $Campos_Erros['industriales_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['industriales_otros']) || !is_array($this->NM_ajax_info['errList']['industriales_otros']))
              {
                  $this->NM_ajax_info['errList']['industriales_otros'] = array();
              }
              $this->NM_ajax_info['errList']['industriales_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'industriales_otros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_industriales_otros

    function ValidateField_antecedentes_morbidos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->antecedentes_morbidos) && !is_array($this->antecedentes_morbidos))
      {
          $this->antecedentes_morbidos = explode(";", $this->antecedentes_morbidos);
      }
      if (is_array($this->antecedentes_morbidos))
      {
          $x = 0; 
          $this->antecedentes_morbidos_1 = array(); 
          foreach ($this->antecedentes_morbidos as $ind => $dados_antecedentes_morbidos_1 ) 
          {
              if ($dados_antecedentes_morbidos_1 != "") 
              {
                  $this->antecedentes_morbidos_1[] = $dados_antecedentes_morbidos_1;
              } 
          } 
          $this->antecedentes_morbidos = ""; 
          if ($this->antecedentes_morbidos_1 != "") 
          { 
              foreach ($this->antecedentes_morbidos_1 as $dados_antecedentes_morbidos_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->antecedentes_morbidos .= ";";
                       } 
                       $this->antecedentes_morbidos .= $dados_antecedentes_morbidos_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']) && !in_array($dados_antecedentes_morbidos_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['antecedentes_morbidos']))
                           {
                               $Campos_Erros['antecedentes_morbidos'] = array();
                           }
                           $Campos_Erros['antecedentes_morbidos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['antecedentes_morbidos']) || !is_array($this->NM_ajax_info['errList']['antecedentes_morbidos']))
                           {
                               $this->NM_ajax_info['errList']['antecedentes_morbidos'] = array();
                           }
                           $this->NM_ajax_info['errList']['antecedentes_morbidos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antecedentes_morbidos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antecedentes_morbidos

    function ValidateField_antecedentes_otologicos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->antecedentes_otologicos) && !is_array($this->antecedentes_otologicos))
      {
          $this->antecedentes_otologicos = explode(";", $this->antecedentes_otologicos);
      }
      if (is_array($this->antecedentes_otologicos))
      {
          $x = 0; 
          $this->antecedentes_otologicos_1 = array(); 
          foreach ($this->antecedentes_otologicos as $ind => $dados_antecedentes_otologicos_1 ) 
          {
              if ($dados_antecedentes_otologicos_1 != "") 
              {
                  $this->antecedentes_otologicos_1[] = $dados_antecedentes_otologicos_1;
              } 
          } 
          $this->antecedentes_otologicos = ""; 
          if ($this->antecedentes_otologicos_1 != "") 
          { 
              foreach ($this->antecedentes_otologicos_1 as $dados_antecedentes_otologicos_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->antecedentes_otologicos .= ";";
                       } 
                       $this->antecedentes_otologicos .= $dados_antecedentes_otologicos_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']) && !in_array($dados_antecedentes_otologicos_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['antecedentes_otologicos']))
                           {
                               $Campos_Erros['antecedentes_otologicos'] = array();
                           }
                           $Campos_Erros['antecedentes_otologicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['antecedentes_otologicos']) || !is_array($this->NM_ajax_info['errList']['antecedentes_otologicos']))
                           {
                               $this->NM_ajax_info['errList']['antecedentes_otologicos'] = array();
                           }
                           $this->NM_ajax_info['errList']['antecedentes_otologicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'antecedentes_otologicos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_antecedentes_otologicos

    function ValidateField_audiometrias_anteriores(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->audiometrias_anteriores == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->audiometrias_anteriores === "" || is_null($this->audiometrias_anteriores))  
      { 
          $this->audiometrias_anteriores = 0;
          $this->sc_force_zero[] = 'audiometrias_anteriores';
      } 
      if ($this->audiometrias_anteriores != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores']) && !in_array($this->audiometrias_anteriores, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['audiometrias_anteriores']))
              {
                  $Campos_Erros['audiometrias_anteriores'] = array();
              }
              $Campos_Erros['audiometrias_anteriores'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['audiometrias_anteriores']) || !is_array($this->NM_ajax_info['errList']['audiometrias_anteriores']))
              {
                  $this->NM_ajax_info['errList']['audiometrias_anteriores'] = array();
              }
              $this->NM_ajax_info['errList']['audiometrias_anteriores'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'audiometrias_anteriores';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_audiometrias_anteriores

    function ValidateField_audiometria_ago(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->audiometria_ago) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Hace Cuánto Tiempo? " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['audiometria_ago']))
              {
                  $Campos_Erros['audiometria_ago'] = array();
              }
              $Campos_Erros['audiometria_ago'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['audiometria_ago']) || !is_array($this->NM_ajax_info['errList']['audiometria_ago']))
              {
                  $this->NM_ajax_info['errList']['audiometria_ago'] = array();
              }
              $this->NM_ajax_info['errList']['audiometria_ago'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'audiometria_ago';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_audiometria_ago

    function ValidateField_resultado_audiometria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resultado_audiometria == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->resultado_audiometria === "" || is_null($this->resultado_audiometria))  
      { 
          $this->resultado_audiometria = 0;
          $this->sc_force_zero[] = 'resultado_audiometria';
      } 
      if ($this->resultado_audiometria != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria']) && !in_array($this->resultado_audiometria, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['resultado_audiometria']))
              {
                  $Campos_Erros['resultado_audiometria'] = array();
              }
              $Campos_Erros['resultado_audiometria'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['resultado_audiometria']) || !is_array($this->NM_ajax_info['errList']['resultado_audiometria']))
              {
                  $this->NM_ajax_info['errList']['resultado_audiometria'] = array();
              }
              $this->NM_ajax_info['errList']['resultado_audiometria'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resultado_audiometria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resultado_audiometria

    function ValidateField_detalle_audiometria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->detalle_audiometria) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Detalle " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['detalle_audiometria']))
              {
                  $Campos_Erros['detalle_audiometria'] = array();
              }
              $Campos_Erros['detalle_audiometria'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['detalle_audiometria']) || !is_array($this->NM_ajax_info['errList']['detalle_audiometria']))
              {
                  $this->NM_ajax_info['errList']['detalle_audiometria'] = array();
              }
              $this->NM_ajax_info['errList']['detalle_audiometria'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'detalle_audiometria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_detalle_audiometria

    function ValidateField_otoscopia_derecho_mt(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otoscopia_derecho_mt == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->otoscopia_derecho_mt === "" || is_null($this->otoscopia_derecho_mt))  
      { 
          $this->otoscopia_derecho_mt = 0;
          $this->sc_force_zero[] = 'otoscopia_derecho_mt';
      } 
      if ($this->otoscopia_derecho_mt != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt']) && !in_array($this->otoscopia_derecho_mt, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['otoscopia_derecho_mt']))
              {
                  $Campos_Erros['otoscopia_derecho_mt'] = array();
              }
              $Campos_Erros['otoscopia_derecho_mt'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['otoscopia_derecho_mt']) || !is_array($this->NM_ajax_info['errList']['otoscopia_derecho_mt']))
              {
                  $this->NM_ajax_info['errList']['otoscopia_derecho_mt'] = array();
              }
              $this->NM_ajax_info['errList']['otoscopia_derecho_mt'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otoscopia_derecho_mt';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otoscopia_derecho_mt

    function ValidateField_otoscopia_derecho_cae(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otoscopia_derecho_cae == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->otoscopia_derecho_cae === "" || is_null($this->otoscopia_derecho_cae))  
      { 
          $this->otoscopia_derecho_cae = 0;
          $this->sc_force_zero[] = 'otoscopia_derecho_cae';
      } 
      if ($this->otoscopia_derecho_cae != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae']) && !in_array($this->otoscopia_derecho_cae, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['otoscopia_derecho_cae']))
              {
                  $Campos_Erros['otoscopia_derecho_cae'] = array();
              }
              $Campos_Erros['otoscopia_derecho_cae'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['otoscopia_derecho_cae']) || !is_array($this->NM_ajax_info['errList']['otoscopia_derecho_cae']))
              {
                  $this->NM_ajax_info['errList']['otoscopia_derecho_cae'] = array();
              }
              $this->NM_ajax_info['errList']['otoscopia_derecho_cae'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otoscopia_derecho_cae';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otoscopia_derecho_cae

    function ValidateField_otoscopia_izquierdo_mt(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otoscopia_izquierdo_mt == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->otoscopia_izquierdo_mt === "" || is_null($this->otoscopia_izquierdo_mt))  
      { 
          $this->otoscopia_izquierdo_mt = 0;
          $this->sc_force_zero[] = 'otoscopia_izquierdo_mt';
      } 
      if ($this->otoscopia_izquierdo_mt != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt']) && !in_array($this->otoscopia_izquierdo_mt, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['otoscopia_izquierdo_mt']))
              {
                  $Campos_Erros['otoscopia_izquierdo_mt'] = array();
              }
              $Campos_Erros['otoscopia_izquierdo_mt'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['otoscopia_izquierdo_mt']) || !is_array($this->NM_ajax_info['errList']['otoscopia_izquierdo_mt']))
              {
                  $this->NM_ajax_info['errList']['otoscopia_izquierdo_mt'] = array();
              }
              $this->NM_ajax_info['errList']['otoscopia_izquierdo_mt'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otoscopia_izquierdo_mt';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otoscopia_izquierdo_mt

    function ValidateField_otoscopia_izquierdo_cae(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otoscopia_izquierdo_cae == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->otoscopia_izquierdo_cae === "" || is_null($this->otoscopia_izquierdo_cae))  
      { 
          $this->otoscopia_izquierdo_cae = 0;
          $this->sc_force_zero[] = 'otoscopia_izquierdo_cae';
      } 
      if ($this->otoscopia_izquierdo_cae != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae']) && !in_array($this->otoscopia_izquierdo_cae, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['otoscopia_izquierdo_cae']))
              {
                  $Campos_Erros['otoscopia_izquierdo_cae'] = array();
              }
              $Campos_Erros['otoscopia_izquierdo_cae'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['otoscopia_izquierdo_cae']) || !is_array($this->NM_ajax_info['errList']['otoscopia_izquierdo_cae']))
              {
                  $this->NM_ajax_info['errList']['otoscopia_izquierdo_cae'] = array();
              }
              $this->NM_ajax_info['errList']['otoscopia_izquierdo_cae'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otoscopia_izquierdo_cae';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otoscopia_izquierdo_cae

    function ValidateField_impresion_diagnostica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->impresion_diagnostica == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->impresion_diagnostica === "" || is_null($this->impresion_diagnostica))  
      { 
          $this->impresion_diagnostica = 0;
          $this->sc_force_zero[] = 'impresion_diagnostica';
      } 
      if ($this->impresion_diagnostica != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica']) && !in_array($this->impresion_diagnostica, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['impresion_diagnostica']))
              {
                  $Campos_Erros['impresion_diagnostica'] = array();
              }
              $Campos_Erros['impresion_diagnostica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['impresion_diagnostica']) || !is_array($this->NM_ajax_info['errList']['impresion_diagnostica']))
              {
                  $this->NM_ajax_info['errList']['impresion_diagnostica'] = array();
              }
              $this->NM_ajax_info['errList']['impresion_diagnostica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'impresion_diagnostica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_impresion_diagnostica

    function ValidateField_texto_diagnostico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->texto_diagnostico) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Observaciones Oido Derecho " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['texto_diagnostico']))
              {
                  $Campos_Erros['texto_diagnostico'] = array();
              }
              $Campos_Erros['texto_diagnostico'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['texto_diagnostico']) || !is_array($this->NM_ajax_info['errList']['texto_diagnostico']))
              {
                  $this->NM_ajax_info['errList']['texto_diagnostico'] = array();
              }
              $this->NM_ajax_info['errList']['texto_diagnostico'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'texto_diagnostico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_texto_diagnostico

    function ValidateField_impresion_diagnostica_i(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->impresion_diagnostica_i == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['php_cmp_required']['impresion_diagnostica_i']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['php_cmp_required']['impresion_diagnostica_i'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Impresión Diagnostica Oido Izquierdo" ; 
          if (!isset($Campos_Erros['impresion_diagnostica_i']))
          {
              $Campos_Erros['impresion_diagnostica_i'] = array();
          }
          $Campos_Erros['impresion_diagnostica_i'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['impresion_diagnostica_i']) || !is_array($this->NM_ajax_info['errList']['impresion_diagnostica_i']))
                  {
                      $this->NM_ajax_info['errList']['impresion_diagnostica_i'] = array();
                  }
                  $this->NM_ajax_info['errList']['impresion_diagnostica_i'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->impresion_diagnostica_i != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i']) && !in_array($this->impresion_diagnostica_i, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['impresion_diagnostica_i']))
              {
                  $Campos_Erros['impresion_diagnostica_i'] = array();
              }
              $Campos_Erros['impresion_diagnostica_i'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['impresion_diagnostica_i']) || !is_array($this->NM_ajax_info['errList']['impresion_diagnostica_i']))
              {
                  $this->NM_ajax_info['errList']['impresion_diagnostica_i'] = array();
              }
              $this->NM_ajax_info['errList']['impresion_diagnostica_i'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'impresion_diagnostica_i';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_impresion_diagnostica_i

    function ValidateField_texto_diagnostico_i(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->texto_diagnostico_i) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Observaciones Oido Izquierdo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['texto_diagnostico_i']))
              {
                  $Campos_Erros['texto_diagnostico_i'] = array();
              }
              $Campos_Erros['texto_diagnostico_i'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['texto_diagnostico_i']) || !is_array($this->NM_ajax_info['errList']['texto_diagnostico_i']))
              {
                  $this->NM_ajax_info['errList']['texto_diagnostico_i'] = array();
              }
              $this->NM_ajax_info['errList']['texto_diagnostico_i'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'texto_diagnostico_i';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_texto_diagnostico_i

    function ValidateField_conducta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->conducta) && !is_array($this->conducta))
      {
          $this->conducta = explode(";", $this->conducta);
      }
      if (is_array($this->conducta))
      {
          $x = 0; 
          $this->conducta_1 = array(); 
          foreach ($this->conducta as $ind => $dados_conducta_1 ) 
          {
              if ($dados_conducta_1 != "") 
              {
                  $this->conducta_1[] = $dados_conducta_1;
              } 
          } 
          $this->conducta = ""; 
          if ($this->conducta_1 != "") 
          { 
              foreach ($this->conducta_1 as $dados_conducta_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->conducta .= ";";
                       } 
                       $this->conducta .= $dados_conducta_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']) && !in_array($dados_conducta_1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['conducta']))
                           {
                               $Campos_Erros['conducta'] = array();
                           }
                           $Campos_Erros['conducta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['conducta']) || !is_array($this->NM_ajax_info['errList']['conducta']))
                           {
                               $this->NM_ajax_info['errList']['conducta'] = array();
                           }
                           $this->NM_ajax_info['errList']['conducta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'conducta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_conducta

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
    $this->nmgp_dados_form['ocupacion_anterior'] = $this->ocupacion_anterior;
    $this->nmgp_dados_form['exposicion_ruido'] = $this->exposicion_ruido;
    $this->nmgp_dados_form['antiguedad_anterior'] = $this->antiguedad_anterior;
    $this->nmgp_dados_form['utilizaba_proteccion'] = $this->utilizaba_proteccion;
    $this->nmgp_dados_form['tipo_proteccion'] = $this->tipo_proteccion;
    $this->nmgp_dados_form['motivo_evaluacion'] = $this->motivo_evaluacion;
    $this->nmgp_dados_form['ocupacion_actual'] = $this->ocupacion_actual;
    $this->nmgp_dados_form['antiguedad_actual'] = $this->antiguedad_actual;
    $this->nmgp_dados_form['elementos_proteccion'] = $this->elementos_proteccion;
    $this->nmgp_dados_form['frecuecia_proteccion'] = $this->frecuecia_proteccion;
    $this->nmgp_dados_form['proteccion_texto'] = $this->proteccion_texto;
    $this->nmgp_dados_form['factores_riesgo'] = $this->factores_riesgo;
    $this->nmgp_dados_form['otro_riesgo'] = $this->otro_riesgo;
    $this->nmgp_dados_form['frecuencia_riesgo'] = $this->frecuencia_riesgo;
    $this->nmgp_dados_form['solventes_organicos'] = $this->solventes_organicos;
    $this->nmgp_dados_form['soventes_otros'] = $this->soventes_otros;
    $this->nmgp_dados_form['quimicos_industriales'] = $this->quimicos_industriales;
    $this->nmgp_dados_form['industriales_otros'] = $this->industriales_otros;
    $this->nmgp_dados_form['antecedentes_morbidos'] = $this->antecedentes_morbidos;
    $this->nmgp_dados_form['antecedentes_otologicos'] = $this->antecedentes_otologicos;
    $this->nmgp_dados_form['audiometrias_anteriores'] = $this->audiometrias_anteriores;
    $this->nmgp_dados_form['audiometria_ago'] = $this->audiometria_ago;
    $this->nmgp_dados_form['resultado_audiometria'] = $this->resultado_audiometria;
    $this->nmgp_dados_form['detalle_audiometria'] = $this->detalle_audiometria;
    $this->nmgp_dados_form['otoscopia_derecho_mt'] = $this->otoscopia_derecho_mt;
    $this->nmgp_dados_form['otoscopia_derecho_cae'] = $this->otoscopia_derecho_cae;
    $this->nmgp_dados_form['otoscopia_izquierdo_mt'] = $this->otoscopia_izquierdo_mt;
    $this->nmgp_dados_form['otoscopia_izquierdo_cae'] = $this->otoscopia_izquierdo_cae;
    $this->nmgp_dados_form['impresion_diagnostica'] = $this->impresion_diagnostica;
    $this->nmgp_dados_form['texto_diagnostico'] = $this->texto_diagnostico;
    $this->nmgp_dados_form['impresion_diagnostica_i'] = $this->impresion_diagnostica_i;
    $this->nmgp_dados_form['texto_diagnostico_i'] = $this->texto_diagnostico_i;
    $this->nmgp_dados_form['conducta'] = $this->conducta;
    $this->nmgp_dados_form['id_audio'] = $this->id_audio;
    $this->nmgp_dados_form['cita'] = $this->cita;
    $this->nmgp_dados_form['consulta'] = $this->consulta;
    $this->nmgp_dados_form['control'] = $this->control;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id_audio'] = $this->id_audio;
      nm_limpa_numero($this->id_audio, $this->field_config['id_audio']['symbol_grp']) ; 
      $this->Before_unformat['cita'] = $this->cita;
      nm_limpa_numero($this->cita, $this->field_config['cita']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_audio")
      {
          nm_limpa_numero($this->id_audio, $this->field_config['id_audio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cita")
      {
          nm_limpa_numero($this->cita, $this->field_config['cita']['symbol_grp']) ; 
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
          $this->ajax_return_values_ocupacion_anterior();
          $this->ajax_return_values_exposicion_ruido();
          $this->ajax_return_values_antiguedad_anterior();
          $this->ajax_return_values_utilizaba_proteccion();
          $this->ajax_return_values_tipo_proteccion();
          $this->ajax_return_values_motivo_evaluacion();
          $this->ajax_return_values_ocupacion_actual();
          $this->ajax_return_values_antiguedad_actual();
          $this->ajax_return_values_elementos_proteccion();
          $this->ajax_return_values_frecuecia_proteccion();
          $this->ajax_return_values_proteccion_texto();
          $this->ajax_return_values_factores_riesgo();
          $this->ajax_return_values_otro_riesgo();
          $this->ajax_return_values_frecuencia_riesgo();
          $this->ajax_return_values_solventes_organicos();
          $this->ajax_return_values_soventes_otros();
          $this->ajax_return_values_quimicos_industriales();
          $this->ajax_return_values_industriales_otros();
          $this->ajax_return_values_antecedentes_morbidos();
          $this->ajax_return_values_antecedentes_otologicos();
          $this->ajax_return_values_audiometrias_anteriores();
          $this->ajax_return_values_audiometria_ago();
          $this->ajax_return_values_resultado_audiometria();
          $this->ajax_return_values_detalle_audiometria();
          $this->ajax_return_values_otoscopia_derecho_mt();
          $this->ajax_return_values_otoscopia_derecho_cae();
          $this->ajax_return_values_otoscopia_izquierdo_mt();
          $this->ajax_return_values_otoscopia_izquierdo_cae();
          $this->ajax_return_values_impresion_diagnostica();
          $this->ajax_return_values_texto_diagnostico();
          $this->ajax_return_values_impresion_diagnostica_i();
          $this->ajax_return_values_texto_diagnostico_i();
          $this->ajax_return_values_conducta();
          $this->ajax_return_values_id_audio();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_audio']['keyVal'] = gs_form_audio_mob_pack_protect_string($this->nmgp_dados_form['id_audio']);
          }
   } // ajax_return_values

          //----- ocupacion_anterior
   function ajax_return_values_ocupacion_anterior($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ocupacion_anterior", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ocupacion_anterior);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ocupacion_anterior'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- exposicion_ruido
   function ajax_return_values_exposicion_ruido($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("exposicion_ruido", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->exposicion_ruido);
              $aLookup = array();
              $this->_tmp_lookup_exposicion_ruido = $this->exposicion_ruido;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Si")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("No")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['exposicion_ruido']) && !empty($this->NM_ajax_info['select_html']['exposicion_ruido']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['exposicion_ruido']);
          }
          $this->NM_ajax_info['fldList']['exposicion_ruido'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['exposicion_ruido']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['exposicion_ruido']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['exposicion_ruido']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['exposicion_ruido']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['exposicion_ruido']['labList'] = $aLabel;
          }
   }

          //----- antiguedad_anterior
   function ajax_return_values_antiguedad_anterior($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antiguedad_anterior", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antiguedad_anterior);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['antiguedad_anterior'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- utilizaba_proteccion
   function ajax_return_values_utilizaba_proteccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("utilizaba_proteccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->utilizaba_proteccion);
              $aLookup = array();
              $this->_tmp_lookup_utilizaba_proteccion = $this->utilizaba_proteccion;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Si")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("No")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['utilizaba_proteccion']) && !empty($this->NM_ajax_info['select_html']['utilizaba_proteccion']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['utilizaba_proteccion']);
          }
          $this->NM_ajax_info['fldList']['utilizaba_proteccion'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['utilizaba_proteccion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['utilizaba_proteccion']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['utilizaba_proteccion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['utilizaba_proteccion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['utilizaba_proteccion']['labList'] = $aLabel;
          }
   }

          //----- tipo_proteccion
   function ajax_return_values_tipo_proteccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_proteccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_proteccion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tipo_proteccion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- motivo_evaluacion
   function ajax_return_values_motivo_evaluacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("motivo_evaluacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->motivo_evaluacion);
              $aLookup = array();
              $this->_tmp_lookup_motivo_evaluacion = $this->motivo_evaluacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_motivo, motivo  FROM gs_list_lab_motivo_audiometria  ORDER BY id_motivo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['motivo_evaluacion']) && !empty($this->NM_ajax_info['select_html']['motivo_evaluacion']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['motivo_evaluacion']);
          }
          $this->NM_ajax_info['fldList']['motivo_evaluacion'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 4,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-motivo_evaluacion',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['motivo_evaluacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['motivo_evaluacion']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['motivo_evaluacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['motivo_evaluacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['motivo_evaluacion']['labList'] = $aLabel;
          }
   }

          //----- ocupacion_actual
   function ajax_return_values_ocupacion_actual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ocupacion_actual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ocupacion_actual);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ocupacion_actual'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- antiguedad_actual
   function ajax_return_values_antiguedad_actual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antiguedad_actual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antiguedad_actual);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['antiguedad_actual'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- elementos_proteccion
   function ajax_return_values_elementos_proteccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("elementos_proteccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->elementos_proteccion);
              $aLookup = array();
              $this->_tmp_lookup_elementos_proteccion = $this->elementos_proteccion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_proteccion, proteccion  FROM gs_list_lab_proteccion_audio  ORDER BY id_proteccion";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['elementos_proteccion']) && !empty($this->NM_ajax_info['select_html']['elementos_proteccion']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['elementos_proteccion']);
          }
          $this->NM_ajax_info['fldList']['elementos_proteccion'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 4,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-elementos_proteccion',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['elementos_proteccion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['elementos_proteccion']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['elementos_proteccion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['elementos_proteccion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['elementos_proteccion']['labList'] = $aLabel;
          }
   }

          //----- frecuecia_proteccion
   function ajax_return_values_frecuecia_proteccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("frecuecia_proteccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->frecuecia_proteccion);
              $aLookup = array();
              $this->_tmp_lookup_frecuecia_proteccion = $this->frecuecia_proteccion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_frecuencia, frecuencia  FROM gs_list_lab_freq_proteccion  ORDER BY id_frecuencia";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['frecuecia_proteccion']) && !empty($this->NM_ajax_info['select_html']['frecuecia_proteccion']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['frecuecia_proteccion']);
          }
          $this->NM_ajax_info['fldList']['frecuecia_proteccion'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 3,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['frecuecia_proteccion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['frecuecia_proteccion']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['frecuecia_proteccion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['frecuecia_proteccion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['frecuecia_proteccion']['labList'] = $aLabel;
          }
   }

          //----- proteccion_texto
   function ajax_return_values_proteccion_texto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("proteccion_texto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->proteccion_texto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['proteccion_texto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- factores_riesgo
   function ajax_return_values_factores_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factores_riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factores_riesgo);
              $aLookup = array();
              $this->_tmp_lookup_factores_riesgo = $this->factores_riesgo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_expo, factores_riesgo  FROM gs_list_lab_expo_riesgo  ORDER BY id_expo";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['factores_riesgo']) && !empty($this->NM_ajax_info['select_html']['factores_riesgo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['factores_riesgo']);
          }
          $this->NM_ajax_info['fldList']['factores_riesgo'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-factores_riesgo',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['factores_riesgo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['factores_riesgo']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['factores_riesgo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['factores_riesgo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['factores_riesgo']['labList'] = $aLabel;
          }
   }

          //----- otro_riesgo
   function ajax_return_values_otro_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otro_riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otro_riesgo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otro_riesgo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- frecuencia_riesgo
   function ajax_return_values_frecuencia_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("frecuencia_riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->frecuencia_riesgo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['frecuencia_riesgo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- solventes_organicos
   function ajax_return_values_solventes_organicos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("solventes_organicos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->solventes_organicos);
              $aLookup = array();
              $this->_tmp_lookup_solventes_organicos = $this->solventes_organicos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_solventes, solventes_organicos  FROM gs_list_lab_solventes  ORDER BY id_solventes";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['solventes_organicos']) && !empty($this->NM_ajax_info['select_html']['solventes_organicos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['solventes_organicos']);
          }
          $this->NM_ajax_info['fldList']['solventes_organicos'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-solventes_organicos',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['solventes_organicos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['solventes_organicos']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['solventes_organicos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['solventes_organicos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['solventes_organicos']['labList'] = $aLabel;
          }
   }

          //----- soventes_otros
   function ajax_return_values_soventes_otros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("soventes_otros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->soventes_otros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['soventes_otros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- quimicos_industriales
   function ajax_return_values_quimicos_industriales($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("quimicos_industriales", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->quimicos_industriales);
              $aLookup = array();
              $this->_tmp_lookup_quimicos_industriales = $this->quimicos_industriales;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_quimicos, quimicos_industriales  FROM gs_list_lab_quimicos  ORDER BY  id_quimicos";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['quimicos_industriales']) && !empty($this->NM_ajax_info['select_html']['quimicos_industriales']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['quimicos_industriales']);
          }
          $this->NM_ajax_info['fldList']['quimicos_industriales'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-quimicos_industriales',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['quimicos_industriales']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['quimicos_industriales']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['quimicos_industriales']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['quimicos_industriales']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['quimicos_industriales']['labList'] = $aLabel;
          }
   }

          //----- industriales_otros
   function ajax_return_values_industriales_otros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("industriales_otros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->industriales_otros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['industriales_otros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- antecedentes_morbidos
   function ajax_return_values_antecedentes_morbidos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antecedentes_morbidos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antecedentes_morbidos);
              $aLookup = array();
              $this->_tmp_lookup_antecedentes_morbidos = $this->antecedentes_morbidos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_morbidos, antecedente_morbido  FROM gs_list_lab_morbidos  ORDER BY id_morbidos";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['antecedentes_morbidos']) && !empty($this->NM_ajax_info['select_html']['antecedentes_morbidos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['antecedentes_morbidos']);
          }
          $this->NM_ajax_info['fldList']['antecedentes_morbidos'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-antecedentes_morbidos',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['antecedentes_morbidos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['antecedentes_morbidos']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['antecedentes_morbidos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['antecedentes_morbidos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['antecedentes_morbidos']['labList'] = $aLabel;
          }
   }

          //----- antecedentes_otologicos
   function ajax_return_values_antecedentes_otologicos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("antecedentes_otologicos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->antecedentes_otologicos);
              $aLookup = array();
              $this->_tmp_lookup_antecedentes_otologicos = $this->antecedentes_otologicos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_otologicos, antecedente_otologico FROM gs_list_lab_otologicos  ORDER BY id_otologicos";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['antecedentes_otologicos']) && !empty($this->NM_ajax_info['select_html']['antecedentes_otologicos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['antecedentes_otologicos']);
          }
          $this->NM_ajax_info['fldList']['antecedentes_otologicos'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-antecedentes_otologicos',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['antecedentes_otologicos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['antecedentes_otologicos']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['antecedentes_otologicos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['antecedentes_otologicos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['antecedentes_otologicos']['labList'] = $aLabel;
          }
   }

          //----- audiometrias_anteriores
   function ajax_return_values_audiometrias_anteriores($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("audiometrias_anteriores", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->audiometrias_anteriores);
              $aLookup = array();
              $this->_tmp_lookup_audiometrias_anteriores = $this->audiometrias_anteriores;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Si")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("No")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['audiometrias_anteriores']) && !empty($this->NM_ajax_info['select_html']['audiometrias_anteriores']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['audiometrias_anteriores']);
          }
          $this->NM_ajax_info['fldList']['audiometrias_anteriores'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['audiometrias_anteriores']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['audiometrias_anteriores']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['audiometrias_anteriores']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['audiometrias_anteriores']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['audiometrias_anteriores']['labList'] = $aLabel;
          }
   }

          //----- audiometria_ago
   function ajax_return_values_audiometria_ago($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("audiometria_ago", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->audiometria_ago);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['audiometria_ago'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- resultado_audiometria
   function ajax_return_values_resultado_audiometria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resultado_audiometria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resultado_audiometria);
              $aLookup = array();
              $this->_tmp_lookup_resultado_audiometria = $this->resultado_audiometria;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Alterado")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['resultado_audiometria']) && !empty($this->NM_ajax_info['select_html']['resultado_audiometria']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resultado_audiometria']);
          }
          $this->NM_ajax_info['fldList']['resultado_audiometria'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resultado_audiometria']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resultado_audiometria']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resultado_audiometria']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resultado_audiometria']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resultado_audiometria']['labList'] = $aLabel;
          }
   }

          //----- detalle_audiometria
   function ajax_return_values_detalle_audiometria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_audiometria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_audiometria);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle_audiometria'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- otoscopia_derecho_mt
   function ajax_return_values_otoscopia_derecho_mt($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otoscopia_derecho_mt", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otoscopia_derecho_mt);
              $aLookup = array();
              $this->_tmp_lookup_otoscopia_derecho_mt = $this->otoscopia_derecho_mt;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Anormal")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['otoscopia_derecho_mt']) && !empty($this->NM_ajax_info['select_html']['otoscopia_derecho_mt']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['otoscopia_derecho_mt']);
          }
          $this->NM_ajax_info['fldList']['otoscopia_derecho_mt'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['otoscopia_derecho_mt']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['otoscopia_derecho_mt']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['otoscopia_derecho_mt']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['otoscopia_derecho_mt']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['otoscopia_derecho_mt']['labList'] = $aLabel;
          }
   }

          //----- otoscopia_derecho_cae
   function ajax_return_values_otoscopia_derecho_cae($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otoscopia_derecho_cae", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otoscopia_derecho_cae);
              $aLookup = array();
              $this->_tmp_lookup_otoscopia_derecho_cae = $this->otoscopia_derecho_cae;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Anormal")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['otoscopia_derecho_cae']) && !empty($this->NM_ajax_info['select_html']['otoscopia_derecho_cae']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['otoscopia_derecho_cae']);
          }
          $this->NM_ajax_info['fldList']['otoscopia_derecho_cae'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['otoscopia_derecho_cae']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['otoscopia_derecho_cae']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['otoscopia_derecho_cae']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['otoscopia_derecho_cae']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['otoscopia_derecho_cae']['labList'] = $aLabel;
          }
   }

          //----- otoscopia_izquierdo_mt
   function ajax_return_values_otoscopia_izquierdo_mt($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otoscopia_izquierdo_mt", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otoscopia_izquierdo_mt);
              $aLookup = array();
              $this->_tmp_lookup_otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Anormal")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['otoscopia_izquierdo_mt']) && !empty($this->NM_ajax_info['select_html']['otoscopia_izquierdo_mt']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['otoscopia_izquierdo_mt']);
          }
          $this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['otoscopia_izquierdo_mt']['labList'] = $aLabel;
          }
   }

          //----- otoscopia_izquierdo_cae
   function ajax_return_values_otoscopia_izquierdo_cae($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otoscopia_izquierdo_cae", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otoscopia_izquierdo_cae);
              $aLookup = array();
              $this->_tmp_lookup_otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Anormal")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['otoscopia_izquierdo_cae']) && !empty($this->NM_ajax_info['select_html']['otoscopia_izquierdo_cae']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['otoscopia_izquierdo_cae']);
          }
          $this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['otoscopia_izquierdo_cae']['labList'] = $aLabel;
          }
   }

          //----- impresion_diagnostica
   function ajax_return_values_impresion_diagnostica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("impresion_diagnostica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->impresion_diagnostica);
              $aLookup = array();
              $this->_tmp_lookup_impresion_diagnostica = $this->impresion_diagnostica;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Alterado")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['impresion_diagnostica']) && !empty($this->NM_ajax_info['select_html']['impresion_diagnostica']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['impresion_diagnostica']);
          }
          $this->NM_ajax_info['fldList']['impresion_diagnostica'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['impresion_diagnostica']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['impresion_diagnostica']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['impresion_diagnostica']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['impresion_diagnostica']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['impresion_diagnostica']['labList'] = $aLabel;
          }
   }

          //----- texto_diagnostico
   function ajax_return_values_texto_diagnostico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("texto_diagnostico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->texto_diagnostico);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['texto_diagnostico'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- impresion_diagnostica_i
   function ajax_return_values_impresion_diagnostica_i($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("impresion_diagnostica_i", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->impresion_diagnostica_i);
              $aLookup = array();
              $this->_tmp_lookup_impresion_diagnostica_i = $this->impresion_diagnostica_i;

$aLookup[] = array(gs_form_audio_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Normal")));
$aLookup[] = array(gs_form_audio_mob_pack_protect_string('2') => str_replace('<', '&lt;',gs_form_audio_mob_pack_protect_string("Alterado")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['impresion_diagnostica_i']) && !empty($this->NM_ajax_info['select_html']['impresion_diagnostica_i']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['impresion_diagnostica_i']);
          }
          $this->NM_ajax_info['fldList']['impresion_diagnostica_i'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['impresion_diagnostica_i']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['impresion_diagnostica_i']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['impresion_diagnostica_i']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['impresion_diagnostica_i']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['impresion_diagnostica_i']['labList'] = $aLabel;
          }
   }

          //----- texto_diagnostico_i
   function ajax_return_values_texto_diagnostico_i($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("texto_diagnostico_i", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->texto_diagnostico_i);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['texto_diagnostico_i'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- conducta
   function ajax_return_values_conducta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("conducta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->conducta);
              $aLookup = array();
              $this->_tmp_lookup_conducta = $this->conducta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_conducta, conducta  FROM gs_list_lab_conducta  ORDER BY id_conducta";
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_audio_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['conducta']) && !empty($this->NM_ajax_info['select_html']['conducta']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['conducta']);
          }
          $this->NM_ajax_info['fldList']['conducta'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-conducta',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['conducta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['conducta']['valList'][$i] = gs_form_audio_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['conducta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['conducta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['conducta']['labList'] = $aLabel;
          }
   }

          //----- id_audio
   function ajax_return_values_id_audio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_audio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_audio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_audio'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_audio", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['upload_dir'][$fieldName][] = $newName;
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
      $NM_val_form['ocupacion_anterior'] = $this->ocupacion_anterior;
      $NM_val_form['exposicion_ruido'] = $this->exposicion_ruido;
      $NM_val_form['antiguedad_anterior'] = $this->antiguedad_anterior;
      $NM_val_form['utilizaba_proteccion'] = $this->utilizaba_proteccion;
      $NM_val_form['tipo_proteccion'] = $this->tipo_proteccion;
      $NM_val_form['motivo_evaluacion'] = $this->motivo_evaluacion;
      $NM_val_form['ocupacion_actual'] = $this->ocupacion_actual;
      $NM_val_form['antiguedad_actual'] = $this->antiguedad_actual;
      $NM_val_form['elementos_proteccion'] = $this->elementos_proteccion;
      $NM_val_form['frecuecia_proteccion'] = $this->frecuecia_proteccion;
      $NM_val_form['proteccion_texto'] = $this->proteccion_texto;
      $NM_val_form['factores_riesgo'] = $this->factores_riesgo;
      $NM_val_form['otro_riesgo'] = $this->otro_riesgo;
      $NM_val_form['frecuencia_riesgo'] = $this->frecuencia_riesgo;
      $NM_val_form['solventes_organicos'] = $this->solventes_organicos;
      $NM_val_form['soventes_otros'] = $this->soventes_otros;
      $NM_val_form['quimicos_industriales'] = $this->quimicos_industriales;
      $NM_val_form['industriales_otros'] = $this->industriales_otros;
      $NM_val_form['antecedentes_morbidos'] = $this->antecedentes_morbidos;
      $NM_val_form['antecedentes_otologicos'] = $this->antecedentes_otologicos;
      $NM_val_form['audiometrias_anteriores'] = $this->audiometrias_anteriores;
      $NM_val_form['audiometria_ago'] = $this->audiometria_ago;
      $NM_val_form['resultado_audiometria'] = $this->resultado_audiometria;
      $NM_val_form['detalle_audiometria'] = $this->detalle_audiometria;
      $NM_val_form['otoscopia_derecho_mt'] = $this->otoscopia_derecho_mt;
      $NM_val_form['otoscopia_derecho_cae'] = $this->otoscopia_derecho_cae;
      $NM_val_form['otoscopia_izquierdo_mt'] = $this->otoscopia_izquierdo_mt;
      $NM_val_form['otoscopia_izquierdo_cae'] = $this->otoscopia_izquierdo_cae;
      $NM_val_form['impresion_diagnostica'] = $this->impresion_diagnostica;
      $NM_val_form['texto_diagnostico'] = $this->texto_diagnostico;
      $NM_val_form['impresion_diagnostica_i'] = $this->impresion_diagnostica_i;
      $NM_val_form['texto_diagnostico_i'] = $this->texto_diagnostico_i;
      $NM_val_form['conducta'] = $this->conducta;
      $NM_val_form['id_audio'] = $this->id_audio;
      $NM_val_form['cita'] = $this->cita;
      $NM_val_form['consulta'] = $this->consulta;
      $NM_val_form['control'] = $this->control;
      if ($this->id_audio === "" || is_null($this->id_audio))  
      { 
          $this->id_audio = 0;
      } 
      if ($this->cita === "" || is_null($this->cita))  
      { 
          $this->cita = 0;
          $this->sc_force_zero[] = 'cita';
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
      if ($this->exposicion_ruido === "" || is_null($this->exposicion_ruido))  
      { 
          $this->exposicion_ruido = 0;
          $this->sc_force_zero[] = 'exposicion_ruido';
      } 
      if ($this->utilizaba_proteccion === "" || is_null($this->utilizaba_proteccion))  
      { 
          $this->utilizaba_proteccion = 0;
          $this->sc_force_zero[] = 'utilizaba_proteccion';
      } 
      if ($this->audiometrias_anteriores === "" || is_null($this->audiometrias_anteriores))  
      { 
          $this->audiometrias_anteriores = 0;
          $this->sc_force_zero[] = 'audiometrias_anteriores';
      } 
      if ($this->resultado_audiometria === "" || is_null($this->resultado_audiometria))  
      { 
          $this->resultado_audiometria = 0;
          $this->sc_force_zero[] = 'resultado_audiometria';
      } 
      if ($this->otoscopia_derecho_mt === "" || is_null($this->otoscopia_derecho_mt))  
      { 
          $this->otoscopia_derecho_mt = 0;
          $this->sc_force_zero[] = 'otoscopia_derecho_mt';
      } 
      if ($this->otoscopia_derecho_cae === "" || is_null($this->otoscopia_derecho_cae))  
      { 
          $this->otoscopia_derecho_cae = 0;
          $this->sc_force_zero[] = 'otoscopia_derecho_cae';
      } 
      if ($this->otoscopia_izquierdo_mt === "" || is_null($this->otoscopia_izquierdo_mt))  
      { 
          $this->otoscopia_izquierdo_mt = 0;
          $this->sc_force_zero[] = 'otoscopia_izquierdo_mt';
      } 
      if ($this->otoscopia_izquierdo_cae === "" || is_null($this->otoscopia_izquierdo_cae))  
      { 
          $this->otoscopia_izquierdo_cae = 0;
          $this->sc_force_zero[] = 'otoscopia_izquierdo_cae';
      } 
      if ($this->impresion_diagnostica === "" || is_null($this->impresion_diagnostica))  
      { 
          $this->impresion_diagnostica = 0;
          $this->sc_force_zero[] = 'impresion_diagnostica';
      } 
      if ($this->impresion_diagnostica_i === "" || is_null($this->impresion_diagnostica_i))  
      { 
          $this->impresion_diagnostica_i = 0;
          $this->sc_force_zero[] = 'impresion_diagnostica_i';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->ocupacion_anterior_before_qstr = $this->ocupacion_anterior;
          $this->ocupacion_anterior = substr($this->Db->qstr($this->ocupacion_anterior), 1, -1); 
          if ($this->ocupacion_anterior == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ocupacion_anterior = "null"; 
              $NM_val_null[] = "ocupacion_anterior";
          } 
          $this->antiguedad_anterior_before_qstr = $this->antiguedad_anterior;
          $this->antiguedad_anterior = substr($this->Db->qstr($this->antiguedad_anterior), 1, -1); 
          if ($this->antiguedad_anterior == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antiguedad_anterior = "null"; 
              $NM_val_null[] = "antiguedad_anterior";
          } 
          $this->tipo_proteccion_before_qstr = $this->tipo_proteccion;
          $this->tipo_proteccion = substr($this->Db->qstr($this->tipo_proteccion), 1, -1); 
          if ($this->tipo_proteccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tipo_proteccion = "null"; 
              $NM_val_null[] = "tipo_proteccion";
          } 
          $this->motivo_evaluacion_before_qstr = $this->motivo_evaluacion;
          $this->motivo_evaluacion = substr($this->Db->qstr($this->motivo_evaluacion), 1, -1); 
          if ($this->motivo_evaluacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->motivo_evaluacion = "null"; 
              $NM_val_null[] = "motivo_evaluacion";
          } 
          $this->ocupacion_actual_before_qstr = $this->ocupacion_actual;
          $this->ocupacion_actual = substr($this->Db->qstr($this->ocupacion_actual), 1, -1); 
          if ($this->ocupacion_actual == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ocupacion_actual = "null"; 
              $NM_val_null[] = "ocupacion_actual";
          } 
          $this->antiguedad_actual_before_qstr = $this->antiguedad_actual;
          $this->antiguedad_actual = substr($this->Db->qstr($this->antiguedad_actual), 1, -1); 
          if ($this->antiguedad_actual == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antiguedad_actual = "null"; 
              $NM_val_null[] = "antiguedad_actual";
          } 
          $this->elementos_proteccion_before_qstr = $this->elementos_proteccion;
          $this->elementos_proteccion = substr($this->Db->qstr($this->elementos_proteccion), 1, -1); 
          if ($this->elementos_proteccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->elementos_proteccion = "null"; 
              $NM_val_null[] = "elementos_proteccion";
          } 
          $this->frecuecia_proteccion_before_qstr = $this->frecuecia_proteccion;
          $this->frecuecia_proteccion = substr($this->Db->qstr($this->frecuecia_proteccion), 1, -1); 
          if ($this->frecuecia_proteccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->frecuecia_proteccion = "null"; 
              $NM_val_null[] = "frecuecia_proteccion";
          } 
          $this->proteccion_texto_before_qstr = $this->proteccion_texto;
          $this->proteccion_texto = substr($this->Db->qstr($this->proteccion_texto), 1, -1); 
          if ($this->proteccion_texto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->proteccion_texto = "null"; 
              $NM_val_null[] = "proteccion_texto";
          } 
          $this->factores_riesgo_before_qstr = $this->factores_riesgo;
          $this->factores_riesgo = substr($this->Db->qstr($this->factores_riesgo), 1, -1); 
          if ($this->factores_riesgo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->factores_riesgo = "null"; 
              $NM_val_null[] = "factores_riesgo";
          } 
          $this->otro_riesgo_before_qstr = $this->otro_riesgo;
          $this->otro_riesgo = substr($this->Db->qstr($this->otro_riesgo), 1, -1); 
          if ($this->otro_riesgo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->otro_riesgo = "null"; 
              $NM_val_null[] = "otro_riesgo";
          } 
          $this->frecuencia_riesgo_before_qstr = $this->frecuencia_riesgo;
          $this->frecuencia_riesgo = substr($this->Db->qstr($this->frecuencia_riesgo), 1, -1); 
          if ($this->frecuencia_riesgo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->frecuencia_riesgo = "null"; 
              $NM_val_null[] = "frecuencia_riesgo";
          } 
          $this->solventes_organicos_before_qstr = $this->solventes_organicos;
          $this->solventes_organicos = substr($this->Db->qstr($this->solventes_organicos), 1, -1); 
          if ($this->solventes_organicos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->solventes_organicos = "null"; 
              $NM_val_null[] = "solventes_organicos";
          } 
          $this->soventes_otros_before_qstr = $this->soventes_otros;
          $this->soventes_otros = substr($this->Db->qstr($this->soventes_otros), 1, -1); 
          if ($this->soventes_otros == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->soventes_otros = "null"; 
              $NM_val_null[] = "soventes_otros";
          } 
          $this->quimicos_industriales_before_qstr = $this->quimicos_industriales;
          $this->quimicos_industriales = substr($this->Db->qstr($this->quimicos_industriales), 1, -1); 
          if ($this->quimicos_industriales == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->quimicos_industriales = "null"; 
              $NM_val_null[] = "quimicos_industriales";
          } 
          $this->industriales_otros_before_qstr = $this->industriales_otros;
          $this->industriales_otros = substr($this->Db->qstr($this->industriales_otros), 1, -1); 
          if ($this->industriales_otros == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->industriales_otros = "null"; 
              $NM_val_null[] = "industriales_otros";
          } 
          $this->antecedentes_morbidos_before_qstr = $this->antecedentes_morbidos;
          $this->antecedentes_morbidos = substr($this->Db->qstr($this->antecedentes_morbidos), 1, -1); 
          if ($this->antecedentes_morbidos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antecedentes_morbidos = "null"; 
              $NM_val_null[] = "antecedentes_morbidos";
          } 
          $this->antecedentes_otologicos_before_qstr = $this->antecedentes_otologicos;
          $this->antecedentes_otologicos = substr($this->Db->qstr($this->antecedentes_otologicos), 1, -1); 
          if ($this->antecedentes_otologicos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->antecedentes_otologicos = "null"; 
              $NM_val_null[] = "antecedentes_otologicos";
          } 
          $this->audiometria_ago_before_qstr = $this->audiometria_ago;
          $this->audiometria_ago = substr($this->Db->qstr($this->audiometria_ago), 1, -1); 
          if ($this->audiometria_ago == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->audiometria_ago = "null"; 
              $NM_val_null[] = "audiometria_ago";
          } 
          $this->detalle_audiometria_before_qstr = $this->detalle_audiometria;
          $this->detalle_audiometria = substr($this->Db->qstr($this->detalle_audiometria), 1, -1); 
          if ($this->detalle_audiometria == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_audiometria = "null"; 
              $NM_val_null[] = "detalle_audiometria";
          } 
          $this->texto_diagnostico_before_qstr = $this->texto_diagnostico;
          $this->texto_diagnostico = substr($this->Db->qstr($this->texto_diagnostico), 1, -1); 
          if ($this->texto_diagnostico == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->texto_diagnostico = "null"; 
              $NM_val_null[] = "texto_diagnostico";
          } 
          $this->texto_diagnostico_i_before_qstr = $this->texto_diagnostico_i;
          $this->texto_diagnostico_i = substr($this->Db->qstr($this->texto_diagnostico_i), 1, -1); 
          if ($this->texto_diagnostico_i == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->texto_diagnostico_i = "null"; 
              $NM_val_null[] = "texto_diagnostico_i";
          } 
          $this->conducta_before_qstr = $this->conducta;
          $this->conducta = substr($this->Db->qstr($this->conducta), 1, -1); 
          if ($this->conducta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->conducta = "null"; 
              $NM_val_null[] = "conducta";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 gs_form_audio_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "ocupacion_anterior = '$this->ocupacion_anterior', exposicion_ruido = $this->exposicion_ruido, antiguedad_anterior = '$this->antiguedad_anterior', utilizaba_proteccion = $this->utilizaba_proteccion, tipo_proteccion = '$this->tipo_proteccion', motivo_evaluacion = '$this->motivo_evaluacion', ocupacion_actual = '$this->ocupacion_actual', antiguedad_actual = '$this->antiguedad_actual', elementos_proteccion = '$this->elementos_proteccion', frecuecia_proteccion = '$this->frecuecia_proteccion', proteccion_texto = '$this->proteccion_texto', factores_riesgo = '$this->factores_riesgo', otro_riesgo = '$this->otro_riesgo', frecuencia_riesgo = '$this->frecuencia_riesgo', solventes_organicos = '$this->solventes_organicos', soventes_otros = '$this->soventes_otros', quimicos_industriales = '$this->quimicos_industriales', industriales_otros = '$this->industriales_otros', antecedentes_morbidos = '$this->antecedentes_morbidos', antecedentes_otologicos = '$this->antecedentes_otologicos', audiometrias_anteriores = $this->audiometrias_anteriores, audiometria_ago = '$this->audiometria_ago', resultado_audiometria = $this->resultado_audiometria, detalle_audiometria = '$this->detalle_audiometria', otoscopia_derecho_mt = $this->otoscopia_derecho_mt, otoscopia_derecho_cae = $this->otoscopia_derecho_cae, otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt, otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae, impresion_diagnostica = $this->impresion_diagnostica, impresion_diagnostica_i = $this->impresion_diagnostica_i, texto_diagnostico = '$this->texto_diagnostico', texto_diagnostico_i = '$this->texto_diagnostico_i', conducta = '$this->conducta'"; 
              } 
              if (isset($NM_val_form['cita']) && $NM_val_form['cita'] != $this->nmgp_dados_select['cita']) 
              { 
                  $SC_fields_update[] = "cita = $this->cita"; 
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
                  $comando .= " WHERE id_audio = $this->id_audio ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_audio = $this->id_audio ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_audio = $this->id_audio ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_audio = $this->id_audio ";  
              }  
              else  
              {
                  $comando .= " WHERE id_audio = $this->id_audio ";  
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
                                  gs_form_audio_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->ocupacion_anterior = $this->ocupacion_anterior_before_qstr;
              $this->antiguedad_anterior = $this->antiguedad_anterior_before_qstr;
              $this->tipo_proteccion = $this->tipo_proteccion_before_qstr;
              $this->motivo_evaluacion = $this->motivo_evaluacion_before_qstr;
              $this->ocupacion_actual = $this->ocupacion_actual_before_qstr;
              $this->antiguedad_actual = $this->antiguedad_actual_before_qstr;
              $this->elementos_proteccion = $this->elementos_proteccion_before_qstr;
              $this->frecuecia_proteccion = $this->frecuecia_proteccion_before_qstr;
              $this->proteccion_texto = $this->proteccion_texto_before_qstr;
              $this->factores_riesgo = $this->factores_riesgo_before_qstr;
              $this->otro_riesgo = $this->otro_riesgo_before_qstr;
              $this->frecuencia_riesgo = $this->frecuencia_riesgo_before_qstr;
              $this->solventes_organicos = $this->solventes_organicos_before_qstr;
              $this->soventes_otros = $this->soventes_otros_before_qstr;
              $this->quimicos_industriales = $this->quimicos_industriales_before_qstr;
              $this->industriales_otros = $this->industriales_otros_before_qstr;
              $this->antecedentes_morbidos = $this->antecedentes_morbidos_before_qstr;
              $this->antecedentes_otologicos = $this->antecedentes_otologicos_before_qstr;
              $this->audiometria_ago = $this->audiometria_ago_before_qstr;
              $this->detalle_audiometria = $this->detalle_audiometria_before_qstr;
              $this->texto_diagnostico = $this->texto_diagnostico_before_qstr;
              $this->texto_diagnostico_i = $this->texto_diagnostico_i_before_qstr;
              $this->conducta = $this->conducta_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_audio'])) { $this->id_audio = $NM_val_form['id_audio']; }
              elseif (isset($this->id_audio)) { $this->nm_limpa_alfa($this->id_audio); }
              if     (isset($NM_val_form) && isset($NM_val_form['ocupacion_anterior'])) { $this->ocupacion_anterior = $NM_val_form['ocupacion_anterior']; }
              elseif (isset($this->ocupacion_anterior)) { $this->nm_limpa_alfa($this->ocupacion_anterior); }
              if     (isset($NM_val_form) && isset($NM_val_form['exposicion_ruido'])) { $this->exposicion_ruido = $NM_val_form['exposicion_ruido']; }
              elseif (isset($this->exposicion_ruido)) { $this->nm_limpa_alfa($this->exposicion_ruido); }
              if     (isset($NM_val_form) && isset($NM_val_form['antiguedad_anterior'])) { $this->antiguedad_anterior = $NM_val_form['antiguedad_anterior']; }
              elseif (isset($this->antiguedad_anterior)) { $this->nm_limpa_alfa($this->antiguedad_anterior); }
              if     (isset($NM_val_form) && isset($NM_val_form['utilizaba_proteccion'])) { $this->utilizaba_proteccion = $NM_val_form['utilizaba_proteccion']; }
              elseif (isset($this->utilizaba_proteccion)) { $this->nm_limpa_alfa($this->utilizaba_proteccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_proteccion'])) { $this->tipo_proteccion = $NM_val_form['tipo_proteccion']; }
              elseif (isset($this->tipo_proteccion)) { $this->nm_limpa_alfa($this->tipo_proteccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['motivo_evaluacion'])) { $this->motivo_evaluacion = $NM_val_form['motivo_evaluacion']; }
              elseif (isset($this->motivo_evaluacion)) { $this->nm_limpa_alfa($this->motivo_evaluacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['ocupacion_actual'])) { $this->ocupacion_actual = $NM_val_form['ocupacion_actual']; }
              elseif (isset($this->ocupacion_actual)) { $this->nm_limpa_alfa($this->ocupacion_actual); }
              if     (isset($NM_val_form) && isset($NM_val_form['antiguedad_actual'])) { $this->antiguedad_actual = $NM_val_form['antiguedad_actual']; }
              elseif (isset($this->antiguedad_actual)) { $this->nm_limpa_alfa($this->antiguedad_actual); }
              if     (isset($NM_val_form) && isset($NM_val_form['elementos_proteccion'])) { $this->elementos_proteccion = $NM_val_form['elementos_proteccion']; }
              elseif (isset($this->elementos_proteccion)) { $this->nm_limpa_alfa($this->elementos_proteccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['frecuecia_proteccion'])) { $this->frecuecia_proteccion = $NM_val_form['frecuecia_proteccion']; }
              elseif (isset($this->frecuecia_proteccion)) { $this->nm_limpa_alfa($this->frecuecia_proteccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['proteccion_texto'])) { $this->proteccion_texto = $NM_val_form['proteccion_texto']; }
              elseif (isset($this->proteccion_texto)) { $this->nm_limpa_alfa($this->proteccion_texto); }
              if     (isset($NM_val_form) && isset($NM_val_form['factores_riesgo'])) { $this->factores_riesgo = $NM_val_form['factores_riesgo']; }
              elseif (isset($this->factores_riesgo)) { $this->nm_limpa_alfa($this->factores_riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['otro_riesgo'])) { $this->otro_riesgo = $NM_val_form['otro_riesgo']; }
              elseif (isset($this->otro_riesgo)) { $this->nm_limpa_alfa($this->otro_riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['frecuencia_riesgo'])) { $this->frecuencia_riesgo = $NM_val_form['frecuencia_riesgo']; }
              elseif (isset($this->frecuencia_riesgo)) { $this->nm_limpa_alfa($this->frecuencia_riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['solventes_organicos'])) { $this->solventes_organicos = $NM_val_form['solventes_organicos']; }
              elseif (isset($this->solventes_organicos)) { $this->nm_limpa_alfa($this->solventes_organicos); }
              if     (isset($NM_val_form) && isset($NM_val_form['soventes_otros'])) { $this->soventes_otros = $NM_val_form['soventes_otros']; }
              elseif (isset($this->soventes_otros)) { $this->nm_limpa_alfa($this->soventes_otros); }
              if     (isset($NM_val_form) && isset($NM_val_form['quimicos_industriales'])) { $this->quimicos_industriales = $NM_val_form['quimicos_industriales']; }
              elseif (isset($this->quimicos_industriales)) { $this->nm_limpa_alfa($this->quimicos_industriales); }
              if     (isset($NM_val_form) && isset($NM_val_form['industriales_otros'])) { $this->industriales_otros = $NM_val_form['industriales_otros']; }
              elseif (isset($this->industriales_otros)) { $this->nm_limpa_alfa($this->industriales_otros); }
              if     (isset($NM_val_form) && isset($NM_val_form['antecedentes_morbidos'])) { $this->antecedentes_morbidos = $NM_val_form['antecedentes_morbidos']; }
              elseif (isset($this->antecedentes_morbidos)) { $this->nm_limpa_alfa($this->antecedentes_morbidos); }
              if     (isset($NM_val_form) && isset($NM_val_form['antecedentes_otologicos'])) { $this->antecedentes_otologicos = $NM_val_form['antecedentes_otologicos']; }
              elseif (isset($this->antecedentes_otologicos)) { $this->nm_limpa_alfa($this->antecedentes_otologicos); }
              if     (isset($NM_val_form) && isset($NM_val_form['audiometrias_anteriores'])) { $this->audiometrias_anteriores = $NM_val_form['audiometrias_anteriores']; }
              elseif (isset($this->audiometrias_anteriores)) { $this->nm_limpa_alfa($this->audiometrias_anteriores); }
              if     (isset($NM_val_form) && isset($NM_val_form['audiometria_ago'])) { $this->audiometria_ago = $NM_val_form['audiometria_ago']; }
              elseif (isset($this->audiometria_ago)) { $this->nm_limpa_alfa($this->audiometria_ago); }
              if     (isset($NM_val_form) && isset($NM_val_form['resultado_audiometria'])) { $this->resultado_audiometria = $NM_val_form['resultado_audiometria']; }
              elseif (isset($this->resultado_audiometria)) { $this->nm_limpa_alfa($this->resultado_audiometria); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_audiometria'])) { $this->detalle_audiometria = $NM_val_form['detalle_audiometria']; }
              elseif (isset($this->detalle_audiometria)) { $this->nm_limpa_alfa($this->detalle_audiometria); }
              if     (isset($NM_val_form) && isset($NM_val_form['otoscopia_derecho_mt'])) { $this->otoscopia_derecho_mt = $NM_val_form['otoscopia_derecho_mt']; }
              elseif (isset($this->otoscopia_derecho_mt)) { $this->nm_limpa_alfa($this->otoscopia_derecho_mt); }
              if     (isset($NM_val_form) && isset($NM_val_form['otoscopia_derecho_cae'])) { $this->otoscopia_derecho_cae = $NM_val_form['otoscopia_derecho_cae']; }
              elseif (isset($this->otoscopia_derecho_cae)) { $this->nm_limpa_alfa($this->otoscopia_derecho_cae); }
              if     (isset($NM_val_form) && isset($NM_val_form['otoscopia_izquierdo_mt'])) { $this->otoscopia_izquierdo_mt = $NM_val_form['otoscopia_izquierdo_mt']; }
              elseif (isset($this->otoscopia_izquierdo_mt)) { $this->nm_limpa_alfa($this->otoscopia_izquierdo_mt); }
              if     (isset($NM_val_form) && isset($NM_val_form['otoscopia_izquierdo_cae'])) { $this->otoscopia_izquierdo_cae = $NM_val_form['otoscopia_izquierdo_cae']; }
              elseif (isset($this->otoscopia_izquierdo_cae)) { $this->nm_limpa_alfa($this->otoscopia_izquierdo_cae); }
              if     (isset($NM_val_form) && isset($NM_val_form['impresion_diagnostica'])) { $this->impresion_diagnostica = $NM_val_form['impresion_diagnostica']; }
              elseif (isset($this->impresion_diagnostica)) { $this->nm_limpa_alfa($this->impresion_diagnostica); }
              if     (isset($NM_val_form) && isset($NM_val_form['impresion_diagnostica_i'])) { $this->impresion_diagnostica_i = $NM_val_form['impresion_diagnostica_i']; }
              elseif (isset($this->impresion_diagnostica_i)) { $this->nm_limpa_alfa($this->impresion_diagnostica_i); }
              if     (isset($NM_val_form) && isset($NM_val_form['texto_diagnostico'])) { $this->texto_diagnostico = $NM_val_form['texto_diagnostico']; }
              elseif (isset($this->texto_diagnostico)) { $this->nm_limpa_alfa($this->texto_diagnostico); }
              if     (isset($NM_val_form) && isset($NM_val_form['texto_diagnostico_i'])) { $this->texto_diagnostico_i = $NM_val_form['texto_diagnostico_i']; }
              elseif (isset($this->texto_diagnostico_i)) { $this->nm_limpa_alfa($this->texto_diagnostico_i); }
              if     (isset($NM_val_form) && isset($NM_val_form['conducta'])) { $this->conducta = $NM_val_form['conducta']; }
              elseif (isset($this->conducta)) { $this->nm_limpa_alfa($this->conducta); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('ocupacion_anterior', 'exposicion_ruido', 'antiguedad_anterior', 'utilizaba_proteccion', 'tipo_proteccion', 'motivo_evaluacion', 'ocupacion_actual', 'antiguedad_actual', 'elementos_proteccion', 'frecuecia_proteccion', 'proteccion_texto', 'factores_riesgo', 'otro_riesgo', 'frecuencia_riesgo', 'solventes_organicos', 'soventes_otros', 'quimicos_industriales', 'industriales_otros', 'antecedentes_morbidos', 'antecedentes_otologicos', 'audiometrias_anteriores', 'audiometria_ago', 'resultado_audiometria', 'detalle_audiometria', 'otoscopia_derecho_mt', 'otoscopia_derecho_cae', 'otoscopia_izquierdo_mt', 'otoscopia_izquierdo_cae', 'impresion_diagnostica', 'texto_diagnostico', 'impresion_diagnostica_i', 'texto_diagnostico_i', 'conducta'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_audio, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      gs_form_audio_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES ($this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, '$this->ocupacion_anterior', $this->exposicion_ruido, '$this->antiguedad_anterior', $this->utilizaba_proteccion, '$this->tipo_proteccion', '$this->motivo_evaluacion', '$this->ocupacion_actual', '$this->antiguedad_actual', '$this->elementos_proteccion', '$this->frecuecia_proteccion', '$this->proteccion_texto', '$this->factores_riesgo', '$this->otro_riesgo', '$this->frecuencia_riesgo', '$this->solventes_organicos', '$this->soventes_otros', '$this->quimicos_industriales', '$this->industriales_otros', '$this->antecedentes_morbidos', '$this->antecedentes_otologicos', $this->audiometrias_anteriores, '$this->audiometria_ago', $this->resultado_audiometria, '$this->detalle_audiometria', $this->otoscopia_derecho_mt, $this->otoscopia_derecho_cae, $this->otoscopia_izquierdo_mt, $this->otoscopia_izquierdo_cae, $this->impresion_diagnostica, $this->impresion_diagnostica_i, '$this->texto_diagnostico', '$this->texto_diagnostico_i', '$this->conducta')"; 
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
                              gs_form_audio_mob_pack_ajax_response();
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
                          gs_form_audio_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_audio =  $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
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
                  $this->id_audio = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->ocupacion_anterior = $this->ocupacion_anterior_before_qstr;
              $this->antiguedad_anterior = $this->antiguedad_anterior_before_qstr;
              $this->tipo_proteccion = $this->tipo_proteccion_before_qstr;
              $this->motivo_evaluacion = $this->motivo_evaluacion_before_qstr;
              $this->ocupacion_actual = $this->ocupacion_actual_before_qstr;
              $this->antiguedad_actual = $this->antiguedad_actual_before_qstr;
              $this->elementos_proteccion = $this->elementos_proteccion_before_qstr;
              $this->frecuecia_proteccion = $this->frecuecia_proteccion_before_qstr;
              $this->proteccion_texto = $this->proteccion_texto_before_qstr;
              $this->factores_riesgo = $this->factores_riesgo_before_qstr;
              $this->otro_riesgo = $this->otro_riesgo_before_qstr;
              $this->frecuencia_riesgo = $this->frecuencia_riesgo_before_qstr;
              $this->solventes_organicos = $this->solventes_organicos_before_qstr;
              $this->soventes_otros = $this->soventes_otros_before_qstr;
              $this->quimicos_industriales = $this->quimicos_industriales_before_qstr;
              $this->industriales_otros = $this->industriales_otros_before_qstr;
              $this->antecedentes_morbidos = $this->antecedentes_morbidos_before_qstr;
              $this->antecedentes_otologicos = $this->antecedentes_otologicos_before_qstr;
              $this->audiometria_ago = $this->audiometria_ago_before_qstr;
              $this->detalle_audiometria = $this->detalle_audiometria_before_qstr;
              $this->texto_diagnostico = $this->texto_diagnostico_before_qstr;
              $this->texto_diagnostico_i = $this->texto_diagnostico_i_before_qstr;
              $this->conducta = $this->conducta_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->ocupacion_anterior = $this->ocupacion_anterior_before_qstr;
              $this->antiguedad_anterior = $this->antiguedad_anterior_before_qstr;
              $this->tipo_proteccion = $this->tipo_proteccion_before_qstr;
              $this->motivo_evaluacion = $this->motivo_evaluacion_before_qstr;
              $this->ocupacion_actual = $this->ocupacion_actual_before_qstr;
              $this->antiguedad_actual = $this->antiguedad_actual_before_qstr;
              $this->elementos_proteccion = $this->elementos_proteccion_before_qstr;
              $this->frecuecia_proteccion = $this->frecuecia_proteccion_before_qstr;
              $this->proteccion_texto = $this->proteccion_texto_before_qstr;
              $this->factores_riesgo = $this->factores_riesgo_before_qstr;
              $this->otro_riesgo = $this->otro_riesgo_before_qstr;
              $this->frecuencia_riesgo = $this->frecuencia_riesgo_before_qstr;
              $this->solventes_organicos = $this->solventes_organicos_before_qstr;
              $this->soventes_otros = $this->soventes_otros_before_qstr;
              $this->quimicos_industriales = $this->quimicos_industriales_before_qstr;
              $this->industriales_otros = $this->industriales_otros_before_qstr;
              $this->antecedentes_morbidos = $this->antecedentes_morbidos_before_qstr;
              $this->antecedentes_otologicos = $this->antecedentes_otologicos_before_qstr;
              $this->audiometria_ago = $this->audiometria_ago_before_qstr;
              $this->detalle_audiometria = $this->detalle_audiometria_before_qstr;
              $this->texto_diagnostico = $this->texto_diagnostico_before_qstr;
              $this->texto_diagnostico_i = $this->texto_diagnostico_i_before_qstr;
              $this->conducta = $this->conducta_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['return_edit'] = "new";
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
          $this->id_audio = substr($this->Db->qstr($this->id_audio), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_audio = $this->id_audio "); 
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
                          gs_form_audio_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']);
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
        $_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_impresion_diagnostica = $this->impresion_diagnostica;
    $original_impresion_diagnostica_i = $this->impresion_diagnostica_i;
    $original_texto_diagnostico = $this->texto_diagnostico;
    $original_texto_diagnostico_i = $this->texto_diagnostico_i;
}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
 $update_table  = 'gs_lab_paraclinicos';      
$update_where  = "consulta = '$this->sc_temp_var_consulta' AND control = '$this->sc_temp_var_control'"; 
$update_fields = array(   
	"oido_derecho = '$this->impresion_diagnostica'",
	"oido_derecho_obs = '$this->texto_diagnostico'",
	"oido_izquierdo = '$this->impresion_diagnostica_i'",
	"oido_izquierdo_obs = '$this->texto_diagnostico_i'",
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
                gs_form_audio_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_impresion_diagnostica != $this->impresion_diagnostica || (isset($bFlagRead_impresion_diagnostica) && $bFlagRead_impresion_diagnostica)))
    {
        $this->ajax_return_values_impresion_diagnostica(true);
    }
    if (($original_impresion_diagnostica_i != $this->impresion_diagnostica_i || (isset($bFlagRead_impresion_diagnostica_i) && $bFlagRead_impresion_diagnostica_i)))
    {
        $this->ajax_return_values_impresion_diagnostica_i(true);
    }
    if (($original_texto_diagnostico != $this->texto_diagnostico || (isset($bFlagRead_texto_diagnostico) && $bFlagRead_texto_diagnostico)))
    {
        $this->ajax_return_values_texto_diagnostico(true);
    }
    if (($original_texto_diagnostico_i != $this->texto_diagnostico_i || (isset($bFlagRead_texto_diagnostico_i) && $bFlagRead_texto_diagnostico_i)))
    {
        $this->ajax_return_values_texto_diagnostico_i(true);
    }
}
$_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_impresion_diagnostica = $this->impresion_diagnostica;
    $original_impresion_diagnostica_i = $this->impresion_diagnostica_i;
    $original_texto_diagnostico = $this->texto_diagnostico;
    $original_texto_diagnostico_i = $this->texto_diagnostico_i;
}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
 $update_table  = 'gs_lab_paraclinicos';      
$update_where  = "consulta = '$this->sc_temp_var_consulta' AND control = '$this->sc_temp_var_control'"; 
$update_fields = array(   
	"oido_derecho = '$this->impresion_diagnostica'",
	"oido_derecho_obs = '$this->texto_diagnostico'",
	"oido_izquierdo = '$this->impresion_diagnostica_i'",
	"oido_izquierdo_obs = '$this->texto_diagnostico_i'",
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
                gs_form_audio_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_impresion_diagnostica != $this->impresion_diagnostica || (isset($bFlagRead_impresion_diagnostica) && $bFlagRead_impresion_diagnostica)))
    {
        $this->ajax_return_values_impresion_diagnostica(true);
    }
    if (($original_impresion_diagnostica_i != $this->impresion_diagnostica_i || (isset($bFlagRead_impresion_diagnostica_i) && $bFlagRead_impresion_diagnostica_i)))
    {
        $this->ajax_return_values_impresion_diagnostica_i(true);
    }
    if (($original_texto_diagnostico != $this->texto_diagnostico || (isset($bFlagRead_texto_diagnostico) && $bFlagRead_texto_diagnostico)))
    {
        $this->ajax_return_values_texto_diagnostico(true);
    }
    if (($original_texto_diagnostico_i != $this->texto_diagnostico_i || (isset($bFlagRead_texto_diagnostico_i) && $bFlagRead_texto_diagnostico_i)))
    {
        $this->ajax_return_values_texto_diagnostico_i(true);
    }
}
$_SESSION['scriptcase']['gs_form_audio_mob']['contr_erro'] = 'off'; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['parms'] = "id_audio?#?$this->id_audio?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_audio = null === $this->id_audio ? null : substr($this->Db->qstr($this->id_audio), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_audio)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_audio) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_gs_form_audio_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'] = $qt_geral_reg_gs_form_audio_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_audio))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_audio < $this->id_audio "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_audio < $this->id_audio "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_audio < $this->id_audio "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_audio < $this->id_audio "; 
              }
              else  
              {
                  $Key_Where = "id_audio < $this->id_audio "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_gs_form_audio_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] > $qt_geral_reg_gs_form_audio_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = $qt_geral_reg_gs_form_audio_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = $qt_geral_reg_gs_form_audio_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_audio, cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_audio, cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_audio, cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_audio, cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_audio, cita, consulta, control, ocupacion_anterior, exposicion_ruido, antiguedad_anterior, utilizaba_proteccion, tipo_proteccion, motivo_evaluacion, ocupacion_actual, antiguedad_actual, elementos_proteccion, frecuecia_proteccion, proteccion_texto, factores_riesgo, otro_riesgo, frecuencia_riesgo, solventes_organicos, soventes_otros, quimicos_industriales, industriales_otros, antecedentes_morbidos, antecedentes_otologicos, audiometrias_anteriores, audiometria_ago, resultado_audiometria, detalle_audiometria, otoscopia_derecho_mt, otoscopia_derecho_cae, otoscopia_izquierdo_mt, otoscopia_izquierdo_cae, impresion_diagnostica, impresion_diagnostica_i, texto_diagnostico, texto_diagnostico_i, conducta from " . $this->Ini->nm_tabela ; 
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
                     $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_audio = $this->id_audio"; 
                  }
              } 
              else
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                      $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                      $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                      $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                      $aWhere[] = "id_audio = $this->id_audio"; 
                  }  
                  else  
                  {
                      $aWhere[] = "id_audio = $this->id_audio"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_audio";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter'] = true;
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
              $this->id_audio = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_audio'] = $this->id_audio;
              $this->cita = $rs->fields[1] ; 
              $this->nmgp_dados_select['cita'] = $this->cita;
              $this->consulta = $rs->fields[2] ; 
              $this->nmgp_dados_select['consulta'] = $this->consulta;
              $this->control = $rs->fields[3] ; 
              $this->nmgp_dados_select['control'] = $this->control;
              $this->ocupacion_anterior = $rs->fields[4] ; 
              $this->nmgp_dados_select['ocupacion_anterior'] = $this->ocupacion_anterior;
              $this->exposicion_ruido = $rs->fields[5] ; 
              $this->nmgp_dados_select['exposicion_ruido'] = $this->exposicion_ruido;
              $this->antiguedad_anterior = $rs->fields[6] ; 
              $this->nmgp_dados_select['antiguedad_anterior'] = $this->antiguedad_anterior;
              $this->utilizaba_proteccion = $rs->fields[7] ; 
              $this->nmgp_dados_select['utilizaba_proteccion'] = $this->utilizaba_proteccion;
              $this->tipo_proteccion = $rs->fields[8] ; 
              $this->nmgp_dados_select['tipo_proteccion'] = $this->tipo_proteccion;
              $this->motivo_evaluacion = $rs->fields[9] ; 
              $this->nmgp_dados_select['motivo_evaluacion'] = $this->motivo_evaluacion;
              $this->ocupacion_actual = $rs->fields[10] ; 
              $this->nmgp_dados_select['ocupacion_actual'] = $this->ocupacion_actual;
              $this->antiguedad_actual = $rs->fields[11] ; 
              $this->nmgp_dados_select['antiguedad_actual'] = $this->antiguedad_actual;
              $this->elementos_proteccion = $rs->fields[12] ; 
              $this->nmgp_dados_select['elementos_proteccion'] = $this->elementos_proteccion;
              $this->frecuecia_proteccion = $rs->fields[13] ; 
              $this->nmgp_dados_select['frecuecia_proteccion'] = $this->frecuecia_proteccion;
              $this->proteccion_texto = $rs->fields[14] ; 
              $this->nmgp_dados_select['proteccion_texto'] = $this->proteccion_texto;
              $this->factores_riesgo = $rs->fields[15] ; 
              $this->nmgp_dados_select['factores_riesgo'] = $this->factores_riesgo;
              $this->otro_riesgo = $rs->fields[16] ; 
              $this->nmgp_dados_select['otro_riesgo'] = $this->otro_riesgo;
              $this->frecuencia_riesgo = $rs->fields[17] ; 
              $this->nmgp_dados_select['frecuencia_riesgo'] = $this->frecuencia_riesgo;
              $this->solventes_organicos = $rs->fields[18] ; 
              $this->nmgp_dados_select['solventes_organicos'] = $this->solventes_organicos;
              $this->soventes_otros = $rs->fields[19] ; 
              $this->nmgp_dados_select['soventes_otros'] = $this->soventes_otros;
              $this->quimicos_industriales = $rs->fields[20] ; 
              $this->nmgp_dados_select['quimicos_industriales'] = $this->quimicos_industriales;
              $this->industriales_otros = $rs->fields[21] ; 
              $this->nmgp_dados_select['industriales_otros'] = $this->industriales_otros;
              $this->antecedentes_morbidos = $rs->fields[22] ; 
              $this->nmgp_dados_select['antecedentes_morbidos'] = $this->antecedentes_morbidos;
              $this->antecedentes_otologicos = $rs->fields[23] ; 
              $this->nmgp_dados_select['antecedentes_otologicos'] = $this->antecedentes_otologicos;
              $this->audiometrias_anteriores = $rs->fields[24] ; 
              $this->nmgp_dados_select['audiometrias_anteriores'] = $this->audiometrias_anteriores;
              $this->audiometria_ago = $rs->fields[25] ; 
              $this->nmgp_dados_select['audiometria_ago'] = $this->audiometria_ago;
              $this->resultado_audiometria = $rs->fields[26] ; 
              $this->nmgp_dados_select['resultado_audiometria'] = $this->resultado_audiometria;
              $this->detalle_audiometria = $rs->fields[27] ; 
              $this->nmgp_dados_select['detalle_audiometria'] = $this->detalle_audiometria;
              $this->otoscopia_derecho_mt = $rs->fields[28] ; 
              $this->nmgp_dados_select['otoscopia_derecho_mt'] = $this->otoscopia_derecho_mt;
              $this->otoscopia_derecho_cae = $rs->fields[29] ; 
              $this->nmgp_dados_select['otoscopia_derecho_cae'] = $this->otoscopia_derecho_cae;
              $this->otoscopia_izquierdo_mt = $rs->fields[30] ; 
              $this->nmgp_dados_select['otoscopia_izquierdo_mt'] = $this->otoscopia_izquierdo_mt;
              $this->otoscopia_izquierdo_cae = $rs->fields[31] ; 
              $this->nmgp_dados_select['otoscopia_izquierdo_cae'] = $this->otoscopia_izquierdo_cae;
              $this->impresion_diagnostica = $rs->fields[32] ; 
              $this->nmgp_dados_select['impresion_diagnostica'] = $this->impresion_diagnostica;
              $this->impresion_diagnostica_i = $rs->fields[33] ; 
              $this->nmgp_dados_select['impresion_diagnostica_i'] = $this->impresion_diagnostica_i;
              $this->texto_diagnostico = $rs->fields[34] ; 
              $this->nmgp_dados_select['texto_diagnostico'] = $this->texto_diagnostico;
              $this->texto_diagnostico_i = $rs->fields[35] ; 
              $this->nmgp_dados_select['texto_diagnostico_i'] = $this->texto_diagnostico_i;
              $this->conducta = $rs->fields[36] ; 
              $this->nmgp_dados_select['conducta'] = $this->conducta;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_audio = (string)$this->id_audio; 
              $this->cita = (string)$this->cita; 
              $this->consulta = (string)$this->consulta; 
              $this->control = (string)$this->control; 
              $this->exposicion_ruido = (string)$this->exposicion_ruido; 
              $this->utilizaba_proteccion = (string)$this->utilizaba_proteccion; 
              $this->audiometrias_anteriores = (string)$this->audiometrias_anteriores; 
              $this->resultado_audiometria = (string)$this->resultado_audiometria; 
              $this->otoscopia_derecho_mt = (string)$this->otoscopia_derecho_mt; 
              $this->otoscopia_derecho_cae = (string)$this->otoscopia_derecho_cae; 
              $this->otoscopia_izquierdo_mt = (string)$this->otoscopia_izquierdo_mt; 
              $this->otoscopia_izquierdo_cae = (string)$this->otoscopia_izquierdo_cae; 
              $this->impresion_diagnostica = (string)$this->impresion_diagnostica; 
              $this->impresion_diagnostica_i = (string)$this->impresion_diagnostica_i; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['parms'] = "id_audio?#?$this->id_audio?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] < $qt_geral_reg_gs_form_audio_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opcao']   = '';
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
              $this->id_audio = "";  
              $this->nmgp_dados_form["id_audio"] = $this->id_audio;
              $this->cita = "";  
              $this->nmgp_dados_form["cita"] = $this->cita;
              $this->consulta = "";  
              $this->nmgp_dados_form["consulta"] = $this->consulta;
              $this->control = "";  
              $this->nmgp_dados_form["control"] = $this->control;
              $this->ocupacion_anterior = "";  
              $this->nmgp_dados_form["ocupacion_anterior"] = $this->ocupacion_anterior;
              $this->exposicion_ruido = "";  
              $this->nmgp_dados_form["exposicion_ruido"] = $this->exposicion_ruido;
              $this->antiguedad_anterior = "";  
              $this->nmgp_dados_form["antiguedad_anterior"] = $this->antiguedad_anterior;
              $this->utilizaba_proteccion = "";  
              $this->nmgp_dados_form["utilizaba_proteccion"] = $this->utilizaba_proteccion;
              $this->tipo_proteccion = "";  
              $this->nmgp_dados_form["tipo_proteccion"] = $this->tipo_proteccion;
              $this->motivo_evaluacion = "";  
              $this->nmgp_dados_form["motivo_evaluacion"] = $this->motivo_evaluacion;
              $this->ocupacion_actual = "";  
              $this->nmgp_dados_form["ocupacion_actual"] = $this->ocupacion_actual;
              $this->antiguedad_actual = "";  
              $this->nmgp_dados_form["antiguedad_actual"] = $this->antiguedad_actual;
              $this->elementos_proteccion = "";  
              $this->nmgp_dados_form["elementos_proteccion"] = $this->elementos_proteccion;
              $this->frecuecia_proteccion = "";  
              $this->nmgp_dados_form["frecuecia_proteccion"] = $this->frecuecia_proteccion;
              $this->proteccion_texto = "";  
              $this->nmgp_dados_form["proteccion_texto"] = $this->proteccion_texto;
              $this->factores_riesgo = "";  
              $this->nmgp_dados_form["factores_riesgo"] = $this->factores_riesgo;
              $this->otro_riesgo = "";  
              $this->nmgp_dados_form["otro_riesgo"] = $this->otro_riesgo;
              $this->frecuencia_riesgo = "";  
              $this->nmgp_dados_form["frecuencia_riesgo"] = $this->frecuencia_riesgo;
              $this->solventes_organicos = "";  
              $this->nmgp_dados_form["solventes_organicos"] = $this->solventes_organicos;
              $this->soventes_otros = "";  
              $this->nmgp_dados_form["soventes_otros"] = $this->soventes_otros;
              $this->quimicos_industriales = "";  
              $this->nmgp_dados_form["quimicos_industriales"] = $this->quimicos_industriales;
              $this->industriales_otros = "";  
              $this->nmgp_dados_form["industriales_otros"] = $this->industriales_otros;
              $this->antecedentes_morbidos = "";  
              $this->nmgp_dados_form["antecedentes_morbidos"] = $this->antecedentes_morbidos;
              $this->antecedentes_otologicos = "";  
              $this->nmgp_dados_form["antecedentes_otologicos"] = $this->antecedentes_otologicos;
              $this->audiometrias_anteriores = "";  
              $this->nmgp_dados_form["audiometrias_anteriores"] = $this->audiometrias_anteriores;
              $this->audiometria_ago = "";  
              $this->nmgp_dados_form["audiometria_ago"] = $this->audiometria_ago;
              $this->resultado_audiometria = "";  
              $this->nmgp_dados_form["resultado_audiometria"] = $this->resultado_audiometria;
              $this->detalle_audiometria = "";  
              $this->nmgp_dados_form["detalle_audiometria"] = $this->detalle_audiometria;
              $this->otoscopia_derecho_mt = "";  
              $this->nmgp_dados_form["otoscopia_derecho_mt"] = $this->otoscopia_derecho_mt;
              $this->otoscopia_derecho_cae = "";  
              $this->nmgp_dados_form["otoscopia_derecho_cae"] = $this->otoscopia_derecho_cae;
              $this->otoscopia_izquierdo_mt = "";  
              $this->nmgp_dados_form["otoscopia_izquierdo_mt"] = $this->otoscopia_izquierdo_mt;
              $this->otoscopia_izquierdo_cae = "";  
              $this->nmgp_dados_form["otoscopia_izquierdo_cae"] = $this->otoscopia_izquierdo_cae;
              $this->impresion_diagnostica = "";  
              $this->nmgp_dados_form["impresion_diagnostica"] = $this->impresion_diagnostica;
              $this->impresion_diagnostica_i = "";  
              $this->nmgp_dados_form["impresion_diagnostica_i"] = $this->impresion_diagnostica_i;
              $this->texto_diagnostico = "";  
              $this->nmgp_dados_form["texto_diagnostico"] = $this->texto_diagnostico;
              $this->texto_diagnostico_i = "";  
              $this->nmgp_dados_form["texto_diagnostico_i"] = $this->texto_diagnostico_i;
              $this->conducta = "";  
              $this->nmgp_dados_form["conducta"] = $this->conducta;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select'];
                  $this->cita = $this->nmgp_dados_select['cita'];  
                  $this->consulta = $this->nmgp_dados_select['consulta'];  
                  $this->control = $this->nmgp_dados_select['control'];  
                  $this->ocupacion_anterior = $this->nmgp_dados_select['ocupacion_anterior'];  
                  $this->exposicion_ruido = $this->nmgp_dados_select['exposicion_ruido'];  
                  $this->antiguedad_anterior = $this->nmgp_dados_select['antiguedad_anterior'];  
                  $this->utilizaba_proteccion = $this->nmgp_dados_select['utilizaba_proteccion'];  
                  $this->tipo_proteccion = $this->nmgp_dados_select['tipo_proteccion'];  
                  $this->motivo_evaluacion = $this->nmgp_dados_select['motivo_evaluacion'];  
                  $this->ocupacion_actual = $this->nmgp_dados_select['ocupacion_actual'];  
                  $this->antiguedad_actual = $this->nmgp_dados_select['antiguedad_actual'];  
                  $this->elementos_proteccion = $this->nmgp_dados_select['elementos_proteccion'];  
                  $this->frecuecia_proteccion = $this->nmgp_dados_select['frecuecia_proteccion'];  
                  $this->proteccion_texto = $this->nmgp_dados_select['proteccion_texto'];  
                  $this->factores_riesgo = $this->nmgp_dados_select['factores_riesgo'];  
                  $this->otro_riesgo = $this->nmgp_dados_select['otro_riesgo'];  
                  $this->frecuencia_riesgo = $this->nmgp_dados_select['frecuencia_riesgo'];  
                  $this->solventes_organicos = $this->nmgp_dados_select['solventes_organicos'];  
                  $this->soventes_otros = $this->nmgp_dados_select['soventes_otros'];  
                  $this->quimicos_industriales = $this->nmgp_dados_select['quimicos_industriales'];  
                  $this->industriales_otros = $this->nmgp_dados_select['industriales_otros'];  
                  $this->antecedentes_morbidos = $this->nmgp_dados_select['antecedentes_morbidos'];  
                  $this->antecedentes_otologicos = $this->nmgp_dados_select['antecedentes_otologicos'];  
                  $this->audiometrias_anteriores = $this->nmgp_dados_select['audiometrias_anteriores'];  
                  $this->audiometria_ago = $this->nmgp_dados_select['audiometria_ago'];  
                  $this->resultado_audiometria = $this->nmgp_dados_select['resultado_audiometria'];  
                  $this->detalle_audiometria = $this->nmgp_dados_select['detalle_audiometria'];  
                  $this->otoscopia_derecho_mt = $this->nmgp_dados_select['otoscopia_derecho_mt'];  
                  $this->otoscopia_derecho_cae = $this->nmgp_dados_select['otoscopia_derecho_cae'];  
                  $this->otoscopia_izquierdo_mt = $this->nmgp_dados_select['otoscopia_izquierdo_mt'];  
                  $this->otoscopia_izquierdo_cae = $this->nmgp_dados_select['otoscopia_izquierdo_cae'];  
                  $this->impresion_diagnostica = $this->nmgp_dados_select['impresion_diagnostica'];  
                  $this->impresion_diagnostica_i = $this->nmgp_dados_select['impresion_diagnostica_i'];  
                  $this->texto_diagnostico = $this->nmgp_dados_select['texto_diagnostico'];  
                  $this->texto_diagnostico_i = $this->nmgp_dados_select['texto_diagnostico_i'];  
                  $this->conducta = $this->nmgp_dados_select['conducta'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['foreign_key'] as $sFKName => $sFKValue)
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
       $this->SC_log_arr['keys']['id_audio'] =  $this->id_audio;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dados_select'];
           $this->SC_log_arr['fields']['cita']['0'] =  $nmgp_dados_select['cita'];
           $this->SC_log_arr['fields']['consulta']['0'] =  $nmgp_dados_select['consulta'];
           $this->SC_log_arr['fields']['control']['0'] =  $nmgp_dados_select['control'];
           $this->SC_log_arr['fields']['ocupacion_anterior']['0'] =  $nmgp_dados_select['ocupacion_anterior'];
           $this->SC_log_arr['fields']['exposicion_ruido']['0'] =  $nmgp_dados_select['exposicion_ruido'];
           $this->SC_log_arr['fields']['antiguedad_anterior']['0'] =  $nmgp_dados_select['antiguedad_anterior'];
           $this->SC_log_arr['fields']['utilizaba_proteccion']['0'] =  $nmgp_dados_select['utilizaba_proteccion'];
           $this->SC_log_arr['fields']['tipo_proteccion']['0'] =  $nmgp_dados_select['tipo_proteccion'];
           $this->SC_log_arr['fields']['motivo_evaluacion']['0'] =  $nmgp_dados_select['motivo_evaluacion'];
           $this->SC_log_arr['fields']['ocupacion_actual']['0'] =  $nmgp_dados_select['ocupacion_actual'];
           $this->SC_log_arr['fields']['antiguedad_actual']['0'] =  $nmgp_dados_select['antiguedad_actual'];
           $this->SC_log_arr['fields']['elementos_proteccion']['0'] =  $nmgp_dados_select['elementos_proteccion'];
           $this->SC_log_arr['fields']['frecuecia_proteccion']['0'] =  $nmgp_dados_select['frecuecia_proteccion'];
           $this->SC_log_arr['fields']['proteccion_texto']['0'] =  $nmgp_dados_select['proteccion_texto'];
           $this->SC_log_arr['fields']['factores_riesgo']['0'] =  $nmgp_dados_select['factores_riesgo'];
           $this->SC_log_arr['fields']['otro_riesgo']['0'] =  $nmgp_dados_select['otro_riesgo'];
           $this->SC_log_arr['fields']['frecuencia_riesgo']['0'] =  $nmgp_dados_select['frecuencia_riesgo'];
           $this->SC_log_arr['fields']['solventes_organicos']['0'] =  $nmgp_dados_select['solventes_organicos'];
           $this->SC_log_arr['fields']['soventes_otros']['0'] =  $nmgp_dados_select['soventes_otros'];
           $this->SC_log_arr['fields']['quimicos_industriales']['0'] =  $nmgp_dados_select['quimicos_industriales'];
           $this->SC_log_arr['fields']['industriales_otros']['0'] =  $nmgp_dados_select['industriales_otros'];
           $this->SC_log_arr['fields']['antecedentes_morbidos']['0'] =  $nmgp_dados_select['antecedentes_morbidos'];
           $this->SC_log_arr['fields']['antecedentes_otologicos']['0'] =  $nmgp_dados_select['antecedentes_otologicos'];
           $this->SC_log_arr['fields']['audiometrias_anteriores']['0'] =  $nmgp_dados_select['audiometrias_anteriores'];
           $this->SC_log_arr['fields']['audiometria_ago']['0'] =  $nmgp_dados_select['audiometria_ago'];
           $this->SC_log_arr['fields']['resultado_audiometria']['0'] =  $nmgp_dados_select['resultado_audiometria'];
           $this->SC_log_arr['fields']['detalle_audiometria']['0'] =  $nmgp_dados_select['detalle_audiometria'];
           $this->SC_log_arr['fields']['otoscopia_derecho_mt']['0'] =  $nmgp_dados_select['otoscopia_derecho_mt'];
           $this->SC_log_arr['fields']['otoscopia_derecho_cae']['0'] =  $nmgp_dados_select['otoscopia_derecho_cae'];
           $this->SC_log_arr['fields']['otoscopia_izquierdo_mt']['0'] =  $nmgp_dados_select['otoscopia_izquierdo_mt'];
           $this->SC_log_arr['fields']['otoscopia_izquierdo_cae']['0'] =  $nmgp_dados_select['otoscopia_izquierdo_cae'];
           $this->SC_log_arr['fields']['impresion_diagnostica']['0'] =  $nmgp_dados_select['impresion_diagnostica'];
           $this->SC_log_arr['fields']['impresion_diagnostica_i']['0'] =  $nmgp_dados_select['impresion_diagnostica_i'];
           $this->SC_log_arr['fields']['texto_diagnostico']['0'] =  $nmgp_dados_select['texto_diagnostico'];
           $this->SC_log_arr['fields']['texto_diagnostico_i']['0'] =  $nmgp_dados_select['texto_diagnostico_i'];
           $this->SC_log_arr['fields']['conducta']['0'] =  $nmgp_dados_select['conducta'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['cita']['1'] =  $this->cita;
       $this->SC_log_arr['fields']['consulta']['1'] =  $this->consulta;
       $this->SC_log_arr['fields']['control']['1'] =  $this->control;
       $this->SC_log_arr['fields']['ocupacion_anterior']['1'] =  $this->ocupacion_anterior;
       $this->SC_log_arr['fields']['exposicion_ruido']['1'] =  $this->exposicion_ruido;
       $this->SC_log_arr['fields']['antiguedad_anterior']['1'] =  $this->antiguedad_anterior;
       $this->SC_log_arr['fields']['utilizaba_proteccion']['1'] =  $this->utilizaba_proteccion;
       $this->SC_log_arr['fields']['tipo_proteccion']['1'] =  $this->tipo_proteccion;
       $this->SC_log_arr['fields']['motivo_evaluacion']['1'] =  $this->motivo_evaluacion;
       $this->SC_log_arr['fields']['ocupacion_actual']['1'] =  $this->ocupacion_actual;
       $this->SC_log_arr['fields']['antiguedad_actual']['1'] =  $this->antiguedad_actual;
       $this->SC_log_arr['fields']['elementos_proteccion']['1'] =  $this->elementos_proteccion;
       $this->SC_log_arr['fields']['frecuecia_proteccion']['1'] =  $this->frecuecia_proteccion;
       $this->SC_log_arr['fields']['proteccion_texto']['1'] =  $this->proteccion_texto;
       $this->SC_log_arr['fields']['factores_riesgo']['1'] =  $this->factores_riesgo;
       $this->SC_log_arr['fields']['otro_riesgo']['1'] =  $this->otro_riesgo;
       $this->SC_log_arr['fields']['frecuencia_riesgo']['1'] =  $this->frecuencia_riesgo;
       $this->SC_log_arr['fields']['solventes_organicos']['1'] =  $this->solventes_organicos;
       $this->SC_log_arr['fields']['soventes_otros']['1'] =  $this->soventes_otros;
       $this->SC_log_arr['fields']['quimicos_industriales']['1'] =  $this->quimicos_industriales;
       $this->SC_log_arr['fields']['industriales_otros']['1'] =  $this->industriales_otros;
       $this->SC_log_arr['fields']['antecedentes_morbidos']['1'] =  $this->antecedentes_morbidos;
       $this->SC_log_arr['fields']['antecedentes_otologicos']['1'] =  $this->antecedentes_otologicos;
       $this->SC_log_arr['fields']['audiometrias_anteriores']['1'] =  $this->audiometrias_anteriores;
       $this->SC_log_arr['fields']['audiometria_ago']['1'] =  $this->audiometria_ago;
       $this->SC_log_arr['fields']['resultado_audiometria']['1'] =  $this->resultado_audiometria;
       $this->SC_log_arr['fields']['detalle_audiometria']['1'] =  $this->detalle_audiometria;
       $this->SC_log_arr['fields']['otoscopia_derecho_mt']['1'] =  $this->otoscopia_derecho_mt;
       $this->SC_log_arr['fields']['otoscopia_derecho_cae']['1'] =  $this->otoscopia_derecho_cae;
       $this->SC_log_arr['fields']['otoscopia_izquierdo_mt']['1'] =  $this->otoscopia_izquierdo_mt;
       $this->SC_log_arr['fields']['otoscopia_izquierdo_cae']['1'] =  $this->otoscopia_izquierdo_cae;
       $this->SC_log_arr['fields']['impresion_diagnostica']['1'] =  $this->impresion_diagnostica;
       $this->SC_log_arr['fields']['impresion_diagnostica_i']['1'] =  $this->impresion_diagnostica_i;
       $this->SC_log_arr['fields']['texto_diagnostico']['1'] =  $this->texto_diagnostico;
       $this->SC_log_arr['fields']['texto_diagnostico_i']['1'] =  $this->texto_diagnostico_i;
       $this->SC_log_arr['fields']['conducta']['1'] =  $this->conducta;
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
       $Log_labels['cita'] =  "Cita";
       $Log_labels['consulta'] =  "Consulta";
       $Log_labels['control'] =  "Control";
       $Log_labels['ocupacion_anterior'] =  "Ocupacion Anterior";
       $Log_labels['exposicion_ruido'] =  "Exposicion a Ruido";
       $Log_labels['antiguedad_anterior'] =  "Antiguedad en Cargo Anterior";
       $Log_labels['utilizaba_proteccion'] =  "Utilizaba Elementos de Protección Auditiva?";
       $Log_labels['tipo_proteccion'] =  "Tipo de Protección";
       $Log_labels['motivo_evaluacion'] =  "Motivo de Evaluación Auditiva";
       $Log_labels['ocupacion_actual'] =  "Ocupación  - Actividad Actual";
       $Log_labels['antiguedad_actual'] =  "Antiguedad en Cargo Actual";
       $Log_labels['elementos_proteccion'] =  "Utilización de Elementos de Proteccion";
       $Log_labels['frecuecia_proteccion'] =  "Frecuencia de Uso de Proteccion";
       $Log_labels['proteccion_texto'] =  "Por qué?";
       $Log_labels['factores_riesgo'] =  "Factores de Riesgo";
       $Log_labels['otro_riesgo'] =  "Otros Riesgos";
       $Log_labels['frecuencia_riesgo'] =  "Frecuencia  de Exposición al Riesgo";
       $Log_labels['solventes_organicos'] =  "Solventes Orgánicos";
       $Log_labels['soventes_otros'] =  "Otros Solventes";
       $Log_labels['quimicos_industriales'] =  "Quimicos Industriales";
       $Log_labels['industriales_otros'] =  "Otros Químicos Industriales";
       $Log_labels['antecedentes_morbidos'] =  "Antecedentes Mórbidos";
       $Log_labels['antecedentes_otologicos'] =  "Antecedentes Otológicos";
       $Log_labels['audiometrias_anteriores'] =  "Audiometrias Anteriores";
       $Log_labels['audiometria_ago'] =  "Hace Cuánto Tiempo?";
       $Log_labels['resultado_audiometria'] =  "Resultado";
       $Log_labels['detalle_audiometria'] =  "Detalle";
       $Log_labels['otoscopia_derecho_mt'] =  "Oido Derecho MT";
       $Log_labels['otoscopia_derecho_cae'] =  "Oido Derecho CAE";
       $Log_labels['otoscopia_izquierdo_mt'] =  "Oido Izquierdo MT";
       $Log_labels['otoscopia_izquierdo_cae'] =  "Oido Izquierdo CAE";
       $Log_labels['impresion_diagnostica'] =  "Impresión Diagnóstica Oido Derecho";
       $Log_labels['impresion_diagnostica_i'] =  "Impresión Diagnostica Oido Izquierdo";
       $Log_labels['texto_diagnostico'] =  "Observaciones Oido Derecho";
       $Log_labels['texto_diagnostico_i'] =  "Observaciones Oido Izquierdo";
       $Log_labels['conducta'] =  "Conducta";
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
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_form_audio_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("gs_form_audio_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_audio", "cita", "consulta", "control", "ocupacion_anterior", "exposicion_ruido", "antiguedad_anterior", "utilizaba_proteccion", "tipo_proteccion", "motivo_evaluacion", "ocupacion_actual", "antiguedad_actual", "elementos_proteccion", "frecuecia_proteccion", "proteccion_texto", "factores_riesgo", "otro_riesgo", "frecuencia_riesgo", "solventes_organicos", "soventes_otros", "quimicos_industriales", "industriales_otros", "antecedentes_morbidos", "antecedentes_otologicos", "audiometrias_anteriores", "audiometria_ago", "resultado_audiometria", "detalle_audiometria", "otoscopia_derecho_mt", "otoscopia_derecho_cae", "otoscopia_izquierdo_mt", "otoscopia_izquierdo_cae", "impresi�n_diagnostica", "texto_diagnostico", "conducta"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['csrf_token'];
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

   function Form_lookup_exposicion_ruido()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Si?#?1?#?N?@?";
       $nmgp_def_dados .= "No?#?2?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_utilizaba_proteccion()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Si?#?1?#?N?@?";
       $nmgp_def_dados .= "No?#?2?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_motivo_evaluacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_motivo, motivo  FROM gs_list_lab_motivo_audiometria  ORDER BY id_motivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'][] = $rs->fields[0];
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
   function Form_lookup_elementos_proteccion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_proteccion, proteccion  FROM gs_list_lab_proteccion_audio  ORDER BY id_proteccion";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'][] = $rs->fields[0];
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
   function Form_lookup_frecuecia_proteccion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_frecuencia, frecuencia  FROM gs_list_lab_freq_proteccion  ORDER BY id_frecuencia";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'][] = $rs->fields[0];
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
   function Form_lookup_factores_riesgo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_expo, factores_riesgo  FROM gs_list_lab_expo_riesgo  ORDER BY id_expo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'][] = $rs->fields[0];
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
   function Form_lookup_solventes_organicos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_solventes, solventes_organicos  FROM gs_list_lab_solventes  ORDER BY id_solventes";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'][] = $rs->fields[0];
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
   function Form_lookup_quimicos_industriales()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_quimicos, quimicos_industriales  FROM gs_list_lab_quimicos  ORDER BY  id_quimicos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'][] = $rs->fields[0];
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
   function Form_lookup_antecedentes_morbidos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_morbidos, antecedente_morbido  FROM gs_list_lab_morbidos  ORDER BY id_morbidos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'][] = $rs->fields[0];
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
   function Form_lookup_antecedentes_otologicos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_otologicos, antecedente_otologico FROM gs_list_lab_otologicos  ORDER BY id_otologicos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'][] = $rs->fields[0];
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
   function Form_lookup_audiometrias_anteriores()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Si?#?1?#?N?@?";
       $nmgp_def_dados .= "No?#?2?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_resultado_audiometria()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?S?@?";
       $nmgp_def_dados .= "Alterado?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_otoscopia_derecho_mt()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?S?@?";
       $nmgp_def_dados .= "Anormal?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_otoscopia_derecho_cae()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?S?@?";
       $nmgp_def_dados .= "Anormal?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_otoscopia_izquierdo_mt()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?N?@?";
       $nmgp_def_dados .= "Anormal?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_otoscopia_izquierdo_cae()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?S?@?";
       $nmgp_def_dados .= "Anormal?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_impresion_diagnostica()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#??@?";
       $nmgp_def_dados .= "Alterado?#?2?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_impresion_diagnostica_i()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Normal?#?1?#?S?@?";
       $nmgp_def_dados .= "Alterado?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_conducta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_conducta, conducta  FROM gs_list_lab_conducta  ORDER BY id_conducta";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              gs_form_audio_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_audio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cita", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "consulta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "control", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "ocupacion_anterior", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_exposicion_ruido($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "exposicion_ruido", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "antiguedad_anterior", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_utilizaba_proteccion($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "utilizaba_proteccion", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tipo_proteccion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_motivo_evaluacion($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "motivo_evaluacion", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "ocupacion_actual", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "antiguedad_actual", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_elementos_proteccion($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "elementos_proteccion", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_frecuecia_proteccion($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "frecuecia_proteccion", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "proteccion_texto", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_factores_riesgo($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "factores_riesgo", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "otro_riesgo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "frecuencia_riesgo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_solventes_organicos($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "solventes_organicos", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "soventes_otros", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_quimicos_industriales($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "quimicos_industriales", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "industriales_otros", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_antecedentes_morbidos($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "antecedentes_morbidos", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_antecedentes_otologicos($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "antecedentes_otologicos", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_audiometrias_anteriores($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "audiometrias_anteriores", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "audiometria_ago", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_resultado_audiometria($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "resultado_audiometria", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "detalle_audiometria", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_otoscopia_derecho_mt($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "otoscopia_derecho_mt", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_otoscopia_derecho_cae($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "otoscopia_derecho_cae", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_otoscopia_izquierdo_mt($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "otoscopia_izquierdo_mt", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_otoscopia_izquierdo_cae($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "otoscopia_izquierdo_cae", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "texto_diagnostico", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_conducta($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "conducta", $arg_search, $data_lookup);
              }
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter_form'] . " and (consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . ") and (" . $comando . ")";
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
      $qt_geral_reg_gs_form_audio_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'] = $qt_geral_reg_gs_form_audio_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_audio_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_audio_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_audio";$nm_numeric[] = "cita";$nm_numeric[] = "consulta";$nm_numeric[] = "control";$nm_numeric[] = "exposicion_ruido";$nm_numeric[] = "utilizaba_proteccion";$nm_numeric[] = "audiometrias_anteriores";$nm_numeric[] = "resultado_audiometria";$nm_numeric[] = "otoscopia_derecho_mt";$nm_numeric[] = "otoscopia_derecho_cae";$nm_numeric[] = "otoscopia_izquierdo_mt";$nm_numeric[] = "otoscopia_izquierdo_cae";$nm_numeric[] = "impresion_diagnostica";$nm_numeric[] = "impresion_diagnostica_i";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['decimal_db'] == ".")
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
   function SC_lookup_exposicion_ruido($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Si";
       $data_look['2'] = "No";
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
   function SC_lookup_utilizaba_proteccion($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Si";
       $data_look['2'] = "No";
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
   function SC_lookup_motivo_evaluacion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT motivo, id_motivo FROM gs_list_lab_motivo_audiometria WHERE (motivo LIKE '%$campo%')" ; 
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
   function SC_lookup_elementos_proteccion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT proteccion, id_proteccion FROM gs_list_lab_proteccion_audio WHERE (proteccion LIKE '%$campo%')" ; 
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
   function SC_lookup_frecuecia_proteccion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT frecuencia, id_frecuencia FROM gs_list_lab_freq_proteccion WHERE (frecuencia LIKE '%$campo%')" ; 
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
   function SC_lookup_factores_riesgo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT factores_riesgo, id_expo FROM gs_list_lab_expo_riesgo WHERE (factores_riesgo LIKE '%$campo%')" ; 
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
   function SC_lookup_solventes_organicos($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT solventes_organicos, id_solventes FROM gs_list_lab_solventes WHERE (solventes_organicos LIKE '%$campo%')" ; 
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
   function SC_lookup_quimicos_industriales($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT quimicos_industriales, id_quimicos FROM gs_list_lab_quimicos WHERE (quimicos_industriales LIKE '%$campo%')" ; 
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
   function SC_lookup_antecedentes_morbidos($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT antecedente_morbido, id_morbidos FROM gs_list_lab_morbidos WHERE (antecedente_morbido LIKE '%$campo%')" ; 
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
   function SC_lookup_antecedentes_otologicos($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT antecedente_otologico, id_otologicos FROM gs_list_lab_otologicos WHERE (antecedente_otologico LIKE '%$campo%')" ; 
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
   function SC_lookup_audiometrias_anteriores($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Si";
       $data_look['2'] = "No";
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
   function SC_lookup_resultado_audiometria($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Normal";
       $data_look['2'] = "Alterado";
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
   function SC_lookup_otoscopia_derecho_mt($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Normal";
       $data_look['2'] = "Anormal";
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
   function SC_lookup_otoscopia_derecho_cae($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Normal";
       $data_look['2'] = "Anormal";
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
   function SC_lookup_otoscopia_izquierdo_mt($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Normal";
       $data_look['2'] = "Anormal";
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
   function SC_lookup_otoscopia_izquierdo_cae($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Normal";
       $data_look['2'] = "Anormal";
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
   function SC_lookup_conducta($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT conducta, id_conducta FROM gs_list_lab_conducta WHERE (conducta LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "gs_form_audio_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_form_audio_mob_fim.php";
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
       gs_form_audio_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']);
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

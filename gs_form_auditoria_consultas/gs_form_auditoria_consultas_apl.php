<?php
//
class gs_form_auditoria_consultas_apl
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
   var $id_consulta_;
   var $cita_;
   var $consulta_;
   var $control_;
   var $fecha_;
   var $fecha__hora;
   var $departamento_;
   var $ciudad_;
   var $nombre_ac_;
   var $parentesco_ac_;
   var $responsable_ac_;
   var $telefono_ac_;
   var $codigo_consulta_;
   var $finalidad_consulta_;
   var $finalidad_consulta__1;
   var $causa_externa_;
   var $causa_externa__1;
   var $edad_;
   var $motivo_consulta_;
   var $enf_actual_;
   var $origen_enfermedad_;
   var $origen_enfermedad__1;
   var $lab_tipo_consulta_;
   var $lab_aptitud_especifica_;
   var $lab_empresa_;
   var $lab_empresa__1;
   var $lab_cargo_;
   var $lab_paraclinicos_;
   var $temperatura_;
   var $presion_sistolica_;
   var $presion_diastolica_;
   var $saturometria_;
   var $frec_respiratoria_;
   var $frec_cardiaca_;
   var $talla_;
   var $peso_;
   var $imc_;
   var $hallazgos_;
   var $sist_osteo_;
   var $sist_neuro_;
   var $sist_respiratorio_;
   var $sist_gastro_;
   var $sist_cardio_;
   var $sist_endo_;
   var $sist_hema_;
   var $sist_renal_;
   var $sist_otros_;
   var $analisis_;
   var $recomendaciones_;
   var $dias_incapacidad_;
   var $fecha_incap_;
   var $telemedicina_;
   var $estado_;
   var $id_portafolio_;
   var $convenio_;
   var $remision_;
   var $np_inicio_curso_;
   var $np_episodios_;
   var $np_factores_;
   var $np_personalidad_;
   var $np_filosofia_;
   var $nombre_responsable_;
   var $tel_responsable_;
   var $parentesco_resp_;
   var $tipo_usuario_;
   var $tipo_usuario__1;
   var $numero_autorizacion_;
   var $cobertura_plan_beneficios_;
   var $cobertura_plan_beneficios__1;
   var $numero_contrato_;
   var $numero_poliza_;
   var $modalidad_servicios_;
   var $modalidad_servicios__1;
   var $grupo_servicios_;
   var $grupo_servicios__1;
   var $codigo_servicios_;
   var $codigo_servicios__1;
   var $medico_;
   var $paciente_;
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
   var $sc_teve_incl = false;
   var $sc_teve_excl = false;
   var $sc_teve_alt  = false;
   var $sc_after_all_insert = false;
   var $sc_after_all_update = false;
   var $sc_after_all_delete = false;
   var $sc_max_reg = 25; 
   var $sc_max_reg_incl = 10; 
   var $form_vert_gs_form_auditoria_consultas = array();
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
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['causa_externa_']))
          {
              $this->causa_externa_ = $this->NM_ajax_info['param']['causa_externa_'];
          }
          if (isset($this->NM_ajax_info['param']['cobertura_plan_beneficios_']))
          {
              $this->cobertura_plan_beneficios_ = $this->NM_ajax_info['param']['cobertura_plan_beneficios_'];
          }
          if (isset($this->NM_ajax_info['param']['codigo_servicios_']))
          {
              $this->codigo_servicios_ = $this->NM_ajax_info['param']['codigo_servicios_'];
          }
          if (isset($this->NM_ajax_info['param']['convenio_']))
          {
              $this->convenio_ = $this->NM_ajax_info['param']['convenio_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_']))
          {
              $this->fecha_ = $this->NM_ajax_info['param']['fecha_'];
          }
          if (isset($this->NM_ajax_info['param']['finalidad_consulta_']))
          {
              $this->finalidad_consulta_ = $this->NM_ajax_info['param']['finalidad_consulta_'];
          }
          if (isset($this->NM_ajax_info['param']['grupo_servicios_']))
          {
              $this->grupo_servicios_ = $this->NM_ajax_info['param']['grupo_servicios_'];
          }
          if (isset($this->NM_ajax_info['param']['id_consulta_']))
          {
              $this->id_consulta_ = $this->NM_ajax_info['param']['id_consulta_'];
          }
          if (isset($this->NM_ajax_info['param']['id_portafolio_']))
          {
              $this->id_portafolio_ = $this->NM_ajax_info['param']['id_portafolio_'];
          }
          if (isset($this->NM_ajax_info['param']['medico_']))
          {
              $this->medico_ = $this->NM_ajax_info['param']['medico_'];
          }
          if (isset($this->NM_ajax_info['param']['modalidad_servicios_']))
          {
              $this->modalidad_servicios_ = $this->NM_ajax_info['param']['modalidad_servicios_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_fields']))
          {
              $this->nmgp_refresh_fields = $this->NM_ajax_info['param']['nmgp_refresh_fields'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['numero_autorizacion_']))
          {
              $this->numero_autorizacion_ = $this->NM_ajax_info['param']['numero_autorizacion_'];
          }
          if (isset($this->NM_ajax_info['param']['numero_contrato_']))
          {
              $this->numero_contrato_ = $this->NM_ajax_info['param']['numero_contrato_'];
          }
          if (isset($this->NM_ajax_info['param']['numero_poliza_']))
          {
              $this->numero_poliza_ = $this->NM_ajax_info['param']['numero_poliza_'];
          }
          if (isset($this->NM_ajax_info['param']['paciente_']))
          {
              $this->paciente_ = $this->NM_ajax_info['param']['paciente_'];
          }
          if (isset($this->NM_ajax_info['param']['sc_clone']))
          {
              $this->sc_clone = $this->NM_ajax_info['param']['sc_clone'];
          }
          if (isset($this->NM_ajax_info['param']['sc_seq_clone']))
          {
              $this->sc_seq_clone = $this->NM_ajax_info['param']['sc_seq_clone'];
          }
          if (isset($this->NM_ajax_info['param']['sc_seq_vert']))
          {
              $this->sc_seq_vert = $this->NM_ajax_info['param']['sc_seq_vert'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_usuario_']))
          {
              $this->tipo_usuario_ = $this->NM_ajax_info['param']['tipo_usuario_'];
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
      $this->sc_conv_var['id_consulta'] = "id_consulta_";
      $this->sc_conv_var['cita'] = "cita_";
      $this->sc_conv_var['consulta'] = "consulta_";
      $this->sc_conv_var['control'] = "control_";
      $this->sc_conv_var['fecha'] = "fecha_";
      $this->sc_conv_var['departamento'] = "departamento_";
      $this->sc_conv_var['ciudad'] = "ciudad_";
      $this->sc_conv_var['nombre_ac'] = "nombre_ac_";
      $this->sc_conv_var['parentesco_ac'] = "parentesco_ac_";
      $this->sc_conv_var['responsable_ac'] = "responsable_ac_";
      $this->sc_conv_var['telefono_ac'] = "telefono_ac_";
      $this->sc_conv_var['codigo_consulta'] = "codigo_consulta_";
      $this->sc_conv_var['finalidad_consulta'] = "finalidad_consulta_";
      $this->sc_conv_var['causa_externa'] = "causa_externa_";
      $this->sc_conv_var['edad'] = "edad_";
      $this->sc_conv_var['motivo_consulta'] = "motivo_consulta_";
      $this->sc_conv_var['enf_actual'] = "enf_actual_";
      $this->sc_conv_var['origen_enfermedad'] = "origen_enfermedad_";
      $this->sc_conv_var['lab_tipo_consulta'] = "lab_tipo_consulta_";
      $this->sc_conv_var['lab_aptitud_especifica'] = "lab_aptitud_especifica_";
      $this->sc_conv_var['lab_empresa'] = "lab_empresa_";
      $this->sc_conv_var['lab_cargo'] = "lab_cargo_";
      $this->sc_conv_var['lab_paraclinicos'] = "lab_paraclinicos_";
      $this->sc_conv_var['temperatura'] = "temperatura_";
      $this->sc_conv_var['presion_sistolica'] = "presion_sistolica_";
      $this->sc_conv_var['presion_diastolica'] = "presion_diastolica_";
      $this->sc_conv_var['saturometria'] = "saturometria_";
      $this->sc_conv_var['frec_respiratoria'] = "frec_respiratoria_";
      $this->sc_conv_var['frec_cardiaca'] = "frec_cardiaca_";
      $this->sc_conv_var['talla'] = "talla_";
      $this->sc_conv_var['peso'] = "peso_";
      $this->sc_conv_var['imc'] = "imc_";
      $this->sc_conv_var['hallazgos'] = "hallazgos_";
      $this->sc_conv_var['sist_osteo'] = "sist_osteo_";
      $this->sc_conv_var['sist_neuro'] = "sist_neuro_";
      $this->sc_conv_var['sist_respiratorio'] = "sist_respiratorio_";
      $this->sc_conv_var['sist_gastro'] = "sist_gastro_";
      $this->sc_conv_var['sist_cardio'] = "sist_cardio_";
      $this->sc_conv_var['sist_endo'] = "sist_endo_";
      $this->sc_conv_var['sist_hema'] = "sist_hema_";
      $this->sc_conv_var['sist_renal'] = "sist_renal_";
      $this->sc_conv_var['sist_otros'] = "sist_otros_";
      $this->sc_conv_var['analisis'] = "analisis_";
      $this->sc_conv_var['recomendaciones'] = "recomendaciones_";
      $this->sc_conv_var['dias_incapacidad'] = "dias_incapacidad_";
      $this->sc_conv_var['fecha_incap'] = "fecha_incap_";
      $this->sc_conv_var['telemedicina'] = "telemedicina_";
      $this->sc_conv_var['estado'] = "estado_";
      $this->sc_conv_var['id_portafolio'] = "id_portafolio_";
      $this->sc_conv_var['convenio'] = "convenio_";
      $this->sc_conv_var['remision'] = "remision_";
      $this->sc_conv_var['np_inicio_curso'] = "np_inicio_curso_";
      $this->sc_conv_var['np_episodios'] = "np_episodios_";
      $this->sc_conv_var['np_factores'] = "np_factores_";
      $this->sc_conv_var['np_personalidad'] = "np_personalidad_";
      $this->sc_conv_var['np_filosofia'] = "np_filosofia_";
      $this->sc_conv_var['nombre_responsable'] = "nombre_responsable_";
      $this->sc_conv_var['tel_responsable'] = "tel_responsable_";
      $this->sc_conv_var['parentesco_resp'] = "parentesco_resp_";
      $this->sc_conv_var['tipo_usuario'] = "tipo_usuario_";
      $this->sc_conv_var['numero_autorizacion'] = "numero_autorizacion_";
      $this->sc_conv_var['cobertura_plan_beneficios'] = "cobertura_plan_beneficios_";
      $this->sc_conv_var['numero_contrato'] = "numero_contrato_";
      $this->sc_conv_var['numero_poliza'] = "numero_poliza_";
      $this->sc_conv_var['modalidad_servicios'] = "modalidad_servicios_";
      $this->sc_conv_var['grupo_servicios'] = "grupo_servicios_";
      $this->sc_conv_var['codigo_servicios'] = "codigo_servicios_";
      $this->sc_conv_var['medico'] = "medico_";
      $this->sc_conv_var['paciente'] = "paciente_";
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
      if (isset($this->consultas_rips) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['consultas_rips'] = $this->consultas_rips;
      }
      if (isset($_POST["consultas_rips"]) && isset($this->consultas_rips)) 
      {
          $_SESSION['consultas_rips'] = $this->consultas_rips;
      }
      if (isset($_GET["consultas_rips"]) && isset($this->consultas_rips)) 
      {
          $_SESSION['consultas_rips'] = $this->consultas_rips;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['embutida_parms']);
      } 
      if (isset($this->nmgp_parms) && !empty($this->nmgp_parms)) 
      { 
          if (isset($_SESSION['nm_aba_bg_color'])) 
          { 
              unset($_SESSION['nm_aba_bg_color']);
          }   
          $this->NM_where_filter = "";
          $tem_where_parms       = false;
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
                 nm_limpa_str_gs_form_auditoria_consultas($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_consulta_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id_consulta = " . $this->id_consulta_;
                     $this->has_where_params = true;
                     $tem_where_parms        = true;
                 }
                 elseif ($cadapar[0] == "NM_where_filter")
                 {
                     $this->has_where_params = false;
                     $tem_where_parms        = false;
                 }
             }
             $ix++;
          }
          if (isset($this->consultas_rips)) 
          {
              $_SESSION['consultas_rips'] = $this->consultas_rips;
          }
          if ($tem_where_parms)
          {
              $this->NM_where_filter .= ")";
          }
          elseif (empty($this->NM_where_filter))
          {
              unset($this->NM_where_filter);
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->consultas_rips)) 
          {
              $_SESSION['consultas_rips'] = $this->consultas_rips;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['nm_run_menu'] = 1;
      } 
      if (($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao) || (isset($this->nmgp_opcao) && $this->nmgp_opcao == "igual"))
      { }
      else
      {
          $aDtParts = explode(' ', $this->fecha_);
          $this->fecha_      = $aDtParts[0];
          $this->fecha__hora = $aDtParts[1];
          for ($ix = 1; $ix <= $GLOBALS["sc_contr_vert"]; $ix++)
          {
              $aDtParts = explode(' ', $GLOBALS["fecha_" . $ix]);
              $GLOBALS["fecha_" . $ix]      = $aDtParts[0];
              $GLOBALS["fecha__hora" . $ix] = $aDtParts[1];
          }
      }
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_form_auditoria_consultas_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_form_auditoria_consultas']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_auditoria_consultas']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_auditoria_consultas'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_auditoria_consultas']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_auditoria_consultas']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_form_auditoria_consultas') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_auditoria_consultas']['label'] = "Auditoria de consultas";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_form_auditoria_consultas")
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
      $this->Ini->Img_status_ok       = "" == trim($str_img_status_ok_mult)   ? ""     : $str_img_status_ok_mult;
      $this->Ini->Img_status_err      = "" == trim($str_img_status_err_mult)  ? ""     : $str_img_status_err_mult;
      $this->Ini->Css_status          = "scFormInputErrorMult";
      $this->Ini->Css_status_pwd_box  = "scFormInputErrorMultPwdBox";
      $this->Ini->Css_status_pwd_text = "scFormInputErrorMultPwdText";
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



      $_SESSION['scriptcase']['error_icon']['gs_form_auditoria_consultas']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_form_auditoria_consultas'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "off";
      if ('total' == $this->form_paginacao)
      {
          $this->nmgp_botoes['first']   = "off";
          $this->nmgp_botoes['back']    = "off";
          $this->nmgp_botoes['forward'] = "off";
          $this->nmgp_botoes['last']    = "off";
          $this->nmgp_botoes['navpage'] = "off";
          $this->nmgp_botoes['goto']    = "off";
          $this->nmgp_botoes['qtline']  = "off";
          $this->nmgp_botoes['summary'] = "on";
      }
      else
      {
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "on";
      $this->nmgp_botoes['goto'] = "on";
      $this->nmgp_botoes['qtline'] = "on";
      $this->nmgp_botoes['reload'] = "off";
      }
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_orig'] = " where cita IN (" . $_SESSION['consultas_rips'] . ")";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_pesq'] = " where cita IN (" . $_SESSION['consultas_rips'] . ")";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_auditoria_consultas']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_auditoria_consultas'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_auditoria_consultas'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_form_auditoria_consultas", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'gs_form_auditoria_consultas/gs_form_auditoria_consultas_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'gs_form_auditoria_consultas_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'gs_form_auditoria_consultas_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_form_auditoria_consultas_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_form_auditoria_consultas/gs_form_auditoria_consultas_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_form_auditoria_consultas_erro.class.php"); 
      }
      $this->Erro      = new gs_form_auditoria_consultas_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao']))
         { 
             if ($this->id_consulta_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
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
      $_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'on';
  ?>
<script>
	console.log("Aplicación SC: <?php echo $_SERVER['SCRIPT_NAME'] ?>");

	$(document).ready(function(){
		if($("#bc").attr("show_bc")=="--"){
			$("#bc").hide();
		}

	});
</script>
<?php

$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off'; 
      }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- convenio_
      $this->field_config['convenio_']               = array();
      $this->field_config['convenio_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['convenio_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['convenio_']['symbol_dec'] = '';
      $this->field_config['convenio_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['convenio_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_
      $this->field_config['fecha_']                 = array();
      $this->field_config['fecha_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_');
      //-- id_portafolio_
      $this->field_config['id_portafolio_']               = array();
      $this->field_config['id_portafolio_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_portafolio_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_portafolio_']['symbol_dec'] = '';
      $this->field_config['id_portafolio_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_portafolio_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_consulta_
      $this->field_config['id_consulta_']               = array();
      $this->field_config['id_consulta_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_consulta_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_consulta_']['symbol_dec'] = '';
      $this->field_config['id_consulta_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_consulta_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cita_
      $this->field_config['cita_']               = array();
      $this->field_config['cita_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cita_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cita_']['symbol_dec'] = '';
      $this->field_config['cita_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cita_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consulta_
      $this->field_config['consulta_']               = array();
      $this->field_config['consulta_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consulta_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consulta_']['symbol_dec'] = '';
      $this->field_config['consulta_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consulta_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- control_
      $this->field_config['control_']               = array();
      $this->field_config['control_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['control_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['control_']['symbol_dec'] = '';
      $this->field_config['control_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['control_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- departamento_
      $this->field_config['departamento_']               = array();
      $this->field_config['departamento_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['departamento_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['departamento_']['symbol_dec'] = '';
      $this->field_config['departamento_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['departamento_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ciudad_
      $this->field_config['ciudad_']               = array();
      $this->field_config['ciudad_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ciudad_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ciudad_']['symbol_dec'] = '';
      $this->field_config['ciudad_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ciudad_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- responsable_ac_
      $this->field_config['responsable_ac_']               = array();
      $this->field_config['responsable_ac_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['responsable_ac_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['responsable_ac_']['symbol_dec'] = '';
      $this->field_config['responsable_ac_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['responsable_ac_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- temperatura_
      $this->field_config['temperatura_']               = array();
      $this->field_config['temperatura_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['temperatura_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['temperatura_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['temperatura_']['symbol_mon'] = '';
      $this->field_config['temperatura_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['temperatura_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- presion_sistolica_
      $this->field_config['presion_sistolica_']               = array();
      $this->field_config['presion_sistolica_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['presion_sistolica_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['presion_sistolica_']['symbol_dec'] = '';
      $this->field_config['presion_sistolica_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['presion_sistolica_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- presion_diastolica_
      $this->field_config['presion_diastolica_']               = array();
      $this->field_config['presion_diastolica_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['presion_diastolica_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['presion_diastolica_']['symbol_dec'] = '';
      $this->field_config['presion_diastolica_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['presion_diastolica_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- saturometria_
      $this->field_config['saturometria_']               = array();
      $this->field_config['saturometria_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['saturometria_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['saturometria_']['symbol_dec'] = '';
      $this->field_config['saturometria_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['saturometria_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- frec_respiratoria_
      $this->field_config['frec_respiratoria_']               = array();
      $this->field_config['frec_respiratoria_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['frec_respiratoria_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['frec_respiratoria_']['symbol_dec'] = '';
      $this->field_config['frec_respiratoria_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['frec_respiratoria_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- frec_cardiaca_
      $this->field_config['frec_cardiaca_']               = array();
      $this->field_config['frec_cardiaca_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['frec_cardiaca_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['frec_cardiaca_']['symbol_dec'] = '';
      $this->field_config['frec_cardiaca_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['frec_cardiaca_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- talla_
      $this->field_config['talla_']               = array();
      $this->field_config['talla_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['talla_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['talla_']['symbol_dec'] = '';
      $this->field_config['talla_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['talla_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- peso_
      $this->field_config['peso_']               = array();
      $this->field_config['peso_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['peso_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['peso_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['peso_']['symbol_mon'] = '';
      $this->field_config['peso_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['peso_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- imc_
      $this->field_config['imc_']               = array();
      $this->field_config['imc_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['imc_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['imc_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['imc_']['symbol_mon'] = '';
      $this->field_config['imc_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['imc_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dias_incapacidad_
      $this->field_config['dias_incapacidad_']               = array();
      $this->field_config['dias_incapacidad_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_incapacidad_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_incapacidad_']['symbol_dec'] = '';
      $this->field_config['dias_incapacidad_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_incapacidad_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_incap_
      $this->field_config['fecha_incap_']                 = array();
      $this->field_config['fecha_incap_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_incap_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_incap_']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_incap_');
      //-- telemedicina_
      $this->field_config['telemedicina_']               = array();
      $this->field_config['telemedicina_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['telemedicina_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['telemedicina_']['symbol_dec'] = '';
      $this->field_config['telemedicina_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['telemedicina_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado_
      $this->field_config['estado_']               = array();
      $this->field_config['estado_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado_']['symbol_dec'] = '';
      $this->field_config['estado_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- remision_
      $this->field_config['remision_']               = array();
      $this->field_config['remision_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['remision_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['remision_']['symbol_dec'] = '';
      $this->field_config['remision_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['remision_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Gera_log_access'] = false;
      }
      if ($this->nmgp_opcao == "change_qtd_line")
      {
          $this->NM_btn_navega = "N";
          if (strtolower($this->nmgp_max_line) == "all")
          {
              $this->nmgp_opcao = "inicio";
              $this->form_paginacao = "total";
          }
          else
          {
              $this->nmgp_opcao = "igual";
              $this->form_paginacao = "parcial";
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg'] = $this->nmgp_max_line;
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

      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opc_edit'] = true;  
      $this->SC_log_arr_vert = array();
      $sc_contr_vert = (isset($GLOBALS["sc_contr_vert"])) ? $GLOBALS["sc_contr_vert"] : "";
      $sc_seq_vert   = 1; 
      $sc_opc_salva  = $this->nmgp_opcao; 
      $sc_todas_Crit = "";
      $sc_check_excl = array(); 
      $sc_check_incl = array(); 
      if (isset($GLOBALS["sc_check_vert"]) && is_array($GLOBALS["sc_check_vert"])) 
      { 
          if ($this->nmgp_opcao == "incluir" || ($this->nmgp_opcao == "recarga" && $this->nmgp_opc_ant == "novo"))
          {
              $sc_check_incl = $GLOBALS["sc_check_vert"]; 
          }
          elseif ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir" || $this->nmgp_opcao == "recarga")
          {
              $sc_check_excl = $GLOBALS["sc_check_vert"]; 
          }
      } 
      elseif ($this->nmgp_opcao == 'incluir' && isset($_POST['upload_file_row']) && '' != $_POST['upload_file_row'])
      {
          $sc_check_incl = array($_POST['upload_file_row']);
      }
      if (empty($this->nmgp_opcao)) 
      { 
          $this->nmgp_opcao = "inicio";
      } 
      if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "novo";
         $this->nm_select_banco();
         $this->nm_gera_html();
         $this->NM_ajax_info['newline'] = NM_utf8_urldecode($this->New_Line);
         $this->NM_close_db();
         gs_form_auditoria_consultas_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_converte_datas();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         gs_form_auditoria_consultas_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->finalidad_consulta_)) { $this->nm_limpa_alfa($this->finalidad_consulta_); }
         if (isset($this->causa_externa_)) { $this->nm_limpa_alfa($this->causa_externa_); }
         if (isset($this->id_portafolio_)) { $this->nm_limpa_alfa($this->id_portafolio_); }
         if (isset($this->convenio_)) { $this->nm_limpa_alfa($this->convenio_); }
         if (isset($this->tipo_usuario_)) { $this->nm_limpa_alfa($this->tipo_usuario_); }
         if (isset($this->numero_autorizacion_)) { $this->nm_limpa_alfa($this->numero_autorizacion_); }
         if (isset($this->cobertura_plan_beneficios_)) { $this->nm_limpa_alfa($this->cobertura_plan_beneficios_); }
         if (isset($this->numero_contrato_)) { $this->nm_limpa_alfa($this->numero_contrato_); }
         if (isset($this->numero_poliza_)) { $this->nm_limpa_alfa($this->numero_poliza_); }
         if (isset($this->modalidad_servicios_)) { $this->nm_limpa_alfa($this->modalidad_servicios_); }
         if (isset($this->grupo_servicios_)) { $this->nm_limpa_alfa($this->grupo_servicios_); }
         if (isset($this->codigo_servicios_)) { $this->nm_limpa_alfa($this->codigo_servicios_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert];
             $this->id_consulta_ = $this->nmgp_dados_form['id_consulta_']; 
             $this->cita_ = $this->nmgp_dados_form['cita_']; 
             $this->consulta_ = $this->nmgp_dados_form['consulta_']; 
             $this->control_ = $this->nmgp_dados_form['control_']; 
             $this->departamento_ = $this->nmgp_dados_form['departamento_']; 
             $this->ciudad_ = $this->nmgp_dados_form['ciudad_']; 
             $this->nombre_ac_ = $this->nmgp_dados_form['nombre_ac_']; 
             $this->parentesco_ac_ = $this->nmgp_dados_form['parentesco_ac_']; 
             $this->responsable_ac_ = $this->nmgp_dados_form['responsable_ac_']; 
             $this->telefono_ac_ = $this->nmgp_dados_form['telefono_ac_']; 
             $this->codigo_consulta_ = $this->nmgp_dados_form['codigo_consulta_']; 
             $this->edad_ = $this->nmgp_dados_form['edad_']; 
             $this->motivo_consulta_ = $this->nmgp_dados_form['motivo_consulta_']; 
             $this->enf_actual_ = $this->nmgp_dados_form['enf_actual_']; 
             $this->origen_enfermedad_ = $this->nmgp_dados_form['origen_enfermedad_']; 
             $this->lab_tipo_consulta_ = $this->nmgp_dados_form['lab_tipo_consulta_']; 
             $this->lab_aptitud_especifica_ = $this->nmgp_dados_form['lab_aptitud_especifica_']; 
             $this->lab_empresa_ = $this->nmgp_dados_form['lab_empresa_']; 
             $this->lab_cargo_ = $this->nmgp_dados_form['lab_cargo_']; 
             $this->lab_paraclinicos_ = $this->nmgp_dados_form['lab_paraclinicos_']; 
             $this->temperatura_ = $this->nmgp_dados_form['temperatura_']; 
             $this->presion_sistolica_ = $this->nmgp_dados_form['presion_sistolica_']; 
             $this->presion_diastolica_ = $this->nmgp_dados_form['presion_diastolica_']; 
             $this->saturometria_ = $this->nmgp_dados_form['saturometria_']; 
             $this->frec_respiratoria_ = $this->nmgp_dados_form['frec_respiratoria_']; 
             $this->frec_cardiaca_ = $this->nmgp_dados_form['frec_cardiaca_']; 
             $this->talla_ = $this->nmgp_dados_form['talla_']; 
             $this->peso_ = $this->nmgp_dados_form['peso_']; 
             $this->imc_ = $this->nmgp_dados_form['imc_']; 
             $this->hallazgos_ = $this->nmgp_dados_form['hallazgos_']; 
             $this->sist_osteo_ = $this->nmgp_dados_form['sist_osteo_']; 
             $this->sist_neuro_ = $this->nmgp_dados_form['sist_neuro_']; 
             $this->sist_respiratorio_ = $this->nmgp_dados_form['sist_respiratorio_']; 
             $this->sist_gastro_ = $this->nmgp_dados_form['sist_gastro_']; 
             $this->sist_cardio_ = $this->nmgp_dados_form['sist_cardio_']; 
             $this->sist_endo_ = $this->nmgp_dados_form['sist_endo_']; 
             $this->sist_hema_ = $this->nmgp_dados_form['sist_hema_']; 
             $this->sist_renal_ = $this->nmgp_dados_form['sist_renal_']; 
             $this->sist_otros_ = $this->nmgp_dados_form['sist_otros_']; 
             $this->analisis_ = $this->nmgp_dados_form['analisis_']; 
             $this->recomendaciones_ = $this->nmgp_dados_form['recomendaciones_']; 
             $this->dias_incapacidad_ = $this->nmgp_dados_form['dias_incapacidad_']; 
             $this->fecha_incap_ = $this->nmgp_dados_form['fecha_incap_']; 
             $this->telemedicina_ = $this->nmgp_dados_form['telemedicina_']; 
             $this->estado_ = $this->nmgp_dados_form['estado_']; 
             $this->remision_ = $this->nmgp_dados_form['remision_']; 
             $this->np_inicio_curso_ = $this->nmgp_dados_form['np_inicio_curso_']; 
             $this->np_episodios_ = $this->nmgp_dados_form['np_episodios_']; 
             $this->np_factores_ = $this->nmgp_dados_form['np_factores_']; 
             $this->np_personalidad_ = $this->nmgp_dados_form['np_personalidad_']; 
             $this->np_filosofia_ = $this->nmgp_dados_form['np_filosofia_']; 
             $this->nombre_responsable_ = $this->nmgp_dados_form['nombre_responsable_']; 
             $this->tel_responsable_ = $this->nmgp_dados_form['tel_responsable_']; 
             $this->parentesco_resp_ = $this->nmgp_dados_form['parentesco_resp_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas']))
                  {
                      $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'][] = $this->Campos_Mens_erro;
                  }
              }
         }
         else
         {
             if ($this->SC_log_atv)
             {
                 $this->SC_log_arr_vert[] = $this->SC_log_arr;
                 $this->SC_log_atv = false;
             }
             $this->NM_commit_db();
         }
         if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz'] == "ok")
          {
              if ($this->sc_teve_alt && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
              if ($this->sc_teve_excl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
         }
         $this->NM_close_db();
		if ('alterar' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmu']);
		}
		if ('incluir' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmi']);
		}
		if ('excluir' == $this->NM_ajax_info['param']['nmgp_opcao'] && 'ERROR' != $this->NM_ajax_info['result']) {
			$this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmd']);
		}
         gs_form_auditoria_consultas_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_convenio_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'convenio_');
          }
          if ('validate_fecha_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_');
          }
          if ('validate_numero_autorizacion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_autorizacion_');
          }
          if ('validate_id_portafolio_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_portafolio_');
          }
          if ('validate_modalidad_servicios_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'modalidad_servicios_');
          }
          if ('validate_grupo_servicios_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'grupo_servicios_');
          }
          if ('validate_codigo_servicios_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codigo_servicios_');
          }
          if ('validate_finalidad_consulta_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'finalidad_consulta_');
          }
          if ('validate_causa_externa_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'causa_externa_');
          }
          if ('validate_tipo_usuario_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_usuario_');
          }
          if ('validate_cobertura_plan_beneficios_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cobertura_plan_beneficios_');
          }
          if ('validate_numero_contrato_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_contrato_');
          }
          if ('validate_numero_poliza_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_poliza_');
          }
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_id_portafolio_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_id_portafolio_')))
          {
              if (isset($_GET['term'])) {
                  $this->id_portafolio_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->id_portafolio_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_portafolio_");

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE nombre LIKE '%" . substr($this->Db->qstr($this->id_portafolio_), 1, -1) . "%' ORDER BY nombre";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'][] = $rs->fields[0];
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
                      $aResponse[] = array('text' => $sLkpValue, 'id' => $sLkpIndex);
                  }
              }
              $oJson = new Services_JSON();
              echo $oJson->encode(array('results' => $aResponse));
              exit;
          }
          if ('autocomp_convenio_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_convenio_')))
          {
              if (isset($_GET['term'])) {
                  $this->convenio_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->convenio_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("convenio_");

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE (grupo_sanguineo_gs = 0) AND razon_social LIKE '%" . substr($this->Db->qstr($this->convenio_), 1, -1) . "%' ORDER BY razon_social";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'][] = $rs->fields[0];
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
                      $aResponse[] = array('text' => $sLkpValue, 'id' => $sLkpIndex);
                  }
              }
              $oJson = new Services_JSON();
              echo $oJson->encode(array('results' => $aResponse));
              exit;
          }
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->medico_ = $GLOBALS["medico_" . $sc_seq_vert]; 
         $this->paciente_ = $GLOBALS["paciente_" . $sc_seq_vert]; 
         $this->convenio_ = $GLOBALS["convenio_" . $sc_seq_vert]; 
         $this->fecha_ = $GLOBALS["fecha_" . $sc_seq_vert]; 
         $this->fecha__hora = $GLOBALS["fecha__hora" . $sc_seq_vert]; 
         $this->numero_autorizacion_ = $GLOBALS["numero_autorizacion_" . $sc_seq_vert]; 
         $this->id_portafolio_ = $GLOBALS["id_portafolio_" . $sc_seq_vert]; 
         $this->modalidad_servicios_ = $GLOBALS["modalidad_servicios_" . $sc_seq_vert]; 
         $this->grupo_servicios_ = $GLOBALS["grupo_servicios_" . $sc_seq_vert]; 
         $this->codigo_servicios_ = $GLOBALS["codigo_servicios_" . $sc_seq_vert]; 
         $this->finalidad_consulta_ = $GLOBALS["finalidad_consulta_" . $sc_seq_vert]; 
         $this->causa_externa_ = $GLOBALS["causa_externa_" . $sc_seq_vert]; 
         $this->tipo_usuario_ = $GLOBALS["tipo_usuario_" . $sc_seq_vert]; 
         $this->cobertura_plan_beneficios_ = $GLOBALS["cobertura_plan_beneficios_" . $sc_seq_vert]; 
         $this->numero_contrato_ = $GLOBALS["numero_contrato_" . $sc_seq_vert]; 
         $this->numero_poliza_ = $GLOBALS["numero_poliza_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert];
             $this->id_consulta_ = $this->nmgp_dados_form['id_consulta_']; 
             $this->cita_ = $this->nmgp_dados_form['cita_']; 
             $this->consulta_ = $this->nmgp_dados_form['consulta_']; 
             $this->control_ = $this->nmgp_dados_form['control_']; 
             $this->departamento_ = $this->nmgp_dados_form['departamento_']; 
             $this->ciudad_ = $this->nmgp_dados_form['ciudad_']; 
             $this->nombre_ac_ = $this->nmgp_dados_form['nombre_ac_']; 
             $this->parentesco_ac_ = $this->nmgp_dados_form['parentesco_ac_']; 
             $this->responsable_ac_ = $this->nmgp_dados_form['responsable_ac_']; 
             $this->telefono_ac_ = $this->nmgp_dados_form['telefono_ac_']; 
             $this->codigo_consulta_ = $this->nmgp_dados_form['codigo_consulta_']; 
             $this->edad_ = $this->nmgp_dados_form['edad_']; 
             $this->motivo_consulta_ = $this->nmgp_dados_form['motivo_consulta_']; 
             $this->enf_actual_ = $this->nmgp_dados_form['enf_actual_']; 
             $this->origen_enfermedad_ = $this->nmgp_dados_form['origen_enfermedad_']; 
             $this->lab_tipo_consulta_ = $this->nmgp_dados_form['lab_tipo_consulta_']; 
             $this->lab_aptitud_especifica_ = $this->nmgp_dados_form['lab_aptitud_especifica_']; 
             $this->lab_empresa_ = $this->nmgp_dados_form['lab_empresa_']; 
             $this->lab_cargo_ = $this->nmgp_dados_form['lab_cargo_']; 
             $this->lab_paraclinicos_ = $this->nmgp_dados_form['lab_paraclinicos_']; 
             $this->temperatura_ = $this->nmgp_dados_form['temperatura_']; 
             $this->presion_sistolica_ = $this->nmgp_dados_form['presion_sistolica_']; 
             $this->presion_diastolica_ = $this->nmgp_dados_form['presion_diastolica_']; 
             $this->saturometria_ = $this->nmgp_dados_form['saturometria_']; 
             $this->frec_respiratoria_ = $this->nmgp_dados_form['frec_respiratoria_']; 
             $this->frec_cardiaca_ = $this->nmgp_dados_form['frec_cardiaca_']; 
             $this->talla_ = $this->nmgp_dados_form['talla_']; 
             $this->peso_ = $this->nmgp_dados_form['peso_']; 
             $this->imc_ = $this->nmgp_dados_form['imc_']; 
             $this->hallazgos_ = $this->nmgp_dados_form['hallazgos_']; 
             $this->sist_osteo_ = $this->nmgp_dados_form['sist_osteo_']; 
             $this->sist_neuro_ = $this->nmgp_dados_form['sist_neuro_']; 
             $this->sist_respiratorio_ = $this->nmgp_dados_form['sist_respiratorio_']; 
             $this->sist_gastro_ = $this->nmgp_dados_form['sist_gastro_']; 
             $this->sist_cardio_ = $this->nmgp_dados_form['sist_cardio_']; 
             $this->sist_endo_ = $this->nmgp_dados_form['sist_endo_']; 
             $this->sist_hema_ = $this->nmgp_dados_form['sist_hema_']; 
             $this->sist_renal_ = $this->nmgp_dados_form['sist_renal_']; 
             $this->sist_otros_ = $this->nmgp_dados_form['sist_otros_']; 
             $this->analisis_ = $this->nmgp_dados_form['analisis_']; 
             $this->recomendaciones_ = $this->nmgp_dados_form['recomendaciones_']; 
             $this->dias_incapacidad_ = $this->nmgp_dados_form['dias_incapacidad_']; 
             $this->fecha_incap_ = $this->nmgp_dados_form['fecha_incap_']; 
             $this->telemedicina_ = $this->nmgp_dados_form['telemedicina_']; 
             $this->estado_ = $this->nmgp_dados_form['estado_']; 
             $this->remision_ = $this->nmgp_dados_form['remision_']; 
             $this->np_inicio_curso_ = $this->nmgp_dados_form['np_inicio_curso_']; 
             $this->np_episodios_ = $this->nmgp_dados_form['np_episodios_']; 
             $this->np_factores_ = $this->nmgp_dados_form['np_factores_']; 
             $this->np_personalidad_ = $this->nmgp_dados_form['np_personalidad_']; 
             $this->np_filosofia_ = $this->nmgp_dados_form['np_filosofia_']; 
             $this->nombre_responsable_ = $this->nmgp_dados_form['nombre_responsable_']; 
             $this->tel_responsable_ = $this->nmgp_dados_form['tel_responsable_']; 
             $this->parentesco_resp_ = $this->nmgp_dados_form['parentesco_resp_']; 
         }
         if (isset($this->finalidad_consulta_)) { $this->nm_limpa_alfa($this->finalidad_consulta_); }
         if (isset($this->causa_externa_)) { $this->nm_limpa_alfa($this->causa_externa_); }
         if (isset($this->id_portafolio_)) { $this->nm_limpa_alfa($this->id_portafolio_); }
         if (isset($this->convenio_)) { $this->nm_limpa_alfa($this->convenio_); }
         if (isset($this->tipo_usuario_)) { $this->nm_limpa_alfa($this->tipo_usuario_); }
         if (isset($this->numero_autorizacion_)) { $this->nm_limpa_alfa($this->numero_autorizacion_); }
         if (isset($this->cobertura_plan_beneficios_)) { $this->nm_limpa_alfa($this->cobertura_plan_beneficios_); }
         if (isset($this->numero_contrato_)) { $this->nm_limpa_alfa($this->numero_contrato_); }
         if (isset($this->numero_poliza_)) { $this->nm_limpa_alfa($this->numero_poliza_); }
         if (isset($this->modalidad_servicios_)) { $this->nm_limpa_alfa($this->modalidad_servicios_); }
         if (isset($this->grupo_servicios_)) { $this->nm_limpa_alfa($this->grupo_servicios_); }
         if (isset($this->codigo_servicios_)) { $this->nm_limpa_alfa($this->codigo_servicios_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_disabled'] = array();
             $this->controle_form_vert(); 
             $this->nmgp_opcao = $sc_opc_salva; 
             if ($this->nmgp_opcao != "recarga"  && $this->nmgp_opcao != "muda_form" && ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != ""))
             {
                 $sc_todas_Crit .= (!empty($sc_todas_Crit)) ? "<br>" : ""; 
                 $sc_todas_Crit .= "<B>" . $this->Ini->Nm_lang['lang_errm_line'] . $sc_seq_vert . "</B>: "; 
                 $sc_todas_Crit .= $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
                 $this->Campos_Mens_erro = ""; 
             }
             elseif ($this->SC_log_atv)
             {
                 $this->SC_log_arr_vert[] = $this->SC_log_arr;
                 $this->SC_log_atv = false;
             }
             if ($this->nmgp_opcao != "recarga") 
             {
                $this->nm_guardar_campos();
                $this->nm_formatar_campos();
             }
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['medico_'] =  $this->medico_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['paciente_'] =  $this->paciente_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['convenio_'] =  $this->convenio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha__hora'] =  $this->fecha__hora; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_autorizacion_'] =  $this->numero_autorizacion_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_portafolio_'] =  $this->id_portafolio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['modalidad_servicios_'] =  $this->modalidad_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['grupo_servicios_'] =  $this->grupo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_servicios_'] =  $this->codigo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['finalidad_consulta_'] =  $this->finalidad_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['causa_externa_'] =  $this->causa_externa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tipo_usuario_'] =  $this->tipo_usuario_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cobertura_plan_beneficios_'] =  $this->cobertura_plan_beneficios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_contrato_'] =  $this->numero_contrato_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_poliza_'] =  $this->numero_poliza_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_consulta_'] =  $this->id_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cita_'] =  $this->cita_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['consulta_'] =  $this->consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['control_'] =  $this->control_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['departamento_'] =  $this->departamento_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['ciudad_'] =  $this->ciudad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_ac_'] =  $this->nombre_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_ac_'] =  $this->parentesco_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['responsable_ac_'] =  $this->responsable_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telefono_ac_'] =  $this->telefono_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_consulta_'] =  $this->codigo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['edad_'] =  $this->edad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['motivo_consulta_'] =  $this->motivo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['enf_actual_'] =  $this->enf_actual_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['origen_enfermedad_'] =  $this->origen_enfermedad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_tipo_consulta_'] =  $this->lab_tipo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_aptitud_especifica_'] =  $this->lab_aptitud_especifica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_empresa_'] =  $this->lab_empresa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_cargo_'] =  $this->lab_cargo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_paraclinicos_'] =  $this->lab_paraclinicos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['temperatura_'] =  $this->temperatura_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_sistolica_'] =  $this->presion_sistolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_diastolica_'] =  $this->presion_diastolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['saturometria_'] =  $this->saturometria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_respiratoria_'] =  $this->frec_respiratoria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_cardiaca_'] =  $this->frec_cardiaca_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['talla_'] =  $this->talla_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['peso_'] =  $this->peso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['imc_'] =  $this->imc_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['hallazgos_'] =  $this->hallazgos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_osteo_'] =  $this->sist_osteo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_neuro_'] =  $this->sist_neuro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_respiratorio_'] =  $this->sist_respiratorio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_gastro_'] =  $this->sist_gastro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_cardio_'] =  $this->sist_cardio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_endo_'] =  $this->sist_endo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_hema_'] =  $this->sist_hema_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_renal_'] =  $this->sist_renal_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_otros_'] =  $this->sist_otros_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['analisis_'] =  $this->analisis_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['recomendaciones_'] =  $this->recomendaciones_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['dias_incapacidad_'] =  $this->dias_incapacidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_incap_'] =  $this->fecha_incap_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telemedicina_'] =  $this->telemedicina_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['remision_'] =  $this->remision_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_inicio_curso_'] =  $this->np_inicio_curso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_episodios_'] =  $this->np_episodios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_factores_'] =  $this->np_factores_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_personalidad_'] =  $this->np_personalidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_filosofia_'] =  $this->np_filosofia_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_responsable_'] =  $this->nombre_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tel_responsable_'] =  $this->tel_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_resp_'] =  $this->parentesco_resp_; 
         }
         $sc_seq_vert++; 
      } 
      if (!empty($sc_todas_Crit)) 
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $sc_todas_Crit); 
          if ($this->nmgp_opcao == "incluir")
          { 
              $this->nmgp_opcao = "novo"; 
          }
      } 
      elseif ($this->nmgp_opcao == "incluir")
      { 
          $this->nmgp_opcao = "novo"; 
      }
      if ($this->nmgp_opcao == 'incluir' && isset($_POST['upload_file_row']) && '' != $_POST['upload_file_row'])
      {
          $this->nmgp_opcao = 'igual';
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form") 
      { 
          if ($this->sc_teve_incl) 
          { 
              $this->sc_after_all_insert = true;
          }
          if ($this->sc_teve_alt) 
          { 
              $this->sc_after_all_update = true;
          }
          if ($this->sc_teve_excl) 
          { 
              $this->sc_after_all_delete = true;
          }
          if (empty($sc_todas_Crit)) 
          { 
              $this->NM_commit_db(); 
              $this->nm_select_banco();
              $sc_check_excl = array(); 
          } 
          else
          { 
              $this->NM_rollback_db(); 
          } 
      } 
      if ($this->nmgp_opcao == "recarga") 
      { 
          $this->NM_gera_nav_page(); 
      } 
      if ($this->NM_ajax_flag && ('navigate_form' == $this->NM_ajax_opcao || !empty($this->nmgp_refresh_fields)))
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          $this->NM_close_db();
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_gs_form_auditoria_consultas);
          $this->NM_ajax_info['fldList']['id_consulta_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_consulta_']);
          $this->NM_close_db();
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz'] == "ok")
          {
              if ($this->sc_teve_alt && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
              if ($this->sc_teve_excl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
      }
      $this->nm_todas_criticas = $sc_todas_Crit;
      $this->nm_gera_html();
      $this->NM_close_db(); 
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
   function controle_form_vert()
   {
     global $nm_opc_lookup,$Campos_Crit, $Campos_Falta, $Campos_Erros, 
            $glo_senha_protect, $nm_apl_dependente, $nm_form_submit;

//
//-----> 
//
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['inline_form_seq'] = $this->sc_seq_row;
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
              gs_form_auditoria_consultas_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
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
   }
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_form_auditoria_consultas.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Auditoria de consultas") ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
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
<form name="Fdown" method="get" action="gs_form_auditoria_consultas_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_form_auditoria_consultas"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="./" target="_self" style="display: none"> 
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
       foreach ($this->SC_log_arr_vert as $this->SC_log_arr)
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_auditoria_consultas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_form_auditoria_consultas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_auditoria_consultas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_form_auditoria_consultas_pack_ajax_response();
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
           case 'medico_':
               return "Médico";
               break;
           case 'paciente_':
               return "Paciente";
               break;
           case 'convenio_':
               return "Convenio";
               break;
           case 'fecha_':
               return "Fecha";
               break;
           case 'numero_autorizacion_':
               return "Numero Autorizacion";
               break;
           case 'id_portafolio_':
               return "Servicio";
               break;
           case 'modalidad_servicios_':
               return "Modalidad Servicios";
               break;
           case 'grupo_servicios_':
               return "Grupo Servicios";
               break;
           case 'codigo_servicios_':
               return "Codigo Servicios";
               break;
           case 'finalidad_consulta_':
               return "Finalidad Consulta";
               break;
           case 'causa_externa_':
               return "Causa Externa";
               break;
           case 'tipo_usuario_':
               return "Tipo Usuario";
               break;
           case 'cobertura_plan_beneficios_':
               return "Cobertura Plan Beneficios";
               break;
           case 'numero_contrato_':
               return "Numero Contrato";
               break;
           case 'numero_poliza_':
               return "Numero Poliza";
               break;
           case 'id_consulta_':
               return "Id Consulta";
               break;
           case 'cita_':
               return "Cita";
               break;
           case 'consulta_':
               return "Consulta";
               break;
           case 'control_':
               return "Control";
               break;
           case 'departamento_':
               return "Departamento";
               break;
           case 'ciudad_':
               return "Ciudad";
               break;
           case 'nombre_ac_':
               return "Nombre Ac";
               break;
           case 'parentesco_ac_':
               return "Parentesco Ac";
               break;
           case 'responsable_ac_':
               return "Responsable Ac";
               break;
           case 'telefono_ac_':
               return "Telefono Ac";
               break;
           case 'codigo_consulta_':
               return "Codigo Consulta";
               break;
           case 'edad_':
               return "Edad";
               break;
           case 'motivo_consulta_':
               return "Motivo Consulta";
               break;
           case 'enf_actual_':
               return "Enf Actual";
               break;
           case 'origen_enfermedad_':
               return "Origen Enfermedad";
               break;
           case 'lab_tipo_consulta_':
               return "Lab Tipo Consulta";
               break;
           case 'lab_aptitud_especifica_':
               return "Lab Aptitud Especifica";
               break;
           case 'lab_empresa_':
               return "Empresa";
               break;
           case 'lab_cargo_':
               return "Cargo";
               break;
           case 'lab_paraclinicos_':
               return "Lab Paraclinicos";
               break;
           case 'temperatura_':
               return "Temperatura";
               break;
           case 'presion_sistolica_':
               return "Presion Sistolica";
               break;
           case 'presion_diastolica_':
               return "Presion Diastolica";
               break;
           case 'saturometria_':
               return "Saturometria";
               break;
           case 'frec_respiratoria_':
               return "Frec Respiratoria";
               break;
           case 'frec_cardiaca_':
               return "Frec Cardiaca";
               break;
           case 'talla_':
               return "Talla";
               break;
           case 'peso_':
               return "Peso";
               break;
           case 'imc_':
               return "Imc";
               break;
           case 'hallazgos_':
               return "Hallazgos";
               break;
           case 'sist_osteo_':
               return "Sist Osteo";
               break;
           case 'sist_neuro_':
               return "Sist Neuro";
               break;
           case 'sist_respiratorio_':
               return "Sist Respiratorio";
               break;
           case 'sist_gastro_':
               return "Sist Gastro";
               break;
           case 'sist_cardio_':
               return "Sist Cardio";
               break;
           case 'sist_endo_':
               return "Sist Endo";
               break;
           case 'sist_hema_':
               return "Sist Hema";
               break;
           case 'sist_renal_':
               return "Sist Renal";
               break;
           case 'sist_otros_':
               return "Sist Otros";
               break;
           case 'analisis_':
               return "Analisis";
               break;
           case 'recomendaciones_':
               return "Recomendaciones";
               break;
           case 'dias_incapacidad_':
               return "Dias Incapacidad";
               break;
           case 'fecha_incap_':
               return "Fecha Incap";
               break;
           case 'telemedicina_':
               return "Telemedicina";
               break;
           case 'estado_':
               return "Estado";
               break;
           case 'remision_':
               return "Remision";
               break;
           case 'np_inicio_curso_':
               return "Np Inicio Curso";
               break;
           case 'np_episodios_':
               return "Np Episodios";
               break;
           case 'np_factores_':
               return "Np Factores";
               break;
           case 'np_personalidad_':
               return "Np Personalidad";
               break;
           case 'np_filosofia_':
               return "Np Filosofia";
               break;
           case 'nombre_responsable_':
               return "Nombre Responsable";
               break;
           case 'tel_responsable_':
               return "Tel Responsable";
               break;
           case 'parentesco_resp_':
               return "Parentesco Resp";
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
     global $nm_browser, $teste_validade, $sc_seq_vert;
//---------------------------------------------------------
     $this->sc_force_zero = array();

     if ('' == $filtro && isset($this->nm_form_submit) && '1' == $this->nm_form_submit && $this->scCsrfGetToken() != $this->csrf_token)
     {
          $this->Campos_Mens_erro .= (empty($this->Campos_Mens_erro)) ? "" : "<br />";
          $this->Campos_Mens_erro .= "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          if ($this->NM_ajax_flag)
          {
              if (!isset($this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_form_auditoria_consultas'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'convenio_' == $filtro)
        $this->ValidateField_convenio_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_' == $filtro)
        $this->ValidateField_fecha_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_autorizacion_' == $filtro)
        $this->ValidateField_numero_autorizacion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_portafolio_' == $filtro)
        $this->ValidateField_id_portafolio_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'modalidad_servicios_' == $filtro)
        $this->ValidateField_modalidad_servicios_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'grupo_servicios_' == $filtro)
        $this->ValidateField_grupo_servicios_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codigo_servicios_' == $filtro)
        $this->ValidateField_codigo_servicios_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'finalidad_consulta_' == $filtro)
        $this->ValidateField_finalidad_consulta_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'causa_externa_' == $filtro)
        $this->ValidateField_causa_externa_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_usuario_' == $filtro)
        $this->ValidateField_tipo_usuario_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cobertura_plan_beneficios_' == $filtro)
        $this->ValidateField_cobertura_plan_beneficios_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_contrato_' == $filtro)
        $this->ValidateField_numero_contrato_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_poliza_' == $filtro)
        $this->ValidateField_numero_poliza_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_convenio_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->convenio_ === "" || is_null($this->convenio_))  
      { 
          $this->convenio_ = 0;
          $this->sc_force_zero[] = 'convenio_';
      } 
      nm_limpa_numero($this->convenio_, $this->field_config['convenio_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->convenio_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->convenio_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Convenio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['convenio_']))
                  {
                      $Campos_Erros['convenio_'] = array();
                  }
                  $Campos_Erros['convenio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['convenio_']) || !is_array($this->NM_ajax_info['errList']['convenio_']))
                  {
                      $this->NM_ajax_info['errList']['convenio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['convenio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->convenio_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Convenio; " ; 
                  if (!isset($Campos_Erros['convenio_']))
                  {
                      $Campos_Erros['convenio_'] = array();
                  }
                  $Campos_Erros['convenio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['convenio_']) || !is_array($this->NM_ajax_info['errList']['convenio_']))
                  {
                      $this->NM_ajax_info['errList']['convenio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['convenio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'convenio_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_convenio_

    function ValidateField_fecha_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_, $this->field_config['fecha_']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_']['date_sep']) ; 
          if (trim($this->fecha_) != "")  
          { 
              if ($teste_validade->Data($this->fecha_, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_']))
                  {
                      $Campos_Erros['fecha_'] = array();
                  }
                  $Campos_Erros['fecha_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_']) || !is_array($this->NM_ajax_info['errList']['fecha_']))
                  {
                      $this->NM_ajax_info['errList']['fecha_'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
      nm_limpa_hora($this->fecha__hora, $this->field_config['fecha__hora']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['fecha__hora']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['fecha__hora']['time_sep']) ; 
          if (trim($this->fecha__hora) != "")  
          { 
              if ($teste_validade->Hora($this->fecha__hora, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha__hora']))
                  {
                      $Campos_Erros['fecha__hora'] = array();
                  }
                  $Campos_Erros['fecha__hora'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_']) || !is_array($this->NM_ajax_info['errList']['fecha_']))
                  {
                      $this->NM_ajax_info['errList']['fecha_'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
      if (isset($Campos_Erros['fecha_']) && isset($Campos_Erros['fecha__hora']))
      {
          $this->removeDuplicateDttmError($Campos_Erros['fecha_'], $Campos_Erros['fecha__hora']);
          if (empty($Campos_Erros['fecha__hora']))
          {
              unset($Campos_Erros['fecha__hora']);
          }
          if (isset($this->NM_ajax_info['errList']['fecha_']))
          {
              $this->NM_ajax_info['errList']['fecha_'] = array_unique($this->NM_ajax_info['errList']['fecha_']);
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha__hora';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha__hora

    function ValidateField_numero_autorizacion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_autorizacion_) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero Autorizacion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_autorizacion_']))
              {
                  $Campos_Erros['numero_autorizacion_'] = array();
              }
              $Campos_Erros['numero_autorizacion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_autorizacion_']) || !is_array($this->NM_ajax_info['errList']['numero_autorizacion_']))
              {
                  $this->NM_ajax_info['errList']['numero_autorizacion_'] = array();
              }
              $this->NM_ajax_info['errList']['numero_autorizacion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_autorizacion_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_autorizacion_

    function ValidateField_id_portafolio_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_portafolio_ === "" || is_null($this->id_portafolio_))  
      { 
          $this->id_portafolio_ = 0;
          $this->sc_force_zero[] = 'id_portafolio_';
      } 
      nm_limpa_numero($this->id_portafolio_, $this->field_config['id_portafolio_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_portafolio_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_portafolio_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Servicio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_portafolio_']))
                  {
                      $Campos_Erros['id_portafolio_'] = array();
                  }
                  $Campos_Erros['id_portafolio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_portafolio_']) || !is_array($this->NM_ajax_info['errList']['id_portafolio_']))
                  {
                      $this->NM_ajax_info['errList']['id_portafolio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_portafolio_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_portafolio_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Servicio; " ; 
                  if (!isset($Campos_Erros['id_portafolio_']))
                  {
                      $Campos_Erros['id_portafolio_'] = array();
                  }
                  $Campos_Erros['id_portafolio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_portafolio_']) || !is_array($this->NM_ajax_info['errList']['id_portafolio_']))
                  {
                      $this->NM_ajax_info['errList']['id_portafolio_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_portafolio_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_portafolio_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_portafolio_

    function ValidateField_modalidad_servicios_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->modalidad_servicios_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']) && !in_array($this->modalidad_servicios_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['modalidad_servicios_']))
                   {
                       $Campos_Erros['modalidad_servicios_'] = array();
                   }
                   $Campos_Erros['modalidad_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['modalidad_servicios_']) || !is_array($this->NM_ajax_info['errList']['modalidad_servicios_']))
                   {
                       $this->NM_ajax_info['errList']['modalidad_servicios_'] = array();
                   }
                   $this->NM_ajax_info['errList']['modalidad_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'modalidad_servicios_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_modalidad_servicios_

    function ValidateField_grupo_servicios_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->grupo_servicios_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']) && !in_array($this->grupo_servicios_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['grupo_servicios_']))
                   {
                       $Campos_Erros['grupo_servicios_'] = array();
                   }
                   $Campos_Erros['grupo_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['grupo_servicios_']) || !is_array($this->NM_ajax_info['errList']['grupo_servicios_']))
                   {
                       $this->NM_ajax_info['errList']['grupo_servicios_'] = array();
                   }
                   $this->NM_ajax_info['errList']['grupo_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'grupo_servicios_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_grupo_servicios_

    function ValidateField_codigo_servicios_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->codigo_servicios_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']) && !in_array($this->codigo_servicios_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['codigo_servicios_']))
                   {
                       $Campos_Erros['codigo_servicios_'] = array();
                   }
                   $Campos_Erros['codigo_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['codigo_servicios_']) || !is_array($this->NM_ajax_info['errList']['codigo_servicios_']))
                   {
                       $this->NM_ajax_info['errList']['codigo_servicios_'] = array();
                   }
                   $this->NM_ajax_info['errList']['codigo_servicios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'codigo_servicios_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_codigo_servicios_

    function ValidateField_finalidad_consulta_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->finalidad_consulta_ == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['php_cmp_required']['finalidad_consulta_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['php_cmp_required']['finalidad_consulta_'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Finalidad Consulta" ; 
          if (!isset($Campos_Erros['finalidad_consulta_']))
          {
              $Campos_Erros['finalidad_consulta_'] = array();
          }
          $Campos_Erros['finalidad_consulta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['finalidad_consulta_']) || !is_array($this->NM_ajax_info['errList']['finalidad_consulta_']))
          {
              $this->NM_ajax_info['errList']['finalidad_consulta_'] = array();
          }
          $this->NM_ajax_info['errList']['finalidad_consulta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->finalidad_consulta_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']) && !in_array($this->finalidad_consulta_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['finalidad_consulta_']))
              {
                  $Campos_Erros['finalidad_consulta_'] = array();
              }
              $Campos_Erros['finalidad_consulta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['finalidad_consulta_']) || !is_array($this->NM_ajax_info['errList']['finalidad_consulta_']))
              {
                  $this->NM_ajax_info['errList']['finalidad_consulta_'] = array();
              }
              $this->NM_ajax_info['errList']['finalidad_consulta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'finalidad_consulta_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_finalidad_consulta_

    function ValidateField_causa_externa_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->causa_externa_ == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['php_cmp_required']['causa_externa_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['php_cmp_required']['causa_externa_'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Causa Externa" ; 
          if (!isset($Campos_Erros['causa_externa_']))
          {
              $Campos_Erros['causa_externa_'] = array();
          }
          $Campos_Erros['causa_externa_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['causa_externa_']) || !is_array($this->NM_ajax_info['errList']['causa_externa_']))
          {
              $this->NM_ajax_info['errList']['causa_externa_'] = array();
          }
          $this->NM_ajax_info['errList']['causa_externa_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->causa_externa_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']) && !in_array($this->causa_externa_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['causa_externa_']))
              {
                  $Campos_Erros['causa_externa_'] = array();
              }
              $Campos_Erros['causa_externa_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['causa_externa_']) || !is_array($this->NM_ajax_info['errList']['causa_externa_']))
              {
                  $this->NM_ajax_info['errList']['causa_externa_'] = array();
              }
              $this->NM_ajax_info['errList']['causa_externa_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'causa_externa_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_causa_externa_

    function ValidateField_tipo_usuario_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->tipo_usuario_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']) && !in_array($this->tipo_usuario_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_usuario_']))
                   {
                       $Campos_Erros['tipo_usuario_'] = array();
                   }
                   $Campos_Erros['tipo_usuario_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_usuario_']) || !is_array($this->NM_ajax_info['errList']['tipo_usuario_']))
                   {
                       $this->NM_ajax_info['errList']['tipo_usuario_'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_usuario_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_usuario_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_usuario_

    function ValidateField_cobertura_plan_beneficios_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->cobertura_plan_beneficios_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']) && !in_array($this->cobertura_plan_beneficios_, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cobertura_plan_beneficios_']))
                   {
                       $Campos_Erros['cobertura_plan_beneficios_'] = array();
                   }
                   $Campos_Erros['cobertura_plan_beneficios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cobertura_plan_beneficios_']) || !is_array($this->NM_ajax_info['errList']['cobertura_plan_beneficios_']))
                   {
                       $this->NM_ajax_info['errList']['cobertura_plan_beneficios_'] = array();
                   }
                   $this->NM_ajax_info['errList']['cobertura_plan_beneficios_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cobertura_plan_beneficios_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cobertura_plan_beneficios_

    function ValidateField_numero_contrato_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_contrato_) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero Contrato " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_contrato_']))
              {
                  $Campos_Erros['numero_contrato_'] = array();
              }
              $Campos_Erros['numero_contrato_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_contrato_']) || !is_array($this->NM_ajax_info['errList']['numero_contrato_']))
              {
                  $this->NM_ajax_info['errList']['numero_contrato_'] = array();
              }
              $this->NM_ajax_info['errList']['numero_contrato_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_contrato_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_contrato_

    function ValidateField_numero_poliza_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_poliza_) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero Poliza " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_poliza_']))
              {
                  $Campos_Erros['numero_poliza_'] = array();
              }
              $Campos_Erros['numero_poliza_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_poliza_']) || !is_array($this->NM_ajax_info['errList']['numero_poliza_']))
              {
                  $this->NM_ajax_info['errList']['numero_poliza_'] = array();
              }
              $this->NM_ajax_info['errList']['numero_poliza_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_poliza_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_poliza_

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
    $this->nmgp_dados_form['medico_'] = $this->medico_;
    $this->nmgp_dados_form['paciente_'] = $this->paciente_;
    $this->nmgp_dados_form['convenio_'] = $this->convenio_;
    $this->nmgp_dados_form['fecha_'] = (strlen(trim($this->fecha_)) > 19) ? str_replace(".", ":", $this->fecha_) : trim($this->fecha_);
    $this->nmgp_dados_form['numero_autorizacion_'] = $this->numero_autorizacion_;
    $this->nmgp_dados_form['id_portafolio_'] = $this->id_portafolio_;
    $this->nmgp_dados_form['modalidad_servicios_'] = $this->modalidad_servicios_;
    $this->nmgp_dados_form['grupo_servicios_'] = $this->grupo_servicios_;
    $this->nmgp_dados_form['codigo_servicios_'] = $this->codigo_servicios_;
    $this->nmgp_dados_form['finalidad_consulta_'] = $this->finalidad_consulta_;
    $this->nmgp_dados_form['causa_externa_'] = $this->causa_externa_;
    $this->nmgp_dados_form['tipo_usuario_'] = $this->tipo_usuario_;
    $this->nmgp_dados_form['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
    $this->nmgp_dados_form['numero_contrato_'] = $this->numero_contrato_;
    $this->nmgp_dados_form['numero_poliza_'] = $this->numero_poliza_;
    $this->nmgp_dados_form['id_consulta_'] = $this->id_consulta_;
    $this->nmgp_dados_form['cita_'] = $this->cita_;
    $this->nmgp_dados_form['consulta_'] = $this->consulta_;
    $this->nmgp_dados_form['control_'] = $this->control_;
    $this->nmgp_dados_form['departamento_'] = $this->departamento_;
    $this->nmgp_dados_form['ciudad_'] = $this->ciudad_;
    $this->nmgp_dados_form['nombre_ac_'] = $this->nombre_ac_;
    $this->nmgp_dados_form['parentesco_ac_'] = $this->parentesco_ac_;
    $this->nmgp_dados_form['responsable_ac_'] = $this->responsable_ac_;
    $this->nmgp_dados_form['telefono_ac_'] = $this->telefono_ac_;
    $this->nmgp_dados_form['codigo_consulta_'] = $this->codigo_consulta_;
    $this->nmgp_dados_form['edad_'] = $this->edad_;
    $this->nmgp_dados_form['motivo_consulta_'] = $this->motivo_consulta_;
    $this->nmgp_dados_form['enf_actual_'] = $this->enf_actual_;
    $this->nmgp_dados_form['origen_enfermedad_'] = $this->origen_enfermedad_;
    $this->nmgp_dados_form['lab_tipo_consulta_'] = $this->lab_tipo_consulta_;
    $this->nmgp_dados_form['lab_aptitud_especifica_'] = $this->lab_aptitud_especifica_;
    $this->nmgp_dados_form['lab_empresa_'] = $this->lab_empresa_;
    $this->nmgp_dados_form['lab_cargo_'] = $this->lab_cargo_;
    $this->nmgp_dados_form['lab_paraclinicos_'] = $this->lab_paraclinicos_;
    $this->nmgp_dados_form['temperatura_'] = $this->temperatura_;
    $this->nmgp_dados_form['presion_sistolica_'] = $this->presion_sistolica_;
    $this->nmgp_dados_form['presion_diastolica_'] = $this->presion_diastolica_;
    $this->nmgp_dados_form['saturometria_'] = $this->saturometria_;
    $this->nmgp_dados_form['frec_respiratoria_'] = $this->frec_respiratoria_;
    $this->nmgp_dados_form['frec_cardiaca_'] = $this->frec_cardiaca_;
    $this->nmgp_dados_form['talla_'] = $this->talla_;
    $this->nmgp_dados_form['peso_'] = $this->peso_;
    $this->nmgp_dados_form['imc_'] = $this->imc_;
    $this->nmgp_dados_form['hallazgos_'] = $this->hallazgos_;
    $this->nmgp_dados_form['sist_osteo_'] = $this->sist_osteo_;
    $this->nmgp_dados_form['sist_neuro_'] = $this->sist_neuro_;
    $this->nmgp_dados_form['sist_respiratorio_'] = $this->sist_respiratorio_;
    $this->nmgp_dados_form['sist_gastro_'] = $this->sist_gastro_;
    $this->nmgp_dados_form['sist_cardio_'] = $this->sist_cardio_;
    $this->nmgp_dados_form['sist_endo_'] = $this->sist_endo_;
    $this->nmgp_dados_form['sist_hema_'] = $this->sist_hema_;
    $this->nmgp_dados_form['sist_renal_'] = $this->sist_renal_;
    $this->nmgp_dados_form['sist_otros_'] = $this->sist_otros_;
    $this->nmgp_dados_form['analisis_'] = $this->analisis_;
    $this->nmgp_dados_form['recomendaciones_'] = $this->recomendaciones_;
    $this->nmgp_dados_form['dias_incapacidad_'] = $this->dias_incapacidad_;
    $this->nmgp_dados_form['fecha_incap_'] = $this->fecha_incap_;
    $this->nmgp_dados_form['telemedicina_'] = $this->telemedicina_;
    $this->nmgp_dados_form['estado_'] = $this->estado_;
    $this->nmgp_dados_form['remision_'] = $this->remision_;
    $this->nmgp_dados_form['np_inicio_curso_'] = $this->np_inicio_curso_;
    $this->nmgp_dados_form['np_episodios_'] = $this->np_episodios_;
    $this->nmgp_dados_form['np_factores_'] = $this->np_factores_;
    $this->nmgp_dados_form['np_personalidad_'] = $this->np_personalidad_;
    $this->nmgp_dados_form['np_filosofia_'] = $this->np_filosofia_;
    $this->nmgp_dados_form['nombre_responsable_'] = $this->nombre_responsable_;
    $this->nmgp_dados_form['tel_responsable_'] = $this->tel_responsable_;
    $this->nmgp_dados_form['parentesco_resp_'] = $this->parentesco_resp_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['convenio_'] = $this->convenio_;
      nm_limpa_numero($this->convenio_, $this->field_config['convenio_']['symbol_grp']) ; 
      $this->Before_unformat['fecha_'] = $this->fecha_;
      $this->Before_unformat['fecha__hora'] = $this->fecha__hora;
      nm_limpa_data($this->fecha_, $this->field_config['fecha_']['date_sep']) ; 
      nm_limpa_hora($this->fecha__hora, $this->field_config['fecha_']['time_sep']) ; 
      $this->Before_unformat['id_portafolio_'] = $this->id_portafolio_;
      nm_limpa_numero($this->id_portafolio_, $this->field_config['id_portafolio_']['symbol_grp']) ; 
      $this->Before_unformat['id_consulta_'] = $this->id_consulta_;
      nm_limpa_numero($this->id_consulta_, $this->field_config['id_consulta_']['symbol_grp']) ; 
      $this->Before_unformat['cita_'] = $this->cita_;
      nm_limpa_numero($this->cita_, $this->field_config['cita_']['symbol_grp']) ; 
      $this->Before_unformat['consulta_'] = $this->consulta_;
      nm_limpa_numero($this->consulta_, $this->field_config['consulta_']['symbol_grp']) ; 
      $this->Before_unformat['control_'] = $this->control_;
      nm_limpa_numero($this->control_, $this->field_config['control_']['symbol_grp']) ; 
      $this->Before_unformat['departamento_'] = $this->departamento_;
      nm_limpa_numero($this->departamento_, $this->field_config['departamento_']['symbol_grp']) ; 
      $this->Before_unformat['ciudad_'] = $this->ciudad_;
      nm_limpa_numero($this->ciudad_, $this->field_config['ciudad_']['symbol_grp']) ; 
      $this->Before_unformat['responsable_ac_'] = $this->responsable_ac_;
      nm_limpa_numero($this->responsable_ac_, $this->field_config['responsable_ac_']['symbol_grp']) ; 
      $this->Before_unformat['temperatura_'] = $this->temperatura_;
      if (!empty($this->field_config['temperatura_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->temperatura_, $this->field_config['temperatura_']['symbol_dec'], $this->field_config['temperatura_']['symbol_grp'], $this->field_config['temperatura_']['symbol_mon']);
         nm_limpa_valor($this->temperatura_, $this->field_config['temperatura_']['symbol_dec'], $this->field_config['temperatura_']['symbol_grp']);
      }
      $this->Before_unformat['presion_sistolica_'] = $this->presion_sistolica_;
      nm_limpa_numero($this->presion_sistolica_, $this->field_config['presion_sistolica_']['symbol_grp']) ; 
      $this->Before_unformat['presion_diastolica_'] = $this->presion_diastolica_;
      nm_limpa_numero($this->presion_diastolica_, $this->field_config['presion_diastolica_']['symbol_grp']) ; 
      $this->Before_unformat['saturometria_'] = $this->saturometria_;
      nm_limpa_numero($this->saturometria_, $this->field_config['saturometria_']['symbol_grp']) ; 
      $this->Before_unformat['frec_respiratoria_'] = $this->frec_respiratoria_;
      nm_limpa_numero($this->frec_respiratoria_, $this->field_config['frec_respiratoria_']['symbol_grp']) ; 
      $this->Before_unformat['frec_cardiaca_'] = $this->frec_cardiaca_;
      nm_limpa_numero($this->frec_cardiaca_, $this->field_config['frec_cardiaca_']['symbol_grp']) ; 
      $this->Before_unformat['talla_'] = $this->talla_;
      nm_limpa_numero($this->talla_, $this->field_config['talla_']['symbol_grp']) ; 
      $this->Before_unformat['peso_'] = $this->peso_;
      if (!empty($this->field_config['peso_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->peso_, $this->field_config['peso_']['symbol_dec'], $this->field_config['peso_']['symbol_grp'], $this->field_config['peso_']['symbol_mon']);
         nm_limpa_valor($this->peso_, $this->field_config['peso_']['symbol_dec'], $this->field_config['peso_']['symbol_grp']);
      }
      $this->Before_unformat['imc_'] = $this->imc_;
      if (!empty($this->field_config['imc_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->imc_, $this->field_config['imc_']['symbol_dec'], $this->field_config['imc_']['symbol_grp'], $this->field_config['imc_']['symbol_mon']);
         nm_limpa_valor($this->imc_, $this->field_config['imc_']['symbol_dec'], $this->field_config['imc_']['symbol_grp']);
      }
      $this->Before_unformat['dias_incapacidad_'] = $this->dias_incapacidad_;
      nm_limpa_numero($this->dias_incapacidad_, $this->field_config['dias_incapacidad_']['symbol_grp']) ; 
      $this->Before_unformat['fecha_incap_'] = $this->fecha_incap_;
      nm_limpa_data($this->fecha_incap_, $this->field_config['fecha_incap_']['date_sep']) ; 
      $this->Before_unformat['telemedicina_'] = $this->telemedicina_;
      nm_limpa_numero($this->telemedicina_, $this->field_config['telemedicina_']['symbol_grp']) ; 
      $this->Before_unformat['estado_'] = $this->estado_;
      nm_limpa_numero($this->estado_, $this->field_config['estado_']['symbol_grp']) ; 
      $this->Before_unformat['remision_'] = $this->remision_;
      nm_limpa_numero($this->remision_, $this->field_config['remision_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "convenio_")
      {
          nm_limpa_numero($this->convenio_, $this->field_config['convenio_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_portafolio_")
      {
          nm_limpa_numero($this->id_portafolio_, $this->field_config['id_portafolio_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_consulta_")
      {
          nm_limpa_numero($this->id_consulta_, $this->field_config['id_consulta_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cita_")
      {
          nm_limpa_numero($this->cita_, $this->field_config['cita_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consulta_")
      {
          nm_limpa_numero($this->consulta_, $this->field_config['consulta_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "control_")
      {
          nm_limpa_numero($this->control_, $this->field_config['control_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "departamento_")
      {
          nm_limpa_numero($this->departamento_, $this->field_config['departamento_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ciudad_")
      {
          nm_limpa_numero($this->ciudad_, $this->field_config['ciudad_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "responsable_ac_")
      {
          nm_limpa_numero($this->responsable_ac_, $this->field_config['responsable_ac_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "temperatura_")
      {
          if (!empty($this->field_config['temperatura_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->temperatura_, $this->field_config['temperatura_']['symbol_dec'], $this->field_config['temperatura_']['symbol_grp'], $this->field_config['temperatura_']['symbol_mon']);
             nm_limpa_valor($this->temperatura_, $this->field_config['temperatura_']['symbol_dec'], $this->field_config['temperatura_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "presion_sistolica_")
      {
          nm_limpa_numero($this->presion_sistolica_, $this->field_config['presion_sistolica_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "presion_diastolica_")
      {
          nm_limpa_numero($this->presion_diastolica_, $this->field_config['presion_diastolica_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "saturometria_")
      {
          nm_limpa_numero($this->saturometria_, $this->field_config['saturometria_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "frec_respiratoria_")
      {
          nm_limpa_numero($this->frec_respiratoria_, $this->field_config['frec_respiratoria_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "frec_cardiaca_")
      {
          nm_limpa_numero($this->frec_cardiaca_, $this->field_config['frec_cardiaca_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "talla_")
      {
          nm_limpa_numero($this->talla_, $this->field_config['talla_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "peso_")
      {
          if (!empty($this->field_config['peso_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->peso_, $this->field_config['peso_']['symbol_dec'], $this->field_config['peso_']['symbol_grp'], $this->field_config['peso_']['symbol_mon']);
             nm_limpa_valor($this->peso_, $this->field_config['peso_']['symbol_dec'], $this->field_config['peso_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "imc_")
      {
          if (!empty($this->field_config['imc_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->imc_, $this->field_config['imc_']['symbol_dec'], $this->field_config['imc_']['symbol_grp'], $this->field_config['imc_']['symbol_mon']);
             nm_limpa_valor($this->imc_, $this->field_config['imc_']['symbol_dec'], $this->field_config['imc_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dias_incapacidad_")
      {
          nm_limpa_numero($this->dias_incapacidad_, $this->field_config['dias_incapacidad_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "telemedicina_")
      {
          nm_limpa_numero($this->telemedicina_, $this->field_config['telemedicina_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado_")
      {
          nm_limpa_numero($this->estado_, $this->field_config['estado_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "remision_")
      {
          nm_limpa_numero($this->remision_, $this->field_config['remision_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->convenio_ || (!empty($format_fields) && isset($format_fields['convenio_'])))
      {
          nmgp_Form_Num_Val($this->convenio_, $this->field_config['convenio_']['symbol_grp'], $this->field_config['convenio_']['symbol_dec'], "0", "S", $this->field_config['convenio_']['format_neg'], "", "", "-", $this->field_config['convenio_']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_) && 'null' != $this->fecha_) || (!empty($format_fields) && isset($format_fields['fecha_'])))
      {
          $nm_separa_data = strpos($this->field_config['fecha_']['date_format'], ";") ;
          $guarda_format_hora = $this->field_config['fecha_']['date_format'];
          $this->field_config['fecha_']['date_format'] = substr($this->field_config['fecha_']['date_format'], 0, $nm_separa_data) ;
          $separador = strpos($this->fecha_, " ") ; 
          $this->fecha__hora = substr($this->fecha_, $separador + 1) ; 
          $this->fecha_ = substr($this->fecha_, 0, $separador) ; 
          nm_volta_data($this->fecha_, $this->field_config['fecha_']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_, $this->field_config['fecha_']['date_format'], $this->field_config['fecha_']['date_sep']) ;  
          $this->field_config['fecha_']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_volta_hora($this->fecha__hora, $this->field_config['fecha_']['date_format']) ; 
          nmgp_Form_Hora($this->fecha__hora, $this->field_config['fecha_']['date_format'], $this->field_config['fecha_']['time_sep']) ;  
          $this->field_config['fecha_']['date_format'] = $guarda_format_hora ;
      }
      elseif ('null' == $this->fecha_ || '' == $this->fecha_)
      {
          $this->fecha__hora = '';
          $this->fecha_ = '';
      }
      if ('' !== $this->id_portafolio_ || (!empty($format_fields) && isset($format_fields['id_portafolio_'])))
      {
          nmgp_Form_Num_Val($this->id_portafolio_, $this->field_config['id_portafolio_']['symbol_grp'], $this->field_config['id_portafolio_']['symbol_dec'], "0", "S", $this->field_config['id_portafolio_']['format_neg'], "", "", "-", $this->field_config['id_portafolio_']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_']['date_format'];
      if ($this->fecha_ != "")  
      { 
          $nm_separa_data = strpos($this->field_config['fecha_']['date_format'], ";") ;
          $this->field_config['fecha_']['date_format'] = substr($this->field_config['fecha_']['date_format'], 0, $nm_separa_data) ;
          nm_conv_data($this->fecha_, $this->field_config['fecha_']['date_format']) ; 
          if ('pdo_sqlsrv' == strtolower($this->Ini->nm_tpbanco) || 'pdo_dblib' == strtolower($this->Ini->nm_tpbanco))
          {
              $this->fecha_ = str_replace('-', '', $this->fecha_);
          }
          $this->field_config['fecha_']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_conv_hora($this->fecha__hora, $this->field_config['fecha_']['date_format']) ; 
          if ($this->fecha__hora == "" )  
          { 
              $this->fecha__hora = "00:00:00:000" ; 
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4) . "." . substr($this->fecha__hora, -3);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          if ($this->fecha_ != "")  
          { 
              $this->fecha_ .= " " . $this->fecha__hora ; 
          }
      } 
      if ($this->fecha_ == "" && $use_null)  
      { 
          $this->fecha_ = "null" ; 
      } 
      $this->field_config['fecha_']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_all_vert();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_consulta_']['keyVal'] = gs_form_auditoria_consultas_pack_protect_string($this->nmgp_dados_form['id_consulta_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['medico_']) && $this->NM_ajax_changed['medico_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['medico_'] = $this->medico_;
                  }
                  if (isset($this->NM_ajax_changed['paciente_']) && $this->NM_ajax_changed['paciente_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['paciente_'] = $this->paciente_;
                  }
                  if (isset($this->NM_ajax_changed['convenio_']) && $this->NM_ajax_changed['convenio_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['convenio_'] = $this->convenio_;
                  }
                  if (isset($this->NM_ajax_changed['fecha_']) && $this->NM_ajax_changed['fecha_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['fecha_'] = $this->fecha_;
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['fecha__hora'] = $this->fecha__hora;
                  }
                  if (isset($this->NM_ajax_changed['numero_autorizacion_']) && $this->NM_ajax_changed['numero_autorizacion_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_autorizacion_'] = $this->numero_autorizacion_;
                  }
                  if (isset($this->NM_ajax_changed['id_portafolio_']) && $this->NM_ajax_changed['id_portafolio_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['id_portafolio_'] = $this->id_portafolio_;
                  }
                  if (isset($this->NM_ajax_changed['modalidad_servicios_']) && $this->NM_ajax_changed['modalidad_servicios_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['modalidad_servicios_'] = $this->modalidad_servicios_;
                  }
                  if (isset($this->NM_ajax_changed['grupo_servicios_']) && $this->NM_ajax_changed['grupo_servicios_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['grupo_servicios_'] = $this->grupo_servicios_;
                  }
                  if (isset($this->NM_ajax_changed['codigo_servicios_']) && $this->NM_ajax_changed['codigo_servicios_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['codigo_servicios_'] = $this->codigo_servicios_;
                  }
                  if (isset($this->NM_ajax_changed['finalidad_consulta_']) && $this->NM_ajax_changed['finalidad_consulta_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['finalidad_consulta_'] = $this->finalidad_consulta_;
                  }
                  if (isset($this->NM_ajax_changed['causa_externa_']) && $this->NM_ajax_changed['causa_externa_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['causa_externa_'] = $this->causa_externa_;
                  }
                  if (isset($this->NM_ajax_changed['tipo_usuario_']) && $this->NM_ajax_changed['tipo_usuario_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['tipo_usuario_'] = $this->tipo_usuario_;
                  }
                  if (isset($this->NM_ajax_changed['cobertura_plan_beneficios_']) && $this->NM_ajax_changed['cobertura_plan_beneficios_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
                  }
                  if (isset($this->NM_ajax_changed['numero_contrato_']) && $this->NM_ajax_changed['numero_contrato_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_contrato_'] = $this->numero_contrato_;
                  }
                  if (isset($this->NM_ajax_changed['numero_poliza_']) && $this->NM_ajax_changed['numero_poliza_'])
                  {
                      $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_poliza_'] = $this->numero_poliza_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['medico_'] = $this->medico_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['paciente_'] = $this->paciente_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_autorizacion_'] = $this->numero_autorizacion_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['finalidad_consulta_'] = $this->finalidad_consulta_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['causa_externa_'] = $this->causa_externa_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['tipo_usuario_'] = $this->tipo_usuario_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_contrato_'] = $this->numero_contrato_;
              $this->form_vert_gs_form_auditoria_consultas[$this->nmgp_refresh_row]['numero_poliza_'] = $this->numero_poliza_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_gs_form_auditoria_consultas);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_gs_form_auditoria_consultas as $sc_seq_vert => $aRecData)
          {
              $this->loadRecordState($sc_seq_vert);
              if ('navigate_form' == $this->NM_ajax_opcao) {
                  $this->NM_ajax_info['buttonDisplayVert'][] = array(
                      'seq'      => $sc_seq_vert,
                      'gridView' => false,
                      'delete'   => $this->nmgp_botoes['delete'],
                      'update'   => $this->nmgp_botoes['update'],
                  );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("medico_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['medico_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  if (empty($aRecData['medico_']))
                  {
                      $aRecData['medico_'] = "";
                  }
                  $this->NM_ajax_info['fldList']['medico_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("paciente_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['paciente_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  if (empty($aRecData['paciente_']))
                  {
                      $aRecData['paciente_'] = "";
                  }
                  $this->NM_ajax_info['fldList']['paciente_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("convenio_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['convenio_']);
                  $this->convenio_ = $sTmpValue;
                  $this->nm_clear_val('convenio_');
                  $sTmpValue = $this->convenio_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->convenio_ = $aRecData['convenio_'];
   $this->nm_clear_val("convenio_");
   $aRecData['convenio_'] = $this->convenio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE (grupo_sanguineo_gs = 0) AND id_cliente = " . $aRecData['convenio_'] . " ORDER BY razon_social";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['convenio_'])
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
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['convenio_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select2_ac',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['convenio_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['convenio_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['convenio_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['convenio_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][gs_form_auditoria_consultas_pack_protect_string($aRecData['convenio_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['fecha_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['fecha_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($aRecData['fecha_'] . ' ' . $aRecData['fecha__hora']),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_autorizacion_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['numero_autorizacion_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['numero_autorizacion_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($this->form_encode_input($sTmpValue)),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_portafolio_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_portafolio_']);
                  $this->id_portafolio_ = $sTmpValue;
                  $this->nm_clear_val('id_portafolio_');
                  $sTmpValue = $this->id_portafolio_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->id_portafolio_ = $aRecData['id_portafolio_'];
   $this->nm_clear_val("id_portafolio_");
   $aRecData['id_portafolio_'] = $this->id_portafolio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['id_portafolio_'] . " ORDER BY nombre";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['id_portafolio_'])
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
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['id_portafolio_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select2_ac',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_portafolio_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_portafolio_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_portafolio_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['id_portafolio_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][gs_form_auditoria_consultas_pack_protect_string($aRecData['id_portafolio_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("modalidad_servicios_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['modalidad_servicios_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_modalidad, modalidad  FROM gs_list_modalidad_servicio  ORDER BY modalidad";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"modalidad_servicios_\"";
          if (isset($this->NM_ajax_info['select_html']['modalidad_servicios_']) && !empty($this->NM_ajax_info['select_html']['modalidad_servicios_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['modalidad_servicios_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['modalidad_servicios_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("grupo_servicios_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['grupo_servicios_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_grupo, grupo  FROM gs_list_grupo_servicios  ORDER BY grupo";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"grupo_servicios_\"";
          if (isset($this->NM_ajax_info['select_html']['grupo_servicios_']) && !empty($this->NM_ajax_info['select_html']['grupo_servicios_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['grupo_servicios_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['grupo_servicios_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codigo_servicios_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['codigo_servicios_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
}
if ('autocomp_' != substr($this->NM_ajax_opcao, 0, 9))
{
   $this->grupo_servicios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['grupo_servicios_'];
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = '';
if ($this->grupo_servicios_ != "")
{ 
   $this->nm_clear_val("grupo_servicios_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_servicios, servicio FROM gs_list_servicios  WHERE grupo_servicios = '$this->grupo_servicios_' ORDER BY id_servicios";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = $rs->fields[0];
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
} 
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"codigo_servicios_\"";
          if (isset($this->NM_ajax_info['select_html']['codigo_servicios_']) && !empty($this->NM_ajax_info['select_html']['codigo_servicios_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['codigo_servicios_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['codigo_servicios_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("finalidad_consulta_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['finalidad_consulta_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_finalidadconsulta, finalidad  FROM gs_list_finalidadconsulta  ORDER BY id_finalidadconsulta";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"finalidad_consulta_\"";
          if (isset($this->NM_ajax_info['select_html']['finalidad_consulta_']) && !empty($this->NM_ajax_info['select_html']['finalidad_consulta_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['finalidad_consulta_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['finalidad_consulta_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("causa_externa_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['causa_externa_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_causaexternas, causa_externa  FROM gs_list_causaexterna  WHERE ver_2 = 1 ORDER BY causa_externa";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"causa_externa_\"";
          if (isset($this->NM_ajax_info['select_html']['causa_externa_']) && !empty($this->NM_ajax_info['select_html']['causa_externa_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['causa_externa_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['causa_externa_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_usuario_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['tipo_usuario_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_ripstipous, tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY codigo_fev";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_usuario_\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_usuario_']) && !empty($this->NM_ajax_info['select_html']['tipo_usuario_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_usuario_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_usuario_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cobertura_plan_beneficios_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cobertura_plan_beneficios_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
}
$aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string('') => str_replace('<', '&lt;',gs_form_auditoria_consultas_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cobertura, cobertura  FROM gs_list_cobertura  ORDER BY id_cobertura";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cobertura_plan_beneficios_\"";
          if (isset($this->NM_ajax_info['select_html']['cobertura_plan_beneficios_']) && !empty($this->NM_ajax_info['select_html']['cobertura_plan_beneficios_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cobertura_plan_beneficios_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert]['valList'][$i] = gs_form_auditoria_consultas_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_contrato_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['numero_contrato_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['numero_contrato_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_poliza_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['numero_poliza_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['numero_poliza_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['upload_dir'][$fieldName][] = $newName;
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
  function nm_proc_onload_record($sc_seq_vert=0)
  {
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
          $_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_medico_ = $this->medico_;
    $original_paciente_ = $this->paciente_;
}
   
      $nm_select = "SELECT id_paciente, id_medico FROM gs_agenda WHERE id = $this->cita_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->cita_ != "")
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
                      $this->ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->paciente_  = $this->nombre_paciente($this->ds[0][0]);
$this->medico_  = $this->nombre_medico($this->ds[0][1]);
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_medico_ != $this->medico_ || (isset($bFlagRead_medico_) && $bFlagRead_medico_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['medico_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['medico_' . $this->nmgp_refresh_row]['valList'] = array($this->medico_);
        $this->NM_ajax_changed['medico_'] = true;
    }
    if (($original_paciente_ != $this->paciente_ || (isset($bFlagRead_paciente_) && $bFlagRead_paciente_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['paciente_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['paciente_' . $this->nmgp_refresh_row]['valList'] = array($this->paciente_);
        $this->NM_ajax_changed['paciente_'] = true;
    }
}
$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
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
      $this->temperatura_ = str_replace($sc_parm1, $sc_parm2, $this->temperatura_); 
      $this->peso_ = str_replace($sc_parm1, $sc_parm2, $this->peso_); 
      $this->imc_ = str_replace($sc_parm1, $sc_parm2, $this->imc_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->temperatura_ = "'" . $this->temperatura_ . "'";
      $this->peso_ = "'" . $this->peso_ . "'";
      $this->imc_ = "'" . $this->imc_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->temperatura_ = str_replace("'", "", $this->temperatura_); 
      $this->peso_ = str_replace("'", "", $this->peso_); 
      $this->imc_ = str_replace("'", "", $this->imc_); 
   } 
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
      global $sc_seq_vert,  $nm_form_submit, $teste_validade, $sc_where;
 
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
          $this->NM_gera_log_old($sc_seq_vert);
      }
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
      if ($this->nmgp_opcao == "alterar")
      {
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['convenio_'] == $this->convenio_ &&
              $this->nmgp_dados_select['fecha_'] == $this->fecha_ &&
              $this->nmgp_dados_select['numero_autorizacion_'] == $this->numero_autorizacion_ &&
              $this->nmgp_dados_select['id_portafolio_'] == $this->id_portafolio_ &&
              $this->nmgp_dados_select['modalidad_servicios_'] == $this->modalidad_servicios_ &&
              $this->nmgp_dados_select['grupo_servicios_'] == $this->grupo_servicios_ &&
              $this->nmgp_dados_select['codigo_servicios_'] == $this->codigo_servicios_ &&
              $this->nmgp_dados_select['finalidad_consulta_'] == $this->finalidad_consulta_ &&
              $this->nmgp_dados_select['causa_externa_'] == $this->causa_externa_ &&
              $this->nmgp_dados_select['tipo_usuario_'] == $this->tipo_usuario_ &&
              $this->nmgp_dados_select['cobertura_plan_beneficios_'] == $this->cobertura_plan_beneficios_ &&
              $this->nmgp_dados_select['numero_contrato_'] == $this->numero_contrato_ &&
              $this->nmgp_dados_select['numero_poliza_'] == $this->numero_poliza_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['convenio_'] = $this->convenio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['fecha_'] = $this->fecha_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_autorizacion_'] = $this->numero_autorizacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['id_portafolio_'] = $this->id_portafolio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['modalidad_servicios_'] = $this->modalidad_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['grupo_servicios_'] = $this->grupo_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['codigo_servicios_'] = $this->codigo_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['finalidad_consulta_'] = $this->finalidad_consulta_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['causa_externa_'] = $this->causa_externa_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['tipo_usuario_'] = $this->tipo_usuario_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_contrato_'] = $this->numero_contrato_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_poliza_'] = $this->numero_poliza_;
          }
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
      $NM_val_form['medico_'] = $this->medico_;
      $NM_val_form['paciente_'] = $this->paciente_;
      $NM_val_form['convenio_'] = $this->convenio_;
      $NM_val_form['fecha_'] = $this->fecha_;
      $NM_val_form['numero_autorizacion_'] = $this->numero_autorizacion_;
      $NM_val_form['id_portafolio_'] = $this->id_portafolio_;
      $NM_val_form['modalidad_servicios_'] = $this->modalidad_servicios_;
      $NM_val_form['grupo_servicios_'] = $this->grupo_servicios_;
      $NM_val_form['codigo_servicios_'] = $this->codigo_servicios_;
      $NM_val_form['finalidad_consulta_'] = $this->finalidad_consulta_;
      $NM_val_form['causa_externa_'] = $this->causa_externa_;
      $NM_val_form['tipo_usuario_'] = $this->tipo_usuario_;
      $NM_val_form['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
      $NM_val_form['numero_contrato_'] = $this->numero_contrato_;
      $NM_val_form['numero_poliza_'] = $this->numero_poliza_;
      $NM_val_form['id_consulta_'] = $this->id_consulta_;
      $NM_val_form['cita_'] = $this->cita_;
      $NM_val_form['consulta_'] = $this->consulta_;
      $NM_val_form['control_'] = $this->control_;
      $NM_val_form['departamento_'] = $this->departamento_;
      $NM_val_form['ciudad_'] = $this->ciudad_;
      $NM_val_form['nombre_ac_'] = $this->nombre_ac_;
      $NM_val_form['parentesco_ac_'] = $this->parentesco_ac_;
      $NM_val_form['responsable_ac_'] = $this->responsable_ac_;
      $NM_val_form['telefono_ac_'] = $this->telefono_ac_;
      $NM_val_form['codigo_consulta_'] = $this->codigo_consulta_;
      $NM_val_form['edad_'] = $this->edad_;
      $NM_val_form['motivo_consulta_'] = $this->motivo_consulta_;
      $NM_val_form['enf_actual_'] = $this->enf_actual_;
      $NM_val_form['origen_enfermedad_'] = $this->origen_enfermedad_;
      $NM_val_form['lab_tipo_consulta_'] = $this->lab_tipo_consulta_;
      $NM_val_form['lab_aptitud_especifica_'] = $this->lab_aptitud_especifica_;
      $NM_val_form['lab_empresa_'] = $this->lab_empresa_;
      $NM_val_form['lab_cargo_'] = $this->lab_cargo_;
      $NM_val_form['lab_paraclinicos_'] = $this->lab_paraclinicos_;
      $NM_val_form['temperatura_'] = $this->temperatura_;
      $NM_val_form['presion_sistolica_'] = $this->presion_sistolica_;
      $NM_val_form['presion_diastolica_'] = $this->presion_diastolica_;
      $NM_val_form['saturometria_'] = $this->saturometria_;
      $NM_val_form['frec_respiratoria_'] = $this->frec_respiratoria_;
      $NM_val_form['frec_cardiaca_'] = $this->frec_cardiaca_;
      $NM_val_form['talla_'] = $this->talla_;
      $NM_val_form['peso_'] = $this->peso_;
      $NM_val_form['imc_'] = $this->imc_;
      $NM_val_form['hallazgos_'] = $this->hallazgos_;
      $NM_val_form['sist_osteo_'] = $this->sist_osteo_;
      $NM_val_form['sist_neuro_'] = $this->sist_neuro_;
      $NM_val_form['sist_respiratorio_'] = $this->sist_respiratorio_;
      $NM_val_form['sist_gastro_'] = $this->sist_gastro_;
      $NM_val_form['sist_cardio_'] = $this->sist_cardio_;
      $NM_val_form['sist_endo_'] = $this->sist_endo_;
      $NM_val_form['sist_hema_'] = $this->sist_hema_;
      $NM_val_form['sist_renal_'] = $this->sist_renal_;
      $NM_val_form['sist_otros_'] = $this->sist_otros_;
      $NM_val_form['analisis_'] = $this->analisis_;
      $NM_val_form['recomendaciones_'] = $this->recomendaciones_;
      $NM_val_form['dias_incapacidad_'] = $this->dias_incapacidad_;
      $NM_val_form['fecha_incap_'] = $this->fecha_incap_;
      $NM_val_form['telemedicina_'] = $this->telemedicina_;
      $NM_val_form['estado_'] = $this->estado_;
      $NM_val_form['remision_'] = $this->remision_;
      $NM_val_form['np_inicio_curso_'] = $this->np_inicio_curso_;
      $NM_val_form['np_episodios_'] = $this->np_episodios_;
      $NM_val_form['np_factores_'] = $this->np_factores_;
      $NM_val_form['np_personalidad_'] = $this->np_personalidad_;
      $NM_val_form['np_filosofia_'] = $this->np_filosofia_;
      $NM_val_form['nombre_responsable_'] = $this->nombre_responsable_;
      $NM_val_form['tel_responsable_'] = $this->tel_responsable_;
      $NM_val_form['parentesco_resp_'] = $this->parentesco_resp_;
      if ($this->id_consulta_ === "" || is_null($this->id_consulta_))  
      { 
          $this->id_consulta_ = 0;
      } 
      if ($this->cita_ === "" || is_null($this->cita_))  
      { 
          $this->cita_ = 0;
          $this->sc_force_zero[] = 'cita_';
      } 
      if ($this->consulta_ === "" || is_null($this->consulta_))  
      { 
          $this->consulta_ = 0;
          $this->sc_force_zero[] = 'consulta_';
      } 
      if ($this->control_ === "" || is_null($this->control_))  
      { 
          $this->control_ = 0;
          $this->sc_force_zero[] = 'control_';
      } 
      if ($this->departamento_ === "" || is_null($this->departamento_))  
      { 
          $this->departamento_ = 0;
          $this->sc_force_zero[] = 'departamento_';
      } 
      if ($this->ciudad_ === "" || is_null($this->ciudad_))  
      { 
          $this->ciudad_ = 0;
          $this->sc_force_zero[] = 'ciudad_';
      } 
      if ($this->responsable_ac_ === "" || is_null($this->responsable_ac_))  
      { 
          $this->responsable_ac_ = 0;
          $this->sc_force_zero[] = 'responsable_ac_';
      } 
      if ($this->origen_enfermedad_ === "" || is_null($this->origen_enfermedad_))  
      { 
          $this->origen_enfermedad_ = 0;
          $this->sc_force_zero[] = 'origen_enfermedad_';
      } 
      if ($this->lab_empresa_ === "" || is_null($this->lab_empresa_))  
      { 
          $this->lab_empresa_ = 0;
          $this->sc_force_zero[] = 'lab_empresa_';
      } 
      if ($this->temperatura_ === "" || is_null($this->temperatura_))  
      { 
          $this->temperatura_ = 0;
          $this->sc_force_zero[] = 'temperatura_';
      } 
      if ($this->presion_sistolica_ === "" || is_null($this->presion_sistolica_))  
      { 
          $this->presion_sistolica_ = 0;
          $this->sc_force_zero[] = 'presion_sistolica_';
      } 
      if ($this->presion_diastolica_ === "" || is_null($this->presion_diastolica_))  
      { 
          $this->presion_diastolica_ = 0;
          $this->sc_force_zero[] = 'presion_diastolica_';
      } 
      if ($this->saturometria_ === "" || is_null($this->saturometria_))  
      { 
          $this->saturometria_ = 0;
          $this->sc_force_zero[] = 'saturometria_';
      } 
      if ($this->frec_respiratoria_ === "" || is_null($this->frec_respiratoria_))  
      { 
          $this->frec_respiratoria_ = 0;
          $this->sc_force_zero[] = 'frec_respiratoria_';
      } 
      if ($this->frec_cardiaca_ === "" || is_null($this->frec_cardiaca_))  
      { 
          $this->frec_cardiaca_ = 0;
          $this->sc_force_zero[] = 'frec_cardiaca_';
      } 
      if ($this->talla_ === "" || is_null($this->talla_))  
      { 
          $this->talla_ = 0;
          $this->sc_force_zero[] = 'talla_';
      } 
      if ($this->peso_ === "" || is_null($this->peso_))  
      { 
          $this->peso_ = 0;
          $this->sc_force_zero[] = 'peso_';
      } 
      if ($this->imc_ === "" || is_null($this->imc_))  
      { 
          $this->imc_ = 0;
          $this->sc_force_zero[] = 'imc_';
      } 
      if ($this->dias_incapacidad_ === "" || is_null($this->dias_incapacidad_))  
      { 
          $this->dias_incapacidad_ = 0;
          $this->sc_force_zero[] = 'dias_incapacidad_';
      } 
      if ($this->telemedicina_ === "" || is_null($this->telemedicina_))  
      { 
          $this->telemedicina_ = 0;
          $this->sc_force_zero[] = 'telemedicina_';
      } 
      if ($this->estado_ === "" || is_null($this->estado_))  
      { 
          $this->estado_ = 0;
          $this->sc_force_zero[] = 'estado_';
      } 
      if ($this->id_portafolio_ === "" || is_null($this->id_portafolio_))  
      { 
          $this->id_portafolio_ = 0;
          $this->sc_force_zero[] = 'id_portafolio_';
      } 
      if ($this->convenio_ === "" || is_null($this->convenio_))  
      { 
          $this->convenio_ = 0;
          $this->sc_force_zero[] = 'convenio_';
      } 
      if ($this->remision_ === "" || is_null($this->remision_))  
      { 
          $this->remision_ = 0;
          $this->sc_force_zero[] = 'remision_';
      } 
      if ($this->cobertura_plan_beneficios_ === "" || is_null($this->cobertura_plan_beneficios_))  
      { 
          $this->cobertura_plan_beneficios_ = 0;
          $this->sc_force_zero[] = 'cobertura_plan_beneficios_';
      } 
      if ($this->modalidad_servicios_ === "" || is_null($this->modalidad_servicios_))  
      { 
          $this->modalidad_servicios_ = 0;
          $this->sc_force_zero[] = 'modalidad_servicios_';
      } 
      if ($this->grupo_servicios_ === "" || is_null($this->grupo_servicios_))  
      { 
          $this->grupo_servicios_ = 0;
          $this->sc_force_zero[] = 'grupo_servicios_';
      } 
      if ($this->codigo_servicios_ === "" || is_null($this->codigo_servicios_))  
      { 
          $this->codigo_servicios_ = 0;
          $this->sc_force_zero[] = 'codigo_servicios_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_ == "")  
          { 
              $this->fecha_ = "null"; 
              $NM_val_null[] = "fecha_";
          } 
          $this->nombre_ac__before_qstr = $this->nombre_ac_;
          $this->nombre_ac_ = substr($this->Db->qstr($this->nombre_ac_), 1, -1); 
          if ($this->nombre_ac_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_ac_ = "null"; 
              $NM_val_null[] = "nombre_ac_";
          } 
          $this->parentesco_ac__before_qstr = $this->parentesco_ac_;
          $this->parentesco_ac_ = substr($this->Db->qstr($this->parentesco_ac_), 1, -1); 
          if ($this->parentesco_ac_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parentesco_ac_ = "null"; 
              $NM_val_null[] = "parentesco_ac_";
          } 
          $this->telefono_ac__before_qstr = $this->telefono_ac_;
          $this->telefono_ac_ = substr($this->Db->qstr($this->telefono_ac_), 1, -1); 
          if ($this->telefono_ac_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->telefono_ac_ = "null"; 
              $NM_val_null[] = "telefono_ac_";
          } 
          $this->codigo_consulta__before_qstr = $this->codigo_consulta_;
          $this->codigo_consulta_ = substr($this->Db->qstr($this->codigo_consulta_), 1, -1); 
          if ($this->codigo_consulta_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codigo_consulta_ = "null"; 
              $NM_val_null[] = "codigo_consulta_";
          } 
          $this->finalidad_consulta__before_qstr = $this->finalidad_consulta_;
          $this->finalidad_consulta_ = substr($this->Db->qstr($this->finalidad_consulta_), 1, -1); 
          if ($this->finalidad_consulta_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->finalidad_consulta_ = "null"; 
              $NM_val_null[] = "finalidad_consulta_";
          } 
          $this->causa_externa__before_qstr = $this->causa_externa_;
          $this->causa_externa_ = substr($this->Db->qstr($this->causa_externa_), 1, -1); 
          if ($this->causa_externa_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->causa_externa_ = "null"; 
              $NM_val_null[] = "causa_externa_";
          } 
          $this->edad__before_qstr = $this->edad_;
          $this->edad_ = substr($this->Db->qstr($this->edad_), 1, -1); 
          if ($this->edad_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->edad_ = "null"; 
              $NM_val_null[] = "edad_";
          } 
          $this->motivo_consulta__before_qstr = $this->motivo_consulta_;
          $this->motivo_consulta_ = substr($this->Db->qstr($this->motivo_consulta_), 1, -1); 
          if ($this->motivo_consulta_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->motivo_consulta_ = "null"; 
              $NM_val_null[] = "motivo_consulta_";
          } 
          $this->enf_actual__before_qstr = $this->enf_actual_;
          $this->enf_actual_ = substr($this->Db->qstr($this->enf_actual_), 1, -1); 
          if ($this->enf_actual_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->enf_actual_ = "null"; 
              $NM_val_null[] = "enf_actual_";
          } 
          $this->lab_tipo_consulta__before_qstr = $this->lab_tipo_consulta_;
          $this->lab_tipo_consulta_ = substr($this->Db->qstr($this->lab_tipo_consulta_), 1, -1); 
          if ($this->lab_tipo_consulta_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_tipo_consulta_ = "null"; 
              $NM_val_null[] = "lab_tipo_consulta_";
          } 
          $this->lab_aptitud_especifica__before_qstr = $this->lab_aptitud_especifica_;
          $this->lab_aptitud_especifica_ = substr($this->Db->qstr($this->lab_aptitud_especifica_), 1, -1); 
          if ($this->lab_aptitud_especifica_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_aptitud_especifica_ = "null"; 
              $NM_val_null[] = "lab_aptitud_especifica_";
          } 
          $this->lab_cargo__before_qstr = $this->lab_cargo_;
          $this->lab_cargo_ = substr($this->Db->qstr($this->lab_cargo_), 1, -1); 
          if ($this->lab_cargo_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_cargo_ = "null"; 
              $NM_val_null[] = "lab_cargo_";
          } 
          $this->lab_paraclinicos__before_qstr = $this->lab_paraclinicos_;
          $this->lab_paraclinicos_ = substr($this->Db->qstr($this->lab_paraclinicos_), 1, -1); 
          if ($this->lab_paraclinicos_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_paraclinicos_ = "null"; 
              $NM_val_null[] = "lab_paraclinicos_";
          } 
          $this->hallazgos__before_qstr = $this->hallazgos_;
          $this->hallazgos_ = substr($this->Db->qstr($this->hallazgos_), 1, -1); 
          if ($this->hallazgos_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->hallazgos_ = "null"; 
              $NM_val_null[] = "hallazgos_";
          } 
          $this->sist_osteo__before_qstr = $this->sist_osteo_;
          $this->sist_osteo_ = substr($this->Db->qstr($this->sist_osteo_), 1, -1); 
          if ($this->sist_osteo_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_osteo_ = "null"; 
              $NM_val_null[] = "sist_osteo_";
          } 
          $this->sist_neuro__before_qstr = $this->sist_neuro_;
          $this->sist_neuro_ = substr($this->Db->qstr($this->sist_neuro_), 1, -1); 
          if ($this->sist_neuro_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_neuro_ = "null"; 
              $NM_val_null[] = "sist_neuro_";
          } 
          $this->sist_respiratorio__before_qstr = $this->sist_respiratorio_;
          $this->sist_respiratorio_ = substr($this->Db->qstr($this->sist_respiratorio_), 1, -1); 
          if ($this->sist_respiratorio_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_respiratorio_ = "null"; 
              $NM_val_null[] = "sist_respiratorio_";
          } 
          $this->sist_gastro__before_qstr = $this->sist_gastro_;
          $this->sist_gastro_ = substr($this->Db->qstr($this->sist_gastro_), 1, -1); 
          if ($this->sist_gastro_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_gastro_ = "null"; 
              $NM_val_null[] = "sist_gastro_";
          } 
          $this->sist_cardio__before_qstr = $this->sist_cardio_;
          $this->sist_cardio_ = substr($this->Db->qstr($this->sist_cardio_), 1, -1); 
          if ($this->sist_cardio_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_cardio_ = "null"; 
              $NM_val_null[] = "sist_cardio_";
          } 
          $this->sist_endo__before_qstr = $this->sist_endo_;
          $this->sist_endo_ = substr($this->Db->qstr($this->sist_endo_), 1, -1); 
          if ($this->sist_endo_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_endo_ = "null"; 
              $NM_val_null[] = "sist_endo_";
          } 
          $this->sist_hema__before_qstr = $this->sist_hema_;
          $this->sist_hema_ = substr($this->Db->qstr($this->sist_hema_), 1, -1); 
          if ($this->sist_hema_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_hema_ = "null"; 
              $NM_val_null[] = "sist_hema_";
          } 
          $this->sist_renal__before_qstr = $this->sist_renal_;
          $this->sist_renal_ = substr($this->Db->qstr($this->sist_renal_), 1, -1); 
          if ($this->sist_renal_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_renal_ = "null"; 
              $NM_val_null[] = "sist_renal_";
          } 
          $this->sist_otros__before_qstr = $this->sist_otros_;
          $this->sist_otros_ = substr($this->Db->qstr($this->sist_otros_), 1, -1); 
          if ($this->sist_otros_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_otros_ = "null"; 
              $NM_val_null[] = "sist_otros_";
          } 
          $this->analisis__before_qstr = $this->analisis_;
          $this->analisis_ = substr($this->Db->qstr($this->analisis_), 1, -1); 
          if ($this->analisis_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->analisis_ = "null"; 
              $NM_val_null[] = "analisis_";
          } 
          $this->recomendaciones__before_qstr = $this->recomendaciones_;
          $this->recomendaciones_ = substr($this->Db->qstr($this->recomendaciones_), 1, -1); 
          if ($this->recomendaciones_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->recomendaciones_ = "null"; 
              $NM_val_null[] = "recomendaciones_";
          } 
          if ($this->fecha_incap_ == "")  
          { 
              $this->fecha_incap_ = "null"; 
              $NM_val_null[] = "fecha_incap_";
          } 
          $this->np_inicio_curso__before_qstr = $this->np_inicio_curso_;
          $this->np_inicio_curso_ = substr($this->Db->qstr($this->np_inicio_curso_), 1, -1); 
          if ($this->np_inicio_curso_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_inicio_curso_ = "null"; 
              $NM_val_null[] = "np_inicio_curso_";
          } 
          $this->np_episodios__before_qstr = $this->np_episodios_;
          $this->np_episodios_ = substr($this->Db->qstr($this->np_episodios_), 1, -1); 
          if ($this->np_episodios_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_episodios_ = "null"; 
              $NM_val_null[] = "np_episodios_";
          } 
          $this->np_factores__before_qstr = $this->np_factores_;
          $this->np_factores_ = substr($this->Db->qstr($this->np_factores_), 1, -1); 
          if ($this->np_factores_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_factores_ = "null"; 
              $NM_val_null[] = "np_factores_";
          } 
          $this->np_personalidad__before_qstr = $this->np_personalidad_;
          $this->np_personalidad_ = substr($this->Db->qstr($this->np_personalidad_), 1, -1); 
          if ($this->np_personalidad_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_personalidad_ = "null"; 
              $NM_val_null[] = "np_personalidad_";
          } 
          $this->np_filosofia__before_qstr = $this->np_filosofia_;
          $this->np_filosofia_ = substr($this->Db->qstr($this->np_filosofia_), 1, -1); 
          if ($this->np_filosofia_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_filosofia_ = "null"; 
              $NM_val_null[] = "np_filosofia_";
          } 
          $this->nombre_responsable__before_qstr = $this->nombre_responsable_;
          $this->nombre_responsable_ = substr($this->Db->qstr($this->nombre_responsable_), 1, -1); 
          if ($this->nombre_responsable_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_responsable_ = "null"; 
              $NM_val_null[] = "nombre_responsable_";
          } 
          $this->tel_responsable__before_qstr = $this->tel_responsable_;
          $this->tel_responsable_ = substr($this->Db->qstr($this->tel_responsable_), 1, -1); 
          if ($this->tel_responsable_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tel_responsable_ = "null"; 
              $NM_val_null[] = "tel_responsable_";
          } 
          $this->parentesco_resp__before_qstr = $this->parentesco_resp_;
          $this->parentesco_resp_ = substr($this->Db->qstr($this->parentesco_resp_), 1, -1); 
          if ($this->parentesco_resp_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parentesco_resp_ = "null"; 
              $NM_val_null[] = "parentesco_resp_";
          } 
          $this->tipo_usuario__before_qstr = $this->tipo_usuario_;
          $this->tipo_usuario_ = substr($this->Db->qstr($this->tipo_usuario_), 1, -1); 
          if ($this->tipo_usuario_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tipo_usuario_ = "null"; 
              $NM_val_null[] = "tipo_usuario_";
          } 
          $this->numero_autorizacion__before_qstr = $this->numero_autorizacion_;
          $this->numero_autorizacion_ = substr($this->Db->qstr($this->numero_autorizacion_), 1, -1); 
          if ($this->numero_autorizacion_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->numero_autorizacion_ = "null"; 
              $NM_val_null[] = "numero_autorizacion_";
          } 
          $this->numero_contrato__before_qstr = $this->numero_contrato_;
          $this->numero_contrato_ = substr($this->Db->qstr($this->numero_contrato_), 1, -1); 
          if ($this->numero_contrato_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->numero_contrato_ = "null"; 
              $NM_val_null[] = "numero_contrato_";
          } 
          $this->numero_poliza__before_qstr = $this->numero_poliza_;
          $this->numero_poliza_ = substr($this->Db->qstr($this->numero_poliza_), 1, -1); 
          if ($this->numero_poliza_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->numero_poliza_ = "null"; 
              $NM_val_null[] = "numero_poliza_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 gs_form_auditoria_consultas_pack_ajax_response();
              }
              exit; 
          }  
          $bUpdateOk = true;
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Campos_Mens_erro = $this->Ini->Nm_lang['lang_errm_nfnd']; 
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
                  $SC_fields_update[] = "fecha = #$this->fecha_#, finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = EXTEND('$this->fecha_', YEAR TO FRACTION), finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", finalidad_consulta = '$this->finalidad_consulta_', causa_externa = '$this->causa_externa_', id_portafolio = $this->id_portafolio_, convenio = $this->convenio_, tipo_usuario = '$this->tipo_usuario_', numero_autorizacion = '$this->numero_autorizacion_', cobertura_plan_beneficios = $this->cobertura_plan_beneficios_, numero_contrato = '$this->numero_contrato_', numero_poliza = '$this->numero_poliza_', modalidad_servicios = $this->modalidad_servicios_, grupo_servicios = $this->grupo_servicios_, codigo_servicios = $this->codigo_servicios_"; 
              } 
              if (isset($NM_val_form['cita_']) && $NM_val_form['cita_'] != $this->nmgp_dados_select['cita_']) 
              { 
                  $SC_fields_update[] = "cita = $this->cita_"; 
              } 
              if (isset($NM_val_form['consulta_']) && $NM_val_form['consulta_'] != $this->nmgp_dados_select['consulta_']) 
              { 
                  $SC_fields_update[] = "consulta = $this->consulta_"; 
              } 
              if (isset($NM_val_form['control_']) && $NM_val_form['control_'] != $this->nmgp_dados_select['control_']) 
              { 
                  $SC_fields_update[] = "control = $this->control_"; 
              } 
              if (isset($NM_val_form['departamento_']) && $NM_val_form['departamento_'] != $this->nmgp_dados_select['departamento_']) 
              { 
                  $SC_fields_update[] = "departamento = $this->departamento_"; 
              } 
              if (isset($NM_val_form['ciudad_']) && $NM_val_form['ciudad_'] != $this->nmgp_dados_select['ciudad_']) 
              { 
                  $SC_fields_update[] = "ciudad = $this->ciudad_"; 
              } 
              if (isset($NM_val_form['nombre_ac_']) && $NM_val_form['nombre_ac_'] != $this->nmgp_dados_select['nombre_ac_']) 
              { 
                  $SC_fields_update[] = "nombre_ac = '$this->nombre_ac_'"; 
              } 
              if (isset($NM_val_form['parentesco_ac_']) && $NM_val_form['parentesco_ac_'] != $this->nmgp_dados_select['parentesco_ac_']) 
              { 
                  $SC_fields_update[] = "parentesco_ac = '$this->parentesco_ac_'"; 
              } 
              if (isset($NM_val_form['responsable_ac_']) && $NM_val_form['responsable_ac_'] != $this->nmgp_dados_select['responsable_ac_']) 
              { 
                  $SC_fields_update[] = "responsable_ac = $this->responsable_ac_"; 
              } 
              if (isset($NM_val_form['telefono_ac_']) && $NM_val_form['telefono_ac_'] != $this->nmgp_dados_select['telefono_ac_']) 
              { 
                  $SC_fields_update[] = "telefono_ac = '$this->telefono_ac_'"; 
              } 
              if (isset($NM_val_form['codigo_consulta_']) && $NM_val_form['codigo_consulta_'] != $this->nmgp_dados_select['codigo_consulta_']) 
              { 
                  $SC_fields_update[] = "codigo_consulta = '$this->codigo_consulta_'"; 
              } 
              if (isset($NM_val_form['edad_']) && $NM_val_form['edad_'] != $this->nmgp_dados_select['edad_']) 
              { 
                  $SC_fields_update[] = "edad = '$this->edad_'"; 
              } 
              if (isset($NM_val_form['motivo_consulta_']) && $NM_val_form['motivo_consulta_'] != $this->nmgp_dados_select['motivo_consulta_']) 
              { 
                  $SC_fields_update[] = "motivo_consulta = '$this->motivo_consulta_'"; 
              } 
              if (isset($NM_val_form['enf_actual_']) && $NM_val_form['enf_actual_'] != $this->nmgp_dados_select['enf_actual_']) 
              { 
                  $SC_fields_update[] = "enf_actual = '$this->enf_actual_'"; 
              } 
              if (isset($NM_val_form['origen_enfermedad_']) && $NM_val_form['origen_enfermedad_'] != $this->nmgp_dados_select['origen_enfermedad_']) 
              { 
                  $SC_fields_update[] = "origen_enfermedad = $this->origen_enfermedad_"; 
              } 
              if (isset($NM_val_form['lab_tipo_consulta_']) && $NM_val_form['lab_tipo_consulta_'] != $this->nmgp_dados_select['lab_tipo_consulta_']) 
              { 
                  $SC_fields_update[] = "lab_tipo_consulta = '$this->lab_tipo_consulta_'"; 
              } 
              if (isset($NM_val_form['lab_aptitud_especifica_']) && $NM_val_form['lab_aptitud_especifica_'] != $this->nmgp_dados_select['lab_aptitud_especifica_']) 
              { 
                  $SC_fields_update[] = "lab_aptitud_especifica = '$this->lab_aptitud_especifica_'"; 
              } 
              if (isset($NM_val_form['lab_empresa_']) && $NM_val_form['lab_empresa_'] != $this->nmgp_dados_select['lab_empresa_']) 
              { 
                  $SC_fields_update[] = "lab_empresa = $this->lab_empresa_"; 
              } 
              if (isset($NM_val_form['lab_cargo_']) && $NM_val_form['lab_cargo_'] != $this->nmgp_dados_select['lab_cargo_']) 
              { 
                  $SC_fields_update[] = "lab_cargo = '$this->lab_cargo_'"; 
              } 
              if (isset($NM_val_form['lab_paraclinicos_']) && $NM_val_form['lab_paraclinicos_'] != $this->nmgp_dados_select['lab_paraclinicos_']) 
              { 
                  $SC_fields_update[] = "lab_paraclinicos = '$this->lab_paraclinicos_'"; 
              } 
              if (isset($NM_val_form['temperatura_']) && $NM_val_form['temperatura_'] != $this->nmgp_dados_select['temperatura_']) 
              { 
                  $SC_fields_update[] = "temperatura = $this->temperatura_"; 
              } 
              if (isset($NM_val_form['presion_sistolica_']) && $NM_val_form['presion_sistolica_'] != $this->nmgp_dados_select['presion_sistolica_']) 
              { 
                  $SC_fields_update[] = "presion_sistolica = $this->presion_sistolica_"; 
              } 
              if (isset($NM_val_form['presion_diastolica_']) && $NM_val_form['presion_diastolica_'] != $this->nmgp_dados_select['presion_diastolica_']) 
              { 
                  $SC_fields_update[] = "presion_diastolica = $this->presion_diastolica_"; 
              } 
              if (isset($NM_val_form['saturometria_']) && $NM_val_form['saturometria_'] != $this->nmgp_dados_select['saturometria_']) 
              { 
                  $SC_fields_update[] = "saturometria = $this->saturometria_"; 
              } 
              if (isset($NM_val_form['frec_respiratoria_']) && $NM_val_form['frec_respiratoria_'] != $this->nmgp_dados_select['frec_respiratoria_']) 
              { 
                  $SC_fields_update[] = "frec_respiratoria = $this->frec_respiratoria_"; 
              } 
              if (isset($NM_val_form['frec_cardiaca_']) && $NM_val_form['frec_cardiaca_'] != $this->nmgp_dados_select['frec_cardiaca_']) 
              { 
                  $SC_fields_update[] = "frec_cardiaca = $this->frec_cardiaca_"; 
              } 
              if (isset($NM_val_form['talla_']) && $NM_val_form['talla_'] != $this->nmgp_dados_select['talla_']) 
              { 
                  $SC_fields_update[] = "talla = $this->talla_"; 
              } 
              if (isset($NM_val_form['peso_']) && $NM_val_form['peso_'] != $this->nmgp_dados_select['peso_']) 
              { 
                  $SC_fields_update[] = "peso = $this->peso_"; 
              } 
              if (isset($NM_val_form['imc_']) && $NM_val_form['imc_'] != $this->nmgp_dados_select['imc_']) 
              { 
                  $SC_fields_update[] = "imc = $this->imc_"; 
              } 
              if (isset($NM_val_form['hallazgos_']) && $NM_val_form['hallazgos_'] != $this->nmgp_dados_select['hallazgos_']) 
              { 
                  $SC_fields_update[] = "hallazgos = '$this->hallazgos_'"; 
              } 
              if (isset($NM_val_form['sist_osteo_']) && $NM_val_form['sist_osteo_'] != $this->nmgp_dados_select['sist_osteo_']) 
              { 
                  $SC_fields_update[] = "sist_osteo = '$this->sist_osteo_'"; 
              } 
              if (isset($NM_val_form['sist_neuro_']) && $NM_val_form['sist_neuro_'] != $this->nmgp_dados_select['sist_neuro_']) 
              { 
                  $SC_fields_update[] = "sist_neuro = '$this->sist_neuro_'"; 
              } 
              if (isset($NM_val_form['sist_respiratorio_']) && $NM_val_form['sist_respiratorio_'] != $this->nmgp_dados_select['sist_respiratorio_']) 
              { 
                  $SC_fields_update[] = "sist_respiratorio = '$this->sist_respiratorio_'"; 
              } 
              if (isset($NM_val_form['sist_gastro_']) && $NM_val_form['sist_gastro_'] != $this->nmgp_dados_select['sist_gastro_']) 
              { 
                  $SC_fields_update[] = "sist_gastro = '$this->sist_gastro_'"; 
              } 
              if (isset($NM_val_form['sist_cardio_']) && $NM_val_form['sist_cardio_'] != $this->nmgp_dados_select['sist_cardio_']) 
              { 
                  $SC_fields_update[] = "sist_cardio = '$this->sist_cardio_'"; 
              } 
              if (isset($NM_val_form['sist_endo_']) && $NM_val_form['sist_endo_'] != $this->nmgp_dados_select['sist_endo_']) 
              { 
                  $SC_fields_update[] = "sist_endo = '$this->sist_endo_'"; 
              } 
              if (isset($NM_val_form['sist_hema_']) && $NM_val_form['sist_hema_'] != $this->nmgp_dados_select['sist_hema_']) 
              { 
                  $SC_fields_update[] = "sist_hema = '$this->sist_hema_'"; 
              } 
              if (isset($NM_val_form['sist_renal_']) && $NM_val_form['sist_renal_'] != $this->nmgp_dados_select['sist_renal_']) 
              { 
                  $SC_fields_update[] = "sist_renal = '$this->sist_renal_'"; 
              } 
              if (isset($NM_val_form['sist_otros_']) && $NM_val_form['sist_otros_'] != $this->nmgp_dados_select['sist_otros_']) 
              { 
                  $SC_fields_update[] = "sist_otros = '$this->sist_otros_'"; 
              } 
              if (isset($NM_val_form['analisis_']) && $NM_val_form['analisis_'] != $this->nmgp_dados_select['analisis_']) 
              { 
                  $SC_fields_update[] = "analisis = '$this->analisis_'"; 
              } 
              if (isset($NM_val_form['recomendaciones_']) && $NM_val_form['recomendaciones_'] != $this->nmgp_dados_select['recomendaciones_']) 
              { 
                  $SC_fields_update[] = "recomendaciones = '$this->recomendaciones_'"; 
              } 
              if (isset($NM_val_form['dias_incapacidad_']) && $NM_val_form['dias_incapacidad_'] != $this->nmgp_dados_select['dias_incapacidad_']) 
              { 
                  $SC_fields_update[] = "dias_incapacidad = $this->dias_incapacidad_"; 
              } 
              if (isset($NM_val_form['fecha_incap_']) && $NM_val_form['fecha_incap_'] != $this->nmgp_dados_select['fecha_incap_']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_incap = #$this->fecha_incap_#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_incap = EXTEND('" . $this->fecha_incap_ . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_incap = " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['telemedicina_']) && $NM_val_form['telemedicina_'] != $this->nmgp_dados_select['telemedicina_']) 
              { 
                  $SC_fields_update[] = "telemedicina = $this->telemedicina_"; 
              } 
              if (isset($NM_val_form['estado_']) && $NM_val_form['estado_'] != $this->nmgp_dados_select['estado_']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado_"; 
              } 
              if (isset($NM_val_form['remision_']) && $NM_val_form['remision_'] != $this->nmgp_dados_select['remision_']) 
              { 
                  $SC_fields_update[] = "remision = $this->remision_"; 
              } 
              if (isset($NM_val_form['np_inicio_curso_']) && $NM_val_form['np_inicio_curso_'] != $this->nmgp_dados_select['np_inicio_curso_']) 
              { 
                  $SC_fields_update[] = "np_inicio_curso = '$this->np_inicio_curso_'"; 
              } 
              if (isset($NM_val_form['np_episodios_']) && $NM_val_form['np_episodios_'] != $this->nmgp_dados_select['np_episodios_']) 
              { 
                  $SC_fields_update[] = "np_episodios = '$this->np_episodios_'"; 
              } 
              if (isset($NM_val_form['np_factores_']) && $NM_val_form['np_factores_'] != $this->nmgp_dados_select['np_factores_']) 
              { 
                  $SC_fields_update[] = "np_factores = '$this->np_factores_'"; 
              } 
              if (isset($NM_val_form['np_personalidad_']) && $NM_val_form['np_personalidad_'] != $this->nmgp_dados_select['np_personalidad_']) 
              { 
                  $SC_fields_update[] = "np_personalidad = '$this->np_personalidad_'"; 
              } 
              if (isset($NM_val_form['np_filosofia_']) && $NM_val_form['np_filosofia_'] != $this->nmgp_dados_select['np_filosofia_']) 
              { 
                  $SC_fields_update[] = "np_filosofia = '$this->np_filosofia_'"; 
              } 
              if (isset($NM_val_form['nombre_responsable_']) && $NM_val_form['nombre_responsable_'] != $this->nmgp_dados_select['nombre_responsable_']) 
              { 
                  $SC_fields_update[] = "nombre_responsable = '$this->nombre_responsable_'"; 
              } 
              if (isset($NM_val_form['tel_responsable_']) && $NM_val_form['tel_responsable_'] != $this->nmgp_dados_select['tel_responsable_']) 
              { 
                  $SC_fields_update[] = "tel_responsable = '$this->tel_responsable_'"; 
              } 
              if (isset($NM_val_form['parentesco_resp_']) && $NM_val_form['parentesco_resp_'] != $this->nmgp_dados_select['parentesco_resp_']) 
              { 
                  $SC_fields_update[] = "parentesco_resp = '$this->parentesco_resp_'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta_ ";  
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
                                  gs_form_auditoria_consultas_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->nombre_ac_ = $this->nombre_ac__before_qstr;
              $this->parentesco_ac_ = $this->parentesco_ac__before_qstr;
              $this->telefono_ac_ = $this->telefono_ac__before_qstr;
              $this->codigo_consulta_ = $this->codigo_consulta__before_qstr;
              $this->finalidad_consulta_ = $this->finalidad_consulta__before_qstr;
              $this->causa_externa_ = $this->causa_externa__before_qstr;
              $this->edad_ = $this->edad__before_qstr;
              $this->motivo_consulta_ = $this->motivo_consulta__before_qstr;
              $this->enf_actual_ = $this->enf_actual__before_qstr;
              $this->lab_tipo_consulta_ = $this->lab_tipo_consulta__before_qstr;
              $this->lab_aptitud_especifica_ = $this->lab_aptitud_especifica__before_qstr;
              $this->lab_cargo_ = $this->lab_cargo__before_qstr;
              $this->lab_paraclinicos_ = $this->lab_paraclinicos__before_qstr;
              $this->hallazgos_ = $this->hallazgos__before_qstr;
              $this->sist_osteo_ = $this->sist_osteo__before_qstr;
              $this->sist_neuro_ = $this->sist_neuro__before_qstr;
              $this->sist_respiratorio_ = $this->sist_respiratorio__before_qstr;
              $this->sist_gastro_ = $this->sist_gastro__before_qstr;
              $this->sist_cardio_ = $this->sist_cardio__before_qstr;
              $this->sist_endo_ = $this->sist_endo__before_qstr;
              $this->sist_hema_ = $this->sist_hema__before_qstr;
              $this->sist_renal_ = $this->sist_renal__before_qstr;
              $this->sist_otros_ = $this->sist_otros__before_qstr;
              $this->analisis_ = $this->analisis__before_qstr;
              $this->recomendaciones_ = $this->recomendaciones__before_qstr;
              $this->np_inicio_curso_ = $this->np_inicio_curso__before_qstr;
              $this->np_episodios_ = $this->np_episodios__before_qstr;
              $this->np_factores_ = $this->np_factores__before_qstr;
              $this->np_personalidad_ = $this->np_personalidad__before_qstr;
              $this->np_filosofia_ = $this->np_filosofia__before_qstr;
              $this->nombre_responsable_ = $this->nombre_responsable__before_qstr;
              $this->tel_responsable_ = $this->tel_responsable__before_qstr;
              $this->parentesco_resp_ = $this->parentesco_resp__before_qstr;
              $this->tipo_usuario_ = $this->tipo_usuario__before_qstr;
              $this->numero_autorizacion_ = $this->numero_autorizacion__before_qstr;
              $this->numero_contrato_ = $this->numero_contrato__before_qstr;
              $this->numero_poliza_ = $this->numero_poliza__before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['finalidad_consulta_'])) { $this->finalidad_consulta_ = $NM_val_form['finalidad_consulta_']; }
              elseif (isset($this->finalidad_consulta_)) { $this->nm_limpa_alfa($this->finalidad_consulta_); }
              if     (isset($NM_val_form) && isset($NM_val_form['causa_externa_'])) { $this->causa_externa_ = $NM_val_form['causa_externa_']; }
              elseif (isset($this->causa_externa_)) { $this->nm_limpa_alfa($this->causa_externa_); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_portafolio_'])) { $this->id_portafolio_ = $NM_val_form['id_portafolio_']; }
              elseif (isset($this->id_portafolio_)) { $this->nm_limpa_alfa($this->id_portafolio_); }
              if     (isset($NM_val_form) && isset($NM_val_form['convenio_'])) { $this->convenio_ = $NM_val_form['convenio_']; }
              elseif (isset($this->convenio_)) { $this->nm_limpa_alfa($this->convenio_); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_usuario_'])) { $this->tipo_usuario_ = $NM_val_form['tipo_usuario_']; }
              elseif (isset($this->tipo_usuario_)) { $this->nm_limpa_alfa($this->tipo_usuario_); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_autorizacion_'])) { $this->numero_autorizacion_ = $NM_val_form['numero_autorizacion_']; }
              elseif (isset($this->numero_autorizacion_)) { $this->nm_limpa_alfa($this->numero_autorizacion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cobertura_plan_beneficios_'])) { $this->cobertura_plan_beneficios_ = $NM_val_form['cobertura_plan_beneficios_']; }
              elseif (isset($this->cobertura_plan_beneficios_)) { $this->nm_limpa_alfa($this->cobertura_plan_beneficios_); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_contrato_'])) { $this->numero_contrato_ = $NM_val_form['numero_contrato_']; }
              elseif (isset($this->numero_contrato_)) { $this->nm_limpa_alfa($this->numero_contrato_); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_poliza_'])) { $this->numero_poliza_ = $NM_val_form['numero_poliza_']; }
              elseif (isset($this->numero_poliza_)) { $this->nm_limpa_alfa($this->numero_poliza_); }
              if     (isset($NM_val_form) && isset($NM_val_form['modalidad_servicios_'])) { $this->modalidad_servicios_ = $NM_val_form['modalidad_servicios_']; }
              elseif (isset($this->modalidad_servicios_)) { $this->nm_limpa_alfa($this->modalidad_servicios_); }
              if     (isset($NM_val_form) && isset($NM_val_form['grupo_servicios_'])) { $this->grupo_servicios_ = $NM_val_form['grupo_servicios_']; }
              elseif (isset($this->grupo_servicios_)) { $this->nm_limpa_alfa($this->grupo_servicios_); }
              if     (isset($NM_val_form) && isset($NM_val_form['codigo_servicios_'])) { $this->codigo_servicios_ = $NM_val_form['codigo_servicios_']; }
              elseif (isset($this->codigo_servicios_)) { $this->nm_limpa_alfa($this->codigo_servicios_); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('medico_', 'paciente_', 'convenio_', 'fecha_', 'numero_autorizacion_', 'id_portafolio_', 'modalidad_servicios_', 'grupo_servicios_', 'codigo_servicios_', 'finalidad_consulta_', 'causa_externa_', 'tipo_usuario_', 'cobertura_plan_beneficios_', 'numero_contrato_', 'numero_poliza_'), $aDoNotUpdate);
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['medico_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['paciente_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['convenio_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['numero_autorizacion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_portafolio_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['modalidad_servicios_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['grupo_servicios_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['codigo_servicios_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['finalidad_consulta_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['causa_externa_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['tipo_usuario_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['numero_contrato_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['numero_poliza_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_consulta, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES ($this->cita_, $this->consulta_, $this->control_, #$this->fecha_#, $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, #$this->fecha_incap_#, $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, EXTEND('$this->fecha_', YEAR TO FRACTION), $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, EXTEND('$this->fecha_incap_', YEAR TO DAY), $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios) VALUES (" . $NM_seq_auto . "$this->cita_, $this->consulta_, $this->control_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->departamento_, $this->ciudad_, '$this->nombre_ac_', '$this->parentesco_ac_', $this->responsable_ac_, '$this->telefono_ac_', '$this->codigo_consulta_', '$this->finalidad_consulta_', '$this->causa_externa_', '$this->edad_', '$this->motivo_consulta_', '$this->enf_actual_', $this->origen_enfermedad_, '$this->lab_tipo_consulta_', '$this->lab_aptitud_especifica_', $this->lab_empresa_, '$this->lab_cargo_', '$this->lab_paraclinicos_', $this->temperatura_, $this->presion_sistolica_, $this->presion_diastolica_, $this->saturometria_, $this->frec_respiratoria_, $this->frec_cardiaca_, $this->talla_, $this->peso_, $this->imc_, '$this->hallazgos_', '$this->sist_osteo_', '$this->sist_neuro_', '$this->sist_respiratorio_', '$this->sist_gastro_', '$this->sist_cardio_', '$this->sist_endo_', '$this->sist_hema_', '$this->sist_renal_', '$this->sist_otros_', '$this->analisis_', '$this->recomendaciones_', $this->dias_incapacidad_, " . $this->Ini->date_delim . $this->fecha_incap_ . $this->Ini->date_delim1 . ", $this->telemedicina_, $this->estado_, $this->id_portafolio_, $this->convenio_, $this->remision_, '$this->np_inicio_curso_', '$this->np_episodios_', '$this->np_factores_', '$this->np_personalidad_', '$this->np_filosofia_', '$this->nombre_responsable_', '$this->tel_responsable_', '$this->parentesco_resp_', '$this->tipo_usuario_', '$this->numero_autorizacion_', $this->cobertura_plan_beneficios_, '$this->numero_contrato_', '$this->numero_poliza_', $this->modalidad_servicios_, $this->grupo_servicios_, $this->codigo_servicios_)"; 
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
                              gs_form_auditoria_consultas_pack_ajax_response();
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
                          gs_form_auditoria_consultas_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_consulta_ =  $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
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
                  $this->id_consulta_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->nombre_ac_ = $this->nombre_ac__before_qstr;
              $this->parentesco_ac_ = $this->parentesco_ac__before_qstr;
              $this->telefono_ac_ = $this->telefono_ac__before_qstr;
              $this->codigo_consulta_ = $this->codigo_consulta__before_qstr;
              $this->finalidad_consulta_ = $this->finalidad_consulta__before_qstr;
              $this->causa_externa_ = $this->causa_externa__before_qstr;
              $this->edad_ = $this->edad__before_qstr;
              $this->motivo_consulta_ = $this->motivo_consulta__before_qstr;
              $this->enf_actual_ = $this->enf_actual__before_qstr;
              $this->lab_tipo_consulta_ = $this->lab_tipo_consulta__before_qstr;
              $this->lab_aptitud_especifica_ = $this->lab_aptitud_especifica__before_qstr;
              $this->lab_cargo_ = $this->lab_cargo__before_qstr;
              $this->lab_paraclinicos_ = $this->lab_paraclinicos__before_qstr;
              $this->hallazgos_ = $this->hallazgos__before_qstr;
              $this->sist_osteo_ = $this->sist_osteo__before_qstr;
              $this->sist_neuro_ = $this->sist_neuro__before_qstr;
              $this->sist_respiratorio_ = $this->sist_respiratorio__before_qstr;
              $this->sist_gastro_ = $this->sist_gastro__before_qstr;
              $this->sist_cardio_ = $this->sist_cardio__before_qstr;
              $this->sist_endo_ = $this->sist_endo__before_qstr;
              $this->sist_hema_ = $this->sist_hema__before_qstr;
              $this->sist_renal_ = $this->sist_renal__before_qstr;
              $this->sist_otros_ = $this->sist_otros__before_qstr;
              $this->analisis_ = $this->analisis__before_qstr;
              $this->recomendaciones_ = $this->recomendaciones__before_qstr;
              $this->np_inicio_curso_ = $this->np_inicio_curso__before_qstr;
              $this->np_episodios_ = $this->np_episodios__before_qstr;
              $this->np_factores_ = $this->np_factores__before_qstr;
              $this->np_personalidad_ = $this->np_personalidad__before_qstr;
              $this->np_filosofia_ = $this->np_filosofia__before_qstr;
              $this->nombre_responsable_ = $this->nombre_responsable__before_qstr;
              $this->tel_responsable_ = $this->tel_responsable__before_qstr;
              $this->parentesco_resp_ = $this->parentesco_resp__before_qstr;
              $this->tipo_usuario_ = $this->tipo_usuario__before_qstr;
              $this->numero_autorizacion_ = $this->numero_autorizacion__before_qstr;
              $this->numero_contrato_ = $this->numero_contrato__before_qstr;
              $this->numero_poliza_ = $this->numero_poliza__before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->nombre_ac_ = $this->nombre_ac__before_qstr;
              $this->parentesco_ac_ = $this->parentesco_ac__before_qstr;
              $this->telefono_ac_ = $this->telefono_ac__before_qstr;
              $this->codigo_consulta_ = $this->codigo_consulta__before_qstr;
              $this->finalidad_consulta_ = $this->finalidad_consulta__before_qstr;
              $this->causa_externa_ = $this->causa_externa__before_qstr;
              $this->edad_ = $this->edad__before_qstr;
              $this->motivo_consulta_ = $this->motivo_consulta__before_qstr;
              $this->enf_actual_ = $this->enf_actual__before_qstr;
              $this->lab_tipo_consulta_ = $this->lab_tipo_consulta__before_qstr;
              $this->lab_aptitud_especifica_ = $this->lab_aptitud_especifica__before_qstr;
              $this->lab_cargo_ = $this->lab_cargo__before_qstr;
              $this->lab_paraclinicos_ = $this->lab_paraclinicos__before_qstr;
              $this->hallazgos_ = $this->hallazgos__before_qstr;
              $this->sist_osteo_ = $this->sist_osteo__before_qstr;
              $this->sist_neuro_ = $this->sist_neuro__before_qstr;
              $this->sist_respiratorio_ = $this->sist_respiratorio__before_qstr;
              $this->sist_gastro_ = $this->sist_gastro__before_qstr;
              $this->sist_cardio_ = $this->sist_cardio__before_qstr;
              $this->sist_endo_ = $this->sist_endo__before_qstr;
              $this->sist_hema_ = $this->sist_hema__before_qstr;
              $this->sist_renal_ = $this->sist_renal__before_qstr;
              $this->sist_otros_ = $this->sist_otros__before_qstr;
              $this->analisis_ = $this->analisis__before_qstr;
              $this->recomendaciones_ = $this->recomendaciones__before_qstr;
              $this->np_inicio_curso_ = $this->np_inicio_curso__before_qstr;
              $this->np_episodios_ = $this->np_episodios__before_qstr;
              $this->np_factores_ = $this->np_factores__before_qstr;
              $this->np_personalidad_ = $this->np_personalidad__before_qstr;
              $this->np_filosofia_ = $this->np_filosofia__before_qstr;
              $this->nombre_responsable_ = $this->nombre_responsable__before_qstr;
              $this->tel_responsable_ = $this->tel_responsable__before_qstr;
              $this->parentesco_resp_ = $this->parentesco_resp__before_qstr;
              $this->tipo_usuario_ = $this->tipo_usuario__before_qstr;
              $this->numero_autorizacion_ = $this->numero_autorizacion__before_qstr;
              $this->numero_contrato_ = $this->numero_contrato__before_qstr;
              $this->numero_poliza_ = $this->numero_poliza__before_qstr;
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['convenio_'] = $this->convenio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['fecha_'] = $this->fecha_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_autorizacion_'] = $this->numero_autorizacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['id_portafolio_'] = $this->id_portafolio_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['modalidad_servicios_'] = $this->modalidad_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['grupo_servicios_'] = $this->grupo_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['codigo_servicios_'] = $this->codigo_servicios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['finalidad_consulta_'] = $this->finalidad_consulta_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['causa_externa_'] = $this->causa_externa_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['tipo_usuario_'] = $this->tipo_usuario_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_contrato_'] = $this->numero_contrato_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert]['numero_poliza_'] = $this->numero_poliza_;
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
              if (isset($this->finalidad_consulta_)) { $this->nm_limpa_alfa($this->finalidad_consulta_); }
              if (isset($this->causa_externa_)) { $this->nm_limpa_alfa($this->causa_externa_); }
              if (isset($this->id_portafolio_)) { $this->nm_limpa_alfa($this->id_portafolio_); }
              if (isset($this->convenio_)) { $this->nm_limpa_alfa($this->convenio_); }
              if (isset($this->tipo_usuario_)) { $this->nm_limpa_alfa($this->tipo_usuario_); }
              if (isset($this->numero_autorizacion_)) { $this->nm_limpa_alfa($this->numero_autorizacion_); }
              if (isset($this->cobertura_plan_beneficios_)) { $this->nm_limpa_alfa($this->cobertura_plan_beneficios_); }
              if (isset($this->numero_contrato_)) { $this->nm_limpa_alfa($this->numero_contrato_); }
              if (isset($this->numero_poliza_)) { $this->nm_limpa_alfa($this->numero_poliza_); }
              if (isset($this->modalidad_servicios_)) { $this->nm_limpa_alfa($this->modalidad_servicios_); }
              if (isset($this->grupo_servicios_)) { $this->nm_limpa_alfa($this->grupo_servicios_); }
              if (isset($this->codigo_servicios_)) { $this->nm_limpa_alfa($this->codigo_servicios_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_formatar_campos();

                  $tmpLabel_medico_ = $this->medico_;
                  $this->NM_ajax_info['fldList']['medico_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['medico_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->medico_)));
                  $this->NM_ajax_info['fldList']['medico_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_medico_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['medico_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['medico_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['medico_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['medico_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_paciente_ = $this->paciente_;
                  $this->NM_ajax_info['fldList']['paciente_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['paciente_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->paciente_)));
                  $this->NM_ajax_info['fldList']['paciente_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_paciente_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['paciente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['paciente_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['paciente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['paciente_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['convenio_'] = $this->convenio_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->convenio_ = $aRecData['convenio_'];
   $this->nm_clear_val("convenio_");
   $aRecData['convenio_'] = $this->convenio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE (grupo_sanguineo_gs = 0) AND id_cliente = " . $aRecData['convenio_'] . " ORDER BY razon_social";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['convenio_'])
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
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'][] = $rs->fields[0];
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
          $val_output = "";
          foreach ($aLookup as $iLookup => $aLookupDados)
          {
              $SV_cmp = $this->convenio_;
              $this->nm_clear_val("convenio_");
              if (isset($aLookupDados[$this->convenio_]))
              {
                  $val_output = $aLookupDados[$this->convenio_];
              }
              $this->convenio_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['convenio__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_convenio_ = $val_output;

                  $this->NM_ajax_info['fldList']['convenio_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['convenio_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->convenio_)));
                  $this->NM_ajax_info['fldList']['convenio_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_convenio_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['convenio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['convenio_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['convenio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['convenio_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_fecha_ = $this->fecha_;
                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input($this->fecha_ . ' ' . $this->fecha__hora));
                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_fecha_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['numero_autorizacion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['numero_autorizacion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->numero_autorizacion_)));
                  $this->NM_ajax_info['fldList']['numero_autorizacion_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_numero_autorizacion_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_autorizacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_autorizacion_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_autorizacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_autorizacion_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['id_portafolio_'] = $this->id_portafolio_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->id_portafolio_ = $aRecData['id_portafolio_'];
   $this->nm_clear_val("id_portafolio_");
   $aRecData['id_portafolio_'] = $this->id_portafolio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['id_portafolio_'] . " ORDER BY nombre";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['id_portafolio_'])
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
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'][] = $rs->fields[0];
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
          $val_output = "";
          foreach ($aLookup as $iLookup => $aLookupDados)
          {
              $SV_cmp = $this->id_portafolio_;
              $this->nm_clear_val("id_portafolio_");
              if (isset($aLookupDados[$this->id_portafolio_]))
              {
                  $val_output = $aLookupDados[$this->id_portafolio_];
              }
              $this->id_portafolio_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['id_portafolio__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_id_portafolio_ = $val_output;

                  $this->NM_ajax_info['fldList']['id_portafolio_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_portafolio_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_portafolio_)));
                  $this->NM_ajax_info['fldList']['id_portafolio_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_portafolio_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_portafolio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_portafolio_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_portafolio_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_portafolio_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_modalidad, modalidad  FROM gs_list_modalidad_servicio  ORDER BY modalidad";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->modalidad_servicios_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_modalidad_servicios_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['modalidad_servicios_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['modalidad_servicios_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->modalidad_servicios_)));
                  $this->NM_ajax_info['fldList']['modalidad_servicios_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_modalidad_servicios_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['modalidad_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['modalidad_servicios_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['modalidad_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['modalidad_servicios_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_grupo, grupo  FROM gs_list_grupo_servicios  ORDER BY grupo";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->grupo_servicios_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_grupo_servicios_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['grupo_servicios_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['grupo_servicios_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->grupo_servicios_)));
                  $this->NM_ajax_info['fldList']['grupo_servicios_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_grupo_servicios_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['grupo_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['grupo_servicios_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['grupo_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['grupo_servicios_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
}
if ($this->grupo_servicios_ != "")
{ 
   $this->nm_clear_val("grupo_servicios_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_servicios, servicio FROM gs_list_servicios  WHERE grupo_servicios = '$this->grupo_servicios_' ORDER BY id_servicios";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = $rs->fields[0];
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
} 
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->codigo_servicios_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_codigo_servicios_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['codigo_servicios_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['codigo_servicios_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->codigo_servicios_)));
                  $this->NM_ajax_info['fldList']['codigo_servicios_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_codigo_servicios_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codigo_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codigo_servicios_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codigo_servicios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codigo_servicios_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_finalidadconsulta, finalidad  FROM gs_list_finalidadconsulta  ORDER BY id_finalidadconsulta";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->finalidad_consulta_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_finalidad_consulta_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['finalidad_consulta_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['finalidad_consulta_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->finalidad_consulta_)));
                  $this->NM_ajax_info['fldList']['finalidad_consulta_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_finalidad_consulta_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['finalidad_consulta_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['finalidad_consulta_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['finalidad_consulta_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['finalidad_consulta_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_causaexternas, causa_externa  FROM gs_list_causaexterna  WHERE ver_2 = 1 ORDER BY causa_externa";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->causa_externa_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_causa_externa_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['causa_externa_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['causa_externa_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->causa_externa_)));
                  $this->NM_ajax_info['fldList']['causa_externa_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_causa_externa_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['causa_externa_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['causa_externa_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['causa_externa_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['causa_externa_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_ripstipous, tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY codigo_fev";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->tipo_usuario_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_tipo_usuario_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['tipo_usuario_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['tipo_usuario_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->tipo_usuario_)));
                  $this->NM_ajax_info['fldList']['tipo_usuario_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_tipo_usuario_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_usuario_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_usuario_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_usuario_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_usuario_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cobertura, cobertura  FROM gs_list_cobertura  ORDER BY id_cobertura";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == gs_form_auditoria_consultas_pack_protect_string(NM_charset_to_utf8($this->cobertura_plan_beneficios_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_cobertura_plan_beneficios_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cobertura_plan_beneficios_)));
                  $this->NM_ajax_info['fldList']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_cobertura_plan_beneficios_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cobertura_plan_beneficios_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['numero_contrato_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['numero_contrato_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->numero_contrato_)));
                  $this->NM_ajax_info['fldList']['numero_contrato_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_numero_contrato_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_contrato_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_contrato_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_contrato_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_contrato_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['numero_poliza_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['numero_poliza_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->numero_poliza_)));
                  $this->NM_ajax_info['fldList']['numero_poliza_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_numero_poliza_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_poliza_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_poliza_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['numero_poliza_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['numero_poliza_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();
                  $this->nm_converte_datas();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_consulta_ = substr($this->Db->qstr($this->id_consulta_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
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
              $this->Campos_Mens_erro = $this->Ini->Nm_lang['lang_errm_dele_nfnd']; 
              $this->nmgp_opcao = "nada"; 
              $this->sc_evento = 'delete';
          } 
          else 
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta_ "); 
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
                          gs_form_auditoria_consultas_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['db_changed'] = true;

              $this->sc_teve_excl = true; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['parms'] = "id_consulta_?#?$this->id_consulta_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_consulta_ = null === $this->id_consulta_ ? null : substr($this->Db->qstr($this->id_consulta_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_auditoria_consultas']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_gs_form_auditoria_consultas = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'] . ")";
          }
      }
      $sc_where = trim("cita IN (" . $_SESSION['consultas_rips'] . ")");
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
          $sc_where = (isset($sc_where) && '' != $sc_where) ? $sc_where . ' and (' . $sc_where_filter . ')' : ' where ' . $sc_where_filter;
      }
      if (((isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao) || (isset($this->NM_btn_navega) && 'N' == $this->NM_btn_navega)) && !$this->has_where_params && 'novo' != $this->nmgp_opcao)
      {
          $aNewWhereCond = array();
          if (null != $this->id_consulta_)
          {
              $aNewWhereCond[] = "id_consulta = " . $this->id_consulta_;
          }
          if (!$this->NM_ajax_flag)
          {
              $this->NM_btn_navega = "S";
          }
          elseif (!empty($aNewWhereCond))
          {
              if ('' == $sc_where)
              {
                  $sc_where = " where (";
              }
              else
              {
                  $sc_where .= " and (";
              }
              $sc_where .= implode(" and ", $aNewWhereCond) . ")";
          }
      }
      if ('total' != $this->form_paginacao)
      {
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_gs_form_auditoria_consultas = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] = $qt_geral_reg_gs_form_auditoria_consultas;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total']) || $this->sc_teve_excl || $this->sc_teve_incl)
      { 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_consulta_))
          {
              $Reg_OK      = false;
              $Count_start = -1;
              $sc_order_by = "";
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Sel_Chave = "id_consulta"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Sel_Chave = "id_consulta"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Sel_Chave = "id_consulta"; 
              }
              else  
              {
                  $Sel_Chave = "id_consulta"; 
              }
              $nmgp_select = "SELECT " . $Sel_Chave . " from " . $this->Ini->nm_tabela . $sc_where; 
              $sc_order_by = "fecha DESC";
              $sc_order_by = str_replace("order by ", "", $sc_order_by);
              $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
              if (!empty($sc_order_by))
              {
                  $nmgp_select .= " order by $sc_order_by "; 
              }
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rt = $this->Db->Execute($nmgp_select) ; 
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
              { 
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit ; 
              }  
              while (!$rt->EOF && !$Reg_OK)
              { 
                  if ($rt->fields[0] == $this->id_consulta_)
                  { 
                      $Reg_OK = true;
                  }  
                  $Count_start++;
                  $rt->MoveNext();
              }  
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = $Count_start;
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_gs_form_auditoria_consultas = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_gs_form_auditoria_consultas) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] += $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] > $qt_geral_reg_gs_form_auditoria_consultas)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = $qt_geral_reg_gs_form_auditoria_consultas - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = ($qt_geral_reg_gs_form_auditoria_consultas + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] = 0; 
          }
      } 
      }
      $Cmps_ord_def = array();
      $sc_order_by  = "";
      $sc_order_by = "fecha DESC";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_consulta, cita, consulta, control, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, str_replace (convert(char(10),fecha_incap,102), '.', '-') + ' ' + convert(char(8),fecha_incap,20), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_consulta, cita, consulta, control, convert(char(23),fecha,121), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, convert(char(23),fecha_incap,121), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_consulta, cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_consulta, cita, consulta, control, EXTEND(fecha, YEAR TO FRACTION), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, EXTEND(fecha_incap, YEAR TO DAY), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_consulta, cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia, nombre_responsable, tel_responsable, parentesco_resp, tipo_usuario, numero_autorizacion, cobertura_plan_beneficios, numero_contrato, numero_poliza, modalidad_servicios, grupo_servicios, codigo_servicios from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      if ($this->nmgp_opcao != "novo") 
      { 
      if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
      {
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
          $rs = $this->Db->Execute($nmgp_select) ;
      }
      elseif ('total' == $this->form_paginacao)
      {
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rs = $this->Db->Execute($nmgp_select) ; 
      }
      else
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start']) ;  
                  } 
              } 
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
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on" && !$this->proc_fast_search)
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter'] = true;
              }
          }
          else
          {
              $sc_seq_vert = 1; 
          }
          if ('total' == $this->form_paginacao)
          {
              $bPagTest = true;
              $this->sc_max_reg = 0;
          }
          else
          {
              $bPagTest = $sc_seq_vert <= $this->sc_max_reg;
          }
          while (!$rs->EOF && $bPagTest)
          { 
              if ('total' == $this->form_paginacao)
              {
                  $this->sc_max_reg++;
              }
              if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
              {
                  $guard_seq_vert = $sc_seq_vert;
                  $sc_seq_vert    = $this->nmgp_refresh_row;
              }
              if ('total' != $this->form_paginacao)
              {
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_consulta_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_consulta_'] = $this->id_consulta_;
              $this->cita_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['cita_'] = $this->cita_;
              $this->consulta_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['consulta_'] = $this->consulta_;
              $this->control_ = $rs->fields[3] ; 
              $this->nmgp_dados_select['control_'] = $this->control_;
              $this->fecha_ = $rs->fields[4] ; 
              if (substr($this->fecha_, 10, 1) == "-") 
              { 
                 $this->fecha_ = substr($this->fecha_, 0, 10) . " " . substr($this->fecha_, 11);
              } 
              if (substr($this->fecha_, 13, 1) == ".") 
              { 
                 $this->fecha_ = substr($this->fecha_, 0, 13) . ":" . substr($this->fecha_, 14, 2) . ":" . substr($this->fecha_, 17);
              } 
              $this->nmgp_dados_select['fecha_'] = $this->fecha_;
              $this->departamento_ = $rs->fields[5] ; 
              $this->nmgp_dados_select['departamento_'] = $this->departamento_;
              $this->ciudad_ = $rs->fields[6] ; 
              $this->nmgp_dados_select['ciudad_'] = $this->ciudad_;
              $this->nombre_ac_ = $rs->fields[7] ; 
              $this->nmgp_dados_select['nombre_ac_'] = $this->nombre_ac_;
              $this->parentesco_ac_ = $rs->fields[8] ; 
              $this->nmgp_dados_select['parentesco_ac_'] = $this->parentesco_ac_;
              $this->responsable_ac_ = $rs->fields[9] ; 
              $this->nmgp_dados_select['responsable_ac_'] = $this->responsable_ac_;
              $this->telefono_ac_ = $rs->fields[10] ; 
              $this->nmgp_dados_select['telefono_ac_'] = $this->telefono_ac_;
              $this->codigo_consulta_ = $rs->fields[11] ; 
              $this->nmgp_dados_select['codigo_consulta_'] = $this->codigo_consulta_;
              $this->finalidad_consulta_ = $rs->fields[12] ; 
              $this->nmgp_dados_select['finalidad_consulta_'] = $this->finalidad_consulta_;
              $this->causa_externa_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['causa_externa_'] = $this->causa_externa_;
              $this->edad_ = $rs->fields[14] ; 
              $this->nmgp_dados_select['edad_'] = $this->edad_;
              $this->motivo_consulta_ = $rs->fields[15] ; 
              $this->nmgp_dados_select['motivo_consulta_'] = $this->motivo_consulta_;
              $this->enf_actual_ = $rs->fields[16] ; 
              $this->nmgp_dados_select['enf_actual_'] = $this->enf_actual_;
              $this->origen_enfermedad_ = $rs->fields[17] ; 
              $this->nmgp_dados_select['origen_enfermedad_'] = $this->origen_enfermedad_;
              $this->lab_tipo_consulta_ = $rs->fields[18] ; 
              $this->nmgp_dados_select['lab_tipo_consulta_'] = $this->lab_tipo_consulta_;
              $this->lab_aptitud_especifica_ = $rs->fields[19] ; 
              $this->nmgp_dados_select['lab_aptitud_especifica_'] = $this->lab_aptitud_especifica_;
              $this->lab_empresa_ = $rs->fields[20] ; 
              $this->nmgp_dados_select['lab_empresa_'] = $this->lab_empresa_;
              $this->lab_cargo_ = $rs->fields[21] ; 
              $this->nmgp_dados_select['lab_cargo_'] = $this->lab_cargo_;
              $this->lab_paraclinicos_ = $rs->fields[22] ; 
              $this->nmgp_dados_select['lab_paraclinicos_'] = $this->lab_paraclinicos_;
              $this->temperatura_ = $rs->fields[23] ; 
              $this->nmgp_dados_select['temperatura_'] = $this->temperatura_;
              $this->presion_sistolica_ = $rs->fields[24] ; 
              $this->nmgp_dados_select['presion_sistolica_'] = $this->presion_sistolica_;
              $this->presion_diastolica_ = $rs->fields[25] ; 
              $this->nmgp_dados_select['presion_diastolica_'] = $this->presion_diastolica_;
              $this->saturometria_ = $rs->fields[26] ; 
              $this->nmgp_dados_select['saturometria_'] = $this->saturometria_;
              $this->frec_respiratoria_ = $rs->fields[27] ; 
              $this->nmgp_dados_select['frec_respiratoria_'] = $this->frec_respiratoria_;
              $this->frec_cardiaca_ = $rs->fields[28] ; 
              $this->nmgp_dados_select['frec_cardiaca_'] = $this->frec_cardiaca_;
              $this->talla_ = $rs->fields[29] ; 
              $this->nmgp_dados_select['talla_'] = $this->talla_;
              $this->peso_ = $rs->fields[30] ; 
              $this->nmgp_dados_select['peso_'] = $this->peso_;
              $this->imc_ = $rs->fields[31] ; 
              $this->nmgp_dados_select['imc_'] = $this->imc_;
              $this->hallazgos_ = $rs->fields[32] ; 
              $this->nmgp_dados_select['hallazgos_'] = $this->hallazgos_;
              $this->sist_osteo_ = $rs->fields[33] ; 
              $this->nmgp_dados_select['sist_osteo_'] = $this->sist_osteo_;
              $this->sist_neuro_ = $rs->fields[34] ; 
              $this->nmgp_dados_select['sist_neuro_'] = $this->sist_neuro_;
              $this->sist_respiratorio_ = $rs->fields[35] ; 
              $this->nmgp_dados_select['sist_respiratorio_'] = $this->sist_respiratorio_;
              $this->sist_gastro_ = $rs->fields[36] ; 
              $this->nmgp_dados_select['sist_gastro_'] = $this->sist_gastro_;
              $this->sist_cardio_ = $rs->fields[37] ; 
              $this->nmgp_dados_select['sist_cardio_'] = $this->sist_cardio_;
              $this->sist_endo_ = $rs->fields[38] ; 
              $this->nmgp_dados_select['sist_endo_'] = $this->sist_endo_;
              $this->sist_hema_ = $rs->fields[39] ; 
              $this->nmgp_dados_select['sist_hema_'] = $this->sist_hema_;
              $this->sist_renal_ = $rs->fields[40] ; 
              $this->nmgp_dados_select['sist_renal_'] = $this->sist_renal_;
              $this->sist_otros_ = $rs->fields[41] ; 
              $this->nmgp_dados_select['sist_otros_'] = $this->sist_otros_;
              $this->analisis_ = $rs->fields[42] ; 
              $this->nmgp_dados_select['analisis_'] = $this->analisis_;
              $this->recomendaciones_ = $rs->fields[43] ; 
              $this->nmgp_dados_select['recomendaciones_'] = $this->recomendaciones_;
              $this->dias_incapacidad_ = $rs->fields[44] ; 
              $this->nmgp_dados_select['dias_incapacidad_'] = $this->dias_incapacidad_;
              $this->fecha_incap_ = $rs->fields[45] ; 
              $this->nmgp_dados_select['fecha_incap_'] = $this->fecha_incap_;
              $this->telemedicina_ = $rs->fields[46] ; 
              $this->nmgp_dados_select['telemedicina_'] = $this->telemedicina_;
              $this->estado_ = $rs->fields[47] ; 
              $this->nmgp_dados_select['estado_'] = $this->estado_;
              $this->id_portafolio_ = $rs->fields[48] ; 
              $this->nmgp_dados_select['id_portafolio_'] = $this->id_portafolio_;
              $this->convenio_ = $rs->fields[49] ; 
              $this->nmgp_dados_select['convenio_'] = $this->convenio_;
              $this->remision_ = $rs->fields[50] ; 
              $this->nmgp_dados_select['remision_'] = $this->remision_;
              $this->np_inicio_curso_ = $rs->fields[51] ; 
              $this->nmgp_dados_select['np_inicio_curso_'] = $this->np_inicio_curso_;
              $this->np_episodios_ = $rs->fields[52] ; 
              $this->nmgp_dados_select['np_episodios_'] = $this->np_episodios_;
              $this->np_factores_ = $rs->fields[53] ; 
              $this->nmgp_dados_select['np_factores_'] = $this->np_factores_;
              $this->np_personalidad_ = $rs->fields[54] ; 
              $this->nmgp_dados_select['np_personalidad_'] = $this->np_personalidad_;
              $this->np_filosofia_ = $rs->fields[55] ; 
              $this->nmgp_dados_select['np_filosofia_'] = $this->np_filosofia_;
              $this->nombre_responsable_ = $rs->fields[56] ; 
              $this->nmgp_dados_select['nombre_responsable_'] = $this->nombre_responsable_;
              $this->tel_responsable_ = $rs->fields[57] ; 
              $this->nmgp_dados_select['tel_responsable_'] = $this->tel_responsable_;
              $this->parentesco_resp_ = $rs->fields[58] ; 
              $this->nmgp_dados_select['parentesco_resp_'] = $this->parentesco_resp_;
              $this->tipo_usuario_ = $rs->fields[59] ; 
              $this->nmgp_dados_select['tipo_usuario_'] = $this->tipo_usuario_;
              $this->numero_autorizacion_ = $rs->fields[60] ; 
              $this->nmgp_dados_select['numero_autorizacion_'] = $this->numero_autorizacion_;
              $this->cobertura_plan_beneficios_ = $rs->fields[61] ; 
              $this->nmgp_dados_select['cobertura_plan_beneficios_'] = $this->cobertura_plan_beneficios_;
              $this->numero_contrato_ = $rs->fields[62] ; 
              $this->nmgp_dados_select['numero_contrato_'] = $this->numero_contrato_;
              $this->numero_poliza_ = $rs->fields[63] ; 
              $this->nmgp_dados_select['numero_poliza_'] = $this->numero_poliza_;
              $this->modalidad_servicios_ = $rs->fields[64] ; 
              $this->nmgp_dados_select['modalidad_servicios_'] = $this->modalidad_servicios_;
              $this->grupo_servicios_ = $rs->fields[65] ; 
              $this->nmgp_dados_select['grupo_servicios_'] = $this->grupo_servicios_;
              $this->codigo_servicios_ = $rs->fields[66] ; 
              $this->nmgp_dados_select['codigo_servicios_'] = $this->codigo_servicios_;
              $this->medico_ = isset($GLOBALS['medico_' . $sc_seq_vert]) ? $GLOBALS['medico_' . $sc_seq_vert] : '';
              $this->paciente_ = isset($GLOBALS['paciente_' . $sc_seq_vert]) ? $GLOBALS['paciente_' . $sc_seq_vert] : '';
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_consulta_ = (string)$this->id_consulta_; 
              $this->cita_ = (string)$this->cita_; 
              $this->consulta_ = (string)$this->consulta_; 
              $this->control_ = (string)$this->control_; 
              $this->departamento_ = (string)$this->departamento_; 
              $this->ciudad_ = (string)$this->ciudad_; 
              $this->responsable_ac_ = (string)$this->responsable_ac_; 
              $this->origen_enfermedad_ = (string)$this->origen_enfermedad_; 
              $this->lab_empresa_ = (string)$this->lab_empresa_; 
              $this->temperatura_ = (string)$this->temperatura_; 
              $this->presion_sistolica_ = (string)$this->presion_sistolica_; 
              $this->presion_diastolica_ = (string)$this->presion_diastolica_; 
              $this->saturometria_ = (string)$this->saturometria_; 
              $this->frec_respiratoria_ = (string)$this->frec_respiratoria_; 
              $this->frec_cardiaca_ = (string)$this->frec_cardiaca_; 
              $this->talla_ = (string)$this->talla_; 
              $this->peso_ = (string)$this->peso_; 
              $this->imc_ = (string)$this->imc_; 
              $this->dias_incapacidad_ = (string)$this->dias_incapacidad_; 
              $this->telemedicina_ = (string)$this->telemedicina_; 
              $this->estado_ = (string)$this->estado_; 
              $this->id_portafolio_ = (string)$this->id_portafolio_; 
              $this->convenio_ = (string)$this->convenio_; 
              $this->remision_ = (string)$this->remision_; 
              $this->cobertura_plan_beneficios_ = (string)$this->cobertura_plan_beneficios_; 
              $this->modalidad_servicios_ = (string)$this->modalidad_servicios_; 
              $this->grupo_servicios_ = (string)$this->grupo_servicios_; 
              $this->codigo_servicios_ = (string)$this->codigo_servicios_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['parms'] = "id_consulta_?#?$this->id_consulta_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['medico_'] =  $this->medico_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['paciente_'] =  $this->paciente_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['convenio_'] =  $this->convenio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha__hora'] =  $this->fecha__hora; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_autorizacion_'] =  $this->numero_autorizacion_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_portafolio_'] =  $this->id_portafolio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['modalidad_servicios_'] =  $this->modalidad_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['grupo_servicios_'] =  $this->grupo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_servicios_'] =  $this->codigo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['finalidad_consulta_'] =  $this->finalidad_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['causa_externa_'] =  $this->causa_externa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tipo_usuario_'] =  $this->tipo_usuario_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cobertura_plan_beneficios_'] =  $this->cobertura_plan_beneficios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_contrato_'] =  $this->numero_contrato_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_poliza_'] =  $this->numero_poliza_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_consulta_'] =  $this->id_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cita_'] =  $this->cita_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['consulta_'] =  $this->consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['control_'] =  $this->control_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['departamento_'] =  $this->departamento_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['ciudad_'] =  $this->ciudad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_ac_'] =  $this->nombre_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_ac_'] =  $this->parentesco_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['responsable_ac_'] =  $this->responsable_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telefono_ac_'] =  $this->telefono_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_consulta_'] =  $this->codigo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['edad_'] =  $this->edad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['motivo_consulta_'] =  $this->motivo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['enf_actual_'] =  $this->enf_actual_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['origen_enfermedad_'] =  $this->origen_enfermedad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_tipo_consulta_'] =  $this->lab_tipo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_aptitud_especifica_'] =  $this->lab_aptitud_especifica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_empresa_'] =  $this->lab_empresa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_cargo_'] =  $this->lab_cargo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_paraclinicos_'] =  $this->lab_paraclinicos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['temperatura_'] =  $this->temperatura_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_sistolica_'] =  $this->presion_sistolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_diastolica_'] =  $this->presion_diastolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['saturometria_'] =  $this->saturometria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_respiratoria_'] =  $this->frec_respiratoria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_cardiaca_'] =  $this->frec_cardiaca_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['talla_'] =  $this->talla_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['peso_'] =  $this->peso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['imc_'] =  $this->imc_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['hallazgos_'] =  $this->hallazgos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_osteo_'] =  $this->sist_osteo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_neuro_'] =  $this->sist_neuro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_respiratorio_'] =  $this->sist_respiratorio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_gastro_'] =  $this->sist_gastro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_cardio_'] =  $this->sist_cardio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_endo_'] =  $this->sist_endo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_hema_'] =  $this->sist_hema_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_renal_'] =  $this->sist_renal_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_otros_'] =  $this->sist_otros_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['analisis_'] =  $this->analisis_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['recomendaciones_'] =  $this->recomendaciones_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['dias_incapacidad_'] =  $this->dias_incapacidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_incap_'] =  $this->fecha_incap_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telemedicina_'] =  $this->telemedicina_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['remision_'] =  $this->remision_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_inicio_curso_'] =  $this->np_inicio_curso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_episodios_'] =  $this->np_episodios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_factores_'] =  $this->np_factores_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_personalidad_'] =  $this->np_personalidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_filosofia_'] =  $this->np_filosofia_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_responsable_'] =  $this->nombre_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tel_responsable_'] =  $this->tel_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_resp_'] =  $this->parentesco_resp_; 
              $sc_seq_vert++; 
              $rs->MoveNext() ; 
              if (isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao)
              {
                  $sc_seq_vert = $guard_seq_vert;
              }
              if ('total' != $this->form_paginacao)
              {
                  $bPagTest = $sc_seq_vert <= $this->sc_max_reg;
              }
          } 
          ksort ($this->form_vert_gs_form_auditoria_consultas); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] + 1; 
          }
          if ($this->form_paginacao == "total")
          {
              $this->SC_nav_page = "";
          }
          else
          {
              $this->NM_gera_nav_page(); 
          }
          $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] < (($qt_geral_reg_gs_form_auditoria_consultas + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opcao'] = '';
          }
      } 
      if ($this->nmgp_opcao == "novo") 
      { 
          $sc_seq_vert = 1; 
          $sc_check_incl = array(); 
          if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao) 
          { 
              $sc_seq_vert = $this->sc_seq_vert; 
              $this->sc_evento = "novo"; 
              $this->sc_max_reg_incl = $this->sc_seq_vert; 
          } 
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_multi']) 
          { 
          } 
          elseif ($this->Embutida_form) 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->fecha_ = "";  
              $this->finalidad_consulta_ = "";  
              $this->causa_externa_ = "";  
              $this->id_portafolio_ = "";  
              $this->convenio_ = "";  
              $this->tipo_usuario_ = "";  
              $this->numero_autorizacion_ = "";  
              $this->cobertura_plan_beneficios_ = "";  
              $this->numero_contrato_ = "";  
              $this->numero_poliza_ = "";  
              $this->modalidad_servicios_ = "";  
              $this->grupo_servicios_ = "";  
              $this->codigo_servicios_ = "";  
              $this->medico_ = "";  
              $this->paciente_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['foreign_key'] as $sFKName => $sFKValue)
                  {
                      if (isset($this->sc_conv_var[$sFKName]))
                      {
                          $sFKName = $this->sc_conv_var[$sFKName];
                      }
                      eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
                  }
              }
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['medico_'] =  $this->medico_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['paciente_'] =  $this->paciente_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['convenio_'] =  $this->convenio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha__hora'] =  $this->fecha__hora; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_autorizacion_'] =  $this->numero_autorizacion_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_portafolio_'] =  $this->id_portafolio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['modalidad_servicios_'] =  $this->modalidad_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['grupo_servicios_'] =  $this->grupo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_servicios_'] =  $this->codigo_servicios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['finalidad_consulta_'] =  $this->finalidad_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['causa_externa_'] =  $this->causa_externa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tipo_usuario_'] =  $this->tipo_usuario_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cobertura_plan_beneficios_'] =  $this->cobertura_plan_beneficios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_contrato_'] =  $this->numero_contrato_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_poliza_'] =  $this->numero_poliza_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_consulta_'] =  $this->id_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cita_'] =  $this->cita_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['consulta_'] =  $this->consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['control_'] =  $this->control_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['departamento_'] =  $this->departamento_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['ciudad_'] =  $this->ciudad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_ac_'] =  $this->nombre_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_ac_'] =  $this->parentesco_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['responsable_ac_'] =  $this->responsable_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telefono_ac_'] =  $this->telefono_ac_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_consulta_'] =  $this->codigo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['edad_'] =  $this->edad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['motivo_consulta_'] =  $this->motivo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['enf_actual_'] =  $this->enf_actual_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['origen_enfermedad_'] =  $this->origen_enfermedad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_tipo_consulta_'] =  $this->lab_tipo_consulta_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_aptitud_especifica_'] =  $this->lab_aptitud_especifica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_empresa_'] =  $this->lab_empresa_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_cargo_'] =  $this->lab_cargo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_paraclinicos_'] =  $this->lab_paraclinicos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['temperatura_'] =  $this->temperatura_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_sistolica_'] =  $this->presion_sistolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_diastolica_'] =  $this->presion_diastolica_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['saturometria_'] =  $this->saturometria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_respiratoria_'] =  $this->frec_respiratoria_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_cardiaca_'] =  $this->frec_cardiaca_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['talla_'] =  $this->talla_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['peso_'] =  $this->peso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['imc_'] =  $this->imc_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['hallazgos_'] =  $this->hallazgos_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_osteo_'] =  $this->sist_osteo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_neuro_'] =  $this->sist_neuro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_respiratorio_'] =  $this->sist_respiratorio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_gastro_'] =  $this->sist_gastro_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_cardio_'] =  $this->sist_cardio_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_endo_'] =  $this->sist_endo_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_hema_'] =  $this->sist_hema_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_renal_'] =  $this->sist_renal_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_otros_'] =  $this->sist_otros_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['analisis_'] =  $this->analisis_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['recomendaciones_'] =  $this->recomendaciones_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['dias_incapacidad_'] =  $this->dias_incapacidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_incap_'] =  $this->fecha_incap_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telemedicina_'] =  $this->telemedicina_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['remision_'] =  $this->remision_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_inicio_curso_'] =  $this->np_inicio_curso_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_episodios_'] =  $this->np_episodios_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_factores_'] =  $this->np_factores_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_personalidad_'] =  $this->np_personalidad_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_filosofia_'] =  $this->np_filosofia_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_responsable_'] =  $this->nombre_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tel_responsable_'] =  $this->tel_responsable_; 
             $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_resp_'] =  $this->parentesco_resp_; 
              $sc_seq_vert++; 
          } 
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
       $this->SC_log_arr['keys']['id_consulta'] =  $this->id_consulta_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['cita']['0'] =  $nmgp_dados_select['cita_'];
           $this->SC_log_arr['fields']['consulta']['0'] =  $nmgp_dados_select['consulta_'];
           $this->SC_log_arr['fields']['control']['0'] =  $nmgp_dados_select['control_'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha_'];
           $this->SC_log_arr['fields']['departamento']['0'] =  $nmgp_dados_select['departamento_'];
           $this->SC_log_arr['fields']['ciudad']['0'] =  $nmgp_dados_select['ciudad_'];
           $this->SC_log_arr['fields']['nombre_ac']['0'] =  $nmgp_dados_select['nombre_ac_'];
           $this->SC_log_arr['fields']['parentesco_ac']['0'] =  $nmgp_dados_select['parentesco_ac_'];
           $this->SC_log_arr['fields']['responsable_ac']['0'] =  $nmgp_dados_select['responsable_ac_'];
           $this->SC_log_arr['fields']['telefono_ac']['0'] =  $nmgp_dados_select['telefono_ac_'];
           $this->SC_log_arr['fields']['codigo_consulta']['0'] =  $nmgp_dados_select['codigo_consulta_'];
           $this->SC_log_arr['fields']['finalidad_consulta']['0'] =  $nmgp_dados_select['finalidad_consulta_'];
           $this->SC_log_arr['fields']['causa_externa']['0'] =  $nmgp_dados_select['causa_externa_'];
           $this->SC_log_arr['fields']['edad']['0'] =  $nmgp_dados_select['edad_'];
           $this->SC_log_arr['fields']['motivo_consulta']['0'] =  $nmgp_dados_select['motivo_consulta_'];
           $this->SC_log_arr['fields']['enf_actual']['0'] =  $nmgp_dados_select['enf_actual_'];
           $this->SC_log_arr['fields']['origen_enfermedad']['0'] =  $nmgp_dados_select['origen_enfermedad_'];
           $this->SC_log_arr['fields']['lab_tipo_consulta']['0'] =  $nmgp_dados_select['lab_tipo_consulta_'];
           $this->SC_log_arr['fields']['lab_aptitud_especifica']['0'] =  $nmgp_dados_select['lab_aptitud_especifica_'];
           $this->SC_log_arr['fields']['lab_empresa']['0'] =  $nmgp_dados_select['lab_empresa_'];
           $this->SC_log_arr['fields']['lab_cargo']['0'] =  $nmgp_dados_select['lab_cargo_'];
           $this->SC_log_arr['fields']['lab_paraclinicos']['0'] =  $nmgp_dados_select['lab_paraclinicos_'];
           $this->SC_log_arr['fields']['temperatura']['0'] =  $nmgp_dados_select['temperatura_'];
           $this->SC_log_arr['fields']['presion_sistolica']['0'] =  $nmgp_dados_select['presion_sistolica_'];
           $this->SC_log_arr['fields']['presion_diastolica']['0'] =  $nmgp_dados_select['presion_diastolica_'];
           $this->SC_log_arr['fields']['saturometria']['0'] =  $nmgp_dados_select['saturometria_'];
           $this->SC_log_arr['fields']['frec_respiratoria']['0'] =  $nmgp_dados_select['frec_respiratoria_'];
           $this->SC_log_arr['fields']['frec_cardiaca']['0'] =  $nmgp_dados_select['frec_cardiaca_'];
           $this->SC_log_arr['fields']['talla']['0'] =  $nmgp_dados_select['talla_'];
           $this->SC_log_arr['fields']['peso']['0'] =  $nmgp_dados_select['peso_'];
           $this->SC_log_arr['fields']['imc']['0'] =  $nmgp_dados_select['imc_'];
           $this->SC_log_arr['fields']['hallazgos']['0'] =  $nmgp_dados_select['hallazgos_'];
           $this->SC_log_arr['fields']['sist_osteo']['0'] =  $nmgp_dados_select['sist_osteo_'];
           $this->SC_log_arr['fields']['sist_neuro']['0'] =  $nmgp_dados_select['sist_neuro_'];
           $this->SC_log_arr['fields']['sist_respiratorio']['0'] =  $nmgp_dados_select['sist_respiratorio_'];
           $this->SC_log_arr['fields']['sist_gastro']['0'] =  $nmgp_dados_select['sist_gastro_'];
           $this->SC_log_arr['fields']['sist_cardio']['0'] =  $nmgp_dados_select['sist_cardio_'];
           $this->SC_log_arr['fields']['sist_endo']['0'] =  $nmgp_dados_select['sist_endo_'];
           $this->SC_log_arr['fields']['sist_hema']['0'] =  $nmgp_dados_select['sist_hema_'];
           $this->SC_log_arr['fields']['sist_renal']['0'] =  $nmgp_dados_select['sist_renal_'];
           $this->SC_log_arr['fields']['sist_otros']['0'] =  $nmgp_dados_select['sist_otros_'];
           $this->SC_log_arr['fields']['analisis']['0'] =  $nmgp_dados_select['analisis_'];
           $this->SC_log_arr['fields']['recomendaciones']['0'] =  $nmgp_dados_select['recomendaciones_'];
           $this->SC_log_arr['fields']['dias_incapacidad']['0'] =  $nmgp_dados_select['dias_incapacidad_'];
           $this->SC_log_arr['fields']['fecha_incap']['0'] =  $nmgp_dados_select['fecha_incap_'];
           $this->SC_log_arr['fields']['telemedicina']['0'] =  $nmgp_dados_select['telemedicina_'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado_'];
           $this->SC_log_arr['fields']['id_portafolio']['0'] =  $nmgp_dados_select['id_portafolio_'];
           $this->SC_log_arr['fields']['convenio']['0'] =  $nmgp_dados_select['convenio_'];
           $this->SC_log_arr['fields']['remision']['0'] =  $nmgp_dados_select['remision_'];
           $this->SC_log_arr['fields']['np_inicio_curso']['0'] =  $nmgp_dados_select['np_inicio_curso_'];
           $this->SC_log_arr['fields']['np_episodios']['0'] =  $nmgp_dados_select['np_episodios_'];
           $this->SC_log_arr['fields']['np_factores']['0'] =  $nmgp_dados_select['np_factores_'];
           $this->SC_log_arr['fields']['np_personalidad']['0'] =  $nmgp_dados_select['np_personalidad_'];
           $this->SC_log_arr['fields']['np_filosofia']['0'] =  $nmgp_dados_select['np_filosofia_'];
           $this->SC_log_arr['fields']['nombre_responsable']['0'] =  $nmgp_dados_select['nombre_responsable_'];
           $this->SC_log_arr['fields']['tel_responsable']['0'] =  $nmgp_dados_select['tel_responsable_'];
           $this->SC_log_arr['fields']['parentesco_resp']['0'] =  $nmgp_dados_select['parentesco_resp_'];
           $this->SC_log_arr['fields']['tipo_usuario']['0'] =  $nmgp_dados_select['tipo_usuario_'];
           $this->SC_log_arr['fields']['numero_autorizacion']['0'] =  $nmgp_dados_select['numero_autorizacion_'];
           $this->SC_log_arr['fields']['cobertura_plan_beneficios']['0'] =  $nmgp_dados_select['cobertura_plan_beneficios_'];
           $this->SC_log_arr['fields']['numero_contrato']['0'] =  $nmgp_dados_select['numero_contrato_'];
           $this->SC_log_arr['fields']['numero_poliza']['0'] =  $nmgp_dados_select['numero_poliza_'];
           $this->SC_log_arr['fields']['modalidad_servicios']['0'] =  $nmgp_dados_select['modalidad_servicios_'];
           $this->SC_log_arr['fields']['grupo_servicios']['0'] =  $nmgp_dados_select['grupo_servicios_'];
           $this->SC_log_arr['fields']['codigo_servicios']['0'] =  $nmgp_dados_select['codigo_servicios_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['cita']['1'] =  $this->cita_;
       $this->SC_log_arr['fields']['consulta']['1'] =  $this->consulta_;
       $this->SC_log_arr['fields']['control']['1'] =  $this->control_;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha_;
       $this->SC_log_arr['fields']['departamento']['1'] =  $this->departamento_;
       $this->SC_log_arr['fields']['ciudad']['1'] =  $this->ciudad_;
       $this->SC_log_arr['fields']['nombre_ac']['1'] =  $this->nombre_ac_;
       $this->SC_log_arr['fields']['parentesco_ac']['1'] =  $this->parentesco_ac_;
       $this->SC_log_arr['fields']['responsable_ac']['1'] =  $this->responsable_ac_;
       $this->SC_log_arr['fields']['telefono_ac']['1'] =  $this->telefono_ac_;
       $this->SC_log_arr['fields']['codigo_consulta']['1'] =  $this->codigo_consulta_;
       $this->SC_log_arr['fields']['finalidad_consulta']['1'] =  $this->finalidad_consulta_;
       $this->SC_log_arr['fields']['causa_externa']['1'] =  $this->causa_externa_;
       $this->SC_log_arr['fields']['edad']['1'] =  $this->edad_;
       $this->SC_log_arr['fields']['motivo_consulta']['1'] =  $this->motivo_consulta_;
       $this->SC_log_arr['fields']['enf_actual']['1'] =  $this->enf_actual_;
       $this->SC_log_arr['fields']['origen_enfermedad']['1'] =  $this->origen_enfermedad_;
       $this->SC_log_arr['fields']['lab_tipo_consulta']['1'] =  $this->lab_tipo_consulta_;
       $this->SC_log_arr['fields']['lab_aptitud_especifica']['1'] =  $this->lab_aptitud_especifica_;
       $this->SC_log_arr['fields']['lab_empresa']['1'] =  $this->lab_empresa_;
       $this->SC_log_arr['fields']['lab_cargo']['1'] =  $this->lab_cargo_;
       $this->SC_log_arr['fields']['lab_paraclinicos']['1'] =  $this->lab_paraclinicos_;
       $this->SC_log_arr['fields']['temperatura']['1'] =  $this->temperatura_;
       $this->SC_log_arr['fields']['presion_sistolica']['1'] =  $this->presion_sistolica_;
       $this->SC_log_arr['fields']['presion_diastolica']['1'] =  $this->presion_diastolica_;
       $this->SC_log_arr['fields']['saturometria']['1'] =  $this->saturometria_;
       $this->SC_log_arr['fields']['frec_respiratoria']['1'] =  $this->frec_respiratoria_;
       $this->SC_log_arr['fields']['frec_cardiaca']['1'] =  $this->frec_cardiaca_;
       $this->SC_log_arr['fields']['talla']['1'] =  $this->talla_;
       $this->SC_log_arr['fields']['peso']['1'] =  $this->peso_;
       $this->SC_log_arr['fields']['imc']['1'] =  $this->imc_;
       $this->SC_log_arr['fields']['hallazgos']['1'] =  $this->hallazgos_;
       $this->SC_log_arr['fields']['sist_osteo']['1'] =  $this->sist_osteo_;
       $this->SC_log_arr['fields']['sist_neuro']['1'] =  $this->sist_neuro_;
       $this->SC_log_arr['fields']['sist_respiratorio']['1'] =  $this->sist_respiratorio_;
       $this->SC_log_arr['fields']['sist_gastro']['1'] =  $this->sist_gastro_;
       $this->SC_log_arr['fields']['sist_cardio']['1'] =  $this->sist_cardio_;
       $this->SC_log_arr['fields']['sist_endo']['1'] =  $this->sist_endo_;
       $this->SC_log_arr['fields']['sist_hema']['1'] =  $this->sist_hema_;
       $this->SC_log_arr['fields']['sist_renal']['1'] =  $this->sist_renal_;
       $this->SC_log_arr['fields']['sist_otros']['1'] =  $this->sist_otros_;
       $this->SC_log_arr['fields']['analisis']['1'] =  $this->analisis_;
       $this->SC_log_arr['fields']['recomendaciones']['1'] =  $this->recomendaciones_;
       $this->SC_log_arr['fields']['dias_incapacidad']['1'] =  $this->dias_incapacidad_;
       $this->SC_log_arr['fields']['fecha_incap']['1'] =  $this->fecha_incap_;
       $this->SC_log_arr['fields']['telemedicina']['1'] =  $this->telemedicina_;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado_;
       $this->SC_log_arr['fields']['id_portafolio']['1'] =  $this->id_portafolio_;
       $this->SC_log_arr['fields']['convenio']['1'] =  $this->convenio_;
       $this->SC_log_arr['fields']['remision']['1'] =  $this->remision_;
       $this->SC_log_arr['fields']['np_inicio_curso']['1'] =  $this->np_inicio_curso_;
       $this->SC_log_arr['fields']['np_episodios']['1'] =  $this->np_episodios_;
       $this->SC_log_arr['fields']['np_factores']['1'] =  $this->np_factores_;
       $this->SC_log_arr['fields']['np_personalidad']['1'] =  $this->np_personalidad_;
       $this->SC_log_arr['fields']['np_filosofia']['1'] =  $this->np_filosofia_;
       $this->SC_log_arr['fields']['nombre_responsable']['1'] =  $this->nombre_responsable_;
       $this->SC_log_arr['fields']['tel_responsable']['1'] =  $this->tel_responsable_;
       $this->SC_log_arr['fields']['parentesco_resp']['1'] =  $this->parentesco_resp_;
       $this->SC_log_arr['fields']['tipo_usuario']['1'] =  $this->tipo_usuario_;
       $this->SC_log_arr['fields']['numero_autorizacion']['1'] =  $this->numero_autorizacion_;
       $this->SC_log_arr['fields']['cobertura_plan_beneficios']['1'] =  $this->cobertura_plan_beneficios_;
       $this->SC_log_arr['fields']['numero_contrato']['1'] =  $this->numero_contrato_;
       $this->SC_log_arr['fields']['numero_poliza']['1'] =  $this->numero_poliza_;
       $this->SC_log_arr['fields']['modalidad_servicios']['1'] =  $this->modalidad_servicios_;
       $this->SC_log_arr['fields']['grupo_servicios']['1'] =  $this->grupo_servicios_;
       $this->SC_log_arr['fields']['codigo_servicios']['1'] =  $this->codigo_servicios_;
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
       $Log_labels['fecha'] =  "Fecha";
       $Log_labels['departamento'] =  "Departamento";
       $Log_labels['ciudad'] =  "Ciudad";
       $Log_labels['nombre_ac'] =  "Nombre Ac";
       $Log_labels['parentesco_ac'] =  "Parentesco Ac";
       $Log_labels['responsable_ac'] =  "Responsable Ac";
       $Log_labels['telefono_ac'] =  "Telefono Ac";
       $Log_labels['codigo_consulta'] =  "Codigo Consulta";
       $Log_labels['finalidad_consulta'] =  "Finalidad Consulta";
       $Log_labels['causa_externa'] =  "Causa Externa";
       $Log_labels['edad'] =  "Edad";
       $Log_labels['motivo_consulta'] =  "Motivo Consulta";
       $Log_labels['enf_actual'] =  "Enf Actual";
       $Log_labels['origen_enfermedad'] =  "Origen Enfermedad";
       $Log_labels['lab_tipo_consulta'] =  "Lab Tipo Consulta";
       $Log_labels['lab_aptitud_especifica'] =  "Lab Aptitud Especifica";
       $Log_labels['lab_empresa'] =  "Empresa";
       $Log_labels['lab_cargo'] =  "Cargo";
       $Log_labels['lab_paraclinicos'] =  "Lab Paraclinicos";
       $Log_labels['temperatura'] =  "Temperatura";
       $Log_labels['presion_sistolica'] =  "Presion Sistolica";
       $Log_labels['presion_diastolica'] =  "Presion Diastolica";
       $Log_labels['saturometria'] =  "Saturometria";
       $Log_labels['frec_respiratoria'] =  "Frec Respiratoria";
       $Log_labels['frec_cardiaca'] =  "Frec Cardiaca";
       $Log_labels['talla'] =  "Talla";
       $Log_labels['peso'] =  "Peso";
       $Log_labels['imc'] =  "Imc";
       $Log_labels['hallazgos'] =  "Hallazgos";
       $Log_labels['sist_osteo'] =  "Sist Osteo";
       $Log_labels['sist_neuro'] =  "Sist Neuro";
       $Log_labels['sist_respiratorio'] =  "Sist Respiratorio";
       $Log_labels['sist_gastro'] =  "Sist Gastro";
       $Log_labels['sist_cardio'] =  "Sist Cardio";
       $Log_labels['sist_endo'] =  "Sist Endo";
       $Log_labels['sist_hema'] =  "Sist Hema";
       $Log_labels['sist_renal'] =  "Sist Renal";
       $Log_labels['sist_otros'] =  "Sist Otros";
       $Log_labels['analisis'] =  "Analisis";
       $Log_labels['recomendaciones'] =  "Recomendaciones";
       $Log_labels['dias_incapacidad'] =  "Dias Incapacidad";
       $Log_labels['fecha_incap'] =  "Fecha Incap";
       $Log_labels['telemedicina'] =  "Telemedicina";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['id_portafolio'] =  "Servicio";
       $Log_labels['convenio'] =  "Convenio";
       $Log_labels['remision'] =  "Remision";
       $Log_labels['np_inicio_curso'] =  "Np Inicio Curso";
       $Log_labels['np_episodios'] =  "Np Episodios";
       $Log_labels['np_factores'] =  "Np Factores";
       $Log_labels['np_personalidad'] =  "Np Personalidad";
       $Log_labels['np_filosofia'] =  "Np Filosofia";
       $Log_labels['nombre_responsable'] =  "Nombre Responsable";
       $Log_labels['tel_responsable'] =  "Tel Responsable";
       $Log_labels['parentesco_resp'] =  "Parentesco Resp";
       $Log_labels['tipo_usuario'] =  "Tipo Usuario";
       $Log_labels['numero_autorizacion'] =  "Numero Autorizacion";
       $Log_labels['cobertura_plan_beneficios'] =  "Cobertura Plan Beneficios";
       $Log_labels['numero_contrato'] =  "Numero Contrato";
       $Log_labels['numero_poliza'] =  "Numero Poliza";
       $Log_labels['modalidad_servicios'] =  "Modalidad Servicios";
       $Log_labels['grupo_servicios'] =  "Grupo Servicios";
       $Log_labels['codigo_servicios'] =  "Codigo Servicios";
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
       $Reg_Page   = $this->sc_max_reg;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_form_auditoria_consultas']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_form_auditoria_consultas_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
   if ($this->NM_ajax_flag && 'add_new_line' == $this->NM_ajax_opcao)
   {
        $this->Form_Corpo(true);
   }
   elseif ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
   {
        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['table_refresh'] = true;
        $this->Form_Table(true);
        $this->Form_Corpo(false, true);
   }
   else
   {
        $this->Form_Init();
        $this->Form_Table();
        $this->Form_Corpo();
        $this->Form_Fim();
   }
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_consulta_", "cita_", "consulta_", "control_", "departamento_", "ciudad_", "nombre_ac_", "parentesco_ac_", "responsable_ac_", "telefono_ac_", "codigo_consulta_", "finalidad_consulta_", "causa_externa_", "edad_", "motivo_consulta_", "enf_actual_", "origen_enfermedad_", "lab_tipo_consulta_", "lab_aptitud_especifica_", "lab_empresa_", "lab_cargo_", "temperatura_", "presion_sistolica_", "presion_diastolica_", "saturometria_", "frec_respiratoria_", "frec_cardiaca_", "talla_", "peso_", "imc_", "hallazgos_", "sist_osteo_", "sist_neuro_", "sist_respiratorio_", "sist_gastro_", "sist_cardio_", "sist_endo_", "sist_hema_", "sist_renal_", "sist_otros_", "analisis_", "recomendaciones_", "dias_incapacidad_", "telemedicina_", "estado_", "id_portafolio_", "convenio_", "remision_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['csrf_token'];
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

   function Form_lookup_modalidad_servicios_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_modalidad, modalidad  FROM gs_list_modalidad_servicio  ORDER BY modalidad";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = $rs->fields[0];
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
   function Form_lookup_grupo_servicios_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_grupo, grupo  FROM gs_list_grupo_servicios  ORDER BY grupo";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = $rs->fields[0];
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
   function Form_lookup_codigo_servicios_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
}
if ($this->grupo_servicios_ != "")
{ 
   $this->nm_clear_val("grupo_servicios_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_servicios, servicio FROM gs_list_servicios  WHERE grupo_servicios = '$this->grupo_servicios_' ORDER BY id_servicios";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = $rs->fields[0];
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
} 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   return $todo;

   }
   function Form_lookup_finalidad_consulta_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_finalidadconsulta, finalidad  FROM gs_list_finalidadconsulta  ORDER BY id_finalidadconsulta";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = $rs->fields[0];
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
   function Form_lookup_causa_externa_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_causaexternas, causa_externa  FROM gs_list_causaexterna  WHERE ver_2 = 1 ORDER BY causa_externa";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = $rs->fields[0];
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
   function Form_lookup_tipo_usuario_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_ripstipous, tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY codigo_fev";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = $rs->fields[0];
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
   function Form_lookup_cobertura_plan_beneficios_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cobertura, cobertura  FROM gs_list_cobertura  ORDER BY id_cobertura";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              gs_form_auditoria_consultas_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_consulta", $arg_search, str_replace(",", ".", $data_search));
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
              $this->SC_monta_condicao($comando, "departamento", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "ciudad", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre_ac", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "parentesco_ac", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "responsable_ac", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "telefono_ac", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "codigo_consulta", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_finalidad_consulta_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "finalidad_consulta", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_causa_externa_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "causa_externa", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "edad", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "motivo_consulta", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "enf_actual", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_origen_enfermedad_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "origen_enfermedad", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lab_tipo_consulta", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lab_aptitud_especifica", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_lab_empresa_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "lab_empresa", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lab_cargo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "temperatura", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "presion_sistolica", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "presion_diastolica", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "saturometria", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "frec_respiratoria", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "frec_cardiaca", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "talla", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "peso", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "imc", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "hallazgos", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_osteo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_neuro", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_respiratorio", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_gastro", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_cardio", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_endo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_hema", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_renal", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sist_otros", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "analisis", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "recomendaciones", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "dias_incapacidad", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "telemedicina", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "estado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_id_portafolio_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "id_portafolio", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_convenio_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "convenio", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "remision", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter_form'] . " and (cita IN (" . $_SESSION['consultas_rips'] . ")) and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where cita IN (" . $_SESSION['consultas_rips'] . ") and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_gs_form_auditoria_consultas = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] = $qt_geral_reg_gs_form_auditoria_consultas;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_auditoria_consultas_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_auditoria_consultas_pack_ajax_response();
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
      $nm_numeric[] = "id_consulta";$nm_numeric[] = "cita";$nm_numeric[] = "consulta";$nm_numeric[] = "control";$nm_numeric[] = "departamento";$nm_numeric[] = "ciudad";$nm_numeric[] = "responsable_ac";$nm_numeric[] = "origen_enfermedad";$nm_numeric[] = "lab_empresa";$nm_numeric[] = "temperatura";$nm_numeric[] = "presion_sistolica";$nm_numeric[] = "presion_diastolica";$nm_numeric[] = "saturometria";$nm_numeric[] = "frec_respiratoria";$nm_numeric[] = "frec_cardiaca";$nm_numeric[] = "talla";$nm_numeric[] = "peso";$nm_numeric[] = "imc";$nm_numeric[] = "dias_incapacidad";$nm_numeric[] = "telemedicina";$nm_numeric[] = "estado";$nm_numeric[] = "id_portafolio";$nm_numeric[] = "convenio";$nm_numeric[] = "remision";$nm_numeric[] = "cobertura_plan_beneficios";$nm_numeric[] = "modalidad_servicios";$nm_numeric[] = "grupo_servicios";$nm_numeric[] = "codigo_servicios";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['decimal_db'] == ".")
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
      $Nm_datas['fecha'] = "datetime";$Nm_datas['fecha_incap'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['SC_sep_date1'];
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
   function SC_lookup_finalidad_consulta_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT finalidad, id_finalidadconsulta FROM gs_list_finalidadconsulta WHERE (finalidad LIKE '%$campo%')" ; 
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
   function SC_lookup_causa_externa_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT causa_externa, id_causaexternas FROM gs_list_causaexterna WHERE (CAST (id_causaexternas AS TEXT) LIKE '%$campo%') AND (ver_2 = 1)" ; 
       }
       else
       {
           $nm_comando = "SELECT causa_externa, id_causaexternas FROM gs_list_causaexterna WHERE (causa_externa LIKE '%$campo%') AND (ver_2 = 1)" ; 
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
   function SC_lookup_origen_enfermedad_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT origen, id_origen FROM gs_list_origenenfermedad WHERE (origen LIKE '%$campo%')" ; 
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
   function SC_lookup_lab_empresa_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT Nombre, id_empresa FROM gs_lab_empresa WHERE (Nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_id_portafolio_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, idarticulo FROM articulo WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_convenio_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT razon_social, id_cliente FROM clientes WHERE (CAST (id_cliente AS TEXT) LIKE '%$campo%') AND (grupo_sanguineo_gs = 0)" ; 
       }
       else
       {
           $nm_comando = "SELECT razon_social, id_cliente FROM clientes WHERE (razon_social LIKE '%$campo%') AND (grupo_sanguineo_gs = 0)" ; 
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
       $nmgp_saida_form = "gs_form_auditoria_consultas_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_form_auditoria_consultas_fim.php";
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
       gs_form_auditoria_consultas_pack_ajax_response();
       exit;
   }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

   <HTML>
   <HEAD>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']);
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

<?php
//
class gs_form_consulta_mob_apl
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
   var $id_consulta;
   var $cita;
   var $consulta;
   var $control;
   var $fecha;
   var $fecha_hora;
   var $departamento;
   var $ciudad;
   var $nombre_ac;
   var $parentesco_ac;
   var $responsable_ac;
   var $telefono_ac;
   var $codigo_consulta;
   var $finalidad_consulta;
   var $causa_externa;
   var $edad;
   var $motivo_consulta;
   var $enf_actual;
   var $origen_enfermedad;
   var $lab_tipo_consulta;
   var $lab_aptitud_especifica;
   var $lab_empresa;
   var $lab_cargo;
   var $lab_paraclinicos;
   var $temperatura;
   var $presion_sistolica;
   var $presion_diastolica;
   var $saturometria;
   var $frec_respiratoria;
   var $frec_cardiaca;
   var $talla;
   var $peso;
   var $imc;
   var $hallazgos;
   var $sist_osteo;
   var $sist_neuro;
   var $sist_respiratorio;
   var $sist_gastro;
   var $sist_cardio;
   var $sist_endo;
   var $sist_hema;
   var $sist_renal;
   var $sist_otros;
   var $analisis;
   var $recomendaciones;
   var $dias_incapacidad;
   var $fecha_incap;
   var $telemedicina;
   var $estado;
   var $id_portafolio;
   var $convenio;
   var $remision;
   var $np_inicio_curso;
   var $np_episodios;
   var $np_factores;
   var $np_personalidad;
   var $np_filosofia;
   var $bot_terapps;
   var $boton;
   var $cod_cie10;
   var $comentarios;
   var $copia_diagnostico;
   var $copia_diagnostico_1;
   var $copia_motivo;
   var $copia_motivo_1;
   var $copia_origen;
   var $copia_origen_1;
   var $detalle_diag;
   var $enf_cie10;
   var $plantilla;
   var $plantilla_1;
   var $tipo_diagnostico;
   var $tipo_diagnostico_1;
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
          if (isset($this->NM_ajax_info['param']['analisis']))
          {
              $this->analisis = $this->NM_ajax_info['param']['analisis'];
          }
          if (isset($this->NM_ajax_info['param']['bot_terapps']))
          {
              $this->bot_terapps = $this->NM_ajax_info['param']['bot_terapps'];
          }
          if (isset($this->NM_ajax_info['param']['cod_cie10']))
          {
              $this->cod_cie10 = $this->NM_ajax_info['param']['cod_cie10'];
          }
          if (isset($this->NM_ajax_info['param']['comentarios']))
          {
              $this->comentarios = $this->NM_ajax_info['param']['comentarios'];
          }
          if (isset($this->NM_ajax_info['param']['copia_diagnostico']))
          {
              $this->copia_diagnostico = $this->NM_ajax_info['param']['copia_diagnostico'];
          }
          if (isset($this->NM_ajax_info['param']['copia_motivo']))
          {
              $this->copia_motivo = $this->NM_ajax_info['param']['copia_motivo'];
          }
          if (isset($this->NM_ajax_info['param']['copia_origen']))
          {
              $this->copia_origen = $this->NM_ajax_info['param']['copia_origen'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_diag']))
          {
              $this->detalle_diag = $this->NM_ajax_info['param']['detalle_diag'];
          }
          if (isset($this->NM_ajax_info['param']['edad']))
          {
              $this->edad = $this->NM_ajax_info['param']['edad'];
          }
          if (isset($this->NM_ajax_info['param']['enf_actual']))
          {
              $this->enf_actual = $this->NM_ajax_info['param']['enf_actual'];
          }
          if (isset($this->NM_ajax_info['param']['enf_cie10']))
          {
              $this->enf_cie10 = $this->NM_ajax_info['param']['enf_cie10'];
          }
          if (isset($this->NM_ajax_info['param']['fecha']))
          {
              $this->fecha = $this->NM_ajax_info['param']['fecha'];
          }
          if (isset($this->NM_ajax_info['param']['frec_cardiaca']))
          {
              $this->frec_cardiaca = $this->NM_ajax_info['param']['frec_cardiaca'];
          }
          if (isset($this->NM_ajax_info['param']['frec_respiratoria']))
          {
              $this->frec_respiratoria = $this->NM_ajax_info['param']['frec_respiratoria'];
          }
          if (isset($this->NM_ajax_info['param']['hallazgos']))
          {
              $this->hallazgos = $this->NM_ajax_info['param']['hallazgos'];
          }
          if (isset($this->NM_ajax_info['param']['id_consulta']))
          {
              $this->id_consulta = $this->NM_ajax_info['param']['id_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['imc']))
          {
              $this->imc = $this->NM_ajax_info['param']['imc'];
          }
          if (isset($this->NM_ajax_info['param']['motivo_consulta']))
          {
              $this->motivo_consulta = $this->NM_ajax_info['param']['motivo_consulta'];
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
          if (isset($this->NM_ajax_info['param']['np_episodios']))
          {
              $this->np_episodios = $this->NM_ajax_info['param']['np_episodios'];
          }
          if (isset($this->NM_ajax_info['param']['np_factores']))
          {
              $this->np_factores = $this->NM_ajax_info['param']['np_factores'];
          }
          if (isset($this->NM_ajax_info['param']['np_filosofia']))
          {
              $this->np_filosofia = $this->NM_ajax_info['param']['np_filosofia'];
          }
          if (isset($this->NM_ajax_info['param']['np_inicio_curso']))
          {
              $this->np_inicio_curso = $this->NM_ajax_info['param']['np_inicio_curso'];
          }
          if (isset($this->NM_ajax_info['param']['np_personalidad']))
          {
              $this->np_personalidad = $this->NM_ajax_info['param']['np_personalidad'];
          }
          if (isset($this->NM_ajax_info['param']['origen_enfermedad']))
          {
              $this->origen_enfermedad = $this->NM_ajax_info['param']['origen_enfermedad'];
          }
          if (isset($this->NM_ajax_info['param']['peso']))
          {
              $this->peso = $this->NM_ajax_info['param']['peso'];
          }
          if (isset($this->NM_ajax_info['param']['plantilla']))
          {
              $this->plantilla = $this->NM_ajax_info['param']['plantilla'];
          }
          if (isset($this->NM_ajax_info['param']['presion_diastolica']))
          {
              $this->presion_diastolica = $this->NM_ajax_info['param']['presion_diastolica'];
          }
          if (isset($this->NM_ajax_info['param']['presion_sistolica']))
          {
              $this->presion_sistolica = $this->NM_ajax_info['param']['presion_sistolica'];
          }
          if (isset($this->NM_ajax_info['param']['saturometria']))
          {
              $this->saturometria = $this->NM_ajax_info['param']['saturometria'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sist_cardio']))
          {
              $this->sist_cardio = $this->NM_ajax_info['param']['sist_cardio'];
          }
          if (isset($this->NM_ajax_info['param']['sist_endo']))
          {
              $this->sist_endo = $this->NM_ajax_info['param']['sist_endo'];
          }
          if (isset($this->NM_ajax_info['param']['sist_gastro']))
          {
              $this->sist_gastro = $this->NM_ajax_info['param']['sist_gastro'];
          }
          if (isset($this->NM_ajax_info['param']['sist_hema']))
          {
              $this->sist_hema = $this->NM_ajax_info['param']['sist_hema'];
          }
          if (isset($this->NM_ajax_info['param']['sist_neuro']))
          {
              $this->sist_neuro = $this->NM_ajax_info['param']['sist_neuro'];
          }
          if (isset($this->NM_ajax_info['param']['sist_osteo']))
          {
              $this->sist_osteo = $this->NM_ajax_info['param']['sist_osteo'];
          }
          if (isset($this->NM_ajax_info['param']['sist_otros']))
          {
              $this->sist_otros = $this->NM_ajax_info['param']['sist_otros'];
          }
          if (isset($this->NM_ajax_info['param']['sist_renal']))
          {
              $this->sist_renal = $this->NM_ajax_info['param']['sist_renal'];
          }
          if (isset($this->NM_ajax_info['param']['sist_respiratorio']))
          {
              $this->sist_respiratorio = $this->NM_ajax_info['param']['sist_respiratorio'];
          }
          if (isset($this->NM_ajax_info['param']['talla']))
          {
              $this->talla = $this->NM_ajax_info['param']['talla'];
          }
          if (isset($this->NM_ajax_info['param']['temperatura']))
          {
              $this->temperatura = $this->NM_ajax_info['param']['temperatura'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_diagnostico']))
          {
              $this->tipo_diagnostico = $this->NM_ajax_info['param']['tipo_diagnostico'];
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
      if (isset($this->nombre_pac) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nombre_pac'] = $this->nombre_pac;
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
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["nombre_pac"]) && isset($this->nombre_pac)) 
      {
          $_SESSION['nombre_pac'] = $this->nombre_pac;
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
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["nombre_pac"]) && isset($this->nombre_pac)) 
      {
          $_SESSION['nombre_pac'] = $this->nombre_pac;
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
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_form_consulta_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->nombre_pac)) 
          {
              $_SESSION['nombre_pac'] = $this->nombre_pac;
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
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->nombre_pac)) 
          {
              $_SESSION['nombre_pac'] = $this->nombre_pac;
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
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['nm_run_menu'] = 1;
      } 
      if (($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao) || (isset($this->nmgp_opcao) && $this->nmgp_opcao == "igual"))
      { }
      else
      {
          $aDtParts = explode(' ', $this->fecha);
          $this->fecha      = $aDtParts[0];
          $this->fecha_hora = $aDtParts[1];
      }
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_form_consulta_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['initialize'])
          {
              $_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  

$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_form_consulta_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_consulta_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_consulta_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_consulta_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_consulta_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_form_consulta_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_consulta_mob']['label'] = "" . $_SESSION['nombre_pac'] . "";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_form_consulta_mob")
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


      $this->arr_buttons['boton_diag']['hint']             = "";
      $this->arr_buttons['boton_diag']['type']             = "button";
      $this->arr_buttons['boton_diag']['value']            = "boton_diag";
      $this->arr_buttons['boton_diag']['display']          = "only_text";
      $this->arr_buttons['boton_diag']['display_position'] = "text_right";
      $this->arr_buttons['boton_diag']['style']            = "default";
      $this->arr_buttons['boton_diag']['image']            = "";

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


      $_SESSION['scriptcase']['error_icon']['gs_form_consulta_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_form_consulta_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['boton_diag'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_orig'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_pesq'] = " where consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_consulta_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_consulta_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_consulta_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form'];
          if (!isset($this->id_consulta)){$this->id_consulta = $this->nmgp_dados_form['id_consulta'];} 
          if (!isset($this->cita)){$this->cita = $this->nmgp_dados_form['cita'];} 
          if (!isset($this->consulta)){$this->consulta = $this->nmgp_dados_form['consulta'];} 
          if (!isset($this->control)){$this->control = $this->nmgp_dados_form['control'];} 
          if (!isset($this->departamento)){$this->departamento = $this->nmgp_dados_form['departamento'];} 
          if (!isset($this->ciudad)){$this->ciudad = $this->nmgp_dados_form['ciudad'];} 
          if (!isset($this->nombre_ac)){$this->nombre_ac = $this->nmgp_dados_form['nombre_ac'];} 
          if (!isset($this->parentesco_ac)){$this->parentesco_ac = $this->nmgp_dados_form['parentesco_ac'];} 
          if (!isset($this->responsable_ac)){$this->responsable_ac = $this->nmgp_dados_form['responsable_ac'];} 
          if (!isset($this->telefono_ac)){$this->telefono_ac = $this->nmgp_dados_form['telefono_ac'];} 
          if (!isset($this->codigo_consulta)){$this->codigo_consulta = $this->nmgp_dados_form['codigo_consulta'];} 
          if (!isset($this->finalidad_consulta)){$this->finalidad_consulta = $this->nmgp_dados_form['finalidad_consulta'];} 
          if (!isset($this->causa_externa)){$this->causa_externa = $this->nmgp_dados_form['causa_externa'];} 
          if (!isset($this->lab_tipo_consulta)){$this->lab_tipo_consulta = $this->nmgp_dados_form['lab_tipo_consulta'];} 
          if (!isset($this->lab_aptitud_especifica)){$this->lab_aptitud_especifica = $this->nmgp_dados_form['lab_aptitud_especifica'];} 
          if (!isset($this->lab_empresa)){$this->lab_empresa = $this->nmgp_dados_form['lab_empresa'];} 
          if (!isset($this->lab_cargo)){$this->lab_cargo = $this->nmgp_dados_form['lab_cargo'];} 
          if (!isset($this->lab_paraclinicos)){$this->lab_paraclinicos = $this->nmgp_dados_form['lab_paraclinicos'];} 
          if (!isset($this->recomendaciones)){$this->recomendaciones = $this->nmgp_dados_form['recomendaciones'];} 
          if (!isset($this->dias_incapacidad)){$this->dias_incapacidad = $this->nmgp_dados_form['dias_incapacidad'];} 
          if (!isset($this->fecha_incap)){$this->fecha_incap = $this->nmgp_dados_form['fecha_incap'];} 
          if (!isset($this->telemedicina)){$this->telemedicina = $this->nmgp_dados_form['telemedicina'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->id_portafolio)){$this->id_portafolio = $this->nmgp_dados_form['id_portafolio'];} 
          if (!isset($this->convenio)){$this->convenio = $this->nmgp_dados_form['convenio'];} 
          if (!isset($this->remision)){$this->remision = $this->nmgp_dados_form['remision'];} 
          if (!isset($this->boton)){$this->boton = $this->nmgp_dados_form['boton'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_form_consulta_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'gs_form_consulta/gs_form_consulta_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'gs_form_consulta_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'gs_form_consulta_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_form_consulta_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_form_consulta/gs_form_consulta_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_form_consulta_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_form_consulta_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao']))
         { 
             if ($this->id_consulta != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_consulta_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['boton_diag'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['boton_diag'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['botoes']['boton_diag'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('gs_form_diagnostico_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('gs_form_diagnostico_mob') . "/gs_form_diagnostico_mob_apl.php");
          $this->gs_form_diagnostico_mob = new gs_form_diagnostico_mob_apl;
      }
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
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
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->edad)) { $this->nm_limpa_alfa($this->edad); }
      if (isset($this->origen_enfermedad)) { $this->nm_limpa_alfa($this->origen_enfermedad); }
      if (isset($this->temperatura)) { $this->nm_limpa_alfa($this->temperatura); }
      if (isset($this->presion_sistolica)) { $this->nm_limpa_alfa($this->presion_sistolica); }
      if (isset($this->presion_diastolica)) { $this->nm_limpa_alfa($this->presion_diastolica); }
      if (isset($this->saturometria)) { $this->nm_limpa_alfa($this->saturometria); }
      if (isset($this->frec_respiratoria)) { $this->nm_limpa_alfa($this->frec_respiratoria); }
      if (isset($this->frec_cardiaca)) { $this->nm_limpa_alfa($this->frec_cardiaca); }
      if (isset($this->talla)) { $this->nm_limpa_alfa($this->talla); }
      if (isset($this->peso)) { $this->nm_limpa_alfa($this->peso); }
      if (isset($this->imc)) { $this->nm_limpa_alfa($this->imc); }
      if (isset($this->sist_osteo)) { $this->nm_limpa_alfa($this->sist_osteo); }
      if (isset($this->analisis)) { $this->nm_limpa_alfa($this->analisis); }
      if (isset($this->np_inicio_curso)) { $this->nm_limpa_alfa($this->np_inicio_curso); }
      if (isset($this->np_episodios)) { $this->nm_limpa_alfa($this->np_episodios); }
      if (isset($this->np_factores)) { $this->nm_limpa_alfa($this->np_factores); }
      if (isset($this->np_personalidad)) { $this->nm_limpa_alfa($this->np_personalidad); }
      if (isset($this->np_filosofia)) { $this->nm_limpa_alfa($this->np_filosofia); }
      if (isset($this->detalle_diag)) { $this->nm_limpa_alfa($this->detalle_diag); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "boton_diag")
          { 
              $this->sc_btn_boton_diag();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha
      $this->field_config['fecha']                 = array();
      $this->field_config['fecha']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DH', 'fecha');
      //-- temperatura
      $this->field_config['temperatura']               = array();
      $this->field_config['temperatura']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['temperatura']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['temperatura']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['temperatura']['symbol_mon'] = '';
      $this->field_config['temperatura']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['temperatura']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- saturometria
      $this->field_config['saturometria']               = array();
      $this->field_config['saturometria']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['saturometria']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['saturometria']['symbol_dec'] = '';
      $this->field_config['saturometria']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['saturometria']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- frec_respiratoria
      $this->field_config['frec_respiratoria']               = array();
      $this->field_config['frec_respiratoria']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['frec_respiratoria']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['frec_respiratoria']['symbol_dec'] = '';
      $this->field_config['frec_respiratoria']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['frec_respiratoria']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- frec_cardiaca
      $this->field_config['frec_cardiaca']               = array();
      $this->field_config['frec_cardiaca']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['frec_cardiaca']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['frec_cardiaca']['symbol_dec'] = '';
      $this->field_config['frec_cardiaca']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['frec_cardiaca']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- presion_sistolica
      $this->field_config['presion_sistolica']               = array();
      $this->field_config['presion_sistolica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['presion_sistolica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['presion_sistolica']['symbol_dec'] = '';
      $this->field_config['presion_sistolica']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['presion_sistolica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- presion_diastolica
      $this->field_config['presion_diastolica']               = array();
      $this->field_config['presion_diastolica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['presion_diastolica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['presion_diastolica']['symbol_dec'] = '';
      $this->field_config['presion_diastolica']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['presion_diastolica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- talla
      $this->field_config['talla']               = array();
      $this->field_config['talla']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['talla']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['talla']['symbol_dec'] = '';
      $this->field_config['talla']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['talla']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- peso
      $this->field_config['peso']               = array();
      $this->field_config['peso']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['peso']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['peso']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['peso']['symbol_mon'] = '';
      $this->field_config['peso']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['peso']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- imc
      $this->field_config['imc']               = array();
      $this->field_config['imc']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['imc']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['imc']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['imc']['symbol_mon'] = '';
      $this->field_config['imc']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['imc']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- enf_cie10
      $this->field_config['enf_cie10']               = array();
      $this->field_config['enf_cie10']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['enf_cie10']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['enf_cie10']['symbol_dec'] = '';
      $this->field_config['enf_cie10']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['enf_cie10']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_consulta
      $this->field_config['id_consulta']               = array();
      $this->field_config['id_consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_consulta']['symbol_dec'] = '';
      $this->field_config['id_consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
      //-- departamento
      $this->field_config['departamento']               = array();
      $this->field_config['departamento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['departamento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['departamento']['symbol_dec'] = '';
      $this->field_config['departamento']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['departamento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ciudad
      $this->field_config['ciudad']               = array();
      $this->field_config['ciudad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ciudad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ciudad']['symbol_dec'] = '';
      $this->field_config['ciudad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ciudad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- responsable_ac
      $this->field_config['responsable_ac']               = array();
      $this->field_config['responsable_ac']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['responsable_ac']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['responsable_ac']['symbol_dec'] = '';
      $this->field_config['responsable_ac']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['responsable_ac']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- lab_tipo_consulta
      $this->field_config['lab_tipo_consulta']               = array();
      $this->field_config['lab_tipo_consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lab_tipo_consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lab_tipo_consulta']['symbol_dec'] = '';
      $this->field_config['lab_tipo_consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lab_tipo_consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- lab_empresa
      $this->field_config['lab_empresa']               = array();
      $this->field_config['lab_empresa']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lab_empresa']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lab_empresa']['symbol_dec'] = '';
      $this->field_config['lab_empresa']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lab_empresa']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dias_incapacidad
      $this->field_config['dias_incapacidad']               = array();
      $this->field_config['dias_incapacidad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_incapacidad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_incapacidad']['symbol_dec'] = '';
      $this->field_config['dias_incapacidad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_incapacidad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_incap
      $this->field_config['fecha_incap']                 = array();
      $this->field_config['fecha_incap']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_incap']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_incap']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_incap');
      //-- telemedicina
      $this->field_config['telemedicina']               = array();
      $this->field_config['telemedicina']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['telemedicina']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['telemedicina']['symbol_dec'] = '';
      $this->field_config['telemedicina']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['telemedicina']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_portafolio
      $this->field_config['id_portafolio']               = array();
      $this->field_config['id_portafolio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_portafolio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_portafolio']['symbol_dec'] = '';
      $this->field_config['id_portafolio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_portafolio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- convenio
      $this->field_config['convenio']               = array();
      $this->field_config['convenio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['convenio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['convenio']['symbol_dec'] = '';
      $this->field_config['convenio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['convenio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- remision
      $this->field_config['remision']               = array();
      $this->field_config['remision']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['remision']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['remision']['symbol_dec'] = '';
      $this->field_config['remision']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['remision']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Gera_log_access'] = false;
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
         $this->bot_terapps = "";
         $this->boton = "";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_fecha' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha');
          }
          if ('validate_edad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'edad');
          }
          if ('validate_motivo_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'motivo_consulta');
          }
          if ('validate_enf_actual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'enf_actual');
          }
          if ('validate_copia_motivo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'copia_motivo');
          }
          if ('validate_origen_enfermedad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'origen_enfermedad');
          }
          if ('validate_copia_origen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'copia_origen');
          }
          if ('validate_temperatura' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'temperatura');
          }
          if ('validate_saturometria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'saturometria');
          }
          if ('validate_frec_respiratoria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'frec_respiratoria');
          }
          if ('validate_frec_cardiaca' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'frec_cardiaca');
          }
          if ('validate_presion_sistolica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'presion_sistolica');
          }
          if ('validate_presion_diastolica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'presion_diastolica');
          }
          if ('validate_talla' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'talla');
          }
          if ('validate_peso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'peso');
          }
          if ('validate_imc' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'imc');
          }
          if ('validate_plantilla' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'plantilla');
          }
          if ('validate_hallazgos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hallazgos');
          }
          if ('validate_sist_osteo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_osteo');
          }
          if ('validate_sist_neuro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_neuro');
          }
          if ('validate_sist_respiratorio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_respiratorio');
          }
          if ('validate_sist_gastro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_gastro');
          }
          if ('validate_sist_cardio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_cardio');
          }
          if ('validate_sist_endo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_endo');
          }
          if ('validate_sist_hema' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_hema');
          }
          if ('validate_sist_renal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_renal');
          }
          if ('validate_sist_otros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sist_otros');
          }
          if ('validate_analisis' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'analisis');
          }
          if ('validate_cod_cie10' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_cie10');
          }
          if ('validate_enf_cie10' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'enf_cie10');
          }
          if ('validate_tipo_diagnostico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_diagnostico');
          }
          if ('validate_comentarios' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comentarios');
          }
          if ('validate_detalle_diag' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_diag');
          }
          if ('validate_copia_diagnostico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'copia_diagnostico');
          }
          if ('validate_np_inicio_curso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'np_inicio_curso');
          }
          if ('validate_np_episodios' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'np_episodios');
          }
          if ('validate_np_factores' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'np_factores');
          }
          if ('validate_np_personalidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'np_personalidad');
          }
          if ('validate_np_filosofia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'np_filosofia');
          }
          gs_form_consulta_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_cod_cie10_onchange' == $this->NM_ajax_opcao)
          {
              $this->cod_cie10_onChange();
          }
          if ('event_enf_cie10_onchange' == $this->NM_ajax_opcao)
          {
              $this->enf_cie10_onChange();
          }
          if ('event_peso_onchange' == $this->NM_ajax_opcao)
          {
              $this->peso_onChange();
          }
          if ('event_plantilla_onclick' == $this->NM_ajax_opcao)
          {
              $this->plantilla_onClick();
          }
          if ('event_talla_onchange' == $this->NM_ajax_opcao)
          {
              $this->talla_onChange();
          }
          if ('event_scajaxbutton_boton_diag_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_boton_diag_onClick();
          }
          gs_form_consulta_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_enf_cie10' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->enf_cie10 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->enf_cie10 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE desc4 LIKE '%" . substr($this->Db->qstr($this->enf_cie10), 1, -1) . "%' ORDER BY desc4";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
          gs_form_consulta_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->copia_diagnostico))
          {
              $x = 0; 
              $this->copia_diagnostico_1 = $this->copia_diagnostico;
              $this->copia_diagnostico = ""; 
              if ($this->copia_diagnostico_1 != "") 
              { 
                  foreach ($this->copia_diagnostico_1 as $dados_copia_diagnostico_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->copia_diagnostico .= ";";
                      } 
                      $this->copia_diagnostico .= $dados_copia_diagnostico_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->copia_motivo))
          {
              $x = 0; 
              $this->copia_motivo_1 = $this->copia_motivo;
              $this->copia_motivo = ""; 
              if ($this->copia_motivo_1 != "") 
              { 
                  foreach ($this->copia_motivo_1 as $dados_copia_motivo_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->copia_motivo .= ";";
                      } 
                      $this->copia_motivo .= $dados_copia_motivo_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->copia_origen))
          {
              $x = 0; 
              $this->copia_origen_1 = $this->copia_origen;
              $this->copia_origen = ""; 
              if ($this->copia_origen_1 != "") 
              { 
                  foreach ($this->copia_origen_1 as $dados_copia_origen_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->copia_origen .= ";";
                      } 
                      $this->copia_origen .= $dados_copia_origen_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              gs_form_consulta_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_form_consulta_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          gs_form_consulta_mob_pack_ajax_response();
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
          gs_form_consulta_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_form_consulta_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("[nombre_pac]") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_form_consulta_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_form_consulta_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_form_consulta_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_form_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_consulta_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_form_consulta_mob_pack_ajax_response();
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
           case 'fecha':
               return "Fecha";
               break;
           case 'edad':
               return "Edad";
               break;
           case 'motivo_consulta':
               return "Motivo de Consulta";
               break;
           case 'enf_actual':
               return "Enfermedad Actual";
               break;
           case 'copia_motivo':
               return "";
               break;
           case 'origen_enfermedad':
               return "Origen de la Enfermedad";
               break;
           case 'copia_origen':
               return "copia_origen";
               break;
           case 'temperatura':
               return "Temperatura (°C)";
               break;
           case 'saturometria':
               return "Saturometría (%)";
               break;
           case 'frec_respiratoria':
               return "Frecuencia Respiratoria";
               break;
           case 'frec_cardiaca':
               return "Frecuencia Cardiaca";
               break;
           case 'presion_sistolica':
               return "Presion Sistólica (mmHg)";
               break;
           case 'presion_diastolica':
               return "Presion Diastólica (mmHg)";
               break;
           case 'talla':
               return "Talla (cm)";
               break;
           case 'peso':
               return "Peso (Kg)";
               break;
           case 'imc':
               return "IMC (Kg/m2)";
               break;
           case 'plantilla':
               return "Hallazgos";
               break;
           case 'hallazgos':
               return "";
               break;
           case 'sist_osteo':
               return "Sistema Osteomuscular";
               break;
           case 'sist_neuro':
               return "Sistema Neurológico";
               break;
           case 'sist_respiratorio':
               return "Sistema Respiratorio";
               break;
           case 'sist_gastro':
               return "Sistema Gastrointestinal";
               break;
           case 'sist_cardio':
               return "Sistema Cardiopulmonar";
               break;
           case 'sist_endo':
               return "Sistema Endocrino";
               break;
           case 'sist_hema':
               return "Sistema Hematológico";
               break;
           case 'sist_renal':
               return "Sistema Renal";
               break;
           case 'sist_otros':
               return "Otros Sistemas";
               break;
           case 'analisis':
               return "Analisis y Concepto";
               break;
           case 'cod_cie10':
               return "Código";
               break;
           case 'enf_cie10':
               return "Enfermedad";
               break;
           case 'tipo_diagnostico':
               return "Tipo Diagnóstico";
               break;
           case 'comentarios':
               return "Comentarios";
               break;
           case 'bot_terapps':
               return "";
               break;
           case 'detalle_diag':
               return "detalle_diag";
               break;
           case 'copia_diagnostico':
               return "copia_diagnostico";
               break;
           case 'np_inicio_curso':
               return "Inicio y Curso (síntomas):";
               break;
           case 'np_episodios':
               return "Episodios previos (inicio y curso síntomas):";
               break;
           case 'np_factores':
               return "Factores desencadenantes del problema Actual (agravantes y repercusión en su vida social, riesgos para sí o los demás):";
               break;
           case 'np_personalidad':
               return "¿Cómo podría describir su personalidad?";
               break;
           case 'np_filosofia':
               return "¿Cuál es su filosofía de vida?";
               break;
           case 'id_consulta':
               return "Id Consulta";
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
           case 'departamento':
               return "Departamento";
               break;
           case 'ciudad':
               return "Ciudad";
               break;
           case 'nombre_ac':
               return "Nombre Ac";
               break;
           case 'parentesco_ac':
               return "Parentesco Ac";
               break;
           case 'responsable_ac':
               return "Responsable Ac";
               break;
           case 'telefono_ac':
               return "Telefono Ac";
               break;
           case 'codigo_consulta':
               return "Codigo Consulta";
               break;
           case 'finalidad_consulta':
               return "Finalidad Consulta";
               break;
           case 'causa_externa':
               return "Causa Externa";
               break;
           case 'lab_tipo_consulta':
               return "Lab Tipo Consulta";
               break;
           case 'lab_aptitud_especifica':
               return "Lab Aptitud Especifica";
               break;
           case 'lab_empresa':
               return "Lab Empresa";
               break;
           case 'lab_cargo':
               return "Lab Cargo";
               break;
           case 'lab_paraclinicos':
               return "Lab Paraclinicos";
               break;
           case 'recomendaciones':
               return "Recomendaciones";
               break;
           case 'dias_incapacidad':
               return "Dias Incapacidad";
               break;
           case 'fecha_incap':
               return "Fecha Incap";
               break;
           case 'telemedicina':
               return "Telemedicina";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'id_portafolio':
               return "Id Portafolio";
               break;
           case 'convenio':
               return "Convenio";
               break;
           case 'remision':
               return "Remision";
               break;
           case 'boton':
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_form_consulta_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_consulta_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_form_consulta_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_form_consulta_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha' == $filtro)
        $this->ValidateField_fecha($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'edad' == $filtro)
        $this->ValidateField_edad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'motivo_consulta' == $filtro)
        $this->ValidateField_motivo_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'enf_actual' == $filtro)
        $this->ValidateField_enf_actual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'copia_motivo' == $filtro)
        $this->ValidateField_copia_motivo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'origen_enfermedad' == $filtro)
        $this->ValidateField_origen_enfermedad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'copia_origen' == $filtro)
        $this->ValidateField_copia_origen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'temperatura' == $filtro)
        $this->ValidateField_temperatura($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'saturometria' == $filtro)
        $this->ValidateField_saturometria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'frec_respiratoria' == $filtro)
        $this->ValidateField_frec_respiratoria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'frec_cardiaca' == $filtro)
        $this->ValidateField_frec_cardiaca($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'presion_sistolica' == $filtro)
        $this->ValidateField_presion_sistolica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'presion_diastolica' == $filtro)
        $this->ValidateField_presion_diastolica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'talla' == $filtro)
        $this->ValidateField_talla($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'peso' == $filtro)
        $this->ValidateField_peso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'imc' == $filtro)
        $this->ValidateField_imc($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'plantilla' == $filtro)
        $this->ValidateField_plantilla($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hallazgos' == $filtro)
        $this->ValidateField_hallazgos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_osteo' == $filtro)
        $this->ValidateField_sist_osteo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_neuro' == $filtro)
        $this->ValidateField_sist_neuro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_respiratorio' == $filtro)
        $this->ValidateField_sist_respiratorio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_gastro' == $filtro)
        $this->ValidateField_sist_gastro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_cardio' == $filtro)
        $this->ValidateField_sist_cardio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_endo' == $filtro)
        $this->ValidateField_sist_endo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_hema' == $filtro)
        $this->ValidateField_sist_hema($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_renal' == $filtro)
        $this->ValidateField_sist_renal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sist_otros' == $filtro)
        $this->ValidateField_sist_otros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'analisis' == $filtro)
        $this->ValidateField_analisis($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_cie10' == $filtro)
        $this->ValidateField_cod_cie10($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'enf_cie10' == $filtro)
        $this->ValidateField_enf_cie10($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_diagnostico' == $filtro)
        $this->ValidateField_tipo_diagnostico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comentarios' == $filtro)
        $this->ValidateField_comentarios($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_diag' == $filtro)
        $this->ValidateField_detalle_diag($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'copia_diagnostico' == $filtro)
        $this->ValidateField_copia_diagnostico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'np_inicio_curso' == $filtro)
        $this->ValidateField_np_inicio_curso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'np_episodios' == $filtro)
        $this->ValidateField_np_episodios($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'np_factores' == $filtro)
        $this->ValidateField_np_factores($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'np_personalidad' == $filtro)
        $this->ValidateField_np_personalidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'np_filosofia' == $filtro)
        $this->ValidateField_np_filosofia($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
              $_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_copia_diagnostico = $this->copia_diagnostico;
    $original_copia_motivo = $this->copia_motivo;
    $original_copia_origen = $this->copia_origen;
    $original_fecha = $this->fecha;
    $original_motivo_consulta = $this->motivo_consulta;
    $original_origen_enfermedad = $this->origen_enfermedad;
}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
  if($this->copia_motivo  == 1)
{
	$update_table  = 'gs_consulta';      
	$update_where  = "consulta = $this->sc_temp_var_consulta AND control = 0"; 
	$update_fields = array(   
		"motivo_consulta = '$this->motivo_consulta'",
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
                gs_form_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

if($this->copia_origen  == 1)
{
	$update_table  = 'gs_consulta';      
	$update_where  = "consulta = $this->sc_temp_var_consulta AND control = 0"; 
	$update_fields = array(   
		"origen_enfermedad = '$this->origen_enfermedad'",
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
                gs_form_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

if($this->copia_diagnostico  == 1)
{
	 
      $nm_select = "SELECT consulta, control, id_codcie10, tipo_diagnostico, comentarios FROM gs_diagnostico WHERE consulta = $this->sc_temp_var_consulta AND control = $this->sc_temp_var_control"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_diag = array();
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_diag[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_diag = false;
          $this->ds_diag_erro = $this->Db->ErrorMsg();
      } 
;
	$c = count($this->ds_diag );
	for($t=0;$t<$c;$t++)
	{
		$codigo = $this->ds_diag[$t][2];
		$tipo = $this->ds_diag[$t][3];
		$comentario = $this->ds_diag[$t][4];
		$insert_table  = 'gs_diagnostico';      
		$insert_fields = array(   
			'consulta' => "'$this->sc_temp_var_consulta'",
			'control' => "'0'",
			'id_codcie10' => "'$codigo'",
			'tipo_diagnostico' => "'$tipo'",
			'comentarios' => "'$comentario'",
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
                gs_form_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
}

$fecha_cons = date('Y-m-d h:i:s A');
$this->fecha  = $fecha_cons;
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_copia_diagnostico != $this->copia_diagnostico || (isset($bFlagRead_copia_diagnostico) && $bFlagRead_copia_diagnostico)))
    {
        $this->ajax_return_values_copia_diagnostico(true);
    }
    if (($original_copia_motivo != $this->copia_motivo || (isset($bFlagRead_copia_motivo) && $bFlagRead_copia_motivo)))
    {
        $this->ajax_return_values_copia_motivo(true);
    }
    if (($original_copia_origen != $this->copia_origen || (isset($bFlagRead_copia_origen) && $bFlagRead_copia_origen)))
    {
        $this->ajax_return_values_copia_origen(true);
    }
    if (($original_fecha != $this->fecha || (isset($bFlagRead_fecha) && $bFlagRead_fecha)))
    {
        $this->ajax_return_values_fecha(true);
    }
    if (($original_motivo_consulta != $this->motivo_consulta || (isset($bFlagRead_motivo_consulta) && $bFlagRead_motivo_consulta)))
    {
        $this->ajax_return_values_motivo_consulta(true);
    }
    if (($original_origen_enfermedad != $this->origen_enfermedad || (isset($bFlagRead_origen_enfermedad) && $bFlagRead_origen_enfermedad)))
    {
        $this->ajax_return_values_origen_enfermedad(true);
    }
}
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off'; 
          }
      }
   }

    function ValidateField_fecha(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha']['date_sep']) ; 
          if (trim($this->fecha) != "")  
          { 
              if ($teste_validade->Data($this->fecha, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha']))
                  {
                      $Campos_Erros['fecha'] = array();
                  }
                  $Campos_Erros['fecha'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
      nm_limpa_hora($this->fecha_hora, $this->field_config['fecha_hora']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['fecha_hora']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['fecha_hora']['time_sep']) ; 
          if (trim($this->fecha_hora) != "")  
          { 
              if ($teste_validade->Hora($this->fecha_hora, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_hora']))
                  {
                      $Campos_Erros['fecha_hora'] = array();
                  }
                  $Campos_Erros['fecha_hora'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
      if (isset($Campos_Erros['fecha']) && isset($Campos_Erros['fecha_hora']))
      {
          $this->removeDuplicateDttmError($Campos_Erros['fecha'], $Campos_Erros['fecha_hora']);
          if (empty($Campos_Erros['fecha_hora']))
          {
              unset($Campos_Erros['fecha_hora']);
          }
          if (isset($this->NM_ajax_info['errList']['fecha']))
          {
              $this->NM_ajax_info['errList']['fecha'] = array_unique($this->NM_ajax_info['errList']['fecha']);
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_hora';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_hora

    function ValidateField_edad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['edad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['edad'] == "on")) 
      { 
          if ($this->edad == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Edad" ; 
              if (!isset($Campos_Erros['edad']))
              {
                  $Campos_Erros['edad'] = array();
              }
              $Campos_Erros['edad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['edad']) || !is_array($this->NM_ajax_info['errList']['edad']))
                  {
                      $this->NM_ajax_info['errList']['edad'] = array();
                  }
                  $this->NM_ajax_info['errList']['edad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->edad) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Edad " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['edad']))
              {
                  $Campos_Erros['edad'] = array();
              }
              $Campos_Erros['edad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['edad']) || !is_array($this->NM_ajax_info['errList']['edad']))
              {
                  $this->NM_ajax_info['errList']['edad'] = array();
              }
              $this->NM_ajax_info['errList']['edad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'edad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_edad

    function ValidateField_motivo_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['motivo_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['motivo_consulta'] == "on")) 
      { 
          if ($this->motivo_consulta == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Motivo de Consulta" ; 
              if (!isset($Campos_Erros['motivo_consulta']))
              {
                  $Campos_Erros['motivo_consulta'] = array();
              }
              $Campos_Erros['motivo_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['motivo_consulta']) || !is_array($this->NM_ajax_info['errList']['motivo_consulta']))
                  {
                      $this->NM_ajax_info['errList']['motivo_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['motivo_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->motivo_consulta) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Motivo de Consulta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['motivo_consulta']))
              {
                  $Campos_Erros['motivo_consulta'] = array();
              }
              $Campos_Erros['motivo_consulta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['motivo_consulta']) || !is_array($this->NM_ajax_info['errList']['motivo_consulta']))
              {
                  $this->NM_ajax_info['errList']['motivo_consulta'] = array();
              }
              $this->NM_ajax_info['errList']['motivo_consulta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'motivo_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_motivo_consulta

    function ValidateField_enf_actual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->enf_actual) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Enfermedad Actual " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['enf_actual']))
              {
                  $Campos_Erros['enf_actual'] = array();
              }
              $Campos_Erros['enf_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['enf_actual']) || !is_array($this->NM_ajax_info['errList']['enf_actual']))
              {
                  $this->NM_ajax_info['errList']['enf_actual'] = array();
              }
              $this->NM_ajax_info['errList']['enf_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'enf_actual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_enf_actual

    function ValidateField_copia_motivo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->copia_motivo == "" && $this->nmgp_opcao != "excluir")
      { 
          $this->copia_motivo = "0";
      } 
      else 
      { 
          if (is_array($this->copia_motivo))
          {
              $x = 0; 
              $this->copia_motivo_1 = array(); 
              foreach ($this->copia_motivo as $ind => $dados_copia_motivo_1 ) 
              {
                  if ($dados_copia_motivo_1 != "") 
                  {
                      $this->copia_motivo_1[] = $dados_copia_motivo_1;
                  } 
              } 
              $this->copia_motivo = ""; 
              foreach ($this->copia_motivo_1 as $dados_copia_motivo_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->copia_motivo .= ";";
                   } 
                   $this->copia_motivo .= $dados_copia_motivo_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'copia_motivo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_copia_motivo

    function ValidateField_origen_enfermedad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->origen_enfermedad == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['origen_enfermedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['origen_enfermedad'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Origen de la Enfermedad" ; 
          if (!isset($Campos_Erros['origen_enfermedad']))
          {
              $Campos_Erros['origen_enfermedad'] = array();
          }
          $Campos_Erros['origen_enfermedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['origen_enfermedad']) || !is_array($this->NM_ajax_info['errList']['origen_enfermedad']))
                  {
                      $this->NM_ajax_info['errList']['origen_enfermedad'] = array();
                  }
                  $this->NM_ajax_info['errList']['origen_enfermedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->origen_enfermedad != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']) && !in_array($this->origen_enfermedad, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['origen_enfermedad']))
              {
                  $Campos_Erros['origen_enfermedad'] = array();
              }
              $Campos_Erros['origen_enfermedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['origen_enfermedad']) || !is_array($this->NM_ajax_info['errList']['origen_enfermedad']))
              {
                  $this->NM_ajax_info['errList']['origen_enfermedad'] = array();
              }
              $this->NM_ajax_info['errList']['origen_enfermedad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'origen_enfermedad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_origen_enfermedad

    function ValidateField_copia_origen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->copia_origen == "" && $this->nmgp_opcao != "excluir")
      { 
          $this->copia_origen = "0";
      } 
      else 
      { 
          if (is_array($this->copia_origen))
          {
              $x = 0; 
              $this->copia_origen_1 = array(); 
              foreach ($this->copia_origen as $ind => $dados_copia_origen_1 ) 
              {
                  if ($dados_copia_origen_1 != "") 
                  {
                      $this->copia_origen_1[] = $dados_copia_origen_1;
                  } 
              } 
              $this->copia_origen = ""; 
              foreach ($this->copia_origen_1 as $dados_copia_origen_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->copia_origen .= ";";
                   } 
                   $this->copia_origen .= $dados_copia_origen_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'copia_origen';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_copia_origen

    function ValidateField_temperatura(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->temperatura === "" || is_null($this->temperatura))  
      { 
          $this->temperatura = 0;
          $this->sc_force_zero[] = 'temperatura';
      } 
      if (!empty($this->field_config['temperatura']['symbol_dec']))
      {
          $this->sc_remove_currency($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp'], $this->field_config['temperatura']['symbol_mon']); 
          nm_limpa_valor($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp']) ; 
          if ('.' == substr($this->temperatura, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->temperatura, 1)))
              {
                  $this->temperatura = '';
              }
              else
              {
                  $this->temperatura = '0' . $this->temperatura;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->temperatura != '')  
          { 
              $iTestSize = 6;
              if (strlen($this->temperatura) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Temperatura (°C): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['temperatura']))
                  {
                      $Campos_Erros['temperatura'] = array();
                  }
                  $Campos_Erros['temperatura'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['temperatura']) || !is_array($this->NM_ajax_info['errList']['temperatura']))
                  {
                      $this->NM_ajax_info['errList']['temperatura'] = array();
                  }
                  $this->NM_ajax_info['errList']['temperatura'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->temperatura, 4, 1, -0, 99999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Temperatura (°C); " ; 
                  if (!isset($Campos_Erros['temperatura']))
                  {
                      $Campos_Erros['temperatura'] = array();
                  }
                  $Campos_Erros['temperatura'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['temperatura']) || !is_array($this->NM_ajax_info['errList']['temperatura']))
                  {
                      $this->NM_ajax_info['errList']['temperatura'] = array();
                  }
                  $this->NM_ajax_info['errList']['temperatura'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'temperatura';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_temperatura

    function ValidateField_saturometria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->saturometria === "" || is_null($this->saturometria))  
      { 
          $this->saturometria = 0;
          $this->sc_force_zero[] = 'saturometria';
      } 
      nm_limpa_numero($this->saturometria, $this->field_config['saturometria']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->saturometria != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->saturometria) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saturometría (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['saturometria']))
                  {
                      $Campos_Erros['saturometria'] = array();
                  }
                  $Campos_Erros['saturometria'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['saturometria']) || !is_array($this->NM_ajax_info['errList']['saturometria']))
                  {
                      $this->NM_ajax_info['errList']['saturometria'] = array();
                  }
                  $this->NM_ajax_info['errList']['saturometria'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->saturometria, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saturometría (%); " ; 
                  if (!isset($Campos_Erros['saturometria']))
                  {
                      $Campos_Erros['saturometria'] = array();
                  }
                  $Campos_Erros['saturometria'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['saturometria']) || !is_array($this->NM_ajax_info['errList']['saturometria']))
                  {
                      $this->NM_ajax_info['errList']['saturometria'] = array();
                  }
                  $this->NM_ajax_info['errList']['saturometria'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'saturometria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_saturometria

    function ValidateField_frec_respiratoria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->frec_respiratoria === "" || is_null($this->frec_respiratoria))  
      { 
          $this->frec_respiratoria = 0;
          $this->sc_force_zero[] = 'frec_respiratoria';
      } 
      nm_limpa_numero($this->frec_respiratoria, $this->field_config['frec_respiratoria']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->frec_respiratoria != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->frec_respiratoria) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Frecuencia Respiratoria: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['frec_respiratoria']))
                  {
                      $Campos_Erros['frec_respiratoria'] = array();
                  }
                  $Campos_Erros['frec_respiratoria'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['frec_respiratoria']) || !is_array($this->NM_ajax_info['errList']['frec_respiratoria']))
                  {
                      $this->NM_ajax_info['errList']['frec_respiratoria'] = array();
                  }
                  $this->NM_ajax_info['errList']['frec_respiratoria'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->frec_respiratoria, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Frecuencia Respiratoria; " ; 
                  if (!isset($Campos_Erros['frec_respiratoria']))
                  {
                      $Campos_Erros['frec_respiratoria'] = array();
                  }
                  $Campos_Erros['frec_respiratoria'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['frec_respiratoria']) || !is_array($this->NM_ajax_info['errList']['frec_respiratoria']))
                  {
                      $this->NM_ajax_info['errList']['frec_respiratoria'] = array();
                  }
                  $this->NM_ajax_info['errList']['frec_respiratoria'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'frec_respiratoria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_frec_respiratoria

    function ValidateField_frec_cardiaca(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->frec_cardiaca === "" || is_null($this->frec_cardiaca))  
      { 
          $this->frec_cardiaca = 0;
          $this->sc_force_zero[] = 'frec_cardiaca';
      } 
      nm_limpa_numero($this->frec_cardiaca, $this->field_config['frec_cardiaca']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->frec_cardiaca != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->frec_cardiaca) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Frecuencia Cardiaca: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['frec_cardiaca']))
                  {
                      $Campos_Erros['frec_cardiaca'] = array();
                  }
                  $Campos_Erros['frec_cardiaca'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['frec_cardiaca']) || !is_array($this->NM_ajax_info['errList']['frec_cardiaca']))
                  {
                      $this->NM_ajax_info['errList']['frec_cardiaca'] = array();
                  }
                  $this->NM_ajax_info['errList']['frec_cardiaca'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->frec_cardiaca, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Frecuencia Cardiaca; " ; 
                  if (!isset($Campos_Erros['frec_cardiaca']))
                  {
                      $Campos_Erros['frec_cardiaca'] = array();
                  }
                  $Campos_Erros['frec_cardiaca'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['frec_cardiaca']) || !is_array($this->NM_ajax_info['errList']['frec_cardiaca']))
                  {
                      $this->NM_ajax_info['errList']['frec_cardiaca'] = array();
                  }
                  $this->NM_ajax_info['errList']['frec_cardiaca'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'frec_cardiaca';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_frec_cardiaca

    function ValidateField_presion_sistolica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->presion_sistolica === "" || is_null($this->presion_sistolica))  
      { 
          $this->presion_sistolica = 0;
          $this->sc_force_zero[] = 'presion_sistolica';
      } 
      nm_limpa_numero($this->presion_sistolica, $this->field_config['presion_sistolica']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->presion_sistolica != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->presion_sistolica) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Presion Sistólica (mmHg): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['presion_sistolica']))
                  {
                      $Campos_Erros['presion_sistolica'] = array();
                  }
                  $Campos_Erros['presion_sistolica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['presion_sistolica']) || !is_array($this->NM_ajax_info['errList']['presion_sistolica']))
                  {
                      $this->NM_ajax_info['errList']['presion_sistolica'] = array();
                  }
                  $this->NM_ajax_info['errList']['presion_sistolica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->presion_sistolica, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Presion Sistólica (mmHg); " ; 
                  if (!isset($Campos_Erros['presion_sistolica']))
                  {
                      $Campos_Erros['presion_sistolica'] = array();
                  }
                  $Campos_Erros['presion_sistolica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['presion_sistolica']) || !is_array($this->NM_ajax_info['errList']['presion_sistolica']))
                  {
                      $this->NM_ajax_info['errList']['presion_sistolica'] = array();
                  }
                  $this->NM_ajax_info['errList']['presion_sistolica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'presion_sistolica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_presion_sistolica

    function ValidateField_presion_diastolica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->presion_diastolica === "" || is_null($this->presion_diastolica))  
      { 
          $this->presion_diastolica = 0;
          $this->sc_force_zero[] = 'presion_diastolica';
      } 
      nm_limpa_numero($this->presion_diastolica, $this->field_config['presion_diastolica']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->presion_diastolica != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->presion_diastolica) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Presion Diastólica (mmHg): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['presion_diastolica']))
                  {
                      $Campos_Erros['presion_diastolica'] = array();
                  }
                  $Campos_Erros['presion_diastolica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['presion_diastolica']) || !is_array($this->NM_ajax_info['errList']['presion_diastolica']))
                  {
                      $this->NM_ajax_info['errList']['presion_diastolica'] = array();
                  }
                  $this->NM_ajax_info['errList']['presion_diastolica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->presion_diastolica, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Presion Diastólica (mmHg); " ; 
                  if (!isset($Campos_Erros['presion_diastolica']))
                  {
                      $Campos_Erros['presion_diastolica'] = array();
                  }
                  $Campos_Erros['presion_diastolica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['presion_diastolica']) || !is_array($this->NM_ajax_info['errList']['presion_diastolica']))
                  {
                      $this->NM_ajax_info['errList']['presion_diastolica'] = array();
                  }
                  $this->NM_ajax_info['errList']['presion_diastolica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'presion_diastolica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_presion_diastolica

    function ValidateField_talla(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->talla === "" || is_null($this->talla))  
      { 
          $this->talla = 0;
          $this->sc_force_zero[] = 'talla';
      } 
      nm_limpa_numero($this->talla, $this->field_config['talla']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->talla != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->talla) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Talla (cm): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['talla']))
                  {
                      $Campos_Erros['talla'] = array();
                  }
                  $Campos_Erros['talla'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['talla']) || !is_array($this->NM_ajax_info['errList']['talla']))
                  {
                      $this->NM_ajax_info['errList']['talla'] = array();
                  }
                  $this->NM_ajax_info['errList']['talla'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->talla, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Talla (cm); " ; 
                  if (!isset($Campos_Erros['talla']))
                  {
                      $Campos_Erros['talla'] = array();
                  }
                  $Campos_Erros['talla'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['talla']) || !is_array($this->NM_ajax_info['errList']['talla']))
                  {
                      $this->NM_ajax_info['errList']['talla'] = array();
                  }
                  $this->NM_ajax_info['errList']['talla'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'talla';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_talla

    function ValidateField_peso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->peso === "" || is_null($this->peso))  
      { 
          $this->peso = 0;
          $this->sc_force_zero[] = 'peso';
      } 
      if (!empty($this->field_config['peso']['symbol_dec']))
      {
          $this->sc_remove_currency($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp'], $this->field_config['peso']['symbol_mon']); 
          nm_limpa_valor($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp']) ; 
          if ('.' == substr($this->peso, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->peso, 1)))
              {
                  $this->peso = '';
              }
              else
              {
                  $this->peso = '0' . $this->peso;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->peso != '')  
          { 
              $iTestSize = 5;
              if (strlen($this->peso) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Peso (Kg): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['peso']))
                  {
                      $Campos_Erros['peso'] = array();
                  }
                  $Campos_Erros['peso'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['peso']) || !is_array($this->NM_ajax_info['errList']['peso']))
                  {
                      $this->NM_ajax_info['errList']['peso'] = array();
                  }
                  $this->NM_ajax_info['errList']['peso'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->peso, 3, 1, -0, 9999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Peso (Kg); " ; 
                  if (!isset($Campos_Erros['peso']))
                  {
                      $Campos_Erros['peso'] = array();
                  }
                  $Campos_Erros['peso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['peso']) || !is_array($this->NM_ajax_info['errList']['peso']))
                  {
                      $this->NM_ajax_info['errList']['peso'] = array();
                  }
                  $this->NM_ajax_info['errList']['peso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'peso';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_peso

    function ValidateField_imc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->imc === "" || is_null($this->imc))  
      { 
          $this->imc = 0;
          $this->sc_force_zero[] = 'imc';
      } 
      if (!empty($this->field_config['imc']['symbol_dec']))
      {
          $this->sc_remove_currency($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp'], $this->field_config['imc']['symbol_mon']); 
          nm_limpa_valor($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp']) ; 
          if ('.' == substr($this->imc, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->imc, 1)))
              {
                  $this->imc = '';
              }
              else
              {
                  $this->imc = '0' . $this->imc;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->imc != '')  
          { 
              $iTestSize = 5;
              if (strlen($this->imc) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IMC (Kg/m2): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['imc']))
                  {
                      $Campos_Erros['imc'] = array();
                  }
                  $Campos_Erros['imc'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['imc']) || !is_array($this->NM_ajax_info['errList']['imc']))
                  {
                      $this->NM_ajax_info['errList']['imc'] = array();
                  }
                  $this->NM_ajax_info['errList']['imc'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->imc, 3, 1, -0, 9999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IMC (Kg/m2); " ; 
                  if (!isset($Campos_Erros['imc']))
                  {
                      $Campos_Erros['imc'] = array();
                  }
                  $Campos_Erros['imc'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['imc']) || !is_array($this->NM_ajax_info['errList']['imc']))
                  {
                      $this->NM_ajax_info['errList']['imc'] = array();
                  }
                  $this->NM_ajax_info['errList']['imc'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'imc';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_imc

    function ValidateField_plantilla(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->plantilla) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']) && !in_array($this->plantilla, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['plantilla']))
                   {
                       $Campos_Erros['plantilla'] = array();
                   }
                   $Campos_Erros['plantilla'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['plantilla']) || !is_array($this->NM_ajax_info['errList']['plantilla']))
                   {
                       $this->NM_ajax_info['errList']['plantilla'] = array();
                   }
                   $this->NM_ajax_info['errList']['plantilla'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'plantilla';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_plantilla

    function ValidateField_hallazgos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->hallazgos) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['hallazgos']))
              {
                  $Campos_Erros['hallazgos'] = array();
              }
              $Campos_Erros['hallazgos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['hallazgos']) || !is_array($this->NM_ajax_info['errList']['hallazgos']))
              {
                  $this->NM_ajax_info['errList']['hallazgos'] = array();
              }
              $this->NM_ajax_info['errList']['hallazgos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'hallazgos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_hallazgos

    function ValidateField_sist_osteo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_osteo) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Osteomuscular " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_osteo']))
              {
                  $Campos_Erros['sist_osteo'] = array();
              }
              $Campos_Erros['sist_osteo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_osteo']) || !is_array($this->NM_ajax_info['errList']['sist_osteo']))
              {
                  $this->NM_ajax_info['errList']['sist_osteo'] = array();
              }
              $this->NM_ajax_info['errList']['sist_osteo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_osteo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_osteo

    function ValidateField_sist_neuro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_neuro) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Neurológico " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_neuro']))
              {
                  $Campos_Erros['sist_neuro'] = array();
              }
              $Campos_Erros['sist_neuro'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_neuro']) || !is_array($this->NM_ajax_info['errList']['sist_neuro']))
              {
                  $this->NM_ajax_info['errList']['sist_neuro'] = array();
              }
              $this->NM_ajax_info['errList']['sist_neuro'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_neuro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_neuro

    function ValidateField_sist_respiratorio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_respiratorio) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Respiratorio " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_respiratorio']))
              {
                  $Campos_Erros['sist_respiratorio'] = array();
              }
              $Campos_Erros['sist_respiratorio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_respiratorio']) || !is_array($this->NM_ajax_info['errList']['sist_respiratorio']))
              {
                  $this->NM_ajax_info['errList']['sist_respiratorio'] = array();
              }
              $this->NM_ajax_info['errList']['sist_respiratorio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_respiratorio';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_respiratorio

    function ValidateField_sist_gastro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_gastro) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Gastrointestinal " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_gastro']))
              {
                  $Campos_Erros['sist_gastro'] = array();
              }
              $Campos_Erros['sist_gastro'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_gastro']) || !is_array($this->NM_ajax_info['errList']['sist_gastro']))
              {
                  $this->NM_ajax_info['errList']['sist_gastro'] = array();
              }
              $this->NM_ajax_info['errList']['sist_gastro'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_gastro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_gastro

    function ValidateField_sist_cardio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_cardio) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Cardiopulmonar " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_cardio']))
              {
                  $Campos_Erros['sist_cardio'] = array();
              }
              $Campos_Erros['sist_cardio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_cardio']) || !is_array($this->NM_ajax_info['errList']['sist_cardio']))
              {
                  $this->NM_ajax_info['errList']['sist_cardio'] = array();
              }
              $this->NM_ajax_info['errList']['sist_cardio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_cardio';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_cardio

    function ValidateField_sist_endo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_endo) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Endocrino " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_endo']))
              {
                  $Campos_Erros['sist_endo'] = array();
              }
              $Campos_Erros['sist_endo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_endo']) || !is_array($this->NM_ajax_info['errList']['sist_endo']))
              {
                  $this->NM_ajax_info['errList']['sist_endo'] = array();
              }
              $this->NM_ajax_info['errList']['sist_endo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_endo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_endo

    function ValidateField_sist_hema(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_hema) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Hematológico " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_hema']))
              {
                  $Campos_Erros['sist_hema'] = array();
              }
              $Campos_Erros['sist_hema'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_hema']) || !is_array($this->NM_ajax_info['errList']['sist_hema']))
              {
                  $this->NM_ajax_info['errList']['sist_hema'] = array();
              }
              $this->NM_ajax_info['errList']['sist_hema'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_hema';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_hema

    function ValidateField_sist_renal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_renal) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Sistema Renal " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_renal']))
              {
                  $Campos_Erros['sist_renal'] = array();
              }
              $Campos_Erros['sist_renal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_renal']) || !is_array($this->NM_ajax_info['errList']['sist_renal']))
              {
                  $this->NM_ajax_info['errList']['sist_renal'] = array();
              }
              $this->NM_ajax_info['errList']['sist_renal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_renal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_renal

    function ValidateField_sist_otros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sist_otros) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Otros Sistemas " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sist_otros']))
              {
                  $Campos_Erros['sist_otros'] = array();
              }
              $Campos_Erros['sist_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sist_otros']) || !is_array($this->NM_ajax_info['errList']['sist_otros']))
              {
                  $this->NM_ajax_info['errList']['sist_otros'] = array();
              }
              $this->NM_ajax_info['errList']['sist_otros'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sist_otros';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sist_otros

    function ValidateField_analisis(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->analisis) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Analisis y Concepto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['analisis']))
              {
                  $Campos_Erros['analisis'] = array();
              }
              $Campos_Erros['analisis'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['analisis']) || !is_array($this->NM_ajax_info['errList']['analisis']))
              {
                  $this->NM_ajax_info['errList']['analisis'] = array();
              }
              $this->NM_ajax_info['errList']['analisis'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'analisis';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_analisis

    function ValidateField_cod_cie10(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_cie10) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Código " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_cie10']))
              {
                  $Campos_Erros['cod_cie10'] = array();
              }
              $Campos_Erros['cod_cie10'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_cie10']) || !is_array($this->NM_ajax_info['errList']['cod_cie10']))
              {
                  $this->NM_ajax_info['errList']['cod_cie10'] = array();
              }
              $this->NM_ajax_info['errList']['cod_cie10'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod_cie10';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod_cie10

    function ValidateField_enf_cie10(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->enf_cie10 === "" || is_null($this->enf_cie10))  
      { 
          $this->enf_cie10 = 0;
          $this->sc_force_zero[] = 'enf_cie10';
      } 
      nm_limpa_numero($this->enf_cie10, $this->field_config['enf_cie10']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->enf_cie10 != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->enf_cie10) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Enfermedad: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['enf_cie10']))
                  {
                      $Campos_Erros['enf_cie10'] = array();
                  }
                  $Campos_Erros['enf_cie10'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['enf_cie10']) || !is_array($this->NM_ajax_info['errList']['enf_cie10']))
                  {
                      $this->NM_ajax_info['errList']['enf_cie10'] = array();
                  }
                  $this->NM_ajax_info['errList']['enf_cie10'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->enf_cie10, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Enfermedad; " ; 
                  if (!isset($Campos_Erros['enf_cie10']))
                  {
                      $Campos_Erros['enf_cie10'] = array();
                  }
                  $Campos_Erros['enf_cie10'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['enf_cie10']) || !is_array($this->NM_ajax_info['errList']['enf_cie10']))
                  {
                      $this->NM_ajax_info['errList']['enf_cie10'] = array();
                  }
                  $this->NM_ajax_info['errList']['enf_cie10'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'enf_cie10';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_enf_cie10

    function ValidateField_tipo_diagnostico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->tipo_diagnostico) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']) && !in_array($this->tipo_diagnostico, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_diagnostico']))
                   {
                       $Campos_Erros['tipo_diagnostico'] = array();
                   }
                   $Campos_Erros['tipo_diagnostico'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_diagnostico']) || !is_array($this->NM_ajax_info['errList']['tipo_diagnostico']))
                   {
                       $this->NM_ajax_info['errList']['tipo_diagnostico'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_diagnostico'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_diagnostico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_diagnostico

    function ValidateField_comentarios(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->comentarios) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Comentarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['comentarios']))
              {
                  $Campos_Erros['comentarios'] = array();
              }
              $Campos_Erros['comentarios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['comentarios']) || !is_array($this->NM_ajax_info['errList']['comentarios']))
              {
                  $this->NM_ajax_info['errList']['comentarios'] = array();
              }
              $this->NM_ajax_info['errList']['comentarios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'comentarios';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_comentarios

    function ValidateField_detalle_diag(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->detalle_diag) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'detalle_diag';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_detalle_diag

    function ValidateField_copia_diagnostico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->copia_diagnostico == "" && $this->nmgp_opcao != "excluir")
      { 
          $this->copia_diagnostico = "0";
      } 
      else 
      { 
          if (is_array($this->copia_diagnostico))
          {
              $x = 0; 
              $this->copia_diagnostico_1 = array(); 
              foreach ($this->copia_diagnostico as $ind => $dados_copia_diagnostico_1 ) 
              {
                  if ($dados_copia_diagnostico_1 != "") 
                  {
                      $this->copia_diagnostico_1[] = $dados_copia_diagnostico_1;
                  } 
              } 
              $this->copia_diagnostico = ""; 
              foreach ($this->copia_diagnostico_1 as $dados_copia_diagnostico_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->copia_diagnostico .= ";";
                   } 
                   $this->copia_diagnostico .= $dados_copia_diagnostico_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'copia_diagnostico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_copia_diagnostico

    function ValidateField_np_inicio_curso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->np_inicio_curso) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Inicio y Curso (síntomas): " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['np_inicio_curso']))
              {
                  $Campos_Erros['np_inicio_curso'] = array();
              }
              $Campos_Erros['np_inicio_curso'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['np_inicio_curso']) || !is_array($this->NM_ajax_info['errList']['np_inicio_curso']))
              {
                  $this->NM_ajax_info['errList']['np_inicio_curso'] = array();
              }
              $this->NM_ajax_info['errList']['np_inicio_curso'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'np_inicio_curso';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_np_inicio_curso

    function ValidateField_np_episodios(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->np_episodios) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Episodios previos (inicio y curso síntomas): " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['np_episodios']))
              {
                  $Campos_Erros['np_episodios'] = array();
              }
              $Campos_Erros['np_episodios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['np_episodios']) || !is_array($this->NM_ajax_info['errList']['np_episodios']))
              {
                  $this->NM_ajax_info['errList']['np_episodios'] = array();
              }
              $this->NM_ajax_info['errList']['np_episodios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'np_episodios';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_np_episodios

    function ValidateField_np_factores(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->np_factores) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Factores desencadenantes del problema Actual (agravantes y repercusión en su vida social, riesgos para sí o los demás): " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['np_factores']))
              {
                  $Campos_Erros['np_factores'] = array();
              }
              $Campos_Erros['np_factores'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['np_factores']) || !is_array($this->NM_ajax_info['errList']['np_factores']))
              {
                  $this->NM_ajax_info['errList']['np_factores'] = array();
              }
              $this->NM_ajax_info['errList']['np_factores'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'np_factores';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_np_factores

    function ValidateField_np_personalidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->np_personalidad) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "¿Cómo podría describir su personalidad? " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['np_personalidad']))
              {
                  $Campos_Erros['np_personalidad'] = array();
              }
              $Campos_Erros['np_personalidad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['np_personalidad']) || !is_array($this->NM_ajax_info['errList']['np_personalidad']))
              {
                  $this->NM_ajax_info['errList']['np_personalidad'] = array();
              }
              $this->NM_ajax_info['errList']['np_personalidad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'np_personalidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_np_personalidad

    function ValidateField_np_filosofia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->np_filosofia) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "¿Cuál es su filosofía de vida? " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['np_filosofia']))
              {
                  $Campos_Erros['np_filosofia'] = array();
              }
              $Campos_Erros['np_filosofia'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['np_filosofia']) || !is_array($this->NM_ajax_info['errList']['np_filosofia']))
              {
                  $this->NM_ajax_info['errList']['np_filosofia'] = array();
              }
              $this->NM_ajax_info['errList']['np_filosofia'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'np_filosofia';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_np_filosofia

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
    $this->nmgp_dados_form['fecha'] = (strlen(trim($this->fecha)) > 19) ? str_replace(".", ":", $this->fecha) : trim($this->fecha);
    $this->nmgp_dados_form['edad'] = $this->edad;
    $this->nmgp_dados_form['motivo_consulta'] = $this->motivo_consulta;
    $this->nmgp_dados_form['enf_actual'] = $this->enf_actual;
    $this->nmgp_dados_form['copia_motivo'] = $this->copia_motivo;
    $this->nmgp_dados_form['origen_enfermedad'] = $this->origen_enfermedad;
    $this->nmgp_dados_form['copia_origen'] = $this->copia_origen;
    $this->nmgp_dados_form['temperatura'] = $this->temperatura;
    $this->nmgp_dados_form['saturometria'] = $this->saturometria;
    $this->nmgp_dados_form['frec_respiratoria'] = $this->frec_respiratoria;
    $this->nmgp_dados_form['frec_cardiaca'] = $this->frec_cardiaca;
    $this->nmgp_dados_form['presion_sistolica'] = $this->presion_sistolica;
    $this->nmgp_dados_form['presion_diastolica'] = $this->presion_diastolica;
    $this->nmgp_dados_form['talla'] = $this->talla;
    $this->nmgp_dados_form['peso'] = $this->peso;
    $this->nmgp_dados_form['imc'] = $this->imc;
    $this->nmgp_dados_form['plantilla'] = $this->plantilla;
    $this->nmgp_dados_form['hallazgos'] = $this->hallazgos;
    $this->nmgp_dados_form['sist_osteo'] = $this->sist_osteo;
    $this->nmgp_dados_form['sist_neuro'] = $this->sist_neuro;
    $this->nmgp_dados_form['sist_respiratorio'] = $this->sist_respiratorio;
    $this->nmgp_dados_form['sist_gastro'] = $this->sist_gastro;
    $this->nmgp_dados_form['sist_cardio'] = $this->sist_cardio;
    $this->nmgp_dados_form['sist_endo'] = $this->sist_endo;
    $this->nmgp_dados_form['sist_hema'] = $this->sist_hema;
    $this->nmgp_dados_form['sist_renal'] = $this->sist_renal;
    $this->nmgp_dados_form['sist_otros'] = $this->sist_otros;
    $this->nmgp_dados_form['analisis'] = $this->analisis;
    $this->nmgp_dados_form['cod_cie10'] = $this->cod_cie10;
    $this->nmgp_dados_form['enf_cie10'] = $this->enf_cie10;
    $this->nmgp_dados_form['tipo_diagnostico'] = $this->tipo_diagnostico;
    $this->nmgp_dados_form['comentarios'] = $this->comentarios;
    $this->nmgp_dados_form['bot_terapps'] = $this->bot_terapps;
    $this->nmgp_dados_form['detalle_diag'] = $this->detalle_diag;
    $this->nmgp_dados_form['copia_diagnostico'] = $this->copia_diagnostico;
    $this->nmgp_dados_form['np_inicio_curso'] = $this->np_inicio_curso;
    $this->nmgp_dados_form['np_episodios'] = $this->np_episodios;
    $this->nmgp_dados_form['np_factores'] = $this->np_factores;
    $this->nmgp_dados_form['np_personalidad'] = $this->np_personalidad;
    $this->nmgp_dados_form['np_filosofia'] = $this->np_filosofia;
    $this->nmgp_dados_form['id_consulta'] = $this->id_consulta;
    $this->nmgp_dados_form['cita'] = $this->cita;
    $this->nmgp_dados_form['consulta'] = $this->consulta;
    $this->nmgp_dados_form['control'] = $this->control;
    $this->nmgp_dados_form['departamento'] = $this->departamento;
    $this->nmgp_dados_form['ciudad'] = $this->ciudad;
    $this->nmgp_dados_form['nombre_ac'] = $this->nombre_ac;
    $this->nmgp_dados_form['parentesco_ac'] = $this->parentesco_ac;
    $this->nmgp_dados_form['responsable_ac'] = $this->responsable_ac;
    $this->nmgp_dados_form['telefono_ac'] = $this->telefono_ac;
    $this->nmgp_dados_form['codigo_consulta'] = $this->codigo_consulta;
    $this->nmgp_dados_form['finalidad_consulta'] = $this->finalidad_consulta;
    $this->nmgp_dados_form['causa_externa'] = $this->causa_externa;
    $this->nmgp_dados_form['lab_tipo_consulta'] = $this->lab_tipo_consulta;
    $this->nmgp_dados_form['lab_aptitud_especifica'] = $this->lab_aptitud_especifica;
    $this->nmgp_dados_form['lab_empresa'] = $this->lab_empresa;
    $this->nmgp_dados_form['lab_cargo'] = $this->lab_cargo;
    $this->nmgp_dados_form['lab_paraclinicos'] = $this->lab_paraclinicos;
    $this->nmgp_dados_form['recomendaciones'] = $this->recomendaciones;
    $this->nmgp_dados_form['dias_incapacidad'] = $this->dias_incapacidad;
    $this->nmgp_dados_form['fecha_incap'] = $this->fecha_incap;
    $this->nmgp_dados_form['telemedicina'] = $this->telemedicina;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['id_portafolio'] = $this->id_portafolio;
    $this->nmgp_dados_form['convenio'] = $this->convenio;
    $this->nmgp_dados_form['remision'] = $this->remision;
    $this->nmgp_dados_form['boton'] = $this->boton;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha'] = $this->fecha;
      $this->Before_unformat['fecha_hora'] = $this->fecha_hora;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      nm_limpa_hora($this->fecha_hora, $this->field_config['fecha']['time_sep']) ; 
      $this->Before_unformat['temperatura'] = $this->temperatura;
      if (!empty($this->field_config['temperatura']['symbol_dec']))
      {
         $this->sc_remove_currency($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp'], $this->field_config['temperatura']['symbol_mon']);
         nm_limpa_valor($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp']);
      }
      $this->Before_unformat['saturometria'] = $this->saturometria;
      nm_limpa_numero($this->saturometria, $this->field_config['saturometria']['symbol_grp']) ; 
      $this->Before_unformat['frec_respiratoria'] = $this->frec_respiratoria;
      nm_limpa_numero($this->frec_respiratoria, $this->field_config['frec_respiratoria']['symbol_grp']) ; 
      $this->Before_unformat['frec_cardiaca'] = $this->frec_cardiaca;
      nm_limpa_numero($this->frec_cardiaca, $this->field_config['frec_cardiaca']['symbol_grp']) ; 
      $this->Before_unformat['presion_sistolica'] = $this->presion_sistolica;
      nm_limpa_numero($this->presion_sistolica, $this->field_config['presion_sistolica']['symbol_grp']) ; 
      $this->Before_unformat['presion_diastolica'] = $this->presion_diastolica;
      nm_limpa_numero($this->presion_diastolica, $this->field_config['presion_diastolica']['symbol_grp']) ; 
      $this->Before_unformat['talla'] = $this->talla;
      nm_limpa_numero($this->talla, $this->field_config['talla']['symbol_grp']) ; 
      $this->Before_unformat['peso'] = $this->peso;
      if (!empty($this->field_config['peso']['symbol_dec']))
      {
         $this->sc_remove_currency($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp'], $this->field_config['peso']['symbol_mon']);
         nm_limpa_valor($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp']);
      }
      $this->Before_unformat['imc'] = $this->imc;
      if (!empty($this->field_config['imc']['symbol_dec']))
      {
         $this->sc_remove_currency($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp'], $this->field_config['imc']['symbol_mon']);
         nm_limpa_valor($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp']);
      }
      $this->Before_unformat['enf_cie10'] = $this->enf_cie10;
      nm_limpa_numero($this->enf_cie10, $this->field_config['enf_cie10']['symbol_grp']) ; 
      $this->Before_unformat['id_consulta'] = $this->id_consulta;
      nm_limpa_numero($this->id_consulta, $this->field_config['id_consulta']['symbol_grp']) ; 
      $this->Before_unformat['cita'] = $this->cita;
      nm_limpa_numero($this->cita, $this->field_config['cita']['symbol_grp']) ; 
      $this->Before_unformat['consulta'] = $this->consulta;
      nm_limpa_numero($this->consulta, $this->field_config['consulta']['symbol_grp']) ; 
      $this->Before_unformat['control'] = $this->control;
      nm_limpa_numero($this->control, $this->field_config['control']['symbol_grp']) ; 
      $this->Before_unformat['departamento'] = $this->departamento;
      nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      $this->Before_unformat['ciudad'] = $this->ciudad;
      nm_limpa_numero($this->ciudad, $this->field_config['ciudad']['symbol_grp']) ; 
      $this->Before_unformat['responsable_ac'] = $this->responsable_ac;
      nm_limpa_numero($this->responsable_ac, $this->field_config['responsable_ac']['symbol_grp']) ; 
      $this->Before_unformat['lab_tipo_consulta'] = $this->lab_tipo_consulta;
      nm_limpa_numero($this->lab_tipo_consulta, $this->field_config['lab_tipo_consulta']['symbol_grp']) ; 
      $this->Before_unformat['lab_empresa'] = $this->lab_empresa;
      nm_limpa_numero($this->lab_empresa, $this->field_config['lab_empresa']['symbol_grp']) ; 
      $this->Before_unformat['dias_incapacidad'] = $this->dias_incapacidad;
      nm_limpa_numero($this->dias_incapacidad, $this->field_config['dias_incapacidad']['symbol_grp']) ; 
      $this->Before_unformat['fecha_incap'] = $this->fecha_incap;
      nm_limpa_data($this->fecha_incap, $this->field_config['fecha_incap']['date_sep']) ; 
      $this->Before_unformat['telemedicina'] = $this->telemedicina;
      nm_limpa_numero($this->telemedicina, $this->field_config['telemedicina']['symbol_grp']) ; 
      $this->Before_unformat['estado'] = $this->estado;
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->Before_unformat['id_portafolio'] = $this->id_portafolio;
      nm_limpa_numero($this->id_portafolio, $this->field_config['id_portafolio']['symbol_grp']) ; 
      $this->Before_unformat['convenio'] = $this->convenio;
      nm_limpa_numero($this->convenio, $this->field_config['convenio']['symbol_grp']) ; 
      $this->Before_unformat['remision'] = $this->remision;
      nm_limpa_numero($this->remision, $this->field_config['remision']['symbol_grp']) ; 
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
      if ($Nome_Campo == "temperatura")
      {
          if (!empty($this->field_config['temperatura']['symbol_dec']))
          {
             $this->sc_remove_currency($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp'], $this->field_config['temperatura']['symbol_mon']);
             nm_limpa_valor($this->temperatura, $this->field_config['temperatura']['symbol_dec'], $this->field_config['temperatura']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "saturometria")
      {
          nm_limpa_numero($this->saturometria, $this->field_config['saturometria']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "frec_respiratoria")
      {
          nm_limpa_numero($this->frec_respiratoria, $this->field_config['frec_respiratoria']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "frec_cardiaca")
      {
          nm_limpa_numero($this->frec_cardiaca, $this->field_config['frec_cardiaca']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "presion_sistolica")
      {
          nm_limpa_numero($this->presion_sistolica, $this->field_config['presion_sistolica']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "presion_diastolica")
      {
          nm_limpa_numero($this->presion_diastolica, $this->field_config['presion_diastolica']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "talla")
      {
          nm_limpa_numero($this->talla, $this->field_config['talla']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "peso")
      {
          if (!empty($this->field_config['peso']['symbol_dec']))
          {
             $this->sc_remove_currency($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp'], $this->field_config['peso']['symbol_mon']);
             nm_limpa_valor($this->peso, $this->field_config['peso']['symbol_dec'], $this->field_config['peso']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "imc")
      {
          if (!empty($this->field_config['imc']['symbol_dec']))
          {
             $this->sc_remove_currency($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp'], $this->field_config['imc']['symbol_mon']);
             nm_limpa_valor($this->imc, $this->field_config['imc']['symbol_dec'], $this->field_config['imc']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "enf_cie10")
      {
          nm_limpa_numero($this->enf_cie10, $this->field_config['enf_cie10']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_consulta")
      {
          nm_limpa_numero($this->id_consulta, $this->field_config['id_consulta']['symbol_grp']) ; 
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
      if ($Nome_Campo == "departamento")
      {
          nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ciudad")
      {
          nm_limpa_numero($this->ciudad, $this->field_config['ciudad']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "responsable_ac")
      {
          nm_limpa_numero($this->responsable_ac, $this->field_config['responsable_ac']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "lab_tipo_consulta")
      {
          nm_limpa_numero($this->lab_tipo_consulta, $this->field_config['lab_tipo_consulta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "lab_empresa")
      {
          nm_limpa_numero($this->lab_empresa, $this->field_config['lab_empresa']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dias_incapacidad")
      {
          nm_limpa_numero($this->dias_incapacidad, $this->field_config['dias_incapacidad']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "telemedicina")
      {
          nm_limpa_numero($this->telemedicina, $this->field_config['telemedicina']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_portafolio")
      {
          nm_limpa_numero($this->id_portafolio, $this->field_config['id_portafolio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "convenio")
      {
          nm_limpa_numero($this->convenio, $this->field_config['convenio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "remision")
      {
          nm_limpa_numero($this->remision, $this->field_config['remision']['symbol_grp']) ; 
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
      if ((!empty($this->fecha) && 'null' != $this->fecha) || (!empty($format_fields) && isset($format_fields['fecha'])))
      {
          $nm_separa_data = strpos($this->field_config['fecha']['date_format'], ";") ;
          $guarda_format_hora = $this->field_config['fecha']['date_format'];
          $this->field_config['fecha']['date_format'] = substr($this->field_config['fecha']['date_format'], 0, $nm_separa_data) ;
          $separador = strpos($this->fecha, " ") ; 
          $this->fecha_hora = substr($this->fecha, $separador + 1) ; 
          $this->fecha = substr($this->fecha, 0, $separador) ; 
          nm_volta_data($this->fecha, $this->field_config['fecha']['date_format']) ; 
          nmgp_Form_Datas($this->fecha, $this->field_config['fecha']['date_format'], $this->field_config['fecha']['date_sep']) ;  
          $this->field_config['fecha']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_volta_hora($this->fecha_hora, $this->field_config['fecha']['date_format']) ; 
          nmgp_Form_Hora($this->fecha_hora, $this->field_config['fecha']['date_format'], $this->field_config['fecha']['time_sep']) ;  
          $this->field_config['fecha']['date_format'] = $guarda_format_hora ;
      }
      elseif ('null' == $this->fecha || '' == $this->fecha)
      {
          $this->fecha_hora = '';
          $this->fecha = '';
      }
      if ('' !== $this->temperatura || (!empty($format_fields) && isset($format_fields['temperatura'])))
      {
          nmgp_Form_Num_Val($this->temperatura, $this->field_config['temperatura']['symbol_grp'], $this->field_config['temperatura']['symbol_dec'], "1", "S", $this->field_config['temperatura']['format_neg'], "", "", "-", $this->field_config['temperatura']['symbol_fmt']) ; 
      }
      if ('' !== $this->saturometria || (!empty($format_fields) && isset($format_fields['saturometria'])))
      {
          nmgp_Form_Num_Val($this->saturometria, $this->field_config['saturometria']['symbol_grp'], $this->field_config['saturometria']['symbol_dec'], "0", "S", $this->field_config['saturometria']['format_neg'], "", "", "-", $this->field_config['saturometria']['symbol_fmt']) ; 
      }
      if ('' !== $this->frec_respiratoria || (!empty($format_fields) && isset($format_fields['frec_respiratoria'])))
      {
          nmgp_Form_Num_Val($this->frec_respiratoria, $this->field_config['frec_respiratoria']['symbol_grp'], $this->field_config['frec_respiratoria']['symbol_dec'], "0", "S", $this->field_config['frec_respiratoria']['format_neg'], "", "", "-", $this->field_config['frec_respiratoria']['symbol_fmt']) ; 
      }
      if ('' !== $this->frec_cardiaca || (!empty($format_fields) && isset($format_fields['frec_cardiaca'])))
      {
          nmgp_Form_Num_Val($this->frec_cardiaca, $this->field_config['frec_cardiaca']['symbol_grp'], $this->field_config['frec_cardiaca']['symbol_dec'], "0", "S", $this->field_config['frec_cardiaca']['format_neg'], "", "", "-", $this->field_config['frec_cardiaca']['symbol_fmt']) ; 
      }
      if ('' !== $this->presion_sistolica || (!empty($format_fields) && isset($format_fields['presion_sistolica'])))
      {
          nmgp_Form_Num_Val($this->presion_sistolica, $this->field_config['presion_sistolica']['symbol_grp'], $this->field_config['presion_sistolica']['symbol_dec'], "0", "S", $this->field_config['presion_sistolica']['format_neg'], "", "", "-", $this->field_config['presion_sistolica']['symbol_fmt']) ; 
      }
      if ('' !== $this->presion_diastolica || (!empty($format_fields) && isset($format_fields['presion_diastolica'])))
      {
          nmgp_Form_Num_Val($this->presion_diastolica, $this->field_config['presion_diastolica']['symbol_grp'], $this->field_config['presion_diastolica']['symbol_dec'], "0", "S", $this->field_config['presion_diastolica']['format_neg'], "", "", "-", $this->field_config['presion_diastolica']['symbol_fmt']) ; 
      }
      if ('' !== $this->talla || (!empty($format_fields) && isset($format_fields['talla'])))
      {
          nmgp_Form_Num_Val($this->talla, $this->field_config['talla']['symbol_grp'], $this->field_config['talla']['symbol_dec'], "0", "S", $this->field_config['talla']['format_neg'], "", "", "-", $this->field_config['talla']['symbol_fmt']) ; 
      }
      if ('' !== $this->peso || (!empty($format_fields) && isset($format_fields['peso'])))
      {
          nmgp_Form_Num_Val($this->peso, $this->field_config['peso']['symbol_grp'], $this->field_config['peso']['symbol_dec'], "1", "S", $this->field_config['peso']['format_neg'], "", "", "-", $this->field_config['peso']['symbol_fmt']) ; 
      }
      if ('' !== $this->imc || (!empty($format_fields) && isset($format_fields['imc'])))
      {
          nmgp_Form_Num_Val($this->imc, $this->field_config['imc']['symbol_grp'], $this->field_config['imc']['symbol_dec'], "1", "S", $this->field_config['imc']['format_neg'], "", "", "-", $this->field_config['imc']['symbol_fmt']) ; 
      }
      if ('' !== $this->enf_cie10 || (!empty($format_fields) && isset($format_fields['enf_cie10'])))
      {
          nmgp_Form_Num_Val($this->enf_cie10, $this->field_config['enf_cie10']['symbol_grp'], $this->field_config['enf_cie10']['symbol_dec'], "0", "S", $this->field_config['enf_cie10']['format_neg'], "", "", "-", $this->field_config['enf_cie10']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha']['date_format'];
      if ($this->fecha != "")  
      { 
          $nm_separa_data = strpos($this->field_config['fecha']['date_format'], ";") ;
          $this->field_config['fecha']['date_format'] = substr($this->field_config['fecha']['date_format'], 0, $nm_separa_data) ;
          nm_conv_data($this->fecha, $this->field_config['fecha']['date_format']) ; 
          if ('pdo_sqlsrv' == strtolower($this->Ini->nm_tpbanco) || 'pdo_dblib' == strtolower($this->Ini->nm_tpbanco))
          {
              $this->fecha = str_replace('-', '', $this->fecha);
          }
          $this->field_config['fecha']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_conv_hora($this->fecha_hora, $this->field_config['fecha']['date_format']) ; 
          if ($this->fecha_hora == "" )  
          { 
              $this->fecha_hora = "00:00:00:000" ; 
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4) . "." . substr($this->fecha_hora, -3);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $this->fecha_hora = substr($this->fecha_hora, 0, -4);
          }
          if ($this->fecha != "")  
          { 
              $this->fecha .= " " . $this->fecha_hora ; 
          }
      } 
      if ($this->fecha == "" && $use_null)  
      { 
          $this->fecha = "null" ; 
      } 
      $this->field_config['fecha']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha();
          $this->ajax_return_values_edad();
          $this->ajax_return_values_motivo_consulta();
          $this->ajax_return_values_enf_actual();
          $this->ajax_return_values_copia_motivo();
          $this->ajax_return_values_origen_enfermedad();
          $this->ajax_return_values_copia_origen();
          $this->ajax_return_values_temperatura();
          $this->ajax_return_values_saturometria();
          $this->ajax_return_values_frec_respiratoria();
          $this->ajax_return_values_frec_cardiaca();
          $this->ajax_return_values_presion_sistolica();
          $this->ajax_return_values_presion_diastolica();
          $this->ajax_return_values_talla();
          $this->ajax_return_values_peso();
          $this->ajax_return_values_imc();
          $this->ajax_return_values_plantilla();
          $this->ajax_return_values_hallazgos();
          $this->ajax_return_values_sist_osteo();
          $this->ajax_return_values_sist_neuro();
          $this->ajax_return_values_sist_respiratorio();
          $this->ajax_return_values_sist_gastro();
          $this->ajax_return_values_sist_cardio();
          $this->ajax_return_values_sist_endo();
          $this->ajax_return_values_sist_hema();
          $this->ajax_return_values_sist_renal();
          $this->ajax_return_values_sist_otros();
          $this->ajax_return_values_analisis();
          $this->ajax_return_values_cod_cie10();
          $this->ajax_return_values_enf_cie10();
          $this->ajax_return_values_tipo_diagnostico();
          $this->ajax_return_values_comentarios();
          $this->ajax_return_values_bot_terapps();
          $this->ajax_return_values_detalle_diag();
          $this->ajax_return_values_copia_diagnostico();
          $this->ajax_return_values_np_inicio_curso();
          $this->ajax_return_values_np_episodios();
          $this->ajax_return_values_np_factores();
          $this->ajax_return_values_np_personalidad();
          $this->ajax_return_values_np_filosofia();
          $this->ajax_return_values_id_consulta();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_consulta']['keyVal'] = gs_form_consulta_mob_pack_protect_string($this->nmgp_dados_form['id_consulta']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- fecha
   function ajax_return_values_fecha($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($this->fecha . ' ' . $this->fecha_hora),
              );
          }
   }

          //----- edad
   function ajax_return_values_edad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("edad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->edad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['edad'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- motivo_consulta
   function ajax_return_values_motivo_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("motivo_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->motivo_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['motivo_consulta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- enf_actual
   function ajax_return_values_enf_actual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("enf_actual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->enf_actual);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['enf_actual'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- copia_motivo
   function ajax_return_values_copia_motivo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("copia_motivo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->copia_motivo);
              $aLookup = array();
              $this->_tmp_lookup_copia_motivo = $this->copia_motivo;

$aLookup[] = array(gs_form_consulta_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_consulta_mob_pack_protect_string("Grabar en la primera consulta")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_motivo'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['copia_motivo']) && !empty($this->NM_ajax_info['select_html']['copia_motivo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['copia_motivo']);
          }
          $this->NM_ajax_info['fldList']['copia_motivo'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-copia_motivo',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['copia_motivo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['copia_motivo']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['copia_motivo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['copia_motivo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['copia_motivo']['labList'] = $aLabel;
          }
   }

          //----- origen_enfermedad
   function ajax_return_values_origen_enfermedad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("origen_enfermedad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->origen_enfermedad);
              $aLookup = array();
              $this->_tmp_lookup_origen_enfermedad = $this->origen_enfermedad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_origen, origen  FROM gs_list_origenenfermedad  ORDER BY id_origen";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['origen_enfermedad']) && !empty($this->NM_ajax_info['select_html']['origen_enfermedad']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['origen_enfermedad']);
          }
          $this->NM_ajax_info['fldList']['origen_enfermedad'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 5,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['origen_enfermedad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['origen_enfermedad']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['origen_enfermedad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['origen_enfermedad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['origen_enfermedad']['labList'] = $aLabel;
          }
   }

          //----- copia_origen
   function ajax_return_values_copia_origen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("copia_origen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->copia_origen);
              $aLookup = array();
              $this->_tmp_lookup_copia_origen = $this->copia_origen;

$aLookup[] = array(gs_form_consulta_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_consulta_mob_pack_protect_string("Grabar en la primera consulta")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_origen'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['copia_origen']) && !empty($this->NM_ajax_info['select_html']['copia_origen']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['copia_origen']);
          }
          $this->NM_ajax_info['fldList']['copia_origen'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-copia_origen',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['copia_origen']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['copia_origen']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['copia_origen']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['copia_origen']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['copia_origen']['labList'] = $aLabel;
          }
   }

          //----- temperatura
   function ajax_return_values_temperatura($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("temperatura", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->temperatura);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['temperatura'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- saturometria
   function ajax_return_values_saturometria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("saturometria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->saturometria);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['saturometria'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- frec_respiratoria
   function ajax_return_values_frec_respiratoria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("frec_respiratoria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->frec_respiratoria);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['frec_respiratoria'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- frec_cardiaca
   function ajax_return_values_frec_cardiaca($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("frec_cardiaca", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->frec_cardiaca);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['frec_cardiaca'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- presion_sistolica
   function ajax_return_values_presion_sistolica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("presion_sistolica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->presion_sistolica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['presion_sistolica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- presion_diastolica
   function ajax_return_values_presion_diastolica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("presion_diastolica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->presion_diastolica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['presion_diastolica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- talla
   function ajax_return_values_talla($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("talla", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->talla);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['talla'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- peso
   function ajax_return_values_peso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("peso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->peso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['peso'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- imc
   function ajax_return_values_imc($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("imc", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->imc);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['imc'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- plantilla
   function ajax_return_values_plantilla($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("plantilla", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->plantilla);
              $aLookup = array();
              $this->_tmp_lookup_plantilla = $this->plantilla;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array(); 
}
$aLookup[] = array(gs_form_consulta_mob_pack_protect_string('0') => str_replace('<', '&lt;',gs_form_consulta_mob_pack_protect_string('Seleccione una plantilla')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 1 ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'][] = $rs->fields[0];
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
          $sSelComp = "name=\"plantilla\"";
          if (isset($this->NM_ajax_info['select_html']['plantilla']) && !empty($this->NM_ajax_info['select_html']['plantilla']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['plantilla']);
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

                  if ($this->plantilla == $sValue)
                  {
                      $this->_tmp_lookup_plantilla = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['plantilla'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['plantilla']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['plantilla']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['plantilla']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['plantilla']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['plantilla']['labList'] = $aLabel;
          }
   }

          //----- hallazgos
   function ajax_return_values_hallazgos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hallazgos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hallazgos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hallazgos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_osteo
   function ajax_return_values_sist_osteo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_osteo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_osteo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_osteo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_neuro
   function ajax_return_values_sist_neuro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_neuro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_neuro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_neuro'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_respiratorio
   function ajax_return_values_sist_respiratorio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_respiratorio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_respiratorio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_respiratorio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_gastro
   function ajax_return_values_sist_gastro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_gastro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_gastro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_gastro'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_cardio
   function ajax_return_values_sist_cardio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_cardio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_cardio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_cardio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_endo
   function ajax_return_values_sist_endo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_endo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_endo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_endo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_hema
   function ajax_return_values_sist_hema($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_hema", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_hema);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_hema'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_renal
   function ajax_return_values_sist_renal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_renal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_renal);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_renal'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sist_otros
   function ajax_return_values_sist_otros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sist_otros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sist_otros);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sist_otros'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- analisis
   function ajax_return_values_analisis($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("analisis", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->analisis);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['analisis'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cod_cie10
   function ajax_return_values_cod_cie10($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_cie10", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_cie10);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_cie10'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- enf_cie10
   function ajax_return_values_enf_cie10($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("enf_cie10", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->enf_cie10);
              $aLookup = array();
              $this->_tmp_lookup_enf_cie10 = $this->enf_cie10;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_cie10), 1, -1) . " ORDER BY desc4";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   if ('' != $this->enf_cie10)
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
              $aLookup[] = array(gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['enf_cie10'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_enf_cie10),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['enf_cie10']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['enf_cie10']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['enf_cie10']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_enf_cie10))]) ? $aLookup[0][gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_enf_cie10))] : "";
          $this->NM_ajax_info['fldList']['enf_cie10_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- tipo_diagnostico
   function ajax_return_values_tipo_diagnostico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_diagnostico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_diagnostico);
              $aLookup = array();
              $this->_tmp_lookup_tipo_diagnostico = $this->tipo_diagnostico;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array(); 
}
$aLookup[] = array(gs_form_consulta_mob_pack_protect_string('') => str_replace('<', '&lt;',gs_form_consulta_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipodiagnostico, tipo  FROM gs_list_tipodiagnostico  ORDER BY id_tipodiagnostico";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_consulta_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_diagnostico\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_diagnostico']) && !empty($this->NM_ajax_info['select_html']['tipo_diagnostico']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_diagnostico']);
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

                  if ($this->tipo_diagnostico == $sValue)
                  {
                      $this->_tmp_lookup_tipo_diagnostico = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_diagnostico'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_diagnostico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_diagnostico']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_diagnostico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_diagnostico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_diagnostico']['labList'] = $aLabel;
          }
   }

          //----- comentarios
   function ajax_return_values_comentarios($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comentarios", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comentarios);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comentarios'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- bot_terapps
   function ajax_return_values_bot_terapps($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("bot_terapps", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->bot_terapps);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['bot_terapps'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- detalle_diag
   function ajax_return_values_detalle_diag($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_diag", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_diag);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['detalle_diag'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- copia_diagnostico
   function ajax_return_values_copia_diagnostico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("copia_diagnostico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->copia_diagnostico);
              $aLookup = array();
              $this->_tmp_lookup_copia_diagnostico = $this->copia_diagnostico;

$aLookup[] = array(gs_form_consulta_mob_pack_protect_string('1') => str_replace('<', '&lt;',gs_form_consulta_mob_pack_protect_string("Grabar en la primera consulta")));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_diagnostico'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['copia_diagnostico']) && !empty($this->NM_ajax_info['select_html']['copia_diagnostico']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['copia_diagnostico']);
          }
          $this->NM_ajax_info['fldList']['copia_diagnostico'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-copia_diagnostico',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['copia_diagnostico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['copia_diagnostico']['valList'][$i] = gs_form_consulta_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['copia_diagnostico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['copia_diagnostico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['copia_diagnostico']['labList'] = $aLabel;
          }
   }

          //----- np_inicio_curso
   function ajax_return_values_np_inicio_curso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("np_inicio_curso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->np_inicio_curso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['np_inicio_curso'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- np_episodios
   function ajax_return_values_np_episodios($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("np_episodios", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->np_episodios);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['np_episodios'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- np_factores
   function ajax_return_values_np_factores($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("np_factores", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->np_factores);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['np_factores'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- np_personalidad
   function ajax_return_values_np_personalidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("np_personalidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->np_personalidad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['np_personalidad'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- np_filosofia
   function ajax_return_values_np_filosofia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("np_filosofia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->np_filosofia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['np_filosofia'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_consulta
   function ajax_return_values_id_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_consulta'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_consulta", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_bot_terapps = $this->bot_terapps;
    $original_edad = $this->edad;
}
if (!isset($this->sc_temp_nombre_pac)) {$this->sc_temp_nombre_pac = (isset($_SESSION['nombre_pac'])) ? $_SESSION['nombre_pac'] : "";}
if (!isset($this->sc_temp_var_control)) {$this->sc_temp_var_control = (isset($_SESSION['var_control'])) ? $_SESSION['var_control'] : "";}
if (!isset($this->sc_temp_var_consulta)) {$this->sc_temp_var_consulta = (isset($_SESSION['var_consulta'])) ? $_SESSION['var_consulta'] : "";}
if (!isset($this->sc_temp_var_paciente)) {$this->sc_temp_var_paciente = (isset($_SESSION['var_paciente'])) ? $_SESSION['var_paciente'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  $local_paciente = $this->sc_temp_var_paciente;
$fecha_consulta = date("Y-m-d");
$this->consulta = $this->sc_temp_var_consulta;
$this->control = $this->sc_temp_var_control;
?>
<meta name='viewport' content='width=device-width, initial-scale=1'>
<script src='https://kit.fontawesome.com/a076d05399.js'></script>
<?php

$this->NM_ajax_info['buttonDisplay']['boton_diag'] = $this->nmgp_botoes["boton_diag"] = "off";;

$this->bot_terapps = '<a id="sc_boton_diag_top" onclick="sc_btn_boton_diag(); return false;" class="scButton_small" style="vertical-align: middle; display:inline-block;"><i class="fas fa-save"></i></a>';


 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha_nacimiento,102), '.', '-') + ' ' + convert(char(8),fecha_nacimiento,20) FROM clientes WHERE id_cliente = $local_paciente"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),fecha_nacimiento,121) FROM clientes WHERE id_cliente = $local_paciente"; 
      }
      else
      { 
          $nm_select = "SELECT fecha_nacimiento FROM clientes WHERE id_cliente = $local_paciente"; 
      }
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
$fecha_naci = $this->ds_paciente[0][0];
if(!empty($fecha_naci))
{
	$arr_edad = $this->nm_data->Dif_Datas_2($fecha_consulta, "yyyy-mm-dd", $fecha_naci, "yyyy-mm-dd", 1);
	$dias_edad = $arr_edad[0];
	$meses_edad = $arr_edad[1];
	$anos_edad = $arr_edad[2];
	$texto_edad = $anos_edad." años ".$meses_edad." meses ".$dias_edad." dias";
}
else
{
	$texto_edad = "No calculada";
}
$this->edad  = $texto_edad;
$this->sc_temp_nombre_pac = $this->nombre_paciente($local_paciente);
 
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
$especialidad = $this->ds_especialidad[0][0];

switch($especialidad)
{
	case 3:
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		break;
	case 4:
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		break;
	case 5://CONSULTA LABORAL
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		break;
	case 6://CONSULTA PSIQUIATRIA
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		$this->Ini->nm_hidden_blocos[6] = "off"; $this->NM_ajax_info['blockDisplay']['6'] = 'off';
		$this->Ini->nm_hidden_blocos[8] = "off"; $this->NM_ajax_info['blockDisplay']['8'] = 'off';
		$this->Ini->nm_hidden_blocos[9] = "off"; $this->NM_ajax_info['blockDisplay']['9'] = 'off';
		$this->Ini->nm_hidden_blocos[10] = "off"; $this->NM_ajax_info['blockDisplay']['10'] = 'off';
		break;
	case 19://CONSULTA NEUROPSICOLOGIA
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		$this->Ini->nm_hidden_blocos[5] = "off"; $this->NM_ajax_info['blockDisplay']['5'] = 'off';
		$this->Ini->nm_hidden_blocos[6] = "off"; $this->NM_ajax_info['blockDisplay']['6'] = 'off';
		$this->Ini->nm_hidden_blocos[7] = "off"; $this->NM_ajax_info['blockDisplay']['7'] = 'off';
		break;
	case 20://CONSULTA FONOAUDIOLOGIA
	$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
	$this->Ini->nm_hidden_blocos[5] = "off"; $this->NM_ajax_info['blockDisplay']['5'] = 'off';
	$this->Ini->nm_hidden_blocos[6] = "off"; $this->NM_ajax_info['blockDisplay']['6'] = 'off';
	$this->Ini->nm_hidden_blocos[7] = "off"; $this->NM_ajax_info['blockDisplay']['7'] = 'off';
	$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
	break;
	case 22://CONSULTA ODONTOLOGIA
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		$this->Ini->nm_hidden_blocos[5] = "off"; $this->NM_ajax_info['blockDisplay']['5'] = 'off';
		$this->Ini->nm_hidden_blocos[6] = "off"; $this->NM_ajax_info['blockDisplay']['6'] = 'off';
		$this->Ini->nm_hidden_blocos[7] = "off"; $this->NM_ajax_info['blockDisplay']['7'] = 'off';
		$this->Ini->nm_hidden_blocos[8] = "off"; $this->NM_ajax_info['blockDisplay']['8'] = 'off';
		$this->Ini->nm_hidden_blocos[9] = "off"; $this->NM_ajax_info['blockDisplay']['9'] = 'off';
		$this->Ini->nm_hidden_blocos[10] = "off"; $this->NM_ajax_info['blockDisplay']['10'] = 'off';
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		break;
	case 23://CONSULTA OPTOMETRIA
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		$this->Ini->nm_hidden_blocos[5] = "off"; $this->NM_ajax_info['blockDisplay']['5'] = 'off';
		$this->Ini->nm_hidden_blocos[6] = "off"; $this->NM_ajax_info['blockDisplay']['6'] = 'off';
		$this->Ini->nm_hidden_blocos[7] = "off"; $this->NM_ajax_info['blockDisplay']['7'] = 'off';
		$this->Ini->nm_hidden_blocos[8] = "off"; $this->NM_ajax_info['blockDisplay']['8'] = 'off';
		$this->Ini->nm_hidden_blocos[9] = "off"; $this->NM_ajax_info['blockDisplay']['9'] = 'off';
		$this->Ini->nm_hidden_blocos[10] = "off"; $this->NM_ajax_info['blockDisplay']['10'] = 'off';
		$this->Ini->nm_hidden_blocos[11] = "off"; $this->NM_ajax_info['blockDisplay']['11'] = 'off';
		break;
}


$this->Ini->nm_hidden_blocos[1] = "off"; $this->NM_ajax_info['blockDisplay']['1'] = 'off';
$this->Ini->nm_hidden_blocos[10] = "off"; $this->NM_ajax_info['blockDisplay']['10'] = 'off';
$this->Ini->nm_hidden_blocos[3] = "off"; $this->NM_ajax_info['blockDisplay']['3'] = 'off';
$a1=1;$a2=2;$a3=3;
if($this->control != 0)
{
	 
      $nm_select = "SELECT motivo_consulta FROM gs_consulta WHERE consulta = $this->consulta AND control = 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consulta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
	if(empty($this->ds_consulta[0][0]))
	{
		$this->Ini->nm_hidden_blocos[1] = "on"; $this->NM_ajax_info['blockDisplay']['1'] = 'on';
		$a1 = 0;
	}
	else
	{
		$this->Ini->nm_hidden_blocos[1] = "off"; $this->NM_ajax_info['blockDisplay']['1'] = 'off';
	}
	 
      $nm_select = "SELECT id_codcie10 FROM gs_diagnostico WHERE consulta = $this->consulta AND control = 0"; 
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
	if(empty($this->ds_diagnostico ))
	{
		$this->Ini->nm_hidden_blocos[10] = "on"; $this->NM_ajax_info['blockDisplay']['10'] = 'on';
		$a2 = 0;
	}
	else
	{
		$this->Ini->nm_hidden_blocos[10] = "off"; $this->NM_ajax_info['blockDisplay']['10'] = 'off';
	}
	 
      $nm_select = "SELECT origen_enfermedad FROM gs_consulta WHERE consulta = $this->consulta AND control = 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_origen = array();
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
                      $this->ds_origen[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_origen = false;
          $this->ds_origen_erro = $this->Db->ErrorMsg();
      } 
;
	if(empty($this->ds_origen[0][0]) AND $this->ds_origen[0][0] != 0)
	{
		$this->Ini->nm_hidden_blocos[3] = "on"; $this->NM_ajax_info['blockDisplay']['3'] = 'on';
		$a3 = 0;
	}
	else
	{
		$this->Ini->nm_hidden_blocos[3] = "off"; $this->NM_ajax_info['blockDisplay']['3'] = 'off';
	}
	$show_msg = $a1*$a2*$a3;
	if($show_msg == 0)
	{
		$params = array(
			'title' => 'Hay información que no se ha grabado en la primera consulta!',
			'type' => 'success',
			'showConfirmButton' => true,
			'position' => 'middle',
			'toast' => false);
		$this->nm_mens_alert[] = "Marque la casilla para que una vez grabada este disponible para futuros controles"; $this->nm_params_alert[] = $params; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Marque la casilla para que una vez grabada este disponible para futuros controles", $params); }}
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_var_paciente)) { $_SESSION['var_paciente'] = $this->sc_temp_var_paciente;}
if (isset($this->sc_temp_var_consulta)) { $_SESSION['var_consulta'] = $this->sc_temp_var_consulta;}
if (isset($this->sc_temp_var_control)) { $_SESSION['var_control'] = $this->sc_temp_var_control;}
if (isset($this->sc_temp_nombre_pac)) { $_SESSION['nombre_pac'] = $this->sc_temp_nombre_pac;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_bot_terapps != $this->bot_terapps || (isset($bFlagRead_bot_terapps) && $bFlagRead_bot_terapps)))
    {
        $this->ajax_return_values_bot_terapps(true);
    }
    if (($original_edad != $this->edad || (isset($bFlagRead_edad) && $bFlagRead_edad)))
    {
        $this->ajax_return_values_edad(true);
    }
}
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off'; 
      }
      if (empty($this->fecha))
      {
          $this->fecha_hora = $this->fecha;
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
      $this->temperatura = str_replace($sc_parm1, $sc_parm2, $this->temperatura); 
      $this->peso = str_replace($sc_parm1, $sc_parm2, $this->peso); 
      $this->imc = str_replace($sc_parm1, $sc_parm2, $this->imc); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->temperatura = "'" . $this->temperatura . "'";
      $this->peso = "'" . $this->peso . "'";
      $this->imc = "'" . $this->imc . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->temperatura = str_replace("'", "", $this->temperatura); 
      $this->peso = str_replace("'", "", $this->peso); 
      $this->imc = str_replace("'", "", $this->imc); 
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
      $NM_val_form['fecha'] = $this->fecha;
      $NM_val_form['edad'] = $this->edad;
      $NM_val_form['motivo_consulta'] = $this->motivo_consulta;
      $NM_val_form['enf_actual'] = $this->enf_actual;
      $NM_val_form['copia_motivo'] = $this->copia_motivo;
      $NM_val_form['origen_enfermedad'] = $this->origen_enfermedad;
      $NM_val_form['copia_origen'] = $this->copia_origen;
      $NM_val_form['temperatura'] = $this->temperatura;
      $NM_val_form['saturometria'] = $this->saturometria;
      $NM_val_form['frec_respiratoria'] = $this->frec_respiratoria;
      $NM_val_form['frec_cardiaca'] = $this->frec_cardiaca;
      $NM_val_form['presion_sistolica'] = $this->presion_sistolica;
      $NM_val_form['presion_diastolica'] = $this->presion_diastolica;
      $NM_val_form['talla'] = $this->talla;
      $NM_val_form['peso'] = $this->peso;
      $NM_val_form['imc'] = $this->imc;
      $NM_val_form['plantilla'] = $this->plantilla;
      $NM_val_form['hallazgos'] = $this->hallazgos;
      $NM_val_form['sist_osteo'] = $this->sist_osteo;
      $NM_val_form['sist_neuro'] = $this->sist_neuro;
      $NM_val_form['sist_respiratorio'] = $this->sist_respiratorio;
      $NM_val_form['sist_gastro'] = $this->sist_gastro;
      $NM_val_form['sist_cardio'] = $this->sist_cardio;
      $NM_val_form['sist_endo'] = $this->sist_endo;
      $NM_val_form['sist_hema'] = $this->sist_hema;
      $NM_val_form['sist_renal'] = $this->sist_renal;
      $NM_val_form['sist_otros'] = $this->sist_otros;
      $NM_val_form['analisis'] = $this->analisis;
      $NM_val_form['cod_cie10'] = $this->cod_cie10;
      $NM_val_form['enf_cie10'] = $this->enf_cie10;
      $NM_val_form['tipo_diagnostico'] = $this->tipo_diagnostico;
      $NM_val_form['comentarios'] = $this->comentarios;
      $NM_val_form['bot_terapps'] = $this->bot_terapps;
      $NM_val_form['detalle_diag'] = $this->detalle_diag;
      $NM_val_form['copia_diagnostico'] = $this->copia_diagnostico;
      $NM_val_form['np_inicio_curso'] = $this->np_inicio_curso;
      $NM_val_form['np_episodios'] = $this->np_episodios;
      $NM_val_form['np_factores'] = $this->np_factores;
      $NM_val_form['np_personalidad'] = $this->np_personalidad;
      $NM_val_form['np_filosofia'] = $this->np_filosofia;
      $NM_val_form['id_consulta'] = $this->id_consulta;
      $NM_val_form['cita'] = $this->cita;
      $NM_val_form['consulta'] = $this->consulta;
      $NM_val_form['control'] = $this->control;
      $NM_val_form['departamento'] = $this->departamento;
      $NM_val_form['ciudad'] = $this->ciudad;
      $NM_val_form['nombre_ac'] = $this->nombre_ac;
      $NM_val_form['parentesco_ac'] = $this->parentesco_ac;
      $NM_val_form['responsable_ac'] = $this->responsable_ac;
      $NM_val_form['telefono_ac'] = $this->telefono_ac;
      $NM_val_form['codigo_consulta'] = $this->codigo_consulta;
      $NM_val_form['finalidad_consulta'] = $this->finalidad_consulta;
      $NM_val_form['causa_externa'] = $this->causa_externa;
      $NM_val_form['lab_tipo_consulta'] = $this->lab_tipo_consulta;
      $NM_val_form['lab_aptitud_especifica'] = $this->lab_aptitud_especifica;
      $NM_val_form['lab_empresa'] = $this->lab_empresa;
      $NM_val_form['lab_cargo'] = $this->lab_cargo;
      $NM_val_form['lab_paraclinicos'] = $this->lab_paraclinicos;
      $NM_val_form['recomendaciones'] = $this->recomendaciones;
      $NM_val_form['dias_incapacidad'] = $this->dias_incapacidad;
      $NM_val_form['fecha_incap'] = $this->fecha_incap;
      $NM_val_form['telemedicina'] = $this->telemedicina;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['id_portafolio'] = $this->id_portafolio;
      $NM_val_form['convenio'] = $this->convenio;
      $NM_val_form['remision'] = $this->remision;
      $NM_val_form['boton'] = $this->boton;
      if ($this->id_consulta === "" || is_null($this->id_consulta))  
      { 
          $this->id_consulta = 0;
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
      if ($this->departamento === "" || is_null($this->departamento))  
      { 
          $this->departamento = 0;
          $this->sc_force_zero[] = 'departamento';
      } 
      if ($this->ciudad === "" || is_null($this->ciudad))  
      { 
          $this->ciudad = 0;
          $this->sc_force_zero[] = 'ciudad';
      } 
      if ($this->responsable_ac === "" || is_null($this->responsable_ac))  
      { 
          $this->responsable_ac = 0;
          $this->sc_force_zero[] = 'responsable_ac';
      } 
      if ($this->origen_enfermedad === "" || is_null($this->origen_enfermedad))  
      { 
          $this->origen_enfermedad = 0;
          $this->sc_force_zero[] = 'origen_enfermedad';
      } 
      if ($this->lab_empresa === "" || is_null($this->lab_empresa))  
      { 
          $this->lab_empresa = 0;
          $this->sc_force_zero[] = 'lab_empresa';
      } 
      if ($this->temperatura === "" || is_null($this->temperatura))  
      { 
          $this->temperatura = 0;
          $this->sc_force_zero[] = 'temperatura';
      } 
      if ($this->presion_sistolica === "" || is_null($this->presion_sistolica))  
      { 
          $this->presion_sistolica = 0;
          $this->sc_force_zero[] = 'presion_sistolica';
      } 
      if ($this->presion_diastolica === "" || is_null($this->presion_diastolica))  
      { 
          $this->presion_diastolica = 0;
          $this->sc_force_zero[] = 'presion_diastolica';
      } 
      if ($this->saturometria === "" || is_null($this->saturometria))  
      { 
          $this->saturometria = 0;
          $this->sc_force_zero[] = 'saturometria';
      } 
      if ($this->frec_respiratoria === "" || is_null($this->frec_respiratoria))  
      { 
          $this->frec_respiratoria = 0;
          $this->sc_force_zero[] = 'frec_respiratoria';
      } 
      if ($this->frec_cardiaca === "" || is_null($this->frec_cardiaca))  
      { 
          $this->frec_cardiaca = 0;
          $this->sc_force_zero[] = 'frec_cardiaca';
      } 
      if ($this->talla === "" || is_null($this->talla))  
      { 
          $this->talla = 0;
          $this->sc_force_zero[] = 'talla';
      } 
      if ($this->peso === "" || is_null($this->peso))  
      { 
          $this->peso = 0;
          $this->sc_force_zero[] = 'peso';
      } 
      if ($this->imc === "" || is_null($this->imc))  
      { 
          $this->imc = 0;
          $this->sc_force_zero[] = 'imc';
      } 
      if ($this->dias_incapacidad === "" || is_null($this->dias_incapacidad))  
      { 
          $this->dias_incapacidad = 0;
          $this->sc_force_zero[] = 'dias_incapacidad';
      } 
      if ($this->telemedicina === "" || is_null($this->telemedicina))  
      { 
          $this->telemedicina = 0;
          $this->sc_force_zero[] = 'telemedicina';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->id_portafolio === "" || is_null($this->id_portafolio))  
      { 
          $this->id_portafolio = 0;
          $this->sc_force_zero[] = 'id_portafolio';
      } 
      if ($this->convenio === "" || is_null($this->convenio))  
      { 
          $this->convenio = 0;
          $this->sc_force_zero[] = 'convenio';
      } 
      if ($this->remision === "" || is_null($this->remision))  
      { 
          $this->remision = 0;
          $this->sc_force_zero[] = 'remision';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha == "")  
          { 
              $this->fecha = "null"; 
              $NM_val_null[] = "fecha";
          } 
          $this->nombre_ac_before_qstr = $this->nombre_ac;
          $this->nombre_ac = substr($this->Db->qstr($this->nombre_ac), 1, -1); 
          if ($this->nombre_ac == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_ac = "null"; 
              $NM_val_null[] = "nombre_ac";
          } 
          $this->parentesco_ac_before_qstr = $this->parentesco_ac;
          $this->parentesco_ac = substr($this->Db->qstr($this->parentesco_ac), 1, -1); 
          if ($this->parentesco_ac == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parentesco_ac = "null"; 
              $NM_val_null[] = "parentesco_ac";
          } 
          $this->telefono_ac_before_qstr = $this->telefono_ac;
          $this->telefono_ac = substr($this->Db->qstr($this->telefono_ac), 1, -1); 
          if ($this->telefono_ac == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->telefono_ac = "null"; 
              $NM_val_null[] = "telefono_ac";
          } 
          $this->codigo_consulta_before_qstr = $this->codigo_consulta;
          $this->codigo_consulta = substr($this->Db->qstr($this->codigo_consulta), 1, -1); 
          if ($this->codigo_consulta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codigo_consulta = "null"; 
              $NM_val_null[] = "codigo_consulta";
          } 
          $this->finalidad_consulta_before_qstr = $this->finalidad_consulta;
          $this->finalidad_consulta = substr($this->Db->qstr($this->finalidad_consulta), 1, -1); 
          if ($this->finalidad_consulta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->finalidad_consulta = "null"; 
              $NM_val_null[] = "finalidad_consulta";
          } 
          $this->causa_externa_before_qstr = $this->causa_externa;
          $this->causa_externa = substr($this->Db->qstr($this->causa_externa), 1, -1); 
          if ($this->causa_externa == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->causa_externa = "null"; 
              $NM_val_null[] = "causa_externa";
          } 
          $this->edad_before_qstr = $this->edad;
          $this->edad = substr($this->Db->qstr($this->edad), 1, -1); 
          if ($this->edad == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->edad = "null"; 
              $NM_val_null[] = "edad";
          } 
          $this->motivo_consulta_before_qstr = $this->motivo_consulta;
          $this->motivo_consulta = substr($this->Db->qstr($this->motivo_consulta), 1, -1); 
          if ($this->motivo_consulta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->motivo_consulta = "null"; 
              $NM_val_null[] = "motivo_consulta";
          } 
          $this->enf_actual_before_qstr = $this->enf_actual;
          $this->enf_actual = substr($this->Db->qstr($this->enf_actual), 1, -1); 
          if ($this->enf_actual == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->enf_actual = "null"; 
              $NM_val_null[] = "enf_actual";
          } 
          $this->lab_tipo_consulta_before_qstr = $this->lab_tipo_consulta;
          $this->lab_tipo_consulta = substr($this->Db->qstr($this->lab_tipo_consulta), 1, -1); 
          if ($this->lab_tipo_consulta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_tipo_consulta = "null"; 
              $NM_val_null[] = "lab_tipo_consulta";
          } 
          $this->lab_aptitud_especifica_before_qstr = $this->lab_aptitud_especifica;
          $this->lab_aptitud_especifica = substr($this->Db->qstr($this->lab_aptitud_especifica), 1, -1); 
          if ($this->lab_aptitud_especifica == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_aptitud_especifica = "null"; 
              $NM_val_null[] = "lab_aptitud_especifica";
          } 
          $this->lab_cargo_before_qstr = $this->lab_cargo;
          $this->lab_cargo = substr($this->Db->qstr($this->lab_cargo), 1, -1); 
          if ($this->lab_cargo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_cargo = "null"; 
              $NM_val_null[] = "lab_cargo";
          } 
          $this->lab_paraclinicos_before_qstr = $this->lab_paraclinicos;
          $this->lab_paraclinicos = substr($this->Db->qstr($this->lab_paraclinicos), 1, -1); 
          if ($this->lab_paraclinicos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lab_paraclinicos = "null"; 
              $NM_val_null[] = "lab_paraclinicos";
          } 
          $this->hallazgos_before_qstr = $this->hallazgos;
          $this->hallazgos = substr($this->Db->qstr($this->hallazgos), 1, -1); 
          if ($this->hallazgos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->hallazgos = "null"; 
              $NM_val_null[] = "hallazgos";
          } 
          $this->sist_osteo_before_qstr = $this->sist_osteo;
          $this->sist_osteo = substr($this->Db->qstr($this->sist_osteo), 1, -1); 
          if ($this->sist_osteo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_osteo = "null"; 
              $NM_val_null[] = "sist_osteo";
          } 
          $this->sist_neuro_before_qstr = $this->sist_neuro;
          $this->sist_neuro = substr($this->Db->qstr($this->sist_neuro), 1, -1); 
          if ($this->sist_neuro == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_neuro = "null"; 
              $NM_val_null[] = "sist_neuro";
          } 
          $this->sist_respiratorio_before_qstr = $this->sist_respiratorio;
          $this->sist_respiratorio = substr($this->Db->qstr($this->sist_respiratorio), 1, -1); 
          if ($this->sist_respiratorio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_respiratorio = "null"; 
              $NM_val_null[] = "sist_respiratorio";
          } 
          $this->sist_gastro_before_qstr = $this->sist_gastro;
          $this->sist_gastro = substr($this->Db->qstr($this->sist_gastro), 1, -1); 
          if ($this->sist_gastro == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_gastro = "null"; 
              $NM_val_null[] = "sist_gastro";
          } 
          $this->sist_cardio_before_qstr = $this->sist_cardio;
          $this->sist_cardio = substr($this->Db->qstr($this->sist_cardio), 1, -1); 
          if ($this->sist_cardio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_cardio = "null"; 
              $NM_val_null[] = "sist_cardio";
          } 
          $this->sist_endo_before_qstr = $this->sist_endo;
          $this->sist_endo = substr($this->Db->qstr($this->sist_endo), 1, -1); 
          if ($this->sist_endo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_endo = "null"; 
              $NM_val_null[] = "sist_endo";
          } 
          $this->sist_hema_before_qstr = $this->sist_hema;
          $this->sist_hema = substr($this->Db->qstr($this->sist_hema), 1, -1); 
          if ($this->sist_hema == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_hema = "null"; 
              $NM_val_null[] = "sist_hema";
          } 
          $this->sist_renal_before_qstr = $this->sist_renal;
          $this->sist_renal = substr($this->Db->qstr($this->sist_renal), 1, -1); 
          if ($this->sist_renal == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_renal = "null"; 
              $NM_val_null[] = "sist_renal";
          } 
          $this->sist_otros_before_qstr = $this->sist_otros;
          $this->sist_otros = substr($this->Db->qstr($this->sist_otros), 1, -1); 
          if ($this->sist_otros == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sist_otros = "null"; 
              $NM_val_null[] = "sist_otros";
          } 
          $this->analisis_before_qstr = $this->analisis;
          $this->analisis = substr($this->Db->qstr($this->analisis), 1, -1); 
          if ($this->analisis == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->analisis = "null"; 
              $NM_val_null[] = "analisis";
          } 
          $this->recomendaciones_before_qstr = $this->recomendaciones;
          $this->recomendaciones = substr($this->Db->qstr($this->recomendaciones), 1, -1); 
          if ($this->recomendaciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->recomendaciones = "null"; 
              $NM_val_null[] = "recomendaciones";
          } 
          if ($this->fecha_incap == "")  
          { 
              $this->fecha_incap = "null"; 
              $NM_val_null[] = "fecha_incap";
          } 
          $this->np_inicio_curso_before_qstr = $this->np_inicio_curso;
          $this->np_inicio_curso = substr($this->Db->qstr($this->np_inicio_curso), 1, -1); 
          if ($this->np_inicio_curso == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_inicio_curso = "null"; 
              $NM_val_null[] = "np_inicio_curso";
          } 
          $this->np_episodios_before_qstr = $this->np_episodios;
          $this->np_episodios = substr($this->Db->qstr($this->np_episodios), 1, -1); 
          if ($this->np_episodios == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_episodios = "null"; 
              $NM_val_null[] = "np_episodios";
          } 
          $this->np_factores_before_qstr = $this->np_factores;
          $this->np_factores = substr($this->Db->qstr($this->np_factores), 1, -1); 
          if ($this->np_factores == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_factores = "null"; 
              $NM_val_null[] = "np_factores";
          } 
          $this->np_personalidad_before_qstr = $this->np_personalidad;
          $this->np_personalidad = substr($this->Db->qstr($this->np_personalidad), 1, -1); 
          if ($this->np_personalidad == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_personalidad = "null"; 
              $NM_val_null[] = "np_personalidad";
          } 
          $this->np_filosofia_before_qstr = $this->np_filosofia;
          $this->np_filosofia = substr($this->Db->qstr($this->np_filosofia), 1, -1); 
          if ($this->np_filosofia == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->np_filosofia = "null"; 
              $NM_val_null[] = "np_filosofia";
          } 
          $this->detalle_diag_before_qstr = $this->detalle_diag;
          $this->detalle_diag = substr($this->Db->qstr($this->detalle_diag), 1, -1); 
          if ($this->detalle_diag == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_diag = "null"; 
              $NM_val_null[] = "detalle_diag";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 gs_form_consulta_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "fecha = #$this->fecha#, edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = EXTEND('$this->fecha', YEAR TO FRACTION), edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", edad = '$this->edad', motivo_consulta = '$this->motivo_consulta', enf_actual = '$this->enf_actual', origen_enfermedad = $this->origen_enfermedad, temperatura = $this->temperatura, presion_sistolica = $this->presion_sistolica, presion_diastolica = $this->presion_diastolica, saturometria = $this->saturometria, frec_respiratoria = $this->frec_respiratoria, frec_cardiaca = $this->frec_cardiaca, talla = $this->talla, peso = $this->peso, imc = $this->imc, hallazgos = '$this->hallazgos', sist_osteo = '$this->sist_osteo', sist_neuro = '$this->sist_neuro', sist_respiratorio = '$this->sist_respiratorio', sist_gastro = '$this->sist_gastro', sist_cardio = '$this->sist_cardio', sist_endo = '$this->sist_endo', sist_hema = '$this->sist_hema', sist_renal = '$this->sist_renal', sist_otros = '$this->sist_otros', analisis = '$this->analisis', np_inicio_curso = '$this->np_inicio_curso', np_episodios = '$this->np_episodios', np_factores = '$this->np_factores', np_personalidad = '$this->np_personalidad', np_filosofia = '$this->np_filosofia'"; 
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
              if (isset($NM_val_form['departamento']) && $NM_val_form['departamento'] != $this->nmgp_dados_select['departamento']) 
              { 
                  $SC_fields_update[] = "departamento = $this->departamento"; 
              } 
              if (isset($NM_val_form['ciudad']) && $NM_val_form['ciudad'] != $this->nmgp_dados_select['ciudad']) 
              { 
                  $SC_fields_update[] = "ciudad = $this->ciudad"; 
              } 
              if (isset($NM_val_form['nombre_ac']) && $NM_val_form['nombre_ac'] != $this->nmgp_dados_select['nombre_ac']) 
              { 
                  $SC_fields_update[] = "nombre_ac = '$this->nombre_ac'"; 
              } 
              if (isset($NM_val_form['parentesco_ac']) && $NM_val_form['parentesco_ac'] != $this->nmgp_dados_select['parentesco_ac']) 
              { 
                  $SC_fields_update[] = "parentesco_ac = '$this->parentesco_ac'"; 
              } 
              if (isset($NM_val_form['responsable_ac']) && $NM_val_form['responsable_ac'] != $this->nmgp_dados_select['responsable_ac']) 
              { 
                  $SC_fields_update[] = "responsable_ac = $this->responsable_ac"; 
              } 
              if (isset($NM_val_form['telefono_ac']) && $NM_val_form['telefono_ac'] != $this->nmgp_dados_select['telefono_ac']) 
              { 
                  $SC_fields_update[] = "telefono_ac = '$this->telefono_ac'"; 
              } 
              if (isset($NM_val_form['codigo_consulta']) && $NM_val_form['codigo_consulta'] != $this->nmgp_dados_select['codigo_consulta']) 
              { 
                  $SC_fields_update[] = "codigo_consulta = '$this->codigo_consulta'"; 
              } 
              if (isset($NM_val_form['finalidad_consulta']) && $NM_val_form['finalidad_consulta'] != $this->nmgp_dados_select['finalidad_consulta']) 
              { 
                  $SC_fields_update[] = "finalidad_consulta = '$this->finalidad_consulta'"; 
              } 
              if (isset($NM_val_form['causa_externa']) && $NM_val_form['causa_externa'] != $this->nmgp_dados_select['causa_externa']) 
              { 
                  $SC_fields_update[] = "causa_externa = '$this->causa_externa'"; 
              } 
              if (isset($NM_val_form['lab_tipo_consulta']) && $NM_val_form['lab_tipo_consulta'] != $this->nmgp_dados_select['lab_tipo_consulta']) 
              { 
                  $SC_fields_update[] = "lab_tipo_consulta = '$this->lab_tipo_consulta'"; 
              } 
              if (isset($NM_val_form['lab_aptitud_especifica']) && $NM_val_form['lab_aptitud_especifica'] != $this->nmgp_dados_select['lab_aptitud_especifica']) 
              { 
                  $SC_fields_update[] = "lab_aptitud_especifica = '$this->lab_aptitud_especifica'"; 
              } 
              if (isset($NM_val_form['lab_empresa']) && $NM_val_form['lab_empresa'] != $this->nmgp_dados_select['lab_empresa']) 
              { 
                  $SC_fields_update[] = "lab_empresa = $this->lab_empresa"; 
              } 
              if (isset($NM_val_form['lab_cargo']) && $NM_val_form['lab_cargo'] != $this->nmgp_dados_select['lab_cargo']) 
              { 
                  $SC_fields_update[] = "lab_cargo = '$this->lab_cargo'"; 
              } 
              if (isset($NM_val_form['lab_paraclinicos']) && $NM_val_form['lab_paraclinicos'] != $this->nmgp_dados_select['lab_paraclinicos']) 
              { 
                  $SC_fields_update[] = "lab_paraclinicos = '$this->lab_paraclinicos'"; 
              } 
              if (isset($NM_val_form['recomendaciones']) && $NM_val_form['recomendaciones'] != $this->nmgp_dados_select['recomendaciones']) 
              { 
                  $SC_fields_update[] = "recomendaciones = '$this->recomendaciones'"; 
              } 
              if (isset($NM_val_form['dias_incapacidad']) && $NM_val_form['dias_incapacidad'] != $this->nmgp_dados_select['dias_incapacidad']) 
              { 
                  $SC_fields_update[] = "dias_incapacidad = $this->dias_incapacidad"; 
              } 
              if (isset($NM_val_form['fecha_incap']) && $NM_val_form['fecha_incap'] != $this->nmgp_dados_select['fecha_incap']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_incap = #$this->fecha_incap#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_incap = EXTEND('" . $this->fecha_incap . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_incap = " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['telemedicina']) && $NM_val_form['telemedicina'] != $this->nmgp_dados_select['telemedicina']) 
              { 
                  $SC_fields_update[] = "telemedicina = $this->telemedicina"; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado"; 
              } 
              if (isset($NM_val_form['id_portafolio']) && $NM_val_form['id_portafolio'] != $this->nmgp_dados_select['id_portafolio']) 
              { 
                  $SC_fields_update[] = "id_portafolio = $this->id_portafolio"; 
              } 
              if (isset($NM_val_form['convenio']) && $NM_val_form['convenio'] != $this->nmgp_dados_select['convenio']) 
              { 
                  $SC_fields_update[] = "convenio = $this->convenio"; 
              } 
              if (isset($NM_val_form['remision']) && $NM_val_form['remision'] != $this->nmgp_dados_select['remision']) 
              { 
                  $SC_fields_update[] = "remision = $this->remision"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta ";  
              }  
              else  
              {
                  $comando .= " WHERE id_consulta = $this->id_consulta ";  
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
                                  gs_form_consulta_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->nombre_ac = $this->nombre_ac_before_qstr;
              $this->parentesco_ac = $this->parentesco_ac_before_qstr;
              $this->telefono_ac = $this->telefono_ac_before_qstr;
              $this->codigo_consulta = $this->codigo_consulta_before_qstr;
              $this->finalidad_consulta = $this->finalidad_consulta_before_qstr;
              $this->causa_externa = $this->causa_externa_before_qstr;
              $this->edad = $this->edad_before_qstr;
              $this->motivo_consulta = $this->motivo_consulta_before_qstr;
              $this->enf_actual = $this->enf_actual_before_qstr;
              $this->lab_tipo_consulta = $this->lab_tipo_consulta_before_qstr;
              $this->lab_aptitud_especifica = $this->lab_aptitud_especifica_before_qstr;
              $this->lab_cargo = $this->lab_cargo_before_qstr;
              $this->lab_paraclinicos = $this->lab_paraclinicos_before_qstr;
              $this->hallazgos = $this->hallazgos_before_qstr;
              $this->sist_osteo = $this->sist_osteo_before_qstr;
              $this->sist_neuro = $this->sist_neuro_before_qstr;
              $this->sist_respiratorio = $this->sist_respiratorio_before_qstr;
              $this->sist_gastro = $this->sist_gastro_before_qstr;
              $this->sist_cardio = $this->sist_cardio_before_qstr;
              $this->sist_endo = $this->sist_endo_before_qstr;
              $this->sist_hema = $this->sist_hema_before_qstr;
              $this->sist_renal = $this->sist_renal_before_qstr;
              $this->sist_otros = $this->sist_otros_before_qstr;
              $this->analisis = $this->analisis_before_qstr;
              $this->recomendaciones = $this->recomendaciones_before_qstr;
              $this->np_inicio_curso = $this->np_inicio_curso_before_qstr;
              $this->np_episodios = $this->np_episodios_before_qstr;
              $this->np_factores = $this->np_factores_before_qstr;
              $this->np_personalidad = $this->np_personalidad_before_qstr;
              $this->np_filosofia = $this->np_filosofia_before_qstr;
              $this->detalle_diag = $this->detalle_diag_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_consulta'])) { $this->id_consulta = $NM_val_form['id_consulta']; }
              elseif (isset($this->id_consulta)) { $this->nm_limpa_alfa($this->id_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['edad'])) { $this->edad = $NM_val_form['edad']; }
              elseif (isset($this->edad)) { $this->nm_limpa_alfa($this->edad); }
              if     (isset($NM_val_form) && isset($NM_val_form['origen_enfermedad'])) { $this->origen_enfermedad = $NM_val_form['origen_enfermedad']; }
              elseif (isset($this->origen_enfermedad)) { $this->nm_limpa_alfa($this->origen_enfermedad); }
              if     (isset($NM_val_form) && isset($NM_val_form['temperatura'])) { $this->temperatura = $NM_val_form['temperatura']; }
              elseif (isset($this->temperatura)) { $this->nm_limpa_alfa($this->temperatura); }
              if     (isset($NM_val_form) && isset($NM_val_form['presion_sistolica'])) { $this->presion_sistolica = $NM_val_form['presion_sistolica']; }
              elseif (isset($this->presion_sistolica)) { $this->nm_limpa_alfa($this->presion_sistolica); }
              if     (isset($NM_val_form) && isset($NM_val_form['presion_diastolica'])) { $this->presion_diastolica = $NM_val_form['presion_diastolica']; }
              elseif (isset($this->presion_diastolica)) { $this->nm_limpa_alfa($this->presion_diastolica); }
              if     (isset($NM_val_form) && isset($NM_val_form['saturometria'])) { $this->saturometria = $NM_val_form['saturometria']; }
              elseif (isset($this->saturometria)) { $this->nm_limpa_alfa($this->saturometria); }
              if     (isset($NM_val_form) && isset($NM_val_form['frec_respiratoria'])) { $this->frec_respiratoria = $NM_val_form['frec_respiratoria']; }
              elseif (isset($this->frec_respiratoria)) { $this->nm_limpa_alfa($this->frec_respiratoria); }
              if     (isset($NM_val_form) && isset($NM_val_form['frec_cardiaca'])) { $this->frec_cardiaca = $NM_val_form['frec_cardiaca']; }
              elseif (isset($this->frec_cardiaca)) { $this->nm_limpa_alfa($this->frec_cardiaca); }
              if     (isset($NM_val_form) && isset($NM_val_form['talla'])) { $this->talla = $NM_val_form['talla']; }
              elseif (isset($this->talla)) { $this->nm_limpa_alfa($this->talla); }
              if     (isset($NM_val_form) && isset($NM_val_form['peso'])) { $this->peso = $NM_val_form['peso']; }
              elseif (isset($this->peso)) { $this->nm_limpa_alfa($this->peso); }
              if     (isset($NM_val_form) && isset($NM_val_form['imc'])) { $this->imc = $NM_val_form['imc']; }
              elseif (isset($this->imc)) { $this->nm_limpa_alfa($this->imc); }
              if     (isset($NM_val_form) && isset($NM_val_form['sist_osteo'])) { $this->sist_osteo = $NM_val_form['sist_osteo']; }
              elseif (isset($this->sist_osteo)) { $this->nm_limpa_alfa($this->sist_osteo); }
              if     (isset($NM_val_form) && isset($NM_val_form['analisis'])) { $this->analisis = $NM_val_form['analisis']; }
              elseif (isset($this->analisis)) { $this->nm_limpa_alfa($this->analisis); }
              if     (isset($NM_val_form) && isset($NM_val_form['np_inicio_curso'])) { $this->np_inicio_curso = $NM_val_form['np_inicio_curso']; }
              elseif (isset($this->np_inicio_curso)) { $this->nm_limpa_alfa($this->np_inicio_curso); }
              if     (isset($NM_val_form) && isset($NM_val_form['np_episodios'])) { $this->np_episodios = $NM_val_form['np_episodios']; }
              elseif (isset($this->np_episodios)) { $this->nm_limpa_alfa($this->np_episodios); }
              if     (isset($NM_val_form) && isset($NM_val_form['np_factores'])) { $this->np_factores = $NM_val_form['np_factores']; }
              elseif (isset($this->np_factores)) { $this->nm_limpa_alfa($this->np_factores); }
              if     (isset($NM_val_form) && isset($NM_val_form['np_personalidad'])) { $this->np_personalidad = $NM_val_form['np_personalidad']; }
              elseif (isset($this->np_personalidad)) { $this->nm_limpa_alfa($this->np_personalidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['np_filosofia'])) { $this->np_filosofia = $NM_val_form['np_filosofia']; }
              elseif (isset($this->np_filosofia)) { $this->nm_limpa_alfa($this->np_filosofia); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_diag'])) { $this->detalle_diag = $NM_val_form['detalle_diag']; }
              elseif (isset($this->detalle_diag)) { $this->nm_limpa_alfa($this->detalle_diag); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha', 'edad', 'motivo_consulta', 'enf_actual', 'copia_motivo', 'origen_enfermedad', 'copia_origen', 'temperatura', 'saturometria', 'frec_respiratoria', 'frec_cardiaca', 'presion_sistolica', 'presion_diastolica', 'talla', 'peso', 'imc', 'plantilla', 'hallazgos', 'sist_osteo', 'sist_neuro', 'sist_respiratorio', 'sist_gastro', 'sist_cardio', 'sist_endo', 'sist_hema', 'sist_renal', 'sist_otros', 'analisis', 'cod_cie10', 'enf_cie10', 'tipo_diagnostico', 'comentarios', 'bot_terapps', 'detalle_diag', 'copia_diagnostico', 'np_inicio_curso', 'np_episodios', 'np_factores', 'np_personalidad', 'np_filosofia'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['decimal_db'] == ",") 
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
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      gs_form_consulta_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES ($this->cita, $this->consulta, $this->control, #$this->fecha#, $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, #$this->fecha_incap#, $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, EXTEND('$this->fecha', YEAR TO FRACTION), $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, EXTEND('$this->fecha_incap', YEAR TO DAY), $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia) VALUES (" . $NM_seq_auto . "$this->cita, $this->consulta, $this->control, " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->departamento, $this->ciudad, '$this->nombre_ac', '$this->parentesco_ac', $this->responsable_ac, '$this->telefono_ac', '$this->codigo_consulta', '$this->finalidad_consulta', '$this->causa_externa', '$this->edad', '$this->motivo_consulta', '$this->enf_actual', $this->origen_enfermedad, '$this->lab_tipo_consulta', '$this->lab_aptitud_especifica', $this->lab_empresa, '$this->lab_cargo', '$this->lab_paraclinicos', $this->temperatura, $this->presion_sistolica, $this->presion_diastolica, $this->saturometria, $this->frec_respiratoria, $this->frec_cardiaca, $this->talla, $this->peso, $this->imc, '$this->hallazgos', '$this->sist_osteo', '$this->sist_neuro', '$this->sist_respiratorio', '$this->sist_gastro', '$this->sist_cardio', '$this->sist_endo', '$this->sist_hema', '$this->sist_renal', '$this->sist_otros', '$this->analisis', '$this->recomendaciones', $this->dias_incapacidad, " . $this->Ini->date_delim . $this->fecha_incap . $this->Ini->date_delim1 . ", $this->telemedicina, $this->estado, $this->id_portafolio, $this->convenio, $this->remision, '$this->np_inicio_curso', '$this->np_episodios', '$this->np_factores', '$this->np_personalidad', '$this->np_filosofia')"; 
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
                              gs_form_consulta_mob_pack_ajax_response();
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
                          gs_form_consulta_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_consulta =  $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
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
                  $this->id_consulta = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->nombre_ac = $this->nombre_ac_before_qstr;
              $this->parentesco_ac = $this->parentesco_ac_before_qstr;
              $this->telefono_ac = $this->telefono_ac_before_qstr;
              $this->codigo_consulta = $this->codigo_consulta_before_qstr;
              $this->finalidad_consulta = $this->finalidad_consulta_before_qstr;
              $this->causa_externa = $this->causa_externa_before_qstr;
              $this->edad = $this->edad_before_qstr;
              $this->motivo_consulta = $this->motivo_consulta_before_qstr;
              $this->enf_actual = $this->enf_actual_before_qstr;
              $this->lab_tipo_consulta = $this->lab_tipo_consulta_before_qstr;
              $this->lab_aptitud_especifica = $this->lab_aptitud_especifica_before_qstr;
              $this->lab_cargo = $this->lab_cargo_before_qstr;
              $this->lab_paraclinicos = $this->lab_paraclinicos_before_qstr;
              $this->hallazgos = $this->hallazgos_before_qstr;
              $this->sist_osteo = $this->sist_osteo_before_qstr;
              $this->sist_neuro = $this->sist_neuro_before_qstr;
              $this->sist_respiratorio = $this->sist_respiratorio_before_qstr;
              $this->sist_gastro = $this->sist_gastro_before_qstr;
              $this->sist_cardio = $this->sist_cardio_before_qstr;
              $this->sist_endo = $this->sist_endo_before_qstr;
              $this->sist_hema = $this->sist_hema_before_qstr;
              $this->sist_renal = $this->sist_renal_before_qstr;
              $this->sist_otros = $this->sist_otros_before_qstr;
              $this->analisis = $this->analisis_before_qstr;
              $this->recomendaciones = $this->recomendaciones_before_qstr;
              $this->np_inicio_curso = $this->np_inicio_curso_before_qstr;
              $this->np_episodios = $this->np_episodios_before_qstr;
              $this->np_factores = $this->np_factores_before_qstr;
              $this->np_personalidad = $this->np_personalidad_before_qstr;
              $this->np_filosofia = $this->np_filosofia_before_qstr;
              $this->detalle_diag = $this->detalle_diag_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->nombre_ac = $this->nombre_ac_before_qstr;
              $this->parentesco_ac = $this->parentesco_ac_before_qstr;
              $this->telefono_ac = $this->telefono_ac_before_qstr;
              $this->codigo_consulta = $this->codigo_consulta_before_qstr;
              $this->finalidad_consulta = $this->finalidad_consulta_before_qstr;
              $this->causa_externa = $this->causa_externa_before_qstr;
              $this->edad = $this->edad_before_qstr;
              $this->motivo_consulta = $this->motivo_consulta_before_qstr;
              $this->enf_actual = $this->enf_actual_before_qstr;
              $this->lab_tipo_consulta = $this->lab_tipo_consulta_before_qstr;
              $this->lab_aptitud_especifica = $this->lab_aptitud_especifica_before_qstr;
              $this->lab_cargo = $this->lab_cargo_before_qstr;
              $this->lab_paraclinicos = $this->lab_paraclinicos_before_qstr;
              $this->hallazgos = $this->hallazgos_before_qstr;
              $this->sist_osteo = $this->sist_osteo_before_qstr;
              $this->sist_neuro = $this->sist_neuro_before_qstr;
              $this->sist_respiratorio = $this->sist_respiratorio_before_qstr;
              $this->sist_gastro = $this->sist_gastro_before_qstr;
              $this->sist_cardio = $this->sist_cardio_before_qstr;
              $this->sist_endo = $this->sist_endo_before_qstr;
              $this->sist_hema = $this->sist_hema_before_qstr;
              $this->sist_renal = $this->sist_renal_before_qstr;
              $this->sist_otros = $this->sist_otros_before_qstr;
              $this->analisis = $this->analisis_before_qstr;
              $this->recomendaciones = $this->recomendaciones_before_qstr;
              $this->np_inicio_curso = $this->np_inicio_curso_before_qstr;
              $this->np_episodios = $this->np_episodios_before_qstr;
              $this->np_factores = $this->np_factores_before_qstr;
              $this->np_personalidad = $this->np_personalidad_before_qstr;
              $this->np_filosofia = $this->np_filosofia_before_qstr;
              $this->detalle_diag = $this->detalle_diag_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['boton_diag'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_consulta = substr($this->Db->qstr($this->id_consulta), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "consulta = " . $this->consulta . " AND control = " . $this->control . "";
              $this->gs_form_diagnostico_mob->ini_controle();
              if ($this->gs_form_diagnostico_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_consulta = $this->id_consulta "); 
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
                          gs_form_consulta_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['parms'] = "id_consulta?#?$this->id_consulta?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_consulta = null === $this->id_consulta ? null : substr($this->Db->qstr($this->id_consulta), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_consulta)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_consulta) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_gs_form_consulta_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] = $qt_geral_reg_gs_form_consulta_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_consulta))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_consulta < $this->id_consulta "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_consulta < $this->id_consulta "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_consulta < $this->id_consulta "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_consulta < $this->id_consulta "; 
              }
              else  
              {
                  $Key_Where = "id_consulta < $this->id_consulta "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_gs_form_consulta_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] > $qt_geral_reg_gs_form_consulta_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = $qt_geral_reg_gs_form_consulta_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = $qt_geral_reg_gs_form_consulta_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_consulta, cita, consulta, control, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, str_replace (convert(char(10),fecha_incap,102), '.', '-') + ' ' + convert(char(8),fecha_incap,20), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_consulta, cita, consulta, control, convert(char(23),fecha,121), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, convert(char(23),fecha_incap,121), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_consulta, cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_consulta, cita, consulta, control, EXTEND(fecha, YEAR TO FRACTION), departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, EXTEND(fecha_incap, YEAR TO DAY), telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_consulta, cita, consulta, control, fecha, departamento, ciudad, nombre_ac, parentesco_ac, responsable_ac, telefono_ac, codigo_consulta, finalidad_consulta, causa_externa, edad, motivo_consulta, enf_actual, origen_enfermedad, lab_tipo_consulta, lab_aptitud_especifica, lab_empresa, lab_cargo, lab_paraclinicos, temperatura, presion_sistolica, presion_diastolica, saturometria, frec_respiratoria, frec_cardiaca, talla, peso, imc, hallazgos, sist_osteo, sist_neuro, sist_respiratorio, sist_gastro, sist_cardio, sist_endo, sist_hema, sist_renal, sist_otros, analisis, recomendaciones, dias_incapacidad, fecha_incap, telemedicina, estado, id_portafolio, convenio, remision, np_inicio_curso, np_episodios, np_factores, np_personalidad, np_filosofia from " . $this->Ini->nm_tabela ; 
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
                     $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }
              } 
              else
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                      $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                      $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                      $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                      $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }  
                  else  
                  {
                      $aWhere[] = "id_consulta = $this->id_consulta"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_consulta";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['boton_diag'] = $this->nmgp_botoes['boton_diag'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['boton_diag'] = $this->nmgp_botoes['boton_diag'] = "off";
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
              $this->id_consulta = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_consulta'] = $this->id_consulta;
              $this->cita = $rs->fields[1] ; 
              $this->nmgp_dados_select['cita'] = $this->cita;
              $this->consulta = $rs->fields[2] ; 
              $this->nmgp_dados_select['consulta'] = $this->consulta;
              $this->control = $rs->fields[3] ; 
              $this->nmgp_dados_select['control'] = $this->control;
              $this->fecha = $rs->fields[4] ; 
              if (substr($this->fecha, 10, 1) == "-") 
              { 
                 $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
              } 
              if (substr($this->fecha, 13, 1) == ".") 
              { 
                 $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
              } 
              $this->nmgp_dados_select['fecha'] = $this->fecha;
              $this->departamento = $rs->fields[5] ; 
              $this->nmgp_dados_select['departamento'] = $this->departamento;
              $this->ciudad = $rs->fields[6] ; 
              $this->nmgp_dados_select['ciudad'] = $this->ciudad;
              $this->nombre_ac = $rs->fields[7] ; 
              $this->nmgp_dados_select['nombre_ac'] = $this->nombre_ac;
              $this->parentesco_ac = $rs->fields[8] ; 
              $this->nmgp_dados_select['parentesco_ac'] = $this->parentesco_ac;
              $this->responsable_ac = $rs->fields[9] ; 
              $this->nmgp_dados_select['responsable_ac'] = $this->responsable_ac;
              $this->telefono_ac = $rs->fields[10] ; 
              $this->nmgp_dados_select['telefono_ac'] = $this->telefono_ac;
              $this->codigo_consulta = $rs->fields[11] ; 
              $this->nmgp_dados_select['codigo_consulta'] = $this->codigo_consulta;
              $this->finalidad_consulta = $rs->fields[12] ; 
              $this->nmgp_dados_select['finalidad_consulta'] = $this->finalidad_consulta;
              $this->causa_externa = $rs->fields[13] ; 
              $this->nmgp_dados_select['causa_externa'] = $this->causa_externa;
              $this->edad = $rs->fields[14] ; 
              $this->nmgp_dados_select['edad'] = $this->edad;
              $this->motivo_consulta = $rs->fields[15] ; 
              $this->nmgp_dados_select['motivo_consulta'] = $this->motivo_consulta;
              $this->enf_actual = $rs->fields[16] ; 
              $this->nmgp_dados_select['enf_actual'] = $this->enf_actual;
              $this->origen_enfermedad = $rs->fields[17] ; 
              $this->nmgp_dados_select['origen_enfermedad'] = $this->origen_enfermedad;
              $this->lab_tipo_consulta = $rs->fields[18] ; 
              $this->nmgp_dados_select['lab_tipo_consulta'] = $this->lab_tipo_consulta;
              $this->lab_aptitud_especifica = $rs->fields[19] ; 
              $this->nmgp_dados_select['lab_aptitud_especifica'] = $this->lab_aptitud_especifica;
              $this->lab_empresa = $rs->fields[20] ; 
              $this->nmgp_dados_select['lab_empresa'] = $this->lab_empresa;
              $this->lab_cargo = $rs->fields[21] ; 
              $this->nmgp_dados_select['lab_cargo'] = $this->lab_cargo;
              $this->lab_paraclinicos = $rs->fields[22] ; 
              $this->nmgp_dados_select['lab_paraclinicos'] = $this->lab_paraclinicos;
              $this->temperatura = $rs->fields[23] ; 
              $this->nmgp_dados_select['temperatura'] = $this->temperatura;
              $this->presion_sistolica = $rs->fields[24] ; 
              $this->nmgp_dados_select['presion_sistolica'] = $this->presion_sistolica;
              $this->presion_diastolica = $rs->fields[25] ; 
              $this->nmgp_dados_select['presion_diastolica'] = $this->presion_diastolica;
              $this->saturometria = $rs->fields[26] ; 
              $this->nmgp_dados_select['saturometria'] = $this->saturometria;
              $this->frec_respiratoria = $rs->fields[27] ; 
              $this->nmgp_dados_select['frec_respiratoria'] = $this->frec_respiratoria;
              $this->frec_cardiaca = $rs->fields[28] ; 
              $this->nmgp_dados_select['frec_cardiaca'] = $this->frec_cardiaca;
              $this->talla = $rs->fields[29] ; 
              $this->nmgp_dados_select['talla'] = $this->talla;
              $this->peso = $rs->fields[30] ; 
              $this->nmgp_dados_select['peso'] = $this->peso;
              $this->imc = $rs->fields[31] ; 
              $this->nmgp_dados_select['imc'] = $this->imc;
              $this->hallazgos = $rs->fields[32] ; 
              $this->nmgp_dados_select['hallazgos'] = $this->hallazgos;
              $this->sist_osteo = $rs->fields[33] ; 
              $this->nmgp_dados_select['sist_osteo'] = $this->sist_osteo;
              $this->sist_neuro = $rs->fields[34] ; 
              $this->nmgp_dados_select['sist_neuro'] = $this->sist_neuro;
              $this->sist_respiratorio = $rs->fields[35] ; 
              $this->nmgp_dados_select['sist_respiratorio'] = $this->sist_respiratorio;
              $this->sist_gastro = $rs->fields[36] ; 
              $this->nmgp_dados_select['sist_gastro'] = $this->sist_gastro;
              $this->sist_cardio = $rs->fields[37] ; 
              $this->nmgp_dados_select['sist_cardio'] = $this->sist_cardio;
              $this->sist_endo = $rs->fields[38] ; 
              $this->nmgp_dados_select['sist_endo'] = $this->sist_endo;
              $this->sist_hema = $rs->fields[39] ; 
              $this->nmgp_dados_select['sist_hema'] = $this->sist_hema;
              $this->sist_renal = $rs->fields[40] ; 
              $this->nmgp_dados_select['sist_renal'] = $this->sist_renal;
              $this->sist_otros = $rs->fields[41] ; 
              $this->nmgp_dados_select['sist_otros'] = $this->sist_otros;
              $this->analisis = $rs->fields[42] ; 
              $this->nmgp_dados_select['analisis'] = $this->analisis;
              $this->recomendaciones = $rs->fields[43] ; 
              $this->nmgp_dados_select['recomendaciones'] = $this->recomendaciones;
              $this->dias_incapacidad = $rs->fields[44] ; 
              $this->nmgp_dados_select['dias_incapacidad'] = $this->dias_incapacidad;
              $this->fecha_incap = $rs->fields[45] ; 
              $this->nmgp_dados_select['fecha_incap'] = $this->fecha_incap;
              $this->telemedicina = $rs->fields[46] ; 
              $this->nmgp_dados_select['telemedicina'] = $this->telemedicina;
              $this->estado = $rs->fields[47] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->id_portafolio = $rs->fields[48] ; 
              $this->nmgp_dados_select['id_portafolio'] = $this->id_portafolio;
              $this->convenio = $rs->fields[49] ; 
              $this->nmgp_dados_select['convenio'] = $this->convenio;
              $this->remision = $rs->fields[50] ; 
              $this->nmgp_dados_select['remision'] = $this->remision;
              $this->np_inicio_curso = $rs->fields[51] ; 
              $this->nmgp_dados_select['np_inicio_curso'] = $this->np_inicio_curso;
              $this->np_episodios = $rs->fields[52] ; 
              $this->nmgp_dados_select['np_episodios'] = $this->np_episodios;
              $this->np_factores = $rs->fields[53] ; 
              $this->nmgp_dados_select['np_factores'] = $this->np_factores;
              $this->np_personalidad = $rs->fields[54] ; 
              $this->nmgp_dados_select['np_personalidad'] = $this->np_personalidad;
              $this->np_filosofia = $rs->fields[55] ; 
              $this->nmgp_dados_select['np_filosofia'] = $this->np_filosofia;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_consulta = (string)$this->id_consulta; 
              $this->cita = (string)$this->cita; 
              $this->consulta = (string)$this->consulta; 
              $this->control = (string)$this->control; 
              $this->departamento = (string)$this->departamento; 
              $this->ciudad = (string)$this->ciudad; 
              $this->responsable_ac = (string)$this->responsable_ac; 
              $this->origen_enfermedad = (string)$this->origen_enfermedad; 
              $this->lab_empresa = (string)$this->lab_empresa; 
              $this->temperatura = (string)$this->temperatura; 
              $this->presion_sistolica = (string)$this->presion_sistolica; 
              $this->presion_diastolica = (string)$this->presion_diastolica; 
              $this->saturometria = (string)$this->saturometria; 
              $this->frec_respiratoria = (string)$this->frec_respiratoria; 
              $this->frec_cardiaca = (string)$this->frec_cardiaca; 
              $this->talla = (string)$this->talla; 
              $this->peso = (string)$this->peso; 
              $this->imc = (string)$this->imc; 
              $this->dias_incapacidad = (string)$this->dias_incapacidad; 
              $this->telemedicina = (string)$this->telemedicina; 
              $this->estado = (string)$this->estado; 
              $this->id_portafolio = (string)$this->id_portafolio; 
              $this->convenio = (string)$this->convenio; 
              $this->remision = (string)$this->remision; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['parms'] = "id_consulta?#?$this->id_consulta?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] < $qt_geral_reg_gs_form_consulta_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opcao']   = '';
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
              $this->id_consulta = "";  
              $this->nmgp_dados_form["id_consulta"] = $this->id_consulta;
              $this->cita = "";  
              $this->nmgp_dados_form["cita"] = $this->cita;
              $this->consulta = "";  
              $this->nmgp_dados_form["consulta"] = $this->consulta;
              $this->control = "";  
              $this->nmgp_dados_form["control"] = $this->control;
              $this->fecha = "";  
              $this->fecha_hora = "" ;  
              $this->nmgp_dados_form["fecha"] = $this->fecha;
              $this->departamento = "";  
              $this->nmgp_dados_form["departamento"] = $this->departamento;
              $this->ciudad = "";  
              $this->nmgp_dados_form["ciudad"] = $this->ciudad;
              $this->nombre_ac = "";  
              $this->nmgp_dados_form["nombre_ac"] = $this->nombre_ac;
              $this->parentesco_ac = "";  
              $this->nmgp_dados_form["parentesco_ac"] = $this->parentesco_ac;
              $this->responsable_ac = "";  
              $this->nmgp_dados_form["responsable_ac"] = $this->responsable_ac;
              $this->telefono_ac = "";  
              $this->nmgp_dados_form["telefono_ac"] = $this->telefono_ac;
              $this->codigo_consulta = "";  
              $this->nmgp_dados_form["codigo_consulta"] = $this->codigo_consulta;
              $this->finalidad_consulta = "";  
              $this->nmgp_dados_form["finalidad_consulta"] = $this->finalidad_consulta;
              $this->causa_externa = "";  
              $this->nmgp_dados_form["causa_externa"] = $this->causa_externa;
              $this->edad = "";  
              $this->nmgp_dados_form["edad"] = $this->edad;
              $this->motivo_consulta = "";  
              $this->nmgp_dados_form["motivo_consulta"] = $this->motivo_consulta;
              $this->enf_actual = "";  
              $this->nmgp_dados_form["enf_actual"] = $this->enf_actual;
              $this->origen_enfermedad = "";  
              $this->nmgp_dados_form["origen_enfermedad"] = $this->origen_enfermedad;
              $this->lab_tipo_consulta = "";  
              $this->nmgp_dados_form["lab_tipo_consulta"] = $this->lab_tipo_consulta;
              $this->lab_aptitud_especifica = "";  
              $this->nmgp_dados_form["lab_aptitud_especifica"] = $this->lab_aptitud_especifica;
              $this->lab_empresa = "";  
              $this->nmgp_dados_form["lab_empresa"] = $this->lab_empresa;
              $this->lab_cargo = "";  
              $this->nmgp_dados_form["lab_cargo"] = $this->lab_cargo;
              $this->lab_paraclinicos = "";  
              $this->nmgp_dados_form["lab_paraclinicos"] = $this->lab_paraclinicos;
              $this->temperatura = "";  
              $this->nmgp_dados_form["temperatura"] = $this->temperatura;
              $this->presion_sistolica = "";  
              $this->nmgp_dados_form["presion_sistolica"] = $this->presion_sistolica;
              $this->presion_diastolica = "";  
              $this->nmgp_dados_form["presion_diastolica"] = $this->presion_diastolica;
              $this->saturometria = "";  
              $this->nmgp_dados_form["saturometria"] = $this->saturometria;
              $this->frec_respiratoria = "";  
              $this->nmgp_dados_form["frec_respiratoria"] = $this->frec_respiratoria;
              $this->frec_cardiaca = "";  
              $this->nmgp_dados_form["frec_cardiaca"] = $this->frec_cardiaca;
              $this->talla = "";  
              $this->nmgp_dados_form["talla"] = $this->talla;
              $this->peso = "";  
              $this->nmgp_dados_form["peso"] = $this->peso;
              $this->imc = "";  
              $this->nmgp_dados_form["imc"] = $this->imc;
              $this->hallazgos = "";  
              $this->nmgp_dados_form["hallazgos"] = $this->hallazgos;
              $this->sist_osteo = "";  
              $this->nmgp_dados_form["sist_osteo"] = $this->sist_osteo;
              $this->sist_neuro = "";  
              $this->nmgp_dados_form["sist_neuro"] = $this->sist_neuro;
              $this->sist_respiratorio = "";  
              $this->nmgp_dados_form["sist_respiratorio"] = $this->sist_respiratorio;
              $this->sist_gastro = "";  
              $this->nmgp_dados_form["sist_gastro"] = $this->sist_gastro;
              $this->sist_cardio = "";  
              $this->nmgp_dados_form["sist_cardio"] = $this->sist_cardio;
              $this->sist_endo = "";  
              $this->nmgp_dados_form["sist_endo"] = $this->sist_endo;
              $this->sist_hema = "";  
              $this->nmgp_dados_form["sist_hema"] = $this->sist_hema;
              $this->sist_renal = "";  
              $this->nmgp_dados_form["sist_renal"] = $this->sist_renal;
              $this->sist_otros = "";  
              $this->nmgp_dados_form["sist_otros"] = $this->sist_otros;
              $this->analisis = "";  
              $this->nmgp_dados_form["analisis"] = $this->analisis;
              $this->recomendaciones = "";  
              $this->nmgp_dados_form["recomendaciones"] = $this->recomendaciones;
              $this->dias_incapacidad = "";  
              $this->nmgp_dados_form["dias_incapacidad"] = $this->dias_incapacidad;
              $this->fecha_incap = "";  
              $this->fecha_incap_hora = "" ;  
              $this->nmgp_dados_form["fecha_incap"] = $this->fecha_incap;
              $this->telemedicina = "";  
              $this->nmgp_dados_form["telemedicina"] = $this->telemedicina;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->id_portafolio = "";  
              $this->nmgp_dados_form["id_portafolio"] = $this->id_portafolio;
              $this->convenio = "";  
              $this->nmgp_dados_form["convenio"] = $this->convenio;
              $this->remision = "";  
              $this->nmgp_dados_form["remision"] = $this->remision;
              $this->np_inicio_curso = "";  
              $this->nmgp_dados_form["np_inicio_curso"] = $this->np_inicio_curso;
              $this->np_episodios = "";  
              $this->nmgp_dados_form["np_episodios"] = $this->np_episodios;
              $this->np_factores = "";  
              $this->nmgp_dados_form["np_factores"] = $this->np_factores;
              $this->np_personalidad = "";  
              $this->nmgp_dados_form["np_personalidad"] = $this->np_personalidad;
              $this->np_filosofia = "";  
              $this->nmgp_dados_form["np_filosofia"] = $this->np_filosofia;
              $this->nmgp_dados_form["bot_terapps"] = $this->bot_terapps;
              $this->nmgp_dados_form["boton"] = $this->boton;
              $this->cod_cie10 = "";  
              $this->nmgp_dados_form["cod_cie10"] = $this->cod_cie10;
              $this->comentarios = "";  
              $this->nmgp_dados_form["comentarios"] = $this->comentarios;
              $this->copia_diagnostico = "";  
              $this->nmgp_dados_form["copia_diagnostico"] = $this->copia_diagnostico;
              $this->copia_motivo = "";  
              $this->nmgp_dados_form["copia_motivo"] = $this->copia_motivo;
              $this->copia_origen = "";  
              $this->nmgp_dados_form["copia_origen"] = $this->copia_origen;
              $this->detalle_diag = "";  
              $this->nmgp_dados_form["detalle_diag"] = $this->detalle_diag;
              $this->enf_cie10 = "";  
              $this->nmgp_dados_form["enf_cie10"] = $this->enf_cie10;
              $this->plantilla = "";  
              $this->nmgp_dados_form["plantilla"] = $this->plantilla;
              $this->tipo_diagnostico = "";  
              $this->nmgp_dados_form["tipo_diagnostico"] = $this->tipo_diagnostico;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select'];
                  $this->cita = $this->nmgp_dados_select['cita'];  
                  $this->consulta = $this->nmgp_dados_select['consulta'];  
                  $this->control = $this->nmgp_dados_select['control'];  
                  $this->fecha = $this->nmgp_dados_select['fecha'];  
                  $this->departamento = $this->nmgp_dados_select['departamento'];  
                  $this->ciudad = $this->nmgp_dados_select['ciudad'];  
                  $this->nombre_ac = $this->nmgp_dados_select['nombre_ac'];  
                  $this->parentesco_ac = $this->nmgp_dados_select['parentesco_ac'];  
                  $this->responsable_ac = $this->nmgp_dados_select['responsable_ac'];  
                  $this->telefono_ac = $this->nmgp_dados_select['telefono_ac'];  
                  $this->codigo_consulta = $this->nmgp_dados_select['codigo_consulta'];  
                  $this->finalidad_consulta = $this->nmgp_dados_select['finalidad_consulta'];  
                  $this->causa_externa = $this->nmgp_dados_select['causa_externa'];  
                  $this->edad = $this->nmgp_dados_select['edad'];  
                  $this->motivo_consulta = $this->nmgp_dados_select['motivo_consulta'];  
                  $this->enf_actual = $this->nmgp_dados_select['enf_actual'];  
                  $this->origen_enfermedad = $this->nmgp_dados_select['origen_enfermedad'];  
                  $this->lab_tipo_consulta = $this->nmgp_dados_select['lab_tipo_consulta'];  
                  $this->lab_aptitud_especifica = $this->nmgp_dados_select['lab_aptitud_especifica'];  
                  $this->lab_empresa = $this->nmgp_dados_select['lab_empresa'];  
                  $this->lab_cargo = $this->nmgp_dados_select['lab_cargo'];  
                  $this->lab_paraclinicos = $this->nmgp_dados_select['lab_paraclinicos'];  
                  $this->temperatura = $this->nmgp_dados_select['temperatura'];  
                  $this->presion_sistolica = $this->nmgp_dados_select['presion_sistolica'];  
                  $this->presion_diastolica = $this->nmgp_dados_select['presion_diastolica'];  
                  $this->saturometria = $this->nmgp_dados_select['saturometria'];  
                  $this->frec_respiratoria = $this->nmgp_dados_select['frec_respiratoria'];  
                  $this->frec_cardiaca = $this->nmgp_dados_select['frec_cardiaca'];  
                  $this->talla = $this->nmgp_dados_select['talla'];  
                  $this->peso = $this->nmgp_dados_select['peso'];  
                  $this->imc = $this->nmgp_dados_select['imc'];  
                  $this->hallazgos = $this->nmgp_dados_select['hallazgos'];  
                  $this->sist_osteo = $this->nmgp_dados_select['sist_osteo'];  
                  $this->sist_neuro = $this->nmgp_dados_select['sist_neuro'];  
                  $this->sist_respiratorio = $this->nmgp_dados_select['sist_respiratorio'];  
                  $this->sist_gastro = $this->nmgp_dados_select['sist_gastro'];  
                  $this->sist_cardio = $this->nmgp_dados_select['sist_cardio'];  
                  $this->sist_endo = $this->nmgp_dados_select['sist_endo'];  
                  $this->sist_hema = $this->nmgp_dados_select['sist_hema'];  
                  $this->sist_renal = $this->nmgp_dados_select['sist_renal'];  
                  $this->sist_otros = $this->nmgp_dados_select['sist_otros'];  
                  $this->analisis = $this->nmgp_dados_select['analisis'];  
                  $this->recomendaciones = $this->nmgp_dados_select['recomendaciones'];  
                  $this->dias_incapacidad = $this->nmgp_dados_select['dias_incapacidad'];  
                  $this->fecha_incap = $this->nmgp_dados_select['fecha_incap'];  
                  $this->telemedicina = $this->nmgp_dados_select['telemedicina'];  
                  $this->estado = $this->nmgp_dados_select['estado'];  
                  $this->id_portafolio = $this->nmgp_dados_select['id_portafolio'];  
                  $this->convenio = $this->nmgp_dados_select['convenio'];  
                  $this->remision = $this->nmgp_dados_select['remision'];  
                  $this->np_inicio_curso = $this->nmgp_dados_select['np_inicio_curso'];  
                  $this->np_episodios = $this->nmgp_dados_select['np_episodios'];  
                  $this->np_factores = $this->nmgp_dados_select['np_factores'];  
                  $this->np_personalidad = $this->nmgp_dados_select['np_personalidad'];  
                  $this->np_filosofia = $this->nmgp_dados_select['np_filosofia'];  
                  $this->detalle_diag = $this->nmgp_dados_select['detalle_diag'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_diagnostico_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['id_consulta'] =  $this->id_consulta;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dados_select'];
           $this->SC_log_arr['fields']['cita']['0'] =  $nmgp_dados_select['cita'];
           $this->SC_log_arr['fields']['consulta']['0'] =  $nmgp_dados_select['consulta'];
           $this->SC_log_arr['fields']['control']['0'] =  $nmgp_dados_select['control'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha'];
           $this->SC_log_arr['fields']['departamento']['0'] =  $nmgp_dados_select['departamento'];
           $this->SC_log_arr['fields']['ciudad']['0'] =  $nmgp_dados_select['ciudad'];
           $this->SC_log_arr['fields']['nombre_ac']['0'] =  $nmgp_dados_select['nombre_ac'];
           $this->SC_log_arr['fields']['parentesco_ac']['0'] =  $nmgp_dados_select['parentesco_ac'];
           $this->SC_log_arr['fields']['responsable_ac']['0'] =  $nmgp_dados_select['responsable_ac'];
           $this->SC_log_arr['fields']['telefono_ac']['0'] =  $nmgp_dados_select['telefono_ac'];
           $this->SC_log_arr['fields']['codigo_consulta']['0'] =  $nmgp_dados_select['codigo_consulta'];
           $this->SC_log_arr['fields']['finalidad_consulta']['0'] =  $nmgp_dados_select['finalidad_consulta'];
           $this->SC_log_arr['fields']['causa_externa']['0'] =  $nmgp_dados_select['causa_externa'];
           $this->SC_log_arr['fields']['edad']['0'] =  $nmgp_dados_select['edad'];
           $this->SC_log_arr['fields']['motivo_consulta']['0'] =  $nmgp_dados_select['motivo_consulta'];
           $this->SC_log_arr['fields']['enf_actual']['0'] =  $nmgp_dados_select['enf_actual'];
           $this->SC_log_arr['fields']['origen_enfermedad']['0'] =  $nmgp_dados_select['origen_enfermedad'];
           $this->SC_log_arr['fields']['lab_tipo_consulta']['0'] =  $nmgp_dados_select['lab_tipo_consulta'];
           $this->SC_log_arr['fields']['lab_aptitud_especifica']['0'] =  $nmgp_dados_select['lab_aptitud_especifica'];
           $this->SC_log_arr['fields']['lab_empresa']['0'] =  $nmgp_dados_select['lab_empresa'];
           $this->SC_log_arr['fields']['lab_cargo']['0'] =  $nmgp_dados_select['lab_cargo'];
           $this->SC_log_arr['fields']['lab_paraclinicos']['0'] =  $nmgp_dados_select['lab_paraclinicos'];
           $this->SC_log_arr['fields']['temperatura']['0'] =  $nmgp_dados_select['temperatura'];
           $this->SC_log_arr['fields']['presion_sistolica']['0'] =  $nmgp_dados_select['presion_sistolica'];
           $this->SC_log_arr['fields']['presion_diastolica']['0'] =  $nmgp_dados_select['presion_diastolica'];
           $this->SC_log_arr['fields']['saturometria']['0'] =  $nmgp_dados_select['saturometria'];
           $this->SC_log_arr['fields']['frec_respiratoria']['0'] =  $nmgp_dados_select['frec_respiratoria'];
           $this->SC_log_arr['fields']['frec_cardiaca']['0'] =  $nmgp_dados_select['frec_cardiaca'];
           $this->SC_log_arr['fields']['talla']['0'] =  $nmgp_dados_select['talla'];
           $this->SC_log_arr['fields']['peso']['0'] =  $nmgp_dados_select['peso'];
           $this->SC_log_arr['fields']['imc']['0'] =  $nmgp_dados_select['imc'];
           $this->SC_log_arr['fields']['hallazgos']['0'] =  $nmgp_dados_select['hallazgos'];
           $this->SC_log_arr['fields']['sist_osteo']['0'] =  $nmgp_dados_select['sist_osteo'];
           $this->SC_log_arr['fields']['sist_neuro']['0'] =  $nmgp_dados_select['sist_neuro'];
           $this->SC_log_arr['fields']['sist_respiratorio']['0'] =  $nmgp_dados_select['sist_respiratorio'];
           $this->SC_log_arr['fields']['sist_gastro']['0'] =  $nmgp_dados_select['sist_gastro'];
           $this->SC_log_arr['fields']['sist_cardio']['0'] =  $nmgp_dados_select['sist_cardio'];
           $this->SC_log_arr['fields']['sist_endo']['0'] =  $nmgp_dados_select['sist_endo'];
           $this->SC_log_arr['fields']['sist_hema']['0'] =  $nmgp_dados_select['sist_hema'];
           $this->SC_log_arr['fields']['sist_renal']['0'] =  $nmgp_dados_select['sist_renal'];
           $this->SC_log_arr['fields']['sist_otros']['0'] =  $nmgp_dados_select['sist_otros'];
           $this->SC_log_arr['fields']['analisis']['0'] =  $nmgp_dados_select['analisis'];
           $this->SC_log_arr['fields']['recomendaciones']['0'] =  $nmgp_dados_select['recomendaciones'];
           $this->SC_log_arr['fields']['dias_incapacidad']['0'] =  $nmgp_dados_select['dias_incapacidad'];
           $this->SC_log_arr['fields']['fecha_incap']['0'] =  $nmgp_dados_select['fecha_incap'];
           $this->SC_log_arr['fields']['telemedicina']['0'] =  $nmgp_dados_select['telemedicina'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['id_portafolio']['0'] =  $nmgp_dados_select['id_portafolio'];
           $this->SC_log_arr['fields']['convenio']['0'] =  $nmgp_dados_select['convenio'];
           $this->SC_log_arr['fields']['remision']['0'] =  $nmgp_dados_select['remision'];
           $this->SC_log_arr['fields']['np_inicio_curso']['0'] =  $nmgp_dados_select['np_inicio_curso'];
           $this->SC_log_arr['fields']['np_episodios']['0'] =  $nmgp_dados_select['np_episodios'];
           $this->SC_log_arr['fields']['np_factores']['0'] =  $nmgp_dados_select['np_factores'];
           $this->SC_log_arr['fields']['np_personalidad']['0'] =  $nmgp_dados_select['np_personalidad'];
           $this->SC_log_arr['fields']['np_filosofia']['0'] =  $nmgp_dados_select['np_filosofia'];
           $this->SC_log_arr['fields']['detalle_diag']['0'] =  $nmgp_dados_select['detalle_diag'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['cita']['1'] =  $this->cita;
       $this->SC_log_arr['fields']['consulta']['1'] =  $this->consulta;
       $this->SC_log_arr['fields']['control']['1'] =  $this->control;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha;
       $this->SC_log_arr['fields']['departamento']['1'] =  $this->departamento;
       $this->SC_log_arr['fields']['ciudad']['1'] =  $this->ciudad;
       $this->SC_log_arr['fields']['nombre_ac']['1'] =  $this->nombre_ac;
       $this->SC_log_arr['fields']['parentesco_ac']['1'] =  $this->parentesco_ac;
       $this->SC_log_arr['fields']['responsable_ac']['1'] =  $this->responsable_ac;
       $this->SC_log_arr['fields']['telefono_ac']['1'] =  $this->telefono_ac;
       $this->SC_log_arr['fields']['codigo_consulta']['1'] =  $this->codigo_consulta;
       $this->SC_log_arr['fields']['finalidad_consulta']['1'] =  $this->finalidad_consulta;
       $this->SC_log_arr['fields']['causa_externa']['1'] =  $this->causa_externa;
       $this->SC_log_arr['fields']['edad']['1'] =  $this->edad;
       $this->SC_log_arr['fields']['motivo_consulta']['1'] =  $this->motivo_consulta;
       $this->SC_log_arr['fields']['enf_actual']['1'] =  $this->enf_actual;
       $this->SC_log_arr['fields']['origen_enfermedad']['1'] =  $this->origen_enfermedad;
       $this->SC_log_arr['fields']['lab_tipo_consulta']['1'] =  $this->lab_tipo_consulta;
       $this->SC_log_arr['fields']['lab_aptitud_especifica']['1'] =  $this->lab_aptitud_especifica;
       $this->SC_log_arr['fields']['lab_empresa']['1'] =  $this->lab_empresa;
       $this->SC_log_arr['fields']['lab_cargo']['1'] =  $this->lab_cargo;
       $this->SC_log_arr['fields']['lab_paraclinicos']['1'] =  $this->lab_paraclinicos;
       $this->SC_log_arr['fields']['temperatura']['1'] =  $this->temperatura;
       $this->SC_log_arr['fields']['presion_sistolica']['1'] =  $this->presion_sistolica;
       $this->SC_log_arr['fields']['presion_diastolica']['1'] =  $this->presion_diastolica;
       $this->SC_log_arr['fields']['saturometria']['1'] =  $this->saturometria;
       $this->SC_log_arr['fields']['frec_respiratoria']['1'] =  $this->frec_respiratoria;
       $this->SC_log_arr['fields']['frec_cardiaca']['1'] =  $this->frec_cardiaca;
       $this->SC_log_arr['fields']['talla']['1'] =  $this->talla;
       $this->SC_log_arr['fields']['peso']['1'] =  $this->peso;
       $this->SC_log_arr['fields']['imc']['1'] =  $this->imc;
       $this->SC_log_arr['fields']['hallazgos']['1'] =  $this->hallazgos;
       $this->SC_log_arr['fields']['sist_osteo']['1'] =  $this->sist_osteo;
       $this->SC_log_arr['fields']['sist_neuro']['1'] =  $this->sist_neuro;
       $this->SC_log_arr['fields']['sist_respiratorio']['1'] =  $this->sist_respiratorio;
       $this->SC_log_arr['fields']['sist_gastro']['1'] =  $this->sist_gastro;
       $this->SC_log_arr['fields']['sist_cardio']['1'] =  $this->sist_cardio;
       $this->SC_log_arr['fields']['sist_endo']['1'] =  $this->sist_endo;
       $this->SC_log_arr['fields']['sist_hema']['1'] =  $this->sist_hema;
       $this->SC_log_arr['fields']['sist_renal']['1'] =  $this->sist_renal;
       $this->SC_log_arr['fields']['sist_otros']['1'] =  $this->sist_otros;
       $this->SC_log_arr['fields']['analisis']['1'] =  $this->analisis;
       $this->SC_log_arr['fields']['recomendaciones']['1'] =  $this->recomendaciones;
       $this->SC_log_arr['fields']['dias_incapacidad']['1'] =  $this->dias_incapacidad;
       $this->SC_log_arr['fields']['fecha_incap']['1'] =  $this->fecha_incap;
       $this->SC_log_arr['fields']['telemedicina']['1'] =  $this->telemedicina;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['id_portafolio']['1'] =  $this->id_portafolio;
       $this->SC_log_arr['fields']['convenio']['1'] =  $this->convenio;
       $this->SC_log_arr['fields']['remision']['1'] =  $this->remision;
       $this->SC_log_arr['fields']['np_inicio_curso']['1'] =  $this->np_inicio_curso;
       $this->SC_log_arr['fields']['np_episodios']['1'] =  $this->np_episodios;
       $this->SC_log_arr['fields']['np_factores']['1'] =  $this->np_factores;
       $this->SC_log_arr['fields']['np_personalidad']['1'] =  $this->np_personalidad;
       $this->SC_log_arr['fields']['np_filosofia']['1'] =  $this->np_filosofia;
       $this->SC_log_arr['fields']['detalle_diag']['1'] =  $this->detalle_diag;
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
       $Log_labels['motivo_consulta'] =  "Motivo de Consulta";
       $Log_labels['enf_actual'] =  "Enfermedad Actual";
       $Log_labels['origen_enfermedad'] =  "Origen de la Enfermedad";
       $Log_labels['lab_tipo_consulta'] =  "Lab Tipo Consulta";
       $Log_labels['lab_aptitud_especifica'] =  "Lab Aptitud Especifica";
       $Log_labels['lab_empresa'] =  "Lab Empresa";
       $Log_labels['lab_cargo'] =  "Lab Cargo";
       $Log_labels['lab_paraclinicos'] =  "Lab Paraclinicos";
       $Log_labels['temperatura'] =  "Temperatura (°C)";
       $Log_labels['presion_sistolica'] =  "Presion Sistólica (mmHg)";
       $Log_labels['presion_diastolica'] =  "Presion Diastólica (mmHg)";
       $Log_labels['saturometria'] =  "Saturometría (%)";
       $Log_labels['frec_respiratoria'] =  "Frecuencia Respiratoria";
       $Log_labels['frec_cardiaca'] =  "Frecuencia Cardiaca";
       $Log_labels['talla'] =  "Talla (cm)";
       $Log_labels['peso'] =  "Peso (Kg)";
       $Log_labels['imc'] =  "IMC (Kg/m2)";
       $Log_labels['hallazgos'] =  "";
       $Log_labels['sist_osteo'] =  "Sistema Osteomuscular";
       $Log_labels['sist_neuro'] =  "Sistema Neurológico";
       $Log_labels['sist_respiratorio'] =  "Sistema Respiratorio";
       $Log_labels['sist_gastro'] =  "Sistema Gastrointestinal";
       $Log_labels['sist_cardio'] =  "Sistema Cardiopulmonar";
       $Log_labels['sist_endo'] =  "Sistema Endocrino";
       $Log_labels['sist_hema'] =  "Sistema Hematológico";
       $Log_labels['sist_renal'] =  "Sistema Renal";
       $Log_labels['sist_otros'] =  "Otros Sistemas";
       $Log_labels['analisis'] =  "Analisis y Concepto";
       $Log_labels['recomendaciones'] =  "Recomendaciones";
       $Log_labels['dias_incapacidad'] =  "Dias Incapacidad";
       $Log_labels['fecha_incap'] =  "Fecha Incap";
       $Log_labels['telemedicina'] =  "Telemedicina";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['id_portafolio'] =  "Id Portafolio";
       $Log_labels['convenio'] =  "Convenio";
       $Log_labels['remision'] =  "Remision";
       $Log_labels['np_inicio_curso'] =  "Inicio y Curso (síntomas):";
       $Log_labels['np_episodios'] =  "Episodios previos (inicio y curso síntomas):";
       $Log_labels['np_factores'] =  "Factores desencadenantes del problema Actual (agravantes y repercusión en su vida social, riesgos para sí o los demás):";
       $Log_labels['np_personalidad'] =  "¿Cómo podría describir su personalidad?";
       $Log_labels['np_filosofia'] =  "¿Cuál es su filosofía de vida?";
       $Log_labels['detalle_diag'] =  "detalle_diag";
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function INSERTA_DETALLE()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$insert_table  = 'gs_diagnostico';      
$insert_fields = array(   
     'consulta' => "'$this->consulta'",
     'control' => "'$this->control'",
	 'id_codcie10' => "'$this->enf_cie10'",
	 'tipo_diagnostico' => "'$this->tipo_diagnostico'",
	 'comentarios' => "'$this->comentarios'",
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
                gs_form_consulta_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function cod_cie10_onChange()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_cod_cie10 = $this->cod_cie10;
$original_enf_cie10 = $this->enf_cie10;

 
      $nm_select = "SELECT id_cie10 FROM gs_list_cie10 WHERE cod4 = '$this->cod_cie10'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_desc = array();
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
                      $this->ds_desc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_desc = false;
          $this->ds_desc_erro = $this->Db->ErrorMsg();
      } 
;
$this->enf_cie10  = $this->ds_desc[0][0];

$modificado_cod_cie10 = $this->cod_cie10;
$modificado_enf_cie10 = $this->enf_cie10;
$this->nm_formatar_campos('cod_cie10', 'enf_cie10');
if ($original_cod_cie10 !== $modificado_cod_cie10 || isset($this->nmgp_cmp_readonly['cod_cie10']) || (isset($bFlagRead_cod_cie10) && $bFlagRead_cod_cie10))
{
    $this->ajax_return_values_cod_cie10(true);
}
if ($original_enf_cie10 !== $modificado_enf_cie10 || isset($this->nmgp_cmp_readonly['enf_cie10']) || (isset($bFlagRead_enf_cie10) && $bFlagRead_enf_cie10))
{
    $this->ajax_return_values_enf_cie10(true);
}
$this->NM_ajax_info['event_field'] = 'cod';
gs_form_consulta_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function enf_cie10_onChange()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_enf_cie10 = $this->enf_cie10;
$original_cod_cie10 = $this->cod_cie10;

 
      $nm_select = "SELECT cod4 FROM gs_list_cie10 WHERE id_cie10 = $this->enf_cie10 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cod = array();
     if ($this->enf_cie10 != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cod[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cod = false;
          $this->ds_cod_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->cod_cie10  = $this->ds_cod[0][0];


$modificado_enf_cie10 = $this->enf_cie10;
$modificado_cod_cie10 = $this->cod_cie10;
$this->nm_formatar_campos('enf_cie10', 'cod_cie10');
if ($original_enf_cie10 !== $modificado_enf_cie10 || isset($this->nmgp_cmp_readonly['enf_cie10']) || (isset($bFlagRead_enf_cie10) && $bFlagRead_enf_cie10))
{
    $this->ajax_return_values_enf_cie10(true);
}
if ($original_cod_cie10 !== $modificado_cod_cie10 || isset($this->nmgp_cmp_readonly['cod_cie10']) || (isset($bFlagRead_cod_cie10) && $bFlagRead_cod_cie10))
{
    $this->ajax_return_values_cod_cie10(true);
}
$this->NM_ajax_info['event_field'] = 'enf';
gs_form_consulta_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function peso_onChange()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_talla = $this->talla;
$original_imc = $this->imc;
$original_peso = $this->peso;

if($this->talla  !=0)
	$this->imc  = $this->peso /(($this->talla /100)*($this->talla /100));


$modificado_talla = $this->talla;
$modificado_imc = $this->imc;
$modificado_peso = $this->peso;
$this->nm_formatar_campos('talla', 'imc', 'peso');
if ($original_talla !== $modificado_talla || isset($this->nmgp_cmp_readonly['talla']) || (isset($bFlagRead_talla) && $bFlagRead_talla))
{
    $this->ajax_return_values_talla(true);
}
if ($original_imc !== $modificado_imc || isset($this->nmgp_cmp_readonly['imc']) || (isset($bFlagRead_imc) && $bFlagRead_imc))
{
    $this->ajax_return_values_imc(true);
}
if ($original_peso !== $modificado_peso || isset($this->nmgp_cmp_readonly['peso']) || (isset($bFlagRead_peso) && $bFlagRead_peso))
{
    $this->ajax_return_values_peso(true);
}
$this->NM_ajax_info['event_field'] = 'peso';
gs_form_consulta_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function plantilla_onClick()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_plantilla = $this->plantilla;
$original_hallazgos = $this->hallazgos;

 
      $nm_select = "SELECT plantilla FROM gs_plantillas WHERE id_template = $this->plantilla "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsplantilla = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsplantilla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsplantilla = false;
          $this->dsplantilla_erro = $this->Db->ErrorMsg();
      } 
;
$template = $this->dsplantilla[0][0];
if(empty($this->hallazgos ))
	$this->hallazgos = $template;
else
	$this->hallazgos = $this->hallazgos ."\r".$template;

$this->plantilla  = 0;

$modificado_plantilla = $this->plantilla;
$modificado_hallazgos = $this->hallazgos;
$this->nm_formatar_campos('plantilla', 'hallazgos');
if ($original_plantilla !== $modificado_plantilla || isset($this->nmgp_cmp_readonly['plantilla']) || (isset($bFlagRead_plantilla) && $bFlagRead_plantilla))
{
    $this->ajax_return_values_plantilla(true);
}
if ($original_hallazgos !== $modificado_hallazgos || isset($this->nmgp_cmp_readonly['hallazgos']) || (isset($bFlagRead_hallazgos) && $bFlagRead_hallazgos))
{
    $this->ajax_return_values_hallazgos(true);
}
$this->NM_ajax_info['event_field'] = 'plantilla';
gs_form_consulta_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function talla_onChange()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_talla = $this->talla;
$original_imc = $this->imc;
$original_peso = $this->peso;

if($this->talla  !=0)
	$this->imc  = $this->peso /(($this->talla /100)*($this->talla /100));

$modificado_talla = $this->talla;
$modificado_imc = $this->imc;
$modificado_peso = $this->peso;
$this->nm_formatar_campos('talla', 'imc', 'peso');
if ($original_talla !== $modificado_talla || isset($this->nmgp_cmp_readonly['talla']) || (isset($bFlagRead_talla) && $bFlagRead_talla))
{
    $this->ajax_return_values_talla(true);
}
if ($original_imc !== $modificado_imc || isset($this->nmgp_cmp_readonly['imc']) || (isset($bFlagRead_imc) && $bFlagRead_imc))
{
    $this->ajax_return_values_imc(true);
}
if ($original_peso !== $modificado_peso || isset($this->nmgp_cmp_readonly['peso']) || (isset($bFlagRead_peso) && $bFlagRead_peso))
{
    $this->ajax_return_values_peso(true);
}
$this->NM_ajax_info['event_field'] = 'talla';
gs_form_consulta_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function scajaxbutton_boton_diag_onClick()
{
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
$original_cod_cie10 = $this->cod_cie10;
$original_enf_cie10 = $this->enf_cie10;
$original_tipo_diagnostico = $this->tipo_diagnostico;
$original_comentarios = $this->comentarios;

$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro']='off';

$params= array(
	'title' => 'Diagnósticos',
	'position' => 'center',
	'type' => 'error',
	'confirmButtonText' => 'OK',
);

if(empty($this->cod_cie10 ) or empty($this->enf_cie10 ))
{
	$this->nm_mens_alert[] = "Debe seleccionar un diagnóstico!"; $this->nm_params_alert[] = $params; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Debe seleccionar un diagnóstico!", $params); }}
elseif(empty($this->tipo_diagnostico ))
{
	$this->nm_mens_alert[] = "Debe seleccionar un tipo diagnóstico!"; $this->nm_params_alert[] = $params; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Debe seleccionar un tipo diagnóstico!", $params); }}
else
{
	$this->INSERTA_DETALLE();
	$this->sc_ajax_javascript('REFRESH_DETALLE');
	$this->cod_cie10 = '';
	$this->enf_cie10 = '';
	$this->tipo_diagnostico = '';
	$this->comentarios = '';
}



$modificado_cod_cie10 = $this->cod_cie10;
$modificado_enf_cie10 = $this->enf_cie10;
$modificado_tipo_diagnostico = $this->tipo_diagnostico;
$modificado_comentarios = $this->comentarios;
$this->nm_formatar_campos('cod_cie10', 'enf_cie10', 'tipo_diagnostico', 'comentarios');
if ($original_cod_cie10 !== $modificado_cod_cie10 || isset($this->nmgp_cmp_readonly['cod_cie10']) || (isset($bFlagRead_cod_cie10) && $bFlagRead_cod_cie10))
{
    $this->ajax_return_values_cod_cie10(true);
}
if ($original_enf_cie10 !== $modificado_enf_cie10 || isset($this->nmgp_cmp_readonly['enf_cie10']) || (isset($bFlagRead_enf_cie10) && $bFlagRead_enf_cie10))
{
    $this->ajax_return_values_enf_cie10(true);
}
if ($original_tipo_diagnostico !== $modificado_tipo_diagnostico || isset($this->nmgp_cmp_readonly['tipo_diagnostico']) || (isset($bFlagRead_tipo_diagnostico) && $bFlagRead_tipo_diagnostico))
{
    $this->ajax_return_values_tipo_diagnostico(true);
}
if ($original_comentarios !== $modificado_comentarios || isset($this->nmgp_cmp_readonly['comentarios']) || (isset($bFlagRead_comentarios) && $bFlagRead_comentarios))
{
    $this->ajax_return_values_comentarios(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_form_consulta_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['gs_form_consulta_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_form_consulta_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("gs_form_consulta_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_consulta", "cita", "consulta", "control", "departamento", "ciudad", "nombre_ac", "parentesco_ac", "responsable_ac", "telefono_ac", "codigo_consulta", "finalidad_consulta", "causa_externa", "edad", "motivo_consulta", "enf_actual", "origen_enfermedad", "lab_tipo_consulta", "lab_aptitud_especifica", "lab_empresa", "lab_cargo", "temperatura", "presion_sistolica", "presion_diastolica", "saturometria", "frec_respiratoria", "frec_cardiaca", "talla", "peso", "imc", "observaciones", "sist_osteo", "sist_neuro", "sist_respiratorio", "sist_gastro", "sist_cardio", "sist_endo", "sist_hema", "sist_renal", "sist_otros", "dias_incapacidad", "telemedicina", "estado"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['csrf_token'];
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

   function Form_lookup_copia_motivo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Grabar en la primera consulta?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_origen_enfermedad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_origen, origen  FROM gs_list_origenenfermedad  ORDER BY id_origen";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'][] = $rs->fields[0];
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
   function Form_lookup_copia_origen()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Grabar en la primera consulta?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_plantilla()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 1 ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'][] = $rs->fields[0];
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
   function Form_lookup_tipo_diagnostico()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipodiagnostico, tipo  FROM gs_list_tipodiagnostico  ORDER BY id_tipodiagnostico";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'][] = $rs->fields[0];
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
   function Form_lookup_copia_diagnostico()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Grabar en la primera consulta?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              gs_form_consulta_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "finalidad_consulta", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "causa_externa", $arg_search, $data_search);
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
              $data_lookup = $this->SC_lookup_origen_enfermedad($arg_search, $data_search);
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
              $this->SC_monta_condicao($comando, "lab_empresa", $arg_search, str_replace(",", ".", $data_search));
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
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter_form'] . " and (consulta = " . $_SESSION['var_consulta'] . " AND control = " . $_SESSION['var_control'] . ") and (" . $comando . ")";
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
      $qt_geral_reg_gs_form_consulta_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] = $qt_geral_reg_gs_form_consulta_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_consulta_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_consulta_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_consulta";$nm_numeric[] = "cita";$nm_numeric[] = "consulta";$nm_numeric[] = "control";$nm_numeric[] = "departamento";$nm_numeric[] = "ciudad";$nm_numeric[] = "responsable_ac";$nm_numeric[] = "origen_enfermedad";$nm_numeric[] = "lab_empresa";$nm_numeric[] = "temperatura";$nm_numeric[] = "presion_sistolica";$nm_numeric[] = "presion_diastolica";$nm_numeric[] = "saturometria";$nm_numeric[] = "frec_respiratoria";$nm_numeric[] = "frec_cardiaca";$nm_numeric[] = "talla";$nm_numeric[] = "peso";$nm_numeric[] = "imc";$nm_numeric[] = "dias_incapacidad";$nm_numeric[] = "telemedicina";$nm_numeric[] = "estado";$nm_numeric[] = "id_portafolio";$nm_numeric[] = "convenio";$nm_numeric[] = "remision";$nm_numeric[] = "";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['decimal_db'] == ".")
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['SC_sep_date1'];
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
   function SC_lookup_origen_enfermedad($condicao, $campo)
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
       $nmgp_saida_form = "gs_form_consulta_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_form_consulta_mob_fim.php";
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
       gs_form_consulta_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']);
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

<?php
//
class form_gestion_contratos_mob_apl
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
   var $id;
   var $numero_contrato;
   var $fecha_asignacion;
   var $fecha_inicio;
   var $fecha_final;
   var $presupuesto_asignado;
   var $contratante;
   var $gestor_contrato;
   var $gestor_contrato_1;
   var $tiempo_meses;
   var $objeto;
   var $interventor;
   var $interventor_1;
   var $admin;
   var $aiu;
   var $aiu_1;
   var $estado;
   var $estado_1;
   var $imprevistos;
   var $observa;
   var $titulo;
   var $renovacion;
   var $renovacion_1;
   var $retegarantias;
   var $tipo_contrato;
   var $tipo_contrato_1;
   var $utilidad;
   var $val_iva;
   var $usuario;
   var $periodicidad_pago;
   var $periodicidad_pago_1;
   var $vlr_pago_periodico;
   var $sede;
   var $sede_1;
   var $tiempo_entrega_mat;
   var $valor_facturado;
   var $crea_req;
   var $crea_req_1;
   var $crea_ods;
   var $crea_ods_1;
   var $personal_compras;
   var $personal_compras_1;
   var $autoriza_rq;
   var $autoriza_rq_1;
   var $aprobadores_rq;
   var $aprobadores_rq_1;
   var $activar;
   var $activar_1;
   var $personal_solicitudes;
   var $personal_solicitudes_1;
   var $item_pago_periodico;
   var $codeudor;
   var $documento;
   var $documento_scfile_name;
   var $documento_ul_name;
   var $documento_ul_type;
   var $documento_limpa;
   var $documento_salva;
   var $otro_si;
   var $poli;
   var $servici;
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
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['activar']))
          {
              $this->activar = $this->NM_ajax_info['param']['activar'];
          }
          if (isset($this->NM_ajax_info['param']['admin']))
          {
              $this->admin = $this->NM_ajax_info['param']['admin'];
          }
          if (isset($this->NM_ajax_info['param']['aprobadores_rq']))
          {
              $this->aprobadores_rq = $this->NM_ajax_info['param']['aprobadores_rq'];
          }
          if (isset($this->NM_ajax_info['param']['autoriza_rq']))
          {
              $this->autoriza_rq = $this->NM_ajax_info['param']['autoriza_rq'];
          }
          if (isset($this->NM_ajax_info['param']['contratante']))
          {
              $this->contratante = $this->NM_ajax_info['param']['contratante'];
          }
          if (isset($this->NM_ajax_info['param']['crea_ods']))
          {
              $this->crea_ods = $this->NM_ajax_info['param']['crea_ods'];
          }
          if (isset($this->NM_ajax_info['param']['crea_req']))
          {
              $this->crea_req = $this->NM_ajax_info['param']['crea_req'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_asignacion']))
          {
              $this->fecha_asignacion = $this->NM_ajax_info['param']['fecha_asignacion'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_final']))
          {
              $this->fecha_final = $this->NM_ajax_info['param']['fecha_final'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_inicio']))
          {
              $this->fecha_inicio = $this->NM_ajax_info['param']['fecha_inicio'];
          }
          if (isset($this->NM_ajax_info['param']['gestor_contrato']))
          {
              $this->gestor_contrato = $this->NM_ajax_info['param']['gestor_contrato'];
          }
          if (isset($this->NM_ajax_info['param']['id']))
          {
              $this->id = $this->NM_ajax_info['param']['id'];
          }
          if (isset($this->NM_ajax_info['param']['imprevistos']))
          {
              $this->imprevistos = $this->NM_ajax_info['param']['imprevistos'];
          }
          if (isset($this->NM_ajax_info['param']['item_pago_periodico']))
          {
              $this->item_pago_periodico = $this->NM_ajax_info['param']['item_pago_periodico'];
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
          if (isset($this->NM_ajax_info['param']['numero_contrato']))
          {
              $this->numero_contrato = $this->NM_ajax_info['param']['numero_contrato'];
          }
          if (isset($this->NM_ajax_info['param']['objeto']))
          {
              $this->objeto = $this->NM_ajax_info['param']['objeto'];
          }
          if (isset($this->NM_ajax_info['param']['observa']))
          {
              $this->observa = $this->NM_ajax_info['param']['observa'];
          }
          if (isset($this->NM_ajax_info['param']['otro_si']))
          {
              $this->otro_si = $this->NM_ajax_info['param']['otro_si'];
          }
          if (isset($this->NM_ajax_info['param']['periodicidad_pago']))
          {
              $this->periodicidad_pago = $this->NM_ajax_info['param']['periodicidad_pago'];
          }
          if (isset($this->NM_ajax_info['param']['personal_compras']))
          {
              $this->personal_compras = $this->NM_ajax_info['param']['personal_compras'];
          }
          if (isset($this->NM_ajax_info['param']['personal_solicitudes']))
          {
              $this->personal_solicitudes = $this->NM_ajax_info['param']['personal_solicitudes'];
          }
          if (isset($this->NM_ajax_info['param']['poli']))
          {
              $this->poli = $this->NM_ajax_info['param']['poli'];
          }
          if (isset($this->NM_ajax_info['param']['presupuesto_asignado']))
          {
              $this->presupuesto_asignado = $this->NM_ajax_info['param']['presupuesto_asignado'];
          }
          if (isset($this->NM_ajax_info['param']['retegarantias']))
          {
              $this->retegarantias = $this->NM_ajax_info['param']['retegarantias'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sede']))
          {
              $this->sede = $this->NM_ajax_info['param']['sede'];
          }
          if (isset($this->NM_ajax_info['param']['servici']))
          {
              $this->servici = $this->NM_ajax_info['param']['servici'];
          }
          if (isset($this->NM_ajax_info['param']['tiempo_entrega_mat']))
          {
              $this->tiempo_entrega_mat = $this->NM_ajax_info['param']['tiempo_entrega_mat'];
          }
          if (isset($this->NM_ajax_info['param']['tiempo_meses']))
          {
              $this->tiempo_meses = $this->NM_ajax_info['param']['tiempo_meses'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_contrato']))
          {
              $this->tipo_contrato = $this->NM_ajax_info['param']['tipo_contrato'];
          }
          if (isset($this->NM_ajax_info['param']['titulo']))
          {
              $this->titulo = $this->NM_ajax_info['param']['titulo'];
          }
          if (isset($this->NM_ajax_info['param']['utilidad']))
          {
              $this->utilidad = $this->NM_ajax_info['param']['utilidad'];
          }
          if (isset($this->NM_ajax_info['param']['val_iva']))
          {
              $this->val_iva = $this->NM_ajax_info['param']['val_iva'];
          }
          if (isset($this->NM_ajax_info['param']['valor_facturado']))
          {
              $this->valor_facturado = $this->NM_ajax_info['param']['valor_facturado'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_pago_periodico']))
          {
              $this->vlr_pago_periodico = $this->NM_ajax_info['param']['vlr_pago_periodico'];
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
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['embutida_parms']);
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
                 nm_limpa_str_form_gestion_contratos_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_gestion_contratos_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

$_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_gestion_contratos_mob']['upload_field_info']['documento'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_gestion_contratos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf:doc|docx|excel|png|jpg)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_gestion_contratos_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_gestion_contratos_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gestion_contratos_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gestion_contratos_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_gestion_contratos_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gestion_contratos_mob']['label'] = "Gestión Contratos";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_gestion_contratos_mob")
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


      $this->arr_buttons['importar']['hint']             = "";
      $this->arr_buttons['importar']['type']             = "button";
      $this->arr_buttons['importar']['value']            = "Importar";
      $this->arr_buttons['importar']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['importar']['display_position'] = "text_right";
      $this->arr_buttons['importar']['style']            = "icons";
      $this->arr_buttons['importar']['image']            = "";
      $this->arr_buttons['importar']['has_fa']            = "true";
      $this->arr_buttons['importar']['fontawesomeicon']            = "fas fa-cloud-upload-alt";


      $_SESSION['scriptcase']['error_icon']['form_gestion_contratos_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_gestion_contratos_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "off";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "off";
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      $this->nmgp_botoes['importar'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gestion_contratos_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_gestion_contratos_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_gestion_contratos_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form'];
          if (!isset($this->id)){$this->id = $this->nmgp_dados_form['id'];} 
          if (!isset($this->interventor)){$this->interventor = $this->nmgp_dados_form['interventor'];} 
          if (!isset($this->aiu)){$this->aiu = $this->nmgp_dados_form['aiu'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->renovacion)){$this->renovacion = $this->nmgp_dados_form['renovacion'];} 
          if (!isset($this->usuario)){$this->usuario = $this->nmgp_dados_form['usuario'];} 
          if (!isset($this->codeudor)){$this->codeudor = $this->nmgp_dados_form['codeudor'];} 
          if (!isset($this->documento)){$this->documento = $this->nmgp_dados_form['documento'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_gestion_contratos_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_gestion_contratos/form_gestion_contratos_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_gestion_contratos_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_gestion_contratos_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_gestion_contratos_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_gestion_contratos/form_gestion_contratos_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_gestion_contratos_mob_erro.class.php"); 
      }
      $this->Erro      = new form_gestion_contratos_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao']))
         { 
             if ($this->id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_gestion_contratos_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['importar'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['importar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['botoes']['importar'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_gestion_polizas_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_gestion_polizas_mob') . "/form_gestion_polizas_mob_apl.php");
          $this->form_gestion_polizas_mob = new form_gestion_polizas_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_servic_produc_contrato_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_servic_produc_contrato_mob') . "/form_servic_produc_contrato_mob_apl.php");
          $this->form_servic_produc_contrato_mob = new form_servic_produc_contrato_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_gestion_otro_si_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_gestion_otro_si_mob') . "/form_gestion_otro_si_mob_apl.php");
          $this->form_gestion_otro_si_mob = new form_gestion_otro_si_mob_apl;
      }
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (isset($this->numero_contrato)) { $this->nm_limpa_alfa($this->numero_contrato); }
      if (isset($this->presupuesto_asignado)) { $this->nm_limpa_alfa($this->presupuesto_asignado); }
      if (isset($this->contratante)) { $this->nm_limpa_alfa($this->contratante); }
      if (isset($this->gestor_contrato)) { $this->nm_limpa_alfa($this->gestor_contrato); }
      if (isset($this->tiempo_meses)) { $this->nm_limpa_alfa($this->tiempo_meses); }
      if (isset($this->objeto)) { $this->nm_limpa_alfa($this->objeto); }
      if (isset($this->admin)) { $this->nm_limpa_alfa($this->admin); }
      if (isset($this->imprevistos)) { $this->nm_limpa_alfa($this->imprevistos); }
      if (isset($this->observa)) { $this->nm_limpa_alfa($this->observa); }
      if (isset($this->titulo)) { $this->nm_limpa_alfa($this->titulo); }
      if (isset($this->retegarantias)) { $this->nm_limpa_alfa($this->retegarantias); }
      if (isset($this->tipo_contrato)) { $this->nm_limpa_alfa($this->tipo_contrato); }
      if (isset($this->utilidad)) { $this->nm_limpa_alfa($this->utilidad); }
      if (isset($this->val_iva)) { $this->nm_limpa_alfa($this->val_iva); }
      if (isset($this->periodicidad_pago)) { $this->nm_limpa_alfa($this->periodicidad_pago); }
      if (isset($this->vlr_pago_periodico)) { $this->nm_limpa_alfa($this->vlr_pago_periodico); }
      if (isset($this->sede)) { $this->nm_limpa_alfa($this->sede); }
      if (isset($this->tiempo_entrega_mat)) { $this->nm_limpa_alfa($this->tiempo_entrega_mat); }
      if (isset($this->valor_facturado)) { $this->nm_limpa_alfa($this->valor_facturado); }
      if (isset($this->crea_req)) { $this->nm_limpa_alfa($this->crea_req); }
      if (isset($this->crea_ods)) { $this->nm_limpa_alfa($this->crea_ods); }
      if (isset($this->personal_compras)) { $this->nm_limpa_alfa($this->personal_compras); }
      if (isset($this->autoriza_rq)) { $this->nm_limpa_alfa($this->autoriza_rq); }
      if (isset($this->aprobadores_rq)) { $this->nm_limpa_alfa($this->aprobadores_rq); }
      if (isset($this->activar)) { $this->nm_limpa_alfa($this->activar); }
      if (isset($this->personal_solicitudes)) { $this->nm_limpa_alfa($this->personal_solicitudes); }
      if (isset($this->item_pago_periodico)) { $this->nm_limpa_alfa($this->item_pago_periodico); }
      if (isset($this->otro_si)) { $this->nm_limpa_alfa($this->otro_si); }
      if (isset($this->poli)) { $this->nm_limpa_alfa($this->poli); }
      if (isset($this->servici)) { $this->nm_limpa_alfa($this->servici); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_asignacion
      $this->field_config['fecha_asignacion']                 = array();
      $this->field_config['fecha_asignacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_asignacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_asignacion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_asignacion');
      //-- contratante
      $this->field_config['contratante']               = array();
      $this->field_config['contratante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['contratante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['contratante']['symbol_dec'] = '';
      $this->field_config['contratante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['contratante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_facturado
      $this->field_config['valor_facturado']               = array();
      $this->field_config['valor_facturado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_facturado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_facturado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_facturado']['symbol_mon'] = '';
      $this->field_config['valor_facturado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_facturado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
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
      //-- presupuesto_asignado
      $this->field_config['presupuesto_asignado']               = array();
      $this->field_config['presupuesto_asignado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['presupuesto_asignado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['presupuesto_asignado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['presupuesto_asignado']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['presupuesto_asignado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['presupuesto_asignado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_pago_periodico
      $this->field_config['vlr_pago_periodico']               = array();
      $this->field_config['vlr_pago_periodico']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_pago_periodico']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_pago_periodico']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_pago_periodico']['symbol_mon'] = '';
      $this->field_config['vlr_pago_periodico']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_pago_periodico']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- item_pago_periodico
      $this->field_config['item_pago_periodico']               = array();
      $this->field_config['item_pago_periodico']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['item_pago_periodico']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['item_pago_periodico']['symbol_dec'] = '';
      $this->field_config['item_pago_periodico']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['item_pago_periodico']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tiempo_entrega_mat
      $this->field_config['tiempo_entrega_mat']               = array();
      $this->field_config['tiempo_entrega_mat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tiempo_entrega_mat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tiempo_entrega_mat']['symbol_dec'] = '';
      $this->field_config['tiempo_entrega_mat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tiempo_entrega_mat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- val_iva
      $this->field_config['val_iva']               = array();
      $this->field_config['val_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['val_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['val_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['val_iva']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['val_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- admin
      $this->field_config['admin']               = array();
      $this->field_config['admin']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['admin']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['admin']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['admin']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['admin']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- imprevistos
      $this->field_config['imprevistos']               = array();
      $this->field_config['imprevistos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['imprevistos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['imprevistos']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['imprevistos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['imprevistos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- utilidad
      $this->field_config['utilidad']               = array();
      $this->field_config['utilidad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['utilidad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['utilidad']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['utilidad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['utilidad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- retegarantias
      $this->field_config['retegarantias']               = array();
      $this->field_config['retegarantias']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['retegarantias']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['retegarantias']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['retegarantias']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['retegarantias']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tiempo_meses
      $this->field_config['tiempo_meses']               = array();
      $this->field_config['tiempo_meses']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tiempo_meses']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tiempo_meses']['symbol_dec'] = '';
      $this->field_config['tiempo_meses']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tiempo_meses']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id
      $this->field_config['id']               = array();
      $this->field_config['id']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id']['symbol_dec'] = '';
      $this->field_config['id']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha_asignacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_asignacion');
          }
          if ('validate_numero_contrato' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_contrato');
          }
          if ('validate_tipo_contrato' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_contrato');
          }
          if ('validate_contratante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'contratante');
          }
          if ('validate_sede' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sede');
          }
          if ('validate_gestor_contrato' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'gestor_contrato');
          }
          if ('validate_valor_facturado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_facturado');
          }
          if ('validate_titulo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'titulo');
          }
          if ('validate_activar' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'activar');
          }
          if ('validate_objeto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'objeto');
          }
          if ('validate_fecha_inicio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_inicio');
          }
          if ('validate_fecha_final' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_final');
          }
          if ('validate_presupuesto_asignado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'presupuesto_asignado');
          }
          if ('validate_vlr_pago_periodico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_pago_periodico');
          }
          if ('validate_periodicidad_pago' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'periodicidad_pago');
          }
          if ('validate_item_pago_periodico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'item_pago_periodico');
          }
          if ('validate_observa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observa');
          }
          if ('validate_tiempo_entrega_mat' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempo_entrega_mat');
          }
          if ('validate_val_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'val_iva');
          }
          if ('validate_admin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'admin');
          }
          if ('validate_imprevistos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'imprevistos');
          }
          if ('validate_utilidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'utilidad');
          }
          if ('validate_retegarantias' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'retegarantias');
          }
          if ('validate_tiempo_meses' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempo_meses');
          }
          if ('validate_personal_solicitudes' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'personal_solicitudes');
          }
          if ('validate_crea_ods' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'crea_ods');
          }
          if ('validate_crea_req' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'crea_req');
          }
          if ('validate_aprobadores_rq' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'aprobadores_rq');
          }
          if ('validate_autoriza_rq' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'autoriza_rq');
          }
          if ('validate_personal_compras' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'personal_compras');
          }
          if ('validate_poli' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'poli');
          }
          if ('validate_servici' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'servici');
          }
          if ('validate_otro_si' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otro_si');
          }
          form_gestion_contratos_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_contratante' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->contratante = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->contratante = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("contratante");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE identificacion + '  ' + razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, '  ' , razon_social) FROM clientes WHERE concat(identificacion, '  ' , razon_social) LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&'  '&razon_social FROM clientes WHERE identificacion&'  '&razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE identificacion||'  '||razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE identificacion + '  ' + razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE identificacion||'  '||razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE identificacion||'  '||razon_social LIKE '%" . substr($this->Db->qstr($this->contratante), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'][] = $rs->fields[0];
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
          if ('autocomp_item_pago_periodico' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->item_pago_periodico = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->item_pago_periodico = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("item_pago_periodico");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE referencia_anter + nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, nombre) FROM articulo WHERE concat(referencia_anter, nombre) LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&nombre FROM articulo WHERE referencia_anter&nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE referencia_anter||nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE referencia_anter + nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE referencia_anter||nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE referencia_anter||nombre LIKE '%" . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'][] = $rs->fields[0];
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
          form_gestion_contratos_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->aiu))
          {
              $x = 0; 
              $this->aiu_1 = $this->aiu;
              $this->aiu = ""; 
              if ($this->aiu_1 != "") 
              { 
                  foreach ($this->aiu_1 as $dados_aiu_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->aiu .= ";";
                      } 
                      $this->aiu .= $dados_aiu_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->renovacion))
          {
              $x = 0; 
              $this->renovacion_1 = $this->renovacion;
              $this->renovacion = ""; 
              if ($this->renovacion_1 != "") 
              { 
                  foreach ($this->renovacion_1 as $dados_renovacion_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->renovacion .= ";";
                      } 
                      $this->renovacion .= $dados_renovacion_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->activar))
          {
              $x = 0; 
              $this->activar_1 = $this->activar;
              $this->activar = ""; 
              if ($this->activar_1 != "") 
              { 
                  foreach ($this->activar_1 as $dados_activar_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->activar .= ";";
                      } 
                      $this->activar .= $dados_activar_1;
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
              form_gestion_contratos_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_gestion_contratos_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_gestion_contratos_mob_pack_ajax_response();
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
          form_gestion_contratos_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_gestion_contratos_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Gestión Contratos") ?></TITLE>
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
<form name="Fdown" method="get" action="form_gestion_contratos_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_gestion_contratos_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_gestion_contratos_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_gestion_contratos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_gestion_contratos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_gestion_contratos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_gestion_contratos_mob_pack_ajax_response();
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
           case 'fecha_asignacion':
               return "Fecha Creación";
               break;
           case 'numero_contrato':
               return "Codigo";
               break;
           case 'tipo_contrato':
               return "Tipo Contrato";
               break;
           case 'contratante':
               return "Cliente";
               break;
           case 'sede':
               return "Sede";
               break;
           case 'gestor_contrato':
               return "Administrador del contrato";
               break;
           case 'valor_facturado':
               return "Valor Facturado";
               break;
           case 'titulo':
               return "Titulo";
               break;
           case 'activar':
               return "Desactivar Contrato";
               break;
           case 'objeto':
               return "Objeto";
               break;
           case 'fecha_inicio':
               return "Fecha Inicio";
               break;
           case 'fecha_final':
               return "Fecha Final";
               break;
           case 'presupuesto_asignado':
               return "Monto del Contrato";
               break;
           case 'vlr_pago_periodico':
               return "Valor pago periodico";
               break;
           case 'periodicidad_pago':
               return "Periodicidad de pago";
               break;
           case 'item_pago_periodico':
               return "Item Pago Periodico";
               break;
           case 'observa':
               return "Observación";
               break;
           case 'tiempo_entrega_mat':
               return "Tiempo para entrega de materiales (días)";
               break;
           case 'val_iva':
               return "I.V.A (%)";
               break;
           case 'admin':
               return "Administración (%)";
               break;
           case 'imprevistos':
               return "Imprevistos (%)";
               break;
           case 'utilidad':
               return "Utilidad (%)";
               break;
           case 'retegarantias':
               return "Retegarantias (%)";
               break;
           case 'tiempo_meses':
               return "Tiempo Meses";
               break;
           case 'personal_solicitudes':
               return "Personal Encargado para solicitar materiales";
               break;
           case 'crea_ods':
               return "Autorizado para crear ordenes de servicio";
               break;
           case 'crea_req':
               return "Personal encargado de crear requisiciones";
               break;
           case 'aprobadores_rq':
               return "Personal autorizado para aprobar requisiciones";
               break;
           case 'autoriza_rq':
               return "Personal autorizado para requisiciones";
               break;
           case 'personal_compras':
               return "Personal  encargado para realizar compras";
               break;
           case 'poli':
               return "poliz";
               break;
           case 'servici':
               return "servici";
               break;
           case 'otro_si':
               return "";
               break;
           case 'id':
               return "Id";
               break;
           case 'interventor':
               return "Empresa contratista";
               break;
           case 'aiu':
               return "AIU";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'renovacion':
               return "Renovación automática";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'codeudor':
               return "codeudor";
               break;
           case 'documento':
               return "Documentos";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_gestion_contratos_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_gestion_contratos_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_gestion_contratos_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_gestion_contratos_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha_asignacion' == $filtro)
        $this->ValidateField_fecha_asignacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_contrato' == $filtro)
        $this->ValidateField_numero_contrato($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_contrato' == $filtro)
        $this->ValidateField_tipo_contrato($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'contratante' == $filtro)
        $this->ValidateField_contratante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sede' == $filtro)
        $this->ValidateField_sede($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'gestor_contrato' == $filtro)
        $this->ValidateField_gestor_contrato($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_facturado' == $filtro)
        $this->ValidateField_valor_facturado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'titulo' == $filtro)
        $this->ValidateField_titulo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'activar' == $filtro)
        $this->ValidateField_activar($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'objeto' == $filtro)
        $this->ValidateField_objeto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_inicio' == $filtro)
        $this->ValidateField_fecha_inicio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_final' == $filtro)
        $this->ValidateField_fecha_final($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'presupuesto_asignado' == $filtro)
        $this->ValidateField_presupuesto_asignado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_pago_periodico' == $filtro)
        $this->ValidateField_vlr_pago_periodico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'periodicidad_pago' == $filtro)
        $this->ValidateField_periodicidad_pago($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'item_pago_periodico' == $filtro)
        $this->ValidateField_item_pago_periodico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observa' == $filtro)
        $this->ValidateField_observa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempo_entrega_mat' == $filtro)
        $this->ValidateField_tiempo_entrega_mat($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'val_iva' == $filtro)
        $this->ValidateField_val_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'admin' == $filtro)
        $this->ValidateField_admin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'imprevistos' == $filtro)
        $this->ValidateField_imprevistos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'utilidad' == $filtro)
        $this->ValidateField_utilidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'retegarantias' == $filtro)
        $this->ValidateField_retegarantias($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempo_meses' == $filtro)
        $this->ValidateField_tiempo_meses($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'personal_solicitudes' == $filtro)
        $this->ValidateField_personal_solicitudes($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'crea_ods' == $filtro)
        $this->ValidateField_crea_ods($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'crea_req' == $filtro)
        $this->ValidateField_crea_req($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'aprobadores_rq' == $filtro)
        $this->ValidateField_aprobadores_rq($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'autoriza_rq' == $filtro)
        $this->ValidateField_autoriza_rq($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'personal_compras' == $filtro)
        $this->ValidateField_personal_compras($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'poli' == $filtro)
        $this->ValidateField_poli($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'servici' == $filtro)
        $this->ValidateField_servici($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otro_si' == $filtro)
        $this->ValidateField_otro_si($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_fecha_asignacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_asignacion, $this->field_config['fecha_asignacion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_asignacion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_asignacion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_asignacion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_asignacion']['date_sep']) ; 
          if (trim($this->fecha_asignacion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_asignacion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Creación; " ; 
                  if (!isset($Campos_Erros['fecha_asignacion']))
                  {
                      $Campos_Erros['fecha_asignacion'] = array();
                  }
                  $Campos_Erros['fecha_asignacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_asignacion']) || !is_array($this->NM_ajax_info['errList']['fecha_asignacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_asignacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_asignacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_asignacion']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_asignacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_asignacion

    function ValidateField_numero_contrato(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['numero_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['numero_contrato'] == "on")) 
      { 
          if ($this->numero_contrato == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Codigo" ; 
              if (!isset($Campos_Erros['numero_contrato']))
              {
                  $Campos_Erros['numero_contrato'] = array();
              }
              $Campos_Erros['numero_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['numero_contrato']) || !is_array($this->NM_ajax_info['errList']['numero_contrato']))
                  {
                      $this->NM_ajax_info['errList']['numero_contrato'] = array();
                  }
                  $this->NM_ajax_info['errList']['numero_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_contrato) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= "Codigo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_contrato']))
              {
                  $Campos_Erros['numero_contrato'] = array();
              }
              $Campos_Erros['numero_contrato'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_contrato']) || !is_array($this->NM_ajax_info['errList']['numero_contrato']))
              {
                  $this->NM_ajax_info['errList']['numero_contrato'] = array();
              }
              $this->NM_ajax_info['errList']['numero_contrato'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_contrato';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_contrato

    function ValidateField_tipo_contrato(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_contrato == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['tipo_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['tipo_contrato'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Tipo Contrato" ; 
          if (!isset($Campos_Erros['tipo_contrato']))
          {
              $Campos_Erros['tipo_contrato'] = array();
          }
          $Campos_Erros['tipo_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['tipo_contrato']) || !is_array($this->NM_ajax_info['errList']['tipo_contrato']))
          {
              $this->NM_ajax_info['errList']['tipo_contrato'] = array();
          }
          $this->NM_ajax_info['errList']['tipo_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->tipo_contrato) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']) && !in_array($this->tipo_contrato, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_contrato']))
              {
                  $Campos_Erros['tipo_contrato'] = array();
              }
              $Campos_Erros['tipo_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_contrato']) || !is_array($this->NM_ajax_info['errList']['tipo_contrato']))
              {
                  $this->NM_ajax_info['errList']['tipo_contrato'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_contrato';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_contrato

    function ValidateField_contratante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->contratante, $this->field_config['contratante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->contratante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->contratante) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cliente: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['contratante']))
                  {
                      $Campos_Erros['contratante'] = array();
                  }
                  $Campos_Erros['contratante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['contratante']) || !is_array($this->NM_ajax_info['errList']['contratante']))
                  {
                      $this->NM_ajax_info['errList']['contratante'] = array();
                  }
                  $this->NM_ajax_info['errList']['contratante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->contratante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cliente; " ; 
                  if (!isset($Campos_Erros['contratante']))
                  {
                      $Campos_Erros['contratante'] = array();
                  }
                  $Campos_Erros['contratante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['contratante']) || !is_array($this->NM_ajax_info['errList']['contratante']))
                  {
                      $this->NM_ajax_info['errList']['contratante'] = array();
                  }
                  $this->NM_ajax_info['errList']['contratante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['contratante']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['contratante'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Cliente" ; 
              if (!isset($Campos_Erros['contratante']))
              {
                  $Campos_Erros['contratante'] = array();
              }
              $Campos_Erros['contratante'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['contratante']) || !is_array($this->NM_ajax_info['errList']['contratante']))
                  {
                      $this->NM_ajax_info['errList']['contratante'] = array();
                  }
                  $this->NM_ajax_info['errList']['contratante'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'contratante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_contratante

    function ValidateField_sede(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sede == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['sede']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['sede'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Sede" ; 
          if (!isset($Campos_Erros['sede']))
          {
              $Campos_Erros['sede'] = array();
          }
          $Campos_Erros['sede'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['sede']) || !is_array($this->NM_ajax_info['errList']['sede']))
          {
              $this->NM_ajax_info['errList']['sede'] = array();
          }
          $this->NM_ajax_info['errList']['sede'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->sede) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']) && !in_array($this->sede, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['sede']))
              {
                  $Campos_Erros['sede'] = array();
              }
              $Campos_Erros['sede'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['sede']) || !is_array($this->NM_ajax_info['errList']['sede']))
              {
                  $this->NM_ajax_info['errList']['sede'] = array();
              }
              $this->NM_ajax_info['errList']['sede'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sede';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sede

    function ValidateField_gestor_contrato(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->gestor_contrato == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['gestor_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['gestor_contrato'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Administrador del contrato" ; 
          if (!isset($Campos_Erros['gestor_contrato']))
          {
              $Campos_Erros['gestor_contrato'] = array();
          }
          $Campos_Erros['gestor_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['gestor_contrato']) || !is_array($this->NM_ajax_info['errList']['gestor_contrato']))
          {
              $this->NM_ajax_info['errList']['gestor_contrato'] = array();
          }
          $this->NM_ajax_info['errList']['gestor_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->gestor_contrato) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']) && !in_array($this->gestor_contrato, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['gestor_contrato']))
              {
                  $Campos_Erros['gestor_contrato'] = array();
              }
              $Campos_Erros['gestor_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['gestor_contrato']) || !is_array($this->NM_ajax_info['errList']['gestor_contrato']))
              {
                  $this->NM_ajax_info['errList']['gestor_contrato'] = array();
              }
              $this->NM_ajax_info['errList']['gestor_contrato'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'gestor_contrato';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_gestor_contrato

    function ValidateField_valor_facturado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->valor_facturado === "" || is_null($this->valor_facturado))  
      { 
          $this->valor_facturado = 0;
          $this->sc_force_zero[] = 'valor_facturado';
      } 
      if (!empty($this->field_config['valor_facturado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp'], $this->field_config['valor_facturado']['symbol_mon']); 
          nm_limpa_valor($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp']) ; 
          if ('.' == substr($this->valor_facturado, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_facturado, 1)))
              {
                  $this->valor_facturado = '';
              }
              else
              {
                  $this->valor_facturado = '0' . $this->valor_facturado;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_facturado != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->valor_facturado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Facturado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_facturado']))
                  {
                      $Campos_Erros['valor_facturado'] = array();
                  }
                  $Campos_Erros['valor_facturado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_facturado']) || !is_array($this->NM_ajax_info['errList']['valor_facturado']))
                  {
                      $this->NM_ajax_info['errList']['valor_facturado'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_facturado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_facturado, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Facturado; " ; 
                  if (!isset($Campos_Erros['valor_facturado']))
                  {
                      $Campos_Erros['valor_facturado'] = array();
                  }
                  $Campos_Erros['valor_facturado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_facturado']) || !is_array($this->NM_ajax_info['errList']['valor_facturado']))
                  {
                      $this->NM_ajax_info['errList']['valor_facturado'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_facturado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valor_facturado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valor_facturado

    function ValidateField_titulo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['titulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['titulo'] == "on")) 
      { 
          if ($this->titulo == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Titulo" ; 
              if (!isset($Campos_Erros['titulo']))
              {
                  $Campos_Erros['titulo'] = array();
              }
              $Campos_Erros['titulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['titulo']) || !is_array($this->NM_ajax_info['errList']['titulo']))
                  {
                      $this->NM_ajax_info['errList']['titulo'] = array();
                  }
                  $this->NM_ajax_info['errList']['titulo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->titulo) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Titulo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['titulo']))
              {
                  $Campos_Erros['titulo'] = array();
              }
              $Campos_Erros['titulo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['titulo']) || !is_array($this->NM_ajax_info['errList']['titulo']))
              {
                  $this->NM_ajax_info['errList']['titulo'] = array();
              }
              $this->NM_ajax_info['errList']['titulo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'titulo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_titulo

    function ValidateField_activar(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->activar == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->activar))
          {
              $x = 0; 
              $this->activar_1 = array(); 
              foreach ($this->activar as $ind => $dados_activar_1 ) 
              {
                  if ($dados_activar_1 != "") 
                  {
                      $this->activar_1[] = $dados_activar_1;
                  } 
              } 
              $this->activar = ""; 
              foreach ($this->activar_1 as $dados_activar_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->activar .= ";";
                   } 
                   $this->activar .= $dados_activar_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->activar === "" || is_null($this->activar))  
      { 
          $this->activar = 0;
          $this->sc_force_zero[] = 'activar';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'activar';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_activar

    function ValidateField_objeto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['objeto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['objeto'] == "on")) 
      { 
          if ($this->objeto == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Objeto" ; 
              if (!isset($Campos_Erros['objeto']))
              {
                  $Campos_Erros['objeto'] = array();
              }
              $Campos_Erros['objeto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['objeto']) || !is_array($this->NM_ajax_info['errList']['objeto']))
                  {
                      $this->NM_ajax_info['errList']['objeto'] = array();
                  }
                  $this->NM_ajax_info['errList']['objeto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->objeto) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Objeto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['objeto']))
              {
                  $Campos_Erros['objeto'] = array();
              }
              $Campos_Erros['objeto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['objeto']) || !is_array($this->NM_ajax_info['errList']['objeto']))
              {
                  $this->NM_ajax_info['errList']['objeto'] = array();
              }
              $this->NM_ajax_info['errList']['objeto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'objeto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_objeto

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
                  $Campos_Crit .= "Fecha Inicio; " ; 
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['fecha_inicio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['fecha_inicio'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Inicio" ; 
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
                  $Campos_Crit .= "Fecha Final; " ; 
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

    function ValidateField_presupuesto_asignado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->presupuesto_asignado === "" || is_null($this->presupuesto_asignado))  
      { 
          $this->presupuesto_asignado = 0;
          $this->sc_force_zero[] = 'presupuesto_asignado';
      } 
      if (!empty($this->field_config['presupuesto_asignado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp'], $this->field_config['presupuesto_asignado']['symbol_mon']); 
          nm_limpa_valor($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp']) ; 
          if ('.' == substr($this->presupuesto_asignado, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->presupuesto_asignado, 1)))
              {
                  $this->presupuesto_asignado = '';
              }
              else
              {
                  $this->presupuesto_asignado = '0' . $this->presupuesto_asignado;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->presupuesto_asignado != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->presupuesto_asignado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Monto del Contrato: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['presupuesto_asignado']))
                  {
                      $Campos_Erros['presupuesto_asignado'] = array();
                  }
                  $Campos_Erros['presupuesto_asignado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['presupuesto_asignado']) || !is_array($this->NM_ajax_info['errList']['presupuesto_asignado']))
                  {
                      $this->NM_ajax_info['errList']['presupuesto_asignado'] = array();
                  }
                  $this->NM_ajax_info['errList']['presupuesto_asignado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->presupuesto_asignado, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Monto del Contrato; " ; 
                  if (!isset($Campos_Erros['presupuesto_asignado']))
                  {
                      $Campos_Erros['presupuesto_asignado'] = array();
                  }
                  $Campos_Erros['presupuesto_asignado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['presupuesto_asignado']) || !is_array($this->NM_ajax_info['errList']['presupuesto_asignado']))
                  {
                      $this->NM_ajax_info['errList']['presupuesto_asignado'] = array();
                  }
                  $this->NM_ajax_info['errList']['presupuesto_asignado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'presupuesto_asignado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_presupuesto_asignado

    function ValidateField_vlr_pago_periodico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vlr_pago_periodico === "" || is_null($this->vlr_pago_periodico))  
      { 
          $this->vlr_pago_periodico = 0;
          $this->sc_force_zero[] = 'vlr_pago_periodico';
      } 
      if (!empty($this->field_config['vlr_pago_periodico']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp'], $this->field_config['vlr_pago_periodico']['symbol_mon']); 
          nm_limpa_valor($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_pago_periodico, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_pago_periodico, 1)))
              {
                  $this->vlr_pago_periodico = '';
              }
              else
              {
                  $this->vlr_pago_periodico = '0' . $this->vlr_pago_periodico;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_pago_periodico != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_pago_periodico) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor pago periodico: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_pago_periodico']))
                  {
                      $Campos_Erros['vlr_pago_periodico'] = array();
                  }
                  $Campos_Erros['vlr_pago_periodico'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_pago_periodico']) || !is_array($this->NM_ajax_info['errList']['vlr_pago_periodico']))
                  {
                      $this->NM_ajax_info['errList']['vlr_pago_periodico'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_pago_periodico'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_pago_periodico, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor pago periodico; " ; 
                  if (!isset($Campos_Erros['vlr_pago_periodico']))
                  {
                      $Campos_Erros['vlr_pago_periodico'] = array();
                  }
                  $Campos_Erros['vlr_pago_periodico'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_pago_periodico']) || !is_array($this->NM_ajax_info['errList']['vlr_pago_periodico']))
                  {
                      $this->NM_ajax_info['errList']['vlr_pago_periodico'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_pago_periodico'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_pago_periodico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_pago_periodico

    function ValidateField_periodicidad_pago(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->periodicidad_pago == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'periodicidad_pago';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_periodicidad_pago

    function ValidateField_item_pago_periodico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->item_pago_periodico === "" || is_null($this->item_pago_periodico))  
      { 
          $this->item_pago_periodico = 0;
          $this->sc_force_zero[] = 'item_pago_periodico';
      } 
      nm_limpa_numero($this->item_pago_periodico, $this->field_config['item_pago_periodico']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->item_pago_periodico != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->item_pago_periodico) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Item Pago Periodico: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['item_pago_periodico']))
                  {
                      $Campos_Erros['item_pago_periodico'] = array();
                  }
                  $Campos_Erros['item_pago_periodico'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['item_pago_periodico']) || !is_array($this->NM_ajax_info['errList']['item_pago_periodico']))
                  {
                      $this->NM_ajax_info['errList']['item_pago_periodico'] = array();
                  }
                  $this->NM_ajax_info['errList']['item_pago_periodico'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->item_pago_periodico, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Item Pago Periodico; " ; 
                  if (!isset($Campos_Erros['item_pago_periodico']))
                  {
                      $Campos_Erros['item_pago_periodico'] = array();
                  }
                  $Campos_Erros['item_pago_periodico'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['item_pago_periodico']) || !is_array($this->NM_ajax_info['errList']['item_pago_periodico']))
                  {
                      $this->NM_ajax_info['errList']['item_pago_periodico'] = array();
                  }
                  $this->NM_ajax_info['errList']['item_pago_periodico'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'item_pago_periodico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_item_pago_periodico

    function ValidateField_observa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observa) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Observación " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observa']))
              {
                  $Campos_Erros['observa'] = array();
              }
              $Campos_Erros['observa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observa']) || !is_array($this->NM_ajax_info['errList']['observa']))
              {
                  $this->NM_ajax_info['errList']['observa'] = array();
              }
              $this->NM_ajax_info['errList']['observa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'observa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_observa

    function ValidateField_tiempo_entrega_mat(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->tiempo_entrega_mat, $this->field_config['tiempo_entrega_mat']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tiempo_entrega_mat != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tiempo_entrega_mat) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tiempo para entrega de materiales (días): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tiempo_entrega_mat']))
                  {
                      $Campos_Erros['tiempo_entrega_mat'] = array();
                  }
                  $Campos_Erros['tiempo_entrega_mat'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tiempo_entrega_mat']) || !is_array($this->NM_ajax_info['errList']['tiempo_entrega_mat']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_entrega_mat'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_entrega_mat'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tiempo_entrega_mat, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tiempo para entrega de materiales (días); " ; 
                  if (!isset($Campos_Erros['tiempo_entrega_mat']))
                  {
                      $Campos_Erros['tiempo_entrega_mat'] = array();
                  }
                  $Campos_Erros['tiempo_entrega_mat'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tiempo_entrega_mat']) || !is_array($this->NM_ajax_info['errList']['tiempo_entrega_mat']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_entrega_mat'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_entrega_mat'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['tiempo_entrega_mat']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['php_cmp_required']['tiempo_entrega_mat'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Tiempo para entrega de materiales (días)" ; 
              if (!isset($Campos_Erros['tiempo_entrega_mat']))
              {
                  $Campos_Erros['tiempo_entrega_mat'] = array();
              }
              $Campos_Erros['tiempo_entrega_mat'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tiempo_entrega_mat']) || !is_array($this->NM_ajax_info['errList']['tiempo_entrega_mat']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_entrega_mat'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_entrega_mat'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tiempo_entrega_mat';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tiempo_entrega_mat

    function ValidateField_val_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->val_iva === "" || is_null($this->val_iva))  
      { 
          $this->val_iva = 0;
          $this->sc_force_zero[] = 'val_iva';
      } 
      if (!empty($this->field_config['val_iva']['symbol_dec']))
      {
          nm_limpa_valor($this->val_iva, $this->field_config['val_iva']['symbol_dec'], $this->field_config['val_iva']['symbol_grp']) ; 
          if ('.' == substr($this->val_iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->val_iva, 1)))
              {
                  $this->val_iva = '';
              }
              else
              {
                  $this->val_iva = '0' . $this->val_iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->val_iva != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->val_iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "I.V.A (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['val_iva']))
                  {
                      $Campos_Erros['val_iva'] = array();
                  }
                  $Campos_Erros['val_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['val_iva']) || !is_array($this->NM_ajax_info['errList']['val_iva']))
                  {
                      $this->NM_ajax_info['errList']['val_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['val_iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->val_iva, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "I.V.A (%); " ; 
                  if (!isset($Campos_Erros['val_iva']))
                  {
                      $Campos_Erros['val_iva'] = array();
                  }
                  $Campos_Erros['val_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['val_iva']) || !is_array($this->NM_ajax_info['errList']['val_iva']))
                  {
                      $this->NM_ajax_info['errList']['val_iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['val_iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'val_iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_val_iva

    function ValidateField_admin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->admin === "" || is_null($this->admin))  
      { 
          $this->admin = 0;
          $this->sc_force_zero[] = 'admin';
      } 
      if (!empty($this->field_config['admin']['symbol_dec']))
      {
          nm_limpa_valor($this->admin, $this->field_config['admin']['symbol_dec'], $this->field_config['admin']['symbol_grp']) ; 
          if ('.' == substr($this->admin, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->admin, 1)))
              {
                  $this->admin = '';
              }
              else
              {
                  $this->admin = '0' . $this->admin;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->admin != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->admin) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Administración (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['admin']))
                  {
                      $Campos_Erros['admin'] = array();
                  }
                  $Campos_Erros['admin'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['admin']) || !is_array($this->NM_ajax_info['errList']['admin']))
                  {
                      $this->NM_ajax_info['errList']['admin'] = array();
                  }
                  $this->NM_ajax_info['errList']['admin'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->admin, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Administración (%); " ; 
                  if (!isset($Campos_Erros['admin']))
                  {
                      $Campos_Erros['admin'] = array();
                  }
                  $Campos_Erros['admin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['admin']) || !is_array($this->NM_ajax_info['errList']['admin']))
                  {
                      $this->NM_ajax_info['errList']['admin'] = array();
                  }
                  $this->NM_ajax_info['errList']['admin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'admin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_admin

    function ValidateField_imprevistos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->imprevistos === "" || is_null($this->imprevistos))  
      { 
          $this->imprevistos = 0;
          $this->sc_force_zero[] = 'imprevistos';
      } 
      if (!empty($this->field_config['imprevistos']['symbol_dec']))
      {
          nm_limpa_valor($this->imprevistos, $this->field_config['imprevistos']['symbol_dec'], $this->field_config['imprevistos']['symbol_grp']) ; 
          if ('.' == substr($this->imprevistos, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->imprevistos, 1)))
              {
                  $this->imprevistos = '';
              }
              else
              {
                  $this->imprevistos = '0' . $this->imprevistos;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->imprevistos != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->imprevistos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Imprevistos (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['imprevistos']))
                  {
                      $Campos_Erros['imprevistos'] = array();
                  }
                  $Campos_Erros['imprevistos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['imprevistos']) || !is_array($this->NM_ajax_info['errList']['imprevistos']))
                  {
                      $this->NM_ajax_info['errList']['imprevistos'] = array();
                  }
                  $this->NM_ajax_info['errList']['imprevistos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->imprevistos, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Imprevistos (%); " ; 
                  if (!isset($Campos_Erros['imprevistos']))
                  {
                      $Campos_Erros['imprevistos'] = array();
                  }
                  $Campos_Erros['imprevistos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['imprevistos']) || !is_array($this->NM_ajax_info['errList']['imprevistos']))
                  {
                      $this->NM_ajax_info['errList']['imprevistos'] = array();
                  }
                  $this->NM_ajax_info['errList']['imprevistos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'imprevistos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_imprevistos

    function ValidateField_utilidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->utilidad === "" || is_null($this->utilidad))  
      { 
          $this->utilidad = 0;
          $this->sc_force_zero[] = 'utilidad';
      } 
      if (!empty($this->field_config['utilidad']['symbol_dec']))
      {
          nm_limpa_valor($this->utilidad, $this->field_config['utilidad']['symbol_dec'], $this->field_config['utilidad']['symbol_grp']) ; 
          if ('.' == substr($this->utilidad, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->utilidad, 1)))
              {
                  $this->utilidad = '';
              }
              else
              {
                  $this->utilidad = '0' . $this->utilidad;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->utilidad != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->utilidad) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Utilidad (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['utilidad']))
                  {
                      $Campos_Erros['utilidad'] = array();
                  }
                  $Campos_Erros['utilidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['utilidad']) || !is_array($this->NM_ajax_info['errList']['utilidad']))
                  {
                      $this->NM_ajax_info['errList']['utilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['utilidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->utilidad, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Utilidad (%); " ; 
                  if (!isset($Campos_Erros['utilidad']))
                  {
                      $Campos_Erros['utilidad'] = array();
                  }
                  $Campos_Erros['utilidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['utilidad']) || !is_array($this->NM_ajax_info['errList']['utilidad']))
                  {
                      $this->NM_ajax_info['errList']['utilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['utilidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'utilidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_utilidad

    function ValidateField_retegarantias(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->retegarantias === "" || is_null($this->retegarantias))  
      { 
          $this->retegarantias = 0;
          $this->sc_force_zero[] = 'retegarantias';
      } 
      if (!empty($this->field_config['retegarantias']['symbol_dec']))
      {
          nm_limpa_valor($this->retegarantias, $this->field_config['retegarantias']['symbol_dec'], $this->field_config['retegarantias']['symbol_grp']) ; 
          if ('.' == substr($this->retegarantias, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->retegarantias, 1)))
              {
                  $this->retegarantias = '';
              }
              else
              {
                  $this->retegarantias = '0' . $this->retegarantias;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->retegarantias != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->retegarantias) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retegarantias (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['retegarantias']))
                  {
                      $Campos_Erros['retegarantias'] = array();
                  }
                  $Campos_Erros['retegarantias'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['retegarantias']) || !is_array($this->NM_ajax_info['errList']['retegarantias']))
                  {
                      $this->NM_ajax_info['errList']['retegarantias'] = array();
                  }
                  $this->NM_ajax_info['errList']['retegarantias'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->retegarantias, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retegarantias (%); " ; 
                  if (!isset($Campos_Erros['retegarantias']))
                  {
                      $Campos_Erros['retegarantias'] = array();
                  }
                  $Campos_Erros['retegarantias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['retegarantias']) || !is_array($this->NM_ajax_info['errList']['retegarantias']))
                  {
                      $this->NM_ajax_info['errList']['retegarantias'] = array();
                  }
                  $this->NM_ajax_info['errList']['retegarantias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'retegarantias';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_retegarantias

    function ValidateField_tiempo_meses(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tiempo_meses === "" || is_null($this->tiempo_meses))  
      { 
          $this->tiempo_meses = 0;
          $this->sc_force_zero[] = 'tiempo_meses';
      } 
      nm_limpa_numero($this->tiempo_meses, $this->field_config['tiempo_meses']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tiempo_meses != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tiempo_meses) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tiempo Meses: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tiempo_meses']))
                  {
                      $Campos_Erros['tiempo_meses'] = array();
                  }
                  $Campos_Erros['tiempo_meses'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tiempo_meses']) || !is_array($this->NM_ajax_info['errList']['tiempo_meses']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_meses'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_meses'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tiempo_meses, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tiempo Meses; " ; 
                  if (!isset($Campos_Erros['tiempo_meses']))
                  {
                      $Campos_Erros['tiempo_meses'] = array();
                  }
                  $Campos_Erros['tiempo_meses'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tiempo_meses']) || !is_array($this->NM_ajax_info['errList']['tiempo_meses']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_meses'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_meses'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tiempo_meses';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tiempo_meses

    function ValidateField_personal_solicitudes(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->personal_solicitudes) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']) && !in_array($this->personal_solicitudes, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['personal_solicitudes']))
                   {
                       $Campos_Erros['personal_solicitudes'] = array();
                   }
                   $Campos_Erros['personal_solicitudes'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['personal_solicitudes']) || !is_array($this->NM_ajax_info['errList']['personal_solicitudes']))
                   {
                       $this->NM_ajax_info['errList']['personal_solicitudes'] = array();
                   }
                   $this->NM_ajax_info['errList']['personal_solicitudes'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'personal_solicitudes';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_personal_solicitudes

    function ValidateField_crea_ods(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->crea_ods) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']) && !in_array($this->crea_ods, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['crea_ods']))
                   {
                       $Campos_Erros['crea_ods'] = array();
                   }
                   $Campos_Erros['crea_ods'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['crea_ods']) || !is_array($this->NM_ajax_info['errList']['crea_ods']))
                   {
                       $this->NM_ajax_info['errList']['crea_ods'] = array();
                   }
                   $this->NM_ajax_info['errList']['crea_ods'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'crea_ods';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_crea_ods

    function ValidateField_crea_req(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->crea_req) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']) && !in_array($this->crea_req, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['crea_req']))
                   {
                       $Campos_Erros['crea_req'] = array();
                   }
                   $Campos_Erros['crea_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['crea_req']) || !is_array($this->NM_ajax_info['errList']['crea_req']))
                   {
                       $this->NM_ajax_info['errList']['crea_req'] = array();
                   }
                   $this->NM_ajax_info['errList']['crea_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'crea_req';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_crea_req

    function ValidateField_aprobadores_rq(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->aprobadores_rq) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']) && !in_array($this->aprobadores_rq, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['aprobadores_rq']))
                   {
                       $Campos_Erros['aprobadores_rq'] = array();
                   }
                   $Campos_Erros['aprobadores_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['aprobadores_rq']) || !is_array($this->NM_ajax_info['errList']['aprobadores_rq']))
                   {
                       $this->NM_ajax_info['errList']['aprobadores_rq'] = array();
                   }
                   $this->NM_ajax_info['errList']['aprobadores_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'aprobadores_rq';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_aprobadores_rq

    function ValidateField_autoriza_rq(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->autoriza_rq) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']) && !in_array($this->autoriza_rq, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['autoriza_rq']))
                   {
                       $Campos_Erros['autoriza_rq'] = array();
                   }
                   $Campos_Erros['autoriza_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['autoriza_rq']) || !is_array($this->NM_ajax_info['errList']['autoriza_rq']))
                   {
                       $this->NM_ajax_info['errList']['autoriza_rq'] = array();
                   }
                   $this->NM_ajax_info['errList']['autoriza_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'autoriza_rq';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_autoriza_rq

    function ValidateField_personal_compras(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->personal_compras) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']) && !in_array($this->personal_compras, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['personal_compras']))
                   {
                       $Campos_Erros['personal_compras'] = array();
                   }
                   $Campos_Erros['personal_compras'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['personal_compras']) || !is_array($this->NM_ajax_info['errList']['personal_compras']))
                   {
                       $this->NM_ajax_info['errList']['personal_compras'] = array();
                   }
                   $this->NM_ajax_info['errList']['personal_compras'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'personal_compras';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_personal_compras

    function ValidateField_poli(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->poli) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'poli';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_poli

    function ValidateField_servici(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->servici) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'servici';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_servici

    function ValidateField_otro_si(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->otro_si) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otro_si';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otro_si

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
    $this->nmgp_dados_form['fecha_asignacion'] = (strlen(trim($this->fecha_asignacion)) > 19) ? str_replace(".", ":", $this->fecha_asignacion) : trim($this->fecha_asignacion);
    $this->nmgp_dados_form['numero_contrato'] = $this->numero_contrato;
    $this->nmgp_dados_form['tipo_contrato'] = $this->tipo_contrato;
    $this->nmgp_dados_form['contratante'] = $this->contratante;
    $this->nmgp_dados_form['sede'] = $this->sede;
    $this->nmgp_dados_form['gestor_contrato'] = $this->gestor_contrato;
    $this->nmgp_dados_form['valor_facturado'] = $this->valor_facturado;
    $this->nmgp_dados_form['titulo'] = $this->titulo;
    $this->nmgp_dados_form['activar'] = $this->activar;
    $this->nmgp_dados_form['objeto'] = $this->objeto;
    $this->nmgp_dados_form['fecha_inicio'] = (strlen(trim($this->fecha_inicio)) > 19) ? str_replace(".", ":", $this->fecha_inicio) : trim($this->fecha_inicio);
    $this->nmgp_dados_form['fecha_final'] = (strlen(trim($this->fecha_final)) > 19) ? str_replace(".", ":", $this->fecha_final) : trim($this->fecha_final);
    $this->nmgp_dados_form['presupuesto_asignado'] = $this->presupuesto_asignado;
    $this->nmgp_dados_form['vlr_pago_periodico'] = $this->vlr_pago_periodico;
    $this->nmgp_dados_form['periodicidad_pago'] = $this->periodicidad_pago;
    $this->nmgp_dados_form['item_pago_periodico'] = $this->item_pago_periodico;
    $this->nmgp_dados_form['observa'] = $this->observa;
    $this->nmgp_dados_form['tiempo_entrega_mat'] = $this->tiempo_entrega_mat;
    $this->nmgp_dados_form['val_iva'] = $this->val_iva;
    $this->nmgp_dados_form['admin'] = $this->admin;
    $this->nmgp_dados_form['imprevistos'] = $this->imprevistos;
    $this->nmgp_dados_form['utilidad'] = $this->utilidad;
    $this->nmgp_dados_form['retegarantias'] = $this->retegarantias;
    $this->nmgp_dados_form['tiempo_meses'] = $this->tiempo_meses;
    $this->nmgp_dados_form['personal_solicitudes'] = $this->personal_solicitudes;
    $this->nmgp_dados_form['crea_ods'] = $this->crea_ods;
    $this->nmgp_dados_form['crea_req'] = $this->crea_req;
    $this->nmgp_dados_form['aprobadores_rq'] = $this->aprobadores_rq;
    $this->nmgp_dados_form['autoriza_rq'] = $this->autoriza_rq;
    $this->nmgp_dados_form['personal_compras'] = $this->personal_compras;
    $this->nmgp_dados_form['poli'] = $this->poli;
    $this->nmgp_dados_form['servici'] = $this->servici;
    $this->nmgp_dados_form['otro_si'] = $this->otro_si;
    $this->nmgp_dados_form['id'] = $this->id;
    $this->nmgp_dados_form['interventor'] = $this->interventor;
    $this->nmgp_dados_form['aiu'] = $this->aiu;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['renovacion'] = $this->renovacion;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['codeudor'] = $this->codeudor;
    if (empty($this->documento))
    {
        $this->documento = $this->nmgp_dados_form['documento'];
    }
    $this->nmgp_dados_form['documento'] = $this->documento;
    $this->nmgp_dados_form['documento_limpa'] = $this->documento_limpa;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_asignacion'] = $this->fecha_asignacion;
      nm_limpa_data($this->fecha_asignacion, $this->field_config['fecha_asignacion']['date_sep']) ; 
      $this->Before_unformat['contratante'] = $this->contratante;
      nm_limpa_numero($this->contratante, $this->field_config['contratante']['symbol_grp']) ; 
      $this->Before_unformat['valor_facturado'] = $this->valor_facturado;
      if (!empty($this->field_config['valor_facturado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp'], $this->field_config['valor_facturado']['symbol_mon']);
         nm_limpa_valor($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp']);
      }
      $this->Before_unformat['fecha_inicio'] = $this->fecha_inicio;
      nm_limpa_data($this->fecha_inicio, $this->field_config['fecha_inicio']['date_sep']) ; 
      $this->Before_unformat['fecha_final'] = $this->fecha_final;
      nm_limpa_data($this->fecha_final, $this->field_config['fecha_final']['date_sep']) ; 
      $this->Before_unformat['presupuesto_asignado'] = $this->presupuesto_asignado;
      if (!empty($this->field_config['presupuesto_asignado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp'], $this->field_config['presupuesto_asignado']['symbol_mon']);
         nm_limpa_valor($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp']);
      }
      $this->Before_unformat['vlr_pago_periodico'] = $this->vlr_pago_periodico;
      if (!empty($this->field_config['vlr_pago_periodico']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp'], $this->field_config['vlr_pago_periodico']['symbol_mon']);
         nm_limpa_valor($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp']);
      }
      $this->Before_unformat['item_pago_periodico'] = $this->item_pago_periodico;
      nm_limpa_numero($this->item_pago_periodico, $this->field_config['item_pago_periodico']['symbol_grp']) ; 
      $this->Before_unformat['tiempo_entrega_mat'] = $this->tiempo_entrega_mat;
      nm_limpa_numero($this->tiempo_entrega_mat, $this->field_config['tiempo_entrega_mat']['symbol_grp']) ; 
      $this->Before_unformat['val_iva'] = $this->val_iva;
      if (!empty($this->field_config['val_iva']['symbol_dec']))
      {
         nm_limpa_valor($this->val_iva, $this->field_config['val_iva']['symbol_dec'], $this->field_config['val_iva']['symbol_grp']);
      }
      $this->Before_unformat['admin'] = $this->admin;
      if (!empty($this->field_config['admin']['symbol_dec']))
      {
         nm_limpa_valor($this->admin, $this->field_config['admin']['symbol_dec'], $this->field_config['admin']['symbol_grp']);
      }
      $this->Before_unformat['imprevistos'] = $this->imprevistos;
      if (!empty($this->field_config['imprevistos']['symbol_dec']))
      {
         nm_limpa_valor($this->imprevistos, $this->field_config['imprevistos']['symbol_dec'], $this->field_config['imprevistos']['symbol_grp']);
      }
      $this->Before_unformat['utilidad'] = $this->utilidad;
      if (!empty($this->field_config['utilidad']['symbol_dec']))
      {
         nm_limpa_valor($this->utilidad, $this->field_config['utilidad']['symbol_dec'], $this->field_config['utilidad']['symbol_grp']);
      }
      $this->Before_unformat['retegarantias'] = $this->retegarantias;
      if (!empty($this->field_config['retegarantias']['symbol_dec']))
      {
         nm_limpa_valor($this->retegarantias, $this->field_config['retegarantias']['symbol_dec'], $this->field_config['retegarantias']['symbol_grp']);
      }
      $this->Before_unformat['tiempo_meses'] = $this->tiempo_meses;
      nm_limpa_numero($this->tiempo_meses, $this->field_config['tiempo_meses']['symbol_grp']) ; 
      $this->Before_unformat['id'] = $this->id;
      nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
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
      if ($Nome_Campo == "contratante")
      {
          nm_limpa_numero($this->contratante, $this->field_config['contratante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_facturado")
      {
          if (!empty($this->field_config['valor_facturado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp'], $this->field_config['valor_facturado']['symbol_mon']);
             nm_limpa_valor($this->valor_facturado, $this->field_config['valor_facturado']['symbol_dec'], $this->field_config['valor_facturado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "presupuesto_asignado")
      {
          if (!empty($this->field_config['presupuesto_asignado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp'], $this->field_config['presupuesto_asignado']['symbol_mon']);
             nm_limpa_valor($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_dec'], $this->field_config['presupuesto_asignado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_pago_periodico")
      {
          if (!empty($this->field_config['vlr_pago_periodico']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp'], $this->field_config['vlr_pago_periodico']['symbol_mon']);
             nm_limpa_valor($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_dec'], $this->field_config['vlr_pago_periodico']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "item_pago_periodico")
      {
          nm_limpa_numero($this->item_pago_periodico, $this->field_config['item_pago_periodico']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tiempo_entrega_mat")
      {
          nm_limpa_numero($this->tiempo_entrega_mat, $this->field_config['tiempo_entrega_mat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "val_iva")
      {
          if (!empty($this->field_config['val_iva']['symbol_dec']))
          {
             nm_limpa_valor($this->val_iva, $this->field_config['val_iva']['symbol_dec'], $this->field_config['val_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "admin")
      {
          if (!empty($this->field_config['admin']['symbol_dec']))
          {
             nm_limpa_valor($this->admin, $this->field_config['admin']['symbol_dec'], $this->field_config['admin']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "imprevistos")
      {
          if (!empty($this->field_config['imprevistos']['symbol_dec']))
          {
             nm_limpa_valor($this->imprevistos, $this->field_config['imprevistos']['symbol_dec'], $this->field_config['imprevistos']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "utilidad")
      {
          if (!empty($this->field_config['utilidad']['symbol_dec']))
          {
             nm_limpa_valor($this->utilidad, $this->field_config['utilidad']['symbol_dec'], $this->field_config['utilidad']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "retegarantias")
      {
          if (!empty($this->field_config['retegarantias']['symbol_dec']))
          {
             nm_limpa_valor($this->retegarantias, $this->field_config['retegarantias']['symbol_dec'], $this->field_config['retegarantias']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tiempo_meses")
      {
          nm_limpa_numero($this->tiempo_meses, $this->field_config['tiempo_meses']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id")
      {
          nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_asignacion) && 'null' != $this->fecha_asignacion) || (!empty($format_fields) && isset($format_fields['fecha_asignacion'])))
      {
          nm_volta_data($this->fecha_asignacion, $this->field_config['fecha_asignacion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_asignacion, $this->field_config['fecha_asignacion']['date_format'], $this->field_config['fecha_asignacion']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_asignacion || '' == $this->fecha_asignacion)
      {
          $this->fecha_asignacion = '';
      }
      if ('' !== $this->contratante || (!empty($format_fields) && isset($format_fields['contratante'])))
      {
          nmgp_Form_Num_Val($this->contratante, $this->field_config['contratante']['symbol_grp'], $this->field_config['contratante']['symbol_dec'], "0", "S", $this->field_config['contratante']['format_neg'], "", "", "-", $this->field_config['contratante']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_facturado || (!empty($format_fields) && isset($format_fields['valor_facturado'])))
      {
          nmgp_Form_Num_Val($this->valor_facturado, $this->field_config['valor_facturado']['symbol_grp'], $this->field_config['valor_facturado']['symbol_dec'], "2", "S", $this->field_config['valor_facturado']['format_neg'], "", "", "-", $this->field_config['valor_facturado']['symbol_fmt']) ; 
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
      if ('' !== $this->presupuesto_asignado || (!empty($format_fields) && isset($format_fields['presupuesto_asignado'])))
      {
          nmgp_Form_Num_Val($this->presupuesto_asignado, $this->field_config['presupuesto_asignado']['symbol_grp'], $this->field_config['presupuesto_asignado']['symbol_dec'], "2", "S", $this->field_config['presupuesto_asignado']['format_neg'], "", "", "-", $this->field_config['presupuesto_asignado']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['presupuesto_asignado']['symbol_mon'];
          $this->sc_add_currency($this->presupuesto_asignado, $sMonSymb, $this->field_config['presupuesto_asignado']['format_pos']); 
      }
      if ('' !== $this->vlr_pago_periodico || (!empty($format_fields) && isset($format_fields['vlr_pago_periodico'])))
      {
          nmgp_Form_Num_Val($this->vlr_pago_periodico, $this->field_config['vlr_pago_periodico']['symbol_grp'], $this->field_config['vlr_pago_periodico']['symbol_dec'], "2", "S", $this->field_config['vlr_pago_periodico']['format_neg'], "", "", "-", $this->field_config['vlr_pago_periodico']['symbol_fmt']) ; 
      }
      if ('' !== $this->item_pago_periodico || (!empty($format_fields) && isset($format_fields['item_pago_periodico'])))
      {
          nmgp_Form_Num_Val($this->item_pago_periodico, $this->field_config['item_pago_periodico']['symbol_grp'], $this->field_config['item_pago_periodico']['symbol_dec'], "0", "S", $this->field_config['item_pago_periodico']['format_neg'], "", "", "-", $this->field_config['item_pago_periodico']['symbol_fmt']) ; 
      }
      if ('' !== $this->tiempo_entrega_mat || (!empty($format_fields) && isset($format_fields['tiempo_entrega_mat'])))
      {
          nmgp_Form_Num_Val($this->tiempo_entrega_mat, $this->field_config['tiempo_entrega_mat']['symbol_grp'], $this->field_config['tiempo_entrega_mat']['symbol_dec'], "0", "S", $this->field_config['tiempo_entrega_mat']['format_neg'], "", "", "-", $this->field_config['tiempo_entrega_mat']['symbol_fmt']) ; 
      }
      if ('' !== $this->val_iva || (!empty($format_fields) && isset($format_fields['val_iva'])))
      {
          nmgp_Form_Num_Val($this->val_iva, $this->field_config['val_iva']['symbol_grp'], $this->field_config['val_iva']['symbol_dec'], "2", "S", $this->field_config['val_iva']['format_neg'], "", "", "-", $this->field_config['val_iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->admin || (!empty($format_fields) && isset($format_fields['admin'])))
      {
          nmgp_Form_Num_Val($this->admin, $this->field_config['admin']['symbol_grp'], $this->field_config['admin']['symbol_dec'], "2", "S", $this->field_config['admin']['format_neg'], "", "", "-", $this->field_config['admin']['symbol_fmt']) ; 
      }
      if ('' !== $this->imprevistos || (!empty($format_fields) && isset($format_fields['imprevistos'])))
      {
          nmgp_Form_Num_Val($this->imprevistos, $this->field_config['imprevistos']['symbol_grp'], $this->field_config['imprevistos']['symbol_dec'], "2", "S", $this->field_config['imprevistos']['format_neg'], "", "", "-", $this->field_config['imprevistos']['symbol_fmt']) ; 
      }
      if ('' !== $this->utilidad || (!empty($format_fields) && isset($format_fields['utilidad'])))
      {
          nmgp_Form_Num_Val($this->utilidad, $this->field_config['utilidad']['symbol_grp'], $this->field_config['utilidad']['symbol_dec'], "2", "S", $this->field_config['utilidad']['format_neg'], "", "", "-", $this->field_config['utilidad']['symbol_fmt']) ; 
      }
      if ('' !== $this->retegarantias || (!empty($format_fields) && isset($format_fields['retegarantias'])))
      {
          nmgp_Form_Num_Val($this->retegarantias, $this->field_config['retegarantias']['symbol_grp'], $this->field_config['retegarantias']['symbol_dec'], "2", "S", $this->field_config['retegarantias']['format_neg'], "", "", "-", $this->field_config['retegarantias']['symbol_fmt']) ; 
      }
      if ('' !== $this->tiempo_meses || (!empty($format_fields) && isset($format_fields['tiempo_meses'])))
      {
          nmgp_Form_Num_Val($this->tiempo_meses, $this->field_config['tiempo_meses']['symbol_grp'], $this->field_config['tiempo_meses']['symbol_dec'], "0", "S", $this->field_config['tiempo_meses']['format_neg'], "", "", "-", $this->field_config['tiempo_meses']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_asignacion']['date_format'];
      if ($this->fecha_asignacion != "")  
      { 
          nm_conv_data($this->fecha_asignacion, $this->field_config['fecha_asignacion']['date_format']) ; 
          $this->fecha_asignacion_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_asignacion_hora = substr($this->fecha_asignacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_asignacion_hora = substr($this->fecha_asignacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_asignacion_hora = substr($this->fecha_asignacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_asignacion_hora = substr($this->fecha_asignacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_asignacion_hora = substr($this->fecha_asignacion_hora, 0, -4);
          }
      } 
      if ($this->fecha_asignacion == "" && $use_null)  
      { 
          $this->fecha_asignacion = "null" ; 
      } 
      $this->field_config['fecha_asignacion']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha_asignacion();
          $this->ajax_return_values_numero_contrato();
          $this->ajax_return_values_tipo_contrato();
          $this->ajax_return_values_contratante();
          $this->ajax_return_values_sede();
          $this->ajax_return_values_gestor_contrato();
          $this->ajax_return_values_valor_facturado();
          $this->ajax_return_values_titulo();
          $this->ajax_return_values_activar();
          $this->ajax_return_values_objeto();
          $this->ajax_return_values_fecha_inicio();
          $this->ajax_return_values_fecha_final();
          $this->ajax_return_values_presupuesto_asignado();
          $this->ajax_return_values_vlr_pago_periodico();
          $this->ajax_return_values_periodicidad_pago();
          $this->ajax_return_values_item_pago_periodico();
          $this->ajax_return_values_observa();
          $this->ajax_return_values_tiempo_entrega_mat();
          $this->ajax_return_values_val_iva();
          $this->ajax_return_values_admin();
          $this->ajax_return_values_imprevistos();
          $this->ajax_return_values_utilidad();
          $this->ajax_return_values_retegarantias();
          $this->ajax_return_values_tiempo_meses();
          $this->ajax_return_values_personal_solicitudes();
          $this->ajax_return_values_crea_ods();
          $this->ajax_return_values_crea_req();
          $this->ajax_return_values_aprobadores_rq();
          $this->ajax_return_values_autoriza_rq();
          $this->ajax_return_values_personal_compras();
          $this->ajax_return_values_poli();
          $this->ajax_return_values_servici();
          $this->ajax_return_values_otro_si();
          $this->ajax_return_values_id();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id']['keyVal'] = form_gestion_contratos_mob_pack_protect_string($this->nmgp_dados_form['id']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['foreign_key']['contrato_id'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['where_filter'] = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['where_detal']  = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_codeudor_contrato_mob_script_case_init'] ]['form_codeudor_contrato_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['foreign_key']['contrato_id'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['where_filter'] = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['where_detal']  = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_otro_si_mob_script_case_init'] ]['form_gestion_otro_si_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['foreign_key']['contrato'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['where_filter'] = "contrato = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['where_detal']  = "contrato = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_gestion_polizas_mob_script_case_init'] ]['form_gestion_polizas_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['foreign_key']['contrato_id'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['where_filter'] = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['where_detal']  = "contrato_id = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['form_servic_produc_contrato_mob_script_case_init'] ]['form_servic_produc_contrato_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- fecha_asignacion
   function ajax_return_values_fecha_asignacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_asignacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_asignacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_asignacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- numero_contrato
   function ajax_return_values_numero_contrato($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_contrato", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->numero_contrato);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['numero_contrato'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- tipo_contrato
   function ajax_return_values_tipo_contrato($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_contrato", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_contrato);
              $aLookup = array();
              $this->_tmp_lookup_tipo_contrato = $this->tipo_contrato;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array(); 
}
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, titulo  FROM tipos_gestion_contrato  ORDER BY titulo";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_contrato\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_contrato']) && !empty($this->NM_ajax_info['select_html']['tipo_contrato']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_contrato']);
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

                  if ($this->tipo_contrato == $sValue)
                  {
                      $this->_tmp_lookup_tipo_contrato = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_contrato'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_contrato']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_contrato']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_contrato']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_contrato']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_contrato']['labList'] = $aLabel;
          }
   }

          //----- contratante
   function ajax_return_values_contratante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("contratante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->contratante);
              $aLookup = array();
              $this->_tmp_lookup_contratante = $this->contratante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("contratante");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, '  ' , razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&'  '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante)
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
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_contratante'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['contratante'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_contratante),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['contratante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['contratante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['contratante']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_contratante))]) ? $aLookup[0][form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_contratante))] : "";
          $this->NM_ajax_info['fldList']['contratante_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- sede
   function ajax_return_values_sede($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sede", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sede);
              $aLookup = array();
              $this->_tmp_lookup_sede = $this->sede;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array(); 
}
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT codigoempresa, concat(centrocostos, '  ',razonsocial)  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos&'  '&razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'][] = $rs->fields[0];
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
          $sSelComp = "name=\"sede\"";
          if (isset($this->NM_ajax_info['select_html']['sede']) && !empty($this->NM_ajax_info['select_html']['sede']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['sede']);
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

                  if ($this->sede == $sValue)
                  {
                      $this->_tmp_lookup_sede = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['sede'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sede']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sede']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sede']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sede']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sede']['labList'] = $aLabel;
          }
   }

          //----- gestor_contrato
   function ajax_return_values_gestor_contrato($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("gestor_contrato", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->gestor_contrato);
              $aLookup = array();
              $this->_tmp_lookup_gestor_contrato = $this->gestor_contrato;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array(); 
}
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'][] = $rs->fields[0];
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
          $sSelComp = "name=\"gestor_contrato\"";
          if (isset($this->NM_ajax_info['select_html']['gestor_contrato']) && !empty($this->NM_ajax_info['select_html']['gestor_contrato']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['gestor_contrato']);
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

                  if ($this->gestor_contrato == $sValue)
                  {
                      $this->_tmp_lookup_gestor_contrato = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['gestor_contrato'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['gestor_contrato']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['gestor_contrato']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['gestor_contrato']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['gestor_contrato']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['gestor_contrato']['labList'] = $aLabel;
          }
   }

          //----- valor_facturado
   function ajax_return_values_valor_facturado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_facturado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_facturado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_facturado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- titulo
   function ajax_return_values_titulo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("titulo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->titulo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['titulo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- activar
   function ajax_return_values_activar($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("activar", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->activar);
              $aLookup = array();
              $this->_tmp_lookup_activar = $this->activar;

$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_activar'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['activar']) && !empty($this->NM_ajax_info['select_html']['activar']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['activar']);
          }
          $this->NM_ajax_info['fldList']['activar'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-activar',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['activar']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['activar']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['activar']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['activar']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['activar']['labList'] = $aLabel;
          }
   }

          //----- objeto
   function ajax_return_values_objeto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("objeto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->objeto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['objeto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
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

          //----- presupuesto_asignado
   function ajax_return_values_presupuesto_asignado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("presupuesto_asignado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->presupuesto_asignado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['presupuesto_asignado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- vlr_pago_periodico
   function ajax_return_values_vlr_pago_periodico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_pago_periodico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vlr_pago_periodico);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vlr_pago_periodico'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- periodicidad_pago
   function ajax_return_values_periodicidad_pago($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("periodicidad_pago", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->periodicidad_pago);
              $aLookup = array();
              $this->_tmp_lookup_periodicidad_pago = $this->periodicidad_pago;

$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Diario")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Semanal")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Quincenal")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('4') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Mensual")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('5') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Bimensual")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('6') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Semestral")));
$aLookup[] = array(form_gestion_contratos_mob_pack_protect_string('7') => str_replace('<', '&lt;',form_gestion_contratos_mob_pack_protect_string("Anual")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '6';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_periodicidad_pago'][] = '7';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"periodicidad_pago\"";
          if (isset($this->NM_ajax_info['select_html']['periodicidad_pago']) && !empty($this->NM_ajax_info['select_html']['periodicidad_pago']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['periodicidad_pago']);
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

                  if ($this->periodicidad_pago == $sValue)
                  {
                      $this->_tmp_lookup_periodicidad_pago = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['periodicidad_pago'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['periodicidad_pago']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['periodicidad_pago']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['periodicidad_pago']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['periodicidad_pago']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['periodicidad_pago']['labList'] = $aLabel;
          }
   }

          //----- item_pago_periodico
   function ajax_return_values_item_pago_periodico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("item_pago_periodico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->item_pago_periodico);
              $aLookup = array();
              $this->_tmp_lookup_item_pago_periodico = $this->item_pago_periodico;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("item_pago_periodico");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico)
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
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_item_pago_periodico'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['item_pago_periodico'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_item_pago_periodico),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['item_pago_periodico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['item_pago_periodico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['item_pago_periodico']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_item_pago_periodico))]) ? $aLookup[0][form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_item_pago_periodico))] : "";
          $this->NM_ajax_info['fldList']['item_pago_periodico_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- observa
   function ajax_return_values_observa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- tiempo_entrega_mat
   function ajax_return_values_tiempo_entrega_mat($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempo_entrega_mat", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempo_entrega_mat);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempo_entrega_mat'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- val_iva
   function ajax_return_values_val_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("val_iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->val_iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['val_iva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- admin
   function ajax_return_values_admin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("admin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->admin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['admin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- imprevistos
   function ajax_return_values_imprevistos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("imprevistos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->imprevistos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['imprevistos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- utilidad
   function ajax_return_values_utilidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("utilidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->utilidad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['utilidad'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- retegarantias
   function ajax_return_values_retegarantias($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("retegarantias", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->retegarantias);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['retegarantias'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tiempo_meses
   function ajax_return_values_tiempo_meses($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempo_meses", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempo_meses);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempo_meses'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- personal_solicitudes
   function ajax_return_values_personal_solicitudes($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("personal_solicitudes", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->personal_solicitudes);
              $aLookup = array();
              $this->_tmp_lookup_personal_solicitudes = $this->personal_solicitudes;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'][] = $rs->fields[0];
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
          $sSelComp = "name=\"personal_solicitudes\"";
          if (isset($this->NM_ajax_info['select_html']['personal_solicitudes']) && !empty($this->NM_ajax_info['select_html']['personal_solicitudes']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['personal_solicitudes']);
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

                  if ($this->personal_solicitudes == $sValue)
                  {
                      $this->_tmp_lookup_personal_solicitudes = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['personal_solicitudes'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['personal_solicitudes']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['personal_solicitudes']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['personal_solicitudes']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['personal_solicitudes']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['personal_solicitudes']['labList'] = $aLabel;
          }
   }

          //----- crea_ods
   function ajax_return_values_crea_ods($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("crea_ods", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->crea_ods);
              $aLookup = array();
              $this->_tmp_lookup_crea_ods = $this->crea_ods;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'][] = $rs->fields[0];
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
          $sSelComp = "name=\"crea_ods\"";
          if (isset($this->NM_ajax_info['select_html']['crea_ods']) && !empty($this->NM_ajax_info['select_html']['crea_ods']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['crea_ods']);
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

                  if ($this->crea_ods == $sValue)
                  {
                      $this->_tmp_lookup_crea_ods = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['crea_ods'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['crea_ods']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['crea_ods']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['crea_ods']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['crea_ods']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['crea_ods']['labList'] = $aLabel;
          }
   }

          //----- crea_req
   function ajax_return_values_crea_req($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("crea_req", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->crea_req);
              $aLookup = array();
              $this->_tmp_lookup_crea_req = $this->crea_req;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'][] = $rs->fields[0];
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
          $sSelComp = "name=\"crea_req\"";
          if (isset($this->NM_ajax_info['select_html']['crea_req']) && !empty($this->NM_ajax_info['select_html']['crea_req']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['crea_req']);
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

                  if ($this->crea_req == $sValue)
                  {
                      $this->_tmp_lookup_crea_req = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['crea_req'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['crea_req']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['crea_req']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['crea_req']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['crea_req']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['crea_req']['labList'] = $aLabel;
          }
   }

          //----- aprobadores_rq
   function ajax_return_values_aprobadores_rq($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("aprobadores_rq", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->aprobadores_rq);
              $aLookup = array();
              $this->_tmp_lookup_aprobadores_rq = $this->aprobadores_rq;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'][] = $rs->fields[0];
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
          $sSelComp = "name=\"aprobadores_rq\"";
          if (isset($this->NM_ajax_info['select_html']['aprobadores_rq']) && !empty($this->NM_ajax_info['select_html']['aprobadores_rq']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['aprobadores_rq']);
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

                  if ($this->aprobadores_rq == $sValue)
                  {
                      $this->_tmp_lookup_aprobadores_rq = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['aprobadores_rq'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['aprobadores_rq']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['aprobadores_rq']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['aprobadores_rq']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['aprobadores_rq']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['aprobadores_rq']['labList'] = $aLabel;
          }
   }

          //----- autoriza_rq
   function ajax_return_values_autoriza_rq($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("autoriza_rq", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->autoriza_rq);
              $aLookup = array();
              $this->_tmp_lookup_autoriza_rq = $this->autoriza_rq;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'][] = $rs->fields[0];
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
          $sSelComp = "name=\"autoriza_rq\"";
          if (isset($this->NM_ajax_info['select_html']['autoriza_rq']) && !empty($this->NM_ajax_info['select_html']['autoriza_rq']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['autoriza_rq']);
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

                  if ($this->autoriza_rq == $sValue)
                  {
                      $this->_tmp_lookup_autoriza_rq = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['autoriza_rq'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['autoriza_rq']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['autoriza_rq']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['autoriza_rq']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['autoriza_rq']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['autoriza_rq']['labList'] = $aLabel;
          }
   }

          //----- personal_compras
   function ajax_return_values_personal_compras($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("personal_compras", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->personal_compras);
              $aLookup = array();
              $this->_tmp_lookup_personal_compras = $this->personal_compras;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gestion_contratos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'][] = $rs->fields[0];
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
          $sSelComp = "name=\"personal_compras\"";
          if (isset($this->NM_ajax_info['select_html']['personal_compras']) && !empty($this->NM_ajax_info['select_html']['personal_compras']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['personal_compras']);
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

                  if ($this->personal_compras == $sValue)
                  {
                      $this->_tmp_lookup_personal_compras = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['personal_compras'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['personal_compras']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['personal_compras']['valList'][$i] = form_gestion_contratos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['personal_compras']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['personal_compras']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['personal_compras']['labList'] = $aLabel;
          }
   }

          //----- poli
   function ajax_return_values_poli($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("poli", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->poli);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['poli'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- servici
   function ajax_return_values_servici($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("servici", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->servici);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['servici'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otro_si
   function ajax_return_values_otro_si($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otro_si", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otro_si);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otro_si'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id
   function ajax_return_values_id($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['upload_dir'][$fieldName][] = $newName;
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
       $this->NM_ajax_info['btnVars']['var_btn_importar_id_contrato'] = $this->form_encode_input($this->nmgp_dados_form['id']);
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'on';
 ?>
<script>
	$(document).ready(function(){
		$("#id_sc_field_valor_facturado").prop("readonly",true);
		$("#id_sc_field_fecha_asignacion").prop("readonly",true);
	});
</script>
<?php
$_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off'; 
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
      $this->valor_facturado = str_replace($sc_parm1, $sc_parm2, $this->valor_facturado); 
      $this->presupuesto_asignado = str_replace($sc_parm1, $sc_parm2, $this->presupuesto_asignado); 
      $this->vlr_pago_periodico = str_replace($sc_parm1, $sc_parm2, $this->vlr_pago_periodico); 
      $this->val_iva = str_replace($sc_parm1, $sc_parm2, $this->val_iva); 
      $this->admin = str_replace($sc_parm1, $sc_parm2, $this->admin); 
      $this->imprevistos = str_replace($sc_parm1, $sc_parm2, $this->imprevistos); 
      $this->utilidad = str_replace($sc_parm1, $sc_parm2, $this->utilidad); 
      $this->retegarantias = str_replace($sc_parm1, $sc_parm2, $this->retegarantias); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->valor_facturado = "'" . $this->valor_facturado . "'";
      $this->presupuesto_asignado = "'" . $this->presupuesto_asignado . "'";
      $this->vlr_pago_periodico = "'" . $this->vlr_pago_periodico . "'";
      $this->val_iva = "'" . $this->val_iva . "'";
      $this->admin = "'" . $this->admin . "'";
      $this->imprevistos = "'" . $this->imprevistos . "'";
      $this->utilidad = "'" . $this->utilidad . "'";
      $this->retegarantias = "'" . $this->retegarantias . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->valor_facturado = str_replace("'", "", $this->valor_facturado); 
      $this->presupuesto_asignado = str_replace("'", "", $this->presupuesto_asignado); 
      $this->vlr_pago_periodico = str_replace("'", "", $this->vlr_pago_periodico); 
      $this->val_iva = str_replace("'", "", $this->val_iva); 
      $this->admin = str_replace("'", "", $this->admin); 
      $this->imprevistos = str_replace("'", "", $this->imprevistos); 
      $this->utilidad = str_replace("'", "", $this->utilidad); 
      $this->retegarantias = str_replace("'", "", $this->retegarantias); 
   } 
//----------- 

   function controle_navegacao()
   {
      global $sc_where;

          if (false && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']))
          {
               $sc_where_pos = " WHERE ((id < $this->id))";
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
               $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . $sc_where;
               $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
               $rsc = $this->Db->Execute($nmgp_sel_count); 
               if ($rsc === false && !$rsc->EOF)  
               { 
                   $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                   exit; 
               }  
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] = $rsc->fields[0];
               $rsc->Close(); 
               if ('' != $this->id)
               {
               $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . $sc_where_pos;
               $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
               $rsc = $this->Db->Execute($nmgp_sel_count); 
               if ($rsc === false && !$rsc->EOF)  
               { 
                   $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                   exit; 
               }  
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = $rsc->fields[0];
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] < 0)
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0;
               }
               $rsc->Close(); 
               }
               else
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0;
               }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['qt_reg_grid'] = 1;
          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final']  = 0;
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = $this->NM_ajax_info['param']['nmgp_opcao'];
          if (in_array($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'], array('incluir', 'alterar', 'excluir')))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = '';
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] == 'inicio')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] == 'retorna')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0 ;
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] == 'avanca' && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] > $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final'];
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] == 'final')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] = 0;
              }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'] + $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['qt_reg_grid'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['final'];
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opcao'] = '';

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
      $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_item_pago_periodico = $this->item_pago_periodico;
    $original_periodicidad_pago = $this->periodicidad_pago;
    $original_vlr_pago_periodico = $this->vlr_pago_periodico;
}
 if($this->vlr_pago_periodico  > 0 && $this->periodicidad_pago  == 0) {
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar la Periocidad del pago";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar la Periocidad del pago";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

if($this->periodicidad_pago  > 0 && $this->item_pago_periodico  == 0){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar el item Pago periodico";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar el item Pago periodico";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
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
    if (($original_item_pago_periodico != $this->item_pago_periodico || (isset($bFlagRead_item_pago_periodico) && $bFlagRead_item_pago_periodico)))
    {
        $this->ajax_return_values_item_pago_periodico(true);
    }
    if (($original_periodicidad_pago != $this->periodicidad_pago || (isset($bFlagRead_periodicidad_pago) && $bFlagRead_periodicidad_pago)))
    {
        $this->ajax_return_values_periodicidad_pago(true);
    }
    if (($original_vlr_pago_periodico != $this->vlr_pago_periodico || (isset($bFlagRead_vlr_pago_periodico) && $bFlagRead_vlr_pago_periodico)))
    {
        $this->ajax_return_values_vlr_pago_periodico(true);
    }
}
$_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_item_pago_periodico = $this->item_pago_periodico;
    $original_periodicidad_pago = $this->periodicidad_pago;
    $original_vlr_pago_periodico = $this->vlr_pago_periodico;
}
 if($this->vlr_pago_periodico  > 0){
	
	if($this->periodicidad_pago  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar la Periocidad del pago";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar la Periocidad del pago";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	if($this->item_pago_periodico  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar item pago periodico";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar item pago periodico";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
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

if($this->periodicidad_pago  > 0){
	
	if($this->vlr_pago_periodico  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe agregar un valor pago periodico valido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe agregar un valor pago periodico valido";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	if($this->item_pago_periodico  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar item pago periodico";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar item pago periodico";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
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

if($this->item_pago_periodico  > 0){
	
	if($this->periodicidad_pago  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe seleccionar la Periocidad del pago";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe seleccionar la Periocidad del pago";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	if($this->vlr_pago_periodico  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe agregar un valor pago periodico valido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_gestion_contratos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe agregar un valor pago periodico valido";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
        form_gestion_contratos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off';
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
    if (($original_item_pago_periodico != $this->item_pago_periodico || (isset($bFlagRead_item_pago_periodico) && $bFlagRead_item_pago_periodico)))
    {
        $this->ajax_return_values_item_pago_periodico(true);
    }
    if (($original_periodicidad_pago != $this->periodicidad_pago || (isset($bFlagRead_periodicidad_pago) && $bFlagRead_periodicidad_pago)))
    {
        $this->ajax_return_values_periodicidad_pago(true);
    }
    if (($original_vlr_pago_periodico != $this->vlr_pago_periodico || (isset($bFlagRead_vlr_pago_periodico) && $bFlagRead_vlr_pago_periodico)))
    {
        $this->ajax_return_values_vlr_pago_periodico(true);
    }
}
$_SESSION['scriptcase']['form_gestion_contratos_mob']['contr_erro'] = 'off'; 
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
      if ('incluir' == $this->nmgp_opcao) { $this->usuario = "" . $_SESSION['usr_login'] . ""; } 
      $NM_val_form['fecha_asignacion'] = $this->fecha_asignacion;
      $NM_val_form['numero_contrato'] = $this->numero_contrato;
      $NM_val_form['tipo_contrato'] = $this->tipo_contrato;
      $NM_val_form['contratante'] = $this->contratante;
      $NM_val_form['sede'] = $this->sede;
      $NM_val_form['gestor_contrato'] = $this->gestor_contrato;
      $NM_val_form['valor_facturado'] = $this->valor_facturado;
      $NM_val_form['titulo'] = $this->titulo;
      $NM_val_form['activar'] = $this->activar;
      $NM_val_form['objeto'] = $this->objeto;
      $NM_val_form['fecha_inicio'] = $this->fecha_inicio;
      $NM_val_form['fecha_final'] = $this->fecha_final;
      $NM_val_form['presupuesto_asignado'] = $this->presupuesto_asignado;
      $NM_val_form['vlr_pago_periodico'] = $this->vlr_pago_periodico;
      $NM_val_form['periodicidad_pago'] = $this->periodicidad_pago;
      $NM_val_form['item_pago_periodico'] = $this->item_pago_periodico;
      $NM_val_form['observa'] = $this->observa;
      $NM_val_form['tiempo_entrega_mat'] = $this->tiempo_entrega_mat;
      $NM_val_form['val_iva'] = $this->val_iva;
      $NM_val_form['admin'] = $this->admin;
      $NM_val_form['imprevistos'] = $this->imprevistos;
      $NM_val_form['utilidad'] = $this->utilidad;
      $NM_val_form['retegarantias'] = $this->retegarantias;
      $NM_val_form['tiempo_meses'] = $this->tiempo_meses;
      $NM_val_form['personal_solicitudes'] = $this->personal_solicitudes;
      $NM_val_form['crea_ods'] = $this->crea_ods;
      $NM_val_form['crea_req'] = $this->crea_req;
      $NM_val_form['aprobadores_rq'] = $this->aprobadores_rq;
      $NM_val_form['autoriza_rq'] = $this->autoriza_rq;
      $NM_val_form['personal_compras'] = $this->personal_compras;
      $NM_val_form['poli'] = $this->poli;
      $NM_val_form['servici'] = $this->servici;
      $NM_val_form['otro_si'] = $this->otro_si;
      $NM_val_form['id'] = $this->id;
      $NM_val_form['interventor'] = $this->interventor;
      $NM_val_form['aiu'] = $this->aiu;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['renovacion'] = $this->renovacion;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['codeudor'] = $this->codeudor;
      $NM_val_form['documento'] = $this->documento;
      if ($this->id === "" || is_null($this->id))  
      { 
          $this->id = 0;
      } 
      if ($this->presupuesto_asignado === "" || is_null($this->presupuesto_asignado))  
      { 
          $this->presupuesto_asignado = 0;
          $this->sc_force_zero[] = 'presupuesto_asignado';
      } 
      if ($this->contratante === "" || is_null($this->contratante))  
      { 
          $this->contratante = 0;
          $this->sc_force_zero[] = 'contratante';
      } 
      if ($this->tiempo_meses === "" || is_null($this->tiempo_meses))  
      { 
          $this->tiempo_meses = 0;
          $this->sc_force_zero[] = 'tiempo_meses';
      } 
      if ($this->admin === "" || is_null($this->admin))  
      { 
          $this->admin = 0;
          $this->sc_force_zero[] = 'admin';
      } 
      if ($this->aiu === "" || is_null($this->aiu))  
      { 
          $this->aiu = 0;
          $this->sc_force_zero[] = 'aiu';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->imprevistos === "" || is_null($this->imprevistos))  
      { 
          $this->imprevistos = 0;
          $this->sc_force_zero[] = 'imprevistos';
      } 
      if ($this->renovacion === "" || is_null($this->renovacion))  
      { 
          $this->renovacion = 0;
          $this->sc_force_zero[] = 'renovacion';
      } 
      if ($this->retegarantias === "" || is_null($this->retegarantias))  
      { 
          $this->retegarantias = 0;
          $this->sc_force_zero[] = 'retegarantias';
      } 
      if ($this->tipo_contrato === "" || is_null($this->tipo_contrato))  
      { 
          $this->tipo_contrato = 0;
          $this->sc_force_zero[] = 'tipo_contrato';
      } 
      if ($this->utilidad === "" || is_null($this->utilidad))  
      { 
          $this->utilidad = 0;
          $this->sc_force_zero[] = 'utilidad';
      } 
      if ($this->val_iva === "" || is_null($this->val_iva))  
      { 
          $this->val_iva = 0;
          $this->sc_force_zero[] = 'val_iva';
      } 
      if ($this->periodicidad_pago === "" || is_null($this->periodicidad_pago))  
      { 
          $this->periodicidad_pago = 0;
          $this->sc_force_zero[] = 'periodicidad_pago';
      } 
      if ($this->vlr_pago_periodico === "" || is_null($this->vlr_pago_periodico))  
      { 
          $this->vlr_pago_periodico = 0;
          $this->sc_force_zero[] = 'vlr_pago_periodico';
      } 
      if ($this->sede === "" || is_null($this->sede))  
      { 
          $this->sede = 0;
          $this->sc_force_zero[] = 'sede';
      } 
      if ($this->tiempo_entrega_mat === "" || is_null($this->tiempo_entrega_mat))  
      { 
          $this->tiempo_entrega_mat = 0;
          $this->sc_force_zero[] = 'tiempo_entrega_mat';
      } 
      if ($this->valor_facturado === "" || is_null($this->valor_facturado))  
      { 
          $this->valor_facturado = 0;
          $this->sc_force_zero[] = 'valor_facturado';
      } 
      if ($this->activar === "" || is_null($this->activar))  
      { 
          $this->activar = 0;
          $this->sc_force_zero[] = 'activar';
      } 
      if ($this->item_pago_periodico === "" || is_null($this->item_pago_periodico))  
      { 
          $this->item_pago_periodico = 0;
          $this->sc_force_zero[] = 'item_pago_periodico';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->numero_contrato_before_qstr = $this->numero_contrato;
          $this->numero_contrato = substr($this->Db->qstr($this->numero_contrato), 1, -1); 
          if ($this->numero_contrato == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->numero_contrato = "null"; 
              $NM_val_null[] = "numero_contrato";
          } 
          if ($this->fecha_asignacion == "")  
          { 
              $this->fecha_asignacion = "null"; 
              $NM_val_null[] = "fecha_asignacion";
          } 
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
          $this->gestor_contrato_before_qstr = $this->gestor_contrato;
          $this->gestor_contrato = substr($this->Db->qstr($this->gestor_contrato), 1, -1); 
          if ($this->gestor_contrato == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->gestor_contrato = "null"; 
              $NM_val_null[] = "gestor_contrato";
          } 
          $this->objeto_before_qstr = $this->objeto;
          $this->objeto = substr($this->Db->qstr($this->objeto), 1, -1); 
          if ($this->objeto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->objeto = "null"; 
              $NM_val_null[] = "objeto";
          } 
          $this->interventor_before_qstr = $this->interventor;
          $this->interventor = substr($this->Db->qstr($this->interventor), 1, -1); 
          if ($this->interventor == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->interventor = "null"; 
              $NM_val_null[] = "interventor";
          } 
          $this->observa_before_qstr = $this->observa;
          $this->observa = substr($this->Db->qstr($this->observa), 1, -1); 
          if ($this->observa == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observa = "null"; 
              $NM_val_null[] = "observa";
          } 
          $this->titulo_before_qstr = $this->titulo;
          $this->titulo = substr($this->Db->qstr($this->titulo), 1, -1); 
          if ($this->titulo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->titulo = "null"; 
              $NM_val_null[] = "titulo";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->crea_req_before_qstr = $this->crea_req;
          $this->crea_req = substr($this->Db->qstr($this->crea_req), 1, -1); 
          if ($this->crea_req == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->crea_req = "null"; 
              $NM_val_null[] = "crea_req";
          } 
          $this->crea_ods_before_qstr = $this->crea_ods;
          $this->crea_ods = substr($this->Db->qstr($this->crea_ods), 1, -1); 
          if ($this->crea_ods == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->crea_ods = "null"; 
              $NM_val_null[] = "crea_ods";
          } 
          $this->personal_compras_before_qstr = $this->personal_compras;
          $this->personal_compras = substr($this->Db->qstr($this->personal_compras), 1, -1); 
          if ($this->personal_compras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->personal_compras = "null"; 
              $NM_val_null[] = "personal_compras";
          } 
          $this->autoriza_rq_before_qstr = $this->autoriza_rq;
          $this->autoriza_rq = substr($this->Db->qstr($this->autoriza_rq), 1, -1); 
          if ($this->autoriza_rq == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->autoriza_rq = "null"; 
              $NM_val_null[] = "autoriza_rq";
          } 
          $this->aprobadores_rq_before_qstr = $this->aprobadores_rq;
          $this->aprobadores_rq = substr($this->Db->qstr($this->aprobadores_rq), 1, -1); 
          if ($this->aprobadores_rq == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->aprobadores_rq = "null"; 
              $NM_val_null[] = "aprobadores_rq";
          } 
          $this->personal_solicitudes_before_qstr = $this->personal_solicitudes;
          $this->personal_solicitudes = substr($this->Db->qstr($this->personal_solicitudes), 1, -1); 
          if ($this->personal_solicitudes == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->personal_solicitudes = "null"; 
              $NM_val_null[] = "personal_solicitudes";
          } 
          $this->codeudor_before_qstr = $this->codeudor;
          $this->codeudor = substr($this->Db->qstr($this->codeudor), 1, -1); 
          if ($this->codeudor == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codeudor = "null"; 
              $NM_val_null[] = "codeudor";
          } 
          $this->otro_si_before_qstr = $this->otro_si;
          $this->otro_si = substr($this->Db->qstr($this->otro_si), 1, -1); 
          if ($this->otro_si == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->otro_si = "null"; 
              $NM_val_null[] = "otro_si";
          } 
          $this->poli_before_qstr = $this->poli;
          $this->poli = substr($this->Db->qstr($this->poli), 1, -1); 
          if ($this->poli == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->poli = "null"; 
              $NM_val_null[] = "poli";
          } 
          $this->servici_before_qstr = $this->servici;
          $this->servici = substr($this->Db->qstr($this->servici), 1, -1); 
          if ($this->servici == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->servici = "null"; 
              $NM_val_null[] = "servici";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_gestion_contratos_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = #$this->fecha_asignacion#, fecha_inicio = #$this->fecha_inicio#, fecha_final = #$this->fecha_final#, presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = EXTEND('$this->fecha_asignacion', YEAR TO DAY), fecha_inicio = EXTEND('$this->fecha_inicio', YEAR TO DAY), fecha_final = EXTEND('$this->fecha_final', YEAR TO DAY), presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "numero_contrato = '$this->numero_contrato', fecha_asignacion = " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", fecha_inicio = " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", fecha_final = " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", presupuesto_asignado = $this->presupuesto_asignado, contratante = $this->contratante, gestor_contrato = '$this->gestor_contrato', tiempo_meses = $this->tiempo_meses, objeto = '$this->objeto', admin = $this->admin, imprevistos = $this->imprevistos, observa = '$this->observa', titulo = '$this->titulo', retegarantias = $this->retegarantias, tipo_contrato = $this->tipo_contrato, utilidad = $this->utilidad, val_iva = $this->val_iva, periodicidad_pago = $this->periodicidad_pago, vlr_pago_periodico = $this->vlr_pago_periodico, sede = $this->sede, tiempo_entrega_mat = $this->tiempo_entrega_mat, valor_facturado = $this->valor_facturado, crea_req = '$this->crea_req', crea_ods = '$this->crea_ods', personal_compras = '$this->personal_compras', autoriza_rq = '$this->autoriza_rq', aprobadores_rq = '$this->aprobadores_rq', activar = $this->activar, personal_solicitudes = '$this->personal_solicitudes', item_pago_periodico = $this->item_pago_periodico"; 
              } 
              if (isset($NM_val_form['interventor']) && $NM_val_form['interventor'] != $this->nmgp_dados_select['interventor']) 
              { 
                  $SC_fields_update[] = "interventor = '$this->interventor'"; 
              } 
              if (isset($NM_val_form['aiu']) && $NM_val_form['aiu'] != $this->nmgp_dados_select['aiu']) 
              { 
                  $SC_fields_update[] = "aiu = $this->aiu"; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado"; 
              } 
              if (isset($NM_val_form['renovacion']) && $NM_val_form['renovacion'] != $this->nmgp_dados_select['renovacion']) 
              { 
                  $SC_fields_update[] = "renovacion = $this->renovacion"; 
              } 
              if (isset($NM_val_form['usuario']) && $NM_val_form['usuario'] != $this->nmgp_dados_select['usuario']) 
              { 
                  $SC_fields_update[] = "usuario = '$this->usuario'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              else  
              {
                  $comando .= " WHERE id = $this->id ";  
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
                                  form_gestion_contratos_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->numero_contrato = $this->numero_contrato_before_qstr;
              $this->gestor_contrato = $this->gestor_contrato_before_qstr;
              $this->objeto = $this->objeto_before_qstr;
              $this->interventor = $this->interventor_before_qstr;
              $this->observa = $this->observa_before_qstr;
              $this->titulo = $this->titulo_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->crea_ods = $this->crea_ods_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_rq = $this->autoriza_rq_before_qstr;
              $this->aprobadores_rq = $this->aprobadores_rq_before_qstr;
              $this->personal_solicitudes = $this->personal_solicitudes_before_qstr;
              $this->codeudor = $this->codeudor_before_qstr;
              $this->otro_si = $this->otro_si_before_qstr;
              $this->poli = $this->poli_before_qstr;
              $this->servici = $this->servici_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id'])) { $this->id = $NM_val_form['id']; }
              elseif (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_contrato'])) { $this->numero_contrato = $NM_val_form['numero_contrato']; }
              elseif (isset($this->numero_contrato)) { $this->nm_limpa_alfa($this->numero_contrato); }
              if     (isset($NM_val_form) && isset($NM_val_form['presupuesto_asignado'])) { $this->presupuesto_asignado = $NM_val_form['presupuesto_asignado']; }
              elseif (isset($this->presupuesto_asignado)) { $this->nm_limpa_alfa($this->presupuesto_asignado); }
              if     (isset($NM_val_form) && isset($NM_val_form['contratante'])) { $this->contratante = $NM_val_form['contratante']; }
              elseif (isset($this->contratante)) { $this->nm_limpa_alfa($this->contratante); }
              if     (isset($NM_val_form) && isset($NM_val_form['gestor_contrato'])) { $this->gestor_contrato = $NM_val_form['gestor_contrato']; }
              elseif (isset($this->gestor_contrato)) { $this->nm_limpa_alfa($this->gestor_contrato); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiempo_meses'])) { $this->tiempo_meses = $NM_val_form['tiempo_meses']; }
              elseif (isset($this->tiempo_meses)) { $this->nm_limpa_alfa($this->tiempo_meses); }
              if     (isset($NM_val_form) && isset($NM_val_form['objeto'])) { $this->objeto = $NM_val_form['objeto']; }
              elseif (isset($this->objeto)) { $this->nm_limpa_alfa($this->objeto); }
              if     (isset($NM_val_form) && isset($NM_val_form['admin'])) { $this->admin = $NM_val_form['admin']; }
              elseif (isset($this->admin)) { $this->nm_limpa_alfa($this->admin); }
              if     (isset($NM_val_form) && isset($NM_val_form['imprevistos'])) { $this->imprevistos = $NM_val_form['imprevistos']; }
              elseif (isset($this->imprevistos)) { $this->nm_limpa_alfa($this->imprevistos); }
              if     (isset($NM_val_form) && isset($NM_val_form['observa'])) { $this->observa = $NM_val_form['observa']; }
              elseif (isset($this->observa)) { $this->nm_limpa_alfa($this->observa); }
              if     (isset($NM_val_form) && isset($NM_val_form['titulo'])) { $this->titulo = $NM_val_form['titulo']; }
              elseif (isset($this->titulo)) { $this->nm_limpa_alfa($this->titulo); }
              if     (isset($NM_val_form) && isset($NM_val_form['retegarantias'])) { $this->retegarantias = $NM_val_form['retegarantias']; }
              elseif (isset($this->retegarantias)) { $this->nm_limpa_alfa($this->retegarantias); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_contrato'])) { $this->tipo_contrato = $NM_val_form['tipo_contrato']; }
              elseif (isset($this->tipo_contrato)) { $this->nm_limpa_alfa($this->tipo_contrato); }
              if     (isset($NM_val_form) && isset($NM_val_form['utilidad'])) { $this->utilidad = $NM_val_form['utilidad']; }
              elseif (isset($this->utilidad)) { $this->nm_limpa_alfa($this->utilidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['val_iva'])) { $this->val_iva = $NM_val_form['val_iva']; }
              elseif (isset($this->val_iva)) { $this->nm_limpa_alfa($this->val_iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['periodicidad_pago'])) { $this->periodicidad_pago = $NM_val_form['periodicidad_pago']; }
              elseif (isset($this->periodicidad_pago)) { $this->nm_limpa_alfa($this->periodicidad_pago); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_pago_periodico'])) { $this->vlr_pago_periodico = $NM_val_form['vlr_pago_periodico']; }
              elseif (isset($this->vlr_pago_periodico)) { $this->nm_limpa_alfa($this->vlr_pago_periodico); }
              if     (isset($NM_val_form) && isset($NM_val_form['sede'])) { $this->sede = $NM_val_form['sede']; }
              elseif (isset($this->sede)) { $this->nm_limpa_alfa($this->sede); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiempo_entrega_mat'])) { $this->tiempo_entrega_mat = $NM_val_form['tiempo_entrega_mat']; }
              elseif (isset($this->tiempo_entrega_mat)) { $this->nm_limpa_alfa($this->tiempo_entrega_mat); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_facturado'])) { $this->valor_facturado = $NM_val_form['valor_facturado']; }
              elseif (isset($this->valor_facturado)) { $this->nm_limpa_alfa($this->valor_facturado); }
              if     (isset($NM_val_form) && isset($NM_val_form['crea_req'])) { $this->crea_req = $NM_val_form['crea_req']; }
              elseif (isset($this->crea_req)) { $this->nm_limpa_alfa($this->crea_req); }
              if     (isset($NM_val_form) && isset($NM_val_form['crea_ods'])) { $this->crea_ods = $NM_val_form['crea_ods']; }
              elseif (isset($this->crea_ods)) { $this->nm_limpa_alfa($this->crea_ods); }
              if     (isset($NM_val_form) && isset($NM_val_form['personal_compras'])) { $this->personal_compras = $NM_val_form['personal_compras']; }
              elseif (isset($this->personal_compras)) { $this->nm_limpa_alfa($this->personal_compras); }
              if     (isset($NM_val_form) && isset($NM_val_form['autoriza_rq'])) { $this->autoriza_rq = $NM_val_form['autoriza_rq']; }
              elseif (isset($this->autoriza_rq)) { $this->nm_limpa_alfa($this->autoriza_rq); }
              if     (isset($NM_val_form) && isset($NM_val_form['aprobadores_rq'])) { $this->aprobadores_rq = $NM_val_form['aprobadores_rq']; }
              elseif (isset($this->aprobadores_rq)) { $this->nm_limpa_alfa($this->aprobadores_rq); }
              if     (isset($NM_val_form) && isset($NM_val_form['activar'])) { $this->activar = $NM_val_form['activar']; }
              elseif (isset($this->activar)) { $this->nm_limpa_alfa($this->activar); }
              if     (isset($NM_val_form) && isset($NM_val_form['personal_solicitudes'])) { $this->personal_solicitudes = $NM_val_form['personal_solicitudes']; }
              elseif (isset($this->personal_solicitudes)) { $this->nm_limpa_alfa($this->personal_solicitudes); }
              if     (isset($NM_val_form) && isset($NM_val_form['item_pago_periodico'])) { $this->item_pago_periodico = $NM_val_form['item_pago_periodico']; }
              elseif (isset($this->item_pago_periodico)) { $this->nm_limpa_alfa($this->item_pago_periodico); }
              if     (isset($NM_val_form) && isset($NM_val_form['otro_si'])) { $this->otro_si = $NM_val_form['otro_si']; }
              elseif (isset($this->otro_si)) { $this->nm_limpa_alfa($this->otro_si); }
              if     (isset($NM_val_form) && isset($NM_val_form['poli'])) { $this->poli = $NM_val_form['poli']; }
              elseif (isset($this->poli)) { $this->nm_limpa_alfa($this->poli); }
              if     (isset($NM_val_form) && isset($NM_val_form['servici'])) { $this->servici = $NM_val_form['servici']; }
              elseif (isset($this->servici)) { $this->nm_limpa_alfa($this->servici); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha_asignacion', 'numero_contrato', 'tipo_contrato', 'contratante', 'sede', 'gestor_contrato', 'valor_facturado', 'titulo', 'activar', 'objeto', 'fecha_inicio', 'fecha_final', 'presupuesto_asignado', 'vlr_pago_periodico', 'periodicidad_pago', 'item_pago_periodico', 'observa', 'tiempo_entrega_mat', 'val_iva', 'admin', 'imprevistos', 'utilidad', 'retegarantias', 'tiempo_meses', 'personal_solicitudes', 'crea_ods', 'crea_req', 'aprobadores_rq', 'autoriza_rq', 'personal_compras', 'poli', 'servici', 'otro_si'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id, ";
          } 
              $this->fecha_asignacion =  date('Y') . "-" . date('m')  . "-" . date('d');
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_gestion_contratos_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->documento_scfile_name, $dir_file, "documento");
              if (trim($this->documento_scfile_name) != $_test_file)
              {
                  $this->documento_scfile_name = $_test_file;
                  $this->documento = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES ('$this->numero_contrato', #$this->fecha_asignacion#, #$this->fecha_inicio#, #$this->fecha_final#, $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', EXTEND('$this->fecha_asignacion', YEAR TO DAY), EXTEND('$this->fecha_inicio', YEAR TO DAY), EXTEND('$this->fecha_final', YEAR TO DAY), $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico) VALUES (" . $NM_seq_auto . "'$this->numero_contrato', " . $this->Ini->date_delim . $this->fecha_asignacion . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_inicio . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_final . $this->Ini->date_delim1 . ", $this->presupuesto_asignado, $this->contratante, '$this->gestor_contrato', $this->tiempo_meses, '$this->objeto', '$this->interventor', $this->admin, $this->aiu, $this->estado, $this->imprevistos, '$this->observa', '$this->titulo', $this->renovacion, $this->retegarantias, $this->tipo_contrato, $this->utilidad, $this->val_iva, '$this->usuario', $this->periodicidad_pago, $this->vlr_pago_periodico, $this->sede, $this->tiempo_entrega_mat, $this->valor_facturado, '$this->crea_req', '$this->crea_ods', '$this->personal_compras', '$this->autoriza_rq', '$this->aprobadores_rq', $this->activar, '$this->personal_solicitudes', $this->item_pago_periodico)"; 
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
                              form_gestion_contratos_mob_pack_ajax_response();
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
                          form_gestion_contratos_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id =  $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->numero_contrato = $this->numero_contrato_before_qstr;
              $this->gestor_contrato = $this->gestor_contrato_before_qstr;
              $this->objeto = $this->objeto_before_qstr;
              $this->interventor = $this->interventor_before_qstr;
              $this->observa = $this->observa_before_qstr;
              $this->titulo = $this->titulo_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->crea_ods = $this->crea_ods_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_rq = $this->autoriza_rq_before_qstr;
              $this->aprobadores_rq = $this->aprobadores_rq_before_qstr;
              $this->personal_solicitudes = $this->personal_solicitudes_before_qstr;
              $this->codeudor = $this->codeudor_before_qstr;
              $this->otro_si = $this->otro_si_before_qstr;
              $this->poli = $this->poli_before_qstr;
              $this->servici = $this->servici_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->numero_contrato = $this->numero_contrato_before_qstr;
              $this->gestor_contrato = $this->gestor_contrato_before_qstr;
              $this->objeto = $this->objeto_before_qstr;
              $this->interventor = $this->interventor_before_qstr;
              $this->observa = $this->observa_before_qstr;
              $this->titulo = $this->titulo_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->crea_ods = $this->crea_ods_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_rq = $this->autoriza_rq_before_qstr;
              $this->aprobadores_rq = $this->aprobadores_rq_before_qstr;
              $this->personal_solicitudes = $this->personal_solicitudes_before_qstr;
              $this->codeudor = $this->codeudor_before_qstr;
              $this->otro_si = $this->otro_si_before_qstr;
              $this->poli = $this->poli_before_qstr;
              $this->servici = $this->servici_before_qstr;
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['importar'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id = substr($this->Db->qstr($this->id), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "contrato_id = " . $this->id . "";
              $this->form_gestion_otro_si_mob->ini_controle();
              if ($this->form_gestion_otro_si_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "contrato = " . $this->id . "";
              $this->form_gestion_polizas_mob->ini_controle();
              if ($this->form_gestion_polizas_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "contrato_id = " . $this->id . "";
              $this->form_servic_produc_contrato_mob->ini_controle();
              if ($this->form_servic_produc_contrato_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_servic_produc_contrato_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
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
                          form_gestion_contratos_mob_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['parms'] = "id?#?$this->id?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id = null === $this->id ? null : substr($this->Db->qstr($this->id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'] . ")";
          }
      }
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "inicio")
      { 
          $this->nmgp_opcao = "igual"; 
      } 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id, numero_contrato, str_replace (convert(char(10),fecha_asignacion,102), '.', '-') + ' ' + convert(char(8),fecha_asignacion,20), str_replace (convert(char(10),fecha_inicio,102), '.', '-') + ' ' + convert(char(8),fecha_inicio,20), str_replace (convert(char(10),fecha_final,102), '.', '-') + ' ' + convert(char(8),fecha_final,20), presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id, numero_contrato, convert(char(23),fecha_asignacion,121), convert(char(23),fecha_inicio,121), convert(char(23),fecha_final,121), presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id, numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id, numero_contrato, EXTEND(fecha_asignacion, YEAR TO DAY), EXTEND(fecha_inicio, YEAR TO DAY), EXTEND(fecha_final, YEAR TO DAY), presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id, numero_contrato, fecha_asignacion, fecha_inicio, fecha_final, presupuesto_asignado, contratante, gestor_contrato, tiempo_meses, objeto, interventor, admin, aiu, estado, imprevistos, observa, titulo, renovacion, retegarantias, tipo_contrato, utilidad, val_iva, usuario, periodicidad_pago, vlr_pago_periodico, sede, tiempo_entrega_mat, valor_facturado, crea_req, crea_ods, personal_compras, autoriza_rq, aprobadores_rq, activar, personal_solicitudes, item_pago_periodico from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              else  
              {
                  $aWhere[] = "id = $this->id"; 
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
          $sc_order_by = "id";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['select'] = ""; 
              } 
          } 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rs = $this->Db->Execute($nmgp_select) ; 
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
              $this->NM_ajax_info['navSummary']['reg_ini'] = 0; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = 0; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['importar'] = $this->nmgp_botoes['importar'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['importar'] = $this->nmgp_botoes['importar'] = "off";
              if ($this->aba_iframe)
              {
                  $this->NM_ajax_info['buttonDisplay']['exit'] = $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          else 
          { 
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = 1; 
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd_extr']); 
              $this->nmgp_opcao = "novo"; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->id = $rs->fields[0] ; 
              $this->nmgp_dados_select['id'] = $this->id;
              $this->numero_contrato = $rs->fields[1] ; 
              $this->nmgp_dados_select['numero_contrato'] = $this->numero_contrato;
              $this->fecha_asignacion = $rs->fields[2] ; 
              $this->nmgp_dados_select['fecha_asignacion'] = $this->fecha_asignacion;
              $this->fecha_inicio = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha_inicio'] = $this->fecha_inicio;
              $this->fecha_final = $rs->fields[4] ; 
              $this->nmgp_dados_select['fecha_final'] = $this->fecha_final;
              $this->presupuesto_asignado = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['presupuesto_asignado'] = $this->presupuesto_asignado;
              $this->contratante = $rs->fields[6] ; 
              $this->nmgp_dados_select['contratante'] = $this->contratante;
              $this->gestor_contrato = $rs->fields[7] ; 
              $this->nmgp_dados_select['gestor_contrato'] = $this->gestor_contrato;
              $this->tiempo_meses = $rs->fields[8] ; 
              $this->nmgp_dados_select['tiempo_meses'] = $this->tiempo_meses;
              $this->objeto = $rs->fields[9] ; 
              $this->nmgp_dados_select['objeto'] = $this->objeto;
              $this->interventor = $rs->fields[10] ; 
              $this->nmgp_dados_select['interventor'] = $this->interventor;
              $this->admin = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['admin'] = $this->admin;
              $this->aiu = $rs->fields[12] ; 
              $this->nmgp_dados_select['aiu'] = $this->aiu;
              $this->estado = $rs->fields[13] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->imprevistos = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['imprevistos'] = $this->imprevistos;
              $this->observa = $rs->fields[15] ; 
              $this->nmgp_dados_select['observa'] = $this->observa;
              $this->titulo = $rs->fields[16] ; 
              $this->nmgp_dados_select['titulo'] = $this->titulo;
              $this->renovacion = $rs->fields[17] ; 
              $this->nmgp_dados_select['renovacion'] = $this->renovacion;
              $this->retegarantias = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['retegarantias'] = $this->retegarantias;
              $this->tipo_contrato = $rs->fields[19] ; 
              $this->nmgp_dados_select['tipo_contrato'] = $this->tipo_contrato;
              $this->utilidad = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['utilidad'] = $this->utilidad;
              $this->val_iva = trim($rs->fields[21]) ; 
              $this->nmgp_dados_select['val_iva'] = $this->val_iva;
              $this->usuario = $rs->fields[22] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->periodicidad_pago = $rs->fields[23] ; 
              $this->nmgp_dados_select['periodicidad_pago'] = $this->periodicidad_pago;
              $this->vlr_pago_periodico = $rs->fields[24] ; 
              $this->nmgp_dados_select['vlr_pago_periodico'] = $this->vlr_pago_periodico;
              $this->sede = $rs->fields[25] ; 
              $this->nmgp_dados_select['sede'] = $this->sede;
              $this->tiempo_entrega_mat = $rs->fields[26] ; 
              $this->nmgp_dados_select['tiempo_entrega_mat'] = $this->tiempo_entrega_mat;
              $this->valor_facturado = $rs->fields[27] ; 
              $this->nmgp_dados_select['valor_facturado'] = $this->valor_facturado;
              $this->crea_req = $rs->fields[28] ; 
              $this->nmgp_dados_select['crea_req'] = $this->crea_req;
              $this->crea_ods = $rs->fields[29] ; 
              $this->nmgp_dados_select['crea_ods'] = $this->crea_ods;
              $this->personal_compras = $rs->fields[30] ; 
              $this->nmgp_dados_select['personal_compras'] = $this->personal_compras;
              $this->autoriza_rq = $rs->fields[31] ; 
              $this->nmgp_dados_select['autoriza_rq'] = $this->autoriza_rq;
              $this->aprobadores_rq = $rs->fields[32] ; 
              $this->nmgp_dados_select['aprobadores_rq'] = $this->aprobadores_rq;
              $this->activar = $rs->fields[33] ; 
              $this->nmgp_dados_select['activar'] = $this->activar;
              $this->personal_solicitudes = $rs->fields[34] ; 
              $this->nmgp_dados_select['personal_solicitudes'] = $this->personal_solicitudes;
              $this->item_pago_periodico = $rs->fields[35] ; 
              $this->nmgp_dados_select['item_pago_periodico'] = $this->item_pago_periodico;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id = (string)$this->id; 
              $this->presupuesto_asignado = (strpos(strtolower($this->presupuesto_asignado), "e")) ? (float)$this->presupuesto_asignado : $this->presupuesto_asignado; 
              $this->presupuesto_asignado = (string)$this->presupuesto_asignado; 
              $this->contratante = (string)$this->contratante; 
              $this->tiempo_meses = (string)$this->tiempo_meses; 
              $this->admin = (strpos(strtolower($this->admin), "e")) ? (float)$this->admin : $this->admin; 
              $this->admin = (string)$this->admin; 
              $this->aiu = (string)$this->aiu; 
              $this->estado = (string)$this->estado; 
              $this->imprevistos = (strpos(strtolower($this->imprevistos), "e")) ? (float)$this->imprevistos : $this->imprevistos; 
              $this->imprevistos = (string)$this->imprevistos; 
              $this->renovacion = (string)$this->renovacion; 
              $this->retegarantias = (strpos(strtolower($this->retegarantias), "e")) ? (float)$this->retegarantias : $this->retegarantias; 
              $this->retegarantias = (string)$this->retegarantias; 
              $this->tipo_contrato = (string)$this->tipo_contrato; 
              $this->utilidad = (strpos(strtolower($this->utilidad), "e")) ? (float)$this->utilidad : $this->utilidad; 
              $this->utilidad = (string)$this->utilidad; 
              $this->val_iva = (strpos(strtolower($this->val_iva), "e")) ? (float)$this->val_iva : $this->val_iva; 
              $this->val_iva = (string)$this->val_iva; 
              $this->periodicidad_pago = (string)$this->periodicidad_pago; 
              $this->vlr_pago_periodico = (string)$this->vlr_pago_periodico; 
              $this->sede = (string)$this->sede; 
              $this->tiempo_entrega_mat = (string)$this->tiempo_entrega_mat; 
              $this->valor_facturado = (string)$this->valor_facturado; 
              $this->activar = (string)$this->activar; 
              $this->item_pago_periodico = (string)$this->item_pago_periodico; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['parms'] = "id?#?$this->id?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sub_dir'][0]  = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->controle_navegacao();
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
              $this->id = "";  
              $this->nmgp_dados_form["id"] = $this->id;
              $this->numero_contrato = "";  
              $this->nmgp_dados_form["numero_contrato"] = $this->numero_contrato;
              $this->fecha_asignacion =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha_asignacion"] = $this->fecha_asignacion;
              $this->fecha_inicio = "";  
              $this->fecha_inicio_hora = "" ;  
              $this->nmgp_dados_form["fecha_inicio"] = $this->fecha_inicio;
              $this->fecha_final = "";  
              $this->fecha_final_hora = "" ;  
              $this->nmgp_dados_form["fecha_final"] = $this->fecha_final;
              $this->presupuesto_asignado = "";  
              $this->nmgp_dados_form["presupuesto_asignado"] = $this->presupuesto_asignado;
              $this->contratante = "";  
              $this->nmgp_dados_form["contratante"] = $this->contratante;
              $this->gestor_contrato = "";  
              $this->nmgp_dados_form["gestor_contrato"] = $this->gestor_contrato;
              $this->tiempo_meses = "";  
              $this->nmgp_dados_form["tiempo_meses"] = $this->tiempo_meses;
              $this->objeto = "";  
              $this->nmgp_dados_form["objeto"] = $this->objeto;
              $this->interventor = "";  
              $this->nmgp_dados_form["interventor"] = $this->interventor;
              $this->admin = "";  
              $this->nmgp_dados_form["admin"] = $this->admin;
              $this->aiu = "";  
              $this->nmgp_dados_form["aiu"] = $this->aiu;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->imprevistos = "";  
              $this->nmgp_dados_form["imprevistos"] = $this->imprevistos;
              $this->observa = "";  
              $this->nmgp_dados_form["observa"] = $this->observa;
              $this->titulo = "";  
              $this->nmgp_dados_form["titulo"] = $this->titulo;
              $this->renovacion = "";  
              $this->nmgp_dados_form["renovacion"] = $this->renovacion;
              $this->retegarantias = "";  
              $this->nmgp_dados_form["retegarantias"] = $this->retegarantias;
              $this->tipo_contrato = "";  
              $this->nmgp_dados_form["tipo_contrato"] = $this->tipo_contrato;
              $this->utilidad = "";  
              $this->nmgp_dados_form["utilidad"] = $this->utilidad;
              $this->val_iva = "";  
              $this->nmgp_dados_form["val_iva"] = $this->val_iva;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->periodicidad_pago = "";  
              $this->nmgp_dados_form["periodicidad_pago"] = $this->periodicidad_pago;
              $this->vlr_pago_periodico = "";  
              $this->nmgp_dados_form["vlr_pago_periodico"] = $this->vlr_pago_periodico;
              $this->sede = "";  
              $this->nmgp_dados_form["sede"] = $this->sede;
              $this->tiempo_entrega_mat = "";  
              $this->nmgp_dados_form["tiempo_entrega_mat"] = $this->tiempo_entrega_mat;
              $this->valor_facturado = "";  
              $this->nmgp_dados_form["valor_facturado"] = $this->valor_facturado;
              $this->crea_req = "";  
              $this->nmgp_dados_form["crea_req"] = $this->crea_req;
              $this->crea_ods = "";  
              $this->nmgp_dados_form["crea_ods"] = $this->crea_ods;
              $this->personal_compras = "";  
              $this->nmgp_dados_form["personal_compras"] = $this->personal_compras;
              $this->autoriza_rq = "";  
              $this->nmgp_dados_form["autoriza_rq"] = $this->autoriza_rq;
              $this->aprobadores_rq = "";  
              $this->nmgp_dados_form["aprobadores_rq"] = $this->aprobadores_rq;
              $this->activar = "";  
              $this->nmgp_dados_form["activar"] = $this->activar;
              $this->personal_solicitudes = "";  
              $this->nmgp_dados_form["personal_solicitudes"] = $this->personal_solicitudes;
              $this->item_pago_periodico = "";  
              $this->nmgp_dados_form["item_pago_periodico"] = $this->item_pago_periodico;
              $this->codeudor = "";  
              $this->nmgp_dados_form["codeudor"] = $this->codeudor;
              $this->documento = "";  
              $this->documento_ul_name = "" ;  
              $this->documento_ul_type = "" ;  
              $this->nmgp_dados_form["documento"] = $this->documento;
              $this->otro_si = "";  
              $this->nmgp_dados_form["otro_si"] = $this->otro_si;
              $this->poli = "";  
              $this->nmgp_dados_form["poli"] = $this->poli;
              $this->servici = "";  
              $this->nmgp_dados_form["servici"] = $this->servici;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_polizas_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_servic_produc_contrato_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_otro_si_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['id'] =  $this->id;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dados_select'];
           $this->SC_log_arr['fields']['numero_contrato']['0'] =  $nmgp_dados_select['numero_contrato'];
           $this->SC_log_arr['fields']['fecha_asignacion']['0'] =  $nmgp_dados_select['fecha_asignacion'];
           $this->SC_log_arr['fields']['fecha_inicio']['0'] =  $nmgp_dados_select['fecha_inicio'];
           $this->SC_log_arr['fields']['fecha_final']['0'] =  $nmgp_dados_select['fecha_final'];
           $this->SC_log_arr['fields']['presupuesto_asignado']['0'] =  $nmgp_dados_select['presupuesto_asignado'];
           $this->SC_log_arr['fields']['contratante']['0'] =  $nmgp_dados_select['contratante'];
           $this->SC_log_arr['fields']['gestor_contrato']['0'] =  $nmgp_dados_select['gestor_contrato'];
           $this->SC_log_arr['fields']['tiempo_meses']['0'] =  $nmgp_dados_select['tiempo_meses'];
           $this->SC_log_arr['fields']['objeto']['0'] =  $nmgp_dados_select['objeto'];
           $this->SC_log_arr['fields']['interventor']['0'] =  $nmgp_dados_select['interventor'];
           $this->SC_log_arr['fields']['admin']['0'] =  $nmgp_dados_select['admin'];
           $this->SC_log_arr['fields']['aiu']['0'] =  $nmgp_dados_select['aiu'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['imprevistos']['0'] =  $nmgp_dados_select['imprevistos'];
           $this->SC_log_arr['fields']['observa']['0'] =  $nmgp_dados_select['observa'];
           $this->SC_log_arr['fields']['titulo']['0'] =  $nmgp_dados_select['titulo'];
           $this->SC_log_arr['fields']['renovacion']['0'] =  $nmgp_dados_select['renovacion'];
           $this->SC_log_arr['fields']['retegarantias']['0'] =  $nmgp_dados_select['retegarantias'];
           $this->SC_log_arr['fields']['tipo_contrato']['0'] =  $nmgp_dados_select['tipo_contrato'];
           $this->SC_log_arr['fields']['utilidad']['0'] =  $nmgp_dados_select['utilidad'];
           $this->SC_log_arr['fields']['val_iva']['0'] =  $nmgp_dados_select['val_iva'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['periodicidad_pago']['0'] =  $nmgp_dados_select['periodicidad_pago'];
           $this->SC_log_arr['fields']['vlr_pago_periodico']['0'] =  $nmgp_dados_select['vlr_pago_periodico'];
           $this->SC_log_arr['fields']['sede']['0'] =  $nmgp_dados_select['sede'];
           $this->SC_log_arr['fields']['tiempo_entrega_mat']['0'] =  $nmgp_dados_select['tiempo_entrega_mat'];
           $this->SC_log_arr['fields']['valor_facturado']['0'] =  $nmgp_dados_select['valor_facturado'];
           $this->SC_log_arr['fields']['crea_req']['0'] =  $nmgp_dados_select['crea_req'];
           $this->SC_log_arr['fields']['crea_ods']['0'] =  $nmgp_dados_select['crea_ods'];
           $this->SC_log_arr['fields']['personal_compras']['0'] =  $nmgp_dados_select['personal_compras'];
           $this->SC_log_arr['fields']['autoriza_rq']['0'] =  $nmgp_dados_select['autoriza_rq'];
           $this->SC_log_arr['fields']['aprobadores_rq']['0'] =  $nmgp_dados_select['aprobadores_rq'];
           $this->SC_log_arr['fields']['activar']['0'] =  $nmgp_dados_select['activar'];
           $this->SC_log_arr['fields']['personal_solicitudes']['0'] =  $nmgp_dados_select['personal_solicitudes'];
           $this->SC_log_arr['fields']['item_pago_periodico']['0'] =  $nmgp_dados_select['item_pago_periodico'];
           $this->SC_log_arr['fields']['codeudor']['0'] =  $nmgp_dados_select['codeudor'];
           $this->SC_log_arr['fields']['otro_si']['0'] =  $nmgp_dados_select['otro_si'];
           $this->SC_log_arr['fields']['poli']['0'] =  $nmgp_dados_select['poli'];
           $this->SC_log_arr['fields']['servici']['0'] =  $nmgp_dados_select['servici'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['numero_contrato']['1'] =  $this->numero_contrato;
       $this->SC_log_arr['fields']['fecha_asignacion']['1'] =  $this->fecha_asignacion;
       $this->SC_log_arr['fields']['fecha_inicio']['1'] =  $this->fecha_inicio;
       $this->SC_log_arr['fields']['fecha_final']['1'] =  $this->fecha_final;
       $this->SC_log_arr['fields']['presupuesto_asignado']['1'] =  $this->presupuesto_asignado;
       $this->SC_log_arr['fields']['contratante']['1'] =  $this->contratante;
       $this->SC_log_arr['fields']['gestor_contrato']['1'] =  $this->gestor_contrato;
       $this->SC_log_arr['fields']['tiempo_meses']['1'] =  $this->tiempo_meses;
       $this->SC_log_arr['fields']['objeto']['1'] =  $this->objeto;
       $this->SC_log_arr['fields']['interventor']['1'] =  $this->interventor;
       $this->SC_log_arr['fields']['admin']['1'] =  $this->admin;
       $this->SC_log_arr['fields']['aiu']['1'] =  $this->aiu;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['imprevistos']['1'] =  $this->imprevistos;
       $this->SC_log_arr['fields']['observa']['1'] =  $this->observa;
       $this->SC_log_arr['fields']['titulo']['1'] =  $this->titulo;
       $this->SC_log_arr['fields']['renovacion']['1'] =  $this->renovacion;
       $this->SC_log_arr['fields']['retegarantias']['1'] =  $this->retegarantias;
       $this->SC_log_arr['fields']['tipo_contrato']['1'] =  $this->tipo_contrato;
       $this->SC_log_arr['fields']['utilidad']['1'] =  $this->utilidad;
       $this->SC_log_arr['fields']['val_iva']['1'] =  $this->val_iva;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['periodicidad_pago']['1'] =  $this->periodicidad_pago;
       $this->SC_log_arr['fields']['vlr_pago_periodico']['1'] =  $this->vlr_pago_periodico;
       $this->SC_log_arr['fields']['sede']['1'] =  $this->sede;
       $this->SC_log_arr['fields']['tiempo_entrega_mat']['1'] =  $this->tiempo_entrega_mat;
       $this->SC_log_arr['fields']['valor_facturado']['1'] =  $this->valor_facturado;
       $this->SC_log_arr['fields']['crea_req']['1'] =  $this->crea_req;
       $this->SC_log_arr['fields']['crea_ods']['1'] =  $this->crea_ods;
       $this->SC_log_arr['fields']['personal_compras']['1'] =  $this->personal_compras;
       $this->SC_log_arr['fields']['autoriza_rq']['1'] =  $this->autoriza_rq;
       $this->SC_log_arr['fields']['aprobadores_rq']['1'] =  $this->aprobadores_rq;
       $this->SC_log_arr['fields']['activar']['1'] =  $this->activar;
       $this->SC_log_arr['fields']['personal_solicitudes']['1'] =  $this->personal_solicitudes;
       $this->SC_log_arr['fields']['item_pago_periodico']['1'] =  $this->item_pago_periodico;
       $this->SC_log_arr['fields']['codeudor']['1'] =  $this->codeudor;
       $this->SC_log_arr['fields']['otro_si']['1'] =  $this->otro_si;
       $this->SC_log_arr['fields']['poli']['1'] =  $this->poli;
       $this->SC_log_arr['fields']['servici']['1'] =  $this->servici;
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
       $Log_labels['numero_contrato'] =  "Codigo";
       $Log_labels['fecha_asignacion'] =  "Fecha Creación";
       $Log_labels['fecha_inicio'] =  "Fecha Inicio";
       $Log_labels['fecha_final'] =  "Fecha Final";
       $Log_labels['presupuesto_asignado'] =  "Monto del Contrato";
       $Log_labels['contratante'] =  "Cliente";
       $Log_labels['gestor_contrato'] =  "Administrador del contrato";
       $Log_labels['tiempo_meses'] =  "Tiempo Meses";
       $Log_labels['objeto'] =  "Objeto";
       $Log_labels['interventor'] =  "Empresa contratista";
       $Log_labels['admin'] =  "Administración (%)";
       $Log_labels['aiu'] =  "AIU";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['imprevistos'] =  "Imprevistos (%)";
       $Log_labels['observa'] =  "Observación";
       $Log_labels['titulo'] =  "Titulo";
       $Log_labels['renovacion'] =  "Renovación automática";
       $Log_labels['retegarantias'] =  "Retegarantias (%)";
       $Log_labels['tipo_contrato'] =  "Tipo Contrato";
       $Log_labels['utilidad'] =  "Utilidad (%)";
       $Log_labels['val_iva'] =  "I.V.A (%)";
       $Log_labels['usuario'] =  "Usuario";
       $Log_labels['periodicidad_pago'] =  "Periodicidad de pago";
       $Log_labels['vlr_pago_periodico'] =  "Valor pago periodico";
       $Log_labels['sede'] =  "Sede";
       $Log_labels['tiempo_entrega_mat'] =  "Tiempo para entrega de materiales (días)";
       $Log_labels['valor_facturado'] =  "Valor Facturado";
       $Log_labels['crea_req'] =  "Personal encargado de crear requisiciones";
       $Log_labels['crea_ods'] =  "Autorizado para crear ordenes de servicio";
       $Log_labels['personal_compras'] =  "Personal  encargado para realizar compras";
       $Log_labels['autoriza_rq'] =  "Personal autorizado para requisiciones";
       $Log_labels['aprobadores_rq'] =  "Personal autorizado para aprobar requisiciones";
       $Log_labels['activar'] =  "Desactivar Contrato";
       $Log_labels['personal_solicitudes'] =  "Personal Encargado para solicitar materiales";
       $Log_labels['item_pago_periodico'] =  "Item Pago Periodico";
       $Log_labels['codeudor'] =  "codeudor";
       $Log_labels['otro_si'] =  "";
       $Log_labels['poli'] =  "poliz";
       $Log_labels['servici'] =  "servici";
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['record_state'][$sc_seq_vert]['buttons']['update'];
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_gestion_contratos_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
        $this->initFormPages();
        include_once("form_gestion_contratos_mob_form0.php");
        include_once("form_gestion_contratos_mob_form1.php");
        include_once("form_gestion_contratos_mob_form2.php");
        include_once("form_gestion_contratos_mob_form3.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'Pag2' => '1',
                        'Pag5' => '2',
                        'Pag6' => '3',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                                3 => 'on',
                                4 => 'on',
                                5 => 'on',
                                6 => 'on',
                                7 => 'on',
                                8 => 'on',
                        ),
                        'Pag2' => array(
                                9 => 'on',
                        ),
                        'Pag5' => array(
                                10 => 'on',
                        ),
                        'Pag6' => array(
                                11 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag1',
                        4 => 'Pag1',
                        5 => 'Pag1',
                        6 => 'Pag1',
                        7 => 'Pag1',
                        8 => 'Pag1',
                        9 => 'Pag2',
                        10 => 'Pag5',
                        11 => 'Pag6',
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id", "numero_contrato", "fecha_asignacion", "fecha_inicio", "fecha_final", "presupuesto_asignado", "contratante", "gestor_contrato", "tiempo_meses"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['csrf_token'];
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

   function Form_lookup_tipo_contrato()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, titulo  FROM tipos_gestion_contrato  ORDER BY titulo";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_tipo_contrato'][] = $rs->fields[0];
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
   function Form_lookup_sede()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT codigoempresa, concat(centrocostos, '  ',razonsocial)  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos&'  '&razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_sede'][] = $rs->fields[0];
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
   function Form_lookup_gestor_contrato()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_gestor_contrato'][] = $rs->fields[0];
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
   function Form_lookup_activar()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_periodicidad_pago()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Diario?#?1?#?N?@?";
       $nmgp_def_dados .= "Semanal?#?2?#?N?@?";
       $nmgp_def_dados .= "Quincenal?#?3?#?N?@?";
       $nmgp_def_dados .= "Mensual?#?4?#?N?@?";
       $nmgp_def_dados .= "Bimensual?#?5?#?N?@?";
       $nmgp_def_dados .= "Semestral?#?6?#?N?@?";
       $nmgp_def_dados .= "Anual?#?7?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_personal_solicitudes()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_solicitudes'][] = $rs->fields[0];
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
   function Form_lookup_crea_ods()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_ods'][] = $rs->fields[0];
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
   function Form_lookup_crea_req()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_crea_req'][] = $rs->fields[0];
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
   function Form_lookup_aprobadores_rq()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_aprobadores_rq'][] = $rs->fields[0];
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
   function Form_lookup_autoriza_rq()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_autoriza_rq'][] = $rs->fields[0];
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
   function Form_lookup_personal_compras()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['Lookup_personal_compras'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_gestion_contratos_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "numero_contrato", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_asignacion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_inicio", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_final", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "presupuesto_asignado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_contratante($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "contratante", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_gestor_contrato($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "gestor_contrato", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tiempo_meses", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_gestion_contratos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['total'] = $qt_geral_reg_form_gestion_contratos_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_gestion_contratos_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_gestion_contratos_mob_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "presupuesto_asignado";$nm_numeric[] = "contratante";$nm_numeric[] = "tiempo_meses";$nm_numeric[] = "admin";$nm_numeric[] = "aiu";$nm_numeric[] = "estado";$nm_numeric[] = "imprevistos";$nm_numeric[] = "renovacion";$nm_numeric[] = "retegarantias";$nm_numeric[] = "tipo_contrato";$nm_numeric[] = "utilidad";$nm_numeric[] = "val_iva";$nm_numeric[] = "periodicidad_pago";$nm_numeric[] = "vlr_pago_periodico";$nm_numeric[] = "sede";$nm_numeric[] = "tiempo_entrega_mat";$nm_numeric[] = "valor_facturado";$nm_numeric[] = "activar";$nm_numeric[] = "item_pago_periodico";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_asignacion'] = "date";$Nm_datas['fecha_inicio'] = "date";$Nm_datas['fecha_final'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['SC_sep_date1'];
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
   function SC_lookup_contratante($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + '  ' + razon_social, id_cliente FROM clientes WHERE (identificacion + '  ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion,'  ',razon_social), id_cliente FROM clientes WHERE (concat(identificacion,'  ',razon_social) LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&'  '&razon_social, id_cliente FROM clientes WHERE (identificacion&'  '&razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||'  '||razon_social, id_cliente FROM clientes WHERE (identificacion||'  '||razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + '  ' + razon_social, id_cliente FROM clientes WHERE (identificacion + '  ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||'  '||razon_social, id_cliente FROM clientes WHERE (identificacion||'  '||razon_social LIKE '%$campo%')" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||'  '||razon_social, id_cliente FROM clientes WHERE (identificacion||'  '||razon_social LIKE '%$campo%')" ; 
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
   function SC_lookup_gestor_contrato($condicao, $campo)
   {
       return false;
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
       $nmgp_saida_form = "form_gestion_contratos_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_gestion_contratos_mob_fim.php";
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
       form_gestion_contratos_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos_mob']['masterValue']);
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

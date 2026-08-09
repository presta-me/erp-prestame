<?php
//
class form_empleados_2_mob_apl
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
   var $id_t;
   var $id_empleado;
   var $primer_nombre;
   var $segundo_nombre;
   var $primer_apellido;
   var $segundo_apellido;
   var $sexo;
   var $sexo_1;
   var $direccion;
   var $estadociv;
   var $estadociv_1;
   var $fnacimiento;
   var $telefono;
   var $celular;
   var $mail;
   var $cargo;
   var $cargo_1;
   var $salario;
   var $fecha_ing;
   var $fechafin;
   var $lugarnac;
   var $tipocont;
   var $tipocont_1;
   var $ccost;
   var $ccost_1;
   var $eps;
   var $eps_1;
   var $fechaeps;
   var $arl;
   var $arl_1;
   var $fechaarl;
   var $fpen;
   var $fpen_1;
   var $fechapen;
   var $caja;
   var $caja_1;
   var $fechacaja;
   var $riesgo;
   var $riesgo_1;
   var $activo;
   var $activo_1;
   var $formapago;
   var $estrato;
   var $estrato_1;
   var $escolaridad;
   var $tipo_sangre;
   var $tipo_sangre_1;
   var $fecharetiro;
   var $motivoret;
   var $motivoret_1;
   var $foto;
   var $foto_scfile_name;
   var $foto_ul_name;
   var $foto_scfile_type;
   var $foto_ul_type;
   var $foto_limpa;
   var $foto_salva;
   var $out_foto;
   var $out1_foto;
   var $banco;
   var $banco_1;
   var $ncuenta;
   var $tipocuenta;
   var $tipocuenta_1;
   var $nrocarnet;
   var $fexpcarnet;
   var $fvencecarnet;
   var $profesion;
   var $observacion;
   var $empresa;
   var $empresa_1;
   var $fondocesan;
   var $fondocesan_1;
   var $fechafondocesa;
   var $identificatipo;
   var $identificatipo_1;
   var $rh;
   var $rh_1;
   var $casa_propia;
   var $pratica_deporte;
   var $pratica_deporte_1;
   var $cual_deporte;
   var $alergico;
   var $alergico_1;
   var $nombre_alergia;
   var $personas_acargo;
   var $num_hijos;
   var $firma_digital;
   var $firma_digital_scfile_name;
   var $firma_digital_ul_name;
   var $firma_digital_scfile_type;
   var $firma_digital_ul_type;
   var $firma_digital_limpa;
   var $firma_digital_salva;
   var $out_firma_digital;
   var $tipo_parametro;
   var $tipo_parametro_1;
   var $immediate_boss;
   var $cap;
   var $presentacion;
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
          if (isset($this->NM_ajax_info['param']['activo']))
          {
              $this->activo = $this->NM_ajax_info['param']['activo'];
          }
          if (isset($this->NM_ajax_info['param']['alergico']))
          {
              $this->alergico = $this->NM_ajax_info['param']['alergico'];
          }
          if (isset($this->NM_ajax_info['param']['arl']))
          {
              $this->arl = $this->NM_ajax_info['param']['arl'];
          }
          if (isset($this->NM_ajax_info['param']['banco']))
          {
              $this->banco = $this->NM_ajax_info['param']['banco'];
          }
          if (isset($this->NM_ajax_info['param']['caja']))
          {
              $this->caja = $this->NM_ajax_info['param']['caja'];
          }
          if (isset($this->NM_ajax_info['param']['cap']))
          {
              $this->cap = $this->NM_ajax_info['param']['cap'];
          }
          if (isset($this->NM_ajax_info['param']['cargo']))
          {
              $this->cargo = $this->NM_ajax_info['param']['cargo'];
          }
          if (isset($this->NM_ajax_info['param']['casa_propia']))
          {
              $this->casa_propia = $this->NM_ajax_info['param']['casa_propia'];
          }
          if (isset($this->NM_ajax_info['param']['ccost']))
          {
              $this->ccost = $this->NM_ajax_info['param']['ccost'];
          }
          if (isset($this->NM_ajax_info['param']['celular']))
          {
              $this->celular = $this->NM_ajax_info['param']['celular'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['cual_deporte']))
          {
              $this->cual_deporte = $this->NM_ajax_info['param']['cual_deporte'];
          }
          if (isset($this->NM_ajax_info['param']['direccion']))
          {
              $this->direccion = $this->NM_ajax_info['param']['direccion'];
          }
          if (isset($this->NM_ajax_info['param']['empresa']))
          {
              $this->empresa = $this->NM_ajax_info['param']['empresa'];
          }
          if (isset($this->NM_ajax_info['param']['eps']))
          {
              $this->eps = $this->NM_ajax_info['param']['eps'];
          }
          if (isset($this->NM_ajax_info['param']['escolaridad']))
          {
              $this->escolaridad = $this->NM_ajax_info['param']['escolaridad'];
          }
          if (isset($this->NM_ajax_info['param']['estadociv']))
          {
              $this->estadociv = $this->NM_ajax_info['param']['estadociv'];
          }
          if (isset($this->NM_ajax_info['param']['estrato']))
          {
              $this->estrato = $this->NM_ajax_info['param']['estrato'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_ing']))
          {
              $this->fecha_ing = $this->NM_ajax_info['param']['fecha_ing'];
          }
          if (isset($this->NM_ajax_info['param']['fechaarl']))
          {
              $this->fechaarl = $this->NM_ajax_info['param']['fechaarl'];
          }
          if (isset($this->NM_ajax_info['param']['fechacaja']))
          {
              $this->fechacaja = $this->NM_ajax_info['param']['fechacaja'];
          }
          if (isset($this->NM_ajax_info['param']['fechaeps']))
          {
              $this->fechaeps = $this->NM_ajax_info['param']['fechaeps'];
          }
          if (isset($this->NM_ajax_info['param']['fechafin']))
          {
              $this->fechafin = $this->NM_ajax_info['param']['fechafin'];
          }
          if (isset($this->NM_ajax_info['param']['fechafondocesa']))
          {
              $this->fechafondocesa = $this->NM_ajax_info['param']['fechafondocesa'];
          }
          if (isset($this->NM_ajax_info['param']['fechapen']))
          {
              $this->fechapen = $this->NM_ajax_info['param']['fechapen'];
          }
          if (isset($this->NM_ajax_info['param']['fexpcarnet']))
          {
              $this->fexpcarnet = $this->NM_ajax_info['param']['fexpcarnet'];
          }
          if (isset($this->NM_ajax_info['param']['firma_digital']))
          {
              $this->firma_digital = $this->NM_ajax_info['param']['firma_digital'];
          }
          if (isset($this->NM_ajax_info['param']['firma_digital_limpa']))
          {
              $this->firma_digital_limpa = $this->NM_ajax_info['param']['firma_digital_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['firma_digital_salva']))
          {
              $this->firma_digital_salva = $this->NM_ajax_info['param']['firma_digital_salva'];
          }
          if (isset($this->NM_ajax_info['param']['firma_digital_ul_name']))
          {
              $this->firma_digital_ul_name = $this->NM_ajax_info['param']['firma_digital_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['firma_digital_ul_type']))
          {
              $this->firma_digital_ul_type = $this->NM_ajax_info['param']['firma_digital_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['fnacimiento']))
          {
              $this->fnacimiento = $this->NM_ajax_info['param']['fnacimiento'];
          }
          if (isset($this->NM_ajax_info['param']['fondocesan']))
          {
              $this->fondocesan = $this->NM_ajax_info['param']['fondocesan'];
          }
          if (isset($this->NM_ajax_info['param']['formapago']))
          {
              $this->formapago = $this->NM_ajax_info['param']['formapago'];
          }
          if (isset($this->NM_ajax_info['param']['foto']))
          {
              $this->foto = $this->NM_ajax_info['param']['foto'];
          }
          if (isset($this->NM_ajax_info['param']['foto_limpa']))
          {
              $this->foto_limpa = $this->NM_ajax_info['param']['foto_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['foto_salva']))
          {
              $this->foto_salva = $this->NM_ajax_info['param']['foto_salva'];
          }
          if (isset($this->NM_ajax_info['param']['foto_ul_name']))
          {
              $this->foto_ul_name = $this->NM_ajax_info['param']['foto_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['foto_ul_type']))
          {
              $this->foto_ul_type = $this->NM_ajax_info['param']['foto_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['fpen']))
          {
              $this->fpen = $this->NM_ajax_info['param']['fpen'];
          }
          if (isset($this->NM_ajax_info['param']['fvencecarnet']))
          {
              $this->fvencecarnet = $this->NM_ajax_info['param']['fvencecarnet'];
          }
          if (isset($this->NM_ajax_info['param']['id_empleado']))
          {
              $this->id_empleado = $this->NM_ajax_info['param']['id_empleado'];
          }
          if (isset($this->NM_ajax_info['param']['id_t']))
          {
              $this->id_t = $this->NM_ajax_info['param']['id_t'];
          }
          if (isset($this->NM_ajax_info['param']['identificatipo']))
          {
              $this->identificatipo = $this->NM_ajax_info['param']['identificatipo'];
          }
          if (isset($this->NM_ajax_info['param']['immediate_boss']))
          {
              $this->immediate_boss = $this->NM_ajax_info['param']['immediate_boss'];
          }
          if (isset($this->NM_ajax_info['param']['lugarnac']))
          {
              $this->lugarnac = $this->NM_ajax_info['param']['lugarnac'];
          }
          if (isset($this->NM_ajax_info['param']['mail']))
          {
              $this->mail = $this->NM_ajax_info['param']['mail'];
          }
          if (isset($this->NM_ajax_info['param']['motivoret']))
          {
              $this->motivoret = $this->NM_ajax_info['param']['motivoret'];
          }
          if (isset($this->NM_ajax_info['param']['ncuenta']))
          {
              $this->ncuenta = $this->NM_ajax_info['param']['ncuenta'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_alergia']))
          {
              $this->nombre_alergia = $this->NM_ajax_info['param']['nombre_alergia'];
          }
          if (isset($this->NM_ajax_info['param']['nrocarnet']))
          {
              $this->nrocarnet = $this->NM_ajax_info['param']['nrocarnet'];
          }
          if (isset($this->NM_ajax_info['param']['num_hijos']))
          {
              $this->num_hijos = $this->NM_ajax_info['param']['num_hijos'];
          }
          if (isset($this->NM_ajax_info['param']['observacion']))
          {
              $this->observacion = $this->NM_ajax_info['param']['observacion'];
          }
          if (isset($this->NM_ajax_info['param']['personas_acargo']))
          {
              $this->personas_acargo = $this->NM_ajax_info['param']['personas_acargo'];
          }
          if (isset($this->NM_ajax_info['param']['pratica_deporte']))
          {
              $this->pratica_deporte = $this->NM_ajax_info['param']['pratica_deporte'];
          }
          if (isset($this->NM_ajax_info['param']['presentacion']))
          {
              $this->presentacion = $this->NM_ajax_info['param']['presentacion'];
          }
          if (isset($this->NM_ajax_info['param']['primer_apellido']))
          {
              $this->primer_apellido = $this->NM_ajax_info['param']['primer_apellido'];
          }
          if (isset($this->NM_ajax_info['param']['primer_nombre']))
          {
              $this->primer_nombre = $this->NM_ajax_info['param']['primer_nombre'];
          }
          if (isset($this->NM_ajax_info['param']['profesion']))
          {
              $this->profesion = $this->NM_ajax_info['param']['profesion'];
          }
          if (isset($this->NM_ajax_info['param']['rh']))
          {
              $this->rh = $this->NM_ajax_info['param']['rh'];
          }
          if (isset($this->NM_ajax_info['param']['riesgo']))
          {
              $this->riesgo = $this->NM_ajax_info['param']['riesgo'];
          }
          if (isset($this->NM_ajax_info['param']['salario']))
          {
              $this->salario = $this->NM_ajax_info['param']['salario'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['segundo_apellido']))
          {
              $this->segundo_apellido = $this->NM_ajax_info['param']['segundo_apellido'];
          }
          if (isset($this->NM_ajax_info['param']['segundo_nombre']))
          {
              $this->segundo_nombre = $this->NM_ajax_info['param']['segundo_nombre'];
          }
          if (isset($this->NM_ajax_info['param']['sexo']))
          {
              $this->sexo = $this->NM_ajax_info['param']['sexo'];
          }
          if (isset($this->NM_ajax_info['param']['telefono']))
          {
              $this->telefono = $this->NM_ajax_info['param']['telefono'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_parametro']))
          {
              $this->tipo_parametro = $this->NM_ajax_info['param']['tipo_parametro'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_sangre']))
          {
              $this->tipo_sangre = $this->NM_ajax_info['param']['tipo_sangre'];
          }
          if (isset($this->NM_ajax_info['param']['tipocont']))
          {
              $this->tipocont = $this->NM_ajax_info['param']['tipocont'];
          }
          if (isset($this->NM_ajax_info['param']['tipocuenta']))
          {
              $this->tipocuenta = $this->NM_ajax_info['param']['tipocuenta'];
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
      if (isset($this->empkey) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($this->nit_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_POST["empkey"]) && isset($this->empkey)) 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($_POST["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_GET["empkey"]) && isset($this->empkey)) 
      {
          $_SESSION['empkey'] = $this->empkey;
      }
      if (isset($_GET["nit_emp"]) && isset($this->nit_emp)) 
      {
          $_SESSION['nit_emp'] = $this->nit_emp;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['embutida_parms']);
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
                 nm_limpa_str_form_empleados_2_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->empkey)) 
          {
              $_SESSION['empkey'] = $this->empkey;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->empkey)) 
          {
              $_SESSION['empkey'] = $this->empkey;
          }
          if (isset($this->nit_emp)) 
          {
              $_SESSION['nit_emp'] = $this->nit_emp;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_empleados_2_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'on';
     ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['upload_field_info']['foto'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_empleados_2_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '164',
          'upload_file_width'  => '150',
          'upload_file_aspect' => 'S',
          'upload_file_type'   => 'I',
      );

      $_SESSION['sc_session'][$script_case_init]['form_empleados_2_mob']['upload_field_info']['firma_digital'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_empleados_2_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(png|jpg)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '0',
          'upload_file_width'  => '0',
          'upload_file_aspect' => 'S',
          'upload_file_type'   => 'I',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_empleados_2_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_empleados_2_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empleados_2_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empleados_2_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_empleados_2_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empleados_2_mob']['label'] = "Actualizar empleado";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_empleados_2_mob")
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


      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['form_empleados_2_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_empleados_2_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['foto_ul_name']) && '' != $this->NM_ajax_info['param']['foto_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->foto_ul_name]))
          {
              $this->NM_ajax_info['param']['foto_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->foto_ul_name];
          }
          $this->foto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['foto_ul_name'];
          $this->foto_scfile_name = substr($this->NM_ajax_info['param']['foto_ul_name'], 12);
          $this->foto_scfile_type = $this->NM_ajax_info['param']['foto_ul_type'];
          $this->foto_ul_name = $this->NM_ajax_info['param']['foto_ul_name'];
          $this->foto_ul_type = $this->NM_ajax_info['param']['foto_ul_type'];
      }
      elseif (isset($this->foto_ul_name) && '' != $this->foto_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->foto_ul_name]))
          {
              $this->foto_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->foto_ul_name];
          }
          $this->foto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->foto_ul_name;
          $this->foto_scfile_name = substr($this->foto_ul_name, 12);
          $this->foto_scfile_type = $this->foto_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['firma_digital_ul_name']) && '' != $this->NM_ajax_info['param']['firma_digital_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->firma_digital_ul_name]))
          {
              $this->NM_ajax_info['param']['firma_digital_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->firma_digital_ul_name];
          }
          $this->firma_digital = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['firma_digital_ul_name'];
          $this->firma_digital_scfile_name = substr($this->NM_ajax_info['param']['firma_digital_ul_name'], 12);
          $this->firma_digital_scfile_type = $this->NM_ajax_info['param']['firma_digital_ul_type'];
          $this->firma_digital_ul_name = $this->NM_ajax_info['param']['firma_digital_ul_name'];
          $this->firma_digital_ul_type = $this->NM_ajax_info['param']['firma_digital_ul_type'];
      }
      elseif (isset($this->firma_digital_ul_name) && '' != $this->firma_digital_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->firma_digital_ul_name]))
          {
              $this->firma_digital_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_field_ul_name'][$this->firma_digital_ul_name];
          }
          $this->firma_digital = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->firma_digital_ul_name;
          $this->firma_digital_scfile_name = substr($this->firma_digital_ul_name, 12);
          $this->firma_digital_scfile_type = $this->firma_digital_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto']      = 'on';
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
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_orig'] = " where id_t= " . $_SESSION['empkey'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_pesq'] = " where id_t= " . $_SESSION['empkey'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empleados_2_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_empleados_2_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_empleados_2_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form'];
          if (!isset($this->id_t)){$this->id_t = $this->nmgp_dados_form['id_t'];} 
          if (!isset($this->fecharetiro)){$this->fecharetiro = $this->nmgp_dados_form['fecharetiro'];} 
          if ($this->nmgp_opcao == "incluir" && $this->nmgp_dados_form['presentacion'] != "null"){$this->presentacion = $this->nmgp_dados_form['presentacion'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_empleados_2_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_empleados_2/form_empleados_2_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_empleados_2_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_empleados_2_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_empleados_2_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_empleados_2/form_empleados_2_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_empleados_2_mob_erro.class.php"); 
      }
      $this->Erro      = new form_empleados_2_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao']))
         { 
             if ($this->id_t != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_empleados_2_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empleados_capacitacion_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empleados_capacitacion_mob') . "/form_empleados_capacitacion_mob_apl.php");
          $this->form_empleados_capacitacion_mob = new form_empleados_capacitacion_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id_empleado)) { $this->nm_limpa_alfa($this->id_empleado); }
      if (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
      if (isset($this->segundo_nombre)) { $this->nm_limpa_alfa($this->segundo_nombre); }
      if (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
      if (isset($this->segundo_apellido)) { $this->nm_limpa_alfa($this->segundo_apellido); }
      if (isset($this->sexo)) { $this->nm_limpa_alfa($this->sexo); }
      if (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
      if (isset($this->estadociv)) { $this->nm_limpa_alfa($this->estadociv); }
      if (isset($this->telefono)) { $this->nm_limpa_alfa($this->telefono); }
      if (isset($this->celular)) { $this->nm_limpa_alfa($this->celular); }
      if (isset($this->mail)) { $this->nm_limpa_alfa($this->mail); }
      if (isset($this->cargo)) { $this->nm_limpa_alfa($this->cargo); }
      if (isset($this->salario)) { $this->nm_limpa_alfa($this->salario); }
      if (isset($this->lugarnac)) { $this->nm_limpa_alfa($this->lugarnac); }
      if (isset($this->tipocont)) { $this->nm_limpa_alfa($this->tipocont); }
      if (isset($this->ccost)) { $this->nm_limpa_alfa($this->ccost); }
      if (isset($this->eps)) { $this->nm_limpa_alfa($this->eps); }
      if (isset($this->arl)) { $this->nm_limpa_alfa($this->arl); }
      if (isset($this->fpen)) { $this->nm_limpa_alfa($this->fpen); }
      if (isset($this->caja)) { $this->nm_limpa_alfa($this->caja); }
      if (isset($this->riesgo)) { $this->nm_limpa_alfa($this->riesgo); }
      if (isset($this->activo)) { $this->nm_limpa_alfa($this->activo); }
      if (isset($this->formapago)) { $this->nm_limpa_alfa($this->formapago); }
      if (isset($this->estrato)) { $this->nm_limpa_alfa($this->estrato); }
      if (isset($this->escolaridad)) { $this->nm_limpa_alfa($this->escolaridad); }
      if (isset($this->tipo_sangre)) { $this->nm_limpa_alfa($this->tipo_sangre); }
      if (isset($this->motivoret)) { $this->nm_limpa_alfa($this->motivoret); }
      if (isset($this->banco)) { $this->nm_limpa_alfa($this->banco); }
      if (isset($this->ncuenta)) { $this->nm_limpa_alfa($this->ncuenta); }
      if (isset($this->tipocuenta)) { $this->nm_limpa_alfa($this->tipocuenta); }
      if (isset($this->nrocarnet)) { $this->nm_limpa_alfa($this->nrocarnet); }
      if (isset($this->profesion)) { $this->nm_limpa_alfa($this->profesion); }
      if (isset($this->empresa)) { $this->nm_limpa_alfa($this->empresa); }
      if (isset($this->fondocesan)) { $this->nm_limpa_alfa($this->fondocesan); }
      if (isset($this->identificatipo)) { $this->nm_limpa_alfa($this->identificatipo); }
      if (isset($this->rh)) { $this->nm_limpa_alfa($this->rh); }
      if (isset($this->casa_propia)) { $this->nm_limpa_alfa($this->casa_propia); }
      if (isset($this->pratica_deporte)) { $this->nm_limpa_alfa($this->pratica_deporte); }
      if (isset($this->cual_deporte)) { $this->nm_limpa_alfa($this->cual_deporte); }
      if (isset($this->alergico)) { $this->nm_limpa_alfa($this->alergico); }
      if (isset($this->nombre_alergia)) { $this->nm_limpa_alfa($this->nombre_alergia); }
      if (isset($this->personas_acargo)) { $this->nm_limpa_alfa($this->personas_acargo); }
      if (isset($this->num_hijos)) { $this->nm_limpa_alfa($this->num_hijos); }
      if (isset($this->tipo_parametro)) { $this->nm_limpa_alfa($this->tipo_parametro); }
      if (isset($this->immediate_boss)) { $this->nm_limpa_alfa($this->immediate_boss); }
      if (isset($this->cap)) { $this->nm_limpa_alfa($this->cap); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fnacimiento
      $this->field_config['fnacimiento']                 = array();
      $this->field_config['fnacimiento']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fnacimiento']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fnacimiento']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fnacimiento');
      //-- lugarnac
      $this->field_config['lugarnac']               = array();
      $this->field_config['lugarnac']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lugarnac']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lugarnac']['symbol_dec'] = '';
      $this->field_config['lugarnac']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lugarnac']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_ing
      $this->field_config['fecha_ing']                 = array();
      $this->field_config['fecha_ing']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_ing']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_ing']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_ing');
      //-- fechafin
      $this->field_config['fechafin']                 = array();
      $this->field_config['fechafin']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechafin']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechafin']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechafin');
      //-- salario
      $this->field_config['salario']               = array();
      $this->field_config['salario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['salario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['salario']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['salario']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['salario']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['salario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- immediate_boss
      $this->field_config['immediate_boss']               = array();
      $this->field_config['immediate_boss']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['immediate_boss']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['immediate_boss']['symbol_dec'] = '';
      $this->field_config['immediate_boss']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['immediate_boss']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fechaeps
      $this->field_config['fechaeps']                 = array();
      $this->field_config['fechaeps']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechaeps']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechaeps']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechaeps');
      //-- fechaarl
      $this->field_config['fechaarl']                 = array();
      $this->field_config['fechaarl']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechaarl']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechaarl']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechaarl');
      //-- fechapen
      $this->field_config['fechapen']                 = array();
      $this->field_config['fechapen']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechapen']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechapen']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechapen');
      //-- fechafondocesa
      $this->field_config['fechafondocesa']                 = array();
      $this->field_config['fechafondocesa']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechafondocesa']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechafondocesa']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechafondocesa');
      //-- fechacaja
      $this->field_config['fechacaja']                 = array();
      $this->field_config['fechacaja']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fechacaja']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fechacaja']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fechacaja');
      //-- personas_acargo
      $this->field_config['personas_acargo']               = array();
      $this->field_config['personas_acargo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['personas_acargo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['personas_acargo']['symbol_dec'] = '';
      $this->field_config['personas_acargo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['personas_acargo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- num_hijos
      $this->field_config['num_hijos']               = array();
      $this->field_config['num_hijos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['num_hijos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['num_hijos']['symbol_dec'] = '';
      $this->field_config['num_hijos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['num_hijos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fexpcarnet
      $this->field_config['fexpcarnet']                 = array();
      $this->field_config['fexpcarnet']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fexpcarnet']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fexpcarnet']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fexpcarnet');
      //-- fvencecarnet
      $this->field_config['fvencecarnet']                 = array();
      $this->field_config['fvencecarnet']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fvencecarnet']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fvencecarnet']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fvencecarnet');
      //-- id_t
      $this->field_config['id_t']               = array();
      $this->field_config['id_t']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_t']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_t']['symbol_dec'] = '';
      $this->field_config['id_t']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_t']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecharetiro
      $this->field_config['fecharetiro']                 = array();
      $this->field_config['fecharetiro']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecharetiro']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecharetiro']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecharetiro');
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Gera_log_access'] = false;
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
          if ('validate_foto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'foto');
          }
          if ('validate_presentacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'presentacion');
          }
          if ('validate_identificatipo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'identificatipo');
          }
          if ('validate_id_empleado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_empleado');
          }
          if ('validate_primer_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_nombre');
          }
          if ('validate_segundo_nombre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'segundo_nombre');
          }
          if ('validate_primer_apellido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'primer_apellido');
          }
          if ('validate_segundo_apellido' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'segundo_apellido');
          }
          if ('validate_sexo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sexo');
          }
          if ('validate_estadociv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estadociv');
          }
          if ('validate_direccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'direccion');
          }
          if ('validate_mail' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mail');
          }
          if ('validate_telefono' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'telefono');
          }
          if ('validate_celular' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'celular');
          }
          if ('validate_fnacimiento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fnacimiento');
          }
          if ('validate_lugarnac' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lugarnac');
          }
          if ('validate_estrato' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estrato');
          }
          if ('validate_tipo_sangre' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_sangre');
          }
          if ('validate_rh' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rh');
          }
          if ('validate_escolaridad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'escolaridad');
          }
          if ('validate_casa_propia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'casa_propia');
          }
          if ('validate_profesion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'profesion');
          }
          if ('validate_fecha_ing' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_ing');
          }
          if ('validate_fechafin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechafin');
          }
          if ('validate_tipocont' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipocont');
          }
          if ('validate_empresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empresa');
          }
          if ('validate_ccost' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ccost');
          }
          if ('validate_cargo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cargo');
          }
          if ('validate_salario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'salario');
          }
          if ('validate_formapago' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'formapago');
          }
          if ('validate_tipo_parametro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_parametro');
          }
          if ('validate_immediate_boss' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'immediate_boss');
          }
          if ('validate_activo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'activo');
          }
          if ('validate_banco' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'banco');
          }
          if ('validate_tipocuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipocuenta');
          }
          if ('validate_ncuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ncuenta');
          }
          if ('validate_eps' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'eps');
          }
          if ('validate_fechaeps' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechaeps');
          }
          if ('validate_arl' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'arl');
          }
          if ('validate_fechaarl' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechaarl');
          }
          if ('validate_fpen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fpen');
          }
          if ('validate_fechapen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechapen');
          }
          if ('validate_fondocesan' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fondocesan');
          }
          if ('validate_fechafondocesa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechafondocesa');
          }
          if ('validate_caja' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'caja');
          }
          if ('validate_fechacaja' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fechacaja');
          }
          if ('validate_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'riesgo');
          }
          if ('validate_pratica_deporte' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pratica_deporte');
          }
          if ('validate_cual_deporte' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cual_deporte');
          }
          if ('validate_alergico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'alergico');
          }
          if ('validate_nombre_alergia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_alergia');
          }
          if ('validate_personas_acargo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'personas_acargo');
          }
          if ('validate_num_hijos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'num_hijos');
          }
          if ('validate_fexpcarnet' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fexpcarnet');
          }
          if ('validate_nrocarnet' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nrocarnet');
          }
          if ('validate_fvencecarnet' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fvencecarnet');
          }
          if ('validate_motivoret' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'motivoret');
          }
          if ('validate_observacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion');
          }
          if ('validate_firma_digital' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'firma_digital');
          }
          if ('validate_cap' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cap');
          }
          form_empleados_2_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_cargo_onchange' == $this->NM_ajax_opcao)
          {
              $this->Cargo_onChange();
          }
          if ('event_tipocont_onchange' == $this->NM_ajax_opcao)
          {
              $this->tipocont_onChange();
          }
          form_empleados_2_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_lugarnac' == $this->NM_ajax_opcao)
          {
              $this->lugarnac = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE nombremunicipio LIKE '%" . substr($this->Db->qstr($this->lugarnac), 1, -1) . "%' ORDER BY nombremunicipio";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
          if ('autocomp_immediate_boss' == $this->NM_ajax_opcao)
          {
              $this->immediate_boss = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("immediate_boss");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) FROM empleados WHERE concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->immediate_boss), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'][] = $rs->fields[0];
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
          form_empleados_2_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']['presentacion']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->presentacion = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']['presentacion'];
          } 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']['id_empleado']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->id_empleado = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']['id_empleado'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_empleados_2_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_empleados_2_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_empleados_2_mob_pack_ajax_response();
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
          form_empleados_2_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_empleados_2_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_empleados_2_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_empleados_2_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_empleados_2_mob_pack_ajax_response();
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
           case 'foto':
               return "Subir fotografia";
               break;
           case 'presentacion':
               return "";
               break;
           case 'identificatipo':
               return "Tipo de Identificación";
               break;
           case 'id_empleado':
               return "Número";
               break;
           case 'primer_nombre':
               return "Primer Nombre";
               break;
           case 'segundo_nombre':
               return "Segundo Nombre";
               break;
           case 'primer_apellido':
               return "Primer Apellido";
               break;
           case 'segundo_apellido':
               return "Segundo Apellido";
               break;
           case 'sexo':
               return "Sexo";
               break;
           case 'estadociv':
               return "Estado Civil";
               break;
           case 'direccion':
               return "Dirección";
               break;
           case 'mail':
               return "Correo Electronico";
               break;
           case 'telefono':
               return "Telefono";
               break;
           case 'celular':
               return "Celular";
               break;
           case 'fnacimiento':
               return "Fecha de Nacimiento";
               break;
           case 'lugarnac':
               return "Lugar de Nacimieno";
               break;
           case 'estrato':
               return "Estrato";
               break;
           case 'tipo_sangre':
               return "Tipo Sangre";
               break;
           case 'rh':
               return "RH";
               break;
           case 'escolaridad':
               return "Escolaridad";
               break;
           case 'casa_propia':
               return "Casa Propia";
               break;
           case 'profesion':
               return "Profesion";
               break;
           case 'fecha_ing':
               return "Fecha de Inicio Contrato";
               break;
           case 'fechafin':
               return "Fecha Finalización Contrato";
               break;
           case 'tipocont':
               return "Tipo de Contrato";
               break;
           case 'empresa':
               return "Empresa";
               break;
           case 'ccost':
               return "Subcentro de costos";
               break;
           case 'cargo':
               return "Cargo";
               break;
           case 'salario':
               return "Sueldo";
               break;
           case 'formapago':
               return "Forma de Pago";
               break;
           case 'tipo_parametro':
               return "Tipo Parametro";
               break;
           case 'immediate_boss':
               return "Jefe Inmediato";
               break;
           case 'activo':
               return "Empleado Activo";
               break;
           case 'banco':
               return "Banco";
               break;
           case 'tipocuenta':
               return "Tipo de Cuenta";
               break;
           case 'ncuenta':
               return "No de Cuenta";
               break;
           case 'eps':
               return "E.P.S";
               break;
           case 'fechaeps':
               return "Fecha Ingreso E.P.S";
               break;
           case 'arl':
               return "A.R.L";
               break;
           case 'fechaarl':
               return "Fecha Ingreso A.R.L";
               break;
           case 'fpen':
               return "Fondo de Pensiones";
               break;
           case 'fechapen':
               return "Fecha Ingreso Fondo de Pensión";
               break;
           case 'fondocesan':
               return "Fondo de Cesantias";
               break;
           case 'fechafondocesa':
               return "Fecha Ingreso Fondo Cesantias";
               break;
           case 'caja':
               return "Caja de Compensación";
               break;
           case 'fechacaja':
               return "Fecha Ingreso Caja de Compensación";
               break;
           case 'riesgo':
               return "Clase Riesgo";
               break;
           case 'pratica_deporte':
               return "Practica Deporte";
               break;
           case 'cual_deporte':
               return "Cual Deporte";
               break;
           case 'alergico':
               return "Alergico";
               break;
           case 'nombre_alergia':
               return "Nombre Alergia";
               break;
           case 'personas_acargo':
               return "Personas a cargo";
               break;
           case 'num_hijos':
               return "Num Hijos";
               break;
           case 'fexpcarnet':
               return "Fecha Expedición Carné";
               break;
           case 'nrocarnet':
               return "Nro.Carné";
               break;
           case 'fvencecarnet':
               return "Fecha de Vencimiento Carné";
               break;
           case 'motivoret':
               return "Motivo Retiro";
               break;
           case 'observacion':
               return "Observaciones Importantes";
               break;
           case 'firma_digital':
               return "Firma Digital";
               break;
           case 'cap':
               return "";
               break;
           case 'id_t':
               return "Id T";
               break;
           case 'fecharetiro':
               return "Fecha de Retiro";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_empleados_2_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_empleados_2_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_empleados_2_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_empleados_2_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'foto' == $filtro)
        $this->ValidateField_foto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'presentacion' == $filtro)
        $this->ValidateField_presentacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'identificatipo' == $filtro)
        $this->ValidateField_identificatipo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_empleado' == $filtro)
        $this->ValidateField_id_empleado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_nombre' == $filtro)
        $this->ValidateField_primer_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'segundo_nombre' == $filtro)
        $this->ValidateField_segundo_nombre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'primer_apellido' == $filtro)
        $this->ValidateField_primer_apellido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'segundo_apellido' == $filtro)
        $this->ValidateField_segundo_apellido($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sexo' == $filtro)
        $this->ValidateField_sexo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estadociv' == $filtro)
        $this->ValidateField_estadociv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'direccion' == $filtro)
        $this->ValidateField_direccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mail' == $filtro)
        $this->ValidateField_mail($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'telefono' == $filtro)
        $this->ValidateField_telefono($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'celular' == $filtro)
        $this->ValidateField_celular($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fnacimiento' == $filtro)
        $this->ValidateField_fnacimiento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lugarnac' == $filtro)
        $this->ValidateField_lugarnac($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estrato' == $filtro)
        $this->ValidateField_estrato($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_sangre' == $filtro)
        $this->ValidateField_tipo_sangre($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rh' == $filtro)
        $this->ValidateField_rh($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'escolaridad' == $filtro)
        $this->ValidateField_escolaridad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'casa_propia' == $filtro)
        $this->ValidateField_casa_propia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'profesion' == $filtro)
        $this->ValidateField_profesion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_ing' == $filtro)
        $this->ValidateField_fecha_ing($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechafin' == $filtro)
        $this->ValidateField_fechafin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipocont' == $filtro)
        $this->ValidateField_tipocont($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empresa' == $filtro)
        $this->ValidateField_empresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ccost' == $filtro)
        $this->ValidateField_ccost($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cargo' == $filtro)
        $this->ValidateField_cargo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'salario' == $filtro)
        $this->ValidateField_salario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'formapago' == $filtro)
        $this->ValidateField_formapago($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_parametro' == $filtro)
        $this->ValidateField_tipo_parametro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'immediate_boss' == $filtro)
        $this->ValidateField_immediate_boss($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'activo' == $filtro)
        $this->ValidateField_activo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'banco' == $filtro)
        $this->ValidateField_banco($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipocuenta' == $filtro)
        $this->ValidateField_tipocuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ncuenta' == $filtro)
        $this->ValidateField_ncuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'eps' == $filtro)
        $this->ValidateField_eps($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechaeps' == $filtro)
        $this->ValidateField_fechaeps($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'arl' == $filtro)
        $this->ValidateField_arl($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechaarl' == $filtro)
        $this->ValidateField_fechaarl($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fpen' == $filtro)
        $this->ValidateField_fpen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechapen' == $filtro)
        $this->ValidateField_fechapen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fondocesan' == $filtro)
        $this->ValidateField_fondocesan($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechafondocesa' == $filtro)
        $this->ValidateField_fechafondocesa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'caja' == $filtro)
        $this->ValidateField_caja($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fechacaja' == $filtro)
        $this->ValidateField_fechacaja($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'riesgo' == $filtro)
        $this->ValidateField_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pratica_deporte' == $filtro)
        $this->ValidateField_pratica_deporte($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cual_deporte' == $filtro)
        $this->ValidateField_cual_deporte($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'alergico' == $filtro)
        $this->ValidateField_alergico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_alergia' == $filtro)
        $this->ValidateField_nombre_alergia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'personas_acargo' == $filtro)
        $this->ValidateField_personas_acargo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'num_hijos' == $filtro)
        $this->ValidateField_num_hijos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fexpcarnet' == $filtro)
        $this->ValidateField_fexpcarnet($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nrocarnet' == $filtro)
        $this->ValidateField_nrocarnet($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fvencecarnet' == $filtro)
        $this->ValidateField_fvencecarnet($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'motivoret' == $filtro)
        $this->ValidateField_motivoret($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion' == $filtro)
        $this->ValidateField_observacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'firma_digital' == $filtro)
        $this->ValidateField_firma_digital($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cap' == $filtro)
        $this->ValidateField_cap($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_foto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->foto;
            if ("" != $this->foto && "S" != $this->foto_limpa && !$teste_validade->ArqExtensao($this->foto, array()))
            {
                $Campos_Crit .= "Subir fotografia: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['foto']))
                {
                    $Campos_Erros['foto'] = array();
                }
                $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                {
                    $this->NM_ajax_info['errList']['foto'] = array();
                }
                $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_foto

    function ValidateField_presentacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->presentacion) != "")  
          { 
          } 
      } 
    } // ValidateField_presentacion

    function ValidateField_identificatipo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->identificatipo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['identificatipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['identificatipo'] == "on"))
      {
          $Campos_Falta[] = "Tipo de Identificación" ; 
          if (!isset($Campos_Erros['identificatipo']))
          {
              $Campos_Erros['identificatipo'] = array();
          }
          $Campos_Erros['identificatipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['identificatipo']) || !is_array($this->NM_ajax_info['errList']['identificatipo']))
          {
              $this->NM_ajax_info['errList']['identificatipo'] = array();
          }
          $this->NM_ajax_info['errList']['identificatipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->identificatipo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']) && !in_array($this->identificatipo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['identificatipo']))
              {
                  $Campos_Erros['identificatipo'] = array();
              }
              $Campos_Erros['identificatipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['identificatipo']) || !is_array($this->NM_ajax_info['errList']['identificatipo']))
              {
                  $this->NM_ajax_info['errList']['identificatipo'] = array();
              }
              $this->NM_ajax_info['errList']['identificatipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_identificatipo

    function ValidateField_id_empleado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['id_empleado'] == "on")) 
      { 
          if ($this->id_empleado == "")  
          { 
              $Campos_Falta[] =  "Número" ; 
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
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->id_empleado) > 30) 
          { 
              $Campos_Crit .= "Número " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['id_empleado']))
              {
                  $Campos_Erros['id_empleado'] = array();
              }
              $Campos_Erros['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['id_empleado']) || !is_array($this->NM_ajax_info['errList']['id_empleado']))
              {
                  $this->NM_ajax_info['errList']['id_empleado'] = array();
              }
              $this->NM_ajax_info['errList']['id_empleado'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_id_empleado

    function ValidateField_primer_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->primer_nombre = sc_strtoupper($this->primer_nombre); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_nombre) > 45) 
          { 
              $Campos_Crit .= "Primer Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['primer_nombre']))
              {
                  $Campos_Erros['primer_nombre'] = array();
              }
              $Campos_Erros['primer_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['primer_nombre']) || !is_array($this->NM_ajax_info['errList']['primer_nombre']))
              {
                  $this->NM_ajax_info['errList']['primer_nombre'] = array();
              }
              $this->NM_ajax_info['errList']['primer_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_primer_nombre

    function ValidateField_segundo_nombre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->segundo_nombre = sc_strtoupper($this->segundo_nombre); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->segundo_nombre) > 45) 
          { 
              $Campos_Crit .= "Segundo Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['segundo_nombre']))
              {
                  $Campos_Erros['segundo_nombre'] = array();
              }
              $Campos_Erros['segundo_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['segundo_nombre']) || !is_array($this->NM_ajax_info['errList']['segundo_nombre']))
              {
                  $this->NM_ajax_info['errList']['segundo_nombre'] = array();
              }
              $this->NM_ajax_info['errList']['segundo_nombre'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_segundo_nombre

    function ValidateField_primer_apellido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->primer_apellido = sc_strtoupper($this->primer_apellido); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->primer_apellido) > 45) 
          { 
              $Campos_Crit .= "Primer Apellido " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['primer_apellido']))
              {
                  $Campos_Erros['primer_apellido'] = array();
              }
              $Campos_Erros['primer_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['primer_apellido']) || !is_array($this->NM_ajax_info['errList']['primer_apellido']))
              {
                  $this->NM_ajax_info['errList']['primer_apellido'] = array();
              }
              $this->NM_ajax_info['errList']['primer_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_primer_apellido

    function ValidateField_segundo_apellido(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->segundo_apellido = sc_strtoupper($this->segundo_apellido); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->segundo_apellido) > 45) 
          { 
              $Campos_Crit .= "Segundo Apellido " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['segundo_apellido']))
              {
                  $Campos_Erros['segundo_apellido'] = array();
              }
              $Campos_Erros['segundo_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['segundo_apellido']) || !is_array($this->NM_ajax_info['errList']['segundo_apellido']))
              {
                  $this->NM_ajax_info['errList']['segundo_apellido'] = array();
              }
              $this->NM_ajax_info['errList']['segundo_apellido'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_segundo_apellido

    function ValidateField_sexo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->sexo == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_sexo

    function ValidateField_estadociv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estadociv == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_estadociv

    function ValidateField_direccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['direccion'] == "on")) 
      { 
          if ($this->direccion == "")  
          { 
              $Campos_Falta[] =  "Dirección" ; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
                  {
                      $this->NM_ajax_info['errList']['direccion'] = array();
                  }
                  $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->direccion) > 150) 
          { 
              $Campos_Crit .= "Dirección " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
              {
                  $this->NM_ajax_info['errList']['direccion'] = array();
              }
              $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 150 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_direccion

    function ValidateField_mail(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->mail) > 50) 
          { 
              $Campos_Crit .= "Correo Electronico " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['mail']))
              {
                  $Campos_Erros['mail'] = array();
              }
              $Campos_Erros['mail'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['mail']) || !is_array($this->NM_ajax_info['errList']['mail']))
              {
                  $this->NM_ajax_info['errList']['mail'] = array();
              }
              $this->NM_ajax_info['errList']['mail'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_mail

    function ValidateField_telefono(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->telefono) > 100) 
          { 
              $Campos_Crit .= "Telefono " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['telefono']))
              {
                  $Campos_Erros['telefono'] = array();
              }
              $Campos_Erros['telefono'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['telefono']) || !is_array($this->NM_ajax_info['errList']['telefono']))
              {
                  $this->NM_ajax_info['errList']['telefono'] = array();
              }
              $this->NM_ajax_info['errList']['telefono'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_telefono

    function ValidateField_celular(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->celular) > 20) 
          { 
              $Campos_Crit .= "Celular " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['celular']))
              {
                  $Campos_Erros['celular'] = array();
              }
              $Campos_Erros['celular'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['celular']) || !is_array($this->NM_ajax_info['errList']['celular']))
              {
                  $this->NM_ajax_info['errList']['celular'] = array();
              }
              $this->NM_ajax_info['errList']['celular'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_celular

    function ValidateField_fnacimiento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fnacimiento, $this->field_config['fnacimiento']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fnacimiento']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fnacimiento']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fnacimiento']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fnacimiento']['date_sep']) ; 
          if (trim($this->fnacimiento) != "")  
          { 
              if ($teste_validade->Data($this->fnacimiento, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de Nacimiento; " ; 
                  if (!isset($Campos_Erros['fnacimiento']))
                  {
                      $Campos_Erros['fnacimiento'] = array();
                  }
                  $Campos_Erros['fnacimiento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fnacimiento']) || !is_array($this->NM_ajax_info['errList']['fnacimiento']))
                  {
                      $this->NM_ajax_info['errList']['fnacimiento'] = array();
                  }
                  $this->NM_ajax_info['errList']['fnacimiento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fnacimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fnacimiento'] == "on") 
           { 
              $Campos_Falta[] = "Fecha de Nacimiento" ; 
              if (!isset($Campos_Erros['fnacimiento']))
              {
                  $Campos_Erros['fnacimiento'] = array();
              }
              $Campos_Erros['fnacimiento'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fnacimiento']) || !is_array($this->NM_ajax_info['errList']['fnacimiento']))
                  {
                      $this->NM_ajax_info['errList']['fnacimiento'] = array();
                  }
                  $this->NM_ajax_info['errList']['fnacimiento'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fnacimiento']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fnacimiento

    function ValidateField_lugarnac(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->lugarnac == "")  
      { 
          $this->lugarnac = 0;
          $this->sc_force_zero[] = 'lugarnac';
      } 
      nm_limpa_numero($this->lugarnac, $this->field_config['lugarnac']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->lugarnac != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->lugarnac) > $iTestSize)  
              { 
                  $Campos_Crit .= "Lugar de Nacimieno: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['lugarnac']))
                  {
                      $Campos_Erros['lugarnac'] = array();
                  }
                  $Campos_Erros['lugarnac'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['lugarnac']) || !is_array($this->NM_ajax_info['errList']['lugarnac']))
                  {
                      $this->NM_ajax_info['errList']['lugarnac'] = array();
                  }
                  $this->NM_ajax_info['errList']['lugarnac'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->lugarnac, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Lugar de Nacimieno; " ; 
                  if (!isset($Campos_Erros['lugarnac']))
                  {
                      $Campos_Erros['lugarnac'] = array();
                  }
                  $Campos_Erros['lugarnac'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['lugarnac']) || !is_array($this->NM_ajax_info['errList']['lugarnac']))
                  {
                      $this->NM_ajax_info['errList']['lugarnac'] = array();
                  }
                  $this->NM_ajax_info['errList']['lugarnac'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_lugarnac

    function ValidateField_estrato(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estrato == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_estrato

    function ValidateField_tipo_sangre(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_sangre == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_tipo_sangre

    function ValidateField_rh(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->rh == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_rh

    function ValidateField_escolaridad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->escolaridad == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->escolaridad != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']) && !in_array($this->escolaridad, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['escolaridad']))
              {
                  $Campos_Erros['escolaridad'] = array();
              }
              $Campos_Erros['escolaridad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['escolaridad']) || !is_array($this->NM_ajax_info['errList']['escolaridad']))
              {
                  $this->NM_ajax_info['errList']['escolaridad'] = array();
              }
              $this->NM_ajax_info['errList']['escolaridad'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_escolaridad

    function ValidateField_casa_propia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->casa_propia == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->casa_propia == "")  
      { 
          $this->casa_propia = 0;
          $this->sc_force_zero[] = 'casa_propia';
      } 
      if ($this->casa_propia != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia']) && !in_array($this->casa_propia, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['casa_propia']))
              {
                  $Campos_Erros['casa_propia'] = array();
              }
              $Campos_Erros['casa_propia'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['casa_propia']) || !is_array($this->NM_ajax_info['errList']['casa_propia']))
              {
                  $this->NM_ajax_info['errList']['casa_propia'] = array();
              }
              $this->NM_ajax_info['errList']['casa_propia'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_casa_propia

    function ValidateField_profesion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->profesion) > 200) 
          { 
              $Campos_Crit .= "Profesion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['profesion']))
              {
                  $Campos_Erros['profesion'] = array();
              }
              $Campos_Erros['profesion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['profesion']) || !is_array($this->NM_ajax_info['errList']['profesion']))
              {
                  $this->NM_ajax_info['errList']['profesion'] = array();
              }
              $this->NM_ajax_info['errList']['profesion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_profesion

    function ValidateField_fecha_ing(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_ing, $this->field_config['fecha_ing']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_ing']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_ing']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_ing']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_ing']['date_sep']) ; 
          if (trim($this->fecha_ing) != "")  
          { 
              if ($teste_validade->Data($this->fecha_ing, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de Inicio Contrato; " ; 
                  if (!isset($Campos_Erros['fecha_ing']))
                  {
                      $Campos_Erros['fecha_ing'] = array();
                  }
                  $Campos_Erros['fecha_ing'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_ing']) || !is_array($this->NM_ajax_info['errList']['fecha_ing']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ing'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ing'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fecha_ing']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fecha_ing'] == "on") 
           { 
              $Campos_Falta[] = "Fecha de Inicio Contrato" ; 
              if (!isset($Campos_Erros['fecha_ing']))
              {
                  $Campos_Erros['fecha_ing'] = array();
              }
              $Campos_Erros['fecha_ing'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_ing']) || !is_array($this->NM_ajax_info['errList']['fecha_ing']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ing'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ing'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_ing']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_ing

    function ValidateField_fechafin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechafin, $this->field_config['fechafin']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechafin']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechafin']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechafin']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechafin']['date_sep']) ; 
          if (trim($this->fechafin) != "")  
          { 
              if ($teste_validade->Data($this->fechafin, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Finalización Contrato; " ; 
                  if (!isset($Campos_Erros['fechafin']))
                  {
                      $Campos_Erros['fechafin'] = array();
                  }
                  $Campos_Erros['fechafin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechafin']) || !is_array($this->NM_ajax_info['errList']['fechafin']))
                  {
                      $this->NM_ajax_info['errList']['fechafin'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechafin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechafin']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechafin

    function ValidateField_tipocont(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->tipocont) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']) && !in_array($this->tipocont, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipocont']))
                   {
                       $Campos_Erros['tipocont'] = array();
                   }
                   $Campos_Erros['tipocont'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipocont']) || !is_array($this->NM_ajax_info['errList']['tipocont']))
                   {
                       $this->NM_ajax_info['errList']['tipocont'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipocont'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_tipocont

    function ValidateField_empresa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->empresa) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']) && !in_array($this->empresa, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['empresa']))
                   {
                       $Campos_Erros['empresa'] = array();
                   }
                   $Campos_Erros['empresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['empresa']) || !is_array($this->NM_ajax_info['errList']['empresa']))
                   {
                       $this->NM_ajax_info['errList']['empresa'] = array();
                   }
                   $this->NM_ajax_info['errList']['empresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_empresa

    function ValidateField_ccost(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->ccost) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']) && !in_array($this->ccost, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['ccost']))
                   {
                       $Campos_Erros['ccost'] = array();
                   }
                   $Campos_Erros['ccost'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['ccost']) || !is_array($this->NM_ajax_info['errList']['ccost']))
                   {
                       $this->NM_ajax_info['errList']['ccost'] = array();
                   }
                   $this->NM_ajax_info['errList']['ccost'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_ccost

    function ValidateField_cargo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->cargo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']) && !in_array($this->cargo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cargo']))
                   {
                       $Campos_Erros['cargo'] = array();
                   }
                   $Campos_Erros['cargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cargo']) || !is_array($this->NM_ajax_info['errList']['cargo']))
                   {
                       $this->NM_ajax_info['errList']['cargo'] = array();
                   }
                   $this->NM_ajax_info['errList']['cargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_cargo

    function ValidateField_salario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->salario == "")  
      { 
          $this->salario = 0;
          $this->sc_force_zero[] = 'salario';
      } 
      if (!empty($this->field_config['salario']['symbol_dec']))
      {
          $this->sc_remove_currency($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_mon']); 
          nm_limpa_valor($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp']) ; 
          if ('.' == substr($this->salario, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->salario, 1)))
              {
                  $this->salario = '';
              }
              else
              {
                  $this->salario = '0' . $this->salario;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->salario != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->salario) > $iTestSize)  
              { 
                  $Campos_Crit .= "Sueldo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['salario']))
                  {
                      $Campos_Erros['salario'] = array();
                  }
                  $Campos_Erros['salario'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['salario']) || !is_array($this->NM_ajax_info['errList']['salario']))
                  {
                      $this->NM_ajax_info['errList']['salario'] = array();
                  }
                  $this->NM_ajax_info['errList']['salario'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->salario, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Sueldo; " ; 
                  if (!isset($Campos_Erros['salario']))
                  {
                      $Campos_Erros['salario'] = array();
                  }
                  $Campos_Erros['salario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['salario']) || !is_array($this->NM_ajax_info['errList']['salario']))
                  {
                      $this->NM_ajax_info['errList']['salario'] = array();
                  }
                  $this->NM_ajax_info['errList']['salario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_salario

    function ValidateField_formapago(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->formapago == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->formapago == "")  
      { 
          $this->formapago = 0;
          $this->sc_force_zero[] = 'formapago';
      } 
      if ($this->formapago != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_formapago']) && !in_array($this->formapago, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_formapago']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['formapago']))
              {
                  $Campos_Erros['formapago'] = array();
              }
              $Campos_Erros['formapago'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['formapago']) || !is_array($this->NM_ajax_info['errList']['formapago']))
              {
                  $this->NM_ajax_info['errList']['formapago'] = array();
              }
              $this->NM_ajax_info['errList']['formapago'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_formapago

    function ValidateField_tipo_parametro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->tipo_parametro) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']) && !in_array($this->tipo_parametro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_parametro']))
                   {
                       $Campos_Erros['tipo_parametro'] = array();
                   }
                   $Campos_Erros['tipo_parametro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_parametro']) || !is_array($this->NM_ajax_info['errList']['tipo_parametro']))
                   {
                       $this->NM_ajax_info['errList']['tipo_parametro'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_parametro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_tipo_parametro

    function ValidateField_immediate_boss(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->immediate_boss == "")  
      { 
          $this->immediate_boss = 0;
          $this->sc_force_zero[] = 'immediate_boss';
      } 
      nm_limpa_numero($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->immediate_boss != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->immediate_boss) > $iTestSize)  
              { 
                  $Campos_Crit .= "Jefe Inmediato: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['immediate_boss']))
                  {
                      $Campos_Erros['immediate_boss'] = array();
                  }
                  $Campos_Erros['immediate_boss'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['immediate_boss']) || !is_array($this->NM_ajax_info['errList']['immediate_boss']))
                  {
                      $this->NM_ajax_info['errList']['immediate_boss'] = array();
                  }
                  $this->NM_ajax_info['errList']['immediate_boss'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->immediate_boss, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Jefe Inmediato; " ; 
                  if (!isset($Campos_Erros['immediate_boss']))
                  {
                      $Campos_Erros['immediate_boss'] = array();
                  }
                  $Campos_Erros['immediate_boss'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['immediate_boss']) || !is_array($this->NM_ajax_info['errList']['immediate_boss']))
                  {
                      $this->NM_ajax_info['errList']['immediate_boss'] = array();
                  }
                  $this->NM_ajax_info['errList']['immediate_boss'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_immediate_boss

    function ValidateField_activo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->activo == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_activo

    function ValidateField_banco(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->banco) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']) && !in_array($this->banco, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['banco']))
                   {
                       $Campos_Erros['banco'] = array();
                   }
                   $Campos_Erros['banco'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['banco']) || !is_array($this->NM_ajax_info['errList']['banco']))
                   {
                       $this->NM_ajax_info['errList']['banco'] = array();
                   }
                   $this->NM_ajax_info['errList']['banco'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_banco

    function ValidateField_tipocuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipocuenta == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_tipocuenta

    function ValidateField_ncuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ncuenta) > 45) 
          { 
              $Campos_Crit .= "No de Cuenta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ncuenta']))
              {
                  $Campos_Erros['ncuenta'] = array();
              }
              $Campos_Erros['ncuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ncuenta']) || !is_array($this->NM_ajax_info['errList']['ncuenta']))
              {
                  $this->NM_ajax_info['errList']['ncuenta'] = array();
              }
              $this->NM_ajax_info['errList']['ncuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 45 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_ncuenta

    function ValidateField_eps(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->eps) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']) && !in_array($this->eps, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['eps']))
                   {
                       $Campos_Erros['eps'] = array();
                   }
                   $Campos_Erros['eps'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['eps']) || !is_array($this->NM_ajax_info['errList']['eps']))
                   {
                       $this->NM_ajax_info['errList']['eps'] = array();
                   }
                   $this->NM_ajax_info['errList']['eps'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_eps

    function ValidateField_fechaeps(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechaeps, $this->field_config['fechaeps']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechaeps']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechaeps']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechaeps']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechaeps']['date_sep']) ; 
          if (trim($this->fechaeps) != "")  
          { 
              if ($teste_validade->Data($this->fechaeps, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Ingreso E.P.S; " ; 
                  if (!isset($Campos_Erros['fechaeps']))
                  {
                      $Campos_Erros['fechaeps'] = array();
                  }
                  $Campos_Erros['fechaeps'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechaeps']) || !is_array($this->NM_ajax_info['errList']['fechaeps']))
                  {
                      $this->NM_ajax_info['errList']['fechaeps'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechaeps'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechaeps']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechaeps

    function ValidateField_arl(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->arl) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']) && !in_array($this->arl, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['arl']))
                   {
                       $Campos_Erros['arl'] = array();
                   }
                   $Campos_Erros['arl'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['arl']) || !is_array($this->NM_ajax_info['errList']['arl']))
                   {
                       $this->NM_ajax_info['errList']['arl'] = array();
                   }
                   $this->NM_ajax_info['errList']['arl'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_arl

    function ValidateField_fechaarl(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechaarl, $this->field_config['fechaarl']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechaarl']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechaarl']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechaarl']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechaarl']['date_sep']) ; 
          if (trim($this->fechaarl) != "")  
          { 
              if ($teste_validade->Data($this->fechaarl, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Ingreso A.R.L; " ; 
                  if (!isset($Campos_Erros['fechaarl']))
                  {
                      $Campos_Erros['fechaarl'] = array();
                  }
                  $Campos_Erros['fechaarl'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechaarl']) || !is_array($this->NM_ajax_info['errList']['fechaarl']))
                  {
                      $this->NM_ajax_info['errList']['fechaarl'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechaarl'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechaarl']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechaarl

    function ValidateField_fpen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->fpen) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']) && !in_array($this->fpen, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['fpen']))
                   {
                       $Campos_Erros['fpen'] = array();
                   }
                   $Campos_Erros['fpen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['fpen']) || !is_array($this->NM_ajax_info['errList']['fpen']))
                   {
                       $this->NM_ajax_info['errList']['fpen'] = array();
                   }
                   $this->NM_ajax_info['errList']['fpen'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_fpen

    function ValidateField_fechapen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechapen, $this->field_config['fechapen']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechapen']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechapen']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechapen']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechapen']['date_sep']) ; 
          if (trim($this->fechapen) != "")  
          { 
              if ($teste_validade->Data($this->fechapen, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Ingreso Fondo de Pensión; " ; 
                  if (!isset($Campos_Erros['fechapen']))
                  {
                      $Campos_Erros['fechapen'] = array();
                  }
                  $Campos_Erros['fechapen'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechapen']) || !is_array($this->NM_ajax_info['errList']['fechapen']))
                  {
                      $this->NM_ajax_info['errList']['fechapen'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechapen'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechapen']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechapen

    function ValidateField_fondocesan(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->fondocesan) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']) && !in_array($this->fondocesan, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['fondocesan']))
                   {
                       $Campos_Erros['fondocesan'] = array();
                   }
                   $Campos_Erros['fondocesan'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['fondocesan']) || !is_array($this->NM_ajax_info['errList']['fondocesan']))
                   {
                       $this->NM_ajax_info['errList']['fondocesan'] = array();
                   }
                   $this->NM_ajax_info['errList']['fondocesan'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_fondocesan

    function ValidateField_fechafondocesa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechafondocesa, $this->field_config['fechafondocesa']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechafondocesa']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechafondocesa']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechafondocesa']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechafondocesa']['date_sep']) ; 
          if (trim($this->fechafondocesa) != "")  
          { 
              if ($teste_validade->Data($this->fechafondocesa, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Ingreso Fondo Cesantias; " ; 
                  if (!isset($Campos_Erros['fechafondocesa']))
                  {
                      $Campos_Erros['fechafondocesa'] = array();
                  }
                  $Campos_Erros['fechafondocesa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechafondocesa']) || !is_array($this->NM_ajax_info['errList']['fechafondocesa']))
                  {
                      $this->NM_ajax_info['errList']['fechafondocesa'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechafondocesa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechafondocesa']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechafondocesa

    function ValidateField_caja(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->caja) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']) && !in_array($this->caja, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['caja']))
                   {
                       $Campos_Erros['caja'] = array();
                   }
                   $Campos_Erros['caja'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['caja']) || !is_array($this->NM_ajax_info['errList']['caja']))
                   {
                       $this->NM_ajax_info['errList']['caja'] = array();
                   }
                   $this->NM_ajax_info['errList']['caja'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_caja

    function ValidateField_fechacaja(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fechacaja, $this->field_config['fechacaja']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fechacaja']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fechacaja']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fechacaja']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fechacaja']['date_sep']) ; 
          if (trim($this->fechacaja) != "")  
          { 
              if ($teste_validade->Data($this->fechacaja, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Ingreso Caja de Compensación; " ; 
                  if (!isset($Campos_Erros['fechacaja']))
                  {
                      $Campos_Erros['fechacaja'] = array();
                  }
                  $Campos_Erros['fechacaja'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fechacaja']) || !is_array($this->NM_ajax_info['errList']['fechacaja']))
                  {
                      $this->NM_ajax_info['errList']['fechacaja'] = array();
                  }
                  $this->NM_ajax_info['errList']['fechacaja'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fechacaja']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fechacaja

    function ValidateField_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->riesgo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']) && !in_array($this->riesgo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['riesgo']))
                   {
                       $Campos_Erros['riesgo'] = array();
                   }
                   $Campos_Erros['riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['riesgo']) || !is_array($this->NM_ajax_info['errList']['riesgo']))
                   {
                       $this->NM_ajax_info['errList']['riesgo'] = array();
                   }
                   $this->NM_ajax_info['errList']['riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_riesgo

    function ValidateField_pratica_deporte(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->pratica_deporte == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_pratica_deporte

    function ValidateField_cual_deporte(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cual_deporte) > 30) 
          { 
              $Campos_Crit .= "Cual Deporte " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cual_deporte']))
              {
                  $Campos_Erros['cual_deporte'] = array();
              }
              $Campos_Erros['cual_deporte'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cual_deporte']) || !is_array($this->NM_ajax_info['errList']['cual_deporte']))
              {
                  $this->NM_ajax_info['errList']['cual_deporte'] = array();
              }
              $this->NM_ajax_info['errList']['cual_deporte'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_cual_deporte

    function ValidateField_alergico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->alergico == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_alergico

    function ValidateField_nombre_alergia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_alergia) > 50) 
          { 
              $Campos_Crit .= "Nombre Alergia " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_alergia']))
              {
                  $Campos_Erros['nombre_alergia'] = array();
              }
              $Campos_Erros['nombre_alergia'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_alergia']) || !is_array($this->NM_ajax_info['errList']['nombre_alergia']))
              {
                  $this->NM_ajax_info['errList']['nombre_alergia'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_alergia'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_nombre_alergia

    function ValidateField_personas_acargo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->personas_acargo == "")  
      { 
          $this->personas_acargo = 0;
          $this->sc_force_zero[] = 'personas_acargo';
      } 
      nm_limpa_numero($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->personas_acargo != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->personas_acargo) > $iTestSize)  
              { 
                  $Campos_Crit .= "Personas a cargo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['personas_acargo']))
                  {
                      $Campos_Erros['personas_acargo'] = array();
                  }
                  $Campos_Erros['personas_acargo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['personas_acargo']) || !is_array($this->NM_ajax_info['errList']['personas_acargo']))
                  {
                      $this->NM_ajax_info['errList']['personas_acargo'] = array();
                  }
                  $this->NM_ajax_info['errList']['personas_acargo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->personas_acargo, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Personas a cargo; " ; 
                  if (!isset($Campos_Erros['personas_acargo']))
                  {
                      $Campos_Erros['personas_acargo'] = array();
                  }
                  $Campos_Erros['personas_acargo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['personas_acargo']) || !is_array($this->NM_ajax_info['errList']['personas_acargo']))
                  {
                      $this->NM_ajax_info['errList']['personas_acargo'] = array();
                  }
                  $this->NM_ajax_info['errList']['personas_acargo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_personas_acargo

    function ValidateField_num_hijos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->num_hijos == "")  
      { 
          $this->num_hijos = 0;
          $this->sc_force_zero[] = 'num_hijos';
      } 
      nm_limpa_numero($this->num_hijos, $this->field_config['num_hijos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->num_hijos != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->num_hijos) > $iTestSize)  
              { 
                  $Campos_Crit .= "Num Hijos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['num_hijos']))
                  {
                      $Campos_Erros['num_hijos'] = array();
                  }
                  $Campos_Erros['num_hijos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['num_hijos']) || !is_array($this->NM_ajax_info['errList']['num_hijos']))
                  {
                      $this->NM_ajax_info['errList']['num_hijos'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_hijos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->num_hijos, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Num Hijos; " ; 
                  if (!isset($Campos_Erros['num_hijos']))
                  {
                      $Campos_Erros['num_hijos'] = array();
                  }
                  $Campos_Erros['num_hijos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['num_hijos']) || !is_array($this->NM_ajax_info['errList']['num_hijos']))
                  {
                      $this->NM_ajax_info['errList']['num_hijos'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_hijos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_num_hijos

    function ValidateField_fexpcarnet(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fexpcarnet, $this->field_config['fexpcarnet']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fexpcarnet']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fexpcarnet']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fexpcarnet']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fexpcarnet']['date_sep']) ; 
          if (trim($this->fexpcarnet) != "")  
          { 
              if ($teste_validade->Data($this->fexpcarnet, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Expedición Carné; " ; 
                  if (!isset($Campos_Erros['fexpcarnet']))
                  {
                      $Campos_Erros['fexpcarnet'] = array();
                  }
                  $Campos_Erros['fexpcarnet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fexpcarnet']) || !is_array($this->NM_ajax_info['errList']['fexpcarnet']))
                  {
                      $this->NM_ajax_info['errList']['fexpcarnet'] = array();
                  }
                  $this->NM_ajax_info['errList']['fexpcarnet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fexpcarnet']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fexpcarnet

    function ValidateField_nrocarnet(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nrocarnet) > 100) 
          { 
              $Campos_Crit .= "Nro.Carné " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nrocarnet']))
              {
                  $Campos_Erros['nrocarnet'] = array();
              }
              $Campos_Erros['nrocarnet'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nrocarnet']) || !is_array($this->NM_ajax_info['errList']['nrocarnet']))
              {
                  $this->NM_ajax_info['errList']['nrocarnet'] = array();
              }
              $this->NM_ajax_info['errList']['nrocarnet'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_nrocarnet

    function ValidateField_fvencecarnet(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fvencecarnet, $this->field_config['fvencecarnet']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fvencecarnet']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fvencecarnet']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fvencecarnet']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fvencecarnet']['date_sep']) ; 
          if (trim($this->fvencecarnet) != "")  
          { 
              if ($teste_validade->Data($this->fvencecarnet, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de Vencimiento Carné; " ; 
                  if (!isset($Campos_Erros['fvencecarnet']))
                  {
                      $Campos_Erros['fvencecarnet'] = array();
                  }
                  $Campos_Erros['fvencecarnet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fvencecarnet']) || !is_array($this->NM_ajax_info['errList']['fvencecarnet']))
                  {
                      $this->NM_ajax_info['errList']['fvencecarnet'] = array();
                  }
                  $this->NM_ajax_info['errList']['fvencecarnet'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fvencecarnet']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fvencecarnet

    function ValidateField_motivoret(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->motivoret == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_motivoret

    function ValidateField_observacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion) > 250) 
          { 
              $Campos_Crit .= "Observaciones Importantes " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 250 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion']))
              {
                  $Campos_Erros['observacion'] = array();
              }
              $Campos_Erros['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 250 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion']) || !is_array($this->NM_ajax_info['errList']['observacion']))
              {
                  $this->NM_ajax_info['errList']['observacion'] = array();
              }
              $this->NM_ajax_info['errList']['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 250 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observacion

    function ValidateField_firma_digital(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->firma_digital;
            if ("" != $this->firma_digital && "S" != $this->firma_digital_limpa && !$teste_validade->ArqExtensao($this->firma_digital, array('png', 'jpg')))
            {
                $Campos_Crit .= "Firma Digital: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['firma_digital']))
                {
                    $Campos_Erros['firma_digital'] = array();
                }
                $Campos_Erros['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['firma_digital']) || !is_array($this->NM_ajax_info['errList']['firma_digital']))
                {
                    $this->NM_ajax_info['errList']['firma_digital'] = array();
                }
                $this->NM_ajax_info['errList']['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_firma_digital

    function ValidateField_cap(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->cap) != "")  
          { 
          } 
      } 
    } // ValidateField_cap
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
          if ($this->foto == "none") 
          { 
              $this->foto = ""; 
          } 
          if ($this->foto != "") 
          { 
              if (!function_exists('sc_upload_unprotect_chars'))
              {
                  include_once 'form_empleados_2_mob_doc_name.php';
              }
              $this->foto = sc_upload_unprotect_chars($this->foto);
              $this->foto_scfile_name = sc_upload_unprotect_chars($this->foto_scfile_name);
              if ($nm_browser == "Opera")  
              { 
                  $this->foto_scfile_type = substr($this->foto_scfile_type, 0, strpos($this->foto_scfile_type, ";")) ; 
              } 
              if ($this->foto_scfile_type == "image/pjpeg" || $this->foto_scfile_type == "image/jpeg" || $this->foto_scfile_type == "image/gif" ||  
                  $this->foto_scfile_type == "image/png" || $this->foto_scfile_type == "image/x-png" || $this->foto_scfile_type == "image/bmp")  
              { 
                  if (is_file($this->foto))  
                  { 
                      if ($this->nmgp_opcao == "incluir")
                      { 
                          $this->SC_IMG_foto = $this->foto;
                      } 
                      else 
                      { 
                          $arq_foto = fopen($this->foto, "r") ; 
                          $reg_foto = fread($arq_foto, filesize($this->foto)) ; 
                          fclose($arq_foto) ;  
                      } 
                      $this->foto =  trim($this->foto_scfile_name) ;  
                      $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                     if ($this->nmgp_opcao != "incluir")
                     { 
                      if (nm_mkdir($dir_img))  
                      { 
                          $_test_file = $this->fetchUniqueUploadName($this->foto_scfile_name, $dir_img, "foto");
                          if (trim($this->foto_scfile_name) != $_test_file)
                          {
                              $this->foto_scfile_name = $_test_file;
                              $this->foto = $_test_file;
                          }
                          $arq_foto = fopen($dir_img . trim($this->foto_scfile_name), "w") ; 
                          fwrite($arq_foto, $reg_foto) ;  
                          fclose($arq_foto) ;  
                      } 
                      else 
                      { 
                          $Campos_Crit .= "Subir fotografia: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                          $this->foto = "";
                          if (!isset($Campos_Erros['foto']))
                          {
                              $Campos_Erros['foto'] = array();
                          }
                          $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                          if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                          {
                              $this->NM_ajax_info['errList']['foto'] = array();
                          }
                          $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      } 
                     } 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Subir fotografia " . $this->Ini->Nm_lang['lang_errm_upld']; 
                      $this->foto = "";
                      if (!isset($Campos_Erros['foto']))
                      {
                          $Campos_Erros['foto'] = array();
                      }
                      $Campos_Erros['foto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                      if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                      {
                          $this->NM_ajax_info['errList']['foto'] = array();
                      }
                      $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  } 
              } 
              else 
              { 
                  if ($nm_browser == "Konqueror")  
                  { 
                      $this->foto = "" ; 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Subir fotografia " . $this->Ini->Nm_lang['lang_errm_ivtp']; 
                      if (!isset($Campos_Erros['foto']))
                      {
                          $Campos_Erros['foto'] = array();
                      }
                      $Campos_Erros['foto'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                      if (!isset($this->NM_ajax_info['errList']['foto']) || !is_array($this->NM_ajax_info['errList']['foto']))
                      {
                          $this->NM_ajax_info['errList']['foto'] = array();
                      }
                      $this->NM_ajax_info['errList']['foto'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                  } 
              } 
          } 
          elseif (!empty($this->foto_salva) && $this->foto_limpa != "S")
          {
              $this->foto = $this->foto_salva;
          }
      } 
      elseif (!empty($this->foto_salva) && $this->foto_limpa != "S")
      {
          $this->foto = $this->foto_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->firma_digital == "none") 
          { 
              $this->firma_digital = ""; 
          } 
          if ($this->firma_digital != "") 
          { 
              if (!function_exists('sc_upload_unprotect_chars'))
              {
                  include_once 'form_empleados_2_mob_doc_name.php';
              }
              $this->firma_digital = sc_upload_unprotect_chars($this->firma_digital);
              $this->firma_digital_scfile_name = sc_upload_unprotect_chars($this->firma_digital_scfile_name);
              if ($nm_browser == "Opera")  
              { 
                  $this->firma_digital_scfile_type = substr($this->firma_digital_scfile_type, 0, strpos($this->firma_digital_scfile_type, ";")) ; 
              } 
              if ($this->firma_digital_scfile_type == "image/pjpeg" || $this->firma_digital_scfile_type == "image/jpeg" || $this->firma_digital_scfile_type == "image/gif" ||  
                  $this->firma_digital_scfile_type == "image/png" || $this->firma_digital_scfile_type == "image/x-png" || $this->firma_digital_scfile_type == "image/bmp")  
              { 
                  if (is_file($this->firma_digital))  
                  { 
                      if ($this->nmgp_opcao == "incluir")
                      { 
                          $this->SC_IMG_firma_digital = $this->firma_digital;
                      } 
                      else 
                      { 
                          $arq_firma_digital = fopen($this->firma_digital, "r") ; 
                          $reg_firma_digital = fread($arq_firma_digital, filesize($this->firma_digital)) ; 
                          fclose($arq_firma_digital) ;  
                      } 
                      $this->firma_digital =  trim($this->firma_digital_scfile_name) ;  
                      $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                     if ($this->nmgp_opcao != "incluir")
                     { 
                      if (nm_mkdir($dir_img))  
                      { 
                          $_test_file = $this->fetchUniqueUploadName($this->firma_digital_scfile_name, $dir_img, "firma_digital");
                          if (trim($this->firma_digital_scfile_name) != $_test_file)
                          {
                              $this->firma_digital_scfile_name = $_test_file;
                              $this->firma_digital = $_test_file;
                          }
                          $arq_firma_digital = fopen($dir_img . trim($this->firma_digital_scfile_name), "w") ; 
                          fwrite($arq_firma_digital, $reg_firma_digital) ;  
                          fclose($arq_firma_digital) ;  
                      } 
                      else 
                      { 
                          $Campos_Crit .= "Firma Digital: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                          $this->firma_digital = "";
                          if (!isset($Campos_Erros['firma_digital']))
                          {
                              $Campos_Erros['firma_digital'] = array();
                          }
                          $Campos_Erros['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                          if (!isset($this->NM_ajax_info['errList']['firma_digital']) || !is_array($this->NM_ajax_info['errList']['firma_digital']))
                          {
                              $this->NM_ajax_info['errList']['firma_digital'] = array();
                          }
                          $this->NM_ajax_info['errList']['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      } 
                     } 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Firma Digital " . $this->Ini->Nm_lang['lang_errm_upld']; 
                      $this->firma_digital = "";
                      if (!isset($Campos_Erros['firma_digital']))
                      {
                          $Campos_Erros['firma_digital'] = array();
                      }
                      $Campos_Erros['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                      if (!isset($this->NM_ajax_info['errList']['firma_digital']) || !is_array($this->NM_ajax_info['errList']['firma_digital']))
                      {
                          $this->NM_ajax_info['errList']['firma_digital'] = array();
                      }
                      $this->NM_ajax_info['errList']['firma_digital'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  } 
              } 
              else 
              { 
                  if ($nm_browser == "Konqueror")  
                  { 
                      $this->firma_digital = "" ; 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Firma Digital " . $this->Ini->Nm_lang['lang_errm_ivtp']; 
                      if (!isset($Campos_Erros['firma_digital']))
                      {
                          $Campos_Erros['firma_digital'] = array();
                      }
                      $Campos_Erros['firma_digital'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                      if (!isset($this->NM_ajax_info['errList']['firma_digital']) || !is_array($this->NM_ajax_info['errList']['firma_digital']))
                      {
                          $this->NM_ajax_info['errList']['firma_digital'] = array();
                      }
                      $this->NM_ajax_info['errList']['firma_digital'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                  } 
              } 
          } 
          elseif (!empty($this->firma_digital_salva) && $this->firma_digital_limpa != "S")
          {
              $this->firma_digital = $this->firma_digital_salva;
          }
      } 
      elseif (!empty($this->firma_digital_salva) && $this->firma_digital_limpa != "S")
      {
          $this->firma_digital = $this->firma_digital_salva;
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
    if (empty($this->foto))
    {
        $this->foto = $this->nmgp_dados_form['foto'];
    }
    $this->nmgp_dados_form['foto'] = $this->foto;
    $this->nmgp_dados_form['foto_limpa'] = $this->foto_limpa;
    $this->nmgp_dados_form['presentacion'] = $this->presentacion;
    $this->nmgp_dados_form['identificatipo'] = $this->identificatipo;
    $this->nmgp_dados_form['id_empleado'] = $this->id_empleado;
    $this->nmgp_dados_form['primer_nombre'] = $this->primer_nombre;
    $this->nmgp_dados_form['segundo_nombre'] = $this->segundo_nombre;
    $this->nmgp_dados_form['primer_apellido'] = $this->primer_apellido;
    $this->nmgp_dados_form['segundo_apellido'] = $this->segundo_apellido;
    $this->nmgp_dados_form['sexo'] = $this->sexo;
    $this->nmgp_dados_form['estadociv'] = $this->estadociv;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['mail'] = $this->mail;
    $this->nmgp_dados_form['telefono'] = $this->telefono;
    $this->nmgp_dados_form['celular'] = $this->celular;
    $this->nmgp_dados_form['fnacimiento'] = (strlen(trim($this->fnacimiento)) > 19) ? str_replace(".", ":", $this->fnacimiento) : trim($this->fnacimiento);
    $this->nmgp_dados_form['lugarnac'] = $this->lugarnac;
    $this->nmgp_dados_form['estrato'] = $this->estrato;
    $this->nmgp_dados_form['tipo_sangre'] = $this->tipo_sangre;
    $this->nmgp_dados_form['rh'] = $this->rh;
    $this->nmgp_dados_form['escolaridad'] = $this->escolaridad;
    $this->nmgp_dados_form['casa_propia'] = $this->casa_propia;
    $this->nmgp_dados_form['profesion'] = $this->profesion;
    $this->nmgp_dados_form['fecha_ing'] = (strlen(trim($this->fecha_ing)) > 19) ? str_replace(".", ":", $this->fecha_ing) : trim($this->fecha_ing);
    $this->nmgp_dados_form['fechafin'] = (strlen(trim($this->fechafin)) > 19) ? str_replace(".", ":", $this->fechafin) : trim($this->fechafin);
    $this->nmgp_dados_form['tipocont'] = $this->tipocont;
    $this->nmgp_dados_form['empresa'] = $this->empresa;
    $this->nmgp_dados_form['ccost'] = $this->ccost;
    $this->nmgp_dados_form['cargo'] = $this->cargo;
    $this->nmgp_dados_form['salario'] = $this->salario;
    $this->nmgp_dados_form['formapago'] = $this->formapago;
    $this->nmgp_dados_form['tipo_parametro'] = $this->tipo_parametro;
    $this->nmgp_dados_form['immediate_boss'] = $this->immediate_boss;
    $this->nmgp_dados_form['activo'] = $this->activo;
    $this->nmgp_dados_form['banco'] = $this->banco;
    $this->nmgp_dados_form['tipocuenta'] = $this->tipocuenta;
    $this->nmgp_dados_form['ncuenta'] = $this->ncuenta;
    $this->nmgp_dados_form['eps'] = $this->eps;
    $this->nmgp_dados_form['fechaeps'] = (strlen(trim($this->fechaeps)) > 19) ? str_replace(".", ":", $this->fechaeps) : trim($this->fechaeps);
    $this->nmgp_dados_form['arl'] = $this->arl;
    $this->nmgp_dados_form['fechaarl'] = (strlen(trim($this->fechaarl)) > 19) ? str_replace(".", ":", $this->fechaarl) : trim($this->fechaarl);
    $this->nmgp_dados_form['fpen'] = $this->fpen;
    $this->nmgp_dados_form['fechapen'] = (strlen(trim($this->fechapen)) > 19) ? str_replace(".", ":", $this->fechapen) : trim($this->fechapen);
    $this->nmgp_dados_form['fondocesan'] = $this->fondocesan;
    $this->nmgp_dados_form['fechafondocesa'] = (strlen(trim($this->fechafondocesa)) > 19) ? str_replace(".", ":", $this->fechafondocesa) : trim($this->fechafondocesa);
    $this->nmgp_dados_form['caja'] = $this->caja;
    $this->nmgp_dados_form['fechacaja'] = (strlen(trim($this->fechacaja)) > 19) ? str_replace(".", ":", $this->fechacaja) : trim($this->fechacaja);
    $this->nmgp_dados_form['riesgo'] = $this->riesgo;
    $this->nmgp_dados_form['pratica_deporte'] = $this->pratica_deporte;
    $this->nmgp_dados_form['cual_deporte'] = $this->cual_deporte;
    $this->nmgp_dados_form['alergico'] = $this->alergico;
    $this->nmgp_dados_form['nombre_alergia'] = $this->nombre_alergia;
    $this->nmgp_dados_form['personas_acargo'] = $this->personas_acargo;
    $this->nmgp_dados_form['num_hijos'] = $this->num_hijos;
    $this->nmgp_dados_form['fexpcarnet'] = (strlen(trim($this->fexpcarnet)) > 19) ? str_replace(".", ":", $this->fexpcarnet) : trim($this->fexpcarnet);
    $this->nmgp_dados_form['nrocarnet'] = $this->nrocarnet;
    $this->nmgp_dados_form['fvencecarnet'] = (strlen(trim($this->fvencecarnet)) > 19) ? str_replace(".", ":", $this->fvencecarnet) : trim($this->fvencecarnet);
    $this->nmgp_dados_form['motivoret'] = $this->motivoret;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    if (empty($this->firma_digital))
    {
        $this->firma_digital = $this->nmgp_dados_form['firma_digital'];
    }
    $this->nmgp_dados_form['firma_digital'] = $this->firma_digital;
    $this->nmgp_dados_form['firma_digital_limpa'] = $this->firma_digital_limpa;
    $this->nmgp_dados_form['cap'] = $this->cap;
    $this->nmgp_dados_form['id_t'] = $this->id_t;
    $this->nmgp_dados_form['fecharetiro'] = (strlen(trim($this->fecharetiro)) > 19) ? str_replace(".", ":", $this->fecharetiro) : trim($this->fecharetiro);
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_data($this->fnacimiento, $this->field_config['fnacimiento']['date_sep']) ; 
      nm_limpa_numero($this->lugarnac, $this->field_config['lugarnac']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_ing, $this->field_config['fecha_ing']['date_sep']) ; 
      nm_limpa_data($this->fechafin, $this->field_config['fechafin']['date_sep']) ; 
      if (!empty($this->field_config['salario']['symbol_dec']))
      {
         $this->sc_remove_currency($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_mon']);
         nm_limpa_valor($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp']);
      }
      nm_limpa_numero($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp']) ; 
      nm_limpa_data($this->fechaeps, $this->field_config['fechaeps']['date_sep']) ; 
      nm_limpa_data($this->fechaarl, $this->field_config['fechaarl']['date_sep']) ; 
      nm_limpa_data($this->fechapen, $this->field_config['fechapen']['date_sep']) ; 
      nm_limpa_data($this->fechafondocesa, $this->field_config['fechafondocesa']['date_sep']) ; 
      nm_limpa_data($this->fechacaja, $this->field_config['fechacaja']['date_sep']) ; 
      nm_limpa_numero($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp']) ; 
      nm_limpa_numero($this->num_hijos, $this->field_config['num_hijos']['symbol_grp']) ; 
      nm_limpa_data($this->fexpcarnet, $this->field_config['fexpcarnet']['date_sep']) ; 
      nm_limpa_data($this->fvencecarnet, $this->field_config['fvencecarnet']['date_sep']) ; 
      nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      nm_limpa_data($this->fecharetiro, $this->field_config['fecharetiro']['date_sep']) ; 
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
      if ($Nome_Campo == "lugarnac")
      {
          nm_limpa_numero($this->lugarnac, $this->field_config['lugarnac']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "salario")
      {
          if (!empty($this->field_config['salario']['symbol_dec']))
          {
             $this->sc_remove_currency($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_mon']);
             nm_limpa_valor($this->salario, $this->field_config['salario']['symbol_dec'], $this->field_config['salario']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "immediate_boss")
      {
          nm_limpa_numero($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "personas_acargo")
      {
          nm_limpa_numero($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "num_hijos")
      {
          nm_limpa_numero($this->num_hijos, $this->field_config['num_hijos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_t")
      {
          nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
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
      if ((!empty($this->fnacimiento) && 'null' != $this->fnacimiento) || (!empty($format_fields) && isset($format_fields['fnacimiento'])))
      {
          nm_volta_data($this->fnacimiento, $this->field_config['fnacimiento']['date_format']) ; 
          nmgp_Form_Datas($this->fnacimiento, $this->field_config['fnacimiento']['date_format'], $this->field_config['fnacimiento']['date_sep']) ;  
      }
      elseif ('null' == $this->fnacimiento || '' == $this->fnacimiento)
      {
          $this->fnacimiento = '';
      }
      if ('' !== $this->lugarnac || (!empty($format_fields) && isset($format_fields['lugarnac'])))
      {
          nmgp_Form_Num_Val($this->lugarnac, $this->field_config['lugarnac']['symbol_grp'], $this->field_config['lugarnac']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['lugarnac']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_ing) && 'null' != $this->fecha_ing) || (!empty($format_fields) && isset($format_fields['fecha_ing'])))
      {
          nm_volta_data($this->fecha_ing, $this->field_config['fecha_ing']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_ing, $this->field_config['fecha_ing']['date_format'], $this->field_config['fecha_ing']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_ing || '' == $this->fecha_ing)
      {
          $this->fecha_ing = '';
      }
      if ((!empty($this->fechafin) && 'null' != $this->fechafin) || (!empty($format_fields) && isset($format_fields['fechafin'])))
      {
          nm_volta_data($this->fechafin, $this->field_config['fechafin']['date_format']) ; 
          nmgp_Form_Datas($this->fechafin, $this->field_config['fechafin']['date_format'], $this->field_config['fechafin']['date_sep']) ;  
      }
      elseif ('null' == $this->fechafin || '' == $this->fechafin)
      {
          $this->fechafin = '';
      }
      if ('' !== $this->salario || (!empty($format_fields) && isset($format_fields['salario'])))
      {
          nmgp_Form_Num_Val($this->salario, $this->field_config['salario']['symbol_grp'], $this->field_config['salario']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['salario']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['salario']['symbol_mon'];
          $this->sc_add_currency($this->salario, $sMonSymb, $this->field_config['salario']['format_pos']); 
      }
      if ('' !== $this->immediate_boss || (!empty($format_fields) && isset($format_fields['immediate_boss'])))
      {
          nmgp_Form_Num_Val($this->immediate_boss, $this->field_config['immediate_boss']['symbol_grp'], $this->field_config['immediate_boss']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['immediate_boss']['symbol_fmt']) ; 
      }
      if ((!empty($this->fechaeps) && 'null' != $this->fechaeps) || (!empty($format_fields) && isset($format_fields['fechaeps'])))
      {
          nm_volta_data($this->fechaeps, $this->field_config['fechaeps']['date_format']) ; 
          nmgp_Form_Datas($this->fechaeps, $this->field_config['fechaeps']['date_format'], $this->field_config['fechaeps']['date_sep']) ;  
      }
      elseif ('null' == $this->fechaeps || '' == $this->fechaeps)
      {
          $this->fechaeps = '';
      }
      if ((!empty($this->fechaarl) && 'null' != $this->fechaarl) || (!empty($format_fields) && isset($format_fields['fechaarl'])))
      {
          nm_volta_data($this->fechaarl, $this->field_config['fechaarl']['date_format']) ; 
          nmgp_Form_Datas($this->fechaarl, $this->field_config['fechaarl']['date_format'], $this->field_config['fechaarl']['date_sep']) ;  
      }
      elseif ('null' == $this->fechaarl || '' == $this->fechaarl)
      {
          $this->fechaarl = '';
      }
      if ((!empty($this->fechapen) && 'null' != $this->fechapen) || (!empty($format_fields) && isset($format_fields['fechapen'])))
      {
          nm_volta_data($this->fechapen, $this->field_config['fechapen']['date_format']) ; 
          nmgp_Form_Datas($this->fechapen, $this->field_config['fechapen']['date_format'], $this->field_config['fechapen']['date_sep']) ;  
      }
      elseif ('null' == $this->fechapen || '' == $this->fechapen)
      {
          $this->fechapen = '';
      }
      if ((!empty($this->fechafondocesa) && 'null' != $this->fechafondocesa) || (!empty($format_fields) && isset($format_fields['fechafondocesa'])))
      {
          nm_volta_data($this->fechafondocesa, $this->field_config['fechafondocesa']['date_format']) ; 
          nmgp_Form_Datas($this->fechafondocesa, $this->field_config['fechafondocesa']['date_format'], $this->field_config['fechafondocesa']['date_sep']) ;  
      }
      elseif ('null' == $this->fechafondocesa || '' == $this->fechafondocesa)
      {
          $this->fechafondocesa = '';
      }
      if ((!empty($this->fechacaja) && 'null' != $this->fechacaja) || (!empty($format_fields) && isset($format_fields['fechacaja'])))
      {
          nm_volta_data($this->fechacaja, $this->field_config['fechacaja']['date_format']) ; 
          nmgp_Form_Datas($this->fechacaja, $this->field_config['fechacaja']['date_format'], $this->field_config['fechacaja']['date_sep']) ;  
      }
      elseif ('null' == $this->fechacaja || '' == $this->fechacaja)
      {
          $this->fechacaja = '';
      }
      if ('' !== $this->personas_acargo || (!empty($format_fields) && isset($format_fields['personas_acargo'])))
      {
          nmgp_Form_Num_Val($this->personas_acargo, $this->field_config['personas_acargo']['symbol_grp'], $this->field_config['personas_acargo']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['personas_acargo']['symbol_fmt']) ; 
      }
      if ('' !== $this->num_hijos || (!empty($format_fields) && isset($format_fields['num_hijos'])))
      {
          nmgp_Form_Num_Val($this->num_hijos, $this->field_config['num_hijos']['symbol_grp'], $this->field_config['num_hijos']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['num_hijos']['symbol_fmt']) ; 
      }
      if ((!empty($this->fexpcarnet) && 'null' != $this->fexpcarnet) || (!empty($format_fields) && isset($format_fields['fexpcarnet'])))
      {
          nm_volta_data($this->fexpcarnet, $this->field_config['fexpcarnet']['date_format']) ; 
          nmgp_Form_Datas($this->fexpcarnet, $this->field_config['fexpcarnet']['date_format'], $this->field_config['fexpcarnet']['date_sep']) ;  
      }
      elseif ('null' == $this->fexpcarnet || '' == $this->fexpcarnet)
      {
          $this->fexpcarnet = '';
      }
      if ((!empty($this->fvencecarnet) && 'null' != $this->fvencecarnet) || (!empty($format_fields) && isset($format_fields['fvencecarnet'])))
      {
          nm_volta_data($this->fvencecarnet, $this->field_config['fvencecarnet']['date_format']) ; 
          nmgp_Form_Datas($this->fvencecarnet, $this->field_config['fvencecarnet']['date_format'], $this->field_config['fvencecarnet']['date_sep']) ;  
      }
      elseif ('null' == $this->fvencecarnet || '' == $this->fvencecarnet)
      {
          $this->fvencecarnet = '';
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
      $guarda_format_hora = $this->field_config['fnacimiento']['date_format'];
      if ($this->fnacimiento != "")  
      { 
          nm_conv_data($this->fnacimiento, $this->field_config['fnacimiento']['date_format']) ; 
          $this->fnacimiento_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fnacimiento_hora = substr($this->fnacimiento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fnacimiento_hora = substr($this->fnacimiento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fnacimiento_hora = substr($this->fnacimiento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fnacimiento_hora = substr($this->fnacimiento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fnacimiento_hora = substr($this->fnacimiento_hora, 0, -4);
          }
      } 
      if ($this->fnacimiento == "" && $use_null)  
      { 
          $this->fnacimiento = "null" ; 
      } 
      $this->field_config['fnacimiento']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_ing']['date_format'];
      if ($this->fecha_ing != "")  
      { 
          nm_conv_data($this->fecha_ing, $this->field_config['fecha_ing']['date_format']) ; 
          $this->fecha_ing_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_ing_hora = substr($this->fecha_ing_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_ing_hora = substr($this->fecha_ing_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_ing_hora = substr($this->fecha_ing_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_ing_hora = substr($this->fecha_ing_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_ing_hora = substr($this->fecha_ing_hora, 0, -4);
          }
      } 
      if ($this->fecha_ing == "" && $use_null)  
      { 
          $this->fecha_ing = "null" ; 
      } 
      $this->field_config['fecha_ing']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechafin']['date_format'];
      if ($this->fechafin != "")  
      { 
          nm_conv_data($this->fechafin, $this->field_config['fechafin']['date_format']) ; 
          $this->fechafin_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechafin_hora = substr($this->fechafin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechafin_hora = substr($this->fechafin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechafin_hora = substr($this->fechafin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechafin_hora = substr($this->fechafin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechafin_hora = substr($this->fechafin_hora, 0, -4);
          }
      } 
      if ($this->fechafin == "" && $use_null)  
      { 
          $this->fechafin = "null" ; 
      } 
      $this->field_config['fechafin']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechaeps']['date_format'];
      if ($this->fechaeps != "")  
      { 
          nm_conv_data($this->fechaeps, $this->field_config['fechaeps']['date_format']) ; 
          $this->fechaeps_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechaeps_hora = substr($this->fechaeps_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechaeps_hora = substr($this->fechaeps_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechaeps_hora = substr($this->fechaeps_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechaeps_hora = substr($this->fechaeps_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechaeps_hora = substr($this->fechaeps_hora, 0, -4);
          }
      } 
      if ($this->fechaeps == "" && $use_null)  
      { 
          $this->fechaeps = "null" ; 
      } 
      $this->field_config['fechaeps']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechaarl']['date_format'];
      if ($this->fechaarl != "")  
      { 
          nm_conv_data($this->fechaarl, $this->field_config['fechaarl']['date_format']) ; 
          $this->fechaarl_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechaarl_hora = substr($this->fechaarl_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechaarl_hora = substr($this->fechaarl_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechaarl_hora = substr($this->fechaarl_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechaarl_hora = substr($this->fechaarl_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechaarl_hora = substr($this->fechaarl_hora, 0, -4);
          }
      } 
      if ($this->fechaarl == "" && $use_null)  
      { 
          $this->fechaarl = "null" ; 
      } 
      $this->field_config['fechaarl']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechapen']['date_format'];
      if ($this->fechapen != "")  
      { 
          nm_conv_data($this->fechapen, $this->field_config['fechapen']['date_format']) ; 
          $this->fechapen_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechapen_hora = substr($this->fechapen_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechapen_hora = substr($this->fechapen_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechapen_hora = substr($this->fechapen_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechapen_hora = substr($this->fechapen_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechapen_hora = substr($this->fechapen_hora, 0, -4);
          }
      } 
      if ($this->fechapen == "" && $use_null)  
      { 
          $this->fechapen = "null" ; 
      } 
      $this->field_config['fechapen']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechafondocesa']['date_format'];
      if ($this->fechafondocesa != "")  
      { 
          nm_conv_data($this->fechafondocesa, $this->field_config['fechafondocesa']['date_format']) ; 
          $this->fechafondocesa_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechafondocesa_hora = substr($this->fechafondocesa_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechafondocesa_hora = substr($this->fechafondocesa_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechafondocesa_hora = substr($this->fechafondocesa_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechafondocesa_hora = substr($this->fechafondocesa_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechafondocesa_hora = substr($this->fechafondocesa_hora, 0, -4);
          }
      } 
      if ($this->fechafondocesa == "" && $use_null)  
      { 
          $this->fechafondocesa = "null" ; 
      } 
      $this->field_config['fechafondocesa']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fechacaja']['date_format'];
      if ($this->fechacaja != "")  
      { 
          nm_conv_data($this->fechacaja, $this->field_config['fechacaja']['date_format']) ; 
          $this->fechacaja_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fechacaja_hora = substr($this->fechacaja_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fechacaja_hora = substr($this->fechacaja_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fechacaja_hora = substr($this->fechacaja_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fechacaja_hora = substr($this->fechacaja_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fechacaja_hora = substr($this->fechacaja_hora, 0, -4);
          }
      } 
      if ($this->fechacaja == "" && $use_null)  
      { 
          $this->fechacaja = "null" ; 
      } 
      $this->field_config['fechacaja']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fexpcarnet']['date_format'];
      if ($this->fexpcarnet != "")  
      { 
          nm_conv_data($this->fexpcarnet, $this->field_config['fexpcarnet']['date_format']) ; 
          $this->fexpcarnet_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fexpcarnet_hora = substr($this->fexpcarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fexpcarnet_hora = substr($this->fexpcarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fexpcarnet_hora = substr($this->fexpcarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fexpcarnet_hora = substr($this->fexpcarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fexpcarnet_hora = substr($this->fexpcarnet_hora, 0, -4);
          }
      } 
      if ($this->fexpcarnet == "" && $use_null)  
      { 
          $this->fexpcarnet = "null" ; 
      } 
      $this->field_config['fexpcarnet']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fvencecarnet']['date_format'];
      if ($this->fvencecarnet != "")  
      { 
          nm_conv_data($this->fvencecarnet, $this->field_config['fvencecarnet']['date_format']) ; 
          $this->fvencecarnet_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fvencecarnet_hora = substr($this->fvencecarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fvencecarnet_hora = substr($this->fvencecarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fvencecarnet_hora = substr($this->fvencecarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fvencecarnet_hora = substr($this->fvencecarnet_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fvencecarnet_hora = substr($this->fvencecarnet_hora, 0, -4);
          }
      } 
      if ($this->fvencecarnet == "" && $use_null)  
      { 
          $this->fvencecarnet = "null" ; 
      } 
      $this->field_config['fvencecarnet']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_foto();
          $this->ajax_return_values_presentacion();
          $this->ajax_return_values_identificatipo();
          $this->ajax_return_values_id_empleado();
          $this->ajax_return_values_primer_nombre();
          $this->ajax_return_values_segundo_nombre();
          $this->ajax_return_values_primer_apellido();
          $this->ajax_return_values_segundo_apellido();
          $this->ajax_return_values_sexo();
          $this->ajax_return_values_estadociv();
          $this->ajax_return_values_direccion();
          $this->ajax_return_values_mail();
          $this->ajax_return_values_telefono();
          $this->ajax_return_values_celular();
          $this->ajax_return_values_fnacimiento();
          $this->ajax_return_values_lugarnac();
          $this->ajax_return_values_estrato();
          $this->ajax_return_values_tipo_sangre();
          $this->ajax_return_values_rh();
          $this->ajax_return_values_escolaridad();
          $this->ajax_return_values_casa_propia();
          $this->ajax_return_values_profesion();
          $this->ajax_return_values_fecha_ing();
          $this->ajax_return_values_fechafin();
          $this->ajax_return_values_tipocont();
          $this->ajax_return_values_empresa();
          $this->ajax_return_values_ccost();
          $this->ajax_return_values_cargo();
          $this->ajax_return_values_salario();
          $this->ajax_return_values_formapago();
          $this->ajax_return_values_tipo_parametro();
          $this->ajax_return_values_immediate_boss();
          $this->ajax_return_values_activo();
          $this->ajax_return_values_banco();
          $this->ajax_return_values_tipocuenta();
          $this->ajax_return_values_ncuenta();
          $this->ajax_return_values_eps();
          $this->ajax_return_values_fechaeps();
          $this->ajax_return_values_arl();
          $this->ajax_return_values_fechaarl();
          $this->ajax_return_values_fpen();
          $this->ajax_return_values_fechapen();
          $this->ajax_return_values_fondocesan();
          $this->ajax_return_values_fechafondocesa();
          $this->ajax_return_values_caja();
          $this->ajax_return_values_fechacaja();
          $this->ajax_return_values_riesgo();
          $this->ajax_return_values_pratica_deporte();
          $this->ajax_return_values_cual_deporte();
          $this->ajax_return_values_alergico();
          $this->ajax_return_values_nombre_alergia();
          $this->ajax_return_values_personas_acargo();
          $this->ajax_return_values_num_hijos();
          $this->ajax_return_values_fexpcarnet();
          $this->ajax_return_values_nrocarnet();
          $this->ajax_return_values_fvencecarnet();
          $this->ajax_return_values_motivoret();
          $this->ajax_return_values_observacion();
          $this->ajax_return_values_firma_digital();
          $this->ajax_return_values_cap();
          $this->ajax_return_values_id_t();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_t']['keyVal'] = form_empleados_2_mob_pack_protect_string($this->nmgp_dados_form['id_t']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['foreign_key']['idt_empleado'] = $this->nmgp_dados_form['id_t'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['where_filter'] = "idt_empleado = " . $this->nmgp_dados_form['id_t'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['where_detal']  = "idt_empleado = " . $this->nmgp_dados_form['id_t'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- foto
   function ajax_return_values_foto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("foto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->foto);
              $aLookup = array();
   $out_foto = '';
   $out1_foto = '';
   if ($this->foto != "" && $this->foto != "none")   
   { 
       $path_foto = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->foto;
       $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
       if (is_file($path_foto))  
       { 
           $NM_ler_img = true;
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_" . $md5_foto . ".gif" ;  
           $out1_foto = $out_foto; 
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_foto = fopen($path_foto, "r") ; 
               $reg_foto = fread($tmp_foto, filesize($path_foto)) ; 
               fclose($tmp_foto) ;  
               $arq_foto = fopen($this->Ini->root . $out_foto, "w") ;  
               fwrite($arq_foto, $reg_foto) ;  
               fclose($arq_foto) ;  
           } 
           $NM_redim_img = true;
           $md5_foto  = md5($this->foto);
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_150164" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_foto);
                   $sc_obj_img->setWidth(150);
                   $sc_obj_img->setHeight(164);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_foto);
               } 
               else 
               { 
                   $out_foto = $out1_foto;
               } 
           } 
       } 
   } 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['foto'] = array(
                       'row'    => '',
               'type'    => 'imagem',
               'valList' => array($sTmpValue),
               'imgFile' => $out_foto,
               'imgOrig' => $out1_foto,
               'keepImg' => $sKeepImage,
               'hideName' => 'S',
              );
          }
   }

          //----- presentacion
   function ajax_return_values_presentacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("presentacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->presentacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['presentacion'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- identificatipo
   function ajax_return_values_identificatipo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("identificatipo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->identificatipo);
              $aLookup = array();
              $this->_tmp_lookup_identificatipo = $this->identificatipo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"identificatipo\"";
          if (isset($this->NM_ajax_info['select_html']['identificatipo']) && !empty($this->NM_ajax_info['select_html']['identificatipo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['identificatipo'];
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

                  if ($this->identificatipo == $sValue)
                  {
                      $this->_tmp_lookup_identificatipo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['identificatipo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['identificatipo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['identificatipo']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['identificatipo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['identificatipo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['identificatipo']['labList'] = $aLabel;
          }
   }

          //----- id_empleado
   function ajax_return_values_id_empleado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_empleado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_empleado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_empleado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- primer_nombre
   function ajax_return_values_primer_nombre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("primer_nombre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->primer_nombre);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['primer_nombre'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- segundo_nombre
   function ajax_return_values_segundo_nombre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("segundo_nombre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->segundo_nombre);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['segundo_nombre'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- primer_apellido
   function ajax_return_values_primer_apellido($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("primer_apellido", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->primer_apellido);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['primer_apellido'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- segundo_apellido
   function ajax_return_values_segundo_apellido($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("segundo_apellido", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->segundo_apellido);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['segundo_apellido'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- sexo
   function ajax_return_values_sexo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sexo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sexo);
              $aLookup = array();
              $this->_tmp_lookup_sexo = $this->sexo;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('F') => form_empleados_2_mob_pack_protect_string("Femenino"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('M') => form_empleados_2_mob_pack_protect_string("Masculino"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_sexo'][] = 'F';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_sexo'][] = 'M';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"sexo\"";
          if (isset($this->NM_ajax_info['select_html']['sexo']) && !empty($this->NM_ajax_info['select_html']['sexo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['sexo'];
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

                  if ($this->sexo == $sValue)
                  {
                      $this->_tmp_lookup_sexo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['sexo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sexo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sexo']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sexo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sexo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sexo']['labList'] = $aLabel;
          }
   }

          //----- estadociv
   function ajax_return_values_estadociv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estadociv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estadociv);
              $aLookup = array();
              $this->_tmp_lookup_estadociv = $this->estadociv;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("Soltero(a)"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("Casado(a)"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('3') => form_empleados_2_mob_pack_protect_string("Unión Libre"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('4') => form_empleados_2_mob_pack_protect_string("Separado(a)"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('5') => form_empleados_2_mob_pack_protect_string("Viudo(a)"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '5';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"estadociv\"";
          if (isset($this->NM_ajax_info['select_html']['estadociv']) && !empty($this->NM_ajax_info['select_html']['estadociv']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['estadociv'];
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

                  if ($this->estadociv == $sValue)
                  {
                      $this->_tmp_lookup_estadociv = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['estadociv'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estadociv']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estadociv']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estadociv']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estadociv']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estadociv']['labList'] = $aLabel;
          }
   }

          //----- direccion
   function ajax_return_values_direccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("direccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->direccion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['direccion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- mail
   function ajax_return_values_mail($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mail", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->mail);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['mail'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- telefono
   function ajax_return_values_telefono($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("telefono", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->telefono);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['telefono'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- celular
   function ajax_return_values_celular($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("celular", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->celular);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['celular'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fnacimiento
   function ajax_return_values_fnacimiento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fnacimiento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fnacimiento);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fnacimiento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lugarnac
   function ajax_return_values_lugarnac($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lugarnac", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lugarnac);
              $aLookup = array();
              $this->_tmp_lookup_lugarnac = $this->lugarnac;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->lugarnac), 1, -1) . " ORDER BY nombremunicipio";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->lugarnac)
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
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['lugarnac'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['lugarnac']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['lugarnac']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['lugarnac']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_lugarnac))]) ? $aLookup[0][form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_lugarnac))] : "";
          $this->NM_ajax_info['fldList']['lugarnac_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- estrato
   function ajax_return_values_estrato($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estrato", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estrato);
              $aLookup = array();
              $this->_tmp_lookup_estrato = $this->estrato;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("1"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("2"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('3') => form_empleados_2_mob_pack_protect_string("3"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('4') => form_empleados_2_mob_pack_protect_string("4"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('5') => form_empleados_2_mob_pack_protect_string("5"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '5';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"estrato\"";
          if (isset($this->NM_ajax_info['select_html']['estrato']) && !empty($this->NM_ajax_info['select_html']['estrato']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['estrato'];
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

                  if ($this->estrato == $sValue)
                  {
                      $this->_tmp_lookup_estrato = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['estrato'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estrato']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estrato']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estrato']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estrato']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estrato']['labList'] = $aLabel;
          }
   }

          //----- tipo_sangre
   function ajax_return_values_tipo_sangre($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_sangre", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_sangre);
              $aLookup = array();
              $this->_tmp_lookup_tipo_sangre = $this->tipo_sangre;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("A"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("B"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('3') => form_empleados_2_mob_pack_protect_string("O"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('4') => form_empleados_2_mob_pack_protect_string("AB"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '4';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_sangre\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_sangre']) && !empty($this->NM_ajax_info['select_html']['tipo_sangre']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_sangre'];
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

                  if ($this->tipo_sangre == $sValue)
                  {
                      $this->_tmp_lookup_tipo_sangre = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_sangre'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_sangre']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_sangre']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_sangre']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_sangre']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_sangre']['labList'] = $aLabel;
          }
   }

          //----- rh
   function ajax_return_values_rh($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rh", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rh);
              $aLookup = array();
              $this->_tmp_lookup_rh = $this->rh;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("+"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("-"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_rh'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_rh'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"rh\"";
          if (isset($this->NM_ajax_info['select_html']['rh']) && !empty($this->NM_ajax_info['select_html']['rh']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['rh'];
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

                  if ($this->rh == $sValue)
                  {
                      $this->_tmp_lookup_rh = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['rh'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rh']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rh']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rh']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rh']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rh']['labList'] = $aLabel;
          }
   }

          //----- escolaridad
   function ajax_return_values_escolaridad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("escolaridad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->escolaridad);
              $aLookup = array();
              $this->_tmp_lookup_escolaridad = $this->escolaridad;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_escolaridad, descripcion  FROM escolaridad  ORDER BY id_escolaridad";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['escolaridad']) && !empty($this->NM_ajax_info['select_html']['escolaridad']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['escolaridad'];
          }
          $this->NM_ajax_info['fldList']['escolaridad'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 4,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['escolaridad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['escolaridad']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['escolaridad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['escolaridad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['escolaridad']['labList'] = $aLabel;
          }
   }

          //----- casa_propia
   function ajax_return_values_casa_propia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("casa_propia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->casa_propia);
              $aLookup = array();
              $this->_tmp_lookup_casa_propia = $this->casa_propia;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("SI"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['casa_propia']) && !empty($this->NM_ajax_info['select_html']['casa_propia']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['casa_propia'];
          }
          $this->NM_ajax_info['fldList']['casa_propia'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['casa_propia']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['casa_propia']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['casa_propia']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['casa_propia']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['casa_propia']['labList'] = $aLabel;
          }
   }

          //----- profesion
   function ajax_return_values_profesion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("profesion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->profesion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['profesion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fecha_ing
   function ajax_return_values_fecha_ing($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_ing", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_ing);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_ing'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fechafin
   function ajax_return_values_fechafin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechafin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechafin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechafin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipocont
   function ajax_return_values_tipocont($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipocont", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipocont);
              $aLookup = array();
              $this->_tmp_lookup_tipocont = $this->tipocont;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, descripcion  FROM rh_tipo_contrato  ORDER BY descripcion";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipocont\"";
          if (isset($this->NM_ajax_info['select_html']['tipocont']) && !empty($this->NM_ajax_info['select_html']['tipocont']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipocont'];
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

                  if ($this->tipocont == $sValue)
                  {
                      $this->_tmp_lookup_tipocont = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipocont'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipocont']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipocont']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipocont']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipocont']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipocont']['labList'] = $aLabel;
          }
   }

          //----- empresa
   function ajax_return_values_empresa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empresa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empresa);
              $aLookup = array();
              $this->_tmp_lookup_empresa = $this->empresa;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'][] = $rs->fields[0];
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
          $sSelComp = "name=\"empresa\"";
          if (isset($this->NM_ajax_info['select_html']['empresa']) && !empty($this->NM_ajax_info['select_html']['empresa']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['empresa'];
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

                  if ($this->empresa == $sValue)
                  {
                      $this->_tmp_lookup_empresa = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['empresa'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['empresa']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['empresa']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['empresa']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['empresa']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['empresa']['labList'] = $aLabel;
          }
   }

          //----- ccost
   function ajax_return_values_ccost($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ccost", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ccost);
              $aLookup = array();
              $this->_tmp_lookup_ccost = $this->ccost;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, nombre + ' - ' + codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(nombre,' - ',codigo)  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, nombre&' - '&codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, nombre + ' - ' + codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   else
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'][] = $rs->fields[0];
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
          $sSelComp = "name=\"ccost\"";
          if (isset($this->NM_ajax_info['select_html']['ccost']) && !empty($this->NM_ajax_info['select_html']['ccost']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['ccost'];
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

                  if ($this->ccost == $sValue)
                  {
                      $this->_tmp_lookup_ccost = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['ccost'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['ccost']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['ccost']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['ccost']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['ccost']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['ccost']['labList'] = $aLabel;
          }
   }

          //----- cargo
   function ajax_return_values_cargo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cargo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cargo);
              $aLookup = array();
              $this->_tmp_lookup_cargo = $this->cargo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cargo\"";
          if (isset($this->NM_ajax_info['select_html']['cargo']) && !empty($this->NM_ajax_info['select_html']['cargo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['cargo'];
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

                  if ($this->cargo == $sValue)
                  {
                      $this->_tmp_lookup_cargo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['cargo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cargo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cargo']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cargo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cargo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cargo']['labList'] = $aLabel;
          }
   }

          //----- salario
   function ajax_return_values_salario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("salario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->salario);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['salario'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- formapago
   function ajax_return_values_formapago($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("formapago", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->formapago);
              $aLookup = array();
              $this->_tmp_lookup_formapago = $this->formapago;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("Quincenal"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("Mensual"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_formapago'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_formapago'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['formapago']) && !empty($this->NM_ajax_info['select_html']['formapago']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['formapago'];
          }
          $this->NM_ajax_info['fldList']['formapago'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['formapago']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['formapago']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['formapago']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['formapago']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['formapago']['labList'] = $aLabel;
          }
   }

          //----- tipo_parametro
   function ajax_return_values_tipo_parametro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_parametro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_parametro);
              $aLookup = array();
              $this->_tmp_lookup_tipo_parametro = $this->tipo_parametro;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT DISTINCT tipo_cuenta, (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento  ORDER BY tipo_cuenta";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_parametro\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_parametro']) && !empty($this->NM_ajax_info['select_html']['tipo_parametro']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_parametro'];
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

                  if ($this->tipo_parametro == $sValue)
                  {
                      $this->_tmp_lookup_tipo_parametro = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_parametro'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_parametro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_parametro']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_parametro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_parametro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_parametro']['labList'] = $aLabel;
          }
   }

          //----- immediate_boss
   function ajax_return_values_immediate_boss($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("immediate_boss", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->immediate_boss);
              $aLookup = array();
              $this->_tmp_lookup_immediate_boss = $this->immediate_boss;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("immediate_boss");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss)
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
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_immediate_boss'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['immediate_boss'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['immediate_boss']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['immediate_boss']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['immediate_boss']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_immediate_boss))]) ? $aLookup[0][form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_immediate_boss))] : "";
          $this->NM_ajax_info['fldList']['immediate_boss_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- activo
   function ajax_return_values_activo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("activo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->activo);
              $aLookup = array();
              $this->_tmp_lookup_activo = $this->activo;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("SI"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_activo'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_activo'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"activo\"";
          if (isset($this->NM_ajax_info['select_html']['activo']) && !empty($this->NM_ajax_info['select_html']['activo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['activo'];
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

                  if ($this->activo == $sValue)
                  {
                      $this->_tmp_lookup_activo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['activo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['activo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['activo']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['activo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['activo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['activo']['labList'] = $aLabel;
          }
   }

          //----- banco
   function ajax_return_values_banco($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("banco", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->banco);
              $aLookup = array();
              $this->_tmp_lookup_banco = $this->banco;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores where emp_financiera=1  ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'][] = $rs->fields[0];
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
          $sSelComp = "name=\"banco\"";
          if (isset($this->NM_ajax_info['select_html']['banco']) && !empty($this->NM_ajax_info['select_html']['banco']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['banco'];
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

                  if ($this->banco == $sValue)
                  {
                      $this->_tmp_lookup_banco = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['banco'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['banco']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['banco']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['banco']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['banco']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['banco']['labList'] = $aLabel;
          }
   }

          //----- tipocuenta
   function ajax_return_values_tipocuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipocuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipocuenta);
              $aLookup = array();
              $this->_tmp_lookup_tipocuenta = $this->tipocuenta;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("AHORROS"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("CORRIENTE"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocuenta'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocuenta'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipocuenta\"";
          if (isset($this->NM_ajax_info['select_html']['tipocuenta']) && !empty($this->NM_ajax_info['select_html']['tipocuenta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipocuenta'];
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

                  if ($this->tipocuenta == $sValue)
                  {
                      $this->_tmp_lookup_tipocuenta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipocuenta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipocuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipocuenta']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipocuenta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipocuenta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipocuenta']['labList'] = $aLabel;
          }
   }

          //----- ncuenta
   function ajax_return_values_ncuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ncuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ncuenta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ncuenta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- eps
   function ajax_return_values_eps($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("eps", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->eps);
              $aLookup = array();
              $this->_tmp_lookup_eps = $this->eps;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'][] = $rs->fields[0];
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
          $sSelComp = "name=\"eps\"";
          if (isset($this->NM_ajax_info['select_html']['eps']) && !empty($this->NM_ajax_info['select_html']['eps']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['eps'];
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

                  if ($this->eps == $sValue)
                  {
                      $this->_tmp_lookup_eps = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['eps'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['eps']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['eps']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['eps']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['eps']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['eps']['labList'] = $aLabel;
          }
   }

          //----- fechaeps
   function ajax_return_values_fechaeps($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechaeps", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechaeps);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechaeps'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- arl
   function ajax_return_values_arl($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("arl", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->arl);
              $aLookup = array();
              $this->_tmp_lookup_arl = $this->arl;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'][] = $rs->fields[0];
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
          $sSelComp = "name=\"arl\"";
          if (isset($this->NM_ajax_info['select_html']['arl']) && !empty($this->NM_ajax_info['select_html']['arl']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['arl'];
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

                  if ($this->arl == $sValue)
                  {
                      $this->_tmp_lookup_arl = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['arl'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['arl']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['arl']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['arl']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['arl']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['arl']['labList'] = $aLabel;
          }
   }

          //----- fechaarl
   function ajax_return_values_fechaarl($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechaarl", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechaarl);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechaarl'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fpen
   function ajax_return_values_fpen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fpen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fpen);
              $aLookup = array();
              $this->_tmp_lookup_fpen = $this->fpen;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'][] = $rs->fields[0];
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
          $sSelComp = "name=\"fpen\"";
          if (isset($this->NM_ajax_info['select_html']['fpen']) && !empty($this->NM_ajax_info['select_html']['fpen']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['fpen'];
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

                  if ($this->fpen == $sValue)
                  {
                      $this->_tmp_lookup_fpen = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['fpen'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['fpen']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['fpen']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['fpen']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['fpen']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['fpen']['labList'] = $aLabel;
          }
   }

          //----- fechapen
   function ajax_return_values_fechapen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechapen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechapen);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechapen'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fondocesan
   function ajax_return_values_fondocesan($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fondocesan", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fondocesan);
              $aLookup = array();
              $this->_tmp_lookup_fondocesan = $this->fondocesan;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'][] = $rs->fields[0];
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
          $sSelComp = "name=\"fondocesan\"";
          if (isset($this->NM_ajax_info['select_html']['fondocesan']) && !empty($this->NM_ajax_info['select_html']['fondocesan']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['fondocesan'];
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

                  if ($this->fondocesan == $sValue)
                  {
                      $this->_tmp_lookup_fondocesan = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['fondocesan'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['fondocesan']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['fondocesan']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['fondocesan']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['fondocesan']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['fondocesan']['labList'] = $aLabel;
          }
   }

          //----- fechafondocesa
   function ajax_return_values_fechafondocesa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechafondocesa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechafondocesa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechafondocesa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- caja
   function ajax_return_values_caja($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("caja", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->caja);
              $aLookup = array();
              $this->_tmp_lookup_caja = $this->caja;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array(); 
}
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('') => form_empleados_2_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'][] = $rs->fields[0];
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
          $sSelComp = "name=\"caja\"";
          if (isset($this->NM_ajax_info['select_html']['caja']) && !empty($this->NM_ajax_info['select_html']['caja']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['caja'];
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

                  if ($this->caja == $sValue)
                  {
                      $this->_tmp_lookup_caja = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['caja'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['caja']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['caja']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['caja']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['caja']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['caja']['labList'] = $aLabel;
          }
   }

          //----- fechacaja
   function ajax_return_values_fechacaja($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fechacaja", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fechacaja);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fechacaja'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- riesgo
   function ajax_return_values_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->riesgo);
              $aLookup = array();
              $this->_tmp_lookup_riesgo = $this->riesgo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_clasearp, clase  FROM rh_clasearp  ORDER BY clase";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_empleados_2_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"riesgo\"";
          if (isset($this->NM_ajax_info['select_html']['riesgo']) && !empty($this->NM_ajax_info['select_html']['riesgo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['riesgo'];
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

                  if ($this->riesgo == $sValue)
                  {
                      $this->_tmp_lookup_riesgo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['riesgo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['riesgo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['riesgo']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['riesgo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['riesgo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['riesgo']['labList'] = $aLabel;
          }
   }

          //----- pratica_deporte
   function ajax_return_values_pratica_deporte($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pratica_deporte", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pratica_deporte);
              $aLookup = array();
              $this->_tmp_lookup_pratica_deporte = $this->pratica_deporte;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("SI"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_pratica_deporte'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_pratica_deporte'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"pratica_deporte\"";
          if (isset($this->NM_ajax_info['select_html']['pratica_deporte']) && !empty($this->NM_ajax_info['select_html']['pratica_deporte']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['pratica_deporte'];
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

                  if ($this->pratica_deporte == $sValue)
                  {
                      $this->_tmp_lookup_pratica_deporte = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['pratica_deporte'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['pratica_deporte']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['pratica_deporte']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['pratica_deporte']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['pratica_deporte']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['pratica_deporte']['labList'] = $aLabel;
          }
   }

          //----- cual_deporte
   function ajax_return_values_cual_deporte($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cual_deporte", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cual_deporte);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cual_deporte'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- alergico
   function ajax_return_values_alergico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("alergico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->alergico);
              $aLookup = array();
              $this->_tmp_lookup_alergico = $this->alergico;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("SI"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_alergico'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_alergico'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"alergico\"";
          if (isset($this->NM_ajax_info['select_html']['alergico']) && !empty($this->NM_ajax_info['select_html']['alergico']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['alergico'];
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

                  if ($this->alergico == $sValue)
                  {
                      $this->_tmp_lookup_alergico = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['alergico'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['alergico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['alergico']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['alergico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['alergico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['alergico']['labList'] = $aLabel;
          }
   }

          //----- nombre_alergia
   function ajax_return_values_nombre_alergia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_alergia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_alergia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre_alergia'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- personas_acargo
   function ajax_return_values_personas_acargo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("personas_acargo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->personas_acargo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['personas_acargo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- num_hijos
   function ajax_return_values_num_hijos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("num_hijos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->num_hijos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['num_hijos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fexpcarnet
   function ajax_return_values_fexpcarnet($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fexpcarnet", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fexpcarnet);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fexpcarnet'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- nrocarnet
   function ajax_return_values_nrocarnet($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nrocarnet", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nrocarnet);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nrocarnet'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fvencecarnet
   function ajax_return_values_fvencecarnet($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fvencecarnet", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fvencecarnet);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fvencecarnet'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- motivoret
   function ajax_return_values_motivoret($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("motivoret", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->motivoret);
              $aLookup = array();
              $this->_tmp_lookup_motivoret = $this->motivoret;

$aLookup[] = array(form_empleados_2_mob_pack_protect_string('1') => form_empleados_2_mob_pack_protect_string("Mutuo Acuerdo"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('2') => form_empleados_2_mob_pack_protect_string("Vencimiento de Contrato"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('3') => form_empleados_2_mob_pack_protect_string("Vencimiento de la Obra o Servicio"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('4') => form_empleados_2_mob_pack_protect_string("Voluntad del Trabajador"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('5') => form_empleados_2_mob_pack_protect_string("Situación que afecta al Trabajador"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('6') => form_empleados_2_mob_pack_protect_string("Situación que afecta al Empresario"));
$aLookup[] = array(form_empleados_2_mob_pack_protect_string('7') => form_empleados_2_mob_pack_protect_string("Otras"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '6';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_motivoret'][] = '7';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"motivoret\"";
          if (isset($this->NM_ajax_info['select_html']['motivoret']) && !empty($this->NM_ajax_info['select_html']['motivoret']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['motivoret'];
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

                  if ($this->motivoret == $sValue)
                  {
                      $this->_tmp_lookup_motivoret = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['motivoret'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['motivoret']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['motivoret']['valList'][$i] = form_empleados_2_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['motivoret']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['motivoret']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['motivoret']['labList'] = $aLabel;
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

          //----- firma_digital
   function ajax_return_values_firma_digital($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("firma_digital", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->firma_digital);
              $aLookup = array();
   $out_firma_digital = '';
   $out1_firma_digital = '';
   if ($this->firma_digital != "" && $this->firma_digital != "none")   
   { 
       $path_firma_digital = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->firma_digital;
       $md5_firma_digital  = md5("" . $_SESSION['nit_emp'] . $this->firma_digital);
       if (is_file($path_firma_digital))  
       { 
           $NM_ler_img = true;
           $out_firma_digital = $this->Ini->path_imag_temp . "/sc_firma_digital_" . $md5_firma_digital . ".gif" ;  
           $out1_firma_digital = $out_firma_digital; 
           if (is_file($this->Ini->root . $out_firma_digital))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_firma_digital) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_firma_digital = fopen($path_firma_digital, "r") ; 
               $reg_firma_digital = fread($tmp_firma_digital, filesize($path_firma_digital)) ; 
               fclose($tmp_firma_digital) ;  
               $arq_firma_digital = fopen($this->Ini->root . $out_firma_digital, "w") ;  
               fwrite($arq_firma_digital, $reg_firma_digital) ;  
               fclose($arq_firma_digital) ;  
           } 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out_firma_digital);
           $this->nmgp_return_img['firma_digital'][0] = $sc_obj_img->getHeight();
           $this->nmgp_return_img['firma_digital'][1] = $sc_obj_img->getWidth();
       } 
   } 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['firma_digital'] = array(
                       'row'    => '',
               'type'    => 'imagem',
               'valList' => array($sTmpValue),
               'imgFile' => $out_firma_digital,
               'imgOrig' => $out1_firma_digital,
               'keepImg' => $sKeepImage,
              );
          }
   }

          //----- cap
   function ajax_return_values_cap($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cap", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cap);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cap'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id_t
   function ajax_return_values_id_t($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_t", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_t);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_t'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_presentacion = $this->presentacion;
}
     $_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off';

 
      $nm_select = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) FROM empleados 
WHERE id_t =".$this->id_t ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
     if ($this->id_t != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_p[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->presentacion =$this->ds_p[0][0];
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_presentacion != $this->presentacion || (isset($bFlagRead_presentacion) && $bFlagRead_presentacion)))
    {
        $this->ajax_return_values_presentacion(true);
    }
}
$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off'; 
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
      $this->salario = str_replace($sc_parm1, $sc_parm2, $this->salario); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->salario = "'" . $this->salario . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->salario = str_replace("'", "", $this->salario); 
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
      $NM_val_form['foto'] = $this->foto;
      $NM_val_form['presentacion'] = $this->presentacion;
      $NM_val_form['identificatipo'] = $this->identificatipo;
      $NM_val_form['id_empleado'] = $this->id_empleado;
      $NM_val_form['primer_nombre'] = $this->primer_nombre;
      $NM_val_form['segundo_nombre'] = $this->segundo_nombre;
      $NM_val_form['primer_apellido'] = $this->primer_apellido;
      $NM_val_form['segundo_apellido'] = $this->segundo_apellido;
      $NM_val_form['sexo'] = $this->sexo;
      $NM_val_form['estadociv'] = $this->estadociv;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['mail'] = $this->mail;
      $NM_val_form['telefono'] = $this->telefono;
      $NM_val_form['celular'] = $this->celular;
      $NM_val_form['fnacimiento'] = $this->fnacimiento;
      $NM_val_form['lugarnac'] = $this->lugarnac;
      $NM_val_form['estrato'] = $this->estrato;
      $NM_val_form['tipo_sangre'] = $this->tipo_sangre;
      $NM_val_form['rh'] = $this->rh;
      $NM_val_form['escolaridad'] = $this->escolaridad;
      $NM_val_form['casa_propia'] = $this->casa_propia;
      $NM_val_form['profesion'] = $this->profesion;
      $NM_val_form['fecha_ing'] = $this->fecha_ing;
      $NM_val_form['fechafin'] = $this->fechafin;
      $NM_val_form['tipocont'] = $this->tipocont;
      $NM_val_form['empresa'] = $this->empresa;
      $NM_val_form['ccost'] = $this->ccost;
      $NM_val_form['cargo'] = $this->cargo;
      $NM_val_form['salario'] = $this->salario;
      $NM_val_form['formapago'] = $this->formapago;
      $NM_val_form['tipo_parametro'] = $this->tipo_parametro;
      $NM_val_form['immediate_boss'] = $this->immediate_boss;
      $NM_val_form['activo'] = $this->activo;
      $NM_val_form['banco'] = $this->banco;
      $NM_val_form['tipocuenta'] = $this->tipocuenta;
      $NM_val_form['ncuenta'] = $this->ncuenta;
      $NM_val_form['eps'] = $this->eps;
      $NM_val_form['fechaeps'] = $this->fechaeps;
      $NM_val_form['arl'] = $this->arl;
      $NM_val_form['fechaarl'] = $this->fechaarl;
      $NM_val_form['fpen'] = $this->fpen;
      $NM_val_form['fechapen'] = $this->fechapen;
      $NM_val_form['fondocesan'] = $this->fondocesan;
      $NM_val_form['fechafondocesa'] = $this->fechafondocesa;
      $NM_val_form['caja'] = $this->caja;
      $NM_val_form['fechacaja'] = $this->fechacaja;
      $NM_val_form['riesgo'] = $this->riesgo;
      $NM_val_form['pratica_deporte'] = $this->pratica_deporte;
      $NM_val_form['cual_deporte'] = $this->cual_deporte;
      $NM_val_form['alergico'] = $this->alergico;
      $NM_val_form['nombre_alergia'] = $this->nombre_alergia;
      $NM_val_form['personas_acargo'] = $this->personas_acargo;
      $NM_val_form['num_hijos'] = $this->num_hijos;
      $NM_val_form['fexpcarnet'] = $this->fexpcarnet;
      $NM_val_form['nrocarnet'] = $this->nrocarnet;
      $NM_val_form['fvencecarnet'] = $this->fvencecarnet;
      $NM_val_form['motivoret'] = $this->motivoret;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['firma_digital'] = $this->firma_digital;
      $NM_val_form['cap'] = $this->cap;
      $NM_val_form['id_t'] = $this->id_t;
      $NM_val_form['fecharetiro'] = $this->fecharetiro;
      if ($this->id_t == "")  
      { 
          $this->id_t = 0;
      } 
      if ($this->cargo == "")  
      { 
          $this->cargo = 0;
          $this->sc_force_zero[] = 'cargo';
      } 
      if ($this->salario == "")  
      { 
          $this->salario = 0;
          $this->sc_force_zero[] = 'salario';
      } 
      if ($this->lugarnac == "")  
      { 
          $this->lugarnac = 0;
          $this->sc_force_zero[] = 'lugarnac';
      } 
      if ($this->tipocont == "")  
      { 
          $this->tipocont = 0;
          $this->sc_force_zero[] = 'tipocont';
      } 
      if ($this->ccost == "")  
      { 
          $this->ccost = 0;
          $this->sc_force_zero[] = 'ccost';
      } 
      if ($this->eps == "")  
      { 
          $this->eps = 0;
          $this->sc_force_zero[] = 'eps';
      } 
      if ($this->arl == "")  
      { 
          $this->arl = 0;
          $this->sc_force_zero[] = 'arl';
      } 
      if ($this->fpen == "")  
      { 
          $this->fpen = 0;
          $this->sc_force_zero[] = 'fpen';
      } 
      if ($this->caja == "")  
      { 
          $this->caja = 0;
          $this->sc_force_zero[] = 'caja';
      } 
      if ($this->riesgo == "")  
      { 
          $this->riesgo = 0;
          $this->sc_force_zero[] = 'riesgo';
      } 
      if ($this->formapago == "")  
      { 
          $this->formapago = 0;
          $this->sc_force_zero[] = 'formapago';
      } 
      if ($this->estrato == "")  
      { 
          $this->estrato = 0;
          $this->sc_force_zero[] = 'estrato';
      } 
      if ($this->tipo_sangre == "")  
      { 
          $this->tipo_sangre = 0;
          $this->sc_force_zero[] = 'tipo_sangre';
      } 
      if ($this->motivoret == "")  
      { 
          $this->motivoret = 0;
          $this->sc_force_zero[] = 'motivoret';
      } 
      if ($this->banco == "")  
      { 
          $this->banco = 0;
          $this->sc_force_zero[] = 'banco';
      } 
      if ($this->empresa == "")  
      { 
          $this->empresa = 0;
          $this->sc_force_zero[] = 'empresa';
      } 
      if ($this->fondocesan == "")  
      { 
          $this->fondocesan = 0;
          $this->sc_force_zero[] = 'fondocesan';
      } 
      if ($this->identificatipo == "")  
      { 
          $this->identificatipo = 0;
          $this->sc_force_zero[] = 'identificatipo';
      } 
      if ($this->casa_propia == "")  
      { 
          $this->casa_propia = 0;
          $this->sc_force_zero[] = 'casa_propia';
      } 
      if ($this->pratica_deporte == "")  
      { 
          $this->pratica_deporte = 0;
          $this->sc_force_zero[] = 'pratica_deporte';
      } 
      if ($this->alergico == "")  
      { 
          $this->alergico = 0;
          $this->sc_force_zero[] = 'alergico';
      } 
      if ($this->personas_acargo == "")  
      { 
          $this->personas_acargo = 0;
          $this->sc_force_zero[] = 'personas_acargo';
      } 
      if ($this->num_hijos == "")  
      { 
          $this->num_hijos = 0;
          $this->sc_force_zero[] = 'num_hijos';
      } 
      if ($this->tipo_parametro == "")  
      { 
          $this->tipo_parametro = 0;
          $this->sc_force_zero[] = 'tipo_parametro';
      } 
      if ($this->immediate_boss == "")  
      { 
          $this->immediate_boss = 0;
          $this->sc_force_zero[] = 'immediate_boss';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->id_empleado_before_qstr = $this->id_empleado;
          $this->id_empleado = substr($this->Db->qstr($this->id_empleado), 1, -1); 
          if ($this->id_empleado == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->id_empleado = "null"; 
              $NM_val_null[] = "id_empleado";
          } 
          $this->primer_nombre_before_qstr = $this->primer_nombre;
          $this->primer_nombre = substr($this->Db->qstr($this->primer_nombre), 1, -1); 
          if ($this->primer_nombre == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->primer_nombre = "null"; 
              $NM_val_null[] = "primer_nombre";
          } 
          $this->segundo_nombre_before_qstr = $this->segundo_nombre;
          $this->segundo_nombre = substr($this->Db->qstr($this->segundo_nombre), 1, -1); 
          if ($this->segundo_nombre == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->segundo_nombre = "null"; 
              $NM_val_null[] = "segundo_nombre";
          } 
          $this->primer_apellido_before_qstr = $this->primer_apellido;
          $this->primer_apellido = substr($this->Db->qstr($this->primer_apellido), 1, -1); 
          if ($this->primer_apellido == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->primer_apellido = "null"; 
              $NM_val_null[] = "primer_apellido";
          } 
          $this->segundo_apellido_before_qstr = $this->segundo_apellido;
          $this->segundo_apellido = substr($this->Db->qstr($this->segundo_apellido), 1, -1); 
          if ($this->segundo_apellido == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->segundo_apellido = "null"; 
              $NM_val_null[] = "segundo_apellido";
          } 
          $this->sexo_before_qstr = $this->sexo;
          $this->sexo = substr($this->Db->qstr($this->sexo), 1, -1); 
          if ($this->sexo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sexo = "null"; 
              $NM_val_null[] = "sexo";
          } 
          $this->direccion_before_qstr = $this->direccion;
          $this->direccion = substr($this->Db->qstr($this->direccion), 1, -1); 
          if ($this->direccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->direccion = "null"; 
              $NM_val_null[] = "direccion";
          } 
          $this->estadociv_before_qstr = $this->estadociv;
          $this->estadociv = substr($this->Db->qstr($this->estadociv), 1, -1); 
          if ($this->estadociv == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->estadociv = "null"; 
              $NM_val_null[] = "estadociv";
          } 
          if ($this->fnacimiento == "")  
          { 
              $this->fnacimiento = "null"; 
              $NM_val_null[] = "fnacimiento";
          } 
          $this->telefono_before_qstr = $this->telefono;
          $this->telefono = substr($this->Db->qstr($this->telefono), 1, -1); 
          if ($this->telefono == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->telefono = "null"; 
              $NM_val_null[] = "telefono";
          } 
          $this->celular_before_qstr = $this->celular;
          $this->celular = substr($this->Db->qstr($this->celular), 1, -1); 
          if ($this->celular == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->celular = "null"; 
              $NM_val_null[] = "celular";
          } 
          $this->mail_before_qstr = $this->mail;
          $this->mail = substr($this->Db->qstr($this->mail), 1, -1); 
          if ($this->mail == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->mail = "null"; 
              $NM_val_null[] = "mail";
          } 
          if ($this->fecha_ing == "")  
          { 
              $this->fecha_ing = "null"; 
              $NM_val_null[] = "fecha_ing";
          } 
          if ($this->fechafin == "")  
          { 
              $this->fechafin = "null"; 
              $NM_val_null[] = "fechafin";
          } 
          if ($this->fechaeps == "")  
          { 
              $this->fechaeps = "null"; 
              $NM_val_null[] = "fechaeps";
          } 
          if ($this->fechaarl == "")  
          { 
              $this->fechaarl = "null"; 
              $NM_val_null[] = "fechaarl";
          } 
          if ($this->fechapen == "")  
          { 
              $this->fechapen = "null"; 
              $NM_val_null[] = "fechapen";
          } 
          if ($this->fechacaja == "")  
          { 
              $this->fechacaja = "null"; 
              $NM_val_null[] = "fechacaja";
          } 
          $this->activo_before_qstr = $this->activo;
          $this->activo = substr($this->Db->qstr($this->activo), 1, -1); 
          if ($this->activo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->activo = "null"; 
              $NM_val_null[] = "activo";
          } 
          $this->escolaridad_before_qstr = $this->escolaridad;
          $this->escolaridad = substr($this->Db->qstr($this->escolaridad), 1, -1); 
          if ($this->escolaridad == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->escolaridad = "null"; 
              $NM_val_null[] = "escolaridad";
          } 
          if ($this->fecharetiro == "")  
          { 
              $this->fecharetiro = "null"; 
              $NM_val_null[] = "fecharetiro";
          } 
          $this->foto_before_qstr = $this->foto;
          $this->foto = substr($this->Db->qstr($this->foto), 1, -1); 
          if ($this->foto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->foto = "null"; 
              $NM_val_null[] = "foto";
          } 
          $this->ncuenta_before_qstr = $this->ncuenta;
          $this->ncuenta = substr($this->Db->qstr($this->ncuenta), 1, -1); 
          if ($this->ncuenta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ncuenta = "null"; 
              $NM_val_null[] = "ncuenta";
          } 
          $this->tipocuenta_before_qstr = $this->tipocuenta;
          $this->tipocuenta = substr($this->Db->qstr($this->tipocuenta), 1, -1); 
          if ($this->tipocuenta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tipocuenta = "null"; 
              $NM_val_null[] = "tipocuenta";
          } 
          $this->nrocarnet_before_qstr = $this->nrocarnet;
          $this->nrocarnet = substr($this->Db->qstr($this->nrocarnet), 1, -1); 
          if ($this->nrocarnet == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nrocarnet = "null"; 
              $NM_val_null[] = "nrocarnet";
          } 
          if ($this->fexpcarnet == "")  
          { 
              $this->fexpcarnet = "null"; 
              $NM_val_null[] = "fexpcarnet";
          } 
          if ($this->fvencecarnet == "")  
          { 
              $this->fvencecarnet = "null"; 
              $NM_val_null[] = "fvencecarnet";
          } 
          $this->profesion_before_qstr = $this->profesion;
          $this->profesion = substr($this->Db->qstr($this->profesion), 1, -1); 
          if ($this->profesion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->profesion = "null"; 
              $NM_val_null[] = "profesion";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          if ($this->fechafondocesa == "")  
          { 
              $this->fechafondocesa = "null"; 
              $NM_val_null[] = "fechafondocesa";
          } 
          $this->rh_before_qstr = $this->rh;
          $this->rh = substr($this->Db->qstr($this->rh), 1, -1); 
          if ($this->rh == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->rh = "null"; 
              $NM_val_null[] = "rh";
          } 
          $this->cual_deporte_before_qstr = $this->cual_deporte;
          $this->cual_deporte = substr($this->Db->qstr($this->cual_deporte), 1, -1); 
          if ($this->cual_deporte == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cual_deporte = "null"; 
              $NM_val_null[] = "cual_deporte";
          } 
          $this->nombre_alergia_before_qstr = $this->nombre_alergia;
          $this->nombre_alergia = substr($this->Db->qstr($this->nombre_alergia), 1, -1); 
          if ($this->nombre_alergia == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_alergia = "null"; 
              $NM_val_null[] = "nombre_alergia";
          } 
          $this->firma_digital_before_qstr = $this->firma_digital;
          $this->firma_digital = substr($this->Db->qstr($this->firma_digital), 1, -1); 
          if ($this->firma_digital == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->firma_digital = "null"; 
              $NM_val_null[] = "firma_digital";
          } 
          $this->cap_before_qstr = $this->cap;
          $this->cap = substr($this->Db->qstr($this->cap), 1, -1); 
          if ($this->cap == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cap = "null"; 
              $NM_val_null[] = "cap";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_empleados_2_mob_pack_ajax_response();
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
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where (id_empleado = '" . $this->id_empleado . "') AND (id_t <> $this->id_t)";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_ukey'] . " Número"); 
                  $this->nmgp_opcao = "nada"; 
                  $aUpdateOk[] = 'id_empleado';
              }
              $rsUni->Close();
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = #$this->fnacimiento#, Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = #$this->fecha_ing#, fechafin = #$this->fechafin#, lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = #$this->fechaeps#, arl = $this->arl, fechaarl = #$this->fechaarl#, fpen = $this->fpen, fechapen = #$this->fechapen#, caja = $this->caja, fechacaja = #$this->fechacaja#, riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = #$this->fexpcarnet#, fvencecarnet = #$this->fvencecarnet#, profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = #$this->fechafondocesa#, identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", arl = $this->arl, fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", fpen = $this->fpen, fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", caja = $this->caja, fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", arl = $this->arl, fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", fpen = $this->fpen, fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", caja = $this->caja, fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = EXTEND('$this->fnacimiento', YEAR TO DAY), Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = EXTEND('$this->fecha_ing', YEAR TO DAY), fechafin = EXTEND('$this->fechafin', YEAR TO DAY), lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = EXTEND('$this->fechaeps', YEAR TO DAY), arl = $this->arl, fechaarl = EXTEND('$this->fechaarl', YEAR TO DAY), fpen = $this->fpen, fechapen = EXTEND('$this->fechapen', YEAR TO DAY), caja = $this->caja, fechacaja = EXTEND('$this->fechacaja', YEAR TO DAY), riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = EXTEND('$this->fexpcarnet', YEAR TO DAY), fvencecarnet = EXTEND('$this->fvencecarnet', YEAR TO DAY), profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = EXTEND('$this->fechafondocesa', YEAR TO DAY), identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", arl = $this->arl, fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", fpen = $this->fpen, fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", caja = $this->caja, fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", arl = $this->arl, fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", fpen = $this->fpen, fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", caja = $this->caja, fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_empleado = '$this->id_empleado', primer_nombre = '$this->primer_nombre', segundo_nombre = '$this->segundo_nombre', primer_apellido = '$this->primer_apellido', segundo_apellido = '$this->segundo_apellido', sexo = '$this->sexo', direccion = '$this->direccion', estadociv = '$this->estadociv', fnacimiento = " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", Telefono = '$this->telefono', celular = '$this->celular', mail = '$this->mail', Cargo = $this->cargo, salario = $this->salario, Fecha_ing = " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", fechafin = " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", lugarnac = $this->lugarnac, tipocont = $this->tipocont, Ccost = $this->ccost, eps = $this->eps, fechaeps = " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", arl = $this->arl, fechaarl = " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", fpen = $this->fpen, fechapen = " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", caja = $this->caja, fechacaja = " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", riesgo = $this->riesgo, activo = '$this->activo', formapago = $this->formapago, estrato = $this->estrato, escolaridad = '$this->escolaridad', tipo_sangre = $this->tipo_sangre, motivoret = $this->motivoret, banco = $this->banco, ncuenta = '$this->ncuenta', tipocuenta = '$this->tipocuenta', nrocarnet = '$this->nrocarnet', fexpcarnet = " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", fvencecarnet = " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", profesion = '$this->profesion', observacion = '$this->observacion', empresa = $this->empresa, fondocesan = $this->fondocesan, fechafondocesa = " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", identificatipo = $this->identificatipo, rh = '$this->rh', casa_propia = $this->casa_propia, pratica_deporte = $this->pratica_deporte, cual_deporte = '$this->cual_deporte', alergico = $this->alergico, nombre_alergia = '$this->nombre_alergia', personas_acargo = $this->personas_acargo, num_hijos = $this->num_hijos, tipo_parametro = $this->tipo_parametro, immediate_boss = $this->immediate_boss";  
              } 
              if (isset($NM_val_form['fecharetiro']) && $NM_val_form['fecharetiro'] != $this->nmgp_dados_select['fecharetiro']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecharetiro = #$this->fecharetiro#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecharetiro = " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecharetiro = EXTEND('" . $this->fecharetiro . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecharetiro = " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $temp_cmd_sql = "";
              if ($this->foto_limpa == "S") 
              { 
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['foto']);
                  if ($this->foto != "null") 
                  { 
                      $this->foto = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", foto = '" . $this->foto . "'"; 
                      $comando_oracle .= ", foto = '" . $this->foto . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " foto = '" . $this->foto . "'"; 
                     $comando_oracle .= " foto = '" . $this->foto . "'"; 
                     $SC_ex_upd_or = true; 
                     $SC_ex_update = true; 
                  } 
                  $this->foto = "";
              } 
              else 
              { 
                  if ($this->foto != "none" && $this->foto != "") 
                  { 
                      $NM_conteudo =  $this->foto;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", foto = '$NM_conteudo'" ; 
                          $comando_oracle .= ", foto = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " foto = '$NM_conteudo'" ; 
                          $comando_oracle .= " foto = '$NM_conteudo'" ; 
                          $SC_ex_upd_or = true; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "foto";
                  }
              } 
              if (!empty($temp_cmd_sql)) 
              { 
                  $comando .= $temp_cmd_sql;
              } 
              $temp_cmd_sql = "";
              if ($this->firma_digital_limpa == "S") 
              { 
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['firma_digital']);
                  if ($this->firma_digital != "null") 
                  { 
                      $this->firma_digital = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", firma_digital = '" . $this->firma_digital . "'"; 
                      $comando_oracle .= ", firma_digital = '" . $this->firma_digital . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " firma_digital = '" . $this->firma_digital . "'"; 
                     $comando_oracle .= " firma_digital = '" . $this->firma_digital . "'"; 
                     $SC_ex_upd_or = true; 
                     $SC_ex_update = true; 
                  } 
                  $this->firma_digital = "";
              } 
              else 
              { 
                  if ($this->firma_digital != "none" && $this->firma_digital != "") 
                  { 
                      $NM_conteudo =  $this->firma_digital;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", firma_digital = '$NM_conteudo'" ; 
                          $comando_oracle .= ", firma_digital = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " firma_digital = '$NM_conteudo'" ; 
                          $comando_oracle .= " firma_digital = '$NM_conteudo'" ; 
                          $SC_ex_upd_or = true; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "firma_digital";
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
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              else  
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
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
                                  form_empleados_2_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->foto_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['foto_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->firma_digital_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['firma_digital_salva'] = array(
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
          $this->id_empleado = $this->id_empleado_before_qstr;
          $this->primer_nombre = $this->primer_nombre_before_qstr;
          $this->segundo_nombre = $this->segundo_nombre_before_qstr;
          $this->primer_apellido = $this->primer_apellido_before_qstr;
          $this->segundo_apellido = $this->segundo_apellido_before_qstr;
          $this->sexo = $this->sexo_before_qstr;
          $this->direccion = $this->direccion_before_qstr;
          $this->estadociv = $this->estadociv_before_qstr;
          $this->telefono = $this->telefono_before_qstr;
          $this->celular = $this->celular_before_qstr;
          $this->mail = $this->mail_before_qstr;
          $this->activo = $this->activo_before_qstr;
          $this->escolaridad = $this->escolaridad_before_qstr;
          $this->foto = $this->foto_before_qstr;
          $this->ncuenta = $this->ncuenta_before_qstr;
          $this->tipocuenta = $this->tipocuenta_before_qstr;
          $this->nrocarnet = $this->nrocarnet_before_qstr;
          $this->profesion = $this->profesion_before_qstr;
          $this->observacion = $this->observacion_before_qstr;
          $this->rh = $this->rh_before_qstr;
          $this->cual_deporte = $this->cual_deporte_before_qstr;
          $this->nombre_alergia = $this->nombre_alergia_before_qstr;
          $this->firma_digital = $this->firma_digital_before_qstr;
          $this->cap = $this->cap_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_t'])) { $this->id_t = $NM_val_form['id_t']; }
              elseif (isset($this->id_t)) { $this->nm_limpa_alfa($this->id_t); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_empleado'])) { $this->id_empleado = $NM_val_form['id_empleado']; }
              elseif (isset($this->id_empleado)) { $this->nm_limpa_alfa($this->id_empleado); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_nombre'])) { $this->primer_nombre = $NM_val_form['primer_nombre']; }
              elseif (isset($this->primer_nombre)) { $this->nm_limpa_alfa($this->primer_nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['segundo_nombre'])) { $this->segundo_nombre = $NM_val_form['segundo_nombre']; }
              elseif (isset($this->segundo_nombre)) { $this->nm_limpa_alfa($this->segundo_nombre); }
              if     (isset($NM_val_form) && isset($NM_val_form['primer_apellido'])) { $this->primer_apellido = $NM_val_form['primer_apellido']; }
              elseif (isset($this->primer_apellido)) { $this->nm_limpa_alfa($this->primer_apellido); }
              if     (isset($NM_val_form) && isset($NM_val_form['segundo_apellido'])) { $this->segundo_apellido = $NM_val_form['segundo_apellido']; }
              elseif (isset($this->segundo_apellido)) { $this->nm_limpa_alfa($this->segundo_apellido); }
              if     (isset($NM_val_form) && isset($NM_val_form['sexo'])) { $this->sexo = $NM_val_form['sexo']; }
              elseif (isset($this->sexo)) { $this->nm_limpa_alfa($this->sexo); }
              if     (isset($NM_val_form) && isset($NM_val_form['direccion'])) { $this->direccion = $NM_val_form['direccion']; }
              elseif (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['estadociv'])) { $this->estadociv = $NM_val_form['estadociv']; }
              elseif (isset($this->estadociv)) { $this->nm_limpa_alfa($this->estadociv); }
              if     (isset($NM_val_form) && isset($NM_val_form['telefono'])) { $this->telefono = $NM_val_form['telefono']; }
              elseif (isset($this->telefono)) { $this->nm_limpa_alfa($this->telefono); }
              if     (isset($NM_val_form) && isset($NM_val_form['celular'])) { $this->celular = $NM_val_form['celular']; }
              elseif (isset($this->celular)) { $this->nm_limpa_alfa($this->celular); }
              if     (isset($NM_val_form) && isset($NM_val_form['mail'])) { $this->mail = $NM_val_form['mail']; }
              elseif (isset($this->mail)) { $this->nm_limpa_alfa($this->mail); }
              if     (isset($NM_val_form) && isset($NM_val_form['cargo'])) { $this->cargo = $NM_val_form['cargo']; }
              elseif (isset($this->cargo)) { $this->nm_limpa_alfa($this->cargo); }
              if     (isset($NM_val_form) && isset($NM_val_form['salario'])) { $this->salario = $NM_val_form['salario']; }
              elseif (isset($this->salario)) { $this->nm_limpa_alfa($this->salario); }
              if     (isset($NM_val_form) && isset($NM_val_form['lugarnac'])) { $this->lugarnac = $NM_val_form['lugarnac']; }
              elseif (isset($this->lugarnac)) { $this->nm_limpa_alfa($this->lugarnac); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipocont'])) { $this->tipocont = $NM_val_form['tipocont']; }
              elseif (isset($this->tipocont)) { $this->nm_limpa_alfa($this->tipocont); }
              if     (isset($NM_val_form) && isset($NM_val_form['ccost'])) { $this->ccost = $NM_val_form['ccost']; }
              elseif (isset($this->ccost)) { $this->nm_limpa_alfa($this->ccost); }
              if     (isset($NM_val_form) && isset($NM_val_form['eps'])) { $this->eps = $NM_val_form['eps']; }
              elseif (isset($this->eps)) { $this->nm_limpa_alfa($this->eps); }
              if     (isset($NM_val_form) && isset($NM_val_form['arl'])) { $this->arl = $NM_val_form['arl']; }
              elseif (isset($this->arl)) { $this->nm_limpa_alfa($this->arl); }
              if     (isset($NM_val_form) && isset($NM_val_form['fpen'])) { $this->fpen = $NM_val_form['fpen']; }
              elseif (isset($this->fpen)) { $this->nm_limpa_alfa($this->fpen); }
              if     (isset($NM_val_form) && isset($NM_val_form['caja'])) { $this->caja = $NM_val_form['caja']; }
              elseif (isset($this->caja)) { $this->nm_limpa_alfa($this->caja); }
              if     (isset($NM_val_form) && isset($NM_val_form['riesgo'])) { $this->riesgo = $NM_val_form['riesgo']; }
              elseif (isset($this->riesgo)) { $this->nm_limpa_alfa($this->riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['activo'])) { $this->activo = $NM_val_form['activo']; }
              elseif (isset($this->activo)) { $this->nm_limpa_alfa($this->activo); }
              if     (isset($NM_val_form) && isset($NM_val_form['formapago'])) { $this->formapago = $NM_val_form['formapago']; }
              elseif (isset($this->formapago)) { $this->nm_limpa_alfa($this->formapago); }
              if     (isset($NM_val_form) && isset($NM_val_form['estrato'])) { $this->estrato = $NM_val_form['estrato']; }
              elseif (isset($this->estrato)) { $this->nm_limpa_alfa($this->estrato); }
              if     (isset($NM_val_form) && isset($NM_val_form['escolaridad'])) { $this->escolaridad = $NM_val_form['escolaridad']; }
              elseif (isset($this->escolaridad)) { $this->nm_limpa_alfa($this->escolaridad); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_sangre'])) { $this->tipo_sangre = $NM_val_form['tipo_sangre']; }
              elseif (isset($this->tipo_sangre)) { $this->nm_limpa_alfa($this->tipo_sangre); }
              if     (isset($NM_val_form) && isset($NM_val_form['motivoret'])) { $this->motivoret = $NM_val_form['motivoret']; }
              elseif (isset($this->motivoret)) { $this->nm_limpa_alfa($this->motivoret); }
              if     (isset($NM_val_form) && isset($NM_val_form['banco'])) { $this->banco = $NM_val_form['banco']; }
              elseif (isset($this->banco)) { $this->nm_limpa_alfa($this->banco); }
              if     (isset($NM_val_form) && isset($NM_val_form['ncuenta'])) { $this->ncuenta = $NM_val_form['ncuenta']; }
              elseif (isset($this->ncuenta)) { $this->nm_limpa_alfa($this->ncuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipocuenta'])) { $this->tipocuenta = $NM_val_form['tipocuenta']; }
              elseif (isset($this->tipocuenta)) { $this->nm_limpa_alfa($this->tipocuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['nrocarnet'])) { $this->nrocarnet = $NM_val_form['nrocarnet']; }
              elseif (isset($this->nrocarnet)) { $this->nm_limpa_alfa($this->nrocarnet); }
              if     (isset($NM_val_form) && isset($NM_val_form['profesion'])) { $this->profesion = $NM_val_form['profesion']; }
              elseif (isset($this->profesion)) { $this->nm_limpa_alfa($this->profesion); }
              if     (isset($NM_val_form) && isset($NM_val_form['empresa'])) { $this->empresa = $NM_val_form['empresa']; }
              elseif (isset($this->empresa)) { $this->nm_limpa_alfa($this->empresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['fondocesan'])) { $this->fondocesan = $NM_val_form['fondocesan']; }
              elseif (isset($this->fondocesan)) { $this->nm_limpa_alfa($this->fondocesan); }
              if     (isset($NM_val_form) && isset($NM_val_form['identificatipo'])) { $this->identificatipo = $NM_val_form['identificatipo']; }
              elseif (isset($this->identificatipo)) { $this->nm_limpa_alfa($this->identificatipo); }
              if     (isset($NM_val_form) && isset($NM_val_form['rh'])) { $this->rh = $NM_val_form['rh']; }
              elseif (isset($this->rh)) { $this->nm_limpa_alfa($this->rh); }
              if     (isset($NM_val_form) && isset($NM_val_form['casa_propia'])) { $this->casa_propia = $NM_val_form['casa_propia']; }
              elseif (isset($this->casa_propia)) { $this->nm_limpa_alfa($this->casa_propia); }
              if     (isset($NM_val_form) && isset($NM_val_form['pratica_deporte'])) { $this->pratica_deporte = $NM_val_form['pratica_deporte']; }
              elseif (isset($this->pratica_deporte)) { $this->nm_limpa_alfa($this->pratica_deporte); }
              if     (isset($NM_val_form) && isset($NM_val_form['cual_deporte'])) { $this->cual_deporte = $NM_val_form['cual_deporte']; }
              elseif (isset($this->cual_deporte)) { $this->nm_limpa_alfa($this->cual_deporte); }
              if     (isset($NM_val_form) && isset($NM_val_form['alergico'])) { $this->alergico = $NM_val_form['alergico']; }
              elseif (isset($this->alergico)) { $this->nm_limpa_alfa($this->alergico); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_alergia'])) { $this->nombre_alergia = $NM_val_form['nombre_alergia']; }
              elseif (isset($this->nombre_alergia)) { $this->nm_limpa_alfa($this->nombre_alergia); }
              if     (isset($NM_val_form) && isset($NM_val_form['personas_acargo'])) { $this->personas_acargo = $NM_val_form['personas_acargo']; }
              elseif (isset($this->personas_acargo)) { $this->nm_limpa_alfa($this->personas_acargo); }
              if     (isset($NM_val_form) && isset($NM_val_form['num_hijos'])) { $this->num_hijos = $NM_val_form['num_hijos']; }
              elseif (isset($this->num_hijos)) { $this->nm_limpa_alfa($this->num_hijos); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_parametro'])) { $this->tipo_parametro = $NM_val_form['tipo_parametro']; }
              elseif (isset($this->tipo_parametro)) { $this->nm_limpa_alfa($this->tipo_parametro); }
              if     (isset($NM_val_form) && isset($NM_val_form['immediate_boss'])) { $this->immediate_boss = $NM_val_form['immediate_boss']; }
              elseif (isset($this->immediate_boss)) { $this->nm_limpa_alfa($this->immediate_boss); }
              if     (isset($NM_val_form) && isset($NM_val_form['cap'])) { $this->cap = $NM_val_form['cap']; }
              elseif (isset($this->cap)) { $this->nm_limpa_alfa($this->cap); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('foto', 'presentacion', 'identificatipo', 'id_empleado', 'primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'sexo', 'estadociv', 'direccion', 'mail', 'telefono', 'celular', 'fnacimiento', 'lugarnac', 'estrato', 'tipo_sangre', 'rh', 'escolaridad', 'casa_propia', 'profesion', 'fecha_ing', 'fechafin', 'tipocont', 'empresa', 'ccost', 'cargo', 'salario', 'formapago', 'tipo_parametro', 'immediate_boss', 'activo', 'banco', 'tipocuenta', 'ncuenta', 'eps', 'fechaeps', 'arl', 'fechaarl', 'fpen', 'fechapen', 'fondocesan', 'fechafondocesa', 'caja', 'fechacaja', 'riesgo', 'pratica_deporte', 'cual_deporte', 'alergico', 'nombre_alergia', 'personas_acargo', 'num_hijos', 'fexpcarnet', 'nrocarnet', 'fvencecarnet', 'motivoret', 'observacion', 'firma_digital', 'cap'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_t, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_empleado = '" . $this->id_empleado . "'";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_inst_uniq'] . " Número"); 
                  $this->nmgp_opcao = "nada"; 
                  $GLOBALS["erro_incl"] = 1; 
                  $aInsertOk[] = 'id_empleado';
              }
              $rsUni->Close();
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_empleados_2_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->foto_scfile_name, $dir_file, "foto");
              if (trim($this->foto_scfile_name) != $_test_file)
              {
                  $this->foto_scfile_name = $_test_file;
                  $this->foto = $_test_file;
              }
              $dir_file = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->firma_digital_scfile_name, $dir_file, "firma_digital");
              if (trim($this->firma_digital_scfile_name) != $_test_file)
              {
                  $this->firma_digital_scfile_name = $_test_file;
                  $this->firma_digital = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES ('$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', #$this->fnacimiento#, '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, #$this->fecha_ing#, #$this->fechafin#, $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, #$this->fechaeps#, $this->arl, #$this->fechaarl#, $this->fpen, #$this->fechapen#, $this->caja, #$this->fechacaja#, $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, #$this->fecharetiro#, $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', #$this->fexpcarnet#, #$this->fvencecarnet#, '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, #$this->fechafondocesa#, $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', EXTEND('$this->fnacimiento', YEAR TO DAY), '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, EXTEND('$this->fecha_ing', YEAR TO DAY), EXTEND('$this->fechafin', YEAR TO DAY), $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, EXTEND('$this->fechaeps', YEAR TO DAY), $this->arl, EXTEND('$this->fechaarl', YEAR TO DAY), $this->fpen, EXTEND('$this->fechapen', YEAR TO DAY), $this->caja, EXTEND('$this->fechacaja', YEAR TO DAY), $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, EXTEND('$this->fecharetiro', YEAR TO DAY), $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', EXTEND('$this->fexpcarnet', YEAR TO DAY), EXTEND('$this->fvencecarnet', YEAR TO DAY), '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, EXTEND('$this->fechafondocesa', YEAR TO DAY), $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss) VALUES (" . $NM_seq_auto . "'$this->id_empleado', '$this->primer_nombre', '$this->segundo_nombre', '$this->primer_apellido', '$this->segundo_apellido', '$this->sexo', '$this->direccion', '$this->estadociv', " . $this->Ini->date_delim . $this->fnacimiento . $this->Ini->date_delim1 . ", '$this->telefono', '$this->celular', '$this->mail', $this->cargo, $this->salario, " . $this->Ini->date_delim . $this->fecha_ing . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fechafin . $this->Ini->date_delim1 . ", $this->lugarnac, $this->tipocont, $this->ccost, $this->eps, " . $this->Ini->date_delim . $this->fechaeps . $this->Ini->date_delim1 . ", $this->arl, " . $this->Ini->date_delim . $this->fechaarl . $this->Ini->date_delim1 . ", $this->fpen, " . $this->Ini->date_delim . $this->fechapen . $this->Ini->date_delim1 . ", $this->caja, " . $this->Ini->date_delim . $this->fechacaja . $this->Ini->date_delim1 . ", $this->riesgo, '$this->activo', $this->formapago, $this->estrato, '$this->escolaridad', $this->tipo_sangre, " . $this->Ini->date_delim . $this->fecharetiro . $this->Ini->date_delim1 . ", $this->motivoret, '$this->foto', $this->banco, '$this->ncuenta', '$this->tipocuenta', '$this->nrocarnet', " . $this->Ini->date_delim . $this->fexpcarnet . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fvencecarnet . $this->Ini->date_delim1 . ", '$this->profesion', '$this->observacion', $this->empresa, $this->fondocesan, " . $this->Ini->date_delim . $this->fechafondocesa . $this->Ini->date_delim1 . ", $this->identificatipo, '$this->rh', $this->casa_propia, $this->pratica_deporte, '$this->cual_deporte', $this->alergico, '$this->nombre_alergia', $this->personas_acargo, $this->num_hijos, '$this->firma_digital', $this->tipo_parametro, $this->immediate_boss)"; 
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
                              form_empleados_2_mob_pack_ajax_response();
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
                          form_empleados_2_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_t =  $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']);
              }

              $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_img))  
              { 
                  $arq_foto = fopen($this->SC_IMG_foto, "r") ; 
                  $reg_foto = fread($arq_foto, filesize($this->SC_IMG_foto)) ; 
                  fclose($arq_foto) ;  
                  $arq_foto = fopen($dir_img . trim($this->foto_scfile_name), "w") ; 
                  fwrite($arq_foto, $reg_foto) ;  
                  fclose($arq_foto) ;  
              } 
              $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_img))  
              { 
                  $arq_firma_digital = fopen($this->SC_IMG_firma_digital, "r") ; 
                  $reg_firma_digital = fread($arq_firma_digital, filesize($this->SC_IMG_firma_digital)) ; 
                  fclose($arq_firma_digital) ;  
                  $arq_firma_digital = fopen($dir_img . trim($this->firma_digital_scfile_name), "w") ; 
                  fwrite($arq_firma_digital, $reg_firma_digital) ;  
                  fclose($arq_firma_digital) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_t = substr($this->Db->qstr($this->id_t), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "idt_empleado = " . $this->id_t . "";
              $this->form_empleados_capacitacion_mob->ini_controle();
              if ($this->form_empleados_capacitacion_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                          form_empleados_2_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['foto']);
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['firma_digital']);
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['parms'] = "id_t?#?$this->id_t?@?"; 
      }
      $this->nmgp_dados_form['foto'] = ""; 
      $this->foto_limpa = ""; 
      $this->foto_salva = ""; 
      $this->nmgp_dados_form['firma_digital'] = ""; 
      $this->firma_digital_limpa = ""; 
      $this->firma_digital_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_t = substr($this->Db->qstr($this->id_t), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_t)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_t) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("id_t= " . $_SESSION['empkey'] . "");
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_empleados_2_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'] = $qt_geral_reg_form_empleados_2_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_t))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_t < $this->id_t "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_t < $this->id_t "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_t < $this->id_t "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_t < $this->id_t "; 
              }
              else  
              {
                  $Key_Where = "id_t < $this->id_t "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_empleados_2_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] > $qt_geral_reg_form_empleados_2_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = $qt_geral_reg_form_empleados_2_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = $qt_geral_reg_form_empleados_2_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, str_replace (convert(char(10),fnacimiento,102), '.', '-') + ' ' + convert(char(8),fnacimiento,20), Telefono, celular, mail, Cargo, salario, str_replace (convert(char(10),Fecha_ing,102), '.', '-') + ' ' + convert(char(8),Fecha_ing,20), str_replace (convert(char(10),fechafin,102), '.', '-') + ' ' + convert(char(8),fechafin,20), lugarnac, tipocont, Ccost, eps, str_replace (convert(char(10),fechaeps,102), '.', '-') + ' ' + convert(char(8),fechaeps,20), arl, str_replace (convert(char(10),fechaarl,102), '.', '-') + ' ' + convert(char(8),fechaarl,20), fpen, str_replace (convert(char(10),fechapen,102), '.', '-') + ' ' + convert(char(8),fechapen,20), caja, str_replace (convert(char(10),fechacaja,102), '.', '-') + ' ' + convert(char(8),fechacaja,20), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, str_replace (convert(char(10),fecharetiro,102), '.', '-') + ' ' + convert(char(8),fecharetiro,20), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, str_replace (convert(char(10),fexpcarnet,102), '.', '-') + ' ' + convert(char(8),fexpcarnet,20), str_replace (convert(char(10),fvencecarnet,102), '.', '-') + ' ' + convert(char(8),fvencecarnet,20), profesion, observacion, empresa, fondocesan, str_replace (convert(char(10),fechafondocesa,102), '.', '-') + ' ' + convert(char(8),fechafondocesa,20), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, convert(char(23),fnacimiento,121), Telefono, celular, mail, Cargo, salario, convert(char(23),Fecha_ing,121), convert(char(23),fechafin,121), lugarnac, tipocont, Ccost, eps, convert(char(23),fechaeps,121), arl, convert(char(23),fechaarl,121), fpen, convert(char(23),fechapen,121), caja, convert(char(23),fechacaja,121), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, convert(char(23),fecharetiro,121), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, convert(char(23),fexpcarnet,121), convert(char(23),fvencecarnet,121), profesion, observacion, empresa, fondocesan, convert(char(23),fechafondocesa,121), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, EXTEND(fnacimiento, YEAR TO DAY), Telefono, celular, mail, Cargo, salario, EXTEND(Fecha_ing, YEAR TO DAY), EXTEND(fechafin, YEAR TO DAY), lugarnac, tipocont, Ccost, eps, EXTEND(fechaeps, YEAR TO DAY), arl, EXTEND(fechaarl, YEAR TO DAY), fpen, EXTEND(fechapen, YEAR TO DAY), caja, EXTEND(fechacaja, YEAR TO DAY), riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, EXTEND(fecharetiro, YEAR TO DAY), motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, EXTEND(fexpcarnet, YEAR TO DAY), EXTEND(fvencecarnet, YEAR TO DAY), profesion, observacion, empresa, fondocesan, EXTEND(fechafondocesa, YEAR TO DAY), identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_t, id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, fnacimiento, Telefono, celular, mail, Cargo, salario, Fecha_ing, fechafin, lugarnac, tipocont, Ccost, eps, fechaeps, arl, fechaarl, fpen, fechapen, caja, fechacaja, riesgo, activo, formapago, estrato, escolaridad, tipo_sangre, fecharetiro, motivoret, foto, banco, ncuenta, tipocuenta, nrocarnet, fexpcarnet, fvencecarnet, profesion, observacion, empresa, fondocesan, fechafondocesa, identificatipo, rh, casa_propia, pratica_deporte, cual_deporte, alergico, nombre_alergia, personas_acargo, num_hijos, firma_digital, tipo_parametro, immediate_boss from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id_t= " . $_SESSION['empkey'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_t";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter'] = true;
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
              $this->id_t = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_t'] = $this->id_t;
              $this->id_empleado = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_empleado'] = $this->id_empleado;
              $this->primer_nombre = $rs->fields[2] ; 
              $this->nmgp_dados_select['primer_nombre'] = $this->primer_nombre;
              $this->segundo_nombre = $rs->fields[3] ; 
              $this->nmgp_dados_select['segundo_nombre'] = $this->segundo_nombre;
              $this->primer_apellido = $rs->fields[4] ; 
              $this->nmgp_dados_select['primer_apellido'] = $this->primer_apellido;
              $this->segundo_apellido = $rs->fields[5] ; 
              $this->nmgp_dados_select['segundo_apellido'] = $this->segundo_apellido;
              $this->sexo = $rs->fields[6] ; 
              $this->nmgp_dados_select['sexo'] = $this->sexo;
              $this->direccion = $rs->fields[7] ; 
              $this->nmgp_dados_select['direccion'] = $this->direccion;
              $this->estadociv = $rs->fields[8] ; 
              $this->nmgp_dados_select['estadociv'] = $this->estadociv;
              $this->fnacimiento = $rs->fields[9] ; 
              $this->nmgp_dados_select['fnacimiento'] = $this->fnacimiento;
              $this->telefono = $rs->fields[10] ; 
              $this->nmgp_dados_select['telefono'] = $this->telefono;
              $this->celular = $rs->fields[11] ; 
              $this->nmgp_dados_select['celular'] = $this->celular;
              $this->mail = $rs->fields[12] ; 
              $this->nmgp_dados_select['mail'] = $this->mail;
              $this->cargo = $rs->fields[13] ; 
              $this->nmgp_dados_select['cargo'] = $this->cargo;
              $this->salario = $rs->fields[14] ; 
              $this->nmgp_dados_select['salario'] = $this->salario;
              $this->fecha_ing = $rs->fields[15] ; 
              $this->nmgp_dados_select['fecha_ing'] = $this->fecha_ing;
              $this->fechafin = $rs->fields[16] ; 
              $this->nmgp_dados_select['fechafin'] = $this->fechafin;
              $this->lugarnac = $rs->fields[17] ; 
              $this->nmgp_dados_select['lugarnac'] = $this->lugarnac;
              $this->tipocont = $rs->fields[18] ; 
              $this->nmgp_dados_select['tipocont'] = $this->tipocont;
              $this->ccost = $rs->fields[19] ; 
              $this->nmgp_dados_select['ccost'] = $this->ccost;
              $this->eps = $rs->fields[20] ; 
              $this->nmgp_dados_select['eps'] = $this->eps;
              $this->fechaeps = $rs->fields[21] ; 
              $this->nmgp_dados_select['fechaeps'] = $this->fechaeps;
              $this->arl = $rs->fields[22] ; 
              $this->nmgp_dados_select['arl'] = $this->arl;
              $this->fechaarl = $rs->fields[23] ; 
              $this->nmgp_dados_select['fechaarl'] = $this->fechaarl;
              $this->fpen = $rs->fields[24] ; 
              $this->nmgp_dados_select['fpen'] = $this->fpen;
              $this->fechapen = $rs->fields[25] ; 
              $this->nmgp_dados_select['fechapen'] = $this->fechapen;
              $this->caja = $rs->fields[26] ; 
              $this->nmgp_dados_select['caja'] = $this->caja;
              $this->fechacaja = $rs->fields[27] ; 
              $this->nmgp_dados_select['fechacaja'] = $this->fechacaja;
              $this->riesgo = $rs->fields[28] ; 
              $this->nmgp_dados_select['riesgo'] = $this->riesgo;
              $this->activo = $rs->fields[29] ; 
              $this->nmgp_dados_select['activo'] = $this->activo;
              $this->formapago = $rs->fields[30] ; 
              $this->nmgp_dados_select['formapago'] = $this->formapago;
              $this->estrato = $rs->fields[31] ; 
              $this->nmgp_dados_select['estrato'] = $this->estrato;
              $this->escolaridad = $rs->fields[32] ; 
              $this->nmgp_dados_select['escolaridad'] = $this->escolaridad;
              $this->tipo_sangre = $rs->fields[33] ; 
              $this->nmgp_dados_select['tipo_sangre'] = $this->tipo_sangre;
              $this->fecharetiro = $rs->fields[34] ; 
              $this->nmgp_dados_select['fecharetiro'] = $this->fecharetiro;
              $this->motivoret = $rs->fields[35] ; 
              $this->nmgp_dados_select['motivoret'] = $this->motivoret;
              $this->foto = $rs->fields[36] ; 
              $this->nmgp_dados_select['foto'] = $this->foto;
              $this->banco = $rs->fields[37] ; 
              $this->nmgp_dados_select['banco'] = $this->banco;
              $this->ncuenta = $rs->fields[38] ; 
              $this->nmgp_dados_select['ncuenta'] = $this->ncuenta;
              $this->tipocuenta = $rs->fields[39] ; 
              $this->nmgp_dados_select['tipocuenta'] = $this->tipocuenta;
              $this->nrocarnet = $rs->fields[40] ; 
              $this->nmgp_dados_select['nrocarnet'] = $this->nrocarnet;
              $this->fexpcarnet = $rs->fields[41] ; 
              $this->nmgp_dados_select['fexpcarnet'] = $this->fexpcarnet;
              $this->fvencecarnet = $rs->fields[42] ; 
              $this->nmgp_dados_select['fvencecarnet'] = $this->fvencecarnet;
              $this->profesion = $rs->fields[43] ; 
              $this->nmgp_dados_select['profesion'] = $this->profesion;
              $this->observacion = $rs->fields[44] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->empresa = $rs->fields[45] ; 
              $this->nmgp_dados_select['empresa'] = $this->empresa;
              $this->fondocesan = $rs->fields[46] ; 
              $this->nmgp_dados_select['fondocesan'] = $this->fondocesan;
              $this->fechafondocesa = $rs->fields[47] ; 
              $this->nmgp_dados_select['fechafondocesa'] = $this->fechafondocesa;
              $this->identificatipo = $rs->fields[48] ; 
              $this->nmgp_dados_select['identificatipo'] = $this->identificatipo;
              $this->rh = $rs->fields[49] ; 
              $this->nmgp_dados_select['rh'] = $this->rh;
              $this->casa_propia = $rs->fields[50] ; 
              $this->nmgp_dados_select['casa_propia'] = $this->casa_propia;
              $this->pratica_deporte = $rs->fields[51] ; 
              $this->nmgp_dados_select['pratica_deporte'] = $this->pratica_deporte;
              $this->cual_deporte = $rs->fields[52] ; 
              $this->nmgp_dados_select['cual_deporte'] = $this->cual_deporte;
              $this->alergico = $rs->fields[53] ; 
              $this->nmgp_dados_select['alergico'] = $this->alergico;
              $this->nombre_alergia = $rs->fields[54] ; 
              $this->nmgp_dados_select['nombre_alergia'] = $this->nombre_alergia;
              $this->personas_acargo = $rs->fields[55] ; 
              $this->nmgp_dados_select['personas_acargo'] = $this->personas_acargo;
              $this->num_hijos = $rs->fields[56] ; 
              $this->nmgp_dados_select['num_hijos'] = $this->num_hijos;
              $this->firma_digital = $rs->fields[57] ; 
              $this->nmgp_dados_select['firma_digital'] = $this->firma_digital;
              $this->tipo_parametro = $rs->fields[58] ; 
              $this->nmgp_dados_select['tipo_parametro'] = $this->tipo_parametro;
              $this->immediate_boss = $rs->fields[59] ; 
              $this->nmgp_dados_select['immediate_boss'] = $this->immediate_boss;
              $this->cap = $rs->fields[60] ; 
              $this->nmgp_dados_select['cap'] = $this->cap;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_t = (string)$this->id_t; 
              $this->cargo = (string)$this->cargo; 
              $this->salario = (string)$this->salario; 
              $this->lugarnac = (string)$this->lugarnac; 
              $this->tipocont = (string)$this->tipocont; 
              $this->ccost = (string)$this->ccost; 
              $this->eps = (string)$this->eps; 
              $this->arl = (string)$this->arl; 
              $this->fpen = (string)$this->fpen; 
              $this->caja = (string)$this->caja; 
              $this->riesgo = (string)$this->riesgo; 
              $this->formapago = (string)$this->formapago; 
              $this->estrato = (string)$this->estrato; 
              $this->tipo_sangre = (string)$this->tipo_sangre; 
              $this->motivoret = (string)$this->motivoret; 
              $this->banco = (string)$this->banco; 
              $this->empresa = (string)$this->empresa; 
              $this->fondocesan = (string)$this->fondocesan; 
              $this->identificatipo = (string)$this->identificatipo; 
              $this->casa_propia = (string)$this->casa_propia; 
              $this->pratica_deporte = (string)$this->pratica_deporte; 
              $this->alergico = (string)$this->alergico; 
              $this->personas_acargo = (string)$this->personas_acargo; 
              $this->num_hijos = (string)$this->num_hijos; 
              $this->tipo_parametro = (string)$this->tipo_parametro; 
              $this->immediate_boss = (string)$this->immediate_boss; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['parms'] = "id_t?#?$this->id_t?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sub_dir'][1]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['reg_start'] < $qt_geral_reg_form_empleados_2_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opcao']   = '';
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
              $this->id_t = "";  
              $this->nmgp_dados_form["id_t"] = $this->id_t;
              $this->id_empleado = "";  
              $this->nmgp_dados_form["id_empleado"] = $this->id_empleado;
              $this->primer_nombre = "";  
              $this->nmgp_dados_form["primer_nombre"] = $this->primer_nombre;
              $this->segundo_nombre = "";  
              $this->nmgp_dados_form["segundo_nombre"] = $this->segundo_nombre;
              $this->primer_apellido = "";  
              $this->nmgp_dados_form["primer_apellido"] = $this->primer_apellido;
              $this->segundo_apellido = "";  
              $this->nmgp_dados_form["segundo_apellido"] = $this->segundo_apellido;
              $this->sexo = "";  
              $this->nmgp_dados_form["sexo"] = $this->sexo;
              $this->direccion = "";  
              $this->nmgp_dados_form["direccion"] = $this->direccion;
              $this->estadociv = "";  
              $this->nmgp_dados_form["estadociv"] = $this->estadociv;
              $this->fnacimiento =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fnacimiento"] = $this->fnacimiento;
              $this->telefono = "";  
              $this->nmgp_dados_form["telefono"] = $this->telefono;
              $this->celular = "";  
              $this->nmgp_dados_form["celular"] = $this->celular;
              $this->mail = "";  
              $this->nmgp_dados_form["mail"] = $this->mail;
              $this->cargo = "";  
              $this->nmgp_dados_form["cargo"] = $this->cargo;
              $this->salario = "";  
              $this->nmgp_dados_form["salario"] = $this->salario;
              $this->fecha_ing =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha_ing"] = $this->fecha_ing;
              $this->fechafin = "";  
              $this->fechafin_hora = "" ;  
              $this->nmgp_dados_form["fechafin"] = $this->fechafin;
              $this->lugarnac = "";  
              $this->nmgp_dados_form["lugarnac"] = $this->lugarnac;
              $this->tipocont = "";  
              $this->nmgp_dados_form["tipocont"] = $this->tipocont;
              $this->ccost = "";  
              $this->nmgp_dados_form["ccost"] = $this->ccost;
              $this->eps = "";  
              $this->nmgp_dados_form["eps"] = $this->eps;
              $this->fechaeps =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fechaeps"] = $this->fechaeps;
              $this->arl = "";  
              $this->nmgp_dados_form["arl"] = $this->arl;
              $this->fechaarl =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fechaarl"] = $this->fechaarl;
              $this->fpen = "";  
              $this->nmgp_dados_form["fpen"] = $this->fpen;
              $this->fechapen =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fechapen"] = $this->fechapen;
              $this->caja = "";  
              $this->nmgp_dados_form["caja"] = $this->caja;
              $this->fechacaja =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fechacaja"] = $this->fechacaja;
              $this->riesgo = "";  
              $this->nmgp_dados_form["riesgo"] = $this->riesgo;
              $this->activo = "";  
              $this->nmgp_dados_form["activo"] = $this->activo;
              $this->formapago = "";  
              $this->nmgp_dados_form["formapago"] = $this->formapago;
              $this->estrato = "";  
              $this->nmgp_dados_form["estrato"] = $this->estrato;
              $this->escolaridad = "";  
              $this->nmgp_dados_form["escolaridad"] = $this->escolaridad;
              $this->tipo_sangre = "";  
              $this->nmgp_dados_form["tipo_sangre"] = $this->tipo_sangre;
              $this->fecharetiro = "";  
              $this->fecharetiro_hora = "" ;  
              $this->nmgp_dados_form["fecharetiro"] = $this->fecharetiro;
              $this->motivoret = "";  
              $this->nmgp_dados_form["motivoret"] = $this->motivoret;
              $this->foto = "";  
              $this->foto_ul_name = "" ;  
              $this->foto_ul_type = "" ;  
              $this->nmgp_dados_form["foto"] = $this->foto;
              $this->banco = "";  
              $this->nmgp_dados_form["banco"] = $this->banco;
              $this->ncuenta = "";  
              $this->nmgp_dados_form["ncuenta"] = $this->ncuenta;
              $this->tipocuenta = "";  
              $this->nmgp_dados_form["tipocuenta"] = $this->tipocuenta;
              $this->nrocarnet = "";  
              $this->nmgp_dados_form["nrocarnet"] = $this->nrocarnet;
              $this->fexpcarnet =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fexpcarnet"] = $this->fexpcarnet;
              $this->fvencecarnet =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fvencecarnet"] = $this->fvencecarnet;
              $this->profesion = "";  
              $this->nmgp_dados_form["profesion"] = $this->profesion;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->empresa = "";  
              $this->nmgp_dados_form["empresa"] = $this->empresa;
              $this->fondocesan = "";  
              $this->nmgp_dados_form["fondocesan"] = $this->fondocesan;
              $this->fechafondocesa = "";  
              $this->fechafondocesa_hora = "" ;  
              $this->nmgp_dados_form["fechafondocesa"] = $this->fechafondocesa;
              $this->identificatipo = "";  
              $this->nmgp_dados_form["identificatipo"] = $this->identificatipo;
              $this->rh = "";  
              $this->nmgp_dados_form["rh"] = $this->rh;
              $this->casa_propia = "";  
              $this->nmgp_dados_form["casa_propia"] = $this->casa_propia;
              $this->pratica_deporte = "";  
              $this->nmgp_dados_form["pratica_deporte"] = $this->pratica_deporte;
              $this->cual_deporte = "";  
              $this->nmgp_dados_form["cual_deporte"] = $this->cual_deporte;
              $this->alergico = "";  
              $this->nmgp_dados_form["alergico"] = $this->alergico;
              $this->nombre_alergia = "";  
              $this->nmgp_dados_form["nombre_alergia"] = $this->nombre_alergia;
              $this->personas_acargo = "";  
              $this->nmgp_dados_form["personas_acargo"] = $this->personas_acargo;
              $this->num_hijos = "";  
              $this->nmgp_dados_form["num_hijos"] = $this->num_hijos;
              $this->firma_digital = "";  
              $this->firma_digital_ul_name = "" ;  
              $this->firma_digital_ul_type = "" ;  
              $this->nmgp_dados_form["firma_digital"] = $this->firma_digital;
              $this->tipo_parametro = "";  
              $this->nmgp_dados_form["tipo_parametro"] = $this->tipo_parametro;
              $this->immediate_boss = "";  
              $this->nmgp_dados_form["immediate_boss"] = $this->immediate_boss;
              $this->cap = "";  
              $this->nmgp_dados_form["cap"] = $this->cap;
              $this->presentacion = "";  
              $this->nmgp_dados_form["presentacion"] = $this->presentacion;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select'];
                  $this->id_empleado = $this->nmgp_dados_select['id_empleado'];  
                  $this->primer_nombre = $this->nmgp_dados_select['primer_nombre'];  
                  $this->segundo_nombre = $this->nmgp_dados_select['segundo_nombre'];  
                  $this->primer_apellido = $this->nmgp_dados_select['primer_apellido'];  
                  $this->segundo_apellido = $this->nmgp_dados_select['segundo_apellido'];  
                  $this->sexo = $this->nmgp_dados_select['sexo'];  
                  $this->direccion = $this->nmgp_dados_select['direccion'];  
                  $this->estadociv = $this->nmgp_dados_select['estadociv'];  
                  $this->fnacimiento = $this->nmgp_dados_select['fnacimiento'];  
                  $this->telefono = $this->nmgp_dados_select['telefono'];  
                  $this->celular = $this->nmgp_dados_select['celular'];  
                  $this->mail = $this->nmgp_dados_select['mail'];  
                  $this->cargo = $this->nmgp_dados_select['cargo'];  
                  $this->salario = $this->nmgp_dados_select['salario'];  
                  $this->fecha_ing = $this->nmgp_dados_select['fecha_ing'];  
                  $this->fechafin = $this->nmgp_dados_select['fechafin'];  
                  $this->lugarnac = $this->nmgp_dados_select['lugarnac'];  
                  $this->tipocont = $this->nmgp_dados_select['tipocont'];  
                  $this->ccost = $this->nmgp_dados_select['ccost'];  
                  $this->eps = $this->nmgp_dados_select['eps'];  
                  $this->fechaeps = $this->nmgp_dados_select['fechaeps'];  
                  $this->arl = $this->nmgp_dados_select['arl'];  
                  $this->fechaarl = $this->nmgp_dados_select['fechaarl'];  
                  $this->fpen = $this->nmgp_dados_select['fpen'];  
                  $this->fechapen = $this->nmgp_dados_select['fechapen'];  
                  $this->caja = $this->nmgp_dados_select['caja'];  
                  $this->fechacaja = $this->nmgp_dados_select['fechacaja'];  
                  $this->riesgo = $this->nmgp_dados_select['riesgo'];  
                  $this->activo = $this->nmgp_dados_select['activo'];  
                  $this->formapago = $this->nmgp_dados_select['formapago'];  
                  $this->estrato = $this->nmgp_dados_select['estrato'];  
                  $this->escolaridad = $this->nmgp_dados_select['escolaridad'];  
                  $this->tipo_sangre = $this->nmgp_dados_select['tipo_sangre'];  
                  $this->fecharetiro = $this->nmgp_dados_select['fecharetiro'];  
                  $this->motivoret = $this->nmgp_dados_select['motivoret'];  
                  $this->foto = $this->nmgp_dados_select['foto'];  
                  $this->banco = $this->nmgp_dados_select['banco'];  
                  $this->ncuenta = $this->nmgp_dados_select['ncuenta'];  
                  $this->tipocuenta = $this->nmgp_dados_select['tipocuenta'];  
                  $this->nrocarnet = $this->nmgp_dados_select['nrocarnet'];  
                  $this->fexpcarnet = $this->nmgp_dados_select['fexpcarnet'];  
                  $this->fvencecarnet = $this->nmgp_dados_select['fvencecarnet'];  
                  $this->profesion = $this->nmgp_dados_select['profesion'];  
                  $this->observacion = $this->nmgp_dados_select['observacion'];  
                  $this->empresa = $this->nmgp_dados_select['empresa'];  
                  $this->fondocesan = $this->nmgp_dados_select['fondocesan'];  
                  $this->fechafondocesa = $this->nmgp_dados_select['fechafondocesa'];  
                  $this->identificatipo = $this->nmgp_dados_select['identificatipo'];  
                  $this->rh = $this->nmgp_dados_select['rh'];  
                  $this->casa_propia = $this->nmgp_dados_select['casa_propia'];  
                  $this->pratica_deporte = $this->nmgp_dados_select['pratica_deporte'];  
                  $this->cual_deporte = $this->nmgp_dados_select['cual_deporte'];  
                  $this->alergico = $this->nmgp_dados_select['alergico'];  
                  $this->nombre_alergia = $this->nmgp_dados_select['nombre_alergia'];  
                  $this->personas_acargo = $this->nmgp_dados_select['personas_acargo'];  
                  $this->num_hijos = $this->nmgp_dados_select['num_hijos'];  
                  $this->firma_digital = $this->nmgp_dados_select['firma_digital'];  
                  $this->tipo_parametro = $this->nmgp_dados_select['tipo_parametro'];  
                  $this->immediate_boss = $this->nmgp_dados_select['immediate_boss'];  
                  $this->cap = $this->nmgp_dados_select['cap'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['form_empleados_capacitacion_mob_script_case_init'] ]['form_empleados_capacitacion_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['id_t'] =  $this->id_t;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_empleado']['0'] =  $nmgp_dados_select['id_empleado'];
           $this->SC_log_arr['fields']['primer_nombre']['0'] =  $nmgp_dados_select['primer_nombre'];
           $this->SC_log_arr['fields']['segundo_nombre']['0'] =  $nmgp_dados_select['segundo_nombre'];
           $this->SC_log_arr['fields']['primer_apellido']['0'] =  $nmgp_dados_select['primer_apellido'];
           $this->SC_log_arr['fields']['segundo_apellido']['0'] =  $nmgp_dados_select['segundo_apellido'];
           $this->SC_log_arr['fields']['sexo']['0'] =  $nmgp_dados_select['sexo'];
           $this->SC_log_arr['fields']['direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['estadociv']['0'] =  $nmgp_dados_select['estadociv'];
           $this->SC_log_arr['fields']['fnacimiento']['0'] =  $nmgp_dados_select['fnacimiento'];
           $this->SC_log_arr['fields']['Telefono']['0'] =  $nmgp_dados_select['telefono'];
           $this->SC_log_arr['fields']['celular']['0'] =  $nmgp_dados_select['celular'];
           $this->SC_log_arr['fields']['mail']['0'] =  $nmgp_dados_select['mail'];
           $this->SC_log_arr['fields']['Cargo']['0'] =  $nmgp_dados_select['cargo'];
           $this->SC_log_arr['fields']['salario']['0'] =  $nmgp_dados_select['salario'];
           $this->SC_log_arr['fields']['Fecha_ing']['0'] =  $nmgp_dados_select['fecha_ing'];
           $this->SC_log_arr['fields']['fechafin']['0'] =  $nmgp_dados_select['fechafin'];
           $this->SC_log_arr['fields']['lugarnac']['0'] =  $nmgp_dados_select['lugarnac'];
           $this->SC_log_arr['fields']['tipocont']['0'] =  $nmgp_dados_select['tipocont'];
           $this->SC_log_arr['fields']['Ccost']['0'] =  $nmgp_dados_select['ccost'];
           $this->SC_log_arr['fields']['eps']['0'] =  $nmgp_dados_select['eps'];
           $this->SC_log_arr['fields']['fechaeps']['0'] =  $nmgp_dados_select['fechaeps'];
           $this->SC_log_arr['fields']['arl']['0'] =  $nmgp_dados_select['arl'];
           $this->SC_log_arr['fields']['fechaarl']['0'] =  $nmgp_dados_select['fechaarl'];
           $this->SC_log_arr['fields']['fpen']['0'] =  $nmgp_dados_select['fpen'];
           $this->SC_log_arr['fields']['fechapen']['0'] =  $nmgp_dados_select['fechapen'];
           $this->SC_log_arr['fields']['caja']['0'] =  $nmgp_dados_select['caja'];
           $this->SC_log_arr['fields']['fechacaja']['0'] =  $nmgp_dados_select['fechacaja'];
           $this->SC_log_arr['fields']['riesgo']['0'] =  $nmgp_dados_select['riesgo'];
           $this->SC_log_arr['fields']['activo']['0'] =  $nmgp_dados_select['activo'];
           $this->SC_log_arr['fields']['formapago']['0'] =  $nmgp_dados_select['formapago'];
           $this->SC_log_arr['fields']['estrato']['0'] =  $nmgp_dados_select['estrato'];
           $this->SC_log_arr['fields']['escolaridad']['0'] =  $nmgp_dados_select['escolaridad'];
           $this->SC_log_arr['fields']['tipo_sangre']['0'] =  $nmgp_dados_select['tipo_sangre'];
           $this->SC_log_arr['fields']['fecharetiro']['0'] =  $nmgp_dados_select['fecharetiro'];
           $this->SC_log_arr['fields']['motivoret']['0'] =  $nmgp_dados_select['motivoret'];
           $this->SC_log_arr['fields']['foto']['0'] =  $nmgp_dados_select['foto'];
           $this->SC_log_arr['fields']['banco']['0'] =  $nmgp_dados_select['banco'];
           $this->SC_log_arr['fields']['ncuenta']['0'] =  $nmgp_dados_select['ncuenta'];
           $this->SC_log_arr['fields']['tipocuenta']['0'] =  $nmgp_dados_select['tipocuenta'];
           $this->SC_log_arr['fields']['nrocarnet']['0'] =  $nmgp_dados_select['nrocarnet'];
           $this->SC_log_arr['fields']['fexpcarnet']['0'] =  $nmgp_dados_select['fexpcarnet'];
           $this->SC_log_arr['fields']['fvencecarnet']['0'] =  $nmgp_dados_select['fvencecarnet'];
           $this->SC_log_arr['fields']['profesion']['0'] =  $nmgp_dados_select['profesion'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['empresa']['0'] =  $nmgp_dados_select['empresa'];
           $this->SC_log_arr['fields']['fondocesan']['0'] =  $nmgp_dados_select['fondocesan'];
           $this->SC_log_arr['fields']['fechafondocesa']['0'] =  $nmgp_dados_select['fechafondocesa'];
           $this->SC_log_arr['fields']['identificatipo']['0'] =  $nmgp_dados_select['identificatipo'];
           $this->SC_log_arr['fields']['rh']['0'] =  $nmgp_dados_select['rh'];
           $this->SC_log_arr['fields']['casa_propia']['0'] =  $nmgp_dados_select['casa_propia'];
           $this->SC_log_arr['fields']['pratica_deporte']['0'] =  $nmgp_dados_select['pratica_deporte'];
           $this->SC_log_arr['fields']['cual_deporte']['0'] =  $nmgp_dados_select['cual_deporte'];
           $this->SC_log_arr['fields']['alergico']['0'] =  $nmgp_dados_select['alergico'];
           $this->SC_log_arr['fields']['nombre_alergia']['0'] =  $nmgp_dados_select['nombre_alergia'];
           $this->SC_log_arr['fields']['personas_acargo']['0'] =  $nmgp_dados_select['personas_acargo'];
           $this->SC_log_arr['fields']['num_hijos']['0'] =  $nmgp_dados_select['num_hijos'];
           $this->SC_log_arr['fields']['firma_digital']['0'] =  $nmgp_dados_select['firma_digital'];
           $this->SC_log_arr['fields']['tipo_parametro']['0'] =  $nmgp_dados_select['tipo_parametro'];
           $this->SC_log_arr['fields']['immediate_boss']['0'] =  $nmgp_dados_select['immediate_boss'];
           $this->SC_log_arr['fields']['cap']['0'] =  $nmgp_dados_select['cap'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_empleado']['1'] =  $this->id_empleado;
       $this->SC_log_arr['fields']['primer_nombre']['1'] =  $this->primer_nombre;
       $this->SC_log_arr['fields']['segundo_nombre']['1'] =  $this->segundo_nombre;
       $this->SC_log_arr['fields']['primer_apellido']['1'] =  $this->primer_apellido;
       $this->SC_log_arr['fields']['segundo_apellido']['1'] =  $this->segundo_apellido;
       $this->SC_log_arr['fields']['sexo']['1'] =  $this->sexo;
       $this->SC_log_arr['fields']['direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['estadociv']['1'] =  $this->estadociv;
       $this->SC_log_arr['fields']['fnacimiento']['1'] =  $this->fnacimiento;
       $this->SC_log_arr['fields']['Telefono']['1'] =  $this->telefono;
       $this->SC_log_arr['fields']['celular']['1'] =  $this->celular;
       $this->SC_log_arr['fields']['mail']['1'] =  $this->mail;
       $this->SC_log_arr['fields']['Cargo']['1'] =  $this->cargo;
       $this->SC_log_arr['fields']['salario']['1'] =  $this->salario;
       $this->SC_log_arr['fields']['Fecha_ing']['1'] =  $this->fecha_ing;
       $this->SC_log_arr['fields']['fechafin']['1'] =  $this->fechafin;
       $this->SC_log_arr['fields']['lugarnac']['1'] =  $this->lugarnac;
       $this->SC_log_arr['fields']['tipocont']['1'] =  $this->tipocont;
       $this->SC_log_arr['fields']['Ccost']['1'] =  $this->ccost;
       $this->SC_log_arr['fields']['eps']['1'] =  $this->eps;
       $this->SC_log_arr['fields']['fechaeps']['1'] =  $this->fechaeps;
       $this->SC_log_arr['fields']['arl']['1'] =  $this->arl;
       $this->SC_log_arr['fields']['fechaarl']['1'] =  $this->fechaarl;
       $this->SC_log_arr['fields']['fpen']['1'] =  $this->fpen;
       $this->SC_log_arr['fields']['fechapen']['1'] =  $this->fechapen;
       $this->SC_log_arr['fields']['caja']['1'] =  $this->caja;
       $this->SC_log_arr['fields']['fechacaja']['1'] =  $this->fechacaja;
       $this->SC_log_arr['fields']['riesgo']['1'] =  $this->riesgo;
       $this->SC_log_arr['fields']['activo']['1'] =  $this->activo;
       $this->SC_log_arr['fields']['formapago']['1'] =  $this->formapago;
       $this->SC_log_arr['fields']['estrato']['1'] =  $this->estrato;
       $this->SC_log_arr['fields']['escolaridad']['1'] =  $this->escolaridad;
       $this->SC_log_arr['fields']['tipo_sangre']['1'] =  $this->tipo_sangre;
       $this->SC_log_arr['fields']['fecharetiro']['1'] =  $this->fecharetiro;
       $this->SC_log_arr['fields']['motivoret']['1'] =  $this->motivoret;
       $this->SC_log_arr['fields']['foto']['1'] =  $this->foto;
       $this->SC_log_arr['fields']['banco']['1'] =  $this->banco;
       $this->SC_log_arr['fields']['ncuenta']['1'] =  $this->ncuenta;
       $this->SC_log_arr['fields']['tipocuenta']['1'] =  $this->tipocuenta;
       $this->SC_log_arr['fields']['nrocarnet']['1'] =  $this->nrocarnet;
       $this->SC_log_arr['fields']['fexpcarnet']['1'] =  $this->fexpcarnet;
       $this->SC_log_arr['fields']['fvencecarnet']['1'] =  $this->fvencecarnet;
       $this->SC_log_arr['fields']['profesion']['1'] =  $this->profesion;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['empresa']['1'] =  $this->empresa;
       $this->SC_log_arr['fields']['fondocesan']['1'] =  $this->fondocesan;
       $this->SC_log_arr['fields']['fechafondocesa']['1'] =  $this->fechafondocesa;
       $this->SC_log_arr['fields']['identificatipo']['1'] =  $this->identificatipo;
       $this->SC_log_arr['fields']['rh']['1'] =  $this->rh;
       $this->SC_log_arr['fields']['casa_propia']['1'] =  $this->casa_propia;
       $this->SC_log_arr['fields']['pratica_deporte']['1'] =  $this->pratica_deporte;
       $this->SC_log_arr['fields']['cual_deporte']['1'] =  $this->cual_deporte;
       $this->SC_log_arr['fields']['alergico']['1'] =  $this->alergico;
       $this->SC_log_arr['fields']['nombre_alergia']['1'] =  $this->nombre_alergia;
       $this->SC_log_arr['fields']['personas_acargo']['1'] =  $this->personas_acargo;
       $this->SC_log_arr['fields']['num_hijos']['1'] =  $this->num_hijos;
       $this->SC_log_arr['fields']['firma_digital']['1'] =  $this->firma_digital;
       $this->SC_log_arr['fields']['tipo_parametro']['1'] =  $this->tipo_parametro;
       $this->SC_log_arr['fields']['immediate_boss']['1'] =  $this->immediate_boss;
       $this->SC_log_arr['fields']['cap']['1'] =  $this->cap;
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
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function Cargo_onChange()
{
$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'on';
     
$original_cargo = $this->cargo;
$original_salario = $this->salario;

 
      $nm_select = "select Salario from cargos where id_cargo = $this->cargo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sal = array();
     if ($this->cargo != "")
     { 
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
                      $this->ds_sal[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sal = false;
          $this->ds_sal_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$this->salario  = $this->ds_sal[0][0];

$modificado_cargo = $this->cargo;
$modificado_salario = $this->salario;
$this->nm_formatar_campos('cargo', 'salario');
if ($original_cargo !== $modificado_cargo || isset($this->nmgp_cmp_readonly['cargo']) || (isset($bFlagRead_cargo) && $bFlagRead_cargo))
{
    $this->ajax_return_values_cargo(true);
}
if ($original_salario !== $modificado_salario || isset($this->nmgp_cmp_readonly['salario']) || (isset($bFlagRead_salario) && $bFlagRead_salario))
{
    $this->ajax_return_values_salario(true);
}
form_empleados_2_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off';
}
function tipocont_onChange()
{
$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'on';
     
$original_tipocont = $this->tipocont;



$modificado_tipocont = $this->tipocont;
$this->nm_formatar_campos('tipocont');
if ($original_tipocont !== $modificado_tipocont || isset($this->nmgp_cmp_readonly['tipocont']) || (isset($bFlagRead_tipocont) && $bFlagRead_tipocont))
{
    $this->ajax_return_values_tipocont(true);
}
form_empleados_2_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_empleados_2_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_empleados_2_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
   if ($this->nmgp_opcao == "novo")
   { 
       $out_foto = "";  
   } 
   else 
   { 
       $out_foto = $this->foto;  
   } 
   if ($this->foto != "" && $this->foto != "none")   
   { 
       $path_foto = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->foto;
       $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
       if (is_file($path_foto))  
       { 
           $NM_ler_img = true;
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_foto = fopen($path_foto, "r") ; 
               $reg_foto = fread($tmp_foto, filesize($path_foto)) ; 
               fclose($tmp_foto) ;  
               $arq_foto = fopen($this->Ini->root . $out_foto, "w") ;  
               fwrite($arq_foto, $reg_foto) ;  
               fclose($arq_foto) ;  
           } 
           $NM_redim_img = true;
           $out1_foto = $out_foto; 
           $md5_foto  = md5("" . $_SESSION['nit_emp'] . $this->foto);
           $out_foto = $this->Ini->path_imag_temp . "/sc_foto_150164" . $md5_foto . ".gif" ;  
           if (is_file($this->Ini->root . $out_foto))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_foto) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_foto);
                   $sc_obj_img->setWidth(150);
                   $sc_obj_img->setHeight(164);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_foto);
               } 
               else 
               { 
                   $out_foto = $out1_foto;
               } 
           } 
       } 
   } 
   if (isset($_POST['nmgp_opcao']) && 'excluir' == $_POST['nmgp_opcao'] && $this->sc_evento != "delete" && (!isset($this->sc_evento_old) || 'delete' != $this->sc_evento_old))
   {
       global $temp_out_foto;
       if (isset($temp_out_foto))
       {
           $out_foto = $temp_out_foto;
       }
       global $temp_out1_foto;
       if (isset($temp_out1_foto))
       {
           $out1_foto = $temp_out1_foto;
       }
   }
   if ($this->nmgp_opcao == "novo")
   { 
       $out_firma_digital = "";  
   } 
   else 
   { 
       $out_firma_digital = $this->firma_digital;  
   } 
   if ($this->firma_digital != "" && $this->firma_digital != "none")   
   { 
       $path_firma_digital = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->firma_digital;
       $md5_firma_digital  = md5("" . $_SESSION['nit_emp'] . $this->firma_digital);
       if (is_file($path_firma_digital))  
       { 
           $NM_ler_img = true;
           $out_firma_digital = $this->Ini->path_imag_temp . "/sc_firma_digital_" . $md5_firma_digital . ".gif" ;  
           if (is_file($this->Ini->root . $out_firma_digital))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_firma_digital) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_firma_digital = fopen($path_firma_digital, "r") ; 
               $reg_firma_digital = fread($tmp_firma_digital, filesize($path_firma_digital)) ; 
               fclose($tmp_firma_digital) ;  
               $arq_firma_digital = fopen($this->Ini->root . $out_firma_digital, "w") ;  
               fwrite($arq_firma_digital, $reg_firma_digital) ;  
               fclose($arq_firma_digital) ;  
           } 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out_firma_digital);
           $this->nmgp_return_img['firma_digital'][0] = $sc_obj_img->getHeight();
           $this->nmgp_return_img['firma_digital'][1] = $sc_obj_img->getWidth();
       } 
   } 
   if (isset($_POST['nmgp_opcao']) && 'excluir' == $_POST['nmgp_opcao'] && $this->sc_evento != "delete" && (!isset($this->sc_evento_old) || 'delete' != $this->sc_evento_old))
   {
       global $temp_out_firma_digital;
       if (isset($temp_out_firma_digital))
       {
           $out_firma_digital = $temp_out_firma_digital;
       }
   }
        $this->initFormPages();
        include_once("form_empleados_2_mob_form0.php");
        include_once("form_empleados_2_mob_form1.php");
        include_once("form_empleados_2_mob_form2.php");
        include_once("form_empleados_2_mob_form3.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag3' => '1',
                        'pag2' => '2',
                        'Pag4' => '3',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                        ),
                        'pag3' => array(
                                2 => 'on',
                                3 => 'on',
                                4 => 'on',
                        ),
                        'pag2' => array(
                                5 => 'on',
                                6 => 'on',
                        ),
                        'Pag4' => array(
                                7 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'pag3',
                        3 => 'pag3',
                        4 => 'pag3',
                        5 => 'pag2',
                        6 => 'pag2',
                        7 => 'Pag4',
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['csrf_token'];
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

   function Form_lookup_identificatipo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'][] = $rs->fields[0];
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
   function Form_lookup_sexo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Femenino?#?F?#?N?@?";
       $nmgp_def_dados .= "Masculino?#?M?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_estadociv()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Soltero(a)?#?1?#??@?";
       $nmgp_def_dados .= "Casado(a)?#?2?#??@?";
       $nmgp_def_dados .= "Unión Libre?#?3?#??@?";
       $nmgp_def_dados .= "Separado(a)?#?4?#??@?";
       $nmgp_def_dados .= "Viudo(a)?#?5?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_estrato()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "1?#?1?#?N?@?";
       $nmgp_def_dados .= "2?#?2?#?N?@?";
       $nmgp_def_dados .= "3?#?3?#?N?@?";
       $nmgp_def_dados .= "4?#?4?#?N?@?";
       $nmgp_def_dados .= "5?#?5?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_sangre()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "A?#?1?#?N?@?";
       $nmgp_def_dados .= "B?#?2?#?N?@?";
       $nmgp_def_dados .= "O?#?3?#?N?@?";
       $nmgp_def_dados .= "AB?#?4?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_rh()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "+?#?1?#?N?@?";
       $nmgp_def_dados .= "-?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_escolaridad()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_escolaridad, descripcion  FROM escolaridad  ORDER BY id_escolaridad";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'][] = $rs->fields[0];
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
   function Form_lookup_casa_propia()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipocont()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, descripcion  FROM rh_tipo_contrato  ORDER BY descripcion";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipocont'][] = $rs->fields[0];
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
   function Form_lookup_empresa()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_empresa'][] = $rs->fields[0];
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
   function Form_lookup_ccost()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, nombre + ' - ' + codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(nombre,' - ',codigo)  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, nombre&' - '&codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, nombre + ' - ' + codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }
   else
   {
       $nm_comando = "SELECT id, nombre||' - '||codigo  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";
   }

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_ccost'][] = $rs->fields[0];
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
   function Form_lookup_cargo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_cargo'][] = $rs->fields[0];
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
   function Form_lookup_formapago()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Quincenal?#?1?#?N?@?";
       $nmgp_def_dados .= "Mensual?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_parametro()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT DISTINCT tipo_cuenta, (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento  ORDER BY tipo_cuenta";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_parametro'][] = $rs->fields[0];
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
   function Form_lookup_activo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_banco()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores where emp_financiera=1  ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_banco'][] = $rs->fields[0];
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
   function Form_lookup_tipocuenta()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "AHORROS?#?1?#?N?@?";
       $nmgp_def_dados .= "CORRIENTE?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_eps()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_eps'][] = $rs->fields[0];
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
   function Form_lookup_arl()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_arl'][] = $rs->fields[0];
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
   function Form_lookup_fpen()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fpen'][] = $rs->fields[0];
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
   function Form_lookup_fondocesan()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_fondocesan'][] = $rs->fields[0];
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
   function Form_lookup_caja()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idproveedores, razon_social  FROM proveedores  where entidad_nomina > 0 ORDER BY razon_social";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_caja'][] = $rs->fields[0];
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
   function Form_lookup_riesgo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_clasearp, clase  FROM rh_clasearp  ORDER BY clase";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_riesgo'][] = $rs->fields[0];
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
   function Form_lookup_pratica_deporte()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_alergico()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_motivoret()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Mutuo Acuerdo?#?1?#?N?@?";
       $nmgp_def_dados .= "Vencimiento de Contrato?#?2?#?N?@?";
       $nmgp_def_dados .= "Vencimiento de la Obra o Servicio?#?3?#?N?@?";
       $nmgp_def_dados .= "Voluntad del Trabajador?#?4?#?N?@?";
       $nmgp_def_dados .= "Situación que afecta al Trabajador?#?5?#?N?@?";
       $nmgp_def_dados .= "Situación que afecta al Empresario?#?6?#?N?@?";
       $nmgp_def_dados .= "Otras?#?7?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_empleados_2_mob_pack_ajax_response();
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
      if ($field == "id_empleado") 
      {
          $this->SC_monta_condicao($comando, "id_empleado", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter_form'] . " and (id_t= " . $_SESSION['empkey'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_t= " . $_SESSION['empkey'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_empleados_2_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['total'] = $qt_geral_reg_form_empleados_2_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_empleados_2_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_empleados_2_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_t";$nm_numeric[] = "cargo";$nm_numeric[] = "salario";$nm_numeric[] = "lugarnac";$nm_numeric[] = "tipocont";$nm_numeric[] = "ccost";$nm_numeric[] = "eps";$nm_numeric[] = "arl";$nm_numeric[] = "fpen";$nm_numeric[] = "caja";$nm_numeric[] = "riesgo";$nm_numeric[] = "formapago";$nm_numeric[] = "estrato";$nm_numeric[] = "tipo_sangre";$nm_numeric[] = "motivoret";$nm_numeric[] = "banco";$nm_numeric[] = "empresa";$nm_numeric[] = "fondocesan";$nm_numeric[] = "identificatipo";$nm_numeric[] = "casa_propia";$nm_numeric[] = "pratica_deporte";$nm_numeric[] = "alergico";$nm_numeric[] = "personas_acargo";$nm_numeric[] = "num_hijos";$nm_numeric[] = "tipo_parametro";$nm_numeric[] = "immediate_boss";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['decimal_db'] == ".")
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
      $Nm_datas['fnacimiento'] = "date";$Nm_datas['fecha_ing'] = "date";$Nm_datas['fechafin'] = "date";$Nm_datas['fechaeps'] = "date";$Nm_datas['fechaarl'] = "date";$Nm_datas['fechapen'] = "date";$Nm_datas['fechacaja'] = "date";$Nm_datas['fecharetiro'] = "date";$Nm_datas['fexpcarnet'] = "date";$Nm_datas['fvencecarnet'] = "date";$Nm_datas['fechafondocesa'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_empleados_2_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_empleados_2_mob_fim.php";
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
       form_empleados_2_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['masterValue']);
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

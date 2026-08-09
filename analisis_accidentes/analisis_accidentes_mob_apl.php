<?php
//
class analisis_accidentes_mob_apl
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
   var $id_accidente;
   var $id_trabajador;
   var $ciudad;
   var $depto;
   var $proyecto;
   var $factor_riesgo;
   var $fecha_accidente;
   var $fecha_accidente_hora;
   var $hora_accidente;
   var $grupohorario;
   var $fecha_analisis;
   var $descripcion;
   var $descripcion_test;
   var $observaciones;
   var $accion;
   var $fecha_accion;
   var $responsable;
   var $fecha_limite;
   var $eficacia_accion;
   var $fecha_resumen;
   var $factores_personales;
   var $factores_personales_1;
   var $comentarios1;
   var $factores_trabajo;
   var $factores_trabajo_1;
   var $comentarios2;
   var $actos_inseguros;
   var $actos_inseguros_1;
   var $comentarios3;
   var $condicion_insegura;
   var $condicion_insegura_1;
   var $comentarios4;
   var $investigador;
   var $fecha_investigacion;
   var $depto_investigacion;
   var $depto_investigacion_1;
   var $muni_investigacion;
   var $muni_investigacion_1;
   var $tipo_incapacidad;
   var $tipo_incapacidad_1;
   var $fecha_ini_incap;
   var $fecha_fin_incap;
   var $cod_cie;
   var $dias_perdidos;
   var $cod_furat;
   var $costo_productivo;
   var $costo_gastos;
   var $estado;
   var $equipo;
   var $parteafectada;
   var $desccie;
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
          if (isset($this->NM_ajax_info['param']['actos_inseguros']))
          {
              $this->actos_inseguros = $this->NM_ajax_info['param']['actos_inseguros'];
          }
          if (isset($this->NM_ajax_info['param']['cod_cie']))
          {
              $this->cod_cie = $this->NM_ajax_info['param']['cod_cie'];
          }
          if (isset($this->NM_ajax_info['param']['cod_furat']))
          {
              $this->cod_furat = $this->NM_ajax_info['param']['cod_furat'];
          }
          if (isset($this->NM_ajax_info['param']['comentarios1']))
          {
              $this->comentarios1 = $this->NM_ajax_info['param']['comentarios1'];
          }
          if (isset($this->NM_ajax_info['param']['comentarios2']))
          {
              $this->comentarios2 = $this->NM_ajax_info['param']['comentarios2'];
          }
          if (isset($this->NM_ajax_info['param']['comentarios3']))
          {
              $this->comentarios3 = $this->NM_ajax_info['param']['comentarios3'];
          }
          if (isset($this->NM_ajax_info['param']['comentarios4']))
          {
              $this->comentarios4 = $this->NM_ajax_info['param']['comentarios4'];
          }
          if (isset($this->NM_ajax_info['param']['condicion_insegura']))
          {
              $this->condicion_insegura = $this->NM_ajax_info['param']['condicion_insegura'];
          }
          if (isset($this->NM_ajax_info['param']['costo_gastos']))
          {
              $this->costo_gastos = $this->NM_ajax_info['param']['costo_gastos'];
          }
          if (isset($this->NM_ajax_info['param']['costo_productivo']))
          {
              $this->costo_productivo = $this->NM_ajax_info['param']['costo_productivo'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['depto_investigacion']))
          {
              $this->depto_investigacion = $this->NM_ajax_info['param']['depto_investigacion'];
          }
          if (isset($this->NM_ajax_info['param']['desccie']))
          {
              $this->desccie = $this->NM_ajax_info['param']['desccie'];
          }
          if (isset($this->NM_ajax_info['param']['descripcion']))
          {
              $this->descripcion = $this->NM_ajax_info['param']['descripcion'];
          }
          if (isset($this->NM_ajax_info['param']['descripcion_test']))
          {
              $this->descripcion_test = $this->NM_ajax_info['param']['descripcion_test'];
          }
          if (isset($this->NM_ajax_info['param']['dias_perdidos']))
          {
              $this->dias_perdidos = $this->NM_ajax_info['param']['dias_perdidos'];
          }
          if (isset($this->NM_ajax_info['param']['equipo']))
          {
              $this->equipo = $this->NM_ajax_info['param']['equipo'];
          }
          if (isset($this->NM_ajax_info['param']['factores_personales']))
          {
              $this->factores_personales = $this->NM_ajax_info['param']['factores_personales'];
          }
          if (isset($this->NM_ajax_info['param']['factores_trabajo']))
          {
              $this->factores_trabajo = $this->NM_ajax_info['param']['factores_trabajo'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_fin_incap']))
          {
              $this->fecha_fin_incap = $this->NM_ajax_info['param']['fecha_fin_incap'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_ini_incap']))
          {
              $this->fecha_ini_incap = $this->NM_ajax_info['param']['fecha_ini_incap'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_investigacion']))
          {
              $this->fecha_investigacion = $this->NM_ajax_info['param']['fecha_investigacion'];
          }
          if (isset($this->NM_ajax_info['param']['id_accidente']))
          {
              $this->id_accidente = $this->NM_ajax_info['param']['id_accidente'];
          }
          if (isset($this->NM_ajax_info['param']['id_trabajador']))
          {
              $this->id_trabajador = $this->NM_ajax_info['param']['id_trabajador'];
          }
          if (isset($this->NM_ajax_info['param']['muni_investigacion']))
          {
              $this->muni_investigacion = $this->NM_ajax_info['param']['muni_investigacion'];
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
          if (isset($this->NM_ajax_info['param']['observaciones']))
          {
              $this->observaciones = $this->NM_ajax_info['param']['observaciones'];
          }
          if (isset($this->NM_ajax_info['param']['parteafectada']))
          {
              $this->parteafectada = $this->NM_ajax_info['param']['parteafectada'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_incapacidad']))
          {
              $this->tipo_incapacidad = $this->NM_ajax_info['param']['tipo_incapacidad'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['embutida_parms']);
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
                 nm_limpa_str_analisis_accidentes_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new analisis_accidentes_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['initialize'])
          {
              $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
            $this->enlaces_head();
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['analisis_accidentes_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['analisis_accidentes_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['analisis_accidentes_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['analisis_accidentes_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['analisis_accidentes_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('analisis_accidentes_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['analisis_accidentes_mob']['label'] = "INVESTIGACION DE AT";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "analisis_accidentes_mob")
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


      $this->arr_buttons['plan']['hint']             = "";
      $this->arr_buttons['plan']['type']             = "button";
      $this->arr_buttons['plan']['value']            = "Plan de Acción";
      $this->arr_buttons['plan']['display']          = "only_text";
      $this->arr_buttons['plan']['display_position'] = "text_right";
      $this->arr_buttons['plan']['style']            = "default";
      $this->arr_buttons['plan']['image']            = "";

      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['analisis_accidentes_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['analisis_accidentes_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['plan'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['analisis_accidentes_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['analisis_accidentes_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['analisis_accidentes_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form'];
          if (!isset($this->ciudad)){$this->ciudad = $this->nmgp_dados_form['ciudad'];} 
          if (!isset($this->depto)){$this->depto = $this->nmgp_dados_form['depto'];} 
          if (!isset($this->proyecto)){$this->proyecto = $this->nmgp_dados_form['proyecto'];} 
          if (!isset($this->factor_riesgo)){$this->factor_riesgo = $this->nmgp_dados_form['factor_riesgo'];} 
          if (!isset($this->fecha_accidente)){$this->fecha_accidente = $this->nmgp_dados_form['fecha_accidente'];} 
          if (!isset($this->hora_accidente)){$this->hora_accidente = $this->nmgp_dados_form['hora_accidente'];} 
          if (!isset($this->grupohorario)){$this->grupohorario = $this->nmgp_dados_form['grupohorario'];} 
          if (!isset($this->fecha_analisis)){$this->fecha_analisis = $this->nmgp_dados_form['fecha_analisis'];} 
          if (!isset($this->accion)){$this->accion = $this->nmgp_dados_form['accion'];} 
          if (!isset($this->fecha_accion)){$this->fecha_accion = $this->nmgp_dados_form['fecha_accion'];} 
          if (!isset($this->responsable)){$this->responsable = $this->nmgp_dados_form['responsable'];} 
          if (!isset($this->fecha_limite)){$this->fecha_limite = $this->nmgp_dados_form['fecha_limite'];} 
          if (!isset($this->eficacia_accion)){$this->eficacia_accion = $this->nmgp_dados_form['eficacia_accion'];} 
          if (!isset($this->fecha_resumen)){$this->fecha_resumen = $this->nmgp_dados_form['fecha_resumen'];} 
          if (!isset($this->investigador)){$this->investigador = $this->nmgp_dados_form['investigador'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("analisis_accidentes_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'analisis_accidentes/analisis_accidentes_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'analisis_accidentes_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'analisis_accidentes_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'analisis_accidentes_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'analisis_accidentes/analisis_accidentes_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "analisis_accidentes_mob_erro.class.php"); 
      }
      $this->Erro      = new analisis_accidentes_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao']))
         { 
             if ($this->id_accidente != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['analisis_accidentes_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['plan'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['plan'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['botoes']['plan'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_parte_afectada_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_parte_afectada_mob') . "/form_parte_afectada_mob_apl.php");
          $this->form_parte_afectada_mob = new form_parte_afectada_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_equipo_investigador_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_equipo_investigador_mob') . "/form_equipo_investigador_mob_apl.php");
          $this->form_equipo_investigador_mob = new form_equipo_investigador_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id_accidente)) { $this->nm_limpa_alfa($this->id_accidente); }
      if (isset($this->id_trabajador)) { $this->nm_limpa_alfa($this->id_trabajador); }
      if (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
      if (isset($this->descripcion_test)) { $this->nm_limpa_alfa($this->descripcion_test); }
      if (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }
      if (isset($this->factores_personales)) { $this->nm_limpa_alfa($this->factores_personales); }
      if (isset($this->comentarios1)) { $this->nm_limpa_alfa($this->comentarios1); }
      if (isset($this->factores_trabajo)) { $this->nm_limpa_alfa($this->factores_trabajo); }
      if (isset($this->comentarios2)) { $this->nm_limpa_alfa($this->comentarios2); }
      if (isset($this->actos_inseguros)) { $this->nm_limpa_alfa($this->actos_inseguros); }
      if (isset($this->comentarios3)) { $this->nm_limpa_alfa($this->comentarios3); }
      if (isset($this->condicion_insegura)) { $this->nm_limpa_alfa($this->condicion_insegura); }
      if (isset($this->comentarios4)) { $this->nm_limpa_alfa($this->comentarios4); }
      if (isset($this->depto_investigacion)) { $this->nm_limpa_alfa($this->depto_investigacion); }
      if (isset($this->muni_investigacion)) { $this->nm_limpa_alfa($this->muni_investigacion); }
      if (isset($this->tipo_incapacidad)) { $this->nm_limpa_alfa($this->tipo_incapacidad); }
      if (isset($this->cod_cie)) { $this->nm_limpa_alfa($this->cod_cie); }
      if (isset($this->dias_perdidos)) { $this->nm_limpa_alfa($this->dias_perdidos); }
      if (isset($this->cod_furat)) { $this->nm_limpa_alfa($this->cod_furat); }
      if (isset($this->costo_productivo)) { $this->nm_limpa_alfa($this->costo_productivo); }
      if (isset($this->costo_gastos)) { $this->nm_limpa_alfa($this->costo_gastos); }
      if (isset($this->equipo)) { $this->nm_limpa_alfa($this->equipo); }
      if (isset($this->parteafectada)) { $this->nm_limpa_alfa($this->parteafectada); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "plan")
          { 
              $this->sc_btn_plan();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_accidente
      $this->field_config['id_accidente']               = array();
      $this->field_config['id_accidente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_accidente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_accidente']['symbol_dec'] = '';
      $this->field_config['id_accidente']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_accidente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_trabajador
      $this->field_config['id_trabajador']               = array();
      $this->field_config['id_trabajador']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_trabajador']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_trabajador']['symbol_dec'] = '';
      $this->field_config['id_trabajador']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_trabajador']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_investigacion
      $this->field_config['fecha_investigacion']                 = array();
      $this->field_config['fecha_investigacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_investigacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_investigacion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_investigacion');
      //-- fecha_ini_incap
      $this->field_config['fecha_ini_incap']                 = array();
      $this->field_config['fecha_ini_incap']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_ini_incap']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_ini_incap']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_ini_incap');
      //-- fecha_fin_incap
      $this->field_config['fecha_fin_incap']                 = array();
      $this->field_config['fecha_fin_incap']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_fin_incap']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_fin_incap']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_fin_incap');
      //-- dias_perdidos
      $this->field_config['dias_perdidos']               = array();
      $this->field_config['dias_perdidos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dias_perdidos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dias_perdidos']['symbol_dec'] = '';
      $this->field_config['dias_perdidos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dias_perdidos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- costo_productivo
      $this->field_config['costo_productivo']               = array();
      $this->field_config['costo_productivo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_productivo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_productivo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_productivo']['symbol_mon'] = '';
      $this->field_config['costo_productivo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_productivo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- costo_gastos
      $this->field_config['costo_gastos']               = array();
      $this->field_config['costo_gastos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_gastos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_gastos']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_gastos']['symbol_mon'] = '';
      $this->field_config['costo_gastos']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_gastos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- ciudad
      $this->field_config['ciudad']               = array();
      $this->field_config['ciudad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ciudad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ciudad']['symbol_dec'] = '';
      $this->field_config['ciudad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ciudad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- depto
      $this->field_config['depto']               = array();
      $this->field_config['depto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['depto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['depto']['symbol_dec'] = '';
      $this->field_config['depto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['depto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- proyecto
      $this->field_config['proyecto']               = array();
      $this->field_config['proyecto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['proyecto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['proyecto']['symbol_dec'] = '';
      $this->field_config['proyecto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['proyecto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- factor_riesgo
      $this->field_config['factor_riesgo']               = array();
      $this->field_config['factor_riesgo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['factor_riesgo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['factor_riesgo']['symbol_dec'] = '';
      $this->field_config['factor_riesgo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['factor_riesgo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_accidente
      $this->field_config['fecha_accidente']                 = array();
      $this->field_config['fecha_accidente']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_accidente']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_accidente']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_accidente']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_accidente');
      //-- hora_accidente
      $this->field_config['hora_accidente']                 = array();
      $this->field_config['hora_accidente']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_accidente']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_accidente']['date_display'] = "hhiiss";
      $this->new_date_format('HH', 'hora_accidente');
      //-- grupohorario
      $this->field_config['grupohorario']               = array();
      $this->field_config['grupohorario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['grupohorario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['grupohorario']['symbol_dec'] = '';
      $this->field_config['grupohorario']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['grupohorario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_analisis
      $this->field_config['fecha_analisis']                 = array();
      $this->field_config['fecha_analisis']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_analisis']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_analisis']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_analisis');
      //-- fecha_accion
      $this->field_config['fecha_accion']                 = array();
      $this->field_config['fecha_accion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_accion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_accion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_accion');
      //-- responsable
      $this->field_config['responsable']               = array();
      $this->field_config['responsable']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['responsable']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['responsable']['symbol_dec'] = '';
      $this->field_config['responsable']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['responsable']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_limite
      $this->field_config['fecha_limite']                 = array();
      $this->field_config['fecha_limite']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_limite']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_limite']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_limite');
      //-- eficacia_accion
      $this->field_config['eficacia_accion']               = array();
      $this->field_config['eficacia_accion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['eficacia_accion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['eficacia_accion']['symbol_dec'] = '';
      $this->field_config['eficacia_accion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['eficacia_accion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_resumen
      $this->field_config['fecha_resumen']                 = array();
      $this->field_config['fecha_resumen']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_resumen']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_resumen']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_resumen');
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Gera_log_access'] = false;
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
          if ('validate_id_accidente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_accidente');
          }
          if ('validate_id_trabajador' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_trabajador');
          }
          if ('validate_parteafectada' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'parteafectada');
          }
          if ('validate_descripcion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descripcion');
          }
          if ('validate_descripcion_test' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descripcion_test');
          }
          if ('validate_observaciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observaciones');
          }
          if ('validate_factores_personales' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factores_personales');
          }
          if ('validate_comentarios1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comentarios1');
          }
          if ('validate_factores_trabajo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factores_trabajo');
          }
          if ('validate_comentarios2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comentarios2');
          }
          if ('validate_actos_inseguros' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'actos_inseguros');
          }
          if ('validate_comentarios3' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comentarios3');
          }
          if ('validate_condicion_insegura' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'condicion_insegura');
          }
          if ('validate_comentarios4' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comentarios4');
          }
          if ('validate_equipo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'equipo');
          }
          if ('validate_depto_investigacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'depto_investigacion');
          }
          if ('validate_muni_investigacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'muni_investigacion');
          }
          if ('validate_fecha_investigacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_investigacion');
          }
          if ('validate_tipo_incapacidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_incapacidad');
          }
          if ('validate_fecha_ini_incap' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_ini_incap');
          }
          if ('validate_fecha_fin_incap' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_fin_incap');
          }
          if ('validate_cod_cie' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_cie');
          }
          if ('validate_desccie' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'desccie');
          }
          if ('validate_cod_furat' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_furat');
          }
          if ('validate_dias_perdidos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dias_perdidos');
          }
          if ('validate_costo_productivo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'costo_productivo');
          }
          if ('validate_costo_gastos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'costo_gastos');
          }
          analisis_accidentes_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_cod_cie_onchange' == $this->NM_ajax_opcao)
          {
              $this->cod_cie_onChange();
          }
          if ('event_fecha_fin_incap_onchange' == $this->NM_ajax_opcao)
          {
              $this->fecha_fin_incap_onChange();
          }
          if ('event_fecha_ini_incap_onchange' == $this->NM_ajax_opcao)
          {
              $this->fecha_ini_incap_onChange();
          }
          if ('event_tipo_incapacidad_onchange' == $this->NM_ajax_opcao)
          {
              $this->tipo_incapacidad_onChange();
          }
          analisis_accidentes_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              analisis_accidentes_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  analisis_accidentes_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          analisis_accidentes_mob_pack_ajax_response();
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
          analisis_accidentes_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'analisis_accidentes_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'analisis_accidentes_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'analisis_accidentes_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               analisis_accidentes_mob_pack_ajax_response();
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
   function sc_btn_plan() 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "analisis_accidentes_mob.php";
      nm_limpa_numero($this->id_accidente, $this->field_config['id_accidente']['symbol_grp']) ; 
      nm_limpa_numero($this->id_trabajador, $this->field_config['id_trabajador']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_sep']) ; 
      nm_limpa_data($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_sep']) ; 
      nm_limpa_data($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_sep']) ; 
      nm_limpa_numero($this->dias_perdidos, $this->field_config['dias_perdidos']['symbol_grp']) ; 
      if (!empty($this->field_config['costo_productivo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp'], $this->field_config['costo_productivo']['symbol_mon']); 
          nm_limpa_valor($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['costo_gastos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp'], $this->field_config['costo_gastos']['symbol_mon']); 
          nm_limpa_valor($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp']) ; 
      }
      $this->nm_converte_datas();
      $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro']='off';


     $nm_select ="UPDATE accidentes set estado=1 where id_accidente=$this->id_accidente "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                analisis_accidentes_mob_pack_ajax_response();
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


 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('accxanalizar') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="nmgp_parms" value='var_accidente*scin' + var_btn_plan_var_accidente + '*scout'/>
      <input type=hidden name="nmgp_url_saida" value='<?php echo $this->form_encode_input($this->nm_location) ?>'/>
      <input type=submit name="nmgp_bok" value="<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_btns_cfrm']) ?>"/>
      </form>
      <script type="text/javascript">
          document.FPHP.action='<?php echo $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link ?>" . SC_dir_app_name('plan_accion') . "/index.php';
      </script>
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
           case 'id_accidente':
               return "Id Accidente";
               break;
           case 'id_trabajador':
               return "Id Trabajador";
               break;
           case 'parteafectada':
               return "";
               break;
           case 'descripcion':
               return "Descripción del Accidentado";
               break;
           case 'descripcion_test':
               return "Descripción de los Testigos";
               break;
           case 'observaciones':
               return "Observaciones del Equipo Investigador";
               break;
           case 'factores_personales':
               return "Factores Personales";
               break;
           case 'comentarios1':
               return "Comentarios";
               break;
           case 'factores_trabajo':
               return "Factores Trabajo";
               break;
           case 'comentarios2':
               return "Comentarios";
               break;
           case 'actos_inseguros':
               return "Actos Inseguros";
               break;
           case 'comentarios3':
               return "Comentarios";
               break;
           case 'condicion_insegura':
               return "Condicion Insegura";
               break;
           case 'comentarios4':
               return "Comentarios";
               break;
           case 'equipo':
               return "equipo";
               break;
           case 'depto_investigacion':
               return "Departamento";
               break;
           case 'muni_investigacion':
               return "Municipio";
               break;
           case 'fecha_investigacion':
               return "Fecha";
               break;
           case 'tipo_incapacidad':
               return "Tipo Incapacidad";
               break;
           case 'fecha_ini_incap':
               return "Fecha de Inicio";
               break;
           case 'fecha_fin_incap':
               return "Fecha Final";
               break;
           case 'cod_cie':
               return "Enfermedad Común (CIE)";
               break;
           case 'desccie':
               return "Descripción";
               break;
           case 'cod_furat':
               return "Enfemedad Laboral (FURAT)";
               break;
           case 'dias_perdidos':
               return "Dias Perdidos";
               break;
           case 'costo_productivo':
               return "Costo Productivo";
               break;
           case 'costo_gastos':
               return "Costo Gastos";
               break;
           case 'ciudad':
               return "Ciudad";
               break;
           case 'depto':
               return "Depto";
               break;
           case 'proyecto':
               return "Proyecto";
               break;
           case 'factor_riesgo':
               return "Factor Riesgo";
               break;
           case 'fecha_accidente':
               return "Fecha Accidente";
               break;
           case 'hora_accidente':
               return "Hora Accidente";
               break;
           case 'grupohorario':
               return "Grupohorario";
               break;
           case 'fecha_analisis':
               return "Fecha de ";
               break;
           case 'accion':
               return "Acción Propuesta";
               break;
           case 'fecha_accion':
               return "Fecha Programada";
               break;
           case 'responsable':
               return "Responsable";
               break;
           case 'fecha_limite':
               return "Fecha Límite";
               break;
           case 'eficacia_accion':
               return "Eficacia de la Acción";
               break;
           case 'fecha_resumen':
               return "Fecha Resumen";
               break;
           case 'investigador':
               return "Investigador";
               break;
           case 'estado':
               return "Estado";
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
              if (!isset($this->NM_ajax_info['errList']['geral_analisis_accidentes_mob']) || !is_array($this->NM_ajax_info['errList']['geral_analisis_accidentes_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_analisis_accidentes_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_analisis_accidentes_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_accidente' == $filtro)
        $this->ValidateField_id_accidente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_trabajador' == $filtro)
        $this->ValidateField_id_trabajador($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'parteafectada' == $filtro)
        $this->ValidateField_parteafectada($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descripcion' == $filtro)
        $this->ValidateField_descripcion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descripcion_test' == $filtro)
        $this->ValidateField_descripcion_test($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observaciones' == $filtro)
        $this->ValidateField_observaciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factores_personales' == $filtro)
        $this->ValidateField_factores_personales($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comentarios1' == $filtro)
        $this->ValidateField_comentarios1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factores_trabajo' == $filtro)
        $this->ValidateField_factores_trabajo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comentarios2' == $filtro)
        $this->ValidateField_comentarios2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'actos_inseguros' == $filtro)
        $this->ValidateField_actos_inseguros($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comentarios3' == $filtro)
        $this->ValidateField_comentarios3($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'condicion_insegura' == $filtro)
        $this->ValidateField_condicion_insegura($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comentarios4' == $filtro)
        $this->ValidateField_comentarios4($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'equipo' == $filtro)
        $this->ValidateField_equipo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'depto_investigacion' == $filtro)
        $this->ValidateField_depto_investigacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'muni_investigacion' == $filtro)
        $this->ValidateField_muni_investigacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_investigacion' == $filtro)
        $this->ValidateField_fecha_investigacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_incapacidad' == $filtro)
        $this->ValidateField_tipo_incapacidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_ini_incap' == $filtro)
        $this->ValidateField_fecha_ini_incap($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_fin_incap' == $filtro)
        $this->ValidateField_fecha_fin_incap($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_cie' == $filtro)
        $this->ValidateField_cod_cie($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'desccie' == $filtro)
        $this->ValidateField_desccie($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_furat' == $filtro)
        $this->ValidateField_cod_furat($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dias_perdidos' == $filtro)
        $this->ValidateField_dias_perdidos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'costo_productivo' == $filtro)
        $this->ValidateField_costo_productivo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'costo_gastos' == $filtro)
        $this->ValidateField_costo_gastos($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_accidente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_accidente == "")  
      { 
          $this->id_accidente = 0;
      } 
      nm_limpa_numero($this->id_accidente, $this->field_config['id_accidente']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_accidente != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_accidente) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id Accidente: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_accidente']))
                  {
                      $Campos_Erros['id_accidente'] = array();
                  }
                  $Campos_Erros['id_accidente'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_accidente']) || !is_array($this->NM_ajax_info['errList']['id_accidente']))
                  {
                      $this->NM_ajax_info['errList']['id_accidente'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_accidente'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_accidente, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Id Accidente; " ; 
                  if (!isset($Campos_Erros['id_accidente']))
                  {
                      $Campos_Erros['id_accidente'] = array();
                  }
                  $Campos_Erros['id_accidente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_accidente']) || !is_array($this->NM_ajax_info['errList']['id_accidente']))
                  {
                      $this->NM_ajax_info['errList']['id_accidente'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_accidente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_accidente

    function ValidateField_id_trabajador(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_trabajador == "")  
      { 
          $this->id_trabajador = 0;
          $this->sc_force_zero[] = 'id_trabajador';
      } 
      nm_limpa_numero($this->id_trabajador, $this->field_config['id_trabajador']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_trabajador != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_trabajador) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id Trabajador: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_trabajador']))
                  {
                      $Campos_Erros['id_trabajador'] = array();
                  }
                  $Campos_Erros['id_trabajador'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_trabajador']) || !is_array($this->NM_ajax_info['errList']['id_trabajador']))
                  {
                      $this->NM_ajax_info['errList']['id_trabajador'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_trabajador'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_trabajador, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Id Trabajador; " ; 
                  if (!isset($Campos_Erros['id_trabajador']))
                  {
                      $Campos_Erros['id_trabajador'] = array();
                  }
                  $Campos_Erros['id_trabajador'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_trabajador']) || !is_array($this->NM_ajax_info['errList']['id_trabajador']))
                  {
                      $this->NM_ajax_info['errList']['id_trabajador'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_trabajador'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_trabajador

    function ValidateField_parteafectada(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->parteafectada) != "")  
          { 
          } 
      } 
    } // ValidateField_parteafectada

    function ValidateField_descripcion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->descripcion) > 32767) 
          { 
              $Campos_Crit .= "Descripción del Accidentado " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['descripcion']))
              {
                  $Campos_Erros['descripcion'] = array();
              }
              $Campos_Erros['descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['descripcion']) || !is_array($this->NM_ajax_info['errList']['descripcion']))
              {
                  $this->NM_ajax_info['errList']['descripcion'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_descripcion

    function ValidateField_descripcion_test(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->descripcion_test) > 32767) 
          { 
              $Campos_Crit .= "Descripción de los Testigos " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['descripcion_test']))
              {
                  $Campos_Erros['descripcion_test'] = array();
              }
              $Campos_Erros['descripcion_test'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['descripcion_test']) || !is_array($this->NM_ajax_info['errList']['descripcion_test']))
              {
                  $this->NM_ajax_info['errList']['descripcion_test'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion_test'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_descripcion_test

    function ValidateField_observaciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observaciones) > 32767) 
          { 
              $Campos_Crit .= "Observaciones del Equipo Investigador " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observaciones']))
              {
                  $Campos_Erros['observaciones'] = array();
              }
              $Campos_Erros['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observaciones']) || !is_array($this->NM_ajax_info['errList']['observaciones']))
              {
                  $this->NM_ajax_info['errList']['observaciones'] = array();
              }
              $this->NM_ajax_info['errList']['observaciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observaciones

    function ValidateField_factores_personales(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->factores_personales) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']) && !in_array($this->factores_personales, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['factores_personales']))
                   {
                       $Campos_Erros['factores_personales'] = array();
                   }
                   $Campos_Erros['factores_personales'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['factores_personales']) || !is_array($this->NM_ajax_info['errList']['factores_personales']))
                   {
                       $this->NM_ajax_info['errList']['factores_personales'] = array();
                   }
                   $this->NM_ajax_info['errList']['factores_personales'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_factores_personales

    function ValidateField_comentarios1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->comentarios1) > 32767) 
          { 
              $Campos_Crit .= "Comentarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['comentarios1']))
              {
                  $Campos_Erros['comentarios1'] = array();
              }
              $Campos_Erros['comentarios1'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['comentarios1']) || !is_array($this->NM_ajax_info['errList']['comentarios1']))
              {
                  $this->NM_ajax_info['errList']['comentarios1'] = array();
              }
              $this->NM_ajax_info['errList']['comentarios1'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_comentarios1

    function ValidateField_factores_trabajo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->factores_trabajo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']) && !in_array($this->factores_trabajo, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['factores_trabajo']))
                   {
                       $Campos_Erros['factores_trabajo'] = array();
                   }
                   $Campos_Erros['factores_trabajo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['factores_trabajo']) || !is_array($this->NM_ajax_info['errList']['factores_trabajo']))
                   {
                       $this->NM_ajax_info['errList']['factores_trabajo'] = array();
                   }
                   $this->NM_ajax_info['errList']['factores_trabajo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_factores_trabajo

    function ValidateField_comentarios2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->comentarios2) > 32767) 
          { 
              $Campos_Crit .= "Comentarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['comentarios2']))
              {
                  $Campos_Erros['comentarios2'] = array();
              }
              $Campos_Erros['comentarios2'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['comentarios2']) || !is_array($this->NM_ajax_info['errList']['comentarios2']))
              {
                  $this->NM_ajax_info['errList']['comentarios2'] = array();
              }
              $this->NM_ajax_info['errList']['comentarios2'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_comentarios2

    function ValidateField_actos_inseguros(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->actos_inseguros) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']) && !in_array($this->actos_inseguros, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['actos_inseguros']))
                   {
                       $Campos_Erros['actos_inseguros'] = array();
                   }
                   $Campos_Erros['actos_inseguros'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['actos_inseguros']) || !is_array($this->NM_ajax_info['errList']['actos_inseguros']))
                   {
                       $this->NM_ajax_info['errList']['actos_inseguros'] = array();
                   }
                   $this->NM_ajax_info['errList']['actos_inseguros'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_actos_inseguros

    function ValidateField_comentarios3(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->comentarios3) > 32767) 
          { 
              $Campos_Crit .= "Comentarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['comentarios3']))
              {
                  $Campos_Erros['comentarios3'] = array();
              }
              $Campos_Erros['comentarios3'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['comentarios3']) || !is_array($this->NM_ajax_info['errList']['comentarios3']))
              {
                  $this->NM_ajax_info['errList']['comentarios3'] = array();
              }
              $this->NM_ajax_info['errList']['comentarios3'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_comentarios3

    function ValidateField_condicion_insegura(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->condicion_insegura) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']) && !in_array($this->condicion_insegura, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['condicion_insegura']))
                   {
                       $Campos_Erros['condicion_insegura'] = array();
                   }
                   $Campos_Erros['condicion_insegura'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['condicion_insegura']) || !is_array($this->NM_ajax_info['errList']['condicion_insegura']))
                   {
                       $this->NM_ajax_info['errList']['condicion_insegura'] = array();
                   }
                   $this->NM_ajax_info['errList']['condicion_insegura'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_condicion_insegura

    function ValidateField_comentarios4(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->comentarios4) > 32767) 
          { 
              $Campos_Crit .= "Comentarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['comentarios4']))
              {
                  $Campos_Erros['comentarios4'] = array();
              }
              $Campos_Erros['comentarios4'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['comentarios4']) || !is_array($this->NM_ajax_info['errList']['comentarios4']))
              {
                  $this->NM_ajax_info['errList']['comentarios4'] = array();
              }
              $this->NM_ajax_info['errList']['comentarios4'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_comentarios4

    function ValidateField_equipo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->equipo) != "")  
          { 
          } 
      } 
    } // ValidateField_equipo

    function ValidateField_depto_investigacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->depto_investigacion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']) && !in_array($this->depto_investigacion, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['depto_investigacion']))
                   {
                       $Campos_Erros['depto_investigacion'] = array();
                   }
                   $Campos_Erros['depto_investigacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['depto_investigacion']) || !is_array($this->NM_ajax_info['errList']['depto_investigacion']))
                   {
                       $this->NM_ajax_info['errList']['depto_investigacion'] = array();
                   }
                   $this->NM_ajax_info['errList']['depto_investigacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_depto_investigacion

    function ValidateField_muni_investigacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->muni_investigacion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']) && !in_array($this->muni_investigacion, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
               {
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['muni_investigacion']))
                   {
                       $Campos_Erros['muni_investigacion'] = array();
                   }
                   $Campos_Erros['muni_investigacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['muni_investigacion']) || !is_array($this->NM_ajax_info['errList']['muni_investigacion']))
                   {
                       $this->NM_ajax_info['errList']['muni_investigacion'] = array();
                   }
                   $this->NM_ajax_info['errList']['muni_investigacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
    } // ValidateField_muni_investigacion

    function ValidateField_fecha_investigacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_investigacion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_investigacion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_investigacion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_investigacion']['date_sep']) ; 
          if (trim($this->fecha_investigacion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_investigacion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_investigacion']))
                  {
                      $Campos_Erros['fecha_investigacion'] = array();
                  }
                  $Campos_Erros['fecha_investigacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_investigacion']) || !is_array($this->NM_ajax_info['errList']['fecha_investigacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_investigacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_investigacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_investigacion']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_investigacion

    function ValidateField_tipo_incapacidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_incapacidad == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
    } // ValidateField_tipo_incapacidad

    function ValidateField_fecha_ini_incap(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_ini_incap']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_ini_incap']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_ini_incap']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_ini_incap']['date_sep']) ; 
          if (trim($this->fecha_ini_incap) != "")  
          { 
              if ($teste_validade->Data($this->fecha_ini_incap, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha de Inicio; " ; 
                  if (!isset($Campos_Erros['fecha_ini_incap']))
                  {
                      $Campos_Erros['fecha_ini_incap'] = array();
                  }
                  $Campos_Erros['fecha_ini_incap'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_ini_incap']) || !is_array($this->NM_ajax_info['errList']['fecha_ini_incap']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ini_incap'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ini_incap'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_ini_incap']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_ini_incap

    function ValidateField_fecha_fin_incap(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_fin_incap']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_fin_incap']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_fin_incap']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_fin_incap']['date_sep']) ; 
          if (trim($this->fecha_fin_incap) != "")  
          { 
              if ($teste_validade->Data($this->fecha_fin_incap, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Final; " ; 
                  if (!isset($Campos_Erros['fecha_fin_incap']))
                  {
                      $Campos_Erros['fecha_fin_incap'] = array();
                  }
                  $Campos_Erros['fecha_fin_incap'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_fin_incap']) || !is_array($this->NM_ajax_info['errList']['fecha_fin_incap']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fin_incap'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fin_incap'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_fin_incap']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_fecha_fin_incap

    function ValidateField_cod_cie(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_cie) > 10) 
          { 
              $Campos_Crit .= "Enfermedad Común (CIE) " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_cie']))
              {
                  $Campos_Erros['cod_cie'] = array();
              }
              $Campos_Erros['cod_cie'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_cie']) || !is_array($this->NM_ajax_info['errList']['cod_cie']))
              {
                  $this->NM_ajax_info['errList']['cod_cie'] = array();
              }
              $this->NM_ajax_info['errList']['cod_cie'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_cod_cie

    function ValidateField_desccie(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->desccie) > 100) 
          { 
              $Campos_Crit .= "Descripción " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['desccie']))
              {
                  $Campos_Erros['desccie'] = array();
              }
              $Campos_Erros['desccie'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['desccie']) || !is_array($this->NM_ajax_info['errList']['desccie']))
              {
                  $this->NM_ajax_info['errList']['desccie'] = array();
              }
              $this->NM_ajax_info['errList']['desccie'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_desccie

    function ValidateField_cod_furat(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_furat) > 10) 
          { 
              $Campos_Crit .= "Enfemedad Laboral (FURAT) " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_furat']))
              {
                  $Campos_Erros['cod_furat'] = array();
              }
              $Campos_Erros['cod_furat'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_furat']) || !is_array($this->NM_ajax_info['errList']['cod_furat']))
              {
                  $this->NM_ajax_info['errList']['cod_furat'] = array();
              }
              $this->NM_ajax_info['errList']['cod_furat'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_cod_furat

    function ValidateField_dias_perdidos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dias_perdidos == "")  
      { 
          $this->dias_perdidos = 0;
          $this->sc_force_zero[] = 'dias_perdidos';
      } 
      nm_limpa_numero($this->dias_perdidos, $this->field_config['dias_perdidos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dias_perdidos != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->dias_perdidos) > $iTestSize)  
              { 
                  $Campos_Crit .= "Dias Perdidos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dias_perdidos']))
                  {
                      $Campos_Erros['dias_perdidos'] = array();
                  }
                  $Campos_Erros['dias_perdidos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dias_perdidos']) || !is_array($this->NM_ajax_info['errList']['dias_perdidos']))
                  {
                      $this->NM_ajax_info['errList']['dias_perdidos'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_perdidos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dias_perdidos, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Dias Perdidos; " ; 
                  if (!isset($Campos_Erros['dias_perdidos']))
                  {
                      $Campos_Erros['dias_perdidos'] = array();
                  }
                  $Campos_Erros['dias_perdidos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dias_perdidos']) || !is_array($this->NM_ajax_info['errList']['dias_perdidos']))
                  {
                      $this->NM_ajax_info['errList']['dias_perdidos'] = array();
                  }
                  $this->NM_ajax_info['errList']['dias_perdidos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_dias_perdidos

    function ValidateField_costo_productivo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->costo_productivo == "")  
      { 
          $this->costo_productivo = 0;
          $this->sc_force_zero[] = 'costo_productivo';
      } 
      if (!empty($this->field_config['costo_productivo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp'], $this->field_config['costo_productivo']['symbol_mon']); 
          nm_limpa_valor($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp']) ; 
          if ('.' == substr($this->costo_productivo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->costo_productivo, 1)))
              {
                  $this->costo_productivo = '';
              }
              else
              {
                  $this->costo_productivo = '0' . $this->costo_productivo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->costo_productivo != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->costo_productivo) > $iTestSize)  
              { 
                  $Campos_Crit .= "Costo Productivo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['costo_productivo']))
                  {
                      $Campos_Erros['costo_productivo'] = array();
                  }
                  $Campos_Erros['costo_productivo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['costo_productivo']) || !is_array($this->NM_ajax_info['errList']['costo_productivo']))
                  {
                      $this->NM_ajax_info['errList']['costo_productivo'] = array();
                  }
                  $this->NM_ajax_info['errList']['costo_productivo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->costo_productivo, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Costo Productivo; " ; 
                  if (!isset($Campos_Erros['costo_productivo']))
                  {
                      $Campos_Erros['costo_productivo'] = array();
                  }
                  $Campos_Erros['costo_productivo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['costo_productivo']) || !is_array($this->NM_ajax_info['errList']['costo_productivo']))
                  {
                      $this->NM_ajax_info['errList']['costo_productivo'] = array();
                  }
                  $this->NM_ajax_info['errList']['costo_productivo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_costo_productivo

    function ValidateField_costo_gastos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->costo_gastos == "")  
      { 
          $this->costo_gastos = 0;
          $this->sc_force_zero[] = 'costo_gastos';
      } 
      if (!empty($this->field_config['costo_gastos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp'], $this->field_config['costo_gastos']['symbol_mon']); 
          nm_limpa_valor($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp']) ; 
          if ('.' == substr($this->costo_gastos, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->costo_gastos, 1)))
              {
                  $this->costo_gastos = '';
              }
              else
              {
                  $this->costo_gastos = '0' . $this->costo_gastos;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->costo_gastos != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->costo_gastos) > $iTestSize)  
              { 
                  $Campos_Crit .= "Costo Gastos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['costo_gastos']))
                  {
                      $Campos_Erros['costo_gastos'] = array();
                  }
                  $Campos_Erros['costo_gastos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['costo_gastos']) || !is_array($this->NM_ajax_info['errList']['costo_gastos']))
                  {
                      $this->NM_ajax_info['errList']['costo_gastos'] = array();
                  }
                  $this->NM_ajax_info['errList']['costo_gastos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->costo_gastos, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Costo Gastos; " ; 
                  if (!isset($Campos_Erros['costo_gastos']))
                  {
                      $Campos_Erros['costo_gastos'] = array();
                  }
                  $Campos_Erros['costo_gastos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['costo_gastos']) || !is_array($this->NM_ajax_info['errList']['costo_gastos']))
                  {
                      $this->NM_ajax_info['errList']['costo_gastos'] = array();
                  }
                  $this->NM_ajax_info['errList']['costo_gastos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_costo_gastos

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
    $this->nmgp_dados_form['id_accidente'] = $this->id_accidente;
    $this->nmgp_dados_form['id_trabajador'] = $this->id_trabajador;
    $this->nmgp_dados_form['parteafectada'] = $this->parteafectada;
    $this->nmgp_dados_form['descripcion'] = $this->descripcion;
    $this->nmgp_dados_form['descripcion_test'] = $this->descripcion_test;
    $this->nmgp_dados_form['observaciones'] = $this->observaciones;
    $this->nmgp_dados_form['factores_personales'] = $this->factores_personales;
    $this->nmgp_dados_form['comentarios1'] = $this->comentarios1;
    $this->nmgp_dados_form['factores_trabajo'] = $this->factores_trabajo;
    $this->nmgp_dados_form['comentarios2'] = $this->comentarios2;
    $this->nmgp_dados_form['actos_inseguros'] = $this->actos_inseguros;
    $this->nmgp_dados_form['comentarios3'] = $this->comentarios3;
    $this->nmgp_dados_form['condicion_insegura'] = $this->condicion_insegura;
    $this->nmgp_dados_form['comentarios4'] = $this->comentarios4;
    $this->nmgp_dados_form['equipo'] = $this->equipo;
    $this->nmgp_dados_form['depto_investigacion'] = $this->depto_investigacion;
    $this->nmgp_dados_form['muni_investigacion'] = $this->muni_investigacion;
    $this->nmgp_dados_form['fecha_investigacion'] = (strlen(trim($this->fecha_investigacion)) > 19) ? str_replace(".", ":", $this->fecha_investigacion) : trim($this->fecha_investigacion);
    $this->nmgp_dados_form['tipo_incapacidad'] = $this->tipo_incapacidad;
    $this->nmgp_dados_form['fecha_ini_incap'] = (strlen(trim($this->fecha_ini_incap)) > 19) ? str_replace(".", ":", $this->fecha_ini_incap) : trim($this->fecha_ini_incap);
    $this->nmgp_dados_form['fecha_fin_incap'] = (strlen(trim($this->fecha_fin_incap)) > 19) ? str_replace(".", ":", $this->fecha_fin_incap) : trim($this->fecha_fin_incap);
    $this->nmgp_dados_form['cod_cie'] = $this->cod_cie;
    $this->nmgp_dados_form['desccie'] = $this->desccie;
    $this->nmgp_dados_form['cod_furat'] = $this->cod_furat;
    $this->nmgp_dados_form['dias_perdidos'] = $this->dias_perdidos;
    $this->nmgp_dados_form['costo_productivo'] = $this->costo_productivo;
    $this->nmgp_dados_form['costo_gastos'] = $this->costo_gastos;
    $this->nmgp_dados_form['ciudad'] = $this->ciudad;
    $this->nmgp_dados_form['depto'] = $this->depto;
    $this->nmgp_dados_form['proyecto'] = $this->proyecto;
    $this->nmgp_dados_form['factor_riesgo'] = $this->factor_riesgo;
    $this->nmgp_dados_form['fecha_accidente'] = (strlen(trim($this->fecha_accidente)) > 19) ? str_replace(".", ":", $this->fecha_accidente) : trim($this->fecha_accidente);
    $this->nmgp_dados_form['hora_accidente'] = (strlen(trim($this->hora_accidente)) > 19) ? str_replace(".", ":", $this->hora_accidente) : trim($this->hora_accidente);
    $this->nmgp_dados_form['grupohorario'] = $this->grupohorario;
    $this->nmgp_dados_form['fecha_analisis'] = (strlen(trim($this->fecha_analisis)) > 19) ? str_replace(".", ":", $this->fecha_analisis) : trim($this->fecha_analisis);
    $this->nmgp_dados_form['accion'] = $this->accion;
    $this->nmgp_dados_form['fecha_accion'] = (strlen(trim($this->fecha_accion)) > 19) ? str_replace(".", ":", $this->fecha_accion) : trim($this->fecha_accion);
    $this->nmgp_dados_form['responsable'] = $this->responsable;
    $this->nmgp_dados_form['fecha_limite'] = (strlen(trim($this->fecha_limite)) > 19) ? str_replace(".", ":", $this->fecha_limite) : trim($this->fecha_limite);
    $this->nmgp_dados_form['eficacia_accion'] = $this->eficacia_accion;
    $this->nmgp_dados_form['fecha_resumen'] = (strlen(trim($this->fecha_resumen)) > 19) ? str_replace(".", ":", $this->fecha_resumen) : trim($this->fecha_resumen);
    $this->nmgp_dados_form['investigador'] = $this->investigador;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->id_accidente, $this->field_config['id_accidente']['symbol_grp']) ; 
      nm_limpa_numero($this->id_trabajador, $this->field_config['id_trabajador']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_sep']) ; 
      nm_limpa_data($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_sep']) ; 
      nm_limpa_data($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_sep']) ; 
      nm_limpa_numero($this->dias_perdidos, $this->field_config['dias_perdidos']['symbol_grp']) ; 
      if (!empty($this->field_config['costo_productivo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp'], $this->field_config['costo_productivo']['symbol_mon']);
         nm_limpa_valor($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp']);
      }
      if (!empty($this->field_config['costo_gastos']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp'], $this->field_config['costo_gastos']['symbol_mon']);
         nm_limpa_valor($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp']);
      }
      nm_limpa_numero($this->ciudad, $this->field_config['ciudad']['symbol_grp']) ; 
      nm_limpa_numero($this->depto, $this->field_config['depto']['symbol_grp']) ; 
      nm_limpa_numero($this->proyecto, $this->field_config['proyecto']['symbol_grp']) ; 
      nm_limpa_numero($this->factor_riesgo, $this->field_config['factor_riesgo']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_accidente, $this->field_config['fecha_accidente']['date_sep']) ; 
      nm_limpa_hora($this->fecha_accidente_hora, $this->field_config['fecha_accidente']['time_sep']) ; 
      nm_limpa_hora($this->hora_accidente, $this->field_config['hora_accidente']['time_sep']) ; 
      nm_limpa_numero($this->grupohorario, $this->field_config['grupohorario']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_analisis, $this->field_config['fecha_analisis']['date_sep']) ; 
      nm_limpa_data($this->fecha_accion, $this->field_config['fecha_accion']['date_sep']) ; 
      nm_limpa_numero($this->responsable, $this->field_config['responsable']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_limite, $this->field_config['fecha_limite']['date_sep']) ; 
      nm_limpa_numero($this->eficacia_accion, $this->field_config['eficacia_accion']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_resumen, $this->field_config['fecha_resumen']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_accidente")
      {
          nm_limpa_numero($this->id_accidente, $this->field_config['id_accidente']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_trabajador")
      {
          nm_limpa_numero($this->id_trabajador, $this->field_config['id_trabajador']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dias_perdidos")
      {
          nm_limpa_numero($this->dias_perdidos, $this->field_config['dias_perdidos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "costo_productivo")
      {
          if (!empty($this->field_config['costo_productivo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp'], $this->field_config['costo_productivo']['symbol_mon']);
             nm_limpa_valor($this->costo_productivo, $this->field_config['costo_productivo']['symbol_dec'], $this->field_config['costo_productivo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "costo_gastos")
      {
          if (!empty($this->field_config['costo_gastos']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp'], $this->field_config['costo_gastos']['symbol_mon']);
             nm_limpa_valor($this->costo_gastos, $this->field_config['costo_gastos']['symbol_dec'], $this->field_config['costo_gastos']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "ciudad")
      {
          nm_limpa_numero($this->ciudad, $this->field_config['ciudad']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "depto")
      {
          nm_limpa_numero($this->depto, $this->field_config['depto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "proyecto")
      {
          nm_limpa_numero($this->proyecto, $this->field_config['proyecto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "factor_riesgo")
      {
          nm_limpa_numero($this->factor_riesgo, $this->field_config['factor_riesgo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "grupohorario")
      {
          nm_limpa_numero($this->grupohorario, $this->field_config['grupohorario']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "responsable")
      {
          nm_limpa_numero($this->responsable, $this->field_config['responsable']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "eficacia_accion")
      {
          nm_limpa_numero($this->eficacia_accion, $this->field_config['eficacia_accion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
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
      if ('' !== $this->id_accidente || (!empty($format_fields) && isset($format_fields['id_accidente'])))
      {
          nmgp_Form_Num_Val($this->id_accidente, $this->field_config['id_accidente']['symbol_grp'], $this->field_config['id_accidente']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_accidente']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_trabajador || (!empty($format_fields) && isset($format_fields['id_trabajador'])))
      {
          nmgp_Form_Num_Val($this->id_trabajador, $this->field_config['id_trabajador']['symbol_grp'], $this->field_config['id_trabajador']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_trabajador']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_investigacion) && 'null' != $this->fecha_investigacion) || (!empty($format_fields) && isset($format_fields['fecha_investigacion'])))
      {
          nm_volta_data($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_format'], $this->field_config['fecha_investigacion']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_investigacion || '' == $this->fecha_investigacion)
      {
          $this->fecha_investigacion = '';
      }
      if ((!empty($this->fecha_ini_incap) && 'null' != $this->fecha_ini_incap) || (!empty($format_fields) && isset($format_fields['fecha_ini_incap'])))
      {
          nm_volta_data($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_format'], $this->field_config['fecha_ini_incap']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_ini_incap || '' == $this->fecha_ini_incap)
      {
          $this->fecha_ini_incap = '';
      }
      if ((!empty($this->fecha_fin_incap) && 'null' != $this->fecha_fin_incap) || (!empty($format_fields) && isset($format_fields['fecha_fin_incap'])))
      {
          nm_volta_data($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_format'], $this->field_config['fecha_fin_incap']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_fin_incap || '' == $this->fecha_fin_incap)
      {
          $this->fecha_fin_incap = '';
      }
      if ('' !== $this->dias_perdidos || (!empty($format_fields) && isset($format_fields['dias_perdidos'])))
      {
          nmgp_Form_Num_Val($this->dias_perdidos, $this->field_config['dias_perdidos']['symbol_grp'], $this->field_config['dias_perdidos']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['dias_perdidos']['symbol_fmt']) ; 
      }
      if ('' !== $this->costo_productivo || (!empty($format_fields) && isset($format_fields['costo_productivo'])))
      {
          nmgp_Form_Num_Val($this->costo_productivo, $this->field_config['costo_productivo']['symbol_grp'], $this->field_config['costo_productivo']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['costo_productivo']['symbol_fmt']) ; 
      }
      if ('' !== $this->costo_gastos || (!empty($format_fields) && isset($format_fields['costo_gastos'])))
      {
          nmgp_Form_Num_Val($this->costo_gastos, $this->field_config['costo_gastos']['symbol_grp'], $this->field_config['costo_gastos']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['costo_gastos']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_investigacion']['date_format'];
      if ($this->fecha_investigacion != "")  
      { 
          nm_conv_data($this->fecha_investigacion, $this->field_config['fecha_investigacion']['date_format']) ; 
          $this->fecha_investigacion_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_investigacion_hora = substr($this->fecha_investigacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_investigacion_hora = substr($this->fecha_investigacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_investigacion_hora = substr($this->fecha_investigacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_investigacion_hora = substr($this->fecha_investigacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_investigacion_hora = substr($this->fecha_investigacion_hora, 0, -4);
          }
      } 
      if ($this->fecha_investigacion == "" && $use_null)  
      { 
          $this->fecha_investigacion = "null" ; 
      } 
      $this->field_config['fecha_investigacion']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_ini_incap']['date_format'];
      if ($this->fecha_ini_incap != "")  
      { 
          nm_conv_data($this->fecha_ini_incap, $this->field_config['fecha_ini_incap']['date_format']) ; 
          $this->fecha_ini_incap_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_ini_incap_hora = substr($this->fecha_ini_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_ini_incap_hora = substr($this->fecha_ini_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_ini_incap_hora = substr($this->fecha_ini_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_ini_incap_hora = substr($this->fecha_ini_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_ini_incap_hora = substr($this->fecha_ini_incap_hora, 0, -4);
          }
      } 
      if ($this->fecha_ini_incap == "" && $use_null)  
      { 
          $this->fecha_ini_incap = "null" ; 
      } 
      $this->field_config['fecha_ini_incap']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_fin_incap']['date_format'];
      if ($this->fecha_fin_incap != "")  
      { 
          nm_conv_data($this->fecha_fin_incap, $this->field_config['fecha_fin_incap']['date_format']) ; 
          $this->fecha_fin_incap_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_fin_incap_hora = substr($this->fecha_fin_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_fin_incap_hora = substr($this->fecha_fin_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_fin_incap_hora = substr($this->fecha_fin_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_fin_incap_hora = substr($this->fecha_fin_incap_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_fin_incap_hora = substr($this->fecha_fin_incap_hora, 0, -4);
          }
      } 
      if ($this->fecha_fin_incap == "" && $use_null)  
      { 
          $this->fecha_fin_incap = "null" ; 
      } 
      $this->field_config['fecha_fin_incap']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_id_accidente();
          $this->ajax_return_values_id_trabajador();
          $this->ajax_return_values_parteafectada();
          $this->ajax_return_values_descripcion();
          $this->ajax_return_values_descripcion_test();
          $this->ajax_return_values_observaciones();
          $this->ajax_return_values_factores_personales();
          $this->ajax_return_values_comentarios1();
          $this->ajax_return_values_factores_trabajo();
          $this->ajax_return_values_comentarios2();
          $this->ajax_return_values_actos_inseguros();
          $this->ajax_return_values_comentarios3();
          $this->ajax_return_values_condicion_insegura();
          $this->ajax_return_values_comentarios4();
          $this->ajax_return_values_equipo();
          $this->ajax_return_values_depto_investigacion();
          $this->ajax_return_values_muni_investigacion();
          $this->ajax_return_values_fecha_investigacion();
          $this->ajax_return_values_tipo_incapacidad();
          $this->ajax_return_values_fecha_ini_incap();
          $this->ajax_return_values_fecha_fin_incap();
          $this->ajax_return_values_cod_cie();
          $this->ajax_return_values_desccie();
          $this->ajax_return_values_cod_furat();
          $this->ajax_return_values_dias_perdidos();
          $this->ajax_return_values_costo_productivo();
          $this->ajax_return_values_costo_gastos();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_accidente']['keyVal'] = analisis_accidentes_mob_pack_protect_string($this->nmgp_dados_form['id_accidente']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['foreign_key']['accidente'] = $this->nmgp_dados_form['id_accidente'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_filter'] = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_detal']  = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['foreign_key']['accidente'] = $this->nmgp_dados_form['id_accidente'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['where_filter'] = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['where_detal']  = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- id_accidente
   function ajax_return_values_id_accidente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_accidente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_accidente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_accidente'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id_trabajador
   function ajax_return_values_id_trabajador($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_trabajador", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_trabajador);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_trabajador'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- parteafectada
   function ajax_return_values_parteafectada($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("parteafectada", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->parteafectada);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['parteafectada'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- descripcion
   function ajax_return_values_descripcion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descripcion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descripcion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descripcion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- descripcion_test
   function ajax_return_values_descripcion_test($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descripcion_test", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descripcion_test);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descripcion_test'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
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

          //----- factores_personales
   function ajax_return_values_factores_personales($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factores_personales", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factores_personales);
              $aLookup = array();
              $this->_tmp_lookup_factores_personales = $this->factores_personales;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array(); 
}
$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('') => analisis_accidentes_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_factper, factoresper  FROM factores_personales  ORDER BY factoresper";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'][] = $rs->fields[0];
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
          $sSelComp = "name=\"factores_personales\"";
          if (isset($this->NM_ajax_info['select_html']['factores_personales']) && !empty($this->NM_ajax_info['select_html']['factores_personales']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['factores_personales'];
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

                  if ($this->factores_personales == $sValue)
                  {
                      $this->_tmp_lookup_factores_personales = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['factores_personales'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['factores_personales']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['factores_personales']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['factores_personales']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['factores_personales']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['factores_personales']['labList'] = $aLabel;
          }
   }

          //----- comentarios1
   function ajax_return_values_comentarios1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comentarios1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comentarios1);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comentarios1'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- factores_trabajo
   function ajax_return_values_factores_trabajo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factores_trabajo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factores_trabajo);
              $aLookup = array();
              $this->_tmp_lookup_factores_trabajo = $this->factores_trabajo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array(); 
}
$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('') => analisis_accidentes_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_facttra, factorestra  FROM factores_trabajo  ORDER BY factorestra";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"factores_trabajo\"";
          if (isset($this->NM_ajax_info['select_html']['factores_trabajo']) && !empty($this->NM_ajax_info['select_html']['factores_trabajo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['factores_trabajo'];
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

                  if ($this->factores_trabajo == $sValue)
                  {
                      $this->_tmp_lookup_factores_trabajo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['factores_trabajo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['factores_trabajo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['factores_trabajo']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['factores_trabajo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['factores_trabajo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['factores_trabajo']['labList'] = $aLabel;
          }
   }

          //----- comentarios2
   function ajax_return_values_comentarios2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comentarios2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comentarios2);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comentarios2'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- actos_inseguros
   function ajax_return_values_actos_inseguros($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("actos_inseguros", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->actos_inseguros);
              $aLookup = array();
              $this->_tmp_lookup_actos_inseguros = $this->actos_inseguros;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array(); 
}
$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('') => analisis_accidentes_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_actoinseg, actoinseg  FROM acto_inseguro  ORDER BY actoinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'][] = $rs->fields[0];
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
          $sSelComp = "name=\"actos_inseguros\"";
          if (isset($this->NM_ajax_info['select_html']['actos_inseguros']) && !empty($this->NM_ajax_info['select_html']['actos_inseguros']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['actos_inseguros'];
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

                  if ($this->actos_inseguros == $sValue)
                  {
                      $this->_tmp_lookup_actos_inseguros = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['actos_inseguros'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['actos_inseguros']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['actos_inseguros']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['actos_inseguros']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['actos_inseguros']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['actos_inseguros']['labList'] = $aLabel;
          }
   }

          //----- comentarios3
   function ajax_return_values_comentarios3($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comentarios3", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comentarios3);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comentarios3'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- condicion_insegura
   function ajax_return_values_condicion_insegura($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("condicion_insegura", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->condicion_insegura);
              $aLookup = array();
              $this->_tmp_lookup_condicion_insegura = $this->condicion_insegura;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_condinseg, condinseg  FROM condicion_inseg  ORDER BY condinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'][] = $rs->fields[0];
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
          $sSelComp = "name=\"condicion_insegura\"";
          if (isset($this->NM_ajax_info['select_html']['condicion_insegura']) && !empty($this->NM_ajax_info['select_html']['condicion_insegura']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['condicion_insegura'];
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

                  if ($this->condicion_insegura == $sValue)
                  {
                      $this->_tmp_lookup_condicion_insegura = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['condicion_insegura'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['condicion_insegura']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['condicion_insegura']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['condicion_insegura']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['condicion_insegura']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['condicion_insegura']['labList'] = $aLabel;
          }
   }

          //----- comentarios4
   function ajax_return_values_comentarios4($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comentarios4", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->comentarios4);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['comentarios4'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- equipo
   function ajax_return_values_equipo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("equipo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->equipo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['equipo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- depto_investigacion
   function ajax_return_values_depto_investigacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("depto_investigacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->depto_investigacion);
              $aLookup = array();
              $this->_tmp_lookup_depto_investigacion = $this->depto_investigacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array(); 
}
$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('') => analisis_accidentes_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"depto_investigacion\"";
          if (isset($this->NM_ajax_info['select_html']['depto_investigacion']) && !empty($this->NM_ajax_info['select_html']['depto_investigacion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['depto_investigacion'];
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

                  if ($this->depto_investigacion == $sValue)
                  {
                      $this->_tmp_lookup_depto_investigacion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['depto_investigacion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['depto_investigacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['depto_investigacion']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['depto_investigacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['depto_investigacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['depto_investigacion']['labList'] = $aLabel;
          }
   }

          //----- muni_investigacion
   function ajax_return_values_muni_investigacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("muni_investigacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->muni_investigacion);
              $aLookup = array();
              $this->_tmp_lookup_muni_investigacion = $this->muni_investigacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array(); 
}
if ($this->depto_investigacion != "")
{ 
   $this->nm_clear_val("depto_investigacion");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio  WHERE iddepartamento = $this->depto_investigacion ORDER BY nombremunicipio";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => analisis_accidentes_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"muni_investigacion\"";
          if (isset($this->NM_ajax_info['select_html']['muni_investigacion']) && !empty($this->NM_ajax_info['select_html']['muni_investigacion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['muni_investigacion'];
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

                  if ($this->muni_investigacion == $sValue)
                  {
                      $this->_tmp_lookup_muni_investigacion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['muni_investigacion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['muni_investigacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['muni_investigacion']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['muni_investigacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['muni_investigacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['muni_investigacion']['labList'] = $aLabel;
          }
   }

          //----- fecha_investigacion
   function ajax_return_values_fecha_investigacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_investigacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_investigacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_investigacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_incapacidad
   function ajax_return_values_tipo_incapacidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_incapacidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_incapacidad);
              $aLookup = array();
              $this->_tmp_lookup_tipo_incapacidad = $this->tipo_incapacidad;

$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('1') => analisis_accidentes_mob_pack_protect_string("Enfermedad Común"));
$aLookup[] = array(analisis_accidentes_mob_pack_protect_string('2') => analisis_accidentes_mob_pack_protect_string("Enfermedad Laboral"));
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_tipo_incapacidad'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_tipo_incapacidad'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_incapacidad\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_incapacidad']) && !empty($this->NM_ajax_info['select_html']['tipo_incapacidad']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_incapacidad'];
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

                  if ($this->tipo_incapacidad == $sValue)
                  {
                      $this->_tmp_lookup_tipo_incapacidad = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_incapacidad'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_incapacidad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_incapacidad']['valList'][$i] = analisis_accidentes_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_incapacidad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_incapacidad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_incapacidad']['labList'] = $aLabel;
          }
   }

          //----- fecha_ini_incap
   function ajax_return_values_fecha_ini_incap($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_ini_incap", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_ini_incap);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_ini_incap'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_fin_incap
   function ajax_return_values_fecha_fin_incap($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_fin_incap", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_fin_incap);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_fin_incap'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cod_cie
   function ajax_return_values_cod_cie($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_cie", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_cie);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_cie'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- desccie
   function ajax_return_values_desccie($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("desccie", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->desccie);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['desccie'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cod_furat
   function ajax_return_values_cod_furat($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_furat", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_furat);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_furat'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- dias_perdidos
   function ajax_return_values_dias_perdidos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dias_perdidos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dias_perdidos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dias_perdidos'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- costo_productivo
   function ajax_return_values_costo_productivo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("costo_productivo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->costo_productivo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['costo_productivo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- costo_gastos
   function ajax_return_values_costo_gastos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("costo_gastos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->costo_gastos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['costo_gastos'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['upload_dir'][$fieldName][] = $newName;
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
       $this->NM_ajax_info['btnVars']['var_btn_plan_var_accidente'] = $this->form_encode_input($this->nmgp_dados_form['id_accidente']);
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_cod_cie = $this->cod_cie;
    $original_cod_furat = $this->cod_furat;
    $original_desccie = $this->desccie;
}
             $this->nmgp_cmp_hidden["cod_furat"] = "off"; $this->NM_ajax_info['fieldDisplay']['cod_furat'] = 'off';
$this->nmgp_cmp_hidden["cod_cie"] = "off"; $this->NM_ajax_info['fieldDisplay']['cod_cie'] = 'off';	
$this->nmgp_cmp_hidden["desccie"] = "off"; $this->NM_ajax_info['fieldDisplay']['desccie'] = 'off';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_cod_cie != $this->cod_cie || (isset($bFlagRead_cod_cie) && $bFlagRead_cod_cie)))
    {
        $this->ajax_return_values_cod_cie(true);
    }
    if (($original_cod_furat != $this->cod_furat || (isset($bFlagRead_cod_furat) && $bFlagRead_cod_furat)))
    {
        $this->ajax_return_values_cod_furat(true);
    }
    if (($original_desccie != $this->desccie || (isset($bFlagRead_desccie) && $bFlagRead_desccie)))
    {
        $this->ajax_return_values_desccie(true);
    }
}
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off'; 
      }
      if (empty($this->fecha_accidente))
      {
          $this->fecha_accidente_hora = $this->fecha_accidente;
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
      $this->costo_productivo = str_replace($sc_parm1, $sc_parm2, $this->costo_productivo); 
      $this->costo_gastos = str_replace($sc_parm1, $sc_parm2, $this->costo_gastos); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->costo_productivo = "'" . $this->costo_productivo . "'";
      $this->costo_gastos = "'" . $this->costo_gastos . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->costo_productivo = str_replace("'", "", $this->costo_productivo); 
      $this->costo_gastos = str_replace("'", "", $this->costo_gastos); 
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
    if ("incluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             

$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['id_accidente'] = $this->id_accidente;
      $NM_val_form['id_trabajador'] = $this->id_trabajador;
      $NM_val_form['parteafectada'] = $this->parteafectada;
      $NM_val_form['descripcion'] = $this->descripcion;
      $NM_val_form['descripcion_test'] = $this->descripcion_test;
      $NM_val_form['observaciones'] = $this->observaciones;
      $NM_val_form['factores_personales'] = $this->factores_personales;
      $NM_val_form['comentarios1'] = $this->comentarios1;
      $NM_val_form['factores_trabajo'] = $this->factores_trabajo;
      $NM_val_form['comentarios2'] = $this->comentarios2;
      $NM_val_form['actos_inseguros'] = $this->actos_inseguros;
      $NM_val_form['comentarios3'] = $this->comentarios3;
      $NM_val_form['condicion_insegura'] = $this->condicion_insegura;
      $NM_val_form['comentarios4'] = $this->comentarios4;
      $NM_val_form['equipo'] = $this->equipo;
      $NM_val_form['depto_investigacion'] = $this->depto_investigacion;
      $NM_val_form['muni_investigacion'] = $this->muni_investigacion;
      $NM_val_form['fecha_investigacion'] = $this->fecha_investigacion;
      $NM_val_form['tipo_incapacidad'] = $this->tipo_incapacidad;
      $NM_val_form['fecha_ini_incap'] = $this->fecha_ini_incap;
      $NM_val_form['fecha_fin_incap'] = $this->fecha_fin_incap;
      $NM_val_form['cod_cie'] = $this->cod_cie;
      $NM_val_form['desccie'] = $this->desccie;
      $NM_val_form['cod_furat'] = $this->cod_furat;
      $NM_val_form['dias_perdidos'] = $this->dias_perdidos;
      $NM_val_form['costo_productivo'] = $this->costo_productivo;
      $NM_val_form['costo_gastos'] = $this->costo_gastos;
      $NM_val_form['ciudad'] = $this->ciudad;
      $NM_val_form['depto'] = $this->depto;
      $NM_val_form['proyecto'] = $this->proyecto;
      $NM_val_form['factor_riesgo'] = $this->factor_riesgo;
      $NM_val_form['fecha_accidente'] = $this->fecha_accidente;
      $NM_val_form['hora_accidente'] = $this->hora_accidente;
      $NM_val_form['grupohorario'] = $this->grupohorario;
      $NM_val_form['fecha_analisis'] = $this->fecha_analisis;
      $NM_val_form['accion'] = $this->accion;
      $NM_val_form['fecha_accion'] = $this->fecha_accion;
      $NM_val_form['responsable'] = $this->responsable;
      $NM_val_form['fecha_limite'] = $this->fecha_limite;
      $NM_val_form['eficacia_accion'] = $this->eficacia_accion;
      $NM_val_form['fecha_resumen'] = $this->fecha_resumen;
      $NM_val_form['investigador'] = $this->investigador;
      $NM_val_form['estado'] = $this->estado;
      if ($this->id_accidente == "")  
      { 
          $this->id_accidente = 0;
      } 
      if ($this->id_trabajador == "")  
      { 
          $this->id_trabajador = 0;
          $this->sc_force_zero[] = 'id_trabajador';
      } 
      if ($this->ciudad == "")  
      { 
          $this->ciudad = 0;
          $this->sc_force_zero[] = 'ciudad';
      } 
      if ($this->depto == "")  
      { 
          $this->depto = 0;
          $this->sc_force_zero[] = 'depto';
      } 
      if ($this->proyecto == "")  
      { 
          $this->proyecto = 0;
          $this->sc_force_zero[] = 'proyecto';
      } 
      if ($this->factor_riesgo == "")  
      { 
          $this->factor_riesgo = 0;
          $this->sc_force_zero[] = 'factor_riesgo';
      } 
      if ($this->grupohorario == "")  
      { 
          $this->grupohorario = 0;
          $this->sc_force_zero[] = 'grupohorario';
      } 
      if ($this->responsable == "")  
      { 
          $this->responsable = 0;
          $this->sc_force_zero[] = 'responsable';
      } 
      if ($this->eficacia_accion == "")  
      { 
          $this->eficacia_accion = 0;
          $this->sc_force_zero[] = 'eficacia_accion';
      } 
      if ($this->factores_personales == "")  
      { 
          $this->factores_personales = 0;
          $this->sc_force_zero[] = 'factores_personales';
      } 
      if ($this->factores_trabajo == "")  
      { 
          $this->factores_trabajo = 0;
          $this->sc_force_zero[] = 'factores_trabajo';
      } 
      if ($this->actos_inseguros == "")  
      { 
          $this->actos_inseguros = 0;
          $this->sc_force_zero[] = 'actos_inseguros';
      } 
      if ($this->condicion_insegura == "")  
      { 
          $this->condicion_insegura = 0;
          $this->sc_force_zero[] = 'condicion_insegura';
      } 
      if ($this->depto_investigacion == "")  
      { 
          $this->depto_investigacion = 0;
          $this->sc_force_zero[] = 'depto_investigacion';
      } 
      if ($this->muni_investigacion == "")  
      { 
          $this->muni_investigacion = 0;
          $this->sc_force_zero[] = 'muni_investigacion';
      } 
      if ($this->tipo_incapacidad == "")  
      { 
          $this->tipo_incapacidad = 0;
          $this->sc_force_zero[] = 'tipo_incapacidad';
      } 
      if ($this->dias_perdidos == "")  
      { 
          $this->dias_perdidos = 0;
          $this->sc_force_zero[] = 'dias_perdidos';
      } 
      if ($this->costo_productivo == "")  
      { 
          $this->costo_productivo = 0;
          $this->sc_force_zero[] = 'costo_productivo';
      } 
      if ($this->costo_gastos == "")  
      { 
          $this->costo_gastos = 0;
          $this->sc_force_zero[] = 'costo_gastos';
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_accidente == "")  
          { 
              $this->fecha_accidente = "null"; 
              $NM_val_null[] = "fecha_accidente";
          } 
          if ($this->hora_accidente == "")  
          { 
              $this->hora_accidente = "null"; 
              $NM_val_null[] = "hora_accidente";
          } 
          if ($this->fecha_analisis == "")  
          { 
              $this->fecha_analisis = "null"; 
              $NM_val_null[] = "fecha_analisis";
          } 
          $this->descripcion_before_qstr = $this->descripcion;
          $this->descripcion = substr($this->Db->qstr($this->descripcion), 1, -1); 
          if ($this->descripcion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion = "null"; 
              $NM_val_null[] = "descripcion";
          } 
          $this->descripcion_test_before_qstr = $this->descripcion_test;
          $this->descripcion_test = substr($this->Db->qstr($this->descripcion_test), 1, -1); 
          if ($this->descripcion_test == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion_test = "null"; 
              $NM_val_null[] = "descripcion_test";
          } 
          $this->observaciones_before_qstr = $this->observaciones;
          $this->observaciones = substr($this->Db->qstr($this->observaciones), 1, -1); 
          if ($this->observaciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observaciones = "null"; 
              $NM_val_null[] = "observaciones";
          } 
          $this->accion_before_qstr = $this->accion;
          $this->accion = substr($this->Db->qstr($this->accion), 1, -1); 
          if ($this->accion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->accion = "null"; 
              $NM_val_null[] = "accion";
          } 
          if ($this->fecha_accion == "")  
          { 
              $this->fecha_accion = "null"; 
              $NM_val_null[] = "fecha_accion";
          } 
          if ($this->fecha_limite == "")  
          { 
              $this->fecha_limite = "null"; 
              $NM_val_null[] = "fecha_limite";
          } 
          if ($this->fecha_resumen == "")  
          { 
              $this->fecha_resumen = "null"; 
              $NM_val_null[] = "fecha_resumen";
          } 
          $this->comentarios1_before_qstr = $this->comentarios1;
          $this->comentarios1 = substr($this->Db->qstr($this->comentarios1), 1, -1); 
          if ($this->comentarios1 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios1 = "null"; 
              $NM_val_null[] = "comentarios1";
          } 
          $this->comentarios2_before_qstr = $this->comentarios2;
          $this->comentarios2 = substr($this->Db->qstr($this->comentarios2), 1, -1); 
          if ($this->comentarios2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios2 = "null"; 
              $NM_val_null[] = "comentarios2";
          } 
          $this->comentarios3_before_qstr = $this->comentarios3;
          $this->comentarios3 = substr($this->Db->qstr($this->comentarios3), 1, -1); 
          if ($this->comentarios3 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios3 = "null"; 
              $NM_val_null[] = "comentarios3";
          } 
          $this->comentarios4_before_qstr = $this->comentarios4;
          $this->comentarios4 = substr($this->Db->qstr($this->comentarios4), 1, -1); 
          if ($this->comentarios4 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->comentarios4 = "null"; 
              $NM_val_null[] = "comentarios4";
          } 
          $this->investigador_before_qstr = $this->investigador;
          $this->investigador = substr($this->Db->qstr($this->investigador), 1, -1); 
          if ($this->investigador == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->investigador = "null"; 
              $NM_val_null[] = "investigador";
          } 
          if ($this->fecha_investigacion == "")  
          { 
              $this->fecha_investigacion = "null"; 
              $NM_val_null[] = "fecha_investigacion";
          } 
          if ($this->fecha_ini_incap == "")  
          { 
              $this->fecha_ini_incap = "null"; 
              $NM_val_null[] = "fecha_ini_incap";
          } 
          if ($this->fecha_fin_incap == "")  
          { 
              $this->fecha_fin_incap = "null"; 
              $NM_val_null[] = "fecha_fin_incap";
          } 
          $this->cod_cie_before_qstr = $this->cod_cie;
          $this->cod_cie = substr($this->Db->qstr($this->cod_cie), 1, -1); 
          if ($this->cod_cie == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod_cie = "null"; 
              $NM_val_null[] = "cod_cie";
          } 
          $this->cod_furat_before_qstr = $this->cod_furat;
          $this->cod_furat = substr($this->Db->qstr($this->cod_furat), 1, -1); 
          if ($this->cod_furat == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod_furat = "null"; 
              $NM_val_null[] = "cod_furat";
          } 
          $this->equipo_before_qstr = $this->equipo;
          $this->equipo = substr($this->Db->qstr($this->equipo), 1, -1); 
          if ($this->equipo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->equipo = "null"; 
              $NM_val_null[] = "equipo";
          } 
          $this->parteafectada_before_qstr = $this->parteafectada;
          $this->parteafectada = substr($this->Db->qstr($this->parteafectada), 1, -1); 
          if ($this->parteafectada == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parteafectada = "null"; 
              $NM_val_null[] = "parteafectada";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 analisis_accidentes_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = #$this->fecha_investigacion#, depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = #$this->fecha_ini_incap#, fecha_fin_incap = #$this->fecha_fin_incap#, cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", fecha_fin_incap = " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", fecha_fin_incap = " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = EXTEND('$this->fecha_investigacion', YEAR TO DAY), depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = EXTEND('$this->fecha_ini_incap', YEAR TO DAY), fecha_fin_incap = EXTEND('$this->fecha_fin_incap', YEAR TO DAY), cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", fecha_fin_incap = " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", fecha_fin_incap = " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_trabajador = $this->id_trabajador, descripcion = '$this->descripcion', descripcion_test = '$this->descripcion_test', observaciones = '$this->observaciones', factores_personales = $this->factores_personales, comentarios1 = '$this->comentarios1', factores_trabajo = $this->factores_trabajo, comentarios2 = '$this->comentarios2', actos_inseguros = $this->actos_inseguros, comentarios3 = '$this->comentarios3', condicion_insegura = $this->condicion_insegura, comentarios4 = '$this->comentarios4', fecha_investigacion = " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", depto_investigacion = $this->depto_investigacion, muni_investigacion = $this->muni_investigacion, tipo_incapacidad = $this->tipo_incapacidad, fecha_ini_incap = " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", fecha_fin_incap = " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", cod_cie = '$this->cod_cie', dias_perdidos = $this->dias_perdidos, cod_furat = '$this->cod_furat', costo_productivo = $this->costo_productivo, costo_gastos = $this->costo_gastos";  
              } 
              if (isset($NM_val_form['ciudad']) && $NM_val_form['ciudad'] != $this->nmgp_dados_select['ciudad']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " ciudad = $this->ciudad"; 
                  $comando_oracle        .= " ciudad = $this->ciudad"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['depto']) && $NM_val_form['depto'] != $this->nmgp_dados_select['depto']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " depto = $this->depto"; 
                  $comando_oracle        .= " depto = $this->depto"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['proyecto']) && $NM_val_form['proyecto'] != $this->nmgp_dados_select['proyecto']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " proyecto = $this->proyecto"; 
                  $comando_oracle        .= " proyecto = $this->proyecto"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['factor_riesgo']) && $NM_val_form['factor_riesgo'] != $this->nmgp_dados_select['factor_riesgo']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " factor_riesgo = $this->factor_riesgo"; 
                  $comando_oracle        .= " factor_riesgo = $this->factor_riesgo"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_accidente']) && $NM_val_form['fecha_accidente'] != $this->nmgp_dados_select['fecha_accidente']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_accidente = #$this->fecha_accidente#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_accidente = " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_accidente = EXTEND('" . $this->fecha_accidente . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_accidente = " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['hora_accidente']) && $NM_val_form['hora_accidente'] != $this->nmgp_dados_select['hora_accidente']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " hora_accidente = #$this->hora_accidente#"; 
                  } 
                  else 
                  { 
                      $comando        .= " hora_accidente = " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ""; 
                  } 
                  $comando_oracle        .= " hora_accidente = " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ""; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['grupohorario']) && $NM_val_form['grupohorario'] != $this->nmgp_dados_select['grupohorario']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " grupohorario = $this->grupohorario"; 
                  $comando_oracle        .= " grupohorario = $this->grupohorario"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_analisis']) && $NM_val_form['fecha_analisis'] != $this->nmgp_dados_select['fecha_analisis']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_analisis = #$this->fecha_analisis#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_analisis = " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_analisis = EXTEND('" . $this->fecha_analisis . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_analisis = " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['accion']) && $NM_val_form['accion'] != $this->nmgp_dados_select['accion']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " accion = '$this->accion'"; 
                  $comando_oracle        .= " accion = '$this->accion'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_accion']) && $NM_val_form['fecha_accion'] != $this->nmgp_dados_select['fecha_accion']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_accion = #$this->fecha_accion#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_accion = " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_accion = EXTEND('" . $this->fecha_accion . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_accion = " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['responsable']) && $NM_val_form['responsable'] != $this->nmgp_dados_select['responsable']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " responsable = $this->responsable"; 
                  $comando_oracle        .= " responsable = $this->responsable"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_limite']) && $NM_val_form['fecha_limite'] != $this->nmgp_dados_select['fecha_limite']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_limite = #$this->fecha_limite#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_limite = " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_limite = EXTEND('" . $this->fecha_limite . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_limite = " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['eficacia_accion']) && $NM_val_form['eficacia_accion'] != $this->nmgp_dados_select['eficacia_accion']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " eficacia_accion = $this->eficacia_accion"; 
                  $comando_oracle        .= " eficacia_accion = $this->eficacia_accion"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_resumen']) && $NM_val_form['fecha_resumen'] != $this->nmgp_dados_select['fecha_resumen']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha_resumen = #$this->fecha_resumen#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha_resumen = " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha_resumen = EXTEND('" . $this->fecha_resumen . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha_resumen = " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['investigador']) && $NM_val_form['investigador'] != $this->nmgp_dados_select['investigador']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " investigador = '$this->investigador'"; 
                  $comando_oracle        .= " investigador = '$this->investigador'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " estado = $this->estado"; 
                  $comando_oracle        .= " estado = $this->estado"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_accidente = $this->id_accidente ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_accidente = $this->id_accidente ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_accidente = $this->id_accidente ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_accidente = $this->id_accidente ";  
              }  
              else  
              {
                  $comando .= " WHERE id_accidente = $this->id_accidente ";  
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
                                  analisis_accidentes_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->descripcion = $this->descripcion_before_qstr;
          $this->descripcion_test = $this->descripcion_test_before_qstr;
          $this->observaciones = $this->observaciones_before_qstr;
          $this->accion = $this->accion_before_qstr;
          $this->comentarios1 = $this->comentarios1_before_qstr;
          $this->comentarios2 = $this->comentarios2_before_qstr;
          $this->comentarios3 = $this->comentarios3_before_qstr;
          $this->comentarios4 = $this->comentarios4_before_qstr;
          $this->investigador = $this->investigador_before_qstr;
          $this->cod_cie = $this->cod_cie_before_qstr;
          $this->cod_furat = $this->cod_furat_before_qstr;
          $this->equipo = $this->equipo_before_qstr;
          $this->parteafectada = $this->parteafectada_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_accidente'])) { $this->id_accidente = $NM_val_form['id_accidente']; }
              elseif (isset($this->id_accidente)) { $this->nm_limpa_alfa($this->id_accidente); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_trabajador'])) { $this->id_trabajador = $NM_val_form['id_trabajador']; }
              elseif (isset($this->id_trabajador)) { $this->nm_limpa_alfa($this->id_trabajador); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion'])) { $this->descripcion = $NM_val_form['descripcion']; }
              elseif (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion_test'])) { $this->descripcion_test = $NM_val_form['descripcion_test']; }
              elseif (isset($this->descripcion_test)) { $this->nm_limpa_alfa($this->descripcion_test); }
              if     (isset($NM_val_form) && isset($NM_val_form['observaciones'])) { $this->observaciones = $NM_val_form['observaciones']; }
              elseif (isset($this->observaciones)) { $this->nm_limpa_alfa($this->observaciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['factores_personales'])) { $this->factores_personales = $NM_val_form['factores_personales']; }
              elseif (isset($this->factores_personales)) { $this->nm_limpa_alfa($this->factores_personales); }
              if     (isset($NM_val_form) && isset($NM_val_form['comentarios1'])) { $this->comentarios1 = $NM_val_form['comentarios1']; }
              elseif (isset($this->comentarios1)) { $this->nm_limpa_alfa($this->comentarios1); }
              if     (isset($NM_val_form) && isset($NM_val_form['factores_trabajo'])) { $this->factores_trabajo = $NM_val_form['factores_trabajo']; }
              elseif (isset($this->factores_trabajo)) { $this->nm_limpa_alfa($this->factores_trabajo); }
              if     (isset($NM_val_form) && isset($NM_val_form['comentarios2'])) { $this->comentarios2 = $NM_val_form['comentarios2']; }
              elseif (isset($this->comentarios2)) { $this->nm_limpa_alfa($this->comentarios2); }
              if     (isset($NM_val_form) && isset($NM_val_form['actos_inseguros'])) { $this->actos_inseguros = $NM_val_form['actos_inseguros']; }
              elseif (isset($this->actos_inseguros)) { $this->nm_limpa_alfa($this->actos_inseguros); }
              if     (isset($NM_val_form) && isset($NM_val_form['comentarios3'])) { $this->comentarios3 = $NM_val_form['comentarios3']; }
              elseif (isset($this->comentarios3)) { $this->nm_limpa_alfa($this->comentarios3); }
              if     (isset($NM_val_form) && isset($NM_val_form['condicion_insegura'])) { $this->condicion_insegura = $NM_val_form['condicion_insegura']; }
              elseif (isset($this->condicion_insegura)) { $this->nm_limpa_alfa($this->condicion_insegura); }
              if     (isset($NM_val_form) && isset($NM_val_form['comentarios4'])) { $this->comentarios4 = $NM_val_form['comentarios4']; }
              elseif (isset($this->comentarios4)) { $this->nm_limpa_alfa($this->comentarios4); }
              if     (isset($NM_val_form) && isset($NM_val_form['depto_investigacion'])) { $this->depto_investigacion = $NM_val_form['depto_investigacion']; }
              elseif (isset($this->depto_investigacion)) { $this->nm_limpa_alfa($this->depto_investigacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['muni_investigacion'])) { $this->muni_investigacion = $NM_val_form['muni_investigacion']; }
              elseif (isset($this->muni_investigacion)) { $this->nm_limpa_alfa($this->muni_investigacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_incapacidad'])) { $this->tipo_incapacidad = $NM_val_form['tipo_incapacidad']; }
              elseif (isset($this->tipo_incapacidad)) { $this->nm_limpa_alfa($this->tipo_incapacidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_cie'])) { $this->cod_cie = $NM_val_form['cod_cie']; }
              elseif (isset($this->cod_cie)) { $this->nm_limpa_alfa($this->cod_cie); }
              if     (isset($NM_val_form) && isset($NM_val_form['dias_perdidos'])) { $this->dias_perdidos = $NM_val_form['dias_perdidos']; }
              elseif (isset($this->dias_perdidos)) { $this->nm_limpa_alfa($this->dias_perdidos); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_furat'])) { $this->cod_furat = $NM_val_form['cod_furat']; }
              elseif (isset($this->cod_furat)) { $this->nm_limpa_alfa($this->cod_furat); }
              if     (isset($NM_val_form) && isset($NM_val_form['costo_productivo'])) { $this->costo_productivo = $NM_val_form['costo_productivo']; }
              elseif (isset($this->costo_productivo)) { $this->nm_limpa_alfa($this->costo_productivo); }
              if     (isset($NM_val_form) && isset($NM_val_form['costo_gastos'])) { $this->costo_gastos = $NM_val_form['costo_gastos']; }
              elseif (isset($this->costo_gastos)) { $this->nm_limpa_alfa($this->costo_gastos); }
              if     (isset($NM_val_form) && isset($NM_val_form['equipo'])) { $this->equipo = $NM_val_form['equipo']; }
              elseif (isset($this->equipo)) { $this->nm_limpa_alfa($this->equipo); }
              if     (isset($NM_val_form) && isset($NM_val_form['parteafectada'])) { $this->parteafectada = $NM_val_form['parteafectada']; }
              elseif (isset($this->parteafectada)) { $this->nm_limpa_alfa($this->parteafectada); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_accidente', 'id_trabajador', 'parteafectada', 'descripcion', 'descripcion_test', 'observaciones', 'factores_personales', 'comentarios1', 'factores_trabajo', 'comentarios2', 'actos_inseguros', 'comentarios3', 'condicion_insegura', 'comentarios4', 'equipo', 'depto_investigacion', 'muni_investigacion', 'fecha_investigacion', 'tipo_incapacidad', 'fecha_ini_incap', 'fecha_fin_incap', 'cod_cie', 'desccie', 'cod_furat', 'dias_perdidos', 'costo_productivo', 'costo_gastos'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_accidente, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      analisis_accidentes_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES ($this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, #$this->fecha_accidente#, #$this->hora_accidente#, $this->grupohorario, #$this->fecha_analisis#, '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', #$this->fecha_accion#, $this->responsable, #$this->fecha_limite#, $this->eficacia_accion, #$this->fecha_resumen#, $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', #$this->fecha_investigacion#, $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, #$this->fecha_ini_incap#, #$this->fecha_fin_incap#, '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ", '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ", $this->responsable, " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->eficacia_accion, " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ", $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ", '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ", $this->responsable, " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->eficacia_accion, " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ", $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ", '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ", $this->responsable, " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->eficacia_accion, " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ", $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, EXTEND('$this->fecha_accidente', YEAR TO DAY), " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, EXTEND('$this->fecha_analisis', YEAR TO DAY), '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', EXTEND('$this->fecha_accion', YEAR TO DAY), $this->responsable, EXTEND('$this->fecha_limite', YEAR TO DAY), $this->eficacia_accion, EXTEND('$this->fecha_resumen', YEAR TO DAY), $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', EXTEND('$this->fecha_investigacion', YEAR TO DAY), $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, EXTEND('$this->fecha_ini_incap', YEAR TO DAY), EXTEND('$this->fecha_fin_incap', YEAR TO DAY), '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ", '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ", $this->responsable, " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->eficacia_accion, " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ", $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado) VALUES (" . $NM_seq_auto . "$this->id_trabajador, $this->ciudad, $this->depto, $this->proyecto, $this->factor_riesgo, " . $this->Ini->date_delim . $this->fecha_accidente . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_accidente . $this->Ini->date_delim1 . ", $this->grupohorario, " . $this->Ini->date_delim . $this->fecha_analisis . $this->Ini->date_delim1 . ", '$this->descripcion', '$this->descripcion_test', '$this->observaciones', '$this->accion', " . $this->Ini->date_delim . $this->fecha_accion . $this->Ini->date_delim1 . ", $this->responsable, " . $this->Ini->date_delim . $this->fecha_limite . $this->Ini->date_delim1 . ", $this->eficacia_accion, " . $this->Ini->date_delim . $this->fecha_resumen . $this->Ini->date_delim1 . ", $this->factores_personales, '$this->comentarios1', $this->factores_trabajo, '$this->comentarios2', $this->actos_inseguros, '$this->comentarios3', $this->condicion_insegura, '$this->comentarios4', '$this->investigador', " . $this->Ini->date_delim . $this->fecha_investigacion . $this->Ini->date_delim1 . ", $this->depto_investigacion, $this->muni_investigacion, $this->tipo_incapacidad, " . $this->Ini->date_delim . $this->fecha_ini_incap . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin_incap . $this->Ini->date_delim1 . ", '$this->cod_cie', $this->dias_perdidos, '$this->cod_furat', $this->costo_productivo, $this->costo_gastos, $this->estado)"; 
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
                              analisis_accidentes_mob_pack_ajax_response();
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
                          analisis_accidentes_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_accidente =  $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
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
                  $this->id_accidente = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['plan'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_accidente = substr($this->Db->qstr($this->id_accidente), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "accidente = " . $this->id_accidente . "";
              $this->form_equipo_investigador_mob->ini_controle();
              if ($this->form_equipo_investigador_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "accidente = " . $this->id_accidente . "";
              $this->form_parte_afectada_mob->ini_controle();
              if ($this->form_parte_afectada_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_accidente = $this->id_accidente "); 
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
                          analisis_accidentes_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             

$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['parms'] = "id_accidente?#?$this->id_accidente?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_accidente = substr($this->Db->qstr($this->id_accidente), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_accidente)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_accidente) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_analisis_accidentes_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] = $qt_geral_reg_analisis_accidentes_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_accidente))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_accidente < $this->id_accidente "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_accidente < $this->id_accidente "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_accidente < $this->id_accidente "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_accidente < $this->id_accidente "; 
              }
              else  
              {
                  $Key_Where = "id_accidente < $this->id_accidente "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_analisis_accidentes_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] > $qt_geral_reg_analisis_accidentes_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = $qt_geral_reg_analisis_accidentes_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = $qt_geral_reg_analisis_accidentes_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_accidente, id_trabajador, ciudad, depto, proyecto, factor_riesgo, str_replace (convert(char(10),fecha_accidente,102), '.', '-') + ' ' + convert(char(8),fecha_accidente,20), str_replace (convert(char(10),hora_accidente,102), '.', '-') + ' ' + convert(char(8),hora_accidente,20), grupohorario, str_replace (convert(char(10),fecha_analisis,102), '.', '-') + ' ' + convert(char(8),fecha_analisis,20), descripcion, descripcion_test, observaciones, accion, str_replace (convert(char(10),fecha_accion,102), '.', '-') + ' ' + convert(char(8),fecha_accion,20), responsable, str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20), eficacia_accion, str_replace (convert(char(10),fecha_resumen,102), '.', '-') + ' ' + convert(char(8),fecha_resumen,20), factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, str_replace (convert(char(10),fecha_investigacion,102), '.', '-') + ' ' + convert(char(8),fecha_investigacion,20), depto_investigacion, muni_investigacion, tipo_incapacidad, str_replace (convert(char(10),fecha_ini_incap,102), '.', '-') + ' ' + convert(char(8),fecha_ini_incap,20), str_replace (convert(char(10),fecha_fin_incap,102), '.', '-') + ' ' + convert(char(8),fecha_fin_incap,20), cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_accidente, id_trabajador, ciudad, depto, proyecto, factor_riesgo, convert(char(23),fecha_accidente,121), convert(char(23),hora_accidente,121), grupohorario, convert(char(23),fecha_analisis,121), descripcion, descripcion_test, observaciones, accion, convert(char(23),fecha_accion,121), responsable, convert(char(23),fecha_limite,121), eficacia_accion, convert(char(23),fecha_resumen,121), factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, convert(char(23),fecha_investigacion,121), depto_investigacion, muni_investigacion, tipo_incapacidad, convert(char(23),fecha_ini_incap,121), convert(char(23),fecha_fin_incap,121), cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_accidente, id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_accidente, id_trabajador, ciudad, depto, proyecto, factor_riesgo, EXTEND(fecha_accidente, YEAR TO DAY), hora_accidente, grupohorario, EXTEND(fecha_analisis, YEAR TO DAY), descripcion, descripcion_test, observaciones, accion, EXTEND(fecha_accion, YEAR TO DAY), responsable, EXTEND(fecha_limite, YEAR TO DAY), eficacia_accion, EXTEND(fecha_resumen, YEAR TO DAY), factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, EXTEND(fecha_investigacion, YEAR TO DAY), depto_investigacion, muni_investigacion, tipo_incapacidad, EXTEND(fecha_ini_incap, YEAR TO DAY), EXTEND(fecha_fin_incap, YEAR TO DAY), cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_accidente, id_trabajador, ciudad, depto, proyecto, factor_riesgo, fecha_accidente, hora_accidente, grupohorario, fecha_analisis, descripcion, descripcion_test, observaciones, accion, fecha_accion, responsable, fecha_limite, eficacia_accion, fecha_resumen, factores_personales, comentarios1, factores_trabajo, comentarios2, actos_inseguros, comentarios3, condicion_insegura, comentarios4, investigador, fecha_investigacion, depto_investigacion, muni_investigacion, tipo_incapacidad, fecha_ini_incap, fecha_fin_incap, cod_cie, dias_perdidos, cod_furat, costo_productivo, costo_gastos, estado from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_accidente = $this->id_accidente"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_accidente = $this->id_accidente"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_accidente = $this->id_accidente"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_accidente = $this->id_accidente"; 
              }  
              else  
              {
                  $aWhere[] = "id_accidente = $this->id_accidente"; 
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
          $sc_order_by = "id_accidente";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['plan'] = $this->nmgp_botoes['plan'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['plan'] = $this->nmgp_botoes['plan'] = "off";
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
              $this->id_accidente = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_accidente'] = $this->id_accidente;
              $this->id_trabajador = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_trabajador'] = $this->id_trabajador;
              $this->ciudad = $rs->fields[2] ; 
              $this->nmgp_dados_select['ciudad'] = $this->ciudad;
              $this->depto = $rs->fields[3] ; 
              $this->nmgp_dados_select['depto'] = $this->depto;
              $this->proyecto = $rs->fields[4] ; 
              $this->nmgp_dados_select['proyecto'] = $this->proyecto;
              $this->factor_riesgo = $rs->fields[5] ; 
              $this->nmgp_dados_select['factor_riesgo'] = $this->factor_riesgo;
              $this->fecha_accidente = $rs->fields[6] ; 
              $this->nmgp_dados_select['fecha_accidente'] = $this->fecha_accidente;
              $this->hora_accidente = $rs->fields[7] ; 
              $this->nmgp_dados_select['hora_accidente'] = $this->hora_accidente;
              $this->grupohorario = $rs->fields[8] ; 
              $this->nmgp_dados_select['grupohorario'] = $this->grupohorario;
              $this->fecha_analisis = $rs->fields[9] ; 
              $this->nmgp_dados_select['fecha_analisis'] = $this->fecha_analisis;
              $this->descripcion = $rs->fields[10] ; 
              $this->nmgp_dados_select['descripcion'] = $this->descripcion;
              $this->descripcion_test = $rs->fields[11] ; 
              $this->nmgp_dados_select['descripcion_test'] = $this->descripcion_test;
              $this->observaciones = $rs->fields[12] ; 
              $this->nmgp_dados_select['observaciones'] = $this->observaciones;
              $this->accion = $rs->fields[13] ; 
              $this->nmgp_dados_select['accion'] = $this->accion;
              $this->fecha_accion = $rs->fields[14] ; 
              $this->nmgp_dados_select['fecha_accion'] = $this->fecha_accion;
              $this->responsable = $rs->fields[15] ; 
              $this->nmgp_dados_select['responsable'] = $this->responsable;
              $this->fecha_limite = $rs->fields[16] ; 
              $this->nmgp_dados_select['fecha_limite'] = $this->fecha_limite;
              $this->eficacia_accion = $rs->fields[17] ; 
              $this->nmgp_dados_select['eficacia_accion'] = $this->eficacia_accion;
              $this->fecha_resumen = $rs->fields[18] ; 
              $this->nmgp_dados_select['fecha_resumen'] = $this->fecha_resumen;
              $this->factores_personales = $rs->fields[19] ; 
              $this->nmgp_dados_select['factores_personales'] = $this->factores_personales;
              $this->comentarios1 = $rs->fields[20] ; 
              $this->nmgp_dados_select['comentarios1'] = $this->comentarios1;
              $this->factores_trabajo = $rs->fields[21] ; 
              $this->nmgp_dados_select['factores_trabajo'] = $this->factores_trabajo;
              $this->comentarios2 = $rs->fields[22] ; 
              $this->nmgp_dados_select['comentarios2'] = $this->comentarios2;
              $this->actos_inseguros = $rs->fields[23] ; 
              $this->nmgp_dados_select['actos_inseguros'] = $this->actos_inseguros;
              $this->comentarios3 = $rs->fields[24] ; 
              $this->nmgp_dados_select['comentarios3'] = $this->comentarios3;
              $this->condicion_insegura = $rs->fields[25] ; 
              $this->nmgp_dados_select['condicion_insegura'] = $this->condicion_insegura;
              $this->comentarios4 = $rs->fields[26] ; 
              $this->nmgp_dados_select['comentarios4'] = $this->comentarios4;
              $this->investigador = $rs->fields[27] ; 
              $this->nmgp_dados_select['investigador'] = $this->investigador;
              $this->fecha_investigacion = $rs->fields[28] ; 
              $this->nmgp_dados_select['fecha_investigacion'] = $this->fecha_investigacion;
              $this->depto_investigacion = $rs->fields[29] ; 
              $this->nmgp_dados_select['depto_investigacion'] = $this->depto_investigacion;
              $this->muni_investigacion = $rs->fields[30] ; 
              $this->nmgp_dados_select['muni_investigacion'] = $this->muni_investigacion;
              $this->tipo_incapacidad = $rs->fields[31] ; 
              $this->nmgp_dados_select['tipo_incapacidad'] = $this->tipo_incapacidad;
              $this->fecha_ini_incap = $rs->fields[32] ; 
              $this->nmgp_dados_select['fecha_ini_incap'] = $this->fecha_ini_incap;
              $this->fecha_fin_incap = $rs->fields[33] ; 
              $this->nmgp_dados_select['fecha_fin_incap'] = $this->fecha_fin_incap;
              $this->cod_cie = $rs->fields[34] ; 
              $this->nmgp_dados_select['cod_cie'] = $this->cod_cie;
              $this->dias_perdidos = $rs->fields[35] ; 
              $this->nmgp_dados_select['dias_perdidos'] = $this->dias_perdidos;
              $this->cod_furat = $rs->fields[36] ; 
              $this->nmgp_dados_select['cod_furat'] = $this->cod_furat;
              $this->costo_productivo = trim($rs->fields[37]) ; 
              $this->nmgp_dados_select['costo_productivo'] = $this->costo_productivo;
              $this->costo_gastos = trim($rs->fields[38]) ; 
              $this->nmgp_dados_select['costo_gastos'] = $this->costo_gastos;
              $this->estado = $rs->fields[39] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->equipo = $rs->fields[40] ; 
              $this->nmgp_dados_select['equipo'] = $this->equipo;
              $this->parteafectada = $rs->fields[41] ; 
              $this->nmgp_dados_select['parteafectada'] = $this->parteafectada;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_accidente = (string)$this->id_accidente; 
              $this->id_trabajador = (string)$this->id_trabajador; 
              $this->ciudad = (string)$this->ciudad; 
              $this->depto = (string)$this->depto; 
              $this->proyecto = (string)$this->proyecto; 
              $this->factor_riesgo = (string)$this->factor_riesgo; 
              $this->grupohorario = (string)$this->grupohorario; 
              $this->responsable = (string)$this->responsable; 
              $this->eficacia_accion = (string)$this->eficacia_accion; 
              $this->factores_personales = (string)$this->factores_personales; 
              $this->factores_trabajo = (string)$this->factores_trabajo; 
              $this->actos_inseguros = (string)$this->actos_inseguros; 
              $this->condicion_insegura = (string)$this->condicion_insegura; 
              $this->depto_investigacion = (string)$this->depto_investigacion; 
              $this->muni_investigacion = (string)$this->muni_investigacion; 
              $this->tipo_incapacidad = (string)$this->tipo_incapacidad; 
              $this->dias_perdidos = (string)$this->dias_perdidos; 
              $this->costo_productivo = (strpos(strtolower($this->costo_productivo), "e")) ? (float)$this->costo_productivo : $this->costo_productivo; 
              $this->costo_productivo = (string)$this->costo_productivo; 
              $this->costo_gastos = (strpos(strtolower($this->costo_gastos), "e")) ? (float)$this->costo_gastos : $this->costo_gastos; 
              $this->costo_gastos = (string)$this->costo_gastos; 
              $this->estado = (string)$this->estado; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['parms'] = "id_accidente?#?$this->id_accidente?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] < $qt_geral_reg_analisis_accidentes_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao']   = '';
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
              $this->id_accidente = "";  
              $this->nmgp_dados_form["id_accidente"] = $this->id_accidente;
              $this->id_trabajador = "";  
              $this->nmgp_dados_form["id_trabajador"] = $this->id_trabajador;
              $this->ciudad = "";  
              $this->nmgp_dados_form["ciudad"] = $this->ciudad;
              $this->depto = "";  
              $this->nmgp_dados_form["depto"] = $this->depto;
              $this->proyecto = "";  
              $this->nmgp_dados_form["proyecto"] = $this->proyecto;
              $this->factor_riesgo = "";  
              $this->nmgp_dados_form["factor_riesgo"] = $this->factor_riesgo;
              $this->fecha_accidente = "";  
              $this->fecha_accidente_hora = "" ;  
              $this->nmgp_dados_form["fecha_accidente"] = $this->fecha_accidente;
              $this->hora_accidente = "";  
              $this->hora_accidente_hora = "" ;  
              $this->nmgp_dados_form["hora_accidente"] = $this->hora_accidente;
              $this->grupohorario = "";  
              $this->nmgp_dados_form["grupohorario"] = $this->grupohorario;
              $this->fecha_analisis = "";  
              $this->fecha_analisis_hora = "" ;  
              $this->nmgp_dados_form["fecha_analisis"] = $this->fecha_analisis;
              $this->descripcion = "";  
              $this->nmgp_dados_form["descripcion"] = $this->descripcion;
              $this->descripcion_test = "";  
              $this->nmgp_dados_form["descripcion_test"] = $this->descripcion_test;
              $this->observaciones = "";  
              $this->nmgp_dados_form["observaciones"] = $this->observaciones;
              $this->accion = "";  
              $this->nmgp_dados_form["accion"] = $this->accion;
              $this->fecha_accion = "";  
              $this->fecha_accion_hora = "" ;  
              $this->nmgp_dados_form["fecha_accion"] = $this->fecha_accion;
              $this->responsable = "";  
              $this->nmgp_dados_form["responsable"] = $this->responsable;
              $this->fecha_limite = "";  
              $this->fecha_limite_hora = "" ;  
              $this->nmgp_dados_form["fecha_limite"] = $this->fecha_limite;
              $this->eficacia_accion = "";  
              $this->nmgp_dados_form["eficacia_accion"] = $this->eficacia_accion;
              $this->fecha_resumen = "";  
              $this->fecha_resumen_hora = "" ;  
              $this->nmgp_dados_form["fecha_resumen"] = $this->fecha_resumen;
              $this->factores_personales = "0";  
              $this->nmgp_dados_form["factores_personales"] = $this->factores_personales;
              $this->comentarios1 = "";  
              $this->nmgp_dados_form["comentarios1"] = $this->comentarios1;
              $this->factores_trabajo = "";  
              $this->nmgp_dados_form["factores_trabajo"] = $this->factores_trabajo;
              $this->comentarios2 = "";  
              $this->nmgp_dados_form["comentarios2"] = $this->comentarios2;
              $this->actos_inseguros = "";  
              $this->nmgp_dados_form["actos_inseguros"] = $this->actos_inseguros;
              $this->comentarios3 = "";  
              $this->nmgp_dados_form["comentarios3"] = $this->comentarios3;
              $this->condicion_insegura = "";  
              $this->nmgp_dados_form["condicion_insegura"] = $this->condicion_insegura;
              $this->comentarios4 = "";  
              $this->nmgp_dados_form["comentarios4"] = $this->comentarios4;
              $this->investigador = "";  
              $this->nmgp_dados_form["investigador"] = $this->investigador;
              $this->fecha_investigacion = "";  
              $this->fecha_investigacion_hora = "" ;  
              $this->nmgp_dados_form["fecha_investigacion"] = $this->fecha_investigacion;
              $this->depto_investigacion = "";  
              $this->nmgp_dados_form["depto_investigacion"] = $this->depto_investigacion;
              $this->muni_investigacion = "";  
              $this->nmgp_dados_form["muni_investigacion"] = $this->muni_investigacion;
              $this->tipo_incapacidad = "";  
              $this->nmgp_dados_form["tipo_incapacidad"] = $this->tipo_incapacidad;
              $this->fecha_ini_incap = "";  
              $this->fecha_ini_incap_hora = "" ;  
              $this->nmgp_dados_form["fecha_ini_incap"] = $this->fecha_ini_incap;
              $this->fecha_fin_incap = "";  
              $this->fecha_fin_incap_hora = "" ;  
              $this->nmgp_dados_form["fecha_fin_incap"] = $this->fecha_fin_incap;
              $this->cod_cie = "";  
              $this->nmgp_dados_form["cod_cie"] = $this->cod_cie;
              $this->dias_perdidos = "";  
              $this->nmgp_dados_form["dias_perdidos"] = $this->dias_perdidos;
              $this->cod_furat = "";  
              $this->nmgp_dados_form["cod_furat"] = $this->cod_furat;
              $this->costo_productivo = "";  
              $this->nmgp_dados_form["costo_productivo"] = $this->costo_productivo;
              $this->costo_gastos = "";  
              $this->nmgp_dados_form["costo_gastos"] = $this->costo_gastos;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->equipo = "";  
              $this->nmgp_dados_form["equipo"] = $this->equipo;
              $this->parteafectada = "";  
              $this->nmgp_dados_form["parteafectada"] = $this->parteafectada;
              $this->desccie = "";  
              $this->nmgp_dados_form["desccie"] = $this->desccie;
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select'];
                  $this->id_trabajador = $this->nmgp_dados_select['id_trabajador'];  
                  $this->ciudad = $this->nmgp_dados_select['ciudad'];  
                  $this->depto = $this->nmgp_dados_select['depto'];  
                  $this->proyecto = $this->nmgp_dados_select['proyecto'];  
                  $this->factor_riesgo = $this->nmgp_dados_select['factor_riesgo'];  
                  $this->fecha_accidente = $this->nmgp_dados_select['fecha_accidente'];  
                  $this->hora_accidente = $this->nmgp_dados_select['hora_accidente'];  
                  $this->grupohorario = $this->nmgp_dados_select['grupohorario'];  
                  $this->fecha_analisis = $this->nmgp_dados_select['fecha_analisis'];  
                  $this->descripcion = $this->nmgp_dados_select['descripcion'];  
                  $this->descripcion_test = $this->nmgp_dados_select['descripcion_test'];  
                  $this->observaciones = $this->nmgp_dados_select['observaciones'];  
                  $this->accion = $this->nmgp_dados_select['accion'];  
                  $this->fecha_accion = $this->nmgp_dados_select['fecha_accion'];  
                  $this->responsable = $this->nmgp_dados_select['responsable'];  
                  $this->fecha_limite = $this->nmgp_dados_select['fecha_limite'];  
                  $this->eficacia_accion = $this->nmgp_dados_select['eficacia_accion'];  
                  $this->fecha_resumen = $this->nmgp_dados_select['fecha_resumen'];  
                  $this->factores_personales = $this->nmgp_dados_select['factores_personales'];  
                  $this->comentarios1 = $this->nmgp_dados_select['comentarios1'];  
                  $this->factores_trabajo = $this->nmgp_dados_select['factores_trabajo'];  
                  $this->comentarios2 = $this->nmgp_dados_select['comentarios2'];  
                  $this->actos_inseguros = $this->nmgp_dados_select['actos_inseguros'];  
                  $this->comentarios3 = $this->nmgp_dados_select['comentarios3'];  
                  $this->condicion_insegura = $this->nmgp_dados_select['condicion_insegura'];  
                  $this->comentarios4 = $this->nmgp_dados_select['comentarios4'];  
                  $this->investigador = $this->nmgp_dados_select['investigador'];  
                  $this->fecha_investigacion = $this->nmgp_dados_select['fecha_investigacion'];  
                  $this->depto_investigacion = $this->nmgp_dados_select['depto_investigacion'];  
                  $this->muni_investigacion = $this->nmgp_dados_select['muni_investigacion'];  
                  $this->tipo_incapacidad = $this->nmgp_dados_select['tipo_incapacidad'];  
                  $this->fecha_ini_incap = $this->nmgp_dados_select['fecha_ini_incap'];  
                  $this->fecha_fin_incap = $this->nmgp_dados_select['fecha_fin_incap'];  
                  $this->cod_cie = $this->nmgp_dados_select['cod_cie'];  
                  $this->dias_perdidos = $this->nmgp_dados_select['dias_perdidos'];  
                  $this->cod_furat = $this->nmgp_dados_select['cod_furat'];  
                  $this->costo_productivo = $this->nmgp_dados_select['costo_productivo'];  
                  $this->costo_gastos = $this->nmgp_dados_select['costo_gastos'];  
                  $this->estado = $this->nmgp_dados_select['estado'];  
                  $this->equipo = $this->nmgp_dados_select['equipo'];  
                  $this->parteafectada = $this->nmgp_dados_select['parteafectada'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_parte_afectada_mob_script_case_init'] ]['form_parte_afectada_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente < $this->id_accidente" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_accidente = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " where id_accidente > $this->id_accidente" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_accidente = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_accidente = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_accidente) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_accidente = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_accidente'] =  $this->id_accidente;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_trabajador']['0'] =  $nmgp_dados_select['id_trabajador'];
           $this->SC_log_arr['fields']['ciudad']['0'] =  $nmgp_dados_select['ciudad'];
           $this->SC_log_arr['fields']['depto']['0'] =  $nmgp_dados_select['depto'];
           $this->SC_log_arr['fields']['proyecto']['0'] =  $nmgp_dados_select['proyecto'];
           $this->SC_log_arr['fields']['factor_riesgo']['0'] =  $nmgp_dados_select['factor_riesgo'];
           $this->SC_log_arr['fields']['fecha_accidente']['0'] =  $nmgp_dados_select['fecha_accidente'];
           $this->SC_log_arr['fields']['hora_accidente']['0'] =  $nmgp_dados_select['hora_accidente'];
           $this->SC_log_arr['fields']['grupohorario']['0'] =  $nmgp_dados_select['grupohorario'];
           $this->SC_log_arr['fields']['fecha_analisis']['0'] =  $nmgp_dados_select['fecha_analisis'];
           $this->SC_log_arr['fields']['descripcion']['0'] =  $nmgp_dados_select['descripcion'];
           $this->SC_log_arr['fields']['descripcion_test']['0'] =  $nmgp_dados_select['descripcion_test'];
           $this->SC_log_arr['fields']['observaciones']['0'] =  $nmgp_dados_select['observaciones'];
           $this->SC_log_arr['fields']['accion']['0'] =  $nmgp_dados_select['accion'];
           $this->SC_log_arr['fields']['fecha_accion']['0'] =  $nmgp_dados_select['fecha_accion'];
           $this->SC_log_arr['fields']['responsable']['0'] =  $nmgp_dados_select['responsable'];
           $this->SC_log_arr['fields']['fecha_limite']['0'] =  $nmgp_dados_select['fecha_limite'];
           $this->SC_log_arr['fields']['eficacia_accion']['0'] =  $nmgp_dados_select['eficacia_accion'];
           $this->SC_log_arr['fields']['fecha_resumen']['0'] =  $nmgp_dados_select['fecha_resumen'];
           $this->SC_log_arr['fields']['factores_personales']['0'] =  $nmgp_dados_select['factores_personales'];
           $this->SC_log_arr['fields']['comentarios1']['0'] =  $nmgp_dados_select['comentarios1'];
           $this->SC_log_arr['fields']['factores_trabajo']['0'] =  $nmgp_dados_select['factores_trabajo'];
           $this->SC_log_arr['fields']['comentarios2']['0'] =  $nmgp_dados_select['comentarios2'];
           $this->SC_log_arr['fields']['actos_inseguros']['0'] =  $nmgp_dados_select['actos_inseguros'];
           $this->SC_log_arr['fields']['comentarios3']['0'] =  $nmgp_dados_select['comentarios3'];
           $this->SC_log_arr['fields']['condicion_insegura']['0'] =  $nmgp_dados_select['condicion_insegura'];
           $this->SC_log_arr['fields']['comentarios4']['0'] =  $nmgp_dados_select['comentarios4'];
           $this->SC_log_arr['fields']['investigador']['0'] =  $nmgp_dados_select['investigador'];
           $this->SC_log_arr['fields']['fecha_investigacion']['0'] =  $nmgp_dados_select['fecha_investigacion'];
           $this->SC_log_arr['fields']['depto_investigacion']['0'] =  $nmgp_dados_select['depto_investigacion'];
           $this->SC_log_arr['fields']['muni_investigacion']['0'] =  $nmgp_dados_select['muni_investigacion'];
           $this->SC_log_arr['fields']['tipo_incapacidad']['0'] =  $nmgp_dados_select['tipo_incapacidad'];
           $this->SC_log_arr['fields']['fecha_ini_incap']['0'] =  $nmgp_dados_select['fecha_ini_incap'];
           $this->SC_log_arr['fields']['fecha_fin_incap']['0'] =  $nmgp_dados_select['fecha_fin_incap'];
           $this->SC_log_arr['fields']['cod_cie']['0'] =  $nmgp_dados_select['cod_cie'];
           $this->SC_log_arr['fields']['dias_perdidos']['0'] =  $nmgp_dados_select['dias_perdidos'];
           $this->SC_log_arr['fields']['cod_furat']['0'] =  $nmgp_dados_select['cod_furat'];
           $this->SC_log_arr['fields']['costo_productivo']['0'] =  $nmgp_dados_select['costo_productivo'];
           $this->SC_log_arr['fields']['costo_gastos']['0'] =  $nmgp_dados_select['costo_gastos'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['equipo']['0'] =  $nmgp_dados_select['equipo'];
           $this->SC_log_arr['fields']['parteafectada']['0'] =  $nmgp_dados_select['parteafectada'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_trabajador']['1'] =  $this->id_trabajador;
       $this->SC_log_arr['fields']['ciudad']['1'] =  $this->ciudad;
       $this->SC_log_arr['fields']['depto']['1'] =  $this->depto;
       $this->SC_log_arr['fields']['proyecto']['1'] =  $this->proyecto;
       $this->SC_log_arr['fields']['factor_riesgo']['1'] =  $this->factor_riesgo;
       $this->SC_log_arr['fields']['fecha_accidente']['1'] =  $this->fecha_accidente;
       $this->SC_log_arr['fields']['hora_accidente']['1'] =  $this->hora_accidente;
       $this->SC_log_arr['fields']['grupohorario']['1'] =  $this->grupohorario;
       $this->SC_log_arr['fields']['fecha_analisis']['1'] =  $this->fecha_analisis;
       $this->SC_log_arr['fields']['descripcion']['1'] =  $this->descripcion;
       $this->SC_log_arr['fields']['descripcion_test']['1'] =  $this->descripcion_test;
       $this->SC_log_arr['fields']['observaciones']['1'] =  $this->observaciones;
       $this->SC_log_arr['fields']['accion']['1'] =  $this->accion;
       $this->SC_log_arr['fields']['fecha_accion']['1'] =  $this->fecha_accion;
       $this->SC_log_arr['fields']['responsable']['1'] =  $this->responsable;
       $this->SC_log_arr['fields']['fecha_limite']['1'] =  $this->fecha_limite;
       $this->SC_log_arr['fields']['eficacia_accion']['1'] =  $this->eficacia_accion;
       $this->SC_log_arr['fields']['fecha_resumen']['1'] =  $this->fecha_resumen;
       $this->SC_log_arr['fields']['factores_personales']['1'] =  $this->factores_personales;
       $this->SC_log_arr['fields']['comentarios1']['1'] =  $this->comentarios1;
       $this->SC_log_arr['fields']['factores_trabajo']['1'] =  $this->factores_trabajo;
       $this->SC_log_arr['fields']['comentarios2']['1'] =  $this->comentarios2;
       $this->SC_log_arr['fields']['actos_inseguros']['1'] =  $this->actos_inseguros;
       $this->SC_log_arr['fields']['comentarios3']['1'] =  $this->comentarios3;
       $this->SC_log_arr['fields']['condicion_insegura']['1'] =  $this->condicion_insegura;
       $this->SC_log_arr['fields']['comentarios4']['1'] =  $this->comentarios4;
       $this->SC_log_arr['fields']['investigador']['1'] =  $this->investigador;
       $this->SC_log_arr['fields']['fecha_investigacion']['1'] =  $this->fecha_investigacion;
       $this->SC_log_arr['fields']['depto_investigacion']['1'] =  $this->depto_investigacion;
       $this->SC_log_arr['fields']['muni_investigacion']['1'] =  $this->muni_investigacion;
       $this->SC_log_arr['fields']['tipo_incapacidad']['1'] =  $this->tipo_incapacidad;
       $this->SC_log_arr['fields']['fecha_ini_incap']['1'] =  $this->fecha_ini_incap;
       $this->SC_log_arr['fields']['fecha_fin_incap']['1'] =  $this->fecha_fin_incap;
       $this->SC_log_arr['fields']['cod_cie']['1'] =  $this->cod_cie;
       $this->SC_log_arr['fields']['dias_perdidos']['1'] =  $this->dias_perdidos;
       $this->SC_log_arr['fields']['cod_furat']['1'] =  $this->cod_furat;
       $this->SC_log_arr['fields']['costo_productivo']['1'] =  $this->costo_productivo;
       $this->SC_log_arr['fields']['costo_gastos']['1'] =  $this->costo_gastos;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['equipo']['1'] =  $this->equipo;
       $this->SC_log_arr['fields']['parteafectada']['1'] =  $this->parteafectada;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function cod_cie_onChange()
{
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
$original_cod_cie = $this->cod_cie;
$original_desccie = $this->desccie;

 
      $nm_select = "SELECT desc4 FROM cie10 WHERE cod4= '$this->cod_cie'"; 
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

$this->desccie  = $this->ds[0][0];



$modificado_cod_cie = $this->cod_cie;
$modificado_desccie = $this->desccie;
$this->nm_formatar_campos('cod_cie', 'desccie');
if ($original_cod_cie !== $modificado_cod_cie || isset($this->nmgp_cmp_readonly['cod_cie']) || (isset($bFlagRead_cod_cie) && $bFlagRead_cod_cie))
{
    $this->ajax_return_values_cod_cie(true);
}
if ($original_desccie !== $modificado_desccie || isset($this->nmgp_cmp_readonly['desccie']) || (isset($bFlagRead_desccie) && $bFlagRead_desccie))
{
    $this->ajax_return_values_desccie(true);
}
analisis_accidentes_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
}
function fecha_fin_incap_onChange($fecha_fin_incap, $fecha_ini_incap, $id_trabajador)
{
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
$original_fecha_fin_incap = $this->fecha_fin_incap;
$original_fecha_ini_incap = $this->fecha_ini_incap;
$original_dias_perdidos = $this->dias_perdidos;
$original_id_trabajador = $this->id_trabajador;
$original_costo_productivo = $this->costo_productivo;
$original_costo_gastos = $this->costo_gastos;
$original_fecha_fin_incap = $this->fecha_fin_incap;
$original_fecha_ini_incap = $this->fecha_ini_incap;
$original_id_trabajador = $this->id_trabajador;

$dif = $this->nm_data->Dif_Datas($this->fecha_fin_incap , 'aaaa-mm-dd', $this->fecha_ini_incap , 'aaaa-mm-dd');
if ($dif < 0)
	$dif = $dif*(-1);

if ($dif>100000)
	$this->dias_perdidos = 0;
else
	$this->dias_perdidos  = $dif;

 
      $nm_select = "SELECT salario FROM empleados WHERE id_t = $this->id_trabajador "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_trabajador != "")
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
     } 
;

$sal = $this->ds[0][0];
$diasal = $sal/30;

if ($this->dias_perdidos  == 0)
	{
	$this->costo_productivo  = 0;
	$this->costo_gastos  = 0;
	}
else
	{
	$this->costo_productivo  = $diasal*$dif;
	$this->costo_gastos  = $diasal*(1.45);
	}

$modificado_fecha_fin_incap = $this->fecha_fin_incap;
$modificado_fecha_ini_incap = $this->fecha_ini_incap;
$modificado_dias_perdidos = $this->dias_perdidos;
$modificado_id_trabajador = $this->id_trabajador;
$modificado_costo_productivo = $this->costo_productivo;
$modificado_costo_gastos = $this->costo_gastos;
$modificado_fecha_fin_incap = $this->fecha_fin_incap;
$modificado_fecha_ini_incap = $this->fecha_ini_incap;
$modificado_id_trabajador = $this->id_trabajador;
$this->nm_formatar_campos('fecha_fin_incap', 'fecha_ini_incap', 'dias_perdidos', 'id_trabajador', 'costo_productivo', 'costo_gastos');
if ($original_fecha_fin_incap !== $modificado_fecha_fin_incap || isset($this->nmgp_cmp_readonly['fecha_fin_incap']) || (isset($bFlagRead_fecha_fin_incap) && $bFlagRead_fecha_fin_incap))
{
    $this->ajax_return_values_fecha_fin_incap(true);
}
if ($original_fecha_ini_incap !== $modificado_fecha_ini_incap || isset($this->nmgp_cmp_readonly['fecha_ini_incap']) || (isset($bFlagRead_fecha_ini_incap) && $bFlagRead_fecha_ini_incap))
{
    $this->ajax_return_values_fecha_ini_incap(true);
}
if ($original_dias_perdidos !== $modificado_dias_perdidos || isset($this->nmgp_cmp_readonly['dias_perdidos']) || (isset($bFlagRead_dias_perdidos) && $bFlagRead_dias_perdidos))
{
    $this->ajax_return_values_dias_perdidos(true);
}
if ($original_id_trabajador !== $modificado_id_trabajador || isset($this->nmgp_cmp_readonly['id_trabajador']) || (isset($bFlagRead_id_trabajador) && $bFlagRead_id_trabajador))
{
    $this->ajax_return_values_id_trabajador(true);
}
if ($original_costo_productivo !== $modificado_costo_productivo || isset($this->nmgp_cmp_readonly['costo_productivo']) || (isset($bFlagRead_costo_productivo) && $bFlagRead_costo_productivo))
{
    $this->ajax_return_values_costo_productivo(true);
}
if ($original_costo_gastos !== $modificado_costo_gastos || isset($this->nmgp_cmp_readonly['costo_gastos']) || (isset($bFlagRead_costo_gastos) && $bFlagRead_costo_gastos))
{
    $this->ajax_return_values_costo_gastos(true);
}
if ($original_fecha_fin_incap !== $modificado_fecha_fin_incap || isset($this->nmgp_cmp_readonly['fecha_fin_incap']) || (isset($bFlagRead_fecha_fin_incap) && $bFlagRead_fecha_fin_incap))
{
    $this->ajax_return_values_fecha_fin_incap(true);
}
if ($original_fecha_ini_incap !== $modificado_fecha_ini_incap || isset($this->nmgp_cmp_readonly['fecha_ini_incap']) || (isset($bFlagRead_fecha_ini_incap) && $bFlagRead_fecha_ini_incap))
{
    $this->ajax_return_values_fecha_ini_incap(true);
}
if ($original_id_trabajador !== $modificado_id_trabajador || isset($this->nmgp_cmp_readonly['id_trabajador']) || (isset($bFlagRead_id_trabajador) && $bFlagRead_id_trabajador))
{
    $this->ajax_return_values_id_trabajador(true);
}
analisis_accidentes_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
}
function fecha_ini_incap_onChange($fecha_fin_incap, $fecha_ini_incap)
{
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
$original_fecha_fin_incap = $this->fecha_fin_incap;
$original_fecha_ini_incap = $this->fecha_ini_incap;
$original_dias_perdidos = $this->dias_perdidos;
$original_id_trabajador = $this->id_trabajador;
$original_costo_productivo = $this->costo_productivo;
$original_costo_gastos = $this->costo_gastos;
$original_fecha_fin_incap = $this->fecha_fin_incap;
$original_fecha_ini_incap = $this->fecha_ini_incap;

$dif = $this->nm_data->Dif_Datas($this->fecha_fin_incap , 'aaaa-mm-dd', $this->fecha_ini_incap , 'aaaa-mm-dd');
if ($dif < 0)
	$dif = $dif*(-1);

if ($dif>100000)
	$this->dias_perdidos = 0;
else
	$this->dias_perdidos  = $dif;

 
      $nm_select = "SELECT salario FROM empleados WHERE id_t = $this->id_trabajador "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_trabajador != "")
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
     } 
;

$sal = $this->ds[0][0];
$diasal = $sal/30;

if ($this->dias_perdidos  == 0)
	{
	$this->costo_productivo  = 0;
	$this->costo_gastos  = 0;
	}
else
	{
	$this->costo_productivo  = $diasal*$dif;
	$this->costo_gastos  = $diasal*(1.45);
	}

$modificado_fecha_fin_incap = $this->fecha_fin_incap;
$modificado_fecha_ini_incap = $this->fecha_ini_incap;
$modificado_dias_perdidos = $this->dias_perdidos;
$modificado_id_trabajador = $this->id_trabajador;
$modificado_costo_productivo = $this->costo_productivo;
$modificado_costo_gastos = $this->costo_gastos;
$modificado_fecha_fin_incap = $this->fecha_fin_incap;
$modificado_fecha_ini_incap = $this->fecha_ini_incap;
$this->nm_formatar_campos('fecha_fin_incap', 'fecha_ini_incap', 'dias_perdidos', 'id_trabajador', 'costo_productivo', 'costo_gastos');
if ($original_fecha_fin_incap !== $modificado_fecha_fin_incap || isset($this->nmgp_cmp_readonly['fecha_fin_incap']) || (isset($bFlagRead_fecha_fin_incap) && $bFlagRead_fecha_fin_incap))
{
    $this->ajax_return_values_fecha_fin_incap(true);
}
if ($original_fecha_ini_incap !== $modificado_fecha_ini_incap || isset($this->nmgp_cmp_readonly['fecha_ini_incap']) || (isset($bFlagRead_fecha_ini_incap) && $bFlagRead_fecha_ini_incap))
{
    $this->ajax_return_values_fecha_ini_incap(true);
}
if ($original_dias_perdidos !== $modificado_dias_perdidos || isset($this->nmgp_cmp_readonly['dias_perdidos']) || (isset($bFlagRead_dias_perdidos) && $bFlagRead_dias_perdidos))
{
    $this->ajax_return_values_dias_perdidos(true);
}
if ($original_id_trabajador !== $modificado_id_trabajador || isset($this->nmgp_cmp_readonly['id_trabajador']) || (isset($bFlagRead_id_trabajador) && $bFlagRead_id_trabajador))
{
    $this->ajax_return_values_id_trabajador(true);
}
if ($original_costo_productivo !== $modificado_costo_productivo || isset($this->nmgp_cmp_readonly['costo_productivo']) || (isset($bFlagRead_costo_productivo) && $bFlagRead_costo_productivo))
{
    $this->ajax_return_values_costo_productivo(true);
}
if ($original_costo_gastos !== $modificado_costo_gastos || isset($this->nmgp_cmp_readonly['costo_gastos']) || (isset($bFlagRead_costo_gastos) && $bFlagRead_costo_gastos))
{
    $this->ajax_return_values_costo_gastos(true);
}
if ($original_fecha_fin_incap !== $modificado_fecha_fin_incap || isset($this->nmgp_cmp_readonly['fecha_fin_incap']) || (isset($bFlagRead_fecha_fin_incap) && $bFlagRead_fecha_fin_incap))
{
    $this->ajax_return_values_fecha_fin_incap(true);
}
if ($original_fecha_ini_incap !== $modificado_fecha_ini_incap || isset($this->nmgp_cmp_readonly['fecha_ini_incap']) || (isset($bFlagRead_fecha_ini_incap) && $bFlagRead_fecha_ini_incap))
{
    $this->ajax_return_values_fecha_ini_incap(true);
}
analisis_accidentes_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
}
function tipo_incapacidad_onChange()
{
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
$original_tipo_incapacidad = $this->tipo_incapacidad;
$original_cod_furat = $this->cod_furat;
$original_cod_cie = $this->cod_cie;
$original_desccie = $this->desccie;

if ($this->tipo_incapacidad  == 1)     
	{
    $this->nmgp_cmp_hidden["cod_furat"] = "off"; $this->NM_ajax_info['fieldDisplay']['cod_furat'] = 'off';
	$this->nmgp_cmp_hidden["cod_cie"] = "on"; $this->NM_ajax_info['fieldDisplay']['cod_cie'] = 'on';
	$this->nmgp_cmp_hidden["desccie"] = "on"; $this->NM_ajax_info['fieldDisplay']['desccie'] = 'on';
	}
if ($this->tipo_incapacidad  == 2)     
	{
    $this->nmgp_cmp_hidden["cod_furat"] = "on"; $this->NM_ajax_info['fieldDisplay']['cod_furat'] = 'on';
	$this->nmgp_cmp_hidden["cod_cie"] = "off"; $this->NM_ajax_info['fieldDisplay']['cod_cie'] = 'off';
	$this->nmgp_cmp_hidden["desccie"] = "off"; $this->NM_ajax_info['fieldDisplay']['desccie'] = 'off';
	}


$modificado_tipo_incapacidad = $this->tipo_incapacidad;
$modificado_cod_furat = $this->cod_furat;
$modificado_cod_cie = $this->cod_cie;
$modificado_desccie = $this->desccie;
$this->nm_formatar_campos('tipo_incapacidad', 'cod_furat', 'cod_cie', 'desccie');
if ($original_tipo_incapacidad !== $modificado_tipo_incapacidad || isset($this->nmgp_cmp_readonly['tipo_incapacidad']) || (isset($bFlagRead_tipo_incapacidad) && $bFlagRead_tipo_incapacidad))
{
    $this->ajax_return_values_tipo_incapacidad(true);
}
if ($original_cod_furat !== $modificado_cod_furat || isset($this->nmgp_cmp_readonly['cod_furat']) || (isset($bFlagRead_cod_furat) && $bFlagRead_cod_furat))
{
    $this->ajax_return_values_cod_furat(true);
}
if ($original_cod_cie !== $modificado_cod_cie || isset($this->nmgp_cmp_readonly['cod_cie']) || (isset($bFlagRead_cod_cie) && $bFlagRead_cod_cie))
{
    $this->ajax_return_values_cod_cie(true);
}
if ($original_desccie !== $modificado_desccie || isset($this->nmgp_cmp_readonly['desccie']) || (isset($bFlagRead_desccie) && $bFlagRead_desccie))
{
    $this->ajax_return_values_desccie(true);
}
analisis_accidentes_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
}
function enlaces_head(){
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'on';
             
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['analisis_accidentes_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              analisis_accidentes_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
        include_once("analisis_accidentes_mob_form0.php");
        include_once("analisis_accidentes_mob_form1.php");
        include_once("analisis_accidentes_mob_form2.php");
        include_once("analisis_accidentes_mob_form3.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'descripcion' => '0',
                        'causalidad' => '1',
                        'investigacion' => '2',
                        'incapacidad' => '3',
                );

                $this->Ini->nm_page_blocks = array(
                        'descripcion' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                        ),
                        'causalidad' => array(
                                3 => 'on',
                                4 => 'on',
                        ),
                        'investigacion' => array(
                                5 => 'on',
                                6 => 'on',
                        ),
                        'incapacidad' => array(
                                7 => 'on',
                                8 => 'on',
                                9 => 'on',
                                10 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'descripcion',
                        1 => 'descripcion',
                        2 => 'descripcion',
                        3 => 'causalidad',
                        4 => 'causalidad',
                        5 => 'investigacion',
                        6 => 'investigacion',
                        7 => 'incapacidad',
                        8 => 'incapacidad',
                        9 => 'incapacidad',
                        10 => 'incapacidad',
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['csrf_token'];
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

   function Form_lookup_factores_personales()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_factper, factoresper  FROM factores_personales  ORDER BY factoresper";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_personales'][] = $rs->fields[0];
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
   function Form_lookup_factores_trabajo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_facttra, factorestra  FROM factores_trabajo  ORDER BY factorestra";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_factores_trabajo'][] = $rs->fields[0];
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
   function Form_lookup_actos_inseguros()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_actoinseg, actoinseg  FROM acto_inseguro  ORDER BY actoinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_actos_inseguros'][] = $rs->fields[0];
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
   function Form_lookup_condicion_insegura()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_condinseg, condinseg  FROM condicion_inseg  ORDER BY condinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_condicion_insegura'][] = $rs->fields[0];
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
   function Form_lookup_depto_investigacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'][] = $rs->fields[0];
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
   function Form_lookup_muni_investigacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array(); 
}
if ($this->depto_investigacion != "")
{ 
   $this->nm_clear_val("depto_investigacion");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio  WHERE iddepartamento = $this->depto_investigacion ORDER BY nombremunicipio";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'][] = $rs->fields[0];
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
   function Form_lookup_tipo_incapacidad()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Enfermedad Común?#?1?#?N?@?";
       $nmgp_def_dados .= "Enfermedad Laboral?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              analisis_accidentes_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id_accidente", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_trabajador", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dias_perdidos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ciudad", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "depto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "proyecto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "factor_riesgo", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_accidente", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "costo_productivo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "costo_gastos", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_analisis", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descripcion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descripcion_test", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "observaciones", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "accion", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_accion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "responsable", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_limite", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "eficacia_accion", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_resumen", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_factores_personales($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "factores_personales", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "comentarios1", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_factores_trabajo($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "factores_trabajo", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "comentarios2", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_actos_inseguros($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "actos_inseguros", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "comentarios3", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_condicion_insegura($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "condicion_insegura", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "comentarios4", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "investigador", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "fecha_investigacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_depto_investigacion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "depto_investigacion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_muni_investigacion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "muni_investigacion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "estado", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_analisis_accidentes_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] = $qt_geral_reg_analisis_accidentes_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          analisis_accidentes_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          analisis_accidentes_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_accidente";$nm_numeric[] = "id_trabajador";$nm_numeric[] = "ciudad";$nm_numeric[] = "depto";$nm_numeric[] = "proyecto";$nm_numeric[] = "factor_riesgo";$nm_numeric[] = "grupohorario";$nm_numeric[] = "responsable";$nm_numeric[] = "eficacia_accion";$nm_numeric[] = "factores_personales";$nm_numeric[] = "factores_trabajo";$nm_numeric[] = "actos_inseguros";$nm_numeric[] = "condicion_insegura";$nm_numeric[] = "depto_investigacion";$nm_numeric[] = "muni_investigacion";$nm_numeric[] = "tipo_incapacidad";$nm_numeric[] = "dias_perdidos";$nm_numeric[] = "costo_productivo";$nm_numeric[] = "costo_gastos";$nm_numeric[] = "estado";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_accidente'] = "date";$Nm_datas['hora_accidente'] = "time";$Nm_datas['fecha_analisis'] = "date";$Nm_datas['fecha_accion'] = "date";$Nm_datas['fecha_limite'] = "date";$Nm_datas['fecha_resumen'] = "date";$Nm_datas['fecha_investigacion'] = "date";$Nm_datas['fecha_ini_incap'] = "date";$Nm_datas['fecha_fin_incap'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['SC_sep_date1'];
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
   function SC_lookup_factores_personales($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT factoresper, id_factper FROM factores_personales WHERE (factoresper LIKE '%$campo%')" ; 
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
   function SC_lookup_factores_trabajo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT factorestra, id_facttra FROM factores_trabajo WHERE (factorestra LIKE '%$campo%')" ; 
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
   function SC_lookup_actos_inseguros($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT actoinseg, id_actoinseg FROM acto_inseguro WHERE (actoinseg LIKE '%$campo%')" ; 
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
   function SC_lookup_condicion_insegura($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT condinseg, id_condinseg FROM condicion_inseg WHERE (condinseg LIKE '%$campo%')" ; 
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
   function SC_lookup_depto_investigacion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, iddepartamento FROM departamento WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_muni_investigacion($condicao, $campo)
   {
       return $campo;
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
       $nmgp_saida_form = "analisis_accidentes_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "analisis_accidentes_mob_fim.php";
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
       analisis_accidentes_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_parte_afectada_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_parte_afectada_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_equipo_investigador_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_equipo_investigador_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           analisis_accidentes_mob_pack_ajax_response();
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
       analisis_accidentes_mob_pack_ajax_response();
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
}
?>

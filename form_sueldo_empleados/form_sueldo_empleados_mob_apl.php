<?php
//
class form_sueldo_empleados_mob_apl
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
   var $id;
   var $salario_minimo;
   var $salario_minimo_1;
   var $act_novedad;
   var $act_novedad_1;
   var $linea_neg;
   var $linea_neg_1;
   var $empleado;
   var $empleado_1;
   var $cargos;
   var $cargos_1;
   var $por_increment;
   var $rango_ini_sueldo;
   var $rango_fin_sueldo;
   var $usuario_id;
   var $fecha_creacion;
   var $fecha_creacion_hora;
   var $fecha_vigencia;
   var $smlv;
   var $estado;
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
          if (isset($this->NM_ajax_info['param']['act_novedad']))
          {
              $this->act_novedad = $this->NM_ajax_info['param']['act_novedad'];
          }
          if (isset($this->NM_ajax_info['param']['cargos']))
          {
              $this->cargos = $this->NM_ajax_info['param']['cargos'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['empleado']))
          {
              $this->empleado = $this->NM_ajax_info['param']['empleado'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_creacion']))
          {
              $this->fecha_creacion = $this->NM_ajax_info['param']['fecha_creacion'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_vigencia']))
          {
              $this->fecha_vigencia = $this->NM_ajax_info['param']['fecha_vigencia'];
          }
          if (isset($this->NM_ajax_info['param']['id']))
          {
              $this->id = $this->NM_ajax_info['param']['id'];
          }
          if (isset($this->NM_ajax_info['param']['linea_neg']))
          {
              $this->linea_neg = $this->NM_ajax_info['param']['linea_neg'];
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
          if (isset($this->NM_ajax_info['param']['por_increment']))
          {
              $this->por_increment = $this->NM_ajax_info['param']['por_increment'];
          }
          if (isset($this->NM_ajax_info['param']['rango_fin_sueldo']))
          {
              $this->rango_fin_sueldo = $this->NM_ajax_info['param']['rango_fin_sueldo'];
          }
          if (isset($this->NM_ajax_info['param']['rango_ini_sueldo']))
          {
              $this->rango_ini_sueldo = $this->NM_ajax_info['param']['rango_ini_sueldo'];
          }
          if (isset($this->NM_ajax_info['param']['salario_minimo']))
          {
              $this->salario_minimo = $this->NM_ajax_info['param']['salario_minimo'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['smlv']))
          {
              $this->smlv = $this->NM_ajax_info['param']['smlv'];
          }
          if (isset($this->NM_ajax_info['param']['usuario_id']))
          {
              $this->usuario_id = $this->NM_ajax_info['param']['usuario_id'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['embutida_parms']);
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
                 nm_limpa_str_form_sueldo_empleados_mob($cadapar[1]);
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
              $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['nm_run_menu'] = 1;
      } 
      if (($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao) || (isset($this->nmgp_opcao) && $this->nmgp_opcao == "igual"))
      { }
      else
      {
          $aDtParts = explode(' ', $this->fecha_creacion);
          $this->fecha_creacion      = $aDtParts[0];
          $this->fecha_creacion_hora = $aDtParts[1];
      }
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_sueldo_empleados_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  


?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_sueldo_empleados_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_sueldo_empleados_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_sueldo_empleados_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_sueldo_empleados_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_sueldo_empleados_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_sueldo_empleados_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_sueldo_empleados_mob']['label'] = "Incremento sueldos";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_sueldo_empleados_mob")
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


      $this->arr_buttons['fin']['hint']             = "Realizar aumentos de acuerdo a lo seleccionado";
      $this->arr_buttons['fin']['type']             = "button";
      $this->arr_buttons['fin']['value']            = "Finalizar";
      $this->arr_buttons['fin']['display']          = "only_text";
      $this->arr_buttons['fin']['display_position'] = "text_right";
      $this->arr_buttons['fin']['style']            = "default";
      $this->arr_buttons['fin']['image']            = "";


      $_SESSION['scriptcase']['error_icon']['form_sueldo_empleados_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_sueldo_empleados_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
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
      $this->nmgp_botoes['reload'] = "off";
      $this->nmgp_botoes['fin'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_sueldo_empleados_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_sueldo_empleados_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_sueldo_empleados_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form'];
          if (!isset($this->id)){$this->id = $this->nmgp_dados_form['id'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_sueldo_empleados_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_sueldo_empleados/form_sueldo_empleados_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_sueldo_empleados_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_sueldo_empleados_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_sueldo_empleados_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_sueldo_empleados/form_sueldo_empleados_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_sueldo_empleados_mob_erro.class.php"); 
      }
      $this->Erro      = new form_sueldo_empleados_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao']))
         { 
             if ($this->id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_sueldo_empleados_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['fin'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['fin'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['botoes']['fin'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form'];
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
      $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  $this->ifUserNotLoggedRedirToAppLogin();


$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->salario_minimo)) { $this->nm_limpa_alfa($this->salario_minimo); }
      if (isset($this->act_novedad)) { $this->nm_limpa_alfa($this->act_novedad); }
      if (isset($this->linea_neg)) { $this->nm_limpa_alfa($this->linea_neg); }
      if (isset($this->empleado)) { $this->nm_limpa_alfa($this->empleado); }
      if (isset($this->cargos)) { $this->nm_limpa_alfa($this->cargos); }
      if (isset($this->por_increment)) { $this->nm_limpa_alfa($this->por_increment); }
      if (isset($this->rango_ini_sueldo)) { $this->nm_limpa_alfa($this->rango_ini_sueldo); }
      if (isset($this->rango_fin_sueldo)) { $this->nm_limpa_alfa($this->rango_fin_sueldo); }
      if (isset($this->usuario_id)) { $this->nm_limpa_alfa($this->usuario_id); }
      if (isset($this->smlv)) { $this->nm_limpa_alfa($this->smlv); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "fin")
          { 
              $this->sc_btn_fin();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_vigencia
      $this->field_config['fecha_vigencia']                 = array();
      $this->field_config['fecha_vigencia']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_vigencia']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_vigencia']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_vigencia');
      //-- smlv
      $this->field_config['smlv']               = array();
      $this->field_config['smlv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['smlv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['smlv']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['smlv']['symbol_mon'] = '';
      $this->field_config['smlv']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['smlv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- por_increment
      $this->field_config['por_increment']               = array();
      $this->field_config['por_increment']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['por_increment']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['por_increment']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['por_increment']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['por_increment']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- rango_ini_sueldo
      $this->field_config['rango_ini_sueldo']               = array();
      $this->field_config['rango_ini_sueldo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['rango_ini_sueldo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['rango_ini_sueldo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['rango_ini_sueldo']['symbol_mon'] = '';
      $this->field_config['rango_ini_sueldo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['rango_ini_sueldo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- rango_fin_sueldo
      $this->field_config['rango_fin_sueldo']               = array();
      $this->field_config['rango_fin_sueldo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['rango_fin_sueldo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['rango_fin_sueldo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['rango_fin_sueldo']['symbol_mon'] = '';
      $this->field_config['rango_fin_sueldo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['rango_fin_sueldo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- fecha_creacion
      $this->field_config['fecha_creacion']                 = array();
      $this->field_config['fecha_creacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_creacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_creacion']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_creacion']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_creacion');
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha_vigencia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_vigencia');
          }
          if ('validate_salario_minimo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'salario_minimo');
          }
          if ('validate_smlv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'smlv');
          }
          if ('validate_act_novedad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'act_novedad');
          }
          if ('validate_linea_neg' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'linea_neg');
          }
          if ('validate_cargos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cargos');
          }
          if ('validate_empleado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empleado');
          }
          if ('validate_por_increment' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'por_increment');
          }
          if ('validate_rango_ini_sueldo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rango_ini_sueldo');
          }
          if ('validate_rango_fin_sueldo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rango_fin_sueldo');
          }
          if ('validate_fecha_creacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_creacion');
          }
          if ('validate_usuario_id' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'usuario_id');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          form_sueldo_empleados_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_cargos_onchange' == $this->NM_ajax_opcao)
          {
              $this->cargos_onChange();
          }
          if ('event_salario_minimo_onclick' == $this->NM_ajax_opcao)
          {
              $this->salario_minimo_onClick();
          }
          form_sueldo_empleados_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->salario_minimo))
          {
              $x = 0; 
              $this->salario_minimo_1 = $this->salario_minimo;
              $this->salario_minimo = ""; 
              if ($this->salario_minimo_1 != "") 
              { 
                  foreach ($this->salario_minimo_1 as $dados_salario_minimo_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->salario_minimo .= ";";
                      } 
                      $this->salario_minimo .= $dados_salario_minimo_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->act_novedad))
          {
              $x = 0; 
              $this->act_novedad_1 = $this->act_novedad;
              $this->act_novedad = ""; 
              if ($this->act_novedad_1 != "") 
              { 
                  foreach ($this->act_novedad_1 as $dados_act_novedad_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->act_novedad .= ";";
                      } 
                      $this->act_novedad .= $dados_act_novedad_1;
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
              form_sueldo_empleados_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_sueldo_empleados_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_sueldo_empleados_mob_pack_ajax_response();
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
          form_sueldo_empleados_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_sueldo_empleados_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Incremento sueldos") ?></TITLE>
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
<form name="Fdown" method="get" action="form_sueldo_empleados_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_sueldo_empleados_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_sueldo_empleados_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_sueldo_empleados_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_sueldo_empleados_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_sueldo_empleados_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_sueldo_empleados_mob_pack_ajax_response();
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
   function sc_btn_fin() 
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
      var sc_userSweetAlertDisplayed = false;
    </SCRIPT>
    <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<?php
include_once("form_sueldo_empleados_mob_sajax_js.php");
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
      $varloc_btn_php = array();
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->cargos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos']))
          {
              $varloc_btn_php['cargos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->cargos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos']))
          {
              $varloc_btn_php['cargos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->empleado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado']))
          {
              $varloc_btn_php['empleado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->empleado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado']))
          {
              $varloc_btn_php['empleado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->smlv) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv']))
          {
              $varloc_btn_php['smlv'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['smlv'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id'];
          }
          if (!isset($this->por_increment) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['por_increment']))
          {
              $varloc_btn_php['por_increment'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['por_increment'];
          }
          if (!isset($this->rango_ini_sueldo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_ini_sueldo']))
          {
              $varloc_btn_php['rango_ini_sueldo'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_ini_sueldo'];
          }
          if (!isset($this->rango_fin_sueldo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_fin_sueldo']))
          {
              $varloc_btn_php['rango_fin_sueldo'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_fin_sueldo'];
          }
          if (!isset($this->rango_ini_sueldo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_ini_sueldo']))
          {
              $varloc_btn_php['rango_ini_sueldo'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_ini_sueldo'];
          }
          if (!isset($this->rango_fin_sueldo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_fin_sueldo']))
          {
              $varloc_btn_php['rango_fin_sueldo'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['rango_fin_sueldo'];
          }
          if (!isset($this->por_increment) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['por_increment']))
          {
              $varloc_btn_php['por_increment'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['por_increment'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->cargos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos']))
          {
              $varloc_btn_php['cargos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos'];
          }
          if (!isset($this->cargos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos']))
          {
              $varloc_btn_php['cargos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['cargos'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->empleado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado']))
          {
              $varloc_btn_php['empleado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado'];
          }
          if (!isset($this->empleado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado']))
          {
              $varloc_btn_php['empleado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['empleado'];
          }
          if (!isset($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg']))
          {
              $varloc_btn_php['linea_neg'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['linea_neg'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form']['id'];
          }
      }
      $nm_f_saida = "form_sueldo_empleados_mob.php";
      nm_limpa_data($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_sep']) ; 
      if (!empty($this->field_config['smlv']['symbol_dec']))
      {
          $this->sc_remove_currency($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp'], $this->field_config['smlv']['symbol_mon']); 
          nm_limpa_valor($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['por_increment']['symbol_dec']))
      {
          nm_limpa_valor($this->por_increment, $this->field_config['por_increment']['symbol_dec'], $this->field_config['por_increment']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['rango_ini_sueldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp'], $this->field_config['rango_ini_sueldo']['symbol_mon']); 
          nm_limpa_valor($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['rango_fin_sueldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp'], $this->field_config['rango_fin_sueldo']['symbol_mon']); 
          nm_limpa_valor($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp']) ; 
      }
      nm_limpa_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_sep']) ; 
      nm_limpa_hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion']['time_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
   
      $nm_select = "select estado,salario_minimo,act_novedad from sueldo_empleados where id=$this->id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse = array();
     if ($this->id != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dse = false;
          $this->dse_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$est=$this->dse[0][0];
$sal=$this->dse[0][1];
$actualizar_nov=$this->dse[0][2];


if($est==1){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Incremento finalizado no se puede finalizar nuevamente";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_sueldo_empleados_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Incremento finalizado no se puede finalizar nuevamente";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_fin();
    return;
}
}else{	

	if($sal==1){
		if($this->linea_neg  !=0){
			if($this->cargos  != 0){
				
     $nm_select ="UPDATE empleados set salario = $this->smlv  where activo=1 and salario < $this->smlv   				and Cargo=$this->cargos  and empresa=$this->linea_neg "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			}else{
				if($this->empleado !=0 ){
					
     $nm_select ="UPDATE empleados set salario = $this->smlv  where id_t=$this->empleado "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}else{
					
     $nm_select ="UPDATE empleados set salario = $this->smlv  where activo=1 and salario < $this->smlv   					and empresa=$this->linea_neg "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}

			}
		}else{
			
     $nm_select ="UPDATE empleados set salario = $this->smlv  where salario < $this->smlv  and  activo=1"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		
     $nm_select ="UPDATE sueldo_empleados set estado = 1 where id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


	}else{

		if($this->por_increment  > 0){
			if($this->rango_ini_sueldo  > 0 and $this->rango_fin_sueldo  >0){
				$cond= " and salario between $this->rango_ini_sueldo  and $this->rango_fin_sueldo ";
			}else{
				$cond='';
			}
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Porcentaje de incremento igual a cero";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_sueldo_empleados_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Porcentaje de incremento igual a cero";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_fin();
    return;
}
}

		$inc=(($this->por_increment /100)+1);
		if($this->linea_neg  !=0){
			if($this->cargos  != 0){
				
     $nm_select ="UPDATE empleados set salario = round(salario*$inc) where activo=1 and Cargo=$this->cargos  and  			empresa=$this->linea_neg  $cond"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			}else{
				if($this->empleado !=0 ){
					
     $nm_select ="UPDATE empleados set salario = round(salario*$inc) where id_t=$this->empleado  $cond"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}else{
					
     $nm_select ="UPDATE empleados set salario = round(salario*$inc) where activo=1 and empresa=$this->linea_neg  							$cond"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}
			}

		}else{
			
     $nm_select ="UPDATE empleados set salario = round(salario*$inc) where activo=1 $cond"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}

		
     $nm_select ="UPDATE sueldo_empleados set estado = 1 where id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}

	if($actualizar_nov==1){
		$this->actualizar_novedades();
	}	

}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_fin(); 
   }
   function SC_exit_fin() 
   {
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="id" value="<?php echo $this->form_encode_input($this->id) ?>"/>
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
           case 'fecha_vigencia':
               return "Incremento a partir de:";
               break;
           case 'salario_minimo':
               return "Aumento salario mínimo?";
               break;
           case 'smlv':
               return "SMLV";
               break;
           case 'act_novedad':
               return "Actualizar novedades no liquidadas?";
               break;
           case 'linea_neg':
               return "Linea Negocio";
               break;
           case 'cargos':
               return "Cargos";
               break;
           case 'empleado':
               return "Empleado";
               break;
           case 'por_increment':
               return "Procentaje de incremento (%)";
               break;
           case 'rango_ini_sueldo':
               return "Rango de sueldo inicial";
               break;
           case 'rango_fin_sueldo':
               return "Rango de sueldo final";
               break;
           case 'fecha_creacion':
               return "Fecha Creacion";
               break;
           case 'usuario_id':
               return "Usuario Id";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'id':
               return "Id";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_sueldo_empleados_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_sueldo_empleados_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_sueldo_empleados_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_sueldo_empleados_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha_vigencia' == $filtro)
        $this->ValidateField_fecha_vigencia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'salario_minimo' == $filtro)
        $this->ValidateField_salario_minimo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'smlv' == $filtro)
        $this->ValidateField_smlv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'act_novedad' == $filtro)
        $this->ValidateField_act_novedad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'linea_neg' == $filtro)
        $this->ValidateField_linea_neg($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cargos' == $filtro)
        $this->ValidateField_cargos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empleado' == $filtro)
        $this->ValidateField_empleado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'por_increment' == $filtro)
        $this->ValidateField_por_increment($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rango_ini_sueldo' == $filtro)
        $this->ValidateField_rango_ini_sueldo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rango_fin_sueldo' == $filtro)
        $this->ValidateField_rango_fin_sueldo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_creacion' == $filtro)
        $this->ValidateField_fecha_creacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'usuario_id' == $filtro)
        $this->ValidateField_usuario_id($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
//-- converter datas   
          $this->nm_converte_datas();
//---

      if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
      {
      $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
$this->ifUserNotLoggedRedirToAppLogin();


$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off'; 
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

    function ValidateField_fecha_vigencia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_vigencia']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_vigencia']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_vigencia']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_vigencia']['date_sep']) ; 
          if (trim($this->fecha_vigencia) != "")  
          { 
              if ($teste_validade->Data($this->fecha_vigencia, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Incremento a partir de:; " ; 
                  if (!isset($Campos_Erros['fecha_vigencia']))
                  {
                      $Campos_Erros['fecha_vigencia'] = array();
                  }
                  $Campos_Erros['fecha_vigencia'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_vigencia']) || !is_array($this->NM_ajax_info['errList']['fecha_vigencia']))
                  {
                      $this->NM_ajax_info['errList']['fecha_vigencia'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_vigencia'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['php_cmp_required']['fecha_vigencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['php_cmp_required']['fecha_vigencia'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Incremento a partir de:" ; 
              if (!isset($Campos_Erros['fecha_vigencia']))
              {
                  $Campos_Erros['fecha_vigencia'] = array();
              }
              $Campos_Erros['fecha_vigencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_vigencia']) || !is_array($this->NM_ajax_info['errList']['fecha_vigencia']))
                  {
                      $this->NM_ajax_info['errList']['fecha_vigencia'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_vigencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_vigencia']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_vigencia';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_vigencia

    function ValidateField_salario_minimo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->salario_minimo == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->salario_minimo))
          {
              $x = 0; 
              $this->salario_minimo_1 = array(); 
              foreach ($this->salario_minimo as $ind => $dados_salario_minimo_1 ) 
              {
                  if ($dados_salario_minimo_1 != "") 
                  {
                      $this->salario_minimo_1[] = $dados_salario_minimo_1;
                  } 
              } 
              $this->salario_minimo = ""; 
              foreach ($this->salario_minimo_1 as $dados_salario_minimo_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->salario_minimo .= ";";
                   } 
                   $this->salario_minimo .= $dados_salario_minimo_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->salario_minimo === "" || is_null($this->salario_minimo))  
      { 
          $this->salario_minimo = 0;
          $this->sc_force_zero[] = 'salario_minimo';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'salario_minimo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_salario_minimo

    function ValidateField_smlv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->smlv === "" || is_null($this->smlv))  
      { 
          $this->smlv = 0;
          $this->sc_force_zero[] = 'smlv';
      } 
      if (!empty($this->field_config['smlv']['symbol_dec']))
      {
          $this->sc_remove_currency($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp'], $this->field_config['smlv']['symbol_mon']); 
          nm_limpa_valor($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp']) ; 
          if ('.' == substr($this->smlv, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->smlv, 1)))
              {
                  $this->smlv = '';
              }
              else
              {
                  $this->smlv = '0' . $this->smlv;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->smlv != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->smlv) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "SMLV: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['smlv']))
                  {
                      $Campos_Erros['smlv'] = array();
                  }
                  $Campos_Erros['smlv'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['smlv']) || !is_array($this->NM_ajax_info['errList']['smlv']))
                  {
                      $this->NM_ajax_info['errList']['smlv'] = array();
                  }
                  $this->NM_ajax_info['errList']['smlv'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->smlv, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "SMLV; " ; 
                  if (!isset($Campos_Erros['smlv']))
                  {
                      $Campos_Erros['smlv'] = array();
                  }
                  $Campos_Erros['smlv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['smlv']) || !is_array($this->NM_ajax_info['errList']['smlv']))
                  {
                      $this->NM_ajax_info['errList']['smlv'] = array();
                  }
                  $this->NM_ajax_info['errList']['smlv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'smlv';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_smlv

    function ValidateField_act_novedad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->act_novedad == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->act_novedad))
          {
              $x = 0; 
              $this->act_novedad_1 = array(); 
              foreach ($this->act_novedad as $ind => $dados_act_novedad_1 ) 
              {
                  if ($dados_act_novedad_1 != "") 
                  {
                      $this->act_novedad_1[] = $dados_act_novedad_1;
                  } 
              } 
              $this->act_novedad = ""; 
              foreach ($this->act_novedad_1 as $dados_act_novedad_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->act_novedad .= ";";
                   } 
                   $this->act_novedad .= $dados_act_novedad_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->act_novedad === "" || is_null($this->act_novedad))  
      { 
          $this->act_novedad = 0;
          $this->sc_force_zero[] = 'act_novedad';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'act_novedad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_act_novedad

    function ValidateField_linea_neg(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->linea_neg == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['php_cmp_required']['linea_neg']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['php_cmp_required']['linea_neg'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Linea Negocio" ; 
          if (!isset($Campos_Erros['linea_neg']))
          {
              $Campos_Erros['linea_neg'] = array();
          }
          $Campos_Erros['linea_neg'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['linea_neg']) || !is_array($this->NM_ajax_info['errList']['linea_neg']))
          {
              $this->NM_ajax_info['errList']['linea_neg'] = array();
          }
          $this->NM_ajax_info['errList']['linea_neg'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->linea_neg) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']) && !in_array($this->linea_neg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['linea_neg']))
              {
                  $Campos_Erros['linea_neg'] = array();
              }
              $Campos_Erros['linea_neg'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['linea_neg']) || !is_array($this->NM_ajax_info['errList']['linea_neg']))
              {
                  $this->NM_ajax_info['errList']['linea_neg'] = array();
              }
              $this->NM_ajax_info['errList']['linea_neg'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'linea_neg';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_linea_neg

    function ValidateField_cargos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->cargos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']) && !in_array($this->cargos, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cargos']))
                   {
                       $Campos_Erros['cargos'] = array();
                   }
                   $Campos_Erros['cargos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cargos']) || !is_array($this->NM_ajax_info['errList']['cargos']))
                   {
                       $this->NM_ajax_info['errList']['cargos'] = array();
                   }
                   $this->NM_ajax_info['errList']['cargos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cargos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cargos

    function ValidateField_empleado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->empleado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']) && !in_array($this->empleado, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['empleado']))
                   {
                       $Campos_Erros['empleado'] = array();
                   }
                   $Campos_Erros['empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['empleado']) || !is_array($this->NM_ajax_info['errList']['empleado']))
                   {
                       $this->NM_ajax_info['errList']['empleado'] = array();
                   }
                   $this->NM_ajax_info['errList']['empleado'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'empleado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_empleado

    function ValidateField_por_increment(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->por_increment === "" || is_null($this->por_increment))  
      { 
          $this->por_increment = 0;
          $this->sc_force_zero[] = 'por_increment';
      } 
      if (!empty($this->field_config['por_increment']['symbol_dec']))
      {
          nm_limpa_valor($this->por_increment, $this->field_config['por_increment']['symbol_dec'], $this->field_config['por_increment']['symbol_grp']) ; 
          if ('.' == substr($this->por_increment, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->por_increment, 1)))
              {
                  $this->por_increment = '';
              }
              else
              {
                  $this->por_increment = '0' . $this->por_increment;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->por_increment != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->por_increment) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Procentaje de incremento (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['por_increment']))
                  {
                      $Campos_Erros['por_increment'] = array();
                  }
                  $Campos_Erros['por_increment'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['por_increment']) || !is_array($this->NM_ajax_info['errList']['por_increment']))
                  {
                      $this->NM_ajax_info['errList']['por_increment'] = array();
                  }
                  $this->NM_ajax_info['errList']['por_increment'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->por_increment, 6, 5, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Procentaje de incremento (%); " ; 
                  if (!isset($Campos_Erros['por_increment']))
                  {
                      $Campos_Erros['por_increment'] = array();
                  }
                  $Campos_Erros['por_increment'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['por_increment']) || !is_array($this->NM_ajax_info['errList']['por_increment']))
                  {
                      $this->NM_ajax_info['errList']['por_increment'] = array();
                  }
                  $this->NM_ajax_info['errList']['por_increment'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'por_increment';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_por_increment

    function ValidateField_rango_ini_sueldo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rango_ini_sueldo === "" || is_null($this->rango_ini_sueldo))  
      { 
          $this->rango_ini_sueldo = 0;
          $this->sc_force_zero[] = 'rango_ini_sueldo';
      } 
      if (!empty($this->field_config['rango_ini_sueldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp'], $this->field_config['rango_ini_sueldo']['symbol_mon']); 
          nm_limpa_valor($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp']) ; 
          if ('.' == substr($this->rango_ini_sueldo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->rango_ini_sueldo, 1)))
              {
                  $this->rango_ini_sueldo = '';
              }
              else
              {
                  $this->rango_ini_sueldo = '0' . $this->rango_ini_sueldo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->rango_ini_sueldo != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->rango_ini_sueldo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Rango de sueldo inicial: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['rango_ini_sueldo']))
                  {
                      $Campos_Erros['rango_ini_sueldo'] = array();
                  }
                  $Campos_Erros['rango_ini_sueldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['rango_ini_sueldo']) || !is_array($this->NM_ajax_info['errList']['rango_ini_sueldo']))
                  {
                      $this->NM_ajax_info['errList']['rango_ini_sueldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['rango_ini_sueldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->rango_ini_sueldo, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Rango de sueldo inicial; " ; 
                  if (!isset($Campos_Erros['rango_ini_sueldo']))
                  {
                      $Campos_Erros['rango_ini_sueldo'] = array();
                  }
                  $Campos_Erros['rango_ini_sueldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['rango_ini_sueldo']) || !is_array($this->NM_ajax_info['errList']['rango_ini_sueldo']))
                  {
                      $this->NM_ajax_info['errList']['rango_ini_sueldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['rango_ini_sueldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rango_ini_sueldo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rango_ini_sueldo

    function ValidateField_rango_fin_sueldo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rango_fin_sueldo === "" || is_null($this->rango_fin_sueldo))  
      { 
          $this->rango_fin_sueldo = 0;
          $this->sc_force_zero[] = 'rango_fin_sueldo';
      } 
      if (!empty($this->field_config['rango_fin_sueldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp'], $this->field_config['rango_fin_sueldo']['symbol_mon']); 
          nm_limpa_valor($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp']) ; 
          if ('.' == substr($this->rango_fin_sueldo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->rango_fin_sueldo, 1)))
              {
                  $this->rango_fin_sueldo = '';
              }
              else
              {
                  $this->rango_fin_sueldo = '0' . $this->rango_fin_sueldo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->rango_fin_sueldo != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->rango_fin_sueldo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Rango de sueldo final: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['rango_fin_sueldo']))
                  {
                      $Campos_Erros['rango_fin_sueldo'] = array();
                  }
                  $Campos_Erros['rango_fin_sueldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['rango_fin_sueldo']) || !is_array($this->NM_ajax_info['errList']['rango_fin_sueldo']))
                  {
                      $this->NM_ajax_info['errList']['rango_fin_sueldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['rango_fin_sueldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->rango_fin_sueldo, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Rango de sueldo final; " ; 
                  if (!isset($Campos_Erros['rango_fin_sueldo']))
                  {
                      $Campos_Erros['rango_fin_sueldo'] = array();
                  }
                  $Campos_Erros['rango_fin_sueldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['rango_fin_sueldo']) || !is_array($this->NM_ajax_info['errList']['rango_fin_sueldo']))
                  {
                      $this->NM_ajax_info['errList']['rango_fin_sueldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['rango_fin_sueldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rango_fin_sueldo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rango_fin_sueldo

    function ValidateField_fecha_creacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_creacion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_creacion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_creacion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_creacion']['date_sep']) ; 
          if (trim($this->fecha_creacion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_creacion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Creacion; " ; 
                  if (!isset($Campos_Erros['fecha_creacion']))
                  {
                      $Campos_Erros['fecha_creacion'] = array();
                  }
                  $Campos_Erros['fecha_creacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_creacion']) || !is_array($this->NM_ajax_info['errList']['fecha_creacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_creacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_creacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_creacion']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_creacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
      nm_limpa_hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion_hora']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['fecha_creacion_hora']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['fecha_creacion_hora']['time_sep']) ; 
          if (trim($this->fecha_creacion_hora) != "")  
          { 
              if ($teste_validade->Hora($this->fecha_creacion_hora, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Creacion; " ; 
                  if (!isset($Campos_Erros['fecha_creacion_hora']))
                  {
                      $Campos_Erros['fecha_creacion_hora'] = array();
                  }
                  $Campos_Erros['fecha_creacion_hora'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_creacion']) || !is_array($this->NM_ajax_info['errList']['fecha_creacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_creacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_creacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
      if (isset($Campos_Erros['fecha_creacion']) && isset($Campos_Erros['fecha_creacion_hora']))
      {
          $this->removeDuplicateDttmError($Campos_Erros['fecha_creacion'], $Campos_Erros['fecha_creacion_hora']);
          if (empty($Campos_Erros['fecha_creacion_hora']))
          {
              unset($Campos_Erros['fecha_creacion_hora']);
          }
          if (isset($this->NM_ajax_info['errList']['fecha_creacion']))
          {
              $this->NM_ajax_info['errList']['fecha_creacion'] = array_unique($this->NM_ajax_info['errList']['fecha_creacion']);
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_creacion_hora';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_creacion_hora

    function ValidateField_usuario_id(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->usuario_id) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Usuario Id " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['usuario_id']))
              {
                  $Campos_Erros['usuario_id'] = array();
              }
              $Campos_Erros['usuario_id'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['usuario_id']) || !is_array($this->NM_ajax_info['errList']['usuario_id']))
              {
                  $this->NM_ajax_info['errList']['usuario_id'] = array();
              }
              $this->NM_ajax_info['errList']['usuario_id'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'usuario_id';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_usuario_id

    function ValidateField_estado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->estado != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->estado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Estado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->estado, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Estado; " ; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'estado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_estado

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
    $this->nmgp_dados_form['fecha_vigencia'] = (strlen(trim($this->fecha_vigencia)) > 19) ? str_replace(".", ":", $this->fecha_vigencia) : trim($this->fecha_vigencia);
    $this->nmgp_dados_form['salario_minimo'] = $this->salario_minimo;
    $this->nmgp_dados_form['smlv'] = $this->smlv;
    $this->nmgp_dados_form['act_novedad'] = $this->act_novedad;
    $this->nmgp_dados_form['linea_neg'] = $this->linea_neg;
    $this->nmgp_dados_form['cargos'] = $this->cargos;
    $this->nmgp_dados_form['empleado'] = $this->empleado;
    $this->nmgp_dados_form['por_increment'] = $this->por_increment;
    $this->nmgp_dados_form['rango_ini_sueldo'] = $this->rango_ini_sueldo;
    $this->nmgp_dados_form['rango_fin_sueldo'] = $this->rango_fin_sueldo;
    $this->nmgp_dados_form['fecha_creacion'] = $this->fecha_creacion;
    $this->nmgp_dados_form['usuario_id'] = $this->usuario_id;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['id'] = $this->id;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_vigencia'] = $this->fecha_vigencia;
      nm_limpa_data($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_sep']) ; 
      $this->Before_unformat['smlv'] = $this->smlv;
      if (!empty($this->field_config['smlv']['symbol_dec']))
      {
         $this->sc_remove_currency($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp'], $this->field_config['smlv']['symbol_mon']);
         nm_limpa_valor($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp']);
      }
      $this->Before_unformat['por_increment'] = $this->por_increment;
      if (!empty($this->field_config['por_increment']['symbol_dec']))
      {
         nm_limpa_valor($this->por_increment, $this->field_config['por_increment']['symbol_dec'], $this->field_config['por_increment']['symbol_grp']);
      }
      $this->Before_unformat['rango_ini_sueldo'] = $this->rango_ini_sueldo;
      if (!empty($this->field_config['rango_ini_sueldo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp'], $this->field_config['rango_ini_sueldo']['symbol_mon']);
         nm_limpa_valor($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp']);
      }
      $this->Before_unformat['rango_fin_sueldo'] = $this->rango_fin_sueldo;
      if (!empty($this->field_config['rango_fin_sueldo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp'], $this->field_config['rango_fin_sueldo']['symbol_mon']);
         nm_limpa_valor($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp']);
      }
      $this->Before_unformat['fecha_creacion'] = $this->fecha_creacion;
      $this->Before_unformat['fecha_creacion_hora'] = $this->fecha_creacion_hora;
      nm_limpa_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_sep']) ; 
      nm_limpa_hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion']['time_sep']) ; 
      $this->Before_unformat['estado'] = $this->estado;
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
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
      if ($Nome_Campo == "smlv")
      {
          if (!empty($this->field_config['smlv']['symbol_dec']))
          {
             $this->sc_remove_currency($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp'], $this->field_config['smlv']['symbol_mon']);
             nm_limpa_valor($this->smlv, $this->field_config['smlv']['symbol_dec'], $this->field_config['smlv']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "por_increment")
      {
          if (!empty($this->field_config['por_increment']['symbol_dec']))
          {
             nm_limpa_valor($this->por_increment, $this->field_config['por_increment']['symbol_dec'], $this->field_config['por_increment']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "rango_ini_sueldo")
      {
          if (!empty($this->field_config['rango_ini_sueldo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp'], $this->field_config['rango_ini_sueldo']['symbol_mon']);
             nm_limpa_valor($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_dec'], $this->field_config['rango_ini_sueldo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "rango_fin_sueldo")
      {
          if (!empty($this->field_config['rango_fin_sueldo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp'], $this->field_config['rango_fin_sueldo']['symbol_mon']);
             nm_limpa_valor($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_dec'], $this->field_config['rango_fin_sueldo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_vigencia) && 'null' != $this->fecha_vigencia) || (!empty($format_fields) && isset($format_fields['fecha_vigencia'])))
      {
          nm_volta_data($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_format'], $this->field_config['fecha_vigencia']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_vigencia || '' == $this->fecha_vigencia)
      {
          $this->fecha_vigencia = '';
      }
      if ('' !== $this->smlv || (!empty($format_fields) && isset($format_fields['smlv'])))
      {
          nmgp_Form_Num_Val($this->smlv, $this->field_config['smlv']['symbol_grp'], $this->field_config['smlv']['symbol_dec'], "2", "S", $this->field_config['smlv']['format_neg'], "", "", "-", $this->field_config['smlv']['symbol_fmt']) ; 
      }
      if ('' !== $this->por_increment || (!empty($format_fields) && isset($format_fields['por_increment'])))
      {
          nmgp_Form_Num_Val($this->por_increment, $this->field_config['por_increment']['symbol_grp'], $this->field_config['por_increment']['symbol_dec'], "5", "S", $this->field_config['por_increment']['format_neg'], "", "", "-", $this->field_config['por_increment']['symbol_fmt']) ; 
      }
      if ('' !== $this->rango_ini_sueldo || (!empty($format_fields) && isset($format_fields['rango_ini_sueldo'])))
      {
          nmgp_Form_Num_Val($this->rango_ini_sueldo, $this->field_config['rango_ini_sueldo']['symbol_grp'], $this->field_config['rango_ini_sueldo']['symbol_dec'], "2", "S", $this->field_config['rango_ini_sueldo']['format_neg'], "", "", "-", $this->field_config['rango_ini_sueldo']['symbol_fmt']) ; 
      }
      if ('' !== $this->rango_fin_sueldo || (!empty($format_fields) && isset($format_fields['rango_fin_sueldo'])))
      {
          nmgp_Form_Num_Val($this->rango_fin_sueldo, $this->field_config['rango_fin_sueldo']['symbol_grp'], $this->field_config['rango_fin_sueldo']['symbol_dec'], "2", "S", $this->field_config['rango_fin_sueldo']['format_neg'], "", "", "-", $this->field_config['rango_fin_sueldo']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_creacion) && 'null' != $this->fecha_creacion) || (!empty($format_fields) && isset($format_fields['fecha_creacion'])))
      {
          $nm_separa_data = strpos($this->field_config['fecha_creacion']['date_format'], ";") ;
          $guarda_format_hora = $this->field_config['fecha_creacion']['date_format'];
          $this->field_config['fecha_creacion']['date_format'] = substr($this->field_config['fecha_creacion']['date_format'], 0, $nm_separa_data) ;
          $separador = strpos($this->fecha_creacion, " ") ; 
          $this->fecha_creacion_hora = substr($this->fecha_creacion, $separador + 1) ; 
          $this->fecha_creacion = substr($this->fecha_creacion, 0, $separador) ; 
          nm_volta_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_creacion, $this->field_config['fecha_creacion']['date_format'], $this->field_config['fecha_creacion']['date_sep']) ;  
          $this->field_config['fecha_creacion']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_volta_hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion']['date_format']) ; 
          nmgp_Form_Hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion']['date_format'], $this->field_config['fecha_creacion']['time_sep']) ;  
          $this->field_config['fecha_creacion']['date_format'] = $guarda_format_hora ;
      }
      elseif ('null' == $this->fecha_creacion || '' == $this->fecha_creacion)
      {
          $this->fecha_creacion_hora = '';
          $this->fecha_creacion = '';
      }
      if ('' !== $this->estado || (!empty($format_fields) && isset($format_fields['estado'])))
      {
          nmgp_Form_Num_Val($this->estado, $this->field_config['estado']['symbol_grp'], $this->field_config['estado']['symbol_dec'], "0", "S", $this->field_config['estado']['format_neg'], "", "", "-", $this->field_config['estado']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_vigencia']['date_format'];
      if ($this->fecha_vigencia != "")  
      { 
          nm_conv_data($this->fecha_vigencia, $this->field_config['fecha_vigencia']['date_format']) ; 
          $this->fecha_vigencia_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_vigencia_hora = substr($this->fecha_vigencia_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_vigencia_hora = substr($this->fecha_vigencia_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_vigencia_hora = substr($this->fecha_vigencia_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_vigencia_hora = substr($this->fecha_vigencia_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_vigencia_hora = substr($this->fecha_vigencia_hora, 0, -4);
          }
      } 
      if ($this->fecha_vigencia == "" && $use_null)  
      { 
          $this->fecha_vigencia = "null" ; 
      } 
      $this->field_config['fecha_vigencia']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_creacion']['date_format'];
      if ($this->fecha_creacion != "")  
      { 
          $nm_separa_data = strpos($this->field_config['fecha_creacion']['date_format'], ";") ;
          $this->field_config['fecha_creacion']['date_format'] = substr($this->field_config['fecha_creacion']['date_format'], 0, $nm_separa_data) ;
          nm_conv_data($this->fecha_creacion, $this->field_config['fecha_creacion']['date_format']) ; 
          if ('pdo_sqlsrv' == strtolower($this->Ini->nm_tpbanco) || 'pdo_dblib' == strtolower($this->Ini->nm_tpbanco))
          {
              $this->fecha_creacion = str_replace('-', '', $this->fecha_creacion);
          }
          $this->field_config['fecha_creacion']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_conv_hora($this->fecha_creacion_hora, $this->field_config['fecha_creacion']['date_format']) ; 
          if ($this->fecha_creacion_hora == "" )  
          { 
              $this->fecha_creacion_hora = "00:00:00:000" ; 
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4) . "." . substr($this->fecha_creacion_hora, -3);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $this->fecha_creacion_hora = substr($this->fecha_creacion_hora, 0, -4);
          }
          if ($this->fecha_creacion != "")  
          { 
              $this->fecha_creacion .= " " . $this->fecha_creacion_hora ; 
          }
      } 
      $this->field_config['fecha_creacion']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha_vigencia();
          $this->ajax_return_values_salario_minimo();
          $this->ajax_return_values_smlv();
          $this->ajax_return_values_act_novedad();
          $this->ajax_return_values_linea_neg();
          $this->ajax_return_values_cargos();
          $this->ajax_return_values_empleado();
          $this->ajax_return_values_por_increment();
          $this->ajax_return_values_rango_ini_sueldo();
          $this->ajax_return_values_rango_fin_sueldo();
          $this->ajax_return_values_fecha_creacion();
          $this->ajax_return_values_usuario_id();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_id();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id']['keyVal'] = form_sueldo_empleados_mob_pack_protect_string($this->nmgp_dados_form['id']);
          }
   } // ajax_return_values

          //----- fecha_vigencia
   function ajax_return_values_fecha_vigencia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_vigencia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_vigencia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_vigencia'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- salario_minimo
   function ajax_return_values_salario_minimo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("salario_minimo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->salario_minimo);
              $aLookup = array();
              $this->_tmp_lookup_salario_minimo = $this->salario_minimo;

$aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_sueldo_empleados_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_salario_minimo'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['salario_minimo']) && !empty($this->NM_ajax_info['select_html']['salario_minimo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['salario_minimo']);
          }
          $this->NM_ajax_info['fldList']['salario_minimo'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-salario_minimo',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['salario_minimo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['salario_minimo']['valList'][$i] = form_sueldo_empleados_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['salario_minimo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['salario_minimo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['salario_minimo']['labList'] = $aLabel;
          }
   }

          //----- smlv
   function ajax_return_values_smlv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("smlv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->smlv);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['smlv'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- act_novedad
   function ajax_return_values_act_novedad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("act_novedad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->act_novedad);
              $aLookup = array();
              $this->_tmp_lookup_act_novedad = $this->act_novedad;

$aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_sueldo_empleados_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_act_novedad'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['act_novedad']) && !empty($this->NM_ajax_info['select_html']['act_novedad']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['act_novedad']);
          }
          $this->NM_ajax_info['fldList']['act_novedad'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-act_novedad',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['act_novedad']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['act_novedad']['valList'][$i] = form_sueldo_empleados_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['act_novedad']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['act_novedad']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['act_novedad']['labList'] = $aLabel;
          }
   }

          //----- linea_neg
   function ajax_return_values_linea_neg($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("linea_neg", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->linea_neg);
              $aLookup = array();
              $this->_tmp_lookup_linea_neg = $this->linea_neg;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array(); 
}
$aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_sueldo_empleados_mob_pack_protect_string('Todos')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   $salario_minimo_val_str = "";
   if (!empty($this->salario_minimo))
   {
       if (is_array($this->salario_minimo))
       {
           $Tmp_array = $this->salario_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->salario_minimo);
       }
       $salario_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salario_minimo_val_str)
          {
             $salario_minimo_val_str .= ", ";
          }
          $salario_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $act_novedad_val_str = "";
   if (!empty($this->act_novedad))
   {
       if (is_array($this->act_novedad))
       {
           $Tmp_array = $this->act_novedad;
       }
       else
       {
           $Tmp_array = explode(";", $this->act_novedad);
       }
       $act_novedad_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $act_novedad_val_str)
          {
             $act_novedad_val_str .= ", ";
          }
          $act_novedad_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'][] = $rs->fields[0];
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
          $sSelComp = "name=\"linea_neg\"";
          if (isset($this->NM_ajax_info['select_html']['linea_neg']) && !empty($this->NM_ajax_info['select_html']['linea_neg']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['linea_neg']);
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

                  if ($this->linea_neg == $sValue)
                  {
                      $this->_tmp_lookup_linea_neg = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['linea_neg'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['linea_neg']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['linea_neg']['valList'][$i] = form_sueldo_empleados_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['linea_neg']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['linea_neg']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['linea_neg']['labList'] = $aLabel;
          }
   }

          //----- cargos
   function ajax_return_values_cargos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cargos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cargos);
              $aLookup = array();
              $this->_tmp_lookup_cargos = $this->cargos;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array(); 
}
$aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_sueldo_empleados_mob_pack_protect_string('Todos')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   $salario_minimo_val_str = "";
   if (!empty($this->salario_minimo))
   {
       if (is_array($this->salario_minimo))
       {
           $Tmp_array = $this->salario_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->salario_minimo);
       }
       $salario_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salario_minimo_val_str)
          {
             $salario_minimo_val_str .= ", ";
          }
          $salario_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $act_novedad_val_str = "";
   if (!empty($this->act_novedad))
   {
       if (is_array($this->act_novedad))
       {
           $Tmp_array = $this->act_novedad;
       }
       else
       {
           $Tmp_array = explode(";", $this->act_novedad);
       }
       $act_novedad_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $act_novedad_val_str)
          {
             $act_novedad_val_str .= ", ";
          }
          $act_novedad_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cargos\"";
          if (isset($this->NM_ajax_info['select_html']['cargos']) && !empty($this->NM_ajax_info['select_html']['cargos']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cargos']);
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

                  if ($this->cargos == $sValue)
                  {
                      $this->_tmp_lookup_cargos = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['cargos'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cargos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cargos']['valList'][$i] = form_sueldo_empleados_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cargos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cargos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cargos']['labList'] = $aLabel;
          }
   }

          //----- empleado
   function ajax_return_values_empleado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empleado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empleado);
              $aLookup = array();
              $this->_tmp_lookup_empleado = $this->empleado;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array(); 
}
$aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_sueldo_empleados_mob_pack_protect_string('Todos')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'][] = '0';
if ($this->linea_neg != "")
{ 
   $this->nm_clear_val("linea_neg");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido)  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_sueldo_empleados_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'][] = $rs->fields[0];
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
          $sSelComp = "name=\"empleado\"";
          if (isset($this->NM_ajax_info['select_html']['empleado']) && !empty($this->NM_ajax_info['select_html']['empleado']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['empleado']);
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

                  if ($this->empleado == $sValue)
                  {
                      $this->_tmp_lookup_empleado = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['empleado'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['empleado']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['empleado']['valList'][$i] = form_sueldo_empleados_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['empleado']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['empleado']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['empleado']['labList'] = $aLabel;
          }
   }

          //----- por_increment
   function ajax_return_values_por_increment($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("por_increment", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->por_increment);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['por_increment'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- rango_ini_sueldo
   function ajax_return_values_rango_ini_sueldo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rango_ini_sueldo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rango_ini_sueldo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['rango_ini_sueldo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- rango_fin_sueldo
   function ajax_return_values_rango_fin_sueldo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rango_fin_sueldo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rango_fin_sueldo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['rango_fin_sueldo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_creacion
   function ajax_return_values_fecha_creacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_creacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_creacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_creacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->fecha_creacion . ' ' . $this->fecha_creacion_hora),
              );
          }
   }

          //----- usuario_id
   function ajax_return_values_usuario_id($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("usuario_id", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->usuario_id);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['usuario_id'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- estado
   function ajax_return_values_estado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['estado'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['upload_dir'][$fieldName][] = $newName;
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
//
   function nm_troca_decimal($sc_parm1, $sc_parm2) 
   { 
      $this->smlv = str_replace($sc_parm1, $sc_parm2, $this->smlv); 
      $this->por_increment = str_replace($sc_parm1, $sc_parm2, $this->por_increment); 
      $this->rango_ini_sueldo = str_replace($sc_parm1, $sc_parm2, $this->rango_ini_sueldo); 
      $this->rango_fin_sueldo = str_replace($sc_parm1, $sc_parm2, $this->rango_fin_sueldo); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->smlv = "'" . $this->smlv . "'";
      $this->por_increment = "'" . $this->por_increment . "'";
      $this->rango_ini_sueldo = "'" . $this->rango_ini_sueldo . "'";
      $this->rango_fin_sueldo = "'" . $this->rango_fin_sueldo . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->smlv = str_replace("'", "", $this->smlv); 
      $this->por_increment = str_replace("'", "", $this->por_increment); 
      $this->rango_ini_sueldo = str_replace("'", "", $this->rango_ini_sueldo); 
      $this->rango_fin_sueldo = str_replace("'", "", $this->rango_fin_sueldo); 
   } 
//----------- 

   function return_after_insert()
   {
      global $sc_where;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = $rsc->fields[0];
          $rsc->Close();
      }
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
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
}
  if($this->estado ==1){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Incremento finalizado no se puede modificar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_sueldo_empleados_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Incremento finalizado no se puede modificar";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
        form_sueldo_empleados_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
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
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
}
  if($this->estado ==1){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Incremento finalizado no se puede eliminar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_sueldo_empleados_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Incremento finalizado no se puede eliminar";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
        form_sueldo_empleados_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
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
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['fecha_vigencia'] = $this->fecha_vigencia;
      $NM_val_form['salario_minimo'] = $this->salario_minimo;
      $NM_val_form['smlv'] = $this->smlv;
      $NM_val_form['act_novedad'] = $this->act_novedad;
      $NM_val_form['linea_neg'] = $this->linea_neg;
      $NM_val_form['cargos'] = $this->cargos;
      $NM_val_form['empleado'] = $this->empleado;
      $NM_val_form['por_increment'] = $this->por_increment;
      $NM_val_form['rango_ini_sueldo'] = $this->rango_ini_sueldo;
      $NM_val_form['rango_fin_sueldo'] = $this->rango_fin_sueldo;
      $NM_val_form['fecha_creacion'] = $this->fecha_creacion;
      $NM_val_form['usuario_id'] = $this->usuario_id;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['id'] = $this->id;
      if ($this->id === "" || is_null($this->id))  
      { 
          $this->id = 0;
      } 
      if ($this->salario_minimo === "" || is_null($this->salario_minimo))  
      { 
          $this->salario_minimo = 0;
          $this->sc_force_zero[] = 'salario_minimo';
      } 
      if ($this->act_novedad === "" || is_null($this->act_novedad))  
      { 
          $this->act_novedad = 0;
          $this->sc_force_zero[] = 'act_novedad';
      } 
      if ($this->linea_neg === "" || is_null($this->linea_neg))  
      { 
          $this->linea_neg = 0;
          $this->sc_force_zero[] = 'linea_neg';
      } 
      if ($this->empleado === "" || is_null($this->empleado))  
      { 
          $this->empleado = 0;
          $this->sc_force_zero[] = 'empleado';
      } 
      if ($this->cargos === "" || is_null($this->cargos))  
      { 
          $this->cargos = 0;
          $this->sc_force_zero[] = 'cargos';
      } 
      if ($this->por_increment === "" || is_null($this->por_increment))  
      { 
          $this->por_increment = 0;
          $this->sc_force_zero[] = 'por_increment';
      } 
      if ($this->rango_ini_sueldo === "" || is_null($this->rango_ini_sueldo))  
      { 
          $this->rango_ini_sueldo = 0;
          $this->sc_force_zero[] = 'rango_ini_sueldo';
      } 
      if ($this->rango_fin_sueldo === "" || is_null($this->rango_fin_sueldo))  
      { 
          $this->rango_fin_sueldo = 0;
          $this->sc_force_zero[] = 'rango_fin_sueldo';
      } 
      if ($this->nmgp_opcao == "alterar")
      {
      }
      if ($this->smlv === "" || is_null($this->smlv))  
      { 
          $this->smlv = 0;
          $this->sc_force_zero[] = 'smlv';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->usuario_id_before_qstr = $this->usuario_id;
          $this->usuario_id = substr($this->Db->qstr($this->usuario_id), 1, -1); 
          if ($this->usuario_id == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario_id = "null"; 
              $NM_val_null[] = "usuario_id";
          } 
          if ($this->nmgp_opcao == "alterar") 
          {
              if ($this->fecha_creacion == "")  
              { 
                  $this->fecha_creacion = "null"; 
                  $NM_val_null[] = "fecha_creacion";
              } 
              if ($this->fecha_creacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
              { 
                  $this->fecha_creacion = "null"; 
                  $NM_val_null[] = "fecha_creacion";
              } 
          }
          if ($this->fecha_vigencia == "")  
          { 
              $this->fecha_vigencia = "null"; 
              $NM_val_null[] = "fecha_vigencia";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['decimal_db'] == ",") 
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
                 form_sueldo_empleados_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = #$this->fecha_vigencia#, smlv = $this->smlv, estado = $this->estado"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", smlv = $this->smlv, estado = $this->estado"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = TO_DATE('$this->fecha_creacion', 'yyyy-mm-dd hh24:mi:ss'), fecha_vigencia = " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", smlv = $this->smlv, estado = $this->estado"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = EXTEND('$this->fecha_vigencia', YEAR TO DAY), smlv = $this->smlv, estado = $this->estado"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", smlv = $this->smlv, estado = $this->estado"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", smlv = $this->smlv, estado = $this->estado"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "salario_minimo = $this->salario_minimo, act_novedad = $this->act_novedad, linea_neg = $this->linea_neg, empleado = $this->empleado, cargos = $this->cargos, por_increment = $this->por_increment, rango_ini_sueldo = $this->rango_ini_sueldo, rango_fin_sueldo = $this->rango_fin_sueldo, usuario_id = '$this->usuario_id', fecha_creacion = '$this->fecha_creacion', fecha_vigencia = " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", smlv = $this->smlv, estado = $this->estado"; 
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
                                  form_sueldo_empleados_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->usuario_id = $this->usuario_id_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id'])) { $this->id = $NM_val_form['id']; }
              elseif (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
              if     (isset($NM_val_form) && isset($NM_val_form['salario_minimo'])) { $this->salario_minimo = $NM_val_form['salario_minimo']; }
              elseif (isset($this->salario_minimo)) { $this->nm_limpa_alfa($this->salario_minimo); }
              if     (isset($NM_val_form) && isset($NM_val_form['act_novedad'])) { $this->act_novedad = $NM_val_form['act_novedad']; }
              elseif (isset($this->act_novedad)) { $this->nm_limpa_alfa($this->act_novedad); }
              if     (isset($NM_val_form) && isset($NM_val_form['linea_neg'])) { $this->linea_neg = $NM_val_form['linea_neg']; }
              elseif (isset($this->linea_neg)) { $this->nm_limpa_alfa($this->linea_neg); }
              if     (isset($NM_val_form) && isset($NM_val_form['empleado'])) { $this->empleado = $NM_val_form['empleado']; }
              elseif (isset($this->empleado)) { $this->nm_limpa_alfa($this->empleado); }
              if     (isset($NM_val_form) && isset($NM_val_form['cargos'])) { $this->cargos = $NM_val_form['cargos']; }
              elseif (isset($this->cargos)) { $this->nm_limpa_alfa($this->cargos); }
              if     (isset($NM_val_form) && isset($NM_val_form['por_increment'])) { $this->por_increment = $NM_val_form['por_increment']; }
              elseif (isset($this->por_increment)) { $this->nm_limpa_alfa($this->por_increment); }
              if     (isset($NM_val_form) && isset($NM_val_form['rango_ini_sueldo'])) { $this->rango_ini_sueldo = $NM_val_form['rango_ini_sueldo']; }
              elseif (isset($this->rango_ini_sueldo)) { $this->nm_limpa_alfa($this->rango_ini_sueldo); }
              if     (isset($NM_val_form) && isset($NM_val_form['rango_fin_sueldo'])) { $this->rango_fin_sueldo = $NM_val_form['rango_fin_sueldo']; }
              elseif (isset($this->rango_fin_sueldo)) { $this->nm_limpa_alfa($this->rango_fin_sueldo); }
              if     (isset($NM_val_form) && isset($NM_val_form['usuario_id'])) { $this->usuario_id = $NM_val_form['usuario_id']; }
              elseif (isset($this->usuario_id)) { $this->nm_limpa_alfa($this->usuario_id); }
              if     (isset($NM_val_form) && isset($NM_val_form['smlv'])) { $this->smlv = $NM_val_form['smlv']; }
              elseif (isset($this->smlv)) { $this->nm_limpa_alfa($this->smlv); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha_vigencia', 'salario_minimo', 'smlv', 'act_novedad', 'linea_neg', 'cargos', 'empleado', 'por_increment', 'rango_ini_sueldo', 'rango_fin_sueldo', 'fecha_creacion', 'usuario_id', 'estado'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_sueldo_empleados_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES ($this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', #$this->fecha_vigencia#, $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", TO_DATE('$this->fecha_creacion', 'yyyy-mm-dd hh24:mi:ss')";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', EXTEND('$this->fecha_vigencia', YEAR TO DAY), $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", TO_DATE('$this->fecha_creacion', 'yyyy-mm-dd hh24:mi:ss')";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
              }
              else
              {
                  $compl_insert     = ""; 
                  $compl_insert_val = ""; 
                  if ($this->fecha_creacion != "")
                  { 
                       $compl_insert     .= ", fecha_creacion";
                       $compl_insert_val .= ", '$this->fecha_creacion'";
                  } 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_vigencia, smlv, estado $compl_insert) VALUES (" . $NM_seq_auto . "$this->salario_minimo, $this->act_novedad, $this->linea_neg, $this->empleado, $this->cargos, $this->por_increment, $this->rango_ini_sueldo, $this->rango_fin_sueldo, '$this->usuario_id', " . $this->Ini->date_delim . $this->fecha_vigencia . $this->Ini->date_delim1 . ", $this->smlv, $this->estado $compl_insert_val)"; 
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
                              form_sueldo_empleados_mob_pack_ajax_response();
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
                          form_sueldo_empleados_mob_pack_ajax_response();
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
              $this->usuario_id = $this->usuario_id_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->usuario_id = $this->usuario_id_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['fin'] = "on";
              $this->return_after_insert();
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['decimal_db'] == ",") 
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
                          form_sueldo_empleados_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['parms'] = "id?#?$this->id?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id = null === $this->id ? null : substr($this->Db->qstr($this->id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "R")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_sueldo_empleados_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'] = $qt_geral_reg_form_sueldo_empleados_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id < $this->id "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id < $this->id "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id < $this->id "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id < $this->id "; 
              }
              else  
              {
                  $Key_Where = "id < $this->id "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_sueldo_empleados_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] > $qt_geral_reg_form_sueldo_empleados_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = $qt_geral_reg_form_sueldo_empleados_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = $qt_geral_reg_form_sueldo_empleados_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_sueldo_empleados_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id, salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_creacion, str_replace (convert(char(10),fecha_vigencia,102), '.', '-') + ' ' + convert(char(8),fecha_vigencia,20), smlv, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id, salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_creacion, convert(char(23),fecha_vigencia,121), smlv, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id, salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, TO_DATE(TO_CHAR(fecha_creacion, 'yyyy-mm-dd hh24:mi:ss'), 'yyyy-mm-dd hh24:mi:ss'), fecha_vigencia, smlv, estado from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id, salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_creacion, EXTEND(fecha_vigencia, YEAR TO DAY), smlv, estado from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id, salario_minimo, act_novedad, linea_neg, empleado, cargos, por_increment, rango_ini_sueldo, rango_fin_sueldo, usuario_id, fecha_creacion, fecha_vigencia, smlv, estado from " . $this->Ini->nm_tabela ; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "insert" || $this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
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
              $this->id = $rs->fields[0] ; 
              $this->nmgp_dados_select['id'] = $this->id;
              $this->salario_minimo = $rs->fields[1] ; 
              $this->nmgp_dados_select['salario_minimo'] = $this->salario_minimo;
              $this->act_novedad = $rs->fields[2] ; 
              $this->nmgp_dados_select['act_novedad'] = $this->act_novedad;
              $this->linea_neg = $rs->fields[3] ; 
              $this->nmgp_dados_select['linea_neg'] = $this->linea_neg;
              $this->empleado = $rs->fields[4] ; 
              $this->nmgp_dados_select['empleado'] = $this->empleado;
              $this->cargos = $rs->fields[5] ; 
              $this->nmgp_dados_select['cargos'] = $this->cargos;
              $this->por_increment = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['por_increment'] = $this->por_increment;
              $this->rango_ini_sueldo = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['rango_ini_sueldo'] = $this->rango_ini_sueldo;
              $this->rango_fin_sueldo = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['rango_fin_sueldo'] = $this->rango_fin_sueldo;
              $this->usuario_id = $rs->fields[9] ; 
              $this->nmgp_dados_select['usuario_id'] = $this->usuario_id;
              $this->fecha_creacion = $rs->fields[10] ; 
              if (substr($this->fecha_creacion, 10, 1) == "-") 
              { 
                 $this->fecha_creacion = substr($this->fecha_creacion, 0, 10) . " " . substr($this->fecha_creacion, 11);
              } 
              if (substr($this->fecha_creacion, 13, 1) == ".") 
              { 
                 $this->fecha_creacion = substr($this->fecha_creacion, 0, 13) . ":" . substr($this->fecha_creacion, 14, 2) . ":" . substr($this->fecha_creacion, 17);
              } 
              $this->nmgp_dados_select['fecha_creacion'] = $this->fecha_creacion;
              $this->fecha_vigencia = $rs->fields[11] ; 
              $this->nmgp_dados_select['fecha_vigencia'] = $this->fecha_vigencia;
              $this->smlv = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['smlv'] = $this->smlv;
              $this->estado = $rs->fields[13] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id = (string)$this->id; 
              $this->salario_minimo = (string)$this->salario_minimo; 
              $this->act_novedad = (string)$this->act_novedad; 
              $this->linea_neg = (string)$this->linea_neg; 
              $this->empleado = (string)$this->empleado; 
              $this->cargos = (string)$this->cargos; 
              $this->por_increment = (strpos(strtolower($this->por_increment), "e")) ? (float)$this->por_increment : $this->por_increment; 
              $this->por_increment = (string)$this->por_increment; 
              $this->rango_ini_sueldo = (strpos(strtolower($this->rango_ini_sueldo), "e")) ? (float)$this->rango_ini_sueldo : $this->rango_ini_sueldo; 
              $this->rango_ini_sueldo = (string)$this->rango_ini_sueldo; 
              $this->rango_fin_sueldo = (strpos(strtolower($this->rango_fin_sueldo), "e")) ? (float)$this->rango_fin_sueldo : $this->rango_fin_sueldo; 
              $this->rango_fin_sueldo = (string)$this->rango_fin_sueldo; 
              $this->smlv = (strpos(strtolower($this->smlv), "e")) ? (float)$this->smlv : $this->smlv; 
              $this->smlv = (string)$this->smlv; 
              $this->estado = (string)$this->estado; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['parms'] = "id?#?$this->id?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] < $qt_geral_reg_form_sueldo_empleados_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao']   = '';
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
              $this->salario_minimo = "";  
              $this->nmgp_dados_form["salario_minimo"] = $this->salario_minimo;
              $this->act_novedad = "";  
              $this->nmgp_dados_form["act_novedad"] = $this->act_novedad;
              $this->linea_neg = "";  
              $this->nmgp_dados_form["linea_neg"] = $this->linea_neg;
              $this->empleado = "";  
              $this->nmgp_dados_form["empleado"] = $this->empleado;
              $this->cargos = "";  
              $this->nmgp_dados_form["cargos"] = $this->cargos;
              $this->por_increment = "";  
              $this->nmgp_dados_form["por_increment"] = $this->por_increment;
              $this->rango_ini_sueldo = "";  
              $this->nmgp_dados_form["rango_ini_sueldo"] = $this->rango_ini_sueldo;
              $this->rango_fin_sueldo = "";  
              $this->nmgp_dados_form["rango_fin_sueldo"] = $this->rango_fin_sueldo;
              $this->usuario_id = "" . $_SESSION['usr_login'] . "";  
              $this->nmgp_dados_form["usuario_id"] = $this->usuario_id;
              $this->fecha_creacion =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->fecha_creacion_hora =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->nmgp_dados_form["fecha_creacion"] = $this->fecha_creacion;
              $this->fecha_vigencia = "";  
              $this->fecha_vigencia_hora = "" ;  
              $this->nmgp_dados_form["fecha_vigencia"] = $this->fecha_vigencia;
              $this->smlv = "";  
              $this->nmgp_dados_form["smlv"] = $this->smlv;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['foreign_key'] as $sFKName => $sFKValue)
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
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter']))
         { 
             $rs->Close();  
             return ; 
         } 
         $this->nm_flag_saida_novo = "S"; 
         $this->nmgp_opcao = "novo";  
         $rs->Close();  
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return ; 
     } 
     $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id'] =  $this->id;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dados_select'];
           $this->SC_log_arr['fields']['salario_minimo']['0'] =  $nmgp_dados_select['salario_minimo'];
           $this->SC_log_arr['fields']['act_novedad']['0'] =  $nmgp_dados_select['act_novedad'];
           $this->SC_log_arr['fields']['linea_neg']['0'] =  $nmgp_dados_select['linea_neg'];
           $this->SC_log_arr['fields']['empleado']['0'] =  $nmgp_dados_select['empleado'];
           $this->SC_log_arr['fields']['cargos']['0'] =  $nmgp_dados_select['cargos'];
           $this->SC_log_arr['fields']['por_increment']['0'] =  $nmgp_dados_select['por_increment'];
           $this->SC_log_arr['fields']['rango_ini_sueldo']['0'] =  $nmgp_dados_select['rango_ini_sueldo'];
           $this->SC_log_arr['fields']['rango_fin_sueldo']['0'] =  $nmgp_dados_select['rango_fin_sueldo'];
           $this->SC_log_arr['fields']['usuario_id']['0'] =  $nmgp_dados_select['usuario_id'];
           $this->SC_log_arr['fields']['fecha_creacion']['0'] =  $nmgp_dados_select['fecha_creacion'];
           $this->SC_log_arr['fields']['fecha_vigencia']['0'] =  $nmgp_dados_select['fecha_vigencia'];
           $this->SC_log_arr['fields']['smlv']['0'] =  $nmgp_dados_select['smlv'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['salario_minimo']['1'] =  $this->salario_minimo;
       $this->SC_log_arr['fields']['act_novedad']['1'] =  $this->act_novedad;
       $this->SC_log_arr['fields']['linea_neg']['1'] =  $this->linea_neg;
       $this->SC_log_arr['fields']['empleado']['1'] =  $this->empleado;
       $this->SC_log_arr['fields']['cargos']['1'] =  $this->cargos;
       $this->SC_log_arr['fields']['por_increment']['1'] =  $this->por_increment;
       $this->SC_log_arr['fields']['rango_ini_sueldo']['1'] =  $this->rango_ini_sueldo;
       $this->SC_log_arr['fields']['rango_fin_sueldo']['1'] =  $this->rango_fin_sueldo;
       $this->SC_log_arr['fields']['usuario_id']['1'] =  $this->usuario_id;
       $this->SC_log_arr['fields']['fecha_creacion']['1'] =  $this->fecha_creacion;
       $this->SC_log_arr['fields']['fecha_vigencia']['1'] =  $this->fecha_vigencia;
       $this->SC_log_arr['fields']['smlv']['1'] =  $this->smlv;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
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
       $Log_labels['salario_minimo'] =  "Aumento salario mínimo?";
       $Log_labels['act_novedad'] =  "Actualizar novedades no liquidadas?";
       $Log_labels['linea_neg'] =  "Linea Negocio";
       $Log_labels['empleado'] =  "Empleado";
       $Log_labels['cargos'] =  "Cargos";
       $Log_labels['por_increment'] =  "Procentaje de incremento (%)";
       $Log_labels['rango_ini_sueldo'] =  "Rango de sueldo inicial";
       $Log_labels['rango_fin_sueldo'] =  "Rango de sueldo final";
       $Log_labels['usuario_id'] =  "Usuario Id";
       $Log_labels['fecha_creacion'] =  "Fecha Creacion";
       $Log_labels['fecha_vigencia'] =  "Incremento a partir de:";
       $Log_labels['smlv'] =  "SMLV";
       $Log_labels['estado'] =  "Estado";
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
       $Reg_Page   = 1;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function actualizar_novedades()
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT h_ord_diarias FROM rh_config"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dh = array();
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
                      $this->dh[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dh = false;
          $this->dh_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->dh )){
	$h_dia=$this->dh[0][0];
}else{
	$h_dia=8;
}




 
      $nm_select = "select id_novedadnom,cantidad,(select round(salario/30) from empleados where id_t=empleado) as v_dia,
(round((select round(salario/30) from empleados where id_t=empleado)/$h_dia))as v_hora, 
(select nconcepto from rh_novedades where idnovedades = novedad) as concepto,
(SELECT factor FROM rh_parafiscales WHERE id_para = (select factor__multiplicador from rh_novedades 
where idnovedades=novedad)) as fact
from rh_novedadnom where finicio >='$this->fecha_vigencia' and novliquidada=0 and novedad IN 
(select idnovedades from rh_novedades where nconcepto = 1 or nconcepto =2)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnov = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsnov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnov = false;
          $this->dsnov_erro = $this->Db->ErrorMsg();
      } 
;


if(!empty ($this->dsnov )){
	$contarnov=count($this->dsnov );
	for($i=0;$i<$contarnov;$i++){
		$idnovnom=$this->dsnov[$i][0];
		$canti =$this->dsnov[$i][1];	
		$valordia=$this->dsnov[$i][2];
		$valorhora=$this->dsnov[$i][3];
		$concepto=$this->dsnov[$i][4];
		$factor_m =$this->dsnov[$i][5];

		if($concepto == 2){
			$totalnov=$canti*$valordia;
		}else{
			$totalnov=$canti*$valorhora*(1+($factor_m/100));
		}

		
     $nm_select ="UPDATE rh_novedadnom set vtotal=$totalnov where id_novedadnom=$idnovnom"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function cargos_onChange()
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
$original_cargos = $this->cargos;
$original_empleado = $this->empleado;

if($this->cargos  != 0){
	$this->sc_field_readonly("empleado", 'on');
	}
else{
	$this->sc_field_readonly("empleado", 'off');
	}

$modificado_cargos = $this->cargos;
$modificado_empleado = $this->empleado;
$this->nm_formatar_campos('cargos', 'empleado');
if ($original_cargos !== $modificado_cargos || isset($this->nmgp_cmp_readonly['cargos']) || (isset($bFlagRead_cargos) && $bFlagRead_cargos))
{
    $this->ajax_return_values_cargos(true);
}
if ($original_empleado !== $modificado_empleado || isset($this->nmgp_cmp_readonly['empleado']) || (isset($bFlagRead_empleado) && $bFlagRead_empleado))
{
    $this->ajax_return_values_empleado(true);
}
$this->NM_ajax_info['event_field'] = 'cargos';
form_sueldo_empleados_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function salario_minimo_onClick()
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
$original_salario_minimo = $this->salario_minimo;
$original_por_increment = $this->por_increment;
$original_rango_ini_sueldo = $this->rango_ini_sueldo;
$original_rango_fin_sueldo = $this->rango_fin_sueldo;
$original_smlv = $this->smlv;

if ($this->salario_minimo  == 1) 
{
	$this->nmgp_cmp_hidden["por_increment"] = "off"; $this->NM_ajax_info['fieldDisplay']['por_increment'] = 'off';
	$this->nmgp_cmp_hidden["rango_ini_sueldo"] = "off"; $this->NM_ajax_info['fieldDisplay']['rango_ini_sueldo'] = 'off';
	$this->nmgp_cmp_hidden["rango_fin_sueldo"] = "off"; $this->NM_ajax_info['fieldDisplay']['rango_fin_sueldo'] = 'off';
	$this->por_increment  = 0;
	$this->rango_ini_sueldo  = 0;
	$this->rango_fin_sueldo  = 0;
	 
      $nm_select = "SELECT `smlv` FROM `rh_sminimo` ORDER BY `id_sminimo` DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsminimo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsminimo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsminimo = false;
          $this->dsminimo_erro = $this->Db->ErrorMsg();
      } 
;
	$this->smlv =$this->dsminimo[0][0];

}else {
	$this->nmgp_cmp_hidden["por_increment"] = "on"; $this->NM_ajax_info['fieldDisplay']['por_increment'] = 'on';
	$this->nmgp_cmp_hidden["rango_ini_sueldo"] = "on"; $this->NM_ajax_info['fieldDisplay']['rango_ini_sueldo'] = 'on';
	$this->nmgp_cmp_hidden["rango_fin_sueldo"] = "on"; $this->NM_ajax_info['fieldDisplay']['rango_fin_sueldo'] = 'on';
	$this->smlv =0;
}

$modificado_salario_minimo = $this->salario_minimo;
$modificado_por_increment = $this->por_increment;
$modificado_rango_ini_sueldo = $this->rango_ini_sueldo;
$modificado_rango_fin_sueldo = $this->rango_fin_sueldo;
$modificado_smlv = $this->smlv;
$this->nm_formatar_campos('salario_minimo', 'por_increment', 'rango_ini_sueldo', 'rango_fin_sueldo', 'smlv');
if ($original_salario_minimo !== $modificado_salario_minimo || isset($this->nmgp_cmp_readonly['salario_minimo']) || (isset($bFlagRead_salario_minimo) && $bFlagRead_salario_minimo))
{
    $this->ajax_return_values_salario_minimo(true);
}
if ($original_por_increment !== $modificado_por_increment || isset($this->nmgp_cmp_readonly['por_increment']) || (isset($bFlagRead_por_increment) && $bFlagRead_por_increment))
{
    $this->ajax_return_values_por_increment(true);
}
if ($original_rango_ini_sueldo !== $modificado_rango_ini_sueldo || isset($this->nmgp_cmp_readonly['rango_ini_sueldo']) || (isset($bFlagRead_rango_ini_sueldo) && $bFlagRead_rango_ini_sueldo))
{
    $this->ajax_return_values_rango_ini_sueldo(true);
}
if ($original_rango_fin_sueldo !== $modificado_rango_fin_sueldo || isset($this->nmgp_cmp_readonly['rango_fin_sueldo']) || (isset($bFlagRead_rango_fin_sueldo) && $bFlagRead_rango_fin_sueldo))
{
    $this->ajax_return_values_rango_fin_sueldo(true);
}
if ($original_smlv !== $modificado_smlv || isset($this->nmgp_cmp_readonly['smlv']) || (isset($bFlagRead_smlv) && $bFlagRead_smlv))
{
    $this->ajax_return_values_smlv(true);
}
$this->NM_ajax_info['event_field'] = 'salario';
form_sueldo_empleados_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function verify_sec_apps($app_name, $app_description) 
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  	
	 
      $nm_select = "SELECT description, modulo_id, submodulo_id FROM sec_apps WHERE app_name = '".$app_name."'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_app_name = array();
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
                      $this->ds_app_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_app_name = false;
          $this->ds_app_name_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (!empty($this->ds_app_name )) {
		
		$app_detalles = $this->get_app_details($app_description);
		
		if (!isset($this->ds_app_name[0][0]) && $app_detalles) {
    
			$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

		} else {

			if ($app_detalles) {

				if ($app_detalles[0] != $this->ds_app_name[0][0] || $app_detalles[1] != $this->ds_app_name[0][1] || $app_detalles[2] != $this->ds_app_name[0][2]) {

					$this->update_sec_apps($app_name, $app_detalles[0], $app_detalles[1], $app_detalles[2]);

				}

			}

		}
		
	}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function get_app_details($raw_description)
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  	
	if ($raw_description != '') {
		return explode("_", $raw_description);
	}
	
	return [];

$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function update_sec_apps($app_name, $description, $module, $submodule) 
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
	
     $nm_select =" 		UPDATE sec_apps SET  			description = '".trim($description)."',  			modulo_id = '".trim($module)."', 			submodulo_id = '".trim($submodule)."' 		WHERE  			app_name = '".$app_name."' 	"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_sueldo_empleados_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function isUserNotLogged()
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_logged_date_login)) {$this->sc_temp_logged_date_login = (isset($_SESSION['logged_date_login'])) ? $_SESSION['logged_date_login'] : "";}
if (!isset($this->sc_temp_logged_user)) {$this->sc_temp_logged_user = (isset($_SESSION['logged_user'])) ? $_SESSION['logged_user'] : "";}
  
     
      $nm_select = "
		SELECT 
			count(*) 
		FROM 
			sec_logged 
		WHERE 
			login = '". $this->sc_temp_logged_user . "' AND 
			date_login = '". $this->sc_temp_logged_date_login ."' AND 
			sc_session <> '_SC_FAIL_SC_'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs_logged = array();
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
                      $this->rs_logged[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs_logged = false;
          $this->rs_logged_erro = $this->Db->ErrorMsg();
      } 
;
	
    if ($this->rs_logged[0][0] != 1) {
        return true;
    }
	
	return false;
if (isset($this->sc_temp_logged_user)) { $_SESSION['logged_user'] = $this->sc_temp_logged_user;}
if (isset($this->sc_temp_logged_date_login)) { $_SESSION['logged_date_login'] = $this->sc_temp_logged_date_login;}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
}
function ifUserNotLoggedRedirToAppLogin () 
{
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'on';
  
	if ($this->isUserNotLogged()) {
		 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('app_Login') . "/", $this->nm_location, "", "_parent", "ret_self", 440, 630);
 };
	}
$_SESSION['scriptcase']['form_sueldo_empleados_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_sueldo_empleados_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_sueldo_empleados_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id", "empleado_id", "sueldo", "valor_dia"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['csrf_token'];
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

   function Form_lookup_salario_minimo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_act_novedad()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_linea_neg()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'] = array(); 
    }

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   $salario_minimo_val_str = "";
   if (!empty($this->salario_minimo))
   {
       if (is_array($this->salario_minimo))
       {
           $Tmp_array = $this->salario_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->salario_minimo);
       }
       $salario_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salario_minimo_val_str)
          {
             $salario_minimo_val_str .= ", ";
          }
          $salario_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $act_novedad_val_str = "";
   if (!empty($this->act_novedad))
   {
       if (is_array($this->act_novedad))
       {
           $Tmp_array = $this->act_novedad;
       }
       else
       {
           $Tmp_array = explode(";", $this->act_novedad);
       }
       $act_novedad_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $act_novedad_val_str)
          {
             $act_novedad_val_str .= ", ";
          }
          $act_novedad_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_linea_neg'][] = $rs->fields[0];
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
   function Form_lookup_cargos()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'] = array(); 
    }

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   $salario_minimo_val_str = "";
   if (!empty($this->salario_minimo))
   {
       if (is_array($this->salario_minimo))
       {
           $Tmp_array = $this->salario_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->salario_minimo);
       }
       $salario_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salario_minimo_val_str)
          {
             $salario_minimo_val_str .= ", ";
          }
          $salario_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $act_novedad_val_str = "";
   if (!empty($this->act_novedad))
   {
       if (is_array($this->act_novedad))
       {
           $Tmp_array = $this->act_novedad;
       }
       else
       {
           $Tmp_array = explode(";", $this->act_novedad);
       }
       $act_novedad_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $act_novedad_val_str)
          {
             $act_novedad_val_str .= ", ";
          }
          $act_novedad_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_cargos'][] = $rs->fields[0];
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
   function Form_lookup_empleado()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array(); 
}
if ($this->linea_neg != "")
{ 
   $this->nm_clear_val("linea_neg");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'] = array(); 
    }

   $old_value_fecha_vigencia = $this->fecha_vigencia;
   $old_value_smlv = $this->smlv;
   $old_value_por_increment = $this->por_increment;
   $old_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $old_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $old_value_fecha_creacion = $this->fecha_creacion;
   $old_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vigencia = $this->fecha_vigencia;
   $unformatted_value_smlv = $this->smlv;
   $unformatted_value_por_increment = $this->por_increment;
   $unformatted_value_rango_ini_sueldo = $this->rango_ini_sueldo;
   $unformatted_value_rango_fin_sueldo = $this->rango_fin_sueldo;
   $unformatted_value_fecha_creacion = $this->fecha_creacion;
   $unformatted_value_fecha_creacion_hora = $this->fecha_creacion_hora;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido)  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido  FROM empleados  where empresa = '$this->linea_neg' and activo = '1' ORDER BY primer_apellido";
   }

   $this->fecha_vigencia = $old_value_fecha_vigencia;
   $this->smlv = $old_value_smlv;
   $this->por_increment = $old_value_por_increment;
   $this->rango_ini_sueldo = $old_value_rango_ini_sueldo;
   $this->rango_fin_sueldo = $old_value_rango_fin_sueldo;
   $this->fecha_creacion = $old_value_fecha_creacion;
   $this->fecha_creacion_hora = $old_value_fecha_creacion_hora;
   $this->estado = $old_value_estado;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['Lookup_empleado'][] = $rs->fields[0];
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
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_sueldo_empleados_mob_pack_ajax_response();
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
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_sueldo_empleados_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['total'] = $qt_geral_reg_form_sueldo_empleados_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_sueldo_empleados_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_sueldo_empleados_mob_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "salario_minimo";$nm_numeric[] = "act_novedad";$nm_numeric[] = "linea_neg";$nm_numeric[] = "empleado";$nm_numeric[] = "cargos";$nm_numeric[] = "por_increment";$nm_numeric[] = "rango_ini_sueldo";$nm_numeric[] = "rango_fin_sueldo";$nm_numeric[] = "smlv";$nm_numeric[] = "estado";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_creacion'] = "timestamp";$Nm_datas['fecha_vigencia'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_sueldo_empleados_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_sueldo_empleados_mob_fim.php";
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
       form_sueldo_empleados_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_sueldo_empleados_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_sueldo_empleados_mob_pack_ajax_response();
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
       form_sueldo_empleados_mob_pack_ajax_response();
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
    function sc_field_readonly($sField, $sStatus, $iSeq = '')
    {
        if ('on' != $sStatus && 'off' != $sStatus)
        {
            return;
        }

        $sFieldDateTime = '';
        if ('fecha_creacion' == $sField)
        {
            $sFieldDateTime = $sField . '_hora';
        }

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

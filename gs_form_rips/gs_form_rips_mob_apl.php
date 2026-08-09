<?php
//
class gs_form_rips_mob_apl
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
   var $id_rips;
   var $id_cliente;
   var $id_cliente_1;
   var $fecha_ini;
   var $fecha_fin;
   var $factura_ini;
   var $factura_fin;
   var $remision_ini;
   var $remision_fin;
   var $consulta_min;
   var $consulta_max;
   var $fecha_presentacion;
   var $lineas_consultas;
   var $lineas_usuarios;
   var $lineas_transacciones;
   var $nombre_consultas;
   var $nombre_usuarios;
   var $nombre_transacciones;
   var $nombre_control;
   var $string_facturas;
   var $string_remisiones;
   var $string_consultas;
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
          if (isset($this->NM_ajax_info['param']['consulta_max']))
          {
              $this->consulta_max = $this->NM_ajax_info['param']['consulta_max'];
          }
          if (isset($this->NM_ajax_info['param']['consulta_min']))
          {
              $this->consulta_min = $this->NM_ajax_info['param']['consulta_min'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['factura_fin']))
          {
              $this->factura_fin = $this->NM_ajax_info['param']['factura_fin'];
          }
          if (isset($this->NM_ajax_info['param']['factura_ini']))
          {
              $this->factura_ini = $this->NM_ajax_info['param']['factura_ini'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_fin']))
          {
              $this->fecha_fin = $this->NM_ajax_info['param']['fecha_fin'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_ini']))
          {
              $this->fecha_ini = $this->NM_ajax_info['param']['fecha_ini'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_presentacion']))
          {
              $this->fecha_presentacion = $this->NM_ajax_info['param']['fecha_presentacion'];
          }
          if (isset($this->NM_ajax_info['param']['id_cliente']))
          {
              $this->id_cliente = $this->NM_ajax_info['param']['id_cliente'];
          }
          if (isset($this->NM_ajax_info['param']['id_rips']))
          {
              $this->id_rips = $this->NM_ajax_info['param']['id_rips'];
          }
          if (isset($this->NM_ajax_info['param']['lineas_consultas']))
          {
              $this->lineas_consultas = $this->NM_ajax_info['param']['lineas_consultas'];
          }
          if (isset($this->NM_ajax_info['param']['lineas_transacciones']))
          {
              $this->lineas_transacciones = $this->NM_ajax_info['param']['lineas_transacciones'];
          }
          if (isset($this->NM_ajax_info['param']['lineas_usuarios']))
          {
              $this->lineas_usuarios = $this->NM_ajax_info['param']['lineas_usuarios'];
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
          if (isset($this->NM_ajax_info['param']['nombre_consultas']))
          {
              $this->nombre_consultas = $this->NM_ajax_info['param']['nombre_consultas'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_control']))
          {
              $this->nombre_control = $this->NM_ajax_info['param']['nombre_control'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_transacciones']))
          {
              $this->nombre_transacciones = $this->NM_ajax_info['param']['nombre_transacciones'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_usuarios']))
          {
              $this->nombre_usuarios = $this->NM_ajax_info['param']['nombre_usuarios'];
          }
          if (isset($this->NM_ajax_info['param']['remision_fin']))
          {
              $this->remision_fin = $this->NM_ajax_info['param']['remision_fin'];
          }
          if (isset($this->NM_ajax_info['param']['remision_ini']))
          {
              $this->remision_ini = $this->NM_ajax_info['param']['remision_ini'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['string_consultas']))
          {
              $this->string_consultas = $this->NM_ajax_info['param']['string_consultas'];
          }
          if (isset($this->NM_ajax_info['param']['string_facturas']))
          {
              $this->string_facturas = $this->NM_ajax_info['param']['string_facturas'];
          }
          if (isset($this->NM_ajax_info['param']['string_remisiones']))
          {
              $this->string_remisiones = $this->NM_ajax_info['param']['string_remisiones'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['embutida_parms']);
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
                 nm_limpa_str_gs_form_rips_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new gs_form_rips_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['gs_form_rips_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_rips_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['gs_form_rips_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_rips_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_rips_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('gs_form_rips_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['gs_form_rips_mob']['label'] = "Generación de RIPS";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "gs_form_rips_mob")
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


      $this->arr_buttons['calcular']['hint']             = "";
      $this->arr_buttons['calcular']['type']             = "button";
      $this->arr_buttons['calcular']['value']            = "Calcular";
      $this->arr_buttons['calcular']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['calcular']['display_position'] = "text_right";
      $this->arr_buttons['calcular']['style']            = "default";
      $this->arr_buttons['calcular']['image']            = "";
      $this->arr_buttons['calcular']['has_fa']            = "true";
      $this->arr_buttons['calcular']['fontawesomeicon']            = "fas fa-sync-alt";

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


      $_SESSION['scriptcase']['error_icon']['gs_form_rips_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['gs_form_rips_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['calcular'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['gs_form_rips_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_rips_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['gs_form_rips_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form'];
          if (!isset($this->id_rips)){$this->id_rips = $this->nmgp_dados_form['id_rips'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("gs_form_rips_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'gs_form_rips/gs_form_rips_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'gs_form_rips_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'gs_form_rips_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'gs_form_rips_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'gs_form_rips/gs_form_rips_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "gs_form_rips_mob_erro.class.php"); 
      }
      $this->Erro      = new gs_form_rips_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao']))
         { 
             if ($this->id_rips != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['gs_form_rips_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['calcular'] = "on";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['calcular'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['botoes']['calcular'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form'];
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
      if (isset($this->id_cliente)) { $this->nm_limpa_alfa($this->id_cliente); }
      if (isset($this->factura_ini)) { $this->nm_limpa_alfa($this->factura_ini); }
      if (isset($this->factura_fin)) { $this->nm_limpa_alfa($this->factura_fin); }
      if (isset($this->remision_ini)) { $this->nm_limpa_alfa($this->remision_ini); }
      if (isset($this->remision_fin)) { $this->nm_limpa_alfa($this->remision_fin); }
      if (isset($this->consulta_min)) { $this->nm_limpa_alfa($this->consulta_min); }
      if (isset($this->consulta_max)) { $this->nm_limpa_alfa($this->consulta_max); }
      if (isset($this->lineas_consultas)) { $this->nm_limpa_alfa($this->lineas_consultas); }
      if (isset($this->lineas_usuarios)) { $this->nm_limpa_alfa($this->lineas_usuarios); }
      if (isset($this->lineas_transacciones)) { $this->nm_limpa_alfa($this->lineas_transacciones); }
      if (isset($this->nombre_consultas)) { $this->nm_limpa_alfa($this->nombre_consultas); }
      if (isset($this->nombre_usuarios)) { $this->nm_limpa_alfa($this->nombre_usuarios); }
      if (isset($this->nombre_transacciones)) { $this->nm_limpa_alfa($this->nombre_transacciones); }
      if (isset($this->nombre_control)) { $this->nm_limpa_alfa($this->nombre_control); }
      if (isset($this->string_facturas)) { $this->nm_limpa_alfa($this->string_facturas); }
      if (isset($this->string_remisiones)) { $this->nm_limpa_alfa($this->string_remisiones); }
      if (isset($this->string_consultas)) { $this->nm_limpa_alfa($this->string_consultas); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "calcular")
          { 
              $this->sc_btn_calcular();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_presentacion
      $this->field_config['fecha_presentacion']                 = array();
      $this->field_config['fecha_presentacion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_presentacion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_presentacion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_presentacion');
      //-- fecha_ini
      $this->field_config['fecha_ini']                 = array();
      $this->field_config['fecha_ini']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_ini']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_ini']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_ini');
      //-- fecha_fin
      $this->field_config['fecha_fin']                 = array();
      $this->field_config['fecha_fin']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_fin']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_fin']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_fin');
      //-- factura_ini
      $this->field_config['factura_ini']               = array();
      $this->field_config['factura_ini']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['factura_ini']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['factura_ini']['symbol_dec'] = '';
      $this->field_config['factura_ini']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['factura_ini']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- factura_fin
      $this->field_config['factura_fin']               = array();
      $this->field_config['factura_fin']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['factura_fin']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['factura_fin']['symbol_dec'] = '';
      $this->field_config['factura_fin']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['factura_fin']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- remision_ini
      $this->field_config['remision_ini']               = array();
      $this->field_config['remision_ini']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['remision_ini']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['remision_ini']['symbol_dec'] = '';
      $this->field_config['remision_ini']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['remision_ini']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- remision_fin
      $this->field_config['remision_fin']               = array();
      $this->field_config['remision_fin']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['remision_fin']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['remision_fin']['symbol_dec'] = '';
      $this->field_config['remision_fin']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['remision_fin']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consulta_min
      $this->field_config['consulta_min']               = array();
      $this->field_config['consulta_min']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consulta_min']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consulta_min']['symbol_dec'] = '';
      $this->field_config['consulta_min']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consulta_min']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consulta_max
      $this->field_config['consulta_max']               = array();
      $this->field_config['consulta_max']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consulta_max']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consulta_max']['symbol_dec'] = '';
      $this->field_config['consulta_max']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consulta_max']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- lineas_consultas
      $this->field_config['lineas_consultas']               = array();
      $this->field_config['lineas_consultas']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lineas_consultas']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lineas_consultas']['symbol_dec'] = '';
      $this->field_config['lineas_consultas']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lineas_consultas']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- lineas_usuarios
      $this->field_config['lineas_usuarios']               = array();
      $this->field_config['lineas_usuarios']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lineas_usuarios']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lineas_usuarios']['symbol_dec'] = '';
      $this->field_config['lineas_usuarios']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lineas_usuarios']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- lineas_transacciones
      $this->field_config['lineas_transacciones']               = array();
      $this->field_config['lineas_transacciones']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['lineas_transacciones']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['lineas_transacciones']['symbol_dec'] = '';
      $this->field_config['lineas_transacciones']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['lineas_transacciones']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_rips
      $this->field_config['id_rips']               = array();
      $this->field_config['id_rips']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_rips']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_rips']['symbol_dec'] = '';
      $this->field_config['id_rips']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_rips']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Gera_log_access'] = false;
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
          if ('validate_id_cliente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_cliente');
          }
          if ('validate_fecha_presentacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_presentacion');
          }
          if ('validate_fecha_ini' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_ini');
          }
          if ('validate_fecha_fin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_fin');
          }
          if ('validate_nombre_consultas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_consultas');
          }
          if ('validate_nombre_usuarios' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_usuarios');
          }
          if ('validate_nombre_transacciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_transacciones');
          }
          if ('validate_nombre_control' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_control');
          }
          if ('validate_factura_ini' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factura_ini');
          }
          if ('validate_factura_fin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'factura_fin');
          }
          if ('validate_remision_ini' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'remision_ini');
          }
          if ('validate_remision_fin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'remision_fin');
          }
          if ('validate_consulta_min' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'consulta_min');
          }
          if ('validate_consulta_max' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'consulta_max');
          }
          if ('validate_lineas_consultas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lineas_consultas');
          }
          if ('validate_lineas_usuarios' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lineas_usuarios');
          }
          if ('validate_lineas_transacciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lineas_transacciones');
          }
          if ('validate_string_facturas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'string_facturas');
          }
          if ('validate_string_remisiones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'string_remisiones');
          }
          if ('validate_string_consultas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'string_consultas');
          }
          gs_form_rips_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_fecha_presentacion_onchange' == $this->NM_ajax_opcao)
          {
              $this->fecha_presentacion_onChange();
          }
          if ('event_scajaxbutton_calcular_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_calcular_onClick();
          }
          gs_form_rips_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              gs_form_rips_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  gs_form_rips_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['recarga'] = $this->nmgp_opcao;
          if ($this->sc_evento == "update")
          {
              $this->NM_close_db(); 
              $this->nmgp_redireciona(2); 
          }
          if ($this->sc_evento == "insert" || ($this->nmgp_opc_ant == "novo" && $this->nmgp_opcao == "novo" && $this->sc_evento == "novo"))
          {
              $this->NM_close_db(); 
              $this->nmgp_redireciona(2); 
          }
          if ($this->sc_evento == "delete")
          {
              $this->NM_close_db(); 
              $this->nmgp_redireciona(2); 
          }
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          gs_form_rips_mob_pack_ajax_response();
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
          gs_form_rips_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "gs_form_rips_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Generación de RIPS") ?></TITLE>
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
<form name="Fdown" method="get" action="gs_form_rips_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_form_rips_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="gs_form_rips_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_rips_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'gs_form_rips_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'gs_form_rips_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               gs_form_rips_mob_pack_ajax_response();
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
           case 'id_cliente':
               return "Cliente";
               break;
           case 'fecha_presentacion':
               return "Fecha Presentación";
               break;
           case 'fecha_ini':
               return "Fecha Inicial";
               break;
           case 'fecha_fin':
               return "Fecha Final";
               break;
           case 'nombre_consultas':
               return "Nombre Archivo de Consultas";
               break;
           case 'nombre_usuarios':
               return "Nombre Archivo de Usuarios";
               break;
           case 'nombre_transacciones':
               return "Nombre Archivo de Transacciones";
               break;
           case 'nombre_control':
               return "Nombre Archivo de Control";
               break;
           case 'factura_ini':
               return "Factura Inicial";
               break;
           case 'factura_fin':
               return "Factura Final";
               break;
           case 'remision_ini':
               return "Remisión Inicial";
               break;
           case 'remision_fin':
               return "Remisión Final";
               break;
           case 'consulta_min':
               return "Consulta Min";
               break;
           case 'consulta_max':
               return "Consulta Max";
               break;
           case 'lineas_consultas':
               return "Lineas Consultas";
               break;
           case 'lineas_usuarios':
               return "Lineas Usuarios";
               break;
           case 'lineas_transacciones':
               return "Lineas Transacciones";
               break;
           case 'string_facturas':
               return "String Facturas";
               break;
           case 'string_remisiones':
               return "String Remisiones";
               break;
           case 'string_consultas':
               return "String Consultas";
               break;
           case 'id_rips':
               return "Id Rips";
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
              if (!isset($this->NM_ajax_info['errList']['geral_gs_form_rips_mob']) || !is_array($this->NM_ajax_info['errList']['geral_gs_form_rips_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_gs_form_rips_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_gs_form_rips_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_cliente' == $filtro)
        $this->ValidateField_id_cliente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_presentacion' == $filtro)
        $this->ValidateField_fecha_presentacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_ini' == $filtro)
        $this->ValidateField_fecha_ini($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_fin' == $filtro)
        $this->ValidateField_fecha_fin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_consultas' == $filtro)
        $this->ValidateField_nombre_consultas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_usuarios' == $filtro)
        $this->ValidateField_nombre_usuarios($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_transacciones' == $filtro)
        $this->ValidateField_nombre_transacciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_control' == $filtro)
        $this->ValidateField_nombre_control($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factura_ini' == $filtro)
        $this->ValidateField_factura_ini($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'factura_fin' == $filtro)
        $this->ValidateField_factura_fin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'remision_ini' == $filtro)
        $this->ValidateField_remision_ini($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'remision_fin' == $filtro)
        $this->ValidateField_remision_fin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'consulta_min' == $filtro)
        $this->ValidateField_consulta_min($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'consulta_max' == $filtro)
        $this->ValidateField_consulta_max($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lineas_consultas' == $filtro)
        $this->ValidateField_lineas_consultas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lineas_usuarios' == $filtro)
        $this->ValidateField_lineas_usuarios($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lineas_transacciones' == $filtro)
        $this->ValidateField_lineas_transacciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'string_facturas' == $filtro)
        $this->ValidateField_string_facturas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'string_remisiones' == $filtro)
        $this->ValidateField_string_remisiones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'string_consultas' == $filtro)
        $this->ValidateField_string_consultas($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_cliente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->id_cliente) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']) && !in_array($this->id_cliente, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['id_cliente']))
                   {
                       $Campos_Erros['id_cliente'] = array();
                   }
                   $Campos_Erros['id_cliente'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['id_cliente']) || !is_array($this->NM_ajax_info['errList']['id_cliente']))
                   {
                       $this->NM_ajax_info['errList']['id_cliente'] = array();
                   }
                   $this->NM_ajax_info['errList']['id_cliente'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_cliente';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_cliente

    function ValidateField_fecha_presentacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_presentacion, $this->field_config['fecha_presentacion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_presentacion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_presentacion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_presentacion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_presentacion']['date_sep']) ; 
          if (trim($this->fecha_presentacion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_presentacion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Presentación; " ; 
                  if (!isset($Campos_Erros['fecha_presentacion']))
                  {
                      $Campos_Erros['fecha_presentacion'] = array();
                  }
                  $Campos_Erros['fecha_presentacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_presentacion']) || !is_array($this->NM_ajax_info['errList']['fecha_presentacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_presentacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_presentacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_presentacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_presentacion'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Presentación" ; 
              if (!isset($Campos_Erros['fecha_presentacion']))
              {
                  $Campos_Erros['fecha_presentacion'] = array();
              }
              $Campos_Erros['fecha_presentacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_presentacion']) || !is_array($this->NM_ajax_info['errList']['fecha_presentacion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_presentacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_presentacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_presentacion']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_presentacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_presentacion

    function ValidateField_fecha_ini(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_ini, $this->field_config['fecha_ini']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_ini']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_ini']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_ini']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_ini']['date_sep']) ; 
          if (trim($this->fecha_ini) != "")  
          { 
              if ($teste_validade->Data($this->fecha_ini, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Inicial; " ; 
                  if (!isset($Campos_Erros['fecha_ini']))
                  {
                      $Campos_Erros['fecha_ini'] = array();
                  }
                  $Campos_Erros['fecha_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_ini']) || !is_array($this->NM_ajax_info['errList']['fecha_ini']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_ini']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_ini'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Inicial" ; 
              if (!isset($Campos_Erros['fecha_ini']))
              {
                  $Campos_Erros['fecha_ini'] = array();
              }
              $Campos_Erros['fecha_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_ini']) || !is_array($this->NM_ajax_info['errList']['fecha_ini']))
                  {
                      $this->NM_ajax_info['errList']['fecha_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_ini']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_ini';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_ini

    function ValidateField_fecha_fin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_fin, $this->field_config['fecha_fin']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_fin']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_fin']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_fin']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_fin']['date_sep']) ; 
          if (trim($this->fecha_fin) != "")  
          { 
              if ($teste_validade->Data($this->fecha_fin, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Final; " ; 
                  if (!isset($Campos_Erros['fecha_fin']))
                  {
                      $Campos_Erros['fecha_fin'] = array();
                  }
                  $Campos_Erros['fecha_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_fin']) || !is_array($this->NM_ajax_info['errList']['fecha_fin']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_fin']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['fecha_fin'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Final" ; 
              if (!isset($Campos_Erros['fecha_fin']))
              {
                  $Campos_Erros['fecha_fin'] = array();
              }
              $Campos_Erros['fecha_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_fin']) || !is_array($this->NM_ajax_info['errList']['fecha_fin']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_fin']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_fin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_fin

    function ValidateField_nombre_consultas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_consultas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_consultas'] == "on")) 
      { 
          if ($this->nombre_consultas == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nombre Archivo de Consultas" ; 
              if (!isset($Campos_Erros['nombre_consultas']))
              {
                  $Campos_Erros['nombre_consultas'] = array();
              }
              $Campos_Erros['nombre_consultas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nombre_consultas']) || !is_array($this->NM_ajax_info['errList']['nombre_consultas']))
                  {
                      $this->NM_ajax_info['errList']['nombre_consultas'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombre_consultas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_consultas) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre Archivo de Consultas " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_consultas']))
              {
                  $Campos_Erros['nombre_consultas'] = array();
              }
              $Campos_Erros['nombre_consultas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_consultas']) || !is_array($this->NM_ajax_info['errList']['nombre_consultas']))
              {
                  $this->NM_ajax_info['errList']['nombre_consultas'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_consultas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_consultas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_consultas

    function ValidateField_nombre_usuarios(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_usuarios']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_usuarios'] == "on")) 
      { 
          if ($this->nombre_usuarios == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nombre Archivo de Usuarios" ; 
              if (!isset($Campos_Erros['nombre_usuarios']))
              {
                  $Campos_Erros['nombre_usuarios'] = array();
              }
              $Campos_Erros['nombre_usuarios'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nombre_usuarios']) || !is_array($this->NM_ajax_info['errList']['nombre_usuarios']))
                  {
                      $this->NM_ajax_info['errList']['nombre_usuarios'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombre_usuarios'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_usuarios) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre Archivo de Usuarios " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_usuarios']))
              {
                  $Campos_Erros['nombre_usuarios'] = array();
              }
              $Campos_Erros['nombre_usuarios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_usuarios']) || !is_array($this->NM_ajax_info['errList']['nombre_usuarios']))
              {
                  $this->NM_ajax_info['errList']['nombre_usuarios'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_usuarios'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_usuarios';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_usuarios

    function ValidateField_nombre_transacciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_transacciones']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_transacciones'] == "on")) 
      { 
          if ($this->nombre_transacciones == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nombre Archivo de Transacciones" ; 
              if (!isset($Campos_Erros['nombre_transacciones']))
              {
                  $Campos_Erros['nombre_transacciones'] = array();
              }
              $Campos_Erros['nombre_transacciones'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nombre_transacciones']) || !is_array($this->NM_ajax_info['errList']['nombre_transacciones']))
                  {
                      $this->NM_ajax_info['errList']['nombre_transacciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombre_transacciones'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_transacciones) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre Archivo de Transacciones " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_transacciones']))
              {
                  $Campos_Erros['nombre_transacciones'] = array();
              }
              $Campos_Erros['nombre_transacciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_transacciones']) || !is_array($this->NM_ajax_info['errList']['nombre_transacciones']))
              {
                  $this->NM_ajax_info['errList']['nombre_transacciones'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_transacciones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_transacciones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_transacciones

    function ValidateField_nombre_control(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_control']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['nombre_control'] == "on")) 
      { 
          if ($this->nombre_control == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nombre Archivo de Control" ; 
              if (!isset($Campos_Erros['nombre_control']))
              {
                  $Campos_Erros['nombre_control'] = array();
              }
              $Campos_Erros['nombre_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nombre_control']) || !is_array($this->NM_ajax_info['errList']['nombre_control']))
                  {
                      $this->NM_ajax_info['errList']['nombre_control'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombre_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_control) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre Archivo de Control " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_control']))
              {
                  $Campos_Erros['nombre_control'] = array();
              }
              $Campos_Erros['nombre_control'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_control']) || !is_array($this->NM_ajax_info['errList']['nombre_control']))
              {
                  $this->NM_ajax_info['errList']['nombre_control'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_control'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_control';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_control

    function ValidateField_factura_ini(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->factura_ini, $this->field_config['factura_ini']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->factura_ini != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->factura_ini) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura Inicial: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['factura_ini']))
                  {
                      $Campos_Erros['factura_ini'] = array();
                  }
                  $Campos_Erros['factura_ini'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['factura_ini']) || !is_array($this->NM_ajax_info['errList']['factura_ini']))
                  {
                      $this->NM_ajax_info['errList']['factura_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_ini'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->factura_ini, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura Inicial; " ; 
                  if (!isset($Campos_Erros['factura_ini']))
                  {
                      $Campos_Erros['factura_ini'] = array();
                  }
                  $Campos_Erros['factura_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['factura_ini']) || !is_array($this->NM_ajax_info['errList']['factura_ini']))
                  {
                      $this->NM_ajax_info['errList']['factura_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['factura_ini']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['factura_ini'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Factura Inicial" ; 
              if (!isset($Campos_Erros['factura_ini']))
              {
                  $Campos_Erros['factura_ini'] = array();
              }
              $Campos_Erros['factura_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['factura_ini']) || !is_array($this->NM_ajax_info['errList']['factura_ini']))
                  {
                      $this->NM_ajax_info['errList']['factura_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'factura_ini';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_factura_ini

    function ValidateField_factura_fin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->factura_fin, $this->field_config['factura_fin']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->factura_fin != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->factura_fin) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura Final: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['factura_fin']))
                  {
                      $Campos_Erros['factura_fin'] = array();
                  }
                  $Campos_Erros['factura_fin'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['factura_fin']) || !is_array($this->NM_ajax_info['errList']['factura_fin']))
                  {
                      $this->NM_ajax_info['errList']['factura_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_fin'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->factura_fin, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura Final; " ; 
                  if (!isset($Campos_Erros['factura_fin']))
                  {
                      $Campos_Erros['factura_fin'] = array();
                  }
                  $Campos_Erros['factura_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['factura_fin']) || !is_array($this->NM_ajax_info['errList']['factura_fin']))
                  {
                      $this->NM_ajax_info['errList']['factura_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['factura_fin']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['factura_fin'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Factura Final" ; 
              if (!isset($Campos_Erros['factura_fin']))
              {
                  $Campos_Erros['factura_fin'] = array();
              }
              $Campos_Erros['factura_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['factura_fin']) || !is_array($this->NM_ajax_info['errList']['factura_fin']))
                  {
                      $this->NM_ajax_info['errList']['factura_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['factura_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'factura_fin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_factura_fin

    function ValidateField_remision_ini(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->remision_ini, $this->field_config['remision_ini']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->remision_ini != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->remision_ini) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Remisión Inicial: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['remision_ini']))
                  {
                      $Campos_Erros['remision_ini'] = array();
                  }
                  $Campos_Erros['remision_ini'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['remision_ini']) || !is_array($this->NM_ajax_info['errList']['remision_ini']))
                  {
                      $this->NM_ajax_info['errList']['remision_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_ini'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->remision_ini, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Remisión Inicial; " ; 
                  if (!isset($Campos_Erros['remision_ini']))
                  {
                      $Campos_Erros['remision_ini'] = array();
                  }
                  $Campos_Erros['remision_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['remision_ini']) || !is_array($this->NM_ajax_info['errList']['remision_ini']))
                  {
                      $this->NM_ajax_info['errList']['remision_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_ini'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['remision_ini']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['remision_ini'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Remisión Inicial" ; 
              if (!isset($Campos_Erros['remision_ini']))
              {
                  $Campos_Erros['remision_ini'] = array();
              }
              $Campos_Erros['remision_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['remision_ini']) || !is_array($this->NM_ajax_info['errList']['remision_ini']))
                  {
                      $this->NM_ajax_info['errList']['remision_ini'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_ini'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'remision_ini';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_remision_ini

    function ValidateField_remision_fin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->remision_fin, $this->field_config['remision_fin']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->remision_fin != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->remision_fin) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Remisión Final: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['remision_fin']))
                  {
                      $Campos_Erros['remision_fin'] = array();
                  }
                  $Campos_Erros['remision_fin'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['remision_fin']) || !is_array($this->NM_ajax_info['errList']['remision_fin']))
                  {
                      $this->NM_ajax_info['errList']['remision_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_fin'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->remision_fin, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Remisión Final; " ; 
                  if (!isset($Campos_Erros['remision_fin']))
                  {
                      $Campos_Erros['remision_fin'] = array();
                  }
                  $Campos_Erros['remision_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['remision_fin']) || !is_array($this->NM_ajax_info['errList']['remision_fin']))
                  {
                      $this->NM_ajax_info['errList']['remision_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_fin'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['remision_fin']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['php_cmp_required']['remision_fin'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Remisión Final" ; 
              if (!isset($Campos_Erros['remision_fin']))
              {
                  $Campos_Erros['remision_fin'] = array();
              }
              $Campos_Erros['remision_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['remision_fin']) || !is_array($this->NM_ajax_info['errList']['remision_fin']))
                  {
                      $this->NM_ajax_info['errList']['remision_fin'] = array();
                  }
                  $this->NM_ajax_info['errList']['remision_fin'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'remision_fin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_remision_fin

    function ValidateField_consulta_min(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->consulta_min === "" || is_null($this->consulta_min))  
      { 
          $this->consulta_min = 0;
          $this->sc_force_zero[] = 'consulta_min';
      } 
      nm_limpa_numero($this->consulta_min, $this->field_config['consulta_min']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->consulta_min != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->consulta_min) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Consulta Min: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['consulta_min']))
                  {
                      $Campos_Erros['consulta_min'] = array();
                  }
                  $Campos_Erros['consulta_min'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['consulta_min']) || !is_array($this->NM_ajax_info['errList']['consulta_min']))
                  {
                      $this->NM_ajax_info['errList']['consulta_min'] = array();
                  }
                  $this->NM_ajax_info['errList']['consulta_min'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->consulta_min, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Consulta Min; " ; 
                  if (!isset($Campos_Erros['consulta_min']))
                  {
                      $Campos_Erros['consulta_min'] = array();
                  }
                  $Campos_Erros['consulta_min'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['consulta_min']) || !is_array($this->NM_ajax_info['errList']['consulta_min']))
                  {
                      $this->NM_ajax_info['errList']['consulta_min'] = array();
                  }
                  $this->NM_ajax_info['errList']['consulta_min'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'consulta_min';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_consulta_min

    function ValidateField_consulta_max(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->consulta_max === "" || is_null($this->consulta_max))  
      { 
          $this->consulta_max = 0;
          $this->sc_force_zero[] = 'consulta_max';
      } 
      nm_limpa_numero($this->consulta_max, $this->field_config['consulta_max']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->consulta_max != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->consulta_max) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Consulta Max: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['consulta_max']))
                  {
                      $Campos_Erros['consulta_max'] = array();
                  }
                  $Campos_Erros['consulta_max'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['consulta_max']) || !is_array($this->NM_ajax_info['errList']['consulta_max']))
                  {
                      $this->NM_ajax_info['errList']['consulta_max'] = array();
                  }
                  $this->NM_ajax_info['errList']['consulta_max'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->consulta_max, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Consulta Max; " ; 
                  if (!isset($Campos_Erros['consulta_max']))
                  {
                      $Campos_Erros['consulta_max'] = array();
                  }
                  $Campos_Erros['consulta_max'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['consulta_max']) || !is_array($this->NM_ajax_info['errList']['consulta_max']))
                  {
                      $this->NM_ajax_info['errList']['consulta_max'] = array();
                  }
                  $this->NM_ajax_info['errList']['consulta_max'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'consulta_max';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_consulta_max

    function ValidateField_lineas_consultas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->lineas_consultas === "" || is_null($this->lineas_consultas))  
      { 
          $this->lineas_consultas = 0;
          $this->sc_force_zero[] = 'lineas_consultas';
      } 
      nm_limpa_numero($this->lineas_consultas, $this->field_config['lineas_consultas']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->lineas_consultas != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->lineas_consultas) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Consultas: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['lineas_consultas']))
                  {
                      $Campos_Erros['lineas_consultas'] = array();
                  }
                  $Campos_Erros['lineas_consultas'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['lineas_consultas']) || !is_array($this->NM_ajax_info['errList']['lineas_consultas']))
                  {
                      $this->NM_ajax_info['errList']['lineas_consultas'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_consultas'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->lineas_consultas, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Consultas; " ; 
                  if (!isset($Campos_Erros['lineas_consultas']))
                  {
                      $Campos_Erros['lineas_consultas'] = array();
                  }
                  $Campos_Erros['lineas_consultas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['lineas_consultas']) || !is_array($this->NM_ajax_info['errList']['lineas_consultas']))
                  {
                      $this->NM_ajax_info['errList']['lineas_consultas'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_consultas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lineas_consultas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lineas_consultas

    function ValidateField_lineas_usuarios(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->lineas_usuarios === "" || is_null($this->lineas_usuarios))  
      { 
          $this->lineas_usuarios = 0;
          $this->sc_force_zero[] = 'lineas_usuarios';
      } 
      nm_limpa_numero($this->lineas_usuarios, $this->field_config['lineas_usuarios']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->lineas_usuarios != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->lineas_usuarios) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Usuarios: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['lineas_usuarios']))
                  {
                      $Campos_Erros['lineas_usuarios'] = array();
                  }
                  $Campos_Erros['lineas_usuarios'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['lineas_usuarios']) || !is_array($this->NM_ajax_info['errList']['lineas_usuarios']))
                  {
                      $this->NM_ajax_info['errList']['lineas_usuarios'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_usuarios'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->lineas_usuarios, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Usuarios; " ; 
                  if (!isset($Campos_Erros['lineas_usuarios']))
                  {
                      $Campos_Erros['lineas_usuarios'] = array();
                  }
                  $Campos_Erros['lineas_usuarios'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['lineas_usuarios']) || !is_array($this->NM_ajax_info['errList']['lineas_usuarios']))
                  {
                      $this->NM_ajax_info['errList']['lineas_usuarios'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_usuarios'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lineas_usuarios';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lineas_usuarios

    function ValidateField_lineas_transacciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->lineas_transacciones === "" || is_null($this->lineas_transacciones))  
      { 
          $this->lineas_transacciones = 0;
          $this->sc_force_zero[] = 'lineas_transacciones';
      } 
      nm_limpa_numero($this->lineas_transacciones, $this->field_config['lineas_transacciones']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->lineas_transacciones != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->lineas_transacciones) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Transacciones: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['lineas_transacciones']))
                  {
                      $Campos_Erros['lineas_transacciones'] = array();
                  }
                  $Campos_Erros['lineas_transacciones'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['lineas_transacciones']) || !is_array($this->NM_ajax_info['errList']['lineas_transacciones']))
                  {
                      $this->NM_ajax_info['errList']['lineas_transacciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_transacciones'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->lineas_transacciones, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Lineas Transacciones; " ; 
                  if (!isset($Campos_Erros['lineas_transacciones']))
                  {
                      $Campos_Erros['lineas_transacciones'] = array();
                  }
                  $Campos_Erros['lineas_transacciones'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['lineas_transacciones']) || !is_array($this->NM_ajax_info['errList']['lineas_transacciones']))
                  {
                      $this->NM_ajax_info['errList']['lineas_transacciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['lineas_transacciones'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lineas_transacciones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lineas_transacciones

    function ValidateField_string_facturas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->string_facturas) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "String Facturas " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['string_facturas']))
              {
                  $Campos_Erros['string_facturas'] = array();
              }
              $Campos_Erros['string_facturas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['string_facturas']) || !is_array($this->NM_ajax_info['errList']['string_facturas']))
              {
                  $this->NM_ajax_info['errList']['string_facturas'] = array();
              }
              $this->NM_ajax_info['errList']['string_facturas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'string_facturas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_string_facturas

    function ValidateField_string_remisiones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->string_remisiones) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "String Remisiones " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['string_remisiones']))
              {
                  $Campos_Erros['string_remisiones'] = array();
              }
              $Campos_Erros['string_remisiones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['string_remisiones']) || !is_array($this->NM_ajax_info['errList']['string_remisiones']))
              {
                  $this->NM_ajax_info['errList']['string_remisiones'] = array();
              }
              $this->NM_ajax_info['errList']['string_remisiones'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'string_remisiones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_string_remisiones

    function ValidateField_string_consultas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->string_consultas) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "String Consultas " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['string_consultas']))
              {
                  $Campos_Erros['string_consultas'] = array();
              }
              $Campos_Erros['string_consultas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['string_consultas']) || !is_array($this->NM_ajax_info['errList']['string_consultas']))
              {
                  $this->NM_ajax_info['errList']['string_consultas'] = array();
              }
              $this->NM_ajax_info['errList']['string_consultas'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'string_consultas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_string_consultas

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
    $this->nmgp_dados_form['id_cliente'] = $this->id_cliente;
    $this->nmgp_dados_form['fecha_presentacion'] = (strlen(trim($this->fecha_presentacion)) > 19) ? str_replace(".", ":", $this->fecha_presentacion) : trim($this->fecha_presentacion);
    $this->nmgp_dados_form['fecha_ini'] = (strlen(trim($this->fecha_ini)) > 19) ? str_replace(".", ":", $this->fecha_ini) : trim($this->fecha_ini);
    $this->nmgp_dados_form['fecha_fin'] = (strlen(trim($this->fecha_fin)) > 19) ? str_replace(".", ":", $this->fecha_fin) : trim($this->fecha_fin);
    $this->nmgp_dados_form['nombre_consultas'] = $this->nombre_consultas;
    $this->nmgp_dados_form['nombre_usuarios'] = $this->nombre_usuarios;
    $this->nmgp_dados_form['nombre_transacciones'] = $this->nombre_transacciones;
    $this->nmgp_dados_form['nombre_control'] = $this->nombre_control;
    $this->nmgp_dados_form['factura_ini'] = $this->factura_ini;
    $this->nmgp_dados_form['factura_fin'] = $this->factura_fin;
    $this->nmgp_dados_form['remision_ini'] = $this->remision_ini;
    $this->nmgp_dados_form['remision_fin'] = $this->remision_fin;
    $this->nmgp_dados_form['consulta_min'] = $this->consulta_min;
    $this->nmgp_dados_form['consulta_max'] = $this->consulta_max;
    $this->nmgp_dados_form['lineas_consultas'] = $this->lineas_consultas;
    $this->nmgp_dados_form['lineas_usuarios'] = $this->lineas_usuarios;
    $this->nmgp_dados_form['lineas_transacciones'] = $this->lineas_transacciones;
    $this->nmgp_dados_form['string_facturas'] = $this->string_facturas;
    $this->nmgp_dados_form['string_remisiones'] = $this->string_remisiones;
    $this->nmgp_dados_form['string_consultas'] = $this->string_consultas;
    $this->nmgp_dados_form['id_rips'] = $this->id_rips;
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_presentacion'] = $this->fecha_presentacion;
      nm_limpa_data($this->fecha_presentacion, $this->field_config['fecha_presentacion']['date_sep']) ; 
      $this->Before_unformat['fecha_ini'] = $this->fecha_ini;
      nm_limpa_data($this->fecha_ini, $this->field_config['fecha_ini']['date_sep']) ; 
      $this->Before_unformat['fecha_fin'] = $this->fecha_fin;
      nm_limpa_data($this->fecha_fin, $this->field_config['fecha_fin']['date_sep']) ; 
      $this->Before_unformat['factura_ini'] = $this->factura_ini;
      nm_limpa_numero($this->factura_ini, $this->field_config['factura_ini']['symbol_grp']) ; 
      $this->Before_unformat['factura_fin'] = $this->factura_fin;
      nm_limpa_numero($this->factura_fin, $this->field_config['factura_fin']['symbol_grp']) ; 
      $this->Before_unformat['remision_ini'] = $this->remision_ini;
      nm_limpa_numero($this->remision_ini, $this->field_config['remision_ini']['symbol_grp']) ; 
      $this->Before_unformat['remision_fin'] = $this->remision_fin;
      nm_limpa_numero($this->remision_fin, $this->field_config['remision_fin']['symbol_grp']) ; 
      $this->Before_unformat['consulta_min'] = $this->consulta_min;
      nm_limpa_numero($this->consulta_min, $this->field_config['consulta_min']['symbol_grp']) ; 
      $this->Before_unformat['consulta_max'] = $this->consulta_max;
      nm_limpa_numero($this->consulta_max, $this->field_config['consulta_max']['symbol_grp']) ; 
      $this->Before_unformat['lineas_consultas'] = $this->lineas_consultas;
      nm_limpa_numero($this->lineas_consultas, $this->field_config['lineas_consultas']['symbol_grp']) ; 
      $this->Before_unformat['lineas_usuarios'] = $this->lineas_usuarios;
      nm_limpa_numero($this->lineas_usuarios, $this->field_config['lineas_usuarios']['symbol_grp']) ; 
      $this->Before_unformat['lineas_transacciones'] = $this->lineas_transacciones;
      nm_limpa_numero($this->lineas_transacciones, $this->field_config['lineas_transacciones']['symbol_grp']) ; 
      $this->Before_unformat['id_rips'] = $this->id_rips;
      nm_limpa_numero($this->id_rips, $this->field_config['id_rips']['symbol_grp']) ; 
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
      if ($Nome_Campo == "factura_ini")
      {
          nm_limpa_numero($this->factura_ini, $this->field_config['factura_ini']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "factura_fin")
      {
          nm_limpa_numero($this->factura_fin, $this->field_config['factura_fin']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "remision_ini")
      {
          nm_limpa_numero($this->remision_ini, $this->field_config['remision_ini']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "remision_fin")
      {
          nm_limpa_numero($this->remision_fin, $this->field_config['remision_fin']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consulta_min")
      {
          nm_limpa_numero($this->consulta_min, $this->field_config['consulta_min']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consulta_max")
      {
          nm_limpa_numero($this->consulta_max, $this->field_config['consulta_max']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "lineas_consultas")
      {
          nm_limpa_numero($this->lineas_consultas, $this->field_config['lineas_consultas']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "lineas_usuarios")
      {
          nm_limpa_numero($this->lineas_usuarios, $this->field_config['lineas_usuarios']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "lineas_transacciones")
      {
          nm_limpa_numero($this->lineas_transacciones, $this->field_config['lineas_transacciones']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_rips")
      {
          nm_limpa_numero($this->id_rips, $this->field_config['id_rips']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_presentacion) && 'null' != $this->fecha_presentacion) || (!empty($format_fields) && isset($format_fields['fecha_presentacion'])))
      {
          nm_volta_data($this->fecha_presentacion, $this->field_config['fecha_presentacion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_presentacion, $this->field_config['fecha_presentacion']['date_format'], $this->field_config['fecha_presentacion']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_presentacion || '' == $this->fecha_presentacion)
      {
          $this->fecha_presentacion = '';
      }
      if ((!empty($this->fecha_ini) && 'null' != $this->fecha_ini) || (!empty($format_fields) && isset($format_fields['fecha_ini'])))
      {
          nm_volta_data($this->fecha_ini, $this->field_config['fecha_ini']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_ini, $this->field_config['fecha_ini']['date_format'], $this->field_config['fecha_ini']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_ini || '' == $this->fecha_ini)
      {
          $this->fecha_ini = '';
      }
      if ((!empty($this->fecha_fin) && 'null' != $this->fecha_fin) || (!empty($format_fields) && isset($format_fields['fecha_fin'])))
      {
          nm_volta_data($this->fecha_fin, $this->field_config['fecha_fin']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_fin, $this->field_config['fecha_fin']['date_format'], $this->field_config['fecha_fin']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_fin || '' == $this->fecha_fin)
      {
          $this->fecha_fin = '';
      }
      if ('' !== $this->factura_ini || (!empty($format_fields) && isset($format_fields['factura_ini'])))
      {
          nmgp_Form_Num_Val($this->factura_ini, $this->field_config['factura_ini']['symbol_grp'], $this->field_config['factura_ini']['symbol_dec'], "0", "S", $this->field_config['factura_ini']['format_neg'], "", "", "-", $this->field_config['factura_ini']['symbol_fmt']) ; 
      }
      if ('' !== $this->factura_fin || (!empty($format_fields) && isset($format_fields['factura_fin'])))
      {
          nmgp_Form_Num_Val($this->factura_fin, $this->field_config['factura_fin']['symbol_grp'], $this->field_config['factura_fin']['symbol_dec'], "0", "S", $this->field_config['factura_fin']['format_neg'], "", "", "-", $this->field_config['factura_fin']['symbol_fmt']) ; 
      }
      if ('' !== $this->remision_ini || (!empty($format_fields) && isset($format_fields['remision_ini'])))
      {
          nmgp_Form_Num_Val($this->remision_ini, $this->field_config['remision_ini']['symbol_grp'], $this->field_config['remision_ini']['symbol_dec'], "0", "S", $this->field_config['remision_ini']['format_neg'], "", "", "-", $this->field_config['remision_ini']['symbol_fmt']) ; 
      }
      if ('' !== $this->remision_fin || (!empty($format_fields) && isset($format_fields['remision_fin'])))
      {
          nmgp_Form_Num_Val($this->remision_fin, $this->field_config['remision_fin']['symbol_grp'], $this->field_config['remision_fin']['symbol_dec'], "0", "S", $this->field_config['remision_fin']['format_neg'], "", "", "-", $this->field_config['remision_fin']['symbol_fmt']) ; 
      }
      if ('' !== $this->consulta_min || (!empty($format_fields) && isset($format_fields['consulta_min'])))
      {
          nmgp_Form_Num_Val($this->consulta_min, $this->field_config['consulta_min']['symbol_grp'], $this->field_config['consulta_min']['symbol_dec'], "0", "S", $this->field_config['consulta_min']['format_neg'], "", "", "-", $this->field_config['consulta_min']['symbol_fmt']) ; 
      }
      if ('' !== $this->consulta_max || (!empty($format_fields) && isset($format_fields['consulta_max'])))
      {
          nmgp_Form_Num_Val($this->consulta_max, $this->field_config['consulta_max']['symbol_grp'], $this->field_config['consulta_max']['symbol_dec'], "0", "S", $this->field_config['consulta_max']['format_neg'], "", "", "-", $this->field_config['consulta_max']['symbol_fmt']) ; 
      }
      if ('' !== $this->lineas_consultas || (!empty($format_fields) && isset($format_fields['lineas_consultas'])))
      {
          nmgp_Form_Num_Val($this->lineas_consultas, $this->field_config['lineas_consultas']['symbol_grp'], $this->field_config['lineas_consultas']['symbol_dec'], "0", "S", $this->field_config['lineas_consultas']['format_neg'], "", "", "-", $this->field_config['lineas_consultas']['symbol_fmt']) ; 
      }
      if ('' !== $this->lineas_usuarios || (!empty($format_fields) && isset($format_fields['lineas_usuarios'])))
      {
          nmgp_Form_Num_Val($this->lineas_usuarios, $this->field_config['lineas_usuarios']['symbol_grp'], $this->field_config['lineas_usuarios']['symbol_dec'], "0", "S", $this->field_config['lineas_usuarios']['format_neg'], "", "", "-", $this->field_config['lineas_usuarios']['symbol_fmt']) ; 
      }
      if ('' !== $this->lineas_transacciones || (!empty($format_fields) && isset($format_fields['lineas_transacciones'])))
      {
          nmgp_Form_Num_Val($this->lineas_transacciones, $this->field_config['lineas_transacciones']['symbol_grp'], $this->field_config['lineas_transacciones']['symbol_dec'], "0", "S", $this->field_config['lineas_transacciones']['format_neg'], "", "", "-", $this->field_config['lineas_transacciones']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_presentacion']['date_format'];
      if ($this->fecha_presentacion != "")  
      { 
          nm_conv_data($this->fecha_presentacion, $this->field_config['fecha_presentacion']['date_format']) ; 
          $this->fecha_presentacion_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_presentacion_hora = substr($this->fecha_presentacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_presentacion_hora = substr($this->fecha_presentacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_presentacion_hora = substr($this->fecha_presentacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_presentacion_hora = substr($this->fecha_presentacion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_presentacion_hora = substr($this->fecha_presentacion_hora, 0, -4);
          }
      } 
      if ($this->fecha_presentacion == "" && $use_null)  
      { 
          $this->fecha_presentacion = "null" ; 
      } 
      $this->field_config['fecha_presentacion']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_ini']['date_format'];
      if ($this->fecha_ini != "")  
      { 
          nm_conv_data($this->fecha_ini, $this->field_config['fecha_ini']['date_format']) ; 
          $this->fecha_ini_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_ini_hora = substr($this->fecha_ini_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_ini_hora = substr($this->fecha_ini_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_ini_hora = substr($this->fecha_ini_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_ini_hora = substr($this->fecha_ini_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_ini_hora = substr($this->fecha_ini_hora, 0, -4);
          }
      } 
      if ($this->fecha_ini == "" && $use_null)  
      { 
          $this->fecha_ini = "null" ; 
      } 
      $this->field_config['fecha_ini']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_fin']['date_format'];
      if ($this->fecha_fin != "")  
      { 
          nm_conv_data($this->fecha_fin, $this->field_config['fecha_fin']['date_format']) ; 
          $this->fecha_fin_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_fin_hora = substr($this->fecha_fin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_fin_hora = substr($this->fecha_fin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_fin_hora = substr($this->fecha_fin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_fin_hora = substr($this->fecha_fin_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_fin_hora = substr($this->fecha_fin_hora, 0, -4);
          }
      } 
      if ($this->fecha_fin == "" && $use_null)  
      { 
          $this->fecha_fin = "null" ; 
      } 
      $this->field_config['fecha_fin']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_id_cliente();
          $this->ajax_return_values_fecha_presentacion();
          $this->ajax_return_values_fecha_ini();
          $this->ajax_return_values_fecha_fin();
          $this->ajax_return_values_nombre_consultas();
          $this->ajax_return_values_nombre_usuarios();
          $this->ajax_return_values_nombre_transacciones();
          $this->ajax_return_values_nombre_control();
          $this->ajax_return_values_factura_ini();
          $this->ajax_return_values_factura_fin();
          $this->ajax_return_values_remision_ini();
          $this->ajax_return_values_remision_fin();
          $this->ajax_return_values_consulta_min();
          $this->ajax_return_values_consulta_max();
          $this->ajax_return_values_lineas_consultas();
          $this->ajax_return_values_lineas_usuarios();
          $this->ajax_return_values_lineas_transacciones();
          $this->ajax_return_values_string_facturas();
          $this->ajax_return_values_string_remisiones();
          $this->ajax_return_values_string_consultas();
          $this->ajax_return_values_id_rips();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_rips']['keyVal'] = gs_form_rips_mob_pack_protect_string($this->nmgp_dados_form['id_rips']);
          }
   } // ajax_return_values

          //----- id_cliente
   function ajax_return_values_id_cliente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_cliente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_cliente);
              $aLookup = array();
              $this->_tmp_lookup_id_cliente = $this->id_cliente;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array(); 
}
$aLookup[] = array(gs_form_rips_mob_pack_protect_string('') => str_replace('<', '&lt;',gs_form_rips_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_presentacion = $this->fecha_presentacion;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_factura_ini = $this->factura_ini;
   $old_value_factura_fin = $this->factura_fin;
   $old_value_remision_ini = $this->remision_ini;
   $old_value_remision_fin = $this->remision_fin;
   $old_value_consulta_min = $this->consulta_min;
   $old_value_consulta_max = $this->consulta_max;
   $old_value_lineas_consultas = $this->lineas_consultas;
   $old_value_lineas_usuarios = $this->lineas_usuarios;
   $old_value_lineas_transacciones = $this->lineas_transacciones;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_presentacion = $this->fecha_presentacion;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_factura_ini = $this->factura_ini;
   $unformatted_value_factura_fin = $this->factura_fin;
   $unformatted_value_remision_ini = $this->remision_ini;
   $unformatted_value_remision_fin = $this->remision_fin;
   $unformatted_value_consulta_min = $this->consulta_min;
   $unformatted_value_consulta_max = $this->consulta_max;
   $unformatted_value_lineas_consultas = $this->lineas_consultas;
   $unformatted_value_lineas_usuarios = $this->lineas_usuarios;
   $unformatted_value_lineas_transacciones = $this->lineas_transacciones;

   $nm_comando = "SELECT id_cliente, razon_social  FROM clientes  ORDER BY razon_social";

   $this->fecha_presentacion = $old_value_fecha_presentacion;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->factura_ini = $old_value_factura_ini;
   $this->factura_fin = $old_value_factura_fin;
   $this->remision_ini = $old_value_remision_ini;
   $this->remision_fin = $old_value_remision_fin;
   $this->consulta_min = $old_value_consulta_min;
   $this->consulta_max = $old_value_consulta_max;
   $this->lineas_consultas = $old_value_lineas_consultas;
   $this->lineas_usuarios = $old_value_lineas_usuarios;
   $this->lineas_transacciones = $old_value_lineas_transacciones;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(gs_form_rips_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', gs_form_rips_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'][] = $rs->fields[0];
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
          $sSelComp = "name=\"id_cliente\"";
          if (isset($this->NM_ajax_info['select_html']['id_cliente']) && !empty($this->NM_ajax_info['select_html']['id_cliente']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['id_cliente']);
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

                  if ($this->id_cliente == $sValue)
                  {
                      $this->_tmp_lookup_id_cliente = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['id_cliente'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['id_cliente']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['id_cliente']['valList'][$i] = gs_form_rips_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_cliente']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_cliente']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_cliente']['labList'] = $aLabel;
          }
   }

          //----- fecha_presentacion
   function ajax_return_values_fecha_presentacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_presentacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_presentacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_presentacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_ini
   function ajax_return_values_fecha_ini($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_ini", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_ini);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_ini'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_fin
   function ajax_return_values_fecha_fin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_fin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_fin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_fin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- nombre_consultas
   function ajax_return_values_nombre_consultas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_consultas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_consultas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre_consultas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nombre_usuarios
   function ajax_return_values_nombre_usuarios($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_usuarios", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_usuarios);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre_usuarios'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nombre_transacciones
   function ajax_return_values_nombre_transacciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_transacciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_transacciones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre_transacciones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nombre_control
   function ajax_return_values_nombre_control($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_control", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombre_control);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nombre_control'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- factura_ini
   function ajax_return_values_factura_ini($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factura_ini", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factura_ini);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['factura_ini'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- factura_fin
   function ajax_return_values_factura_fin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("factura_fin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->factura_fin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['factura_fin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- remision_ini
   function ajax_return_values_remision_ini($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("remision_ini", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->remision_ini);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['remision_ini'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- remision_fin
   function ajax_return_values_remision_fin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("remision_fin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->remision_fin);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['remision_fin'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- consulta_min
   function ajax_return_values_consulta_min($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("consulta_min", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->consulta_min);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['consulta_min'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- consulta_max
   function ajax_return_values_consulta_max($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("consulta_max", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->consulta_max);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['consulta_max'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lineas_consultas
   function ajax_return_values_lineas_consultas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lineas_consultas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lineas_consultas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lineas_consultas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lineas_usuarios
   function ajax_return_values_lineas_usuarios($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lineas_usuarios", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lineas_usuarios);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lineas_usuarios'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lineas_transacciones
   function ajax_return_values_lineas_transacciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lineas_transacciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lineas_transacciones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lineas_transacciones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- string_facturas
   function ajax_return_values_string_facturas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("string_facturas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->string_facturas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['string_facturas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- string_remisiones
   function ajax_return_values_string_remisiones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("string_remisiones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->string_remisiones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['string_remisiones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- string_consultas
   function ajax_return_values_string_consultas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("string_consultas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->string_consultas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['string_consultas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_rips
   function ajax_return_values_id_rips($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_rips", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_rips);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_rips'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_rips", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['upload_dir'][$fieldName][] = $newName;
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
      $NM_val_form['id_cliente'] = $this->id_cliente;
      $NM_val_form['fecha_presentacion'] = $this->fecha_presentacion;
      $NM_val_form['fecha_ini'] = $this->fecha_ini;
      $NM_val_form['fecha_fin'] = $this->fecha_fin;
      $NM_val_form['nombre_consultas'] = $this->nombre_consultas;
      $NM_val_form['nombre_usuarios'] = $this->nombre_usuarios;
      $NM_val_form['nombre_transacciones'] = $this->nombre_transacciones;
      $NM_val_form['nombre_control'] = $this->nombre_control;
      $NM_val_form['factura_ini'] = $this->factura_ini;
      $NM_val_form['factura_fin'] = $this->factura_fin;
      $NM_val_form['remision_ini'] = $this->remision_ini;
      $NM_val_form['remision_fin'] = $this->remision_fin;
      $NM_val_form['consulta_min'] = $this->consulta_min;
      $NM_val_form['consulta_max'] = $this->consulta_max;
      $NM_val_form['lineas_consultas'] = $this->lineas_consultas;
      $NM_val_form['lineas_usuarios'] = $this->lineas_usuarios;
      $NM_val_form['lineas_transacciones'] = $this->lineas_transacciones;
      $NM_val_form['string_facturas'] = $this->string_facturas;
      $NM_val_form['string_remisiones'] = $this->string_remisiones;
      $NM_val_form['string_consultas'] = $this->string_consultas;
      $NM_val_form['id_rips'] = $this->id_rips;
      if ($this->id_rips === "" || is_null($this->id_rips))  
      { 
          $this->id_rips = 0;
      } 
      if ($this->id_cliente === "" || is_null($this->id_cliente))  
      { 
          $this->id_cliente = 0;
          $this->sc_force_zero[] = 'id_cliente';
      } 
      if ($this->factura_ini === "" || is_null($this->factura_ini))  
      { 
          $this->factura_ini = 0;
          $this->sc_force_zero[] = 'factura_ini';
      } 
      if ($this->factura_fin === "" || is_null($this->factura_fin))  
      { 
          $this->factura_fin = 0;
          $this->sc_force_zero[] = 'factura_fin';
      } 
      if ($this->remision_ini === "" || is_null($this->remision_ini))  
      { 
          $this->remision_ini = 0;
          $this->sc_force_zero[] = 'remision_ini';
      } 
      if ($this->remision_fin === "" || is_null($this->remision_fin))  
      { 
          $this->remision_fin = 0;
          $this->sc_force_zero[] = 'remision_fin';
      } 
      if ($this->consulta_min === "" || is_null($this->consulta_min))  
      { 
          $this->consulta_min = 0;
          $this->sc_force_zero[] = 'consulta_min';
      } 
      if ($this->consulta_max === "" || is_null($this->consulta_max))  
      { 
          $this->consulta_max = 0;
          $this->sc_force_zero[] = 'consulta_max';
      } 
      if ($this->lineas_consultas === "" || is_null($this->lineas_consultas))  
      { 
          $this->lineas_consultas = 0;
          $this->sc_force_zero[] = 'lineas_consultas';
      } 
      if ($this->lineas_usuarios === "" || is_null($this->lineas_usuarios))  
      { 
          $this->lineas_usuarios = 0;
          $this->sc_force_zero[] = 'lineas_usuarios';
      } 
      if ($this->lineas_transacciones === "" || is_null($this->lineas_transacciones))  
      { 
          $this->lineas_transacciones = 0;
          $this->sc_force_zero[] = 'lineas_transacciones';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_ini == "")  
          { 
              $this->fecha_ini = "null"; 
              $NM_val_null[] = "fecha_ini";
          } 
          if ($this->fecha_fin == "")  
          { 
              $this->fecha_fin = "null"; 
              $NM_val_null[] = "fecha_fin";
          } 
          if ($this->fecha_presentacion == "")  
          { 
              $this->fecha_presentacion = "null"; 
              $NM_val_null[] = "fecha_presentacion";
          } 
          $this->nombre_consultas_before_qstr = $this->nombre_consultas;
          $this->nombre_consultas = substr($this->Db->qstr($this->nombre_consultas), 1, -1); 
          if ($this->nombre_consultas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_consultas = "null"; 
              $NM_val_null[] = "nombre_consultas";
          } 
          $this->nombre_usuarios_before_qstr = $this->nombre_usuarios;
          $this->nombre_usuarios = substr($this->Db->qstr($this->nombre_usuarios), 1, -1); 
          if ($this->nombre_usuarios == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_usuarios = "null"; 
              $NM_val_null[] = "nombre_usuarios";
          } 
          $this->nombre_transacciones_before_qstr = $this->nombre_transacciones;
          $this->nombre_transacciones = substr($this->Db->qstr($this->nombre_transacciones), 1, -1); 
          if ($this->nombre_transacciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_transacciones = "null"; 
              $NM_val_null[] = "nombre_transacciones";
          } 
          $this->nombre_control_before_qstr = $this->nombre_control;
          $this->nombre_control = substr($this->Db->qstr($this->nombre_control), 1, -1); 
          if ($this->nombre_control == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_control = "null"; 
              $NM_val_null[] = "nombre_control";
          } 
          $this->string_facturas_before_qstr = $this->string_facturas;
          $this->string_facturas = substr($this->Db->qstr($this->string_facturas), 1, -1); 
          if ($this->string_facturas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->string_facturas = "null"; 
              $NM_val_null[] = "string_facturas";
          } 
          $this->string_remisiones_before_qstr = $this->string_remisiones;
          $this->string_remisiones = substr($this->Db->qstr($this->string_remisiones), 1, -1); 
          if ($this->string_remisiones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->string_remisiones = "null"; 
              $NM_val_null[] = "string_remisiones";
          } 
          $this->string_consultas_before_qstr = $this->string_consultas;
          $this->string_consultas = substr($this->Db->qstr($this->string_consultas), 1, -1); 
          if ($this->string_consultas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->string_consultas = "null"; 
              $NM_val_null[] = "string_consultas";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 gs_form_rips_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = #$this->fecha_ini#, fecha_fin = #$this->fecha_fin#, factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = #$this->fecha_presentacion#, lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", fecha_fin = " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", fecha_fin = " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = EXTEND('$this->fecha_ini', YEAR TO DAY), fecha_fin = EXTEND('$this->fecha_fin', YEAR TO DAY), factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = EXTEND('$this->fecha_presentacion', YEAR TO DAY), lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", fecha_fin = " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", fecha_fin = " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cliente = $this->id_cliente, fecha_ini = " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", fecha_fin = " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", factura_ini = $this->factura_ini, factura_fin = $this->factura_fin, remision_ini = $this->remision_ini, remision_fin = $this->remision_fin, consulta_min = $this->consulta_min, consulta_max = $this->consulta_max, fecha_presentacion = " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", lineas_consultas = $this->lineas_consultas, lineas_usuarios = $this->lineas_usuarios, lineas_transacciones = $this->lineas_transacciones, nombre_consultas = '$this->nombre_consultas', nombre_usuarios = '$this->nombre_usuarios', nombre_transacciones = '$this->nombre_transacciones', nombre_control = '$this->nombre_control', string_facturas = '$this->string_facturas', string_remisiones = '$this->string_remisiones', string_consultas = '$this->string_consultas'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_rips = $this->id_rips ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_rips = $this->id_rips ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_rips = $this->id_rips ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_rips = $this->id_rips ";  
              }  
              else  
              {
                  $comando .= " WHERE id_rips = $this->id_rips ";  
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
                                  gs_form_rips_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->nombre_consultas = $this->nombre_consultas_before_qstr;
              $this->nombre_usuarios = $this->nombre_usuarios_before_qstr;
              $this->nombre_transacciones = $this->nombre_transacciones_before_qstr;
              $this->nombre_control = $this->nombre_control_before_qstr;
              $this->string_facturas = $this->string_facturas_before_qstr;
              $this->string_remisiones = $this->string_remisiones_before_qstr;
              $this->string_consultas = $this->string_consultas_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_rips'])) { $this->id_rips = $NM_val_form['id_rips']; }
              elseif (isset($this->id_rips)) { $this->nm_limpa_alfa($this->id_rips); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_cliente'])) { $this->id_cliente = $NM_val_form['id_cliente']; }
              elseif (isset($this->id_cliente)) { $this->nm_limpa_alfa($this->id_cliente); }
              if     (isset($NM_val_form) && isset($NM_val_form['factura_ini'])) { $this->factura_ini = $NM_val_form['factura_ini']; }
              elseif (isset($this->factura_ini)) { $this->nm_limpa_alfa($this->factura_ini); }
              if     (isset($NM_val_form) && isset($NM_val_form['factura_fin'])) { $this->factura_fin = $NM_val_form['factura_fin']; }
              elseif (isset($this->factura_fin)) { $this->nm_limpa_alfa($this->factura_fin); }
              if     (isset($NM_val_form) && isset($NM_val_form['remision_ini'])) { $this->remision_ini = $NM_val_form['remision_ini']; }
              elseif (isset($this->remision_ini)) { $this->nm_limpa_alfa($this->remision_ini); }
              if     (isset($NM_val_form) && isset($NM_val_form['remision_fin'])) { $this->remision_fin = $NM_val_form['remision_fin']; }
              elseif (isset($this->remision_fin)) { $this->nm_limpa_alfa($this->remision_fin); }
              if     (isset($NM_val_form) && isset($NM_val_form['consulta_min'])) { $this->consulta_min = $NM_val_form['consulta_min']; }
              elseif (isset($this->consulta_min)) { $this->nm_limpa_alfa($this->consulta_min); }
              if     (isset($NM_val_form) && isset($NM_val_form['consulta_max'])) { $this->consulta_max = $NM_val_form['consulta_max']; }
              elseif (isset($this->consulta_max)) { $this->nm_limpa_alfa($this->consulta_max); }
              if     (isset($NM_val_form) && isset($NM_val_form['lineas_consultas'])) { $this->lineas_consultas = $NM_val_form['lineas_consultas']; }
              elseif (isset($this->lineas_consultas)) { $this->nm_limpa_alfa($this->lineas_consultas); }
              if     (isset($NM_val_form) && isset($NM_val_form['lineas_usuarios'])) { $this->lineas_usuarios = $NM_val_form['lineas_usuarios']; }
              elseif (isset($this->lineas_usuarios)) { $this->nm_limpa_alfa($this->lineas_usuarios); }
              if     (isset($NM_val_form) && isset($NM_val_form['lineas_transacciones'])) { $this->lineas_transacciones = $NM_val_form['lineas_transacciones']; }
              elseif (isset($this->lineas_transacciones)) { $this->nm_limpa_alfa($this->lineas_transacciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_consultas'])) { $this->nombre_consultas = $NM_val_form['nombre_consultas']; }
              elseif (isset($this->nombre_consultas)) { $this->nm_limpa_alfa($this->nombre_consultas); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_usuarios'])) { $this->nombre_usuarios = $NM_val_form['nombre_usuarios']; }
              elseif (isset($this->nombre_usuarios)) { $this->nm_limpa_alfa($this->nombre_usuarios); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_transacciones'])) { $this->nombre_transacciones = $NM_val_form['nombre_transacciones']; }
              elseif (isset($this->nombre_transacciones)) { $this->nm_limpa_alfa($this->nombre_transacciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_control'])) { $this->nombre_control = $NM_val_form['nombre_control']; }
              elseif (isset($this->nombre_control)) { $this->nm_limpa_alfa($this->nombre_control); }
              if     (isset($NM_val_form) && isset($NM_val_form['string_facturas'])) { $this->string_facturas = $NM_val_form['string_facturas']; }
              elseif (isset($this->string_facturas)) { $this->nm_limpa_alfa($this->string_facturas); }
              if     (isset($NM_val_form) && isset($NM_val_form['string_remisiones'])) { $this->string_remisiones = $NM_val_form['string_remisiones']; }
              elseif (isset($this->string_remisiones)) { $this->nm_limpa_alfa($this->string_remisiones); }
              if     (isset($NM_val_form) && isset($NM_val_form['string_consultas'])) { $this->string_consultas = $NM_val_form['string_consultas']; }
              elseif (isset($this->string_consultas)) { $this->nm_limpa_alfa($this->string_consultas); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_cliente', 'fecha_presentacion', 'fecha_ini', 'fecha_fin', 'nombre_consultas', 'nombre_usuarios', 'nombre_transacciones', 'nombre_control', 'factura_ini', 'factura_fin', 'remision_ini', 'remision_fin', 'consulta_min', 'consulta_max', 'lineas_consultas', 'lineas_usuarios', 'lineas_transacciones', 'string_facturas', 'string_remisiones', 'string_consultas'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_rips, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      gs_form_rips_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES ($this->id_cliente, #$this->fecha_ini#, #$this->fecha_fin#, $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, #$this->fecha_presentacion#, $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, EXTEND('$this->fecha_ini', YEAR TO DAY), EXTEND('$this->fecha_fin', YEAR TO DAY), $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, EXTEND('$this->fecha_presentacion', YEAR TO DAY), $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas) VALUES (" . $NM_seq_auto . "$this->id_cliente, " . $this->Ini->date_delim . $this->fecha_ini . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_fin . $this->Ini->date_delim1 . ", $this->factura_ini, $this->factura_fin, $this->remision_ini, $this->remision_fin, $this->consulta_min, $this->consulta_max, " . $this->Ini->date_delim . $this->fecha_presentacion . $this->Ini->date_delim1 . ", $this->lineas_consultas, $this->lineas_usuarios, $this->lineas_transacciones, '$this->nombre_consultas', '$this->nombre_usuarios', '$this->nombre_transacciones', '$this->nombre_control', '$this->string_facturas', '$this->string_remisiones', '$this->string_consultas')"; 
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
                              gs_form_rips_mob_pack_ajax_response();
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
                          gs_form_rips_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_rips =  $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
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
                  $this->id_rips = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->nombre_consultas = $this->nombre_consultas_before_qstr;
              $this->nombre_usuarios = $this->nombre_usuarios_before_qstr;
              $this->nombre_transacciones = $this->nombre_transacciones_before_qstr;
              $this->nombre_control = $this->nombre_control_before_qstr;
              $this->string_facturas = $this->string_facturas_before_qstr;
              $this->string_remisiones = $this->string_remisiones_before_qstr;
              $this->string_consultas = $this->string_consultas_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->nombre_consultas = $this->nombre_consultas_before_qstr;
              $this->nombre_usuarios = $this->nombre_usuarios_before_qstr;
              $this->nombre_transacciones = $this->nombre_transacciones_before_qstr;
              $this->nombre_control = $this->nombre_control_before_qstr;
              $this->string_facturas = $this->string_facturas_before_qstr;
              $this->string_remisiones = $this->string_remisiones_before_qstr;
              $this->string_consultas = $this->string_consultas_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['return_edit'] = "new";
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
          $this->id_rips = substr($this->Db->qstr($this->id_rips), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_rips = $this->id_rips "); 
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
                          gs_form_rips_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['parms'] = "id_rips?#?$this->id_rips?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_rips = null === $this->id_rips ? null : substr($this->Db->qstr($this->id_rips), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_rips)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_rips) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_gs_form_rips_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total'] = $qt_geral_reg_gs_form_rips_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_rips))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_rips < $this->id_rips "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_rips < $this->id_rips "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_rips < $this->id_rips "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_rips < $this->id_rips "; 
              }
              else  
              {
                  $Key_Where = "id_rips < $this->id_rips "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_gs_form_rips_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] > $qt_geral_reg_gs_form_rips_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = $qt_geral_reg_gs_form_rips_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = $qt_geral_reg_gs_form_rips_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_rips, id_cliente, str_replace (convert(char(10),fecha_ini,102), '.', '-') + ' ' + convert(char(8),fecha_ini,20), str_replace (convert(char(10),fecha_fin,102), '.', '-') + ' ' + convert(char(8),fecha_fin,20), factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, str_replace (convert(char(10),fecha_presentacion,102), '.', '-') + ' ' + convert(char(8),fecha_presentacion,20), lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_rips, id_cliente, convert(char(23),fecha_ini,121), convert(char(23),fecha_fin,121), factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, convert(char(23),fecha_presentacion,121), lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_rips, id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_rips, id_cliente, EXTEND(fecha_ini, YEAR TO DAY), EXTEND(fecha_fin, YEAR TO DAY), factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, EXTEND(fecha_presentacion, YEAR TO DAY), lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_rips, id_cliente, fecha_ini, fecha_fin, factura_ini, factura_fin, remision_ini, remision_fin, consulta_min, consulta_max, fecha_presentacion, lineas_consultas, lineas_usuarios, lineas_transacciones, nombre_consultas, nombre_usuarios, nombre_transacciones, nombre_control, string_facturas, string_remisiones, string_consultas from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_rips = $this->id_rips"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_rips = $this->id_rips"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_rips = $this->id_rips"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_rips = $this->id_rips"; 
              }  
              else  
              {
                  $aWhere[] = "id_rips = $this->id_rips"; 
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
          $sc_order_by = "id_rips";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['calcular'] = $this->nmgp_botoes['calcular'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['calcular'] = $this->nmgp_botoes['calcular'] = "on";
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
              $this->id_rips = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_rips'] = $this->id_rips;
              $this->id_cliente = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_cliente'] = $this->id_cliente;
              $this->fecha_ini = $rs->fields[2] ; 
              $this->nmgp_dados_select['fecha_ini'] = $this->fecha_ini;
              $this->fecha_fin = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha_fin'] = $this->fecha_fin;
              $this->factura_ini = $rs->fields[4] ; 
              $this->nmgp_dados_select['factura_ini'] = $this->factura_ini;
              $this->factura_fin = $rs->fields[5] ; 
              $this->nmgp_dados_select['factura_fin'] = $this->factura_fin;
              $this->remision_ini = $rs->fields[6] ; 
              $this->nmgp_dados_select['remision_ini'] = $this->remision_ini;
              $this->remision_fin = $rs->fields[7] ; 
              $this->nmgp_dados_select['remision_fin'] = $this->remision_fin;
              $this->consulta_min = $rs->fields[8] ; 
              $this->nmgp_dados_select['consulta_min'] = $this->consulta_min;
              $this->consulta_max = $rs->fields[9] ; 
              $this->nmgp_dados_select['consulta_max'] = $this->consulta_max;
              $this->fecha_presentacion = $rs->fields[10] ; 
              $this->nmgp_dados_select['fecha_presentacion'] = $this->fecha_presentacion;
              $this->lineas_consultas = $rs->fields[11] ; 
              $this->nmgp_dados_select['lineas_consultas'] = $this->lineas_consultas;
              $this->lineas_usuarios = $rs->fields[12] ; 
              $this->nmgp_dados_select['lineas_usuarios'] = $this->lineas_usuarios;
              $this->lineas_transacciones = $rs->fields[13] ; 
              $this->nmgp_dados_select['lineas_transacciones'] = $this->lineas_transacciones;
              $this->nombre_consultas = $rs->fields[14] ; 
              $this->nmgp_dados_select['nombre_consultas'] = $this->nombre_consultas;
              $this->nombre_usuarios = $rs->fields[15] ; 
              $this->nmgp_dados_select['nombre_usuarios'] = $this->nombre_usuarios;
              $this->nombre_transacciones = $rs->fields[16] ; 
              $this->nmgp_dados_select['nombre_transacciones'] = $this->nombre_transacciones;
              $this->nombre_control = $rs->fields[17] ; 
              $this->nmgp_dados_select['nombre_control'] = $this->nombre_control;
              $this->string_facturas = $rs->fields[18] ; 
              $this->nmgp_dados_select['string_facturas'] = $this->string_facturas;
              $this->string_remisiones = $rs->fields[19] ; 
              $this->nmgp_dados_select['string_remisiones'] = $this->string_remisiones;
              $this->string_consultas = $rs->fields[20] ; 
              $this->nmgp_dados_select['string_consultas'] = $this->string_consultas;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_rips = (string)$this->id_rips; 
              $this->id_cliente = (string)$this->id_cliente; 
              $this->factura_ini = (string)$this->factura_ini; 
              $this->factura_fin = (string)$this->factura_fin; 
              $this->remision_ini = (string)$this->remision_ini; 
              $this->remision_fin = (string)$this->remision_fin; 
              $this->consulta_min = (string)$this->consulta_min; 
              $this->consulta_max = (string)$this->consulta_max; 
              $this->lineas_consultas = (string)$this->lineas_consultas; 
              $this->lineas_usuarios = (string)$this->lineas_usuarios; 
              $this->lineas_transacciones = (string)$this->lineas_transacciones; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['parms'] = "id_rips?#?$this->id_rips?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['reg_start'] < $qt_geral_reg_gs_form_rips_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opcao']   = '';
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
              $this->id_rips = "";  
              $this->nmgp_dados_form["id_rips"] = $this->id_rips;
              $this->id_cliente = "";  
              $this->nmgp_dados_form["id_cliente"] = $this->id_cliente;
              $this->fecha_ini = "";  
              $this->fecha_ini_hora = "" ;  
              $this->nmgp_dados_form["fecha_ini"] = $this->fecha_ini;
              $this->fecha_fin = "";  
              $this->fecha_fin_hora = "" ;  
              $this->nmgp_dados_form["fecha_fin"] = $this->fecha_fin;
              $this->factura_ini = "";  
              $this->nmgp_dados_form["factura_ini"] = $this->factura_ini;
              $this->factura_fin = "";  
              $this->nmgp_dados_form["factura_fin"] = $this->factura_fin;
              $this->remision_ini = "";  
              $this->nmgp_dados_form["remision_ini"] = $this->remision_ini;
              $this->remision_fin = "";  
              $this->nmgp_dados_form["remision_fin"] = $this->remision_fin;
              $this->consulta_min = "";  
              $this->nmgp_dados_form["consulta_min"] = $this->consulta_min;
              $this->consulta_max = "";  
              $this->nmgp_dados_form["consulta_max"] = $this->consulta_max;
              $this->fecha_presentacion = "";  
              $this->fecha_presentacion_hora = "" ;  
              $this->nmgp_dados_form["fecha_presentacion"] = $this->fecha_presentacion;
              $this->lineas_consultas = "";  
              $this->nmgp_dados_form["lineas_consultas"] = $this->lineas_consultas;
              $this->lineas_usuarios = "";  
              $this->nmgp_dados_form["lineas_usuarios"] = $this->lineas_usuarios;
              $this->lineas_transacciones = "";  
              $this->nmgp_dados_form["lineas_transacciones"] = $this->lineas_transacciones;
              $this->nombre_consultas = "";  
              $this->nmgp_dados_form["nombre_consultas"] = $this->nombre_consultas;
              $this->nombre_usuarios = "";  
              $this->nmgp_dados_form["nombre_usuarios"] = $this->nombre_usuarios;
              $this->nombre_transacciones = "";  
              $this->nmgp_dados_form["nombre_transacciones"] = $this->nombre_transacciones;
              $this->nombre_control = "";  
              $this->nmgp_dados_form["nombre_control"] = $this->nombre_control;
              $this->string_facturas = "";  
              $this->nmgp_dados_form["string_facturas"] = $this->string_facturas;
              $this->string_remisiones = "";  
              $this->nmgp_dados_form["string_remisiones"] = $this->string_remisiones;
              $this->string_consultas = "";  
              $this->nmgp_dados_form["string_consultas"] = $this->string_consultas;
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select'];
                  $this->id_cliente = $this->nmgp_dados_select['id_cliente'];  
                  $this->fecha_ini = $this->nmgp_dados_select['fecha_ini'];  
                  $this->fecha_fin = $this->nmgp_dados_select['fecha_fin'];  
                  $this->factura_ini = $this->nmgp_dados_select['factura_ini'];  
                  $this->factura_fin = $this->nmgp_dados_select['factura_fin'];  
                  $this->remision_ini = $this->nmgp_dados_select['remision_ini'];  
                  $this->remision_fin = $this->nmgp_dados_select['remision_fin'];  
                  $this->consulta_min = $this->nmgp_dados_select['consulta_min'];  
                  $this->consulta_max = $this->nmgp_dados_select['consulta_max'];  
                  $this->fecha_presentacion = $this->nmgp_dados_select['fecha_presentacion'];  
                  $this->lineas_consultas = $this->nmgp_dados_select['lineas_consultas'];  
                  $this->lineas_usuarios = $this->nmgp_dados_select['lineas_usuarios'];  
                  $this->lineas_transacciones = $this->nmgp_dados_select['lineas_transacciones'];  
                  $this->nombre_consultas = $this->nmgp_dados_select['nombre_consultas'];  
                  $this->nombre_usuarios = $this->nmgp_dados_select['nombre_usuarios'];  
                  $this->nombre_transacciones = $this->nmgp_dados_select['nombre_transacciones'];  
                  $this->nombre_control = $this->nmgp_dados_select['nombre_control'];  
                  $this->string_facturas = $this->nmgp_dados_select['string_facturas'];  
                  $this->string_remisiones = $this->nmgp_dados_select['string_remisiones'];  
                  $this->string_consultas = $this->nmgp_dados_select['string_consultas'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " where id_rips < $this->id_rips" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_rips = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " where id_rips > $this->id_rips" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_rips = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter']))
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
     $this->id_rips = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_rips) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_rips = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_rips'] =  $this->id_rips;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_cliente']['0'] =  $nmgp_dados_select['id_cliente'];
           $this->SC_log_arr['fields']['fecha_ini']['0'] =  $nmgp_dados_select['fecha_ini'];
           $this->SC_log_arr['fields']['fecha_fin']['0'] =  $nmgp_dados_select['fecha_fin'];
           $this->SC_log_arr['fields']['factura_ini']['0'] =  $nmgp_dados_select['factura_ini'];
           $this->SC_log_arr['fields']['factura_fin']['0'] =  $nmgp_dados_select['factura_fin'];
           $this->SC_log_arr['fields']['remision_ini']['0'] =  $nmgp_dados_select['remision_ini'];
           $this->SC_log_arr['fields']['remision_fin']['0'] =  $nmgp_dados_select['remision_fin'];
           $this->SC_log_arr['fields']['consulta_min']['0'] =  $nmgp_dados_select['consulta_min'];
           $this->SC_log_arr['fields']['consulta_max']['0'] =  $nmgp_dados_select['consulta_max'];
           $this->SC_log_arr['fields']['fecha_presentacion']['0'] =  $nmgp_dados_select['fecha_presentacion'];
           $this->SC_log_arr['fields']['lineas_consultas']['0'] =  $nmgp_dados_select['lineas_consultas'];
           $this->SC_log_arr['fields']['lineas_usuarios']['0'] =  $nmgp_dados_select['lineas_usuarios'];
           $this->SC_log_arr['fields']['lineas_transacciones']['0'] =  $nmgp_dados_select['lineas_transacciones'];
           $this->SC_log_arr['fields']['nombre_consultas']['0'] =  $nmgp_dados_select['nombre_consultas'];
           $this->SC_log_arr['fields']['nombre_usuarios']['0'] =  $nmgp_dados_select['nombre_usuarios'];
           $this->SC_log_arr['fields']['nombre_transacciones']['0'] =  $nmgp_dados_select['nombre_transacciones'];
           $this->SC_log_arr['fields']['nombre_control']['0'] =  $nmgp_dados_select['nombre_control'];
           $this->SC_log_arr['fields']['string_facturas']['0'] =  $nmgp_dados_select['string_facturas'];
           $this->SC_log_arr['fields']['string_remisiones']['0'] =  $nmgp_dados_select['string_remisiones'];
           $this->SC_log_arr['fields']['string_consultas']['0'] =  $nmgp_dados_select['string_consultas'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_cliente']['1'] =  $this->id_cliente;
       $this->SC_log_arr['fields']['fecha_ini']['1'] =  $this->fecha_ini;
       $this->SC_log_arr['fields']['fecha_fin']['1'] =  $this->fecha_fin;
       $this->SC_log_arr['fields']['factura_ini']['1'] =  $this->factura_ini;
       $this->SC_log_arr['fields']['factura_fin']['1'] =  $this->factura_fin;
       $this->SC_log_arr['fields']['remision_ini']['1'] =  $this->remision_ini;
       $this->SC_log_arr['fields']['remision_fin']['1'] =  $this->remision_fin;
       $this->SC_log_arr['fields']['consulta_min']['1'] =  $this->consulta_min;
       $this->SC_log_arr['fields']['consulta_max']['1'] =  $this->consulta_max;
       $this->SC_log_arr['fields']['fecha_presentacion']['1'] =  $this->fecha_presentacion;
       $this->SC_log_arr['fields']['lineas_consultas']['1'] =  $this->lineas_consultas;
       $this->SC_log_arr['fields']['lineas_usuarios']['1'] =  $this->lineas_usuarios;
       $this->SC_log_arr['fields']['lineas_transacciones']['1'] =  $this->lineas_transacciones;
       $this->SC_log_arr['fields']['nombre_consultas']['1'] =  $this->nombre_consultas;
       $this->SC_log_arr['fields']['nombre_usuarios']['1'] =  $this->nombre_usuarios;
       $this->SC_log_arr['fields']['nombre_transacciones']['1'] =  $this->nombre_transacciones;
       $this->SC_log_arr['fields']['nombre_control']['1'] =  $this->nombre_control;
       $this->SC_log_arr['fields']['string_facturas']['1'] =  $this->string_facturas;
       $this->SC_log_arr['fields']['string_remisiones']['1'] =  $this->string_remisiones;
       $this->SC_log_arr['fields']['string_consultas']['1'] =  $this->string_consultas;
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
       $Log_labels['id_cliente'] =  "Cliente";
       $Log_labels['fecha_ini'] =  "Fecha Inicial";
       $Log_labels['fecha_fin'] =  "Fecha Final";
       $Log_labels['factura_ini'] =  "Factura Inicial";
       $Log_labels['factura_fin'] =  "Factura Final";
       $Log_labels['remision_ini'] =  "Remisión Inicial";
       $Log_labels['remision_fin'] =  "Remisión Final";
       $Log_labels['consulta_min'] =  "Consulta Min";
       $Log_labels['consulta_max'] =  "Consulta Max";
       $Log_labels['fecha_presentacion'] =  "Fecha Presentación";
       $Log_labels['lineas_consultas'] =  "Lineas Consultas";
       $Log_labels['lineas_usuarios'] =  "Lineas Usuarios";
       $Log_labels['lineas_transacciones'] =  "Lineas Transacciones";
       $Log_labels['nombre_consultas'] =  "Nombre Archivo de Consultas";
       $Log_labels['nombre_usuarios'] =  "Nombre Archivo de Usuarios";
       $Log_labels['nombre_transacciones'] =  "Nombre Archivo de Transacciones";
       $Log_labels['nombre_control'] =  "Nombre Archivo de Control";
       $Log_labels['string_facturas'] =  "String Facturas";
       $Log_labels['string_remisiones'] =  "String Remisiones";
       $Log_labels['string_consultas'] =  "String Consultas";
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function fecha_presentacion_onChange()
{
$_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro'] = 'on';
  
$original_fecha_presentacion = $this->fecha_presentacion;
$original_nombre_consultas = $this->nombre_consultas;
$original_nombre_usuarios = $this->nombre_usuarios;
$original_nombre_transacciones = $this->nombre_transacciones;
$original_nombre_control = $this->nombre_control;


$date = date($this->fecha_presentacion );

$year = date("y", strtotime($date)); 
$month = date("m", strtotime($date)); 
$day = date("d", strtotime($date)); 

$name_consultas = "AC".$day.$month.$year;
$name_usuarios = "US".$day.$month.$year;
$name_transac = "AF".$day.$month.$year;
$name_control = "CT".$day.$month.$year;

$this->nombre_consultas  = $name_consultas;
$this->nombre_usuarios  = $name_usuarios;
$this->nombre_transacciones  = $name_transac;
$this->nombre_control  = $name_control;




$modificado_fecha_presentacion = $this->fecha_presentacion;
$modificado_nombre_consultas = $this->nombre_consultas;
$modificado_nombre_usuarios = $this->nombre_usuarios;
$modificado_nombre_transacciones = $this->nombre_transacciones;
$modificado_nombre_control = $this->nombre_control;
$this->nm_formatar_campos('fecha_presentacion', 'nombre_consultas', 'nombre_usuarios', 'nombre_transacciones', 'nombre_control');
if ($original_fecha_presentacion !== $modificado_fecha_presentacion || isset($this->nmgp_cmp_readonly['fecha_presentacion']) || (isset($bFlagRead_fecha_presentacion) && $bFlagRead_fecha_presentacion))
{
    $this->ajax_return_values_fecha_presentacion(true);
}
if ($original_nombre_consultas !== $modificado_nombre_consultas || isset($this->nmgp_cmp_readonly['nombre_consultas']) || (isset($bFlagRead_nombre_consultas) && $bFlagRead_nombre_consultas))
{
    $this->ajax_return_values_nombre_consultas(true);
}
if ($original_nombre_usuarios !== $modificado_nombre_usuarios || isset($this->nmgp_cmp_readonly['nombre_usuarios']) || (isset($bFlagRead_nombre_usuarios) && $bFlagRead_nombre_usuarios))
{
    $this->ajax_return_values_nombre_usuarios(true);
}
if ($original_nombre_transacciones !== $modificado_nombre_transacciones || isset($this->nmgp_cmp_readonly['nombre_transacciones']) || (isset($bFlagRead_nombre_transacciones) && $bFlagRead_nombre_transacciones))
{
    $this->ajax_return_values_nombre_transacciones(true);
}
if ($original_nombre_control !== $modificado_nombre_control || isset($this->nmgp_cmp_readonly['nombre_control']) || (isset($bFlagRead_nombre_control) && $bFlagRead_nombre_control))
{
    $this->ajax_return_values_nombre_control(true);
}
$this->NM_ajax_info['event_field'] = 'fecha';
gs_form_rips_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro'] = 'off';
}
function scajaxbutton_calcular_onClick()
{
$_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro'] = 'on';
  
$original_id_cliente = $this->id_cliente;
$original_fecha_ini = $this->fecha_ini;
$original_fecha_fin = $this->fecha_fin;
$original_factura_ini = $this->factura_ini;
$original_factura_fin = $this->factura_fin;
$original_remision_ini = $this->remision_ini;
$original_remision_fin = $this->remision_fin;
$original_consulta_min = $this->consulta_min;
$original_consulta_max = $this->consulta_max;
$original_lineas_consultas = $this->lineas_consultas;
$original_lineas_transacciones = $this->lineas_transacciones;
$original_lineas_usuarios = $this->lineas_usuarios;
$original_string_facturas = $this->string_facturas;
$original_string_remisiones = $this->string_remisiones;
$original_string_consultas = $this->string_consultas;

$_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro']='off';
$params= array(
		'title' => 'RIPS',
		'position' => 'center',
		'type' => 'error',
		'confirmButtonText' => 'OK',
		);
if(empty($this->id_cliente ))
	{
	$this->nm_mens_alert[] = "Información incompleta! debe llenar Cliente, fecha de presentación y rango de fechas"; $this->nm_params_alert[] = $params; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Información incompleta! debe llenar Cliente, fecha de presentación y rango de fechas", $params); }}

	
 
      $nm_select = "SELECT id_t, doc_factura FROM factura_caja WHERE cliente = $this->id_cliente  AND (fecha_fact >= '$this->fecha_ini' AND fecha_fact <= '$this->fecha_fin')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturas = array();
     if ($this->id_cliente != "")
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
                      $this->ds_facturas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturas = false;
          $this->ds_facturas_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$arr_facturas = array();
if(!empty($this->ds_facturas ))
	{
	$num_facturas = count($this->ds_facturas );
	for($t=0;$t<$num_facturas;$t++)
		{
		$arr_facturas[$t] = (int)filter_var($this->ds_facturas[$t][0], FILTER_SANITIZE_NUMBER_INT);
		}
	}

$min_factura = min($arr_facturas);
$max_factura = max($arr_facturas);

$str_facturas = implode(",",$arr_facturas);
 
      $nm_select = "SELECT id_t FROM remisiones WHERE factura IN($str_facturas)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_remisiones = array();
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
                      $this->ds_remisiones[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_remisiones = false;
          $this->ds_remisiones_erro = $this->Db->ErrorMsg();
      } 
;

$arr_remisiones = array();
if(!empty($this->ds_remisiones ))
	{
	$num_remisiones = count($this->ds_remisiones );
	for($t=0;$t<$num_remisiones;$t++)
		{
		$arr_remisiones[$t] = $this->ds_remisiones[$t][0];
		}
	}

$min_remision = min($arr_remisiones);
$max_remision = max($arr_remisiones);

$str_remisiones = implode(",",$arr_remisiones);
 
      $nm_select = "SELECT id_consulta FROM gs_consulta WHERE remision IN($str_remisiones)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consultas = array();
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
                      $this->ds_consultas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consultas = false;
          $this->ds_consultas_erro = $this->Db->ErrorMsg();
      } 
;

$arr_consultas = array();
if(!empty($this->ds_consultas ))
	{
	$num_consultas = count($this->ds_consultas );
	for($t=0;$t<$num_consultas;$t++)
		{
		$arr_consultas[$t] = $this->ds_consultas[$t][0];
		}
	}

$min_consulta = min($arr_consultas);
$max_consulta = max($arr_consultas);

 
      $nm_select = "SELECT cita FROM gs_consulta WHERE remision IN($str_remisiones)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_citas = array();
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

$arr_citas = array();
if(!empty($this->ds_citas ))
	{
	$num_citas = count($this->ds_citas );
	for($t=0;$t<$num_citas;$t++)
		{
		$arr_citas[$t] = $this->ds_citas[$t][0];
		}
	}

$str_citas = implode(",",$arr_citas);
 
      $nm_select = "SELECT COUNT(id_paciente) FROM gs_agenda WHERE id IN($str_citas) GROUP BY id_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_usuarios = array();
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
                      $this->ds_usuarios[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_usuarios = false;
          $this->ds_usuarios_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_usuarios ))
	{
	$num_usuarios = count($this->ds_usuarios );
	}
else
	{
	$num_usuarios = 0;
	}
	
$this->factura_ini  = $min_factura;
$this->factura_fin  = $max_factura;
$this->remision_ini  = $min_remision;
$this->remision_fin  = $max_remision;
$this->consulta_min  = $min_consulta;
$this->consulta_max  = $max_consulta;
$this->lineas_consultas  = $num_consultas;
$this->lineas_transacciones  = $num_facturas;
$this->lineas_usuarios  = $num_usuarios;

$this->string_facturas  = $str_facturas;
$this->string_remisiones  = $str_remisiones;
$this->string_consultas  = $str_consultas;




$modificado_id_cliente = $this->id_cliente;
$modificado_fecha_ini = $this->fecha_ini;
$modificado_fecha_fin = $this->fecha_fin;
$modificado_factura_ini = $this->factura_ini;
$modificado_factura_fin = $this->factura_fin;
$modificado_remision_ini = $this->remision_ini;
$modificado_remision_fin = $this->remision_fin;
$modificado_consulta_min = $this->consulta_min;
$modificado_consulta_max = $this->consulta_max;
$modificado_lineas_consultas = $this->lineas_consultas;
$modificado_lineas_transacciones = $this->lineas_transacciones;
$modificado_lineas_usuarios = $this->lineas_usuarios;
$modificado_string_facturas = $this->string_facturas;
$modificado_string_remisiones = $this->string_remisiones;
$modificado_string_consultas = $this->string_consultas;
$this->nm_formatar_campos('id_cliente', 'fecha_ini', 'fecha_fin', 'factura_ini', 'factura_fin', 'remision_ini', 'remision_fin', 'consulta_min', 'consulta_max', 'lineas_consultas', 'lineas_transacciones', 'lineas_usuarios', 'string_facturas', 'string_remisiones', 'string_consultas');
if ($original_id_cliente !== $modificado_id_cliente || isset($this->nmgp_cmp_readonly['id_cliente']) || (isset($bFlagRead_id_cliente) && $bFlagRead_id_cliente))
{
    $this->ajax_return_values_id_cliente(true);
}
if ($original_fecha_ini !== $modificado_fecha_ini || isset($this->nmgp_cmp_readonly['fecha_ini']) || (isset($bFlagRead_fecha_ini) && $bFlagRead_fecha_ini))
{
    $this->ajax_return_values_fecha_ini(true);
}
if ($original_fecha_fin !== $modificado_fecha_fin || isset($this->nmgp_cmp_readonly['fecha_fin']) || (isset($bFlagRead_fecha_fin) && $bFlagRead_fecha_fin))
{
    $this->ajax_return_values_fecha_fin(true);
}
if ($original_factura_ini !== $modificado_factura_ini || isset($this->nmgp_cmp_readonly['factura_ini']) || (isset($bFlagRead_factura_ini) && $bFlagRead_factura_ini))
{
    $this->ajax_return_values_factura_ini(true);
}
if ($original_factura_fin !== $modificado_factura_fin || isset($this->nmgp_cmp_readonly['factura_fin']) || (isset($bFlagRead_factura_fin) && $bFlagRead_factura_fin))
{
    $this->ajax_return_values_factura_fin(true);
}
if ($original_remision_ini !== $modificado_remision_ini || isset($this->nmgp_cmp_readonly['remision_ini']) || (isset($bFlagRead_remision_ini) && $bFlagRead_remision_ini))
{
    $this->ajax_return_values_remision_ini(true);
}
if ($original_remision_fin !== $modificado_remision_fin || isset($this->nmgp_cmp_readonly['remision_fin']) || (isset($bFlagRead_remision_fin) && $bFlagRead_remision_fin))
{
    $this->ajax_return_values_remision_fin(true);
}
if ($original_consulta_min !== $modificado_consulta_min || isset($this->nmgp_cmp_readonly['consulta_min']) || (isset($bFlagRead_consulta_min) && $bFlagRead_consulta_min))
{
    $this->ajax_return_values_consulta_min(true);
}
if ($original_consulta_max !== $modificado_consulta_max || isset($this->nmgp_cmp_readonly['consulta_max']) || (isset($bFlagRead_consulta_max) && $bFlagRead_consulta_max))
{
    $this->ajax_return_values_consulta_max(true);
}
if ($original_lineas_consultas !== $modificado_lineas_consultas || isset($this->nmgp_cmp_readonly['lineas_consultas']) || (isset($bFlagRead_lineas_consultas) && $bFlagRead_lineas_consultas))
{
    $this->ajax_return_values_lineas_consultas(true);
}
if ($original_lineas_transacciones !== $modificado_lineas_transacciones || isset($this->nmgp_cmp_readonly['lineas_transacciones']) || (isset($bFlagRead_lineas_transacciones) && $bFlagRead_lineas_transacciones))
{
    $this->ajax_return_values_lineas_transacciones(true);
}
if ($original_lineas_usuarios !== $modificado_lineas_usuarios || isset($this->nmgp_cmp_readonly['lineas_usuarios']) || (isset($bFlagRead_lineas_usuarios) && $bFlagRead_lineas_usuarios))
{
    $this->ajax_return_values_lineas_usuarios(true);
}
if ($original_string_facturas !== $modificado_string_facturas || isset($this->nmgp_cmp_readonly['string_facturas']) || (isset($bFlagRead_string_facturas) && $bFlagRead_string_facturas))
{
    $this->ajax_return_values_string_facturas(true);
}
if ($original_string_remisiones !== $modificado_string_remisiones || isset($this->nmgp_cmp_readonly['string_remisiones']) || (isset($bFlagRead_string_remisiones) && $bFlagRead_string_remisiones))
{
    $this->ajax_return_values_string_remisiones(true);
}
if ($original_string_consultas !== $modificado_string_consultas || isset($this->nmgp_cmp_readonly['string_consultas']) || (isset($bFlagRead_string_consultas) && $bFlagRead_string_consultas))
{
    $this->ajax_return_values_string_consultas(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
gs_form_rips_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['gs_form_rips_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              gs_form_rips_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("gs_form_rips_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_rips", "fecha_ini", "fecha_fin", "factura_ini", "factura_fin", "remision_ini", "remision_fin", "fecha_presentacion", "lineas_consultas", "lineas_usuarios", "lineas_transacciones", "nombre_megaplano", "nombre_consultas", "nombre_usuarios", "nombre_transacciones", "nombre_control"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['csrf_token'];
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

   function Form_lookup_id_cliente()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'] = array(); 
    }

   $old_value_fecha_presentacion = $this->fecha_presentacion;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_factura_ini = $this->factura_ini;
   $old_value_factura_fin = $this->factura_fin;
   $old_value_remision_ini = $this->remision_ini;
   $old_value_remision_fin = $this->remision_fin;
   $old_value_consulta_min = $this->consulta_min;
   $old_value_consulta_max = $this->consulta_max;
   $old_value_lineas_consultas = $this->lineas_consultas;
   $old_value_lineas_usuarios = $this->lineas_usuarios;
   $old_value_lineas_transacciones = $this->lineas_transacciones;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_presentacion = $this->fecha_presentacion;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_factura_ini = $this->factura_ini;
   $unformatted_value_factura_fin = $this->factura_fin;
   $unformatted_value_remision_ini = $this->remision_ini;
   $unformatted_value_remision_fin = $this->remision_fin;
   $unformatted_value_consulta_min = $this->consulta_min;
   $unformatted_value_consulta_max = $this->consulta_max;
   $unformatted_value_lineas_consultas = $this->lineas_consultas;
   $unformatted_value_lineas_usuarios = $this->lineas_usuarios;
   $unformatted_value_lineas_transacciones = $this->lineas_transacciones;

   $nm_comando = "SELECT id_cliente, razon_social  FROM clientes  ORDER BY razon_social";

   $this->fecha_presentacion = $old_value_fecha_presentacion;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->factura_ini = $old_value_factura_ini;
   $this->factura_fin = $old_value_factura_fin;
   $this->remision_ini = $old_value_remision_ini;
   $this->remision_fin = $old_value_remision_fin;
   $this->consulta_min = $old_value_consulta_min;
   $this->consulta_max = $old_value_consulta_max;
   $this->lineas_consultas = $old_value_lineas_consultas;
   $this->lineas_usuarios = $old_value_lineas_usuarios;
   $this->lineas_transacciones = $old_value_lineas_transacciones;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['Lookup_id_cliente'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              gs_form_rips_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_rips", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_ini", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_fin", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "factura_ini", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "factura_fin", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "remision_ini", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "remision_fin", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_presentacion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lineas_consultas", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lineas_usuarios", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "lineas_transacciones", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre_consultas", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre_usuarios", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre_transacciones", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "nombre_control", $arg_search, $data_search);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_gs_form_rips_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['total'] = $qt_geral_reg_gs_form_rips_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_rips_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          gs_form_rips_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_rips";$nm_numeric[] = "id_cliente";$nm_numeric[] = "factura_ini";$nm_numeric[] = "factura_fin";$nm_numeric[] = "remision_ini";$nm_numeric[] = "remision_fin";$nm_numeric[] = "consulta_min";$nm_numeric[] = "consulta_max";$nm_numeric[] = "lineas_consultas";$nm_numeric[] = "lineas_usuarios";$nm_numeric[] = "lineas_transacciones";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_ini'] = "date";$Nm_datas['fecha_fin'] = "date";$Nm_datas['fecha_presentacion'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['SC_sep_date1'];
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
       $nmgp_saida_form = "gs_form_rips_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "gs_form_rips_mob_fim.php";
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
       gs_form_rips_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_rips_mob']['masterValue']);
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
}
?>

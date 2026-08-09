<?php
//
class form_reserva_producto_mob_apl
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
   var $fecha_reserva;
   var $fecha_reserva_hora;
   var $cliente;
   var $fecha_entrega;
   var $fecha_devolucion;
   var $abonos;
   var $fecha_evento;
   var $fecha_prueba;
   var $lugar_evento;
   var $hora_prueba;
   var $hora_entrega;
   var $subtot;
   var $descto;
   var $iva;
   var $tot;
   var $cant;
   var $cod;
   var $estado;
   var $centro;
   var $centro_1;
   var $tipo_reserva;
   var $tipo_reserva_1;
   var $abonoss;
   var $add_tipo;
   var $adicion;
   var $det;
   var $oper;
   var $oper_1;
   var $saldo;
   var $f_abono;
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
          if (isset($this->NM_ajax_info['param']['abonos']))
          {
              $this->abonos = $this->NM_ajax_info['param']['abonos'];
          }
          if (isset($this->NM_ajax_info['param']['abonoss']))
          {
              $this->abonoss = $this->NM_ajax_info['param']['abonoss'];
          }
          if (isset($this->NM_ajax_info['param']['add_tipo']))
          {
              $this->add_tipo = $this->NM_ajax_info['param']['add_tipo'];
          }
          if (isset($this->NM_ajax_info['param']['adicion']))
          {
              $this->adicion = $this->NM_ajax_info['param']['adicion'];
          }
          if (isset($this->NM_ajax_info['param']['cant']))
          {
              $this->cant = $this->NM_ajax_info['param']['cant'];
          }
          if (isset($this->NM_ajax_info['param']['centro']))
          {
              $this->centro = $this->NM_ajax_info['param']['centro'];
          }
          if (isset($this->NM_ajax_info['param']['cliente']))
          {
              $this->cliente = $this->NM_ajax_info['param']['cliente'];
          }
          if (isset($this->NM_ajax_info['param']['cod']))
          {
              $this->cod = $this->NM_ajax_info['param']['cod'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['descto']))
          {
              $this->descto = $this->NM_ajax_info['param']['descto'];
          }
          if (isset($this->NM_ajax_info['param']['det']))
          {
              $this->det = $this->NM_ajax_info['param']['det'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['f_abono']))
          {
              $this->f_abono = $this->NM_ajax_info['param']['f_abono'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_devolucion']))
          {
              $this->fecha_devolucion = $this->NM_ajax_info['param']['fecha_devolucion'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_entrega']))
          {
              $this->fecha_entrega = $this->NM_ajax_info['param']['fecha_entrega'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_evento']))
          {
              $this->fecha_evento = $this->NM_ajax_info['param']['fecha_evento'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_prueba']))
          {
              $this->fecha_prueba = $this->NM_ajax_info['param']['fecha_prueba'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_reserva']))
          {
              $this->fecha_reserva = $this->NM_ajax_info['param']['fecha_reserva'];
          }
          if (isset($this->NM_ajax_info['param']['hora_entrega']))
          {
              $this->hora_entrega = $this->NM_ajax_info['param']['hora_entrega'];
          }
          if (isset($this->NM_ajax_info['param']['hora_prueba']))
          {
              $this->hora_prueba = $this->NM_ajax_info['param']['hora_prueba'];
          }
          if (isset($this->NM_ajax_info['param']['id']))
          {
              $this->id = $this->NM_ajax_info['param']['id'];
          }
          if (isset($this->NM_ajax_info['param']['iva']))
          {
              $this->iva = $this->NM_ajax_info['param']['iva'];
          }
          if (isset($this->NM_ajax_info['param']['lugar_evento']))
          {
              $this->lugar_evento = $this->NM_ajax_info['param']['lugar_evento'];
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
          if (isset($this->NM_ajax_info['param']['oper']))
          {
              $this->oper = $this->NM_ajax_info['param']['oper'];
          }
          if (isset($this->NM_ajax_info['param']['saldo']))
          {
              $this->saldo = $this->NM_ajax_info['param']['saldo'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['subtot']))
          {
              $this->subtot = $this->NM_ajax_info['param']['subtot'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_reserva']))
          {
              $this->tipo_reserva = $this->NM_ajax_info['param']['tipo_reserva'];
          }
          if (isset($this->NM_ajax_info['param']['tot']))
          {
              $this->tot = $this->NM_ajax_info['param']['tot'];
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
      if (isset($this->usr_centrocostos) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->usr_subcentrocostos) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_subcentrocostos'] = $this->usr_subcentrocostos;
      }
      if (isset($_POST["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_subcentrocostos"]) && isset($this->usr_subcentrocostos)) 
      {
          $_SESSION['usr_subcentrocostos'] = $this->usr_subcentrocostos;
      }
      if (isset($_GET["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_subcentrocostos"]) && isset($this->usr_subcentrocostos)) 
      {
          $_SESSION['usr_subcentrocostos'] = $this->usr_subcentrocostos;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['embutida_parms']);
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
                 nm_limpa_str_form_reserva_producto_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_subcentrocostos)) 
          {
              $_SESSION['usr_subcentrocostos'] = $this->usr_subcentrocostos;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_subcentrocostos)) 
          {
              $_SESSION['usr_subcentrocostos'] = $this->usr_subcentrocostos;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['nm_run_menu'] = 1;
      } 
      if (($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao) || (isset($this->nmgp_opcao) && $this->nmgp_opcao == "igual"))
      { }
      else
      {
          $aDtParts = explode(' ', $this->fecha_reserva);
          $this->fecha_reserva      = $aDtParts[0];
          $this->fecha_reserva_hora = $aDtParts[1];
      }
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_reserva_producto_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />

<?php


$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_reserva_producto_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_reserva_producto_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_reserva_producto_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reserva_producto_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reserva_producto_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_reserva_producto_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_reserva_producto_mob']['label'] = " Reserva de productos";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_reserva_producto_mob")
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


      $this->arr_buttons['salida']['hint']             = "";
      $this->arr_buttons['salida']['type']             = "button";
      $this->arr_buttons['salida']['value']            = "ENTREGAR";
      $this->arr_buttons['salida']['display']          = "only_text";
      $this->arr_buttons['salida']['display_position'] = "text_right";
      $this->arr_buttons['salida']['style']            = "default";
      $this->arr_buttons['salida']['image']            = "";

      $this->arr_buttons['reservar']['hint']             = "";
      $this->arr_buttons['reservar']['type']             = "button";
      $this->arr_buttons['reservar']['value']            = "RESERVAR";
      $this->arr_buttons['reservar']['display']          = "only_text";
      $this->arr_buttons['reservar']['display_position'] = "text_right";
      $this->arr_buttons['reservar']['style']            = "default";
      $this->arr_buttons['reservar']['image']            = "";

      $this->arr_buttons['add_abono']['hint']             = "";
      $this->arr_buttons['add_abono']['type']             = "button";
      $this->arr_buttons['add_abono']['value']            = "+ ABONO";
      $this->arr_buttons['add_abono']['display']          = "only_text";
      $this->arr_buttons['add_abono']['display_position'] = "text_right";
      $this->arr_buttons['add_abono']['style']            = "default";
      $this->arr_buttons['add_abono']['image']            = "";

      $this->arr_buttons['devuelto']['hint']             = "";
      $this->arr_buttons['devuelto']['type']             = "button";
      $this->arr_buttons['devuelto']['value']            = "Devolucion";
      $this->arr_buttons['devuelto']['display']          = "only_text";
      $this->arr_buttons['devuelto']['display_position'] = "text_right";
      $this->arr_buttons['devuelto']['style']            = "default";
      $this->arr_buttons['devuelto']['image']            = "";

      $this->arr_buttons['cancel_res']['hint']             = "";
      $this->arr_buttons['cancel_res']['type']             = "button";
      $this->arr_buttons['cancel_res']['value']            = "CANCELAR RESERVA";
      $this->arr_buttons['cancel_res']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['cancel_res']['display_position'] = "text_right";
      $this->arr_buttons['cancel_res']['style']            = "danger";
      $this->arr_buttons['cancel_res']['image']            = "";
      $this->arr_buttons['cancel_res']['has_fa']            = "true";
      $this->arr_buttons['cancel_res']['fontawesomeicon']            = "";


      $_SESSION['scriptcase']['error_icon']['form_reserva_producto_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_reserva_producto_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "on";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      $this->nmgp_botoes['salida'] = "on";
      $this->nmgp_botoes['Reservar'] = "on";
      $this->nmgp_botoes['add_abono'] = "on";
      $this->nmgp_botoes['devuelto'] = "on";
      $this->nmgp_botoes['cancel_res'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_reserva_producto_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_reserva_producto_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_reserva_producto_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form'];
          if (!isset($this->id)){$this->id = $this->nmgp_dados_form['id'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_reserva_producto_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_reserva_producto/form_reserva_producto_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_reserva_producto_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_reserva_producto_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_reserva_producto_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_reserva_producto/form_reserva_producto_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_reserva_producto_mob_erro.class.php"); 
      }
      $this->Erro      = new form_reserva_producto_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao']))
         { 
             if ($this->id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_reserva_producto_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['salida'] = "off";
          $this->nmgp_botoes['Reservar'] = "off";
          $this->nmgp_botoes['add_abono'] = "off";
          $this->nmgp_botoes['devuelto'] = "off";
          $this->nmgp_botoes['cancel_res'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['salida'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes']['salida'];
          $this->nmgp_botoes['Reservar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes']['Reservar'];
          $this->nmgp_botoes['add_abono'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes']['add_abono'];
          $this->nmgp_botoes['devuelto'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes']['devuelto'];
          $this->nmgp_botoes['cancel_res'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes']['cancel_res'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reserva_producto_detalle_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reserva_producto_detalle_mob') . "/form_reserva_producto_detalle_mob_apl.php");
          $this->form_reserva_producto_detalle_mob = new form_reserva_producto_detalle_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reserva_abonos_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_reserva_abonos_mob') . "/form_reserva_abonos_mob_apl.php");
          $this->form_reserva_abonos_mob = new form_reserva_abonos_mob_apl;
      }
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />

<?php
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
      if (isset($this->abonos)) { $this->nm_limpa_alfa($this->abonos); }
      if (isset($this->lugar_evento)) { $this->nm_limpa_alfa($this->lugar_evento); }
      if (isset($this->subtot)) { $this->nm_limpa_alfa($this->subtot); }
      if (isset($this->descto)) { $this->nm_limpa_alfa($this->descto); }
      if (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
      if (isset($this->tot)) { $this->nm_limpa_alfa($this->tot); }
      if (isset($this->cant)) { $this->nm_limpa_alfa($this->cant); }
      if (isset($this->cod)) { $this->nm_limpa_alfa($this->cod); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->centro)) { $this->nm_limpa_alfa($this->centro); }
      if (isset($this->tipo_reserva)) { $this->nm_limpa_alfa($this->tipo_reserva); }
      if (isset($this->abonoss)) { $this->nm_limpa_alfa($this->abonoss); }
      if (isset($this->det)) { $this->nm_limpa_alfa($this->det); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "salida")
          { 
              $this->sc_btn_salida();
          } 
          if ($nm_call_php == "Reservar")
          { 
              $this->sc_btn_Reservar();
          } 
          if ($nm_call_php == "add_abono")
          { 
              $this->sc_btn_add_abono();
          } 
          if ($nm_call_php == "devuelto")
          { 
              $this->sc_btn_devuelto();
          } 
          if ($nm_call_php == "cancel_res")
          { 
              $this->sc_btn_cancel_res();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_reserva
      $this->field_config['fecha_reserva']                 = array();
      $this->field_config['fecha_reserva']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_reserva']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_reserva']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_reserva']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_reserva');
      //-- cliente
      $this->field_config['cliente']               = array();
      $this->field_config['cliente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cliente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cliente']['symbol_dec'] = '';
      $this->field_config['cliente']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cliente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_evento
      $this->field_config['fecha_evento']                 = array();
      $this->field_config['fecha_evento']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_evento']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_evento']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_evento');
      //-- fecha_prueba
      $this->field_config['fecha_prueba']                 = array();
      $this->field_config['fecha_prueba']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_prueba']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_prueba']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_prueba');
      //-- hora_prueba
      $this->field_config['hora_prueba']                 = array();
      $this->field_config['hora_prueba']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_prueba']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_prueba']['date_display'] = "hhii";
      $this->new_date_format('HH', 'hora_prueba');
      //-- fecha_entrega
      $this->field_config['fecha_entrega']                 = array();
      $this->field_config['fecha_entrega']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_entrega']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_entrega']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_entrega');
      //-- hora_entrega
      $this->field_config['hora_entrega']                 = array();
      $this->field_config['hora_entrega']['date_format']  = $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['hora_entrega']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['hora_entrega']['date_display'] = "hhii";
      $this->new_date_format('HH', 'hora_entrega');
      //-- fecha_devolucion
      $this->field_config['fecha_devolucion']                 = array();
      $this->field_config['fecha_devolucion']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_devolucion']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_devolucion']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_devolucion');
      //-- cant
      $this->field_config['cant']               = array();
      $this->field_config['cant']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cant']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cant']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cant']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cant']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- subtot
      $this->field_config['subtot']               = array();
      $this->field_config['subtot']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['subtot']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['subtot']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['subtot']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['subtot']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['subtot']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- descto
      $this->field_config['descto']               = array();
      $this->field_config['descto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['descto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['descto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['descto']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['descto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['descto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva
      $this->field_config['iva']               = array();
      $this->field_config['iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['iva']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot
      $this->field_config['tot']               = array();
      $this->field_config['tot']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- abonos
      $this->field_config['abonos']               = array();
      $this->field_config['abonos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['abonos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['abonos']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['abonos']['symbol_mon'] = '';
      $this->field_config['abonos']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['abonos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- saldo
      $this->field_config['saldo']               = array();
      $this->field_config['saldo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldo']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['saldo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- adicion
      $this->field_config['adicion']               = array();
      $this->field_config['adicion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['adicion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['adicion']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['adicion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['adicion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- f_abono
      $this->field_config['f_abono']                 = array();
      $this->field_config['f_abono']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['f_abono']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['f_abono']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'f_abono');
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha_reserva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_reserva');
          }
          if ('validate_centro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centro');
          }
          if ('validate_cliente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cliente');
          }
          if ('validate_tipo_reserva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_reserva');
          }
          if ('validate_fecha_evento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_evento');
          }
          if ('validate_lugar_evento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lugar_evento');
          }
          if ('validate_fecha_prueba' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_prueba');
          }
          if ('validate_hora_prueba' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hora_prueba');
          }
          if ('validate_fecha_entrega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_entrega');
          }
          if ('validate_hora_entrega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hora_entrega');
          }
          if ('validate_fecha_devolucion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_devolucion');
          }
          if ('validate_cod' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod');
          }
          if ('validate_cant' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cant');
          }
          if ('validate_subtot' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subtot');
          }
          if ('validate_descto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descto');
          }
          if ('validate_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva');
          }
          if ('validate_tot' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot');
          }
          if ('validate_abonos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'abonos');
          }
          if ('validate_saldo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'saldo');
          }
          if ('validate_add_tipo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'add_tipo');
          }
          if ('validate_oper' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'oper');
          }
          if ('validate_adicion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'adicion');
          }
          if ('validate_f_abono' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'f_abono');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          if ('validate_det' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'det');
          }
          if ('validate_abonoss' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'abonoss');
          }
          form_reserva_producto_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_add_tipo_onclick' == $this->NM_ajax_opcao)
          {
              $this->add_tipo_onClick();
          }
          if ('event_adicion_onchange' == $this->NM_ajax_opcao)
          {
              $this->adicion_onChange();
          }
          form_reserva_producto_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_cliente' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->cliente = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cliente = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente");

   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE concat(identificacion,' ', razonsocial) LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE identificacion&' '&razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
   $this->estado = $old_value_estado;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          form_reserva_producto_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              form_reserva_producto_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_reserva_producto_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_reserva_producto_mob_pack_ajax_response();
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
          form_reserva_producto_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_reserva_producto_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags(" Reserva de productos") ?></TITLE>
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
<form name="Fdown" method="get" action="form_reserva_producto_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_reserva_producto_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_reserva_producto_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_reserva_producto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_reserva_producto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_reserva_producto_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_reserva_producto_mob_pack_ajax_response();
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
   function sc_btn_salida() 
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
include_once("form_reserva_producto_mob_sajax_js.php");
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->cliente) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['cliente']))
          {
              $varloc_btn_php['cliente'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['cliente'];
          }
          if (!isset($this->datos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['datos']))
          {
              $varloc_btn_php['datos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['datos'];
          }
          if (!isset($this->datos) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['datos']))
          {
              $varloc_btn_php['datos'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['datos'];
          }
          if (!isset($this->subtot) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['subtot']))
          {
              $varloc_btn_php['subtot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['subtot'];
          }
          if (!isset($this->cant) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['cant']))
          {
              $varloc_btn_php['cant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['cant'];
          }
          if (!isset($this->iva) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['iva']))
          {
              $varloc_btn_php['iva'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['iva'];
          }
          if (!isset($this->descto) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['descto']))
          {
              $varloc_btn_php['descto'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['descto'];
          }
          if (!isset($this->tot) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['tot']))
          {
              $varloc_btn_php['tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['tot'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
          if (!isset($this->ds2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['ds2']))
          {
              $varloc_btn_php['ds2'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['ds2'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
          if (!isset($this->fecha_devolucion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['fecha_devolucion']))
          {
              $varloc_btn_php['fecha_devolucion'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['fecha_devolucion'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
      }
      $nm_f_saida = "form_reserva_producto_mob.php";
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  $cc = $this->sc_temp_usr_centrocostos;
$emp = $this->sc_temp_usr_empresa;

$id_client = $this->cliente ;
$sql ="SELECT id_cliente, tipo  FROM clientes WHERE identificacion=(SELECT t.identificacion FROM terceros t where t.id=$id_client 
		limit 1)";
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;
$cliente_id = (!empty($this->datos )) ? $this->datos[0][0] : 0;
$cliente_tipo = (!empty($this->datos )) ? $this->datos[0][1] : 0;

$tot_sub = $this->subtot ;
$tot_retef = 0;
$tot_reteiv = 0;
$tot_reteic = 0;
$tot_cant = $this->cant ;
$tot_iva = $this->iva ;
$tot_desc = $this->descto ;
$this->tot = $this->tot ;
$letras = $this->numtoletras($this->tot);
$user = $this->sc_temp_usr_login;
$fecha_act = date("Y-m-d H:i:s");

 
      $nm_select = "Select *,
(select referencia_anter from articulo where idarticulo = producto) 
from reserva_producto_detalle where id_maestro = $this->id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds2 = array();
     if ($this->id != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds2 = false;
          $this->ds2_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$lista_articulos = $this->ds2 ;



$this->cod = "RSV - ".$this->id ;

$momento_actual=date("Y-m-d");
$fecdev = $this->fecha_devolucion ;
$fecha_v = '';
$fecha1= new DateTime($fecha_v);
$fecha2= new DateTime($fecdev);
$diff = $fecha1->diff($fecha2);
$dias_coti = $diff->days;

$fecha_ven = 
         $this->nm_data->CalculaData($momento_actual, 'yyyy-mm-dd', '+', 365, 0, 0, "aaaa-mm-dd",  'yyyy-mm-dd'); 
      ; 
$bandera_credito =  1;


     $nm_select =" 	INSERT INTO cotizacion( 		cliente,  		usuario,  		centro_costo,  		concept,  		fecha,  		valor,  		descuento,  		iva,  		subtotal,  		estado,  		reteiva,  		reteica,  		retefuente,  		v_letras,  		cantitems,  		cod,  		fechavence,  		coti_para_fact 	) VALUES (  		$cliente_id, 		'$user', 		$cc,  		$cliente_tipo, 		'$fecha_act',  		$this->tot, 		$tot_desc,  		$tot_iva, 		$tot_sub,  		1, 		$tot_reteiv,  		$tot_reteic, 		$tot_retef,  		'$letras', 		$tot_cant,  		'$this->cod', 		'$fecha_ven',  		$bandera_credito 	) "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->max_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->max_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->max_id = false;
          $this->max_id_erro = $this->Db->ErrorMsg();
      } 
;
$new_id = $this->max_id[0][0];

$num_reg = count($lista_articulos);


foreach($lista_articulos as $arti){

	$art_tot = $arti[8];
	$art_tot_sub = $arti[4]*$arti[5];
	$art_tot_iva = $arti[7];
	$art_tot_desc = $arti[6];
	$art_tot_cant = $arti[4];
	$art_valor = $arti[5];
	$art_id = $arti[2];
	$art_ref = $arti[13];
	$iva_art = $this->iva_articulo($arti[2],'iva_grupo');
	$iva_desc = ($iva_art/100)+1;
	$iva_real = (($arti[5]/$iva_desc)*($iva_desc-1));
	$art_precio_fact = ($arti[5] - $iva_real);
	$art_nombre = $arti[10];
	$sql = "INSERT INTO cotiza_detalle(id_cotizacion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal,nombre,refe,precio_venta_factura) VALUES ($new_id,$art_id,$art_tot_cant,$art_valor,$art_tot_desc,$art_tot_iva,$art_tot,'$art_nombre','$art_ref',$art_precio_fact)";
	
     $nm_select = $sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}


     $nm_select ="UPDATE reserva_producto SET cod='$this->cod',estado=2 WHERE id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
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

 if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_reserva_productos') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
   function sc_btn_Reservar() 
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
include_once("form_reserva_producto_mob_sajax_js.php");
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
      }
      $nm_f_saida = "form_reserva_producto_mob.php";
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  $ref="RSV - ".$this->id ;

     $nm_select ="UPDATE reserva_producto SET estado=1,cod='$ref' WHERE id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->Final_mensaje('Reservado Satisfactoriamente');
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
   function sc_btn_add_abono() 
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
include_once("form_reserva_producto_mob_sajax_js.php");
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->adicion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['adicion']))
          {
              $varloc_btn_php['adicion'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['adicion'];
          }
          if (!isset($this->f_abono) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['f_abono']))
          {
              $varloc_btn_php['f_abono'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['f_abono'];
          }
          if (!isset($this->estado) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['estado']))
          {
              $varloc_btn_php['estado'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['estado'];
          }
      }
      $nm_f_saida = "form_reserva_producto_mob.php";
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  if($this->adicion >0 and !empty($this->f_abono ) and $this->estado >0){
	$this->ingreso_caja();
}else{
	$this->Final_mensaje('Ingrese el Valor El Abono o Verifique Su Reserva');
}

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
   function sc_btn_devuelto() 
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
include_once("form_reserva_producto_mob_sajax_js.php");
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
          if (!isset($this->ds2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['ds2']))
          {
              $varloc_btn_php['ds2'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['ds2'];
          }
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
      }
      $nm_f_saida = "form_reserva_producto_mob.php";
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
   
      $nm_select = "Select producto,cant from reserva_producto_detalle where id_maestro = $this->id  and validar=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds2 = array();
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds2 = false;
          $this->ds2_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty($this->ds2 )){
	
	
     $nm_select ="UPDATE reserva_producto SET estado=3 where id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_reserva_productos') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
   function sc_btn_cancel_res() 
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
include_once("form_reserva_producto_mob_sajax_js.php");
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id']))
          {
              $varloc_btn_php['id'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form']['id'];
          }
      }
      $nm_f_saida = "form_reserva_producto_mob.php";
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->nm_converte_datas();
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
     $nm_select ="UPDATE reserva_producto SET estado=4 WHERE id=$this->id "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->Final_mensaje('Cancelacion Finalizada Satisfactoriamente');
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
           case 'fecha_reserva':
               return "Fecha Reserva";
               break;
           case 'centro':
               return "Centro";
               break;
           case 'cliente':
               return "Tercero";
               break;
           case 'tipo_reserva':
               return "Tipo Reserva";
               break;
           case 'fecha_evento':
               return "F. Evento";
               break;
           case 'lugar_evento':
               return "Lugar Evento";
               break;
           case 'fecha_prueba':
               return "F. Prueba";
               break;
           case 'hora_prueba':
               return "H.Prueba";
               break;
           case 'fecha_entrega':
               return "F. Entrega";
               break;
           case 'hora_entrega':
               return "H.Entrega";
               break;
           case 'fecha_devolucion':
               return "F. Devolucion";
               break;
           case 'cod':
               return "Cod. Reserva";
               break;
           case 'cant':
               return "Cant. Items";
               break;
           case 'subtot':
               return "Subtotal";
               break;
           case 'descto':
               return "Dscto";
               break;
           case 'iva':
               return "Iva";
               break;
           case 'tot':
               return "Total";
               break;
           case 'abonos':
               return "Total Abono";
               break;
           case 'saldo':
               return "Saldo";
               break;
           case 'add_tipo':
               return "Tipo de Pago";
               break;
           case 'oper':
               return "Tarjeta";
               break;
           case 'adicion':
               return "Adicionar Abono";
               break;
           case 'f_abono':
               return "Fecha Abono";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'det':
               return "";
               break;
           case 'abonoss':
               return "";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_reserva_producto_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_reserva_producto_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_reserva_producto_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_reserva_producto_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha_reserva' == $filtro)
        $this->ValidateField_fecha_reserva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centro' == $filtro)
        $this->ValidateField_centro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cliente' == $filtro)
        $this->ValidateField_cliente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_reserva' == $filtro)
        $this->ValidateField_tipo_reserva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_evento' == $filtro)
        $this->ValidateField_fecha_evento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lugar_evento' == $filtro)
        $this->ValidateField_lugar_evento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_prueba' == $filtro)
        $this->ValidateField_fecha_prueba($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hora_prueba' == $filtro)
        $this->ValidateField_hora_prueba($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_entrega' == $filtro)
        $this->ValidateField_fecha_entrega($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hora_entrega' == $filtro)
        $this->ValidateField_hora_entrega($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_devolucion' == $filtro)
        $this->ValidateField_fecha_devolucion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod' == $filtro)
        $this->ValidateField_cod($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cant' == $filtro)
        $this->ValidateField_cant($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subtot' == $filtro)
        $this->ValidateField_subtot($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descto' == $filtro)
        $this->ValidateField_descto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva' == $filtro)
        $this->ValidateField_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot' == $filtro)
        $this->ValidateField_tot($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'abonos' == $filtro)
        $this->ValidateField_abonos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'saldo' == $filtro)
        $this->ValidateField_saldo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'add_tipo' == $filtro)
        $this->ValidateField_add_tipo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'oper' == $filtro)
        $this->ValidateField_oper($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'adicion' == $filtro)
        $this->ValidateField_adicion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'f_abono' == $filtro)
        $this->ValidateField_f_abono($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'det' == $filtro)
        $this->ValidateField_det($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'abonoss' == $filtro)
        $this->ValidateField_abonoss($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_fecha_reserva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_reserva']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_reserva']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_reserva']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_reserva']['date_sep']) ; 
          if (trim($this->fecha_reserva) != "")  
          { 
              if ($teste_validade->Data($this->fecha_reserva, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Reserva; " ; 
                  if (!isset($Campos_Erros['fecha_reserva']))
                  {
                      $Campos_Erros['fecha_reserva'] = array();
                  }
                  $Campos_Erros['fecha_reserva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_reserva']) || !is_array($this->NM_ajax_info['errList']['fecha_reserva']))
                  {
                      $this->NM_ajax_info['errList']['fecha_reserva'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_reserva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_reserva']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_reserva'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Reserva" ; 
              if (!isset($Campos_Erros['fecha_reserva']))
              {
                  $Campos_Erros['fecha_reserva'] = array();
              }
              $Campos_Erros['fecha_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_reserva']) || !is_array($this->NM_ajax_info['errList']['fecha_reserva']))
                  {
                      $this->NM_ajax_info['errList']['fecha_reserva'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_reserva']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_reserva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva_hora']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['fecha_reserva_hora']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['fecha_reserva_hora']['time_sep']) ; 
          if (trim($this->fecha_reserva_hora) != "")  
          { 
              if ($teste_validade->Hora($this->fecha_reserva_hora, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Reserva; " ; 
                  if (!isset($Campos_Erros['fecha_reserva_hora']))
                  {
                      $Campos_Erros['fecha_reserva_hora'] = array();
                  }
                  $Campos_Erros['fecha_reserva_hora'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_reserva']) || !is_array($this->NM_ajax_info['errList']['fecha_reserva']))
                  {
                      $this->NM_ajax_info['errList']['fecha_reserva'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_reserva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_reserva_hora']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_reserva_hora'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha Reserva" ; 
              if (!isset($Campos_Erros['fecha_reserva_hora']))
              {
                  $Campos_Erros['fecha_reserva_hora'] = array();
              }
              $Campos_Erros['fecha_reserva_hora'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_reserva']) || !is_array($this->NM_ajax_info['errList']['fecha_reserva']))
                  {
                      $this->NM_ajax_info['errList']['fecha_reserva'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
      if (isset($Campos_Erros['fecha_reserva']) && isset($Campos_Erros['fecha_reserva_hora']))
      {
          $this->removeDuplicateDttmError($Campos_Erros['fecha_reserva'], $Campos_Erros['fecha_reserva_hora']);
          if (empty($Campos_Erros['fecha_reserva_hora']))
          {
              unset($Campos_Erros['fecha_reserva_hora']);
          }
          if (isset($this->NM_ajax_info['errList']['fecha_reserva']))
          {
              $this->NM_ajax_info['errList']['fecha_reserva'] = array_unique($this->NM_ajax_info['errList']['fecha_reserva']);
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_reserva_hora';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_reserva_hora

    function ValidateField_centro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->centro == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['centro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['centro'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Centro" ; 
          if (!isset($Campos_Erros['centro']))
          {
              $Campos_Erros['centro'] = array();
          }
          $Campos_Erros['centro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['centro']) || !is_array($this->NM_ajax_info['errList']['centro']))
          {
              $this->NM_ajax_info['errList']['centro'] = array();
          }
          $this->NM_ajax_info['errList']['centro'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->centro) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']) && !in_array($this->centro, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['centro']))
              {
                  $Campos_Erros['centro'] = array();
              }
              $Campos_Erros['centro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['centro']) || !is_array($this->NM_ajax_info['errList']['centro']))
              {
                  $this->NM_ajax_info['errList']['centro'] = array();
              }
              $this->NM_ajax_info['errList']['centro'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'centro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_centro

    function ValidateField_cliente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cliente != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cliente) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cliente']))
                  {
                      $Campos_Erros['cliente'] = array();
                  }
                  $Campos_Erros['cliente'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
                  {
                      $this->NM_ajax_info['errList']['cliente'] = array();
                  }
                  $this->NM_ajax_info['errList']['cliente'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cliente, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero; " ; 
                  if (!isset($Campos_Erros['cliente']))
                  {
                      $Campos_Erros['cliente'] = array();
                  }
                  $Campos_Erros['cliente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
                  {
                      $this->NM_ajax_info['errList']['cliente'] = array();
                  }
                  $this->NM_ajax_info['errList']['cliente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['cliente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['cliente'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Tercero" ; 
              if (!isset($Campos_Erros['cliente']))
              {
                  $Campos_Erros['cliente'] = array();
              }
              $Campos_Erros['cliente'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
                  {
                      $this->NM_ajax_info['errList']['cliente'] = array();
                  }
                  $this->NM_ajax_info['errList']['cliente'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cliente';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cliente

    function ValidateField_tipo_reserva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_reserva == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['tipo_reserva']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['tipo_reserva'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Tipo Reserva" ;
          if (!isset($Campos_Erros['tipo_reserva']))
          {
              $Campos_Erros['tipo_reserva'] = array();
          }
          $Campos_Erros['tipo_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_reserva']) || !is_array($this->NM_ajax_info['errList']['tipo_reserva']))
                  {
                      $this->NM_ajax_info['errList']['tipo_reserva'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_reserva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_reserva

    function ValidateField_fecha_evento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_evento']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_evento']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_evento']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_evento']['date_sep']) ; 
          if (trim($this->fecha_evento) != "")  
          { 
              if ($teste_validade->Data($this->fecha_evento, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "F. Evento; " ; 
                  if (!isset($Campos_Erros['fecha_evento']))
                  {
                      $Campos_Erros['fecha_evento'] = array();
                  }
                  $Campos_Erros['fecha_evento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_evento']) || !is_array($this->NM_ajax_info['errList']['fecha_evento']))
                  {
                      $this->NM_ajax_info['errList']['fecha_evento'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_evento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_evento']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_evento';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_evento

    function ValidateField_lugar_evento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->lugar_evento) > 11) 
          { 
              $hasError = true;
              $Campos_Crit .= "Lugar Evento " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['lugar_evento']))
              {
                  $Campos_Erros['lugar_evento'] = array();
              }
              $Campos_Erros['lugar_evento'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['lugar_evento']) || !is_array($this->NM_ajax_info['errList']['lugar_evento']))
              {
                  $this->NM_ajax_info['errList']['lugar_evento'] = array();
              }
              $this->NM_ajax_info['errList']['lugar_evento'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lugar_evento';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lugar_evento

    function ValidateField_fecha_prueba(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_prueba']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_prueba']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_prueba']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_prueba']['date_sep']) ; 
          if (trim($this->fecha_prueba) != "")  
          { 
              if ($teste_validade->Data($this->fecha_prueba, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "F. Prueba; " ; 
                  if (!isset($Campos_Erros['fecha_prueba']))
                  {
                      $Campos_Erros['fecha_prueba'] = array();
                  }
                  $Campos_Erros['fecha_prueba'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_prueba']) || !is_array($this->NM_ajax_info['errList']['fecha_prueba']))
                  {
                      $this->NM_ajax_info['errList']['fecha_prueba'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_prueba'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['fecha_prueba']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_prueba';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_prueba

    function ValidateField_hora_prueba(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['hora_prueba']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['hora_prueba']['time_sep']) ; 
          if (trim($this->hora_prueba) != "")  
          { 
              if ($teste_validade->Hora($this->hora_prueba, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "H.Prueba; " ; 
                  if (!isset($Campos_Erros['hora_prueba']))
                  {
                      $Campos_Erros['hora_prueba'] = array();
                  }
                  $Campos_Erros['hora_prueba'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['hora_prueba']) || !is_array($this->NM_ajax_info['errList']['hora_prueba']))
                  {
                      $this->NM_ajax_info['errList']['hora_prueba'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_prueba'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'hora_prueba';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_hora_prueba

    function ValidateField_fecha_entrega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_entrega']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_entrega']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_entrega']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_entrega']['date_sep']) ; 
          if (trim($this->fecha_entrega) != "")  
          { 
              if ($teste_validade->Data($this->fecha_entrega, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "F. Entrega; " ; 
                  if (!isset($Campos_Erros['fecha_entrega']))
                  {
                      $Campos_Erros['fecha_entrega'] = array();
                  }
                  $Campos_Erros['fecha_entrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_entrega']) || !is_array($this->NM_ajax_info['errList']['fecha_entrega']))
                  {
                      $this->NM_ajax_info['errList']['fecha_entrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_entrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_entrega']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_entrega'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "F. Entrega" ; 
              if (!isset($Campos_Erros['fecha_entrega']))
              {
                  $Campos_Erros['fecha_entrega'] = array();
              }
              $Campos_Erros['fecha_entrega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_entrega']) || !is_array($this->NM_ajax_info['errList']['fecha_entrega']))
                  {
                      $this->NM_ajax_info['errList']['fecha_entrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_entrega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_entrega']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_entrega';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_entrega

    function ValidateField_hora_entrega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      if ($this->nmgp_opcao != "excluir") 
      {
          $Format_Hora = $this->field_config['hora_entrega']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['hora_entrega']['time_sep']) ; 
          if (trim($this->hora_entrega) != "")  
          { 
              if ($teste_validade->Hora($this->hora_entrega, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "H.Entrega; " ; 
                  if (!isset($Campos_Erros['hora_entrega']))
                  {
                      $Campos_Erros['hora_entrega'] = array();
                  }
                  $Campos_Erros['hora_entrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['hora_entrega']) || !is_array($this->NM_ajax_info['errList']['hora_entrega']))
                  {
                      $this->NM_ajax_info['errList']['hora_entrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_entrega'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['hora_entrega']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['hora_entrega'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "H.Entrega" ; 
              if (!isset($Campos_Erros['hora_entrega']))
              {
                  $Campos_Erros['hora_entrega'] = array();
              }
              $Campos_Erros['hora_entrega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['hora_entrega']) || !is_array($this->NM_ajax_info['errList']['hora_entrega']))
                  {
                      $this->NM_ajax_info['errList']['hora_entrega'] = array();
                  }
                  $this->NM_ajax_info['errList']['hora_entrega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'hora_entrega';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_hora_entrega

    function ValidateField_fecha_devolucion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_devolucion']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_devolucion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_devolucion']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_devolucion']['date_sep']) ; 
          if (trim($this->fecha_devolucion) != "")  
          { 
              if ($teste_validade->Data($this->fecha_devolucion, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "F. Devolucion; " ; 
                  if (!isset($Campos_Erros['fecha_devolucion']))
                  {
                      $Campos_Erros['fecha_devolucion'] = array();
                  }
                  $Campos_Erros['fecha_devolucion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_devolucion']) || !is_array($this->NM_ajax_info['errList']['fecha_devolucion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_devolucion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_devolucion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_devolucion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['php_cmp_required']['fecha_devolucion'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "F. Devolucion" ; 
              if (!isset($Campos_Erros['fecha_devolucion']))
              {
                  $Campos_Erros['fecha_devolucion'] = array();
              }
              $Campos_Erros['fecha_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_devolucion']) || !is_array($this->NM_ajax_info['errList']['fecha_devolucion']))
                  {
                      $this->NM_ajax_info['errList']['fecha_devolucion'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_devolucion']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_devolucion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_devolucion

    function ValidateField_cod(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Cod. Reserva " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod']))
              {
                  $Campos_Erros['cod'] = array();
              }
              $Campos_Erros['cod'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod']) || !is_array($this->NM_ajax_info['errList']['cod']))
              {
                  $this->NM_ajax_info['errList']['cod'] = array();
              }
              $this->NM_ajax_info['errList']['cod'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod

    function ValidateField_cant(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cant === "" || is_null($this->cant))  
      { 
          $this->cant = 0;
          $this->sc_force_zero[] = 'cant';
      } 
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
          nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']) ; 
          if ('.' == substr($this->cant, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cant, 1)))
              {
                  $this->cant = '';
              }
              else
              {
                  $this->cant = '0' . $this->cant;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cant != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cant) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Items: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cant']))
                  {
                      $Campos_Erros['cant'] = array();
                  }
                  $Campos_Erros['cant'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cant']) || !is_array($this->NM_ajax_info['errList']['cant']))
                  {
                      $this->NM_ajax_info['errList']['cant'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cant, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Items; " ; 
                  if (!isset($Campos_Erros['cant']))
                  {
                      $Campos_Erros['cant'] = array();
                  }
                  $Campos_Erros['cant'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cant']) || !is_array($this->NM_ajax_info['errList']['cant']))
                  {
                      $this->NM_ajax_info['errList']['cant'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cant';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cant

    function ValidateField_subtot(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->subtot === "" || is_null($this->subtot))  
      { 
          $this->subtot = 0;
          $this->sc_force_zero[] = 'subtot';
      } 
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']); 
          nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']) ; 
          if ('.' == substr($this->subtot, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->subtot, 1)))
              {
                  $this->subtot = '';
              }
              else
              {
                  $this->subtot = '0' . $this->subtot;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->subtot != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->subtot) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['subtot']))
                  {
                      $Campos_Erros['subtot'] = array();
                  }
                  $Campos_Erros['subtot'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['subtot']) || !is_array($this->NM_ajax_info['errList']['subtot']))
                  {
                      $this->NM_ajax_info['errList']['subtot'] = array();
                  }
                  $this->NM_ajax_info['errList']['subtot'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->subtot, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal; " ; 
                  if (!isset($Campos_Erros['subtot']))
                  {
                      $Campos_Erros['subtot'] = array();
                  }
                  $Campos_Erros['subtot'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['subtot']) || !is_array($this->NM_ajax_info['errList']['subtot']))
                  {
                      $this->NM_ajax_info['errList']['subtot'] = array();
                  }
                  $this->NM_ajax_info['errList']['subtot'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'subtot';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_subtot

    function ValidateField_descto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->descto === "" || is_null($this->descto))  
      { 
          $this->descto = 0;
          $this->sc_force_zero[] = 'descto';
      } 
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']); 
          nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']) ; 
          if ('.' == substr($this->descto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->descto, 1)))
              {
                  $this->descto = '';
              }
              else
              {
                  $this->descto = '0' . $this->descto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->descto != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->descto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['descto']))
                  {
                      $Campos_Erros['descto'] = array();
                  }
                  $Campos_Erros['descto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['descto']) || !is_array($this->NM_ajax_info['errList']['descto']))
                  {
                      $this->NM_ajax_info['errList']['descto'] = array();
                  }
                  $this->NM_ajax_info['errList']['descto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->descto, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto; " ; 
                  if (!isset($Campos_Erros['descto']))
                  {
                      $Campos_Erros['descto'] = array();
                  }
                  $Campos_Erros['descto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['descto']) || !is_array($this->NM_ajax_info['errList']['descto']))
                  {
                      $this->NM_ajax_info['errList']['descto'] = array();
                  }
                  $this->NM_ajax_info['errList']['descto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'descto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_descto

    function ValidateField_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->iva === "" || is_null($this->iva))  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
          if ('.' == substr($this->iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->iva, 1)))
              {
                  $this->iva = '';
              }
              else
              {
                  $this->iva = '0' . $this->iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iva']))
                  {
                      $Campos_Erros['iva'] = array();
                  }
                  $Campos_Erros['iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iva']) || !is_array($this->NM_ajax_info['errList']['iva']))
                  {
                      $this->NM_ajax_info['errList']['iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iva, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva; " ; 
                  if (!isset($Campos_Erros['iva']))
                  {
                      $Campos_Erros['iva'] = array();
                  }
                  $Campos_Erros['iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iva']) || !is_array($this->NM_ajax_info['errList']['iva']))
                  {
                      $this->NM_ajax_info['errList']['iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_iva

    function ValidateField_tot(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tot === "" || is_null($this->tot))  
      { 
          $this->tot = 0;
          $this->sc_force_zero[] = 'tot';
      } 
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']); 
          nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']) ; 
          if ('.' == substr($this->tot, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot, 1)))
              {
                  $this->tot = '';
              }
              else
              {
                  $this->tot = '0' . $this->tot;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->tot) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot']))
                  {
                      $Campos_Erros['tot'] = array();
                  }
                  $Campos_Erros['tot'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot']) || !is_array($this->NM_ajax_info['errList']['tot']))
                  {
                      $this->NM_ajax_info['errList']['tot'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total; " ; 
                  if (!isset($Campos_Erros['tot']))
                  {
                      $Campos_Erros['tot'] = array();
                  }
                  $Campos_Erros['tot'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot']) || !is_array($this->NM_ajax_info['errList']['tot']))
                  {
                      $this->NM_ajax_info['errList']['tot'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tot';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tot

    function ValidateField_abonos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->abonos === "" || is_null($this->abonos))  
      { 
          $this->abonos = 0;
          $this->sc_force_zero[] = 'abonos';
      } 
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']); 
          nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']) ; 
          if ('.' == substr($this->abonos, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->abonos, 1)))
              {
                  $this->abonos = '';
              }
              else
              {
                  $this->abonos = '0' . $this->abonos;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->abonos != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->abonos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Abono: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['abonos']))
                  {
                      $Campos_Erros['abonos'] = array();
                  }
                  $Campos_Erros['abonos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['abonos']) || !is_array($this->NM_ajax_info['errList']['abonos']))
                  {
                      $this->NM_ajax_info['errList']['abonos'] = array();
                  }
                  $this->NM_ajax_info['errList']['abonos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->abonos, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total Abono; " ; 
                  if (!isset($Campos_Erros['abonos']))
                  {
                      $Campos_Erros['abonos'] = array();
                  }
                  $Campos_Erros['abonos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['abonos']) || !is_array($this->NM_ajax_info['errList']['abonos']))
                  {
                      $this->NM_ajax_info['errList']['abonos'] = array();
                  }
                  $this->NM_ajax_info['errList']['abonos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'abonos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_abonos

    function ValidateField_saldo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->saldo === "" || is_null($this->saldo))  
      { 
          $this->saldo = 0;
          $this->sc_force_zero[] = 'saldo';
      } 
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']); 
          nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']) ; 
          if ('.' == substr($this->saldo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->saldo, 1)))
              {
                  $this->saldo = '';
              }
              else
              {
                  $this->saldo = '0' . $this->saldo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->saldo != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->saldo, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->saldo, -1))
              {
                  $iTestSize++;
                  $this->saldo = '-' . substr($this->saldo, 0, -1);
              }
              if (strlen($this->saldo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['saldo']))
                  {
                      $Campos_Erros['saldo'] = array();
                  }
                  $Campos_Erros['saldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['saldo']) || !is_array($this->NM_ajax_info['errList']['saldo']))
                  {
                      $this->NM_ajax_info['errList']['saldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->saldo, 20, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo; " ; 
                  if (!isset($Campos_Erros['saldo']))
                  {
                      $Campos_Erros['saldo'] = array();
                  }
                  $Campos_Erros['saldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['saldo']) || !is_array($this->NM_ajax_info['errList']['saldo']))
                  {
                      $this->NM_ajax_info['errList']['saldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'saldo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_saldo

    function ValidateField_add_tipo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->add_tipo == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->add_tipo != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_add_tipo']) && !in_array($this->add_tipo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_add_tipo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['add_tipo']))
              {
                  $Campos_Erros['add_tipo'] = array();
              }
              $Campos_Erros['add_tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['add_tipo']) || !is_array($this->NM_ajax_info['errList']['add_tipo']))
              {
                  $this->NM_ajax_info['errList']['add_tipo'] = array();
              }
              $this->NM_ajax_info['errList']['add_tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'add_tipo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_add_tipo

    function ValidateField_oper(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->oper) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']) && !in_array($this->oper, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['oper']))
                   {
                       $Campos_Erros['oper'] = array();
                   }
                   $Campos_Erros['oper'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['oper']) || !is_array($this->NM_ajax_info['errList']['oper']))
                   {
                       $this->NM_ajax_info['errList']['oper'] = array();
                   }
                   $this->NM_ajax_info['errList']['oper'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'oper';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_oper

    function ValidateField_adicion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->adicion === "" || is_null($this->adicion))  
      { 
          $this->adicion = 0;
          $this->sc_force_zero[] = 'adicion';
      } 
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
          nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']) ; 
          if ('.' == substr($this->adicion, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->adicion, 1)))
              {
                  $this->adicion = '';
              }
              else
              {
                  $this->adicion = '0' . $this->adicion;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->adicion != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->adicion) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Adicionar Abono: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['adicion']))
                  {
                      $Campos_Erros['adicion'] = array();
                  }
                  $Campos_Erros['adicion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['adicion']) || !is_array($this->NM_ajax_info['errList']['adicion']))
                  {
                      $this->NM_ajax_info['errList']['adicion'] = array();
                  }
                  $this->NM_ajax_info['errList']['adicion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->adicion, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Adicionar Abono; " ; 
                  if (!isset($Campos_Erros['adicion']))
                  {
                      $Campos_Erros['adicion'] = array();
                  }
                  $Campos_Erros['adicion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['adicion']) || !is_array($this->NM_ajax_info['errList']['adicion']))
                  {
                      $this->NM_ajax_info['errList']['adicion'] = array();
                  }
                  $this->NM_ajax_info['errList']['adicion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'adicion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_adicion

    function ValidateField_f_abono(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['f_abono']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['f_abono']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['f_abono']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['f_abono']['date_sep']) ; 
          if (trim($this->f_abono) != "")  
          { 
              if ($teste_validade->Data($this->f_abono, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha Abono; " ; 
                  if (!isset($Campos_Erros['f_abono']))
                  {
                      $Campos_Erros['f_abono'] = array();
                  }
                  $Campos_Erros['f_abono'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['f_abono']) || !is_array($this->NM_ajax_info['errList']['f_abono']))
                  {
                      $this->NM_ajax_info['errList']['f_abono'] = array();
                  }
                  $this->NM_ajax_info['errList']['f_abono'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
          $this->field_config['f_abono']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'f_abono';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_f_abono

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
              $iTestSize = 11;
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
              if ($teste_validade->Valor($this->estado, 11, 0, -0, 99999999999, "N") == false)  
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

    function ValidateField_det(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->det) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'det';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_det

    function ValidateField_abonoss(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->abonoss) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'abonoss';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_abonoss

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
    $this->nmgp_dados_form['fecha_reserva'] = (strlen(trim($this->fecha_reserva)) > 19) ? str_replace(".", ":", $this->fecha_reserva) : trim($this->fecha_reserva);
    $this->nmgp_dados_form['centro'] = $this->centro;
    $this->nmgp_dados_form['cliente'] = $this->cliente;
    $this->nmgp_dados_form['tipo_reserva'] = $this->tipo_reserva;
    $this->nmgp_dados_form['fecha_evento'] = (strlen(trim($this->fecha_evento)) > 19) ? str_replace(".", ":", $this->fecha_evento) : trim($this->fecha_evento);
    $this->nmgp_dados_form['lugar_evento'] = $this->lugar_evento;
    $this->nmgp_dados_form['fecha_prueba'] = (strlen(trim($this->fecha_prueba)) > 19) ? str_replace(".", ":", $this->fecha_prueba) : trim($this->fecha_prueba);
    $this->nmgp_dados_form['hora_prueba'] = (strlen(trim($this->hora_prueba)) > 19) ? str_replace(".", ":", $this->hora_prueba) : trim($this->hora_prueba);
    $this->nmgp_dados_form['fecha_entrega'] = (strlen(trim($this->fecha_entrega)) > 19) ? str_replace(".", ":", $this->fecha_entrega) : trim($this->fecha_entrega);
    $this->nmgp_dados_form['hora_entrega'] = (strlen(trim($this->hora_entrega)) > 19) ? str_replace(".", ":", $this->hora_entrega) : trim($this->hora_entrega);
    $this->nmgp_dados_form['fecha_devolucion'] = (strlen(trim($this->fecha_devolucion)) > 19) ? str_replace(".", ":", $this->fecha_devolucion) : trim($this->fecha_devolucion);
    $this->nmgp_dados_form['cod'] = $this->cod;
    $this->nmgp_dados_form['cant'] = $this->cant;
    $this->nmgp_dados_form['subtot'] = $this->subtot;
    $this->nmgp_dados_form['descto'] = $this->descto;
    $this->nmgp_dados_form['iva'] = $this->iva;
    $this->nmgp_dados_form['tot'] = $this->tot;
    $this->nmgp_dados_form['abonos'] = $this->abonos;
    $this->nmgp_dados_form['saldo'] = $this->saldo;
    $this->nmgp_dados_form['add_tipo'] = $this->add_tipo;
    $this->nmgp_dados_form['oper'] = $this->oper;
    $this->nmgp_dados_form['adicion'] = $this->adicion;
    $this->nmgp_dados_form['f_abono'] = (strlen(trim($this->f_abono)) > 19) ? str_replace(".", ":", $this->f_abono) : trim($this->f_abono);
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['det'] = $this->det;
    $this->nmgp_dados_form['abonoss'] = $this->abonoss;
    $this->nmgp_dados_form['id'] = $this->id;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_reserva'] = $this->fecha_reserva;
      $this->Before_unformat['fecha_reserva_hora'] = $this->fecha_reserva_hora;
      nm_limpa_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_sep']) ; 
      nm_limpa_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['time_sep']) ; 
      $this->Before_unformat['cliente'] = $this->cliente;
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      $this->Before_unformat['fecha_evento'] = $this->fecha_evento;
      nm_limpa_data($this->fecha_evento, $this->field_config['fecha_evento']['date_sep']) ; 
      $this->Before_unformat['fecha_prueba'] = $this->fecha_prueba;
      nm_limpa_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_sep']) ; 
      $this->Before_unformat['hora_prueba'] = $this->hora_prueba;
      nm_limpa_hora($this->hora_prueba, $this->field_config['hora_prueba']['time_sep']) ; 
      $this->Before_unformat['fecha_entrega'] = $this->fecha_entrega;
      nm_limpa_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_sep']) ; 
      $this->Before_unformat['hora_entrega'] = $this->hora_entrega;
      nm_limpa_hora($this->hora_entrega, $this->field_config['hora_entrega']['time_sep']) ; 
      $this->Before_unformat['fecha_devolucion'] = $this->fecha_devolucion;
      nm_limpa_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_sep']) ; 
      $this->Before_unformat['cant'] = $this->cant;
      if (!empty($this->field_config['cant']['symbol_dec']))
      {
         nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']);
      }
      $this->Before_unformat['subtot'] = $this->subtot;
      if (!empty($this->field_config['subtot']['symbol_dec']))
      {
         $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']);
         nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']);
      }
      $this->Before_unformat['descto'] = $this->descto;
      if (!empty($this->field_config['descto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']);
         nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']);
      }
      $this->Before_unformat['iva'] = $this->iva;
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
         nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
      }
      $this->Before_unformat['tot'] = $this->tot;
      if (!empty($this->field_config['tot']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']);
         nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']);
      }
      $this->Before_unformat['abonos'] = $this->abonos;
      if (!empty($this->field_config['abonos']['symbol_dec']))
      {
         $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']);
         nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']);
      }
      $this->Before_unformat['saldo'] = $this->saldo;
      if (!empty($this->field_config['saldo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']);
         nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']);
      }
      $this->Before_unformat['adicion'] = $this->adicion;
      if (!empty($this->field_config['adicion']['symbol_dec']))
      {
         nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']);
      }
      $this->Before_unformat['f_abono'] = $this->f_abono;
      nm_limpa_data($this->f_abono, $this->field_config['f_abono']['date_sep']) ; 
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
      if ($Nome_Campo == "cliente")
      {
          nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cant")
      {
          if (!empty($this->field_config['cant']['symbol_dec']))
          {
             nm_limpa_valor($this->cant, $this->field_config['cant']['symbol_dec'], $this->field_config['cant']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "subtot")
      {
          if (!empty($this->field_config['subtot']['symbol_dec']))
          {
             $this->sc_remove_currency($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_mon']);
             nm_limpa_valor($this->subtot, $this->field_config['subtot']['symbol_dec'], $this->field_config['subtot']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "descto")
      {
          if (!empty($this->field_config['descto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_mon']);
             nm_limpa_valor($this->descto, $this->field_config['descto']['symbol_dec'], $this->field_config['descto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva")
      {
          if (!empty($this->field_config['iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
             nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot")
      {
          if (!empty($this->field_config['tot']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_mon']);
             nm_limpa_valor($this->tot, $this->field_config['tot']['symbol_dec'], $this->field_config['tot']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "abonos")
      {
          if (!empty($this->field_config['abonos']['symbol_dec']))
          {
             $this->sc_remove_currency($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_mon']);
             nm_limpa_valor($this->abonos, $this->field_config['abonos']['symbol_dec'], $this->field_config['abonos']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "saldo")
      {
          if (!empty($this->field_config['saldo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_mon']);
             nm_limpa_valor($this->saldo, $this->field_config['saldo']['symbol_dec'], $this->field_config['saldo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "adicion")
      {
          if (!empty($this->field_config['adicion']['symbol_dec']))
          {
             nm_limpa_valor($this->adicion, $this->field_config['adicion']['symbol_dec'], $this->field_config['adicion']['symbol_grp']);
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
      if ((!empty($this->fecha_reserva) && 'null' != $this->fecha_reserva) || (!empty($format_fields) && isset($format_fields['fecha_reserva'])))
      {
          $nm_separa_data = strpos($this->field_config['fecha_reserva']['date_format'], ";") ;
          $guarda_format_hora = $this->field_config['fecha_reserva']['date_format'];
          $this->field_config['fecha_reserva']['date_format'] = substr($this->field_config['fecha_reserva']['date_format'], 0, $nm_separa_data) ;
          $separador = strpos($this->fecha_reserva, " ") ; 
          $this->fecha_reserva_hora = substr($this->fecha_reserva, $separador + 1) ; 
          $this->fecha_reserva = substr($this->fecha_reserva, 0, $separador) ; 
          nm_volta_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_reserva, $this->field_config['fecha_reserva']['date_format'], $this->field_config['fecha_reserva']['date_sep']) ;  
          $this->field_config['fecha_reserva']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_volta_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['date_format']) ; 
          nmgp_Form_Hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['date_format'], $this->field_config['fecha_reserva']['time_sep']) ;  
          $this->field_config['fecha_reserva']['date_format'] = $guarda_format_hora ;
      }
      elseif ('null' == $this->fecha_reserva || '' == $this->fecha_reserva)
      {
          $this->fecha_reserva_hora = '';
          $this->fecha_reserva = '';
      }
      if ('' !== $this->cliente || (!empty($format_fields) && isset($format_fields['cliente'])))
      {
          nmgp_Form_Num_Val($this->cliente, $this->field_config['cliente']['symbol_grp'], $this->field_config['cliente']['symbol_dec'], "0", "S", $this->field_config['cliente']['format_neg'], "", "", "-", $this->field_config['cliente']['symbol_fmt']) ; 
      }
      if ((!empty($this->fecha_evento) && 'null' != $this->fecha_evento) || (!empty($format_fields) && isset($format_fields['fecha_evento'])))
      {
          nm_volta_data($this->fecha_evento, $this->field_config['fecha_evento']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_evento, $this->field_config['fecha_evento']['date_format'], $this->field_config['fecha_evento']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_evento || '' == $this->fecha_evento)
      {
          $this->fecha_evento = '';
      }
      if ((!empty($this->fecha_prueba) && 'null' != $this->fecha_prueba) || (!empty($format_fields) && isset($format_fields['fecha_prueba'])))
      {
          nm_volta_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_prueba, $this->field_config['fecha_prueba']['date_format'], $this->field_config['fecha_prueba']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_prueba || '' == $this->fecha_prueba)
      {
          $this->fecha_prueba = '';
      }
      if ((!empty($this->hora_prueba) && 'null' != $this->hora_prueba) || (!empty($format_fields) && isset($format_fields['hora_prueba'])))
      {
          nm_volta_hora($this->hora_prueba, $this->field_config['hora_prueba']['date_format']) ; 
          nmgp_Form_Hora($this->hora_prueba, $this->field_config['hora_prueba']['date_format'], $this->field_config['hora_prueba']['time_sep']) ;  
      }
      elseif ('null' == $this->hora_prueba || '' == $this->hora_prueba)
      {
          $this->hora_prueba = '';
      }
      if ((!empty($this->fecha_entrega) && 'null' != $this->fecha_entrega) || (!empty($format_fields) && isset($format_fields['fecha_entrega'])))
      {
          nm_volta_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_entrega, $this->field_config['fecha_entrega']['date_format'], $this->field_config['fecha_entrega']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_entrega || '' == $this->fecha_entrega)
      {
          $this->fecha_entrega = '';
      }
      if ((!empty($this->hora_entrega) && 'null' != $this->hora_entrega) || (!empty($format_fields) && isset($format_fields['hora_entrega'])))
      {
          nm_volta_hora($this->hora_entrega, $this->field_config['hora_entrega']['date_format']) ; 
          nmgp_Form_Hora($this->hora_entrega, $this->field_config['hora_entrega']['date_format'], $this->field_config['hora_entrega']['time_sep']) ;  
      }
      elseif ('null' == $this->hora_entrega || '' == $this->hora_entrega)
      {
          $this->hora_entrega = '';
      }
      if ((!empty($this->fecha_devolucion) && 'null' != $this->fecha_devolucion) || (!empty($format_fields) && isset($format_fields['fecha_devolucion'])))
      {
          nm_volta_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_format'], $this->field_config['fecha_devolucion']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_devolucion || '' == $this->fecha_devolucion)
      {
          $this->fecha_devolucion = '';
      }
      if ('' !== $this->cant || (!empty($format_fields) && isset($format_fields['cant'])))
      {
          nmgp_Form_Num_Val($this->cant, $this->field_config['cant']['symbol_grp'], $this->field_config['cant']['symbol_dec'], "0", "S", $this->field_config['cant']['format_neg'], "", "", "-", $this->field_config['cant']['symbol_fmt']) ; 
      }
      if ('' !== $this->subtot || (!empty($format_fields) && isset($format_fields['subtot'])))
      {
          nmgp_Form_Num_Val($this->subtot, $this->field_config['subtot']['symbol_grp'], $this->field_config['subtot']['symbol_dec'], "2", "S", $this->field_config['subtot']['format_neg'], "", "", "-", $this->field_config['subtot']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['subtot']['symbol_mon'];
          $this->sc_add_currency($this->subtot, $sMonSymb, $this->field_config['subtot']['format_pos']); 
      }
      if ('' !== $this->descto || (!empty($format_fields) && isset($format_fields['descto'])))
      {
          nmgp_Form_Num_Val($this->descto, $this->field_config['descto']['symbol_grp'], $this->field_config['descto']['symbol_dec'], "2", "S", $this->field_config['descto']['format_neg'], "", "", "-", $this->field_config['descto']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['descto']['symbol_mon'];
          $this->sc_add_currency($this->descto, $sMonSymb, $this->field_config['descto']['format_pos']); 
      }
      if ('' !== $this->iva || (!empty($format_fields) && isset($format_fields['iva'])))
      {
          nmgp_Form_Num_Val($this->iva, $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_dec'], "2", "S", $this->field_config['iva']['format_neg'], "", "", "-", $this->field_config['iva']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['iva']['symbol_mon'];
          $this->sc_add_currency($this->iva, $sMonSymb, $this->field_config['iva']['format_pos']); 
      }
      if ('' !== $this->tot || (!empty($format_fields) && isset($format_fields['tot'])))
      {
          nmgp_Form_Num_Val($this->tot, $this->field_config['tot']['symbol_grp'], $this->field_config['tot']['symbol_dec'], "2", "S", $this->field_config['tot']['format_neg'], "", "", "-", $this->field_config['tot']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot']['symbol_mon'];
          $this->sc_add_currency($this->tot, $sMonSymb, $this->field_config['tot']['format_pos']); 
      }
      if ('' !== $this->abonos || (!empty($format_fields) && isset($format_fields['abonos'])))
      {
          nmgp_Form_Num_Val($this->abonos, $this->field_config['abonos']['symbol_grp'], $this->field_config['abonos']['symbol_dec'], "2", "S", $this->field_config['abonos']['format_neg'], "", "", "-", $this->field_config['abonos']['symbol_fmt']) ; 
      }
      if ('' !== $this->saldo || (!empty($format_fields) && isset($format_fields['saldo'])))
      {
          nmgp_Form_Num_Val($this->saldo, $this->field_config['saldo']['symbol_grp'], $this->field_config['saldo']['symbol_dec'], "0", "S", $this->field_config['saldo']['format_neg'], "", "", "-", $this->field_config['saldo']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['saldo']['symbol_mon'];
          $this->sc_add_currency($this->saldo, $sMonSymb, $this->field_config['saldo']['format_pos']); 
      }
      if ('' !== $this->adicion || (!empty($format_fields) && isset($format_fields['adicion'])))
      {
          nmgp_Form_Num_Val($this->adicion, $this->field_config['adicion']['symbol_grp'], $this->field_config['adicion']['symbol_dec'], "0", "S", $this->field_config['adicion']['format_neg'], "", "", "-", $this->field_config['adicion']['symbol_fmt']) ; 
      }
      if ((!empty($this->f_abono) && 'null' != $this->f_abono) || (!empty($format_fields) && isset($format_fields['f_abono'])))
      {
          nm_volta_data($this->f_abono, $this->field_config['f_abono']['date_format']) ; 
          nmgp_Form_Datas($this->f_abono, $this->field_config['f_abono']['date_format'], $this->field_config['f_abono']['date_sep']) ;  
      }
      elseif ('null' == $this->f_abono || '' == $this->f_abono)
      {
          $this->f_abono = '';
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
      $guarda_format_hora = $this->field_config['fecha_reserva']['date_format'];
      if ($this->fecha_reserva != "")  
      { 
          $nm_separa_data = strpos($this->field_config['fecha_reserva']['date_format'], ";") ;
          $this->field_config['fecha_reserva']['date_format'] = substr($this->field_config['fecha_reserva']['date_format'], 0, $nm_separa_data) ;
          nm_conv_data($this->fecha_reserva, $this->field_config['fecha_reserva']['date_format']) ; 
          if ('pdo_sqlsrv' == strtolower($this->Ini->nm_tpbanco) || 'pdo_dblib' == strtolower($this->Ini->nm_tpbanco))
          {
              $this->fecha_reserva = str_replace('-', '', $this->fecha_reserva);
          }
          $this->field_config['fecha_reserva']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_conv_hora($this->fecha_reserva_hora, $this->field_config['fecha_reserva']['date_format']) ; 
          if ($this->fecha_reserva_hora == "" )  
          { 
              $this->fecha_reserva_hora = "00:00:00:000" ; 
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4) . "." . substr($this->fecha_reserva_hora, -3);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $this->fecha_reserva_hora = substr($this->fecha_reserva_hora, 0, -4);
          }
          if ($this->fecha_reserva != "")  
          { 
              $this->fecha_reserva .= " " . $this->fecha_reserva_hora ; 
          }
      } 
      if ($this->fecha_reserva == "" && $use_null)  
      { 
          $this->fecha_reserva = "null" ; 
      } 
      $this->field_config['fecha_reserva']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_evento']['date_format'];
      if ($this->fecha_evento != "")  
      { 
          nm_conv_data($this->fecha_evento, $this->field_config['fecha_evento']['date_format']) ; 
          $this->fecha_evento_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_evento_hora = substr($this->fecha_evento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_evento_hora = substr($this->fecha_evento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_evento_hora = substr($this->fecha_evento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_evento_hora = substr($this->fecha_evento_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_evento_hora = substr($this->fecha_evento_hora, 0, -4);
          }
      } 
      if ($this->fecha_evento == "" && $use_null)  
      { 
          $this->fecha_evento = "null" ; 
      } 
      $this->field_config['fecha_evento']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_prueba']['date_format'];
      if ($this->fecha_prueba != "")  
      { 
          nm_conv_data($this->fecha_prueba, $this->field_config['fecha_prueba']['date_format']) ; 
          $this->fecha_prueba_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_prueba_hora = substr($this->fecha_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_prueba_hora = substr($this->fecha_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_prueba_hora = substr($this->fecha_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_prueba_hora = substr($this->fecha_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_prueba_hora = substr($this->fecha_prueba_hora, 0, -4);
          }
      } 
      if ($this->fecha_prueba == "" && $use_null)  
      { 
          $this->fecha_prueba = "null" ; 
      } 
      $this->field_config['fecha_prueba']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['hora_prueba']['date_format'];
      if ($this->hora_prueba != "")  
      { 
          $this->hora_prueba_hora = $this->hora_prueba;
          $this->hora_prueba = "1900-01-01";
          nm_conv_hora($this->hora_prueba_hora, $this->field_config['hora_prueba']['date_format']) ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->hora_prueba_hora = substr($this->hora_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->hora_prueba_hora = substr($this->hora_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->hora_prueba_hora = substr($this->hora_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->hora_prueba_hora = substr($this->hora_prueba_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->hora_prueba_hora = substr($this->hora_prueba_hora, 0, -4);
          }
          $this->hora_prueba = $this->hora_prueba_hora;
      } 
      if ($this->hora_prueba == "" && $use_null)  
      { 
          $this->hora_prueba = "null" ; 
      } 
      $this->field_config['hora_prueba']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_entrega']['date_format'];
      if ($this->fecha_entrega != "")  
      { 
          nm_conv_data($this->fecha_entrega, $this->field_config['fecha_entrega']['date_format']) ; 
          $this->fecha_entrega_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_entrega_hora = substr($this->fecha_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_entrega_hora = substr($this->fecha_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_entrega_hora = substr($this->fecha_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_entrega_hora = substr($this->fecha_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_entrega_hora = substr($this->fecha_entrega_hora, 0, -4);
          }
      } 
      if ($this->fecha_entrega == "" && $use_null)  
      { 
          $this->fecha_entrega = "null" ; 
      } 
      $this->field_config['fecha_entrega']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['hora_entrega']['date_format'];
      if ($this->hora_entrega != "")  
      { 
          $this->hora_entrega_hora = $this->hora_entrega;
          $this->hora_entrega = "1900-01-01";
          nm_conv_hora($this->hora_entrega_hora, $this->field_config['hora_entrega']['date_format']) ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->hora_entrega_hora = substr($this->hora_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->hora_entrega_hora = substr($this->hora_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->hora_entrega_hora = substr($this->hora_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->hora_entrega_hora = substr($this->hora_entrega_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->hora_entrega_hora = substr($this->hora_entrega_hora, 0, -4);
          }
          $this->hora_entrega = $this->hora_entrega_hora;
      } 
      if ($this->hora_entrega == "" && $use_null)  
      { 
          $this->hora_entrega = "null" ; 
      } 
      $this->field_config['hora_entrega']['date_format'] = $guarda_format_hora;
      $guarda_format_hora = $this->field_config['fecha_devolucion']['date_format'];
      if ($this->fecha_devolucion != "")  
      { 
          nm_conv_data($this->fecha_devolucion, $this->field_config['fecha_devolucion']['date_format']) ; 
          $this->fecha_devolucion_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_devolucion_hora = substr($this->fecha_devolucion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_devolucion_hora = substr($this->fecha_devolucion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_devolucion_hora = substr($this->fecha_devolucion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_devolucion_hora = substr($this->fecha_devolucion_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_devolucion_hora = substr($this->fecha_devolucion_hora, 0, -4);
          }
      } 
      if ($this->fecha_devolucion == "" && $use_null)  
      { 
          $this->fecha_devolucion = "null" ; 
      } 
      $this->field_config['fecha_devolucion']['date_format'] = $guarda_format_hora;
      if ($this->f_abono != "")  
      {
     nm_conv_form_data($this->f_abono, $this->field_config['f_abono']['date_format'], "AAAAMMDD", array($this->field_config['f_abono']['date_sep'])) ;  
      }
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
          $this->ajax_return_values_fecha_reserva();
          $this->ajax_return_values_centro();
          $this->ajax_return_values_cliente();
          $this->ajax_return_values_tipo_reserva();
          $this->ajax_return_values_fecha_evento();
          $this->ajax_return_values_lugar_evento();
          $this->ajax_return_values_fecha_prueba();
          $this->ajax_return_values_hora_prueba();
          $this->ajax_return_values_fecha_entrega();
          $this->ajax_return_values_hora_entrega();
          $this->ajax_return_values_fecha_devolucion();
          $this->ajax_return_values_cod();
          $this->ajax_return_values_cant();
          $this->ajax_return_values_subtot();
          $this->ajax_return_values_descto();
          $this->ajax_return_values_iva();
          $this->ajax_return_values_tot();
          $this->ajax_return_values_abonos();
          $this->ajax_return_values_saldo();
          $this->ajax_return_values_add_tipo();
          $this->ajax_return_values_oper();
          $this->ajax_return_values_adicion();
          $this->ajax_return_values_f_abono();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_det();
          $this->ajax_return_values_abonoss();
          $this->ajax_return_values_id();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id']['keyVal'] = form_reserva_producto_mob_pack_protect_string($this->nmgp_dados_form['id']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['foreign_key']['id_maestro'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['where_filter'] = "id_maestro = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['where_detal']  = "id_maestro = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_abonos_mob_script_case_init'] ]['form_reserva_abonos_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['foreign_key']['id_maestro'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['where_filter'] = "id_maestro = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['where_detal']  = "id_maestro = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['form_reserva_producto_detalle_mob_script_case_init'] ]['form_reserva_producto_detalle_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- fecha_reserva
   function ajax_return_values_fecha_reserva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_reserva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_reserva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_reserva'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($this->fecha_reserva . ' ' . $this->fecha_reserva_hora),
              );
          }
   }

          //----- centro
   function ajax_return_values_centro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centro);
              $aLookup = array();
              $this->_tmp_lookup_centro = $this->centro;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array(); 
}
$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   $nm_comando = "SELECT idalmacen, nombre  FROM empresa_centrocosto  ORDER BY nombre";

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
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
              $aLookup[] = array(form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'][] = $rs->fields[0];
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
          $sSelComp = "name=\"centro\"";
          if (isset($this->NM_ajax_info['select_html']['centro']) && !empty($this->NM_ajax_info['select_html']['centro']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['centro']);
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

                  if ($this->centro == $sValue)
                  {
                      $this->_tmp_lookup_centro = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['centro'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['centro']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['centro']['valList'][$i] = form_reserva_producto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['centro']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['centro']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['centro']['labList'] = $aLabel;
          }
   }

          //----- cliente
   function ajax_return_values_cliente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cliente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cliente);
              $aLookup = array();
              $this->_tmp_lookup_cliente = $this->cliente;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente");

   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
   $this->estado = $old_value_estado;

   if ('' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente)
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
              $aLookup[] = array(form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cliente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_cliente),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cliente']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cliente']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cliente']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))]) ? $aLookup[0][form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))] : "";
          $this->NM_ajax_info['fldList']['cliente_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- tipo_reserva
   function ajax_return_values_tipo_reserva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_reserva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_reserva);
              $aLookup = array();
              $this->_tmp_lookup_tipo_reserva = $this->tipo_reserva;

$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string("ALQUILER")));
$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string("VENTA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_tipo_reserva'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_tipo_reserva'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_reserva\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_reserva']) && !empty($this->NM_ajax_info['select_html']['tipo_reserva']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_reserva']);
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

                  if ($this->tipo_reserva == $sValue)
                  {
                      $this->_tmp_lookup_tipo_reserva = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_reserva'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_reserva']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_reserva']['valList'][$i] = form_reserva_producto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_reserva']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_reserva']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_reserva']['labList'] = $aLabel;
          }
   }

          //----- fecha_evento
   function ajax_return_values_fecha_evento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_evento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_evento);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_evento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lugar_evento
   function ajax_return_values_lugar_evento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lugar_evento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lugar_evento);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lugar_evento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- fecha_prueba
   function ajax_return_values_fecha_prueba($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_prueba", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_prueba);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_prueba'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hora_prueba
   function ajax_return_values_hora_prueba($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hora_prueba", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hora_prueba);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hora_prueba'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_entrega
   function ajax_return_values_fecha_entrega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_entrega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_entrega);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_entrega'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hora_entrega
   function ajax_return_values_hora_entrega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hora_entrega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hora_entrega);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hora_entrega'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- fecha_devolucion
   function ajax_return_values_fecha_devolucion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_devolucion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_devolucion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_devolucion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cod
   function ajax_return_values_cod($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cant
   function ajax_return_values_cant($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cant", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cant);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cant'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- subtot
   function ajax_return_values_subtot($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("subtot", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->subtot);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['subtot'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- descto
   function ajax_return_values_descto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['descto'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- iva
   function ajax_return_values_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['iva'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot
   function ajax_return_values_tot($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- abonos
   function ajax_return_values_abonos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("abonos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->abonos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['abonos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- saldo
   function ajax_return_values_saldo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("saldo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->saldo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['saldo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- add_tipo
   function ajax_return_values_add_tipo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("add_tipo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->add_tipo);
              $aLookup = array();
              $this->_tmp_lookup_add_tipo = $this->add_tipo;

$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string("Efectivo")));
$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string("Cheque")));
$aLookup[] = array(form_reserva_producto_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_reserva_producto_mob_pack_protect_string("Tarjeta")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_add_tipo'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_add_tipo'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_add_tipo'][] = '3';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['add_tipo']) && !empty($this->NM_ajax_info['select_html']['add_tipo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['add_tipo']);
          }
          $this->NM_ajax_info['fldList']['add_tipo'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 3,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['add_tipo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['add_tipo']['valList'][$i] = form_reserva_producto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['add_tipo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['add_tipo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['add_tipo']['labList'] = $aLabel;
          }
   }

          //----- oper
   function ajax_return_values_oper($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("oper", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->oper);
              $aLookup = array();
              $this->_tmp_lookup_oper = $this->oper;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   $nm_comando = "SELECT id_comi, tarjeta  FROM comision_bancos  ORDER BY tarjeta";

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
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
              $aLookup[] = array(form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_reserva_producto_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'][] = $rs->fields[0];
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
          $sSelComp = "name=\"oper\"";
          if (isset($this->NM_ajax_info['select_html']['oper']) && !empty($this->NM_ajax_info['select_html']['oper']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['oper']);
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

                  if ($this->oper == $sValue)
                  {
                      $this->_tmp_lookup_oper = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['oper'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['oper']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['oper']['valList'][$i] = form_reserva_producto_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['oper']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['oper']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['oper']['labList'] = $aLabel;
          }
   }

          //----- adicion
   function ajax_return_values_adicion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("adicion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->adicion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['adicion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- f_abono
   function ajax_return_values_f_abono($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("f_abono", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->f_abono);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['f_abono'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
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

          //----- det
   function ajax_return_values_det($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("det", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->det);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['det'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- abonoss
   function ajax_return_values_abonoss($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("abonoss", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->abonoss);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['abonoss'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_abonos = $this->abonos;
    $original_add_tipo = $this->add_tipo;
    $original_adicion = $this->adicion;
    $original_centro = $this->centro;
    $original_cliente = $this->cliente;
    $original_estado = $this->estado;
    $original_f_abono = $this->f_abono;
    $original_hora_entrega = $this->hora_entrega;
    $original_hora_prueba = $this->hora_prueba;
    $original_lugar_evento = $this->lugar_evento;
    $original_oper = $this->oper;
    $original_saldo = $this->saldo;
    $original_tipo_reserva = $this->tipo_reserva;
    $original_tot = $this->tot;
}
  $this->NM_ajax_info['buttonDisplay']['Reservar'] = $this->nmgp_botoes["Reservar"] = "off";;
$this->NM_ajax_info['buttonDisplay']['salida'] = $this->nmgp_botoes["salida"] = "off";;
$this->NM_ajax_info['buttonDisplay']['cancel_res'] = $this->nmgp_botoes["cancel_res"] = "off";;
$this->NM_ajax_info['buttonDisplay']['devuelto'] = $this->nmgp_botoes["devuelto"] = "off";;
$this->sc_field_readonly("abonos", 'on');

 
      $nm_select = "Select * from reserva_producto_detalle WHERE id_maestro = $this->id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->das = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->das[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->das = false;
          $this->das_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if($this->estado  == 0 && !empty($this->das )){
	$this->NM_ajax_info['buttonDisplay']['Reservar'] = $this->nmgp_botoes["Reservar"] = "on";;
}

if($this->estado  == 1){
	$this->NM_ajax_info['buttonDisplay']['salida'] = $this->nmgp_botoes["salida"] = "on";;
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['cancel_res'] = $this->nmgp_botoes["cancel_res"] = "on";;
	$this->sc_field_readonly("centro", 'on');
	$this->sc_field_readonly("tipo_reserva", 'on');
	$this->sc_field_readonly("cliente", 'on');
	$this->sc_field_readonly("hora_entrega", 'on');
}

if($this->estado  >= 2){
	$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;	
	$this->sc_field_readonly("centro", 'on');
	$this->sc_field_readonly("tipo_reserva", 'on');
	$this->sc_field_readonly("cliente", 'on');
	$this->sc_field_readonly("hora_entrega", 'on');
	
	$this->sc_field_readonly("lugar_evento", 'on');
	$this->sc_field_readonly("hora_prueba", 'on');
	
	
}

if(!empty($this->tot ) && ($this->tot  - $this->abonos ) <= 0){
    $this->NM_ajax_info['buttonDisplay']['add_abono'] = $this->nmgp_botoes["add_abono"] = "off";;
	$this->nmgp_cmp_hidden["add_tipo"] = "off"; $this->NM_ajax_info['fieldDisplay']['add_tipo'] = 'off';
	$this->nmgp_cmp_hidden["adicion"] = "off"; $this->NM_ajax_info['fieldDisplay']['adicion'] = 'off';
	$this->nmgp_cmp_hidden["f_abono"] = "off"; $this->NM_ajax_info['fieldDisplay']['f_abono'] = 'off';
}

if($this->estado  == 2 and $this->tipo_reserva ==1){
	$this->NM_ajax_info['buttonDisplay']['devuelto'] = $this->nmgp_botoes["devuelto"] = "on";;
}



$this->nmgp_cmp_hidden["oper"] = "off"; $this->NM_ajax_info['fieldDisplay']['oper'] = 'off';

$this->saldo  = !empty($this->tot ) ? $this->tot  - $this->abonos  : 0;

if(!empty($this->tot ) && ($this->tot  - $this->abonos ) <= 0){
	$this->NM_ajax_info['buttonDisplay']['add_abono'] = $this->nmgp_botoes["add_abono"] = "off";;
	$this->nmgp_cmp_hidden["add_tipo"] = "off"; $this->NM_ajax_info['fieldDisplay']['add_tipo'] = 'off';
	$this->nmgp_cmp_hidden["adicion"] = "off"; $this->NM_ajax_info['fieldDisplay']['adicion'] = 'off';
	$this->nmgp_cmp_hidden["f_abono"] = "off"; $this->NM_ajax_info['fieldDisplay']['f_abono'] = 'off';
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_abonos != $this->abonos || (isset($bFlagRead_abonos) && $bFlagRead_abonos)))
    {
        $this->ajax_return_values_abonos(true);
    }
    if (($original_add_tipo != $this->add_tipo || (isset($bFlagRead_add_tipo) && $bFlagRead_add_tipo)))
    {
        $this->ajax_return_values_add_tipo(true);
    }
    if (($original_adicion != $this->adicion || (isset($bFlagRead_adicion) && $bFlagRead_adicion)))
    {
        $this->ajax_return_values_adicion(true);
    }
    if (($original_centro != $this->centro || (isset($bFlagRead_centro) && $bFlagRead_centro)))
    {
        $this->ajax_return_values_centro(true);
    }
    if (($original_cliente != $this->cliente || (isset($bFlagRead_cliente) && $bFlagRead_cliente)))
    {
        $this->ajax_return_values_cliente(true);
    }
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_f_abono != $this->f_abono || (isset($bFlagRead_f_abono) && $bFlagRead_f_abono)))
    {
        $this->ajax_return_values_f_abono(true);
    }
    if (($original_hora_entrega != $this->hora_entrega || (isset($bFlagRead_hora_entrega) && $bFlagRead_hora_entrega)))
    {
        $this->ajax_return_values_hora_entrega(true);
    }
    if (($original_hora_prueba != $this->hora_prueba || (isset($bFlagRead_hora_prueba) && $bFlagRead_hora_prueba)))
    {
        $this->ajax_return_values_hora_prueba(true);
    }
    if (($original_lugar_evento != $this->lugar_evento || (isset($bFlagRead_lugar_evento) && $bFlagRead_lugar_evento)))
    {
        $this->ajax_return_values_lugar_evento(true);
    }
    if (($original_oper != $this->oper || (isset($bFlagRead_oper) && $bFlagRead_oper)))
    {
        $this->ajax_return_values_oper(true);
    }
    if (($original_saldo != $this->saldo || (isset($bFlagRead_saldo) && $bFlagRead_saldo)))
    {
        $this->ajax_return_values_saldo(true);
    }
    if (($original_tipo_reserva != $this->tipo_reserva || (isset($bFlagRead_tipo_reserva) && $bFlagRead_tipo_reserva)))
    {
        $this->ajax_return_values_tipo_reserva(true);
    }
    if (($original_tot != $this->tot || (isset($bFlagRead_tot) && $bFlagRead_tot)))
    {
        $this->ajax_return_values_tot(true);
    }
}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
      }
      if (empty($this->fecha_reserva))
      {
          $this->fecha_reserva_hora = $this->fecha_reserva;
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
      $this->cant = str_replace($sc_parm1, $sc_parm2, $this->cant); 
      $this->subtot = str_replace($sc_parm1, $sc_parm2, $this->subtot); 
      $this->descto = str_replace($sc_parm1, $sc_parm2, $this->descto); 
      $this->iva = str_replace($sc_parm1, $sc_parm2, $this->iva); 
      $this->tot = str_replace($sc_parm1, $sc_parm2, $this->tot); 
      $this->abonos = str_replace($sc_parm1, $sc_parm2, $this->abonos); 
      $this->saldo = str_replace($sc_parm1, $sc_parm2, $this->saldo); 
      $this->adicion = str_replace($sc_parm1, $sc_parm2, $this->adicion); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->cant = "'" . $this->cant . "'";
      $this->subtot = "'" . $this->subtot . "'";
      $this->descto = "'" . $this->descto . "'";
      $this->iva = "'" . $this->iva . "'";
      $this->tot = "'" . $this->tot . "'";
      $this->abonos = "'" . $this->abonos . "'";
      $this->saldo = "'" . $this->saldo . "'";
      $this->adicion = "'" . $this->adicion . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->cant = str_replace("'", "", $this->cant); 
      $this->subtot = str_replace("'", "", $this->subtot); 
      $this->descto = str_replace("'", "", $this->descto); 
      $this->iva = str_replace("'", "", $this->iva); 
      $this->tot = str_replace("'", "", $this->tot); 
      $this->abonos = str_replace("'", "", $this->abonos); 
      $this->saldo = str_replace("'", "", $this->saldo); 
      $this->adicion = str_replace("'", "", $this->adicion); 
   } 
//----------- 

   function controle_navegacao()
   {
      global $sc_where;

          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']))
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
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] = $rsc->fields[0];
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
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = $rsc->fields[0];
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] < 0)
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0;
               }
               $rsc->Close(); 
               }
               else
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0;
               }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['qt_reg_grid'] = 1;
          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final']  = 0;
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = $this->NM_ajax_info['param']['nmgp_opcao'];
          if (in_array($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'], array('incluir', 'alterar', 'excluir')))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = '';
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] == 'inicio')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] == 'retorna')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0 ;
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] == 'avanca' && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] > $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final'];
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] == 'final')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] = 0;
              }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'] + $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['qt_reg_grid'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['final'];
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = '';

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
      $NM_val_form['fecha_reserva'] = $this->fecha_reserva;
      $NM_val_form['centro'] = $this->centro;
      $NM_val_form['cliente'] = $this->cliente;
      $NM_val_form['tipo_reserva'] = $this->tipo_reserva;
      $NM_val_form['fecha_evento'] = $this->fecha_evento;
      $NM_val_form['lugar_evento'] = $this->lugar_evento;
      $NM_val_form['fecha_prueba'] = $this->fecha_prueba;
      $NM_val_form['hora_prueba'] = $this->hora_prueba;
      $NM_val_form['fecha_entrega'] = $this->fecha_entrega;
      $NM_val_form['hora_entrega'] = $this->hora_entrega;
      $NM_val_form['fecha_devolucion'] = $this->fecha_devolucion;
      $NM_val_form['cod'] = $this->cod;
      $NM_val_form['cant'] = $this->cant;
      $NM_val_form['subtot'] = $this->subtot;
      $NM_val_form['descto'] = $this->descto;
      $NM_val_form['iva'] = $this->iva;
      $NM_val_form['tot'] = $this->tot;
      $NM_val_form['abonos'] = $this->abonos;
      $NM_val_form['saldo'] = $this->saldo;
      $NM_val_form['add_tipo'] = $this->add_tipo;
      $NM_val_form['oper'] = $this->oper;
      $NM_val_form['adicion'] = $this->adicion;
      $NM_val_form['f_abono'] = $this->f_abono;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['det'] = $this->det;
      $NM_val_form['abonoss'] = $this->abonoss;
      $NM_val_form['id'] = $this->id;
      if ($this->id === "" || is_null($this->id))  
      { 
          $this->id = 0;
      } 
      if ($this->cliente === "" || is_null($this->cliente))  
      { 
          $this->cliente = 0;
          $this->sc_force_zero[] = 'cliente';
      } 
      if ($this->abonos === "" || is_null($this->abonos))  
      { 
          $this->abonos = 0;
          $this->sc_force_zero[] = 'abonos';
      } 
      if ($this->subtot === "" || is_null($this->subtot))  
      { 
          $this->subtot = 0;
          $this->sc_force_zero[] = 'subtot';
      } 
      if ($this->descto === "" || is_null($this->descto))  
      { 
          $this->descto = 0;
          $this->sc_force_zero[] = 'descto';
      } 
      if ($this->iva === "" || is_null($this->iva))  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if ($this->tot === "" || is_null($this->tot))  
      { 
          $this->tot = 0;
          $this->sc_force_zero[] = 'tot';
      } 
      if ($this->cant === "" || is_null($this->cant))  
      { 
          $this->cant = 0;
          $this->sc_force_zero[] = 'cant';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->centro === "" || is_null($this->centro))  
      { 
          $this->centro = 0;
          $this->sc_force_zero[] = 'centro';
      } 
      if ($this->tipo_reserva === "" || is_null($this->tipo_reserva))  
      { 
          $this->tipo_reserva = 0;
          $this->sc_force_zero[] = 'tipo_reserva';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_reserva == "")  
          { 
              $this->fecha_reserva = "null"; 
              $NM_val_null[] = "fecha_reserva";
          } 
          if ($this->fecha_entrega == "")  
          { 
              $this->fecha_entrega = "null"; 
              $NM_val_null[] = "fecha_entrega";
          } 
          if ($this->fecha_devolucion == "")  
          { 
              $this->fecha_devolucion = "null"; 
              $NM_val_null[] = "fecha_devolucion";
          } 
          if ($this->fecha_evento == "")  
          { 
              $this->fecha_evento = "null"; 
              $NM_val_null[] = "fecha_evento";
          } 
          if ($this->fecha_prueba == "")  
          { 
              $this->fecha_prueba = "null"; 
              $NM_val_null[] = "fecha_prueba";
          } 
          $this->lugar_evento_before_qstr = $this->lugar_evento;
          $this->lugar_evento = substr($this->Db->qstr($this->lugar_evento), 1, -1); 
          if ($this->lugar_evento == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->lugar_evento = "null"; 
              $NM_val_null[] = "lugar_evento";
          } 
          if ($this->hora_prueba == "")  
          { 
              $this->hora_prueba = "null"; 
              $NM_val_null[] = "hora_prueba";
          } 
          if ($this->hora_entrega == "")  
          { 
              $this->hora_entrega = "null"; 
              $NM_val_null[] = "hora_entrega";
          } 
          $this->cod_before_qstr = $this->cod;
          $this->cod = substr($this->Db->qstr($this->cod), 1, -1); 
          if ($this->cod == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod = "null"; 
              $NM_val_null[] = "cod";
          } 
          $this->abonoss_before_qstr = $this->abonoss;
          $this->abonoss = substr($this->Db->qstr($this->abonoss), 1, -1); 
          if ($this->abonoss == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->abonoss = "null"; 
              $NM_val_null[] = "abonoss";
          } 
          $this->det_before_qstr = $this->det;
          $this->det = substr($this->Db->qstr($this->det), 1, -1); 
          if ($this->det == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->det = "null"; 
              $NM_val_null[] = "det";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",") 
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
                 form_reserva_producto_mob_pack_ajax_response();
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
                  $SC_fields_update[] = "fecha_reserva = #$this->fecha_reserva#, cliente = $this->cliente, fecha_entrega = #$this->fecha_entrega#, fecha_devolucion = #$this->fecha_devolucion#, abonos = $this->abonos, fecha_evento = #$this->fecha_evento#, fecha_prueba = #$this->fecha_prueba#, lugar_evento = '$this->lugar_evento', hora_prueba = #$this->hora_prueba#, hora_entrega = #$this->hora_entrega#, subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = " . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", cliente = $this->cliente, fecha_entrega = " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", fecha_devolucion = " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", abonos = $this->abonos, fecha_evento = " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", fecha_prueba = " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = " . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", cliente = $this->cliente, fecha_entrega = " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", fecha_devolucion = " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", abonos = $this->abonos, fecha_evento = " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", fecha_prueba = " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = EXTEND('$this->fecha_reserva', YEAR TO FRACTION), cliente = $this->cliente, fecha_entrega = EXTEND('$this->fecha_entrega', YEAR TO DAY), fecha_devolucion = EXTEND('$this->fecha_devolucion', YEAR TO DAY), abonos = $this->abonos, fecha_evento = EXTEND('$this->fecha_evento', YEAR TO DAY), fecha_prueba = EXTEND('$this->fecha_prueba', YEAR TO DAY), lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = " . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", cliente = $this->cliente, fecha_entrega = " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", fecha_devolucion = " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", abonos = $this->abonos, fecha_evento = " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", fecha_prueba = " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = " . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", cliente = $this->cliente, fecha_entrega = " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", fecha_devolucion = " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", abonos = $this->abonos, fecha_evento = " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", fecha_prueba = " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "fecha_reserva = " . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", cliente = $this->cliente, fecha_entrega = " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", fecha_devolucion = " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", abonos = $this->abonos, fecha_evento = " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", fecha_prueba = " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", lugar_evento = '$this->lugar_evento', hora_prueba = " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", hora_entrega = " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", subtot = $this->subtot, descto = $this->descto, iva = $this->iva, tot = $this->tot, cant = $this->cant, cod = '$this->cod', estado = $this->estado, centro = $this->centro, tipo_reserva = $this->tipo_reserva"; 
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
                                  form_reserva_producto_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->lugar_evento = $this->lugar_evento_before_qstr;
              $this->cod = $this->cod_before_qstr;
              $this->abonoss = $this->abonoss_before_qstr;
              $this->det = $this->det_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id'])) { $this->id = $NM_val_form['id']; }
              elseif (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
              if     (isset($NM_val_form) && isset($NM_val_form['cliente'])) { $this->cliente = $NM_val_form['cliente']; }
              elseif (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
              if     (isset($NM_val_form) && isset($NM_val_form['abonos'])) { $this->abonos = $NM_val_form['abonos']; }
              elseif (isset($this->abonos)) { $this->nm_limpa_alfa($this->abonos); }
              if     (isset($NM_val_form) && isset($NM_val_form['lugar_evento'])) { $this->lugar_evento = $NM_val_form['lugar_evento']; }
              elseif (isset($this->lugar_evento)) { $this->nm_limpa_alfa($this->lugar_evento); }
              if     (isset($NM_val_form) && isset($NM_val_form['subtot'])) { $this->subtot = $NM_val_form['subtot']; }
              elseif (isset($this->subtot)) { $this->nm_limpa_alfa($this->subtot); }
              if     (isset($NM_val_form) && isset($NM_val_form['descto'])) { $this->descto = $NM_val_form['descto']; }
              elseif (isset($this->descto)) { $this->nm_limpa_alfa($this->descto); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva'])) { $this->iva = $NM_val_form['iva']; }
              elseif (isset($this->iva)) { $this->nm_limpa_alfa($this->iva); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot'])) { $this->tot = $NM_val_form['tot']; }
              elseif (isset($this->tot)) { $this->nm_limpa_alfa($this->tot); }
              if     (isset($NM_val_form) && isset($NM_val_form['cant'])) { $this->cant = $NM_val_form['cant']; }
              elseif (isset($this->cant)) { $this->nm_limpa_alfa($this->cant); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod'])) { $this->cod = $NM_val_form['cod']; }
              elseif (isset($this->cod)) { $this->nm_limpa_alfa($this->cod); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['centro'])) { $this->centro = $NM_val_form['centro']; }
              elseif (isset($this->centro)) { $this->nm_limpa_alfa($this->centro); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_reserva'])) { $this->tipo_reserva = $NM_val_form['tipo_reserva']; }
              elseif (isset($this->tipo_reserva)) { $this->nm_limpa_alfa($this->tipo_reserva); }
              if     (isset($NM_val_form) && isset($NM_val_form['abonoss'])) { $this->abonoss = $NM_val_form['abonoss']; }
              elseif (isset($this->abonoss)) { $this->nm_limpa_alfa($this->abonoss); }
              if     (isset($NM_val_form) && isset($NM_val_form['det'])) { $this->det = $NM_val_form['det']; }
              elseif (isset($this->det)) { $this->nm_limpa_alfa($this->det); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha_reserva', 'centro', 'cliente', 'tipo_reserva', 'fecha_evento', 'lugar_evento', 'fecha_prueba', 'hora_prueba', 'fecha_entrega', 'hora_entrega', 'fecha_devolucion', 'cod', 'cant', 'subtot', 'descto', 'iva', 'tot', 'abonos', 'saldo', 'add_tipo', 'oper', 'adicion', 'f_abono', 'estado', 'det', 'abonoss'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",") 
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
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_reserva_producto_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (#$this->fecha_reserva#, $this->cliente, #$this->fecha_entrega#, #$this->fecha_devolucion#, $this->abonos, #$this->fecha_evento#, #$this->fecha_prueba#, '$this->lugar_evento', #$this->hora_prueba#, #$this->hora_entrega#, $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "EXTEND('$this->fecha_reserva', YEAR TO FRACTION), $this->cliente, EXTEND('$this->fecha_entrega', YEAR TO DAY), EXTEND('$this->fecha_devolucion', YEAR TO DAY), $this->abonos, EXTEND('$this->fecha_evento', YEAR TO DAY), EXTEND('$this->fecha_prueba', YEAR TO DAY), '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha_reserva . $this->Ini->date_delim1 . ", $this->cliente, " . $this->Ini->date_delim . $this->fecha_entrega . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_devolucion . $this->Ini->date_delim1 . ", $this->abonos, " . $this->Ini->date_delim . $this->fecha_evento . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_prueba . $this->Ini->date_delim1 . ", '$this->lugar_evento', " . $this->Ini->date_delim . $this->hora_prueba . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->hora_entrega . $this->Ini->date_delim1 . ", $this->subtot, $this->descto, $this->iva, $this->tot, $this->cant, '$this->cod', $this->estado, $this->centro, $this->tipo_reserva)"; 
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
                              form_reserva_producto_mob_pack_ajax_response();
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
                          form_reserva_producto_mob_pack_ajax_response();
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
              $this->lugar_evento = $this->lugar_evento_before_qstr;
              $this->cod = $this->cod_before_qstr;
              $this->abonoss = $this->abonoss_before_qstr;
              $this->det = $this->det_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->lugar_evento = $this->lugar_evento_before_qstr;
              $this->cod = $this->cod_before_qstr;
              $this->abonoss = $this->abonoss_before_qstr;
              $this->det = $this->det_before_qstr;
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['salida'] = "on";
              $this->nmgp_botoes['Reservar'] = "on";
              $this->nmgp_botoes['add_abono'] = "on";
              $this->nmgp_botoes['devuelto'] = "on";
              $this->nmgp_botoes['cancel_res'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",") 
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
              $sDetailWhere = "id_maestro = " . $this->id . "";
              $this->form_reserva_abonos_mob->ini_controle();
              if ($this->form_reserva_abonos_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_reserva_abonos_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_maestro = " . $this->id . "";
              $this->form_reserva_producto_detalle_mob->ini_controle();
              if ($this->form_reserva_producto_detalle_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_reserva_producto_detalle_mob->deletaRegistros($sDetailWhere))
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
                          form_reserva_producto_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']);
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
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($this->SC_log_atv)
        {
            $this->NM_gera_log_output();
        }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(",", ".");
   }
      $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_reserva_producto') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['parms'] = "id?#?$this->id?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id = null === $this->id ? null : substr($this->Db->qstr($this->id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['iframe_evento'] = $this->sc_evento; 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_reserva_producto_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] = $qt_geral_reg_form_reserva_producto_mob;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_reserva_producto_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] > $qt_geral_reg_form_reserva_producto_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = $qt_geral_reg_form_reserva_producto_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = $qt_geral_reg_form_reserva_producto_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_reserva_producto_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] = 0;
      }
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id, str_replace (convert(char(10),fecha_reserva,102), '.', '-') + ' ' + convert(char(8),fecha_reserva,20), cliente, str_replace (convert(char(10),fecha_entrega,102), '.', '-') + ' ' + convert(char(8),fecha_entrega,20), str_replace (convert(char(10),fecha_devolucion,102), '.', '-') + ' ' + convert(char(8),fecha_devolucion,20), abonos, str_replace (convert(char(10),fecha_evento,102), '.', '-') + ' ' + convert(char(8),fecha_evento,20), str_replace (convert(char(10),fecha_prueba,102), '.', '-') + ' ' + convert(char(8),fecha_prueba,20), lugar_evento, str_replace (convert(char(10),hora_prueba,102), '.', '-') + ' ' + convert(char(8),hora_prueba,20), str_replace (convert(char(10),hora_entrega,102), '.', '-') + ' ' + convert(char(8),hora_entrega,20), subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id, convert(char(23),fecha_reserva,121), cliente, convert(char(23),fecha_entrega,121), convert(char(23),fecha_devolucion,121), abonos, convert(char(23),fecha_evento,121), convert(char(23),fecha_prueba,121), lugar_evento, convert(char(23),hora_prueba,121), convert(char(23),hora_entrega,121), subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id, fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id, EXTEND(fecha_reserva, YEAR TO FRACTION), cliente, EXTEND(fecha_entrega, YEAR TO DAY), EXTEND(fecha_devolucion, YEAR TO DAY), abonos, EXTEND(fecha_evento, YEAR TO DAY), EXTEND(fecha_prueba, YEAR TO DAY), lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id, fecha_reserva, cliente, fecha_entrega, fecha_devolucion, abonos, fecha_evento, fecha_prueba, lugar_evento, hora_prueba, hora_entrega, subtot, descto, iva, tot, cant, cod, estado, centro, tipo_reserva from " . $this->Ini->nm_tabela ; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['salida'] = $this->nmgp_botoes['salida'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['Reservar'] = $this->nmgp_botoes['Reservar'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['add_abono'] = $this->nmgp_botoes['add_abono'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['devuelto'] = $this->nmgp_botoes['devuelto'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['cancel_res'] = $this->nmgp_botoes['cancel_res'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['salida'] = $this->nmgp_botoes['salida'] = "off";
              $this->NM_ajax_info['buttonDisplay']['Reservar'] = $this->nmgp_botoes['Reservar'] = "off";
              $this->NM_ajax_info['buttonDisplay']['add_abono'] = $this->nmgp_botoes['add_abono'] = "off";
              $this->NM_ajax_info['buttonDisplay']['devuelto'] = $this->nmgp_botoes['devuelto'] = "off";
              $this->NM_ajax_info['buttonDisplay']['cancel_res'] = $this->nmgp_botoes['cancel_res'] = "off";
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
              $this->fecha_reserva = $rs->fields[1] ; 
              if (substr($this->fecha_reserva, 10, 1) == "-") 
              { 
                 $this->fecha_reserva = substr($this->fecha_reserva, 0, 10) . " " . substr($this->fecha_reserva, 11);
              } 
              if (substr($this->fecha_reserva, 13, 1) == ".") 
              { 
                 $this->fecha_reserva = substr($this->fecha_reserva, 0, 13) . ":" . substr($this->fecha_reserva, 14, 2) . ":" . substr($this->fecha_reserva, 17);
              } 
              $this->nmgp_dados_select['fecha_reserva'] = $this->fecha_reserva;
              $this->cliente = $rs->fields[2] ; 
              $this->nmgp_dados_select['cliente'] = $this->cliente;
              $this->fecha_entrega = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha_entrega'] = $this->fecha_entrega;
              $this->fecha_devolucion = $rs->fields[4] ; 
              $this->nmgp_dados_select['fecha_devolucion'] = $this->fecha_devolucion;
              $this->abonos = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['abonos'] = $this->abonos;
              $this->fecha_evento = $rs->fields[6] ; 
              $this->nmgp_dados_select['fecha_evento'] = $this->fecha_evento;
              $this->fecha_prueba = $rs->fields[7] ; 
              $this->nmgp_dados_select['fecha_prueba'] = $this->fecha_prueba;
              $this->lugar_evento = $rs->fields[8] ; 
              $this->nmgp_dados_select['lugar_evento'] = $this->lugar_evento;
              $this->hora_prueba = $rs->fields[9] ; 
              $this->nmgp_dados_select['hora_prueba'] = $this->hora_prueba;
              $this->hora_entrega = $rs->fields[10] ; 
              $this->nmgp_dados_select['hora_entrega'] = $this->hora_entrega;
              $this->subtot = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['subtot'] = $this->subtot;
              $this->descto = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['descto'] = $this->descto;
              $this->iva = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['iva'] = $this->iva;
              $this->tot = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['tot'] = $this->tot;
              $this->cant = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['cant'] = $this->cant;
              $this->cod = $rs->fields[16] ; 
              $this->nmgp_dados_select['cod'] = $this->cod;
              $this->estado = $rs->fields[17] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->centro = $rs->fields[18] ; 
              $this->nmgp_dados_select['centro'] = $this->centro;
              $this->tipo_reserva = $rs->fields[19] ; 
              $this->nmgp_dados_select['tipo_reserva'] = $this->tipo_reserva;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id = (string)$this->id; 
              $this->cliente = (string)$this->cliente; 
              $this->abonos = (strpos(strtolower($this->abonos), "e")) ? (float)$this->abonos : $this->abonos; 
              $this->abonos = (string)$this->abonos; 
              $this->subtot = (strpos(strtolower($this->subtot), "e")) ? (float)$this->subtot : $this->subtot; 
              $this->subtot = (string)$this->subtot; 
              $this->descto = (strpos(strtolower($this->descto), "e")) ? (float)$this->descto : $this->descto; 
              $this->descto = (string)$this->descto; 
              $this->iva = (strpos(strtolower($this->iva), "e")) ? (float)$this->iva : $this->iva; 
              $this->iva = (string)$this->iva; 
              $this->tot = (strpos(strtolower($this->tot), "e")) ? (float)$this->tot : $this->tot; 
              $this->tot = (string)$this->tot; 
              $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
              $this->cant = (string)$this->cant; 
              $this->estado = (string)$this->estado; 
              $this->centro = (string)$this->centro; 
              $this->tipo_reserva = (string)$this->tipo_reserva; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['parms'] = "id?#?$this->id?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] < $qt_geral_reg_form_reserva_producto_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao']   = '';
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
              $this->fecha_reserva =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->fecha_reserva_hora =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->nmgp_dados_form["fecha_reserva"] = $this->fecha_reserva;
              $this->cliente = "";  
              $this->nmgp_dados_form["cliente"] = $this->cliente;
              $this->fecha_entrega = "";  
              $this->fecha_entrega_hora = "" ;  
              $this->nmgp_dados_form["fecha_entrega"] = $this->fecha_entrega;
              $this->fecha_devolucion = "";  
              $this->fecha_devolucion_hora = "" ;  
              $this->nmgp_dados_form["fecha_devolucion"] = $this->fecha_devolucion;
              $this->abonos = "";  
              $this->nmgp_dados_form["abonos"] = $this->abonos;
              $this->fecha_evento = "";  
              $this->fecha_evento_hora = "" ;  
              $this->nmgp_dados_form["fecha_evento"] = $this->fecha_evento;
              $this->fecha_prueba =  date('Y') . "-" . date('m')  . "-" . date('d');
              $this->nmgp_dados_form["fecha_prueba"] = $this->fecha_prueba;
              $this->lugar_evento = "";  
              $this->nmgp_dados_form["lugar_evento"] = $this->lugar_evento;
              $this->hora_prueba =  date('H') . ":" . date('i')  . ":" . date('s');
              $this->nmgp_dados_form["hora_prueba"] = $this->hora_prueba;
              $this->hora_entrega =  date('H') . ":" . date('i')  . ":" . date('s');
              $this->nmgp_dados_form["hora_entrega"] = $this->hora_entrega;
              $this->subtot = "";  
              $this->nmgp_dados_form["subtot"] = $this->subtot;
              $this->descto = "";  
              $this->nmgp_dados_form["descto"] = $this->descto;
              $this->iva = "";  
              $this->nmgp_dados_form["iva"] = $this->iva;
              $this->tot = "";  
              $this->nmgp_dados_form["tot"] = $this->tot;
              $this->cant = "";  
              $this->nmgp_dados_form["cant"] = $this->cant;
              $this->cod = "";  
              $this->nmgp_dados_form["cod"] = $this->cod;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->centro = "" . $_SESSION['usr_centrocostos'] . "";  
              $this->nmgp_dados_form["centro"] = $this->centro;
              $this->tipo_reserva = "";  
              $this->nmgp_dados_form["tipo_reserva"] = $this->tipo_reserva;
              $this->abonoss = "";  
              $this->nmgp_dados_form["abonoss"] = $this->abonoss;
              $this->add_tipo = "";  
              $this->nmgp_dados_form["add_tipo"] = $this->add_tipo;
              $this->adicion = "0";  
              $this->nmgp_dados_form["adicion"] = $this->adicion;
              $this->det = "";  
              $this->nmgp_dados_form["det"] = $this->det;
              $this->oper = "";  
              $this->nmgp_dados_form["oper"] = $this->oper;
              $this->saldo = "";  
              $this->nmgp_dados_form["saldo"] = $this->saldo;
              $this->f_abono =  date('Y') . "-" . date('m')  . "-" . date('d');
              nm_conv_form_data($this->f_abono, "aaaa-mm-dd", "AAAAMMDD", array($this->field_config['f_abono']['date_sep'])) ;  
              $this->nmgp_dados_form["f_abono"] = $this->f_abono;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_detalle_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_abonos_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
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
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter']))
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dados_select'];
           $this->SC_log_arr['fields']['fecha_reserva']['0'] =  $nmgp_dados_select['fecha_reserva'];
           $this->SC_log_arr['fields']['cliente']['0'] =  $nmgp_dados_select['cliente'];
           $this->SC_log_arr['fields']['fecha_entrega']['0'] =  $nmgp_dados_select['fecha_entrega'];
           $this->SC_log_arr['fields']['fecha_devolucion']['0'] =  $nmgp_dados_select['fecha_devolucion'];
           $this->SC_log_arr['fields']['abonos']['0'] =  $nmgp_dados_select['abonos'];
           $this->SC_log_arr['fields']['fecha_evento']['0'] =  $nmgp_dados_select['fecha_evento'];
           $this->SC_log_arr['fields']['fecha_prueba']['0'] =  $nmgp_dados_select['fecha_prueba'];
           $this->SC_log_arr['fields']['lugar_evento']['0'] =  $nmgp_dados_select['lugar_evento'];
           $this->SC_log_arr['fields']['hora_prueba']['0'] =  $nmgp_dados_select['hora_prueba'];
           $this->SC_log_arr['fields']['hora_entrega']['0'] =  $nmgp_dados_select['hora_entrega'];
           $this->SC_log_arr['fields']['subtot']['0'] =  $nmgp_dados_select['subtot'];
           $this->SC_log_arr['fields']['descto']['0'] =  $nmgp_dados_select['descto'];
           $this->SC_log_arr['fields']['iva']['0'] =  $nmgp_dados_select['iva'];
           $this->SC_log_arr['fields']['tot']['0'] =  $nmgp_dados_select['tot'];
           $this->SC_log_arr['fields']['cant']['0'] =  $nmgp_dados_select['cant'];
           $this->SC_log_arr['fields']['cod']['0'] =  $nmgp_dados_select['cod'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['centro']['0'] =  $nmgp_dados_select['centro'];
           $this->SC_log_arr['fields']['tipo_reserva']['0'] =  $nmgp_dados_select['tipo_reserva'];
           $this->SC_log_arr['fields']['abonoss']['0'] =  $nmgp_dados_select['abonoss'];
           $this->SC_log_arr['fields']['det']['0'] =  $nmgp_dados_select['det'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['fecha_reserva']['1'] =  $this->fecha_reserva;
       $this->SC_log_arr['fields']['cliente']['1'] =  $this->cliente;
       $this->SC_log_arr['fields']['fecha_entrega']['1'] =  $this->fecha_entrega;
       $this->SC_log_arr['fields']['fecha_devolucion']['1'] =  $this->fecha_devolucion;
       $this->SC_log_arr['fields']['abonos']['1'] =  $this->abonos;
       $this->SC_log_arr['fields']['fecha_evento']['1'] =  $this->fecha_evento;
       $this->SC_log_arr['fields']['fecha_prueba']['1'] =  $this->fecha_prueba;
       $this->SC_log_arr['fields']['lugar_evento']['1'] =  $this->lugar_evento;
       $this->SC_log_arr['fields']['hora_prueba']['1'] =  $this->hora_prueba;
       $this->SC_log_arr['fields']['hora_entrega']['1'] =  $this->hora_entrega;
       $this->SC_log_arr['fields']['subtot']['1'] =  $this->subtot;
       $this->SC_log_arr['fields']['descto']['1'] =  $this->descto;
       $this->SC_log_arr['fields']['iva']['1'] =  $this->iva;
       $this->SC_log_arr['fields']['tot']['1'] =  $this->tot;
       $this->SC_log_arr['fields']['cant']['1'] =  $this->cant;
       $this->SC_log_arr['fields']['cod']['1'] =  $this->cod;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['centro']['1'] =  $this->centro;
       $this->SC_log_arr['fields']['tipo_reserva']['1'] =  $this->tipo_reserva;
       $this->SC_log_arr['fields']['abonoss']['1'] =  $this->abonoss;
       $this->SC_log_arr['fields']['det']['1'] =  $this->det;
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
       $Log_labels['fecha_reserva'] =  "Fecha Reserva";
       $Log_labels['cliente'] =  "Tercero";
       $Log_labels['fecha_entrega'] =  "F. Entrega";
       $Log_labels['fecha_devolucion'] =  "F. Devolucion";
       $Log_labels['abonos'] =  "Total Abono";
       $Log_labels['fecha_evento'] =  "F. Evento";
       $Log_labels['fecha_prueba'] =  "F. Prueba";
       $Log_labels['lugar_evento'] =  "Lugar Evento";
       $Log_labels['hora_prueba'] =  "H.Prueba";
       $Log_labels['hora_entrega'] =  "H.Entrega";
       $Log_labels['subtot'] =  "Subtotal";
       $Log_labels['descto'] =  "Dscto";
       $Log_labels['iva'] =  "Iva";
       $Log_labels['tot'] =  "Total";
       $Log_labels['cant'] =  "Cant. Items";
       $Log_labels['cod'] =  "Cod. Reserva";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['centro'] =  "Centro";
       $Log_labels['tipo_reserva'] =  "Tipo Reserva";
       $Log_labels['abonoss'] =  "";
       $Log_labels['det'] =  "";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function Final_mensaje($msg)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.28.4/dist/sweetalert2.all.min.js" integrity="sha256-qtyU+b249rw/5PQ1KXGRtxjlgg6hfU2EK50YOlc0n50=" crossorigin="anonymous"></script>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script>
var mensaje = '<?php echo $msg ?>'; 
$(document).ready(function() {
    $("form input[name='nmgp_bok']").hide();
    swal({
      type: 'success',
      title: mensaje,
      text: '',     
      showConfirmButton: false,
      timer: 2000
    })
    setTimeout(function(){ 
        $("form input[name='nmgp_bok']").click();
    }, 2000);
    
});

</script>
<script src="https://code.jquery.com/jquery-3.2.1.min.js" integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4=" crossorigin="anonymous"></script>

<?php
    

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function add_tipo_onClick()
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
$original_oper = $this->oper;
$original_add_tipo = $this->add_tipo;

$this->nmgp_cmp_hidden["oper"] = "off"; $this->NM_ajax_info['fieldDisplay']['oper'] = 'off';
if($this->add_tipo ==3){
	$this->nmgp_cmp_hidden["oper"] = "on"; $this->NM_ajax_info['fieldDisplay']['oper'] = 'on';
}

$modificado_oper = $this->oper;
$modificado_add_tipo = $this->add_tipo;
$this->nm_formatar_campos('oper', 'add_tipo');
if ($original_oper !== $modificado_oper || isset($this->nmgp_cmp_readonly['oper']) || (isset($bFlagRead_oper) && $bFlagRead_oper))
{
    $this->ajax_return_values_oper(true);
}
if ($original_add_tipo !== $modificado_add_tipo || isset($this->nmgp_cmp_readonly['add_tipo']) || (isset($bFlagRead_add_tipo) && $bFlagRead_add_tipo))
{
    $this->ajax_return_values_add_tipo(true);
}
$this->NM_ajax_info['event_field'] = 'add';
form_reserva_producto_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function adicion_onChange()
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
$original_adicion = $this->adicion;
$original_saldo = $this->saldo;

if($this->adicion  > $this->saldo ){
	$this->adicion  = $this->saldo ;
}

$modificado_adicion = $this->adicion;
$modificado_saldo = $this->saldo;
$this->nm_formatar_campos('adicion', 'saldo');
if ($original_adicion !== $modificado_adicion || isset($this->nmgp_cmp_readonly['adicion']) || (isset($bFlagRead_adicion) && $bFlagRead_adicion))
{
    $this->ajax_return_values_adicion(true);
}
if ($original_saldo !== $modificado_saldo || isset($this->nmgp_cmp_readonly['saldo']) || (isset($bFlagRead_saldo) && $bFlagRead_saldo))
{
    $this->ajax_return_values_saldo(true);
}
$this->NM_ajax_info['event_field'] = 'adicion';
form_reserva_producto_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function asientos_contables($id_ingrecaja, $fuente, $flat, $sumatorias, $tipo_cuenta)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
$fechaa = $this->f_abono ;

 
      $nm_select = "select serial,total,total,tot_retefuente,tot_reteiva,tot_reteica,tot_desc,tot_gmf,tercero,centro_costo,subcentro
from io_caja where id_caja=$id_ingrecaja"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscau = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscau[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscau = false;
          $this->dscau_erro = $this->Db->ErrorMsg();
      } 
;


 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=$tipo_cuenta and movimiento=9 and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 or cuenta_trib_deb <>0 or cuenta_trib_cre <>0)) order by interfaz ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
;


if($flat == 2){
	$tipo_asiento=NULL;
}else{
	$tipo_asiento=9;
}

$movimiento_inv=9;

if(!empty($this->ds ))
{

	$contar = count($this->ds );
	for($i=0;$i<$contar;$i++){
		$dato=$this->ds[$i][2];
		$cta= $this->traer_cuenta_puc($this->ds[$i][3]);
		$tipo=$this->ds[$i][4];
		$cta_nif_deb=$this->traer_cuenta_puc($this->ds[$i][6]);
		$cta_nif_cre=$this->traer_cuenta_puc($this->ds[$i][7]);

		$cta_tribu_deb=$this->traer_cuenta_puc($this->ds[$i][8]);
		$cta_tribu_cre=$this->traer_cuenta_puc($this->ds[$i][9]);

		$tribu_por=$this->ds[$i][10]/100;

		$prov=$this->dscau[0][8];

		$iden_mov=$this->dscau[0][0];

		$sede=$this->dscau[0][9];
		$subsede=$this->dscau[0][10];
		$observ='INGRESO CAJA - '.$this->dscau[0][0];


		switch($dato){
			case 128:


			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][1]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,$prov,$iden_mov,
											  $fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			break;

			case 137:

			if(($cta<>0))
			{				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][2]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_cre<>0))
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			break;

			case 130:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][3]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);

			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			break;

			case 131:
			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][4]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}


			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}
			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			break;

			case 132:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][5]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}



			break;

			case 133:
			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][6]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}


			break;

			case 134:
			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][7]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fechaa,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$subsede,$tipo_asiento,$id_ingrecaja);
			}

			break;
		}	
	}	
}


if($tipo_asiento==9){

	 
      $nm_select = "select COALESCE(sum(debito_asi),0),COALESCE(sum(credito_asi),0) from asientos_detalles_formularios where 
	maestro_asi=$id_ingrecaja and idformulario_asi=9 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_suma = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_suma[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_suma = false;
          $this->ds_suma_erro = $this->Db->ErrorMsg();
      } 
;

	$tot_deb=$this->ds_suma[0][0];
	$tot_cre=$this->ds_suma[0][1];

	$total_debito =$tot_deb;
	$total_credito =$tot_cre;

	
     $nm_select ="UPDATE io_caja SET total_debito=$tot_deb,total_credito=$tot_cre where id_caja=$id_ingrecaja"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	if($sumatorias == 1){
		if($total_debito  <> $total_credito ){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Sumatorias diferentes del registro contable";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Sumatorias diferentes del registro contable";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
        form_reserva_producto_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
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
}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function guardar_movimiento_banco($valor_in, $valor_iva, $tipo_mov, $tarjeta, $fact, $doc, $id_clientes, $otro_detalle)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
$momento_actual = $this->f_abono ;



$valor_siniva = $valor_in-$valor_iva;

 
      $nm_select = "select nombre from tipos_movimiento where id_mov=$tipo_mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmov = array();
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
                      $this->dsmov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmov = false;
          $this->dsmov_erro = $this->Db->ErrorMsg();
      } 
;
$nombremov=$this->dsmov[0][0];

 
      $nm_select = "select razonsocial from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstercero = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstercero[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstercero = false;
          $this->dstercero_erro = $this->Db->ErrorMsg();
      } 
;
$nombretercero=$this->dstercero[0][1];

 
      $nm_select = "select cuenta,tasa,rete_fuente,rete_iva,rete_ica from comision_bancos where id_comi=$tarjeta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstarjeta = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstarjeta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstarjeta = false;
          $this->dstarjeta_erro = $this->Db->ErrorMsg();
      } 
;

$t_cuenta=$this->dstarjeta[0][0];


 
      $nm_select = "select trim(identificacion) from entidad_banco where id=(SELECT banco FROM cuentas_bancarias 
WHERE id_cuenta=$t_cuenta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bk = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_bk[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bk = false;
          $this->ds_bk_erro = $this->Db->ErrorMsg();
      } 
;
$ent_iden=$this->ds_bk[0][0];

 
      $nm_select = "SELECT id FROM terceros WHERE TRIM(identificacion)=$ent_iden"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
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
                      $this->banco_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->banco_id = false;
          $this->banco_id_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty($this->banco_id )){
	$id_banco = $this->banco_id[0][0];
}else{
	$id_banco = 0;
}

$tasa=$this->dstarjeta[0][1];
$fuente=$this->dstarjeta[0][2];
$iva=$this->dstarjeta[0][3];
$ica=$this->dstarjeta[0][4];




$dtConceptosDatos = [
	$valor_in,
	($valor_siniva * ($tasa / 100)) * -1,
	($valor_siniva * ($fuente / 100)) * -1,
	($valor_siniva * ($ica / 100)) * -1,
	($valor_iva * ($this->iva / 100)) * -1,
];



$dtConceptos = [
	"CONSIGNACION - ".$otro_detalle,
	"COMISION",
	"RETEFUENTE",
	"RETEICA",
	"RETEIVA"
];


for($m=0;$m<5;$m++){
	
	$inser_valor = $dtConceptosDatos[$m];
	$texto = $dtConceptos[$m] . " - $fact";
	$insert_table  = 'movimientos_cuentas_bancarias';      
	$insert_fields = array(   
		'fecha' => "'$momento_actual'",
		'centro_costo' => "'$this->sc_temp_usr_centrocostos'",
		'matriz' => "'$this->sc_temp_usr_empresa'",
		'tipo_mov' => "$tipo_mov",
		'nombre_mov' => "'$nombremov'",
		'usuario' => "'$this->sc_temp_usr_login'",
		'tercero' => "$id_banco",
		'nombre_tercero' => "'$nombretercero'",
		'valor_movimiento' => "$inser_valor",
		'detalle' => "'$texto'",
		'cuenta' => "'$t_cuenta'",
		'documento' => "$doc",
		'cod_documento' => "'$fact'",
		'subcentro' => "'$this->sc_temp_usr_subcentrocostos'"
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_subcentrocostos)) { $_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function guardar_movimiento_caja($id_fact, $valor, $medio_pago, $movimiento, $codd)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
$momento_actual= $this->f_abono ;

$insert_table  = 'caja';      
$insert_fields = array(   
     'fecha' => "'$momento_actual'",
     'factura' => "'$id_fact'",
	 'usuario' => "'$this->sc_temp_usr_login'",
	 'tipo_mov' => "$movimiento",
	 'valor' => "$valor",
	 'centro_costo' => "'$this->sc_temp_usr_centrocostos'",
	 'medio' => "$medio_pago",
	 'cod_documento' => "'$codd'",
	 'subcentro' => "'$this->sc_temp_usr_subcentrocostos'"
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_subcentrocostos)) { $_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function ingreso_caja()
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_subcentrocostos)) {$this->sc_temp_usr_subcentrocostos = (isset($_SESSION['usr_subcentrocostos'])) ? $_SESSION['usr_subcentrocostos'] : "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$t_sobrante = $this->cliente ;
$val = $this->adicion ;
$codd = $this->cod ;

$momento_actual = $this->f_abono ;

 
      $nm_select = "Select tipocuenta,id_cliente from clientes WHERE identificacion = (select t.identificacion from terceros t where t.id=$t_sobrante)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->das = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->das[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->das = false;
          $this->das_erro = $this->Db->ErrorMsg();
      } 
;
$tipo_c = (!empty($this->das ) and $this->das[0][0]!=0) ? $this->das[0][0] : 0;
$prove = (!empty($this->das )) ? $this->das[0][1] : 0 ;

 
      $nm_select = "SELECT tipo_cuenta2,cuenta_reserva FROM ptv WHERE (cajero=(SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login') and estado=1 and centro_costo = $this->sc_temp_usr_centrocostos)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_caja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_caja = false;
          $this->ds_caja_erro = $this->Db->ErrorMsg();
      } 
;
$tipo_c = (!empty($this->ds_caja ) and $this->ds_caja[0][1]!=0) ? $this->ds_caja[0][1] : $tipo_c;


$tipo_ter_s = 1;

 
      $nm_select = "SELECT pref,mov_inventario,descripcion FROM movimientos_form WHERE id=209 and formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_prefi = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->sc_prefi[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->sc_prefi = false;
          $this->sc_prefi_erro = $this->Db->ErrorMsg();
      } 
;
$prefijo = $this->sc_prefi[0][0];
$mov_inv = $this->sc_prefi[0][1];
$descrip = $this->sc_prefi[0][2];

$total_s=$this->tot -$this->abonos ;
$saldf = $total_s - $val;

$inser="INSERT INTO io_caja(fecha, centro_costo, tercero, valor, mov_inventario, prefijo, movimiento, estado,tipo_tercero, 
usuario, observacion, tot_abono, total, tot_saldo, tipo_cuenta, mov_dinamico, subcentro, descripcion) VALUES ('$momento_actual',
$this->sc_temp_usr_centrocostos,$t_sobrante,$val,$mov_inv,'$prefijo',9,2,$tipo_ter_s,'$this->sc_temp_usr_login','INGRESO AUTOMATICO, RESERVA Nª $codd',
$val,$val,$saldf,$tipo_c,'209',$this->sc_temp_usr_subcentrocostos,'$descrip')";

     $nm_select = $inser; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->max_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->max_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->max_id = false;
          $this->max_id_erro = $this->Db->ErrorMsg();
      } 
;
$n_id = $this->max_id[0][0];

$opera=$this->oper ;
if($this->add_tipo ==1){
	$inser1="INSERT INTO io_caja_pagos(id_caja,medio_pago,monto) VALUES ($n_id,1,$val)";
	
     $nm_select = $inser1; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if($this->add_tipo ==3){
	
	 
      $nm_select = "select tipo from comision_bancos where id_comi=$opera"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dson2 = array();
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
                      $this->dson2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dson2 = false;
          $this->dson2_erro = $this->Db->ErrorMsg();
      } 
;
	$tipo_pag=$this->dson2[0][0];
	$inser1="INSERT INTO io_caja_pagos(id_caja,medio_pago,monto,medio_pago_operador) VALUES ($n_id,$tipo_pag,$val,$opera)";
	
     $nm_select = $inser1; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

$n_idd=$this->id ;
$auxx=$this->add_tipo ;

$inser5="INSERT INTO  reserva_abonos(id_maestro,tipo,valor,id_mov,fecha) VALUES ($n_idd,$auxx,$val,$n_id,$momento_actual)";

     $nm_select = $inser5; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$inser66="UPDATE reserva_producto SET abonos=abonos + $val WHERE id=$n_idd";

     $nm_select = $inser66; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


$tot_ingreso = $val;

if(!empty($prefijo)){
	$array_conse = $this->get_consecutivo(9,$mov_inv,$this->sc_temp_usr_subcentrocostos,$prefijo);
	$new_conse = $array_conse["conse_actual"]+1;
	$serial = $array_conse["prefijo"].$new_conse;
}else{
	$array_conse = $this->get_consecutivo(9,$mov_inv,$this->sc_temp_usr_subcentrocostos);
	$new_conse = $array_conse["conse_actual"]+1;
	$serial = $new_conse;
}

$fuente_cont = $array_conse["fuente_contable"];			
$mov_desc = $array_conse["descripcion"];


     $nm_select ="UPDATE io_caja SET serial='$serial' WHERE id_caja=$n_id"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

$vlr_neg = abs($tot_ingreso) * -1;

$sql_mov = "INSERT INTO mov_cliente (fecha,fecha_vence,cliente,tipo,valor,factura,descripcion,id_caja_mov,saldo_anticipo) VALUES('$momento_actual','$momento_actual',$prove,$mov_inv,$vlr_neg,0,'$mov_desc',$n_id,".abs($tot_ingreso).")";

     $nm_select = $sql_mov; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	

 
      $nm_select = "SELECT * FROM io_caja_pagos WHERE id_caja=$n_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->medios = array();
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
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->medios[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->medios = false;
          $this->medios_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->medios )){
	foreach($this->medios  as $med){
		$id_medio = $med[2];
		$monto = $med[3];
		$operador = $med[4];
		if($monto > 0){
			switch($id_medio){
				case 2:
				$this->guardar_movimiento_banco($monto,0,$mov_inv,$operador,$serial,$n_id,$prove,$serial);
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$mov_inv,$serial);
				break;
				case 4:
				$this->guardar_movimiento_banco($monto,0,$mov_inv,$operador,$serial,$n_id,$prove,$serial);
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$mov_inv,$serial);
				break;
				case 1:
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$mov_inv,$serial);
				break;
			}
		}	
	}
}else{
	$this->guardar_movimiento_caja(0,$tot_ingreso,1,$mov_inv,$serial);
}

$this->asientos_contables($n_id,$fuente_cont,2,0,$tipo_c); 
$this->update_consecutivo($array_conse);

if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

$this->Final_mensaje('Abono Finalizado Satisfactoriamente');
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_subcentrocostos)) { $_SESSION['usr_subcentrocostos'] = $this->sc_temp_usr_subcentrocostos;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function validar_cierre_mensual_cont($fec_docu){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT id FROM cierre_mensual_cont WHERE estado=2 and ano_cierre=YEAR('$fec_docu') 
	and mes_cierre=MONTH('$fec_docu')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dataset = array();
      $this->dataset = array();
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
                      $this->Dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dataset = false;
          $this->Dataset_erro = $this->Db->ErrorMsg();
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->dataset )){
		$resul_cierre =1;
	}else{
		$resul_cierre =2;
	}
	return $resul_cierre;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT f.control_inv FROM grupo as f WHERE f.idgrupo=$id_grupo_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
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
                      $this->dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
;
	$resu_control=$this->dsf[0][0];

	return $resu_control;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "select impuestos_venta from grupo where idgrupo=$grupo_articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cont = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cont = false;
          $this->ds_cont_erro = $this->Db->ErrorMsg();
      } 
;
	$cadena_impuestos=$this->ds_cont[0][0];

	$vector_impu = explode(";", $cadena_impuestos);
	$contar_v= count($vector_impu);
	$ret_imp=0;
	$ret_sob=0;

	for($num_imp=0;$num_imp<$contar_v;$num_imp++)
	{
		$recibe_imp=$vector_impu[$num_imp];

		switch($recibe_imp){
			case 1:
				$ret_imp=1;
				break;

			case 2:
				$ret_sob=1;

				break;
		}
	}

	return array ($ret_imp,$ret_sob);
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstipocuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstipocuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstipocuenta = false;
          $this->dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;

	$id_reteiva=$this->dstipocuenta[0][12];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_retiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
		 
      $nm_select = "select porcentaje,base from tabla_otros_impuestos where id =$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "select (select id_matriz from empresa where codigoempresa=m.idmatriz) from centrocostos as m where 		m.codigoempresa=$sede_func"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsemp = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsemp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsemp = false;
          $this->dsemp_erro = $this->Db->ErrorMsg();
      } 
;
	$id_matriz_func=$this->dsemp[0][0];
	return $id_matriz_func;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "select id from cierre_contable_ano where ano_cierre=Year('$fec_doc') 
	and estado=1 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsc )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO ES POSIBLE PROCESAR ESTE DOCUMENTO, LA FECHA PERTENECE A UN AÑO CONTABLE CERRADO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO ES POSIBLE PROCESAR ESTE DOCUMENTO, LA FECHA PERTENECE A UN AÑO CONTABLE CERRADO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
        form_reserva_producto_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
      $nm_select = "select articulo,total, subc from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_art = array();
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
                      $this->ds_art[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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


			 
      $nm_select = "select cuenta_contable from detalle_activosfijos_tmovimiento where id_master =(select id 
			from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_orden_compra where id=$indice_serv) 
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_serv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

			$serv_cuenta=$this->ds_serv[0][0];


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dsconiva[0][0];
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dsconiva[0][0];
				}


			}

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dssiniva[0][0];
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dssiniva[0][0];

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];


						$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$this->ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($serv_cuenta);
						$result_natu=$this->debito_credito($tipo_serv,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
													  $sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												$tipo_asi_serv, $indice_serv,0, NULL,$variable_ser,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
												  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc_n, 														$tipo_asi_serv,$indice_serv,0,NULL,$variable_ser,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  

	$insert_table  = 'flota_vehiculos_historial';      
	$insert_fields = array(   
		'vehiculos_id' => "'$vehiculo_1'",
		'conductores_id' => "'$conductori_1'",
		'estados' => "'$estado_1'",
		'kilometrajes' => "'$kilometraje_1'",
		'fecha_inicio' => "'$fecha_creacion_1'",
		'observacion' => "'$observacion'",
		'usuario' => "'$this->sc_temp_usr_login'"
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT id 
		FROM flota_vehiculos_historial 
		WHERE vehiculos_id = ".$vehiculo_id."
		ORDER BY id DESC
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_historial = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_historial[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_historial = false;
          $this->ds_historial_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($this->ds_historial )) {
		
     $nm_select ="UPDATE flota_vehiculos_historial SET fecha_fin = '".$fecha_actual."' WHERE id = ".$this->ds_historial[0][0] ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	if($f_vence == NULL){
		$momento_actual_movp=date("Y-m-d");
	}else{
		$momento_actual_movp=$f_vence;	
	}


	$insert_table  = 'mov_proveedor';      
	$insert_fields = array(   
		'id_causacion' => "'$iden'", 
		'descripcion' => "'$desc_mov'",	
		'tipo' => "'$movi_inv'",
		'valor' => "'$total_cau'", 
		'fecha_documento' => "'$f_doc'", 
		'provee' => "'$proved'",
		'observacion' => "'$obser_mov'",
		'empresa_matriz' => "'$this->sc_temp_usr_empresa'",
		'fecha_vence' => "'$momento_actual_movp'",	
		'fecha_mov' => "'$f_movi'",
		'id_banco_mov' => "'$mov_ban'",
		'tarjeta' => "'$tar'",
		'doc_aux' => "'$id_notasprov'",	
		'saldo_anticipo' => "'$sald'",		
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$momento_actual_kardexaf=date('Y-m-d H:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardexaf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscaract = array();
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
                      $this->dscaract[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscaract = false;
          $this->dscaract_erro = $this->Db->ErrorMsg();
      } 
;
	$graf=$this->dscaract[0][0];
	$sgraf=$this->dscaract[0][1];
	$maraf=$this->dscaract[0][2];

	$total_kardexaf=abs($cant_kardexaf*$valor_kardexaf);

	$insert_table_kardexaf  = 'existencia_x_cc_af';      
	$insert_fields__kardexaf = array(   
		'fecha' => "'$momento_actual_kardexaf'",
		'tipo_mov' => "'$tipo_mov_kardexaf'",
		'centro_costo' => "'$centro_kardexaf'",
		'articulos' => "'$art_kardexaf'",	
		'documento' => "'$docid_kardexaf'",
		'cantidad' => "'$cant_kardexaf'",	
		'valor_un' => "'$valor_kardexaf'",
		'total' => "'$total_kardexaf'",	
		'factura' => "'$factura_kardexaf'",
		'fechaopera' => "'$momento_actual_kardexaf'",	
		'usuario' => "'$usr_kardexaf'",	
		'matriz' => "'$emp_kardexaf'",
		'tipo_contabilidad' => "'$tipo_cont_kardexaf'",	
		'subcentro' => "'$subcentro_kardexaf'",	
		'observacion' => "'$observacion_kardexaf'",
		'grupo' => "'$graf'",
		'subgrupo' => "'$sgraf'",
		'marca' => "'$maraf'",
	);


	$insert_sql__kardexaf = 'INSERT INTO ' . $insert_table_kardexaf
		. ' ('   . implode(', ', array_keys($insert_fields__kardexaf))   . ')'
		. ' VALUES ('    . implode(', ', array_values($insert_fields__kardexaf)) . ')';

	
     $nm_select = $insert_sql__kardexaf; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select naturaleza from puc where CONCAT(cuenta_cmp,cuenta)  = $cta_in"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nat = array();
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
                      $this->ds_nat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nat = false;
          $this->ds_nat_erro = $this->Db->ErrorMsg();
      } 
;

	$nat=$this->ds_nat[0][0];

	return $nat;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_autorizacion,resp_autorizacion1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_an[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_an = false;
          $this->ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_an )){
		foreach($this->ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_dev,resp_dev1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_an[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_an = false;
          $this->ds_an_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_an )){
		foreach($this->ds_an  as $value)
			$array_ivas[0] = $value[0];
		$array_ivas[1] = $value[1]; 
		$auto = implode(",", $array_ivas);

	}else{
		$auto='';
	}

	return $auto;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';


	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indiceret group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                      $this->dsrete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
					$total_rete=$base_gru*$ret;
					$cta_ret=$this->traer_cuenta_puc($this->ds_cuentas[0][2]);
					$observ_final=$observ_rete.' '."Retefuente del ".$this->ds_cuentas[0][0].'%';
					$result_natu=$this->debito_credito($tipo_ret,$total_rete);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecrete,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
												  $sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$subrete,$tipo_asi
												  ,$indiceret,NULL,$this->ds_cuentas[0][3],$caso,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
      $nm_select = "select articulo,total, subc from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by  articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_art = array();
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
                      $this->ds_art[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_serv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

			$serv_cuenta=$this->ds_serv[0][0];


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dsconiva[0][0];
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dsconiva[0][0];
				}


			}

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dssiniva[0][0];
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;

					$valor_iva=$this->dssiniva[0][0];

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];


						$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$this->ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($serv_cuenta);
						$result_natu=$this->debito_credito($tipo_serv,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
													  $sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												$tipo_asi_serv, $indice_serv,0, NULL,$variable_ser,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
												  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc_n, 														$tipo_asi_serv,$indice_serv,0,NULL,$variable_ser,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
      $nm_select = "SELECT exento_iva FROM proveedores where idproveedores=(select proveedorid from _tmp_orden_compra 
	where id=$indice)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                      $this->ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
			where id=iva_compra),grupo_tipo,iva_compra,base_gastos_compra from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
		$grupo_gastos_new=$this->ds_cuentas[0][4];



		if($bandera_gastos==1){
			if($grupo_gastos_new > 0){
				 
      $nm_select = "select base_grav_sinflecomp,(select porcentaje from tabla_iva 
              where id=iva_compra),grupo_tipo,iva_compra from grupo where idgrupo=$grupo_gastos_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_new = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_new = false;
          $this->ds_new_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->ds_new )){
					$basegra=$this->ds_new[0][0];	
					$por_base=$this->ds_new[0][1];
					$tipo_grupo=$this->ds_new[0][2];
					$ivacompras=$this->ds_new[0][3];
				}
			}
		}





		if(($variable_case==6 or $variable_case==177) and $por_base > 0)
		{

			if($resuliva==2){

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;

				$valor_iva=($this->dsconiva[0][0]);

			}
			else{

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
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
                      $this->dsconiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;


				$valor_iva=($this->dsconiva[0][0]);


			}


		}

		if(($variable_case==25 or $variable_case==178)  and $por_base == 0)
		{

			if($resuliva==2){
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;


				$valor_iva=($this->dssiniva[0][0]);



			}else{
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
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
                      $this->dssiniva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;

				$valor_iva=($this->dssiniva[0][0]);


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
			if(!empty ($this->ds_pro )){
				for($p=0;$p<$contarpr;$p++){
					$sub_cent=$this->ds_pro[$p][0];
					$vlr_pro=$this->ds_pro[$p][1];


					$vlrfinalpr=(round(($valor_iva*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));


					 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
					$sedepr=$this->ds_sd[0][0];


					$cta_con=$this->traer_cuenta_puc($basegra);


					$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
												  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

				}

			}else{	

				$cta_con=$this->traer_cuenta_puc($basegra);
				if($bandera_edit==1){
					 
      $nm_select = "SELECT cuenta_asi, caso, idpuc_cta FROM asientos_detalles_formularios 
						WHERE maestro_asi=$indice and idformulario_asi=1 and bandera_act=1 and caso=$variable_case"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsct = array();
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
                      $this->dsct[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsct = false;
          $this->dsct_erro = $this->Db->ErrorMsg();
      } 
;
					if(!empty($this->dsct )){
						$cta_con=$this->dsct[0][0];
					}
				}


				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc1,$tipo_asi,$indice,
											  0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
			}

		}else{

			if($tipo_grupo==3 or $tipo_grupo==4)
			{
				switch ($tipo_grupo){
					case 3:		
						$this->servicio_compra($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
										$id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc1,
										$fecha_grupo,$indice,$ivacompras);
						break;
					case 4:
						$this->servicio_compra_af($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
										   $id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc1,
										   $fecha_grupo,$indice,$ivacompras);
						break;

				}
			}else{
				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];


						$vlrfinalpr=(round(($vlr_pro*($valor_iva/100)), 4, PHP_ROUND_HALF_ODD));


						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_sd = false;
          $this->ds_sd_erro = $this->Db->ErrorMsg();
      } 
;
						$sedepr=$this->ds_sd[0][0];

						$cta_con=$this->traer_cuenta_puc($basegra);
						$result_natu=$this->debito_credito($tipo_con,$vlrfinalpr);
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
							$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
													  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																$sub_cent,$tipo_asi,$indice,0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($cta_dafault);
					$result_natu=$this->debito_credito($tipo_con,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
												  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc1,$tipo_asi,$indice,
												  0,NULL,$variable_case,NULL,NULL,NULL,$valor_base);
				}
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indicec group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup = false;
          $this->ds_grup_erro = $this->Db->ErrorMsg();
      } 
;
	$contar=count($this->ds_grup );
	$tot_iva=0;	

	for($g=0;$g<$contar;$g++){
		$grup=$this->ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_compra), iva_compra, 					base_gastos_compra  
		from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
		$iva_comp=$this->ds_cuentas[0][0];
		$porivac=($this->ds_cuentas[0][1]/100);
		$por_concepto=$this->ds_cuentas[0][1];
		$grupo_gastos_new=$this->ds_cuentas[0][3];

		if($bandera_gastos_iva==1){

			 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_compra), iva_compra  
			from grupo where idgrupo=$grupo_gastos_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas_new = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas_new[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas_new = false;
          $this->ds_cuentas_new_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->ds_cuentas_new )){
				$iva_comp=$this->ds_cuentas_new[0][0];
				$porivac=($this->ds_cuentas_new[0][1]/100);
				$por_concepto=$this->ds_cuentas_new[0][1];
			}

		}

		 
      $nm_select = "select  COALESCE((SUM((recibida*valor)-dscto)*$porivac),0),COALESCE(SUM((recibida*valor)-dscto),0)
		from _tmp_detalle_orden_compra 	where idcausacion=$indicec and  grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivagru[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivagru = false;
          $this->ds_ivagru_erro = $this->Db->ErrorMsg();
      } 
;
		if($pror==0)

			$tot_iva=$this->ds_ivagru[0][0];
		else{

			 
      $nm_select = "select valor from _tmp_prorratear where id_causa=$indicec"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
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
                      $this->ds_pro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty ($this->ds_pro )){
				$contarpror=count($this->ds_pro );
				for($p=0;$p<$contarpror;$p++){
					$porv=$this->ds_pro[$p][0];
					$tot_iva=$tot_iva+(round(($this->ds_ivagru[0][0]*($porv/100)), 4, PHP_ROUND_HALF_ODD));

				}
			}
		}

		$base_iva=$this->ds_ivagru[0][1];

		if($iva_comp > 0){
			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			if($bandera_editar == 1){
				 
      $nm_select = "SELECT cuenta_asi FROM asientos_detalles_formularios WHERE maestro_asi=$indicec 
				and idformulario_asi=1 and bandera_act=1 and caso=$caso"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsct = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsct[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsct = false;
          $this->dsct_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->dsct )){
					$cta_ivag=$this->dsct[0][0];
				}

			}

			$observ_finalivag=$observ_ivag.' '."IVA del ".$por_concepto.'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);



		}else{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,$caso,NULL,NULL,NULL,$base_iva);

		}


		$tot_iva=0;
		$iva_comp=0;
		$por_concepto=0;
		$grupo_gastos_new=0;
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select porcentaje,cta_contable,base from tipo_retenciones where id=$id_conceptorete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retetabla = array();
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
                      $this->ds_retetabla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "select porcentaje,cta_contable from tabla_iva where id=$id_concept"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivatabla = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivatabla[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	$total_rete=0;

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$causa group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                      $this->dsrete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select dscto,cod_provee,codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsprov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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


				$valor_minimo[$p]=$val-$resultado;

				$razon_prov[$p]=$this->dsprov[0][1];


				$codigo[$p]=$this->dsprov[0][2];	
			}


		}
	}


	$c= min($valor_minimo);

	$clave = array_search($c, $valor_minimo); 

	$idp=$razon_prov[$clave];	

	$cod_art=$codigo[$clave];	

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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_prim[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_prim = false;
          $this->ds_prim_erro = $this->Db->ErrorMsg();
      } 
;
		$cod_art=$this->ds_prim[0][0];
	}





	return $cod_art;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1, $promocion_id = 0){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		
		$condi_prom_id = !empty($promocion_id) ? "p.id = $promocion_id AND" : "";

		 
      $nm_select = "
			SELECT 
				p.id,
				p.descripcion,
				p.tipo_promocion,
				p.valor,
				p.dias,
				p.fecha_final,
				p.hora_final,
				p.tip_promo, 
				d.valor,
				d.arts 
			FROM 
				promociones_detalle d 
				JOIN promociones p ON p.id = d.id_pro 
			WHERE 
				$condi_prom_id d.articulo = $idarti AND 
				p.estado = 1 AND 
				FIND_IN_SET('$centrox', p.sede) > 0 AND 
				INSTR(p.dias, '$dia') > 0 AND 
				'$fecha_actual' >= p.fecha_inicio AND 
				'$fecha_actual' <= p.fecha_final AND 
				TIME_TO_SEC(TIMEDIFF(p.hora_final, '$hora_actual')) > 0 AND
				p.tipo_venta IN (1, $tipo_venta)
			ORDER BY p.fecha_final, p.hora_final ASC
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promos_arti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->promos_arti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promos_arti = false;
          $this->promos_arti_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->promos_arti )){
			$array_promociones = [];
			foreach($this->promos_arti  as $promo_obj){
				$obj_prom = [
					"id" => $promo_obj[0],
					"nombre" => $promo_obj[1],
					"tipo" => $promo_obj[2],
					"valor_tope" => $promo_obj[3],
					"val_porcentaje" => $promo_obj[8],
					"dias" => $promo_obj[4],
					"fecha_final" => $promo_obj[5],
					"hora_final" => $promo_obj[6],
					"tipo_promo" => $promo_obj[7],
					"arts" => $promo_obj[9]
				];
				array_push($array_promociones,$obj_prom);
			}
			$res["hay_errores"] = false;
			$res["message"] = "El articulo tiene vigente las siguintes promociones";
			$res["promociones_vigentes"] = $array_promociones;
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	$aux = ($ope == 'B') ? " FIND_IN_SET($idarti,d.arts)>0 " : " d.articulo = $idarti ";
	if($idarti != 0){

		 
      $nm_select = "SELECT p.id,p.descripcion,p.tipo_promocion,p.valor,p.dias,p.fecha_final,p.hora_final,p.tip_promo, 
		d.valor,d.arts,p.vence,d.articulo FROM promociones_detalle d join promociones p on(p.id=d.id_pro) WHERE p.tip_promo=6 AND $aux AND p.estado = 1 
		and FIND_IN_SET($sed,p.sede) > 0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promos_arti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->promos_arti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promos_arti = false;
          $this->promos_arti_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->promos_arti )){
			$array_promociones = [];
			foreach($this->promos_arti  as $promo_obj){
				$obj_prom = [
					"id" => $promo_obj[0],
					"nombre" => $promo_obj[1],
					"tipo" => $promo_obj[2],
					"valor_tope" => $promo_obj[3],
					"val_porcentaje" => $promo_obj[8],
					"dias" => $promo_obj[4],
					"fecha_final" => $promo_obj[5],
					"hora_final" => $promo_obj[6],
					"tipo_promo" => $promo_obj[7],
					"arts" => $promo_obj[9],
					"vence" => $promo_obj[10],
					"art" => $promo_obj[11]
				];
				array_push($array_promociones,$obj_prom);
			}
			$res["hay_errores"] = false;
			$res["message"] = "El articulo tiene vigente las siguintes promociones";
			$res["promociones_vigentes"] = $array_promociones;
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  


	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select id_inv,costo_promedioinv from inv_costopromedio where art=$cauarticulo_libinternadev and costo_promedioinv >= 0 and
	ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv = false;
          $this->dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinv )){

		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT cantidad FROM exist_cc_consolidado WHERE centro_costo=$sede_libinternadev and
		articulo=$cauarticulo_libinternadev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;

		$cant_antigua_libinterna=$this->ds_bc[0][0]-$cantidad_1_libinternadev;
		$valor_antiguo_libinterna=$this->dsinv[0][1];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 	$cantidades_inv_libinterna);

		if(($this->ds_bc[0][0]-$cantidad_1_libinternadev) >= 0){
			
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv', cantidad_saldo=$cant_antigua_libinterna, 							c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, cantidad_nueva=$cantidad_1_libinternadev, 			c_nuevo=$valorinv_inicial_libinternadev, total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna,  			costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}else{
			
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=0,c_saldo=0,total_saldop=0, 			cantidad_nueva=$cantidad_1_libinternadev,c_nuevo=$valorinv_inicial_libinternadev,total_nuevop=$total_nuevo_libinterna, 			total_unidades=$cantidad_1_libinternadev,costo_promedioinv=$valorinv_inicial_libinternadev  			WHERE id_inv=$inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}

	}else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinterna,				$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,
										$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinternadev,
										$tipocontabilidad_libinternadev); 

	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from puc where id_puc=$indice_puc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstraer_ctapuc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstraer_ctapuc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->lib_ds_form = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->lib_ds_form[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$detalles_form = $this->detalles_formulario($id_formulario);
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->lib_ds_nommov[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and costo_promedioinv>=0 and ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv = false;
          $this->dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinv )){

		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinterna and 			`articulo`=$cauarticulo_libinterna"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$this->ds_bc[0][0]-$cantidad_1_libinterna;
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;
		$cantidades_inv_libinterna = ($cantidades_inv_libinterna <= 0) ? 1 : $cantidades_inv_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		

		if(($this->ds_bc[0][0]-$cantidad_1_libinterna) >= 0){

			
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv', cantidad_saldo=$cant_antigua_libinterna, 			c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, cantidad_nueva=$cantidad_1_libinterna, 			c_nuevo=$valorinv_inicial_libinterna, total_nuevop=$total_nuevo_libinterna,total_unidades=$cantidades_inv_libinterna, 			costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}else{
			
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=0,c_saldo=0,total_saldop=0, 			cantidad_nueva=$cantidad_1_libinterna,c_nuevo=$valorinv_inicial_libinterna,total_nuevop=$total_nuevo_libinterna, 			total_unidades=$cantidad_1_libinterna,costo_promedioinv=$valorinv_inicial_libinterna  			WHERE id_inv=$inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}

	}else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 

	}

	if($tipocontabilidad_libinterna==1 and $precioventa==0){
		$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
			existencia_x_cc where articulos =$cant_art_pro and  tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cant_verifica = array();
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
                      $this->ds_cant_verifica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsult_costo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$momento_actual_kardex=date('Y-m-d H:i:s');
	if($fechaop==NULL){
		$fechaop=$momento_actual_kardex;
	}


	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardex"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscaract = array();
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
                      $this->dscaract[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
	$total_new_niff=abs($cant_kardex*$valor_new_niff);

	$insert_table_kardex  = 'existencia_x_cc';      
	$insert_fields__kardex = array(   
		'fecha' => "'$fechaop'",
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
		'valor_un_niff' => "'$valor_new_niff'",
		'total_niff' => "'$total_new_niff'",
		'uni_med' => "'$mmedida'",
		'cant_uni_med' => "'$c_mmedida'",
		'atributo_id' => "'$atributo_id'"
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
	 
      $nm_select = "select id_inv,total_unidades from inv_costopromedio where art=$cauarticulo and ccosto=$sede and 					tipo_contabilidad = $libro_cont order by id_inv DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsinv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                      $this->ds_cant_cp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	


	$obj_consecutivo = [];
	$log_errores = "";
	$paramm = null;
	$si_no = 0;

	$obj_consecutivo["con_prefijo"] = 'ok';

	 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id, (select nombre from movimientos_inventario where 
	id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
	id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_conse[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse = false;
          $this->ds_conse_erro = $this->Db->ErrorMsg();
      } 
;
	$paramm = $this->ds_conse ;
	if(empty($this->ds_conse )){
		 
      $nm_select = "Select concat(id_formulario,prefijo,fuente_con) AS id,(select nombre from movimientos_inventario 
		where id_mov = $mov_inve), coalesce(fuente_con,0),id_pref,consecutivo, prefijo FROM tipo_formulario_prefijo WHERE 
		id_formulario=$formulario and subcentro=$subcen and mov_inventario=0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consedos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_consedos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consedos = false;
          $this->ds_consedos_erro = $this->Db->ErrorMsg();
      } 
;
		$paramm = $this->ds_consedos ;
		if(empty($this->ds_consedos )){
			$obj_consecutivo["con_prefijo"] = 'ko';
			$si_no = 1;
			 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form 
			where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consetres = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_consetres[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consetres = false;
          $this->ds_consetres_erro = $this->Db->ErrorMsg();
      } 
;
			$paramm = $this->ds_consetres ;
		}
	}


	if(!empty($paramm)){

		$obj_consecutivo["mov_dinamico"] = $paramm[0][0];
		$obj_consecutivo["descripcion"] = $paramm[0][1];
		$obj_consecutivo["fuente_contable"] = $paramm[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;


		if(!empty($paramm[0][2])){
			if($si_no==1){
				 
      $nm_select = "SELECT prefijo,consecutivo FROM fuentes_contables WHERE id=".$paramm[0][2]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conseff = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_conseff[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conseff = false;
          $this->ds_conseff_erro = $this->Db->ErrorMsg();
      } 
;
				$obj_consecutivo["conse_actual"] = (int)$this->ds_conseff[0][1];
				$obj_consecutivo["estado"] = "ok";
				$obj_consecutivo["prefijo"] = (!empty($this->ds_conseff[0][0])) ? $this->ds_conseff[0][0] : '';
			}else{
				$obj_consecutivo["prefijo"] = $paramm[0][5];
				$obj_consecutivo["id_pref"] = $paramm[0][3];
				$obj_consecutivo["conse_actual"] = $paramm[0][4];
				$obj_consecutivo["estado"] = "ok";
			}
		}else{
			$log_errores .= "El movimiento no tiene fuente contable.";
			$obj_consecutivo["estado"] = "error";
		}

	}else{
		$log_errores .= "No se encontró movimiento dinámico. para formulario=$formulario, movinve=$mov_inve, subcen=$subcen";
		$obj_consecutivo["estado"] = "error";
	}

	if($log_errores != ""){
		$obj_consecutivo["errores"] = $log_errores;
	}

	return $obj_consecutivo;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$realizado = false;
	if($objconse != null){
		if($objconse["con_prefijo"] == 'ko'){
			
     $nm_select ="UPDATE fuentes_contables SET consecutivo=consecutivo + 1 WHERE id=".$objconse["fuente_contable"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}else{
			
     $nm_select ="UPDATE tipo_formulario_prefijo SET consecutivo=consecutivo + 1 WHERE id_pref=".$objconse["id_pref"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->consecutivo_pref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$res_conse = [];
	if($movimiento_lib != 0){
		 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib),mov_inventario FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario_lib and mov_inventario=$movimiento_lib)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->consecutivo_pref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->consecutivo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id = 
		(select otros_imp_ventas from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  	
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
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
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $this->ds_ivart[0][2];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  


	$insert_table  = 'trazabilidad_seriales';      
	$insert_fields = array(   
		'serial' => "'$this->cod'",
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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

		$result_res["fecha_ven"] = $fecha_vence;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $this->ds_resolid[0][6];
		$result_res["conse_final"] = $this->ds_resolid[0][7];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];
		$result_res["resolucion"] = $this->ds_resolid[0][3]." de ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][6]." a ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][7];
		$result_res["electronica"] = $this->ds_resolid[0][12];
		$result_res["numero"] = $this->ds_resolid[0][13];
		$result_res["parametro_cont"] = $this->ds_resolid[0][17];
		$result_res["es_pos_electronico"] = !empty($this->ds_resolid[0][20]) ? $this->ds_resolid[0][20] : 0;

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$sql_resol = "select * from factura_parametros where idcentrocosto=$centroc and movimiento in($mov,99)";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_resol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	 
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[23] = str_replace(',', '.', $SCrx->fields[23]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[22] = (strpos(strtolower($SCrx->fields[22]), "e")) ? (float)$SCrx->fields[22] : $SCrx->fields[22];
                 $SCrx->fields[22] = (string)$SCrx->fields[22];
                 $SCrx->fields[23] = (strpos(strtolower($SCrx->fields[23]), "e")) ? (float)$SCrx->fields[23] : $SCrx->fields[23];
                 $SCrx->fields[23] = (string)$SCrx->fields[23];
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
        form_reserva_producto_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
        form_reserva_producto_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[14] = str_replace(',', '.', $SCrx->fields[14]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[23] = str_replace(',', '.', $SCrx->fields[23]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[14] = (strpos(strtolower($SCrx->fields[14]), "e")) ? (float)$SCrx->fields[14] : $SCrx->fields[14];
                 $SCrx->fields[14] = (string)$SCrx->fields[14];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[17] = (strpos(strtolower($SCrx->fields[17]), "e")) ? (float)$SCrx->fields[17] : $SCrx->fields[17];
                 $SCrx->fields[17] = (string)$SCrx->fields[17];
                 $SCrx->fields[18] = (strpos(strtolower($SCrx->fields[18]), "e")) ? (float)$SCrx->fields[18] : $SCrx->fields[18];
                 $SCrx->fields[18] = (string)$SCrx->fields[18];
                 $SCrx->fields[19] = (strpos(strtolower($SCrx->fields[19]), "e")) ? (float)$SCrx->fields[19] : $SCrx->fields[19];
                 $SCrx->fields[19] = (string)$SCrx->fields[19];
                 $SCrx->fields[20] = (strpos(strtolower($SCrx->fields[20]), "e")) ? (float)$SCrx->fields[20] : $SCrx->fields[20];
                 $SCrx->fields[20] = (string)$SCrx->fields[20];
                 $SCrx->fields[21] = (strpos(strtolower($SCrx->fields[21]), "e")) ? (float)$SCrx->fields[21] : $SCrx->fields[21];
                 $SCrx->fields[21] = (string)$SCrx->fields[21];
                 $SCrx->fields[22] = (strpos(strtolower($SCrx->fields[22]), "e")) ? (float)$SCrx->fields[22] : $SCrx->fields[22];
                 $SCrx->fields[22] = (string)$SCrx->fields[22];
                 $SCrx->fields[23] = (strpos(strtolower($SCrx->fields[23]), "e")) ? (float)$SCrx->fields[23] : $SCrx->fields[23];
                 $SCrx->fields[23] = (string)$SCrx->fields[23];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_valido[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0),(select nombre from articulo where idarticulo=$art_pro) FROM 
			existencia_x_cc where articulos =$art_pro and centro_costo=	$centro_verifica and tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsverifica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsverifica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$this->centro,1); 

	 
      $nm_select = "select redondear,calculo_rent from empresa  where codigoempresa=(SELECT idmatriz FROM centrocostos 
	WHERE codigoempresa=$this->centro)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_redon = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_redon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_redon = false;
          $this->ds_redon_erro = $this->Db->ErrorMsg();
      } 
;
	$vr_red=$this->ds_redon[0][0];
	$calc_renta_1=$this->ds_redon[0][1];


	 
      $nm_select = "SELECT grupo,  inc_porcentaje, inc_valor, sobretasa FROM articulo WHERE idarticulo=$idproducto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsg = array();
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
                      $this->dsg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsg = false;
          $this->dsg_erro = $this->Db->ErrorMsg();
      } 
;
	$grupo_articulo=$this->dsg[0][0];

	$calcular_imp=$this->calcular_inc_otro_imp_lib($grupo_articulo);



	 
      $nm_select = "select 
					c.utilidad,
					c.id,
					c.automatico,
					c.un_medida,
					COALESCE((SELECT if(f.cantidad >0 , f.cantidad,1)  FROM articulo_presenta AS f
 					WHERE f.arti_id=$idproducto AND f.un_medida IN  (c.un_medida) ),1) AS cant_p
 					from lista_precios_venta as c 
					where c.id_articulo=$idproducto and c.centro_costo=$centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsutil = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsutil[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsutil = false;
          $this->dsutil_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_precio=count($this->dsutil );
	for($u=0;$u<$contar_precio;$u++){
		$auto=$this->dsutil[$u][2];
		$canti_presenta=$this->dsutil[$u][4];


		$porivac2=($this->dsg[0][1])*$calcular_imp[0];
		$dinimp=($this->dsg[0][2]*$calcular_imp[0])*$canti_presenta;
		$dinimp2=($this->dsg[0][3]*$calcular_imp[1])*$canti_presenta;


		if($auto==1)
		{

			if(!empty ($this->dsutil ))
			{
				$util=$this->dsutil[$u][0];
				$identifica=$this->dsutil[$u][1];

				$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

				if($calc_renta_1==1){

					$valor_utilidad=((($costo_p*$canti_presenta)*$util)/100); 

					$valor_iva=((($valor_utilidad+($costo_p*$canti_presenta))*($porcentaje_iva+$porivac2))/100);

					$valor_venta=(($costo_p*$canti_presenta)+$valor_utilidad+$valor_iva+$dinimp+$dinimp2);




				}else{
					$valor_iva=1+(($porcentaje_iva+$porivac2)/100);

					$valor_utilidad=1-($util/100);

					$valor_venta=((($costo_p*$canti_presenta)*$valor_iva)/$valor_utilidad)+$dinimp+$dinimp2;





				}

				if($vr_red > 0){
					$y = ceil($valor_venta / $vr_red);

					$valor_venta= $y * $vr_red ;

				}

				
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
                form_reserva_producto_mob_pack_ajax_response();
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

				$valor_iva=((($valor_utilidad+($costo_p*$canti_presenta))*($porcentaje_iva+$porivac2))/100);

				$costo_mas_iva=($costo_p*$canti_presenta)+$valor_iva;

				$valor_venta=(($costo_p*$canti_presenta)+$valor_utilidad+$valor_iva+$dinimp+$dinimp2); 

				if($vr_red > 0){
					$y = ceil($valor_venta / $vr_red);

					$valor_venta= $y * $vr_red ;

				}


				for($i=1;$i<6;$i++){

					$insert_table  = 'lista_precios_venta';      
					$insert_fields = array(   
						'id_articulo' => "'$idproducto'", 	
						'centro_costo' => "'$this->centro '",
						'utilidad' => "'$util'",
						'valor_venta' => "'$valor_venta'",
						'maestro_id' => "'$i'",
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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}

			}

		}
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstipocuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[10] = str_replace(',', '.', $SCrx->fields[10]);
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 $SCrx->fields[10] = (strpos(strtolower($SCrx->fields[10]), "e")) ? (float)$SCrx->fields[10] : $SCrx->fields[10];
                 $SCrx->fields[10] = (string)$SCrx->fields[10];
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstipocuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstipocuenta = false;
          $this->dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;

	$id_reteiva=$this->dstipocuenta[0][3];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tabla_iva where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retiva = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_retiva[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
		 
      $nm_select = "select porcentaje,base from tabla_otros_impuestos where id =$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
	centro_costo=$this->centro LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
;
	

	$costo_p= (!empty($this->ds ) && !empty($this->ds[0][0])) ? $this->ds[0][0] : 0 ;

	return $costo_p;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  	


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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "select porcentaje from tabla_iva where id = 
		(select $iva_tipo from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';

	 
      $nm_select = "SELECT `id_puc` FROM `puc` WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctaas = array();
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
                      $this->dsctaas[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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

	if($tipo_as==NULL){	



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
			'iddocumento' => "'$identificacion_as'", 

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
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
	else{

		$sql_as="insert into asientos_detalles_formularios (maestro_asi,idformulario_asi,cuenta_asi,debito_asi,credito_asi,caso, tercero,idpuc_cta) VALUES
($identificacion_as, $tipomov_as,$cuenta_cont_as, truncate(($valor_debito_as),4),truncate(($valor_credito_as),4), $por_ret_ica, $tercero_as,$id_puccta)";


		
     $nm_select = $sql_as; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_reserva_producto_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
	 
      $nm_select = "select * from smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmtp = array();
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
                      $this->dsmtp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsmail[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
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
		$mail_to             =  !empty($this->dsmail ) ? $this->dsmail[0][0] : $correo_usu;
		$mail_subject		= $asunto;
		$mail_message        = $mensaje; 
		$mail_format         = 'H';                       
		$mail_copies         = $lista[0];                        
		$mail_tp_copies      = 'BCC';                        
		$mail_port           = $this->dsmtp[0][6];
		$mail_tp_connection  = $this->dsmtp[0][5]; 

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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_reserva_producto_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
        form_reserva_producto_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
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
								$xsub = $this->subfijo($xaux); 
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
								$xsub = $this->subfijo($xaux);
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
							$xsub = $this->subfijo($xaux);
							$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
						} 
						break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	switch($iva_tipo){

		case "V":
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas2),0))
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "DV":
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev2),0))
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "C":
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0))
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "DC":
			 
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev_compra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_devcompra),0) +
			COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0))
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  		
	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select otros_imp_dev from grupo where idgrupo=$grupart)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select otros_imp_dev2 from grupo where idgrupo=$grupart)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($this->ds_ivart2 ))	{
		$resultt["porcc2"] = ($this->ds_ivart2[0][0]/100);
		$resultt["diner2"] = $this->ds_ivart2[0][1];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  

	switch($iva_tipo){

		case "V":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_grupo),0) + 
			IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "DV":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_dev),0) + 
			IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "C":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_compra),0) + 
			IF(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
		case "DC":
			 
      $nm_select = "SELECT (COALESCE((SELECT porcentaje FROM tabla_iva WHERE id=g.iva_dev_compra),0) + 
			IF(FIND_IN_SET('3',replace(g.impuestos_devcompra,';',',')) > 0, a.inc_porcentaje, 0))
			FROM articulo a JOIN grupo g ON (g.idgrupo=a.grupo) WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
;

			$resultt=0;
			if(!empty ($this->ds_ivart2 )){
				$resultt = ($this->ds_ivart2[0][0]/100) + 1;
			}
			return $resultt;
			break;
	}
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'on';
  		
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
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
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}else{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $this->ds_ivart[0][2];
	}else{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['form_reserva_producto_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_reserva_producto_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_reserva_producto_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id", "cliente", "abono"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['csrf_token'];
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

   function Form_lookup_centro()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'] = array(); 
    }

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   $nm_comando = "SELECT idalmacen, nombre  FROM empresa_centrocosto  ORDER BY nombre";

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_centro'][] = $rs->fields[0];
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
   function Form_lookup_tipo_reserva()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "ALQUILER?#?1?#?N?@?";
       $nmgp_def_dados .= "VENTA?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_add_tipo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Efectivo?#?1?#?S?@?";
       $nmgp_def_dados .= "Cheque?#?2?#?N?@?";
       $nmgp_def_dados .= "Tarjeta?#?3?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_oper()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'] = array(); 
    }

   $old_value_fecha_reserva = $this->fecha_reserva;
   $old_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $old_value_cliente = $this->cliente;
   $old_value_fecha_evento = $this->fecha_evento;
   $old_value_fecha_prueba = $this->fecha_prueba;
   $old_value_hora_prueba = $this->hora_prueba;
   $old_value_fecha_entrega = $this->fecha_entrega;
   $old_value_hora_entrega = $this->hora_entrega;
   $old_value_fecha_devolucion = $this->fecha_devolucion;
   $old_value_cant = $this->cant;
   $old_value_subtot = $this->subtot;
   $old_value_descto = $this->descto;
   $old_value_iva = $this->iva;
   $old_value_tot = $this->tot;
   $old_value_abonos = $this->abonos;
   $old_value_saldo = $this->saldo;
   $old_value_adicion = $this->adicion;
   $old_value_f_abono = $this->f_abono;
   $old_value_estado = $this->estado;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_reserva = $this->fecha_reserva;
   $unformatted_value_fecha_reserva_hora = $this->fecha_reserva_hora;
   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_fecha_evento = $this->fecha_evento;
   $unformatted_value_fecha_prueba = $this->fecha_prueba;
   $unformatted_value_hora_prueba = $this->hora_prueba;
   $unformatted_value_fecha_entrega = $this->fecha_entrega;
   $unformatted_value_hora_entrega = $this->hora_entrega;
   $unformatted_value_fecha_devolucion = $this->fecha_devolucion;
   $unformatted_value_cant = $this->cant;
   $unformatted_value_subtot = $this->subtot;
   $unformatted_value_descto = $this->descto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_tot = $this->tot;
   $unformatted_value_abonos = $this->abonos;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_f_abono = $this->f_abono;
   $unformatted_value_estado = $this->estado;

   $nm_comando = "SELECT id_comi, tarjeta  FROM comision_bancos  ORDER BY tarjeta";

   $this->fecha_reserva = $old_value_fecha_reserva;
   $this->fecha_reserva_hora = $old_value_fecha_reserva_hora;
   $this->cliente = $old_value_cliente;
   $this->fecha_evento = $old_value_fecha_evento;
   $this->fecha_prueba = $old_value_fecha_prueba;
   $this->hora_prueba = $old_value_hora_prueba;
   $this->fecha_entrega = $old_value_fecha_entrega;
   $this->hora_entrega = $old_value_hora_entrega;
   $this->fecha_devolucion = $old_value_fecha_devolucion;
   $this->cant = $old_value_cant;
   $this->subtot = $old_value_subtot;
   $this->descto = $old_value_descto;
   $this->iva = $old_value_iva;
   $this->tot = $old_value_tot;
   $this->abonos = $old_value_abonos;
   $this->saldo = $old_value_saldo;
   $this->adicion = $old_value_adicion;
   $this->f_abono = $old_value_f_abono;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['Lookup_oper'][] = $rs->fields[0];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_reserva_producto_mob_pack_ajax_response();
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
              $data_lookup = $this->SC_lookup_cliente($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cliente", $arg_search, $data_lookup);
              }
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_reserva_producto_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['total'] = $qt_geral_reg_form_reserva_producto_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_reserva_producto_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_reserva_producto_mob_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "cliente";$nm_numeric[] = "abonos";$nm_numeric[] = "subtot";$nm_numeric[] = "descto";$nm_numeric[] = "iva";$nm_numeric[] = "tot";$nm_numeric[] = "cant";$nm_numeric[] = "estado";$nm_numeric[] = "centro";$nm_numeric[] = "tipo_reserva";$nm_numeric[] = "";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_reserva'] = "datetime";$Nm_datas['fecha_entrega'] = "date";$Nm_datas['fecha_devolucion'] = "date";$Nm_datas['fecha_evento'] = "date";$Nm_datas['fecha_prueba'] = "date";$Nm_datas['hora_prueba'] = "time";$Nm_datas['hora_entrega'] = "time";$Nm_datas[''] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['SC_sep_date1'];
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
   function SC_lookup_cliente($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razonsocial, id FROM terceros WHERE (identificacion + ' ' + razonsocial LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion,' ',razonsocial), id FROM terceros WHERE (concat(identificacion,' ',razonsocial) LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' '&razonsocial, id FROM terceros WHERE (identificacion&' '&razonsocial LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' '||razonsocial, id FROM terceros WHERE (identificacion||' '||razonsocial LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' ' + razonsocial, id FROM terceros WHERE (identificacion + ' ' + razonsocial LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' '||razonsocial, id FROM terceros WHERE (identificacion||' '||razonsocial LIKE '%$campo%')" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' '||razonsocial, id FROM terceros WHERE (identificacion||' '||razonsocial LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_reserva_producto_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_reserva_producto_mob_fim.php";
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
       form_reserva_producto_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_detalle_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_detalle_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_abonos_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_abonos_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_reserva_producto_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_reserva_producto_mob_pack_ajax_response();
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
       form_reserva_producto_mob_pack_ajax_response();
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
        if ('fecha_reserva' == $sField)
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
